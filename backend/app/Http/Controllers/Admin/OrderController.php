<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->latest('id')
            ->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,delivered,cancelled',
        ]);

        DB::transaction(function () use ($data, $order) {

            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $data['status'];

            if ($order->status === $newStatus) {
                return;
            }

            $transitions = [
                'pending' => ['confirmed', 'cancelled'],
                'confirmed' => ['delivered', 'cancelled'],
                'delivered' => [],
                'cancelled' => [],
            ];

            if (!in_array(
                $newStatus,
                $transitions[$order->status] ?? []
            )) {
                throw ValidationException::withMessages([
                    'status' => 'Changement de statut non autorisé.'
                ]);
            }

            // Retour du stock si la commande est annulée
            if ($newStatus === 'cancelled' && $order->stock_deducted) {

                foreach ($order->items()->orderBy('product_id')->get() as $item) {

                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'status' => 'Produit introuvable. Retour du stock impossible.'
                        ]);
                    }

                    $stockColumn = (int) $item->size_ml === 50
                        ? 'stock_50'
                        : 'stock_30';

                    $product->increment($stockColumn, $item->quantity);
                }

                $order->stock_deducted = false;
            }

            $order->status = $newStatus;
            $order->save();

        }, 3);

        return back()->with('success', 'Statut modifié avec succès.');
    }
}
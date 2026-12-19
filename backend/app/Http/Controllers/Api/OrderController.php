<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|min:9|max:20',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:200',

            'items' => 'required|array|min:1|max:100',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.size_ml' => 'required|integer|in:30,50',
            'items.*.quantity' => 'required|integer|min:1|max:99',
        ]);

        return DB::transaction(function () use ($data) {
            $subtotal = 0;
            $items = [];
            $seen = [];

            foreach ($data['items'] as $item) {

                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $size = (int) $item['size_ml'];
                $quantity = (int) $item['quantity'];

                $key = $product->id . '-' . $size;

                if (isset($seen[$key])) {
                    throw ValidationException::withMessages([
                        'items' => 'Produit en double.'
                    ]);
                }

                $seen[$key] = true;

                // Vérification du stock
                $stockColumn = $size === 50
                    ? 'stock_50'
                    : 'stock_30';

                if ($product->{$stockColumn} < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuffisant : {$product->name} ({$size} ml)."
                    ]);
                }

                // Diminution du stock
                $product->decrement($stockColumn, $quantity);

                $price = $size === 50
                    ? $product->price_50
                    : $product->price_30;

                $priceCents = (int) round((float) $price * 100);
                $lineTotal = $priceCents * $quantity;

                $subtotal += $lineTotal;

                if ($subtotal > 9999999999) {
                    throw ValidationException::withMessages([
                        'items' => 'Montant de commande trop élevé.'
                    ]);
                }

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'size_ml' => $size,
                    'quantity' => $quantity,
                    'unit_price' => $priceCents / 100,
                    'line_total' => $lineTotal / 100,
                ];
            }

            $order = Order::create([
                'reference' => (string) Str::ulid(),
                'customer_name' => $data['name'],
                'phone' => $data['phone'],
                'city' => $data['city'],
                'address' => $data['address'],
                'subtotal' => $subtotal / 100,
                'status' => 'pending',
            ]);

            $order->stock_deducted = true;
            $order->save();

            $order->items()->createMany($items);

            return response()->json([
                'reference' => $order->reference,
                'subtotal' => $subtotal / 100,
                'status' => $order->status,
                'items' => $items,
            ], 201);
        }, 3);
    }
}
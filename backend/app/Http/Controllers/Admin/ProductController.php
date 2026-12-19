<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.products', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $newFile = $this->uploadImage($request, $data);

        try {
            $product = new Product($data);
            $product->sort_order = (int) Product::max('sort_order') + 1;
            $product->save();

        } catch (\Throwable $exception) {
            $this->cleanupImage($newFile);
            throw $exception;
        }

        return back()->with('success', 'Produit ajouté avec succès.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validatedData($request);

        $original = $request->validate([
            'original_stock_30' => 'required|integer|min:0',
            'original_stock_50' => 'required|integer|min:0',
        ]);

        $newFile = $this->uploadImage($request, $data);

        try {
            $updated = DB::transaction(function () use ($product, $data, $original) {

                $product = Product::whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    (int) $product->stock_30 !== (int) $original['original_stock_30']
                    || (int) $product->stock_50 !== (int) $original['original_stock_50']
                ) {
                    return false;
                }

                $product->update($data);

                return true;

            }, 3);

        } catch (\Throwable $exception) {
            $this->cleanupImage($newFile);
            throw $exception;
        }

        if (!$updated) {
            $this->cleanupImage($newFile);

            return back()->withErrors([
                'stock' => 'Le stock a changé. Vérifiez les nouvelles quantités.'
            ]);
        }

        return back()->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(Product $product)
    {
        $deleted = DB::transaction(function () use ($product) {

            $product = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $hasActiveOrders = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('order_items.product_id', $product->id)
                ->whereIn('orders.status', ['pending', 'confirmed'])
                ->exists();

            if ($hasActiveOrders) {
                return false;
            }

            $product->delete();

            return true;

        }, 3);

        if (!$deleted) {
            return back()->withErrors([
                'product' => 'Impossible de supprimer un produit lié à une commande active.'
            ]);
        }

        return back()->with('success', 'Produit supprimé avec succès.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'category' => 'required|in:men,women',
            'description' => 'required|string|max:5000',

            'image' => [
                'nullable',
                'required_without:image_file',
                'string',
                'max:255',
                'regex:/^\/(?:images|storage)\/products\/[a-zA-Z0-9._-]+\.(webp|png|jpg|jpeg|avif)$/i'
            ],

            'image_file' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:max_width=4096,max_height=4096',
            ],

            'price_30' => 'required|integer|min:1|max:99999',
            'old_price_30' => 'nullable|integer|gte:price_30|max:99999',
            'price_50' => 'required|integer|min:1|max:99999',

            'stock_30' => 'required|integer|min:0|max:999999',
            'stock_50' => 'required|integer|min:0|max:999999',

            'badge' => 'nullable|string|max:100',
            'top' => 'nullable|string|max:255',
            'heart' => 'nullable|string|max:255',
            'base' => 'nullable|string|max:255',
            'illustrative_image' => 'nullable|boolean',
        ]);

        unset($data['image_file']);

        $data['gender'] = $data['category'] === 'men'
            ? 'Homme'
            : 'Femme';

        $data['illustrative_image'] = $request->boolean('illustrative_image');

        foreach (['top', 'heart', 'base'] as $field) {
            $data[$field] = $data[$field] ?? 'À préciser';
        }

        $data['badge'] = $data['badge'] ?? '';

        return $data;
    }

    private function uploadImage(Request $request, array &$data): ?string
    {
        if (!$request->hasFile('image_file')) {
            return null;
        }

        $path = $request->file('image_file')->store('products', 'public');

        if (!$path) {
            throw ValidationException::withMessages([
                'image_file' => 'Impossible de sauvegarder cette image.'
            ]);
        }

        $data['image'] = '/storage/' . $path;

        return $path;
    }

    private function cleanupImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
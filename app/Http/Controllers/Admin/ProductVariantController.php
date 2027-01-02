<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVariantRequest;
use App\Http\Requests\Admin\UpdateVariantRequest;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;

class ProductVariantController extends Controller
{
    public function store(StoreVariantRequest $request, Product $product): RedirectResponse
    {
        $product->variants()->create([
            'sku' => $request->string('sku'),
            'color' => $request->string('color'),
            'color_hex' => $request->string('color_hex'),
            'size' => $request->string('size'),
            'stock' => $request->integer('stock'),
            'price_override' => $request->filled('price_override') ? $request->integer('price_override') : null,
        ]);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Varian ditambahkan.');
    }

    public function update(UpdateVariantRequest $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_unless($variant->product_id === $product->id, 404);

        $variant->update([
            'sku' => $request->string('sku'),
            'color' => $request->string('color'),
            'color_hex' => $request->string('color_hex'),
            'size' => $request->string('size'),
            'stock' => $request->integer('stock'),
            'price_override' => $request->filled('price_override') ? $request->integer('price_override') : null,
        ]);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Varian diperbarui.');
    }

    public function destroy(Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_unless($variant->product_id === $product->id, 404);

        if (OrderItem::where('product_variant_id', $variant->id)->exists()) {
            return back()->with('error', 'Varian sudah dipakai di riwayat pesanan dan tidak bisa dihapus.');
        }

        $variant->delete();

        return redirect()->route('admin.products.edit', $product)->with('success', 'Varian dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $sizeOrder = ['S', 'M', 'L', 'XL'];

        $product->load([
            'category',
            'images' => fn ($query) => $query->orderBy('sort_order'),
            'variants' => fn ($query) => $query->orderBy('color'),
        ]);

        $variants = $product->variants
            ->sortBy(fn ($variant) => [
                ($rank = array_search($variant->size, $sizeOrder, true)) === false ? 99 : $rank,
                $variant->color,
            ])
            ->values();

        return view('storefront.product', compact('product', 'variants'));
    }
}

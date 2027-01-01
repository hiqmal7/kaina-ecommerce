<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->query('sort', 'latest');

        $products = Product::query()
            ->where('is_active', true)
            ->with(['primaryImage', 'category', 'variants'])
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $like = '%'.$request->string('q').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('slug', 'like', $like));
            })
            ->when($sort === 'price_asc', fn ($query) => $query->orderBy('base_price'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByDesc('base_price'))
            ->when($sort === 'latest', fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('storefront.catalog', compact('products', 'sort'));
    }
}

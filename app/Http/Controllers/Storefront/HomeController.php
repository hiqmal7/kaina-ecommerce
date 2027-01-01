<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->with(['primaryImage', 'category', 'variants'])
            ->latest()
            ->take(8)
            ->get();

        return view('storefront.home', compact('products'));
    }
}

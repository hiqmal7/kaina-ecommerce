<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->withSum('variants', 'stock')
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $like = '%'.$request->string('q').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('slug', 'like', $like));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = Product::create([
            'category_id' => $request->integer('category_id'),
            'name' => $request->string('name'),
            'slug' => $this->generateSlug($request->input('slug') ?: $request->string('name')),
            'description' => $request->input('description'),
            'material_care' => $request->input('material_care'),
            'base_price' => $request->integer('base_price'),
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('image')) {
            $product->images()->create([
                'image_path' => $request->file('image')->store('products', 'public'),
                'sort_order' => 0,
                'is_primary' => true,
            ]);
        }

        return redirect()->route('admin.products.edit', $product)->with('success', 'Produk berhasil dibuat.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product->load([
                'images' => fn ($q) => $q->orderBy('sort_order'),
                'variants' => fn ($q) => $q->withCount('orderItems'),
            ]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update([
            'category_id' => $request->integer('category_id'),
            'name' => $request->string('name'),
            'description' => $request->input('description'),
            'material_care' => $request->input('material_care'),
            'base_price' => $request->integer('base_price'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncImages($request, $product);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $usedInOrders = OrderItem::whereIn(
            'product_variant_id',
            $product->variants()->pluck('id'),
        )->exists();

        if ($usedInOrders) {
            return back()->with('error', 'Produk memiliki riwayat pesanan dan tidak bisa dihapus. Nonaktifkan produk sebagai gantinya.');
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }

    private function syncImages(UpdateProductRequest $request, Product $product): void
    {
        $deleteIds = $request->input('delete_images', []);

        $toDelete = $product->images()->whereIn('id', $deleteIds)->get();

        foreach ($toDelete as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        foreach ($request->file('images', []) as $index => $file) {
            $product->images()->create([
                'image_path' => $file->store('products', 'public'),
                'sort_order' => 100 + $index,
                'is_primary' => false,
            ]);
        }

        foreach ($request->input('sort_orders', []) as $imageId => $sortOrder) {
            $product->images()->where('id', $imageId)->update(['sort_order' => (int) $sortOrder]);
        }

        $primaryId = $request->integer('primary_image_id');

        if ($primaryId && $product->images()->where('id', $primaryId)->exists()) {
            $product->images()->update(['is_primary' => false]);
            $product->images()->where('id', $primaryId)->update(['is_primary' => true]);
        } elseif (! $product->images()->where('is_primary', true)->exists()) {
            $fallback = $product->images()->orderBy('sort_order')->first();
            $fallback?->update(['is_primary' => true]);
        }
    }

    private function generateSlug(string $base): string
    {
        $slug = Str::slug($base);
        $original = $slug;
        $n = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $original.'-'.$n++;
        }

        return $slug;
    }
}

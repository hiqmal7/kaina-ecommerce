<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $overrides = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => $overrides['category_slug'] ?? 'shirts'],
            ['name' => ucfirst($overrides['category_slug'] ?? 'shirts')],
        );

        $product = Product::create([
            'category_id' => $category->id,
            'name' => $overrides['name'] ?? 'Oat Tee',
            'slug' => $overrides['slug'] ?? 'oat-tee',
            'description' => 'Kaos katun premium.',
            'base_price' => $overrides['base_price'] ?? 129000,
            'is_active' => $overrides['is_active'] ?? true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'sku' => strtoupper($overrides['slug'] ?? 'oat-tee').'-S',
            'color' => 'Black',
            'color_hex' => '#111111',
            'size' => 'S',
            'stock' => 5,
        ]);

        return $product;
    }

    public function test_home_renders_active_products(): void
    {
        $this->createProduct();
        $this->createProduct([
            'name' => 'Hidden',
            'slug' => 'hidden',
            'is_active' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Oat Tee')
            ->assertDontSee('Hidden');
    }

    public function test_catalog_renders_with_pagination(): void
    {
        $this->createProduct();

        $this->get('/products')->assertOk()->assertSee('Oat Tee');
    }

    public function test_catalog_filters_by_category(): void
    {
        $this->createProduct();
        $this->createProduct([
            'name' => 'Chino',
            'slug' => 'chino',
            'category_slug' => 'pants',
        ]);

        $this->get('/products?category=pants')
            ->assertOk()
            ->assertSee('Chino')
            ->assertDontSee('Oat Tee');
    }

    public function test_catalog_filters_by_search_keyword(): void
    {
        $this->createProduct();
        $this->createProduct([
            'name' => 'Everyday Chino',
            'slug' => 'everyday-chino',
            'category_slug' => 'pants',
        ]);

        $this->get('/products?q=chino')
            ->assertOk()
            ->assertSee('Everyday Chino')
            ->assertDontSee('Oat Tee');
    }

    public function test_catalog_sorts_by_price(): void
    {
        $this->createProduct();
        $this->createProduct([
            'name' => 'Expensive',
            'slug' => 'expensive',
            'base_price' => 500000,
        ]);

        $response = $this->get('/products?sort=price_asc')->assertOk();

        $this->assertTrue(
            strpos($response->getContent(), 'Oat Tee') < strpos($response->getContent(), 'Expensive')
        );
    }

    public function test_product_detail_renders_by_slug(): void
    {
        $product = $this->createProduct();

        $this->get('/products/'.$product->slug)
            ->assertOk()
            ->assertSee('Oat Tee')
            ->assertSee('Black');
    }

    public function test_inactive_product_returns_404(): void
    {
        $product = $this->createProduct(['is_active' => false]);

        $this->get('/products/'.$product->slug)->assertNotFound();
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/products/tidak-ada')->assertNotFound();
    }
}

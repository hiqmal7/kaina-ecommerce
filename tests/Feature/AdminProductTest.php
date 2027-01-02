<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    private function createCategory(): Category
    {
        return Category::firstOrCreate(
            ['slug' => 'shirts'],
            ['name' => 'Shirts'],
        );
    }

    private function createProduct(): Product
    {
        $product = Product::create([
            'category_id' => $this->createCategory()->id,
            'name' => 'Oat Tee',
            'slug' => 'oat-tee-'.uniqid(),
            'base_price' => 129000,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'sku' => strtoupper(uniqid('SKU-')),
            'color' => 'Black',
            'color_hex' => '#111111',
            'size' => 'S',
            'stock' => 5,
        ]);

        return $product;
    }

    public function test_guest_is_redirected_to_login_on_all_product_routes(): void
    {
        $product = $this->createProduct();

        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/products/create')->assertRedirect('/login');
        $this->post('/admin/products', [])->assertRedirect('/login');
        $this->get("/admin/products/{$product->id}/edit")->assertRedirect('/login');
        $this->put("/admin/products/{$product->id}", [])->assertRedirect('/login');
        $this->delete("/admin/products/{$product->id}")->assertRedirect('/login');
        $this->post("/admin/products/{$product->id}/variants", [])->assertRedirect('/login');
    }

    public function test_customer_gets_403_on_all_product_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = $this->createProduct();
        $variant = $product->variants()->first();

        $this->actingAs($customer)->get('/admin/products')->assertForbidden();
        $this->actingAs($customer)->get('/admin/products/create')->assertForbidden();
        $this->actingAs($customer)->post('/admin/products', [])->assertForbidden();
        $this->actingAs($customer)->get("/admin/products/{$product->id}/edit")->assertForbidden();
        $this->actingAs($customer)->put("/admin/products/{$product->id}", [])->assertForbidden();
        $this->actingAs($customer)->delete("/admin/products/{$product->id}")->assertForbidden();
        $this->actingAs($customer)->post("/admin/products/{$product->id}/variants", [])->assertForbidden();
        $this->actingAs($customer)->patch("/admin/products/{$product->id}/variants/{$variant->id}", [])->assertForbidden();
        $this->actingAs($customer)->delete("/admin/products/{$product->id}/variants/{$variant->id}")->assertForbidden();
    }

    public function test_admin_can_create_product_with_image_and_it_appears_in_storefront(): void
    {
        Storage::fake('public');
        $category = $this->createCategory();

        $response = $this->actingAs($this->admin)->post('/admin/products', [
            'name' => 'Linen Shirt',
            'slug' => '',
            'category_id' => $category->id,
            'description' => 'Linen premium.',
            'material_care' => 'Cuci tangan.',
            'base_price' => 199000,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('linen.jpg', 600, 800),
        ]);

        $product = Product::where('slug', 'linen-shirt')->firstOrFail();
        $response->assertRedirect(route('admin.products.edit', $product));

        $this->assertTrue($product->is_active);

        $image = $product->images()->firstOrFail();
        $this->assertTrue($image->is_primary);
        $this->assertStringStartsWith('products/', $image->image_path);
        Storage::disk('public')->assertExists($image->image_path);

        $this->get('/products')->assertOk()->assertSee('Linen Shirt');
    }

    public function test_slug_is_generated_unique_when_empty(): void
    {
        $this->actingAs($this->admin)->post('/admin/products', [
            'name' => 'Kemeja Linen',
            'category_id' => $this->createCategory()->id,
            'base_price' => 150000,
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', ['slug' => 'kemeja-linen']);

        $this->actingAs($this->admin)->post('/admin/products', [
            'name' => 'Kemeja Linen',
            'category_id' => $this->createCategory()->id,
            'base_price' => 150000,
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', ['slug' => 'kemeja-linen-2']);
    }

    public function test_admin_can_update_product_images_and_fields(): void
    {
        Storage::fake('public');
        $product = $this->createProduct();

        $oldImage = $product->images()->create([
            'image_path' => 'products/old.jpg',
            'sort_order' => 0,
            'is_primary' => true,
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/products/{$product->id}", [
            'name' => 'Oat Tee Premium',
            'category_id' => $product->category_id,
            'description' => 'Update deskripsi.',
            'material_care' => 'Mesin dingin.',
            'base_price' => 149000,
            'is_active' => '1',
            'images' => [UploadedFile::fake()->image('new.jpg', 400, 500)],
            'sort_orders' => [],
            'delete_images' => [$oldImage->id],
        ]);

        $response->assertRedirect(route('admin.products.edit', $product));

        $product->refresh();
        $this->assertSame('Oat Tee Premium', $product->name);
        $this->assertSame(149000, $product->base_price);

        $this->assertDatabaseMissing('product_images', ['id' => $oldImage->id]);

        $newImage = $product->images()->firstOrFail();
        $this->assertStringStartsWith('products/', $newImage->image_path);
        Storage::disk('public')->assertExists($newImage->image_path);
        $this->assertTrue($newImage->is_primary);
    }

    public function test_setting_primary_and_sort_order_works(): void
    {
        Storage::fake('public');
        $product = $this->createProduct();

        $first = $product->images()->create([
            'image_path' => 'products/a.jpg',
            'sort_order' => 0,
            'is_primary' => true,
        ]);
        $second = $product->images()->create([
            'image_path' => 'products/b.jpg',
            'sort_order' => 1,
            'is_primary' => false,
        ]);

        $this->actingAs($this->admin)->put("/admin/products/{$product->id}", [
            'name' => $product->name,
            'category_id' => $product->category_id,
            'base_price' => $product->base_price,
            'is_active' => '1',
            'primary_image_id' => $second->id,
            'sort_orders' => [$second->id => 0, $first->id => 5],
            'delete_images' => [],
        ]);

        $this->assertTrue($second->fresh()->is_primary);
        $this->assertFalse($first->fresh()->is_primary);
        $this->assertSame(0, $second->fresh()->sort_order);
        $this->assertSame(5, $first->fresh()->sort_order);
    }

    public function test_admin_can_manage_variants(): void
    {
        $product = $this->createProduct();

        $this->actingAs($this->admin)->post("/admin/products/{$product->id}/variants", [
            'sku' => 'OAT-BLK-M',
            'color' => 'Black',
            'color_hex' => '#111111',
            'size' => 'M',
            'stock' => 8,
            'price_override' => 139000,
        ])->assertRedirect(route('admin.products.edit', $product));

        $variant = ProductVariant::where('sku', 'OAT-BLK-M')->firstOrFail();
        $this->assertSame(8, $variant->stock);
        $this->assertSame(139000, $variant->price_override);

        $this->actingAs($this->admin)->patch("/admin/products/{$product->id}/variants/{$variant->id}", [
            'sku' => 'OAT-BLK-M',
            'color' => 'Black',
            'color_hex' => '#111111',
            'size' => 'M',
            'stock' => 25,
            'price_override' => null,
        ]);

        $this->assertSame(25, $variant->fresh()->stock);
        $this->assertNull($variant->fresh()->price_override);

        $this->actingAs($this->admin)
            ->delete("/admin/products/{$product->id}/variants/{$variant->id}")
            ->assertRedirect(route('admin.products.edit', $product));

        $this->assertDatabaseMissing('product_variants', ['id' => $variant->id]);
    }

    public function test_duplicate_variant_color_size_is_rejected(): void
    {
        $product = $this->createProduct();

        $this->actingAs($this->admin)->post("/admin/products/{$product->id}/variants", [
            'sku' => 'ANOTHER-SKU',
            'color' => 'Black',
            'color_hex' => '#111111',
            'size' => 'S',
            'stock' => 3,
        ])->assertSessionHasErrors('color');
    }

    public function test_duplicate_sku_is_rejected(): void
    {
        $product = $this->createProduct();
        $existingSku = $product->variants()->first()->sku;

        $this->actingAs($this->admin)->post("/admin/products/{$product->id}/variants", [
            'sku' => $existingSku,
            'color' => 'White',
            'color_hex' => '#FFFFFF',
            'size' => 'L',
            'stock' => 3,
        ])->assertSessionHasErrors('sku');
    }

    public function test_variant_used_in_orders_cannot_be_deleted(): void
    {
        $product = $this->createProduct();
        $variant = $product->variants()->first();

        $order = Order::create([
            'order_number' => 'KNA-20260101-DDDD',
            'user_id' => User::factory()->create()->id,
            'recipient_name' => 'Budi',
            'phone' => '0812',
            'shipping_address' => 'Jl. A',
            'courier' => 'jne',
            'shipping_cost' => 12000,
            'subtotal' => 129000,
            'total_amount' => 141000,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'qty' => 1,
            'unit_price' => 129000,
            'subtotal' => 129000,
        ]);

        $this->actingAs($this->admin)
            ->delete("/admin/products/{$product->id}/variants/{$variant->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id]);
    }

    public function test_product_used_in_orders_cannot_be_deleted(): void
    {
        $product = $this->createProduct();
        $variant = $product->variants()->first();

        $order = Order::create([
            'order_number' => 'KNA-20260101-EEEE',
            'user_id' => User::factory()->create()->id,
            'recipient_name' => 'Budi',
            'phone' => '0812',
            'shipping_address' => 'Jl. A',
            'courier' => 'jne',
            'shipping_cost' => 12000,
            'subtotal' => 129000,
            'total_amount' => 141000,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'qty' => 1,
            'unit_price' => 129000,
            'subtotal' => 129000,
        ]);

        $this->actingAs($this->admin)
            ->delete("/admin/products/{$product->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_admin_can_delete_unused_product(): void
    {
        Storage::fake('public');
        $product = $this->createProduct();

        $image = $product->images()->create([
            'image_path' => 'products/temp.jpg',
            'sort_order' => 0,
            'is_primary' => true,
        ]);

        $this->actingAs($this->admin)
            ->delete("/admin/products/{$product->id}")
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('product_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing('products/temp.jpg');
    }

    public function test_admin_product_index_renders_with_filters(): void
    {
        $this->createProduct();

        $this->actingAs($this->admin)
            ->get('/admin/products')
            ->assertOk()
            ->assertSee('Oat Tee');

        $this->actingAs($this->admin)
            ->get('/admin/products?q=oat')
            ->assertOk()
            ->assertSee('Oat Tee');

        $this->actingAs($this->admin)
            ->get('/admin/products?q=tidak-ada')
            ->assertOk()
            ->assertSee('Belum ada produk.');
    }
}

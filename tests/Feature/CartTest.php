<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private function createVariant(int $stock = 5): ProductVariant
    {
        $category = Category::firstOrCreate(
            ['slug' => 'shirts'],
            ['name' => 'Shirts'],
        );

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Oat Tee',
            'slug' => 'oat-tee',
            'base_price' => 129000,
            'is_active' => true,
        ]);

        return ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'OAT-BLK-S',
            'color' => 'Black',
            'color_hex' => '#111111',
            'size' => 'S',
            'stock' => $stock,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/cart')->assertRedirect('/login');
        $this->post('/cart/items', [])->assertRedirect('/login');
    }

    public function test_cart_page_renders(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant();

        $this->actingAs($user)
            ->post('/cart/items', ['product_variant_id' => $variant->id, 'qty' => 2])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($user)
            ->get('/cart')
            ->assertOk()
            ->assertSee('Oat Tee')
            ->assertSee('Rp 258.000');
    }

    public function test_adding_same_variant_increments_qty(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant();

        $this->actingAs($user)->post('/cart/items', [
            'product_variant_id' => $variant->id,
            'qty' => 2,
        ]);

        $this->actingAs($user)->post('/cart/items', [
            'product_variant_id' => $variant->id,
            'qty' => 1,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_variant_id' => $variant->id,
            'qty' => 3,
        ]);
    }

    public function test_adding_beyond_stock_is_rejected(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant(stock: 3);

        $this->actingAs($user)
            ->post('/cart/items', ['product_variant_id' => $variant->id, 'qty' => 4])
            ->assertSessionHasErrors('qty');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_updating_qty_works(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant();

        $item = $user->cartItems()->create([
            'product_variant_id' => $variant->id,
            'qty' => 1,
        ]);

        $this->actingAs($user)
            ->patch("/cart/items/{$item->id}", ['qty' => 3])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', ['id' => $item->id, 'qty' => 3]);
    }

    public function test_updating_qty_to_zero_is_rejected(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant();

        $item = $user->cartItems()->create([
            'product_variant_id' => $variant->id,
            'qty' => 2,
        ]);

        $this->actingAs($user)
            ->patch("/cart/items/{$item->id}", ['qty' => 0])
            ->assertSessionHasErrors('qty');

        $this->assertDatabaseHas('cart_items', ['id' => $item->id, 'qty' => 2]);
    }

    public function test_updating_other_users_cart_returns_403(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $variant = $this->createVariant();

        $item = $owner->cartItems()->create([
            'product_variant_id' => $variant->id,
            'qty' => 1,
        ]);

        $this->actingAs($intruder)
            ->patch("/cart/items/{$item->id}", ['qty' => 2])
            ->assertForbidden();

        $this->assertDatabaseHas('cart_items', ['id' => $item->id, 'qty' => 1]);
    }

    public function test_deleting_other_users_cart_returns_403(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $variant = $this->createVariant();

        $item = $owner->cartItems()->create([
            'product_variant_id' => $variant->id,
            'qty' => 1,
        ]);

        $this->actingAs($intruder)
            ->delete("/cart/items/{$item->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('cart_items', ['id' => $item->id]);
    }

    public function test_deleting_own_cart_item_works(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant();

        $item = $user->cartItems()->create([
            'product_variant_id' => $variant->id,
            'qty' => 1,
        ]);

        $this->actingAs($user)
            ->delete("/cart/items/{$item->id}")
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }
}

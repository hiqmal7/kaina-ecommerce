<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function createVariant(int $stock = 5, int $basePrice = 129000): ProductVariant
    {
        $category = Category::firstOrCreate(
            ['slug' => 'shirts'],
            ['name' => 'Shirts'],
        );

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Oat Tee',
            'slug' => 'oat-tee-'.uniqid(),
            'base_price' => $basePrice,
            'is_active' => true,
        ]);

        return ProductVariant::create([
            'product_id' => $product->id,
            'sku' => strtoupper(uniqid('SKU-')),
            'color' => 'Black',
            'color_hex' => '#111111',
            'size' => 'S',
            'stock' => $stock,
        ]);
    }

    private function checkoutPayload(): array
    {
        return [
            'recipient_name' => 'Budi',
            'phone' => '081234567890',
            'shipping_address' => 'Jl. Merdeka No. 1, Jakarta',
            'courier' => 'jne',
        ];
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
        $this->post('/checkout', $this->checkoutPayload())->assertRedirect('/login');
    }

    public function test_checkout_page_redirects_to_cart_when_empty(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/checkout')->assertRedirect('/cart');
    }

    public function test_successful_checkout_creates_order_and_clears_cart(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant(stock: 5, basePrice: 100000);

        $user->cartItems()->create([
            'product_variant_id' => $variant->id,
            'qty' => 2,
        ]);

        $response = $this->actingAs($user)->post('/checkout', $this->checkoutPayload());

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame('pending', $order->status);
        $this->assertSame('jne', $order->courier);
        $this->assertSame(200000, $order->subtotal);
        $this->assertSame(12000, $order->shipping_cost);
        $this->assertSame(212000, $order->total_amount);
        $this->assertMatchesRegularExpression('/^KNA-\d{8}-[A-Z0-9]{4}$/', $order->order_number);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'qty' => 2,
            'unit_price' => 100000,
            'subtotal' => 200000,
        ]);

        $this->assertSame(3, $variant->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_checkout_fails_and_rolls_back_when_stock_insufficient(): void
    {
        $user = User::factory()->create();
        $variantA = $this->createVariant(stock: 5, basePrice: 100000);
        $variantB = $this->createVariant(stock: 1, basePrice: 50000);

        $user->cartItems()->create([
            'product_variant_id' => $variantA->id,
            'qty' => 2,
        ]);
        $user->cartItems()->create([
            'product_variant_id' => $variantB->id,
            'qty' => 2,
        ]);

        $this->actingAs($user)
            ->post('/checkout', $this->checkoutPayload())
            ->assertSessionHasErrors('cart');

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $variantA->fresh()->stock);
        $this->assertSame(1, $variantB->fresh()->stock);
        $this->assertSame(2, $user->cartItems()->count());
    }

    public function test_checkout_rejects_invalid_courier(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant();

        $user->cartItems()->create([
            'product_variant_id' => $variant->id,
            'qty' => 1,
        ]);

        $this->actingAs($user)
            ->post('/checkout', [...$this->checkoutPayload(), 'courier' => 'hack'])
            ->assertSessionHasErrors('courier');

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $variant->fresh()->stock);
    }

    public function test_orders_index_shows_own_orders(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        Order::create([
            'order_number' => 'KNA-20260101-AAAA',
            'user_id' => $user->id,
            'recipient_name' => 'Budi',
            'phone' => '0812',
            'shipping_address' => 'Jl. A',
            'courier' => 'jne',
            'shipping_cost' => 12000,
            'subtotal' => 100000,
            'total_amount' => 112000,
            'status' => 'pending',
        ]);

        Order::create([
            'order_number' => 'KNA-20260101-BBBB',
            'user_id' => $other->id,
            'recipient_name' => 'Other',
            'phone' => '0813',
            'shipping_address' => 'Jl. B',
            'courier' => 'jne',
            'shipping_cost' => 12000,
            'subtotal' => 50000,
            'total_amount' => 62000,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->get('/orders')
            ->assertOk()
            ->assertSee('KNA-20260101-AAAA')
            ->assertDontSee('KNA-20260101-BBBB');
    }

    public function test_order_detail_forbidden_for_other_user(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $order = Order::create([
            'order_number' => 'KNA-20260101-CCCC',
            'user_id' => $owner->id,
            'recipient_name' => 'Budi',
            'phone' => '0812',
            'shipping_address' => 'Jl. A',
            'courier' => 'jne',
            'shipping_cost' => 12000,
            'subtotal' => 100000,
            'total_amount' => 112000,
            'status' => 'pending',
        ]);

        $this->actingAs($intruder)
            ->get("/orders/{$order->order_number}")
            ->assertForbidden();

        $this->actingAs($owner)
            ->get("/orders/{$order->order_number}")
            ->assertOk()
            ->assertSee('KNA-20260101-CCCC');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get("/orders/{$order->order_number}")
            ->assertOk();
    }
}

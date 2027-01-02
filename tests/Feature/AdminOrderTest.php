<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    private function createOrder(string $status, int $stock = 8, int $qty = 2): array
    {
        $category = Category::firstOrCreate(['slug' => 'shirts'], ['name' => 'Shirts']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Oat Tee',
            'slug' => 'oat-tee-'.uniqid(),
            'base_price' => 100000,
            'is_active' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => strtoupper(uniqid('SKU-')),
            'color' => 'Black',
            'color_hex' => '#111111',
            'size' => 'S',
            'stock' => $stock,
        ]);

        $order = Order::create([
            'order_number' => 'KNA-'.now()->format('Ymd').'-'.Str::upper(Str::random(4)),
            'user_id' => User::factory()->create()->id,
            'recipient_name' => 'Budi',
            'phone' => '0812',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'courier' => 'jne',
            'shipping_cost' => 12000,
            'subtotal' => 100000 * $qty,
            'total_amount' => 100000 * $qty + 12000,
            'status' => $status,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'qty' => $qty,
            'unit_price' => 100000,
            'subtotal' => 100000 * $qty,
        ]);

        return [$order, $variant];
    }

    public function test_guest_is_redirected_to_login_on_order_routes(): void
    {
        [$order] = $this->createOrder('pending');

        $this->get('/admin/orders')->assertRedirect('/login');
        $this->get("/admin/orders/{$order->id}")->assertRedirect('/login');
        $this->patch("/admin/orders/{$order->id}/status", [])->assertRedirect('/login');
    }

    public function test_customer_gets_403_on_order_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        [$order] = $this->createOrder('pending');

        $this->actingAs($customer)->get('/admin/orders')->assertForbidden();
        $this->actingAs($customer)->get("/admin/orders/{$order->id}")->assertForbidden();
        $this->actingAs($customer)->patch("/admin/orders/{$order->id}/status", ['status' => 'paid'])->assertForbidden();
    }

    public function test_index_filters_by_status_and_searches_order_number(): void
    {
        [$pending] = $this->createOrder('pending');
        [$paid] = $this->createOrder('paid');

        $this->actingAs($this->admin)
            ->get('/admin/orders?status=pending')
            ->assertOk()
            ->assertSee($pending->order_number)
            ->assertDontSee($paid->order_number);

        $this->actingAs($this->admin)
            ->get('/admin/orders?q='.$paid->order_number)
            ->assertOk()
            ->assertSee($paid->order_number)
            ->assertDontSee($pending->order_number);
    }

    public function test_show_displays_order_detail(): void
    {
        [$order] = $this->createOrder('pending');

        $this->actingAs($this->admin)
            ->get("/admin/orders/{$order->id}")
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Jl. Merdeka No. 1')
            ->assertSee('Oat Tee');
    }

    public function test_valid_transitions_progress_through_lifecycle(): void
    {
        [$order] = $this->createOrder('pending');

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'paid'])
            ->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->paid_at);

        $paidAt = $order->paid_at;

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'paid'])
            ->assertSessionHasErrors('status');

        $this->assertTrue($paidAt->equalTo($order->fresh()->paid_at));

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'processing']);

        $this->assertSame('processing', $order->fresh()->status);

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/status", [
                'status' => 'shipped',
                'tracking_number' => 'JNE0012345',
            ]);

        $order->refresh();
        $this->assertSame('shipped', $order->status);
        $this->assertSame('JNE0012345', $order->tracking_number);
    }

    public function test_tracking_number_required_when_shipping(): void
    {
        [$order] = $this->createOrder('processing');

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'shipped'])
            ->assertSessionHasErrors('tracking_number');

        $this->assertSame('processing', $order->fresh()->status);
    }

    public function test_invalid_transition_is_rejected(): void
    {
        [$shipped] = $this->createOrder('shipped');

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$shipped->id}/status", ['status' => 'pending'])
            ->assertSessionHasErrors('status');

        $this->assertSame('shipped', $shipped->fresh()->status);

        [$cancelled] = $this->createOrder('cancelled');

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$cancelled->id}/status", ['status' => 'paid'])
            ->assertSessionHasErrors('status');

        $this->assertSame('cancelled', $cancelled->fresh()->status);
    }

    public function test_cancel_restores_stock_exactly_once(): void
    {
        [$order, $variant] = $this->createOrder('processing', stock: 8, qty: 2);

        $this->assertSame(8, $variant->fresh()->stock);

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'cancelled'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $variant->fresh()->stock);

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'cancelled'])
            ->assertSessionHasErrors('status');

        $this->assertSame(10, $variant->fresh()->stock);
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_cancel_from_pending_and_paid_also_restores_stock(): void
    {
        [$pending, $variantA] = $this->createOrder('pending', stock: 4, qty: 1);
        [$paid, $variantB] = $this->createOrder('paid', stock: 4, qty: 1);

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$pending->id}/status", ['status' => 'cancelled']);

        $this->assertSame(5, $variantA->fresh()->stock);

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$paid->id}/status", ['status' => 'cancelled']);

        $this->assertSame(5, $variantB->fresh()->stock);
    }

    public function test_shipped_order_cannot_be_cancelled(): void
    {
        [$shipped, $variant] = $this->createOrder('shipped', stock: 6, qty: 2);

        $this->actingAs($this->admin)
            ->patch("/admin/orders/{$shipped->id}/status", ['status' => 'cancelled'])
            ->assertSessionHasErrors('status');

        $this->assertSame(6, $variant->fresh()->stock);
    }
}

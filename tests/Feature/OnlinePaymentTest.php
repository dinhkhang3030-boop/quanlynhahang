<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnlinePaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $staff;

    private User $admin;

    private Table $table;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create(['role' => 'user']);
        $this->staff = User::factory()->create(['role' => 'staff']);
        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->table = Table::create([
            'name' => 'Bàn VIP 01',
            'capacity' => 4,
            'status' => 'available',
        ]);

        $this->product = Product::create([
            'name' => 'Vịt Quay Bắc Kinh',
            'sku' => 'VQBK01',
            'price' => 350000,
            'stock' => 20,
            'stock_status' => 'in_stock',
            'is_visible' => true,
        ]);
    }

    public function test_customer_can_place_order_with_online_payment_and_redirects_to_invoice(): void
    {
        $tomorrow = Carbon::tomorrow();
        $date = $tomorrow->format('Y-m-d');

        $response = $this->actingAs($this->customer)->post(route('customer.reservations.store'), [
            'order_type' => 'dine-in',
            'table_id' => $this->table->id,
            'reservation_date' => $date,
            'reservation_time' => '18:30',
            'guest_count' => 2,
            'payment_method' => 'online',
            'items' => [
                $this->product->id => 2,
            ],
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('online', $order->payment_method);
        $this->assertEquals('unpaid', $order->payment_status);
        $this->assertEquals(700000, (int) $order->total_amount);
        $this->assertStringContainsString('TAMTHANH HD', $order->formatted_payment_code);

        $response->assertRedirect(route('customer.orders.payment', $order->id));
    }

    public function test_customer_can_view_invoice_page_with_momo_qr(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'total_amount' => 350000,
            'status' => 'pending',
            'payment_method' => 'online',
            'payment_status' => 'unpaid',
            'payment_code' => 'TAMTHANH HD0099',
        ]);

        $response = $this->actingAs($this->customer)->get(route('customer.orders.payment', $order->id));
        $response->assertStatus(200);
        $response->assertSee('TAMTHANH HD0099');
        $response->assertSee('Thanh Toán MoMo');
        $response->assertSee('Tôi đã thanh toán');
    }

    public function test_customer_can_notify_paid_and_status_changes_to_pending_confirmation(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'total_amount' => 350000,
            'status' => 'pending',
            'payment_method' => 'online',
            'payment_status' => 'unpaid',
            'payment_code' => 'TAMTHANH HD0088',
        ]);

        $response = $this->actingAs($this->customer)->post(route('customer.orders.notify-paid', $order->id));
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('pending_confirmation', $order->payment_status);
    }

    public function test_staff_can_view_orders_and_confirm_payment(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'total_amount' => 500000,
            'status' => 'pending',
            'payment_method' => 'online',
            'payment_status' => 'pending_confirmation',
            'payment_code' => 'TAMTHANH HD0077',
        ]);

        // Staff visits index
        $indexResponse = $this->actingAs($this->staff)->get(route('staff.orders.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('TAMTHANH HD0077');
        $indexResponse->assertSee('Chờ xác nhận');

        // Staff confirms payment
        $confirmResponse = $this->actingAs($this->staff)->post(route('staff.orders.confirm-payment', $order->id));
        $confirmResponse->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals($this->staff->id, $order->confirmed_by);
        $this->assertNotNull($order->confirmed_at);
    }

    public function test_staff_can_reject_payment_with_reason(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'total_amount' => 500000,
            'status' => 'pending',
            'payment_method' => 'online',
            'payment_status' => 'pending_confirmation',
            'payment_code' => 'TAMTHANH HD0066',
        ]);

        $response = $this->actingAs($this->staff)->post(route('staff.orders.reject-payment', $order->id), [
            'reason' => 'Nội dung chuyển khoản chưa đúng mã đối soát.',
        ]);

        $response->assertSessionHas('error');

        $order->refresh();
        $this->assertEquals('rejected', $order->payment_status);
        $this->assertEquals('Nội dung chuyển khoản chưa đúng mã đối soát.', $order->payment_note);
    }

    public function test_staff_can_create_order_at_counter(): void
    {
        $response = $this->actingAs($this->staff)->post(route('staff.orders.store'), [
            'order_type' => 'dine-in',
            'table_id' => $this->table->id,
            'customer_type' => 'guest',
            'guest_name' => 'Anh Nam',
            'guest_phone' => '0901234567',
            'payment_method' => 'online',
            'items' => [
                $this->product->id => 1,
            ],
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('online', $order->payment_method);
        $this->assertEquals(350000, (int) $order->total_amount);
        $this->assertStringContainsString('TAMTHANH HD', $order->formatted_payment_code);

        $response->assertRedirect(route('staff.orders.show', $order->id));
    }

    public function test_admin_can_view_and_backup_confirm_order(): void
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'total_amount' => 450000,
            'status' => 'pending',
            'payment_method' => 'online',
            'payment_status' => 'pending_confirmation',
            'payment_code' => 'TAMTHANH HD0055',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.orders.index'));
        $response->assertStatus(200);
        $response->assertSee('TAMTHANH HD0055');

        // Admin confirms payment
        $confirmResponse = $this->actingAs($this->admin)->post(route('admin.orders.confirm-payment', $order->id));
        $confirmResponse->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals($this->admin->id, $order->confirmed_by);
    }
}

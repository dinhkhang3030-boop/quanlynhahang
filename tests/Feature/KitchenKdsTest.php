<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KitchenKdsTest extends TestCase
{
    use RefreshDatabase;

    public function test_chef_can_view_kitchen_kds_board_with_columns_and_vietnamese_time(): void
    {
        $chef = User::factory()->create(['role' => 'chef']);
        $customer = User::factory()->create(['name' => 'Nguyễn Văn A']);
        $table = Table::create(['name' => 'Bàn 5', 'capacity' => 4, 'status' => 'available']);

        $product = Product::create([
            'name' => 'Súp cua nấm tuyết',
            'sku' => 'SUP-CUA-01',
            'category' => 'Khai vị',
            'price' => 120000,
            'stock' => 20,
            'stock_status' => 'in_stock',
            'is_visible' => true,
        ]);

        $reservation = Reservation::create([
            'user_id' => $customer->id,
            'table_id' => $table->id,
            'reservation_time' => Carbon::now(),
            'guest_count' => 2,
            'status' => 'confirmed',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'reservation_id' => $reservation->id,
            'total_amount' => 120000,
            'status' => 'pending',
            'created_at' => Carbon::now()->subMinutes(15),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $product->id,
            'quantity' => 1,
            'price' => 120000,
        ]);

        $response = $this->actingAs($chef)->get(route('chef.kitchen.index'));

        $response->assertStatus(200);
        $response->assertSee('Thời Khoá Biểu Nấu Ăn');
        $response->assertSee('Tuần trước');
        $response->assertSee('Tuần sau');
        $response->assertSee('Hôm nay');
        $response->assertSee('đơn nấu');
        $response->assertSee('Súp cua nấm tuyết');
        $response->assertSee('Bàn 5');
        // Relative time in Vietnamese
        $response->assertSee('trước');
    }

    public function test_chef_can_update_order_status_to_preparing_and_completed(): void
    {
        $chef = User::factory()->create(['role' => 'chef']);
        $customer = User::factory()->create();

        $order = Order::create([
            'user_id' => $customer->id,
            'total_amount' => 50000,
            'status' => 'pending',
        ]);

        // Start preparing
        $response = $this->actingAs($chef)->patch(route('chef.kitchen.update_status', $order), [
            'status' => 'preparing',
        ]);

        $response->assertRedirect();
        $this->assertEquals('preparing', $order->fresh()->status);

        // Mark as completed
        $response = $this->actingAs($chef)->patch(route('chef.kitchen.update_status', $order), [
            'status' => 'completed',
        ]);

        $response->assertRedirect();
        $this->assertEquals('completed', $order->fresh()->status);
    }
}

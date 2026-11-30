<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_ordering_more_than_warehouse_stock_fails_with_insufficient_stock_error(): void
    {
        $user = User::factory()->create();
        $table = Table::create([
            'name' => 'Bàn 1',
            'capacity' => 4,
            'status' => 'available',
        ]);

        $product = Product::create([
            'name' => 'Vịt quay Bắc Kinh',
            'sku' => 'VIT-QUAY-01',
            'category' => 'Món chính',
            'price' => 350000,
            'stock' => 5, // Kho chỉ có 5
            'stock_status' => 'in_stock',
            'is_visible' => true,
        ]);

        $response = $this->actingAs($user)->post(route('customer.reservations.store'), [
            'order_type' => 'dine-in',
            'table_id' => $table->id,
            'reservation_date' => Carbon::tomorrow()->format('Y-m-d'),
            'reservation_time' => '18:00',
            'guest_count' => 2,
            'items' => [
                $product->id => 10, // Khách đặt 10 -> quá tồn kho (5)
            ],
        ]);

        $response->assertSessionHasErrors('items');
        $errors = session('errors')->get('items');
        $this->assertStringContainsString('số lượng không đủ', $errors[0]);

        // Đảm bảo kho không bị trừ
        $product->refresh();
        $this->assertEquals(5, $product->stock);

        // Đảm bảo không tạo đơn hàng
        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);
    }

    public function test_ordering_within_warehouse_stock_succeeds_and_decrements_stock(): void
    {
        $user = User::factory()->create();
        $table = Table::create([
            'name' => 'Bàn 2',
            'capacity' => 4,
            'status' => 'available',
        ]);

        $product = Product::create([
            'name' => 'Súp vi cá',
            'sku' => 'SUP-VICA-01',
            'category' => 'Khai vị',
            'price' => 200000,
            'stock' => 10,
            'stock_status' => 'in_stock',
            'is_visible' => true,
        ]);

        $response = $this->actingAs($user)->post(route('customer.reservations.store'), [
            'order_type' => 'dine-in',
            'table_id' => $table->id,
            'reservation_date' => Carbon::tomorrow()->format('Y-m-d'),
            'reservation_time' => '19:00',
            'guest_count' => 2,
            'items' => [
                $product->id => 3, // Khách đặt 3 <= 10
            ],
        ]);

        $response->assertRedirect(route('customer.reservations.index'));
        $response->assertSessionHas('success');

        // Tồn kho phải giảm từ 10 xuống 7
        $product->refresh();
        $this->assertEquals(7, $product->stock);

        // Đơn hàng được tạo thành công
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_amount' => 600000,
        ]);
    }
}

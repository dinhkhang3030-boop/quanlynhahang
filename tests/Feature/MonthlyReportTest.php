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

class MonthlyReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_monthly_report(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $chef = User::factory()->create(['role' => 'chef']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($staff)->get(route('admin.reports.monthly'))->assertForbidden();
        $this->actingAs($chef)->get(route('admin.reports.monthly'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.reports.monthly'))->assertForbidden();
        $this->get(route('admin.reports.monthly'))->assertForbidden();
    }

    public function test_admin_can_view_monthly_report_with_completed_tables_and_kitchen_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['name' => 'Trần Văn B']);
        $table = Table::create(['name' => 'Bàn VIP 01', 'capacity' => 6, 'status' => 'available']);

        $product = Product::create([
            'name' => 'Vịt quay Bắc Kinh',
            'sku' => 'VIT-01',
            'category' => 'Món chính',
            'price' => 350000,
            'stock' => 10,
            'stock_status' => 'in_stock',
            'is_visible' => true,
        ]);

        $reservation = Reservation::create([
            'user_id' => $customer->id,
            'table_id' => $table->id,
            'reservation_time' => Carbon::create(2026, 11, 15, 18, 30),
            'guest_count' => 4,
            'status' => 'completed',
            'note' => 'Khách VIP',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'reservation_id' => $reservation->id,
            'total_amount' => 700000,
            'status' => 'completed',
            'created_at' => Carbon::create(2026, 11, 15, 18, 45),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $product->id,
            'quantity' => 2,
            'price' => 350000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.monthly', ['month' => 11, 'year' => 2026]));

        $response->assertOk();
        $response->assertSee('Báo Cáo Tổng Hợp Tháng 11/2026');
        $response->assertSee('Bàn VIP 01');
        $response->assertSee('Trần Văn B');
        $response->assertSee('Vịt quay Bắc Kinh');
        $response->assertSee('Xuất file Excel');
    }

    public function test_admin_can_export_monthly_report_to_excel_with_two_worksheets(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['name' => 'Lê Thị C']);
        $table = Table::create(['name' => 'Bàn 02', 'capacity' => 2, 'status' => 'available']);

        $product = Product::create([
            'name' => 'Há cảo tôm tươi',
            'sku' => 'DIM-01',
            'category' => 'Dimsum',
            'price' => 85000,
            'stock' => 50,
            'stock_status' => 'in_stock',
            'is_visible' => true,
        ]);

        $reservation = Reservation::create([
            'user_id' => $customer->id,
            'table_id' => $table->id,
            'reservation_time' => Carbon::create(2026, 11, 10, 12, 0),
            'guest_count' => 2,
            'status' => 'completed',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'reservation_id' => $reservation->id,
            'total_amount' => 170000,
            'status' => 'completed',
            'created_at' => Carbon::create(2026, 11, 10, 12, 10),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $product->id,
            'quantity' => 2,
            'price' => 85000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.monthly.export', ['month' => 11, 'year' => 2026]));

        $response->assertOk();
        $response->assertHeader('Content-Disposition', 'attachment; filename=Bao_cao_thang_11_2026.xls');

        $content = $response->streamedContent();
        $this->assertStringContainsString('ss:Name="Bàn hoàn thành (Nhân viên)"', $content);
        $this->assertStringContainsString('ss:Name="Đơn đã nấu (Bếp)"', $content);
        $this->assertStringContainsString('Bàn 02', $content);
        $this->assertStringContainsString('Há cảo tôm tươi', $content);
    }
}

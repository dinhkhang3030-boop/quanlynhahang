<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\Product;
use App\Models\Table;
use App\Models\User;
use App\Services\GeminiService;
use App\Services\RestaurantQueryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Mockery;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1: Trang /chatbot mở thành công (status 200)
     */
    public function test_chatbot_page_loads_successfully(): void
    {
        $response = $this->get(route('chatbot'));
        $response->assertStatus(200);
        $response->assertSee('Trợ lý');
    }

    /**
     * Test 2: Gửi câu hỏi thành công và nhận phản hồi từ Gemini (Mock)
     */
    public function test_send_message_returns_reply(): void
    {
        $mock = Mockery::mock(GeminiService::class);
        $mock->shouldReceive('chat')
            ->once()
            ->andReturn('Chào bạn, mình có thể giúp gì cho bạn?');
        $this->app->instance(GeminiService::class, $mock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Xin chào!',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'reply' => 'Chào bạn, mình có thể giúp gì cho bạn?',
            ]);
    }

    /**
     * Test 3: Validation không cho phép gửi tin nhắn rỗng
     */
    public function test_empty_message_returns_validation_error(): void
    {
        $response = $this->postJson(route('chatbot.send'), [
            'message' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    /**
     * Test 4: Validation giới hạn độ dài tin nhắn (tối đa 1000 ký tự)
     */
    public function test_message_exceeding_max_characters_returns_validation_error(): void
    {
        $response = $this->postJson(route('chatbot.send'), [
            'message' => str_repeat('a', 1001),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    /**
     * Test 5: Lưu lịch sử chat vào bảng chat_messages gắn với user_id khi đã đăng nhập
     */
    public function test_message_is_saved_in_database_with_user_id(): void
    {
        $user = User::factory()->create();

        $mock = Mockery::mock(GeminiService::class);
        $mock->shouldReceive('chat')->andReturn('Phản hồi cho thành viên');
        $this->app->instance(GeminiService::class, $mock);

        $this->actingAs($user)->postJson(route('chatbot.send'), [
            'message' => 'Tôi muốn đặt bàn tối nay',
        ]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $user->id,
            'role' => 'user',
            'message' => 'Tôi muốn đặt bàn tối nay',
        ]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $user->id,
            'role' => 'model',
            'message' => 'Phản hồi cho thành viên',
        ]);
    }

    /**
     * Test 6: Lưu lịch sử chat cho khách vãng lai (guest) với session_id
     */
    public function test_guest_message_is_saved_with_session_id(): void
    {
        $mock = Mockery::mock(GeminiService::class);
        $mock->shouldReceive('chat')->andReturn('Phản hồi cho khách');
        $this->app->instance(GeminiService::class, $mock);

        $this->postJson(route('chatbot.send'), [
            'message' => 'Menu có những món gì?',
        ]);

        $this->assertDatabaseHas('chat_messages', [
            'role' => 'user',
            'message' => 'Menu có những món gì?',
        ]);
    }

    /**
     * Test 7: Reset lịch sử chat hoạt động chuẩn xác
     */
    public function test_reset_clears_chat_history(): void
    {
        $user = User::factory()->create();

        ChatMessage::create([
            'user_id' => $user->id,
            'role' => 'user',
            'message' => 'Tin nhắn cũ',
        ]);

        $response = $this->actingAs($user)->postJson(route('chatbot.reset'));
        $response->assertStatus(200)->assertJson(['ok' => true]);

        $this->assertDatabaseMissing('chat_messages', [
            'user_id' => $user->id,
            'message' => 'Tin nhắn cũ',
        ]);
    }

    /**
     * Test 8: Nút chat nổi (@include chatbot-widget) xuất hiện trên các trang layout chung
     */
    public function test_floating_chat_widget_is_present_on_welcome_page(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('floating-chatbot-container');
        $response->assertSee('chatbot-toggle-btn');
    }

    /**
     * Test 9: Hàm truy vấn an toàn timSanPham lọc đúng theo giá tối đa
     */
    public function test_restaurant_query_service_filters_by_max_price(): void
    {
        Product::create([
            'name' => 'Trà chanh',
            'sku' => 'TC01',
            'category' => 'Đồ uống',
            'price' => 12000,
            'is_visible' => true,
        ]);

        Product::create([
            'name' => 'Bò dát vàng',
            'sku' => 'BDV01',
            'category' => 'Món chính',
            'price' => 500000,
            'is_visible' => true,
        ]);

        $queryService = app(RestaurantQueryService::class);
        $results = $queryService->timSanPham(15000);

        $this->assertNotEmpty($results);
        $this->assertCount(1, $results);
        $this->assertEquals('Trà chanh', $results->first()->name);
        $this->assertLessThanOrEqual(15000, $results->first()->price);
    }

    /**
     * Test 10: Chatbot trả về hình ảnh chính xác của món ăn khi hỏi về đồ ăn
     */
    public function test_chatbot_returns_dish_images_when_asking_about_food(): void
    {
        $product = Product::create([
            'name' => 'Súp cua nấm tuyết',
            'sku' => 'SC01',
            'category' => 'Khai vị',
            'price' => 120000,
            'primary_image' => 'products/sup_cua.jpg',
            'is_visible' => true,
            'stock_status' => 'in_stock',
        ]);

        $mock = Mockery::mock(GeminiService::class);
        $mock->shouldReceive('chat')
            ->once()
            ->andReturn('Dạ quán có món Súp cua nấm tuyết giá 120.000đ rất ngon ạ.');
        $this->app->instance(GeminiService::class, $mock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Quán có món súp cua nấm tuyết không?',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'reply',
                'dishes' => [
                    '*' => ['id', 'name', 'price', 'category', 'image_url', 'url'],
                ],
            ]);

        $dishes = $response->json('dishes');
        $this->assertNotEmpty($dishes);
        $this->assertEquals($product->id, $dishes[0]['id']);
        $this->assertEquals('Súp cua nấm tuyết', $dishes[0]['name']);
        $this->assertEquals($product->image_url, $dishes[0]['image_url']);
    }

    /**
     * Test 11: Chatbot gợi ý danh sách món kèm ảnh gốc khi hỏi về mune / menu
     */
    public function test_chatbot_returns_dish_images_when_asking_about_menu_or_mune(): void
    {
        Product::create([
            'name' => 'Vịt quay Bắc Kinh',
            'sku' => 'VQ01',
            'category' => 'Đồ ăn',
            'price' => 350000,
            'primary_image' => 'products/vit_quay.jpg',
            'is_visible' => true,
            'stock_status' => 'in_stock',
        ]);

        $mock = Mockery::mock(GeminiService::class);
        $mock->shouldReceive('chat')
            ->once()
            ->andReturn('Dạ mời bạn xem thực đơn nhà hàng Tam Thanh ạ.');
        $this->app->instance(GeminiService::class, $mock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Cho mình xem mune quán',
        ]);

        $response->assertStatus(200);
        $dishes = $response->json('dishes');
        $this->assertNotEmpty($dishes);
        $this->assertEquals('Vịt quay Bắc Kinh', $dishes[0]['name']);
    }

    /**
     * Test 12: Chatbot không trả về món ăn khi câu hỏi không liên quan đến ẩm thực / menu
     */
    public function test_chatbot_does_not_return_dishes_for_non_food_inquiry(): void
    {
        $mock = Mockery::mock(GeminiService::class);
        $mock->shouldReceive('chat')
            ->once()
            ->andReturn('Nhà hàng mở cửa từ 8:00 đến 22:00 tất cả các ngày trong tuần ạ.');
        $this->app->instance(GeminiService::class, $mock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Nhà hàng mở cửa mấy giờ?',
        ]);

        $response->assertStatus(200);
        $dishes = $response->json('dishes');
        $this->assertEmpty($dishes);
    }

    /**
     * Test 13: GeminiService tự động chuyển sang key dự phòng khi key đầu tiên bị hết hạn mức (429)
     */
    public function test_gemini_service_rotates_to_next_key_on_rate_limit(): void
    {
        config(['services.gemini.key' => 'KEY_PRIMARY,KEY_BACKUP']);

        Http::fake([
            '*' => function (Request $request) {
                if ($request->header('x-goog-api-key')[0] === 'KEY_PRIMARY') {
                    return Http::response([
                        'error' => ['message' => 'Resource has been exhausted (rate limit)'],
                    ], 429);
                }

                if ($request->header('x-goog-api-key')[0] === 'KEY_BACKUP') {
                    return Http::response([
                        'candidates' => [
                            ['content' => ['parts' => [['text' => 'Phản hồi thành công từ key dự phòng!']]]],
                        ],
                    ], 200);
                }

                return Http::response([], 500);
            },
        ]);

        $service = app(GeminiService::class);
        $reply = $service->chat([], 'Xin chào quán');

        $this->assertEquals('Phản hồi thành công từ key dự phòng!', $reply);
    }

    /**
     * Test 14: Chatbot không hiển thị hình ảnh món ăn khi chào hỏi hoặc hỏi câu không liên quan
     * ngay cả khi câu chào của bot có chứa các từ như "thực đơn", "món ngon"
     */
    public function test_chatbot_does_not_return_dishes_on_greeting_with_polite_menu_words(): void
    {
        Product::create([
            'name' => 'Súp cua nấm tuyết',
            'sku' => 'SC01',
            'category' => 'Khai vị',
            'price' => 120000,
            'primary_image' => 'products/sup_cua.jpg',
            'is_visible' => true,
            'stock_status' => 'in_stock',
        ]);

        Product::create([
            'name' => 'Gà hấp lá chanh',
            'sku' => 'GA01',
            'category' => 'Đồ ăn',
            'price' => 250000,
            'primary_image' => 'products/ga_hap.jpg',
            'is_visible' => true,
            'stock_status' => 'in_stock',
        ]);

        $mock = Mockery::mock(GeminiService::class);
        $mock->shouldReceive('chat')
            ->once()
            ->andReturn('Chào bạn! Chào mừng bạn đến với Nhà Hàng Đặt Món. Mình có thể hỗ trợ bạn xem thực đơn, chọn món ngon hay hướng dẫn đặt bàn trực tuyến như thế nào ạ?');
        $this->app->instance(GeminiService::class, $mock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Xin chào',
        ]);

        $response->assertStatus(200);
        $dishes = $response->json('dishes');
        $this->assertEmpty($dishes, 'Không được hiển thị hình ảnh món ăn khi khách chỉ chào hỏi');
    }

    /**
     * Test 15: Chatbot trả về dữ liệu đặt bàn đầy đủ khi người dùng cung cấp thông tin đặt bàn
     */
    public function test_chatbot_returns_reservation_data_when_booking_info_confirmed(): void
    {
        $table = Table::create([
            'name' => 'Bàn 3',
            'capacity' => 4,
            'status' => 'available',
        ]);

        $mock = Mockery::mock(GeminiService::class);
        $mock->shouldReceive('chat')
            ->once()
            ->andReturn("Dạ em đã ghi nhận thông tin đặt bàn của anh/chị: Ngày 17/11/2026, lúc 19:00, 4 người tại Bàn 3.\n[RESERVATION_DATA:{\"date\":\"2026-11-17\",\"time\":\"19:00\",\"guests\":4,\"note\":\"gần cửa sổ\",\"table_id\":{$table->id}}]");
        $this->app->instance(GeminiService::class, $mock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Tôi muốn đặt bàn ngày mai lúc 7h tối cho 4 người ngồi gần cửa sổ',
        ]);

        $response->assertStatus(200);
        $reservation = $response->json('reservation');
        $this->assertNotNull($reservation);
        $this->assertEquals('2026-11-17', $reservation['date']);
        $this->assertEquals('19:00', $reservation['time']);
        $this->assertEquals(4, $reservation['guests']);
        $this->assertEquals('gần cửa sổ', $reservation['note']);
        $this->assertEquals($table->id, $reservation['table_id']);

        // Phản hồi hiển thị cho người dùng không còn chứa thẻ kỹ thuật
        $reply = $response->json('reply');
        $this->assertStringNotContainsString('[RESERVATION_DATA', $reply);

        // Không hiển thị hình ảnh món ăn khi đặt bàn
        $this->assertEmpty($response->json('dishes'));
    }
}

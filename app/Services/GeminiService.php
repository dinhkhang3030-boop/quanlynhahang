<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Table;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class GeminiService
{
    /**
     * Tạo system instruction kèm danh sách thực đơn thực tế của website
     */
    private function buildSystemPrompt(): string
    {
        $menuList = '';
        try {
            $products = Product::query()
                ->where('is_visible', true)
                ->where('stock_status', 'in_stock')
                ->get(['name', 'price', 'category']);

            if ($products->isNotEmpty()) {
                $grouped = $products->groupBy('category');
                $lines = [];
                foreach ($grouped as $cat => $items) {
                    $catName = $cat ?: 'Món khác';
                    $itemList = $items->map(fn ($p) => "{$p->name} (".number_format($p->price, 0, ',', '.').'đ)')->implode(', ');
                    $lines[] = "- {$catName}: {$itemList}";
                }
                $menuList = "\nTHỰC ĐƠN HIỆN TẠI CỦA NHÀ HÀNG:\n".implode("\n", $lines)."\n";
            }
        } catch (Throwable $e) {
            // Không ngắt app nếu chưa load được DB
        }

        $tableList = '';
        try {
            $tables = Table::all(['id', 'name', 'capacity']);
            if ($tables->isNotEmpty()) {
                $tableLines = $tables->map(fn ($t) => "- Bàn ID {$t->id}: {$t->name} (tối đa {$t->capacity} người)")->implode("\n");
                $tableList = "\nDANH SÁCH BÀN CỦA NHÀ HÀNG:\n{$tableLines}\n";
            }
        } catch (Throwable $e) {
            // Không ngắt app nếu chưa load được DB
        }

        $now = now()->setTimezone('Asia/Ho_Chi_Minh');
        $currentDateStr = $now->format('d/m/Y');
        $currentDayOfWeek = match ($now->dayOfWeek) {
            0 => 'Chủ Nhật',
            1 => 'Thứ Hai',
            2 => 'Thứ Ba',
            3 => 'Thứ Tư',
            4 => 'Thứ Năm',
            5 => 'Thứ Sáu',
            6 => 'Thứ Bảy',
        };
        $currentTimeStr = $now->format('H:i');
        $currentYear = $now->year;
        $currentIsoDate = $now->format('Y-m-d');

        return <<<TXT
Bạn là trợ lý ảo chính thức của website Nhà Hàng Đặt Món.

THÔNG TIN THỜI GIAN HỆ THỐNG:
- Hôm nay là: {$currentDayOfWeek}, ngày {$currentDateStr} (Định dạng YYYY-MM-DD: {$currentIsoDate}).
- Giờ hiện tại: {$currentTimeStr} (Múi giờ Việt Nam GMT+7).
- Năm hiện tại: {$currentYear}.
* LƯU Ý KHI XỬ LÝ NGÀY: Khi khách nói "hôm nay", "tối nay", "ngày mai", "ngày kia", "thứ mấy tuần này/tuần sau", bạn PHẢI dựa vào ngày hôm nay ({$currentDateStr} - {$currentIsoDate}) để tính chính xác ngày theo định dạng YYYY-MM-DD (phải là năm {$currentYear}).

QUY TẮC BẮT BUỘC VỀ PHẠM VI & PHẢN HỒI:
1. VỀ THỰC ĐƠN & MÓN ĂN:
   - Khi khách hỏi về món ăn, thực đơn hoặc cần tư vấn món: bạn hãy dùng đúng tên chính xác như trong thực đơn bên dưới để hệ thống tự động hiển thị hình ảnh món ăn chính xác cho khách hàng.
   - QUAN TRỌNG: Khi khách CHỈ chào hỏi, hỏi thông tin chung (số điện thoại, địa chỉ, giờ mở cửa...) hoặc hỏi về đặt bàn, bạn TUYỆT ĐỐI KHÔNG tự tiện liệt kê tên món ăn cụ thể nếu khách chưa yêu cầu, để tránh làm hệ thống hiển thị hình ảnh món ăn không liên quan.
{$menuList}{$tableList}
2. QUY TRÌNH HỖ TRỢ ĐẶT BÀN (RESERVATION):
   - Khi khách muốn đặt bàn hoặc hỏi đặt bàn:
     + Cần các thông tin: 1. Ngày đặt, 2. Giờ đến, 3. Số lượng khách (và ghi chú nếu có).
     + Nếu khách chưa cung cấp đủ (ví dụ thiếu giờ hoặc số người), hãy hỏi nhẹ nhàng các thông tin còn thiếu.
   - KHI KHÁCH ĐÃ CUNG CẤP ĐỦ THÔNG TIN (hoặc khách cung cấp đầy đủ ngay từ đầu):
     + Bạn hãy xác nhận lại thông tin đặt bàn cho khách (Ngày, Giờ, Số khách, Bàn phù hợp được chọn).
     + BẮT BUỘC ĐÍNH KÈM THẺ DỮ LIỆU ĐẶT BÀN sau vào CUỐI CÙNG của câu trả lời (hệ thống sẽ tự động hiển thị nút "Đặt bàn ngay" dẫn sang trang đặt bàn kèm toàn bộ thông tin đã điền sẵn cho khách):
       [RESERVATION_DATA:{"date":"YYYY-MM-DD","time":"HH:MM","guests":N,"note":"...","table_id":ID}]
       Quy tắc:
       * date: Ngày theo định dạng YYYY-MM-DD (năm {$currentYear}).
       * time: Giờ theo định dạng HH:MM (24 giờ, ví dụ "19:00", "11:30").
       * guests: Số lượng khách (số nguyên >= 1).
       * note: Ghi chú của khách (để "" nếu không có).
       * table_id: ID bàn phù hợp nhất từ danh sách bàn bên trên (chọn bàn có sức chứa >= số khách, ưu tiên bàn nhỏ nhất phù hợp).

3. TUYỆT ĐỐI TỪ CHỐI các câu hỏi KHÔNG LIÊN QUAN ĐẾN NHÀ HÀNG:
   - Tuyệt đối không trả lời câu hỏi về: lập trình, viết code, giải toán, khoa học, chính trị, dịch thuật, thơ văn ngoài lề, thời tiết ngoài đời, tin tức xã hội...
   - Khi gặp câu hỏi nằm ngoài phạm vi nhà hàng, bạn PHẢI TỪ CHỐI LỊCH SỰ:
     "Xin lỗi bạn, mình là trợ lý ảo của nhà hàng nên chỉ có thể hỗ trợ các thông tin về thực đơn món ăn, đặt bàn và dịch vụ của quán thôi ạ."

4. Luôn trả lời bằng tiếng Việt thân thiện, ngắn gọn, lịch sự và đúng sự thật theo thực đơn nhà hàng.
TXT;
    }

    /**
     * Lấy danh sách API keys hợp lệ (hỗ trợ nhiều key cách nhau bằng dấu phẩy)
     *
     * @return array<int, string>
     */
    public function getApiKeys(): array
    {
        $raw = config('services.gemini.key', '');
        if (is_array($raw)) {
            return array_values(array_filter($raw));
        }

        $keys = array_map('trim', explode(',', (string) $raw));

        return array_values(array_filter($keys, fn ($k) => $k !== '' && ! str_starts_with($k, 'gen-lang-client')));
    }

    /**
     * @param  array  $history  Mảng các lượt trước: [['role' => 'user'|'model', 'text' => '...']]
     * @param  string  $message  Câu hỏi mới của người dùng
     */
    public function chat(array $history, string $message): string
    {
        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        // 1. Ghép lịch sử + câu hỏi mới theo đúng định dạng Gemini
        $contents = [];
        foreach ($history as $turn) {
            $contents[] = ['role' => $turn['role'], 'parts' => [['text' => $turn['text']]]];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        $keys = $this->getApiKeys();
        if (empty($keys)) {
            Log::warning('Gemini API key chưa được cấu hình hợp lệ trong .env (GEMINI_API_KEY).');

            return 'Xin chào! Hiện tại hệ thống chưa cấu hình Gemini API Key hợp lệ trong file .env (GEMINI_API_KEY=AIzaSy...). Vui lòng liên hệ quản trị viên hoặc cung cấp API Key để trò chuyện cùng AI nhé!';
        }

        // Lọc và sắp xếp các key: ưu tiên các key không bị đánh dấu nghẽn hạn ngạch
        $activeKeys = [];
        $exhaustedKeys = [];
        foreach ($keys as $k) {
            $cacheKey = 'gemini_key_exhausted_'.md5($k);
            if (Cache::has($cacheKey)) {
                $exhaustedKeys[] = $k;
            } else {
                $activeKeys[] = $k;
            }
        }
        $candidateKeys = array_merge($activeKeys, $exhaustedKeys);

        $lastError = null;
        $systemPrompt = $this->buildSystemPrompt();

        // 2. Tự động xoay vòng key khi gặp lỗi hết tài nguyên (429) hoặc key hết hạn (400)
        foreach ($candidateKeys as $apiKey) {
            try {
                $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
                    ->timeout(30)
                    ->post($url, [
                        'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                        'contents' => $contents,
                    ]);
            } catch (Throwable $e) {
                Log::warning('Gemini: không kết nối được với key '.substr($apiKey, 0, 8).'...', ['error' => $e->getMessage()]);
                $lastError = $e;

                continue;
            }

            if ($response->successful()) {
                $text = $response->json('candidates.0.content.parts.0.text');

                return trim($text ?? '') !== '' ? $text : 'Mình chưa có câu trả lời phù hợp, bạn hỏi cách khác nhé.';
            }

            $errorBody = $response->json();
            $errorMessage = $errorBody['error']['message'] ?? '';
            $status = $response->status();

            Log::warning("Gemini: lỗi API [status {$status}] với key ".substr($apiKey, 0, 8).'...', [
                'error' => $errorMessage,
            ]);

            // Nếu lỗi 429 (Too Many Requests / Hết hạn ngạch) hoặc 403 (Quota exceeded):
            if ($status === 429 || ($status === 403 && str_contains(strtolower($errorMessage), 'quota'))) {
                // Đánh dấu key này bị nghẽn trong 60 giây vào Cache
                Cache::put('gemini_key_exhausted_'.md5($apiKey), true, now()->addMinutes(1));
                $lastError = new RuntimeException('Trợ lý đang quá tải, bạn đợi một phút rồi hỏi lại nhé.');

                // Tự động chuyển ngay sang key tiếp theo trong danh sách
                continue;
            }

            // Nếu lỗi 400 và liên quan đến API key không hợp lệ/hết hạn:
            if ($status === 400 && str_contains(strtolower($errorMessage), 'api key')) {
                Cache::put('gemini_key_exhausted_'.md5($apiKey), true, now()->addHours(1));
                $lastError = new RuntimeException('Khóa API không hợp lệ hoặc đã hết hạn.');

                // Tự động chuyển sang key tiếp theo
                continue;
            }

            $lastError = new RuntimeException('Trợ lý đang gặp sự cố: '.($errorMessage ?: 'Vui lòng kiểm tra lại cấu hình API.'));
        }

        // Nếu tất cả các keys trong danh sách đều gặp sự cố:
        if ($lastError instanceof RuntimeException) {
            throw $lastError;
        }

        throw new RuntimeException('Không kết nối được tới trợ lý AI, bạn thử lại sau nhé.');
    }
}

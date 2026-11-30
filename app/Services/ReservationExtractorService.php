<?php

namespace App\Services;

use App\Models\Table;
use Carbon\Carbon;
use Throwable;

class ReservationExtractorService
{
    /**
     * Trích xuất thông tin đặt bàn từ câu trả lời của AI hoặc văn bản chat.
     * AI sẽ nhúng tag [RESERVATION_DATA:{...}] vào cuối câu trả lời khi xác nhận đặt bàn.
     *
     * @return array<string, mixed>|null Trả về array thông tin đặt bàn hoặc null nếu không có
     */
    public function extractFromReply(string $reply, ?string $userMessage = null): ?array
    {
        $data = null;

        // 1. Tìm tag đặc biệt [RESERVATION_DATA:{...}] trong câu trả lời
        if (preg_match('/\[RESERVATION_DATA:(\{.*?\})\]/s', $reply, $matches)) {
            try {
                $data = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);
            } catch (Throwable) {
                $data = null;
            }
        }

        // 2. Nếu không có tag nhưng văn bản có thông tin đặt bàn rõ ràng từ AI
        if (! $data) {
            $data = $this->tryExtractFromText($reply, $userMessage);
        }

        if (! $data) {
            return null;
        }

        $rawDate = $data['date'] ?? null;
        $rawTime = $data['time'] ?? null;
        $guests = (int) ($data['guests'] ?? 2);
        $note = $data['note'] ?? '';
        $tableId = isset($data['table_id']) ? (int) $data['table_id'] : null;

        if (! $rawDate || ! $rawTime) {
            return null;
        }

        $date = $this->normalizeDate((string) $rawDate);
        $time = $this->normalizeTime((string) $rawTime);

        if (! $date || ! $time) {
            return null;
        }

        // Nếu AI không chọn bàn hoặc table_id không tồn tại trong DB:
        if (! $tableId || ! Table::where('id', $tableId)->exists()) {
            $suitable = $this->findSuitableTable($guests);
            if ($suitable) {
                $tableId = $suitable;
            }
        }

        return [
            'date' => $date,
            'time' => $time,
            'guests' => max(1, $guests),
            'note' => $note,
            'table_id' => $tableId,
        ];
    }

    /**
     * Chuẩn hóa ngày về YYYY-MM-DD và đảm bảo năm >= năm hiện tại
     */
    public function normalizeDate(string $date): ?string
    {
        $date = trim($date);
        $currentYear = (int) date('Y');

        // YYYY-MM-DD
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $date, $m)) {
            $year = (int) $m[1];
            if ($year < $currentYear) {
                $year = $currentYear;
            }

            return sprintf('%04d-%02d-%02d', $year, (int) $m[2], (int) $m[3]);
        }

        // DD/MM/YYYY hoặc DD-MM-YYYY
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $date, $m)) {
            $year = (int) $m[3];
            if ($year < $currentYear) {
                $year = $currentYear;
            }

            return sprintf('%04d-%02d-%02d', $year, (int) $m[2], (int) $m[1]);
        }

        // DD/MM (không có năm -> dùng năm hiện tại)
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $date, $m)) {
            return sprintf('%04d-%02d-%02d', $currentYear, (int) $m[2], (int) $m[1]);
        }

        try {
            $carbon = Carbon::parse($date);
            $year = $carbon->year < $currentYear ? $currentYear : $carbon->year;

            return sprintf('%04d-%02d-%02d', $year, $carbon->month, $carbon->day);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Chuẩn hóa giờ về HH:MM (24 giờ)
     */
    public function normalizeTime(string $time): ?string
    {
        $time = trim($time);

        if (preg_match('/^(\d{1,2}):(\d{2})$/', $time, $m)) {
            return sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
        }

        if (preg_match('/^(\d{1,2})(?:h|:)?(\d{2})?\s*(sáng|chiều|tối)?/iu', $time, $m)) {
            $h = (int) $m[1];
            $min = isset($m[2]) && $m[2] !== '' ? (int) $m[2] : 0;
            $period = mb_strtolower($m[3] ?? '', 'UTF-8');
            if (($period === 'chiều' || $period === 'tối') && $h < 12) {
                $h += 12;
            }

            return sprintf('%02d:%02d', $h, $min);
        }

        try {
            return Carbon::parse($time)->format('H:i');
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Thử trích xuất ngày, giờ, số người từ văn bản tự nhiên khi AI quên gắn tag
     */
    private function tryExtractFromText(string $reply, ?string $userMessage = null): ?array
    {
        $combined = $reply.' '.($userMessage ?? '');
        $combinedLower = mb_strtolower($combined, 'UTF-8');

        // Chỉ thử trích xuất nếu có ý định đặt bàn
        if (! str_contains($combinedLower, 'đặt bàn') && ! str_contains($combinedLower, 'dat ban') && ! str_contains($combinedLower, 'xác nhận')) {
            return null;
        }

        // Tìm số khách: ví dụ "4 người", "2 khách"
        $guests = null;
        if (preg_match('/(\d+)\s*(?:người|khách)/u', $combined, $m)) {
            $guests = (int) $m[1];
        }

        // Tìm giờ: ví dụ "19:00", "7h tối", "18h30"
        $time = null;
        if (preg_match('/(?:lúc\s*)?(\d{1,2}[:h]\d{2}|\d{1,2}\s*(?:h|giờ)(?:\s*(?:sáng|chiều|tối))?)/u', $combined, $m)) {
            $time = $m[1];
        }

        // Tìm ngày
        $date = null;
        if (preg_match('/ngày\s*(\d{1,2}[\/\-]\d{1,2}(?:[\/\-]\d{2,4})?)/u', $combined, $m)) {
            $date = $m[1];
        } elseif (str_contains($combinedLower, 'ngày mai') || str_contains($combinedLower, 'ngay mai')) {
            $date = now()->setTimezone('Asia/Ho_Chi_Minh')->addDay()->format('Y-m-d');
        } elseif (str_contains($combinedLower, 'hôm nay') || str_contains($combinedLower, 'hom nay')) {
            $date = now()->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d');
        }

        if ($date && $time && $guests) {
            return [
                'date' => $date,
                'time' => $time,
                'guests' => $guests,
                'note' => '',
                'table_id' => null,
            ];
        }

        return null;
    }

    /**
     * Tìm bàn phù hợp nhất cho số khách (sức chứa >= số khách, ưu tiên bàn nhỏ nhất).
     */
    private function findSuitableTable(int $guests): ?int
    {
        try {
            $table = Table::where('capacity', '>=', $guests)
                ->orderBy('capacity')
                ->first();

            return $table?->id;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Xóa tag [RESERVATION_DATA:...] ra khỏi reply để hiển thị cho người dùng.
     */
    public function cleanReply(string $reply): string
    {
        return trim(preg_replace('/\s*\[RESERVATION_DATA:\{.*?\}\]\s*/s', '', $reply));
    }

    /**
     * Kiểm tra xem câu hỏi/câu trả lời có liên quan đến đặt bàn không.
     */
    public function hasReservationIntent(string $userMessage, string $botReply): bool
    {
        $keywords = [
            'đặt bàn', 'dat ban', 'book', 'reservation', 'đặt chỗ', 'dat cho',
            'giữ bàn', 'giu ban', 'đặt trước', 'dat truoc',
        ];

        $combined = mb_strtolower($userMessage, 'UTF-8');

        foreach ($keywords as $kw) {
            if (str_contains($combined, $kw)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Kiểm tra xem phản hồi có đề cập tới món ăn không.
     * Sử dụng các từ khóa chung để quyết định.
     */
    public function hasDishMention(string $text): bool
    {
        $keywords = [
            'món', 'đồ ăn', 'thức ăn', 'đồ uống', 'đồ', 'món ăn', 'các món', 'thực đơn', 'đặt món',
        ];
        $lower = mb_strtolower($text, 'UTF-8');
        foreach ($keywords as $kw) {
            if (str_contains($lower, $kw)) {
                return true;
            }
        }

        return false;
    }
}

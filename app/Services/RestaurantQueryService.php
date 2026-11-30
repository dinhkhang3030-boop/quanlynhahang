<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class RestaurantQueryService
{
    /**
     * Hàm truy vấn tìm món ăn / sản phẩm theo mức giá tối đa (chuẩn bị cho Function Calling)
     *
     * @param  float  $giaToiDa  Mức giá cao nhất (VND)
     * @param  int  $limit  Số lượng món tối đa trả về
     */
    public function timSanPham(float $giaToiDa, int $limit = 5): Collection
    {
        return Product::query()
            ->where('is_visible', true)
            ->where('price', '<=', $giaToiDa)
            ->orderBy('price', 'asc')
            ->take($limit)
            ->get(['id', 'name', 'price', 'category', 'short_description', 'stock_status']);
    }

    /**
     * Hàm truy vấn tìm món ăn theo từ khóa hoặc danh mục
     *
     * @param  string  $tuKhoa  Từ khóa tìm kiếm (tên món, danh mục...)
     * @param  int  $limit  Số lượng món trả về
     */
    public function timKiemMonAn(string $tuKhoa, int $limit = 5): Collection
    {
        $tuKhoa = trim($tuKhoa);

        return Product::query()
            ->where('is_visible', true)
            ->where(function ($query) use ($tuKhoa) {
                $query->where('name', 'like', "%{$tuKhoa}%")
                    ->orWhere('category', 'like', "%{$tuKhoa}%")
                    ->orWhere('short_description', 'like', "%{$tuKhoa}%");
            })
            ->take($limit)
            ->get(['id', 'name', 'price', 'category', 'short_description']);
    }

    /**
     * Hàm lấy danh sách món bán chạy / món nổi bật trong thực đơn
     */
    public function layMonNoiBat(int $limit = 5): Collection
    {
        return Product::query()
            ->where('is_visible', true)
            ->where('stock_status', 'in_stock')
            ->orderBy('price', 'desc')
            ->take($limit)
            ->get(['id', 'name', 'price', 'category', 'short_description']);
    }

    /**
     * Tìm danh sách món ăn từ thực đơn liên quan đến câu hỏi hoặc phản hồi từ bot.
     * Chỉ hiển thị khi có món ăn cụ thể được nhắc đến, hoặc khách hàng chủ động yêu cầu xem thực đơn/gợi ý món.
     * Tuyệt đối không hiển thị hình ảnh món ăn khi chào hỏi, hỏi liên hệ hoặc đặt bàn.
     *
     * @param  string  $userMessage  Câu hỏi của khách
     * @param  string|null  $botReply  Câu trả lời từ trợ lý
     * @param  int  $limit  Số lượng món tối đa hiển thị (mặc định 15)
     * @return array<int, array<string, mixed>>
     */
    public function timMonLienQuan(string $userMessage, ?string $botReply = null, int $limit = 15): array
    {
        $userLower = trim(mb_strtolower($userMessage, 'UTF-8'));
        $replyLower = trim(mb_strtolower($botReply ?? '', 'UTF-8'));
        $combinedText = $userLower.' '.$replyLower;

        // Nhận diện khách hàng có CHỦ ĐỘNG yêu cầu xem thực đơn / gợi ý món ăn không
        $menuIntentKeywords = [
            'thực đơn', 'thuc don', 'menu', 'mune', 'món ăn', 'mon an',
            'ăn gì', 'an gi', 'uống gì', 'uong gi', 'món hot', 'mon hot',
            'món ngon', 'mon ngon', 'gợi ý món', 'goi y mon', 'tư vấn món', 'tu van mon',
            'quán có món gì', 'quan co mon gi', 'có món gì', 'co mon gi', 'danh sách món',
            'gợi ý thực đơn', 'đặt món', 'chọn món', 'order',
        ];

        $userWantsMenu = false;
        if ($userLower !== '') {
            foreach ($menuIntentKeywords as $kw) {
                if (str_contains($userLower, $kw)) {
                    $userWantsMenu = true;
                    break;
                }
            }
        }

        // Lấy tất cả món ăn đang hiển thị trên menu
        $products = Product::query()
            ->where('is_visible', true)
            ->get(['id', 'name', 'price', 'category', 'primary_image', 'short_description', 'stock_status']);

        if ($products->isEmpty()) {
            return [];
        }

        $scores = [];
        $hasDirectNameMatch = false;

        foreach ($products as $p) {
            $pNameLower = mb_strtolower($p->name, 'UTF-8');
            // Tên đã lược bỏ phần trong ngoặc, ví dụ: "Gỏi ngó sen tôm thịt (kèm phồng tôm)" -> "gỏi ngó sen tôm thịt"
            $cleanName = trim(preg_replace('/\s*\(.*?\)/u', '', $pNameLower));
            $score = 0;

            // 1. Khớp chính xác tên món trong câu trả lời bot hoặc câu hỏi khách
            if ($replyLower !== '' && (str_contains($replyLower, $pNameLower) || ($cleanName !== '' && str_contains($replyLower, $cleanName)))) {
                $score += 60;
                $hasDirectNameMatch = true;
            }
            if ($userLower !== '' && (str_contains($userLower, $pNameLower) || ($cleanName !== '' && str_contains($userLower, $cleanName)))) {
                $score += 50;
                $hasDirectNameMatch = true;
            }

            // 2. Khớp cụm từ đặc trưng của món (bỏ qua các cụm từ chung chung)
            $words = array_values(array_filter(explode(' ', $cleanName), fn ($w) => mb_strlen($w, 'UTF-8') >= 2));
            if (count($words) >= 2) {
                for ($i = 0; $i < count($words) - 1; $i++) {
                    $pair = $words[$i].' '.$words[$i + 1];
                    $commonPairs = ['đồ ăn', 'nước uống', 'thực đơn', 'món ăn', 'nhà hàng', 'đặt món', 'chọn món', 'món ngon'];
                    if (! in_array($pair, $commonPairs, true) && str_contains($combinedText, $pair)) {
                        $score += 25;
                        $hasDirectNameMatch = true;
                    }
                }
            } elseif (count($words) === 1 && mb_strlen($words[0], 'UTF-8') >= 3) {
                // Tên món chỉ có 1 từ đặc trưng (ví dụ "bone")
                if (str_contains($combinedText, $words[0])) {
                    $score += 40;
                    $hasDirectNameMatch = true;
                }
            }

            // 3. Khớp danh mục món ăn (chỉ khi KHÁCH HỎI trực tiếp tới danh mục)
            if ($userLower !== '' && $p->category) {
                $catLower = mb_strtolower($p->category, 'UTF-8');
                if (str_contains($userLower, $catLower)) {
                    $score += 15;
                }
            }

            // 4. Khớp các loại thực phẩm cụ thể khi khách hỏi (lẩu, súp, gỏi, gà, bò, vịt, cá, tôm, chè, bia, hải sản)
            $foodTypes = ['lẩu', 'súp', 'gỏi', 'gà', 'bò', 'vịt', 'cá', 'tôm', 'chè', 'bia', 'hải sản'];
            if ($userLower !== '') {
                foreach ($foodTypes as $type) {
                    if (preg_match('/(?:\s|^)'.preg_quote($type, '/').'(?:\s|[,\.\?!]|$)/u', $userLower) && str_contains($pNameLower, $type)) {
                        $score += 20;
                    }
                }
            }

            if ($score > 0) {
                $scores[$p->id] = $score;
            }
        }

        // Nếu không có tên món cụ thể nào được nhắc tới VÀ khách cũng không yêu cầu xem thực đơn:
        // TUYỆT ĐỐI không trả về món ăn (đặc biệt khi chào hỏi, hỏi thông tin chung, đặt bàn)
        if (! $hasDirectNameMatch && ! $userWantsMenu) {
            return [];
        }

        // Nếu có món có điểm phù hợp, sắp xếp ưu tiên theo thứ tự xuất hiện trong câu trả lời bot
        $selected = collect();
        if (! empty($scores)) {
            $productMap = $products->keyBy('id');
            $sortedIds = array_keys($scores);

            usort($sortedIds, function ($aId, $bId) use ($scores, $productMap, $replyLower) {
                $pA = $productMap[$aId] ?? null;
                $pB = $productMap[$bId] ?? null;

                $cleanA = $pA ? trim(preg_replace('/\s*\(.*?\)/u', '', mb_strtolower($pA->name, 'UTF-8'))) : '';
                $cleanB = $pB ? trim(preg_replace('/\s*\(.*?\)/u', '', mb_strtolower($pB->name, 'UTF-8'))) : '';

                $posA = ($replyLower !== '' && $cleanA !== '') ? mb_strpos($replyLower, $cleanA) : false;
                $posB = ($replyLower !== '' && $cleanB !== '') ? mb_strpos($replyLower, $cleanB) : false;

                if ($posA !== false && $posB !== false) {
                    return $posA <=> $posB;
                }
                if ($posA !== false) {
                    return -1;
                }
                if ($posB !== false) {
                    return 1;
                }

                return $scores[$bId] <=> $scores[$aId];
            });

            $topIds = array_slice($sortedIds, 0, $limit);
            foreach ($topIds as $id) {
                if (isset($productMap[$id])) {
                    $selected->push($productMap[$id]);
                }
            }
        }

        // CHỈ KHI KHÁCH HÀNG CHỦ ĐỘNG YÊU CẦU XEM THỰC ĐƠN / GỢI Ý MÓN mà chưa nhắc tên món cụ thể:
        // Mới hiển thị các món nổi bật đại diện cho từng danh mục
        if ($selected->isEmpty() && $userWantsMenu) {
            $grouped = $products->where('stock_status', 'in_stock')->groupBy('category');
            foreach ($grouped as $catItems) {
                if ($catItems->isNotEmpty()) {
                    $selected->push($catItems->first());
                }
                if ($selected->count() >= $limit) {
                    break;
                }
            }

            if ($selected->isEmpty()) {
                $selected = $products->take($limit);
            }
        }

        // Định dạng dữ liệu trả về, giữ nguyên URL hình ảnh gốc của menu
        return $selected->map(function (Product $p) {
            $fallback = 'https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop';
            $imageUrl = $p->image_url ?: $fallback;

            return [
                'id' => $p->id,
                'name' => $p->name,
                'price' => number_format($p->price, 0, ',', '.').' ₫',
                'raw_price' => (float) $p->price,
                'category' => $p->category ?: 'Món ngon',
                'image_url' => $imageUrl,
                'url' => route('customer.menu.show', $p->id),
            ];
        })->values()->all();
    }
}

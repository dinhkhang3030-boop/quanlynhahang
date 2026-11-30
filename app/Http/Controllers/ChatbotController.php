<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Services\GeminiService;
use App\Services\ReservationExtractorService;
use App\Services\RestaurantQueryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class ChatbotController extends Controller
{
    public function __construct(
        protected RestaurantQueryService $queryService,
        protected ReservationExtractorService $reservationExtractor
    ) {}

    /**
     * Hiển thị trang chat hoặc trả về lịch sử tin nhắn
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'messages' => $this->getChatHistoryForUserOrSession($request),
            ]);
        }

        return view('chatbot');
    }

    /**
     * Nhận câu hỏi, gọi Gemini, lưu tin nhắn vào chat_messages, trả JSON
     */
    public function send(Request $request, GeminiService $gemini)
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
        ], [
            'message.required' => 'Bạn chưa nhập câu hỏi.',
            'message.max' => 'Câu hỏi tối đa 1000 ký tự.',
        ]);

        $userId = Auth::id();
        $sessionId = $request->session()->getId();

        // Lấy 10 tin nhắn gần nhất từ DB để làm ngữ cảnh
        $previousMessages = ChatMessage::query()
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->when(! $userId, fn ($query) => $query->where('session_id', $sessionId))
            ->latest('id')
            ->take(10)
            ->get()
            ->reverse();

        $history = [];
        foreach ($previousMessages as $msg) {
            $history[] = [
                'role' => $msg->role,
                'text' => $msg->message,
            ];
        }

        try {
            $rawReply = $gemini->chat($history, $data['message']);
        } catch (RuntimeException $e) {
            return response()->json(['reply' => $e->getMessage()], 503);
        }

        // Trích xuất thông tin đặt bàn từ reply của AI hoặc nội dung người dùng cung cấp
        $reservationData = $this->reservationExtractor->extractFromReply($rawReply, $data['message']);

        // Xóa tag kỹ thuật khỏi reply trước khi lưu và hiển thị
        $reply = $this->reservationExtractor->cleanReply($rawReply);

        // Lấy danh sách món ăn liên quan (chỉ hiển thị khi có món cụ thể hoặc khách chủ động hỏi thực đơn)
        $dishes = $this->queryService->timMonLienQuan($data['message'], $reply);

        // Lưu câu hỏi của người dùng vào DB (gắn với user_id hoặc session_id)
        ChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'role' => 'user',
            'message' => $data['message'],
        ]);

        // Lưu câu trả lời của AI vào DB
        ChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'role' => 'model',
            'message' => $reply,
        ]);

        return response()->json([
            'reply' => $reply,
            'dishes' => $dishes,
            'reservation' => $reservationData,
        ]);
    }

    /**
     * Xóa lịch sử chat của user hiện tại hoặc session hiện tại
     */
    public function reset(Request $request)
    {
        $userId = Auth::id();
        $sessionId = $request->session()->getId();

        ChatMessage::query()
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->when(! $userId, fn ($query) => $query->where('session_id', $sessionId))
            ->delete();

        session()->forget('chat_history');

        return response()->json(['ok' => true]);
    }

    /**
     * Helper lấy lịch sử chat
     */
    private function getChatHistoryForUserOrSession(Request $request): array
    {
        $userId = Auth::id();
        $sessionId = $request->session()->getId();

        $messages = ChatMessage::query()
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->when(! $userId, fn ($query) => $query->where('session_id', $sessionId))
            ->orderBy('id', 'asc')
            ->take(30)
            ->get(['role', 'message', 'created_at']);

        return $messages->map(function ($msg) {
            $dishes = [];
            $reservation = null;
            if ($msg->role === 'model') {
                $dishes = $this->queryService->timMonLienQuan('', $msg->message);
                $reservation = $this->reservationExtractor->extractFromReply($msg->message);
            }

            return [
                'role' => $msg->role,
                'message' => $msg->message,
                'created_at' => $msg->created_at,
                'dishes' => $dishes,
                'reservation' => $reservation,
            ];
        })->toArray();
    }
}

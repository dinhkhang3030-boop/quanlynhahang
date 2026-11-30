<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('payment_status', 'all');
        $search = $request->input('search');

        $query = Order::with(['user', 'reservation.table', 'confirmedByUser']);

        if ($status !== 'all') {
            $query->where('payment_status', $status);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('payment_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->orderByRaw("CASE WHEN payment_status = 'pending_confirmation' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Order::count(),
            'pending_confirmation' => Order::where('payment_status', 'pending_confirmation')->count(),
            'unpaid' => Order::where('payment_status', 'unpaid')->count(),
            'paid' => Order::where('payment_status', 'paid')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts', 'status', 'search'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'reservation.table', 'items.product', 'confirmedByUser']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Quản trị viên xác nhận thanh toán dự phòng khi cần
     */
    public function confirmPayment(Request $request, Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'status' => in_array($order->status, ['pending', 'cancelled']) ? 'paid' : $order->status,
            'confirmed_by' => Auth::id(),
            'confirmed_at' => now(),
            'payment_note' => $request->input('note', 'Admin xác nhận thanh toán dự phòng.'),
        ]);

        if ($order->reservation && $order->reservation->status === 'pending') {
            $order->reservation->update(['status' => 'confirmed']);
        }

        return back()->with('success', "Quản trị viên đã xác nhận thanh toán thành công cho đơn #{$order->id} (Mã: {$order->formatted_payment_code})!");
    }

    /**
     * Quản trị viên từ chối / hủy thanh toán dự phòng
     */
    public function rejectPayment(Request $request, Order $order)
    {
        $reason = $request->input('reason', 'Admin từ chối xác nhận (chưa nhận được tiền).');

        $order->update([
            'payment_status' => 'rejected',
            'payment_note' => $reason,
        ]);

        return back()->with('error', "Đã từ chối xác nhận đơn #{$order->id}!");
    }
}

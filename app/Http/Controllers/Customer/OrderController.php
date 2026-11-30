<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Hiển thị trang hoá đơn và mã QR thanh toán MoMo cho khách hàng
     */
    public function payment(Order $order)
    {
        // Cho phép chủ đơn hàng, nhân viên hoặc quản trị viên xem
        if ($order->user_id !== Auth::id() && ! Auth::user()->hasRole('admin', 'staff')) {
            abort(403, 'Bạn không có quyền xem hóa đơn này.');
        }

        $order->load(['items.product', 'reservation.table', 'confirmedByUser', 'user']);

        return view('customer.orders.payment', compact('order'));
    }

    /**
     * Khách hàng bấm "Tôi đã thanh toán"
     */
    public function notifyPaid(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id() && ! Auth::user()->hasRole('admin', 'staff')) {
            abort(403, 'Bạn không có quyền thao tác trên hóa đơn này.');
        }

        if ($order->payment_status === 'paid') {
            return back()->with('info', 'Hóa đơn này đã được xác nhận thanh toán rồi.');
        }

        $order->update([
            'payment_status' => 'pending_confirmation',
            'payment_method' => $order->payment_method ?: 'online',
        ]);

        return back()->with('success', 'Đã ghi nhận thanh toán! Trạng thái chuyển sang "Chờ xác nhận". Nhân viên sẽ đối soát và xác nhận ngay.');
    }
}

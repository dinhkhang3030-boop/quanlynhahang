<?php

namespace App\Http\Controllers\Chef;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('vi');

        $dateQuery = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $startDate = Carbon::parse($dateQuery);
        $endDate = $startDate->copy()->addDays(6);

        // Fetch all orders for the 7-day period
        $allOrders = Order::with(['items.product', 'reservation.user', 'reservation.table', 'user'])
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereHas('reservation', function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('reservation_time', [$startDate->copy()->startOfDay(), $endDate->copy()->endOfDay()]);
                })->orWhere(function ($q) use ($startDate, $endDate) {
                    $q->whereNull('reservation_id')
                        ->whereBetween('created_at', [$startDate->copy()->startOfDay(), $endDate->copy()->endOfDay()]);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Prepare 7 days data
        $scheduleDays = [];
        for ($i = 0; $i < 7; $i++) {
            $current = $startDate->copy()->addDays($i);
            $dateString = $current->format('Y-m-d');

            $dayOrders = $allOrders->filter(function ($order) use ($dateString) {
                $orderDate = $order->reservation
                    ? Carbon::parse($order->reservation->reservation_time)->format('Y-m-d')
                    : Carbon::parse($order->created_at)->format('Y-m-d');

                return $orderDate === $dateString;
            })->values();

            $scheduleDays[] = [
                'date' => $dateString,
                'dayName' => $current->isToday() ? 'Hôm nay' : $current->locale('vi')->isoFormat('dddd'),
                'dayNumber' => $current->format('d/m'),
                'orders' => $dayOrders,
            ];
        }

        return view('chef.kitchen.index', compact('scheduleDays', 'startDate', 'endDate'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,completed',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Đã cập nhật trạng thái món ăn!');
    }
}

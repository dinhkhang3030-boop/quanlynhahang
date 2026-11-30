<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Reservation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $todayReservations = 0;
        $activeProducts = 0;
        $estimatedRevenue = 0;

        $activeReservationsStaff = 0;
        $dishesToPrepare = 0;

        if ($user && $user->role === 'admin') {
            $todayReservations = Reservation::whereDate('reservation_time', Carbon::today())->count();
            $activeProducts = Product::where('is_visible', true)->where('stock_status', '!=', 'out_of_stock')->count();
            $estimatedRevenue = Order::where('status', 'paid')->sum('total_amount');
        } elseif ($user && $user->role === 'staff') {
            $activeReservationsStaff = Reservation::whereDate('reservation_time', Carbon::today())
                ->whereNotIn('status', ['cancelled'])->count();

            $dishesToPrepare = OrderItem::whereHas('order.reservation', function ($q) {
                $q->whereDate('reservation_time', Carbon::today())
                    ->whereNotIn('status', ['cancelled', 'completed']);
            })->sum('quantity');
        }

        return view('dashboard', compact(
            'todayReservations',
            'activeProducts',
            'estimatedRevenue',
            'activeReservationsStaff',
            'dishesToPrepare'
        ));
    }
}

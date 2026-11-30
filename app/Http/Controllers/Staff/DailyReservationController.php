<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DailyReservationController extends Controller
{
    public function index(Request $request)
    {
        // Default start date is Monday of the current week if no date provided, or just Today as start.
        // Let's use Today as the start of the 7-day view, or a specified date.
        $dateQuery = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $startDate = Carbon::parse($dateQuery);
        $endDate = $startDate->copy()->addDays(6);

        // Fetch all reservations for the 7-day period
        $allReservations = Reservation::with(['user', 'table', 'order.items.product'])
            ->whereBetween('reservation_time', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->orderBy('created_at', 'desc') // Mới nhất hiện trên cùng
            ->get();

        // Prepare 7 days data
        $scheduleDays = [];
        for ($i = 0; $i < 7; $i++) {
            $current = $startDate->copy()->addDays($i);
            $dateString = $current->format('Y-m-d');

            $dayReservations = $allReservations->filter(function ($res) use ($dateString) {
                return Carbon::parse($res->reservation_time)->format('Y-m-d') === $dateString;
            })->values();

            $scheduleDays[] = [
                'date' => $dateString,
                'dayName' => $current->isToday() ? 'Hôm nay' : $current->locale('vi')->isoFormat('dddd'),
                'dayNumber' => $current->format('d/m'),
                'reservations' => $dayReservations,
            ];
        }

        return view('staff.reservations.index', compact('scheduleDays', 'startDate', 'endDate'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => $request->status]);

        return back()->with('success', 'Cập nhật trạng thái thành công!');
    }
}

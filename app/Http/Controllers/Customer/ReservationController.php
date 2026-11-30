<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::where('user_id', Auth::id())
            ->with(['table', 'order.items.product'])
            ->orderBy('reservation_time', 'desc')
            ->get();

        return view('customer.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $tables = Table::all();
        $menuItems = Product::where('is_visible', true)->get();

        return view('customer.reservations.create', compact('tables', 'menuItems'));
    }

    public function store(Request $request)
    {
        $isTakeaway = $request->order_type === 'takeaway';

        $request->validate([
            'table_id' => $isTakeaway ? 'nullable' : 'required|exists:tables,id',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required|date_format:H:i',
            'guest_count' => $isTakeaway ? 'nullable' : 'required|integer|min:1',
            'note' => 'nullable|string|max:1000',
            'payment_method' => 'nullable|in:online,cash',
            'items' => 'nullable|array',
            'items.*' => 'integer|min:0',
        ]);

        $dateObj = Carbon::createFromFormat('Y-m-d', $request->reservation_date);
        $reservationDatetime = $dateObj->format('Y-m-d').' '.$request->reservation_time.':00';

        $parsedDatetime = Carbon::parse($reservationDatetime);
        if ($parsedDatetime->isPast()) {
            $msg = $isTakeaway ? 'Thời gian nhận món không hợp lệ (phải lớn hơn thời gian hiện tại). Vui lòng chọn lại.' : 'Thời gian đặt bàn không hợp lệ (phải lớn hơn thời gian hiện tại). Vui lòng chọn lại.';

            return back()->withErrors(['reservation_time' => $msg])->withInput();
        }

        $hour = $parsedDatetime->hour;
        if ($hour >= 1 && $hour < 9) {
            $msg = $isTakeaway ? 'Hệ thống không nhận đơn mua đem về vào khung giờ khuya (01:00 - 09:00). Vui lòng chọn thời gian khác.' : 'Hệ thống không nhận đặt bàn vào khung giờ khuya (01:00 - 09:00). Vui lòng chọn thời gian khác.';

            return back()->withErrors(['reservation_time' => $msg])->withInput();
        }

        if (! $isTakeaway) {
            $table = Table::findOrFail($request->table_id);
            if ($request->guest_count > $table->capacity) {
                return back()->withErrors(['guest_count' => 'Sức chứa của bàn không đủ.'])->withInput();
            }

            $existingReservation = Reservation::where('table_id', $request->table_id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereBetween('reservation_time', [
                    $parsedDatetime->copy()->subHours(2),
                    $parsedDatetime->copy()->addHours(2),
                ])
                ->first();

            if ($existingReservation) {
                return back()->withErrors(['reservation_time' => 'Bàn này đã được đặt trong khung giờ này.'])->withInput();
            }
        }

        $items = array_filter($request->items ?? [], function ($qty) {
            return $qty > 0;
        });

        // Kiểm tra số lượng đặt so với số lượng tồn kho
        if (count($items) > 0) {
            foreach ($items as $productId => $quantity) {
                $product = Product::find($productId);
                if (! $product) {
                    return back()->withErrors(['items' => 'Món ăn không tồn tại hoặc đã ngừng kinh doanh.'])->withInput();
                }
                if ($quantity > $product->stock) {
                    return back()->withErrors([
                        'items' => "Món '{$product->name}': số lượng không đủ (trong kho còn {$product->stock}).",
                    ])->withInput();
                }
            }
        }

        try {
            DB::beginTransaction();

            $reservation = Reservation::create([
                'user_id' => Auth::id(),
                'table_id' => $isTakeaway ? null : $request->table_id,
                'reservation_time' => $reservationDatetime,
                'guest_count' => $isTakeaway ? 1 : $request->guest_count,
                'note' => $request->note.($isTakeaway ? ' (MUA ĐEM VỀ)' : ''),
                'status' => 'pending',
            ]);

            $order = null;
            if (count($items) > 0) {
                $paymentMethod = $request->payment_method ?: 'online';
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'reservation_id' => $reservation->id,
                    'total_amount' => 0,
                    'status' => 'pending',
                    'payment_method' => $paymentMethod,
                    'payment_status' => 'unpaid',
                ]);
                $order->update([
                    'payment_code' => 'TAMTHANH HD'.str_pad((string) $order->id, 4, '0', STR_PAD_LEFT),
                ]);

                $total = 0;
                foreach ($items as $productId => $quantity) {
                    $product = Product::lockForUpdate()->find($productId);
                    if ($product) {
                        if ($quantity > $product->stock) {
                            throw new \Exception("Món '{$product->name}': số lượng không đủ (trong kho còn {$product->stock}).");
                        }

                        $subtotal = $product->price * $quantity;
                        $total += $subtotal;

                        OrderItem::create([
                            'order_id' => $order->id,
                            'menu_item_id' => $productId,
                            'quantity' => $quantity,
                            'price' => $product->price,
                        ]);

                        $product->decrement('stock', $quantity);
                        if ($product->stock <= 0) {
                            $product->update(['stock_status' => 'out_of_stock']);
                        }
                    }
                }

                $order->update(['total_amount' => $total]);
            }

            DB::commit();

            if ($order && $request->payment_method === 'online') {
                return redirect()->route('customer.orders.payment', $order->id)->with('success', 'Đơn hàng đã được tạo thành công! Vui lòng quét mã MoMo để hoàn tất thanh toán.');
            }

            $msg = $isTakeaway ? 'Đặt hàng mua đem về thành công!' : 'Đặt bàn thành công!';

            return redirect()->route('customer.reservations.index')->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['items' => $e->getMessage()])->withInput();
        }
    }
}

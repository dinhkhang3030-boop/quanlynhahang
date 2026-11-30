<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Danh sách hoá đơn cho nhân viên
     */
    public function index(Request $request)
    {
        $status = $request->input('payment_status', 'all');
        $search = $request->input('search');

        $query = Order::with(['user', 'reservation.table', 'confirmedByUser', 'items.product']);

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

        // Ưu tiên đơn chờ xác nhận lên đầu, sau đó theo thời gian mới nhất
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

        return view('staff.orders.index', compact('orders', 'counts', 'status', 'search'));
    }

    /**
     * Chi tiết hoá đơn đối soát
     */
    public function show(Order $order)
    {
        $order->load(['user', 'reservation.table', 'confirmedByUser', 'items.product']);

        return view('staff.orders.show', compact('order'));
    }

    /**
     * Tạo hoá đơn thanh toán online hộ khách ngay tại quầy
     */
    public function create()
    {
        $tables = Table::all();
        $menuItems = Product::where('is_visible', true)->where('stock', '>', 0)->get();
        $customers = User::whereIn('role', ['user', 'customer'])->orderBy('name')->get();

        return view('staff.orders.create', compact('tables', 'menuItems', 'customers'));
    }

    /**
     * Lưu hoá đơn tạo tại quầy
     */
    public function store(Request $request)
    {
        $isTakeaway = $request->order_type === 'takeaway';

        $request->validate([
            'order_type' => 'required|in:dine-in,takeaway',
            'table_id' => $isTakeaway ? 'nullable' : 'required|exists:tables,id',
            'customer_type' => 'required|in:registered,guest',
            'user_id' => 'nullable|required_if:customer_type,registered|exists:users,id',
            'guest_name' => 'nullable|required_if:customer_type,guest|string|max:100',
            'guest_phone' => 'nullable|string|max:20',
            'payment_method' => 'required|in:online,cash',
            'items' => 'required|array',
            'items.*' => 'integer|min:0',
        ]);

        $items = array_filter($request->items ?? [], fn ($qty) => $qty > 0);
        if (count($items) === 0) {
            return back()->withErrors(['items' => 'Vui lòng chọn ít nhất 1 món ăn.'])->withInput();
        }

        // Xác định user_id
        $userId = $request->user_id;
        if ($request->customer_type === 'guest') {
            $guestUser = User::firstOrCreate(
                ['email' => 'khachle@tamthanh.vn'],
                [
                    'name' => 'Khách Vãng Lai Tại Quầy',
                    'password' => bcrypt(Str::random(16)),
                    'role' => 'user',
                ]
            );
            $userId = $guestUser->id;
        }

        try {
            DB::beginTransaction();

            $reservation = null;
            if (! $isTakeaway) {
                $reservation = Reservation::create([
                    'user_id' => $userId,
                    'table_id' => $request->table_id,
                    'reservation_time' => Carbon::now(),
                    'guest_count' => 1,
                    'note' => 'Đơn tạo tại quầy bởi NV: '.Auth::user()->name.($request->guest_name ? " (Khách: {$request->guest_name} - {$request->guest_phone})" : ''),
                    'status' => 'confirmed',
                ]);
            }

            $order = Order::create([
                'user_id' => $userId,
                'reservation_id' => $reservation ? $reservation->id : null,
                'total_amount' => 0,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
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
                        throw new \Exception("Món '{$product->name}' không đủ số lượng trong kho.");
                    }

                    $total += $product->price * $quantity;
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

            DB::commit();

            return redirect()->route('staff.orders.show', $order->id)->with('success', "Đã tạo hóa đơn #{$order->id} thành công! Mã QR thanh toán đã sẵn sàng để khách quét.");

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['items' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Nhân viên bấm "Xác nhận đã thanh toán"
     */
    public function confirmPayment(Request $request, Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'status' => in_array($order->status, ['pending', 'cancelled']) ? 'paid' : $order->status,
            'confirmed_by' => Auth::id(),
            'confirmed_at' => now(),
            'payment_note' => $request->input('note', 'Nhân viên đã đối soát khớp tiền và mã GD.'),
        ]);

        if ($order->reservation && $order->reservation->status === 'pending') {
            $order->reservation->update(['status' => 'confirmed']);
        }

        return back()->with('success', "Đã xác nhận thanh toán thành công cho đơn #{$order->id} (Mã: {$order->formatted_payment_code})!");
    }

    /**
     * Nhân viên bấm "Từ chối thanh toán" nếu chưa nhận được tiền
     */
    public function rejectPayment(Request $request, Order $order)
    {
        $reason = $request->input('reason', 'Chưa nhận được tiền hoặc mã giao dịch không khớp.');

        $order->update([
            'payment_status' => 'rejected',
            'payment_note' => $reason,
        ]);

        return back()->with('error', "Đã từ chối xác nhận đơn #{$order->id}. Khách hàng sẽ thấy lý do từ chối để chuyển lại.");
    }
}

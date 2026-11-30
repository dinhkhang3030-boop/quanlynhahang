@extends('layouts.app')
@section('title', 'Chi tiết Hoá đơn #' . $order->id)
@section('content')
<div class="max-w-5xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-900 mb-2 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách hoá đơn
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Chi tiết Hoá đơn #HD{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h1>
            <p class="text-sm text-gray-500 mt-1">Mã đối soát MoMo: <strong class="text-[#A61919] font-mono">{{ $order->formatted_payment_code }}</strong></p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg text-sm font-bold shadow-sm transition">
                <i class="fas fa-print mr-1.5 text-gray-500"></i> In Hóa Đơn
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded shadow-sm flex items-center gap-3">
            <i class="fas fa-check-circle text-xl text-green-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded shadow-sm flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-xl text-red-600"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Reconciliation & Staff Verification Header Card -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden mb-6">
        <div class="p-6 bg-gradient-to-r from-gray-900 to-gray-800 text-white flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-xs uppercase font-bold tracking-widest text-[#D4AF37]">Mã Đối Soát Giao Dịch</span>
                <div class="text-2xl sm:text-3xl font-mono font-black text-white mt-1">
                    {{ $order->formatted_payment_code }}
                </div>
            </div>
            <div class="text-right">
                <span class="text-xs uppercase font-bold tracking-widest text-gray-400">Tổng thanh toán</span>
                <div class="text-2xl sm:text-3xl font-black text-amber-400">
                    {{ number_format($order->total_amount, 0, ',', '.') }} VNĐ
                </div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-gray-500 uppercase">Trạng thái thanh toán:</span>
                @if($order->payment_status === 'paid')
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-black inline-flex items-center gap-1.5">
                        <i class="fas fa-check-circle text-green-600"></i> ĐÃ THANH TOÁN
                    </span>
                @elseif($order->payment_status === 'pending_confirmation')
                    <span class="px-3 py-1 bg-amber-100 text-amber-900 border border-amber-300 rounded-full text-xs font-black inline-flex items-center gap-1.5 animate-pulse">
                        <i class="fas fa-clock text-amber-600"></i> CHỜ XÁC NHẬN ĐỐI SOÁT
                    </span>
                @elseif($order->payment_status === 'rejected')
                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-black inline-flex items-center gap-1.5">
                        <i class="fas fa-times-circle text-red-600"></i> ĐÃ TỪ CHỐI
                    </span>
                @else
                    <span class="px-3 py-1 bg-gray-200 text-gray-800 rounded-full text-xs font-bold">
                        CHƯA THANH TOÁN
                    </span>
                @endif
            </div>

            <div class="text-xs text-gray-700">
                @if($order->confirmedByUser)
                    <span class="font-bold text-gray-500">Xác nhận bởi:</span>
                    <strong class="text-gray-900">{{ $order->confirmedByUser->display_name ?: $order->confirmedByUser->name }}</strong>
                    <span class="text-gray-400">({{ $order->confirmedByUser->email }} - vai trò: {{ $order->confirmedByUser->role }})</span>
                    @if($order->confirmed_at)
                        <span class="text-gray-400 ml-1">lúc {{ $order->confirmed_at->format('d/m/Y H:i:s') }}</span>
                    @endif
                @else
                    <span class="text-gray-400 italic">Chưa có nhân viên xác nhận</span>
                @endif
            </div>
        </div>

        @if($order->payment_note)
            <div class="p-4 bg-yellow-50 text-yellow-800 border-b border-yellow-200 text-xs">
                <strong>Ghi chú / Lý do:</strong> {{ $order->payment_note }}
            </div>
        @endif

        <!-- Admin Backup Action -->
        @if($order->payment_status !== 'paid')
            <div class="p-6 bg-white flex flex-wrap items-center justify-between gap-4">
                <div class="text-xs text-gray-500">
                    <i class="fas fa-shield-alt text-amber-500 mr-1"></i> Quyền Quản trị viên: Có thể bấm xác nhận thanh toán dự phòng nếu nhân viên chưa thao tác.
                </div>
                <div class="flex items-center gap-3">
                    <form action="{{ route('admin.orders.confirm-payment', $order->id) }}" method="POST" onsubmit="return confirm('Quản trị viên xác nhận dự phòng cho đơn này?')">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-xl text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
                            <i class="fas fa-check-circle"></i> Xác Nhận Thanh Toán (Dự phòng)
                        </button>
                    </form>
                    <form action="{{ route('admin.orders.reject-payment', $order->id) }}" method="POST" onsubmit="return confirm('Quản trị viên từ chối xác nhận đơn này?')">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5">
                            <i class="fas fa-times-circle"></i> Từ Chối
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <!-- General Info Card -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden mb-6">
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-700">Thông tin chung</h3>
        </div>
        <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-4 gap-6">
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase">Khách hàng</p>
                <p class="mt-1 text-sm text-gray-900 font-bold">{{ $order->user->name ?? 'Khách vãng lai' }}</p>
                <p class="text-xs text-gray-500">{{ $order->user->email ?? '' }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase">Thời gian tạo</p>
                <p class="mt-1 text-sm text-gray-900 font-semibold">{{ $order->created_at->format('d/m/Y H:i:s') }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase">Loại đơn</p>
                <p class="mt-1 text-sm text-gray-900 font-bold">
                    @if($order->reservation && $order->reservation->table_id)
                        <span class="text-blue-700">Ăn tại bàn (Bàn #{{ $order->reservation->table_id }})</span>
                    @else
                        <span class="text-orange-700">Mua đem về</span>
                    @endif
                </p>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase">Phương thức thanh toán</p>
                <p class="mt-1 text-sm text-gray-900 font-bold">{{ $order->payment_method === 'cash' ? 'Tiền mặt' : 'Online (MoMo)' }}</p>
            </div>
        </div>
    </div>

    <!-- Items Card -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-700">Chi tiết món ăn</h3>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Món ăn</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Số lượng</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Đơn giá</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Thành tiền</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($order->items as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        {{ $item->product->name ?? 'Món đã bị xoá' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right pr-10 font-bold">
                        {{ $item->quantity }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                        {{ number_format($item->price, 0, ',', '.') }} đ
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold text-right">
                        {{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ
                    </td>
                </tr>
                @endforeach
                <tr class="bg-gray-50">
                    <td colspan="3" class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-gray-900 uppercase">
                        Tổng cộng
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-lg font-black text-red-600">
                        {{ number_format($order->total_amount, 0, ',', '.') }} VNĐ
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

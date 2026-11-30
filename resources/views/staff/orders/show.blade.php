@extends('layouts.app')
@section('title', 'Đối soát Hóa đơn #HD' . str_pad($order->id, 4, '0', STR_PAD_LEFT))
@section('content')
<div class="max-w-5xl mx-auto py-6 sm:px-6 lg:px-8">
    
    <!-- Top Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <a href="{{ route('staff.orders.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-gray-900 mb-2">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách hóa đơn
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Chi Tiết Hóa Đơn #HD{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h1>
            <p class="text-sm text-gray-500 mt-1">Tạo lúc: {{ $order->created_at->format('d/m/Y H:i:s') }}</p>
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

    <!-- Reconciliation Hero Box -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="p-6 bg-gradient-to-r from-gray-900 to-gray-800 text-white flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-xs uppercase font-bold tracking-widest text-[#D4AF37]">Mã Đối Soát Chuyển Khoản MoMo</span>
                <div class="text-3xl font-mono font-black text-white mt-1 tracking-wider">
                    {{ $order->formatted_payment_code }}
                </div>
            </div>
            <div class="text-right">
                <span class="text-xs uppercase font-bold tracking-widest text-gray-400">Số tiền cần đối chiếu</span>
                <div class="text-3xl font-black text-amber-400">
                    {{ number_format($order->total_amount, 0, ',', '.') }} đ
                </div>
            </div>
        </div>

        <!-- Quick Status & Verification Details -->
        <div class="p-6 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Trạng thái hiện tại:</span>
                @if($order->payment_status === 'paid')
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-black inline-flex items-center gap-1.5">
                        <i class="fas fa-check-circle text-green-600"></i> ĐÃ THANH TOÁN
                    </span>
                @elseif($order->payment_status === 'pending_confirmation')
                    <span class="px-3 py-1 bg-amber-100 text-amber-900 border border-amber-300 rounded-full text-xs font-black inline-flex items-center gap-1.5 animate-pulse">
                        <i class="fas fa-clock text-amber-600"></i> KHÁCH ĐÃ BÁO CHUYỂN TIỀN (CHỜ ĐỐI SOÁT)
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

            @if($order->confirmedByUser)
                <div class="text-xs text-gray-600">
                    <i class="fas fa-user-check text-green-600 mr-1"></i> Đã xác nhận bởi: <strong>{{ $order->confirmedByUser->display_name ?: $order->confirmedByUser->name }}</strong>
                    @if($order->confirmed_at)
                        <span class="text-gray-400 mx-1">|</span> {{ $order->confirmed_at->format('d/m/Y H:i:s') }}
                    @endif
                </div>
            @endif

            @if($order->payment_note)
                <div class="w-full text-xs p-3 bg-yellow-50 text-yellow-800 border border-yellow-200 rounded-lg">
                    <strong>Ghi chú / Lý do:</strong> {{ $order->payment_note }}
                </div>
            @endif
        </div>

        <!-- Staff Action Bar -->
        @if($order->payment_status !== 'paid')
            <div class="p-6 bg-white flex flex-wrap items-center justify-between gap-4">
                <div class="text-sm text-gray-600">
                    <i class="fas fa-info-circle text-blue-500 mr-1"></i> Vui lòng kiểm tra điện thoại/máy quầy xem đã có tin nhắn MoMo cộng tiền kèm đúng mã <strong class="text-red-600 font-mono">{{ $order->formatted_payment_code }}</strong> chưa.
                </div>
                <div class="flex items-center gap-3">
                    <!-- Confirm Form -->
                    <form action="{{ route('staff.orders.confirm-payment', $order->id) }}" method="POST" onsubmit="return confirm('Bạn đã kiểm tra thấy tiền về tài khoản và khớp mã {{ $order->formatted_payment_code }}?')">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-bold shadow-md transition inline-flex items-center gap-2">
                            <i class="fas fa-check-circle text-base"></i> Xác Nhận Đã Thanh Toán
                        </button>
                    </form>

                    <!-- Reject Button -->
                    <button type="button" onclick="openRejectModal({{ $order->id }}, '{{ $order->formatted_payment_code }}')" class="px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-xl text-sm font-bold transition inline-flex items-center gap-1.5">
                        <i class="fas fa-times-circle"></i> Từ Chối (Chưa Thấy Tiền)
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Grid: Items & QR -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        
        <!-- Left: Customer info & Items -->
        <div class="md:col-span-8 space-y-6">
            
            <!-- Customer Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Thông tin khách hàng</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-xs text-gray-500 block">Khách hàng</span>
                        <span class="font-bold text-gray-900">{{ $order->user->name ?? 'Khách vãng lai' }}</span>
                        @if(optional($order->user)->phone)
                            <span class="block text-xs text-gray-500">{{ $order->user->phone }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 block">Loại phục vụ</span>
                        @if($order->reservation && $order->reservation->table_id)
                            <span class="font-bold text-blue-700">Ăn tại bàn (Bàn #{{ $order->reservation->table_id }})</span>
                        @else
                            <span class="font-bold text-orange-700">Mua đem về (Takeaway)</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Items Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500">Món ăn đã đặt</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Món</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">SL</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Đơn giá</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="px-6 py-4 text-sm font-bold text-gray-900 flex items-center gap-3">
                                @if(optional($item->product)->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-10 h-10 object-cover rounded-lg border border-gray-200">
                                @endif
                                <span>{{ $item->product->name ?? 'Món đã xóa' }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 text-center font-bold">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 text-right">
                                {{ number_format($item->price, 0, ',', '.') }} đ
                            </td>
                            <td class="px-6 py-4 text-sm font-black text-gray-900 text-right">
                                {{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ
                            </td>
                        </tr>
                        @endforeach
                        <tr class="bg-gray-50">
                            <td colspan="3" class="px-6 py-4 text-right text-sm font-bold text-gray-700 uppercase">
                                Tổng cộng
                            </td>
                            <td class="px-6 py-4 text-right text-lg font-black text-[#A61919]">
                                {{ number_format($order->total_amount, 0, ',', '.') }} đ
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Right: MoMo QR Counter Display -->
        <div class="md:col-span-4 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
                <span class="text-xs uppercase font-bold tracking-widest text-[#A61919] block mb-2">Mã QR Quét Tại Quầy</span>
                
                @php
                    $qrPath = 'images/momo-qr.png';
                    if (file_exists(public_path('images/momo-qr.jpg'))) {
                        $qrPath = 'images/momo-qr.jpg';
                    } elseif (file_exists(public_path('images/momo-qr.png'))) {
                        $qrPath = 'images/momo-qr.png';
                    }
                @endphp
                <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 inline-block mb-3">
                    <img src="{{ asset($qrPath) }}" alt="MoMo QR" class="w-48 h-48 mx-auto object-contain rounded-lg">
                </div>

                <div class="text-left bg-gray-50 p-3 rounded-lg border border-gray-200 space-y-1.5 text-xs">
                    <div><strong>Số tiền:</strong> <span class="text-red-600 font-bold font-mono">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span></div>
                    <div><strong>Lời nhắn:</strong> <span class="text-red-600 font-bold font-mono">{{ $order->formatted_payment_code }}</span></div>
                </div>

                <p class="text-[11px] text-gray-400 mt-3">
                    Nhân viên có thể hướng màn hình này hoặc đưa mã QR cho khách quét trực tiếp tại quầy thu ngân.
                </p>
            </div>
        </div>

    </div>

</div>

<!-- Modal Từ Chối Xác Nhận -->
<div id="rejectModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden">
    <div class="bg-white rounded-2xl max-w-md w-full mx-4 shadow-2xl border border-gray-200 overflow-hidden" onclick="event.stopPropagation()">
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="p-6">
                <div class="flex items-center gap-3 text-red-600 mb-4">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Từ Chối Xác Nhận</h3>
                        <p id="rejectModalSubtitle" class="text-xs text-gray-500"></p>
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-700">Lý do từ chối:</label>
                    <textarea name="reason" rows="3" class="w-full text-sm border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500" placeholder="Ví dụ: Chưa thấy biến động số dư MoMo, nội dung chuyển khoản sai mã đối soát..."></textarea>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-xs font-bold transition">Hủy bỏ</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold transition">Xác Nhận Từ Chối</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(orderId, code) {
        var form = document.getElementById('rejectForm');
        form.action = '/staff/orders/' + orderId + '/reject-payment';
        document.getElementById('rejectModalSubtitle').innerText = 'Đơn #' + orderId + ' - Mã đối soát: ' + code;
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endsection

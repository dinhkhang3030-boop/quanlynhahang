@extends('layouts.frontend')
@section('title', 'Hóa đơn thanh toán #' . $order->id)
@section('content')
<div class="min-h-screen bg-[#F7F2E8] pt-24 pb-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('customer.reservations.index') }}" class="inline-flex items-center text-sm font-semibold text-[#A61919] hover:underline mb-2">
                    <i class="fas fa-arrow-left mr-2"></i> Quay lại Lịch sử đặt bàn
                </a>
                <h1 class="text-3xl sm:text-4xl font-serif font-bold text-[#0D0D0D]">Hóa Đơn Thanh Toán</h1>
                <p class="text-gray-600 text-sm mt-1">Mã đối soát giao dịch: <strong class="text-[#A61919] font-mono tracking-wider">{{ $order->formatted_payment_code }}</strong></p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="window.print()" class="px-4 py-2 bg-white border border-[#D4AF37] text-[#0D0D0D] hover:bg-gray-50 rounded font-semibold text-sm shadow-sm transition">
                    <i class="fas fa-print mr-2 text-[#D4AF37]"></i> In Hóa Đơn
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-xl text-green-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500 text-blue-800 rounded shadow-sm flex items-center gap-3">
                <i class="fas fa-info-circle text-xl text-blue-600"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded shadow-sm flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-xl text-red-600"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Status Banner -->
        @if($order->payment_status === 'paid')
            <div class="mb-8 p-6 bg-green-50 border-2 border-green-500 rounded-2xl shadow-sm text-center">
                <div class="inline-flex p-3 bg-green-100 rounded-full text-green-600 mb-3">
                    <i class="fas fa-check-double text-3xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-green-900">ĐÃ THANH TOÁN THÀNH CÔNG</h3>
                <p class="text-sm text-green-700 mt-1">Cảm ơn quý khách! Hóa đơn đã được nhân viên nhà hàng xác nhận hoàn tất.</p>
                @if($order->confirmedByUser)
                    <div class="mt-4 inline-block bg-white px-4 py-2 rounded-lg border border-green-200 text-xs text-gray-700">
                        <i class="fas fa-user-check text-green-600 mr-1"></i> Xác nhận bởi: <strong>{{ $order->confirmedByUser->display_name ?: $order->confirmedByUser->name }}</strong>
                        @if($order->confirmed_at)
                            <span class="text-gray-400 mx-1">|</span> Lúc: {{ $order->confirmed_at->format('d/m/Y H:i:s') }}
                        @endif
                    </div>
                @endif
            </div>
        @elseif($order->payment_status === 'pending_confirmation')
            <div class="mb-8 p-6 bg-amber-50 border-2 border-amber-400 rounded-2xl shadow-sm text-center">
                <div class="inline-flex p-3 bg-amber-100 rounded-full text-amber-600 mb-3 animate-pulse">
                    <i class="fas fa-clock text-3xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-amber-900">ĐANG CHỜ NHÂN VIÊN XÁC NHẬN</h3>
                <p class="text-sm text-amber-800 mt-1">
                    Quý khách đã gửi thông báo thanh toán. Nhân viên nhà hàng đang đối soát số tiền và mã chuyển khoản <strong class="font-mono">{{ $order->formatted_payment_code }}</strong>.
                </p>
                <div class="mt-3 text-xs text-amber-700 font-medium">
                    <i class="fas fa-sync-alt fa-spin mr-1"></i> Trang sẽ tự động cập nhật khi nhân viên bấm xác nhận.
                </div>
            </div>
        @elseif($order->payment_status === 'rejected')
            <div class="mb-8 p-6 bg-red-50 border-2 border-red-400 rounded-2xl shadow-sm text-center">
                <div class="inline-flex p-3 bg-red-100 rounded-full text-red-600 mb-3">
                    <i class="fas fa-exclamation-triangle text-3xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-red-900">CHƯA NHẬN ĐƯỢC THANH TOÁN</h3>
                <p class="text-sm text-red-700 mt-1">
                    {{ $order->payment_note ?: 'Nhân viên kiểm tra chưa nhận được số tiền hoặc mã giao dịch không khớp.' }}
                </p>
                <p class="text-xs text-red-600 mt-2">Vui lòng kiểm tra lại ứng dụng MoMo và chuyển đúng nội dung: <strong>{{ $order->formatted_payment_code }}</strong>.</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Bill details -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-[#D4AF37]/30 overflow-hidden">
                    <div class="p-6 bg-[#0D0D0D] text-[#F7F2E8] flex justify-between items-center">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#D4AF37]">Chi tiết đơn</span>
                            <h2 class="text-2xl font-serif font-bold">Hóa Đơn #HD{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h2>
                        </div>
                        <div class="text-right text-xs text-gray-300">
                            <div>{{ $order->created_at->format('d/m/Y') }}</div>
                            <div>{{ $order->created_at->format('H:i') }}</div>
                        </div>
                    </div>

                    <!-- Customer & Reservation Info -->
                    <div class="p-6 bg-[#F7F2E8]/40 border-b border-[#D4AF37]/20 grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs text-gray-500 uppercase block font-semibold">Khách hàng</span>
                            <span class="font-bold text-[#0D0D0D]">{{ $order->user->name ?? 'Khách vãng lai' }}</span>
                            @if(optional($order->user)->phone)
                                <span class="block text-xs text-gray-500">{{ $order->user->phone }}</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 uppercase block font-semibold">Hình thức phục vụ</span>
                            @if($order->reservation && $order->reservation->table_id)
                                <span class="font-bold text-blue-700">Ăn tại bàn (Bàn #{{ $order->reservation->table_id }})</span>
                            @else
                                <span class="font-bold text-orange-700">Mua đem về (Takeaway)</span>
                            @endif
                        </div>
                    </div>

                    <!-- Items list -->
                    <div class="p-6">
                        <h4 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">Danh sách món ăn</h4>
                        <div class="divide-y divide-gray-100">
                            @forelse($order->items as $item)
                                <div class="py-3 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        @if(optional($item->product)->image_url)
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-12 h-12 object-cover rounded-lg border border-[#D4AF37]/30">
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                                <i class="fas fa-utensils"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-bold text-sm text-[#0D0D0D]">{{ $item->product->name ?? 'Món đã xóa' }}</p>
                                            <p class="text-xs text-gray-500">{{ number_format($item->price, 0, ',', '.') }} đ × {{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                    <span class="font-bold text-sm text-[#0D0D0D]">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ</span>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 py-4 text-center">Không có món ăn trong đơn này.</p>
                            @endforelse
                        </div>

                        <!-- Total -->
                        <div class="mt-6 pt-4 border-t-2 border-[#D4AF37]/30 flex justify-between items-center">
                            <span class="font-bold uppercase tracking-wider text-sm text-[#0D0D0D]">Tổng tiền cần thanh toán</span>
                            <span class="text-2xl font-serif font-bold text-[#A61919]">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: MoMo Payment Box -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl shadow-lg border-2 border-[#D4AF37] p-6 text-center relative overflow-hidden">
                    
                    <!-- Decorative header -->
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-full bg-[#A61919] flex items-center justify-center text-[#D4AF37] font-serif font-bold text-sm">
                            清
                        </div>
                        <h3 class="font-serif font-bold text-xl text-[#0D0D0D]">Thanh Toán MoMo</h3>
                    </div>

                    <!-- QR Image Container -->
                    <div class="relative inline-block bg-white p-3 rounded-xl border border-gray-200 shadow-inner mb-4">
                        @php
                            $qrPath = 'images/momo-qr.png';
                            if (file_exists(public_path('images/momo-qr.jpg'))) {
                                $qrPath = 'images/momo-qr.jpg';
                            } elseif (file_exists(public_path('images/momo-qr.png'))) {
                                $qrPath = 'images/momo-qr.png';
                            }
                        @endphp
                        <img src="{{ asset($qrPath) }}" alt="Mã QR MoMo" class="w-56 h-56 mx-auto object-contain rounded-lg">
                        
                        <div class="mt-2 text-[11px] text-gray-500">
                            Quét mã QR bằng App MoMo
                        </div>
                    </div>

                    <!-- Amount Box -->
                    <div class="bg-[#F7F2E8] p-3 rounded-xl border border-[#D4AF37]/40 mb-3 text-left">
                        <span class="text-[11px] uppercase tracking-wider text-gray-500 font-bold block">Số tiền cần chuyển</span>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xl font-bold text-[#A61919] font-mono">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                            <button type="button" onclick="copyText('{{ (int)$order->total_amount }}', 'Đã chép số tiền!')" class="text-xs bg-white border border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white px-3 py-1 rounded font-bold transition">
                                <i class="far fa-copy mr-1"></i> Sao chép
                            </button>
                        </div>
                    </div>

                    <!-- Transfer Code Box (Mã đối soát) -->
                    <div class="bg-red-50 p-3 rounded-xl border-2 border-[#A61919]/40 mb-6 text-left">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] uppercase tracking-wider text-[#A61919] font-bold block">Nội dung chuyển khoản (Bắt buộc)</span>
                            <span class="text-[10px] text-gray-500">Mã đối soát</span>
                        </div>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-lg font-black text-[#A61919] font-mono tracking-wider">{{ $order->formatted_payment_code }}</span>
                            <button type="button" onclick="copyText('{{ $order->formatted_payment_code }}', 'Đã chép mã nội dung chuyển khoản!')" class="text-xs bg-[#A61919] text-white hover:bg-[#7A0F0F] px-3 py-1 rounded font-bold transition shadow-sm">
                                <i class="far fa-copy mr-1"></i> Sao chép
                            </button>
                        </div>
                    </div>

                    <!-- Instruction steps -->
                    <div class="text-left text-xs text-gray-600 space-y-2 mb-6 bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <div class="font-bold text-[#0D0D0D] uppercase tracking-wider mb-2">Các bước thanh toán:</div>
                        <div class="flex items-start gap-2">
                            <span class="w-4 h-4 rounded-full bg-[#A61919] text-white flex items-center justify-center text-[10px] shrink-0 font-bold">1</span>
                            <span>Mở app <strong>MoMo</strong>, chọn <strong>Quét mã QR</strong> trên màn hình.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="w-4 h-4 rounded-full bg-[#A61919] text-white flex items-center justify-center text-[10px] shrink-0 font-bold">2</span>
                            <span>Nhập số tiền và điền đúng lời nhắn: <strong class="text-[#A61919]">{{ $order->formatted_payment_code }}</strong>.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="w-4 h-4 rounded-full bg-[#A61919] text-white flex items-center justify-center text-[10px] shrink-0 font-bold">3</span>
                            <span>Sau khi chuyển khoản thành công, bấm nút <strong>"Tôi đã thanh toán"</strong> bên dưới.</span>
                        </div>
                    </div>

                    <!-- Action Button -->
                    @if($order->payment_status !== 'paid')
                        <form action="{{ route('customer.orders.notify-paid', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-[#A61919] hover:bg-[#7A0F0F] text-white font-bold text-base sm:text-lg rounded-xl shadow-lg uppercase tracking-wider flex items-center justify-center gap-2 transition duration-300">
                                <i class="fas fa-check-circle text-xl"></i>
                                <span>{{ $order->payment_status === 'pending_confirmation' ? 'Tôi đã chuyển khoản rồi (Báo lại)' : 'Tôi đã thanh toán' }}</span>
                            </button>
                        </form>
                    @else
                        <div class="py-3 px-4 bg-green-600 text-white font-bold rounded-xl text-center shadow">
                            <i class="fas fa-check-circle mr-2"></i> Đã hoàn tất thanh toán
                        </div>
                    @endif

                </div>
            </div>

        </div>

    </div>
</div>

<!-- Simple Toast Notification -->
<div id="copyToast" class="fixed bottom-6 right-6 bg-[#0D0D0D] text-white px-5 py-3 rounded-lg shadow-xl text-sm font-semibold opacity-0 pointer-events-none transition-all duration-300 z-50 flex items-center gap-2 border border-[#D4AF37]">
    <i class="fas fa-check-circle text-[#D4AF37]"></i>
    <span id="copyToastMessage">Đã sao chép!</span>
</div>

<script>
    function copyText(text, msg) {
        navigator.clipboard.writeText(text).then(function() {
            var toast = document.getElementById('copyToast');
            var msgEl = document.getElementById('copyToastMessage');
            msgEl.innerText = msg;
            toast.classList.remove('opacity-0', 'pointer-events-none');
            setTimeout(function() {
                toast.classList.add('opacity-0', 'pointer-events-none');
            }, 2500);
        });
    }

    // Auto reload every 10 seconds if waiting for confirmation
    @if($order->payment_status === 'pending_confirmation')
        setTimeout(function() {
            window.location.reload();
        }, 10000);
    @endif
</script>
@endsection

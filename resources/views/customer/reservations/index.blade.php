@extends('layouts.frontend')
@section('title', 'Lịch sử đặt bàn')
@section('content')
@if(session('success'))
    <script>
        try {
            localStorage.removeItem('reservation_form');
            localStorage.removeItem('restaurant_cart');
        } catch (e) {}
    </script>
@endif
<div class="min-h-screen bg-[#F7F2E8] pt-24 pb-12" x-data="{ selectedId: {{ $reservations->first()->id ?? 'null' }} }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
                <h4 class="text-[#A61919] font-bold tracking-[0.2em] uppercase text-xs mb-2">Tài khoản của bạn</h4>
                <h1 class="text-4xl font-serif font-bold text-[#0D0D0D]">Lịch Sử Đặt Bàn</h1>
                <div class="w-16 h-1 bg-[#D4AF37] mt-3"></div>
            </div>
            <a href="{{ route('customer.reservations.create') }}" class="inline-flex items-center justify-center bg-[#0D0D0D] text-[#F7F2E8] hover:bg-[#A61919] px-6 py-3 rounded font-bold uppercase tracking-widest transition-all duration-300 shadow-sm text-sm">
                + Đặt Bàn Mới
            </a>
        </div>

        @if($reservations->isEmpty())
            <div class="bg-white rounded-xl shadow-sm p-16 text-center border border-[#D4AF37]/30">
                <div class="w-20 h-20 bg-[#F7F2E8] rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="h-8 w-8 text-[#D4AF37]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-[#0D0D0D] mb-2">Chưa có lịch sử đặt bàn</h3>
                <p class="text-gray-500 mb-6">Bạn chưa có đặt bàn nào. Hãy bắt đầu trải nghiệm ẩm thực tuyệt vời tại Tam Thanh ngay hôm nay.</p>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-8 items-start relative">
                
                <!-- Left Sidebar: List of Reservations -->
                <div class="w-full lg:w-1/3 space-y-4 lg:sticky lg:top-24 max-h-[80vh] overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($reservations as $res)
                    <div @click="selectedId = {{ $res->id }}" 
                         class="cursor-pointer bg-white rounded-lg p-5 border transition-all duration-300 shadow-sm hover:shadow-md"
                         :class="selectedId === {{ $res->id }} ? 'border-[#A61919] ring-1 ring-[#A61919]' : 'border-[#D4AF37]/30 hover:border-[#D4AF37]'">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="text-sm font-bold text-[#0D0D0D] font-mono">#RES-{{ str_pad($res->id, 5, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($res->reservation_time)->format('d/m/Y') }}</p>
                            </div>
                            @if($res->status === 'pending')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-yellow-100 text-yellow-800">Chờ duyệt</span>
                            @elseif($res->status === 'confirmed')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-100 text-green-800">Xác nhận</span>
                            @elseif($res->status === 'completed')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-blue-800">Hoàn thành</span>
                            @elseif($res->status === 'cancelled')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-800">Đã hủy</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-4 text-xs font-semibold text-gray-700 mt-3 pt-3 border-t border-gray-100">
                            <span class="flex items-center gap-1"><i class="fas fa-clock text-[#D4AF37]"></i> {{ \Carbon\Carbon::parse($res->reservation_time)->format('H:i') }}</span>
                            <span class="flex items-center gap-1"><i class="fas fa-users text-[#D4AF37]"></i> {{ $res->guest_count }} khách</span>
                        </div>
                        @if($res->order)
                        <div class="mt-2 flex items-center justify-between text-[11px] pt-1 border-t border-gray-50">
                            <span class="text-gray-500">Hóa đơn: <strong>{{ number_format($res->order->total_amount, 0, ',', '.') }} đ</strong></span>
                            @if($res->order->payment_status === 'paid')
                                <span class="text-green-700 font-bold"><i class="fas fa-check-circle"></i> Đã TT</span>
                            @elseif($res->order->payment_status === 'pending_confirmation')
                                <span class="text-amber-600 font-bold animate-pulse"><i class="fas fa-clock"></i> Chờ duyệt TT</span>
                            @elseif($res->order->payment_status === 'rejected')
                                <span class="text-red-600 font-bold"><i class="fas fa-times-circle"></i> Bị từ chối</span>
                            @else
                                <span class="text-gray-500 font-semibold">Chưa TT</span>
                            @endif
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>

                <!-- Right Content: Detailed View -->
                <div class="w-full lg:w-2/3">
                    @foreach($reservations as $reservation)
                    <div x-show="selectedId === {{ $reservation->id }}" x-cloak
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="bg-white rounded-xl shadow-sm border border-[#D4AF37]/30 overflow-hidden">
                        
                        <!-- Header -->
                        <div class="bg-[#0D0D0D] text-[#F7F2E8] px-8 py-6 relative overflow-hidden flex justify-between items-center">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-[#D4AF37] opacity-10 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2"></div>
                            
                            <div class="relative z-10">
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-1">Chi Tiết Đặt Bàn</p>
                                <p class="text-3xl font-serif font-bold text-[#F7F2E8]">#RES-{{ str_pad($reservation->id, 5, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            <div class="relative z-10 text-right">
                                <p class="text-lg font-bold text-[#D4AF37]">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}</p>
                                <p class="text-sm text-gray-400">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('d/m/Y') }}</p>
                            </div>
                        </div>

                        <!-- Basic Info Grid -->
                        <div class="px-8 py-6 bg-[#F7F2E8]/30 grid grid-cols-2 sm:grid-cols-4 gap-6 border-b border-gray-100">
                            <div>
                                <p class="text-[10px] text-[#A61919] font-bold uppercase tracking-widest mb-1">Khu vực bàn</p>
                                <p class="font-bold text-[#0D0D0D]">{{ $reservation->table->name ?? 'Đang xếp bàn' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-[#A61919] font-bold uppercase tracking-widest mb-1">Số khách</p>
                                <p class="font-bold text-[#0D0D0D]">{{ $reservation->guest_count }} Người</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-[#A61919] font-bold uppercase tracking-widest mb-1">Trạng thái</p>
                                @if($reservation->status === 'pending')
                                    <span class="text-yellow-600 font-bold text-sm">Chờ xác nhận</span>
                                @elseif($reservation->status === 'confirmed')
                                    <span class="text-green-600 font-bold text-sm">Đã xác nhận</span>
                                @elseif($reservation->status === 'completed')
                                    <span class="text-blue-600 font-bold text-sm">Hoàn thành</span>
                                @elseif($reservation->status === 'cancelled')
                                    <span class="text-red-600 font-bold text-sm">Đã hủy</span>
                                @endif
                            </div>
                            <div>
                                <p class="text-[10px] text-[#A61919] font-bold uppercase tracking-widest mb-1">Tổng chi phí</p>
                                <p class="font-bold text-[#A61919]">{{ $reservation->order ? number_format($reservation->order->total_amount, 0, ',', '.') : '0' }} ₫</p>
                            </div>
                            @if($reservation->note)
                            <div class="col-span-2 sm:col-span-4 mt-2">
                                <p class="text-[10px] text-[#A61919] font-bold uppercase tracking-widest mb-1">Ghi chú</p>
                                <p class="text-sm font-medium text-[#0D0D0D] italic bg-white p-3 border border-[#D4AF37]/30 rounded">"{{ $reservation->note }}"</p>
                            </div>
                            @endif
                        </div>

                        <!-- Ordered Items -->
                        <div class="px-8 py-8">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-6">Món Ăn Đã Đặt Trước</h4>

                            @if($reservation->order && $reservation->order->items->count() > 0)
                                <div class="space-y-4">
                                    @foreach($reservation->order->items as $item)
                                        <div class="flex items-center justify-between group py-2 border-b border-gray-100 last:border-0">
                                            <div class="flex items-center gap-4">
                                                @if($item->product && $item->product->image_url)
                                                    <img src="{{ $item->product->image_url }}" class="w-12 h-12 object-cover rounded shadow-sm border border-[#D4AF37]/20 shrink-0">
                                                @else
                                                    <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center shadow-sm border border-gray-200 shrink-0">
                                                        <i class="fas fa-utensils text-gray-300"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <p class="text-[#0D0D0D] font-bold text-sm sm:text-base font-serif line-clamp-1">{{ $item->product->name ?? 'Món đã ngừng phục vụ' }}</p>
                                                    <p class="text-[#B88A20] text-xs font-bold">{{ number_format($item->price, 0, ',', '.') }} ₫ <span class="text-gray-400 font-normal ml-1">x {{ $item->quantity }}</span></p>
                                                </div>
                                            </div>
                                            <span class="font-bold text-[#0D0D0D]">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} ₫</span>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <div class="mt-8 pt-6 border-t border-[#D4AF37]/30 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-[#F7F2E8]/20 p-4 rounded">
                                    <div>
                                        <p class="text-sm font-bold text-[#0D0D0D] uppercase tracking-wider">Tổng thanh toán</p>
                                        <div class="mt-1 flex items-center gap-2">
                                            <span class="text-xs font-semibold text-gray-500">Thanh toán:</span>
                                            @if($reservation->order->payment_status === 'paid')
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800">Đã thanh toán</span>
                                            @elseif($reservation->order->payment_status === 'pending_confirmation')
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 animate-pulse">Chờ xác nhận</span>
                                            @elseif($reservation->order->payment_status === 'rejected')
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">Bị từ chối</span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-800">Chưa thanh toán</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <span class="text-2xl sm:text-3xl font-serif font-bold text-[#A61919]">{{ number_format($reservation->order->total_amount, 0, ',', '.') }} ₫</span>
                                        <a href="{{ route('customer.orders.payment', $reservation->order->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#A61919] hover:bg-[#7A0F0F] text-white rounded font-bold text-xs uppercase tracking-wider transition shadow-sm">
                                            <i class="fas fa-qrcode"></i> Hóa Đơn & Mã QR
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-50/50 rounded border border-dashed border-gray-200">
                                    <p class="text-[#0D0D0D] font-bold font-serif">Chưa có món ăn</p>
                                    <p class="text-gray-500 text-sm mt-1">Không có món ăn nào được đặt trước cho lịch này.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #D4AF37; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #B88A20; }
    [x-cloak] { display: none !important; }
</style>
@endsection

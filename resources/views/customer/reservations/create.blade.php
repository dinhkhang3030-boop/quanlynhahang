@extends('layouts.frontend')
@section('title', 'Đặt Bàn & Đặt Món')
@section('content')
<div class="bg-[#F7F2E8] min-h-screen py-24">
    <div class="container mx-auto px-4 sm:px-6 max-w-3xl">
        <div class="text-center mb-12 flex flex-col items-center">
            <div class="w-12 h-12 mb-4 bg-[#A61919] rounded-full flex items-center justify-center border-2 border-[#D4AF37] shadow-[0_0_10px_rgba(212,175,55,0.3)]">
                <span class="text-[#D4AF37] font-serif font-bold text-2xl" style="line-height: 1; transform: translateY(-1px);">清</span>
            </div>
            <h4 class="text-[#A61919] font-bold tracking-widest uppercase text-sm mb-2">Tam Thanh</h4>
            <h1 class="font-serif text-4xl font-bold text-[#0D0D0D]">Đặt Bàn & Trải Nghiệm</h1>
            <div class="w-16 h-1 bg-[#D4AF37] mx-auto mt-4"></div>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 shadow-sm" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            <script>
                localStorage.removeItem('restaurant_cart');
                localStorage.removeItem('reservation_form');
            </script>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 shadow-sm" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 shadow-sm" role="alert">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form x-data="{ orderType: new URLSearchParams(window.location.search).get('type') || (localStorage.getItem('reservation_form') ? (JSON.parse(localStorage.getItem('reservation_form')).order_type || 'dine-in') : 'dine-in') }" action="{{ route('customer.reservations.store') }}" method="POST" class="bg-white p-8 rounded border border-[#D4AF37]/30 shadow-2xl space-y-6 relative overflow-hidden">
            @csrf
            <!-- Decorative corner elements -->
            <div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-[#D4AF37] opacity-50 m-2 pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-[#D4AF37] opacity-50 m-2 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-[#D4AF37] opacity-50 m-2 pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-[#D4AF37] opacity-50 m-2 pointer-events-none"></div>
            
            
            <!-- Dịch vụ -->
            <div class="flex gap-4 mb-6 relative z-10">
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="order_type" value="dine-in" x-model="orderType" class="peer sr-only">
                    <div class="p-4 border border-[#D4AF37]/50 rounded text-center font-bold uppercase tracking-wider peer-checked:bg-[#0D0D0D] peer-checked:text-[#D4AF37] transition text-sm">
                        Dùng tại nhà hàng
                    </div>
                </label>
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="order_type" value="takeaway" x-model="orderType" class="peer sr-only">
                    <div class="p-4 border border-[#D4AF37]/50 rounded text-center font-bold uppercase tracking-wider peer-checked:bg-[#0D0D0D] peer-checked:text-[#D4AF37] transition text-sm">
                        Mua đem về
                    </div>
                </label>
            </div>
            
            <div class="relative z-10 space-y-6">

                <div x-show="orderType === 'dine-in'">
                    <label class="block text-sm font-bold uppercase tracking-wider text-[#0D0D0D] mb-2">Chọn bàn</label>
                    <select name="table_id" class="w-full border-[#D4AF37]/50 rounded focus:border-[#A61919] focus:ring focus:ring-[#A61919]/20 transition" :required="orderType === 'dine-in'">
                        @foreach($tables as $table)
                        <option value="{{ $table->id }}">{{ preg_replace('/ \(\d+ người\)/', '', $table->name) }} (Tối đa {{ $table->capacity }} khách)</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold uppercase tracking-wider text-[#0D0D0D] mb-2">Ngày đặt</label>
                        <div class="relative">
                            <input type="text" id="reservation_date" name="reservation_date" class="w-full border-[#D4AF37]/50 rounded pr-10 bg-white cursor-pointer focus:border-[#A61919] focus:ring focus:ring-[#A61919]/20 transition" required placeholder="dd/mm/yyyy">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="h-5 w-5 text-[#D4AF37]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold uppercase tracking-wider text-[#0D0D0D] mb-2">Giờ đặt</label>
                        <div class="relative">
                            <input type="text" id="reservation_time" name="reservation_time" class="w-full border-[#D4AF37]/50 rounded pr-10 bg-white cursor-pointer focus:border-[#A61919] focus:ring focus:ring-[#A61919]/20 font-sans text-base transition" placeholder="VD: 07:00 P.M" required>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="h-5 w-5 text-[#D4AF37]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-show="orderType === 'dine-in'">
                    <label class="block text-sm font-bold uppercase tracking-wider text-[#0D0D0D] mb-2">Số lượng khách</label>
                    <input type="number" name="guest_count" class="w-full border-[#D4AF37]/50 rounded focus:border-[#A61919] focus:ring focus:ring-[#A61919]/20 transition" min="1" :required="orderType === 'dine-in'">
                </div>
                <div>
                    <label class="block text-sm font-bold uppercase tracking-wider text-[#0D0D0D] mb-2">Ghi chú (Tùy chọn)</label>
                    <textarea name="note" rows="3" class="w-full border-[#D4AF37]/50 rounded focus:border-[#A61919] focus:ring focus:ring-[#A61919]/20 transition" placeholder="Ví dụ: Dị ứng thực phẩm, cần ghế trẻ em, yêu cầu riêng..."></textarea>
                </div>
                
                <hr class="my-8 border-[#D4AF37]/30">
                
                <!-- AlpineJS component for displaying cart items and menu modal -->
                <div x-data="reservationCart()" x-init="loadCart()">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-serif text-2xl font-bold text-[#0D0D0D]">Thực đơn đã chọn</h2>
                        <button type="button" @click="isMenuModalOpen = true" class="text-sm font-bold uppercase tracking-wider text-[#0D0D0D] border border-[#0D0D0D] hover:bg-[#0D0D0D] hover:text-[#F7F2E8] px-4 py-2 rounded transition-colors">
                            Thêm món ăn
                        </button>
                    </div>
                    
                    <div class="border border-[#D4AF37]/30 rounded overflow-hidden">
                        <!-- Empty state -->
                        <div x-show="cart.length === 0" class="p-8 text-center text-gray-500 font-serif">
                            Quý khách chưa chọn món ăn nào.
                        </div>

                        <!-- List of selected items -->
                        <div x-show="cart.length > 0" class="divide-y divide-[#D4AF37]/20 max-h-80 overflow-y-auto">
                            <template x-for="item in cart" :key="item.id">
                                <div class="flex items-center justify-between p-4 bg-white group">
                                    <div class="flex items-center gap-4">
                                        <!-- Hidden input to submit the form data -->
                                        <input type="hidden" :name="'items[' + item.id + ']'" :value="item.quantity">
                                        
                                        <div class="h-16 w-16 flex-shrink-0 overflow-hidden border border-[#D4AF37]/30 rounded">
                                            <template x-if="item.image">
                                                <img :src="item.image" :alt="item.name" class="h-full w-full object-cover">
                                            </template>
                                        </div>
                                        <div>
                                            <div class="font-serif font-bold text-[#0D0D0D] text-lg" x-text="item.name"></div>
                                            <div class="text-sm text-[#B88A20] font-bold" x-text="formatPrice(item.price) + ' ₫'"></div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-6">
                                        <div class="text-right flex items-center gap-2">
                                            <button type="button" @click="decreaseQuantity(item.id)" class="w-8 h-8 rounded-full border border-[#D4AF37] text-[#D4AF37] hover:bg-[#D4AF37] hover:text-white flex items-center justify-center transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                            </button>
                                            <input type="number" :value="item.quantity" @change="updateQuantity(item.id, $event.target.value)" class="w-16 text-center border-[#D4AF37]/50 rounded focus:border-[#A61919] focus:ring focus:ring-[#A61919]/20 font-bold text-[#0D0D0D]" min="1">
                                            <button type="button" @click="increaseQuantity(item.id)" class="w-8 h-8 rounded-full border border-[#D4AF37] text-[#D4AF37] hover:bg-[#D4AF37] hover:text-white flex items-center justify-center transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                            </button>
                                        </div>
                                    <button type="button" @click="removeItem(item.id)" class="text-gray-400 hover:text-[#A61919] p-2 transition" title="Xóa món này">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <!-- Total -->
                    <div x-show="cart.length > 0" class="bg-[#F7F2E8] p-4 border-t border-[#D4AF37]/30 flex justify-between items-center">
                        <span class="font-bold uppercase tracking-wider text-sm text-[#0D0D0D]">Tổng Tạm Tính:</span>
                        <span class="font-bold text-2xl text-[#A61919]" x-text="formatPrice(totalPrice) + ' ₫'"></span>
                    </div>

                    <!-- Payment Method Selection -->
                    <div x-show="cart.length > 0" class="p-4 bg-white border-t border-[#D4AF37]/20">
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#0D0D0D] mb-2">
                            <i class="fas fa-wallet text-[#A61919] mr-1"></i> Phương thức thanh toán
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative flex items-center p-3 border rounded-lg cursor-pointer transition"
                                   :class="paymentMethod === 'online' ? 'border-[#A61919] bg-red-50/30 ring-1 ring-[#A61919]' : 'border-gray-200 hover:border-[#D4AF37]'">
                                <input type="radio" name="payment_method" value="online" x-model="paymentMethod" class="text-[#A61919] focus:ring-[#A61919]">
                                <div class="ml-2.5">
                                    <span class="block text-xs font-bold text-[#0D0D0D]">Thanh toán Online (MoMo QR)</span>
                                    <span class="block text-[11px] text-gray-500">Quét mã QR MoMo và đối soát</span>
                                </div>
                                <span class="ml-auto text-[10px] px-1.5 py-0.5 rounded font-bold bg-[#A61919]/10 text-[#A61919] border border-[#A61919]/30">Khuyên dùng</span>
                            </label>
                            <label class="relative flex items-center p-3 border rounded-lg cursor-pointer transition"
                                   :class="paymentMethod === 'cash' ? 'border-[#A61919] bg-red-50/30 ring-1 ring-[#A61919]' : 'border-gray-200 hover:border-[#D4AF37]'">
                                <input type="radio" name="payment_method" value="cash" x-model="paymentMethod" class="text-[#A61919] focus:ring-[#A61919]">
                                <div class="ml-2.5">
                                    <span class="block text-xs font-bold text-[#0D0D0D]">Tiền mặt tại quầy</span>
                                    <span class="block text-[11px] text-gray-500">Thanh toán trực tiếp khi nhận món/bàn</span>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Menu Selection Modal -->
                    <div x-show="isMenuModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" style="display: none;">
                        <div class="bg-[#F7F2E8] w-full max-w-4xl max-h-[90vh] rounded-lg shadow-2xl flex flex-col" @click.away="isMenuModalOpen = false">
                            <div class="p-6 border-b border-[#D4AF37]/30 flex justify-between items-center bg-white rounded-t-lg">
                                <h3 class="font-serif text-2xl font-bold text-[#0D0D0D]">Thực Đơn Tam Thanh</h3>
                                <button type="button" @click="isMenuModalOpen = false" class="text-gray-500 hover:text-[#A61919]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <div class="p-6 overflow-y-auto flex-1 bg-white/50">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($menuItems as $product)
                                        <div class="flex gap-4 p-4 border border-[#D4AF37]/30 rounded bg-white items-center">
                                            <div class="w-20 h-20 flex-shrink-0 border border-[#D4AF37]/30 rounded overflow-hidden">
                                                @if($product->image_url)
                                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full bg-[#F7F2E8] flex items-center justify-center">
                                                        <span class="text-[#D4AF37] font-serif">(028) 3838 9999</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-1">
                                                <h4 class="font-serif font-bold text-[#0D0D0D] text-lg">{{ $product->name }}</h4>
                                                <p class="text-[#B88A20] font-bold">{{ number_format($product->price, 0, ',', '.') }} ₫</p>
                                            </div>
                                            <div>
                                                <!-- Add Button or Quantity Controls -->
                                                <template x-if="getCartItemQty({{ $product->id }}) === 0">
                                                    <button type="button" @click="addToCart({ id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->price }}, image: '{{ $product->image_url }}', stock: {{ $product->stock }} })" class="w-10 h-10 rounded-full bg-[#A61919] hover:bg-[#7A0F0F] text-white flex items-center justify-center transition-colors shadow-md" title="Thêm vào danh sách">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                    </button>
                                                </template>
                                                <template x-if="getCartItemQty({{ $product->id }}) > 0">
                                                    <div class="flex items-center gap-2">
                                                        <button type="button" @click="decreaseQuantity({{ $product->id }})" class="w-8 h-8 rounded-full border border-[#D4AF37] text-[#D4AF37] hover:bg-[#D4AF37] hover:text-white flex items-center justify-center transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                                        </button>
                                                        <input type="number" :value="getCartItemQty({{ $product->id }})" @change="updateQuantity({{ $product->id }}, $event.target.value)" class="w-14 px-1 text-center border-[#D4AF37]/50 rounded focus:border-[#A61919] focus:ring focus:ring-[#A61919]/20 font-bold text-[#0D0D0D]" min="1" max="{{ $product->stock }}">
                                                        <button type="button" @click="increaseQuantity({{ $product->id }})" class="w-8 h-8 rounded-full border border-[#D4AF37] text-[#D4AF37] hover:bg-[#D4AF37] hover:text-white flex items-center justify-center transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                        </button>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="p-4 border-t border-[#D4AF37]/30 bg-white rounded-b-lg flex justify-end">
                                <button type="button" @click="isMenuModalOpen = false" class="bg-[#D4AF37] hover:bg-[#B88A20] text-white font-bold py-2 px-6 rounded transition-colors">
                                    Hoàn Tất Chọn Món
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#A61919] hover:bg-[#7A0F0F] text-[#F7F2E8] font-bold py-4 px-4 rounded shadow-xl uppercase tracking-widest transition-colors duration-300 mt-6">
                    <span x-text="orderType === 'takeaway' ? 'XÁC NHẬN ĐẶT ĐƠN' : 'XÁC NHẬN ĐẶT BÀN'"></span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Flatpickr setup (assuming it's loaded in app.js or from CDN, if not this is just fallback to standard input type text but we can add CDN if needed) -->
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    /* Tùy chỉnh bảng chọn giờ Flatpickr sang trọng, rộng rãi, không bị cụt chữ */
    .flatpickr-calendar.hasTime.noCalendar {
        width: 252px !important;
        max-width: 260px !important;
        box-sizing: border-box !important;
        padding: 12px 14px !important;
        background: #ffffff !important;
        border: 1.5px solid #D4AF37 !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15) !important;
        border-radius: 12px !important;
        overflow: visible !important;
    }
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        height: 48px !important;
        max-height: 48px !important;
        line-height: 48px !important;
        gap: 4px !important;
        box-sizing: border-box !important;
        border: none !important;
        padding: 0 !important;
    }
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time .numInputWrapper {
        flex: 1 1 64px !important;
        width: 64px !important;
        height: 44px !important;
        background: #F9FAFB !important;
        border: 1px solid #D1D5DB !important;
        border-radius: 8px !important;
        box-sizing: border-box !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time .numInputWrapper:hover,
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time .numInputWrapper:focus-within {
        border-color: #A61919 !important;
        box-shadow: 0 0 0 2px rgba(166, 25, 25, 0.1) !important;
    }
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time input.flatpickr-hour,
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time input.flatpickr-minute {
        height: 100% !important;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-weight: 700 !important;
        font-size: 1.25rem !important;
        color: #111827 !important;
        text-align: center !important;
        background: transparent !important;
        padding: 0 !important;
    }
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time .flatpickr-time-separator {
        width: 14px !important;
        font-size: 1.35rem !important;
        font-weight: 800 !important;
        color: #A61919 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 44px !important;
    }
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time .flatpickr-am-pm {
        flex: 0 0 68px !important;
        width: 68px !important;
        min-width: 68px !important;
        height: 44px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-weight: 800 !important;
        font-size: 0.95rem !important;
        color: #A61919 !important;
        background: #FFF5E6 !important;
        border: 1.5px solid #D4AF37 !important;
        border-radius: 8px !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        box-sizing: border-box !important;
        transition: all 0.2s ease !important;
        margin: 0 0 0 4px !important;
    }
    .flatpickr-calendar.hasTime.noCalendar .flatpickr-time .flatpickr-am-pm:hover {
        background: #A61919 !important;
        color: #ffffff !important;
        border-color: #A61919 !important;
        box-shadow: 0 2px 8px rgba(166, 25, 25, 0.3) !important;
    }
    #reservation_time,
    .flatpickr-input {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function saveFormState() {
            try {
                const orderTypeEl = document.querySelector('input[name="order_type"]:checked');
                const formData = {
                    order_type: orderTypeEl ? orderTypeEl.value : 'dine-in',
                    table_id: document.querySelector('[name="table_id"]')?.value || '',
                    reservation_date: document.querySelector('[name="reservation_date"]')?.value || '',
                    reservation_time: document.querySelector('[name="reservation_time"]')?.value || '',
                    guest_count: document.querySelector('[name="guest_count"]')?.value || '',
                    note: document.querySelector('[name="note"]')?.value || '',
                };
                localStorage.setItem('reservation_form', JSON.stringify(formData));
            } catch (e) {}
        }

        const fp = flatpickr("#reservation_date", {
            altInput: true,
            altFormat: "d/m/Y",
            dateFormat: "Y-m-d",
            minDate: "today",
            locale: "vn",
            onChange: function() {
                saveFormState();
            }
        });

        const fpTime = flatpickr("#reservation_time", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            altInput: true,
            altFormat: "h:i K",
            time_24hr: false,
            locale: {
                amPM: ["A.M", "P.M"]
            },
            onChange: function() {
                saveFormState();
            }
        });

        // Ưu tiên query params từ chatbot (đặt bàn qua trợ lý ảo)
        const urlParams = new URLSearchParams(window.location.search);
        const chatDate = urlParams.get('date');
        const chatTime = urlParams.get('time');
        const chatGuests = urlParams.get('guests');
        const chatNote = urlParams.get('note');
        const chatTableId = urlParams.get('table_id');
        const chatType = urlParams.get('type');

        if (chatDate || chatTime || chatGuests || chatNote || chatTableId || chatType) {
            // Điền từ query params (ưu tiên hơn localStorage)
            if (chatType) {
                const radio = document.querySelector('input[name="order_type"][value="' + chatType + '"]');
                if (radio) {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change'));
                }
            }
            if (chatTableId) {
                const tableEl = document.querySelector('[name="table_id"]');
                if (tableEl) tableEl.value = chatTableId;
            }
            if (chatDate) {
                try {
                    fp.setDate(chatDate, true);
                } catch (e) {}
                const dateEl = document.querySelector('[name="reservation_date"]');
                if (dateEl) dateEl.value = chatDate;
            }
            if (chatTime) {
                try {
                    fpTime.setDate(chatTime, true);
                } catch (e) {}
                const timeEl = document.querySelector('[name="reservation_time"]');
                if (timeEl) timeEl.value = chatTime;
            }
            if (chatGuests) {
                const guestEl = document.querySelector('[name="guest_count"]');
                if (guestEl) guestEl.value = chatGuests;
            }
            if (chatNote) {
                const noteEl = document.querySelector('[name="note"]');
                if (noteEl) noteEl.value = chatNote;
            }

            // Đồng bộ ngay vào localStorage
            saveFormState();
        } else {
            // Khôi phục dữ liệu từ localStorage khi người dùng tải lại trang (F5)
            const savedForm = localStorage.getItem('reservation_form');
            if (savedForm) {
                try {
                    const formData = JSON.parse(savedForm);
                    if (formData.order_type) {
                        const radio = document.querySelector('input[name="order_type"][value="' + formData.order_type + '"]');
                        if (radio) {
                            radio.checked = true;
                            radio.dispatchEvent(new Event('change'));
                        }
                    }
                    if (formData.table_id) {
                        const tableEl = document.querySelector('[name="table_id"]');
                        if (tableEl) tableEl.value = formData.table_id;
                    }
                    if (formData.reservation_date) {
                        try {
                            fp.setDate(formData.reservation_date, true);
                        } catch (e) {}
                        const dateEl = document.querySelector('[name="reservation_date"]');
                        if (dateEl) dateEl.value = formData.reservation_date;
                    }
                    if (formData.reservation_time) {
                        try {
                            fpTime.setDate(formData.reservation_time, true);
                        } catch (e) {}
                        const timeEl = document.querySelector('[name="reservation_time"]');
                        if (timeEl) timeEl.value = formData.reservation_time;
                    }
                    if (formData.guest_count) {
                        const guestEl = document.querySelector('[name="guest_count"]');
                        if (guestEl) guestEl.value = formData.guest_count;
                    }
                    if (formData.note) {
                        const noteEl = document.querySelector('[name="note"]');
                        if (noteEl) noteEl.value = formData.note;
                    }
                } catch (e) {}
            }
        }

        // Tự động lưu form khi người dùng nhập liệu hoặc thay đổi bất kỳ ô nào
        document.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('input', saveFormState);
            element.addEventListener('change', saveFormState);
        });

        // Đảm bảo lưu dữ liệu ngay trước khi trang tải lại / đóng
        window.addEventListener('beforeunload', saveFormState);
    });

    const stockMap = {
        @foreach($menuItems as $p)
            {{ $p->id }}: {{ $p->stock }},
        @endforeach
    };

    function reservationCart() {
        return {
            isMenuModalOpen: false,
            paymentMethod: 'online',
            cart: [],
            loadCart() {
                const storedCart = localStorage.getItem('restaurant_cart');
                if (storedCart) {
                    try {
                        this.cart = JSON.parse(storedCart);
                        this.cart.forEach(item => {
                            if (typeof stockMap[item.id] !== 'undefined') {
                                item.stock = stockMap[item.id];
                            }
                        });
                    } catch (e) {
                        this.cart = [];
                    }
                }
            },
            saveCart() {
                localStorage.setItem('restaurant_cart', JSON.stringify(this.cart));
            },
            removeItem(id) {
                this.cart = this.cart.filter(item => item.id !== id);
                this.saveCart();
            },
            updateQuantity(id, qty) {
                qty = parseInt(qty);
                if (isNaN(qty) || qty < 1) {
                    this.removeItem(id);
                    return;
                }
                const item = this.cart.find(i => i.id === id);
                if (item) {
                    if (typeof item.stock !== 'undefined' && qty > item.stock) {
                        alert('Số lượng không đủ: Món "' + item.name + '" trong kho chỉ còn ' + item.stock + ' phần.');
                        item.quantity = item.stock;
                        this.saveCart();
                        return;
                    }
                    item.quantity = qty;
                    this.saveCart();
                }
            },
            increaseQuantity(id) {
                const item = this.cart.find(i => i.id === id);
                if (item) {
                    if (typeof item.stock !== 'undefined' && item.quantity >= item.stock) {
                        alert('Số lượng không đủ: Món "' + item.name + '" trong kho chỉ còn ' + item.stock + ' phần.');
                        return;
                    }
                    item.quantity++;
                    this.saveCart();
                }
            },
            decreaseQuantity(id) {
                const item = this.cart.find(i => i.id === id);
                if (item) {
                    if (item.quantity > 1) {
                        item.quantity--;
                        this.saveCart();
                    } else {
                        this.removeItem(id);
                    }
                }
            },
            addToCart(product) {
                const existing = this.cart.find(i => i.id === product.id);
                if (existing) {
                    if (typeof existing.stock !== 'undefined' && existing.quantity >= existing.stock) {
                        alert('Số lượng không đủ: Món "' + existing.name + '" trong kho chỉ còn ' + existing.stock + ' phần.');
                        return;
                    }
                    existing.quantity++;
                } else {
                    if (typeof product.stock !== 'undefined' && product.stock <= 0) {
                        alert('Số lượng không đủ: Món "' + product.name + '" đã hết hàng trong kho.');
                        return;
                    }
                    this.cart.push({
                        id: product.id,
                        name: product.name,
                        price: product.price,
                        image: product.image,
                        stock: product.stock,
                        quantity: 1
                    });
                }
                this.saveCart();
            },
            getCartItemQty(id) {
                const item = this.cart.find(i => i.id === id);
                return item ? item.quantity : 0;
            },
            get totalPrice() {
                return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            },
            formatPrice(price) {
                return new Intl.NumberFormat('vi-VN').format(price);
            }
        }
    }
</script>
@endpush
@endsection


@extends('layouts.app')
@section('title', 'Tạo Hóa Đơn Tại Quầy')
@section('content')
<div class="max-w-5xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('staff.orders.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-gray-900 mb-2">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách hóa đơn
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Tạo Hóa Đơn Mới Tại Quầy</h1>
            <p class="text-sm text-gray-500 mt-1">Tạo hóa đơn thanh toán Online MoMo hoặc Tiền mặt cho khách hàng</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 text-red-700 rounded shadow-sm">
            <div class="font-bold mb-1">Vui lòng kiểm tra lại:</div>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.orders.store') }}" method="POST" x-data="staffOrderForm()">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            
            <!-- Left Column: Order settings & Menu items -->
            <div class="md:col-span-8 space-y-6">
                
                <!-- 1. Order Type & Table -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500">1. Loại đơn & Địa điểm</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="p-3 border rounded-xl flex items-center gap-3 cursor-pointer transition"
                               :class="orderType === 'dine-in' ? 'border-[#A61919] ring-2 ring-[#A61919]/20 bg-red-50/20' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="order_type" value="dine-in" x-model="orderType" class="text-[#A61919] focus:ring-[#A61919]">
                            <div>
                                <span class="font-bold text-sm block text-gray-900">Ăn tại bàn</span>
                                <span class="text-xs text-gray-500">Phục vụ tại nhà hàng</span>
                            </div>
                        </label>
                        <label class="p-3 border rounded-xl flex items-center gap-3 cursor-pointer transition"
                               :class="orderType === 'takeaway' ? 'border-[#A61919] ring-2 ring-[#A61919]/20 bg-red-50/20' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="order_type" value="takeaway" x-model="orderType" class="text-[#A61919] focus:ring-[#A61919]">
                            <div>
                                <span class="font-bold text-sm block text-gray-900">Mua đem về</span>
                                <span class="text-xs text-gray-500">Khách mang đi</span>
                            </div>
                        </label>
                    </div>

                    <div x-show="orderType === 'dine-in'" class="pt-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Chọn bàn:</label>
                        <select name="table_id" class="w-full text-sm border-gray-300 rounded-lg focus:ring-[#A61919] focus:border-[#A61919]">
                            @foreach($tables as $table)
                                <option value="{{ $table->id }}">{{ $table->name }} (Sức chứa: {{ $table->capacity }} khách)</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- 2. Customer selection -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500">2. Khách hàng</h3>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 text-sm font-medium cursor-pointer">
                            <input type="radio" name="customer_type" value="guest" x-model="customerType" class="text-[#A61919] focus:ring-[#A61919]">
                            <span>Khách vãng lai tại quầy</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm font-medium cursor-pointer">
                            <input type="radio" name="customer_type" value="registered" x-model="customerType" class="text-[#A61919] focus:ring-[#A61919]">
                            <span>Khách có tài khoản</span>
                        </label>
                    </div>

                    <div x-show="customerType === 'guest'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Tên khách (tuỳ chọn):</label>
                            <input type="text" name="guest_name" value="Khách vãng lai" class="w-full text-sm border-gray-300 rounded-lg focus:ring-[#A61919] focus:border-[#A61919]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Số điện thoại (tuỳ chọn):</label>
                            <input type="text" name="guest_phone" placeholder="09xxxxxxxx" class="w-full text-sm border-gray-300 rounded-lg focus:ring-[#A61919] focus:border-[#A61919]">
                        </div>
                    </div>

                    <div x-show="customerType === 'registered'" class="pt-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Chọn tài khoản khách hàng:</label>
                        <select name="user_id" class="w-full text-sm border-gray-300 rounded-lg focus:ring-[#A61919] focus:border-[#A61919]">
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- 3. Menu items selection -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500">3. Chọn món ăn</h3>
                        <span class="text-xs text-gray-400">Chọn số lượng cho các món</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-96 overflow-y-auto p-1">
                        @foreach($menuItems as $product)
                            <div class="p-3 border border-gray-200 rounded-xl flex items-center gap-3 bg-white hover:border-[#D4AF37] transition">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-14 h-14 object-cover rounded-lg shrink-0 border border-gray-100">
                                @else
                                    <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center shrink-0 text-gray-400">
                                        <i class="fas fa-utensils"></i>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-sm text-gray-900 truncate">{{ $product->name }}</h4>
                                    <p class="text-xs text-[#A61919] font-bold">{{ number_format($product->price, 0, ',', '.') }} đ</p>
                                    <span class="text-[10px] text-gray-400">Kho: {{ $product->stock }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" @click="decreaseQty({{ $product->id }})" class="w-7 h-7 rounded border border-gray-300 text-gray-600 hover:bg-gray-100 flex items-center justify-center font-bold text-sm">-</button>
                                    <input type="number" :name="'items[' + {{ $product->id }} + ']'" :value="getQty({{ $product->id }})" @change="setQty({{ $product->id }}, $event.target.value, {{ $product->price }}, {{ $product->stock }})" class="w-12 text-center text-xs font-bold border-gray-300 rounded p-1" min="0" max="{{ $product->stock }}">
                                    <button type="button" @click="increaseQty({{ $product->id }}, {{ $product->price }}, {{ $product->stock }})" class="w-7 h-7 rounded bg-[#A61919] hover:bg-[#7A0F0F] text-white flex items-center justify-center font-bold text-sm">+</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- Right Column: Payment & Summary -->
            <div class="md:col-span-4 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border-2 border-[#D4AF37] p-6 space-y-6 sticky top-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block mb-1">Phương thức thanh toán</span>
                        <div class="space-y-2 mt-2">
                            <label class="p-3 border rounded-xl flex items-center gap-3 cursor-pointer transition"
                                   :class="paymentMethod === 'online' ? 'border-[#A61919] ring-2 ring-[#A61919]/20 bg-red-50/20' : 'border-gray-200 hover:border-gray-300'">
                                <input type="radio" name="payment_method" value="online" x-model="paymentMethod" class="text-[#A61919] focus:ring-[#A61919]">
                                <div>
                                    <span class="font-bold text-xs block text-gray-900">Thanh toán Online (MoMo)</span>
                                    <span class="text-[11px] text-gray-500">Hiện mã QR cho khách quét</span>
                                </div>
                            </label>
                            <label class="p-3 border rounded-xl flex items-center gap-3 cursor-pointer transition"
                                   :class="paymentMethod === 'cash' ? 'border-[#A61919] ring-2 ring-[#A61919]/20 bg-red-50/20' : 'border-gray-200 hover:border-gray-300'">
                                <input type="radio" name="payment_method" value="cash" x-model="paymentMethod" class="text-[#A61919] focus:ring-[#A61919]">
                                <div>
                                    <span class="font-bold text-xs block text-gray-900">Tiền mặt tại quầy</span>
                                    <span class="text-[11px] text-gray-500">Thu trực tiếp tiền mặt</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="pt-4 border-t border-gray-200 space-y-2">
                        <div class="flex justify-between text-xs text-gray-600">
                            <span>Số món đã chọn:</span>
                            <span class="font-bold text-gray-900" x-text="totalItemCount"></span>
                        </div>
                        <div class="flex justify-between items-center text-sm font-bold text-gray-900 pt-2 border-t border-gray-100">
                            <span>TỔNG TIỀN:</span>
                            <span class="text-2xl font-black text-[#A61919]" x-text="formatMoney(totalAmount) + ' đ'"></span>
                        </div>
                    </div>

                    <button type="submit" :disabled="totalItemCount === 0" 
                            class="w-full py-4 bg-[#A61919] hover:bg-[#7A0F0F] disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold text-sm uppercase tracking-wider rounded-xl shadow-lg transition">
                        <i class="fas fa-qrcode mr-2"></i> Tạo Hóa Đơn & Mã QR
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    function staffOrderForm() {
        return {
            orderType: 'dine-in',
            customerType: 'guest',
            paymentMethod: 'online',
            selectedItems: {}, // productId: { qty, price }
            
            getQty(id) {
                return this.selectedItems[id] ? this.selectedItems[id].qty : 0;
            },
            setQty(id, qty, price, maxStock) {
                qty = parseInt(qty) || 0;
                if (qty > maxStock) qty = maxStock;
                if (qty <= 0) {
                    delete this.selectedItems[id];
                } else {
                    this.selectedItems[id] = { qty: qty, price: price };
                }
            },
            increaseQty(id, price, maxStock) {
                let current = this.getQty(id);
                if (current < maxStock) {
                    this.selectedItems[id] = { qty: current + 1, price: price };
                }
            },
            decreaseQty(id) {
                let current = this.getQty(id);
                if (current > 1) {
                    this.selectedItems[id].qty = current - 1;
                } else {
                    delete this.selectedItems[id];
                }
            },
            get totalItemCount() {
                return Object.values(this.selectedItems).reduce((sum, item) => sum + item.qty, 0);
            },
            get totalAmount() {
                return Object.values(this.selectedItems).reduce((sum, item) => sum + (item.qty * item.price), 0);
            },
            formatMoney(amount) {
                return new Intl.NumberFormat('vi-VN').format(amount);
            }
        };
    }
</script>
@endsection

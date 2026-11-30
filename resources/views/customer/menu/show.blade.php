@extends('layouts.frontend')
@section('title', $product->name . ' - Chi tiết món ăn')
@section('content')
<div x-data="menuAndCart()" x-init="initCart()" class="bg-[#F7F2E8] min-h-screen pb-20 pt-24">
    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <nav class="flex text-sm font-medium text-gray-500 uppercase tracking-wide">
            <a href="{{ route('customer.menu.index') }}" class="hover:text-[#A61919] transition-colors">Thực đơn</a>
            <span class="mx-3">/</span>
            <span class="text-[#0D0D0D]">{{ $product->category }}</span>
        </nav>
    </div>

    <!-- Product Detail Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-xl overflow-hidden border border-[#D4AF37]/30 flex flex-col md:flex-row">
            
            <!-- Image Side -->
            <div class="w-full md:w-1/2 relative bg-black h-80 md:h-auto min-h-[400px]">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop';" class="absolute inset-0 w-full h-full object-cover opacity-90 hover:opacity-100 transition-opacity duration-500">
            </div>
            
            <!-- Content Side -->
            <div class="w-full md:w-1/2 p-8 md:p-12 lg:p-16 flex flex-col justify-center">
                <div class="w-16 h-1 bg-[#D4AF37] mb-6"></div>
                <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#0D0D0D] mb-4">{{ $product->name }}</h1>
                <div class="text-[#B88A20] font-bold text-3xl mb-2" x-text="formatMoney({{ $product->price }})"></div>
                <div class="text-sm text-gray-500 mb-8">Kho: <strong class="{{ $product->stock > 0 ? 'text-green-700' : 'text-red-600' }}">{{ $product->stock }}</strong> phần</div>
                
                <div class="prose prose-sm text-gray-600 mb-10 leading-relaxed">
                    <p>{{ $product->description }}</p>
                    <p class="mt-4 text-xs italic text-gray-400">* Hình ảnh chỉ mang tính chất minh hoạ. Các nguyên liệu có thể thay đổi theo mùa.</p>
                </div>
                
                <div class="mt-auto pt-8 border-t border-gray-100">
                    <button @click="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->image_url }}', {{ $product->stock }})" 
                            class="w-full flex justify-center items-center rounded bg-[#0D0D0D] px-8 py-4 text-base font-bold uppercase tracking-widest text-white shadow-sm hover:bg-[#A61919] transition-colors duration-300">
                        Thêm vào đồ ăn
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-24">
        <div class="text-center mb-10">
            <h3 class="font-serif text-3xl font-bold text-[#0D0D0D]">Các Món Cùng Loại</h3>
            <div class="w-16 h-0.5 bg-[#D4AF37] mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($relatedProducts as $related)
            <div class="group relative bg-white border border-[#D4AF37]/20 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <a href="{{ route('customer.menu.show', $related->id) }}" class="block absolute inset-0 z-10"></a>
                <div class="h-48 w-full overflow-hidden bg-black relative">
                    <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="h-full w-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700">
                </div>
                <div class="p-5 text-center relative z-20 pointer-events-none">
                    <h3 class="font-serif text-lg font-bold text-[#0D0D0D] mb-2">{{ $related->name }}</h3>
                    <p class="text-[#B88A20] font-bold" x-text="formatMoney({{ $related->price }})"></p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Floating Bubble Cart -->
    <div class="fixed bottom-8 right-8 z-40 floating-cart-bubble">
        <button @click="isCartOpen = true" class="relative bg-[#A61919] text-[#F7F2E8] p-4 rounded-full shadow-2xl hover:bg-[#7A0F0F] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-2 border-[#D4AF37]/50">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <span x-show="totalItems > 0" x-text="totalItems" class="absolute -top-2 -right-2 bg-[#D4AF37] text-black text-xs font-bold w-7 h-7 flex items-center justify-center rounded-full border-2 border-[#A61919] shadow" style="display: none;"></span>
        </button>
    </div>

    <!-- Slide-over Cart Modal -->
    <div x-show="isCartOpen" style="display: none;" class="relative z-50" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
        <div x-show="isCartOpen" x-transition.opacity class="fixed inset-0 bg-[#0D0D0D]/80 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                    <div x-show="isCartOpen" x-transition:enter="transform transition ease-in-out duration-500" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transform transition ease-in-out duration-500" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="pointer-events-auto w-screen max-w-md" @click.away="isCartOpen = false">
                        <div class="flex h-full flex-col bg-[#F7F2E8] shadow-2xl border-l-4 border-[#A61919]">
                            <!-- Cart Header -->
                            <div class="flex items-start justify-between px-4 py-6 sm:px-6 bg-[#0D0D0D] text-[#F7F2E8]">
                                <h2 class="text-xl font-serif font-bold uppercase tracking-widest" id="slide-over-title">Đồ Ăn Đã Chọn</h2>
                                <div class="ml-3 flex h-7 items-center">
                                    <button type="button" @click="isCartOpen = false" class="relative -m-2 p-2 text-gray-400 hover:text-[#D4AF37] transition-colors">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </div>
                            <!-- Cart Items -->
                            <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                                <div class="mt-8">
                                    <div class="flow-root">
                                        <ul role="list" class="-my-6 divide-y divide-[#D4AF37]/30">
                                            <template x-if="cart.length === 0">
                                                <li class="py-12 text-center text-gray-500 font-serif italic">Giỏ hàng trống</li>
                                            </template>
                                            <template x-for="item in cart" :key="item.id">
                                                <li class="flex py-6">
                                                    <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded border border-[#D4AF37]/30 bg-black">
                                                        <template x-if="item.image">
                                                            <img :src="item.image" :alt="item.name" class="h-full w-full object-cover opacity-90">
                                                        </template>
                                                        <template x-if="!item.image">
                                                            <div class="h-full w-full flex items-center justify-center bg-gray-100 text-gray-400">
                                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    <div class="ml-4 flex flex-1 flex-col">
                                                        <div>
                                                            <div class="flex justify-between text-base font-bold text-[#0D0D0D]">
                                                                <h3 class="font-serif"><a href="#" x-text="item.name"></a></h3>
                                                                <p class="ml-4 text-[#B88A20]" x-text="formatMoney(item.price * item.quantity)"></p>
                                                            </div>
                                                        </div>
                                                        <div class="flex flex-1 items-end justify-between text-sm">
                                                            <div class="flex items-center border border-gray-300 rounded overflow-hidden">
                                                                <button @click="updateQuantity(item.id, -1)" class="px-2 py-1 text-gray-600 hover:bg-gray-100 transition-colors">-</button>
                                                                <input type="number" 
                                                                       :value="item.quantity" 
                                                                       @change="updateItemQuantity(item.id, $event.target.value)"
                                                                       class="w-12 text-center font-medium border-0 focus:ring-0 p-0 text-[#0D0D0D] bg-transparent h-8 no-spinners"
                                                                       min="1">
                                                                <button @click="updateQuantity(item.id, 1)" class="px-2 py-1 text-gray-600 hover:bg-gray-100 transition-colors">+</button>
                                                            </div>
                                                            <div class="flex">
                                                                <button @click="removeFromCart(item.id)" type="button" class="font-bold text-[#A61919] hover:text-[#7A0F0F]">Xoá</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Cart Footer -->
                            <div class="border-t border-[#D4AF37]/30 px-4 py-6 sm:px-6 bg-white">
                                <div class="flex justify-between text-lg font-bold text-[#0D0D0D] mb-4">
                                    <p class="font-serif uppercase tracking-wider">Tổng cộng</p>
                                    <p class="text-[#A61919]" x-text="formatMoney(totalPrice)"></p>
                                </div>
                                <div class="mt-6">
                                    <button @click="proceedToBooking()" :disabled="cart.length === 0" 
                                            :class="cart.length === 0 ? 'bg-gray-300 cursor-not-allowed' : 'bg-[#A61919] hover:bg-[#7A0F0F]'"
                                            class="flex w-full items-center justify-center rounded px-6 py-4 text-base font-bold text-white shadow-sm uppercase tracking-widest transition-colors">
                                        <span x-text="orderType === 'takeaway' ? 'TIẾN HÀNH THANH TOÁN' : 'TIẾN HÀNH ĐẶT BÀN'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div x-show="toast.visible" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform translate-y-10 opacity-0"
         x-transition:enter-end="transform translate-y-0 opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="transform translate-y-0 opacity-100"
         x-transition:leave-end="transform translate-y-10 opacity-0"
         class="fixed bottom-24 right-6 bg-[#A61919] text-white px-6 py-3 rounded shadow-xl z-50 flex items-center border border-[#D4AF37]" style="display: none;">
        <svg class="w-5 h-5 mr-3 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <span class="font-medium font-serif" x-text="toast.message"></span>
    </div>
</div>

@push('styles')
<style>
    .no-spinners::-webkit-inner-spin-button, 
    .no-spinners::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    .no-spinners {
        -moz-appearance: textfield;
    }
</style>
@endpush

@push('scripts')
<script>
    function menuAndCart() {
        return {
            isCartOpen: false,
            orderType: new URLSearchParams(window.location.search).get('type') || 'dine-in',
            cart: [],
            toast: {
                visible: false,
                message: ''
            },
            
            initCart() {
                const storedCart = localStorage.getItem('restaurant_cart');
                if (storedCart) {
                    try {
                        this.cart = JSON.parse(storedCart);
                    } catch (e) {
                        this.cart = [];
                    }
                }
            },

            addToCart(id, name, price, image, stock) {
                const existingItem = this.cart.find(item => item.id === id);
                if (existingItem) {
                    if (typeof existingItem.stock !== 'undefined' && existingItem.quantity >= existingItem.stock) {
                        this.showToast('Số lượng không đủ (trong kho còn ' + existingItem.stock + ')');
                        return;
                    }
                    existingItem.quantity += 1;
                } else {
                    if (typeof stock !== 'undefined' && stock <= 0) {
                        this.showToast('Số lượng không đủ (đã hết món)');
                        return;
                    }
                    this.cart.push({ id, name, price, image, quantity: 1, stock: stock });
                }
                this.saveCart();
                this.showToast('Đã thêm ' + name + ' vào danh sách!');
            },
            
            updateQuantity(id, change) {
                const item = this.cart.find(i => i.id === id);
                if (item) {
                    if (change > 0 && typeof item.stock !== 'undefined' && item.quantity + change > item.stock) {
                        this.showToast('Số lượng không đủ (trong kho còn ' + item.stock + ')');
                        return;
                    }
                    item.quantity += change;
                    if (item.quantity <= 0) {
                        this.removeFromCart(id);
                    } else {
                        this.saveCart();
                    }
                }
            },
            
            updateItemQuantity(id, newValue) {
                const item = this.cart.find(i => i.id === id);
                if (item) {
                    let qty = parseInt(newValue);
                    if (isNaN(qty) || qty <= 0) {
                        qty = 1;
                    }
                    if (typeof item.stock !== 'undefined' && qty > item.stock) {
                        this.showToast('Số lượng không đủ (trong kho còn ' + item.stock + ')');
                        item.quantity = item.stock;
                        this.saveCart();
                        return;
                    }
                    item.quantity = qty;
                    this.saveCart();
                }
            },
            
            removeFromCart(id) {
                this.cart = this.cart.filter(item => item.id !== id);
                this.saveCart();
            },
            
            saveCart() {
                localStorage.setItem('restaurant_cart', JSON.stringify(this.cart));
            },
            
            get totalItems() {
                return this.cart.reduce((total, item) => total + item.quantity, 0);
            },
            
            get totalPrice() {
                return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            },
            
            formatMoney(amount) {
                return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
            },
            
            showToast(msg) {
                this.toast.message = msg;
                this.toast.visible = true;
                setTimeout(() => {
                    this.toast.visible = false;
                }, 3000);
            },
            
            proceedToBooking() {
                window.location.href = "{{ route('customer.reservations.create') }}?type=" + this.orderType;
            }
        }
    }
</script>
@endpush
@endsection

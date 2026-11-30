@extends('layouts.frontend')
@section('title', 'Thực đơn Nhà hàng')
@section('content')
<div x-data="menuAndCart()" x-init="initCart()" class="bg-[#F7F2E8] min-h-screen pb-20 pt-24">
    <!-- Menu Header -->
    <div class="text-center mb-12 px-4 flex flex-col items-center">
        <div class="w-12 h-12 mb-4 bg-[#A61919] rounded-full flex items-center justify-center border-2 border-[#D4AF37] shadow-[0_0_10px_rgba(212,175,55,0.3)]">
            <span class="text-[#D4AF37] font-serif font-bold text-2xl" style="line-height: 1; transform: translateY(-1px);">清</span>
        </div>
        <h4 class="text-[#A61919] font-bold tracking-widest uppercase text-sm mb-2">Tam Thanh</h4>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#0D0D0D]">Thực Đơn Tinh Hoa</h1>
        <div class="w-24 h-1 bg-[#D4AF37] mx-auto mt-6"></div>
    </div>

    <!-- Categories Navigation (Sticky) -->
    <div class="sticky top-[57px] z-30 bg-[#F7F2E8]/90 backdrop-blur-md border-y border-[#D4AF37]/20 py-4 mb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex overflow-x-auto hide-scroll pb-2 gap-4 justify-start md:justify-center items-center">
                <button @click="activeCategory = 'all'" 
                        :class="activeCategory === 'all' ? 'bg-[#A61919] text-[#F7F2E8] border-[#A61919]' : 'bg-transparent text-[#0D0D0D] border-[#D4AF37]/50 hover:border-[#A61919] hover:text-[#A61919]'"
                        class="whitespace-nowrap px-6 py-2 border uppercase text-sm font-bold tracking-wider rounded-full transition-all duration-300">
                    Tất cả
                </button>
                @foreach($productsByCategory as $categoryName => $products)
                    <button @click="activeCategory = '{{ Str::slug($categoryName ?: 'khac') }}'" 
                            :class="activeCategory === '{{ Str::slug($categoryName ?: 'khac') }}' ? 'bg-[#A61919] text-[#F7F2E8] border-[#A61919]' : 'bg-transparent text-[#0D0D0D] border-[#D4AF37]/50 hover:border-[#A61919] hover:text-[#A61919]'"
                            class="whitespace-nowrap px-6 py-2 border uppercase text-sm font-bold tracking-wider rounded-full transition-all duration-300">
                        {{ $categoryName ?: 'Món Khác' }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        @forelse($productsByCategory as $categoryName => $products)
            <div class="mb-16" x-show="activeCategory === 'all' || activeCategory === '{{ Str::slug($categoryName ?: 'khac') }}'" x-transition.opacity.duration.300ms>
                
                <!-- Category Title -->
                <div class="flex items-center mb-8">
                    <h2 class="font-serif text-3xl font-bold text-[#0D0D0D]">
                        {{ $categoryName ?: 'Khác' }}
                    </h2>
                    <div class="flex-grow ml-6 border-b border-[#D4AF37]/40"></div>
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($products as $product)
                    <a href="{{ route('customer.menu.show', $product->id) }}" class="block group bg-white rounded border border-[#D4AF37]/20 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full cursor-pointer">
                        
                        <!-- Image -->
                        <div class="aspect-w-4 aspect-h-3 bg-[#0D0D0D] relative overflow-hidden">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop';" class="w-full h-56 object-cover object-center group-hover:scale-105 transition duration-500 opacity-90 group-hover:opacity-100">
                            @else
                                <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop" alt="Placeholder" class="w-full h-56 object-cover object-center group-hover:scale-105 transition duration-500 opacity-80">
                            @endif
                            
                            @if($product->stock_status === 'out_of_stock' || $product->stock <= 0)
                                <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
                                    <span class="text-white border-2 border-white px-4 py-1 uppercase font-bold tracking-widest transform -rotate-12">Hết hàng</span>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex flex-col flex-grow text-center relative bg-white">
                            <!-- Small gold accent line -->
                            <div class="w-12 h-0.5 bg-[#D4AF37] mx-auto mb-4"></div>
                            
                            <h3 class="font-serif text-xl font-bold text-[#0D0D0D] group-hover:text-[#A61919] transition-colors line-clamp-2 mb-2">
                                {{ $product->name }}
                            </h3>
                            
                            <p class="text-sm text-gray-500 mb-6 line-clamp-2">{{ $product->short_description ?: Str::limit($product->description, 80) }}</p>

                            <div class="mt-auto">
                                <div class="text-[#B88A20] font-bold text-xl mb-4">
                                    {{ number_format($product->price, 0, ',', '.') }} ₫
                                </div>
                                
                                <div class="text-xs text-gray-500 mb-2 flex justify-between items-center">
                                    <span>Kho: <strong class="text-[#A61919]">{{ $product->stock }}</strong></span>
                                </div>
                                <!-- Add to cart button (stops propagation to avoid opening modal) -->
                                @if($product->stock_status !== 'out_of_stock' && $product->stock > 0)
                                    <button @click.prevent="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->image_url ?: '' }}', {{ $product->stock }})" 
                                            class="w-full py-2 border border-[#0D0D0D] text-[#0D0D0D] hover:bg-[#A61919] hover:text-white hover:border-[#A61919] font-bold uppercase tracking-wider text-sm transition-colors">
                                        Thêm món
                                    </button>
                                @else
                                    <button disabled class="w-full py-2 border border-gray-300 text-gray-400 cursor-not-allowed font-bold uppercase tracking-wider text-sm">
                                        Hết hàng
                                    </button>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-white border border-[#D4AF37]/30">
                <h3 class="font-serif text-2xl font-bold text-[#0D0D0D]">Thực đơn đang cập nhật</h3>
            </div>
        @endforelse
    </div>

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
                                                <li class="py-12 text-center text-gray-500 font-serif">Chưa có món ăn nào được chọn.</li>
                                            </template>
                                            <template x-for="item in cart" :key="item.id">
                                                <li class="flex py-6">
                                                    <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded border border-[#D4AF37]/30">
                                                        <img :src="item.image || 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=200&q=80'" alt="" class="h-full w-full object-cover object-center">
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
                                                                <button @click="removeFromCart(item.id)" type="button" class="font-bold text-[#A61919] hover:text-[#7A0F0F]">Xóa</button>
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
    .hide-scroll::-webkit-scrollbar {
        display: none;
    }
    .hide-scroll {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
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
            activeCategory: 'all',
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
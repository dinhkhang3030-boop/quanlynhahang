@php
    // Get top 3 best selling products based on order items
    $bestsellers = \App\Models\Product::select('products.*')
        ->join('order_items', 'products.id', '=', 'order_items.menu_item_id')
        ->selectRaw('SUM(order_items.quantity) as total_ordered')
        ->where('products.is_visible', true)
        ->groupBy('products.id', 'products.name', 'products.sku', 'products.category', 'products.brand', 'products.price', 'products.import_price', 'products.stock', 'products.stock_status', 'products.primary_image', 'products.gallery', 'products.short_description', 'products.description', 'products.is_visible', 'products.created_at', 'products.updated_at')
        ->orderByDesc('total_ordered')
        ->take(3)
        ->get();

    // Fallback if there are not enough ordered products
    if ($bestsellers->count() < 3) {
        $needed = 3 - $bestsellers->count();
        $fallback = \App\Models\Product::where('is_visible', true)
            ->whereNotIn('id', $bestsellers->pluck('id')->toArray())
            ->take($needed)
            ->get();
        $bestsellers = $bestsellers->concat($fallback);
    }
@endphp

<section id="bestseller" class="py-20 bg-[#F7F2E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h4 class="text-[#A61919] font-bold tracking-widest uppercase text-sm mb-2">Thực Đơn Nổi Bật</h4>
            <h2 class="font-serif text-4xl md:text-5xl text-[#0D0D0D] font-bold">Món Ăn Bán Chạy Nhất</h2>
            <div class="w-24 h-1 bg-[#D4AF37] mx-auto mt-6"></div>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @foreach($bestsellers as $product)
            <div class="group bg-white rounded border border-[#D4AF37]/30 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 relative flex flex-col">
                <!-- Badge -->
                <div class="absolute top-4 right-4 z-10 bg-[#A61919] text-white text-xs font-bold px-3 py-1 uppercase tracking-wider rounded-sm">
                    Bestseller
                </div>
                <!-- Image -->
                <div class="overflow-hidden aspect-[4/3] bg-[#0D0D0D] relative">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" 
                             alt="{{ $product->name }}" 
                             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=2070&auto=format&fit=crop';"
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                    @else
                        <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=2070&auto=format&fit=crop" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500 opacity-80">
                    @endif
                </div>
                <!-- Content -->
                <div class="p-6 text-center flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-serif text-2xl font-bold text-[#0D0D0D] mb-2 group-hover:text-[#A61919] transition-colors line-clamp-1" title="{{ $product->name }}">{{ $product->name }}</h3>
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $product->description ?: 'Món ăn đặc sắc với công thức chế biến độc quyền mang lại hương vị tuyệt hảo tại Tam Thanh.' }}</p>
                    </div>
                    <div>
                        <div class="text-[#B88A20] font-bold text-xl mb-4">{{ number_format($product->price, 0, ',', '.') }} ₫</div>
                        <a href="{{ route('customer.menu.index') }}" class="inline-block border-b-2 border-[#A61919] text-[#0D0D0D] font-semibold text-sm uppercase pb-1 hover:text-[#A61919] transition-colors">
                            Xem Món
                        </a>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('customer.menu.index') }}" class="inline-block px-8 py-3 bg-transparent border border-[#0D0D0D] text-[#0D0D0D] hover:bg-[#0D0D0D] hover:text-[#F7F2E8] font-bold uppercase tracking-wider rounded transition-colors duration-300">
                Xem Toàn Bộ Thực Đơn
            </a>
        </div>
    </div>
</section>

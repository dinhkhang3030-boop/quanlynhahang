@extends('layouts.app') 
 
@section('title', 'Danh sách món ăn') 
 
@section('content') 
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Breadcrumb Navigation --> 
        <nav class="breadcrumb mb-4 text-sm text-gray-500" aria-label="Breadcrumb"> 
            <a href="{{ route('products.index') }}" class="hover:text-[#A61919] text-[#D4AF37] font-medium transition-colors">Hệ thống</a> 
            <span class="mx-2">/</span> 
            <span class="text-gray-700 font-medium">Thực đơn</span> 
        </nav> 
     
        <!-- Page Header & Action CTA --> 
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4"> 
            <div> 
                <h1 class="text-3xl font-serif font-bold text-[#0D0D0D]">Quản lý danh mục thực đơn</h1> 
                <div class="w-12 h-1 bg-[#D4AF37] mt-2 mb-2"></div>
                <p class="text-sm text-gray-500">Theo dõi tình trạng tồn kho, giá cả, và quản lý trực quan danh mục món ăn của bạn.</p> 
            </div> 
     
           {{-- AUTHORIZATION CONDITION: ONLY SHOW ADD BUTTON IF ADMIN --}}
            @if (auth()->check() && auth()->user()->role === 'admin')
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Nút Import JSON --}}
                    <form action="{{ route('products.import-json') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="json_file" id="json-import-input" accept=".json,application/json"
                               class="hidden" onchange="if(this.files.length) this.form.submit();">
                        <label for="json-import-input"
                               class="inline-flex items-center px-5 py-2.5 bg-white hover:bg-[#F7F2E8] text-[#0D0D0D] border border-[#D4AF37] rounded text-xs font-bold uppercase tracking-wider cursor-pointer transition shadow-sm">
                            <svg class="w-4 h-4 me-2 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>Import JSON</span>
                        </label>
                    </form>

                    {{-- Nút Thêm món ăn mới --}}
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center px-6 py-2.5 bg-[#0D0D0D] border border-[#D4AF37] rounded text-xs font-bold text-white uppercase tracking-wider hover:bg-[#A61919] transition shadow-sm">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Thêm món ăn mới</span>
                    </a>
                </div>
            @endif
        </div>

        {{-- Thông báo kết quả --}}
        @if (session('success'))
            <div class="mb-6 p-4 rounded bg-green-50 border border-green-300 text-green-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 rounded bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @error('json_file')
            <div class="mb-6 p-4 rounded bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
                {{ $message }}
            </div>
        @enderror
        <!-- Statistics Cards --> 
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8"> 
            <div class="bg-white p-6 rounded border border-[#D4AF37]/30 shadow-md flex items-center justify-between"> 
                <div> 
                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">TỔNG SỐ MÓN</div> 
                    <div class="text-3xl font-serif font-extrabold text-[#0D0D0D] mt-1">{{ $products->count() }}</div> 
                </div> 
                <div class="p-4 bg-[#D4AF37]/20 text-[#A61919] rounded-full"> 
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2" stroke-width="2"/><line x1="2" y1="10" x2="22" y2="10" stroke-width="2"/></svg> 
                </div> 
            </div> 
     
            <div class="bg-white p-6 rounded border border-[#D4AF37]/30 shadow-md flex items-center justify-between"> 
                <div> 
                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">CÒN HÀNG</div> 
                    <div class="text-3xl font-serif font-extrabold text-green-700 mt-1">{{ $products->where('stock', '>', 0)->count() }}</div> 
                </div> 
                <div class="p-4 bg-green-50 text-green-600 rounded-full border border-green-100"> 
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 
                </div> 
            </div> 
     
            <div class="bg-white p-6 rounded border border-[#D4AF37]/30 shadow-md flex items-center justify-between"> 
                <div> 
                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">HẾT HÀNG</div> 
                    <div class="text-3xl font-serif font-extrabold text-red-700 mt-1">{{ $products->where('stock', '<=', 0)->count() }}</div> 
                </div> 
                <div class="p-4 bg-red-50 text-red-600 rounded-full border border-red-100"> 
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke-width="2"/><line x1="12" y1="16" x2="12.01" y2="16" stroke-width="2"/></svg> 
                </div> 
            </div> 
        </div> 
     
        <!-- Data Table Card --> 
        <div class="bg-white rounded border border-[#D4AF37]/30 shadow-lg overflow-hidden"> 
            <div class="p-6 bg-[#F7F2E8] border-b border-[#D4AF37]/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"> 
                <h2 class="text-xl font-serif font-bold text-[#0D0D0D]">Danh sách món ăn</h2> 
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto"> 
                    <!-- Lọc theo danh mục -->
                    <select id="category-filter" class="w-full sm:w-48 px-4 py-2 border border-[#D4AF37]/50 rounded text-sm focus:ring-[#D4AF37] focus:border-[#D4AF37] bg-white text-[#0D0D0D]">
                        <option value="">Tất cả danh mục</option>
                        <option value="Khai vị">Khai vị</option>
                        <option value="Đồ ăn">Đồ ăn</option>
                        <option value="Nước Uống">Nước Uống</option>
                        <option value="Tráng Miệng">Tráng Miệng</option>
                    </select>
                    <!-- Tìm kiếm -->
                    <input type="search" id="search-input" class="w-full sm:w-64 px-4 py-2 border border-[#D4AF37]/50 rounded text-sm focus:ring-[#D4AF37] focus:border-[#D4AF37] bg-white text-[#0D0D0D]" placeholder="Tìm kiếm theo tên món ăn..."> 
                </div> 
            </div> 
     
            <div class="overflow-x-auto"> 
                <table class="min-w-full divide-y divide-gray-200" id="products-table"> 
                    <thead class="bg-gray-50"> 
                        <tr> 
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">STT</th> 
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tên món ăn</th> 
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Đơn giá</th> 
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tồn kho</th> 
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Thao tác</th> 
                        </tr> 
                    </thead> 
                    <tbody class="bg-white divide-y divide-gray-200"> 
                        @forelse ($products as $product) 
                            <tr class="product-row hover:bg-gray-50 transition" data-name="{{ strtolower($product->name) }}" data-category="{{ $product->category }}"> 
                                <td class="px-6 py-5 whitespace-nowrap text-sm font-bold text-gray-500">{{ $loop->iteration }}</td> 
                                <td class="px-6 py-5 flex items-center gap-4">
                                    @if($product->primary_image)
                                        <div class="shrink-0 h-12 w-12 rounded overflow-hidden bg-gray-100 border border-[#D4AF37]/30">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                        </div>
                                    @else
                                        <div class="shrink-0 h-12 w-12 rounded bg-[#F7F2E8] border border-[#D4AF37]/30 flex items-center justify-center">
                                            <svg class="h-6 w-6 text-[#D4AF37]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('products.show', $product->id) }}" class="text-base font-serif font-bold text-[#A61919] hover:text-[#7A0F0F]"> 
                                            {{ $product->name }} 
                                        </a> 
                                        @if ($product->sku || $product->category) 
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $product->sku ?: 'No SKU' }} 
                                                @if($product->category) &bull; <span class="text-[#D4AF37]">{{ $product->category }}</span> @endif
                                            </div> 
                                        @endif
                                    </div>
                                </td> 
                                <td class="px-6 py-5 whitespace-nowrap text-sm font-bold text-[#0D0D0D]"> 
                                    {{ number_format($product->price, 0, ',', '.') }} ₫ 
                                </td> 
                                <td class="px-6 py-5 whitespace-nowrap"> 
                                    @if ($product->stock_status === 'in_stock' || $product->stock > 0) 
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded text-xs font-bold bg-green-100 text-green-800 border border-green-200"> 
                                            Còn hàng ({{ $product->stock }}) 
                                        </span> 
                                    @elseif ($product->stock_status === 'on_backorder')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200"> 
                                            Chờ nhập 
                                        </span>
                                    @else 
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded text-xs font-bold bg-red-100 text-red-800 border border-red-200"> 
                                            Hết hàng 
                                        </span> 
                                    @endif 
                                </td> 
                                <td class="px-6 py-5 whitespace-nowrap text-right text-sm font-medium"> 
                                    <div class="flex items-center justify-end gap-3"> 
                                        <a href="{{ route('products.show', $product->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-md transition-colors text-sm font-medium">Xem</a> 
                                        @if (auth()->check() && auth()->user()->role === 'admin') 
                                            <a href="{{ route('products.edit', $product->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md transition-colors text-sm font-medium">Sửa</a> 
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Xóa món ăn này?');"> 
                                                @csrf 
                                                @method('DELETE') 
                                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-md transition-colors text-sm font-medium">Xóa</button> 
                                            </form> 
                                        @endif 
                                    </div> 
                                </td> 
                            </tr> 
                        @empty 
                            <tr> 
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500 text-sm"> 
                                    Không tìm thấy món ăn nào trong cơ sở dữ liệu. 
                                </td> 
                            </tr> 
                        @endforelse 
                    </tbody> 
                </table> 
            </div> 
        </div>
    </div>
</div>
@endsection 
 
@push('scripts') 
<script> 
    function filterProducts() {
        const keyword = document.getElementById('search-input').value.toLowerCase().trim();
        const selectedCategory = document.getElementById('category-filter').value;
        
        document.querySelectorAll('.product-row').forEach(row => { 
            const name = row.getAttribute('data-name') || ''; 
            const category = row.getAttribute('data-category') || '';
            
            const matchName = name.includes(keyword);
            const matchCategory = selectedCategory === '' || category === selectedCategory;
            
            row.style.display = (matchName && matchCategory) ? '' : 'none'; 
        }); 
    }
 
    document.getElementById('search-input')?.addEventListener('input', filterProducts);
    document.getElementById('category-filter')?.addEventListener('change', filterProducts);
</script> 
@endpush

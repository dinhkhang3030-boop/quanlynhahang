@extends('layouts.app') 

@section('title', 'Chi tiết: ' . $product->name) 

@section('content') 
<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8"> 
    
    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Bảng điều khiển</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition">Sản phẩm</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">Chi tiết: {{ $product->name }}</span>
    </nav>

    <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-sm"> 
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <!-- Hình ảnh -->
            <div>
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-100 border border-gray-200 mb-4">
                    @if($product->primary_image)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center">
                    @else
                        <div class="flex items-center justify-center h-64">
                            <svg class="h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>

                @if($product->gallery && is_array($product->gallery) && count($product->gallery) > 0)
                    <h3 class="text-sm font-semibold text-gray-900 mb-2">Hình ảnh khác</h3>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->gallery as $img)
                            <div class="aspect-w-1 aspect-h-1 rounded-md bg-gray-100 border border-gray-200 overflow-hidden">
                                <img src="{{ Storage::url($img) }}" alt="Gallery" class="h-20 w-20 object-cover object-center">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Thông tin chính -->
            <div class="flex flex-col">
                <div class="mb-4"> 
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider bg-indigo-50 px-2.5 py-1 rounded mb-2 inline-block">ID Sản phẩm: #{{ $product->id }}</span> 
                    @if(!$product->is_visible)
                        <span class="text-xs font-bold text-red-600 uppercase tracking-wider bg-red-50 px-2.5 py-1 rounded mb-2 inline-block ml-2">Đang Ẩn</span>
                    @endif
                    <h1 class="text-3xl font-extrabold text-gray-900">{{ $product->name }}</h1> 
                    <div class="text-3xl font-extrabold text-indigo-600 mt-2">{{ number_format($product->price, 0, ',', '.') }} ₫</div> 
                </div> 

                <div class="grid grid-cols-2 gap-4 py-4 border-t border-b border-gray-100 my-2">
                    <div>
                        <span class="block text-xs font-semibold text-gray-500 uppercase mb-1">SKU</span>
                        <span class="text-sm text-gray-900 font-medium">{{ $product->sku ?: 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold text-gray-500 uppercase mb-1">Danh mục</span>
                        <span class="text-sm text-gray-900 font-medium">{{ $product->category ?: 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold text-gray-500 uppercase mb-1">Thương hiệu</span>
                        <span class="text-sm text-gray-900 font-medium">{{ $product->brand ?: 'N/A' }}</span>
                    </div>
                    <div> 
                        <span class="block text-xs font-semibold text-gray-500 uppercase mb-1">Trạng thái kho</span> 
                        @if ($product->stock_status === 'in_stock' || $product->stock > 0) 
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"> 
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Còn hàng ({{ $product->stock }}) 
                            </span> 
                        @elseif ($product->stock_status === 'on_backorder')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"> 
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Chờ nhập hàng 
                            </span>
                        @else 
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"> 
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Hết hàng 
                            </span> 
                        @endif 
                    </div> 
                </div>

                @if($product->short_description)
                <div class="mt-4 text-gray-600 text-sm italic border-l-4 border-indigo-200 pl-4">
                    {{ $product->short_description }}
                </div>
                @endif
                
                @if (auth()->check() && auth()->user()->role === 'admin') 
                <div class="mt-auto pt-6 flex gap-3"> 
                    <a href="{{ route('products.edit', $product->id) }}" class="px-5 py-2.5 bg-amber-500 text-white text-sm font-semibold rounded-lg hover:bg-amber-600 shadow-sm transition">Chỉnh sửa</a> 
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');"> 
                        @csrf 
                        @method('DELETE') 
                        <button type="submit" class="px-5 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 shadow-sm transition">Xóa</button> 
                    </form> 
                </div> 
                @endif
            </div>
        </div>

        <div class="py-6 border-t border-gray-100"> 
            <h3 class="text-lg font-bold text-gray-900 mb-4 tracking-wide">Mô tả chi tiết</h3> 
            <div class="text-gray-700 leading-relaxed whitespace-pre-line bg-gray-50 p-6 rounded-lg border border-gray-100">
                {{ $product->description ?: 'Không có mô tả chi tiết nào được cung cấp.' }}
            </div> 
        </div> 
  
        <div class="mt-8"> 
            <a href="{{ route('products.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition"> 
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> 
                Quay lại danh sách 
            </a> 
        </div> 
    </div> 
</div> 
@endsection

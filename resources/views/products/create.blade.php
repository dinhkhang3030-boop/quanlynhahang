@extends('layouts.app') 

@section('title', 'Thêm sản phẩm mới') 

@section('content') 
<div class="py-12">
<div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-[#A61919] text-[#D4AF37] transition font-medium">Bảng điều khiển</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-[#A61919] text-[#D4AF37] transition font-medium">Sản phẩm</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">Thêm mới</span>
    </nav>

    <div class="mb-8">
        <h1 class="text-3xl font-serif font-bold text-[#0D0D0D]">Thêm sản phẩm mới</h1>
        <div class="w-12 h-1 bg-[#D4AF37] mt-2"></div>
    </div>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productForm"> 
        @csrf 
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cột trái (Nội dung chính) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Thông tin cơ bản -->
                <div class="bg-white p-6 rounded border border-[#D4AF37]/30 shadow-md">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Thông tin cơ bản</h2>
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="VD: Phở bò đặc biệt">
                            @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="sku" class="block text-sm font-semibold text-gray-700 mb-1">Mã sản phẩm/SKU</label>
                                <input type="text" name="sku" id="sku" value="{{ old('sku') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="VD: MON001">
                            </div>
                            <div>
                                <label for="brand" class="block text-sm font-semibold text-gray-700 mb-1">Thương hiệu</label>
                                <input type="text" name="brand" id="brand" value="{{ old('brand') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="VD: Coca-Cola, Heineken, Nhà làm...">
                            </div>
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-semibold text-gray-700 mb-1">Danh mục</label>
                            <select name="category" id="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Chọn danh mục...</option>
                                <option value="Khai vị">Khai vị</option>
                                <option value="Đồ ăn">Đồ ăn</option>
                                <option value="Nước Uống">Nước Uống</option>
                                <option value="Tráng Miệng">Tráng Miệng</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Giá & Kho -->
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Giá & Kho</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">Giá bán (VNĐ) <span class="text-red-500">*</span></label>
                            <input type="number" name="price" id="price" value="{{ old('price') }}" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="0">
                            @error('price') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="import_price" class="block text-sm font-semibold text-gray-700 mb-1">Giá nhập (VNĐ)</label>
                            <input type="number" name="import_price" id="import_price" value="{{ old('import_price') }}" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="0">
                        </div>
                        <div>
                            <label for="stock" class="block text-sm font-semibold text-gray-700 mb-1">Số lượng</label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="0">
                        </div>
                        <div>
                            <label for="stock_status" class="block text-sm font-semibold text-gray-700 mb-1">Trạng thái tồn kho</label>
                            <select name="stock_status" id="stock_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="in_stock">Còn hàng</option>
                                <option value="out_of_stock">Hết hàng</option>
                                <option value="on_backorder">Chờ nhập hàng</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Mô tả -->
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Mô tả</h2>
                    <div class="space-y-4">
                        <div>
                            <label for="short_description" class="block text-sm font-semibold text-gray-700 mb-1">Mô tả ngắn</label>
                            <textarea name="short_description" id="short_description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Đoạn văn tóm tắt nổi bật về sản phẩm...">{{ old('short_description') }}</textarea>
                        </div>
                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Mô tả chi tiết</label>
                            <!-- Chỗ này có thể tích hợp CKEditor/TinyMCE sau -->
                            <textarea name="description" id="description" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Chi tiết sản phẩm, thông số kỹ thuật (Hỗ trợ chèn Hình ảnh trong nội dung mô tả)...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cột phải (Hình ảnh & Trạng thái & Action) -->
            <div class="space-y-6">
                
                <!-- Trạng thái -->
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Trạng thái hiển thị</h2>
                    <div class="flex items-center">
                        <input id="is_visible" name="is_visible" type="checkbox" value="1" checked class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="is_visible" class="ml-2 block text-sm font-medium text-gray-900">
                            Đang hiển thị (Bỏ chọn để Ẩn)
                        </label>
                    </div>
                </div>

                <!-- Hình ảnh -->
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Hình ảnh</h2>
                    
                    <!-- Ảnh đại diện -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ảnh đại diện <span class="text-red-500">*</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl relative hover:bg-gray-50 transition group cursor-pointer" id="primaryImageDropzone" onclick="document.getElementById('primary_image').click()">
                            
                            <!-- Input ẩn -->
                            <input id="primary_image" name="primary_image" type="file" class="sr-only" accept="image/*" onchange="previewImage(this, 'primaryImagePreview', 'primaryImagePlaceholder')">
                            
                            <!-- Placeholder -->
                            <div class="space-y-1 text-center" id="primaryImagePlaceholder">
                                <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-indigo-500 transition" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="text-sm text-gray-600">
                                    <span class="font-medium text-indigo-600 hover:text-indigo-500">Chưa có hình ảnh – Nhấn để tải ảnh lên</span>
                                    <p class="text-xs text-gray-500 mt-1">hoặc kéo thả vào đây</p>
                                </div>
                                <p class="text-xs text-gray-400">PNG, JPG, GIF lên tới 2MB</p>
                            </div>

                            <!-- Preview (Ẩn ban đầu) -->
                            <div id="primaryImagePreview" class="hidden absolute inset-0 rounded-xl overflow-hidden bg-white flex flex-col items-center justify-center">
                                <img src="" alt="Preview" class="h-full w-full object-contain">
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <span class="text-white text-sm font-semibold bg-gray-900 bg-opacity-75 px-3 py-1 rounded-md">Thay đổi ảnh</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100 mb-6">

                    <!-- Gallery -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Gallery sản phẩm (Nhiều ảnh)</label>
                        <input type="file" name="gallery[]" id="gallery" multiple accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        <p class="text-xs text-gray-500 mt-2">Cho phép chọn nhiều tệp tin cùng lúc.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Footer Actions -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-10 flex justify-end gap-3 px-8">
            <a href="{{ route('products.index') }}" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-50 transition">Hủy</a>
            <button type="submit" name="action" value="save_and_continue" class="px-5 py-2.5 bg-indigo-50 text-indigo-700 text-sm font-semibold rounded-lg hover:bg-indigo-100 border border-indigo-200 transition">Lưu & tiếp tục chỉnh sửa</button>
            <button type="submit" name="action" value="save" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 shadow-sm transition">Lưu sản phẩm</button>
        </div>
        
        <!-- Padding bottom to prevent footer overlap -->
        <div class="h-20"></div>
    </form> 
</div>
</div>

@push('scripts')
<script>
    // Preview hình ảnh khi chọn file
    function previewImage(input, previewId, placeholderId) {
        const preview = document.getElementById(previewId);
        const placeholder = document.getElementById(placeholderId);
        const img = preview.querySelector('img');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                img.src = e.target.result;
                placeholder.classList.add('hidden');
                preview.classList.remove('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Xử lý Drag & Drop
    const dropzone = document.getElementById('primaryImageDropzone');
    const fileInput = document.getElementById('primary_image');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, () => {
            dropzone.classList.add('border-indigo-500', 'bg-indigo-50');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, () => {
            dropzone.classList.remove('border-indigo-500', 'bg-indigo-50');
        }, false);
    });

    dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if(files.length) {
            fileInput.files = files;
            // Kích hoạt event onchange
            const event = new Event('change');
            fileInput.dispatchEvent(event);
        }
    }, false);
</script>
@endpush
@endsection

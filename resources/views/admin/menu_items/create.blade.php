@extends('layouts.app')
@section('title', 'Thêm Món ăn')
@section('content')
<div class="container mx-auto p-4 max-w-lg">
    <h1 class="text-2xl font-bold mb-4">Thêm Món ăn</h1>
    <form action="{{ route('admin.menu-items.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Danh mục</label>
            <select name="menu_category_id" class="w-full border-gray-300 rounded" required>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Tên món</label>
            <input type="text" name="name" class="w-full border-gray-300 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Giá (VNĐ)</label>
            <input type="number" name="price" class="w-full border-gray-300 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Mô tả</label>
            <textarea name="description" class="w-full border-gray-300 rounded"></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Lưu</button>
    </form>
</div>
@endsection
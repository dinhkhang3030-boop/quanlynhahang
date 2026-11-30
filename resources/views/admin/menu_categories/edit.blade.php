@extends('layouts.app')
@section('title', 'Sửa Danh mục Món ăn')
@section('content')
<div class="container mx-auto p-4 max-w-lg">
    <h1 class="text-2xl font-bold mb-4 text-gray-900">Sửa Danh mục Món ăn</h1>
    <form action="{{ route('admin.menu-categories.update', $menuCategory) }}" method="POST" class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1 text-gray-700">Tên danh mục</label>
            <input type="text" name="name" value="{{ $menuCategory->name }}" class="w-full border-gray-300 rounded focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1 text-gray-700">Mô tả</label>
            <textarea name="description" class="w-full border-gray-300 rounded focus:ring-indigo-500 focus:border-indigo-500">{{ $menuCategory->description }}</textarea>
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded font-semibold hover:bg-indigo-700">Cập nhật danh mục</button>
    </form>
</div>
@endsection
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * 1. Hiển thị danh sách sản phẩm (mới nhất xếp trước)
     */
    public function index()
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    /**
     * 2. Hiển thị giao diện Form thêm sản phẩm mới
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * 3. Tiếp nhận, kiểm tra tính hợp lệ (Validation) và lưu sản phẩm mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'import_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'stock_status' => 'nullable|string',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'is_visible' => 'nullable|boolean',
            'primary_image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'price.required' => 'Vui lòng nhập giá bán.',
            'price.numeric' => 'Giá bán phải là số.',
        ]);

        if ($request->hasFile('primary_image')) {
            $validated['primary_image'] = $request->file('primary_image')->store('products', 'public');
        }

        if ($request->hasFile('gallery')) {
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('products/gallery', 'public');
            }
            $validated['gallery'] = $gallery;
        }

        $validated['is_visible'] = $request->has('is_visible');

        $product = Product::create($validated);

        if ($request->input('action') === 'save_and_continue') {
            return redirect()->route('products.edit', $product->id)->with('success', 'Lưu thành công!');
        }

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    /**
     * Import hàng loạt món ăn từ file JSON
     */
    public function importJson(Request $request)
    {
        $request->validate([
            'json_file' => 'required|file|mimes:json,txt|max:10240',
        ], [
            'json_file.required' => 'Vui lòng chọn file JSON.',
            'json_file.mimes' => 'File tải lên phải có định dạng .json.',
        ]);

        $content = file_get_contents($request->file('json_file')->getRealPath());
        $items = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($items)) {
            return back()->with('error', 'File JSON không hợp lệ hoặc bị lỗi cú pháp.');
        }

        $now = now();
        $insertData = [];

        foreach ($items as $idx => $item) {
            if (empty($item['name']) || ! isset($item['price'])) {
                continue;
            }

            $stock = isset($item['stock']) ? (int) $item['stock'] : 50;

            $insertData[] = [
                'name' => mb_substr(trim($item['name']), 0, 255),
                'sku' => ! empty($item['sku']) ? mb_substr(trim($item['sku']), 0, 100) : 'TH-'.(2000 + $idx),
                'category' => ! empty($item['category']) ? mb_substr(trim($item['category']), 0, 255) : 'Đồ ăn',
                'brand' => ! empty($item['brand']) ? mb_substr(trim($item['brand']), 0, 255) : 'Nhà hàng Tam Thanh',
                'price' => round((float) $item['price'], 2),
                'import_price' => isset($item['import_price']) ? round((float) $item['import_price'], 2) : null,
                'stock' => $stock,
                'stock_status' => $item['stock_status'] ?? ($stock > 0 ? 'in_stock' : 'out_of_stock'),
                'short_description' => $item['short_description'] ?? null,
                'description' => $item['description'] ?? null,
                'is_visible' => isset($item['is_visible']) ? (bool) $item['is_visible'] : true,
                'primary_image' => ! empty($item['primary_image']) ? mb_substr(trim($item['primary_image']), 0, 255) : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (empty($insertData)) {
            return back()->with('error', 'Không tìm thấy món ăn hợp lệ trong file JSON.');
        }

        DB::beginTransaction();
        try {
            foreach (array_chunk($insertData, 100) as $chunk) {
                Product::insert($chunk);
            }
            DB::commit();

            return redirect()
                ->route('products.index')
                ->with('success', 'Đã import thành công '.count($insertData).' món ăn vào thực đơn!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Lỗi khi lưu vào CSDL: '.$e->getMessage());
        }
    }

    /**
     * 4. Xem chi tiết thông tin một sản phẩm
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.show', compact('product'));
    }

    /**
     * 5. Hiển thị giao diện Form chỉnh sửa sản phẩm
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    /**
     * 6. Kiểm tra dữ liệu cập nhật và lưu thay đổi vào cơ sở dữ liệu
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'import_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'stock_status' => 'nullable|string',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'is_visible' => 'nullable|boolean',
            'primary_image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'price.required' => 'Vui lòng nhập giá bán.',
            'price.numeric' => 'Giá bán phải là số.',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('primary_image')) {
            // Delete old primary image if necessary
            if ($product->primary_image && ! Str::startsWith($product->primary_image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($product->primary_image);
            }
            $validated['primary_image'] = $request->file('primary_image')->store('products', 'public');
        }

        if ($request->hasFile('gallery')) {
            // Append to existing gallery
            $gallery = $product->gallery ?? [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('products/gallery', 'public');
            }
            $validated['gallery'] = $gallery;
        }

        $validated['is_visible'] = $request->has('is_visible');

        // Cập nhật thông tin
        $product->update($validated);

        if ($request->input('action') === 'save_and_continue') {
            return redirect()->route('products.edit', $product->id)->with('success', 'Lưu thành công!');
        }

        // Chuyển hướng về trang danh sách
        return redirect()->route('products.index')
            ->with('success', 'Cập nhật thành công!');
    }

    /**
     * 7. Xóa sản phẩm khỏi hệ thống
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Đã xóa sản phẩm!');
    }
}

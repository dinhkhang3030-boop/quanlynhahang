<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    /**
     * Danh sách các cột được phép gán giá trị hàng loạt (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'sku',
        'category',
        'brand',
        'price',
        'import_price',
        'stock',
        'stock_status',
        'primary_image',
        'gallery',
        'short_description',
        'description',
        'is_visible',
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_visible' => 'boolean',
    ];

    public function getImageUrlAttribute()
    {
        if (Str::startsWith($this->primary_image, ['http://', 'https://'])) {
            return $this->primary_image;
        }

        $onlineImages = [
            7  => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?q=80&w=800&auto=format&fit=crop', // Súp cua nấm tuyết
            8  => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?q=80&w=800&auto=format&fit=crop', // Gỏi ngó sen tôm thịt
            9  => 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?q=80&w=800&auto=format&fit=crop', // Gà hấp lá chanh
            10 => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?q=80&w=800&auto=format&fit=crop', // Cá chẽm chiên giòn
            11 => 'https://images.unsplash.com/photo-1518492104633-130d0cc84637?q=80&w=800&auto=format&fit=crop', // Vịt quay Bắc Kinh
            12 => 'https://images.unsplash.com/photo-1559742811-8228636474e4?q=80&w=800&auto=format&fit=crop', // Tôm hùm nướng phô mai
            13 => 'https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=800&auto=format&fit=crop', // Bò Wagyu sốt vang đỏ
            14 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?q=80&w=800&auto=format&fit=crop', // Lẩu hải sản chua cay
            15 => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?q=80&w=800&auto=format&fit=crop', // Chè hạt sen long nhãn
            16 => 'https://images.unsplash.com/photo-1505252585461-04db1eb84625?q=80&w=800&auto=format&fit=crop', // Rau câu trái cây
            17 => 'https://images.unsplash.com/photo-1528975604071-b4dc52a2d18c?q=80&w=800&auto=format&fit=crop', // Bánh flan
            18 => 'https://images.unsplash.com/photo-1559839914-1b34645a3803?q=80&w=800&auto=format&fit=crop', // Nước khoáng Aquafina
            19 => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?q=80&w=800&auto=format&fit=crop', // Coca Cola
            20 => 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?q=80&w=800&auto=format&fit=crop', // Pepsi
            21 => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?q=80&w=800&auto=format&fit=crop', // 7Up
            22 => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?q=80&w=800&auto=format&fit=crop', // Nước cam vắt
            23 => 'https://images.unsplash.com/photo-1608270118320-99c5123956cb?q=80&w=800&auto=format&fit=crop', // Bia tươi Sài Gòn
            24 => 'https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?q=80&w=800&auto=format&fit=crop', // Rượu Vang
            25 => 'https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=800&auto=format&fit=crop', // Sụn tai heo
            26 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?q=80&w=800&auto=format&fit=crop', // Lẩu tứ xuyên
            27 => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?q=80&w=800&auto=format&fit=crop', // Gỏi sứa
            28 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?q=80&w=800&auto=format&fit=crop', // Súp chua cay
            29 => 'https://images.unsplash.com/photo-1528975604071-b4dc52a2d18c?q=80&w=800&auto=format&fit=crop', // Đậu hũ hạnh nhân
            30 => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?q=80&w=800&auto=format&fit=crop', // Trà hoa cúc
            31 => 'https://images.unsplash.com/photo-1608270118320-99c5123956cb?q=80&w=800&auto=format&fit=crop', // Bia Thanh Đảo
        ];

        if (isset($onlineImages[$this->id])) {
            return $onlineImages[$this->id];
        }

        $categoryDefaults = [
            'Khai vị' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?q=80&w=800&auto=format&fit=crop',
            'Đồ ăn' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?q=80&w=800&auto=format&fit=crop',
            'Tráng Miệng' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?q=80&w=800&auto=format&fit=crop',
            'Nước Uống' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?q=80&w=800&auto=format&fit=crop',
        ];

        return $categoryDefaults[$this->category] ?? 'https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop';
    }
}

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
        if (! $this->primary_image) {
            return 'https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop';
        }
        if (Str::startsWith($this->primary_image, ['http://', 'https://'])) {
            return $this->primary_image;
        }

        return url('storage/' . ltrim($this->primary_image, '/'));
    }
}

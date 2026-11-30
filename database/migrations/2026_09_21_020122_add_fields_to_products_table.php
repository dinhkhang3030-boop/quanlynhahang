<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->nullable()->after('name');
            $table->string('category')->nullable()->after('sku');
            $table->string('brand')->nullable()->after('category');
            $table->decimal('import_price', 10, 2)->nullable()->after('price');
            $table->string('stock_status')->default('in_stock')->after('stock');
            $table->string('primary_image')->nullable()->after('stock_status');
            $table->json('gallery')->nullable()->after('primary_image');
            $table->text('short_description')->nullable()->after('gallery');
            $table->boolean('is_visible')->default(true)->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'sku', 'category', 'brand', 'import_price', 'stock_status',
                'primary_image', 'gallery', 'short_description', 'is_visible',
            ]);
        });
    }
};

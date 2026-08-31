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
            $table->string('sku')->nullable()->after('product_code');
            $table->string('image')->nullable()->after('stock');
            $table->unsignedBigInteger('unit_id')->nullable()->after('category_id');
            $table->unsignedBigInteger('brand_id')->nullable()->after('unit_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['sku', 'image', 'unit_id', 'brand_id']);
        });
    }
};

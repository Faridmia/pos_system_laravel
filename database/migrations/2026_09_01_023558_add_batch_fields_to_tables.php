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
        Schema::table('purchase_details', function (Blueprint $table) {
            $table->string('batch_number')->nullable();
            $table->date('mfg_date')->nullable();
            $table->date('expiry_date')->nullable();
        });

        Schema::table('sale_details', function (Blueprint $table) {
            $table->integer('product_batch_id')->nullable()->after('product_id');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->integer('product_batch_id')->nullable()->after('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_details', function (Blueprint $table) {
            $table->dropColumn(['batch_number', 'mfg_date', 'expiry_date']);
        });

        Schema::table('sale_details', function (Blueprint $table) {
            $table->dropColumn('product_batch_id');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropColumn('product_batch_id');
        });
    }
};

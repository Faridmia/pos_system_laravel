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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['percentage', 'fixed', 'buy_x_get_y']);
            $table->decimal('discount_value', 10, 2)->default(0);
            $table->integer('buy_x')->nullable();
            $table->integer('get_y')->nullable();
            $table->enum('target_type', ['all_products', 'product', 'category']);
            $table->integer('target_id')->nullable();
            $table->integer('customer_group_id')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};

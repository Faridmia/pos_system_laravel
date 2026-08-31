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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id');
            $table->string('movement_type'); // in, out, adjustment, opening
            $table->integer('quantity'); // positive or negative
            $table->string('reference_type')->nullable(); // Sale, Purchase, Return, Manual
            $table->integer('reference_id')->nullable();
            $table->string('reason')->nullable();
            $table->integer('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};

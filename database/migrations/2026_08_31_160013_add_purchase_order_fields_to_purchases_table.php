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
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('type')->default('purchase')->after('id'); // 'order', 'purchase'
            $table->string('status')->default('completed')->after('type'); // 'pending', 'approved', 'completed', 'cancelled'
            $table->decimal('paid_amount', 15, 2)->default(0)->after('total_price');
            $table->decimal('due_amount', 15, 2)->default(0)->after('paid_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn(['type', 'status', 'paid_amount', 'due_amount']);
        });
    }
};

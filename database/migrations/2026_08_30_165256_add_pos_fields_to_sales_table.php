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
        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('tax_amount', 15, 2)->default(0)->after('discount');
            $table->string('payment_method')->nullable()->after('tax_amount');
            $table->decimal('tendered_amount', 15, 2)->default(0)->after('payment_method');
            $table->decimal('change_amount', 15, 2)->default(0)->after('tendered_amount');
            $table->string('status')->default('completed')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['tax_amount', 'payment_method', 'tendered_amount', 'change_amount', 'status']);
        });
    }
};

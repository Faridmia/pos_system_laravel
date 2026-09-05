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
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('module_pharmacy')->default(false);
            $table->boolean('module_restaurant')->default(false);
            $table->boolean('module_retail')->default(true);
            $table->boolean('module_grocery')->default(false);
            $table->boolean('module_fashion')->default(false);
            $table->boolean('module_electronics')->default(false);
            $table->boolean('module_hardware')->default(false);
            $table->boolean('module_wholesale')->default(false);
            $table->boolean('module_distributor')->default(false);
            $table->boolean('module_warehouse')->default(false);
            $table->boolean('module_service')->default(false);
            $table->boolean('module_repair')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'module_pharmacy',
                'module_restaurant',
                'module_retail',
                'module_grocery',
                'module_fashion',
                'module_electronics',
                'module_hardware',
                'module_wholesale',
                'module_distributor',
                'module_warehouse',
                'module_service',
                'module_repair'
            ]);
        });
    }
};

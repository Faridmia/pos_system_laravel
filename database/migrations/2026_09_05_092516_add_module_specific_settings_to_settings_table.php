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
            $table->integer('restaurant_table_count')->nullable()->default(10);
            $table->string('restaurant_kot_printer_ip')->nullable();
            $table->integer('pharmacy_expiry_alert_days')->nullable()->default(30);
            $table->string('fashion_default_sizes')->nullable()->default('S,M,L,XL');
            $table->decimal('retail_default_tax_rate', 5, 2)->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'restaurant_table_count',
                'restaurant_kot_printer_ip',
                'pharmacy_expiry_alert_days',
                'fashion_default_sizes',
                'retail_default_tax_rate'
            ]);
        });
    }
};

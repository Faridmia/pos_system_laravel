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
            $table->string('return_status')->nullable()->default('none'); // none, partial, full
        });
        
        Schema::table('sale_details', function (Blueprint $table) {
            $table->integer('returned_quantity')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('return_status');
        });
        
        Schema::table('sale_details', function (Blueprint $table) {
            $table->dropColumn('returned_quantity');
        });
    }
};

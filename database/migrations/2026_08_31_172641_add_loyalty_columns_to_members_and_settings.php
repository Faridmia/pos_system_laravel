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
        Schema::table('members', function (Blueprint $table) {
            $table->integer('loyalty_points')->default(0)->after('due_balance');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->decimal('point_value', 10, 4)->default(0.10)->after('favicon')->comment('Value of 1 point in currency');
            $table->decimal('points_per_dollar', 10, 4)->default(0.10)->after('point_value')->comment('Points earned per dollar spent');
            $table->integer('point_expiry_days')->default(365)->after('points_per_dollar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn('loyalty_points');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['point_value', 'points_per_dollar', 'point_expiry_days']);
        });
    }
};

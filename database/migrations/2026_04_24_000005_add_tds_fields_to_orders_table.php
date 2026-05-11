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
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'tds_percentage')) {
                $table->decimal('tds_percentage', 5, 2)->default(0);
            }

            if (! Schema::hasColumn('orders', 'tds_amount')) {
                $table->decimal('tds_amount', 12, 2)->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'tds_amount')) {
                $table->dropColumn('tds_amount');
            }

            if (Schema::hasColumn('orders', 'tds_percentage')) {
                $table->dropColumn('tds_percentage');
            }
        });
    }
};

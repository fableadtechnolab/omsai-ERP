<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('order_items', 'serial_no')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->string('serial_no', 191)->nullable()->after('product_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('order_items', 'serial_no')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('serial_no');
            });
        }
    }
};

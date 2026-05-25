<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('purchases', 'serial_no')) {
            Schema::table('purchases', function (Blueprint $table) {
                $table->text('serial_no')->nullable()->after('item');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('purchases', 'serial_no')) {
            Schema::table('purchases', function (Blueprint $table) {
                $table->dropColumn('serial_no');
            });
        }
    }
};

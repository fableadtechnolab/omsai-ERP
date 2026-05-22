<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_invoice', function (Blueprint $table) {
            $table->enum('material_in_approve', ['pending', 'completed', 'cancelled'])
                ->default('pending')
                ->after('status');
        });

        DB::table('purchase_invoice')
            ->where('status', 'completed')
            ->update(['material_in_approve' => 'completed']);
    }

    public function down(): void
    {
        Schema::table('purchase_invoice', function (Blueprint $table) {
            $table->dropColumn('material_in_approve');
        });
    }
};

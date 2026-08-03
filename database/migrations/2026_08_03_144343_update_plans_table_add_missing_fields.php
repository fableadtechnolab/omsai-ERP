<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::table('plans', function (Blueprint $table) {

            if (!Schema::hasColumn('plans', 'discount_percent')) {
                $table->decimal('discount_percent', 5, 2)
                    ->default(0.00)
                    ->after('price');
            }

            if (!Schema::hasColumn('plans', 'final_price')) {
                $table->decimal('final_price', 10, 2)
                    ->nullable()
                    ->after('discount_percent');
            }
        });

        // Update duration column
        DB::statement("
            ALTER TABLE plans
            MODIFY duration VARCHAR(255) NULL DEFAULT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            //
        });
    }
};

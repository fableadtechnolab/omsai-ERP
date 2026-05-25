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
            if (! Schema::hasColumn('settings', 'pan_card')) {
                $table->string('pan_card')->nullable()->after('ifsc_code');
            }

            if (! Schema::hasColumn('settings', 'upi_details')) {
                $table->string('upi_details')->nullable()->after('pan_card');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('settings', 'pan_card')) {
                $columnsToDrop[] = 'pan_card';
            }

            if (Schema::hasColumn('settings', 'upi_details')) {
                $columnsToDrop[] = 'upi_details';
            }

            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};

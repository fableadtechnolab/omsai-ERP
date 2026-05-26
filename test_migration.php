<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

Schema::table('attendances', function (Blueprint $table) {
    if (!Schema::hasColumn('attendances', 'duration')) {
        $table->time('duration')->nullable()->after('check_out_time');
    }
    if (!Schema::hasColumn('attendances', 'overtime')) {
        $table->time('overtime')->nullable()->after('duration');
    }
});
echo 'Done';

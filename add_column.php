<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

Schema::table('settings', function (Blueprint $table) {
    if (!Schema::hasColumn('settings', 'office_radius')) {
        $table->integer('office_radius')->default(200)->after('office_longitude');
    }
});

echo "DONE\n";

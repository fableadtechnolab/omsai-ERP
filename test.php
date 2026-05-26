<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$req = new \Illuminate\Http\Request();
$req->merge(['month'=>5, 'year'=>2026]);

$controller = app(\App\Http\Controllers\admin\AttendanceController::class);
try {
    $response = $controller->manageHistory($req, 19);
    echo json_encode($response->getData());
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine();
}

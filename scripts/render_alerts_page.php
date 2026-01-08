<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$controller = app(\App\Http\Controllers\AlertController::class);
$response = $controller->index();

if (method_exists($response, 'render')) {
    echo $response->render();
} else {
    echo (string) $response;
}

<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Alert;

$alerts = Alert::select('id','title','is_active','created_at')->orderByDesc('created_at')->get()->toArray();
echo json_encode($alerts, JSON_PRETTY_PRINT);

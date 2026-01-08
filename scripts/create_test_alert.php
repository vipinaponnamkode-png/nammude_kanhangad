<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Alert;

$alert = Alert::create([
    'title' => 'Test Alert from script',
    'message' => 'This is a test alert created by script to verify display.',
    'level' => 'High',
    'is_active' => 1,
]);
echo "Created alert id: {$alert->id}\n";
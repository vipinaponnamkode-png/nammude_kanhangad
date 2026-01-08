<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Alert;

$alert = Alert::create([
    'title' => 'Public Safety Notice: Road Closure',
    'message' => 'Due to maintenance, the Main Road between Junction A and Junction B will be closed from 10 PM to 5 AM for the next 2 nights. Please plan alternate routes and follow traffic signs.',
    'level' => 'Critical',
    'is_active' => 1,
]);

echo "Created real alert id: {$alert->id}\n";
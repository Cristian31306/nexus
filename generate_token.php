<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::first() ?? \App\Models\User::factory()->create(['email' => 'admin@algorah.com']);
echo $user->createToken('ios-shortcut')->plainTextToken;

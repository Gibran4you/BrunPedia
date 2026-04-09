<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

echo "Users in database:\n";
foreach (\App\Models\User::all() as $u) {
    echo "  - " . $u->email . " (role: " . $u->role . ")\n";
}
echo "Total users: " . \App\Models\User::count() . "\n";

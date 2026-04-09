<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\Auth;
use App\Models\User;

echo "Testing Login Authentication:\n\n";

// Test 1: Admin login
echo "Test 1: Admin Login (admin@bukupedia.com / password123)\n";
if (Auth::attempt(['email' => 'admin@bukupedia.com', 'password' => 'password123'])) {
    $user = Auth::user();
    echo "  ✓ Login SUCCESS\n";
    echo "  - Name: " . $user->name . "\n";
    echo "  - Role: " . $user->role . "\n";
    echo "  - Expected redirect: admin.dashboard\n";
    Auth::logout();
} else {
    echo "  ✗ Login FAILED - Password doesn't match\n";
}

echo "\nTest 2: User Login (user@example.com / password123)\n";
if (Auth::attempt(['email' => 'user@example.com', 'password' => 'password123'])) {
    $user = Auth::user();
    echo "  ✓ Login SUCCESS\n";
    echo "  - Name: " . $user->name . "\n";
    echo "  - Role: " . $user->role . "\n";
    echo "  - Expected redirect: dashboard\n";
    Auth::logout();
} else {
    echo "  ✗ Login FAILED - Password doesn't match\n";
}

echo "\nTest 3: Wrong Password\n";
if (Auth::attempt(['email' => 'admin@bukupedia.com', 'password' => 'wrongpassword'])) {
    echo "  ✗ SECURITY ISSUE - Wrong password accepted!\n";
} else {
    echo "  ✓ Correctly rejected wrong password\n";
}

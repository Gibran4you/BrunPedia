<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\User;
use App\Models\Cart;

echo "Testing Cart Items Query Fix:\n\n";

// Get a user
$user = User::find(2); // user@example.com
if (!$user) {
    echo "User not found\n";
    exit;
}

echo "User: " . $user->email . "\n";
echo "User ID: " . $user->id . "\n\n";

// Ensure user has a cart
$cart = $user->cart;
if (!$cart) {
    $cart = Cart::create(['user_id' => $user->id]);
    echo "Created cart for user\n";
} else {
    echo "User cart exists (ID: " . $cart->id . ")\n";
}

echo "\nTesting cartItems() relationship:\n";
try {
    $cartCount = $user->cartItems()->count();
    echo "✓ Cart items count: " . $cartCount . "\n";

    $cartItems = $user->cartItems()->with('book')->get();
    echo "✓ Retrieved " . count($cartItems) . " cart items\n";
    foreach ($cartItems as $item) {
        echo "  - Book: " . $item->book->title . " (qty: " . $item->quantity . ")\n";
    }
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

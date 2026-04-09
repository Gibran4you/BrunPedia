<?php
try {
    $db = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get a user
    $user = $db->query("SELECT id FROM users LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        echo "No users found. Please create or seed a user.\n";
        exit(1);
    }
    $uid = (int)$user['id'];

    // Get a book
    $book = $db->query("SELECT id, price FROM books LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if (!$book) {
        echo "No books found. Please create or seed a book.\n";
        exit(1);
    }
    $bid = (int)$book['id'];
    $price = (float)$book['price'];

    // Insert order
    $sql = "INSERT INTO orders (user_id,total_price,status,notes,created_at,updated_at,payment_status) VALUES (:uid, :price, 'pending', :notes, datetime('now'), datetime('now'), 'unpaid')";
    $stmt = $db->prepare($sql);
    $stmt->execute([':uid' => $uid, ':price' => $price, ':notes' => '']);
    $orderId = $db->lastInsertId();
    echo "Order inserted id={$orderId}\n";

    // Insert order item with price_per_item
    $sql2 = "INSERT INTO order_items (order_id, book_id, quantity, price_per_item, created_at, updated_at) VALUES (:oid, :bid, :qty, :ppi, datetime('now'), datetime('now'))";
    $stmt2 = $db->prepare($sql2);
    $stmt2->execute([':oid' => $orderId, ':bid' => $bid, ':qty' => 1, ':ppi' => $price]);
    echo "OrderItem inserted for order_id={$orderId}\n";
} catch (Exception $e) {
    echo "Insert failed: " . $e->getMessage() . "\n";
}

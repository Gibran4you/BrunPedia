<?php
try {
    $db = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $user = $db->query("SELECT id FROM users LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        echo "No users found.\n";
        exit(1);
    }
    $uid = (int)$user['id'];
    $sql = "INSERT INTO orders (user_id,total_price,status,notes,created_at,updated_at,payment_status) VALUES (:uid, :price, 'pending', :notes, datetime('now'), datetime('now'), 'unpaid')";
    $stmt = $db->prepare($sql);
    $stmt->execute([':uid' => $uid, ':price' => 100.00, ':notes' => '']);
    echo "Insert succeeded, lastInsertId=" . $db->lastInsertId() . "\n";
} catch (Exception $e) {
    echo "Insert failed: " . $e->getMessage() . "\n";
}

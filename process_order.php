<?php
session_start();
require_once 'db.php';

// Security Check
if (empty($_SESSION['cart']) || !isset($_SESSION['user_id'])) {
    header("Location: payment.php");
    exit();
}

try {
    $conn->beginTransaction();

    $user_id = $_SESSION['user_id'];
    $total_amount = 0;
    $cart_items = $_SESSION['cart'];

    // Calculate Total
    foreach ($cart_items as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // Get form data
    $payment_method     = $_POST['payment_method'] ?? 'cod';
    $shipping_address   = $_POST['shipping_address'] ?? '';
    $phone              = $_POST['phone'] ?? '';
    $delivery_notes     = $_POST['delivery_notes'] ?? '';
    $estimated_delivery = !empty($_POST['estimated_delivery']) ? $_POST['estimated_delivery'] : null;

    
    $order_id_str = "BB-" . date("Ymd") . "-" . rand(1000, 9999);

    
    $stmt = $conn->prepare("INSERT INTO orders 
        (order_id, user_id, total_amount, status, payment_method, address) 
        VALUES (?, ?, ?, 'pending', ?, ?)");
    $stmt->execute([$order_id_str, $user_id, $total_amount, $payment_method, $shipping_address]);

    $order_insert_id = $conn->lastInsertId();

    
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart_items as $item) {
        $stmt->execute([$order_insert_id, $item['id'], $item['quantity'], $item['price']]);
    }

    
    $stmt = $conn->prepare("INSERT INTO order_details 
        (order_id, shipping_address, delivery_notes, estimated_delivery) 
        VALUES (?, ?, ?, ?)");
    $stmt->execute([$order_insert_id, $shipping_address, $delivery_notes, $estimated_delivery]);

    
    if ($payment_method === 'card') {
        $card_name   = $_POST['card_name'] ?? '';
        $card_number = $_POST['card_number'] ?? '';
        $expiry      = $_POST['expiry'] ?? '';
        $pin         = $_POST['pin'] ?? '';

        $masked_card = $card_number ? str_repeat('*', strlen($card_number) - 4) . substr($card_number, -4) : '';
        $hashed_pin  = password_hash($pin, PASSWORD_DEFAULT);
        $transaction_id = "TXN-" . time() . rand(100, 999);

        $stmt = $conn->prepare("INSERT INTO order_payments 
            (order_id, payment_method, card_name, masked_card, expiry, hashed_pin, transaction_id, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'success')");
        $stmt->execute([$order_insert_id, 'card', $card_name, $masked_card, $expiry, $hashed_pin, $transaction_id]);
    } else {
        $stmt = $conn->prepare("INSERT INTO order_payments (order_id, payment_method, status) VALUES (?, 'cod', 'pending')");
        $stmt->execute([$order_insert_id]);
    }

    $conn->commit();

    // Clear Cart
    unset($_SESSION['cart']);

    
    $_SESSION['last_order_id']     = $order_id_str;
    $_SESSION['last_order_total']  = $total_amount;
    $_SESSION['last_payment_method'] = $payment_method;

    
    header("Location: order_success.php");
    exit();

} catch (Exception $e) {
    $conn->rollBack();
    $_SESSION['error'] = "Order failed: " . $e->getMessage();
    header("Location: payment.php");
    exit();
}
?>
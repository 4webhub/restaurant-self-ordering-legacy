<?php
require 'config.php';
header('Content-Type: application/json');
$response = [];

try {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['items']) || !isset($data['total'])) {
        throw new Exception("Invalid order data");
    }

    $table_number = isset($data['table_number']) ? intval($data['table_number']) : null;

    // Insert order
    $stmt = $pdo->prepare("INSERT INTO orders (table_number, total, tip, payment_method, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
    $stmt->execute([$table_number, $data['total'], $data['tip'], $data['payment']]);
    $orderId = $pdo->lastInsertId();

    // Insert order items
    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, name, price, quantity) VALUES (?, ?, ?, ?, ?)");
    foreach($data['items'] as $item){
        $qty = isset($item['qty']) ? (int)$item['qty'] : 1;
        $stmtItem->execute([$orderId, $item['id'], $item['name'], $item['price'], $qty]);
    }

    // Stripe payment
    if($data['payment'] === 'card'){
        \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

        $line_items = array_map(function($i){
            $qty = isset($i['qty']) ? (int)$i['qty'] : 1;
            return [
                'price_data' => [
                    'currency' => CURRENCY,
                    'product_data' => ['name' => $i['name']],
                    'unit_amount' => intval($i['price'] * 100),
                ],
                'quantity' => $qty,
            ];
        }, $data['items']);

        if($data['tip'] > 0){
            $line_items[] = [
                'price_data' => [
                    'currency' => CURRENCY,
                    'product_data' => ['name' => 'Tip'],
                    'unit_amount' => intval($data['tip'] * 100),
                ],
                'quantity' => 1,
            ];
        }

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $line_items,
            'mode' => 'payment',
            'success_url' => 'http://localhost/success.html?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => 'http://localhost/cancel.html',
        ]);

        $response['payment_link'] = $session->url;
    } else {
        $response['payment_link'] = null;
    }

} catch(Exception $e){
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
exit;


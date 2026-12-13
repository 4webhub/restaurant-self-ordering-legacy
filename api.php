<?php
// api.php
ob_start(); // buffer output
require 'config.php'; // must define $pdo, STRIPE_SECRET_KEY, CURRENCY constants
require 'vendor/autoload.php'; // ensure Stripe library is loaded
header('Content-Type: application/json');
ini_set('display_errors', 0);

header('Content-Type: application/json');
ini_set('display_errors', 0); // hide errors from output
ini_set('log_errors', 1);
error_reporting(E_ALL);
ob_clean(); // prevent unexpected output
$response = [];

try {
    // Ensure helper columns exist
    $cols = $pdo->query("SHOW COLUMNS FROM `orders` LIKE 'table_number'")->fetch();
    if (!$cols) {
        $pdo->exec("ALTER TABLE `orders` ADD COLUMN `table_number` INT NULL AFTER `id`");
    }
    $cols = $pdo->query("SHOW COLUMNS FROM `orders` LIKE 'stripe_id'")->fetch();
    if (!$cols) {
        $pdo->exec("ALTER TABLE `orders` ADD COLUMN `stripe_id` VARCHAR(255) NULL AFTER `status`");
    }

    // Read action from GET or POST JSON
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    $action = $_GET['action'] ?? ($data['action'] ?? null);

    /* ---------- Check pending for table ---------- */
    if ($action === 'check_table_pending') {
        $table = isset($data['table_number']) ? intval($data['table_number']) : null;
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE table_number = ? AND status = 'pending'");
        $stmt->execute([$table]);
        $cnt = (int)$stmt->fetchColumn();
        echo json_encode(['has_pending' => $cnt > 0]);
        exit;
    }

    /* ---------- Get pending orders for table ---------- */
    if ($action === 'get_pending_for_table') {
        $table = isset($data['table_number']) ? intval($data['table_number']) : null;
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE table_number = ? AND status = 'pending' ORDER BY created_at ASC");
        $stmt->execute([$table]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['pending' => $orders]);
        exit;
    }

    /* ---------- Place order ---------- */
    if ($action === 'place_order') {
        if (!$data || !isset($data['items']) || !isset($data['table_number'])) {
            throw new Exception("Invalid place_order payload");
        }
        $table = intval($data['table_number']);
        $total = floatval($data['total'] ?? 0);
        $tip = floatval($data['tip'] ?? 0);

        $payment_method = 'cash'; // placeholder for pending order

        // Insert order row
        $stmt = $pdo->prepare("INSERT INTO orders (table_number, total, tip, payment_method, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$table, $total, $tip, $payment_method]);
        $orderId = $pdo->lastInsertId();

        // Insert order items
        $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, name, price, quantity) VALUES (?, ?, ?, ?, ?)");
        foreach ($data['items'] as $it) {
            $qty = isset($it['qty']) ? intval($it['qty']) : 1;
            $stmtItem->execute([$orderId, $it['id'], $it['name'], $it['price'], $qty]);
        }

        echo json_encode(['order_id' => $orderId]);
        exit;
    }

    /* ---------- Proceed payment ---------- */
    if ($action === 'proceed_payment') {
        if (!$data || !isset($data['table_number']) || !isset($data['payment_method'])) {
            throw new Exception("Invalid proceed_payment payload");
        }

        $table = intval($data['table_number']);
        $payment_method = $data['payment_method']; // 'card' or 'cash'
        $tip_total = floatval($data['tip'] ?? 0);

        // Fetch pending orders
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE table_number = ? AND status = 'pending' ORDER BY created_at ASC");
        $stmt->execute([$table]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$orders || count($orders) === 0) {
            echo json_encode(['error' => 'No pending orders for this table']);
            exit;
        }

        // Compute subtotal and distribute tip
        $subtotal = 0.0;
        foreach ($orders as $o) { $subtotal += floatval($o['total']); }
        $tipAlloc = [];
        $remaining = $tip_total;
        foreach ($orders as $i => $o) {
            if ($subtotal <= 0) $share = 0;
            else {
                if ($i === count($orders) - 1) $share = round($remaining, 2);
                else {
                    $share = round($tip_total * (floatval($o['total']) / $subtotal), 2);
                    $remaining -= $share;
                }
            }
            $tipAlloc[$o['id']] = $share;
        }

        if ($payment_method === 'card') {
            // Aggregate items across orders
            $stmtItems = $pdo->prepare("SELECT product_id, name, price, SUM(quantity) as qty FROM order_items WHERE order_id = ? GROUP BY product_id, name, price");
            $line_items = [];
            foreach ($orders as $o) {
                $stmtItems->execute([$o['id']]);
                $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
                foreach ($items as $it) {
                    $key = $it['product_id'].'|'.$it['name'].'|'.$it['price'];
                    if (!isset($line_items[$key])) {
                        $line_items[$key] = [
                            'price_data' => [
                                'currency' => CURRENCY,
                                'product_data' => ['name' => $it['name']],
                                'unit_amount' => intval($it['price'] * 100),
                            ],
                            'quantity' => intval($it['qty'])
                        ];
                    } else {
                        $line_items[$key]['quantity'] += intval($it['qty']);
                    }
                }
            }

            // Tip line item
            if ($tip_total > 0) {
                $line_items['__tip__'] = [
                    'price_data' => [
                        'currency' => CURRENCY,
                        'product_data' => ['name' => 'Tip'],
                        'unit_amount' => intval($tip_total * 100),
                    ],
                    'quantity' => 1
                ];
            }

            \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
            $li = array_values($line_items);

            $protocol = isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => $li,
                'mode' => 'payment',
                //'success_url' => "$protocol://$host/self-ordering/success.html?session_id={CHECKOUT_SESSION_ID}",
                'success_url' => "$protocol://$host/self_ordering/success.php?session_id={CHECKOUT_SESSION_ID}",
                'cancel_url' => "$protocol://$host/self_ordering/cancel.php?session_id={CHECKOUT_SESSION_ID}",
                //'cancel_url'  => "$protocol://$host/self-ordering/cancel.php",
            ]);

            // Update orders: card payment, store stripe_id & tip
            foreach ($orders as $o) {
                $tid = $tipAlloc[$o['id']] ?? 0;
                $stmtUpd = $pdo->prepare("UPDATE orders SET payment_method='card', tip=?, stripe_id=? WHERE id=?");
                $stmtUpd->execute([$tid, $session->id, $o['id']]);
            }

            echo json_encode(['payment_link' => $session->url, 'session_id' => $session->id]);
            exit;
        } else {
            // Cash: mark orders as paid
            foreach ($orders as $o) {
                $tid = $tipAlloc[$o['id']] ?? 0;
                $stmtUpd = $pdo->prepare("UPDATE orders SET payment_method='cash', tip=?, status='paid' WHERE id=?");
                $stmtUpd->execute([$tid, $o['id']]);
            }

            echo json_encode(['ok' => true]);
            exit;
        }
    }

    echo json_encode(['error' => 'No valid action specified']);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}


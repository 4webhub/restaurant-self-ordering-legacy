<?php
require_once __DIR__ . '/config.php'; // must provide $pdo

$sessionId = trim((string)($_GET['session_id'] ?? ''));
$orders = [];
$orderItems = [];
$grandTotal = 0.0;
$stripeVerified = null;
$errorMessage = '';

if ($sessionId === '') {
    $errorMessage = 'No Stripe session ID was provided in the URL.';
} else {
    try {
        // Optional: verify payment status directly with Stripe if SDK & key exist
        $autoloadPath = __DIR__ . '/vendor/autoload.php';
        $stripeSecretKey = $stripeSecretKey
            ?? ($config['stripe']['secret_key'] ?? ($_ENV['STRIPE_SECRET_KEY'] ?? null));

        if (file_exists($autoloadPath) && !empty($stripeSecretKey)) {
            require_once $autoloadPath;
            \Stripe\Stripe::setApiKey($stripeSecretKey);
            $stripeSession = \Stripe\Checkout\Session::retrieve($sessionId);
            $stripeVerified = (($stripeSession->payment_status ?? '') === 'paid');
        }

        // Fetch all orders linked to this Stripe session
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE stripe_id = ? ORDER BY id ASC");
        $stmt->execute([$sessionId]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$orders) {
            $errorMessage = 'No orders were found for this Stripe session.';
        } else {
            // Mark orders as paid (if Stripe was checked, only when paid; otherwise in sandbox/demo)
            if ($stripeVerified === null || $stripeVerified === true) {
                $update = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE stripe_id = ?");
                $update->execute([$sessionId]);

                // Refresh rows so status reflects 'paid'
                $stmt->execute([$sessionId]);
                $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            // Load items for all matching orders
            $orderIds = array_map('intval', array_column($orders, 'id'));
            if (!empty($orderIds)) {
                $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
                $itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id IN ($placeholders) ORDER BY id ASC");
                $itemStmt->execute($orderIds);
                foreach ($itemStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    $orderItems[(int)$row['order_id']][] = $row;
                }
            }

            foreach ($orders as $ord) {
                $ordTotal = (float)($ord['total'] ?? 0);
                $ordTip   = (float)($ord['tip'] ?? 0);
                $grandTotal += ($ordTotal + $ordTip);
            }
        }
    } catch (\Stripe\Exception\ApiErrorException $e) {
        $errorMessage = 'Could not verify payment with Stripe: ' . $e->getMessage();
    } catch (Throwable $e) {
        $errorMessage = 'Database error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= $errorMessage !== '' ? 'Payment Status' : 'Order Success' ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: "Poppins", sans-serif;
      background: #f4f7fa;
      color: #222;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 16px;
    }
    .container {
      background: #fff;
      padding: 28px 32px;
      border-radius: 14px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
      text-align: center;
      max-width: 640px;
      width: 100%;
    }
    h1.success-title {
      color: #2e7d32;
      margin: 0 0 8px;
      font-size: 26px;
      line-height: 1.25;
    }
    h1.error-title {
      color: #c62828;
      margin: 0 0 10px;
      font-size: 24px;
    }
    .subtitle {
      color: #64748b;
      font-size: 14px;
      margin: 0 0 20px;
    }
    .session-pill {
      display: inline-block;
      background: #f1f5f9;
      color: #334155;
      font-family: monospace;
      font-size: 12px;
      padding: 4px 10px;
      border-radius: 6px;
      margin-bottom: 16px;
      word-break: break-all;
    }
    .order-box {
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 14px 16px;
      margin: 12px 0;
      text-align: left;
      background: #f8fafc;
    }
    .order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
      font-weight: 600;
    }
    .badge {
      font-size: 11px;
      text-transform: uppercase;
      padding: 3px 8px;
      border-radius: 999px;
      background: #dcfce7;
      color: #166534;
      font-weight: 700;
    }
    .badge.pending {
      background: #fef3c7;
      color: #92400e;
    }
    .items-list {
      margin: 8px 0;
      padding-left: 18px;
      font-size: 13px;
      color: #475569;
    }
    .meta-row {
      font-size: 13px;
      color: #475569;
      margin: 4px 0;
    }
    .total {
      font-size: 22px;
      font-weight: 700;
      margin-top: 20px;
      color: #0f172a;
    }
    .actions {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
      margin-top: 22px;
    }
    .btn {
      display: inline-block;
      padding: 11px 18px;
      background: #2e7d32;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      transition: 0.2s ease;
    }
    .btn:hover { background: #1b5e20; }
    .btn.secondary {
      background: #e2e8f0;
      color: #1e293b;
    }
    .btn.secondary:hover { background: #cbd5e1; }
    .footer-links {
      margin-top: 24px;
      padding-top: 14px;
      border-top: 1px solid #e2e8f0;
      font-size: 12px;
      color: #64748b;
    }
    .footer-links a {
      color: #334155;
      text-decoration: none;
      font-weight: 500;
    }
    .footer-links a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="container">
    <?php if ($errorMessage !== ''): ?>
      <h1 class="error-title">Payment Verification Issue</h1>
      <p class="subtitle"><?= htmlspecialchars($errorMessage) ?></p>
      <?php if ($sessionId !== ''): ?>
        <div class="session-pill"><?= htmlspecialchars($sessionId) ?></div>
      <?php endif; ?>
      <div class="actions">
        <a href="index.html" class="btn">Back to Menu</a>
      </div>
    <?php else: ?>
      <h1 class="success-title">Thank you!<br>Your order has been received.</h1>
      <p class="subtitle">Your payment is confirmed and your order has been sent to the kitchen/bar.</p>
      <div class="session-pill">Session: <?= htmlspecialchars($sessionId) ?></div>

      <?php foreach ($orders as $order): ?>
        <?php
          $ordId    = (int)$order['id'];
          $ordTotal = (float)($order['total'] ?? 0);
          $ordTip   = (float)($order['tip'] ?? 0);
          $ordSum   = $ordTotal + $ordTip;
          $status   = (string)($order['status'] ?? 'paid');
          $items    = $orderItems[$ordId] ?? [];
        ?>
        <div class="order-box">
          <div class="order-header">
            <span>Order #<?= $ordId ?> &bull; Table <?= htmlspecialchars((string)($order['table_number'] ?? '-')) ?></span>
            <span class="badge <?= $status !== 'paid' ? 'pending' : '' ?>"><?= htmlspecialchars($status) ?></span>
          </div>

          <?php if (!empty($items)): ?>
            <ul class="items-list">
              <?php foreach ($items as $it): ?>
                <li>
                  <?= htmlspecialchars((string)$it['name']) ?> &times; <?= (int)($it['quantity'] ?? 1) ?>
                  (€<?= number_format((float)($it['price'] ?? 0), 2) ?>)
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <div class="meta-row">Payment method: <strong><?= htmlspecialchars((string)($order['payment_method'] ?? 'card')) ?></strong></div>
          <div class="meta-row">Subtotal: €<?= number_format($ordTotal, 2) ?> &bull; Tip: €<?= number_format($ordTip, 2) ?></div>
          <div class="meta-row"><strong>Order Total: €<?= number_format($ordSum, 2) ?></strong></div>
        </div>
      <?php endforeach; ?>

      <p class="total">Grand Total: €<?= number_format($grandTotal, 2) ?></p>

      <div class="actions">
        <a href="index.html" class="btn">&larr; Back to Menu</a>
        <a href="admin.php" class="btn secondary">Admin View</a>
      </div>
    <?php endif; ?>

    <div class="footer-links">
      Legacy Self-Ordering Demo &middot;
      <a href="https://4webhub.com" target="_blank" rel="noopener noreferrer">4webHUB</a> &middot;
      <a href="https://tomikrestaurant.com" target="_blank" rel="noopener noreferrer">TOMIK Restaurant</a> &middot;
      <a href="https://stripesuite.4webhub.com/" target="_blank" rel="noopener noreferrer">Smart Dining OS &amp; Stripe Suite</a>
    </div>
  </div>
</body>
</html>

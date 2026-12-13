<?php
include 'config.php';

$session_id = $_GET['session_id'] ?? null;

if(!$session_id){
    die("No session ID provided.");
}

try {
    // Fetch ALL orders linked to this Stripe session
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE stripe_id = ?");
    $stmt->execute([$session_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(!$orders){
        die("No cancelled order was found.");
    }

    // Update status to cancelled
    $update = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE stripe_id = ?");
    $update->execute([$session_id]);

    // Grand total
    $grandTotal = 0;
    foreach($orders as $order){
        $grandTotal += $order['total'] + $order['tip'];
    }
} catch(Exception $e){
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Order Cancelled</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;400&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #f4f7fa;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 600px;
      width: 100%;
    }
    h1 {
      color: #c62828;
      margin-bottom: 20px;
      font-size: 28px;
    }
    p { 
      font-size: 1.25rem;
      font-weight: 400;
      }
    .order-box {
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 15px;
      margin: 15px 0;
      text-align: left;
      background: #fafafa;
    }
    .order-box p { margin: 6px 0; }
    .total {
      font-size: 22px;
      font-weight: bold;
      margin-top: 20px;
      color: #333;
    }
    .btn {
      display: inline-block;
      padding: 12px 20px;
      background: #c62828;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      margin-top: 25px;
      transition: 0.2s ease-in-out;
    }
    .btn:hover {
      background: #8e0000;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>❌ Order Cancelled</h1>
    
    <?php foreach($orders as $order): ?>
      <div class="order-box">
        <p><strong>Order #<?= htmlspecialchars($order['id']) ?></strong></p>
        <p>Table: <?= htmlspecialchars($order['table_number']) ?></p>
        <p>Payment: <?= htmlspecialchars($order['payment_method']) ?></p>
        <p>Total: <?= number_format($order['total'] + $order['tip'], 2) ?> EUR</p>
      </div>
    <?php endforeach; ?>

    <p class="total">Grand Total (Cancelled): <?= number_format($grandTotal, 2) ?> EUR</p>
   <p>If you would like to try again, <br/>please press the button below.</p>
    <a href="index.html" class="btn">⬅ Back to Menu</a>
  </div>
</body>
</html>


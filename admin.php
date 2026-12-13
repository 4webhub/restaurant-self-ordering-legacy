<?php
session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

require __DIR__ . '/config.php'; // must provide $pdo

// Handle order status actions
if (isset($_GET['action'], $_GET['order_id'])) {
    $orderId = (int)$_GET['order_id'];
    $statusMap = [
        'mark_paid'      => 'paid',
        'mark_processed' => 'processed',
        'mark_cancelled' => 'cancelled',
    ];

    if ($orderId > 0 && isset($statusMap[$_GET['action']])) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$statusMap[$_GET['action']], $orderId]);
    }

    header('Location: admin.php');
    exit;
}

// Fetch orders & items
$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

$orderItems = [];
if ($orders) {
    $ids = array_map('intval', array_column($orders, 'id'));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id IN ($placeholders) ORDER BY id ASC");
    $stmtItems->execute($ids);
    foreach ($stmtItems->fetchAll(PDO::FETCH_ASSOC) as $item) {
        $orderItems[(int)$item['order_id']][] = $item;
    }
}

// Group orders by table_number
$tables = [];
foreach ($orders as $order) {
    $tableKey = ($order['table_number'] !== null && $order['table_number'] !== '')
        ? (string)$order['table_number']
        : 'No Table';
    $tables[$tableKey][] = $order;
}

// JSON endpoint for live refresh
if (isset($_GET['json'])) {
    header('Content-Type: application/json');
    $out = [];
    foreach ($tables as $tbl => $ordersArr) {
        foreach ($ordersArr as $order) {
            $out[$tbl][] = [
                'id'             => (int)$order['id'],
                'table_number'   => $order['table_number'],
                'created_at'     => $order['created_at'],
                'updated_at'     => $order['updated_at'],
                'total'          => (float)$order['total'],
                'tip'            => (float)$order['tip'],
                'payment_method' => $order['payment_method'],
                'status'         => $order['status'],
                'stripe_id'      => $order['stripe_id'],
                'items'          => $orderItems[(int)$order['id']] ?? [],
            ];
        }
    }
    echo json_encode($out);
    exit;
}

// Fetch remaining tables from ordering_db
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$categoryNames = [];
foreach ($categories as $cat) {
    $categoryNames[(int)$cat['id']] = $cat['name'];
}

$products = $pdo->query("
    SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    ORDER BY p.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$menuRows = $pdo->query("SELECT * FROM menu ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$admins = $pdo->query("SELECT id, username, created_at FROM admins ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

$totalRevenue = 0.0;
$totalTips = 0.0;
foreach ($orders as $o) {
    if ($o['status'] !== 'cancelled') {
        $totalRevenue += (float)$o['total'];
        $totalTips += (float)$o['tip'];
    }
}

$adminUser = $_SESSION['admin_username'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Kitchen/Bar Live View &amp; Database</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; background: #f4f6f9; color: #222; }
.topbar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; }
h1 { margin: 0; font-size: 24px; }
h2 { margin: 0 0 12px; font-size: 18px; }
.user-bar { display: flex; align-items: center; gap: 10px; font-size: 14px; }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 18px; }
.stat-box { background: #fff; padding: 14px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
.stat-label { font-size: 12px; color: #666; text-transform: uppercase; }
.stat-val { font-size: 20px; font-weight: bold; margin-top: 4px; }
.tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.tab-btn { padding: 8px 14px; border: 1px solid #ccc; background: #fff; border-radius: 6px; cursor: pointer; font-weight: bold; }
.tab-btn.active { background: #007bff; color: #fff; border-color: #007bff; }
.tab-panel { display: none; }
.tab-panel.active { display: block; }
.container { display: flex; flex-direction: column; gap: 12px; }
.card { background: #fff; padding: 14px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); margin-bottom: 14px; }
.table-title { font-size: 17px; font-weight: bold; margin-bottom: 8px; }
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; background: #fff; }
th, td { border: 1px solid #e6e6e6; padding: 8px; text-align: left; vertical-align: top; font-size: 13px; }
th { background: #007bff; color: #fff; }
.btn { display: inline-block; padding: 5px 8px; border-radius: 6px; color: #fff; text-decoration: none; margin-right: 4px; margin-bottom: 2px; font-size: 12px; }
.btn.pay { background: #28a745; }
.btn.proc { background: #17a2b8; }
.btn.cancel { background: #dc3545; }
.btn.logout { background: #495057; }
.order-new { background: #fff8e6; }
.summary { text-align: right; font-weight: 700; padding-top: 8px; }
.muted { color: #777; font-size: 12px; }
.badge { display: inline-block; padding: 2px 7px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase; background: #eee; }
.badge.paid { background: #d4edda; color: #155724; }
.badge.processed { background: #d1ecf1; color: #0c5460; }
.badge.pending { background: #fff3cd; color: #856404; }
.badge.cancelled { background: #f8d7da; color: #721c24; }
</style>
<script>
function showTab(tabId, btnEl) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    if (btnEl) btnEl.classList.add('active');
}

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

async function refreshOrders() {
    const ordersTab = document.getElementById('tab-orders');
    if (!ordersTab || !ordersTab.classList.contains('active')) return;

    try {
        const res = await fetch('admin.php?json=1');
        const data = await res.json();
        const container = document.getElementById('tables');
        container.innerHTML = '';

        for (const tbl in data) {
            const block = document.createElement('div');
            block.className = 'card';
            let html = '<div class="table-title">Table: ' + escapeHtml(tbl) + '</div>';
            html += '<div class="table-wrap"><table><tr><th>Order ID</th><th>Created / Updated</th><th>Items &amp; Order Items</th><th>Total</th><th>Tip</th><th>Payment</th><th>Status</th><th>Actions</th></tr>';
            let tableTotal = 0;

            data[tbl].forEach(o => {
                let itemsHtml = '';
                (o.items || []).forEach(it => {
                    const dept = it.department ? ` [${escapeHtml(it.department)}]` : '';
                    itemsHtml += `${escapeHtml(it.name)} x ${escapeHtml(it.quantity)} (€${parseFloat(it.price).toFixed(2)})${dept}<br>`;
                });

                const stripeLine = o.stripe_id
                    ? `<div class="muted">stripe: ${escapeHtml(o.stripe_id)}</div>`
                    : '';
                const updatedLine = o.updated_at
                    ? `<div class="muted">upd: ${escapeHtml(o.updated_at)}</div>`
                    : '';

                html += `<tr class="${o.status === 'pending' ? 'order-new' : ''}">
                    <td>#${escapeHtml(o.id)}${stripeLine}</td>
                    <td>${escapeHtml(o.created_at)}${updatedLine}</td>
                    <td>${itemsHtml || '<span class="muted">No items</span>'}</td>
                    <td>€${parseFloat(o.total).toFixed(2)}</td>
                    <td>€${parseFloat(o.tip).toFixed(2)}</td>
                    <td>${escapeHtml(o.payment_method)}</td>
                    <td><span class="badge ${escapeHtml(o.status)}">${escapeHtml(o.status)}</span></td>
                    <td>
                        ${o.status !== 'paid' ? `<a class="btn pay" href="admin.php?action=mark_paid&order_id=${o.id}">Mark Paid</a>` : ''}
                        ${o.status !== 'processed' ? `<a class="btn proc" href="admin.php?action=mark_processed&order_id=${o.id}">Mark Proc.</a>` : ''}
                        ${o.status === 'pending' ? `<a class="btn cancel" href="admin.php?action=mark_cancelled&order_id=${o.id}">Cancel</a>` : ''}
                    </td>
                </tr>`;

                if (o.status !== 'cancelled') {
                    tableTotal += parseFloat(o.total) + parseFloat(o.tip);
                }
            });

            html += `<tr><td colspan="8" class="summary">Active Table Total (incl. tip): €${tableTotal.toFixed(2)}</td></tr>`;
            html += '</table></div>';
            block.innerHTML = html;
            container.appendChild(block);
        }
    } catch (err) {
        console.error(err);
    }
}

setInterval(refreshOrders, 5000);
</script>
</head>
<body>

<div class="topbar">
    <h1>Kitchen / Bar Live View &amp; Database</h1>
    <div class="user-bar">
        <span>Signed in as <strong><?= htmlspecialchars($adminUser) ?></strong></span>
        <a class="btn logout" href="admin_logout.php">Logout</a>
    </div>
</div>

<div class="stats">
    <div class="stat-box"><div class="stat-label">Orders</div><div class="stat-val"><?= count($orders) ?></div></div>
    <div class="stat-box"><div class="stat-label">Active Revenue</div><div class="stat-val">€<?= number_format($totalRevenue, 2) ?></div></div>
    <div class="stat-box"><div class="stat-label">Active Tips</div><div class="stat-val">€<?= number_format($totalTips, 2) ?></div></div>
    <div class="stat-box"><div class="stat-label">Categories</div><div class="stat-val"><?= count($categories) ?></div></div>
    <div class="stat-box"><div class="stat-label">Products</div><div class="stat-val"><?= count($products) ?></div></div>
    <div class="stat-box"><div class="stat-label">Menu Rows</div><div class="stat-val"><?= count($menuRows) ?></div></div>
</div>

<div class="tabs">
    <button type="button" class="tab-btn active" onclick="showTab('tab-orders', this)">Orders &amp; Items (<?= count($orders) ?>)</button>
    <button type="button" class="tab-btn" onclick="showTab('tab-products', this)">Products (<?= count($products) ?>)</button>
    <button type="button" class="tab-btn" onclick="showTab('tab-categories', this)">Categories (<?= count($categories) ?>)</button>
    <button type="button" class="tab-btn" onclick="showTab('tab-menu', this)">Menu Table (<?= count($menuRows) ?>)</button>
    <button type="button" class="tab-btn" onclick="showTab('tab-admins', this)">Admins (<?= count($admins) ?>)</button>
</div>

<!-- TAB 1: ORDERS & ORDER_ITEMS -->
<div id="tab-orders" class="tab-panel active">
    <div id="tables" class="container">
    <?php foreach ($tables as $tbl => $ordersArr): ?>
        <div class="card">
            <div class="table-title">Table: <?= htmlspecialchars($tbl) ?></div>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Order ID</th>
                        <th>Created / Updated</th>
                        <th>Items &amp; Order Items</th>
                        <th>Total</th>
                        <th>Tip</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php $tableTotal = 0.0; ?>
                    <?php foreach ($ordersArr as $o): ?>
                        <?php
                        $cls = ($o['status'] === 'pending') ? 'order-new' : '';
                        if ($o['status'] !== 'cancelled') {
                            $tableTotal += (float)$o['total'] + (float)$o['tip'];
                        }
                        ?>
                        <tr class="<?= $cls ?>">
                            <td>
                                #<?= (int)$o['id'] ?>
                                <?php if (!empty($o['stripe_id'])): ?>
                                    <div class="muted">stripe: <?= htmlspecialchars($o['stripe_id']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($o['created_at']) ?>
                                <?php if (!empty($o['updated_at'])): ?>
                                    <div class="muted">upd: <?= htmlspecialchars($o['updated_at']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($orderItems[(int)$o['id']])): ?>
                                    <?php foreach ($orderItems[(int)$o['id']] as $it): ?>
                                        <?= htmlspecialchars($it['name']) ?> x <?= (int)$it['quantity'] ?> (€<?= number_format((float)$it['price'], 2) ?>)
                                        <?php if (!empty($it['department'])): ?>
                                            [<?= htmlspecialchars($it['department']) ?>]
                                        <?php endif; ?>
                                        <br>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="muted">No items</span>
                                <?php endif; ?>
                            </td>
                            <td>€<?= number_format((float)$o['total'], 2) ?></td>
                            <td>€<?= number_format((float)$o['tip'], 2) ?></td>
                            <td><?= htmlspecialchars($o['payment_method']) ?></td>
                            <td><span class="badge <?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
                            <td>
                                <?php if ($o['status'] !== 'paid'): ?>
                                    <a class="btn pay" href="admin.php?action=mark_paid&order_id=<?= (int)$o['id'] ?>">Mark Paid</a>
                                <?php endif; ?>
                                <?php if ($o['status'] !== 'processed'): ?>
                                    <a class="btn proc" href="admin.php?action=mark_processed&order_id=<?= (int)$o['id'] ?>">Mark Proc.</a>
                                <?php endif; ?>
                                <?php if ($o['status'] === 'pending'): ?>
                                    <a class="btn cancel" href="admin.php?action=mark_cancelled&order_id=<?= (int)$o['id'] ?>">Cancel</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr><td colspan="8" class="summary">Active Table Total (incl. tip): €<?= number_format($tableTotal, 2) ?></td></tr>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
</div>

<!-- TAB 2: PRODUCTS -->
<div id="tab-products" class="tab-panel">
    <div class="card">
        <h2>Products (<?= count($products) ?>)</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Created At</th>
                </tr>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= (int)$p['id'] ?></td>
                        <td><?= htmlspecialchars($p['category_name'] ?? ('#' . $p['category_id'])) ?></td>
                        <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                        <td><?= htmlspecialchars($p['description'] ?? '-') ?></td>
                        <td>€<?= number_format((float)$p['price'], 2) ?></td>
                        <td class="muted"><?= htmlspecialchars($p['image'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($p['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

<!-- TAB 3: CATEGORIES -->
<div id="tab-categories" class="tab-panel">
    <div class="card">
        <h2>Categories (<?= count($categories) ?>)</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Created At</th>
                </tr>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= (int)$c['id'] ?></td>
                        <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                        <td><?= htmlspecialchars($c['description'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($c['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

<!-- TAB 4: MENU -->
<div id="tab-menu" class="tab-panel">
    <div class="card">
        <h2>Menu Table (<?= count($menuRows) ?>)</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Img</th>
                </tr>
                <?php if ($menuRows): ?>
                    <?php foreach ($menuRows as $m): ?>
                        <tr>
                            <td><?= (int)$m['id'] ?></td>
                            <td><?= htmlspecialchars($m['category']) ?></td>
                            <td><?= htmlspecialchars($m['name']) ?></td>
                            <td><?= htmlspecialchars($m['description'] ?? '-') ?></td>
                            <td>€<?= number_format((float)$m['price'], 2) ?></td>
                            <td class="muted"><?= htmlspecialchars($m['img'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="muted">The <code>menu</code> table currently has 0 rows in the dump.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- TAB 5: ADMINS -->
<div id="tab-admins" class="tab-panel">
    <div class="card">
        <h2>Admins (<?= count($admins) ?>)</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Created At</th>
                </tr>
                <?php foreach ($admins as $a): ?>
                    <tr>
                        <td><?= (int)$a['id'] ?></td>
                        <td><?= htmlspecialchars($a['username']) ?></td>
                        <td><?= htmlspecialchars($a['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>


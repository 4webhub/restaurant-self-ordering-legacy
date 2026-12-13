<?php
// wifi_self_ordering.php

$lang = $_GET['lang'] ?? 'en';

$translations = [
    'en' => [
        'ssid' => 'SSID',
        'security' => 'Security Type',
        'password' => 'Password',
        'generate' => 'Generate',
        'wifi_step' => 'Step 1 - Wi-Fi',
        'ordering_step' => 'Step 2 - Self-Ordering',
        'none' => '(none)',
        'wifi_self_ordering' => 'Wi-Fi + Self-Ordering'
    ],
    'pt' => [
        'ssid' => 'SSID',
        'security' => 'Tipo de Segurança',
        'password' => 'Senha',
        'generate' => 'Gerar',
        'wifi_step' => 'Passo 1 - Wi-Fi',
        'ordering_step' => 'Passo 2 - Auto-Pedido',
        'none' => '(nenhuma)',
        'wifi_self_ordering' => 'Wi-Fi + Auto-Pedido'
    ]
];

$t = $translations[$lang];

// --- Form values ---
$ssid     = $_POST['ssid'] ?? 'Restaurant_5G';
$auth     = $_POST['auth'] ?? 'WPA';
$pass     = $_POST['pass'] ?? '';
$self_ordering_link = 'http://192.168.0.196/self_ordering';

$generated = false;
$qrWifiUrl = $qrOrderUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth === 'NOPASS') {
        $wifiString = "WIFI:T:nopass;S:" . addcslashes($ssid, '\\;,:') . ";;";
    } else {
        $wifiString = "WIFI:T:" . $auth . ";S:" . addcslashes($ssid,'\\;,:') . ";P:" . addcslashes($pass,'\\;,:') . ";;";
    }

    $qrWifiUrl   = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=10&data=" . rawurlencode($wifiString);
    $qrOrderUrl  = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=10&data=" . rawurlencode($self_ordering_link);

    $generated = true;
}
?>
<!doctype html>
<html lang="<?=$lang?>">
<head>
<meta charset="utf-8">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;400&display=swap" rel="stylesheet">
<title><?=$t['wifi_self_ordering']?></title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body { font-family:Poppins,sans-serif; padding:15px; background:#f9fafb; color:#333; }
.container { max-width:400px; margin:0 auto; }
h2 { text-align:center; margin:10px 0; }
.logo { text-align:center; margin-bottom:10px; }
.logo img { max-width:150px; height:auto; }
form { background:#fff; padding:15px; border-radius:12px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
label { display:block; margin-top:10px; font-weight:bold; }
input, select { width:96%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:8px; font-size:16px; }
button { margin-top:15px; width:100%; padding:12px; background:#2563eb; color:#fff; border:none; border-radius:8px; font-size:16px; cursor:pointer; }
button:hover { background:#1d4ed8; }
.ticket { margin-top:20px; padding:15px; background:#fff; border-radius:12px; box-shadow:0 2px 6px rgba(0,0,0,0.1); text-align:center; }
.ticket strong { display:block; margin-bottom:5px; font-size:18px; }
.qr { margin:10px 0; }
.small { font-size:14px; color:#555; word-break:break-all; }
@media print { body{background:#fff;padding:0;} form,button{display:none;} .ticket{box-shadow:none;border-radius:0;} }
.lang-switch { text-align:center; margin-bottom:10px; }
.lang-switch a { margin:0 5px; text-decoration:none; color:#2563eb; font-weight:bold; }
</style>
</head>
<body>
<div class="container">

<div class="lang-switch">
    <a href="?lang=en">English</a> | <a href="?lang=pt">Português</a>
</div>

<div class="logo"><img src="images/default-logo.png" alt="TOMIK Logo"></div>

<h2><?=$t['wifi_self_ordering']?></h2>

<form method="post">
    <label><?=$t['ssid']?></label>
    <input name="ssid" value="<?=htmlspecialchars($ssid)?>">
    <label><?=$t['security']?></label>
    <select name="auth">
      <option value="WPA" <?=($auth==='WPA'?'selected':'')?>>WPA/WPA2</option>
      <option value="WEP" <?=($auth==='WEP'?'selected':'')?>>WEP</option>
      <option value="NOPASS" <?=($auth==='NOPASS'?'selected':'')?>>Open</option>
    </select>
    <label><?=$t['password']?></label>
    <input name="pass" value="<?=htmlspecialchars($pass)?>">
    <button type="submit"><?=$t['generate']?></button>
</form>

<?php if ($generated): ?>
<div class="ticket">
    <div class="logo"><img src="images/default-logo.png" alt="TOMIK Logo"></div>
    <strong><?=$t['wifi_step']?></strong>
    <div><?=htmlspecialchars($ssid)?></div>
    <div class="small">Password: <?=htmlspecialchars($pass ?: $t['none'])?></div>
    <div class="qr"><img src="<?=$qrWifiUrl?>" alt="WiFi QR" style="max-width:100%"></div>

    <hr>
    <strong><?=$t['ordering_step']?></strong>
    <div class="qr"><img src="<?=$qrOrderUrl?>" alt="Self-Ordering QR" style="max-width:100%"></div>
    <div class="small"><?=htmlspecialchars($self_ordering_link)?></div>
</div>
<button onclick="window.print()">Print</button>
<?php endif; ?>

</div>
</body>
</html>


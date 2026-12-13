<?php
// loyalty_ticket.php

$lang = $_GET['lang'] ?? 'en';

// Translations for ticket text
$translations = [
    'en' => [
        'title' => 'TOMIK Loyalty Credit',
        'thank_you' => 'Thank you for choosing TOMIK!',
        'credit_earned' => "You've earned €3 credit for your next visit.",
        'validity' => "Valid for 28 days from today.",
        'code_label' => "Your Loyalty Code:",
        //'scan_qr' => "Scan QR to redeem or check your balance.", // Hidden for now
        'generate' => 'Generate New Code',
        'language_select' => 'Select Language:',
    ],
    'pt' => [
        'title' => 'Crédito de Fidelidade TOMIK',
        'thank_you' => 'Obrigado por escolher o TOMIK!',
        'credit_earned' => 'Você ganhou 3€ para a sua próxima visita.',
        'validity' => 'Válido por 28 dias a partir de hoje.',
        'code_label' => 'Seu Código de Fidelidade:',
        //'scan_qr' => 'Escaneie o QR para resgatar ou consultar seu saldo.', // Hidden for now
        'generate' => 'Gerar Novo Código',
        'language_select' => 'Selecionar idioma:',
    ],
    'de' => [
        'title' => 'TOMIK Treueguthaben',
        'thank_you' => 'Danke, dass Sie sich für TOMIK entschieden haben!',
        'credit_earned' => 'Sie haben 3 € Guthaben für Ihren nächsten Besuch verdient.',
        'validity' => 'Gültig 28 Tage ab heute.',
        'code_label' => 'Ihr Treuecode:',
        //'scan_qr' => 'Scannen Sie den QR-Code, um einzulösen oder Ihr Guthaben zu prüfen.', // Hidden for now
        'generate' => 'Neuen Code generieren',
        'language_select' => 'Sprache auswählen:',
    ],
];

$t = $translations[$lang];

// Generate a custom 10-character code (exclude confusing chars)
function generateCustomCode($length = 10) {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // no I,O,1,0
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $code;
}

$generated = false;
$customCode = '';
$qrUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customCode = generateCustomCode(10);

    // Save $customCode to your DB here (with timestamp, user info, etc.)

    // Prepare spaced code for display
    $displayCode = implode(' ', str_split($customCode));

    // Generate QR code with just the code string itself (no URL)
    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . rawurlencode($customCode);

    $generated = true;
}
?>

<!doctype html>
<html lang="<?=htmlspecialchars($lang)?>">
<head>
<meta charset="utf-8">
<title><?=htmlspecialchars($t['title'])?></title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
    body {
        font-family: monospace, monospace;
        background: #fff;
        padding: 15px;
        color: #222;
        max-width: 320px;
        margin: 0 auto;
    }
    h1 {
        text-align: center;
        font-weight: 700;
        margin-bottom: 20px;
        font-size: 18px;
    }
    form {
        margin-bottom: 25px;
        text-align: center;
    }
    select, button {
        font-size: 16px;
        padding: 8px 15px;
        margin: 5px;
        border-radius: 5px;
        border: 1px solid #888;
        cursor: pointer;
    }
    button {
        background-color: #2563eb;
        color: white;
        border: none;
    }
    button:hover {
        background-color: #1d4ed8;
    }
    .ticket {
        border: 1px solid #222;
        padding: 10px 15px;
        text-align: center;
        font-size: 14px;
    }
    .ticket img {
        max-width: 120px;
        margin: 10px 0;
    }
    .code {
        font-size: 16px;
        letter-spacing: 2px;
        font-weight: bold;
        margin: 8px 0;
        user-select: all;
    }
    hr {
        margin: 20px 0;
        border: none;
        border-top: 1px dashed #444;
    }
</style>
</head>
<body>

<h1><?=htmlspecialchars($t['title'])?></h1>

<form method="post" action="?lang=<?=htmlspecialchars($lang)?>">
    <label for="langSelect"><?=htmlspecialchars($t['language_select'])?></label>
    <select id="langSelect" name="lang" onchange="window.location.href='?lang='+this.value">
        <option value="en" <?=($lang==='en' ? 'selected' : '')?>>English</option>
        <option value="pt" <?=($lang==='pt' ? 'selected' : '')?>>Português</option>
        <option value="de" <?=($lang==='de' ? 'selected' : '')?>>Deutsch</option>
    </select>
    <br/>
    <button type="submit"><?=htmlspecialchars($t['generate'])?></button>
</form>

<?php if ($generated): ?>
    <div class="ticket">
        <img src="images/default-logo.png" alt="TOMIK Logo">
        <div><strong><?=htmlspecialchars($t['thank_you'])?></strong></div>
        <div><?=htmlspecialchars($t['credit_earned'])?></div>
        <div><?=htmlspecialchars($t['validity'])?></div>
        <hr>
        <div><strong><?=htmlspecialchars($t['code_label'])?></strong></div>
        <div class="code"><?=htmlspecialchars($displayCode)?></div>
        <div>
            <img src="<?=htmlspecialchars($qrUrl)?>" alt="Loyalty Code QR">
        </div>
        <!-- <div style="font-size:12px; margin-top:8px;"><?=htmlspecialchars($t['scan_qr'])?></div> -->
    </div>

    <script>
        window.onload = () => {
            window.print();
        }
    </script>
<?php endif; ?>

</body>
</html>

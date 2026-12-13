<?php
session_start();

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: admin.php');
    exit;
}

require __DIR__ . '/config.php'; // must provide $pdo

$error = '';
$usernameInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim((string)($_POST['username'] ?? ''));
    $passwordInput = (string)($_POST['password'] ?? '');

    if ($usernameInput === '' || $passwordInput === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1");
        $stmt->execute([$usernameInput]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($passwordInput, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header('Location: admin.php');
            exit;
        }

        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f9; color: #222; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
.login-card { background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); width: 100%; max-width: 380px; }
h1 { margin: 0 0 8px; font-size: 22px; }
p.sub { margin: 0 0 20px; color: #666; font-size: 14px; }
label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
input { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
button { width: 100%; padding: 11px; background: #007bff; color: #fff; border: 0; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; }
button:hover { background: #0062cc; }
.error { background: #fde8e8; color: #9b1c1c; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
</style>
</head>
<body>
<div class="login-card">
    <h1>Admin Login</h1>
    <p class="sub">Sign in to manage ordering_db</p>

    <?php if ($error !== ''): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="admin_login.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($usernameInput) ?>" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Log In</button>
    </form>
</div>
</body>
</html>


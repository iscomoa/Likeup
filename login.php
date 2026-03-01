<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login – LIKEUP</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
session_start();
if (isset($_SESSION['admin_logged_in'])) { header('Location: dashboard.php'); exit; }

define('ADMIN_USERNAME', 'ADMIN');
define('ADMIN_PASSWORD', 'Isaac123.1');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uname = trim($_POST['username'] ?? '');
    $pass  = $_POST['password']      ?? '';
    if ($uname === ADMIN_USERNAME && $pass === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user']      = ADMIN_USERNAME;
        session_regenerate_id(true);
        header('Location: dashboard.php');
        exit;
    } else {
        $err = 'Invalid credentials.';
    }
}
?>

<div class="auth-page">
    <div style="width:100%;max-width:400px;position:relative;z-index:1">
        <div style="text-align:center;margin-bottom:28px">
            <div style="font-family:'Orbitron',monospace;font-size:26px;font-weight:900;background:linear-gradient(135deg,#00a8ff,#00d4ff,#ffd700);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:4px">⛏ LIKEUP</div>
            <div style="color:var(--text-3);font-size:12px;margin-top:6px;letter-spacing:2px;text-transform:uppercase">Admin Control Panel</div>
        </div>
        <div class="card">
            <div style="font-family:'Orbitron',monospace;font-size:15px;font-weight:700;margin-bottom:20px;color:var(--accent3)">🔐 Administrator Login</div>
            <?php if ($err): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($err) ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Admin Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="adminPwd" class="form-control" placeholder="Enter password" required>
                        <span class="input-eye" onclick="togglePwd('adminPwd',this)">👁</span>
                    </div>
                </div>
                <button type="submit" class="btn btn-gold btn-block btn-lg">🔑 Access Dashboard</button>
            </form>
            <div style="text-align:center;margin-top:18px">
                <a href="../login.php" style="font-size:12px;color:var(--text-3);text-decoration:none">← Back to User Login</a>
            </div>
        </div>
        <div style="text-align:center;margin-top:16px">
            <button class="btn btn-ghost btn-sm" onclick="toggleTheme()" id="themeBtn">☀️ Light</button>
        </div>
    </div>
</div>

<script src="../js/main.js"></script>
</body>
</html>

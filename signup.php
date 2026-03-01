<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up – LIKEUP Mining</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
session_start();
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

require_once 'includes/db.php';

$err = $ok = '';
$vals = ['surname'=>'','firstname'=>'','phone'=>'','email'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vals['surname']   = trim($_POST['surname']   ?? '');
    $vals['firstname'] = trim($_POST['firstname'] ?? '');
    $vals['phone']     = trim($_POST['phone']     ?? '');
    $vals['email']     = trim($_POST['email']     ?? '');
    $pwd               = $_POST['password']       ?? '';
    $captcha           = $_POST['captcha']        ?? '0';

    if (!$vals['surname'] || !$vals['firstname'] || !$vals['phone'] || !$vals['email'] || !$pwd) {
        $err = 'All fields are required.';
    } elseif (!preg_match('/^\d{7,15}$/', $vals['phone'])) {
        $err = 'Phone number must contain digits only (7–15 digits).';
    } elseif (!filter_var($vals['email'], FILTER_VALIDATE_EMAIL)) {
        $err = 'Please enter a valid email address.';
    } elseif (strlen($pwd) < 8 || !preg_match('/[A-Z]/', $pwd) || !preg_match('/[a-z]/', $pwd) || !preg_match('/[0-9]/', $pwd)) {
        $err = 'Password must be ≥8 characters and include uppercase, lowercase, and a number.';
    } elseif ($captcha !== '1') {
        $err = 'Please verify you are not a robot.';
    } elseif (getUserByEmail($vals['email'])) {
        $err = 'This email is already registered. Please log in.';
    } else {
        $newId = createUser($vals['surname'], $vals['firstname'], $vals['phone'], $vals['email'], $pwd);
        if ($newId) {
            $ok = 'Account created successfully! Redirecting to login…';
            $vals = ['surname'=>'','firstname'=>'','phone'=>'','email'=>''];
        } else {
            $err = 'Registration failed. Please try again.';
        }
    }
}
?>

<div class="auth-page">
    <div class="auth-wrap">
        <div class="auth-left">
            <div class="auth-logo-big sidebar-logo" style="padding:0;border:none;margin-bottom:10px">
                <div class="logo-gem">⛏</div>
                <span class="logo-wordmark">LIKEUP</span>
            </div>
            <p class="auth-tagline">Nigeria's premier crypto mining investment platform. Earn daily returns by deploying our industrial-grade mining machines.</p>
            <div class="auth-features">
                <div class="auth-feature-item"><span>🔧</span> 3 machine tiers to suit every budget</div>
                <div class="auth-feature-item"><span>💰</span> Daily earnings claimed instantly</div>
                <div class="auth-feature-item"><span>🔐</span> Secure, encrypted accounts</div>
                <div class="auth-feature-item"><span>📱</span> Withdraw anytime to any bank</div>
            </div>
        </div>

        <div class="auth-right">
            <h2 class="auth-title">Create Account</h2>

            <?php if ($ok): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($ok) ?></div>
            <script>setTimeout(()=>location.href='login.php', 2200);</script>
            <?php else: ?>
            <?php if ($err): ?>
            <div class="alert alert-error">⚠ <?= htmlspecialchars($err) ?></div>
            <?php endif; ?>

            <form method="POST" id="signupForm" novalidate>
                <div class="form-group">
                    <label class="form-label">Surname</label>
                    <input type="text" name="surname" class="form-control" placeholder="Your surname" value="<?= htmlspecialchars($vals['surname']) ?>" required autocomplete="family-name">
                </div>
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input type="text" name="firstname" class="form-control" placeholder="Your first name" value="<?= htmlspecialchars($vals['firstname']) ?>" required autocomplete="given-name">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" placeholder="Numbers only e.g. 08012345678"
                           value="<?= htmlspecialchars($vals['phone']) ?>"
                           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                           maxlength="15" required autocomplete="tel">
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($vals['email']) ?>" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="signupPwd" class="form-control"
                               placeholder="Min 8 chars, A-Z, a-z, 0-9"
                               oninput="renderPwdStrength(this.value,'pwdBar','pwdText')"
                               required autocomplete="new-password">
                        <span class="input-eye" onclick="togglePwd('signupPwd',this)">👁</span>
                    </div>
                    <div class="pwd-strength-bar mt-4"><div class="pwd-strength-fill" id="pwdBar" style="width:0"></div></div>
                    <div class="pwd-strength-text" id="pwdText"></div>
                </div>

                <div class="form-group">
                    <label class="form-label">Robot Check</label>
                    <div class="captcha-box" id="captchaBox">
                        <div class="captcha-check" id="captchaCheck"></div>
                        <span class="captcha-text">I'm not a robot</span>
                        <span class="captcha-logo">🤖</span>
                    </div>
                    <input type="hidden" name="captcha" id="captchaInput" value="0">
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">🚀 Create Account</button>
            </form>
            <?php endif; ?>

            <div class="auth-footer">Already have an account? <a href="login.php">Sign in</a></div>
            <div style="text-align:center;margin-top:14px">
                <button class="btn btn-ghost btn-sm" onclick="toggleTheme()" id="themeBtn">☀️ Light</button>
            </div>
        </div>
    </div>
</div>

<script src="js/main.js"></script>
<script>initCaptcha('captchaBox','captchaCheck','captchaInput');</script>
</body>
</html>

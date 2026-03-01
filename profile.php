<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile – LIKEUP</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();
$user = getCurrentUser();
$uid  = (int)$user['id'];
$err = $ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update') {
        $surname   = trim($_POST['surname']   ?? '');
        $firstname = trim($_POST['firstname'] ?? '');
        $phone     = trim($_POST['phone']     ?? '');
        if (!$surname || !$firstname || !$phone) {
            $err = 'All fields are required.';
        } elseif (!preg_match('/^\d{7,15}$/', $phone)) {
            $err = 'Phone must be digits only (7–15 digits).';
        } else {
            updateUser($uid, ['surname'=>$surname,'firstname'=>$firstname,'phone'=>$phone]);
            $ok   = 'Profile updated successfully!';
            $user = getCurrentUser();
        }
    } elseif ($action === 'password') {
        $old = $_POST['old_password']     ?? '';
        $new = $_POST['new_password']     ?? '';
        $con = $_POST['confirm_password'] ?? '';
        if (!password_verify($old, $user['password'])) {
            $err = 'Current password is incorrect.';
        } elseif (strlen($new)<8 || !preg_match('/[A-Z]/',$new) || !preg_match('/[a-z]/',$new) || !preg_match('/[0-9]/',$new)) {
            $err = 'New password must be ≥8 chars with uppercase, lowercase, and number.';
        } elseif ($new !== $con) {
            $err = 'Passwords do not match.';
        } else {
            updateUser($uid, ['password' => password_hash($new, PASSWORD_DEFAULT)]);
            $ok = 'Password changed successfully!';
        }
    }
}

$initials    = strtoupper(substr($user['firstname'],0,1).substr($user['surname'],0,1));
$machines    = getMachinesByUser($uid);
$machinesCt  = count(array_filter($machines, fn($m) => $m['days_remaining'] > 0));
$totalClaim  = sumTransactions($uid, 'claim');
?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<main class="main-content">
    <!-- Banner -->
    <div style="background:linear-gradient(135deg,rgba(0,50,160,0.9),rgba(0,20,80,0.95));border:1px solid rgba(0,168,255,0.25);border-radius:18px;padding:28px;margin-bottom:24px;display:flex;align-items:center;gap:24px;flex-wrap:wrap">
        <div style="width:76px;height:76px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;font-family:'Orbitron',monospace;font-size:26px;font-weight:700;color:#fff;box-shadow:0 0 24px var(--accent-glow);flex-shrink:0">
            <?= $initials ?>
        </div>
        <div style="color:#fff">
            <div style="font-family:'Orbitron',monospace;font-size:20px;font-weight:700"><?= htmlspecialchars($user['firstname'].' '.$user['surname']) ?></div>
            <div style="opacity:0.65;font-size:14px;margin-top:3px"><?= htmlspecialchars($user['email']) ?></div>
            <div style="opacity:0.5;font-size:12px;margin-top:3px">Member since <?= date('F Y', strtotime($user['created_at'])) ?></div>
        </div>
        <div style="margin-left:auto;display:flex;gap:24px;flex-wrap:wrap">
            <?php foreach ([['₦'.number_format($user['balance'],2),'Balance'],[$machinesCt,'Active Machines'],['₦'.number_format($totalClaim,0),'Total Claimed']] as [$v,$l]): ?>
            <div style="text-align:center;color:#fff">
                <div style="font-family:'Orbitron',monospace;font-size:20px;font-weight:700"><?= $v ?></div>
                <div style="font-size:11px;opacity:0.55;margin-top:3px"><?= $l ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($ok): ?><div class="alert alert-success">✅ <?= htmlspecialchars($ok) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($err) ?></div><?php endif; ?>

    <div class="grid-2" style="align-items:start;gap:24px">
        <div class="card">
            <div style="font-family:'Orbitron',monospace;font-size:14px;font-weight:700;margin-bottom:20px">👤 Edit Profile</div>
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <div class="form-group">
                    <label class="form-label">Surname</label>
                    <input type="text" name="surname" class="form-control" value="<?= htmlspecialchars($user['surname']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input type="text" name="firstname" class="form-control" value="<?= htmlspecialchars($user['firstname']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:0.4;cursor:not-allowed">
                    <div style="font-size:11px;color:var(--text-3);margin-top:5px">Email cannot be changed</div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">💾 Save Changes</button>
            </form>
        </div>
        <div>
            <div class="card" style="margin-bottom:20px">
                <div style="font-family:'Orbitron',monospace;font-size:14px;font-weight:700;margin-bottom:20px">🔒 Change Password</div>
                <form method="POST">
                    <input type="hidden" name="action" value="password">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <div class="input-group">
                            <input type="password" name="old_password" id="oldpwd" class="form-control" required>
                            <span class="input-eye" onclick="togglePwd('oldpwd',this)">👁</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <div class="input-group">
                            <input type="password" name="new_password" id="newpwd" class="form-control"
                                   oninput="renderPwdStrength(this.value,'npBar','npText')" required>
                            <span class="input-eye" onclick="togglePwd('newpwd',this)">👁</span>
                        </div>
                        <div class="pwd-strength-bar mt-4"><div class="pwd-strength-fill" id="npBar" style="width:0"></div></div>
                        <div class="pwd-strength-text" id="npText"></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" name="confirm_password" id="conpwd" class="form-control" required>
                            <span class="input-eye" onclick="togglePwd('conpwd',this)">👁</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline btn-block">🔑 Update Password</button>
                </form>
            </div>
            <div class="card" style="text-align:center">
                <div style="font-size:13px;color:var(--text-3);margin-bottom:14px">Danger Zone</div>
                <a href="logout.php" class="btn btn-danger btn-block">🚪 Sign Out of Account</a>
            </div>
        </div>
    </div>
</main>
<script src="js/main.js"></script>
</body>
</html>

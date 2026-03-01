<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Machines – LIKEUP</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();
$user  = getCurrentUser();
$uid   = (int)$user['id'];
$today = today();

$machines = getMachinesByUser($uid);
$dailyMap = ['starter'=>500,'business'=>1000,'enterprise'=>2000];
$icons    = ['starter'=>'🔧','business'=>'⚙️','enterprise'=>'🏭'];
$colors   = ['starter'=>'var(--accent)','business'=>'var(--accent3)','enterprise'=>'#b044ff'];
?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<main class="main-content">
    <div class="sec-hdr">
        <div>
            <div class="sec-title">My Mining Machines</div>
            <div class="sec-sub">Claim your daily earnings. Machines expire after 30 days.</div>
        </div>
        <a href="index.php" class="btn btn-primary btn-sm">⛏ Buy New Machine</a>
    </div>

    <?php if (empty($machines)): ?>
    <div class="card">
        <div class="empty-state">
            <div class="empty-icon">⚙️</div>
            <h4>No Machines Yet</h4>
            <p>Purchase a mining machine from the Dashboard to start earning daily income.</p>
            <a href="index.php" class="btn btn-primary mt-4">🛒 Browse Machines</a>
        </div>
    </div>
    <?php else: ?>
    <div class="grid-2">
    <?php foreach ($machines as $m):
        $canClaim  = ($m['days_remaining'] > 0) && ($m['last_claim'] !== $today);
        $expired   = $m['days_remaining'] <= 0;
        $daysUsed  = 30 - $m['days_remaining'];
        $pct       = min(100, round(($daysUsed / 30) * 100));
        $earn      = $dailyMap[$m['machine_type']];
        $totalEarned = $daysUsed * $earn;
        $color     = $colors[$m['machine_type']];
    ?>
    <div class="card" style="border-top:3px solid <?= $color ?>">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:18px">
            <div style="display:flex;align-items:center;gap:14px">
                <span style="font-size:44px;line-height:1"><?= $icons[$m['machine_type']] ?></span>
                <div>
                    <div style="font-family:'Orbitron',monospace;font-size:15px;font-weight:700;text-transform:capitalize"><?= $m['machine_type'] ?> Machine</div>
                    <div class="text-muted" style="font-size:12px">Bought <?= date('M d, Y', strtotime($m['purchased_at'])) ?></div>
                    <?php if ($expired): ?><span class="badge badge-danger" style="margin-top:4px">EXPIRED</span><?php endif; ?>
                </div>
            </div>
            <button class="claim-btn" onclick="claimEarnings(<?= $m['id'] ?>, this)"
                    <?= ($canClaim && !$expired) ? '' : 'disabled' ?>>
                <?php if ($expired): ?>❌ Expired
                <?php elseif (!$canClaim): ?>⏳ Claimed Today
                <?php else: ?>✅ Claim ₦<?= number_format($earn) ?>
                <?php endif; ?>
            </button>
        </div>
        <div class="grid-2" style="gap:10px;margin-bottom:16px">
            <div style="background:var(--bg-card2);border-radius:10px;padding:12px;text-align:center">
                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">Daily Earning</div>
                <div style="font-family:'Orbitron',monospace;font-size:18px;font-weight:700;color:var(--success)">₦<?= number_format($earn) ?></div>
            </div>
            <div style="background:var(--bg-card2);border-radius:10px;padding:12px;text-align:center">
                <div style="font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">Days Left</div>
                <div style="font-family:'Orbitron',monospace;font-size:18px;font-weight:700;color:var(--accent2)"><?= $m['days_remaining'] ?></div>
            </div>
        </div>
        <div>
            <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-3);margin-bottom:6px">
                <span>Progress: <?= $daysUsed ?>/30 days</span>
                <span>₦<?= number_format($totalEarned) ?> earned</span>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:<?= $pct ?>%;background:linear-gradient(90deg,<?= $color ?>,<?= $color ?>88)"></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>

<div id="globalToast" class="toast"></div>
<script src="js/main.js"></script>
<script>
async function claimEarnings(id, btn) {
    btn.disabled = true;
    btn.textContent = '⌛ Processing…';
    const data = await postJSON('api/claim.php', {machine_id: id});
    showToast(data.message, data.success ? 'success' : 'error');
    if (data.success) { btn.textContent = '⏳ Claimed Today'; setTimeout(() => location.reload(), 1800); }
    else { btn.textContent = '✅ Claim'; btn.disabled = false; }
}
</script>
</body>
</html>

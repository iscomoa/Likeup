<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard – LIKEUP Mining</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();
$user = getCurrentUser();
if (!$user) { session_destroy(); header('Location: login.php'); exit; }

$uid   = (int)$user['id'];
$today = today();

$machines   = getMachinesByUser($uid);
$recentTx   = getTransactionsByUser($uid, null, 6);
$totalDep   = sumTransactions($uid, 'deposit', 'completed');
$totalClaim = sumTransactions($uid, 'claim');
$totalWith  = sumTransactions($uid, 'withdrawal', 'completed');
$activeMach = count(array_filter($machines, fn($m) => $m['days_remaining'] > 0));

$dailyMap = ['starter'=>500,'business'=>1000,'enterprise'=>2000];
$icons    = ['starter'=>'🔧','business'=>'⚙️','enterprise'=>'🏭'];
$balFmt   = '₦'.number_format($user['balance'], 2);
$greeting = (date('H')<12) ? 'Morning' : ((date('H')<17) ? 'Afternoon' : 'Evening');
?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<main class="main-content">

    <div class="sec-hdr fade-up">
        <div>
            <div class="sec-title">Good <?= $greeting ?>, <?= htmlspecialchars($user['firstname']) ?>! ⛏</div>
            <div class="sec-sub">Here's your mining portfolio overview</div>
        </div>
    </div>

    <!-- Balance Hero -->
    <div class="balance-hero fade-up delay-1" style="margin-bottom:24px">
        <div class="balance-label">Available Balance</div>
        <div class="balance-row">
            <div class="balance-amount" id="balDisplay"><?= $balFmt ?></div>
            <button class="balance-eye-btn" id="balToggle">👁 Hide</button>
        </div>
        <div class="balance-actions">
            <a href="deposit.php"  class="btn btn-gold btn-sm">💰 Deposit</a>
            <a href="withdraw.php" class="btn btn-sm" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.2)">💸 Withdraw</a>
            <a href="machines.php" class="btn btn-sm" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.2)">⚙️ Machines</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid-4 page-section fade-up delay-2">
        <div class="stat-card">
            <div class="stat-icon-wrap si-blue">💰</div>
            <div><div class="stat-val">₦<?= number_format($totalDep,0) ?></div><div class="stat-lbl">Total Deposited</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap si-gold">⛏</div>
            <div><div class="stat-val">₦<?= number_format($totalClaim,0) ?></div><div class="stat-lbl">Total Claimed</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap si-green">📤</div>
            <div><div class="stat-val">₦<?= number_format($totalWith,0) ?></div><div class="stat-lbl">Total Withdrawn</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap si-red">⚙️</div>
            <div><div class="stat-val"><?= $activeMach ?></div><div class="stat-lbl">Active Machines</div></div>
        </div>
    </div>

    <!-- Machine Shop -->
    <div class="page-section fade-up delay-3">
        <div class="sec-hdr">
            <div>
                <div class="sec-title">⛏ Mining Machines</div>
                <div class="sec-sub">Purchase a machine and claim daily earnings for 30 days</div>
            </div>
        </div>
        <div class="grid-3">
            <div class="machine-card mc-starter">
                <span class="machine-emoji">🔧</span>
                <div class="machine-name">Starter Machine</div>
                <div class="machine-price">₦5,000</div>
                <div class="machine-returns">
                    Daily Earnings: <strong>₦500 / day</strong><br>
                    Duration: <strong>30 Days</strong><br>
                    Total Return: <strong>₦15,000</strong>
                </div>
                <button class="btn btn-primary btn-block" onclick="openBuyModal('starter',5000)">⛏ Purchase Now</button>
            </div>
            <div class="machine-card mc-business">
                <span class="machine-emoji">⚙️</span>
                <div class="machine-name">Business Machine</div>
                <div class="machine-price">₦10,000</div>
                <div class="machine-returns">
                    Daily Earnings: <strong>₦1,000 / day</strong><br>
                    Duration: <strong>30 Days</strong><br>
                    Total Return: <strong>₦30,000</strong>
                </div>
                <button class="btn btn-gold btn-block" onclick="openBuyModal('business',10000)">⛏ Purchase Now</button>
            </div>
            <div class="machine-card mc-enterprise">
                <span class="machine-emoji">🏭</span>
                <div class="machine-name">Enterprise Machine</div>
                <div class="machine-price">₦15,000</div>
                <div class="machine-returns">
                    Daily Earnings: <strong>₦2,000 / day</strong><br>
                    Duration: <strong>30 Days</strong><br>
                    Total Return: <strong>₦60,000</strong>
                </div>
                <button class="btn btn-block" style="background:linear-gradient(135deg,#b044ff,#ff3377);color:#fff" onclick="openBuyModal('enterprise',15000)">⛏ Purchase Now</button>
            </div>
        </div>
    </div>

    <!-- Active Machines with Claim -->
    <?php if (!empty($machines)): ?>
    <div class="page-section fade-up delay-4">
        <div class="sec-hdr">
            <div class="sec-title">Your Active Machines</div>
            <a href="machines.php" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="grid-2">
        <?php foreach (array_slice($machines, 0, 4) as $m):
            $canClaim = ($m['days_remaining'] > 0) && ($m['last_claim'] !== $today);
            $expired  = $m['days_remaining'] <= 0;
            $daysUsed = 30 - $m['days_remaining'];
            $pct      = min(100, ($daysUsed / 30) * 100);
            $earn     = $dailyMap[$m['machine_type']];
        ?>
        <div class="card" style="display:flex;flex-direction:column;gap:12px">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
                <div style="display:flex;align-items:center;gap:12px">
                    <span style="font-size:36px"><?= $icons[$m['machine_type']] ?></span>
                    <div>
                        <div style="font-weight:700;text-transform:capitalize;font-size:15px"><?= $m['machine_type'] ?> Machine</div>
                        <div class="text-muted" style="font-size:12px"><?= $m['days_remaining'] ?> days remaining</div>
                    </div>
                </div>
                <button class="claim-btn" onclick="claimEarnings(<?= $m['id'] ?>,this)"
                        <?= ($canClaim && !$expired) ? '' : 'disabled' ?>>
                    <?php if ($expired): ?>❌ Expired
                    <?php elseif (!$canClaim): ?>⏳ Claimed Today
                    <?php else: ?>✅ Claim ₦<?= number_format($earn) ?>
                    <?php endif; ?>
                </button>
            </div>
            <div>
                <div class="progress"><div class="progress-fill" style="width:<?= $pct ?>%"></div></div>
                <div style="font-size:11px;color:var(--text-3);margin-top:4px"><?= $daysUsed ?>/30 days completed</div>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Transactions -->
    <div class="page-section">
        <div class="sec-hdr">
            <div class="sec-title">Recent Transactions</div>
            <a href="history.php" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="card" style="padding:0;overflow:hidden">
            <div class="table-wrap" style="border:none;border-radius:14px">
            <?php if (empty($recentTx)): ?>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h4>No Transactions Yet</h4>
                <p>Deposit funds or purchase a machine to get started.</p>
            </div>
            <?php else: ?>
            <table>
                <thead><tr><th>Type</th><th>Amount</th><th>Description</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($recentTx as $tx):
                    $isCredit = in_array($tx['type'], ['deposit','claim']); ?>
                <tr>
                    <td><span class="badge badge-info"><?= strtoupper($tx['type']) ?></span></td>
                    <td class="fw-bold <?= $isCredit?'text-success':'text-danger' ?>">
                        <?= $isCredit?'+':'−' ?>₦<?= number_format($tx['amount'],2) ?>
                    </td>
                    <td class="text-muted"><?= htmlspecialchars($tx['description']) ?></td>
                    <td><span class="badge badge-<?= $tx['status']==='completed'?'success':($tx['status']==='pending'?'warning':'danger') ?>"><?= $tx['status'] ?></span></td>
                    <td class="text-muted" style="font-size:12px"><?= date('M d, Y', strtotime($tx['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
            </div>
        </div>
    </div>

</main>

<!-- Buy Modal -->
<div class="overlay" id="buyOverlay">
    <div class="modal">
        <div class="modal-title" id="buyModalTitle">🛒 Confirm Purchase</div>
        <div id="buyModalBody" style="color:var(--text-2);font-size:14px;line-height:1.8;margin-bottom:16px"></div>
        <div class="alert alert-info">Your Balance: <strong><?= $balFmt ?></strong></div>
        <input type="hidden" id="buyType">
        <input type="hidden" id="buyPrice">
        <div style="display:flex;gap:10px;margin-top:18px">
            <button class="btn btn-primary" style="flex:1" onclick="confirmBuy()">✅ Confirm</button>
            <button class="btn btn-ghost"   style="flex:1" onclick="closeBuyModal()">✖ Cancel</button>
        </div>
    </div>
</div>

<div id="globalToast" class="toast"></div>
<script src="js/main.js"></script>
<script>
initBalanceToggle('balDisplay','balToggle','<?= addslashes($balFmt) ?>');

function openBuyModal(type, price) {
    const names   = {starter:'Starter Machine',business:'Business Machine',enterprise:'Enterprise Machine'};
    const returns = {starter:'₦500/day for 30 days',business:'₦1,000/day for 30 days',enterprise:'₦2,000/day for 30 days'};
    document.getElementById('buyType').value  = type;
    document.getElementById('buyPrice').value = price;
    document.getElementById('buyModalTitle').textContent = '🛒 Purchase ' + names[type];
    document.getElementById('buyModalBody').innerHTML =
        `You are purchasing the <strong>${names[type]}</strong> for <strong>₦${price.toLocaleString()}</strong>.<br>Earn <strong>${returns[type]}</strong> — claim every day!`;
    document.getElementById('buyOverlay').classList.add('open');
}
function closeBuyModal() { document.getElementById('buyOverlay').classList.remove('open'); }

async function confirmBuy() {
    const type  = document.getElementById('buyType').value;
    const price = document.getElementById('buyPrice').value;
    closeBuyModal();
    const data = await postJSON('api/buy_machine.php', {type, price});
    showToast(data.message, data.success ? 'success' : 'error');
    if (data.success) setTimeout(() => location.reload(), 1800);
}

async function claimEarnings(machineId, btn) {
    btn.disabled = true;
    btn.textContent = '⌛ Processing…';
    const data = await postJSON('api/claim.php', {machine_id: machineId});
    showToast(data.message, data.success ? 'success' : 'error');
    if (data.success) {
        btn.textContent = '⏳ Claimed Today';
        setTimeout(() => location.reload(), 1800);
    } else {
        btn.textContent = '✅ Claim';
        btn.disabled = false;
    }
}
</script>
</body>
</html>

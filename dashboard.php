<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard – LIKEUP</title>
<link rel="stylesheet" href="../css/style.css">
<style>
.admin-wrap { max-width:1300px; margin:0 auto; padding:28px; position:relative; z-index:1; }
.admin-topbar {
    background:var(--bg-surface);
    border-bottom:1px solid var(--border);
    padding:14px 28px;
    display:flex; align-items:center; justify-content:space-between;
    position:sticky; top:0; z-index:500;
    box-shadow:var(--shadow);
}
.panel { display:none; }
.panel.active { display:block; }
</style>
</head>
<body>
<?php
require_once 'auth.php';
require_once '../includes/db.php';
requireAdmin();

$msg = $err = '';

// ── Handle POST actions ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // APPROVE DEPOSIT
    if ($action === 'approve_deposit') {
        $did = (int)$_POST['deposit_id'];
        $dep = getDepositById($did);
        if ($dep && $dep['status'] === 'pending') {
            updateDeposit($did, ['status' => 'approved']);
            adjustBalance($dep['user_id'], $dep['amount']);
            // Update matching pending transaction to completed
            $txns = readJSON(TRANSACTIONS_FILE);
            foreach ($txns as &$t) {
                if ((int)$t['user_id'] === (int)$dep['user_id'] && $t['type']==='deposit' && $t['status']==='pending' && (float)$t['amount']==(float)$dep['amount']) {
                    $t['status'] = 'completed'; break;
                }
            }
            writeJSON(TRANSACTIONS_FILE, $txns);
            $msg = "Deposit #$did approved and balance credited.";
        }
    }

    // REJECT DEPOSIT
    if ($action === 'reject_deposit') {
        $did = (int)$_POST['deposit_id'];
        $dep = getDepositById($did);
        if ($dep && $dep['status'] === 'pending') {
            updateDeposit($did, ['status' => 'rejected']);
            $txns = readJSON(TRANSACTIONS_FILE);
            foreach ($txns as &$t) {
                if ((int)$t['user_id']===(int)$dep['user_id'] && $t['type']==='deposit' && $t['status']==='pending' && (float)$t['amount']==(float)$dep['amount']) {
                    $t['status'] = 'failed'; break;
                }
            }
            writeJSON(TRANSACTIONS_FILE, $txns);
            $msg = "Deposit #$did rejected.";
        }
    }

    // APPROVE WITHDRAWAL
    if ($action === 'approve_withdrawal') {
        $wid = (int)$_POST['withdrawal_id'];
        $w   = getWithdrawalById($wid);
        if ($w && $w['status'] === 'pending') {
            updateWithdrawal($wid, ['status' => 'approved']);
            $txns = readJSON(TRANSACTIONS_FILE);
            foreach ($txns as &$t) {
                if ((int)$t['user_id']===(int)$w['user_id'] && $t['type']==='withdrawal' && $t['status']==='pending' && (float)$t['amount']==(float)$w['amount']) {
                    $t['status'] = 'completed'; break;
                }
            }
            writeJSON(TRANSACTIONS_FILE, $txns);
            $msg = "Withdrawal #$wid approved.";
        }
    }

    // REJECT WITHDRAWAL (refund balance)
    if ($action === 'reject_withdrawal') {
        $wid = (int)$_POST['withdrawal_id'];
        $w   = getWithdrawalById($wid);
        if ($w && $w['status'] === 'pending') {
            updateWithdrawal($wid, ['status' => 'rejected']);
            adjustBalance($w['user_id'], $w['amount']); // refund
            $txns = readJSON(TRANSACTIONS_FILE);
            foreach ($txns as &$t) {
                if ((int)$t['user_id']===(int)$w['user_id'] && $t['type']==='withdrawal' && $t['status']==='pending' && (float)$t['amount']==(float)$w['amount']) {
                    $t['status'] = 'failed'; break;
                }
            }
            writeJSON(TRANSACTIONS_FILE, $txns);
            $msg = "Withdrawal #$wid rejected. Balance refunded.";
        }
    }

    // SUSPEND USER
    if ($action === 'suspend_user') {
        $uid = (int)$_POST['user_id'];
        updateUser($uid, ['status' => 'suspended']);
        $msg = "User #$uid suspended.";
    }

    // ACTIVATE USER
    if ($action === 'activate_user') {
        $uid = (int)$_POST['user_id'];
        updateUser($uid, ['status' => 'active']);
        $msg = "User #$uid activated.";
    }

    // ADJUST BALANCE
    if ($action === 'adjust_balance') {
        $uid  = (int)$_POST['user_id'];
        $amt  = (float)$_POST['adjust_amount'];
        $note = trim($_POST['note'] ?? 'Admin adjustment');
        if ($uid && $amt != 0) {
            adjustBalance($uid, $amt);
            $type   = $amt > 0 ? 'deposit' : 'withdrawal';
            $absamt = abs($amt);
            createTransaction($uid, $type, $absamt, $note, 'completed');
            $msg = "Balance adjusted by ₦".number_format($amt,2)." for User #$uid.";
        }
    }
}

// ── Load data ──
$users       = getAllUsers();
$deposits    = getAllDeposits();
$withdrawals = getAllWithdrawals();
$machines    = getAllMachines();

// Enrich machines with user names
$umap = [];
foreach ($users as $u) $umap[$u['id']] = $u;
foreach ($machines as &$m) {
    $u = $umap[$m['user_id']] ?? [];
    $m['firstname'] = $u['firstname'] ?? '';
    $m['surname']   = $u['surname']   ?? '';
}

$totalUsers  = count($users);
$totalBal    = array_sum(array_column($users, 'balance'));
$pendingDep  = countPendingDeposits();
$pendingWith = countPendingWithdrawals();

// Sort machines newest first
usort($machines, fn($a,$b) => strcmp($b['purchased_at'],$a['purchased_at']));
?>

<div class="admin-topbar">
    <div style="display:flex;align-items:center;gap:14px">
        <div class="logo-gem">⛏</div>
        <div>
            <span class="logo-wordmark" style="font-size:16px">LIKEUP</span>
            <span style="font-size:11px;color:var(--accent3);margin-left:10px;font-weight:700;letter-spacing:1px">ADMIN</span>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:12px">
        <button class="theme-toggle-btn" onclick="toggleTheme()" id="themeBtn">☀️ Light</button>
        <a href="logout.php" class="btn btn-danger btn-sm">🚪 Logout</a>
    </div>
</div>

<div class="admin-wrap">

    <?php if ($msg): ?><div class="alert alert-success" style="margin-bottom:20px">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error"   style="margin-bottom:20px">⚠ <?= htmlspecialchars($err) ?></div><?php endif; ?>

    <!-- Stats -->
    <div class="grid-4" style="margin-bottom:24px">
        <div class="stat-card">
            <div class="stat-icon-wrap si-blue">👥</div>
            <div><div class="stat-val"><?= $totalUsers ?></div><div class="stat-lbl">Total Users</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap si-gold">💰</div>
            <div><div class="stat-val font-mono" style="font-size:16px">₦<?= number_format($totalBal,0) ?></div><div class="stat-lbl">Total Balance</div></div>
        </div>
        <div class="stat-card" style="border-color:<?= $pendingDep>0?'rgba(255,160,0,0.4)':'var(--border)' ?>">
            <div class="stat-icon-wrap si-green">📥</div>
            <div><div class="stat-val"><?= $pendingDep ?></div><div class="stat-lbl">Pending Deposits</div></div>
        </div>
        <div class="stat-card" style="border-color:<?= $pendingWith>0?'rgba(255,23,68,0.4)':'var(--border)' ?>">
            <div class="stat-icon-wrap si-red">📤</div>
            <div><div class="stat-val"><?= $pendingWith ?></div><div class="stat-lbl">Pending Withdrawals</div></div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="admin-nav-tabs">
        <button class="admin-tab active" onclick="switchPanel('users',this)">👥 Users (<?= $totalUsers ?>)</button>
        <button class="admin-tab" onclick="switchPanel('deposits',this)">
            💰 Deposits <?= $pendingDep>0?"<span style='background:var(--warning);color:#000;padding:1px 7px;border-radius:10px;font-size:11px;margin-left:4px'>$pendingDep</span>":'' ?>
        </button>
        <button class="admin-tab" onclick="switchPanel('withdrawals',this)">
            💸 Withdrawals <?= $pendingWith>0?"<span style='background:var(--danger);color:#fff;padding:1px 7px;border-radius:10px;font-size:11px;margin-left:4px'>$pendingWith</span>":'' ?>
        </button>
        <button class="admin-tab" onclick="switchPanel('machines',this)">⚙️ Machines (<?= count($machines) ?>)</button>
    </div>

    <!-- ── USERS ── -->
    <div id="panel-users" class="panel active">
        <div class="card" style="padding:0;overflow:hidden">
            <div class="table-wrap" style="border:none">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Balance</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="text-muted font-code">#<?= $u['id'] ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($u['firstname'].' '.$u['surname']) ?></td>
                        <td class="text-muted" style="font-size:13px"><?= htmlspecialchars($u['email']) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($u['phone']) ?></td>
                        <td class="fw-bold text-success">₦<?= number_format($u['balance'],2) ?></td>
                        <td><span class="badge badge-<?= $u['status']==='active'?'success':'danger' ?>"><?= $u['status'] ?></span></td>
                        <td class="text-muted" style="font-size:12px"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <div style="display:flex;gap:5px;flex-wrap:wrap">
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="<?= $u['status']==='active'?'suspend_user':'activate_user' ?>">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn btn-sm <?= $u['status']==='active'?'btn-danger':'btn-success' ?>"
                                            onclick="return confirm('<?= $u['status']==='active'?'Suspend':'Activate' ?> this user?')">
                                        <?= $u['status']==='active'?'🚫 Suspend':'✅ Activate' ?>
                                    </button>
                                </form>
                                <button class="btn btn-sm btn-ghost" onclick="openAdjust(<?= $u['id'] ?>, '<?= htmlspecialchars($u['firstname']) ?>')">⚖ Adjust</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; if (empty($users)): ?>
                    <tr><td colspan="8"><div class="empty-state" style="padding:40px"><div class="empty-icon">👥</div><h4>No Users Yet</h4></div></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ── DEPOSITS ── -->
    <div id="panel-deposits" class="panel">
        <div class="card" style="padding:0;overflow:hidden">
            <div class="table-wrap" style="border:none">
                <table>
                    <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Method</th><th>Reference</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($deposits as $d): ?>
                    <tr>
                        <td class="font-code text-muted">#<?= $d['id'] ?></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($d['firstname'].' '.$d['surname']) ?></div>
                            <div style="font-size:11px;color:var(--text-3)"><?= htmlspecialchars($d['email']) ?></div>
                        </td>
                        <td class="fw-bold text-success">₦<?= number_format($d['amount'],2) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($d['payment_method']) ?></td>
                        <td class="font-code text-muted" style="font-size:12px"><?= htmlspecialchars($d['reference'] ?: '—') ?></td>
                        <td><span class="badge badge-<?= $d['status']==='approved'?'success':($d['status']==='pending'?'warning':'danger') ?>"><?= $d['status'] ?></span></td>
                        <td class="text-muted" style="font-size:12px"><?= date('M d, Y', strtotime($d['created_at'])) ?></td>
                        <td>
                        <?php if ($d['status'] === 'pending'): ?>
                            <div style="display:flex;gap:5px">
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="approve_deposit">
                                    <input type="hidden" name="deposit_id" value="<?= $d['id'] ?>">
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve this deposit?')">✅ Approve</button>
                                </form>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="reject_deposit">
                                    <input type="hidden" name="deposit_id" value="<?= $d['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Reject this deposit?')">❌ Reject</button>
                                </form>
                            </div>
                        <?php else: ?><span class="text-muted" style="font-size:12px">Processed</span><?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; if (empty($deposits)): ?>
                    <tr><td colspan="8"><div class="empty-state" style="padding:40px"><div class="empty-icon">💰</div><h4>No Deposits Yet</h4></div></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ── WITHDRAWALS ── -->
    <div id="panel-withdrawals" class="panel">
        <div class="card" style="padding:0;overflow:hidden">
            <div class="table-wrap" style="border:none">
                <table>
                    <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Bank</th><th>Account</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($withdrawals as $w): ?>
                    <tr>
                        <td class="font-code text-muted">#<?= $w['id'] ?></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($w['firstname'].' '.$w['surname']) ?></div>
                            <div style="font-size:11px;color:var(--text-3)"><?= htmlspecialchars($w['email']) ?></div>
                        </td>
                        <td class="fw-bold text-danger">₦<?= number_format($w['amount'],2) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($w['bank_name']) ?></td>
                        <td>
                            <div class="font-code"><?= htmlspecialchars($w['account_number']) ?></div>
                            <div style="font-size:11px;color:var(--text-3)"><?= htmlspecialchars($w['account_name']) ?></div>
                        </td>
                        <td><span class="badge badge-<?= $w['status']==='approved'?'success':($w['status']==='pending'?'warning':'danger') ?>"><?= $w['status'] ?></span></td>
                        <td class="text-muted" style="font-size:12px"><?= date('M d, Y', strtotime($w['created_at'])) ?></td>
                        <td>
                        <?php if ($w['status'] === 'pending'): ?>
                            <div style="display:flex;gap:5px">
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="approve_withdrawal">
                                    <input type="hidden" name="withdrawal_id" value="<?= $w['id'] ?>">
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Confirm payment sent?')">✅ Approve</button>
                                </form>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="reject_withdrawal">
                                    <input type="hidden" name="withdrawal_id" value="<?= $w['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Reject & refund?')">❌ Reject</button>
                                </form>
                            </div>
                        <?php else: ?><span class="text-muted" style="font-size:12px">Processed</span><?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; if (empty($withdrawals)): ?>
                    <tr><td colspan="8"><div class="empty-state" style="padding:40px"><div class="empty-icon">💸</div><h4>No Withdrawals Yet</h4></div></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ── MACHINES ── -->
    <div id="panel-machines" class="panel">
        <div class="card" style="padding:0;overflow:hidden">
            <div class="table-wrap" style="border:none">
                <table>
                    <thead><tr><th>ID</th><th>User</th><th>Machine</th><th>Price</th><th>Daily</th><th>Days Left</th><th>Last Claim</th><th>Purchased</th></tr></thead>
                    <tbody>
                    <?php foreach ($machines as $m): ?>
                    <tr>
                        <td class="font-code text-muted">#<?= $m['id'] ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($m['firstname'].' '.$m['surname']) ?></td>
                        <td><span class="badge badge-info" style="text-transform:capitalize"><?= $m['machine_type'] ?></span></td>
                        <td>₦<?= number_format($m['purchase_price'],0) ?></td>
                        <td class="text-success fw-bold">₦<?= number_format($m['daily_earnings'],0) ?></td>
                        <td class="<?= $m['days_remaining']<=0?'text-danger':($m['days_remaining']<=5?'':'text-success') ?>">
                            <?= $m['days_remaining'] ?> days
                        </td>
                        <td class="text-muted" style="font-size:12px"><?= $m['last_claim'] ?? '—' ?></td>
                        <td class="text-muted" style="font-size:12px"><?= date('M d, Y', strtotime($m['purchased_at'])) ?></td>
                    </tr>
                    <?php endforeach; if (empty($machines)): ?>
                    <tr><td colspan="8"><div class="empty-state" style="padding:40px"><div class="empty-icon">⚙️</div><h4>No Machines Yet</h4></div></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Adjust Balance Modal -->
<div class="overlay" id="adjustOverlay">
    <div class="modal">
        <div class="modal-title">⚖ Adjust Balance</div>
        <div id="adjustUserLabel" style="color:var(--text-2);margin-bottom:16px;font-size:14px"></div>
        <form method="POST">
            <input type="hidden" name="action" value="adjust_balance">
            <input type="hidden" name="user_id" id="adjustUserId">
            <div class="form-group">
                <label class="form-label">Amount (₦) — negative to deduct</label>
                <input type="number" name="adjust_amount" class="form-control" placeholder="e.g. 5000 or -2000" required step="1">
            </div>
            <div class="form-group">
                <label class="form-label">Note / Reason</label>
                <input type="text" name="note" class="form-control" value="Admin manual adjustment">
            </div>
            <div style="display:flex;gap:10px;margin-top:18px">
                <button type="submit" class="btn btn-primary" style="flex:1">✅ Apply</button>
                <button type="button" class="btn btn-ghost" style="flex:1" onclick="document.getElementById('adjustOverlay').classList.remove('open')">✖ Cancel</button>
            </div>
        </form>
    </div>
</div>

<div id="globalToast" class="toast"></div>
<script src="../js/main.js"></script>
<script>
function switchPanel(name, btn) {
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.admin-tab').forEach(b => b.classList.remove('active'));
    document.getElementById('panel-' + name).classList.add('active');
    btn.classList.add('active');
}
function openAdjust(uid, name) {
    document.getElementById('adjustUserId').value = uid;
    document.getElementById('adjustUserLabel').textContent = 'Adjusting balance for: ' + name + ' (ID #' + uid + ')';
    document.getElementById('adjustOverlay').classList.add('open');
}
</script>
</body>
</html>

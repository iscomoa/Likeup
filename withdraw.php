<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Withdrawal – LIKEUP</title>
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
    $amount  = (float)($_POST['amount']         ?? 0);
    $bank    = trim($_POST['bank']              ?? '');
    $accno   = trim($_POST['account_number']    ?? '');
    $accname = trim($_POST['account_name']      ?? '');

    if ($amount < 500) {
        $err = 'Minimum withdrawal is ₦500.';
    } elseif ($amount > (float)$user['balance']) {
        $err = 'Insufficient balance.';
    } elseif (!$bank || !$accno || !$accname) {
        $err = 'All bank details are required.';
    } elseif (!preg_match('/^\d{10}$/', $accno)) {
        $err = 'Account number must be exactly 10 digits.';
    } else {
        // Hold balance
        adjustBalance($uid, -$amount);
        createWithdrawal($uid, $amount, $bank, $accno, $accname);
        createTransaction($uid, 'withdrawal', $amount, "Withdrawal – $bank", 'pending');
        $user = getCurrentUser(); // refresh
        $ok   = 'Withdrawal request submitted! Will be processed within 24–48 hours.';
    }
}

$withdrawals = getWithdrawalsByUser($uid);
$user = getCurrentUser();
?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<main class="main-content">
    <div class="grid-2" style="align-items:start;gap:24px">
        <div>
            <div class="card" style="margin-bottom:20px;background:linear-gradient(135deg,rgba(0,120,60,0.2),rgba(0,60,20,0.3));border-color:rgba(0,230,118,0.2)">
                <div class="card-title">Available Balance</div>
                <div style="font-family:'Orbitron',monospace;font-size:28px;font-weight:700;color:var(--success)">
                    ₦<?= number_format($user['balance'],2) ?>
                </div>
            </div>
            <div class="card">
                <div style="font-family:'Orbitron',monospace;font-size:15px;font-weight:700;margin-bottom:20px">💸 Request Withdrawal</div>
                <?php if ($ok): ?><div class="alert alert-success">✅ <?= htmlspecialchars($ok) ?></div><?php endif; ?>
                <?php if ($err): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($err) ?></div><?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Amount (₦)</label>
                        <input type="number" name="amount" class="form-control" placeholder="Min ₦500" min="500" max="<?= $user['balance'] ?>" step="50" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bank Name</label>
                        <select name="bank" class="form-control" required>
                            <option value="">— Select Bank —</option>
                            <?php foreach (['Access Bank','First Bank','Guaranty Trust Bank','Zenith Bank','United Bank for Africa','Fidelity Bank','Kuda Bank','OPay','PalmPay','Moniepoint','Sterling Bank','Wema Bank','Union Bank','Stanbic IBTC','Other'] as $b): ?>
                            <option><?= $b ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Number</label>
                        <input type="text" name="account_number" class="form-control" placeholder="10-digit account number"
                               maxlength="10" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Name</label>
                        <input type="text" name="account_name" class="form-control" placeholder="Account holder full name" required>
                    </div>
                    <button type="submit" class="btn btn-danger btn-block btn-lg">💸 Submit Withdrawal</button>
                </form>
            </div>
        </div>
        <div>
            <div class="card" style="margin-bottom:20px;border-color:rgba(255,160,0,0.25)">
                <div style="font-weight:700;margin-bottom:12px;color:var(--warning)">⚠ Withdrawal Policy</div>
                <ul style="list-style:none;font-size:13px;line-height:2.4;color:var(--text-2)">
                    <li>✅ Minimum: <strong>₦500</strong></li>
                    <li>✅ Processing: <strong>24–48 hours</strong></li>
                    <li>✅ Business days: <strong>Mon–Fri</strong></li>
                    <li>✅ Double-check account details before submitting</li>
                    <li>⚠ Incorrect account details may cause irreversible loss</li>
                </ul>
            </div>
            <div class="card">
                <div style="font-family:'Orbitron',monospace;font-size:13px;font-weight:700;margin-bottom:16px">📜 Withdrawal History</div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Amount</th><th>Bank</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                        <?php if (empty($withdrawals)): ?>
                        <tr><td colspan="4"><div class="empty-state" style="padding:30px"><div class="empty-icon" style="font-size:36px">💸</div><p>No withdrawals yet</p></div></td></tr>
                        <?php else: foreach ($withdrawals as $w): ?>
                        <tr>
                            <td class="fw-bold text-danger">−₦<?= number_format($w['amount'],2) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($w['bank_name']) ?></td>
                            <td><span class="badge badge-<?= $w['status']==='approved'?'success':($w['status']==='pending'?'warning':'danger') ?>"><?= $w['status'] ?></span></td>
                            <td class="text-muted" style="font-size:12px"><?= date('M d, Y', strtotime($w['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="js/main.js"></script>
</body>
</html>

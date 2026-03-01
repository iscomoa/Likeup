<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deposit – LIKEUP</title>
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
    $amount = (float)($_POST['amount'] ?? 0);
    $method = trim($_POST['method']    ?? '');
    $ref    = trim($_POST['reference'] ?? '');

    if ($amount < 100) {
        $err = 'Minimum deposit amount is ₦100.';
    } elseif (!$method) {
        $err = 'Please select a payment method.';
    } else {
        createDeposit($uid, $amount, $method, $ref);
        createTransaction($uid, 'deposit', $amount, "Deposit via $method", 'pending');
        $ok = "Deposit request submitted! ₦".number_format($amount,2)." will be credited after verification (within 24 hrs).";
    }
}

$deposits = getDepositsByUser($uid);
$user = getCurrentUser(); // refresh
?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<main class="main-content">
    <div class="grid-2" style="align-items:start;gap:24px">
        <div>
            <div class="card" style="margin-bottom:20px;background:linear-gradient(135deg,rgba(0,80,200,0.3),rgba(0,40,120,0.3));border-color:rgba(0,168,255,0.3)">
                <div class="card-title">Available Balance</div>
                <div style="font-family:'Orbitron',monospace;font-size:28px;font-weight:700;color:var(--accent2)">
                    ₦<?= number_format($user['balance'],2) ?>
                </div>
            </div>
            <div class="card">
                <div style="font-family:'Orbitron',monospace;font-size:15px;font-weight:700;margin-bottom:20px">💰 Make a Deposit</div>
                <?php if ($ok): ?><div class="alert alert-success">✅ <?= htmlspecialchars($ok) ?></div><?php endif; ?>
                <?php if ($err): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($err) ?></div><?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Amount (₦)</label>
                        <input type="number" name="amount" class="form-control" placeholder="e.g. 5000" min="100" step="50" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Payment Method</label>
                        <select name="method" class="form-control" required>
                            <option value="">— Select —</option>
                            <option>Bank Transfer</option>
                            <option>USSD</option>
                            <option>Debit / Credit Card</option>
                            <option>Cryptocurrency (USDT)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Payment Reference <span style="color:var(--text-3)">(Optional)</span></label>
                        <input type="text" name="reference" class="form-control" placeholder="Bank transaction ID / hash">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg">💰 Submit Deposit Request</button>
                </form>
            </div>
        </div>
        <div>
            <div class="info-box" style="margin-bottom:20px">
                <div style="font-weight:700;margin-bottom:12px;color:var(--accent2)">🏦 Payment Details</div>
                <div style="font-size:14px;line-height:2.2;color:var(--text-2)">
                    <div><strong style="color:var(--text-1)">Bank Name:</strong> First Bank of Nigeria</div>
                    <div><strong style="color:var(--text-1)">Account Name:</strong> LIKEUP MINING LTD</div>
                    <div><strong style="color:var(--text-1)">Account Number:</strong>
                        <span style="font-family:'Share Tech Mono',monospace;color:var(--accent3);font-size:16px"> 0123456789</span>
                    </div>
                </div>
                <div class="alert alert-warning" style="margin-top:14px;margin-bottom:0;font-size:13px">
                    ⚠ After payment, enter your reference number above. Deposits are approved within 24 hours.
                </div>
            </div>
            <div class="card">
                <div style="font-family:'Orbitron',monospace;font-size:13px;font-weight:700;margin-bottom:16px">📜 Deposit History</div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                        <?php if (empty($deposits)): ?>
                        <tr><td colspan="4"><div class="empty-state" style="padding:30px"><div class="empty-icon" style="font-size:36px">💰</div><p>No deposits yet</p></div></td></tr>
                        <?php else: foreach ($deposits as $d): ?>
                        <tr>
                            <td class="fw-bold text-success">₦<?= number_format($d['amount'],2) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($d['payment_method']) ?></td>
                            <td><span class="badge badge-<?= $d['status']==='approved'?'success':($d['status']==='pending'?'warning':'danger') ?>"><?= $d['status'] ?></span></td>
                            <td class="text-muted" style="font-size:12px"><?= date('M d, Y', strtotime($d['created_at'])) ?></td>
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

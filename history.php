<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transactions – LIKEUP</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();
$user = getCurrentUser();
$uid  = (int)$user['id'];

$filter  = $_GET['type'] ?? 'all';
$allowed = ['all','deposit','withdrawal','claim','purchase'];
if (!in_array($filter, $allowed)) $filter = 'all';

$transactions = getTransactionsByUser($uid, $filter === 'all' ? null : $filter);
?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<main class="main-content">
    <div class="sec-hdr">
        <div>
            <div class="sec-title">Transaction History</div>
            <div class="sec-sub">All your account activities</div>
        </div>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px">
        <?php
        $tabs = ['all'=>'📋 All','deposit'=>'💰 Deposits','withdrawal'=>'💸 Withdrawals','claim'=>'⛏ Claims','purchase'=>'🛒 Purchases'];
        foreach ($tabs as $k=>$v): ?>
        <a href="?type=<?= $k ?>" class="btn btn-sm <?= $filter===$k?'btn-primary':'btn-ghost' ?>"><?= $v ?></a>
        <?php endforeach; ?>
    </div>

    <div class="card" style="padding:0;overflow:hidden">
        <div class="table-wrap" style="border:none">
        <?php if (empty($transactions)): ?>
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h4>No Transactions</h4>
            <p>No <?= $filter === 'all' ? '' : $filter ?> transactions found.</p>
        </div>
        <?php else: ?>
        <table>
            <thead><tr><th>#</th><th>Type</th><th>Amount</th><th>Description</th><th>Status</th><th>Date & Time</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($transactions as $tx):
                $isCredit = in_array($tx['type'], ['deposit','claim']); ?>
            <tr>
                <td class="text-muted font-code"><?= $i++ ?></td>
                <td><span class="badge badge-info"><?= strtoupper($tx['type']) ?></span></td>
                <td class="fw-bold <?= $isCredit?'text-success':'text-danger' ?>">
                    <?= $isCredit?'+':'−' ?>₦<?= number_format($tx['amount'],2) ?>
                </td>
                <td class="text-muted"><?= htmlspecialchars($tx['description']) ?></td>
                <td><span class="badge badge-<?= $tx['status']==='completed'?'success':($tx['status']==='pending'?'warning':'danger') ?>"><?= $tx['status'] ?></span></td>
                <td class="text-muted" style="font-size:12px;white-space:nowrap"><?= date('M d, Y · H:i', strtotime($tx['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        </div>
    </div>
</main>
<script src="js/main.js"></script>
</body>
</html>

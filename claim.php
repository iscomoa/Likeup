<?php
session_start();
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'message'=>'Not authenticated']); exit; }

$machine_id = (int)($_POST['machine_id'] ?? 0);
$uid        = (int)$_SESSION['user_id'];
$today      = today();

if (!$machine_id) { echo json_encode(['success'=>false,'message'=>'Invalid machine']); exit; }

$m = getMachineById($machine_id);

if (!$m || (int)$m['user_id'] !== $uid || !$m['is_active']) {
    echo json_encode(['success'=>false,'message'=>'Machine not found.']); exit;
}
if ($m['days_remaining'] <= 0) {
    echo json_encode(['success'=>false,'message'=>'This machine has expired.']); exit;
}
if ($m['last_claim'] === $today) {
    echo json_encode(['success'=>false,'message'=>'Already claimed today! Come back tomorrow.']); exit;
}

$earn    = (float)$m['daily_earnings'];
$newDays = $m['days_remaining'] - 1;

// Update machine
updateMachine($machine_id, ['last_claim' => $today, 'days_remaining' => $newDays]);

// Credit user balance
adjustBalance($uid, $earn);

// Log transaction
$mtype = ucfirst($m['machine_type']);
createTransaction($uid, 'claim', $earn, "Daily claim – {$mtype} Machine", 'completed');

echo json_encode(['success'=>true,'message'=>'₦'.number_format($earn,0).' added to your balance!']);
?>

<?php
session_start();
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'message'=>'Not authenticated']); exit; }

$type  = $_POST['type']  ?? '';
$price = (float)($_POST['price'] ?? 0);
$uid   = (int)$_SESSION['user_id'];

$allowed = [
    'starter'    => ['price'=>5000,  'daily'=>500],
    'business'   => ['price'=>10000, 'daily'=>1000],
    'enterprise' => ['price'=>15000, 'daily'=>2000],
];

if (!array_key_exists($type, $allowed)) {
    echo json_encode(['success'=>false,'message'=>'Invalid machine type.']); exit;
}

$cost  = $allowed[$type]['price'];
$daily = $allowed[$type]['daily'];

if ((float)$price !== (float)$cost) {
    echo json_encode(['success'=>false,'message'=>'Price mismatch. Please refresh.']); exit;
}

$user = getUserById($uid);
if (!$user || (float)$user['balance'] < $cost) {
    echo json_encode(['success'=>false,'message'=>'Insufficient balance. Please deposit funds first.']); exit;
}

// Deduct balance
adjustBalance($uid, -$cost);

// Create machine
createMachine($uid, $type, $cost, $daily);

// Log transaction
$desc = 'Purchased ' . ucfirst($type) . ' Machine';
createTransaction($uid, 'purchase', $cost, $desc, 'completed');

echo json_encode(['success'=>true,'message'=>'Machine purchased! Start claiming your daily earnings.']);
?>

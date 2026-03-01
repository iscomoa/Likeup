<?php
// ============================================
// LIKEUP - JSON File-Based Database Engine
// Replaces MySQL entirely
// ============================================

define('DATA_DIR', __DIR__ . '/../data/');

// ── File paths ──
define('USERS_FILE',        DATA_DIR . 'users.json');
define('MACHINES_FILE',     DATA_DIR . 'machines.json');
define('TRANSACTIONS_FILE', DATA_DIR . 'transactions.json');
define('DEPOSITS_FILE',     DATA_DIR . 'deposits.json');
define('WITHDRAWALS_FILE',  DATA_DIR . 'withdrawals.json');

// ── Ensure data dir & files exist ──
if (!is_dir(DATA_DIR)) mkdir(DATA_DIR, 0755, true);

function initFile($path) {
    if (!file_exists($path)) file_put_contents($path, json_encode([]));
}
foreach ([USERS_FILE, MACHINES_FILE, TRANSACTIONS_FILE, DEPOSITS_FILE, WITHDRAWALS_FILE] as $f) {
    initFile($f);
}

// ── Protect data directory ──
$htaccess = DATA_DIR . '.htaccess';
if (!file_exists($htaccess)) {
    file_put_contents($htaccess, "deny from all\n");
}

// ============================================
// CORE READ/WRITE
// ============================================

function readJSON($file) {
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

function writeJSON($file, $data) {
    $tmp = $file . '.tmp';
    $ok  = file_put_contents($tmp, json_encode($data, JSON_PRETTY_PRINT));
    if ($ok !== false) rename($tmp, $file);
    return $ok !== false;
}

function generateId($file) {
    $data = readJSON($file);
    if (empty($data)) return 1;
    $ids = array_column($data, 'id');
    return max($ids) + 1;
}

function now() {
    return date('Y-m-d H:i:s');
}

function today() {
    return date('Y-m-d');
}

// ============================================
// USERS
// ============================================

function getAllUsers() {
    return readJSON(USERS_FILE);
}

function getUserById($id) {
    $users = readJSON(USERS_FILE);
    foreach ($users as $u) {
        if ((int)$u['id'] === (int)$id) return $u;
    }
    return null;
}

function getUserByEmail($email) {
    $users = readJSON(USERS_FILE);
    foreach ($users as $u) {
        if (strtolower($u['email']) === strtolower($email)) return $u;
    }
    return null;
}

function createUser($surname, $firstname, $phone, $email, $password) {
    $users = readJSON(USERS_FILE);
    // Check duplicate email
    foreach ($users as $u) {
        if (strtolower($u['email']) === strtolower($email)) return false;
    }
    $id = empty($users) ? 1 : max(array_column($users, 'id')) + 1;
    $users[] = [
        'id'         => $id,
        'surname'    => $surname,
        'firstname'  => $firstname,
        'phone'      => $phone,
        'email'      => $email,
        'password'   => password_hash($password, PASSWORD_DEFAULT),
        'balance'    => 0.00,
        'status'     => 'active',
        'created_at' => now(),
    ];
    writeJSON(USERS_FILE, $users);
    return $id;
}

function updateUser($id, $fields) {
    $users = readJSON(USERS_FILE);
    foreach ($users as &$u) {
        if ((int)$u['id'] === (int)$id) {
            foreach ($fields as $k => $v) $u[$k] = $v;
            writeJSON(USERS_FILE, $users);
            return true;
        }
    }
    return false;
}

function adjustBalance($userId, $amount) {
    $users = readJSON(USERS_FILE);
    foreach ($users as &$u) {
        if ((int)$u['id'] === (int)$userId) {
            $u['balance'] = round((float)$u['balance'] + (float)$amount, 2);
            if ($u['balance'] < 0) $u['balance'] = 0;
            writeJSON(USERS_FILE, $users);
            return $u['balance'];
        }
    }
    return false;
}

// ============================================
// MACHINES
// ============================================

function getMachinesByUser($userId) {
    $all = readJSON(MACHINES_FILE);
    return array_values(array_filter($all, fn($m) => (int)$m['user_id'] === (int)$userId && $m['is_active']));
}

function getAllMachines() {
    return readJSON(MACHINES_FILE);
}

function getMachineById($id) {
    $all = readJSON(MACHINES_FILE);
    foreach ($all as $m) {
        if ((int)$m['id'] === (int)$id) return $m;
    }
    return null;
}

function createMachine($userId, $type, $price, $daily) {
    $all = readJSON(MACHINES_FILE);
    $id  = empty($all) ? 1 : max(array_column($all, 'id')) + 1;
    $all[] = [
        'id'             => $id,
        'user_id'        => (int)$userId,
        'machine_type'   => $type,
        'purchase_price' => (float)$price,
        'daily_earnings' => (float)$daily,
        'days_remaining' => 30,
        'last_claim'     => null,
        'is_active'      => true,
        'purchased_at'   => now(),
    ];
    writeJSON(MACHINES_FILE, $all);
    return $id;
}

function updateMachine($id, $fields) {
    $all = readJSON(MACHINES_FILE);
    foreach ($all as &$m) {
        if ((int)$m['id'] === (int)$id) {
            foreach ($fields as $k => $v) $m[$k] = $v;
            writeJSON(MACHINES_FILE, $all);
            return true;
        }
    }
    return false;
}

// ============================================
// TRANSACTIONS
// ============================================

function getTransactionsByUser($userId, $type = null, $limit = null) {
    $all = readJSON(TRANSACTIONS_FILE);
    $filtered = array_filter($all, function($t) use ($userId, $type) {
        if ((int)$t['user_id'] !== (int)$userId) return false;
        if ($type && $t['type'] !== $type) return false;
        return true;
    });
    // Sort by created_at desc
    $filtered = array_values($filtered);
    usort($filtered, fn($a,$b) => strcmp($b['created_at'], $a['created_at']));
    if ($limit) $filtered = array_slice($filtered, 0, $limit);
    return $filtered;
}

function getAllTransactions() {
    $all = readJSON(TRANSACTIONS_FILE);
    usort($all, fn($a,$b) => strcmp($b['created_at'], $a['created_at']));
    return $all;
}

function createTransaction($userId, $type, $amount, $description, $status = 'completed') {
    $all = readJSON(TRANSACTIONS_FILE);
    $id  = empty($all) ? 1 : max(array_column($all, 'id')) + 1;
    $all[] = [
        'id'          => $id,
        'user_id'     => (int)$userId,
        'type'        => $type,
        'amount'      => (float)$amount,
        'description' => $description,
        'status'      => $status,
        'created_at'  => now(),
    ];
    writeJSON(TRANSACTIONS_FILE, $all);
    return $id;
}

function updateTransaction($id, $fields) {
    $all = readJSON(TRANSACTIONS_FILE);
    foreach ($all as &$t) {
        if ((int)$t['id'] === (int)$id) {
            foreach ($fields as $k => $v) $t[$k] = $v;
            writeJSON(TRANSACTIONS_FILE, $all);
            return true;
        }
    }
    return false;
}

function sumTransactions($userId, $type, $status = null) {
    $all = readJSON(TRANSACTIONS_FILE);
    $sum = 0;
    foreach ($all as $t) {
        if ((int)$t['user_id'] !== (int)$userId) continue;
        if ($t['type'] !== $type) continue;
        if ($status && $t['status'] !== $status) continue;
        $sum += (float)$t['amount'];
    }
    return $sum;
}

// ============================================
// DEPOSITS
// ============================================

function getDepositsByUser($userId) {
    $all = readJSON(DEPOSITS_FILE);
    $filtered = array_filter($all, fn($d) => (int)$d['user_id'] === (int)$userId);
    $filtered = array_values($filtered);
    usort($filtered, fn($a,$b) => strcmp($b['created_at'], $a['created_at']));
    return $filtered;
}

function getAllDeposits() {
    $all  = readJSON(DEPOSITS_FILE);
    $usrs = readJSON(USERS_FILE);
    $umap = [];
    foreach ($usrs as $u) $umap[$u['id']] = $u;
    foreach ($all as &$d) {
        $u = $umap[$d['user_id']] ?? [];
        $d['firstname'] = $u['firstname'] ?? '';
        $d['surname']   = $u['surname']   ?? '';
        $d['email']     = $u['email']     ?? '';
    }
    usort($all, fn($a,$b) => strcmp($b['created_at'], $a['created_at']));
    return $all;
}

function createDeposit($userId, $amount, $method, $reference) {
    $all = readJSON(DEPOSITS_FILE);
    $id  = empty($all) ? 1 : max(array_column($all, 'id')) + 1;
    $all[] = [
        'id'             => $id,
        'user_id'        => (int)$userId,
        'amount'         => (float)$amount,
        'payment_method' => $method,
        'reference'      => $reference,
        'status'         => 'pending',
        'admin_note'     => '',
        'created_at'     => now(),
    ];
    writeJSON(DEPOSITS_FILE, $all);
    return $id;
}

function updateDeposit($id, $fields) {
    $all = readJSON(DEPOSITS_FILE);
    foreach ($all as &$d) {
        if ((int)$d['id'] === (int)$id) {
            foreach ($fields as $k => $v) $d[$k] = $v;
            writeJSON(DEPOSITS_FILE, $all);
            return true;
        }
    }
    return false;
}

function getDepositById($id) {
    $all = readJSON(DEPOSITS_FILE);
    foreach ($all as $d) {
        if ((int)$d['id'] === (int)$id) return $d;
    }
    return null;
}

function countPendingDeposits() {
    $all = readJSON(DEPOSITS_FILE);
    return count(array_filter($all, fn($d) => $d['status'] === 'pending'));
}

// ============================================
// WITHDRAWALS
// ============================================

function getWithdrawalsByUser($userId) {
    $all = readJSON(WITHDRAWALS_FILE);
    $filtered = array_filter($all, fn($w) => (int)$w['user_id'] === (int)$userId);
    $filtered = array_values($filtered);
    usort($filtered, fn($a,$b) => strcmp($b['created_at'], $a['created_at']));
    return $filtered;
}

function getAllWithdrawals() {
    $all  = readJSON(WITHDRAWALS_FILE);
    $usrs = readJSON(USERS_FILE);
    $umap = [];
    foreach ($usrs as $u) $umap[$u['id']] = $u;
    foreach ($all as &$w) {
        $u = $umap[$w['user_id']] ?? [];
        $w['firstname'] = $u['firstname'] ?? '';
        $w['surname']   = $u['surname']   ?? '';
        $w['email']     = $u['email']     ?? '';
    }
    usort($all, fn($a,$b) => strcmp($b['created_at'], $a['created_at']));
    return $all;
}

function createWithdrawal($userId, $amount, $bank, $accno, $accname) {
    $all = readJSON(WITHDRAWALS_FILE);
    $id  = empty($all) ? 1 : max(array_column($all, 'id')) + 1;
    $all[] = [
        'id'             => $id,
        'user_id'        => (int)$userId,
        'amount'         => (float)$amount,
        'bank_name'      => $bank,
        'account_number' => $accno,
        'account_name'   => $accname,
        'status'         => 'pending',
        'admin_note'     => '',
        'created_at'     => now(),
    ];
    writeJSON(WITHDRAWALS_FILE, $all);
    return $id;
}

function updateWithdrawal($id, $fields) {
    $all = readJSON(WITHDRAWALS_FILE);
    foreach ($all as &$w) {
        if ((int)$w['id'] === (int)$id) {
            foreach ($fields as $k => $v) $w[$k] = $v;
            writeJSON(WITHDRAWALS_FILE, $all);
            return true;
        }
    }
    return false;
}

function getWithdrawalById($id) {
    $all = readJSON(WITHDRAWALS_FILE);
    foreach ($all as $w) {
        if ((int)$w['id'] === (int)$id) return $w;
    }
    return null;
}

function countPendingWithdrawals() {
    $all = readJSON(WITHDRAWALS_FILE);
    return count(array_filter($all, fn($w) => $w['status'] === 'pending'));
}
?>

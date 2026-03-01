<?php
$pageTitles = [
    'index.php'    => 'Dashboard',
    'machines.php' => 'My Machines',
    'deposit.php'  => 'Deposit Funds',
    'withdraw.php' => 'Withdrawal',
    'history.php'  => 'Transaction History',
    'profile.php'  => 'My Profile',
    'about.php'    => 'About Us',
    'contact.php'  => 'Contact',
    'terms.php'    => 'Terms & Conditions',
];
$cp        = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitles[$cp] ?? 'LIKEUP';
$initials  = strtoupper(substr($user['firstname'],0,1) . substr($user['surname'],0,1));
?>
<header class="topbar">
    <div class="topbar-left">
        <button class="hamburger" onclick="toggleSidebar()" aria-label="Menu">☰</button>
        <span class="page-title"><?= htmlspecialchars($pageTitle) ?></span>
    </div>
    <div class="topbar-right">
        <button class="theme-toggle-btn" onclick="toggleTheme()" id="themeBtn">☀️ Light</button>
        <div class="user-avatar" title="<?= htmlspecialchars($user['firstname'].' '.$user['surname']) ?>">
            <?= $initials ?>
        </div>
    </div>
</header>

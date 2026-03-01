<?php
$cp = basename($_SERVER['PHP_SELF']);
function navItem($href, $icon, $label, $cp) {
    $active = (basename($href) === $cp) ? ' active' : '';
    return "<a href=\"{$href}\" class=\"nav-item{$active}\"><span class=\"nav-icon\">{$icon}</span>{$label}</a>\n";
}
?>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
<aside class="sidebar" id="sidebar">
    <a href="index.php" class="sidebar-logo">
        <div class="logo-gem">⛏</div>
        <span class="logo-wordmark">LIKEUP</span>
    </a>
    <nav class="nav-section">
        <div class="nav-section-label">Main</div>
        <?= navItem('index.php',    '🏠', 'Dashboard',    $cp) ?>
        <?= navItem('machines.php', '⚙️', 'My Machines',  $cp) ?>
    </nav>
    <nav class="nav-section">
        <div class="nav-section-label">Finance</div>
        <?= navItem('deposit.php',  '💰', 'Deposit',      $cp) ?>
        <?= navItem('withdraw.php', '💸', 'Withdrawal',   $cp) ?>
        <?= navItem('history.php',  '📋', 'Transactions', $cp) ?>
    </nav>
    <nav class="nav-section">
        <div class="nav-section-label">Account</div>
        <?= navItem('profile.php',  '👤', 'My Profile',   $cp) ?>
    </nav>
    <nav class="nav-section">
        <div class="nav-section-label">Info</div>
        <?= navItem('about.php',   'ℹ️', 'About Us',          $cp) ?>
        <?= navItem('contact.php', '📞', 'Contact',           $cp) ?>
        <?= navItem('terms.php',   '📄', 'Terms & Conditions', $cp) ?>
    </nav>
    <div class="sidebar-bottom">
        <a href="logout.php" class="btn btn-danger btn-block">🚪 Sign Out</a>
    </div>
</aside>

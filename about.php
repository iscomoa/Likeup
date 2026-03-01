<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us – LIKEUP</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();
$user = getCurrentUser();
?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<main class="main-content">

    <!-- Hero -->
    <div class="balance-hero" style="text-align:center;padding:48px 32px;margin-bottom:28px">
        <div style="font-size:70px;margin-bottom:14px">⛏</div>
        <div style="font-family:'Orbitron',monospace;font-size:30px;font-weight:900;color:#fff;margin-bottom:12px">LIKEUP MINING</div>
        <div style="color:rgba(255,255,255,0.7);font-size:15px;max-width:560px;margin:0 auto;line-height:1.8">
            Nigeria's Premier Crypto Mining Investment Platform.<br>
            <strong style="color:rgba(255,255,255,0.9)">Mine Your Way to Financial Freedom.</strong>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="grid-2" style="margin-bottom:24px;gap:20px">
        <div class="card">
            <div style="font-size:40px;margin-bottom:12px">🎯</div>
            <div style="font-family:'Orbitron',monospace;font-size:14px;font-weight:700;margin-bottom:10px">Our Mission</div>
            <p style="color:var(--text-2);line-height:1.9;font-size:14px">
                LIKEUP was founded to democratize access to cryptocurrency mining investments for everyday Nigerians. We believe every person deserves the opportunity to grow their wealth through technology-backed passive income — regardless of technical background.
            </p>
        </div>
        <div class="card">
            <div style="font-size:40px;margin-bottom:12px">🔭</div>
            <div style="font-family:'Orbitron',monospace;font-size:14px;font-weight:700;margin-bottom:10px">Our Vision</div>
            <p style="color:var(--text-2);line-height:1.9;font-size:14px">
                To become Africa's largest and most trusted digital mining investment platform — empowering millions of users to achieve financial independence through consistent daily returns from professionally managed mining operations.
            </p>
        </div>
    </div>

    <!-- How it works -->
    <div class="card" style="margin-bottom:24px">
        <div style="font-family:'Orbitron',monospace;font-size:15px;font-weight:700;margin-bottom:22px">⚙️ How LIKEUP Works</div>
        <div class="grid-3" style="gap:16px">
            <?php
            $steps = [
                ['1️⃣','Fund Your Account','Deposit funds via bank transfer, USSD, card, or crypto. Deposits are approved within 24 hours.','var(--accent)'],
                ['2️⃣','Buy a Machine','Choose a Starter, Business, or Enterprise mining machine to deploy based on your investment.','var(--accent3)'],
                ['3️⃣','Claim Daily & Earn','Log in every day to claim your earnings. Funds are instantly added to your balance.','var(--success)'],
            ];
            foreach ($steps as [$num,$title,$desc,$col]):
            ?>
            <div style="text-align:center;padding:20px 12px">
                <div style="width:62px;height:62px;border-radius:50%;background:var(--bg-card2);border:2px solid <?= $col ?>;display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 16px">
                    <?= $num ?>
                </div>
                <div style="font-family:'Orbitron',monospace;font-size:13px;font-weight:700;margin-bottom:8px;color:<?= $col ?>"><?= $title ?></div>
                <p style="color:var(--text-2);font-size:13px;line-height:1.8"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Machine Tiers -->
    <div class="card" style="margin-bottom:24px">
        <div style="font-family:'Orbitron',monospace;font-size:15px;font-weight:700;margin-bottom:20px">⛏ Machine Tiers</div>
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Machine</th><th>Investment</th><th>Daily Earning</th><th>Duration</th><th>Total Returns</th><th>ROI</th>
                </tr></thead>
                <tbody>
                    <tr>
                        <td><strong>🔧 Starter</strong></td>
                        <td class="font-mono text-accent">₦5,000</td>
                        <td class="text-success fw-bold">₦500/day</td>
                        <td>30 Days</td>
                        <td class="fw-bold">₦15,000</td>
                        <td class="text-success">200%</td>
                    </tr>
                    <tr>
                        <td><strong>⚙️ Business</strong></td>
                        <td class="font-mono" style="color:var(--accent3)">₦10,000</td>
                        <td class="text-success fw-bold">₦1,000/day</td>
                        <td>30 Days</td>
                        <td class="fw-bold">₦30,000</td>
                        <td class="text-success">200%</td>
                    </tr>
                    <tr>
                        <td><strong>🏭 Enterprise</strong></td>
                        <td class="font-mono" style="color:#b044ff">₦15,000</td>
                        <td class="text-success fw-bold">₦2,000/day</td>
                        <td>30 Days</td>
                        <td class="fw-bold">₦60,000</td>
                        <td class="text-success">300%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Why Us -->
    <div class="card">
        <div style="font-family:'Orbitron',monospace;font-size:15px;font-weight:700;margin-bottom:20px">🏆 Why Choose LIKEUP?</div>
        <div class="grid-2" style="gap:14px">
            <?php
            $reasons = [
                ['🔐','Bank-Grade Security','Your account and funds are protected with military-grade encryption.'],
                ['⚡','Instant Claim System','Earnings are credited to your balance immediately upon claiming.'],
                ['🏦','Fast Withdrawals','Withdraw to any Nigerian bank account within 24–48 hours.'],
                ['📱','24/7 Access','Monitor your portfolio and claim earnings any time, from any device.'],
                ['🤝','Dedicated Support','Our support team is always available to help you succeed.'],
                ['📈','Proven Returns','Thousands of active users earning daily from our mining platform.'],
            ];
            foreach ($reasons as [$icon,$title,$desc]): ?>
            <div style="display:flex;gap:12px;align-items:flex-start">
                <div style="font-size:24px;flex-shrink:0;margin-top:2px"><?= $icon ?></div>
                <div>
                    <div style="font-weight:700;margin-bottom:3px;font-size:14px"><?= $title ?></div>
                    <div style="color:var(--text-2);font-size:13px;line-height:1.7"><?= $desc ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</main>
<script src="js/main.js"></script>
</body>
</html>

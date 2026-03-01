<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Terms & Conditions – LIKEUP</title>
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
    <div class="card" style="max-width:860px;margin:0 auto">
        <div style="font-family:'Orbitron',monospace;font-size:20px;font-weight:700;margin-bottom:6px">📄 Terms & Conditions</div>
        <div style="color:var(--text-3);font-size:13px;margin-bottom:28px">Last updated: January 2025</div>

        <?php
        $sections = [
            ['1. Acceptance of Terms', 'By registering and using the LIKEUP platform, you agree to be bound by these Terms and Conditions. If you do not agree with any part of these terms, you must not use our services.'],
            ['2. Eligibility', 'You must be at least 18 years of age to use LIKEUP. By using the platform, you represent and warrant that you are at least 18 years old and have the legal capacity to enter into binding agreements.'],
            ['3. Account Registration', 'You must provide accurate, complete, and current information during registration. You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. LIKEUP reserves the right to suspend or terminate accounts with fraudulent or misleading information.'],
            ['4. Mining Machines & Earnings', "Users may purchase virtual mining machines that generate daily earnings for 30 days:\n• Starter Machine (₦5,000) — ₦500/day for 30 days (₦15,000 total)\n• Business Machine (₦10,000) — ₦1,000/day for 30 days (₦30,000 total)\n• Enterprise Machine (₦15,000) — ₦2,000/day for 30 days (₦60,000 total)\nEarnings must be claimed daily. Unclaimed days do not carry over. Machine earnings expire after 30 days."],
            ['5. Deposits', 'Deposits are subject to a minimum of ₦100. All deposits are reviewed and approved by our team within 24 hours. LIKEUP is not responsible for funds sent to incorrect bank details. Users must provide accurate payment references.'],
            ['6. Withdrawals', 'The minimum withdrawal amount is ₦500. Withdrawal requests are processed within 24–48 business hours (Monday–Friday). LIKEUP is not liable for delays caused by the recipient\'s bank. Ensure all bank details are correct before submitting withdrawal requests.'],
            ['7. Prohibited Activities', "Users are strictly prohibited from:\n• Creating multiple accounts\n• Using the platform for money laundering or illegal activities\n• Attempting to hack, exploit, or manipulate the platform\n• Sharing account access with third parties\n• Providing false or misleading information\nViolation of these rules may result in immediate account suspension and forfeiture of funds."],
            ['8. Risk Disclosure', 'Investment in digital mining carries inherent risks. While LIKEUP strives to deliver the advertised returns, past performance does not guarantee future results. Users invest at their own risk. LIKEUP recommends only investing amounts you can afford to lose.'],
            ['9. Privacy Policy', "Your personal information is collected and used solely for the purpose of operating the LIKEUP platform. We do not sell, trade, or transfer your personal data to third parties without your consent, except where required by law. See our Privacy Policy for full details."],
            ['10. Termination', 'LIKEUP reserves the right to suspend or permanently terminate any account that violates these terms, is associated with fraudulent activity, or poses a risk to the platform or other users.'],
            ['11. Amendments', 'LIKEUP may modify these Terms at any time. Continued use of the platform after changes constitutes acceptance of the updated Terms. We recommend reviewing this page periodically.'],
            ['12. Governing Law', 'These Terms shall be governed by and construed in accordance with the laws of the Federal Republic of Nigeria. Any disputes shall be subject to the exclusive jurisdiction of Nigerian courts.'],
            ['13. Contact', 'If you have questions about these Terms, contact us at support@likeup.com or via our Contact page.'],
        ];
        foreach ($sections as [$title, $body]):
        ?>
        <div style="margin-bottom:24px">
            <div style="font-weight:700;font-size:15px;margin-bottom:8px;color:var(--accent2)"><?= $title ?></div>
            <div style="color:var(--text-2);font-size:14px;line-height:1.9;white-space:pre-line"><?= htmlspecialchars($body) ?></div>
        </div>
        <hr>
        <?php endforeach; ?>

        <div class="alert alert-info" style="margin-top:20px">
            ℹ By using LIKEUP Mining, you acknowledge that you have read, understood, and agreed to these Terms and Conditions.
        </div>
    </div>
</main>
<script src="js/main.js"></script>
</body>
</html>

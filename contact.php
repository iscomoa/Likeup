<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact – LIKEUP</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();
$user = getCurrentUser();
$ok = $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (!$subject || !$message) {
        $err = 'Please fill in both fields.';
    } elseif (strlen($message) < 20) {
        $err = 'Message must be at least 20 characters.';
    } else {
        // In production, send email here. For now, just acknowledge.
        $ok = "Your message has been sent! Our support team will respond within 24 hours.";
    }
}
?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/topbar.php'; ?>

<main class="main-content">
    <div class="grid-2" style="align-items:start;gap:24px">

        <!-- Contact form -->
        <div class="card">
            <div style="font-family:'Orbitron',monospace;font-size:15px;font-weight:700;margin-bottom:20px">📨 Send a Message</div>
            <?php if ($ok): ?><div class="alert alert-success">✅ <?= htmlspecialchars($ok) ?></div><?php endif; ?>
            <?php if ($err): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($err) ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Your Name</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user['firstname'].' '.$user['surname']) ?>" disabled style="opacity:0.5">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:0.5">
                </div>
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <select name="subject" class="form-control" required>
                        <option value="">— Select a subject —</option>
                        <option>Deposit Issue</option>
                        <option>Withdrawal Problem</option>
                        <option>Machine / Claiming Issue</option>
                        <option>Account Access Problem</option>
                        <option>General Inquiry</option>
                        <option>Report a Bug</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Describe your issue in detail…" required style="resize:vertical;min-height:120px"></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">📤 Send Message</button>
            </form>
        </div>

        <!-- Contact info -->
        <div>
            <div class="card" style="margin-bottom:20px">
                <div style="font-family:'Orbitron',monospace;font-size:14px;font-weight:700;margin-bottom:18px">📞 Contact Information</div>
                <div style="display:flex;flex-direction:column;gap:18px">
                    <?php
                    $contacts = [
                        ['📧','Email Support','support@likeup.com','Usually responds within 24 hrs'],
                        ['📱','WhatsApp','0800-LIKEUP','Mon–Fri, 8am–6pm WAT'],
                        ['🐦','Twitter / X','@LikeupMining','For general updates & news'],
                        ['📍','Office','Lagos, Nigeria','No walk-ins (online platform)'],
                    ];
                    foreach ($contacts as [$icon,$label,$val,$note]): ?>
                    <div style="display:flex;align-items:center;gap:14px">
                        <div style="width:42px;height:42px;border-radius:10px;background:var(--bg-card2);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0"><?= $icon ?></div>
                        <div>
                            <div style="font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:1px"><?= $label ?></div>
                            <div style="font-weight:700;font-size:14px;margin:2px 0"><?= $val ?></div>
                            <div style="font-size:12px;color:var(--text-3)"><?= $note ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card">
                <div style="font-family:'Orbitron',monospace;font-size:14px;font-weight:700;margin-bottom:14px">⏰ Support Hours</div>
                <div style="font-size:13px;color:var(--text-2);line-height:2.4">
                    <div style="display:flex;justify-content:space-between"><span>Monday – Friday</span><strong>8:00 AM – 6:00 PM</strong></div>
                    <div style="display:flex;justify-content:space-between"><span>Saturday</span><strong>10:00 AM – 2:00 PM</strong></div>
                    <div style="display:flex;justify-content:space-between"><span>Sunday</span><strong style="color:var(--text-3)">Closed</strong></div>
                </div>
                <div class="alert alert-info" style="margin-top:14px;margin-bottom:0;font-size:13px">
                    ℹ️ All times are West Africa Time (WAT / UTC+1)
                </div>
            </div>
        </div>
    </div>
</main>
<script src="js/main.js"></script>
</body>
</html>

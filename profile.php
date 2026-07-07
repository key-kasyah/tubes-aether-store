<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login(); // Force user to login

$user_id = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="container" style="max-width: 800px; padding: var(--space-section) var(--space-gap); min-height: 60vh;">
    <h1 style="margin-bottom: var(--space-card);">Your Profile</h1>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: var(--space-card);">
        
        <!-- User Info Card -->
        <div class="card" style="padding: var(--space-card); height: fit-content; text-align: center;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary); color: var(--background); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 600; margin: 0 auto var(--space-gap) auto;">
                <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
            </div>
            <h3><?= htmlspecialchars($_SESSION['username']) ?></h3>
            <p class="label-mono" style="margin-top: 8px; color: var(--text-secondary);">
                <?= $_SESSION['role'] === 'admin' ? 'ADMINISTRATOR' : 'MEMBER' ?>
            </p>
        </div>

        <!-- Real Order History -->
        <div class="card" style="padding: var(--space-card);">
            <h3 style="margin-bottom: var(--space-gap);">Order History</h3>
            
            <p style="color: var(--text-secondary); font-size: 14px; text-align: center; margin-bottom: var(--space-gap);">
                View and track all your previous purchases in your dedicated Orders page.
            </p>
            <div style="text-align: center;">
                <a href="orders.php" class="btn" style="width: 100%;">View My Orders</a>
            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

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
    <h1 style="margin-bottom: var(--space-card);">My Orders</h1>

    <div class="card" style="padding: var(--space-card);">
        
        <?php if (empty($orders)): ?>
            <p style="color: var(--text-secondary); font-size: 14px; text-align: center; margin-top: var(--space-card);">
                You haven't placed any orders yet.
            </p>
            <div style="text-align: center; margin-top: var(--space-gap);">
                <a href="store.php" class="btn">Explore Store</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div style="border-bottom: 1px solid var(--border); padding-bottom: var(--space-base); margin-bottom: var(--space-gap);">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <p style="font-weight: 500;">Order #AE-<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></p>
                        <span class="label-mono" style="color: <?= $order['status'] === 'DELIVERED' ? '#51cf66' : '#f59f00' ?>; font-size: 10px;">
                            <?= htmlspecialchars($order['status']) ?>
                        </span>
                    </div>
                    <p style="color: var(--text-secondary); font-size: 14px;">Placed on: <?= date('M d, Y H:i', strtotime($order['created_at'])) ?></p>
                    <p style="font-weight: 500; font-size: 14px; margin-top: 8px;">Total: $<?= number_format($order['total_amount'], 2) ?></p>
                    
                    <?php
                    $stmt_items = $db->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                    $stmt_items->execute([$order['id']]);
                    $items = $stmt_items->fetchAll();
                    ?>
                    <ul style="list-style-type: none; margin-top: 8px; padding-left: 0; color: var(--text-secondary); font-size: 13px;">
                        <?php foreach ($items as $item): ?>
                            <li><?= $item['quantity'] ?>x <?= htmlspecialchars($item['name']) ?> ($<?= number_format($item['price'], 2) ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

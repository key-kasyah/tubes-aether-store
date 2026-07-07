<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

// Handle remove item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $id = (int)$_POST['remove_item'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $db->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();

    foreach ($products as $p) {
        $qty = $_SESSION['cart'][$p['id']];
        $subtotal = $p['price'] * $qty;
        $total += $subtotal;
        $p['quantity'] = $qty;
        $p['subtotal'] = $subtotal;
        $cart_items[] = $p;
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: var(--space-section) var(--space-gap); min-height: 60vh;">
    <h1 style="margin-bottom: var(--space-card);">Your Cart</h1>

    <?php if (empty($cart_items)): ?>
        <div class="card" style="padding: var(--space-section); text-align: center;">
            <p style="color: var(--text-secondary); margin-bottom: var(--space-gap);">Your cart is empty.</p>
            <a href="store.php" class="btn">Continue Shopping</a>
        </div>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td style="display: flex; align-items: center; gap: 16px;">
                            <?php if ($item['image_url']): ?>
                                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="img" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <?php endif; ?>
                            <span style="font-weight: 500;"><?= htmlspecialchars($item['name']) ?></span>
                        </td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>$<?= number_format($item['subtotal'], 2) ?></td>
                        <td>
                            <form method="POST" action="cart.php" style="margin: 0;">
                                <input type="hidden" name="remove_item" value="<?= $item['id'] ?>">
                                <button type="submit" style="background: none; border: none; color: #ff6b6b; font-family: var(--font-mono); font-size: 12px; cursor: pointer; text-decoration: underline;">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="display: flex; justify-content: flex-end; margin-top: var(--space-card);">
            <div class="card" style="padding: var(--space-card); min-width: 300px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-gap); font-size: 18px;">
                    <span style="color: var(--text-secondary);">Total</span>
                    <span style="font-weight: 600;">$<?= number_format($total, 2) ?></span>
                </div>
                <a href="checkout.php" class="btn" style="width: 100%; text-align: center;">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

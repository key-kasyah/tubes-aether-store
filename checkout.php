<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login(); // Force user to login before checkout

$order_success = false;
$order_details = null;
$shipping_cost = 50.00;

// Calculate display totals for the summary
$display_subtotal = 0;
$products = [];
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $db->query("SELECT id, price FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($products as $p) {
        $display_subtotal += $p['price'] * $_SESSION['cart'][$p['id']];
    }
}
$display_total = $display_subtotal + $shipping_cost;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user_id'];
    
    $total_amount = $display_total;
    
    // Create Order
    $stmt = $db->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'PROCESSING')");
    $stmt->execute([$user_id, $total_amount]);
    $order_id = $db->lastInsertId();
    
    // Create Order Items
    $stmt_item = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $prod_id => $qty) {
        $price = 0;
        foreach($products as $p) { if($p['id'] == $prod_id) $price = $p['price']; }
        $stmt_item->execute([$order_id, $prod_id, $qty, $price]);
    }
    
    // Empty cart
    $_SESSION['cart'] = [];
    
    $order_success = true;
    $order_details = [
        'id' => str_pad($order_id, 4, '0', STR_PAD_LEFT),
        'total' => $total_amount,
        'date' => date('M d, Y H:i')
    ];
}

require __DIR__ . '/includes/header.php';
?>

<!-- HTML for Loading Overlay -->
<div id="payment-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(5,5,5,0.95); z-index: 9999; flex-direction: column; align-items: center; justify-content: center; color: white;">
    <div style="width: 50px; height: 50px; border: 3px solid rgba(255,255,255,0.1); border-top: 3px solid white; border-radius: 50%; animation: spin 1s linear infinite; margin-bottom: 24px;"></div>
    <h2 style="font-weight: 400; letter-spacing: 2px;">AUTHORIZING PAYMENT</h2>
    <p style="color: var(--text-secondary); margin-top: 8px;" class="label-mono">Establishing secure connection to banking network...</p>
</div>
<style>
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
.payment-card { border: 1px solid var(--border); padding: 16px; border-radius: 8px; cursor: pointer; transition: all 0.2s; margin-bottom: 12px; }
.payment-card:hover { border-color: var(--text-secondary); }
.payment-card.active { border-color: var(--primary); background: rgba(255,255,255,0.05); }
.payment-fields { display: none; margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border); }
.payment-card.active .payment-fields { display: block; }
</style>

<div class="container" style="max-width: 800px; padding: var(--space-section) var(--space-gap); min-height: 60vh;">
    
    <?php if ($order_success): ?>
        <div style="text-align: center; max-width: 500px; margin: 0 auto;">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#51cf66" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 24px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <h1 class="display-lg" style="font-size: 32px; margin-bottom: 8px;">Order Confirmed</h1>
            <p style="color: var(--text-secondary); margin-bottom: 32px;">Your transaction was successful. An email receipt has been sent.</p>
            
            <div class="card" style="text-align: left; padding: var(--space-card); margin-bottom: var(--space-gap);">
                <div style="display: flex; justify-content: space-between; margin-bottom: 16px;">
                    <span class="label-mono">ORDER ID</span>
                    <span style="font-weight: 500;">#AE-<?= $order_details['id'] ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 16px;">
                    <span class="label-mono">DATE</span>
                    <span><?= $order_details['date'] ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">
                    <span class="label-mono">STATUS</span>
                    <span style="color: #f59f00;">PROCESSING</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 20px; font-weight: 600;">
                    <span>TOTAL PAID</span>
                    <span>$<?= number_format($order_details['total'], 2) ?></span>
                </div>
            </div>
            <a href="store.php" class="btn" style="width: 100%;">Return to Store</a>
        </div>
        
    <?php elseif (empty($_SESSION['cart'])): ?>
        <div class="card" style="padding: var(--space-section); text-align: center;">
            <p style="color: var(--text-secondary); margin-bottom: var(--space-gap);">You have no items to checkout.</p>
            <a href="store.php" class="btn">Return to Store</a>
        </div>
        
    <?php else: ?>
        <h1 style="margin-bottom: var(--space-card);">Secure Checkout</h1>
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-card);">
            <!-- Address & Payment Form -->
            <div>
                <form id="checkout-form" method="POST" action="checkout.php">
                    <div class="card" style="padding: var(--space-card); margin-bottom: var(--space-card);">
                        <h3 style="margin-bottom: var(--space-gap);">Shipping Details</h3>
                        <div class="form-group">
                            <label class="form-label">FULL NAME</label>
                            <input type="text" class="form-control" required value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">ADDRESS</label>
                            <textarea class="form-control" rows="3" required></textarea>
                        </div>
                        <div style="display: flex; gap: var(--space-gap);">
                            <div class="form-group" style="flex: 1;">
                                <label class="form-label">CITY</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="form-group" style="flex: 1;">
                                <label class="form-label">POSTAL CODE</label>
                                <input type="text" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card" style="padding: var(--space-card);">
                        <h3 style="margin-bottom: var(--space-gap);">Payment Method</h3>
                        
                        <div class="payment-card active" onclick="selectPayment(this)">
                            <div style="display: flex; align-items: center; gap: 12px; font-weight: 500;">
                                <input type="radio" name="payment_method" value="credit_card" checked style="accent-color: var(--primary);">
                                Credit Card
                            </div>
                            <div class="payment-fields">
                                <div class="form-group">
                                    <label class="form-label">CARD NUMBER</label>
                                    <input type="text" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19">
                                </div>
                                <div style="display: flex; gap: var(--space-gap);">
                                    <div class="form-group" style="flex: 1;">
                                        <label class="form-label">EXPIRY</label>
                                        <input type="text" class="form-control" placeholder="MM/YY" maxlength="5">
                                    </div>
                                    <div class="form-group" style="flex: 1;">
                                        <label class="form-label">CVC</label>
                                        <input type="password" class="form-control" placeholder="123" maxlength="4">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="payment-card" onclick="selectPayment(this)">
                            <div style="display: flex; align-items: center; gap: 12px; font-weight: 500;">
                                <input type="radio" name="payment_method" value="crypto" style="accent-color: var(--primary);">
                                Cryptocurrency (BTC / ETH)
                            </div>
                            <div class="payment-fields">
                                <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 12px;">Transfer exactly $<?= number_format($display_total, 2) ?> worth of ETH to the following address:</p>
                                <div style="padding: 12px; background: var(--background); font-family: var(--font-mono); font-size: 12px; border: 1px solid var(--border); border-radius: 4px; word-break: break-all;">
                                    0x71C7656EC7ab88b098defB751B7401B5f6d8976F
                                </div>
                            </div>
                        </div>
                        
                        <div class="payment-card" onclick="selectPayment(this)">
                            <div style="display: flex; align-items: center; gap: 12px; font-weight: 500;">
                                <input type="radio" name="payment_method" value="bank" style="accent-color: var(--primary);">
                                Bank Transfer
                            </div>
                            <div class="payment-fields">
                                <p style="font-size: 14px; color: var(--text-secondary);">You will receive wire transfer instructions via email after placing the order.</p>
                            </div>
                        </div>
                        
                    </div>
                    
                    <button type="submit" class="btn" style="width: 100%; margin-top: var(--space-card); font-size: 16px; padding: 16px;">AUTHORIZE $<?= number_format($display_total, 2) ?></button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="card" style="padding: var(--space-card); height: fit-content; background: #111; position: sticky; top: 120px;">
                <h3 style="margin-bottom: var(--space-gap);">Summary</h3>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; color: var(--text-secondary);">
                    <span>Subtotal (<?= array_sum($_SESSION['cart']) ?> items)</span>
                    <span>$<?= number_format($display_subtotal, 2) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-gap); font-size: 14px; color: var(--text-secondary);">
                    <span>Premium Shipping</span>
                    <span>$<?= number_format($shipping_cost, 2) ?></span>
                </div>
                
                <div style="border-top: 1px solid var(--border); padding-top: var(--space-base);">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: 600; font-size: 18px;">Total</span>
                        <span style="font-weight: 600; font-size: 18px;">$<?= number_format($display_total, 2) ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
        function selectPayment(element) {
            document.querySelectorAll('.payment-card').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
            element.querySelector('input[type="radio"]').checked = true;
        }
        
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const overlay = document.getElementById('payment-overlay');
            const message = overlay.querySelector('p');
            
            overlay.style.display = 'flex';
            
            setTimeout(() => {
                message.innerText = "Authorizing credentials...";
            }, 800);
            
            setTimeout(() => {
                message.innerText = "Payment Successful. Generating receipt...";
            }, 1800);
            
            setTimeout(() => {
                form.submit();
            }, 2500);
        });
        </script>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

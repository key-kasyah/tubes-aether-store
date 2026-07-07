<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['add_to_cart'];
    $qty = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }
    
    if (isset($_POST['ajax_add'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'cart_count' => array_sum($_SESSION['cart'])]);
        exit;
    }
    
    // Redirect to prevent form resubmission
    header("Location: store.php?added=1");
    exit;
}

// Fetch all products
$stmt = $db->query("SELECT * FROM products");
$products = $stmt->fetchAll();
?>

<?php require __DIR__ . '/includes/header.php'; ?>

<div style="text-align: center; margin-bottom: var(--space-section);">
    <h1 class="display-lg">Elevate Your Reality</h1>
    <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto;">Discover our curated collection of luxury goods designed for the modern visionary. Experience craftsmanship that transcends time.</p>
</div>

<?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success" style="max-width: 600px; margin: 0 auto var(--space-section) auto; text-align: center;">
        Item added to cart! <a href="cart.php" style="font-weight: 500; text-decoration: underline;">View Cart</a>
    </div>
<?php endif; ?>

<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <div class="card">
            <div class="card-img-wrapper">
                <?php if ($product['image_url']): ?>
                    <a href="product.php?id=<?= $product['id'] ?>" style="display: block; width: 100%; height: 100%;">
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="card-img">
                    </a>
                <?php else: ?>
                    <a href="product.php?id=<?= $product['id'] ?>" style="display: block; width: 100%; height: 100%;">
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #222; position: absolute; top:0; left:0;">No Image</div>
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <h3 class="card-title">
                    <a href="product.php?id=<?= $product['id'] ?>" style="color: inherit; text-decoration: none; transition: color 0.2s ease;" onmouseover="this.style.color='#aaa'" onmouseout="this.style.color=''">
                        <?= htmlspecialchars($product['name']) ?>
                    </a>
                </h3>
                <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: var(--space-gap);">
                    <div class="card-price">$<?= number_format($product['price'], 2) ?></div>
                    <form method="POST" action="store.php" class="add-to-cart-form" style="margin: 0; display: flex; gap: 8px;">
                        <input type="hidden" name="add_to_cart" value="<?= $product['id'] ?>">
                        <div style="display: flex; align-items: center; background: var(--background); border: 1px solid var(--border); border-radius: 4px; overflow: hidden;">
                            <button type="button" class="qty-btn minus" style="background: transparent; border: none; color: var(--text-primary); padding: 4px 8px; cursor: pointer; font-size: 16px;">-</button>
                            <input type="number" name="quantity" value="1" min="1" max="99" style="width: 30px; background: transparent; border: none; color: var(--text-primary); text-align: center; font-size: 14px; outline: none; -moz-appearance: textfield; pointer-events: none;">
                            <button type="button" class="qty-btn plus" style="background: transparent; border: none; color: var(--text-primary); padding: 4px 8px; cursor: pointer; font-size: 16px;">+</button>
                        </div>
                        <button type="submit" class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px;"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                            Add
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
// Quantity Selector Logic
document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.parentElement.querySelector('input[type="number"]');
        let val = parseInt(input.value) || 1;
        if (this.classList.contains('minus') && val > 1) {
            input.value = val - 1;
        } else if (this.classList.contains('plus') && val < 99) {
            input.value = val + 1;
        }
    });
});

document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent page reload
        
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '...';
        
        const formData = new FormData(this);
        formData.append('ajax_add', '1');
        
        fetch('store.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the cart icon number at the top right
                document.getElementById('cart-count').innerText = data.cart_count;
                
                // Update the floating cart count and make it visible
                const floatingCart = document.getElementById('floating-cart');
                const floatingCount = document.getElementById('floating-cart-count');
                if (floatingCart) {
                    floatingCart.style.display = 'flex';
                    floatingCount.innerText = data.cart_count;
                    // Add a tiny bounce animation to grab attention
                    floatingCart.style.transform = 'scale(1.2)';
                    setTimeout(() => floatingCart.style.transform = 'scale(1)', 200);
                }
                
                // Show temporary success state on the button
                btn.innerHTML = 'Added!';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                }, 1500);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btn.innerHTML = originalText;
        });
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>

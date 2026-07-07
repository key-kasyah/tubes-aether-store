<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: store.php");
    exit;
}

$product_id = (int)$_GET['id'];
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: store.php");
    exit;
}

require __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: calc(var(--space-section) * 1.2) var(--space-gap); min-height: 80vh; position: relative;">
    
    <!-- Floating Back Button (X) -->
    <a href="store.php" onclick="if(document.referrer.indexOf(window.location.hostname) !== -1) { history.back(); return false; }" style="position: absolute; top: var(--space-card); right: var(--space-gap); color: var(--text-secondary); text-decoration: none; display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; border: 1px solid var(--border); border-radius: 50%; transition: all 0.3s ease; z-index: 10;" onmouseover="this.style.color='var(--background)'; this.style.backgroundColor='var(--text-primary)';" onmouseout="this.style.color='var(--text-secondary)'; this.style.backgroundColor='transparent';">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </a>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: calc(var(--space-section) * 1.5); align-items: start;">
        
        <!-- Product Image -->
        <div style="position: sticky; top: 100px; background: #111; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; aspect-ratio: 4/5; display: flex; align-items: center; justify-content: center;">
            <?php if ($product['image_url']): ?>
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
                <div style="color: var(--text-secondary);">No Image Available</div>
            <?php endif; ?>
        </div>

        <!-- Product Details -->
        <div style="padding: var(--space-card) 0;">
            <p class="label-mono" style="color: var(--text-secondary); margin-bottom: 16px;">AETHER COLLECTION</p>
            <h1 style="font-size: clamp(32px, 4vw, 48px); font-weight: 600; margin-bottom: 24px; line-height: 1.1;">
                <?= htmlspecialchars($product['name']) ?>
            </h1>
            
            <p style="font-size: 24px; font-weight: 500; margin-bottom: 32px;">
                $<?= number_format($product['price'], 2) ?>
            </p>

            <div style="border-top: 1px solid var(--border); padding: 32px 0 0 0; margin-bottom: 40px;">
                <p class="label-mono" style="margin-bottom: 24px; color: var(--text-primary); letter-spacing: 2px;">THE DETAILS</p>
                <div style="color: rgba(255,255,255,0.65); line-height: 2.2; font-size: 15px; font-weight: 300; text-align: justify; letter-spacing: 0.5px;">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </div>
            </div>

            <form method="POST" action="store.php" class="add-to-cart-form">
                <input type="hidden" name="add_to_cart" value="<?= $product['id'] ?>">
                
                <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                    <div style="display: flex; align-items: center; background: var(--background); border: 1px solid var(--border); border-radius: 4px; overflow: hidden; height: 54px;">
                        <button type="button" class="qty-btn minus" style="background: transparent; border: none; color: var(--text-primary); padding: 0 16px; height: 100%; cursor: pointer; font-size: 20px;">-</button>
                        <input type="number" name="quantity" value="1" min="1" max="99" style="width: 50px; height: 100%; background: transparent; border: none; color: var(--text-primary); text-align: center; font-size: 16px; outline: none; -moz-appearance: textfield; pointer-events: none;">
                        <button type="button" class="qty-btn plus" style="background: transparent; border: none; color: var(--text-primary); padding: 0 16px; height: 100%; cursor: pointer; font-size: 20px;">+</button>
                    </div>
                    
                    <button type="submit" class="btn btn-secondary" style="flex: 1; font-size: 16px; letter-spacing: 1px; display: flex; justify-content: center; align-items: center; gap: 10px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        ADD TO CART
                    </button>
                </div>
                <p style="text-align: center; font-size: 12px; color: var(--text-secondary);">Complimentary shipping on all orders. <br>Secure payment processing.</p>
            </form>
            
        </div>
    </div>
</div>

<!-- Extra Details Section -->
<div style="background: #080808; border-top: 1px solid var(--border); padding: calc(var(--space-section) * 1.5) var(--space-gap); text-align: center;">
    <div class="container" style="max-width: 800px;">
        <h2 style="margin-bottom: 32px; font-weight: 500;">Uncompromising Quality</h2>
        <p style="color: var(--text-secondary); line-height: 1.8; font-size: 16px; font-weight: 300;">
            Every detail of the <?= htmlspecialchars($product['name']) ?> has been engineered with precision. 
            From the raw materials sourced to the final polish, Aether ensures that what you hold is nothing short of a masterpiece. 
            It represents the intersection of timeless tradition and forward-thinking innovation.
        </p>
    </div>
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
        e.preventDefault(); 
        
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = 'ADDING...';
        
        const formData = new FormData(this);
        formData.append('ajax_add', '1');
        
        fetch('store.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cart-count').innerText = data.cart_count;
                
                const floatingCart = document.getElementById('floating-cart');
                const floatingCount = document.getElementById('floating-cart-count');
                if (floatingCart) {
                    floatingCart.style.display = 'flex';
                    floatingCount.innerText = data.cart_count;
                    floatingCart.style.transform = 'scale(1.2)';
                    setTimeout(() => floatingCart.style.transform = 'scale(1)', 200);
                }
                
                btn.innerHTML = '✓ ADDED TO CART';
                btn.style.background = '#333';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.style.background = '';
                }, 2000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btn.innerHTML = originalText;
        });
    });
});
</script>

<!-- Responsive CSS for product page -->
<style>
@media (max-width: 768px) {
    .container > div:first-child {
        grid-template-columns: 1fr !important;
        gap: var(--space-card) !important;
    }
    .container > div:first-child > div:first-child {
        position: relative !important;
        top: 0 !important;
    }
}
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>

    </div> <!-- End Container -->
    
    <?php $cart_total = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
    <a href="cart.php" id="floating-cart" style="position: fixed; bottom: 32px; right: 32px; width: 60px; height: 60px; background-color: var(--primary); color: var(--background); border-radius: 50%; display: <?= $cart_total > 0 ? 'flex' : 'none' ?>; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(0,0,0,0.4); z-index: 1000; transition: transform 0.2s ease;" title="Go to Cart">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
        <span id="floating-cart-count" style="position: absolute; top: -5px; right: -5px; background: #ff3b30; color: white; border-radius: 50%; padding: 2px 8px; font-size: 12px; font-weight: 700;"><?= $cart_total ?></span>
    </a>

    <footer style="margin-top: var(--space-section); padding: var(--space-card) 0; border-top: 1px solid var(--border); text-align: center; color: var(--text-secondary);">
        <div class="container">
            <p class="label-mono">AETHER 01-A. EST. 2026. Crafting experiences that elevate, engage, and resonate.</p>
        </div>
    </footer>
</body>
</html>

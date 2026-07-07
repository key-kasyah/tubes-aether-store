<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$featured_products = $db->query("SELECT * FROM products ORDER BY id DESC LIMIT 3")->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<div style="min-height: 85vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; position: relative; overflow: hidden; margin-top: -100px; padding: calc(var(--space-section) + 100px) 0 var(--space-section) 0;">
    
    <!-- Cinematic Dark Background with Subtle Glows -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 50% 30%, rgba(30, 30, 35, 1) 0%, rgba(5, 5, 5, 1) 70%); z-index: -2;"></div>
    
    <!-- Abstract Luxury Elements -->
    <div style="position: absolute; top: -20%; left: -10%; width: 50%; height: 50%; background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, rgba(0,0,0,0) 60%); border-radius: 50%; filter: blur(40px); z-index: -1;"></div>
    <div style="position: absolute; bottom: -10%; right: -20%; width: 70%; height: 70%; background: radial-gradient(circle, rgba(200,180,150,0.02) 0%, rgba(0,0,0,0) 60%); border-radius: 50%; filter: blur(50px); z-index: -1;"></div>

    <div style="max-width: 900px; padding: 0 var(--space-gap); z-index: 1;">
        
        <div style="display: inline-block; border: 1px solid rgba(255,255,255,0.1); padding: 6px 16px; border-radius: 30px; margin-bottom: 32px; backdrop-filter: blur(10px); background: rgba(0,0,0,0.3);">
            <p class="label-mono" style="letter-spacing: 0.15em; font-size: 11px; margin: 0;">THE NEW FRONTIER OF LUXURY</p>
        </div>
        
        <h1 style="font-size: clamp(48px, 6vw, 84px); font-weight: 700; letter-spacing: -0.03em; line-height: 1.05; margin-bottom: 24px;">
            Redefining <span style="color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,0.6);">Excellence.</span><br>
            Owning the <span style="background: linear-gradient(to right, #fff, #888); -webkit-background-clip: text; color: transparent;">Future.</span>
        </h1>
        
        <p style="font-size: 18px; color: var(--text-secondary); margin-bottom: 48px; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.7; font-weight: 300;">
            Step into a world where uncompromising craftsmanship meets avant-garde design. Aether is the premier destination for the modern visionary.
        </p>
        
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="store.php" class="btn" style="padding: 18px 40px; font-size: 15px; letter-spacing: 2px; box-shadow: 0 10px 30px rgba(255,255,255,0.1);">DISCOVER COLLECTION</a>
            <a href="register.php" class="btn btn-secondary" style="padding: 18px 40px; font-size: 15px; letter-spacing: 2px; border-color: rgba(255,255,255,0.2);">BECOME A MEMBER</a>
        </div>
    </div>
</div>

<!-- Featured Collection -->
<div class="container" style="padding: var(--space-section) var(--space-gap);">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: var(--space-card);">
        <div>
            <p class="label-mono" style="color: var(--text-secondary); margin-bottom: 8px;">CURATED SELECTION</p>
            <h2 style="font-size: 36px; font-weight: 600;">Featured Arrivals</h2>
        </div>
        <a href="store.php" class="btn btn-secondary" style="border: none; padding: 0; text-decoration: underline; text-underline-offset: 4px;">View All</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: var(--space-card);">
        <?php foreach ($featured_products as $p): ?>
            <div class="card" style="display: flex; flex-direction: column; overflow: hidden; border: 1px solid var(--border); transition: transform 0.3s ease, border-color 0.3s ease;">
                <div style="aspect-ratio: 4/5; overflow: hidden; background: #111;">
                    <?php if ($p['image_url']): ?>
                        <a href="product.php?id=<?= $p['id'] ?>" style="display: block; width: 100%; height: 100%;">
                            <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        </a>
                    <?php endif; ?>
                </div>
                <div style="padding: var(--space-card); display: flex; flex-direction: column; flex: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex: 1;">
                        <h3 style="font-size: 18px; font-weight: 500; margin: 0;">
                            <a href="product.php?id=<?= $p['id'] ?>" style="color: inherit; text-decoration: none; transition: color 0.2s ease;" onmouseover="this.style.color='#aaa'" onmouseout="this.style.color=''">
                                <?= htmlspecialchars($p['name']) ?>
                            </a>
                        </h3>
                        <p style="font-weight: 600; font-size: 16px; margin: 0;">$<?= number_format($p['price'], 2) ?></p>
                    </div>
                    <form method="POST" action="store.php">
                        <input type="hidden" name="add_to_cart" value="<?= $p['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center;">Add to Cart</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- The Art of Craftsmanship (Storytelling) -->
<div style="background: #080808; padding: calc(var(--space-section) * 1.5) var(--space-gap); text-align: center; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div style="max-width: 800px; margin: 0 auto;">
        <p class="label-mono" style="color: var(--text-secondary); margin-bottom: var(--space-gap); letter-spacing: 0.1em;">OUR HERITAGE</p>
        <h2 style="font-size: clamp(32px, 4vw, 48px); font-weight: 600; margin-bottom: var(--space-card); line-height: 1.2;">
            The Art of Craftsmanship.
        </h2>
        <p style="font-size: 18px; color: var(--text-secondary); line-height: 1.8; margin-bottom: var(--space-card); font-weight: 300;">
            Every piece in the Aether collection is a testament to human ingenuity and precision. We scour the globe for the rarest materials, working with master artisans who dedicate their lives to perfection. This isn't just retail; it's an archive of modern history.
        </p>
        <a href="about.php" class="btn" style="padding: 12px 32px; background: transparent; border: 1px solid var(--text-primary); color: var(--text-primary);">READ OUR STORY</a>
    </div>
</div>

<!-- Features Section (Bento Grid Style) -->
<div class="container" style="padding: var(--space-section) var(--space-gap);">
    <p class="label-mono" style="text-align: center; color: var(--text-secondary); margin-bottom: var(--space-gap);">THE AETHER STANDARD</p>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-gap);">
        
        <div class="card" style="padding: var(--space-card); min-height: 250px; justify-content: center; background: #0a0a0a; border: 1px solid rgba(255,255,255,0.05);">
            <h3 style="font-size: 24px; margin-bottom: var(--space-base);">Pixel Perfect</h3>
            <p style="color: var(--text-secondary);">Meticulously designed with an uncompromising attention to detail and premium materials.</p>
        </div>
        
        <div class="card" style="padding: var(--space-card); min-height: 250px; justify-content: center; background: var(--text-primary); color: var(--background);">
            <h3 style="font-size: 24px; margin-bottom: var(--space-base);">5K+ Visionaries</h3>
            <p style="color: var(--background); opacity: 0.8;">Join a community of thousands who appreciate true luxury and timeless design.</p>
        </div>

        <div class="card" style="padding: var(--space-card); min-height: 250px; justify-content: center; background: #0a0a0a; border: 1px solid rgba(255,255,255,0.05);">
            <h3 style="font-size: 24px; margin-bottom: var(--space-base);">Global Delivery</h3>
            <p style="color: var(--text-secondary);">Seamless and secure shipping worldwide, bringing Aether directly to your doorstep.</p>
        </div>
    </div>
</div>

<!-- Exclusive Membership / Newsletter -->
<div style="padding: var(--space-section) var(--space-gap); text-align: center; background: radial-gradient(circle at center, rgba(30,30,35,0.5) 0%, rgba(5,5,5,1) 100%);">
    <div style="max-width: 500px; margin: 0 auto;">
        <h2 style="font-size: 32px; margin-bottom: 16px;">Join the Inner Circle</h2>
        <p style="color: var(--text-secondary); margin-bottom: 32px;">Subscribe to receive exclusive access to limited drops, private events, and editorial content.</p>
        <form style="display: flex; gap: 8px;">
            <input type="email" placeholder="Enter your email address" style="flex: 1; padding: 16px; background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-primary); border-radius: 4px; outline: none;" required>
            <button type="submit" class="btn" style="padding: 16px 32px; white-space: nowrap;">SUBSCRIBE</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
?>

<div style="overflow-x: hidden;">
    <!-- Hero Section -->
    <div class="container" style="padding: 100px var(--space-gap); text-align: center; max-width: 900px;">
        <p class="label-mono" style="margin-bottom: var(--space-gap); letter-spacing: 0.2em; color: var(--text-secondary);">THE AETHER MANIFESTO</p>
        <h1 class="display-lg" style="margin-bottom: var(--space-section); line-height: 1.1; font-size: 72px; font-weight: 400;">
            Defining the New <br>
            <span style="color: var(--text-secondary); font-style: italic;">Frontier of Luxury.</span>
        </h1>
        <p style="font-size: 20px; color: var(--text-secondary); line-height: 1.8; max-width: 700px; margin: 0 auto;">
            Founded in 2026, <strong>Aether</strong> bridges the space between bold concepts and digital reality. We are an archive studio dedicated to crafting experiences and products that elevate, engage, and resonate with the modern visionary.
        </p>
    </div>

    <!-- Product Showcase 1: The Watch -->
    <div style="background: #0a0a0a; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="container" style="display: flex; flex-wrap: wrap; align-items: center; min-height: 600px;">
            <div style="flex: 1; min-width: 300px; padding: var(--space-section) var(--space-gap);">
                <p class="label-mono" style="margin-bottom: var(--space-base);">01 / PRECISION</p>
                <h2 style="font-size: 40px; margin-bottom: var(--space-gap); font-weight: 400;">The Art of Time</h2>
                <p style="color: var(--text-secondary); font-size: 18px; line-height: 1.8; margin-bottom: var(--space-card);">
                    Our flagship Chronograph is more than a timekeeper. It is a testament to mechanical perfection. Forged with silver and gold accents, its intricate internal gears are exposed, inviting you to witness the heartbeat of true craftsmanship.
                </p>
                <a href="store.php" class="btn btn-secondary">Discover Horology</a>
            </div>
            <div style="flex: 1; min-width: 300px; height: 100%; min-height: 600px; background: url('assets/images/watch.png') center/cover no-repeat; border-left: 1px solid var(--border);"></div>
        </div>
    </div>

    <!-- Product Showcase 2: The Perfume -->
    <div style="background: var(--background);">
        <div class="container" style="display: flex; flex-wrap: wrap-reverse; align-items: center; min-height: 600px;">
            <div style="flex: 1; min-width: 300px; height: 100%; min-height: 600px; background: url('assets/images/perfume.png') center/cover no-repeat; border-right: 1px solid var(--border);"></div>
            <div style="flex: 1; min-width: 300px; padding: var(--space-section) var(--space-gap); text-align: right;">
                <p class="label-mono" style="margin-bottom: var(--space-base);">02 / ESSENCE</p>
                <h2 style="font-size: 40px; margin-bottom: var(--space-gap); font-weight: 400;">Aura Crystal</h2>
                <p style="color: var(--text-secondary); font-size: 18px; line-height: 1.8; margin-bottom: var(--space-card);">
                    Captured within a masterfully sculpted crystal bottle, our signature fragrance offers notes of midnight orchid and amber. It is an invisible aura that leaves a lasting, unforgettable impression wherever the visionary steps.
                </p>
                <a href="store.php" class="btn btn-secondary">Explore Fragrances</a>
            </div>
        </div>
    </div>

    <!-- Product Showcase 3: The Necklace -->
    <div style="background: #0a0a0a; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="container" style="display: flex; flex-wrap: wrap; align-items: center; min-height: 600px;">
            <div style="flex: 1; min-width: 300px; padding: var(--space-section) var(--space-gap);">
                <p class="label-mono" style="margin-bottom: var(--space-base);">03 / BRILLIANCE</p>
                <h2 style="font-size: 40px; margin-bottom: var(--space-gap); font-weight: 400;">Lumina Diamond</h2>
                <p style="color: var(--text-secondary); font-size: 18px; line-height: 1.8; margin-bottom: var(--space-card);">
                    Every facet reflects a universe of light. The Lumina collection represents the pinnacle of modern high jewelry. Sourced ethically and set flawlessly, our diamonds are designed to transcend generations.
                </p>
                <a href="store.php" class="btn btn-secondary">View Jewelry</a>
            </div>
            <div style="flex: 1; min-width: 300px; height: 100%; min-height: 600px; background: url('assets/images/necklace.png') center/cover no-repeat; border-left: 1px solid var(--border);"></div>
        </div>
    </div>

    <!-- Core Values / Closing -->
    <div class="container" style="padding: 100px var(--space-gap); text-align: center;">
        <h2 style="font-size: 32px; font-weight: 400; margin-bottom: var(--space-gap);">Uncompromising Quality.</h2>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto var(--space-section) auto;">
            Our commitment to quality is absolute. Every piece in our collection is curated with a meticulous eye for <em>Pixel Perfect</em> design, ensuring that what you wear and carry reflects the highest standards of contemporary craftsmanship.
        </p>
        <div class="card" style="max-width: 500px; margin: 0 auto; padding: var(--space-card); background: #111;">
            <h3 style="color: var(--text-primary); margin-bottom: var(--space-base); font-weight: 500;">Contact Headquarters</h3>
            <p style="font-size: 16px; color: var(--text-secondary);">
                AETHER Archive Studio<br>
                101 Nebula Avenue, Tech District<br>
                contact@aether-frontier.com
            </p>
            <a href="contact.php" class="btn" style="margin-top: var(--space-gap); width: 100%;">Get in Touch</a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

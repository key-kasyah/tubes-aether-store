<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $stmt = $db->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        $success = 'Thank you for reaching out. Our visionary team will get back to you shortly.';
    } else {
        $error = 'Please fill out all fields.';
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="container" style="max-width: 600px; padding: var(--space-section) var(--space-gap);">
    <div style="text-align: center; margin-bottom: var(--space-section);">
        <p class="label-mono" style="margin-bottom: var(--space-gap); letter-spacing: 0.1em; color: var(--text-secondary);">INQUIRIES</p>
        <h1 class="display-lg" style="margin-bottom: var(--space-base); font-size: 48px;">Contact Us</h1>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success" style="text-align: center; margin-bottom: var(--space-card);"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-error" style="text-align: center; margin-bottom: var(--space-card);"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card" style="padding: var(--space-card);">
        <form method="POST" action="contact.php">
            <div class="form-group">
                <label class="form-label">NAME</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">EMAIL</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">MESSAGE</label>
                <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn" style="width: 100%; margin-top: var(--space-gap);">SEND TRANSMISSION</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

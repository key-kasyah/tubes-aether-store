<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $db->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        if ($stmt->fetch()) {
            $error = "Username already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
            if ($stmt->execute(['username' => $username, 'password' => $hashed])) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "An error occurred during registration.";
            }
        }
    }
}
?>

<?php require __DIR__ . '/includes/header.php'; ?>

<div class="auth-container">
    <div class="auth-header">
        <h1>Create Account</h1>
        <p class="label-mono">Join the New Frontier</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <div class="form-group">
            <label class="form-label">USERNAME</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">PASSWORD</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn" style="width: 100%; margin-top: var(--space-gap);">REGISTER</button>
    </form>
    
    <div style="text-align: center; margin-top: var(--space-card);">
        <a href="login.php" style="font-size: 14px; color: var(--text-secondary);">Already have an account? Login</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

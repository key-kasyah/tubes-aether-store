<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = isset($_GET['registered']) ? 'Registration successful. Please login.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Remember Me Cookie
        if (isset($_POST['remember'])) {
            $token = base64_encode($user['id'] . ':' . $user['password']);
            setcookie('aether_remember', $token, time() + (86400 * 30), "/");
        }
        
        if ($user['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<?php require __DIR__ . '/includes/header.php'; ?>

<div class="auth-container">
    <div class="auth-header">
        <h1>Welcome Back</h1>
        <p class="label-mono">Authenticate to Continue</p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <script>
            alert(<?= json_encode($error) ?>);
        </script>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label class="form-label">USERNAME</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">PASSWORD</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
            <input type="checkbox" name="remember" id="remember">
            <label class="form-label" for="remember" style="margin-bottom: 0; cursor: pointer;">REMEMBER ME</label>
        </div>
        <button type="submit" class="btn" style="width: 100%; margin-top: var(--space-gap);">LOGIN</button>
    </form>
    
    <div style="text-align: center; margin-top: var(--space-card);">
        <a href="register.php" style="font-size: 14px; color: var(--text-secondary);">Create an account</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

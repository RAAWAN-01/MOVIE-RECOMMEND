<?php
$pageTitle = 'Register';
require_once __DIR__ . '/../includes/auth.php';

// If user is already logged in, redirect to home
if (isLoggedIn()) {
    redirectTo('index.php');
}

$error = '';
$success = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $csrf = $_POST['csrf_token'] ?? '';

    // Verify CSRF token
    if (!verifyCSRFToken($csrf)) {
        $error = 'Security token invalid. Please try again.';
    } else {
        // Validate input
        if (empty($username)) {
            $error = 'Username is required';
        } elseif (strlen($username) < 3) {
            $error = 'Username must be at least 3 characters';
        } elseif (strlen($username) > 50) {
            $error = 'Username must not exceed 50 characters';
        } elseif (!preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
            $error = 'Username can only contain letters, numbers, underscores, and hyphens';
        } elseif (empty($password)) {
            $error = 'Password is required';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match';
        } else {
            // Check if username already exists
            try {
                $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username');
                $stmt->bindValue(':username', $username, PDO::PARAM_STR);
                $stmt->execute();

                if ($stmt->fetch()) {
                    $error = 'Username already exists. Please choose a different one.';
                } else {
                    // Hash password and insert new user
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                    $stmt = $pdo->prepare('
                        INSERT INTO users (username, password, role) 
                        VALUES (:username, :password, :role)
                    ');
                    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
                    $stmt->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
                    $stmt->bindValue(':role', 'user', PDO::PARAM_STR);
                    $stmt->execute();

                    $success = 'Registration successful! Please login with your new account.';
                    // Clear form
                    $username = '';
                }
            } catch (PDOException $e) {
                $error = 'An error occurred during registration. Please try again.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <section class="auth-section">
        <div class="auth-card">
            <h1>📝 Create Account</h1>
            <p class="auth-subtitle">Join MovieHub to discover amazing movies</p>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo sanitize($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo sanitize($success); ?>
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="login.php" class="btn btn-primary" style="display: inline-block; padding: 0.75rem 2rem;">Proceed to Login</a>
                </div>
            <?php else: ?>
                <form method="POST" class="auth-form">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            placeholder="Choose a unique username"
                            value="<?php echo sanitize($username); ?>"
                            required
                            autofocus
                        >
                        <small>3-50 characters, letters/numbers/underscores/hyphens only</small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Create a strong password"
                            required
                        >
                        <small>At least 6 characters for security</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Re-enter your password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;">
                        Create Account
                    </button>
                </form>

                <!-- Admin Credentials -->
                <div class="demo-credentials">
                    <h3>Admin Access</h3>
                    <div class="credentials-grid">
                        <div class="credential-item">
                            <strong>👨‍💻 Admin Account</strong>
                            <span>Username: admin</span>
                            <span>Password: admin123</span>
                        </div>
                        <div class="credential-item">
                            <strong>👤 Demo User</strong>
                            <span>Username: user</span>
                            <span>Password: user123</span>
                        </div>
                    </div>
                </div>

                <p class="auth-link" style="margin-top: 2rem;">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

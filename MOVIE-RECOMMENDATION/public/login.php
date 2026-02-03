<?php
$pageTitle = 'Login';
require_once __DIR__ . '/../includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirectTo('index.php');
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Verify CSRF token
    if (!verifyCSRFToken($csrf_token)) {
        $error = 'Invalid security token. Please try again.';
    } else {
        // Validate input
        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            try {
                // Fetch user from database using prepared statement
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
                $stmt->execute([':username' => $username]);
                $user = $stmt->fetch();
                
                if ($user && isset($user['password']) && password_verify($password, $user['password'])) {
                    // Login successful
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    redirectTo('index.php');
                } else {
                    $error = 'Invalid username or password.';
                }
            } catch (PDOException $e) {
                $error = 'An error occurred. Please try again.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <section class="auth-section">
        <div class="auth-card">
            <h1>🎬 Welcome to MovieHub</h1>
            <p class="auth-subtitle">Login to explore amazing movies and get personalized recommendations</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo sanitize($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Enter your username"
                        required
                        autocomplete="username"
                        value="<?php echo isset($_POST['username']) ? sanitize($_POST['username']) : ''; ?>"
                        autofocus
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;">
                    Login
                </button>
            </form>
            
            <!-- Admin & Demo Credentials -->
            <div class="demo-credentials">
                <h3>Try These Accounts</h3>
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
                New to MovieHub? <a href="register.php">Create an account</a>
            </p>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

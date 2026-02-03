<?php
require_once __DIR__ . '/../includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? sanitize($pageTitle) . ' - ' : ''; ?>MovieHub</title>
    <meta name="description" content="Discover and explore amazing movies with our recommendation system">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">🎬 MovieHub</a>
            

            
            <div class="nav-menu">
                <?php if (isLoggedIn()): ?>
                    <a href="index.php">Home</a>
                    <a href="recommend.php">✨ Recommend Me</a>
                    <?php if (isAdmin()): ?>
                        <a href="add.php" class="btn-primary">Add Movie</a>
                    <?php endif; ?>
                    <span class="user-info">
                        Welcome, <?php echo sanitize($_SESSION['username']); ?>
                        <?php if (isAdmin()): ?>
                            <span class="badge">Admin</span>
                        <?php endif; ?>
                    </span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-primary">Login</a>
                    <a href="register.php" class="btn-secondary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <main class="main-content">

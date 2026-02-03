<?php
require_once __DIR__ . '/../includes/auth.php';

// Require admin access
requireAdmin();

$movieId = $_POST['id'] ?? 0;
$csrf_token = $_POST['csrf_token'] ?? '';

// Verify CSRF token
if (!verifyCSRFToken($csrf_token)) {
    redirectTo('index.php');
}

// Delete movie using prepared statement
try {
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id = :id");
    $stmt->execute([':id' => $movieId]);
    
    redirectTo('index.php');
} catch (PDOException $e) {
    redirectTo('index.php');
}

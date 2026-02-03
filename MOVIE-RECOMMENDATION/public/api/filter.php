<?php
// Start session and include files
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/db.php';

header('Content-Type: application/json');

$genre = $_GET['genre'] ?? '';

try {
    if (empty($genre)) {
        // Get all movies
        $stmt = $pdo->query("SELECT * FROM movies ORDER BY created_at DESC");
    } else {
        // Filter by genre using prepared statement
        $stmt = $pdo->prepare("SELECT * FROM movies WHERE genre = :genre ORDER BY created_at DESC");
        $stmt->execute([':genre' => $genre]);
    }
    
    $movies = $stmt->fetchAll();
    
    echo json_encode($movies);
} catch (PDOException $e) {
    error_log('Filter error: ' . $e->getMessage());
    echo json_encode([]);
}

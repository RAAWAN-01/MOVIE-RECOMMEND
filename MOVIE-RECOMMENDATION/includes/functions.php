<?php
/**
 * Utility Functions
 * Security and helper functions for the application
 */

/**
 * Sanitize output to prevent XSS attacks
 */
function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redirect to a specific page
 */
function redirectTo($page) {
    header("Location: $page");
    exit();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirectTo('login.php');
    }
}

/**
 * Require admin role
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        redirectTo('index.php');
    }
}

/**
 * Get movie recommendations based on genre and rating
 */
function getRecommendations($pdo, $currentMovieId, $genre, $limit = 5) {
    try {
        // Get movies from the same genre, excluding current movie
        $stmt = $pdo->prepare("
            SELECT * FROM movies 
            WHERE genre = :genre 
            AND id != :current_id 
            ORDER BY rating DESC, created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':genre', $genre, PDO::PARAM_STR);
        $stmt->bindValue(':current_id', $currentMovieId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get top rated movies
 */
function getTopRated($pdo, $limit = 10) {
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM movies 
            WHERE rating >= 8.0 
            ORDER BY rating DESC, created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get recently added movies
 */
function getRecentlyAdded($pdo, $limit = 5) {
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM movies 
            ORDER BY created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get all genres
 */
function getAllGenres($pdo) {
    try {
        $stmt = $pdo->query("SELECT DISTINCT genre FROM movies ORDER BY genre ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Validate movie data
 */
function validateMovieData($data) {
    $errors = [];
    
    if (empty($data['title'])) {
        $errors[] = "Title is required";
    }
    
    if (empty($data['genre'])) {
        $errors[] = "Genre is required";
    }
    
    if (empty($data['release_year']) || !is_numeric($data['release_year'])) {
        $errors[] = "Valid release year is required";
    } elseif ($data['release_year'] < 1900 || $data['release_year'] > date('Y') + 5) {
        $errors[] = "Release year must be between 1900 and " . (date('Y') + 5);
    }
    
    if (empty($data['rating']) || !is_numeric($data['rating'])) {
        $errors[] = "Valid rating is required";
    } elseif ($data['rating'] < 0 || $data['rating'] > 10) {
        $errors[] = "Rating must be between 0 and 10";
    }
    
    if (empty($data['description'])) {
        $errors[] = "Description is required";
    }
    
    return $errors;
}

/**
 * Format rating with color
 */
function formatRating($rating) {
    $class = 'rating-medium';
    if ($rating >= 8.0) {
        $class = 'rating-high';
    } elseif ($rating < 6.0) {
        $class = 'rating-low';
    }
    return "<span class='rating $class'>" . number_format($rating, 1) . "</span>";
}

<?php
$pageTitle = 'Movie Details';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$movieId = $_GET['id'] ?? 0;

// Fetch movie data
try {
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $movieId]);
    $movie = $stmt->fetch();
    
    if (!$movie) {
        redirectTo('index.php');
    }
} catch (PDOException $e) {
    redirectTo('index.php');
}

// Get recommendations
$recommendations = getRecommendations($pdo, $movieId, $movie['genre'], 4);

$pageTitle = $movie['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="movie-detail">
        <div class="movie-detail-content">
            <div class="movie-detail-poster">
                <img src="../assets/posters/<?php echo sanitize($movie['poster']); ?>" 
                     alt="<?php echo sanitize($movie['title']); ?>"
                     onerror="this.src='../assets/posters/default.jpg'">
            </div>
            
            <div class="movie-detail-info">
                <h1><?php echo sanitize($movie['title']); ?></h1>
                
                <div class="movie-detail-meta">
                    <span class="genre-badge"><?php echo sanitize($movie['genre']); ?></span>
                    <span class="year-badge"><?php echo $movie['release_year']; ?></span>
                    <span class="rating-badge"><?php echo formatRating($movie['rating']); ?></span>
                </div>
                
                <div class="movie-description">
                    <h2>📝 Synopsis</h2>
                    <p><?php echo nl2br(sanitize($movie['description'])); ?></p>
                </div>
                
                <div class="movie-stats">
                    <div class="stat">
                        <span class="stat-label">Added</span>
                        <span class="stat-value"><?php echo date('M d, Y', strtotime($movie['created_at'])); ?></span>
                    </div>
                </div>
                
                <?php if (isAdmin()): ?>
                    <div class="movie-actions">
                        <a href="edit.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary">✏️ Edit Movie</a>
                        <button 
                            onclick="deleteMovie(<?php echo $movie['id']; ?>, '<?php echo sanitize($movie['title']); ?>')" 
                            class="btn btn-danger">
                            🗑️ Delete Movie
                        </button>
                    </div>
                    
                    <!-- Hidden delete form -->
                    <form id="deleteForm" method="POST" action="delete.php" style="display: none;">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="id" id="deleteId">
                    </form>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recommendations Section -->
        <?php if (count($recommendations) > 0): ?>
            <div class="recommendations-section">
                <h2>🎯 Recommended for You</h2>
                <p class="recommendations-subtitle">Based on genre: <?php echo sanitize($movie['genre']); ?></p>
                
                <div class="movie-grid">
                    <?php foreach ($recommendations as $rec): ?>
                        <div class="movie-card">
                            <div class="movie-poster">
                                <img src="../assets/posters/<?php echo sanitize($rec['poster']); ?>" 
                                     alt="<?php echo sanitize($rec['title']); ?>"
                                     onerror="this.src='../assets/posters/default.jpg'">
                                <div class="movie-overlay">
                                    <a href="movie.php?id=<?php echo $rec['id']; ?>" class="btn btn-primary">View Details</a>
                                </div>
                            </div>
                            <div class="movie-info">
                                <h3><?php echo sanitize($rec['title']); ?></h3>
                                <div class="movie-meta">
                                    <span class="genre"><?php echo sanitize($rec['genre']); ?></span>
                                    <span class="year"><?php echo $rec['release_year']; ?></span>
                                    <?php echo formatRating($rec['rating']); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

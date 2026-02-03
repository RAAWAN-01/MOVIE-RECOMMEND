<?php
$pageTitle = 'Recommend Me a Movie';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../includes/header.php';

$recommendedMovie = null;
$selectedGenre = $_GET['genre'] ?? '';

// Handle recommendation request
if ($selectedGenre) {
    try {
        // Get a random movie from the selected genre
        // ORDER BY RAND() is efficient enough for 50 items
        $stmt = $pdo->prepare("SELECT * FROM movies WHERE genre = :genre ORDER BY RAND() LIMIT 1");
        $stmt->execute([':genre' => $selectedGenre]);
        $recommendedMovie = $stmt->fetch();
    } catch (PDOException $e) {
        $error = "Error fetching recommendation.";
    }
}
?>

<div class="container">
    <div class="hero">
        <h1>✨ Discover Your Next Favorite</h1>
        <p>Select a genre and let fate decide what you watch tonight!</p>
    </div>

    <!-- Genre Selection -->
    <div class="recommendation-controls" style="text-align: center; margin-bottom: 3rem;">
        <form method="GET" action="recommend.php" id="recommendForm">
            <div class="genre-filters" style="justify-content: center; gap: 1rem;">
                <?php 
                $genres = ['Action', 'Comedy', 'Drama', 'Sci-Fi', 'Romance'];
                foreach ($genres as $genre): 
                    $isActive = ($selectedGenre === $genre) ? 'active' : '';
                ?>
                    <button type="submit" name="genre" value="<?php echo $genre; ?>" class="genre-btn <?php echo $isActive; ?>">
                        <?php echo $genre; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </form>
    </div>

    <!-- Recommendation Display -->
    <?php if ($selectedGenre && !$recommendedMovie): ?>
        <div class="no-results">
            <p>No movies found in this genre yet!</p>
        </div>
    <?php elseif ($recommendedMovie): ?>
        <div class="movie-detail-content" style="max-width: 900px; margin: 0 auto; background: var(--bg-card); padding: 2rem; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
            <div class="movie-detail-poster">
                <img src="../assets/posters/<?php echo htmlspecialchars($recommendedMovie['poster']); ?>" 
                     alt="<?php echo htmlspecialchars($recommendedMovie['title']); ?>"
                     onerror="this.src='../assets/posters/default.jpg'">
            </div>
            
            <div class="movie-detail-info">
                <div style="margin-bottom: 1rem;">
                    <span class="badge" style="background: var(--accent); font-size: 0.9rem;">✨ Top Pick For You</span>
                </div>
                
                <h1><?php echo htmlspecialchars($recommendedMovie['title']); ?></h1>
                
                <div class="movie-detail-meta">
                    <span class="genre-badge"><?php echo htmlspecialchars($recommendedMovie['genre']); ?></span>
                    <span class="year-badge"><?php echo htmlspecialchars($recommendedMovie['release_year']); ?></span>
                    <span class="rating-badge" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
                        ★ <?php echo htmlspecialchars($recommendedMovie['rating']); ?>
                    </span>
                </div>
                
                <div class="movie-description">
                    <p style="font-size: 1.1rem;"><?php echo htmlspecialchars($recommendedMovie['description']); ?></p>
                </div>
                
                <div class="movie-actions" style="margin-top: 2rem;">
                    <a href="movie.php?id=<?php echo $recommendedMovie['id']; ?>" class="btn btn-primary">View Details</a>
                    <a href="recommend.php?genre=<?php echo urlencode($selectedGenre); ?>" class="btn btn-secondary">
                        🔄 Spin Again
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Initial State / Empty State -->
        <div style="text-align: center; color: var(--text-3); padding: 3rem;">
            <p style="font-size: 1.2rem;">👆 Pick a genre above to get started!</p>
        </div>
    <?php endif; ?>
</div>

<script>
// Prevent form resubmission on page refresh (optional UX improvement)
if ( window.history.replaceState ) {
    window.history.replaceState( null, null, window.location.href );
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

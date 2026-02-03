<?php
$pageTitle = 'Home';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Get top rated movies (Top 5)
$topRated = getTopRated($pdo, 5);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <!-- Hero Section -->
    <section class="hero">
        <h1>🎬 Discover Amazing Movies</h1>
        <p>Explore our curated collection of top-rated masterpieces.</p>
    </section>
    
    <!-- Top Rated Section -->
    <?php if (count($topRated) > 0): ?>
    <section class="section">
        <h2 class="section-title">⭐ Top Rated Movies</h2>
        <div class="movie-grid">
            <?php foreach ($topRated as $movie): ?>
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="../assets/posters/<?php echo sanitize($movie['poster']); ?>" 
                             alt="<?php echo sanitize($movie['title']); ?>"
                             onerror="this.src='../assets/posters/default.jpg'">
                        <div class="movie-overlay">
                            <a href="movie.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3><?php echo sanitize($movie['title']); ?></h3>
                        <div class="movie-meta">
                            <span class="genre"><?php echo sanitize($movie['genre']); ?></span>
                            <span class="year"><?php echo $movie['release_year']; ?></span>
                            <?php echo formatRating($movie['rating']); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Recommendation Call to Action -->
    <section class="section">
        <div class="recommendation-cta" style="
            background: linear-gradient(135deg, var(--bg-card) 0%, rgba(99, 102, 241, 0.1) 100%);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 4rem 2rem;
            text-align: center;
            margin-top: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        ">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">🤔 Can't Decide What to Watch?</h2>
            <p style="color: var(--text-2); font-size: 1.2rem; margin-bottom: 2.5rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Don't waste time scrolling. Select your mood and let our recommendation engine pick the perfect movie for you instantly.
            </p>
            <a href="recommend.php" class="btn btn-primary" style="
                font-size: 1.2rem; 
                padding: 1rem 3rem;
                background: var(--accent);
                box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
            ">
                ✨ Recommend Me a Movie
            </a>
        </div>
    </section>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

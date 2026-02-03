<?php
$pageTitle = 'Edit Movie';
require_once __DIR__ . '/../includes/auth.php';

// Require admin access
requireAdmin();

$errors = [];
$success = '';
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Verify CSRF token
    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'genre' => trim($_POST['genre'] ?? ''),
            'release_year' => trim($_POST['release_year'] ?? ''),
            'rating' => trim($_POST['rating'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'poster' => $movie['poster'], // Default to existing poster
        ];
        
        // Handle File Upload
        if (isset($_FILES['poster_file']) && $_FILES['poster_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['poster_file']['tmp_name'];
            $fileName = $_FILES['poster_file']['name'];
            $fileSize = $_FILES['poster_file']['size'];
            $fileType = $_FILES['poster_file']['type'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));

            $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg', 'webp');
            
            if (in_array($fileExtension, $allowedfileExtensions)) {
                // Sanitize filename
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $uploadFileDir = __DIR__ . '/../assets/posters/';
                $dest_path = $uploadFileDir . $newFileName;

                if(move_uploaded_file($fileTmpPath, $dest_path)) {
                    $data['poster'] = $newFileName;
                } else {
                    $errors[] = 'There was some error moving the file to upload directory.';
                }
            } else {
                $errors[] = 'Upload failed. Allowed file types: ' . implode(',', $allowedfileExtensions);
            }
        } elseif (!empty($_POST['poster_url']) && $_POST['poster_url'] !== $movie['poster']) {
             // Allow manual override if typed specifically
             $data['poster'] = trim($_POST['poster_url']);
        }
        
        // Validate data
        $validationErrors = validateMovieData($data);
        $errors = array_merge($errors, $validationErrors);
        
        if (empty($errors)) {
            try {
                // Update movie using prepared statement
                $stmt = $pdo->prepare("
                    UPDATE movies 
                    SET title = :title, 
                        genre = :genre, 
                        release_year = :release_year, 
                        rating = :rating, 
                        description = :description, 
                        poster = :poster
                    WHERE id = :id
                ");
                
                $stmt->execute([
                    ':title' => $data['title'],
                    ':genre' => $data['genre'],
                    ':release_year' => $data['release_year'],
                    ':rating' => $data['rating'],
                    ':description' => $data['description'],
                    ':poster' => $data['poster'],
                    ':id' => $movieId,
                ]);
                
                $success = 'Movie updated successfully!';
                
                // Refresh movie data
                $movie = array_merge($movie, $data);
            } catch (PDOException $e) {
                $errors[] = 'Error updating movie: ' . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h1>✏️ Edit Movie</h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo sanitize($success); ?>
                <a href="movie.php?id=<?php echo $movieId; ?>">View movie</a>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo sanitize($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="movie-form" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="title">Movie Title <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    required
                    value="<?php echo sanitize($movie['title']); ?>"
                >
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="genre">Genre <span class="required">*</span></label>
                    <select id="genre" name="genre" required>
                        <option value="">Select a genre</option>
                        <?php 
                        $genreOptions = ['Action', 'Comedy', 'Drama', 'Sci-Fi', 'Romance', 'Horror', 'Thriller'];
                        foreach ($genreOptions as $option): 
                        ?>
                            <option value="<?php echo $option; ?>" <?php echo $movie['genre'] === $option ? 'selected' : ''; ?>>
                                <?php echo $option; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="release_year">Release Year <span class="required">*</span></label>
                    <input 
                        type="number" 
                        id="release_year" 
                        name="release_year" 
                        required
                        min="1900" 
                        max="<?php echo date('Y') + 5; ?>"
                        value="<?php echo $movie['release_year']; ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="rating">Rating (0-10) <span class="required">*</span></label>
                    <input 
                        type="number" 
                        id="rating" 
                        name="rating" 
                        required
                        min="0" 
                        max="10" 
                        step="0.1"
                        value="<?php echo $movie['rating']; ?>"
                    >
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description <span class="required">*</span></label>
                <textarea 
                    id="description" 
                    name="description" 
                    required
                    rows="5"
                ><?php echo sanitize($movie['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Current Poster</label>
                <div style="margin-bottom: 10px;">
                    <img src="../assets/posters/<?php echo sanitize($movie['poster']); ?>" alt="Current Poster" style="height: 100px; border-radius: 6px;" onerror="this.src='../assets/posters/default.jpg'">
                </div>
                
                <label for="poster_file">Upload New Poster</label>
                <input 
                    type="file" 
                    id="poster_file" 
                    name="poster_file" 
                    accept="image/*"
                >
                <small>Or update filename manually:</small>
                <input 
                    type="text" 
                    id="poster_url" 
                    name="poster_url" 
                    value="<?php echo sanitize($movie['poster']); ?>"
                >
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Movie</button>
                <a href="movie.php?id=<?php echo $movieId; ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
$pageTitle = 'Add Movie';
require_once __DIR__ . '/../includes/auth.php';

// Require admin access
requireAdmin();

$errors = [];
$success = '';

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
            'poster' => 'default.jpg',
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
        } elseif (!empty($_POST['poster_url'])) { 
            // Allow manual text input as backup
             $data['poster'] = trim($_POST['poster_url']);
        }
        
        // Validate data
        $validationErrors = validateMovieData($data);
        $errors = array_merge($errors, $validationErrors);
        
        if (empty($errors)) {
            try {
                // Insert movie using prepared statement
                $stmt = $pdo->prepare("
                    INSERT INTO movies (title, genre, release_year, rating, description, poster)
                    VALUES (:title, :genre, :release_year, :rating, :description, :poster)
                ");
                
                $stmt->execute([
                    ':title' => $data['title'],
                    ':genre' => $data['genre'],
                    ':release_year' => $data['release_year'],
                    ':rating' => $data['rating'],
                    ':description' => $data['description'],
                    ':poster' => $data['poster'],
                ]);
                
                $success = 'Movie added successfully!';
                
                // Clear form
                $data = [
                    'title' => '',
                    'genre' => '',
                    'release_year' => '',
                    'rating' => '',
                    'description' => '',
                    'poster' => 'default.jpg',
                ];
            } catch (PDOException $e) {
                $errors[] = 'Error adding movie: ' . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h1>➕ Add New Movie</h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo sanitize($success); ?>
                <a href="index.php">View all movies</a>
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
        
        <form method="POST" action="" class="movie-form" id="addMovieForm" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="title">Movie Title <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    required
                    value="<?php echo isset($data['title']) ? sanitize($data['title']) : ''; ?>"
                    placeholder="Enter movie title"
                >
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="genre">Genre <span class="required">*</span></label>
                    <select id="genre" name="genre" required>
                        <option value="">Select a genre</option>
                        <option value="Action" <?php echo (isset($data['genre']) && $data['genre'] === 'Action') ? 'selected' : ''; ?>>Action</option>
                        <option value="Comedy" <?php echo (isset($data['genre']) && $data['genre'] === 'Comedy') ? 'selected' : ''; ?>>Comedy</option>
                        <option value="Drama" <?php echo (isset($data['genre']) && $data['genre'] === 'Drama') ? 'selected' : ''; ?>>Drama</option>
                        <option value="Sci-Fi" <?php echo (isset($data['genre']) && $data['genre'] === 'Sci-Fi') ? 'selected' : ''; ?>>Sci-Fi</option>
                        <option value="Romance" <?php echo (isset($data['genre']) && $data['genre'] === 'Romance') ? 'selected' : ''; ?>>Romance</option>
                        <option value="Horror" <?php echo (isset($data['genre']) && $data['genre'] === 'Horror') ? 'selected' : ''; ?>>Horror</option>
                        <option value="Thriller" <?php echo (isset($data['genre']) && $data['genre'] === 'Thriller') ? 'selected' : ''; ?>>Thriller</option>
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
                        value="<?php echo isset($data['release_year']) ? sanitize($data['release_year']) : ''; ?>"
                        placeholder="e.g., 2024"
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
                        value="<?php echo isset($data['rating']) ? sanitize($data['rating']) : ''; ?>"
                        placeholder="e.g., 8.5"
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
                    placeholder="Enter movie description"
                ><?php echo isset($data['description']) ? sanitize($data['description']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="poster_file">Upload Poster Image</label>
                <input 
                    type="file" 
                    id="poster_file" 
                    name="poster_file" 
                    accept="image/*"
                >
                <small>Or enter filename manually:</small>
                <input 
                    type="text" 
                    id="poster_url" 
                    name="poster_url" 
                    value="<?php echo isset($data['poster']) && $data['poster'] !== 'default.jpg' ? sanitize($data['poster']) : ''; ?>"
                    placeholder="Existing filename (e.g. movie.jpg)"
                >
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Movie</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

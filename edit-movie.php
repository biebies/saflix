<?php
require_once 'config.php';
checkLogin();

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$movie_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get movie data
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = :id AND user_id = :user_id");
$stmt->execute([':id' => $movie_id, ':user_id' => $user_id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film/Series - Movie Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar" id="navbar">
        <a href="dashboard.php" class="logo">Bie's Film Archive</a>
        <nav>
            <a href="dashboard.php">Cinema Log</a>
            <a href="archive.php">The Archive</a>
            <a href="watchlist.php">On Deck</a>
            <a href="add-movie.php">Rate Screening</a>
            <a href="logout.php">Logout</a>
        </nav>
    </nav>

    <div class="container">
        <div class="form-container">
            <h1>Revise Screening</h1>
            
            <form action="proses-edit-movie.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="movie_id" value="<?php echo $movie['id']; ?>">
                <input type="hidden" name="old_poster" value="<?php echo $movie['poster']; ?>">
                
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($movie['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Type *</label>
                    <select name="type" required>
                        <option value="">What's the type?...</option>
                        <option value="movie" <?php echo $movie['type'] == 'movie' ? 'selected' : ''; ?>>Movie</option>
                        <option value="series" <?php echo $movie['type'] == 'series' ? 'selected' : ''; ?>>Series</option>
                    </select>
                </div>

                <?php if ($movie['poster']): ?>
                    <div class="form-group">
                        <label>Current Poster</label>
                        <img src="assets/uploads/<?php echo $movie['poster']; ?>" style="max-width: 200px; border-radius: 8px; margin-bottom: 10px;">
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Replace Poster (Opsional)</label>
                    <input type="file" name="poster" accept="image/*">
                    <small style="color: #888;">Format: JPG, PNG (Max 2MB). Leave blank to keep the existing selection..</small>
                </div>

                <div class="form-group">
                    <label>Star (1-5) *</label>
                    <select name="rating_stars" required>
                        <option value="">Choose the Star...</option>
                        <option value="1" <?php echo $movie['rating_stars'] == 1 ? 'selected' : ''; ?>>★☆☆☆☆ (1 Bintang)</option>
                        <option value="2" <?php echo $movie['rating_stars'] == 2 ? 'selected' : ''; ?>>★★☆☆☆ (2 Bintang)</option>
                        <option value="3" <?php echo $movie['rating_stars'] == 3 ? 'selected' : ''; ?>>★★★☆☆ (3 Bintang)</option>
                        <option value="4" <?php echo $movie['rating_stars'] == 4 ? 'selected' : ''; ?>>★★★★☆ (4 Bintang)</option>
                        <option value="5" <?php echo $movie['rating_stars'] == 5 ? 'selected' : ''; ?>>★★★★★ (5 Bintang)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Score (0-10) *</label>
                    <input type="number" name="rating" min="0" max="10" step="0.1" value="<?php echo $movie['rating']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Genre *</label>
                    <input type="text" name="genre" placeholder="ex: Action, Drama, Romance" value="<?php echo htmlspecialchars($movie['genre']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Country *</label>
                    <select name="country" required>
                        <option value="">what's the Country?...</option>
                        <option value="Korea Selatan" <?php echo $movie['country'] == 'Korea Selatan' ? 'selected' : ''; ?>>Korea Selatan</option>
                        <option value="Jepang" <?php echo $movie['country'] == 'Jepang' ? 'selected' : ''; ?>>Jepang</option>
                        <option value="China" <?php echo $movie['country'] == 'China' ? 'selected' : ''; ?>>China</option>
                        <option value="Thailand" <?php echo $movie['country'] == 'Thailand' ? 'selected' : ''; ?>>Thailand</option>
                        <option value="Amerika" <?php echo $movie['country'] == 'Amerika' ? 'selected' : ''; ?>>Amerika</option>
                        <option value="Indonesia" <?php echo $movie['country'] == 'Indonesia' ? 'selected' : ''; ?>>Indonesia</option>
                        <option value="Inggris" <?php echo $movie['country'] == 'Inggris' ? 'selected' : ''; ?>>Inggris</option>
                        <option value="Filipina" <?php echo $movie['country'] == 'Filipina' ? 'selected' : ''; ?>>Filipina</option>
                        <option value="Taiwan" <?php echo $movie['country'] == 'Taiwan' ? 'selected' : ''; ?>>Taiwan</option>
                        <option value="Hongkong" <?php echo $movie['country'] == 'Hongkong' ? 'selected' : ''; ?>>Hongkong</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Release Date *</label>
                    <input type="date" name="release_date" value="<?php echo $movie['release_date']; ?>" required>
                </div>

                <div class="form-group">
                    <label>episode</label>
                    <input type="number" name="episodes" value="<?php echo $movie['episodes']; ?>" require>
                </div>

                <div class="form-group">
                    <label>Your Thoughts</label>
                    <textarea name="comment" rows="3" placeholder="What did you think about this ?...."><?php echo htmlspecialchars($movie['comment']); ?></textarea>
                </div>

                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="dashboard.php" style="display: inline-block; margin-top: 15px; color: #888; text-decoration: none;">← Back</a>
            </form>
        </div>
    </div>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
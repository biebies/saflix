<?php
require_once 'config.php';
checkLogin();

if (!isset($_GET['id'])) {
    header('Location: watchlist.php');
    exit();
}

$watchlist_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get watchlist data
$stmt = $pdo->prepare("SELECT * FROM watchlist WHERE id = :id AND user_id = :user_id");
$stmt->execute([':id' => $watchlist_id, ':user_id' => $user_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header('Location: watchlist.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Watchlist - Movie Tracker</title>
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
            <h1>Manage Watchlist</h1>
            
            <form action="proses-edit-watchlist.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="watchlist_id" value="<?php echo $item['id']; ?>">
                <input type="hidden" name="old_poster" value="<?php echo $item['poster']; ?>">
                
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Type *</label>
                    <select name="type" required>
                        <option value="">What's the type?...</option>
                        <option value="movie" <?php echo $item['type'] == 'movie' ? 'selected' : ''; ?>>Movie</option>
                        <option value="series" <?php echo $item['type'] == 'series' ? 'selected' : ''; ?>>Series</option>
                    </select>
                </div>

                <?php if ($item['poster']): ?>
                    <div class="form-group">
                        <label>Current Poster</label>
                        <img src="images/<?php echo $item['poster']; ?>" style="max-width: 200px; border-radius: 8px; margin-bottom: 10px;">
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Replace Poster (Opsional)</label>
                    <input type="file" name="poster" accept="image/*">
                    <small style="color: #888;">Format: JPG, PNG (Max 2MB). Leave blank to keep the existing selection.</small>
                </div>

                <div class="form-group">
                    <label>Genre *</label>
                    <input type="text" name="genre" placeholder="ex: Action, Drama, Romance" value="<?php echo htmlspecialchars($item['genre']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Country *</label>
                    <select name="country" required>
                        <option value="">What's the country?...</option>
                        <option value="Korea Selatan" <?php echo $item['country'] == 'Korea Selatan' ? 'selected' : ''; ?>>Korea Selatan</option>
                        <option value="Jepang" <?php echo $item['country'] == 'Jepang' ? 'selected' : ''; ?>>Jepang</option>
                        <option value="China" <?php echo $item['country'] == 'China' ? 'selected' : ''; ?>>China</option>
                        <option value="Thailand" <?php echo $item['country'] == 'Thailand' ? 'selected' : ''; ?>>Thailand</option>
                        <option value="Amerika" <?php echo $item['country'] == 'Amerika' ? 'selected' : ''; ?>>Amerika</option>
                        <option value="Indonesia" <?php echo $item['country'] == 'Indonesia' ? 'selected' : ''; ?>>Indonesia</option>
                        <option value="Inggris" <?php echo $item['country'] == 'Inggris' ? 'selected' : ''; ?>>Inggris</option>
                        <option value="Filipina" <?php echo $item['country'] == 'Filipina' ? 'selected' : ''; ?>>Filipina</option>
                        <option value="Taiwan" <?php echo $item['country'] == 'Taiwan' ? 'selected' : ''; ?>>Taiwan</option>
                        <option value="Hongkong" <?php echo $item['country'] == 'Hongkong' ? 'selected' : ''; ?>>Hongkong</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Release Date</label>
                    <input type="date" name="release_date" value="<?php echo $item['release_date']; ?>">
                </div>

                <button type="submit" class="btn-primary">Update Watchlist</button>
                <a href="watchlist.php" style="display: inline-block; margin-top: 15px; color: #888; text-decoration: none;">← Back</a>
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
<?php
require_once 'config.php';
checkLogin();

if (!isset($_GET['id'])) {
    header('Location: watchlist.php');
    exit();
}

$watchlist_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get watchlist item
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
    <title>Rating Film - Movie Tracker</title>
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
            <h1>Log a New Screening: <?php echo htmlspecialchars($item['title']); ?></h1>
            
            <form action="process-rating.php" method="POST">
                <input type="hidden" name="watchlist_id" value="<?php echo $item['id']; ?>">
                <input type="hidden" name="title" value="<?php echo htmlspecialchars($item['title']); ?>">
                <input type="hidden" name="poster" value="<?php echo htmlspecialchars($item['poster']); ?>">
                <input type="hidden" name="genre" value="<?php echo htmlspecialchars($item['genre']); ?>">
                <input type="hidden" name="country" value="<?php echo htmlspecialchars($item['country']); ?>">
                <input type="hidden" name="type" value="<?php echo $item['type']; ?>">
                <input type="hidden" name="release_date" value="<?php echo $item['release_date']; ?>">

                <div class="form-group">
                    <label>Star (1-5) *</label>
                    <select name="rating_stars" required>
                        <option value="">Pilih rating...</option>
                        <option value="1">★☆☆☆☆ (1 Bintang)</option>
                        <option value="2">★★☆☆☆ (2 Bintang)</option>
                        <option value="3">★★★☆☆ (3 Bintang)</option>
                        <option value="4">★★★★☆ (4 Bintang)</option>
                        <option value="5">★★★★★ (5 Bintang)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Score (0-10) *</label>
                    <input type="number" name="rating" min="0" max="10" step="0.1" required>
                </div>

                <div class="form-group">
                    <label>episode</label>
                    <input type="number" name="episodes" require>
                </div>

                <div class="form-group">
                    <label>Your Thoughts</label>
                    <textarea name="comment" rows="3" placeholder="PWhat did you think about this ?...."></textarea>
                </div>

                <button type="submit" class="btn-primary">Lock the Score & Display on Dashboard</button>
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
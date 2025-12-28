<?php
require_once 'config.php';
checkLogin();

$user_id = $_SESSION['user_id'];

// Get search and filter parameters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$genre_filter = isset($_GET['genre']) ? $_GET['genre'] : '';
$country_filter = isset($_GET['country']) ? $_GET['country'] : '';
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';

// Build query
$query = "SELECT * FROM movies WHERE user_id = :user_id AND is_new = 1";
$params = [':user_id' => $user_id];

if ($search) {
    $query .= " AND title LIKE :search";
    $params[':search'] = "%$search%";
}

if ($genre_filter) {
    $query .= " AND genre LIKE :genre";
    $params[':genre'] = "%$genre_filter%";
}

if ($country_filter) {
    $query .= " AND country = :country";
    $params[':country'] = $country_filter;
}

if ($type_filter) {
    $query .= " AND type = :type";
    $params[':type'] = $type_filter;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all genres and countries for filter
$genres_stmt = $pdo->prepare("SELECT DISTINCT genre FROM movies WHERE user_id = :user_id AND is_new = 1");
$genres_stmt->execute([':user_id' => $user_id]);
$genres = $genres_stmt->fetchAll(PDO::FETCH_COLUMN);

$countries_stmt = $pdo->prepare("SELECT DISTINCT country FROM movies WHERE user_id = :user_id AND is_new = 1");
$countries_stmt->execute([':user_id' => $user_id]);
$countries = $countries_stmt->fetchAll(PDO::FETCH_COLUMN);

$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Movie Tracker</title>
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
        <div class="dashboard-header">
            <h1>Fresh on Screen</h1>
            <a href="add-movie.php" class="btn-add">+ Rate Screening</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="search-section">
            <form method="GET" style="display: contents;">
                <input type="text" name="search" placeholder="Find your next watch…" value="<?php echo htmlspecialchars($search); ?>">
                
                <select name="country">
                    <option value="">What's the country?....</option>
                    <?php foreach ($countries as $country): ?>
                        <option value="<?php echo htmlspecialchars($country); ?>" <?php echo $country_filter == $country ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($country); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <select name="type">
                    <option value="">What's the type?....</option>
                    <option value="movie" <?php echo $type_filter == 'movie' ? 'selected' : ''; ?>>Movie</option>
                    <option value="series" <?php echo $type_filter == 'series' ? 'selected' : ''; ?>>Series</option>
                </select>
                
                <button type="submit" class="btn-primary" style="width: auto; padding: 12px 30px;">Find...</button>
            </form>
        </div>

        <div class="movie-grid">
            <?php foreach ($movies as $movie): ?>
                <div class="movie-card">
                    <div class="movie-actions">
                        <a href="edit-movie.php?id=<?php echo $movie['id']; ?>" class="btn-edit">Edit</a>
                        <button onclick="confirmDelete(<?php echo $movie['id']; ?>, 'movie')" class="btn-delete">Delete</button>
                    </div>
                    <img src="<?php echo $movie['poster'] ? 'images/' . $movie['poster'] : 'images/placeholder.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                         class="movie-poster">
                    <div class="movie-info">
                        <div class="movie-title"><?php echo htmlspecialchars($movie['title']); ?></div>
                        
                        <div class="movie-rating">
                            <span class="stars">
                                <?php 
                                for ($i = 0; $i < $movie['rating_stars']; $i++) {
                                    echo '★';
                                }
                                for ($i = $movie['rating_stars']; $i < 5; $i++) {
                                    echo '☆';
                                }
                                ?>
                            </span>
                            <span class="rating-number"><?php echo $movie['rating']; ?>/10</span>
                        </div>
                        
                        <div class="movie-meta">
                         <?php echo ucfirst($movie['type']); ?> • 
                         <?php echo $movie['country']; ?> • 
                         <?php echo date('Y', strtotime($movie['release_date'])); ?>
                         • <?php echo $movie['episodes']; ?> Episodes
                        </div>
                        
                        <div class="movie-genre"><?php echo htmlspecialchars($movie['genre']); ?></div>
                        
                        <?php if ($movie['comment']): ?>
                            <div class="movie-comment">"<?php echo htmlspecialchars($movie['comment']); ?>"</div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($movies)): ?>
            <div style="text-align: center; padding: 50px; color: #888;">
                <p>No recent screenings yet. Start your cinematic journey.!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h2>Remove from Archive</h2>
            <p>Once removed, this title will be gone for good. Continue?</p>
            <div class="modal-buttons">
                <button class="btn-confirm" onclick="executeDelete()">Yap!</button>
                <button class="btn-cancel" onclick="closeModal()">NoNo AhAh</button>
            </div>
        </div>
    </div>

    <script>
        let deleteId = null;
        let deleteType = null;

        function confirmDelete(id, type) {
            deleteId = id;
            deleteType = type;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteId = null;
            deleteType = null;
        }

        function executeDelete() {
            if (deleteId && deleteType) {
                window.location.href = `delete-movie.php?id=${deleteId}`;
            }
        }

        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target == modal) {
                closeModal();
            }
        }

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
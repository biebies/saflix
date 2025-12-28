<?php
require_once 'config.php';
checkLogin();

$user_id = $_SESSION['user_id'];
$selected_country = isset($_GET['country']) ? $_GET['country'] : '';

// Get all countries with movie count
$countries_stmt = $pdo->prepare("
    SELECT country, COUNT(*) as count 
    FROM movies 
    WHERE user_id = :user_id 
    GROUP BY country
    ORDER BY country
");
$countries_stmt->execute([':user_id' => $user_id]);
$countries = $countries_stmt->fetchAll(PDO::FETCH_ASSOC);

// Country flags mapping
$country_flags = [
    'Korea Selatan' => '🇰🇷',
    'Korea' => '🇰🇷',
    'Jepang' => '🇯🇵',
    'China' => '🇨🇳',
    'Thailand' => '🇹🇭',
    'Amerika' => '🇺🇸',
    'Indonesia' => '🇮🇩',
    'Inggris' => '🇬🇧',
    'Filipina' => '🇵🇭',
    'Taiwan' => '🇹🇼',
    'Hongkong' => '🇭🇰',
];

// Get movies for selected country
$movies = [];
if ($selected_country) {
    $stmt = $pdo->prepare("
        SELECT * FROM movies 
        WHERE user_id = :user_id AND country = :country 
        ORDER BY created_at DESC
    ");
    $stmt->execute([':user_id' => $user_id, ':country' => $selected_country]);
    $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tontonan - Movie Tracker</title>
    <link rel="stylesheet" href="style.css"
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
            <h1>The Whole Cinema</h1>
        </div>

        <div class="country-section">
            <h2 style="margin-bottom: 30px; color: #8b0000;">Country of Origin</h2>
            <div class="country-grid">
                <?php foreach ($countries as $country): ?>
                    <a href="?country=<?php echo urlencode($country['country']); ?>" class="country-card">
                        <div class="country-flag">
                            <?php echo isset($country_flags[$country['country']]) ? $country_flags[$country['country']] : '🌍'; ?>
                        </div>
                        <div class="country-name"><?php echo htmlspecialchars($country['country']); ?></div>
                        <div style="color: #666; font-size: 12px; margin-top: 5px;">
                            <?php echo $country['count']; ?> film/series
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($selected_country): ?>
            <div style="margin-top: 50px;">
                <h2 style="margin-bottom: 30px; color: #8b0000;">
                    Film dari <?php echo htmlspecialchars($selected_country); ?>
                    <a href="archive.php" style="font-size: 14px; color: #666; margin-left: 15px; text-decoration: none;">← Back</a>
                </h2>
                
                <div class="movie-grid">
                    <?php foreach ($movies as $movie): ?>
                        <div class="movie-card">
                            <div class="movie-actions">
                                <a href="edit-movie.php?id=<?php echo $movie['id']; ?>" class="btn-edit">Edit</a>
                                <button onclick="confirmDelete(<?php echo $movie['id']; ?>)" class="btn-delete">Delete</button>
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
                                 <?php if($movie['type'] == 'series' && !empty($movie['episodes'])): ?>
                                 • <?php echo $movie['episodes']; ?> Episode
                                 <?php endif; ?>
                                </div>
                                
                                <div class="movie-genre"><?php echo htmlspecialchars($movie['genre']); ?></div>
                                
                                <?php if ($movie['comment']): ?>
                                    <div class="movie-comment">"<?php echo htmlspecialchars($movie['comment']); ?>"</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (empty($countries)): ?>
            <div style="text-align: center; padding: 50px; color: #888;">
                <p>The screen is still empty. Begin with your first movie or series!</p>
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

        function confirmDelete(id) {
            deleteId = id;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteId = null;
        }

        function executeDelete() {
            if (deleteId) {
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
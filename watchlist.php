<?php
require_once 'config.php';
checkLogin();

$user_id = $_SESSION['user_id'];

// Get all watchlist items
$stmt = $pdo->prepare("SELECT * FROM watchlist WHERE user_id = :user_id AND is_watched = 0 ORDER BY created_at DESC");
$stmt->execute([':user_id' => $user_id]);
$watchlist = $stmt->fetchAll(PDO::FETCH_ASSOC);

$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watchlist - Movie Tracker</title>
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
            <h1>On Deck</h1>
            <a href="add-watchlist.php" class="btn-add">+ Save to Watchlistt</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (empty($watchlist)): ?>
            <div style="text-align: center; padding: 50px; color: #888;">
                <p>The watchlist is still empty. Let your next screening begin!</p>
            </div>
        <?php else: ?>
            <?php foreach ($watchlist as $item): ?>
                <div class="watchlist-item">
                    <img src="<?php echo $item['poster'] ? 'images/' . $item['poster'] : 'images/placeholder.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($item['title']); ?>" 
                         class="watchlist-poster">
                    
                    <div class="watchlist-info">
                        <div class="watchlist-title"><?php echo htmlspecialchars($item['title']); ?></div>
                        <div class="watchlist-meta">
                            <?php echo ucfirst($item['type']); ?> • 
                            <?php echo $item['country']; ?> • 
                            <?php echo $item['genre']; ?>
                        </div>
                        <?php if ($item['release_date']): ?>
                            <div class="watchlist-meta">
                                Rilis: <?php echo date('d M Y', strtotime($item['release_date'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="watchlist-actions">
                        <form action="proses-watchlist.php" method="POST" style="margin: 0;">
                            <input type="hidden" name="watchlist_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn-watched">Screening complete?</button>
                        </form>
                        <a href="edit-watchlist.php?id=<?php echo $item['id']; ?>" class="btn-edit-watchlist">Edit</a>
                        <button onclick="confirmDeleteWatchlist(<?php echo $item['id']; ?>)" class="btn-delete-watchlist">Hapus</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h2>Remove from On Deck</h2>
            <p>Once removed, this title will be gone for good. Continue?</p>
            <div class="modal-buttons">
                <button class="btn-confirm" onclick="executeDeleteWatchlist()">Yap!</button>
                <button class="btn-cancel" onclick="closeModal()">NoNo AhAh</button>
            </div>
        </div>
    </div>

    <script>
        let deleteId = null;

        function confirmDeleteWatchlist(id) {
            deleteId = id;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteId = null;
        }

        function executeDeleteWatchlist() {
            if (deleteId) {
                window.location.href = `delete-watchlist.php?id=${deleteId}`;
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
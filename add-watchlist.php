<?php
require_once 'config.php';
checkLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah ke Watchlist - Movie Tracker</title>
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
            <h1>Queue for Screening</h1>
            
            <form action="proses-add-watchlist.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" required>
                </div>

                <div class="form-group">
                    <label>Type *</label>
                    <select name="type" required>
                        <option value="">what's the type?...</option>
                        <option value="movie">Movie</option>
                        <option value="series">Series</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Poster</label>
                    <input type="file" name="poster" accept="image/*">
                    <small style="color: #888;">Format: JPG, PNG (Max 2MB)</small>
                </div>

                <div class="form-group">
                    <label>Genre *</label>
                    <input type="text" name="genre" placeholder="ex: Action, Drama, Romance" required>
                </div>

                <div class="form-group">
                    <label>Country *</label>
                    <select name="country" required>
                        <option value="">what's the country?...</option>
                        <option value="Korea Selatan">Korea Selatan</option>
                        <option value="Jepang">Jepang</option>
                        <option value="China">China</option>
                        <option value="Thailand">Thailand</option>
                        <option value="Amerika">Amerika</option>
                        <option value="Indonesia">Indonesia</option>
                        <option value="Inggris">Inggris</option>
                        <option value="Filipina">Filipina</option>
                        <option value="Taiwan">Taiwan</option>
                        <option value="Hongkong">Hongkong</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Release Date</label>
                    <input type="date" name="release_date">
                </div>

                <button type="submit" class="btn-primary">Add to Watchlist</button>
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
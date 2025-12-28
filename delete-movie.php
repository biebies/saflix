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

if ($movie) {
    // Delete poster file if exists
    if ($movie['poster'] && file_exists('assets/uploads/' . $movie['poster'])) {
        unlink('assets/uploads/' . $movie['poster']);
    }
    
    // Delete from database
    $delete_stmt = $pdo->prepare("DELETE FROM movies WHERE id = :id AND user_id = :user_id");
    $delete_stmt->execute([':id' => $movie_id, ':user_id' => $user_id]);
    
    $_SESSION['success'] = 'Film/Series berhasil dihapus!';
}

header('Location: dashboard.php');
exit();
?>
<?php
require_once 'config.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $watchlist_id = $_POST['watchlist_id'];
    $title = $_POST['title'];
    $poster = $_POST['poster'];
    $genre = $_POST['genre'];
    $country = $_POST['country'];
    $type = $_POST['type'];
    $release_date = $_POST['release_date'];
    $rating_stars = $_POST['rating_stars'];
    $rating = $_POST['rating'];
    $description = trim($_POST['description']);
    $comment = trim($_POST['comment']);

    // Insert into movies
    $stmt = $pdo->prepare("
        INSERT INTO movies (user_id, title, poster, rating, rating_stars, description, genre, country, type, release_date, comment, is_new)
        VALUES (:user_id, :title, :poster, :rating, :rating_stars, :description, :genre, :country, :type, :release_date, :comment, 1)
    ");
    
    $stmt->execute([
        ':user_id' => $user_id,
        ':title' => $title,
        ':poster' => $poster,
        ':rating' => $rating,
        ':rating_stars' => $rating_stars,
        ':description' => $description,
        ':genre' => $genre,
        ':country' => $country,
        ':type' => $type,
        ':release_date' => $release_date,
        ':comment' => $comment
    ]);

    // Delete from watchlist
    $delete_stmt = $pdo->prepare("DELETE FROM watchlist WHERE id = :id AND user_id = :user_id");
    $delete_stmt->execute([':id' => $watchlist_id, ':user_id' => $user_id]);

    header('Location: dashboard.php');
    exit();
}
?>
<?php
require_once 'config.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $movie_id = $_POST['movie_id'];
    $title = trim($_POST['title']);
    $type = $_POST['type'];
    $rating_stars = $_POST['rating_stars'];
    $rating = $_POST['rating'];
    $genre = trim($_POST['genre']);
    $country = $_POST['country'];
    $release_date = $_POST['release_date'];
    $episodes = trim($_POST['episodes']);
    $comment = trim($_POST['comment']);
    $old_poster = $_POST['old_poster'];

    // Verify ownership
    $check_stmt = $pdo->prepare("SELECT id FROM movies WHERE id = :id AND user_id = :user_id");
    $check_stmt->execute([':id' => $movie_id, ':user_id' => $user_id]);
    if (!$check_stmt->fetch()) {
        header('Location: dashboard.php');
        exit();
    }

    // Handle file upload
    $poster_name = $old_poster;
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['poster']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            if ($_FILES['poster']['size'] < 2097152) { // 2MB max
                $new_filename = uniqid() . '.' . $filetype;
                $upload_path = 'images/' . $new_filename;
                
                if (move_uploaded_file($_FILES['poster']['tmp_name'], $upload_path)) {
                    // Delete old poster if exists
                    if ($old_poster && file_exists('images/' . $old_poster)) {
                        unlink('images/' . $old_poster);
                    }
                    $poster_name = $new_filename;
                }
            }
        }
    }

    // Update movie
    $stmt = $pdo->prepare("
        UPDATE movies SET 
            title = :title,
            poster = :poster,
            rating = :rating,
            rating_stars = :rating_stars,
            episodes = :episodes,
            genre = :genre,
            country = :country,
            type = :type,
            release_date = :release_date,
            comment = :comment
        WHERE id = :id AND user_id = :user_id
    ");
    
    $stmt->execute([
        ':title' => $title,
        ':poster' => $poster_name,
        ':rating' => $rating,
        ':rating_stars' => $rating_stars,
        ':episodes' => $episodes,
        ':genre' => $genre,
        ':country' => $country,
        ':type' => $type,
        ':release_date' => $release_date,
        ':comment' => $comment,
        ':id' => $movie_id,
        ':user_id' => $user_id
    ]);

    $_SESSION['success'] = 'Film/Series berhasil diupdate!';
    header('Location: dashboard.php');
    exit();
}
?>
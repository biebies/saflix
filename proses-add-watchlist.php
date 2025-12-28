<?php
require_once 'config.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $type = $_POST['type'];
    $genre = trim($_POST['genre']);
    $country = $_POST['country'];
    $release_date = $_POST['release_date'] ? $_POST['release_date'] : null;

    // Handle file upload
    $poster_name = null;
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['poster']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            if ($_FILES['poster']['size'] < 2097152) { // 2MB max
                $new_filename = uniqid() . '.' . $filetype;
                $upload_path = 'images/' . $new_filename;
                
                if (move_uploaded_file($_FILES['poster']['tmp_name'], $upload_path)) {
                    $poster_name = $new_filename;
                }
            }
        }
    }

    // Insert to watchlist
    $stmt = $pdo->prepare("
        INSERT INTO watchlist (user_id, title, poster, genre, country, type, release_date, is_watched)
        VALUES (:user_id, :title, :poster, :genre, :country, :type, :release_date, 0)
    ");
    
    $stmt->execute([
        ':user_id' => $user_id,
        ':title' => $title,
        ':poster' => $poster_name,
        ':genre' => $genre,
        ':country' => $country,
        ':type' => $type,
        ':release_date' => $release_date
    ]);

    $_SESSION['success'] = 'Berhasil ditambahkan ke watchlist!';
    header('Location: watchlist.php');
    exit();
}
?>
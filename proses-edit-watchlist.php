<?php
require_once 'config.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $watchlist_id = $_POST['watchlist_id'];
    $title = trim($_POST['title']);
    $type = $_POST['type'];
    $genre = trim($_POST['genre']);
    $country = $_POST['country'];
    $release_date = $_POST['release_date'] ? $_POST['release_date'] : null;
    $old_poster = $_POST['old_poster'];

    // Verify ownership
    $check_stmt = $pdo->prepare("SELECT id FROM watchlist WHERE id = :id AND user_id = :user_id");
    $check_stmt->execute([':id' => $watchlist_id, ':user_id' => $user_id]);
    if (!$check_stmt->fetch()) {
        header('Location: watchlist.php');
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

    // Update watchlist
    $stmt = $pdo->prepare("
        UPDATE watchlist SET 
            title = :title,
            poster = :poster,
            genre = :genre,
            country = :country,
            type = :type,
            release_date = :release_date
        WHERE id = :id AND user_id = :user_id
    ");
    
    $stmt->execute([
        ':title' => $title,
        ':poster' => $poster_name,
        ':genre' => $genre,
        ':country' => $country,
        ':type' => $type,
        ':release_date' => $release_date,
        ':id' => $watchlist_id,
        ':user_id' => $user_id
    ]);

    $_SESSION['success'] = 'Watchlist berhasil diupdate!';
    header('Location: watchlist.php');
    exit();
}
?>
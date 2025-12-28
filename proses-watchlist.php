<?php
require_once 'config.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $watchlist_id = $_POST['watchlist_id'];
    $user_id = $_SESSION['user_id'];

    // Verify ownership
    $stmt = $pdo->prepare("SELECT * FROM watchlist WHERE id = :id AND user_id = :user_id");
    $stmt->execute([':id' => $watchlist_id, ':user_id' => $user_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        // Redirect to rating form
        header("Location: rate-movie.php?id=$watchlist_id");
        exit();
    }
}

header('Location: watchlist.php');
exit();
?>
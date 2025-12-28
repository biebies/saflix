<?php
require_once 'config.php';
checkLogin();

if (!isset($_GET['id'])) {
    header('Location: watchlist.php');
    exit();
}

$watchlist_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get watchlist data
$stmt = $pdo->prepare("SELECT * FROM watchlist WHERE id = :id AND user_id = :user_id");
$stmt->execute([':id' => $watchlist_id, ':user_id' => $user_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($item) {
    // Delete poster file if exists
    if ($item['poster'] && file_exists('assets/uploads/' . $item['poster'])) {
        unlink('assets/uploads/' . $item['poster']);
    }
    
    // Delete from database
    $delete_stmt = $pdo->prepare("DELETE FROM watchlist WHERE id = :id AND user_id = :user_id");
    $delete_stmt->execute([':id' => $watchlist_id, ':user_id' => $user_id]);
    
    $_SESSION['success'] = 'Item berhasil dihapus dari watchlist!';
}

header('Location: watchlist.php');
exit();
?>
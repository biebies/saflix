<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if ($password !== $confirm_password) {
        $_SESSION['error'] = 'Password tidak cocok!';
        header('Location: register.php');
        exit();
    }

    if (strlen($password) < 6) {
        $_SESSION['error'] = 'Password minimal 6 karakter!';
        header('Location: register.php');
        exit();
    }

    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
    $stmt->execute([':username' => $username, ':email' => $email]);
    
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Username atau email sudah digunakan!';
        header('Location: register.php');
        exit();
    }

    // Insert new user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    
    if ($stmt->execute([':username' => $username, ':email' => $email, ':password' => $hashed_password])) {
        $_SESSION['success'] = 'Registrasi berhasil! Silakan login.';
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['error'] = 'Terjadi kesalahan. Coba lagi!';
        header('Location: register.php');
        exit();
    }
}
?>
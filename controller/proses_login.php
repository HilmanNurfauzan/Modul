<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    $valid_username = 'admin';
    $valid_password = 'admin123';

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['log_in'] = true;
        $_SESSION['username'] = $username;

        if ($remember) {
            setcookie('remember_user', $username, time() + (30 * 24 * 60 * 60), '/');
        } else {
            setcookie('remember_user', '', time() - 3600, '/');
        }

        header('Location: ../index.php');
        exit;
    } else {
        echo "<script>
                alert('Login gagal! Username atau password salah.');
                window.location.href = '../login.php';
              </script>";
        exit;
    }
} else {
    header('Location: ../login.php');
    exit;
}

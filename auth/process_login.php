<?php
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $_SESSION['error'] = "Username dan password wajib diisi!";
        header("Location: login.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        // login berhasil
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['unit_name'] = $user['unit_name'];

        header("Location: ../dashboard.php");
        exit;
    } else {
        $_SESSION['error'] = "Username atau password salah!";
        header("Location: ../index.php");
        // echo password_hash("123456", PASSWORD_DEFAULT);

        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}

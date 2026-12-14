<?php
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $userPassword = $_POST['password'] ?? '';
    $userName = $_POST['username'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $userPassword == '') {
        exit("Please enter a valid email and password");
    }

    $hash = password_hash($userPassword, PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO users (email, `password`, username) VALUES (?, ?, ?)");
        $stmt->execute([$email, $hash, $userName]);

        session_start();
        include 'functions.php';
        logout();
        $_SESSION['username'] = $userName;
        header("Location: chatroom.php");
        exit;
    } catch (PDOException $e) {
        echo "Registration failed: " . $e->getMessage();
    }
}
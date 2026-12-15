<?php
session_start();
require 'database.php'; // provides $conn (PDO)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Invalid email.');
}

$stmt = $conn->prepare('SELECT username, email FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $_SESSION['username'] = $user['username'];
    header('Location: chatroom.php');
    exit;
}

echo 'No account found with that email.';
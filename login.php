<?php
require 'database.php';

$email = trim($_POST['email'] ?? '');

$sql = "SELECT email FROM users WHERE email=$email";

if($email != null){
    
};

header("Location: chatroom.php");
?>
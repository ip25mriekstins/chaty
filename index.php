
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if (isset($_GET['form'])) {
    $form = $_GET['form'];
} else {
    $form = 'login';
}
?>

<div class="container">
    <div class="formbox">
        <div class="choseform">
            <a class="inputBtn center" style="width: 100px; height: 26px;" href="?form=login">Login</a>
            <a class="inputBtn center" style="width: 100px; height: 26px;" href="?form=register">Register</a>
        </div>

        <?php if ($form == 'register'): ?>

            <form class="loginform" action="register.php" method="post">
                <input required class="input" type="email" name="email" placeholder="Email address" style="height:18px; margin-top:26px;">
                <input required class="input" type="password" name="password" placeholder="Password" style="height:18px">
                <input required class="input" type="text" name="username" placeholder="Name" style="height:18px">
                <input class="inputBtn" type="submit" value="Register" style="width:100px; height:32px">
            </form>

        <?php else: ?>

            <form class="loginform" action="login.php" method="post">
                <input required class="input" type="email" name="email" placeholder="Email address" style="height:18px; margin-top:26px;">
                <input required class="input" type="password" name="password" placeholder="Password" style="height:18px">
                <input class="inputBtn" type="submit" value="LogIn" style="width:100px; height:32px">
            </form>

        <?php endif; ?>
    </div>
</div>
</body>
</html>
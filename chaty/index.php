<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="formbox">
            <div class="choseform">
                <button class="inputBtn" style=" width: 100px; height: 26px;">LogIn</button>
                <button class="inputBtn" style=" width: 100px; height: 26px;">Register</button>
            </div>
            <form class="loginform" action="login.php" method="post">
                <input class="input" type="email" name="" id="" placeholder="Email address" style="height:18px; margin-top:26px;">
                <input class="input" type="password" name="" id="" placeholder="Password" style="height:18px"> 
                <input class="inputBtn" type="button" value="LogIn" style="width:100px; height:32px">
            </form>
            <form class="registerform" action="register.php" method="POST">
                <input required class="input" type="email" name="email" placeholder="Email address" style="height:18px; margin-top:26px;">
                <input required class="input" type="password" name="password" placeholder="Password" style="height:18px">
                <input required class="input" type="text" name="username" placeholder="Name" style="height:18px">
                <input class="inputBtn" type="submit" value="Register" style="width:100px; height:32px">
            </form>
        </div>
    </div>
</body>
</html>
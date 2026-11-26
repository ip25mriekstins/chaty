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
            <div class="loginform">
                <input class="input" type="email" name="" id="" placeholder="Email address" style="height:18px; margin-top:26px;">
                <input class="input" type="password" name="" id="" placeholder="Password" style="height:18px"> 
                <input class="inputBtn" onclick="Login()" type="button" value="LogIn" style="width:100px; height:32px">
            </div>
            <div class="registerform">

            </div>
        </div>
    </div>






    <script>
        function Login() {
            window.location.href = "http://localhost/chaty/chatroom.php";
        }
    </script>
</body>
</html>
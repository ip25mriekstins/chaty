<?php
require register.php;
session_start();

$user = $_SESSION['username'];
echo $user;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chaty</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="nav-bar">
            <div class="logobox">
                <h1 style="color:gray">Chaty</h1>
            </div>
        </div>
        <div class="content">
            <div class="aside"></div>
            <div class="main-content">
                <div class="messages-box"></div>
                <div class="message-input-box">
                    <input class="input" type="text" maxlength="30" autocomplete="off" style="width:90%">
                    <button class="inputBtn" type="button" style="height: 66%; width: 46px;">➤</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const user = <?= json_encode($user, JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
        const ws = new WebSocket('ws://127.0.0.1:8080');
        const input = document.querySelector('.input');
        const button = document.querySelector('.inputBtn');
        const box = document.querySelector('.messages-box');

        function addMessage(text) {
            const div = document.createElement('div');
            div.className = 'message';
            div.textContent = text;
            box.appendChild(div);
            box.scrollTop = box.scrollHeight;
        }

        function send() {
            if (!input.value) return;
            if (ws.readyState !== WebSocket.OPEN) return addMessage('Not connected');

            const text = user + ': ' + input.value;
            if (new TextEncoder().encode(text).length > 125) return addMessage('Message too long');

            ws.send(text);
            input.value = '';
        }

        button.onclick = send;
        input.onkeydown = e => { if (e.key === 'Enter' && !e.isComposing) send(); };

        ws.onopen = () => addMessage('Connected');
        ws.onclose = () => addMessage('Disconnected');
        ws.onmessage = e => addMessage(e.data);
    </script>
</body>
</html>
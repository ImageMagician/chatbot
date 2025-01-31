<?php
require_once(__DIR__ . '/src/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom ChatGPT</title>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body>
<div id="chat-container" class="chat-container">
    <div class="chat-messages" id="chatMessages"></div>
    <div id="researching">Researching...</div>
</div>
<div class="input-area">
    <button id="scrollBtn" class="hidden">&#11167;</button>
    <input type="text" id="userInput" placeholder="Type your message...">
    <button id="sendButton"></button>
</div>
<script src="js/chatgpt.js"></script>
</body>
</html>
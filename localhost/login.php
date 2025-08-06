<?php 
session_start();
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage(); 
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles/style.css">
    <title>Библиотека №1</title>
</head>
<body>
    <div class="uslugi">
        <p>Авторизуйтесь</p>
        <form action="src/login.php" method="post" class="log">
            <input type="text" name="login" placeholder="Ваш email" required>
            <br>
            <input type="password" name="password" placeholder="Пароль" required>
            <br>
            <button type="submit" class="uslb">Войти</button>
            <a href="index.html" class="uslb">На главную</a>
        </form>
    </div>
</body>
</html>
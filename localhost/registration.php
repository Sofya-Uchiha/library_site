<?php 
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
    <script>
        function validateForm() {
            const password = document.querySelector('input[name="password"]');
            const confirmPassword = document.querySelector('input[name="confirm_password"]');
            const message = document.getElementById('password-match-message');
            
            if (password.value !== confirmPassword.value) {
                message.textContent = 'Пароли не совпадают!';
                message.style.color = 'red';
                return false;
            } else {
                message.textContent = 'Пароли совпадают';
                message.style.color = 'green';
            }
            
            if (password.value.length < 6) {
                message.textContent = 'Пароль должен содержать минимум 6 символов!';
                message.style.color = 'red';
                return false;
            }
            
            return true;
        }
    </script>
</head>
<body>
    <main>
        <div class="uslugi">
            <p>Создайте свой аккаунт</p>
            <form action="src/registration.php" method="post" class="log" onsubmit="return validateForm()">
                <input type="text" name="name" placeholder="Ваше имя" required>
                <br>
                <input type="email" name="login" placeholder="Ваша почта" required>
                <br>
                <input type="password" name="password" placeholder="Введите ваш пароль" required minlength="6">
                <br>
                <input type="password" name="confirm_password" placeholder="Повторите пароль" required>
                <div id="password-match-message" style="margin: 10px 0;"></div>
                <button class="uslb" type="submit">Создать</button>
                <a href="index.html" class="uslb">На главную</a>
            </form>
        </div>
    </main>
</body>
</html>
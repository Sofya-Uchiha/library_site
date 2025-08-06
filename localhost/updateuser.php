<?php
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$userId = $_GET['id'];
$connect = getDB();

$result = mysqli_query($connect, "SELECT users.id, users.login, users.password, users.name, role.nameRole FROM `users` JOIN `role` on role.id = users.idRole WHERE users.id = $userId");
$result = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/styles/style.css">
    <title>Библиотека №1</title>
</head>
<body>
    <div class="redact">
        <form action="src/upuser.php" method="post" class="updateu">
            <input type="hidden" name="id" value="<?= $result['id'] ?>">
            <p>Имя</p>
            <input type="tex" name="name" value="<?= $result['name'] ?>">
            <p>Логин</p>
            <input type="tex" name="login" value="<?= $result['login'] ?>">
            <p>Пароль</p>
            <input type="tex" name="password" value="<?= $result['password'] ?>"> 
            <p>Роль</p>
            <h6>1-админ, 2- сотрудник, 3-читатель</h6>
            <input type="tex" name="idRole" value="<?= $result['idRole'] ?>">
            <br>
            <button type="submit" class="buttonup">Обновить</button>
        </form>
    </div>
</body>
</html>
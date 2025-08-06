<?php
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage();
$connect = getDB();

$bookId = $_GET['id'];
$result = mysqli_query($connect, "SELECT * FROM `books` WHERE `id` = $bookId");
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
        <form action="src/upbook.php" method="post" class="updateu">
            <input type="hidden" name="id" value="<?= $result['id'] ?>">
            <p>Название</p>
            <input type="tex" name="name" value="<?= $result['name'] ?>">
            <p>Автор</p>
            <input type="tex" name="author" value="<?= $result['author'] ?>">
            <p>Количество</p>
            <input type="number" name="quantity" min="1" value="<?= $result['quantity'] ?>">
            <p>Описание</p>
            <textarea name="description"><?= $result['description'] ?></textarea>
            <p>Ссылка на картинку</p>
            <input type="tex" name="image" value="<?= $result['image'] ?>">
            <br>
            <button type="submit" class="buttonup">Обновить</button>
        </form>
    </div>
</body>
</html>
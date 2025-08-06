<?php
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage();

session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$bookId = $_GET['id'];
$userId = $_SESSION['userId'] ?? null;

$connect = getDB();

$result = mysqli_query($connect, "SELECT id, name, author, description, image FROM `books` WHERE id = $bookId");
$result = mysqli_fetch_assoc($result);
$bookInfo = mysqli_query($connect, "SELECT quantity FROM books WHERE id = $bookId");
$quantity = mysqli_fetch_assoc($bookInfo)['quantity'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/styles/style.css">
    <title>Библиотека №1</title>
</head>
<body>
    <?php if (isset($_SESSION['userId'])): ?>
        <header class="users">
            <div class="navigation">
                <div class="logo">Библиотека №1 им. Л.Н. Толстого.</div>
                <div class="menu">
                    <ul class="nav">
                        <li><a class="link" href="user.php">Заказы</a></li>                   
                        <li><a class="link" href="books.php">Книги</a></li>
                        <li><a class="buttons" href="/src/logout.php">Выход</a></li>
                    </ul>
                </div>
            </div>
        </header>
    <?php else: ?>
        <header>
            <div class="navigation">
                <div class="logo">Библиотека №1 им. Л.Н. Толстого.</div>
                <div class="menu">
                    <ul class="nav">
                        <li><a class="link" href="books.php">Книги</a></li>
                        <li><a href="login.php" class="buttons">Авторизоваться</a></li>
                        <li><a href="registration.php" class="buttons">Зарегистрироваться</a></li>
                    </ul>
                </div>
            </div>
        </header>
    <?php endif; ?>

    <div class="container">
        <form action="src/bronbook.php" method="post" class="lookbook">
            <input type="hidden" name="idBook" value="<?= $result['id'] ?>">
            <input type="hidden" name="idUser" value="<?= $userId ?>">
            <div class="leftlook">
                <img src="<?= $result['image'] ?>" alt="постер">
            </div>
            <div class="rightlook">
                <h3><?= $result['name'] ?></h3>
                <h4><?= $result['author'] ?></h4>
                <br>
                <?php if ($userId && $quantity > 0): ?>
                    <button type="submit">бронь</button>
                <?php elseif ($userId): ?>
                    <p class="out-of-stock">Книга отсутствует в наличии</p>
                <?php else: ?>
                    <p>Для бронирования книги необходимо <a href="/login.php">войти</a> в систему</p>
                <?php endif; ?>
                <br><br><br>
                <h3>Описание книги:</h3>
                <p><?= $result['description'] ?></p>
            </div>
        </form>
    </div>
</body>
<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-section">
            <h3>Библиотека №1 им. Л.Н. Толстого</h3>
            <p>г. Пермь, ул. Ленина, 1</p>
            <p>Телефон: +7 (342) 123-45-67</p>
            <p>Email: library1@perm.ru</p>
        </div>
        <div class="footer-section">
            <h3>Часы работы</h3>
            <p>Пн-Пт: 9:00 - 20:00</p>
            <p>Сб-Вс: 10:00 - 18:00</p>
        </div>
        <div class="footer-section">
            <h3>Мы в соцсетях</h3>
            <div class="social-links">
                <a href="#" class="social-icon">VK</a>
                <a href="#" class="social-icon">Telegram</a>
                <a href="#" class="social-icon">YouTube</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 Библиотека №1 г. Перми. Все права защищены.</p>
    </div>
</footer>
</html>
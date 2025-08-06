<?php
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage();
session_start();

if (!isset($_SESSION['userId']) || $_SESSION['idRole'] != 2) {
    header('Location: /login.html');
    exit();
}

$connect = getDB();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$itemsPerPage = 10;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$count_query = "SELECT COUNT(*) as total FROM `order` WHERE idStatus = '2'";
$count_result = $connect->query($count_query);
$totalItems = $count_result->fetch_assoc()['total'];

$offset = ($currentPage - 1) * $itemsPerPage;
$query = "SELECT o.id, b.name, u.name as username, s.nameStatus, b.quantity 
          FROM `order` o 
          JOIN `books` b ON b.id = o.idBook 
          JOIN `users` u ON u.id = o.idUser 
          JOIN `statusOrder` s ON s.id = o.idStatus 
          WHERE o.idStatus = '2'
          LIMIT $itemsPerPage OFFSET $offset";
$result = $connect->query($query);

$totalPages = ceil($totalItems / $itemsPerPage);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/styles/style.css">
    <title>Библиотека №1</title>
</head>
<body>
    <header class="users">
        <div class="navigation">
            <div class="logo">Библиотека №1 им. Л.Н. Толстого.</div>
            <div class="menu">
                <ul class="nav">
                    <li><a class="link" href="stuff.php">Бронь</a></li>
                    <li><a class="link" href="stufft2.php">У читателя</a></li>
                    <li><a class="link" href="stufft3.php">Завершен</a></li>                   
                    <li><a class="buttons" href="/src/logout.php">Выход</a></li>
                </ul>
            </div>
        </div>
    </header>
    <div class="tabl">
        <table class="orderus">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название книги</th>
                    <th>ФИО читателя</th>
                    <th>Статус</th>
                    <th>Выдача</th>
                    <th>Отмена</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['id']) ?></td>
                        <td><?= htmlspecialchars($order['name']) ?></td>
                        <td><?= htmlspecialchars($order['username']) ?></td>
                        <td><?= htmlspecialchars($order['nameStatus']) ?></td>
                        <td>
                            <form method="post" action="src/issuebook.php">
                                <input type="hidden" name="id" value="<?= $order['id'] ?>">
                                <button type="submit">Выдача</button>
                            </form>
                        </td>
                        <td>
                            <form method="post" action="src/cancelorder.php">
                                <input type="hidden" name="id" value="<?= $order['id'] ?>">
                                <button type="submit">Отмена</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?>">&laquo; Назад</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $currentPage): ?>
                        <span class="current"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>">Вперед &raquo;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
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
<?php
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage();
session_start();

if (!isset($_SESSION['userId'])) {
    header('Location: /login.html');
    exit();
}

$connect = getDB();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$userId = $_SESSION['userId'];

$itemsPerPage = 10;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$count_query = "SELECT COUNT(*) as total FROM `order` WHERE idUser = ?";
$count_stmt = $connect->prepare($count_query);
$count_stmt->bind_param("i", $userId);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$totalItems = $count_result->fetch_assoc()['total'];

$offset = ($currentPage - 1) * $itemsPerPage;
$query = "SELECT books.name, books.author, statusOrder.nameStatus 
          FROM `order` 
          JOIN `books` ON books.id = order.idBook 
          JOIN `statusOrder` ON statusOrder.id = order.idStatus
          WHERE order.idUser = ?
          LIMIT $itemsPerPage OFFSET $offset";
$stmt = $connect->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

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
                    <li><a class="link" href="user.php">Заказы</a></li>                   
                    <li><a class="link" href="books.php">Книги</a></li>
                    <li><a class="buttons" href="/src/logout.php">Выход</a></li>
                </ul>
            </div>
        </div>
    </header>
    
    <div class="container">
        <table class="orderus">
            <thead>
                <tr>
                    <th>Название книги</th>
                    <th>Автор</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['name']) ?></td>
                            <td><?= htmlspecialchars($order['author']) ?></td>
                            <td><?= htmlspecialchars($order['nameStatus']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">У вас нет активных заказов</td>
                    </tr>
                <?php endif; ?>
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
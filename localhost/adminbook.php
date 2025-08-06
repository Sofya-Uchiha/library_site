<?php
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage();

$connect = getDB();

$itemsPerPage = 10;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$count_query = "SELECT COUNT(*) as total FROM books";
$count_result = $connect->query($count_query);
$totalItems = $count_result->fetch_assoc()['total'];

$offset = ($currentPage - 1) * $itemsPerPage;
$books_query = "SELECT * FROM `books` LIMIT $itemsPerPage OFFSET $offset";
$books = $connect->query($books_query);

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
                    <li><a class="link" href="admin.php">Пользователи</a></li>                   
                    <li><a class="link" href="adminbook.php">Книги</a></li>
                    <li><a class="buttons" href="/src/logout.php">Выход</a></li>
                </ul>
            </div>
        </div>
    </header>
    
    <div class="admin-content">
        <div class="lefta">
        <table class="tableus">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Автор</th>
                    <th>Количество</th>
                    <th>Описание</th>
                    <th>Изображение</th>
                    <th>Обновить</th>
                    <th>Удалить</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($book = $books->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($book['id']) ?></td>
                        <td><?= htmlspecialchars($book['name']) ?></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><?= htmlspecialchars($book['quantity']) ?></td>
                        <td class="description-cell" title="<?= htmlspecialchars($book['description']) ?>">
                            <?= mb_substr(htmlspecialchars($book['description']), 0, 50) . (strlen($book['description']) > 50 ? '...' : '') ?>
                        </td>
                        <td class="image-cell" title="<?= htmlspecialchars($book['image']) ?>">
                            <?= mb_substr(htmlspecialchars($book['image']), 0, 20) . (strlen($book['image']) > 20 ? '...' : '') ?>
                        </td>
                        <td><a href="updatebook.php?id=<?= $book['id'] ?>">Обновить</a></td>
                        <td><a href="src/delbook.php?id=<?= $book['id'] ?>">Удалить</a></td>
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
    
    <div class="righta">
    <form action="src/addbooks.php" method="post" class="addformb">
        <h3>Добавить книгу</h3>
        <p>Название</p>
        <input type="text" name="name">
        <p>Автор</p>
        <input type="text" name="author">
        <p>Количество</p>
        <input type="number" name="quantity" min="1" value="1">
        <p>Описание</p>
        <textarea name="description"></textarea>
        <p>Ссылка на картинку</p>
        <input type="text" name="image">
        <br><br>
        <button type="submit" class="buttonsadd">Добавить</button>
    </form>
</div>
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
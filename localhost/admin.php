<?php
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage();

$connect = getDB();

$itemsPerPage = 10;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$count_query = "SELECT COUNT(*) as total FROM `users`";
$count_result = $connect->query($count_query);
$totalItems = $count_result->fetch_assoc()['total'];

$offset = ($currentPage - 1) * $itemsPerPage;
$query = "SELECT users.id, users.login, users.password, users.name, role.nameRole 
          FROM `users` 
          JOIN `role` on role.id = users.idRole
          LIMIT $itemsPerPage OFFSET $offset";
$users = $connect->query($query);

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
                    <th>Имя</th>
                    <th>Логин</th>
                    <th>Пароль</th>
                    <th>Роль</th>
                    <th>Обновить</th>
                    <th>Удалить</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['login']) ?></td>
                        <td><?= htmlspecialchars($user['password']) ?></td>
                        <td><?= htmlspecialchars($user['nameRole']) ?></td>
                        <td><a href="updateuser.php?id=<?= $user['id'] ?>">Обновить</a></td>
                        <td><a href="src/deluser.php?id=<?= $user['id'] ?>">Удалить</a></td>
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
    <form action="src/addusers.php" method="post" class="addform">
        <h3>добавить</h3>
        <p>Имя</p>
        <input type="text" name="name">
        <p>Логин</p>
        <input type="text" name="login">
        <p>Пароль</p>
        <input type="text" name="password"> 
        <p>Роль</p>
        <h6>1-админ, 2- сотрудник, 3-читатель</h6>
        <input type="text" name="role.nameRole">
        <br><br>
        <button type="submit" class="buttonsadd">добавить</button>
    </form>
    </div></div>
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
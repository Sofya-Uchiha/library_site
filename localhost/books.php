<?php
require_once __DIR__ . '/src/helpers.php';
displayFlashMessage();
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$connect = getDB();
$results = [];

$itemsPerPage = 8;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

function search($words, $connect, $itemsPerPage, $currentPage) {
    $words = htmlspecialchars($words);
    if ($words === '') return ['results' => [], 'total' => 0];

    $query_search_parts = [];
    $arraywords = explode(' ', $words);
    foreach ($arraywords as $value) {
        $safe_value = $connect->real_escape_string($value);
        $query_search_parts[] = '`name` LIKE "%'.$safe_value.'%" OR `author` LIKE "%'.$safe_value.'%"';
    }
    $query_search = implode(' OR ', $query_search_parts);
    
    $count_query = "SELECT COUNT(*) as total FROM books WHERE $query_search";
    $count_result = $connect->query($count_query);
    $totalItems = $count_result->fetch_assoc()['total'];
    
    $offset = ($currentPage - 1) * $itemsPerPage;
    $query = "SELECT * FROM books WHERE $query_search LIMIT $itemsPerPage OFFSET $offset";

    $result_set = $connect->query($query);
    $results = [];
    while ($row = $result_set->fetch_assoc()) {
        $results[] = $row;
    }
    return ['results' => $results, 'total' => $totalItems];
}

if (isset($_POST['bsearch'])) {
    $words = $_POST['words'];
    $search_result = search($words, $connect, $itemsPerPage, $currentPage);
    $results = $search_result['results'];
    $totalItems = $search_result['total'];
} else {
    $count_query = "SELECT COUNT(*) as total FROM books";
    $count_result = $connect->query($count_query);
    $totalItems = $count_result->fetch_assoc()['total'];
    
    $offset = ($currentPage - 1) * $itemsPerPage;
    $books_query = "SELECT * FROM books LIMIT $itemsPerPage OFFSET $offset";
    $books = $connect->query($books_query);
}

$totalPages = ceil($totalItems / $itemsPerPage);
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
        
    <div class="content">
        <div class="search-container">
            <form name="search" action="books.php" method="post">
                <div class="search">
                    <input type="text" name="words" placeholder="Поиск по книгам..." value="<?= isset($_POST['words']) ? htmlspecialchars($_POST['words']) : '' ?>"/>
                    <input type="submit" name="bsearch" value="Поиск"/>
                </div>
            </form>
        </div>

        <?php
        if (isset($_POST['bsearch'])) {
            if (empty($results)) {
                echo "<h2 class='not-found'>Ничего не найдено</h2>";
            } else {
                ?>
                <div class="cards">
                    <?php foreach ($results as $book): ?>
                    <div class="card">
                        <div class="cardtop">
                            <img src="<?= htmlspecialchars($book['image']) ?>" alt="Обложка книги">
                        </div>
                        <h3><?= htmlspecialchars($book['name']) ?></h3>
                        <h4><?= htmlspecialchars($book['author']) ?></h4>
                        <h5>В наличии: <?= htmlspecialchars($book['quantity']) ?></h5>
                        <?php if ($book['quantity'] > 0): ?>
                            <button><a href="lookbook.php?id=<?= $book['id'] ?>">Посмотреть</a></button>
                        <?php else: ?>
                            <p class="out-of-stock">Нет в наличии</p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php
            }
        } else {
            ?>
            <div class="cards">
                <?php while ($book = $books->fetch_assoc()): ?>
                <div class="card">
                    <div class="cardtop">
                        <img src="<?= htmlspecialchars($book['image']) ?>" alt="Обложка книги">
                    </div>
                    <h3><?= htmlspecialchars($book['name']) ?></h3>
                    <h4><?= htmlspecialchars($book['author']) ?></h4>
                    <h5>В наличии: <?= htmlspecialchars($book['quantity']) ?></h5>
                    <?php if ($book['quantity'] > 0): ?>
                        <button><a href="lookbook.php?id=<?= $book['id'] ?>">Посмотреть</a></button>
                    <?php else: ?>
                        <p class="out-of-stock">Нет в наличии</p>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
            <?php
        }
        if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?><?= isset($_POST['words']) ? '&words=' . urlencode($_POST['words']) : '' ?>">&laquo; Назад</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $currentPage): ?>
                        <span class="current"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?><?= isset($_POST['words']) ? '&words=' . urlencode($_POST['words']) : '' ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?><?= isset($_POST['words']) ? '&words=' . urlencode($_POST['words']) : '' ?>">Вперед &raquo;</a>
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
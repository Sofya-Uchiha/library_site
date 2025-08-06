<?php
require_once __DIR__ . '/helpers.php';

session_start();

if (!isset($_SESSION['userId'])) {
    setFlashMessage('error', 'Для бронирования книги необходимо авторизоваться');
    header("Location: /login.php");
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$idBook = $_POST['idBook'];
$idUser = $_POST['idUser'];

if ($idUser != $_SESSION['userId']) {
    setFlashMessage('error', 'Недостаточно прав для выполнения этого действия');
    header("Location: /");
    exit;
}

$connect = getDB();
$check = $connect->prepare("SELECT quantity, name FROM books WHERE id = ?");
$check->bind_param("i", $idBook);
$check->execute();
$book = $check->get_result()->fetch_assoc();

if ($book['quantity'] <= 0) {
    setFlashMessage('error', 'Книга отсутствует в наличии');
    header("Location: /books.php");
    exit;
}

$connect->begin_transaction();

try {
    $stmt = $connect->prepare("INSERT INTO `order` (idBook, idUser, idStatus) VALUES (?, ?, 2)");
    $stmt->bind_param("ii", $idBook, $idUser);
    $stmt->execute();
    
    $update = $connect->prepare("UPDATE books SET quantity = quantity - 1 WHERE id = ?");
    $update->bind_param("i", $idBook);
    $update->execute();
    
    $connect->commit();
    header("Location: /books.php");
    exit;
} catch (Exception $e) {
    $connect->rollback();
    setFlashMessage('error', 'Ошибка при бронировании');
    header("Location: /books.php");
    exit;
}
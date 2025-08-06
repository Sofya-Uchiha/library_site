<?php
require_once __DIR__ . '/helpers.php';
session_start();

if (!isset($_SESSION['userId']) || $_SESSION['idRole'] != 2) {
    setFlashMessage('error', 'Недостаточно прав');
    header("Location: /login.html");
    exit();
}

$orderId = $_POST['id'];
$connect = getDB();

if ($connect->query("UPDATE `order` SET idStatus = 3 WHERE id = $orderId")) {
    setFlashMessage('success', 'Книга успешно выдана читателю');
} else {
    setFlashMessage('error', 'Ошибка при выдаче книги');
}

header("Location: /stuff.php");
exit();
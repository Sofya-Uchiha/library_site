<?php
require_once __DIR__ . '/helpers.php';
session_start();

if (!isset($_SESSION['userId'])) {
    setFlashMessage('error', 'Недостаточно прав');
    header("Location: /login.html");
    exit();
}

$orderId = $_POST['id'];
$connect = getDB();
$connect->begin_transaction();

try {
    $order = $connect->query("SELECT idBook FROM `order` WHERE id = $orderId")->fetch_assoc();
    $connect->query("UPDATE `order` SET idStatus = 4 WHERE id = $orderId");
    $connect->query("UPDATE books SET quantity = quantity + 1 WHERE id = {$order['idBook']}");
    $connect->commit();
    setFlashMessage('success', 'Заказ успешно отменен');
} catch (Exception $e) {
    $connect->rollback();
    setFlashMessage('error', 'Ошибка при отмене заказа: ' . $e->getMessage());
}

header("Location: /stuff.php");
exit();
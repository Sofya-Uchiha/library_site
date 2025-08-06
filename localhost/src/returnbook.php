<?php
require_once __DIR__ . '/helpers.php';
session_start();

if (!isset($_SESSION['userId']) || $_SESSION['idRole'] != 2) {
    setFlashMessage('error', 'Недостаточно прав');
}

$orderId = $_POST['id'];
$connect = getDB();

$connect->begin_transaction();

try {
    $order = $connect->query("SELECT idBook FROM `order` WHERE id = $orderId")->fetch_assoc();

    $connect->query("UPDATE `order` SET idStatus = 1 WHERE id = $orderId");

    $connect->query("UPDATE books SET quantity = quantity + 1 WHERE id = {$order['idBook']}");
    
    $connect->commit();
    header("Location: /stufft2.php");
} catch (Exception $e) {
    $connect->rollback();
    setFlashMessage('error', 'Ошибка');
}
exit();
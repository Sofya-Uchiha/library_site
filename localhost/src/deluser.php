<?php
require_once __DIR__ . '/helpers.php';

$id = $_GET['id'];
$connect = getDB();
$sql = "DELETE FROM `users` WHERE `users`.`id` = '$id'";

if ($connect->query($sql) === TRUE) {
    header("Location: /admin.php");
} else {
    setFlashMessage('error', 'Ошибка');
}

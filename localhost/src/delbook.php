<?php
require_once __DIR__ . '/helpers.php';

$id = $_GET['id'];
$connect = getDB();
$sql = "DELETE FROM `books` WHERE `books`.`id` = '$id'";

if ($connect->query($sql) === TRUE) {
    header("Location: /adminbook.php");
} else {
    setFlashMessage('error', 'Ошибка');
}
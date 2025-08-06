<?php
require_once __DIR__ . '/helpers.php';

$id = $_POST['id'];
$connect = getDB();
$sql = "UPDATE `order` SET `IdStatus`='1' WHERE `id`='$id'";

if ($connect->query($sql) === TRUE) {
    header("Location: /stuff.php");
} else {
    setFlashMessage('error', 'Ошибка');
}

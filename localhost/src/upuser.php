<?php

require_once __DIR__ . '/helpers.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$id = $_POST['id'];
$login = $_POST['login'];
$password = $_POST['password'];
$name = $_POST['name'];
$idRole = $_POST['idRole'];

$connect = getDB();

$sql = "UPDATE `users`  SET `users`.`login`='$login',`users`.`password`='$password',`users`.`name`='$name',`users`.`idRole`='$idRole' WHERE `users`.`id` = '$id'";

if ($connect -> query($sql) === TRUE) {
    header("Location: /admin.php");
} else {
    setFlashMessage('error', 'Ошибка');
}
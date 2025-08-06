<?php

require_once __DIR__ . '/helpers.php';

$login = $_POST['login'];
$password = $_POST['password'];
$name = $_POST['name'];
$idRole = $_POST['idRole'];

$connect = getDB();

$sql = "INSERT INTO `users`(login, password, name, idRole) VALUES ('$login','$password','$name','$idRole')";

if ($connect -> query($sql) === TRUE) {
    header("Location: /admin.php");
} else {
    setFlashMessage('error', 'Ошибка');
}
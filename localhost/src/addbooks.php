<?php

require_once __DIR__ . '/helpers.php';

$name = $_POST['name'];
$author = $_POST['author'];
$description = $_POST['description'];
$image = $_POST['image'];
$quantity = $_POST['quantity'];

$connect = getDB();

$sql = "INSERT INTO `books`(name, author, description, image, quantity) VALUES ('$name','$author','$description','$image','$quantity')";

if ($connect -> query($sql) === TRUE) {
    header("Location: /adminbook.php");
} else {
    setFlashMessage('error', 'Ошибка');
}
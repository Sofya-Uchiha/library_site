<?php

require_once __DIR__ . '/helpers.php';

$id = $_POST['id'];
$name = $_POST['name'];
$author = $_POST['author'];
$description = $_POST['description'];
$image = $_POST['image'];
$quantity = $_POST['quantity'];

$connect = getDB();

$sql = "UPDATE `books` SET `name`='$name',`author`='$author',`description`='$description',`image`='$image',`quantity`='$quantity' WHERE `id`='$id'";

if ($connect -> query($sql) === TRUE) {
    header("Location: /adminbook.php");
} else {
    setFlashMessage('error', 'Ошибка');
}
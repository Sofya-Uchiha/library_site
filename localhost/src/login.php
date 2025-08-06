<?php
session_start();
require_once __DIR__ . '/helpers.php';

if (empty($_POST['login']) || empty($_POST['password'])) {
    setFlashMessage('error', 'Пожалуйста, заполните все поля!');
    header("Location: /login.php");
    exit();
}

$login = trim($_POST['login']);
$password = trim($_POST['password']);
$connect = getDB();
$stmt = $connect->prepare("SELECT * FROM `users` WHERE `login` = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    if ($password === $row['password']) {
        $_SESSION['login'] = $row['login'];
        $_SESSION['idRole'] = $row['idRole'];
        $_SESSION['userId'] = $row['id'];

        if ($row['idRole'] == 1) {
            header('Location: /admin.php');
        } elseif ($row['idRole'] == 2) {
            header('Location: /stuff.php');
        } elseif ($row['idRole'] == 3) {
            header('Location: /user.php');
        }
        exit();
    } else {
        setFlashMessage('error', 'Неверный пароль!');
        header("Location: /login.php");
        exit();
    }
} else {
    setFlashMessage('error', 'Пользователь с таким логином не найден!');
    header("Location: /login.php");
    exit();
}

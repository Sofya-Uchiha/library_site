<?php
session_start();
require_once __DIR__ . '/helpers.php';

if (empty($_POST['name']) || empty($_POST['login']) || empty($_POST['password']) || empty($_POST['confirm_password'])) {
    setFlashMessage('error', 'Пожалуйста, заполните все поля!');
    header("Location: /registration.html");
    exit();
}

$name = trim($_POST['name']);
$login = trim($_POST['login']);
$password = trim($_POST['password']);
$confirm_password = trim($_POST['confirm_password']);

if (!filter_var($login, FILTER_VALIDATE_EMAIL)) {
    setFlashMessage('error', 'Пожалуйста, введите корректный email!');
    header("Location: /registration.html");
    exit();
}

if (strlen($password) < 6) {
    setFlashMessage('error', 'Пароль должен содержать минимум 6 символов!');
    header("Location: /registration.html");
    exit();
}

if ($password !== $confirm_password) {
    setFlashMessage('error', 'Пароли не совпадают!');
    header("Location: /registration.html");
    exit();
}

$connect = getDB();
$stmt = $connect->prepare("SELECT id FROM `users` WHERE `login` = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    setFlashMessage('error', 'Пользователь с таким email уже зарегистрирован!');
    header("Location: /registration.html");
    exit();
}

$stmt = $connect->prepare("INSERT INTO `users` (login, password, name, idRole) VALUES (?, ?, ?, 3)");
$stmt->bind_param("sss", $login, $password, $name);

if ($stmt->execute()) {
    setFlashMessage('success', 'Регистрация прошла успешно! Теперь вы можете войти.');
    header("Location: /login.html");
} else {
    setFlashMessage('error', 'Ошибка при регистрации. Пожалуйста, попробуйте позже.');
    header("Location: /registration.html");
}
exit();
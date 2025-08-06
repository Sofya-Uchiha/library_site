<?php
const DB_HOST = 'localhost';
const DB_NAME = 'diplom';
const DB_USER = 'root';
const DB_PASS = '';

function getDB() {
    return mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
}

function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function displayFlashMessage() {
     if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $message = $_SESSION['flash']['message'];
        echo "<div class='flash-message {$type}'>" . htmlspecialchars($message) . "</div>";
        unset($_SESSION['flash']);
    }
}


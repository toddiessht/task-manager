<?php
session_start(); 
require_once("db.php");

$login = $_POST['login'];
$pass = $_POST['pass'];

if (empty($login) || empty($pass)) {
    echo "Заполните все поля";
} else {
    $sql = "SELECT * FROM users WHERE login = '$login' AND pass = '$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_login'] = $user['login'];

        header("Location: tasks.php");
        exit();
    } else {
        echo "Нет такого пользователя:(";
    }
}

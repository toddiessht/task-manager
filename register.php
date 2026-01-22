<?php
require_once("db.php");
$login = $_POST['login'];
$pass = $_POST['pass'];

if (empty($login) || empty($pass)) {
    echo "Заполните все поля";
} else {
    $sql = "INSERT INTO users (login, pass) VALUES ('$login', '$pass')";
    if ($conn->query($sql) === TRUE) {
        echo "Успешная регистрация";
    } else {
        echo "Ошибка: " . $conn->error;
    }

}

?>
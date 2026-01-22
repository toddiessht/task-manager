<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$task_name = $_POST['task_name'];
$filter = isset($_POST['filter']) ? $_POST['filter'] : 'all';
$user_id = $_SESSION['user_id'];

if (!empty($task_name)) {
    $sql = "INSERT INTO tasks (user_id, task_name) VALUES ($user_id, '$task_name')";
    if ($conn->query($sql) === TRUE) {
        header("Location: tasks.php?filter=" . $filter);
        exit();
    } else {
        echo "Ошибка: " . $conn->error;
    }
} else {
    echo "Введите название задачи";
}
?>
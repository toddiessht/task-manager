<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$task_id = $_POST['task_id'];
$task_name = $_POST['task_name'];
$filter = isset($_POST['filter']) ? $_POST['filter'] : 'all';

if (!empty($task_id) && !empty($task_name)) {
    $sql = "UPDATE tasks SET task_name = '$task_name' WHERE id = $task_id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: tasks.php?filter=" . $filter);
        exit();
    } else {
        echo "Ошибка: " . $conn->error;
    }
} else {
    echo "Не указаны данные для изменения";
}
?>
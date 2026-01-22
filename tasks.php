<?php

session_start();
require_once("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

if (isset($_POST['add_task']) && !empty($_POST['task_name'])) {
    $task_name = $_POST['task_name'];
    $sql = "INSERT INTO tasks (user_id, task_name) VALUES ($user_id, '$task_name')";
    $conn->query($sql);
    header("Location: tasks.php");
    exit();
}
if (isset($_GET['toggle_task'])) {
    $task_id = intval($_GET['toggle_task']);
    $sql = "UPDATE tasks SET is_completed = NOT is_completed WHERE id = $task_id";
    $conn->query($sql);
    header("Location: tasks.php?filter=" . $filter);
    exit();
}

$sql = "SELECT * FROM tasks WHERE user_id = $user_id";

switch ($filter) {
    case 'completed':
        $sql .= " AND is_completed = 1";
        break;
    case 'active':
        $sql .= " AND is_completed = 0";
        break;
}

$sql .= " ORDER BY is_completed, id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Список задач</title>
</head>

<body>

    <div class="container">
    <h2>Ваши задачи:</h2>

        <div class="filters">
            <a href="?filter=all" class="filter-btn pink_theme <?php echo $filter == 'all' ? 'active' : ''; ?>">
                Все задачи
            </a>
            <a href="?filter=active" class="filter-btn pink_theme <?php echo $filter == 'active' ? 'active' : ''; ?>">
                Не выполненные
            </a>
            <a href="?filter=completed" class="filter-btn pink_theme <?php echo $filter == 'completed' ? 'active' : ''; ?>">
                Выполненные
            </a>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="task-item">
                    <?php if ($row['is_completed'] == 0): ?>
                        <a  href="?toggle_task=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>" class="pink_theme complete-btn">
                            Выполнить
                        </a>
                    <?php else: ?>
                        <a href="?toggle_task=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>" class="pink_theme incomplete-btn">
                            Не выполнять
                        </a>
                    <?php endif; ?>

                    <form action="update.php" method="post" class="update__form">
                        <input type="hidden" name="task_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="filter" value="<?php echo $filter; ?>">
                        <input type="text" name="task_name" value="<?php echo htmlspecialchars($row['task_name']); ?>" required>
                        <button class="" type="submit">Изменить</button>
                    </form>

                    <form action="delete.php" method="post" style="display: inline;">
                        <input type="hidden" name="task_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="filter" value="<?php echo $filter; ?>">
                        <button type="submit" class="delete-btn">Удалить</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>
                <?php
                if ($filter == 'all')
                    echo "Задач нет";
                elseif ($filter == 'active')
                    echo "Нет активных задач";
                elseif ($filter == 'completed')
                    echo "Нет выполненных задач";
                ?>
            </p>
        <?php endif; ?>

        <h2>Добавить новую задачу:</h2>
        <form action="add_task.php" method="post" class="update__form">
            <input type="hidden" name="filter" value="<?php echo $filter; ?>">
            <input type="text" name="task_name" placeholder="Название задачи" required>
            <button type="submit" name="add_task">Добавить</button>
        </form>

        <form action="logout.php" method="post" class="logout__btn">
            <button type="submit">Выйти</button>
        </form>
    </div>
</body>

</html>
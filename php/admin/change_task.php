<?php
    require_once('../db.php');

    $id = $_GET['id'];
    if ($_GET['operation'] == 'edit')
    {
        $stmt = $db->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title> Боевой Пропуск - Админка </title>
        <link rel="icon" href="../img/1.png" type="image/x-icon">
        <!-- Описание стилей -->
        <link rel="stylesheet" href="/battlepass/css/bp_style.css">
        <!-- Подключение скриптов -->
        <script src="../js/content.js"></script>
        <script src="../js/tasks_redirect.js"></script>
        <script src="../js/rewards_redirect.js"></script>
    </head>
    <body>
        <!--Меню-->
        <!--Контент-->
        <div class="content" id="content">
            <div id="add-task">
                <form id="my-form" method="post" enctype="multipart/form-data" action="/battlepass/php/admin/edit_task.php?id=<?= htmlspecialchars($task['id'])?>&operation=edit" >
                <input type="text" name="name_task" placeholder="Название" value="<?= htmlspecialchars($task['name']) ?>">
                <input type="text" name="text_task" placeholder="Формулировка" value="<?= htmlspecialchars($task['text']) ?>">
                <input type="file" name="img_task" placeholder="Иконка задания">
                <select name="category_task">
                    <option value="event"   <?= $task['category'] == 'event'   ? 'selected' : '' ?>>Текущие</option>
                    <option value="daily"   <?= $task['category'] == 'daily'   ? 'selected' : '' ?>>Ежедневные</option>
                    <option value="weekly"  <?= $task['category'] == 'weekly'  ? 'selected' : '' ?>>Еженедельные</option>
                </select>
                <input type="date" name="date_end_task" value="<?= htmlspecialchars($task['date_end']) ?>">
                <input type="text" name="points_task" placeholder="Баллы" value="<?= htmlspecialchars($task['points']) ?>">
                <button type="submit">Отправить</button>
            </form>
            </div>
        </div>
    </body>
</html>

<?php
    exit;
}
    

if ($_GET['operation'] == 'status')
{
    $stmt = $db->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    if($task['status'] == 'active')
        $status = 'delete';
    if ($task['status']  == 'delete')
        $status = 'active';
    $sql = "UPDATE tasks SET status = ? WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $status,
        $id
    ]);
header("Location: /battlepass/view/admin.php?edited=1&category=".$task['category']);
exit;
}

if ($_GET['operation'] == 'del')
{
    $stmt = $db->prepare("SELECT category FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt = $db->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $category = $task['category'];

//5. Вместо echo: отправляем пользователя на другой файл
header("Location: /battlepass/view/admin.php?deleted=1&category=".$category);
exit;
}
?>
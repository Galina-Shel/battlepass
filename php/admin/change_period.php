<?php
    require_once("../db.php");

    $id = $_GET['id'];
    if ($_GET['operation'] == 'edit')
    {
        $stmt = $db->prepare("SELECT * FROM period WHERE id = ?");
        $stmt->execute([$id]);
        $period = $stmt->fetch(PDO::FETCH_ASSOC);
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
        <!--Контент-->
        <div class="content" id="content">
            <div id="add-task">
                <form id="my-form" method="post" enctype="multipart/form-data" action="/battlepass/php/admin/save_period.php?id=<?= htmlspecialchars($id) ?>" >
                    <input type="date" name="date_start" value="<?= htmlspecialchars($period['date_start']) ?>">
                    <input type="date" name="date_end" value="<?= htmlspecialchars($period['date_end']) ?>">
                    <button type="submit">Отправить</button>
                </form>
            </div>
        </div>
    </body>
</html>

<?php
    exit;
}

if ($_GET['operation'] == 'del')
{
    $stmt = $db->prepare("DELETE FROM period WHERE id = ?");
    $stmt->execute([$id]);

//5. Вместо echo: отправляем пользователя на другой файл
header("Location: /battlepass/view/admin.php?deleted_period=1");
exit;
}
?>
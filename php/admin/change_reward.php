<?php
    require_once("../db.php");

    $id = $_GET['id'];
    if ($_GET['operation'] == 'edit')
    {
        $stmt = $db->prepare("SELECT * FROM rewards WHERE id = ?");
        $stmt->execute([$id]);
        $reward = $stmt->fetch(PDO::FETCH_ASSOC);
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
                <form id="my-form" method="post" enctype="multipart/form-data" action="/battlepass/php/admin/edit_reward.php?id=<?= htmlspecialchars($reward['id'])?>&operation=edit" >
                    <input type="text" name="type_reward" placeholder="Тип" value="<?= htmlspecialchars($reward['type']) ?>">
                    <input type="text" name="text_reward" placeholder="Формулировка" value="<?= htmlspecialchars($reward['text']) ?>">
                    <input type="file" name="img_reward" placeholder="Иконка награды" >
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
    $stmt = $db->prepare("SELECT * FROM rewards WHERE id = ?");
    $stmt->execute([$id]);
    $reward = $stmt->fetch(PDO::FETCH_ASSOC);
    if($reward['status'] == 'active')
        $status = 'delete';
    if ($reward['status']  == 'delete')
        $status = 'active';
    $sql = "UPDATE rewards SET status = ? WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $status,
        $id
    ]);
header("Location: /battlepass/view/admin.php?edited_reward=1&category=types");
exit;
}

if ($_GET['operation'] == 'del')
{
    $stmt = $db->prepare("DELETE FROM rewards WHERE id = ?");
    $stmt->execute([$id]);

//5. Вместо echo: отправляем пользователя на другой файл
header("Location: /battlepass/view/admin.php?deleted_reward=1&category=types");
exit;
}
?>
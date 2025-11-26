<?php
 include('../php/now_status.php');
?>

<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title> Боевой Пропуск - Основа </title>
        <link rel="icon" href="../img/1.png" type="image/x-icon">
        <!-- Описание стилей -->
        <link rel="stylesheet" href="/battlepass/css/bp_style.css">
        <!-- Подключение скриптов -->
        <script src="../js/content.js"></script>
        <script src="../js/user_redirect.js"></script>
    </head>
    <body>
        <!--Меню-->
        <header>
            <div class="heads">
                <h1>Жемчужный гимн</h1>
                <form action="/battlepass/view/admin.php">
                    <button class="image-button" style="background-image: url('../img/admin.png');"></button>
                </form>
            </div>

            <div class="navigation">
                <nav class="nav_items">
                    <a class="nav_item"
                        onclick='linkcontent("/battlepass/view/user/user_tasks.html", "submenu");'>Задания</a>
                    <a class="nav_item"
                        onclick='linkcontent("/battlepass/php/user/user_levels.php", "content");'>Уровни</a>
                    <a class="nav_item"
                        onclick='linkcontent("/battlepass/php/user/user_bank.php", "content");'>Копилка</a>
                </nav>
            </div>
            <div class="navigation submenu" id="submenu"></div>
        </header>
        <div style="width:100%; text-align: center; margin-top: 15px;">
            <div style="width: 95%; margin: auto auto auto auto; display: flex; justify-content: space-between;">
                <a>Прогресс уровня <?= $xp_level ?>/1000</a>
                <a>Лимит опыта этой недели <?= $xp_week ?>/10000</a>
            </div>
            <progress value="<?= $xp_level ?>" max="1000"></progress>
        </div>
        <!--Контент-->
        <div class="content" id="content">
        </div>
        <div class="end-message"><?= htmlspecialchars($end_message) ?></div>
    </body>
</html>
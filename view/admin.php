<?php
 include('../php/now_status.php');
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
        <script src="../js/rewards_redirect.js"></script>
        <script src="../js/tasks_redirect.js"></script>
        <script src="../js/period_redirect.js"></script>
    </head>
    <body>
        <!--Меню-->
        <header>
            <div class="heads">
                <h1>Панель управления Жемчужным гимном</h1>
                <form action="/battlepass/view/index.php">
                    <button class="image-button" style="background-image: url('../img/index.png');"></button>
                </form>
            </div>

            <div class="navigation">
                <nav class="nav_items">
                    <a class="nav_item"
                        onclick='linkcontent("/battlepass/view/admin/admin_tasks.html", "submenu");'>Задания</a>
                    <a class="nav_item"
                        onclick='linkcontent("/battlepass/view/admin/admin_levels.html", "submenu");'>Награды за уровни</a>
                    <a class="nav_item"
                        onclick='linkcontent("/battlepass/php/admin/admin_period.php", "content", check_period_btns);'>Настройка периода</a>
                </nav>
            </div>
            <div class="navigation submenu" id="submenu"></div>
        </header>
        <!--Контент-->
        <div class="content" id="content">
        </div>
        <div class="end-message"><?= htmlspecialchars($end_message) ?></div>
    </body>
</html>
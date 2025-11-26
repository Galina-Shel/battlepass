<?php
require_once("../db.php"); //должен инициализировать $db

//1. Проверка заполненности полей:
if (
    empty($_POST['date_end']) ||
    empty($_POST['date_start'])
) {
    die('Заполните все поля!');
}

//2. Получение данных:
$date_end = $_POST['date_end'];
$date_start = $_POST['date_start'];


//4. SQL запрос на добавление задания:
$sql = "INSERT INTO period (date_end, date_start) VALUES (?, ?)";
$stmt = $db->prepare($sql);
$stmt->execute([
    $date_end,
    $date_start
]);

//5. Вместо echo: отправляем пользователя на другой файл
header("Location: /battlepass/view/admin.php?added_period=1");
exit;
?>

<?php
require_once("../db.php"); //должен инициализировать $db

//1. Проверка заполненности полей:
if (
    empty($_POST['name_task']) ||
    empty($_POST['text_task']) ||
    empty($_POST['category_task']) ||
    empty($_POST['date_end_task']) ||
    empty($_POST['points_task'])
) {
    die('Заполните все поля!');
}

//2. Получение данных:
$name = $_POST['name_task'];
$text = $_POST['text_task'];
$category = $_POST['category_task'];
$date_end = $_POST['date_end_task'];
$status = "active";
$points = $_POST['points_task'];

//3. Загрузка файла или дефолтная картинка:
if (!empty($_FILES['img_task']['name'])) {
    //Если файл загружен – сохраняем его с именем $name.png
    $img_name = $name . ".png";
    $upload_path = "../img/" . $img_name;
    if (!move_uploaded_file($_FILES["img_task"]["tmp_name"], $upload_path)) {
        //Ошибка при сохранении картинки
        die('Ошибка при загрузке картинки!');
    }
} else {
    //Если не загружено – используем дефолтную картинку по категории
    $img_name = $category . ".png";
}

//4. SQL запрос на добавление задания:
$sql = "INSERT INTO tasks (name, text, img, category, date_end, status, points) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $db->prepare($sql);
$stmt->execute([
    $name,
    $text,
    $img_name,
    $category,
    $date_end,
    $status,
    $points
]);

//5. Вместо echo: отправляем пользователя на другой файл
header("Location: /battlepass/view/admin.php?added=1&category=".$category);
exit;
?>

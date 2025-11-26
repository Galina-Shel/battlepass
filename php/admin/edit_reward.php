<?php
require_once("../db.php"); //должен инициализировать $db

//1. Проверка заполненности полей:
if (
    empty($_POST['type_reward']) ||
    empty($_POST['text_reward'])
) {
    die('Заполните все поля!');
}

$id = $_GET['id'];

if ($_GET['operation'] == 'edit')
{
    $stmt = $db->prepare("SELECT * FROM rewards WHERE id = ?");
    $stmt->execute([$id]);
    $reward = $stmt->fetch(PDO::FETCH_ASSOC);
}

//2. Получение данных:
$type = $_POST['type_reward'];
$text = $_POST['text_reward'];
$status = "active";

//3. Загрузка файла или дефолтная картинка:
if (!empty($_FILES['img_reward']['name'])) {
    //Если файл загружен – сохраняем его с именем $name.png
    $img_name = $type . ".png";
    $upload_path = __DIR__ ."/../../img/" . $img_name;
    if (!move_uploaded_file($_FILES["img_reward"]["tmp_name"], $upload_path)) {
        //Ошибка при сохранении картинки
        die('Ошибка при загрузке картинки!');
    }
} else {
    //Если не загружено – используем дефолтную картинку по категории
    $img_name = $reward['img'];
}

//4. SQL запрос на добавление задания:
$sql = "UPDATE rewards SET type = ?, text = ?, img = ?, status = ? WHERE id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([
    $type,
    $text,
    $img_name,
    $status,
    $id
]);

//5. Вместо echo: отправляем пользователя на другой файл
header("Location: /battlepass/view/admin.php?edited_reward=1&category=types");
exit;
?>

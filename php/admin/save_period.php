<?php

include("../db.php");
$date_end = $_POST['date_end'];
$date_start = $_POST['date_start'];


//Подготовим sql
$sql = "UPDATE period SET date_start = ?, date_end = ? WHERE id = ?";
$stmt = $db->prepare($sql);
$stmt -> execute([$date_start, $date_end, $_GET['id']]);

//Можно добавить вывод флеш-сообщения и редирект
header('Location: /battlepass/view/admin.php?edited_period=1');
exit;

?>
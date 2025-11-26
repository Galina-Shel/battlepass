<?php

require("../db.php");
$level_rewards = $_POST['level_reward'];

//Подготовим sql
$sql = "UPDATE levels SET id_reward=? WHERE id=?";
$stmt = $db->prepare($sql);

foreach ($level_rewards as $level_id => $reward_id) {
    //level_id и reward_id должны быть числами для безопасности
    $level_id = intval($level_id);
    $reward_id = intval($reward_id);

    $stmt->execute([$reward_id, $level_id]);
}
//Можно добавить вывод флеш-сообщения и редирект
header('Location: /battlepass/view/admin.php?edited_level=1&category=lvl');
exit;

?>
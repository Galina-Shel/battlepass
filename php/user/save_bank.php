<?php

require "../db.php";
$sql = "UPDATE bank SET total = ? WHERE id_reward = ?";
$stmt = $db -> prepare($sql);
foreach($_POST['count'] as $rewardId => $count) {
    $rewardId = intval($rewardId);
    $count = intval($count);
    $stmt -> execute([$count, $rewardId]);
}
header("Location: /battlepass/view/index.php?bank=1");
?>
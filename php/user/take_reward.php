<?php

require("../db.php");

$level = $_GET['level'];
$reward = $_GET['reward'];

$sql = "SELECT * from levels WHERE id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$level]);
$levels = $stmt->fetch(PDO::FETCH_ASSOC);
if(!empty($levels) && $levels['status'] == 'inprogress'){
$sql = "UPDATE levels SET status = ? WHERE id = ?";
$stmt = $db->prepare($sql);
$stmt->execute(['complete', $level]);

$sql = "SELECT * from bank WHERE id_reward = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$reward]);
$bank = $stmt->fetch(PDO::FETCH_ASSOC);
if(!empty($bank))
{
    $total = $bank['total'] + 1;
    $sql = "UPDATE bank SET total = ? WHERE id_reward = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$total, $bank['id_reward']]);
}
else
{
    $sql = "INSERT INTO bank (id_reward, total) VALUES (?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$reward, 1]);
}

header("Location: /battlepass/view/index.php?taked=1");
}
else
    header("Location: /battlepass/view/index.php?also_take=1");
?>
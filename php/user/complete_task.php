<?php
require("../db.php");
include("../now_status.php");
$category = $_GET['category'];
$id = $_GET['id'];
if ($category == 'daily') {
    $sql = "SELECT * from complete_tasks WHERE id_task = ? AND date_complete = ?";
    $execute = [$id, $now_date->format('Y-m-d')];
}
if ($category == 'weekly') {
    $sql = "SELECT * from complete_tasks WHERE id_task = ? AND date_complete <= ? AND date_complete >= ?";
    $execute = [$id, $week_end->format('Y-m-d'), $week_start->format('Y-m-d')];
}
if ($category == 'event') {
    $sql = "SELECT * from complete_tasks WHERE id_task = ? AND date_complete <= ? AND date_complete >= ?";
    $execute = [$id, $now_period['date_end'], $now_period['date_start']];
}

$stmt = $db->prepare($sql);
$stmt->execute($execute);
$complete_task = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($complete_task)) {
    $sql = "INSERT into complete_tasks (id_task, id_period, date_complete) VALUES (?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
    $id,
    $now_period['id'],
    $now_date->format('Y-m-d')
]);
header("Location: /battlepass/view/index.php?added=1&category=".$category);
}
else
header("Location: /battlepass/view/index.php?also=1&category=".$category);
?>
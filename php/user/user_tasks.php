<?php

include("../now_status.php");
$category = $_GET['category'];
$tasks = [];

$sql = "SELECT * from tasks WHERE category = ? AND status = 'active'";
$stmt = $db->prepare($sql);
$stmt->execute([$category]);

if ($stmt)
{
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if ($category == 'daily')
    $sql = "SELECT * from complete_tasks WHERE id_period = ? AND date_complete = ? AND id_task = ?";
elseif($category == 'weekly')
    $sql = "SELECT * from complete_tasks WHERE id_period = ? AND date_complete >= ? AND date_complete <= ? AND id_task = ?";
elseif($category == 'event')
    $sql = "SELECT * from complete_tasks WHERE id_period = ? AND id_task = ?";

$stmt = $db->prepare($sql);

if (!empty($tasks))
{
?>
<div class="table-center">
<table class="simple-table">
    <tr><th></th><th>Задание</th><th>Баллы</th><th>Статус выполнения</th></tr>
<?php
    foreach ($tasks as $task) {
        if ($category == 'daily')
            $stmt->execute([$now_period['id'], $now_date->format('Y-m-d'), $task['id']]);
        elseif($category == 'weekly')
           $stmt->execute([$now_period['id'], $week_start->format('Y-m-d'), $week_end->format('Y-m-d'), $task['id']]);
        elseif($category == 'event')
             $stmt->execute([$now_period['id'], $task['id']]);
        $complete = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($complete))
            $progress = "complete.png";
        else
            $progress = "noncomplete.png";
        echo "<tr><td><img class='icon' src='../img/".$task['img']."' alt='отсутствует'></td>";
        echo "<td class='text-table'>".$task['text']."</td>";
        echo "<td>".$task['points']."</td>";
        echo "<td>";
        echo "<a href='/battlepass/php/user/complete_task.php?id=".$task['id']."&category=".$task['category']."'><img src='/battlepass/img/".$progress."' alt='".$progress."'></a>";
        echo "</td></tr>";
    }
?>
</table>
</div>
<?php } else { ?>
    <div class="message">
        <h3> На данный момент нет заданий </h3>
    </div>
<?php } ?>
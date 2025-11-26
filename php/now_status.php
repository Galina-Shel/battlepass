<?php
include("db.php");

$now_date = new DateTime('now', new DateTimeZone('Asia/Barnaul'));
$now_date_str = $now_date->format('Y-m-d H:i:s');

$sql = "SELECT * from period WHERE date_end > ? ORDER BY date_end LIMIT 1";
$stmt = $db->prepare($sql);
$stmt->execute([$now_date_str]);
$now_period = $stmt->fetch(PDO::FETCH_ASSOC);

if ($now_period && isset($now_period['date_end'])) {
    $date_end = new DateTime($now_period['date_end']);
    $interval = $now_date->diff($date_end);
    $end_message = "До окончания периода: {$interval->days} д., {$interval->h} ч.";
} else {
    $end_message = "Нет активных периодов";
}



$week_start = new DateTime($now_period['date_start']);
while ($now_date >= (clone $week_start)->modify('+7 days')) {
    $week_start->modify('+7 days');
}
$week_end = (clone $week_start)->modify('+6 days');


function findTaskById($tasks, $id) {
    foreach($tasks as $task) {
        if($task['id'] == $id) return $task;
    }
    return null;
}

$sql = "SELECT * from complete_tasks WHERE id_period = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$now_period['id']]);
$complete_tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
$sql = "SELECT * from tasks";
$stmt = $db->prepare($sql);
$stmt->execute();
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
$week_s = new DateTime($now_period['date_start']);
$xp = 0;
$xp_week = 0;
if(!empty($complete_tasks)){
    while($week_s->format('Y-m-d') <= $week_end->format('Y-m-d')) {
        $week_e = (clone $week_s) -> modify('+6 days');
        $xp_week = 0;
        foreach($complete_tasks as $c_task){
            if ($xp_week < 10000 &&
                $c_task['date_complete'] >= $week_s->format('Y-m-d') &&
                $c_task['date_complete'] <= $week_e->format('Y-m-d')) {
                $task = findTaskById($tasks, $c_task['id_task']);
                $xp_week += $task['points'];
            }
            if ($xp_week > 10000)
                $xp_week = 10000;
        }
        $xp += $xp_week;
        $week_s = (clone $week_s) -> modify('+7 days');
    }
}
$xp_level = $xp % 1000;
$now_level = ($xp - $xp_level)/1000;
$percent = ($xp_level / 1000) * 100;
?>
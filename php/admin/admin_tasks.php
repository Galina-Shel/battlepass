<?php

include("../db.php");
$category = $_GET['category'];
$tasks = [];

if($category == "all")
{
    $sql = "SELECT * from tasks";
    $stmt = $db->query($sql);
}

if($category != "all")
{
    $sql = "SELECT * from tasks WHERE category = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$category]);
}

if ($stmt)
{
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if (!empty($tasks))
{
?>
<div class="table-center">
<table class="simple-table">
    <tr><th>Иконка</th><th>Название</th><th>Текст</th><th>Категория</th><th>Дата окончания</th><th>Баллы</th><th></th></tr>
<?php
    $category = [
        'daily' => 'Ежедневные',
        'weekly' => 'Еженедельные',
        'event' => 'Текущие'
    ];
    $status = [
        'active' => 'active.png',
        'delete' => 'offline.png'
    ];
    foreach ($tasks as $task) {
        
        echo "<tr><td><img class='icon' src='../img/".$task['img']."' alt='отсутствует'></td>";
        echo "<td>".$task['name']."</td>";
        echo "<td>".$task['text']."</td>";
        echo "<td>".$category[$task['category']]."</td>";
        echo "<td>".$task['date_end']."</td>";
        echo "<td>".$task['points']."</td>";
        echo "<td>";
        echo "<a href='/battlepass/php/admin/change_task.php?id=".$task['id']."&operation=edit'><img src='../img/edit.png' alt='Изменить'></a>";
        echo "<a href='/battlepass/php/admin/change_task.php?id=".$task['id']."&operation=status'><img src='../img/".$status[$task['status']]."' alt='".$task['status']."'></a>";
        echo "<a href='/battlepass/php/admin/change_task.php?id=".$task['id']."&operation=del'><img src='../img/del.png' alt='Удалить'></a>";
        echo "</td></tr>";
    }
?>
</table>
</div>

<div class="message">
    <h3> Добавить еще задания? </h3>
    <button class="image-button icon-button" id="show-add-task" style="background-image: url('../img/+.png');"></button>
</div>
<div id="add-task"></div>

<?php } else { ?>
    <div class="message">
        <h3> На данный момент нет заданий </h3>
        <button class="image-button icon-button" id="show-add-task" style="background-image: url('../img/+.png');"></button>
    </div>
    <div id="add-task"></div>
<?php } ?>

<?php

include("../db.php");

$sql = "SELECT * from period";
$stmt = $db->query($sql);
if ($stmt)
{
    $periods = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
$date = date('Y-m-d');

if (!empty($periods))
{
?>
<div class="table-center">
<table class="simple-table">
    <tr><th>Дата начала</th><th>Дата конца</th><th>Статус</th><th></th></tr>
<?php
    foreach ($periods as $period) {
        echo "<tr><td>".date('d-m-Y', strtotime($period['date_start']))."</td>";
        echo "<td>".date('d-m-Y', strtotime($period['date_end']))."</td>";
        if ($period['date_end'] < $date)
            echo "<td> Прошедший </td>";
        else
            echo "<td> Текущий </td>";
        echo "<td><a href='/battlepass/php/admin/change_period.php?id=".$period['id']."&operation=edit'><img src='../img/edit.png' alt='Изменить'></a>";
        echo "<a href='/battlepass/php/admin/change_period.php?id=".$period['id']."&operation=del'><img src='../img/del.png' alt='Удалить'></a>";
        echo "</td></tr>";
    }
?>
</table>
</div>

<div class="message">
    <h3> Добавить еще период? </h3>
    <button class="image-button icon-button" id="show-add-period" style="background-image: url('../img/+.png');"></button>
</div>
<div id="add-period"></div>

<?php } else { ?>
    <div class="message">
        <h3> На данный момент нет периодов </h3>
        <button class="image-button icon-button" id="show-add-period" style="background-image: url('../img/+.png');"></button>
    </div>
    <div id="add-period"></div>
<?php } ?>
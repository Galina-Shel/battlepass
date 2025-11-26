<?php

include("../db.php");
$category = $_GET['category'];
$tasks = [];

    $sql = "SELECT * from levels";
    $stmt = $db->query($sql);
    $levels = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sql = "SELECT * from rewards";
    $stmt = $db->query($sql);
    $rewards = $stmt->fetchAll(PDO::FETCH_ASSOC);


if ($category == "lvl" && !empty($levels))
{
?>

<form method="post" action="/battlepass/php/admin/save_level.php">
    <div class="table-scroll">
        <table class="simple-table table-level">
        <tr>
            <th></th>
            <?php foreach ($levels as $level): ?>
                <th><?= $level['id'] ?></th>
            <?php endforeach; ?>
        </tr>
        <tr>
            <th>Награда</th>
            <?php foreach ($levels as $level): ?>
                <td>
                    <select class="level-select" name='level_reward[<?= $level['id']; ?>]'>
                        <?php foreach($rewards as $rew): ?>
                            <option value='<?= $rew['id']; ?>'
                                <?= $level['id_reward'] == $rew['id'] ? "selected" : "" ?>>
                                <?= $rew['type']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            <?php endforeach; ?>
        </tr>
        </table>
    </div>
    <button class="nice-button" type="submit">Сохранить</button>
</form>

<?php } elseif ($category == "lvl" && empty($levels)) { ?>
    <div class="message">
        <h3> На данный момент нет уровней </h3>
        <button class="image-button icon-button" id="show-add-level" style="background-image: url('../img/+.png');"></button>
    </div>
    <div id="add-level"></div>
<?php } 



if ($category == "types" && !empty($rewards)){
?>

<div class="table-center">
<table class="simple-table">
    <tr><th>Иконка</th><th>Тип</th><th>Текст</th><th></th></tr>
<?php
    $status = [
        'active' => 'active.png',
        'delete' => 'offline.png'
    ];
    foreach ($rewards as $reward) {
        echo "<tr><td><img class='icon' src='../img/".$reward['img']."' alt='отсутствует'></td>";
        echo "<td>".$reward['type']."</td>";
        echo "<td>".$reward['text']."</td>";
        echo "<td>";
        echo "<a href='/battlepass/php/admin/change_reward.php?id=".$reward['id']."&operation=edit'><img src='../img/edit.png' alt='Изменить'></a>";
        echo "<a href='/battlepass/php/admin/change_reward.php?id=".$reward['id']."&operation=status'><img src='../img/".$status[$reward['status']]."' alt='".$reward['status']."'></a>";
        echo "<a href='/battlepass/php/admin/change_reward.php?id=".$reward['id']."&operation=del'><img src='../img/del.png' alt='Удалить'></a>";
        echo "</td></tr>";
    }
?>
</table>
</div>

<div class="message">
    <h3> Добавить еще награды? </h3>
    <button class="image-button icon-button" id="show-add-reward" style="background-image: url('../img/+.png');"></button>
</div>
<div id="add-reward"></div>

<?php } elseif ($category == "types" && empty($levels)) { ?>
    <div class="message">
        <h3> На данный момент нет наград </h3>
        <button class="image-button icon-button" id="show-add-reward" style="background-image: url('../img/+.png');"></button>
    </div>
    <div id="add-reward"></div>
<?php } ?>
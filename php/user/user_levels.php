<?php

include("../now_status.php");
$tasks = [];

$sql = "SELECT * from levels";
$stmt = $db->query($sql);
$levels = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * from rewards";
$stmt = $db->query($sql);
$rewards = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!empty($levels))
{
?>
<div class="table-scroll">
    <table class="simple-table table-level">
    <tr>
        <th></th>
        <?php foreach ($levels as $level): ?>
            <th
            <?php if ($level['status'] === 'inprogress' && $level['id'] <= $now_level): ?>
                style="color: red;"
            <?php endif; ?>
            ><?= $level['id'] ?></th>
        <?php endforeach; ?>
    </tr>
    <tr>
        <th>Награда</th>
        <?php foreach ($levels as $level): ?>
            <td>
                <?php foreach($rewards as $rew){
                    if ($level['id_reward'] == $rew['id'])
                        if ($level['status'] === 'inprogress' && $level['id'] <= $now_level) {
                            echo "<a href='/battlepass/php/user/take_reward.php?level=".$level['id']."&reward=".$rew['id']."'>
                                <img class='icon' src='/battlepass/img/" . $rew['img'] . "' alt='" . $rew['img'] . "'>
                                </a>";
                        }
                        else {
                            echo "<a>
                                <img class='icon' src='/battlepass/img/" . $rew['img'] . "' alt='" . $rew['img'] . "'>
                                </a>";
                        }
                } ?>
                </select>
            </td>
        <?php endforeach; ?>
    </tr>
    </table>
</div>

<?php } elseif (empty($levels)) { ?>
    <div class="message">
        <h3> На данный момент нет уровней </h3>
        <button class="image-button icon-button" id="show-add-level" style="background-image: url('../img/+.png');"></button>
    </div>
    <div id="add-level"></div>
<?php }; ?>
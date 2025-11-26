<?php

require("../db.php");

$sql = "SELECT * from bank";
$stmt = $db->prepare($sql);
$stmt->execute();
$bank = $stmt->fetchAll(PDO::FETCH_ASSOC);
if(!empty($bank)){
    $sql = "SELECT * from rewards";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $tmp_rewards = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $rewards = [];
    foreach ($tmp_rewards as $reward) {
        $rewards[$reward['id']] = $reward;
    }
    if(!empty($rewards)) {
        echo "<form method='post' action='/battlepass/php/user/save_bank.php'>";
        echo "<div class='table-center'>
                <table class='simple-table'>";
        echo "<tr><th>Иконка</th><th>Тип</th><th>Текст</th><th>Количество</th></tr>";
        foreach($bank as $i => $b) {
            $input_id = "count_{$i}";
            $btn_id = "minus_{$i}";
            echo "<tr>
                    <td><img class='icon' src='/battlepass/img/".$rewards[$b['id_reward']]['img']."' alt='изображение отсутствует'></td>
                    <td>".$rewards[$b['id_reward']]['type']."</td>
                    <td>".$rewards[$b['id_reward']]['text']."</td>
                    <td>
                        <input 
                            class='input'
                            type='number' 
                            id='$input_id' 
                            name='count[{$b['id_reward']}]' 
                            value='".$b['total']."' 
                            min='0' 

                            style='width:40px; text-align:center;'>
                    </td>
                </tr>";
        }
        echo "</table></div>";
        echo "<button type='submit'>Обновить банк</button></form>";
    }
    else {
        ?>
        <div class="message">
            <h3> На данный момент нет наград </h3>
        </div>
        <?php
    }
}
else {
        ?>
        <div class="message">
            <h3> На данный момент банк пуст </h3>
        </div>
        <?php
    }

?>
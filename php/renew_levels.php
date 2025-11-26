<?php
include("db.php");
$sql = "SELECT * FROM levels";
$stmt = $db->prepare($sql);
$stmt->execute();
$levels = $stmt->fetchAll(PDO::FETCH_ASSOC); 
$sql = "UPDATE levels SET status = 'inprogress' WHERE id = ?";
foreach ($levels as $level) {
    $stmt = $db->prepare($sql);
    $stmt->execute([$level['id']]);
}
?>

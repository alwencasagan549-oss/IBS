<?php
require_once('c:/xampp/htdocs/IBS/config.php');
$record_id = 35;
$q = $conn->query("SELECT * FROM record_item_list WHERE record_id = '$record_id'");
echo "Record $record_id items in list: " . $q->num_rows . "\n";
while($r = $q->fetch_assoc()){
    echo "  Item ID: " . $r['item_id'] . "\n";
}
?>

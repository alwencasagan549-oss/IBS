<?php
require_once('../../config.php');
$record_id = 37;
$q = $conn->query("SELECT * FROM record_item_list WHERE record_id = '$record_id'");
echo "Record $record_id items in list: " . $q->num_rows . "\n";
while($r = $q->fetch_assoc()){
    echo "  Item ID: " . $r['item_id'] . "\n";
}

$q2 = $conn->query("SELECT * FROM record_meta WHERE record_id = '$record_id' AND meta_name = 'item_id'");
echo "Record $record_id items in meta: " . $q2->num_rows . "\n";
?>

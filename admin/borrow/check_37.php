<?php
require_once('c:/xampp/htdocs/IBS/config.php');
$record_id = 37;
$q = $conn->query("SELECT * FROM record_item_list WHERE record_id = '$record_id'");
if($q->num_rows > 0){
    echo "Found " . $q->num_rows . " items for Record $record_id\n";
    while($r = $q->fetch_assoc()){
        echo "  Item ID: " . $r['item_id'] . "\n";
    }
}else{
    echo "NO items found for Record $record_id in list\n";
}
?>

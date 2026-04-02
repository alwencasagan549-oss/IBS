<?php
require_once('c:/xampp/htdocs/IBS/config.php');
$qry = $conn->query("SELECT * FROM record_item_list");
echo "Total items in list: " . $qry->num_rows . "\n";
while($row = $qry->fetch_assoc()){
    echo "  RecID: " . $row['record_id'] . " ItemID: " . $row['item_id'] . "\n";
}
?>

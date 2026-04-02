<?php
require_once('../../config.php');
$qry = $conn->query("SELECT * FROM record_meta WHERE meta_name = 'item_id'");
echo "Total records with item_id in meta: " . $qry->num_rows . "\n";
while($row = $qry->fetch_assoc()){
    echo "  Record ID: " . $row['record_id'] . " Item ID: " . $row['meta_value'] . "\n";
}
?>

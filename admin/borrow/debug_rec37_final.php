<?php
require_once('c:/xampp/htdocs/IBS/config.php');
$record_id = 37;
echo "Inspecting Record 37:\n";

$meta_qry = $conn->query("SELECT * FROM record_meta where record_id = '{$record_id}'");
echo "Meta Data:\n";
while($meta = $meta_qry->fetch_assoc()){
    echo "  [" . $meta['meta_name'] . "] = [" . $meta['meta_value'] . "]\n";
}

$items = $conn->query("SELECT * FROM record_item_list where record_id = '{$record_id}'");
echo "Record Item List:\n";
while($item = $items->fetch_assoc()){
    echo "  Item ID: [" . $item['item_id'] . "]\n";
}
?>

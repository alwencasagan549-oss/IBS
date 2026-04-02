<?php
require_once('c:/xampp/htdocs/IBS/config.php');
$record_id = 37;
$f = fopen('c:/xampp/htdocs/IBS/admin/borrow/rec37_full.txt', 'w');
fwrite($f, "Inspecting Record 37:\n");

$meta_qry = $conn->query("SELECT * FROM record_meta where record_id = '{$record_id}'");
fwrite($f, "Meta Data:\n");
while($meta = $meta_qry->fetch_assoc()){
    fwrite($f, "  [" . $meta['meta_name'] . "] = [" . $meta['meta_value'] . "]\n");
}

$items = $conn->query("SELECT * FROM record_item_list where record_id = '{$record_id}'");
fwrite($f, "Record Item List:\n");
while($item = $items->fetch_assoc()){
    fwrite($f, "  Item ID: [" . $item['item_id'] . "]\n");
}
fclose($f);
echo "Done\n";
?>

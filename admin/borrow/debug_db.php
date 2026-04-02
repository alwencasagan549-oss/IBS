<?php
require_once('../../config.php');
$qry = $conn->query("SELECT * from `record_list` where delete_flag = 0 and `type` = 1 order by abs(unix_timestamp(`created_at`)) asc ");
while($row = $qry->fetch_assoc()){
    echo "Record ID: " . $row['id'] . " Code: " . $row['code'] . "\n";
    
    $meta_qry = $conn->query("SELECT * FROM `record_meta` where record_id = '{$row['id']}'");
    while($meta = $meta_qry->fetch_assoc()){
        echo "  Meta: " . $meta['meta_name'] . " = " . $meta['meta_value'] . "\n";
    }
    
    $items = $conn->query("SELECT * FROM `record_item_list` where record_id = '{$row['id']}'");
    while($item = $items->fetch_assoc()){
        echo "  Item ID: " . $item['item_id'] . "\n";
    }
    
    $accessories = $conn->query("SELECT * FROM `record_accessory_list` where record_id = '{$row['id']}'");
    while($acc = $accessories->fetch_assoc()){
        echo "  Accessory ID: " . $acc['accessory_id'] . "\n";
    }
    echo "-------------------\n";
}
?>

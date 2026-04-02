<?php
require_once('../../config.php');
$record_id = 37;

echo "1. Simple select from record_item_list:\n";
$q1 = $conn->query("SELECT * FROM record_item_list WHERE record_id = '{$record_id}'");
echo "Rows: " . $q1->num_rows . "\n";
while($r = $q1->fetch_assoc()){
    echo "  Item ID: " . $r['item_id'] . "\n";
    $item_id = $r['item_id'];
    
    echo "  2. Join with item_list:\n";
    $q2 = $conn->query("SELECT * FROM item_list WHERE id = '{$item_id}'");
    if($r2 = $q2->fetch_assoc()){
        echo "    Found item. Delete flag: " . $r2['delete_flag'] . " Category ID: " . $r2['category_id'] . "\n";
        $cat_id = $r2['category_id'];
        
        echo "    3. Join with category_list:\n";
        $q3 = $conn->query("SELECT * FROM category_list WHERE id = '{$cat_id}'");
        if($r3 = $q3->fetch_assoc()){
            echo "      Found category. Name: " . $r3['name'] . " Delete flag: " . $r3['delete_flag'] . " Type: " . $r3['type'] . "\n";
        }else{
            echo "      Category NOT FOUND for ID: " . $cat_id . "\n";
        }
    }else{
        echo "    Item NOT FOUND for ID: " . $item_id . "\n";
    }
}
?>

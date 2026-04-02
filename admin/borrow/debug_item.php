<?php
require_once('../../config.php');
$item_id = 20;
$item_qry = $conn->query("SELECT * FROM `item_list` WHERE id = '{$item_id}'");
if($item_row = $item_qry->fetch_assoc()){
    echo "Item ID: " . $item_row['id'] . " LabID: " . $item_row['LabID'] . " Delete Flag: " . $item_row['delete_flag'] . " Category ID: " . $item_row['category_id'] . "\n";
    $cat_qry = $conn->query("SELECT * FROM `category_list` WHERE id = '{$item_row['category_id']}'");
    if($cat_row = $cat_qry->fetch_assoc()){
        echo "Category ID: " . $cat_row['id'] . " Name: " . $cat_row['name'] . " Delete Flag: " . $cat_row['delete_flag'] . "\n";
    }else{
        echo "Category not found!\n";
    }
}else{
    echo "Item not found!\n";
}
?>

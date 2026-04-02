<?php
require_once('c:/xampp/htdocs/IBS/config.php');

$conn->begin_transaction();
try {
    echo "Starting migration...\n";

    // 1. Migrate item_id from record_meta to record_item_list
    $item_meta_qry = $conn->query("SELECT * FROM record_meta WHERE meta_name = 'item_id'");
    $item_count = 0;
    while($row = $item_meta_qry->fetch_assoc()){
        $record_id = $row['record_id'];
        $item_id = $row['meta_value'];

        // Check if it already exists in record_item_list to avoid duplicates
        $check = $conn->query("SELECT * FROM record_item_list WHERE record_id = '$record_id' AND item_id = '$item_id'");
        if($check->num_rows == 0){
            $conn->query("INSERT INTO record_item_list (record_id, item_id) VALUES ('$record_id', '$item_id')");
            $item_count++;
        }
        // Delete from meta
        $conn->query("DELETE FROM record_meta WHERE id = '{$row['id']}'");
    }
    echo "Migrated $item_count item_id entries.\n";

    // 2. Migrate accessory_id from record_meta to record_accessory_list
    $acc_meta_qry = $conn->query("SELECT * FROM record_meta WHERE meta_name = 'accessory_id'");
    $acc_count = 0;
    while($row = $acc_meta_qry->fetch_assoc()){
        $record_id = $row['record_id'];
        $accessory_id = $row['meta_value'];

        // Check if it already exists in record_accessory_list
        $check = $conn->query("SELECT * FROM record_accessory_list WHERE record_id = '$record_id' AND accessory_id = '$accessory_id'");
        if($check->num_rows == 0){
            $conn->query("INSERT INTO record_accessory_list (record_id, accessory_id) VALUES ('$record_id', '$accessory_id')");
            $acc_count++;
        }
        // Delete from meta
        $conn->query("DELETE FROM record_meta WHERE id = '{$row['id']}'");
    }
    echo "Migrated $acc_count accessory_id entries.\n";

    $conn->commit();
    echo "Migration completed successfully!\n";

} catch (Exception $e) {
    $conn->rollback();
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>

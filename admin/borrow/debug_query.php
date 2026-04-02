<?php
require_once('../../config.php');
$record_id = 37;
$cat_labid_sql = "
    SELECT DISTINCT CONCAT(c.name, '/', i.LabID) as cat_labid
    FROM `record_item_list` ril
    INNER JOIN `item_list` i ON ril.item_id = i.id
    INNER JOIN `category_list` c ON i.category_id = c.id
    WHERE ril.record_id = '{$record_id}' AND c.delete_flag = 0 AND i.delete_flag = 0
    UNION
    SELECT DISTINCT CONCAT(c.name, '/', a.batch) as cat_labid
    FROM `record_accessory_list` ral
    INNER JOIN `accessory_list` a ON ral.accessory_id = a.id
    INNER JOIN `category_list` c ON a.category_id = c.id
    WHERE ral.record_id = '{$record_id}' AND c.delete_flag = 0 AND a.delete_flag = 0
    ORDER BY cat_labid
";
$cat_labid_qry = $conn->query($cat_labid_sql);
echo "Rows: " . $cat_labid_qry->num_rows . "\n";
while ($cl_row = $cat_labid_qry->fetch_assoc()) {
    echo "  Cat/LabID: [" . $cl_row['cat_labid'] . "]\n";
}
?>

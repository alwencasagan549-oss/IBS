<?php
require_once '../config.php';

class AccessoriesDamage {
    private $conn;
    private $settings;

    public function __construct() {
        global $_settings;
        $this->settings = $_settings;
        $this->conn = $this->settings->conn;
    }

    function save_damage(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k =>$v){
            if(!in_array($k, ['id']) && !is_numeric($k)){
                if(!empty($data)) $data .=" , ";
                $data .= " `{$k}` = '{$v}' ";
            }
        }
        if(empty($id)){
            $code = "SELECT MAX(CAST(SUBSTRING(`code`, 3) AS UNSIGNED)) from `accessories_damage_list` where `code` REGEXP '^D-[0-9]+$'";
            $code_iterator = 1;
            $qry = $this->conn->query($code);
            if($qry){
                $row = $qry->fetch_assoc();
                $code_iterator = $row['MAX(CAST(SUBSTRING(`code`, 3) AS UNSIGNED))'] + 1;
            }
            $__code = sprintf('D-%010d', $code_iterator);
            if(!empty($data)) $data .=" , ";
            $data .= " `code` = '{$__code}' ";
            $sql = "INSERT INTO `accessories_damage_list` set {$data} ";
        }else{
            $sql = "UPDATE `accessories_damage_list` set {$data} where id = '{$id}' ";
        }
            $save = $this->conn->query($sql);
        if($save){
            $cid = !empty($id) ? $id : $this->conn->insert_id;
            // Decrease availability when creating new damage with status 0 (unfixed)
            if(empty($id) && isset($status) && $status == 0){
                $quantity = isset($quantity) ? (int)$quantity : 1;
                $this->conn->query("UPDATE accessory_list SET available = available - {$quantity} WHERE id = '{$accessory_id}'");
            }
            $resp['cid'] = $cid;
            $resp['status'] = 'success';
            if(empty($id))
                $resp['msg'] = "New Damaged accessory has been saved successfully.";
            else
                $resp['msg'] = " Damaged accessory has been updated successfully.";
        }else{
            $resp['status'] = 'failed';
            $resp['err'] = $this->conn->error."[{$sql}]";
        }
        // 	$this->settings->set_flashdata('success',$resp['msg']);
            return json_encode($resp);
    }
    function delete_damage(){
        extract($_POST);
        $del = $this->conn->query("UPDATE `accessories_damage_list` set `delete_flag` = 1 where id = '{$id}'");
        if($del){
            $resp['status'] = 'success';
            $this->settings->set_flashdata('success'," Accessories Damage has been deleted successfully.");
        }else{
            $resp['status'] = 'failed';
            $resp['error'] = $this->conn->error;
        }
        return json_encode($resp);

    }
    function fix_damage(){
        extract($_POST);
        $update = $this->conn->query("UPDATE `accessories_damage_list` set `status` = 1 where id = '{$id}'");
        if($update){
            // Get accessory_id and quantity from accessories_damage_list
            $accessory_qry = $this->conn->query("SELECT accessory_id, quantity FROM accessories_damage_list WHERE id = '{$id}'");
            if($accessory_qry->num_rows > 0){
                $accessory_data = $accessory_qry->fetch_assoc();
                $accessory_id = $accessory_data['accessory_id'];
                $quantity = isset($accessory_data['quantity']) ? (int)$accessory_data['quantity'] : 1;
                $this->conn->query("UPDATE accessory_list SET available = available + {$quantity} WHERE id = '{$accessory_id}'");
            }
            $resp['status'] = 'success';
            $this->settings->set_flashdata('success'," Accessories Damage has been fixed successfully.");
        }else{
            $resp['status'] = 'failed';
            $resp['error'] = $this->conn->error;
        }
        return json_encode($resp);
    }
}

$action = isset($_GET['f']) ? $_GET['f'] : '';
if($action == 'save_damage' || $action == 'delete_damage' || $action == 'fix_damage'){
    $AccessoriesDamage = new AccessoriesDamage();
    switch($action){
        case 'save_damage':
            echo $AccessoriesDamage->save_damage();
            break;
        case 'delete_damage':
            echo $AccessoriesDamage->delete_damage();
            break;
        case 'fix_damage':
            echo $AccessoriesDamage->fix_damage();
            break;
    }
}
?>

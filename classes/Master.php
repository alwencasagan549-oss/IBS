<?php
require_once('../config.php');
require_once('Utils.php');
Class Master extends DBConnection {
	private $settings;
	public function __construct(){
		global $_settings;
		$this->settings = $_settings;
		parent::__construct();
	}
	public function __destruct(){
		parent::__destruct();
	}
	function capture_err(){
		if(!$this->conn->error)
			return false;
		else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
			return json_encode($resp);
			exit;
		}
	}
	function delete_img(){
		extract($_POST);
		if(is_file($path)){
			if(unlink($path)){
				$resp['status'] = 'success';
			}else{
				$resp['status'] = 'failed';
				$resp['error'] = 'failed to delete '.$path;
			}
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = 'Unkown '.$path.' path';
		}
		return json_encode($resp);
	}
	function save_category(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				if(!is_numeric($v))
					$v = $this->conn->real_escape_string(htmlspecialchars($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `category_list` where `name` = '{$this->conn->real_escape_string($name)}' and delete_flag = 0 ".(!empty($id) ? " and id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Category already exists.";
			return json_encode($resp);
			exit;
		}
		if(empty($id)){
			$stmt = $this->conn->prepare("INSERT INTO `category_list` SET {$data}");
		}else{
			$id = (int)$id;
			$stmt = $this->conn->prepare("UPDATE `category_list` SET {$data} WHERE id = ?");
			$stmt->bind_param('i', $id);
		}
		$save = $stmt->execute();
		if($save){
			$cid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['cid'] = $cid;
			$resp['status'] = 'success';
			if(empty($id))
				$resp['msg'] = "New Category successfully saved.";
			else
				$resp['msg'] = "Category successfully updated.";
			
			// Only process image if we have a valid category ID
			if(!empty($cid) && !empty($_FILES['img']['tmp_name'])){
				// Check if GD library is available
				if(!extension_loaded('gd') || !function_exists('gd_info')){
					$resp['msg'] .= " Warning: GD library is not installed. Image upload disabled.";
				} else {
					$ext = pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION);
					$dir = "uploads/category_images/";
					if(!is_dir(base_app.$dir))
						mkdir(base_app.$dir);
					$fname = $dir.$cid.'.png';
					$accept = array('image/jpeg','image/png');
					if(!in_array($_FILES['img']['type'],$accept)){
						$resp['msg'] .= "Image file type is invalid";
					}
					$uploadfile = false;
					if($_FILES['img']['type'] == 'image/jpeg'){
						if(function_exists('imagecreatefromjpeg'))
							$uploadfile = imagecreatefromjpeg($_FILES['img']['tmp_name']);
						else
							$resp['msg'] .= " JPEG processing not available.";
					}
					elseif($_FILES['img']['type'] == 'image/png'){
						if(function_exists('imagecreatefrompng'))
							$uploadfile = imagecreatefrompng($_FILES['img']['tmp_name']);
						else
							$resp['msg'] .= " PNG processing not available.";
					}
					if(!$uploadfile){
						$resp['msg'] .= " Image is invalid or processing failed.";
					} else {
						if(function_exists('imagescale')){
							$temp = imagescale($uploadfile,200,200);
						} else {
							// Fallback: copy image without scaling
							$temp = $uploadfile;
						}
						if(is_file(base_app.$fname))
							unlink(base_app.$fname);
						if(function_exists('imagepng')){
							$upload = imagepng($temp,base_app.$fname);
						} else {
							// Fallback: move uploaded file
							$upload = move_uploaded_file($_FILES['img']['tmp_name'], base_app.$fname);
						}
						if($upload){
							$qry = $this->conn->query("UPDATE category_list set image_path = CONCAT('{$fname}', '?v=',unix_timestamp(CURRENT_TIMESTAMP)) where id = '{$cid}' ");
						}
						if(function_exists('imagedestroy') && $temp !== $uploadfile){
							imagedestroy($temp);
						}
						if(function_exists('imagedestroy') && $uploadfile){
							imagedestroy($uploadfile);
						}
					}
				}
			}
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		// if($resp['status'] == 'success')
		// 	$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_category(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `category_list` set `delete_flag` = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Category successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_item(){
		extract($_POST);
		// Serial ID uniqueness check removed - users can now input custom serial IDs
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){ // Exclude fields that don't exist in item_list table
				if(!empty($data)) $data .=",";
				if(!empty($v) && !is_numeric($v))
				$v = $this->conn->real_escape_string(htmlspecialchars($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}
		// Check for duplicate LabID within the same category
		if(isset($LabID) && isset($category_id)){
			// First validate that the category exists
			$category_check = $this->conn->query("SELECT id FROM `category_list` WHERE id = '{$category_id}' AND delete_flag = 0")->num_rows;
			if($this->capture_err())
				return $this->capture_err();
			if($category_check == 0){
				$resp['status'] = 'failed';
				$resp['msg'] = "Invalid category selected.";
				return json_encode($resp);
				exit;
			}
			
			$check = $this->conn->query("SELECT * FROM `item_list` where `LabID` = '{$this->conn->real_escape_string($LabID)}' and `category_id` = '{$category_id}' and delete_flag = 0 ".(!empty($id) ? " and id != {$id} " : "")." ")->num_rows;
			if($this->capture_err())
				return $this->capture_err();
			if($check > 0){
				$resp['status'] = 'failed';
				$resp['msg'] = "Item LabID already exists.";
				return json_encode($resp);
				exit;
			}
		}
		if(empty($id)){
			$stmt = $this->conn->prepare("INSERT INTO `item_list` SET {$data}");
		}else{
			$id = (int)$id;
			$stmt = $this->conn->prepare("UPDATE `item_list` SET {$data} WHERE id = ?");
			$stmt->bind_param('i', $id);
		}
		$save = $stmt->execute();
		if($save){
			$cid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['cid'] = $cid;
			$resp['status'] = 'success';
			if(empty($id))
				$resp['msg'] = "New Item has been saved successfully.";
			else
				$resp['msg'] = " Item has been updated successfully.";
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		// if($resp['status'] == 'success')
		// 	$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_item(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `item_list` set `delete_flag` = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Item has been deleted successfully.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_record(){
		extract($_POST);
		// Validation for borrowing: check item availability
		// Skip availability check if returned_date is set (item being returned)
		if($type == 1 && (empty($returned_date) || !isset($_POST['returned_date'])) && isset($_POST['item_id']) && is_array($_POST['item_id'])){
			foreach($_POST['item_id'] as $item_id){
				$avail_qry = $this->conn->query("SELECT available FROM item_list WHERE id = '{$item_id}'");
				if($avail_qry->num_rows > 0){
					$avail = $avail_qry->fetch_assoc()['available'];
					if($avail <= 0){
						$resp['status'] = 'failed';
						$resp['msg'] = "The item is not available.";
						return json_encode($resp);
						exit;
					}
				}
			}
		}
		// Validation for borrowing: check accessory availability
		if($type == 1 && (empty($returned_date) || !isset($_POST['returned_date'])) && isset($_POST['accessory_id']) && is_array($_POST['accessory_id'])){
			foreach($_POST['accessory_id'] as $accessory_id){
				$avail_qry = $this->conn->query("SELECT available FROM accessory_list WHERE id = '{$accessory_id}'");
				if($avail_qry->num_rows > 0){
					$avail = $avail_qry->fetch_assoc()['available'];
					if($avail <= 0){
						$resp['status'] = 'failed';
						$resp['msg'] = "The accessory is not available.";
						return json_encode($resp);
						exit;
					}
				}
			}
		}	
		$data = "";
		$record_field = ["type", 'availability', 'user_id'];
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id')) && in_array($k, $record_field)){
				if(!empty($data)) $data .=",";
				if(!empty($v) && !is_numeric($v))
					$v = $this->conn->real_escape_string(htmlspecialchars($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}
		if($type == 1){
			if(empty($returned_date)){
				if(!empty($data)) $data .=",";
				$data .= " `availability` = 0 ";
			}else{
				if(!empty($data)) $data .=",";
				$data .= " `availability` = 1 ";
			}
		}
		if(empty($id)){
			$code_iterator = 0;
			$get_code = $this->conn->query("SELECT `code` FROM `record_list` order by abs(unix_timestamp(`created_at`)) desc limit 1");
			if($get_code->num_rows > 0){
				$code_iterator = $get_code->fetch_assoc()['code'];
				$code_i_ex = explode("-", $code_iterator);
				$code_iterator = $code_i_ex[1] ?? 0;
				$code_iterator = intval($code_iterator) + 1;
			}else{
				$code_iterator++;
			}
			$__code = sprintf('REC-%010d', $code_iterator);
			if(!empty($data)) $data .=",";
			$data .= " `code` = '{$__code}' ";
			if(!empty($data)) $data .=",";
			$data .= " `user_id` = '{$_SESSION['userdata']['id']}' ";
			$sql = "INSERT INTO `record_list` set {$data} ";
		}else{
			$sql = "UPDATE `record_list` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$cid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['cid'] = $cid;
			$prev_returned_date = '';
			if(!empty($id)){
				$prev_qry = $this->conn->query("SELECT meta_value as returned_date FROM record_meta WHERE record_id = '{$id}' AND meta_name = 'returned_date'");
				$prev_returned_date = $prev_qry->num_rows > 0 ? $prev_qry->fetch_assoc()['returned_date'] : '';
			}
			$supported_meta_keys = [];
			foreach($_POST as $k => $v){
				if(!is_array($_POST[$k]) && !in_array($k, $record_field) && $k != "id"){
					$do_exists = $this->conn->query("SELECT `id` from `record_meta` where `record_id` = '{$cid}' and `meta_name` = '{$k}'");
					if($do_exists->num_rows > 0){
						$meta_id = $do_exists->fetch_assoc()['id'];
						$update = $this->conn->query("UPDATE `record_meta` set `meta_value` = '{$this->conn->real_escape_string($v)}' where `id` = '{$meta_id}'");
					}else{
						$insert = $this->conn->query("INSERT INTO `record_meta` set `meta_name` = '{$k}', `meta_value` = '{$this->conn->real_escape_string($v)}', `record_id` = '{$cid}'");
					}
					$supported_meta_keys[] = $k;
				}else if(is_array($_POST[$k]) && $k=="item_id"){
					$rids = [];
					foreach($_POST[$k] as $_k => $item_id ){
						$item_exists = $this->conn->query("SELECT `id` from `record_item_list` where `item_id` = '{$item_id}' and `record_id` = '{$cid}' ");
						if($item_exists->num_rows > 0){
							$rids[]= $item_exists->fetch_array()['id'];
						}else{
							$insert = $this->conn->query("INSERT INTO `record_item_list` set `record_id` = '{$cid}', `item_id` = '{$item_id}'");
							if($insert){
								$rids[] = $this->conn->insert_id;
							}
						}
					}
					$delete = $this->conn->query("DELETE FROM `record_item_list` where `record_id` = '{$cid}' and `id` NOT IN (".implode(",", $rids).")");
				}else if(is_array($_POST[$k]) && $k=="accessory_id"){
					$rids = [];
					foreach($_POST[$k] as $_k => $accessory_id ){
						$accessory_exists = $this->conn->query("SELECT `id` from `record_accessory_list` where `accessory_id` = '{$accessory_id}' and `record_id` = '{$cid}' ");
						if($accessory_exists->num_rows > 0){
							$rids[]= $accessory_exists->fetch_array()['id'];
						}else{
							$insert = $this->conn->query("INSERT INTO `record_accessory_list` set `record_id` = '{$cid}', `accessory_id` = '{$accessory_id}'");
							if($insert){
								$rids[] = $this->conn->insert_id;
							}
						}
					}
					$delete = $this->conn->query("DELETE FROM `record_accessory_list` where `record_id` = '{$cid}' and `id` NOT IN (".implode(",", $rids).")");
				}
			}
			$meta_remove_where = " where `record_id` = '{$cid}'";
			if(!empty($supported_meta_keys)){
				$meta_remove_where .= " and `meta_name` NOT IN ('".implode("', '", $supported_meta_keys)."') ";
			}
			$delete = $this->conn->query("DELETE FROM `record_meta` {$meta_remove_where}");

			// Update item availability
			if($type == 1){
				$items = $this->conn->query("SELECT item_id FROM record_item_list WHERE record_id = '{$cid}'");
				if(empty($id) && empty($returned_date)){
					// New borrow
					while($row = $items->fetch_assoc()){
						$this->conn->query("UPDATE item_list SET available = available - 1 WHERE id = '{$row['item_id']}'");
					}
				}elseif(!empty($id)){
					// Update
					$change = 0;
					if(empty($prev_returned_date) && !empty($returned_date)){
						$change = 1; // returning
					}elseif(!empty($prev_returned_date) && empty($returned_date)){
						$change = -1; // borrowing again
					}
					if($change != 0){
						while($row = $items->fetch_assoc()){
							$this->conn->query("UPDATE item_list SET available = available + {$change} WHERE id = '{$row['item_id']}'");
						}
					}
				}
				// Update accessory availability
				$accessories = $this->conn->query("SELECT accessory_id FROM record_accessory_list WHERE record_id = '{$cid}'");
				if(empty($id) && empty($returned_date)){
					// New borrow
					while($row = $accessories->fetch_assoc()){
						$this->conn->query("UPDATE accessory_list SET available = available - 1 WHERE id = '{$row['accessory_id']}'");
					}
				}elseif(!empty($id)){
					// Update
					$change = 0;
					if(empty($prev_returned_date) && !empty($returned_date)){
						$change = 1; // returning
					}elseif(!empty($prev_returned_date) && empty($returned_date)){
						$change = -1; // borrowing again
					}
					if($change != 0){
						while($row = $accessories->fetch_assoc()){
							$this->conn->query("UPDATE accessory_list SET available = available + {$change} WHERE id = '{$row['accessory_id']}'");
						}
					}
				}
			}

			$resp['status'] = 'success';
			if(empty($id))
				$resp['msg'] = "New record has been added successfully.";
			else
				$resp['msg'] = " Record has been updated successfully.";
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		// if($resp['status'] == 'success')
		// 	$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_record(){
		if($_SESSION['userdata']['login_type'] != 1){
			$resp['status'] = 'failed';
			$resp['msg'] = "Unauthorized. Only Admins can delete records.";
			return json_encode($resp);
			exit;
		}
		extract($_POST);
		$del = $this->conn->query("UPDATE `record_list` set `delete_flag` = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Record has been deleted successfully.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_damage(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				if(!empty($v) && !is_numeric($v))
				$v = $this->conn->real_escape_string(htmlspecialchars($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}

		if(empty($id)){
			$code_iterator = 0;
			$get_code = $this->conn->query("SELECT `code` FROM `record_list` order by abs(unix_timestamp(`created_at`)) desc limit 1");
			if($get_code->num_rows > 0){
				$code_iterator = $get_code->fetch_assoc()['code'];
				$code_i_ex = explode("-", $code_iterator);
				$code_iterator = $code_i_ex[1] ?? 0;
				$code_iterator = intval($code_iterator) + 1;
			}else{
				$code_iterator++;
			}
			$__code = sprintf('D-%010d', $code_iterator);
			if(!empty($data)) $data .=",";
			$data .= " `code` = '{$__code}' ";
			$sql = "INSERT INTO `damage_list` set {$data} ";
		}else{
			$sql = "UPDATE `damage_list` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$cid = !empty($id) ? $id : $this->conn->insert_id;
			// Decrease availability when creating new damage with status 0 (unfixed)
			if(empty($id) && isset($status) && $status == 0){
				$this->conn->query("UPDATE item_list SET available = available - 1 WHERE id = '{$item_id}'");
			}
			$resp['cid'] = $cid;
			$resp['status'] = 'success';
			if(empty($id))
				$resp['msg'] = "New Damaged item has been saved successfully.";
			else
				$resp['msg'] = " Damaged item has been updated successfully.";
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		// if($resp['status'] == 'success')
		// 	$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_damage(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `damage_list` set `delete_flag` = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Damage has been deleted successfully.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function fix_damage(){
		extract($_POST);
		$update = $this->conn->query("UPDATE `damage_list` set `status` = 1 where id = '{$id}'");
		if($update){
			// Get item_id from damage_list
			$item_qry = $this->conn->query("SELECT item_id FROM damage_list WHERE id = '{$id}'");
			if($item_qry->num_rows > 0){
				$item_id = $item_qry->fetch_assoc()['item_id'];
				$this->conn->query("UPDATE item_list SET available = available + 1 WHERE id = '{$item_id}'");
			}
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Damage has been fixed successfully.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function save_reservation(){
		extract($_POST);
		$user_type = $_SESSION['userdata']['login_type'] == 3 ? 1 : 2;
		$user_id = $_SESSION['userdata']['id'];
		
		$stmt = $this->conn->prepare("INSERT INTO `reservations` (user_type, user_id, date_time, status) VALUES (?, ?, ?, 0)");
		$stmt->bind_param('iis', $user_type, $user_id, $date_time);
		$save = $stmt->execute();

		if($save){
			$rid = $this->conn->insert_id;
			$item_stmt = $this->conn->prepare("INSERT INTO `reservation_items` (reservation_id, item_id) VALUES (?, ?)");
			foreach($items as $item_id){
				$item_stmt->bind_param('ii', $rid, $item_id);
				$item_stmt->execute();
			}
			$resp['status'] = 'success';
			$resp['msg'] = "Reservation submitted successfully.";
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function accept_reservation(){
		extract($_POST);
		$id = (int)$id;
		$stmt = $this->conn->prepare("UPDATE reservations SET status = 2 WHERE id = ?");
		$stmt->bind_param('i', $id);
		$stmt->execute();

		$code = 'B-' . date('YmdHis');
		$record_stmt = $this->conn->prepare("INSERT INTO record_list (code, type, availability, user_id, created_at) VALUES (?, 1, 0, 1, NOW())");
		$record_stmt->bind_param('s', $code);
		$record_stmt->execute();
		$record_id = $this->conn->insert_id;

		$meta_stmt = $this->conn->prepare("INSERT INTO record_meta (record_id, meta_name, meta_value) VALUES (?, ?, ?)");
		$now = date('Y-m-d H:i:s');
		$meta_name_borrowed = 'borrowed_date';
		$meta_stmt->bind_param('iss', $record_id, $meta_name_borrowed, $now);
		$meta_stmt->execute();

		$meta_name_res = 'reservation_id';
		$meta_stmt->bind_param('isi', $record_id, $meta_name_res, $id);
		$meta_stmt->execute();

		$res_items_stmt = $this->conn->prepare("SELECT item_id FROM reservation_items WHERE reservation_id = ?");
		$res_items_stmt->bind_param('i', $id);
		$res_items_stmt->execute();
		$items = $res_items_stmt->get_result();

		$rec_item_stmt = $this->conn->prepare("INSERT INTO record_item_list (record_id, item_id) VALUES (?, ?)");
		$update_item_stmt = $this->conn->prepare("UPDATE item_list SET available = available - 1 WHERE id = ?");

		while($row = $items->fetch_assoc()){
			$rec_item_stmt->bind_param('ii', $record_id, $row['item_id']);
			$rec_item_stmt->execute();
			$update_item_stmt->bind_param('i', $row['item_id']);
			$update_item_stmt->execute();
		}
		$resp['status'] = 'success';
		return json_encode($resp);
	}
	function return_reservation(){
		extract($_POST);
		$user_id = $_SESSION['userdata']['id'];
		$login_type = $_SESSION['userdata']['login_type'];
		$id = (int)$id;

		// Ownership check for non-admins
		if($login_type != 1){
			$user_type = ($login_type == 3) ? 1 : 2;
			$check_stmt = $this->conn->prepare("SELECT id FROM reservations WHERE id = ? AND user_id = ? AND user_type = ?");
			$check_stmt->bind_param('iii', $id, $user_id, $user_type);
			$check_stmt->execute();
			if($check_stmt->get_result()->num_rows <= 0){
				$resp['status'] = 'failed';
				$resp['msg'] = "Unauthorized action. You do not own this reservation.";
				return json_encode($resp);
			}
		}

		$update_stmt = $this->conn->prepare("UPDATE reservations SET status = 3 WHERE id = ?");
		$update_stmt->bind_param('i', $id);
		$update_stmt->execute();

		$rec_qry_stmt = $this->conn->prepare("SELECT record_id FROM record_meta WHERE meta_name = 'reservation_id' AND meta_value = ?");
		$rec_qry_stmt->bind_param('i', $id);
		$rec_qry_stmt->execute();
		$record_id_qry = $rec_qry_stmt->get_result();

		if($record_id_qry->num_rows > 0){
			$record_id = $record_id_qry->fetch_assoc()['record_id'];
			$now = date('Y-m-d H:i:s');
			$meta_name_returned = 'returned_date';
			$meta_stmt = $this->conn->prepare("INSERT INTO record_meta (record_id, meta_name, meta_value) VALUES (?, ?, ?)");
			$meta_stmt->bind_param('iss', $record_id, $meta_name_returned, $now);
			$meta_stmt->execute();

			$rec_list_stmt = $this->conn->prepare("UPDATE record_list SET availability = 1 WHERE id = ?");
			$rec_list_stmt->bind_param('i', $record_id);
			$rec_list_stmt->execute();

			$items_stmt = $this->conn->prepare("SELECT item_id FROM record_item_list WHERE record_id = ?");
			$items_stmt->bind_param('i', $record_id);
			$items_stmt->execute();
			$items = $items_stmt->get_result();

			$update_item_stmt = $this->conn->prepare("UPDATE item_list SET available = available + 1 WHERE id = ?");
			while($row = $items->fetch_assoc()){
				$update_item_stmt->bind_param('i', $row['item_id']);
				$update_item_stmt->execute();
			}
		}
		$resp['status'] = 'success';
		return json_encode($resp);
	}
	function cancel_reservation(){
		extract($_POST);
		$user_id = $_SESSION['userdata']['id'];
		$login_type = $_SESSION['userdata']['login_type'];
		$id = (int)$id;

		// Ownership check for non-admins
		if($login_type != 1){
			$user_type = ($login_type == 3) ? 1 : 2;
			$check_stmt = $this->conn->prepare("SELECT id FROM reservations WHERE id = ? AND user_id = ? AND user_type = ?");
			$check_stmt->bind_param('iii', $id, $user_id, $user_type);
			$check_stmt->execute();
			if($check_stmt->get_result()->num_rows <= 0){
				$resp['status'] = 'failed';
				$resp['msg'] = "Unauthorized action. You do not own this reservation.";
				return json_encode($resp);
			}
		}

		$update_stmt = $this->conn->prepare("UPDATE reservations SET status = 4 WHERE id = ?");
		$update_stmt->bind_param('i', $id);
		$update_stmt->execute();
		$resp['status'] = 'success';
		return json_encode($resp);
	}
	function return_borrow(){
		extract($_POST);
		
		// Check if record exists and is not already returned
		$check_returned = $this->conn->query("SELECT meta_value FROM record_meta WHERE record_id = '{$id}' AND meta_name = 'returned_date'")->num_rows;
		if($check_returned > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Item has already been returned.';
			return json_encode($resp);
		}
		
		// Insert returned date
		$insert = $this->conn->query("INSERT INTO record_meta SET record_id = '{$id}', meta_name = 'returned_date', meta_value = DATE(NOW())");
		if(!$insert){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Failed to save returned date: ' . $this->conn->error;
			return json_encode($resp);
		}
		
		// Update record availability
		$update = $this->conn->query("UPDATE record_list SET availability = 1 WHERE id = '{$id}'");
		if(!$update){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Failed to update record: ' . $this->conn->error;
			return json_encode($resp);
		}
		
		// Update item availability
		$items = $this->conn->query("SELECT item_id FROM record_item_list WHERE record_id = '{$id}'");
		while($row = $items->fetch_assoc()){
			$this->conn->query("UPDATE item_list SET available = available + 1 WHERE id = '{$row['item_id']}'");
		}
		
		$resp['status'] = 'success';
		$resp['msg'] = 'Item returned successfully.';
		return json_encode($resp);
	}
	function delete_borrow(){
		if($_SESSION['userdata']['login_type'] != 1){
			$resp['status'] = 'failed';
			$resp['msg'] = "Unauthorized. Only Admins can delete borrow records.";
			return json_encode($resp);
			exit;
		}
		extract($_POST);
		$del = $this->conn->query("UPDATE `record_list` set `delete_flag` = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Borrow record has been deleted successfully.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function save_accessory(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				if(!empty($v) && !is_numeric($v))
				$v = $this->conn->real_escape_string(htmlspecialchars($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}
		if(empty($id)){
			$sql = "INSERT INTO `accessory_list` set {$data} ";
		}else{
			$sql = "UPDATE `accessory_list` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$cid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['cid'] = $cid;
			$resp['status'] = 'success';
			if(empty($id))
				$resp['msg'] = "New Accessory has been saved successfully.";
			else
				$resp['msg'] = " Accessory has been updated successfully.";
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		return json_encode($resp);
	}
	function delete_accessory(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `accessory_list` set `delete_flag` = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Accessory has been deleted successfully.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function backup_database(){
		// Get database connection details
		$host = DB_SERVER;
		$user = DB_USERNAME;
		$pass = DB_PASSWORD;
		$dbname = DB_NAME;
		
		// Create backup filename with timestamp
		$filename = 'backup_' . $dbname . '_' . date('Y-m-d_H-i-s') . '.sql';
		$backup_path = __DIR__ . '/../backups/' . $filename;
		
		// Create backups directory if it doesn't exist
		$backup_dir = __DIR__ . '/../backups';
		if (!file_exists($backup_dir)) {
			mkdir($backup_dir, 0777, true);
		}
		
		// Use mysqldump to create backup
		$command = "C:\\xampp\\mysql\\bin\\mysqldump --host={$host} --user={$user} --password={$pass} --single-transaction --routines --triggers {$dbname} > \"{$backup_path}\"";
		
		// Execute the backup command
		$output = array();
		$return_var = 0;
		exec($command, $output, $return_var);
		
		if ($return_var === 0 && file_exists($backup_path)) {
			$resp['status'] = 'success';
			$resp['filename'] = $filename;
			$resp['filesize'] = filesize($backup_path);
			$resp['message'] = "Database backup created successfully: {$filename}";
		} else {
			$resp['status'] = 'failed';
			$resp['error'] = 'Failed to create database backup. Please check MySQL dump utility and permissions.';
			if (!empty($output)) {
				$resp['error'] .= ' Output: ' . implode("\n", $output);
			}
		}
		
		return json_encode($resp);
	}



}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$sysset = new SystemSettings();
switch ($action) {
	case 'delete_img':
		echo $Master->delete_img();
		break;
	case 'save_category':
		echo $Master->save_category();
		break;
	case 'delete_category':
		echo $Master->delete_category();
		break;
	case 'save_item':
		echo $Master->save_item();
		break;
	case 'delete_item':
		echo $Master->delete_item();
		break;
	case 'save_record':
		echo $Master->save_record();
		break;
	case 'delete_record':
		echo $Master->delete_record();
		break;
	case 'save_damage':
		echo $Master->save_damage();
		break;
	case 'delete_damage':
		echo $Master->delete_damage();
		break;
	case 'fix_damage':
		echo $Master->fix_damage();
		break;
	case 'save_reservation':
		echo $Master->save_reservation();
		break;
	case 'accept_reservation':
		echo $Master->accept_reservation();
		break;
	case 'return_reservation':
		echo $Master->return_reservation();
		break;
	case 'cancel_reservation':
		echo $Master->cancel_reservation();
		break;
	case 'return_borrow':
		echo $Master->return_borrow();
		break;
	case 'delete_borrow':
		echo $Master->delete_borrow();
		break;
	case 'delete_accessory':
		echo $Master->delete_accessory();
		break;
	case 'save_accessory':
		echo $Master->save_accessory();
		break;
	case 'backup_database':
		echo $Master->backup_database();
		break;
	default:
		// echo $sysset->index();
}

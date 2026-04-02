<?php
require_once '../config.php';
class Login extends DBConnection {
	private $settings;
	public function __construct(){
		global $_settings;
		$this->settings = $_settings;

		parent::__construct();
		ini_set('display_errors', 0); // FIXED - Prevents PHP warnings from breaking JSON responses
	}
	public function __destruct(){
		parent::__destruct();
	}
	public function index(){
		echo "<h1>Access Denied</h1> <a href='".base_url."'>Go Back.</a>";
	}
	public function login(){
		extract($_POST);

		$stmt = $this->conn->prepare("SELECT * from users where username = ? ");
		$stmt->bind_param('s',$username);
		$stmt->execute();
		$result = $stmt->get_result();
		if($result->num_rows > 0){
			$res = $result->fetch_array();
			if(password_verify($password, $res['password'])){
				foreach($res as $k => $v){
					if(!is_numeric($k) && $k != 'password'){
						$this->settings->set_userdata($k,$v);
					}
				}
				$this->settings->set_userdata('login_type',1);
				return json_encode(array('status'=>'success'));
			} 
			// Check for old MD5 hash and migrate
			else if(md5($password) === $res['password']){
				$new_hash = password_hash($password, PASSWORD_DEFAULT);
				$this->conn->query("UPDATE users SET password = '$new_hash' WHERE id = {$res['id']}");
				foreach($res as $k => $v){
					if(!is_numeric($k) && $k != 'password'){
						$this->settings->set_userdata($k,$v);
					}
				}
				$this->settings->set_userdata('login_type',1);
				return json_encode(array('status'=>'success'));
			}
			else {
				return json_encode(array('status'=>'incorrect'));
			}
		}else{
			return json_encode(array('status'=>'incorrect'));
		}
	}
	public function logout(){
		if($this->settings->sess_des()){
			redirect('admin/login.php');
		}
	}
	function login_customer(){
		extract($_POST);
		$stmt = $this->conn->prepare("SELECT * from customer_list where email = ? and `password` = ? ");
		$password = md5($password);
		$stmt->bind_param('ss',$email,$password);
		$stmt->execute();
		$result = $stmt->get_result();
		if($result->num_rows > 0){
			$res = $result->fetch_array();
			foreach($res as $k => $v){
				$this->settings->set_userdata($k,$v);
			}
			$this->settings->set_userdata('login_type',2);
			$resp['status'] = 'success';
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = 'Incorrect Email or Password';
		}
		if($this->conn->error){
			$resp['status'] = 'failed';
			$resp['_error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function login_student(){
		extract($_POST);
		$stmt = $this->conn->prepare("SELECT * from students where lrn = ? ");
		$stmt->bind_param('s',$lrn);
		$stmt->execute();
		$result = $stmt->get_result();
		if($result->num_rows > 0){
			$res = $result->fetch_array();
			if(password_verify($password, $res['password'])){
				foreach($res as $k => $v){
					if(!is_numeric($k) && $k != 'password'){
						$this->settings->set_userdata($k,$v);
					}
				}
				$this->settings->set_userdata('login_type',3);
				$resp['status'] = 'success';
			} 
			// Handle legacy MD5 passwords
			else if(md5($password) === $res['password']){
				$new_hash = password_hash($password, PASSWORD_DEFAULT);
				$this->conn->query("UPDATE students SET password = '$new_hash' WHERE id = {$res['id']}");
				foreach($res as $k => $v){
					if(!is_numeric($k) && $k != 'password'){
						$this->settings->set_userdata($k,$v);
					}
				}
				$this->settings->set_userdata('login_type',3);
				$resp['status'] = 'success';
			}
			else {
				$resp['status'] = 'incorrect';
			}
		}else{
			$resp['status'] = 'incorrect';
		}
		return json_encode($resp);
	}
	function login_faculty(){
		extract($_POST);
		$stmt = $this->conn->prepare("SELECT * from faculty where username = ? ");
		$stmt->bind_param('s',$username);
		$stmt->execute();
		$result = $stmt->get_result();
		if($result->num_rows > 0){
			$res = $result->fetch_array();
			if(password_verify($password, $res['password'])){
				foreach($res as $k => $v){
					if(!is_numeric($k) && $k != 'password'){
						$this->settings->set_userdata($k,$v);
					}
				}
				$this->settings->set_userdata('login_type',4);
				$resp['status'] = 'success';
			} 
			// Handle legacy MD5 passwords
			else if(md5($password) === $res['password']){
				$new_hash = password_hash($password, PASSWORD_DEFAULT);
				$this->conn->query("UPDATE faculty SET password = '$new_hash' WHERE id = {$res['id']}");
				foreach($res as $k => $v){
					if(!is_numeric($k) && $k != 'password'){
						$this->settings->set_userdata($k,$v);
					}
				}
				$this->settings->set_userdata('login_type',4);
				$resp['status'] = 'success';
			}
			else {
				$resp['status'] = 'incorrect';
			}
		}else{
			$resp['status'] = 'incorrect';
		}
		return json_encode($resp);
	}
	function signup_student(){
		extract($_POST);
		$required_fields = ['full_name', 'lrn', 'grade_level', 'strand', 'department', 'password'];
		foreach($required_fields as $field){
			if(!isset($_POST[$field]) || empty(trim($_POST[$field]))){
				$resp['status'] = 'failed';
				$resp['msg'] = 'All fields are required.';
				return json_encode($resp);
			}
		}
		$password = password_hash($password, PASSWORD_DEFAULT);
		$stmt = $this->conn->prepare("INSERT INTO students (full_name, lrn, grade_level, strand, department, password) VALUES (?, ?, ?, ?, ?, ?)");
		if(!$stmt){
			return json_encode(['status' => 'failed', 'msg' => 'Database Prepare Failed: ' . $this->conn->error]);
		}
		$stmt->bind_param('ssssss',$full_name,$lrn,$grade_level,$strand,$department,$password);
		$resp = array();
		if($stmt->execute()){
			$resp['status'] = 'success';
		}else{
			$resp['status'] = 'failed';
			if (strpos($this->conn->error, 'Duplicate entry') !== false && strpos($this->conn->error, 'lrn') !== false) {
				$resp['msg'] = 'The LRN you entered is already registered. Please login or check your LRN.';
			} else {
				$resp['msg'] = 'Database Error: ' . $this->conn->error;
			}
		}
		return json_encode($resp);
	}
	function signup_faculty(){
		extract($_POST);
		$password = password_hash($password, PASSWORD_DEFAULT);
		$stmt = $this->conn->prepare("INSERT INTO faculty (full_name, username, teacher_level, department, password) VALUES (?, ?, ?, ?, ?)");
		$stmt->bind_param('sssss',$full_name,$username,$teacher_level,$department,$password);
		$resp = array();
		if($stmt->execute()){
			$resp['status'] = 'success';
		}else{
			$resp['status'] = 'failed';
			if (strpos($this->conn->error, 'Duplicate entry') !== false && strpos($this->conn->error, 'username') !== false) {
				$resp['msg'] = 'The username you entered is already taken. Please choose another.';
			} else {
				$resp['msg'] = 'Database Error: ' . $this->conn->error;
			}
		}
		return json_encode($resp);
	}
	public function logout_customer(){
		if($this->settings->sess_des()){
			redirect('?');
		}
	}
	function logout_student(){
		if($this->settings->sess_des()){
			redirect('admin/login.php');
		}
	}
	function logout_faculty(){
		if($this->settings->sess_des()){
			redirect('admin/login.php');
		}
	}
}
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$auth = new Login();
switch ($action) {
	case 'login':
		echo $auth->login();
		break;
	case 'logout':
		echo $auth->logout();
		break;
	case 'login_customer':
		echo $auth->login_customer();
		break;
	case 'logout_customer':
		echo $auth->logout_customer();
		break;
	case 'login_student':
		echo $auth->login_student();
		break;
	case 'login_faculty':
		echo $auth->login_faculty();
		break;
	case 'signup_student':
		echo $auth->signup_student();
		break;
	case 'signup_faculty':
		echo $auth->signup_faculty();
		break;
	case 'logout_student':
		echo $auth->logout_student();
		break;
	case 'logout_faculty':
		echo $auth->logout_faculty();
		break;
	default:
		echo $auth->index();
		break;
}


<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') 
    $link = "https"; 
else
    $link = "http"; 
$link .= "://"; 
$link .= $_SERVER['HTTP_HOST']; 
$link .= $_SERVER['REQUEST_URI'];
if(!isset($_SESSION['userdata']) && !strpos($link, 'login.php') && !strpos($link, 'signup.php') && (!isset($_GET['page']) || $_GET['page'] != 'login')){
	redirect('admin/login.php');
    exit;
}
if(isset($_SESSION['userdata']) && (strpos($link, 'login.php') || (isset($_GET['page']) && $_GET['page'] == 'login'))){
	redirect('admin/index.php');
    exit;
}
$module = array('','admin','tutor','student','faculty');
if(isset($_SESSION['userdata']) && (strpos($link, 'index.php') || strpos($link, 'admin/')) && $_SESSION['userdata']['login_type'] !=  1){
	echo "<script>alert('Access Denied!');location.replace('".base_url.$module[$_SESSION['userdata']['login_type']]."');</script>";
    exit;
}

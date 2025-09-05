<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
set_exception_handler(function($e) {
	error_log($e);
	header("location: signlog.php?message=System error. Please try again later.");
	exit();
});

if (!isset($_POST['login_email']) || !isset($_POST['login_password'])) {
	header("location: signlog.php?message=Missing login fields.");
	exit();
}

$email = $_POST['login_email'];
$password = $_POST['login_password'];

$con = mysqli_connect("localhost","root","","dimplestar");
if (!$con) {
	header("location: signlog.php?message=Database connection failed.");
	exit();
}

$stmt = mysqli_prepare($con, "SELECT password, salt FROM members WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if(mysqli_stmt_num_rows($stmt) < 1){
	mysqli_stmt_close($stmt);
	header("location: signlog.php?message=Login Failed!");
	exit();
}
mysqli_stmt_bind_result($stmt, $db_password, $db_salt);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
$hash = hash('sha256', $db_salt . hash('sha256', $password));
if($hash != $db_password){
	header("location: signlog.php?message=Login Failed!");
	exit();
}else{
	session_regenerate_id();
	$_SESSION['email'] = $email;
	header("location: index.php");
	exit();
}
?>
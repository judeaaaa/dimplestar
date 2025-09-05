<?php
// Crash safety: error reporting, DB connection check, try-catch, and input validation
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
set_exception_handler(function($e) {
	error_log($e);
	echo '<div style="color:red;">A system error occurred. Please try again later.</div>';
	exit();
});

$con = mysqli_connect("localhost","root","","dimplestar");
if (!$con) {
	die('<div style="color:red;">Database connection failed.</div>');
}

$errors = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
	// Validate all expected POST keys exist
	$required = ['fname','lname','email','password','confirm_password'];
	foreach ($required as $key) {
		if (!isset($_POST[$key])) {
			$errors[$key] = '* Missing field: ' . htmlspecialchars($key);
		}
	}
	if (!isset($errors['fname']) && preg_match("/\S+/", $_POST['fname']) === 0){
		$errors['fname'] = "* First Name is required.";
	}
	if (!isset($errors['lname']) && preg_match("/\S+/", $_POST['lname']) === 0){
		$errors['lname'] = "* Last Name is required.";
	}
	if (!isset($errors['email']) && preg_match("/.+@.+\..+/", $_POST['email']) === 0){
		$errors['email'] = "* Not a valid e-mail address.";
	}
	if (!isset($errors['password']) && preg_match("/.{8,}/", $_POST['password']) === 0){
		$errors['password'] = "* Password Must Contain at least 8 Characters.";
	}
	if (!isset($errors['confirm_password']) && strcmp($_POST['password'], $_POST['confirm_password'])){
		$errors['confirm_password'] = "* Passwords do not match.";
	}

	if(count($errors) === 0){
		$fname = $_POST['fname'];
		$lname = $_POST['lname'];
		$email = $_POST['email'];
		$password = hash('sha256', $_POST['password']);
		function createSalt(){
			$string = md5(uniqid(rand(), true));
			return substr($string, 0, 3);
		}
		$salt = createSalt();
		$password = hash('sha256', $salt . $password);

		$stmt = mysqli_prepare($con, "SELECT 1 FROM members WHERE email = ?");
		mysqli_stmt_bind_param($stmt, "s", $email);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_store_result($stmt);
		$num_row = mysqli_stmt_num_rows($stmt);
		mysqli_stmt_close($stmt);

		if($num_row >= 1){
			$errors['email'] = "Email address is unavailable.";
		}else{
			$stmt = mysqli_prepare($con, "INSERT INTO members(`fname`, `lname`, `email`, `salt`, `password`) VALUES (?, ?, ?, ?, ?)");
			mysqli_stmt_bind_param($stmt, "sssss", $fname, $lname, $email, $salt, $password);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
			$_POST['fname'] = '';
			$_POST['lname'] = '';
			$_POST['email'] = '';
			$successful = "<h3> You are successfully registered.</h3>";
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>Dimple Star Transport</title>
<link rel="stylesheet" type="text/css" href="style/style.css" />
<link rel="stylesheet" type="text/css" href="style/contact.css" />
<link rel="stylesheet" type="text/css" href="style/form.css" />
<link rel="icon" href="images/icon.ico" type="image/x-con">
</head>
<body>
<?php include 'navbar.php'; ?>
<div id="wrapper">
    <div id="content">
    	<div id="gallerycontainer2">
			<div style="margin:0 auto; padding:30px 20px 20px 20px; width:820px;">	
				   <div class="form-flex-container">
					   <div class="login message-form">
						   <h3 class="form-title">Login</h3>
						   <form class="validate" action="login.php" method="POST">
							   <div class="form-group">
								   <label for="login_email" class="form-label">Email:</label>
								   <input id="login_email" class="form-input" type="email" name="login_email" required />
							   </div>
							   <div class="form-group">
								   <label for="login_password" class="form-label">Password:</label>
								   <input id="login_password" class="form-input" type="password" name="login_password" required />
							   </div>
							   <div class="form-group">
								   <input class="submit-button" id="login" type="submit" name="submit" value="Login" />
							   </div>
							   <div class="form-group">
								   <?php if(isset($_GET['message'])){ echo "<h2>" .$_GET['message']. "</h2>"; } ?>
							   </div>
						   </form>
					   </div>
					   <div class="form message-form">
						   <h3 class="form-title">Sign Up</h3>
						   <form class="validate" method="post" action="signlog.php">
							   <div class="form-group">
								   <label for="fname" class="form-label">First Name:</label>
								   <input id="fname" class="form-input" type="text" name="fname" placeholder="First Name" value="<?php if(isset($_POST['fname'])){echo $_POST['fname'];} ?>" required />
								   <?php if(isset($errors['fname'])){echo "<h2>" .$errors['fname']. "</h2>"; } ?>
							   </div>
							   <div class="form-group">
								   <label for="lname" class="form-label">Last Name:</label>
								   <input id="lname" class="form-input" type="text" name="lname" placeholder="Last Name" value="<?php if(isset($_POST['lname'])){echo $_POST['lname'];} ?>" required />
								   <?php if(isset($errors['lname'])){echo "<h2>" .$errors['lname']. "</h2>"; } ?>
							   </div>
							   <div class="form-group">
								   <label for="email" class="form-label">Email:</label>
								   <input id="email" class="form-input" type="email" name="email" placeholder="E-mail Address" value="<?php if(isset($_POST['email'])){echo $_POST['email'];} ?>" required />
								   <?php if(isset($errors['email'])){echo "<h2>" .$errors['email']. "</h2>"; } ?>
							   </div>
							   <div class="form-group">
								   <label for="pw" class="form-label">Password:</label>
								   <input id="pw" class="form-input" type="password" name="password" placeholder="Password" required />
								   <?php if(isset($errors['password'])){echo "<h2>" .$errors['password']. "</h2>"; } ?>
							   </div>
							   <div class="form-group">
								   <label for="cpw" class="form-label">Confirm Password:</label>
								   <input id="cpw" class="form-input" type="password" name="confirm_password" placeholder="Confirm Password" required />
								   <?php if(isset($errors['confirm_password'])){echo "<h2>" .$errors['confirm_password']. "</h2>"; } ?>
							   </div>
							   <div class="form-group">
								   <input class="submit-button" id="submit" type="submit" name="submit" value="Sign Up" />
							   </div>
							   <div class="form-group">
								   <?php if(isset($successful)){ echo $successful; } ?>
							   </div>
						   </form>
					   </div>
				   </div>
        
					
				<div class="column-clear"></div>
            </div>
			<div class="clearfix"></div>
        </div>
    </div>
</div>
</body>
<footer class="footer">
    <div class="copyright">© Dimple Star Transport</div>
</footer>
</html>
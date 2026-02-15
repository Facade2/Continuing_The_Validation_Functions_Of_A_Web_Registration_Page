<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registration</title>
</head>
<body>
<h1>Registration Results</h1>

<?php // Script 6.3 - handle_reg.php2
/* This script receives seven values from register.html:
email, password, confirm, year, terms, color, submit */

ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!


//flag variable to track success:
$okay = true;


//validate the email address:
if (empty($_POST['email'])) {
	print '<p class="error">Please enter your email address. </p>';
	$okay = false;
}

//validate the password
if (empty($_POST ['password'])) {
	print '<p class="error">Please enter your password.</p>';
	$okay = false;
}

//if ther were no errors, print a success message:
if ($okay) {
	print '<p>You have successfully registered (but not really). </p>';
	
}
?>	
</body>
</html>
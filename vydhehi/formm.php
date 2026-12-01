<!doctype html>
<html>

<head>
	<title>Student Registration Form</title>
</head>

<body>
	<H1>STUDENT REGISTRATION FORM</H2>

<form method="POST" action="">
	<label>name:</label>
	<input type="text" name="name">
	<br><br>

	<label>email:</label>
	<input type="email" name="email">
	<br><br>

	<label>password:</label>
	<input type="password" name="password">
	<br><br>
	
	
	<label>confirm Password:</label>
	<input type="password" name="confirm">
	<br><br>
	
	<label>age:</label>
	<input type="number" name="age">
	<br><br>

	<label>phone:</label>
	<input type="text" name="phone">
	<br><br>
	
	<input type="submit" name="submit" value="register">
	<input type="reset" value="Clear">
</form>
<?php
if(isset($_POST["submit"]))
{
	$name=$_POST['name'];
	$email=$_POST['email'];
	$password=$_POST['password'];
	$confirm=$_POST['confirm'];
	$age=$_POST['age'];
	$phone=$_POST['phone'];
	if(empty($name) || empty($email) || empty($password) ||
       empty($confirm) || empty($phone))
    	{
       		 echo "All fields are required";
    	}
   	 elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
   	 {
       		 echo "Invalid email address";
    	}
    	elseif(strlen($password) < 6)
    	{
       		 echo "Password must contain at least 6 characters";
    	}
    	elseif($password != $confirm)
    	{
        	echo "Passwords do not match";
    	}
    	elseif(!preg_match("/^[0-9]{10}$/", $phone))
    	{
       		 echo "Enter a valid 10-digit phone number";
    	}
    	else
    	{
        	echo "Registration Successful!";
    	}
}

?>
</body>
</html>
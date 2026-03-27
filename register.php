<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Registration</title>
</head>
<body>
<?php
require('config.php');
// If form submitted, insert values into the database.
if (isset($_REQUEST['username'])){
        // removes backslashes
	$username = stripslashes($_REQUEST['username']);
        //escapes special characters in a string
	$username = mysqli_real_escape_string($mysqli,$username); 
	$email = stripslashes($_REQUEST['email']);
	$email = mysqli_real_escape_string($mysqli,$email);
	$password = stripslashes($_REQUEST['password']);
    $password = mysqli_real_escape_string($mysqli,$password);
    
    $sql1 = "INSERT into `Users` (id, username, password, email)
            VALUES (NULL, 
                    '$username', 
                    '".md5($password)."', 
                    '$email')
                    ";
    
    if ($mysqli->query($sql1) === TRUE) {
        echo "<div class='form'>
        <h3>You are registered successfully.</h3>
        <br/>Click here to <a href='login.php'>Login</a></div>";
                }       
    } else {
?>
<div class="form">
<h1>Registration</h1>
<form name="registration" action="" method="post">
<input type="text" name="username" placeholder="Username" required />
<input type="email" name="email" placeholder="Email" required />
<input type="password" name="password" placeholder="Password" required />
<input type="submit" name="submit" value="Register" />
</form>
</div>
<?php } ?>
</body>
</html>
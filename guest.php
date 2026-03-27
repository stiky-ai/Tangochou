<?php
session_start();
$_SESSION["loggedin"] = true;
$_SESSION["username"] = "guest ";                            
header("Location:index.php");
?>



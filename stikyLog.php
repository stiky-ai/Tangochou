<?php
// Initialize the session
session_start();

$_SESSION['username'] = "Stiky";

$_SESSION['userID'] = 1;
header("Location: tangochou.php");

?>
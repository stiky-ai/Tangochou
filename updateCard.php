<?php
// Initialize the session
session_start();

$success = $_GET['succ'];
$id = $_GET['id'];
$stp = $_GET['data'];
$state = intval($_GET['state']);



$db="toto";
$data_id="coco";

if ($stp == "w"){
    $db = "UserToVocabulary";
    $data_id = "word_id";
} 

if ($stp == "k"){
    $db = "UserToKanji";
    $data_id = "kanji_id";
}

if ($stp == "hira"){
    $db = "UserToHiragana";
    $data_id = "hiragana_id";
}


$date = date("Y-m-d");

require('config.php');


if($success == "true"){
    $sql="UPDATE `$db` SET `lastTime`='$date' ,`state`=($state + 1) WHERE user_id=".$_SESSION['userID']." AND $data_id=$id"; 
    //$sql="INSERT INTO `test`(`user`) VALUES ('$date')";

}else {
    //$sql="INSERT INTO `test`(`user`) VALUES ('$data_id')";
    $sql="UPDATE `$db` SET `lastTime`='$date' ,`state`=0 WHERE user_id=".$_SESSION['userID']." AND $data_id=$id"; 
}


//$sql = "INSERT INTO `test`(`user`) VALUES (". $data .")";
if ($mysqli->query($sql) === TRUE) {
} else {
    echo "Error: " . $sql . "<br>" . $mysqli->error;
}


?>
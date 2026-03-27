 <?php
session_start();
$_SESSION["loggedin"] = false;
unset($_SESSION["id"]);
unset($_SESSION["username"]);
unset($_SESSION["Animes"]);
unset($_SESSION["Current"]);
unset($_SESSION["data_word"]);
unset($_SESSION["data_kanji"]);
unset($_SESSION["data_hiragana"]);
header("Location:index.php");
?>



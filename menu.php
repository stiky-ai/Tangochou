<?php

// Initialize the session
session_start();

if ($_SESSION["username"] !== "Stiky"){
    header("location: logout.php");
}


?>
<html>

<head>
  <meta charset='utf-8' />
  <title>Menu</title>
  <link href='css/styles.css' rel='stylesheet' />
  <link href='css/menu.css' rel='stylesheet' />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <!--Import materialize.css-->
  <link type="text/css" rel="stylesheet" href="css/materialize.min.css" media="screen,projection" />
</head>


<body>
<script type="text/javascript" src="js/script.js"></script>


    <div class="row main">
        <div id="miemashou" class="col xl2 l2 m4 s4 offset-xl4 offset-l4 offset-m2 offset-s2" onclick="document.location= 'index.php'">
        <img src="Pictures/miemashou">
        </div>
        <div id="tangochou" class="col xl2 l2 m4 s4 offset-xl1 offset-l1 offset-m2 offset-s2" onclick="document.location= 'tangochou.php'">
        <img src="Pictures/tangochou">
        </div>
    </div>
  <!--JavaScript at end of body for optimized loading-->
  <script type="text/javascript" src="js/materialize.min.js"></script>
</body>

</html>
<?php

// Initialize the session
session_start();


if(isset($_SESSION["username"])){
    header("location: tangochou.php");
}

?>
<html>

<head>
  <meta charset='utf-8' />
  <title>Tangochou </title>
  <link rel="apple-touch-icon" href="Pictures/apple-touch-icon.png">
  <link rel="icon" type="image/png" href="Pictures/apple-touch-icon.png" />
  <link href='css/styles.css' rel='stylesheet' />
  <link href='css/profil.css' rel='stylesheet' />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <!--Import materialize.css-->
  <link type="text/css" rel="stylesheet" href="css/materialize.min.css" media="screen,projection" />
</head>


<body>
<script type="text/javascript" src="js/script.js"></script>


    <div class="row main">
        <div id="stiky" class="col xl2 l2 m4 s4 offset-xl4 offset-l4 offset-m2 offset-s2" onclick="document.location= 'stikyLog.php'">
            <h1>Stiky</h1>
        </div>
        <div id="guest" class="col xl2 l2 m4 s4 offset-xl1 offset-l1 offset-m2 offset-s2" onclick="document.location= 'login.php'">
            <h1>Login</h1>
        </div>
    </div>
  <!--JavaScript at end of body for optimized loading-->
  <script type="text/javascript" src="js/materialize.min.js"></script>
</body>

</html>
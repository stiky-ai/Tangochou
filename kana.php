<?php

// Initialize the session
session_start();


$hiraganas = [];
$katakanas = [];
//require('config.php');

?>

<html>

<head>
  <meta charset='utf-8' />
  <title><?php echo htmlspecialchars($_SESSION["username"]); ?> - Tangochou</title>

    <!--Let browser know website is optimized for mobile-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <link href='css/kana.css' rel='stylesheet' />

</head>


<body> 

<header id="header">

<img id="menu" src="/Pictures/menu.png" onclick="document.location='training.php'">

<img id="titre" src="/Pictures/tangochou.png" onclick="document.location='tangochou.php'">
<img id="logout" src="/Pictures/logout.png" onclick="document.location= 'logout.php'">

</header>

<div class="main row">


<table>
<tbody>
  <tr>
    <td><span class="kunyomi">あ</span><br><span class="meaning">a</span></td>
    <td><span class="kunyomi">い</span><br><span class="meaning">i</span></td>
    <td><span class="kunyomi">う</span><br><span class="meaning">u</span></td>
    <td><span class="kunyomi">え</span><br><span class="meaning">e</span></td>
    <td><span class="kunyomi">お</span><br><span class="meaning">o</span></td>
  </tr>
  <tr>
    <td><span class="kunyomi">か</span><br><span class="meaning">ka</span></td>
    <td><span class="kunyomi">き</span><br><span class="meaning">ki</span></td>
    <td><span class="kunyomi">く</span><br><span class="meaning">ku</span></td>
    <td><span class="kunyomi">け</span><br><span class="meaning">ke</span></td>
    <td><span class="kunyomi">こ</span><br><span class="meaning">ko</span></td>
  </tr>
  <tr>
    <td><span class="kunyomi">さ</span><br><span class="meaning">sa</span></td>
    <td><span class="kunyomi">し</span><br><span class="meaning">shi</span></td>
    <td><span class="kunyomi">す</span><br><span class="meaning">su</span></td>
    <td><span class="kunyomi">せ</span><br><span class="meaning">se</span></td>
    <td><span class="kunyomi">そ</span><br><span class="meaning">so</span></td>
  </tr>
  <tr>
    <td><span class="kunyomi">た</span><br><span class="meaning">ta</span></td>
    <td><span class="kunyomi">ち</span><br><span class="meaning">chi</span></td>
    <td><span class="kunyomi">つ</span><br><span class="meaning">tsu</span></td>
    <td><span class="kunyomi">て</span><br><span class="meaning">te</span></td>
    <td><span class="kunyomi">と</span><br><span class="meaning">to</span></td>
  </tr>
  <tr>
    <td><span class="kunyomi">な</span><br><span class="meaning">na</span></td>
    <td><span class="kunyomi">に</span><br><span class="meaning">ni</span></td>
    <td><span class="kunyomi">ぬ</span><br><span class="meaning">nu</span></td>
    <td><span class="kunyomi">ね</span><br><span class="meaning">ne</span></td>
    <td><span class="kunyomi">の</span><br><span class="meaning">no</span></td>
  </tr>
  <tr>
    <td><span class="kunyomi">は</span><br><span class="meaning">ha</span></td>
    <td><span class="kunyomi">ひ</span><br><span class="meaning">hi</span></td>
    <td><span class="kunyomi">ふ</span><br><span class="meaning">fu</span></td>
    <td><span class="kunyomi">へ</span><br><span class="meaning">he</span></td>
    <td><span class="kunyomi">ほ</span><br><span class="meaning">ho</span></td>
  </tr>
  <tr>
    <td><span class="kunyomi">ま</span><br><span class="meaning">ma</span></td>
    <td><span class="kunyomi">み</span><br><span class="meaning">mi</span></td>
    <td><span class="kunyomi">む</span><br><span class="meaning">mu</span></td>
    <td><span class="kunyomi">め</span><br><span class="meaning">me</span></td>
    <td><span class="kunyomi">も</span><br><span class="meaning">mo</span></td>
  </tr>
  <tr>
    <td><span class="kunyomi">や</span><br><span class="meaning">ya</span></td>
    <td></td>
    <td><span class="kunyomi">ゆ</span><br><span class="meaning">yu</span></td>
    <td></td>
    <td><span class="kunyomi">よ</span><br><span class="meaning">yo</span></td>
  </tr>

  <tr>
    <td><span class="kunyomi">ら</span><br><span class="meaning">ra</span></td>
    <td><span class="kunyomi">り</span><br><span class="meaning">ri</span></td>
    <td><span class="kunyomi">る</span><br><span class="meaning">ru</span></td>
    <td><span class="kunyomi">れ</span><br><span class="meaning">re</span></td>
    <td><span class="kunyomi">ろ</span><br><span class="meaning">ro</span></td>
  </tr>
  <tr>
    <td><span class="kunyomi">わ</span><br><span class="meaning">wa</span></td>
    <td></td>
    <td></td>
    <td></td>
    <td><span class="kunyomi">を</span><br><span class="meaning">o(wo</span>)</td>
  </tr>
  <tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td><span class="kunyomi">ん</span><br><span class="meaning">n</span><td>
  </tr>
</tbody>
</table>


</body>
</html>
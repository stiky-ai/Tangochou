<?php
header('Access-Control-Allow-Origin: https://jisho.org');

// Initialize the session
session_start();

//if ($_SESSION["username"] !== "Stiky"){
//    header("location: logout.php");
//}

include('fonctions.php');

?>
<html>

<head>
  <meta charset='utf-8' />
  <title><?php echo htmlspecialchars($_SESSION["username"]); ?> - Tangochou</title>
  <link rel="apple-touch-icon" href="Pictures/apple-touch-icon.png">
  <link rel="icon" type="image/png" href="Pictures/apple-touch-icon.png" />

  <!--Import materialize.css-->
  <!-- <link type="text/css" rel="stylesheet" href="css/materialize.min.css" media="screen,projection" /> -->
  <script src="https://code.jquery.com/jquery-3.2.1.min.js" integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4=" crossorigin="anonymous"></script>
      <!--Import Google Icon Font-->
      <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!--Import materialize.css-->
    <link type="text/css" rel="stylesheet" href="css/materialize.min.css"  media="screen,projection"/>

    <!--Let browser know website is optimized for mobile-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <script type="text/javascript" src="js/tangochou.js"></script>
    <!-- <link href='css/test.css' rel='stylesheet' /> -->
    <link href='css/tangochou.css' rel='stylesheet' />

</head>


<body> 








<!-- 
██╗  ██╗███████╗ █████╗ ██████╗ ███████╗██████╗ 
██║  ██║██╔════╝██╔══██╗██╔══██╗██╔════╝██╔══██╗
███████║█████╗  ███████║██║  ██║█████╗  ██████╔╝
██╔══██║██╔══╝  ██╔══██║██║  ██║██╔══╝  ██╔══██╗
██║  ██║███████╗██║  ██║██████╔╝███████╗██║  ██║
╚═╝  ╚═╝╚══════╝╚═╝  ╚═╝╚═════╝ ╚══════╝╚═╝  ╚═╝
-->
<?php
//Display or not the header wheather we are on lyrics mod or not
if(isset($_GET['lyrics_query']) && ($_GET['lyrics_query'] == "true")){
  echo '<header id="header" style="display:none">';
}else{
  echo '<header id="header" >';
}
  //if($_SESSION["username"] == "Stiky") {
  //  echo '<img id="menu" src="/Pictures/menu.png" onclick="document.location= \'menu.php\'">';
  //}
  // echo '<img id="menu" src="/Pictures/menu.png">';
  ?>
  <img id="menu" src="/Pictures/training.png" onclick="document.location='training.php'">
  <img id="titre" src="/Pictures/tangochou.png" onclick="document.location='tangochou.php'">
  <img id="logout" src="/Pictures/logout.png" onclick="document.location= 'logout.php'">
</header>





<div class="main row">

<!-- 
████████╗ ██████╗ ██████╗     ███████╗███████╗ ██████╗████████╗██╗ ██████╗ ███╗   ██╗
╚══██╔══╝██╔═══██╗██╔══██╗    ██╔════╝██╔════╝██╔════╝╚══██╔══╝██║██╔═══██╗████╗  ██║
   ██║   ██║   ██║██████╔╝    ███████╗█████╗  ██║        ██║   ██║██║   ██║██╔██╗ ██║
   ██║   ██║   ██║██╔═══╝     ╚════██║██╔══╝  ██║        ██║   ██║██║   ██║██║╚██╗██║
   ██║   ╚██████╔╝██║         ███████║███████╗╚██████╗   ██║   ██║╚██████╔╝██║ ╚████║
   ╚═╝    ╚═════╝ ╚═╝         ╚══════╝╚══════╝ ╚═════╝   ╚═╝   ╚═╝ ╚═════╝ ╚═╝  ╚═══╝                                                                                 
-->
<!--  Debut haut de page -->
<div class="haut_de_page"> 
<?php
if(isset($_GET['lyrics_query']) && ($_GET['lyrics_query'] == "true")){
  echo '<div id="Lyrics_select" class="input-field col xl2 l2 m2 s2 offset-xl5 offset-l5 offset-m5 offset-s5">';
}else{
  echo '<div id="Lyrics_select" class="input-field col xl2 l2 m2 s2 offset-xl5 offset-l5 offset-m5 offset-s5" style="display:none">';
}



/*
██╗  ██╗   ██╗██████╗ ██╗ ██████╗███████╗
██║  ╚██╗ ██╔╝██╔══██╗██║██╔════╝██╔════╝
██║   ╚████╔╝ ██████╔╝██║██║     ███████╗
██║    ╚██╔╝  ██╔══██╗██║██║     ╚════██║
███████╗██║   ██║  ██║██║╚██████╗███████║
╚══════╝╚═╝   ╚═╝  ╚═╝╚═╝ ╚═════╝╚══════╝                                      
*/


// UPDATE LYRICS
include('config.php');

if(isset($_POST['edit']) && ($_POST['edit'] == "lyrics"))
{
  $sql_lyrics = "UPDATE IGNORE `Lyrics` SET   
  `title` ='".$_POST['edit_title']."',
  `original` ='".$_POST['edit_original']."',
  `original_print` ='".$_POST['edit_lyrics_original_print']."',
  `romaji` ='".$_POST['edit_romaji']."',
  `romaji_print` ='".$_POST['edit_lyrics_romaji_print']."',
  `tags` ='".$_POST['edit_tags']."'
  WHERE `id` = '".$_POST['edit_lyrics_id']."'";
  
  if ($mysqli->query($sql_lyrics) === TRUE) {
  } else {
      echo "Error: " . $sql_lyrics . "<br>" . $mysqli->error;
  }
  $select_value =  $_POST['selected_value'];
}


// GET ALL LYRICS
$data_lyrics = [];

if ($result = $mysqli->query("SELECT * FROM Lyrics")) {
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            array_push($data_lyrics,$row);
        }
    }
} else {
    echo "0 results";
}
$result->close();



echo '<select id="select_lyrics" name="sel_name"  onchange="show_lyrics()" class="">
        <option value="default" disabled selected selected="selected">Choose your lyrics</option>
        <option value="add" >Add</option>';

  foreach($data_lyrics as $key=>$lyr) {
    echo '<option value="'. $lyr["title"] .'">'. $lyr["title"] .'</option>';
  }
  

echo '</select>
      <label>Lyrics Select</label>';
foreach($data_lyrics as $key=>$lyr) {
  echo '<div id="'. $lyr["title"] .'" hidden>'. implode("%", $lyr) .'</div>';
}
?>
</div> <!-- END Lyrics select -->






<!--
███████╗███████╗ █████╗ ██████╗  ██████╗██╗  ██╗
██╔════╝██╔════╝██╔══██╗██╔══██╗██╔════╝██║  ██║
███████╗█████╗  ███████║██████╔╝██║     ███████║
╚════██║██╔══╝  ██╔══██║██╔══██╗██║     ██╔══██║
███████║███████╗██║  ██║██║  ██║╚██████╗██║  ██║
╚══════╝╚══════╝╚═╝  ╚═╝╚═╝  ╚═╝ ╚═════╝╚═╝  ╚═╝
-->                                        

<!-- <form id="translateForm" action="" class="col xl4  l4 m4 s6 offset-xl4 offset-l4 offset-m4 offset-s3" method="GET">
<input id="recherche" class="col xl4 l4 m4 s10 offset-xl4 offset-l4 offset-m4 offset-s1" type="text" name="query" />
<input class="hide" id="lyrics_query" type="text" name="lyrics_query" />
<input class="hide" type="text" name="submit" value="Search" /> 
</form>-->

<form id="addVocForm" action="" class="col xl4  l4 m4 s6 offset-xl1 offset-l1 offset-m1 offset-s1" method="POST">
<input id="rword" class="col xl4 l4 m4 s10 " type="text" name="word" placeholder="word" />
<input id="rreading" class="col xl4 l4 m4 s10 " type="text" name="reading" placeholder="reading kana" />
<input id="rmeaning" class="col xl4 l4 m4 s10 " type="text" name="meaning" placeholder="meaning" />
<input id="rkanjis" class="col xl4 l4 m4 s10 " type="text" name="kanjis" placeholder="意/mind, meaning, will;味/taste;" />
<input type="hidden" name="add" value="insertVoc">
<input type="hidden" name="jlpt" value="none">
<input type="image" class='ico' src="/Pictures/add.png"  value="submit form">
<input class="hide" id="lyrics_query" type="text" name="lyrics_query" />
  <input class="hide" type="text" name="submit" value="Search" />
</form>


<form id="addKanjiForm" action="" class="col xl4  l4 m4 s4 " method="POST">
<input id="_kanji" class="col xl4 l4 m4 s10 " type="text" name="_kanji" placeholder="kanji" />
<input id="_kunyomi" class="col xl4 l4 m4 s10 " type="text" name="_kunyomi" placeholder="_kunyomi" />
<input id="_onyomi" class="col xl4 l4 m4 s10 " type="text" name="_onyomi" placeholder="_onyomi" />
<input id="_meaning" class="col xl4 l4 m4 s10 " type="text" name="_meaning" placeholder="meaning" />
<input type="hidden" name="add" value="insertKanji">

<input type="image" class='ico' src="/Pictures/add.png"  value="submit form">
<input class="hide" id="lyrics_query" type="text" name="lyrics_query" />
  <input class="hide" type="text" name="submit" value="Search" />
</form>




<!--
██████╗ ██╗███████╗██████╗ ██╗      █████╗ ██╗   ██╗    ██████╗  █████╗ ████████╗ █████╗ 
██╔══██╗██║██╔════╝██╔══██╗██║     ██╔══██╗╚██╗ ██╔╝    ██╔══██╗██╔══██╗╚══██╔══╝██╔══██╗
██║  ██║██║███████╗██████╔╝██║     ███████║ ╚████╔╝     ██║  ██║███████║   ██║   ███████║
██║  ██║██║╚════██║██╔═══╝ ██║     ██╔══██║  ╚██╔╝      ██║  ██║██╔══██║   ██║   ██╔══██║
██████╔╝██║███████║██║     ███████╗██║  ██║   ██║       ██████╔╝██║  ██║   ██║   ██║  ██║
╚═════╝ ╚═╝╚══════╝╚═╝     ╚══════╝╚═╝  ╚═╝   ╚═╝       ╚═════╝ ╚═╝  ╚═╝   ╚═╝   ╚═╝  ╚═╝
-->                                                    

<div id="tableaux" class="col xl11 l11 m11 s11 offset-xl1 offset-l1 offset-m1 offset-s1">
  <!-- -------------------------------------------------------------------------------------- -->
  <div id="kanji_mode" class="tg_kanji tg_kanji-wrap ">
    <table class="tg_kanji col xl9 l9 m9 s9 offset-xl1 offset-l1 offset-m1 offset-s1">
      <thead>
        <tr>
          <th id="kanji_kanji" class="tg_kanji-0a7q" rowspan="2"></th>
          <th id="kanji_kunyomi" class="tg_kanji-0a7q"></th>
          <th id="kanji_meaning" class="tg_kanji-0a7q" rowspan="2"></th>
        </tr>
        <tr>
          <td id="kanji_onyomi" class="tg_kanji-0pky"></td>
        </tr>
      </thead>
    </table>

  </div>
  <!-- -------------------------------------------------------------------------------------- -->
  <div id="word_mode" class="tg tg-wrap col xl5 l5 m5 s5 offset-xl3 offset-l3 offset-m3 offset-s3">
    <table class="tg">
      <thead>
        <tr>
          <th id="word" class="tg-0a7q" rowspan="3"></th>
          <th id="reading" class="tg-0a7q" rowspan="3"></th>
          <th id="meaning" class="tg-0a7q" rowspan="3"></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td id="jlpt" class="tg-0lax"></td>
          <td class="tg-lboi"></td>
          <td class="tg-lboi"></td>

        </tr>
      </tbody>
    </table>

  </div>
  <!-- -------------------------------------------------------------------------------------- -->
  <div id="word_mode_bonus" class="tg_bonus tg_bonus-wrap col xl4">
    <table class="tg_bonus">
      <thead>
        <tr>
          <th id="k1" class="tg_bonus-0a7q"></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td id="k2" class="tg_bonus-lboi"></td>
        </tr>
        <tr>
          <td id="k3" class="tg_bonus-lboi"></td>
        </tr>
      </tbody>
      </thead>
    </table>

  </div>
  <!-- -------------------------------------------------------------------------------------- -->
  <input id="add" class="" type="image" name="add" src="Pictures/add.png" form="addData_form" alt="add" value="submit form" hidden/>
</div>


<form id="addData_form" method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>">
  <!-- <form id="addData_form" method="post" action="test.php"> -->
</form>


<?php
if(isset($_GET['submit'])){
  $query=$_GET['query'];
    echo '<script type="text/javascript">',
    // 'translate(\'',$query,'\');',
    'insert(\'',$query,'\');',
    '</script>';
  
}
?>


</div> <!-- END haut de page -->






<!--
██╗███╗   ██╗███████╗███████╗██████╗ ████████╗    ██████╗  █████╗ ████████╗ █████╗ 
██║████╗  ██║██╔════╝██╔════╝██╔══██╗╚══██╔══╝    ██╔══██╗██╔══██╗╚══██╔══╝██╔══██╗
██║██╔██╗ ██║███████╗█████╗  ██████╔╝   ██║       ██║  ██║███████║   ██║   ███████║
██║██║╚██╗██║╚════██║██╔══╝  ██╔══██╗   ██║       ██║  ██║██╔══██║   ██║   ██╔══██║
██║██║ ╚████║███████║███████╗██║  ██║   ██║       ██████╔╝██║  ██║   ██║   ██║  ██║
╚═╝╚═╝  ╚═══╝╚══════╝╚══════╝╚═╝  ╚═╝   ╚═╝       ╚═════╝ ╚═╝  ╚═╝   ╚═╝   ╚═╝  ╚═╝
-->

<?php
include('config.php');

if(isset($_POST['add']) && ($_POST['add'] == "insertVoc"))
{
    $kanji = [];
    array_pop($kanji);
      // print_r($kanji);
    $sql1 = "INSERT IGNORE  INTO `Vocabulary` (`id`, `word`, `reading`, `jlpt`, `meaning`, `kanjis`) VALUES (NULL,
    '".$_POST['word']."',
    '".$_POST['reading']."',
    '".$_POST['jlpt']."',
    '".$_POST['meaning']."',
    '".$_POST['kanjis']."'
    )";
    
    if ($mysqli->query($sql1) === TRUE) {
    } else {
        echo "Error: " . $sql1 . "<br>" . $mysqli->error;
    }


    //Adding the binding 
    if ($result = $mysqli->query("SELECT id FROM `Vocabulary` WHERE word = '". $_POST['word'] ."'")) {
      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            $iduser = $_SESSION["userID"];
            $idvoc = $row["id"];
            $sqltmp = "INSERT IGNORE  INTO `UserToVocabulary` (`user_id`, `word_id`, `lastTime`, `state`) VALUES (
            '".$iduser."',
            '".$idvoc."',
            NULL,
            NULL
            )";
            
            if ($mysqli->query($sqltmp) === TRUE) {
            } else {
                echo "Error: " . $sqltmp . "<br>" . $mysqli->error;
            }
          }
      }
      } else {
          echo $_POST['word'];
    }
}





if(isset($_POST['add']) && ($_POST['add'] == "insertKanji"))
{
  $sql2 = "INSERT IGNORE INTO `Kanji` (`id`, `kanji`, `meaning`, `kunyomi`, `onyomi`) VALUES (NULL,
  '".$_POST['_kanji']."',
  '".$_POST['_meaning']."',
  '".$_POST['_kunyomi']."',
  '".$_POST['_onyomi']."')
  ";
  
  if ($mysqli->query($sql2) === TRUE) {
  } else {
      echo "Error: " . $sql2 . "<br>" . $mysqli->error;
  }


  //Adding the binding 
  if ($result = $mysqli->query("SELECT Kanji.id FROM `Kanji` WHERE kanji = '". $_POST['_kanji'] ."'")) {
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $iduser = $_SESSION["userID"];
          $idkanji = $row["id"];
          $sqltmp = "INSERT IGNORE  INTO `UserToKanji` (`user_id`, `kanji_id`, `lastTime`, `state`) VALUES (
          '".$iduser."',
          '".$idkanji."',
          NULL,
          NULL
          )";
          
          if ($mysqli->query($sqltmp) === TRUE) {
          } else {
              echo "Error: " . $sqltmp . "<br>" . $mysqli->error;
          }
        }
    }
    } else {
        echo "0 results";
  }
      


}


/*
 ██████╗ ███████╗████████╗    ██████╗  █████╗ ████████╗ █████╗ 
██╔════╝ ██╔════╝╚══██╔══╝    ██╔══██╗██╔══██╗╚══██╔══╝██╔══██╗
██║  ███╗█████╗     ██║       ██║  ██║███████║   ██║   ███████║
██║   ██║██╔══╝     ██║       ██║  ██║██╔══██║   ██║   ██╔══██║
╚██████╔╝███████╗   ██║       ██████╔╝██║  ██║   ██║   ██║  ██║
 ╚═════╝ ╚══════╝   ╚═╝       ╚═════╝ ╚═╝  ╚═╝   ╚═╝   ╚═╝  ╚═╝
*/                                                              
$data_word = [];
$data_kanji = [];
$data_hiragana = [];

if ($result = $mysqli->query("SELECT DISTINCT 
                                Vocabulary.id, 
                                Vocabulary.word, 
                                Vocabulary.reading, 
                                Vocabulary.jlpt, 
                                Vocabulary.meaning, 
                                Vocabulary.kanjis, 
                                Vocabulary.phrase_simple_jp, 
                                Vocabulary.phrase_simple_furigana, 
                                Vocabulary.phrase_simple_fr, 
                                Vocabulary.phrase_complexe_jp, 
                                Vocabulary.phrase_complexe_furigana, 
                                Vocabulary.phrase_complexe_fr, 
                                UserToVocabulary.lastTime, 
                                UserToVocabulary.state
                              FROM `Vocabulary` 
                              INNER JOIN `UserToVocabulary` ON Vocabulary.id = UserToVocabulary.word_id 
                              INNER JOIN `Users` ON UserToVocabulary.user_id = ". $_SESSION["userID"] ."
")) {
    if ($result->num_rows > 0) {
        // $animes =mysqli_fetch_array($result, MYSQLI_ASSOC);
        // output data of each row
        while($row = $result->fetch_assoc()) {
            array_push($data_word,$row);
            
        }
    }
} else {
    echo "0 results";
}
$result->close();


if ($result = $mysqli->query("SELECT DISTINCT Kanji.id, Kanji.kanji, Kanji.meaning, Kanji.kunyomi, Kanji.onyomi, UserToKanji.lastTime, UserToKanji.state
                              FROM `Kanji` 
                              INNER JOIN `UserToKanji` ON Kanji.id = UserToKanji.kanji_id 
                              INNER JOIN `Users` ON UserToKanji.user_id = ". $_SESSION["userID"] ."
")) {
    if ($result->num_rows > 0) {
        // $animes =mysqli_fetch_array($result, MYSQLI_ASSOC);
        // output data of each row
        while($row = $result->fetch_assoc()) {
            array_push($data_kanji,$row);
            
        }
    }
} else {
    echo "0 results";
}
$result->close();


if ($result = $mysqli->query("SELECT DISTINCT Hiragana.id, Hiragana.romaji, Hiragana.hiragana, UserToHiragana.lastTime, UserToHiragana.state
                              FROM `Hiragana` 
                              INNER JOIN `UserToHiragana` ON Hiragana.id = UserToHiragana.hiragana_id 
                              INNER JOIN `Users` ON UserToHiragana.user_id = ". $_SESSION["userID"] ."
")) {
    if ($result->num_rows > 0) {
        // $animes =mysqli_fetch_array($result, MYSQLI_ASSOC);
        // output data of each row
        while($row = $result->fetch_assoc()) {
            array_push($data_hiragana,$row);
        }
    }
} else {
    echo "0 results";
}
$result->close();



$_SESSION['data_word'] = $data_word;
$_SESSION['data_kanji'] = $data_kanji;
$_SESSION['data_hiragana'] = $data_hiragana;





/*
██╗   ██╗ ██████╗  ██████╗ █████╗ ██████╗ ██╗   ██╗██╗      █████╗ ██████╗ ██╗   ██╗
██║   ██║██╔═══██╗██╔════╝██╔══██╗██╔══██╗██║   ██║██║     ██╔══██╗██╔══██╗╚██╗ ██╔╝
██║   ██║██║   ██║██║     ███████║██████╔╝██║   ██║██║     ███████║██████╔╝ ╚████╔╝ 
╚██╗ ██╔╝██║   ██║██║     ██╔══██║██╔══██╗██║   ██║██║     ██╔══██║██╔══██╗  ╚██╔╝  
 ╚████╔╝ ╚██████╔╝╚██████╗██║  ██║██████╔╝╚██████╔╝███████╗██║  ██║██║  ██║   ██║   
  ╚═══╝   ╚═════╝  ╚═════╝╚═╝  ╚═╝╚═════╝  ╚═════╝ ╚══════╝╚═╝  ╚═╝╚═╝  ╚═╝   ╚═╝   
*/                                                                                    

if(isset($_GET['lyrics_query']) && ($_GET['lyrics_query'] == "true")){
  echo '<div id="bas_de_page" style="display:none">';
}else{
  echo '<div id="bas_de_page">';
}

?>

<hr>
<input type="image" id="ktoh"  class="alter" src="/Pictures/kanjiToHira.png" onclick="kanjiToHira()">
<input type="image" id="htok" class="alter" src="/Pictures/hiraToKanji.png" onclick="hiraToKanji()">
<input type="image" id="swapji" class="swap" src="/Pictures/change.png" onclick="swapji()">
<input type="image" id="swapkana" class="swap" src="/Pictures/change.png" onclick="swapkana()">

<div id="vocabulaire_word">
  <?php
  foreach($data_word as $word) {
    echo '<p class="voc_word state', $word["state"],'" id="word_', $word["word"], '" onclick="show(\'',implode(":", $word),'\')"> ', $word["word"], ' </p>';
  }
  ?>
</div>

<div id="vocabulaire_kanji" >
  <?php
  foreach($data_kanji as $kan) {
    echo '<p class="voc_kanji state', $kan["state"],'" id="kanji_', $kan["kanji"], '" title="', implode(";", $kan), '" onclick="show_kanji(\'',implode(";", $kan),'\')"> ', $kan["kanji"], ' </p>';
  }
  ?>
</div>


<div id="vocabulaire_hiragana" >
  <?php
  foreach($data_hiragana as $hira) {
    echo '<p class="voc_kana state', $hira["state"],'" id="hira_', $hira["hiragana"], '" title="', implode(";", $hira), '" onclick="show_kana(\'',implode(";", $hira),'\')"> ', $hira["hiragana"], ' </p>';
  }
  ?>
</div>

</div> <!-- END BAS DE PAGE  -->



<img id="lyrics_mode" class="right col responsive-img" src="/Pictures/lyrics.png" onclick="lyrics_mode()">
<img id="edit_lyrics_mode" class="col xl12 responsive-img" src="/Pictures/edit.png" onclick="edit_lyrics_mode()">




<!-- 
██╗███╗   ██╗███████╗███████╗██████╗ ████████╗    ██╗  ██╗   ██╗██████╗ ██╗ ██████╗███████╗
██║████╗  ██║██╔════╝██╔════╝██╔══██╗╚══██╔══╝    ██║  ╚██╗ ██╔╝██╔══██╗██║██╔════╝██╔════╝
██║██╔██╗ ██║███████╗█████╗  ██████╔╝   ██║       ██║   ╚████╔╝ ██████╔╝██║██║     ███████╗
██║██║╚██╗██║╚════██║██╔══╝  ██╔══██╗   ██║       ██║    ╚██╔╝  ██╔══██╗██║██║     ╚════██║
██║██║ ╚████║███████║███████╗██║  ██║   ██║       ███████╗██║   ██║  ██║██║╚██████╗███████║
╚═╝╚═╝  ╚═══╝╚══════╝╚══════╝╚═╝  ╚═╝   ╚═╝       ╚══════╝╚═╝   ╚═╝  ╚═╝╚═╝ ╚═════╝╚══════╝
-->

<?php

include('config.php');

if(isset($_POST['add']) && ($_POST['add'] == "lyrics"))
{
  $sql_lyrics = "INSERT IGNORE INTO `Lyrics` (`id`, `title`, `original`, `original_print`, `romaji`, `romaji_print`, `tags`) VALUES (NULL,
  '".$_POST['title']."',
  '".$_POST['original']."',
  '".$_POST['original_print']."',
  '".$_POST['romaji']."',
  '".$_POST['romaji_print']."',
  '".$_POST['tags']."')
  ";
  
  if ($mysqli->query($sql_lyrics) === TRUE) {
  } else {
      echo "Error: " . $sql_lyrics . "<br>" . $mysqli->error;
  }
}






/*
██████╗ ██╗███████╗██████╗ ██╗      █████╗ ██╗   ██╗    ██╗  ██╗   ██╗██████╗ ██╗ ██████╗███████╗
██╔══██╗██║██╔════╝██╔══██╗██║     ██╔══██╗╚██╗ ██╔╝    ██║  ╚██╗ ██╔╝██╔══██╗██║██╔════╝██╔════╝
██║  ██║██║███████╗██████╔╝██║     ███████║ ╚████╔╝     ██║   ╚████╔╝ ██████╔╝██║██║     ███████╗
██║  ██║██║╚════██║██╔═══╝ ██║     ██╔══██║  ╚██╔╝      ██║    ╚██╔╝  ██╔══██╗██║██║     ╚════██║
██████╔╝██║███████║██║     ███████╗██║  ██║   ██║       ███████╗██║   ██║  ██║██║╚██████╗███████║
╚═════╝ ╚═╝╚══════╝╚═╝     ╚══════╝╚═╝  ╚═╝   ╚═╝       ╚══════╝╚═╝   ╚═╝  ╚═╝╚═╝ ╚═════╝╚══════╝
*/                                                                                            


if(isset($_GET['lyrics_query']) && ($_GET['lyrics_query'] == "true")){
  echo '<div id="lyrics" class="row">';
}else{
  echo '<div id="lyrics" class="row" style="display:none">';
}
?>

 <!-- 
 █████╗ ██████╗ ██████╗ 
██╔══██╗██╔══██╗██╔══██╗
███████║██║  ██║██║  ██║
██╔══██║██║  ██║██║  ██║
██║  ██║██████╔╝██████╔╝
╚═╝  ╚═╝╚═════╝ ╚═════╝                    
 -->

  <form id="addLyricsForm" method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" class="col xl12  l12 m12 s12">
  <div class="lyrics col xl2 l2 m2 s2 offset-xl3 offset-l3 offset-m3 offset-s3 input-field">
    <input placeholder="Title" id="title" name="title" type="text">
  </div>


  <div class="col xl2 l2 m2 s2 valign-wrapper">
    <input id="insert_lyrics" type="image"  src="/Pictures/add.png" alt="add lyrics" onclick="print_lyrics()"/>
  </div>

  <div class="col xl2 l2 m2 s2 valign-wrapper hide">
    <input id="add_lyrics" type="image" name="submit_add_lyrics" src="/Pictures/validate.png" alt="add lyrics" value="submit form"/>
  </div>

  <div class="lyrics col xl2 l2 m2 s2 input-field">
    <input placeholder="Tags" id="tag" name="tags" type="text">
  </div>
  <input type="hidden" name="add" value="lyrics">
  <input id="lyrics_id" type="hidden" name="lyrics_id" >
</form>

<div class="lyrics col xl3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 input-field">
    <textarea placeholder="Original" id="add_lyrics_original" name="original" class="materialize-textarea" form="addLyricsForm"></textarea>
  </div>
  <div class="lyrics col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 input-field">
    <textarea placeholder="Romaji" id="add_lyrics_romaji" name="romaji" class="materialize-textarea" form="addLyricsForm"></textarea>
  </div>

  <!-- hidden -->
  <div class="lyrics col xl3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 input-field" hidden>
    <textarea  id="add_lyrics_original_print" name="original_print" class="materialize-textarea" form="addLyricsForm"></textarea>
  </div>
  <div class="lyrics col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 input-field" hidden>
    <textarea  id="add_lyrics_romaji_print" name="romaji_print" class="materialize-textarea" form="addLyricsForm"></textarea>
  </div>

</div>



 <!-- 
██████╗ ██████╗ ██╗███╗   ██╗████████╗
██╔══██╗██╔══██╗██║████╗  ██║╚══██╔══╝
██████╔╝██████╔╝██║██╔██╗ ██║   ██║   
██╔═══╝ ██╔══██╗██║██║╚██╗██║   ██║   
██║     ██║  ██║██║██║ ╚████║   ██║   
╚═╝     ╚═╝  ╚═╝╚═╝╚═╝  ╚═══╝   ╚═╝   
 -->
    <!-- original  -->
<div id="div_lyrics_original" class="col xl5 l5 m5 s5 lyrics_print left-align ">
  <p id="lyrics_original_print" class="flow-text" ></p>
</div>
    <!-- romaji  -->
<div id="div_lyrics_romaji" class="col xl5 l5 m5 s5 lyrics_print left-align">
  <p id="lyrics_romaji_print" class="flow-text" ></p>
</div>

<div id="div_lyrics" class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 lyrics_print left-align">
</div>






 <!-- 
███████╗██████╗ ██╗████████╗
██╔════╝██╔══██╗██║╚══██╔══╝
█████╗  ██║  ██║██║   ██║   
██╔══╝  ██║  ██║██║   ██║   
███████╗██████╔╝██║   ██║   
╚══════╝╚═════╝ ╚═╝   ╚═╝   
 -->

<div id="edit_lyrics" class="row">

<img id="edit_lyrics_submit" class="btns" src="Pictures/validate.png" alt="edit lyrics" onclick="$( '#editLyricsForm' ).submit();"/>
    <img id="edit_lyrics_validate" class="btns" src="Pictures/add.png" alt="edit lyrics" onclick="print_Lyrics('edit')"/>


    <!-- original  -->
<div id="div_edit_lyrics_original_print" class="lyrics col xl5 l5 m5 s5 offset-xl1 offset-l1 offset-m1 offset-s1  left-align input-field">
  <img class="swap_lyrics" src="Pictures/change.png" alt="swap lyrics" onclick="swap_lyrics_original()"/>   
  <p id="edit_lyrics_original_print" class="flow-text" ></p>
</div>

  <div id="div_edit_lyrics_original" class="lyrics col xl5 l5 m5 s5 offset-xl1 offset-l1 offset-m1 offset-s1  left-align input-field">
  <img class="swap_lyrics" src="Pictures/change.png" alt="swap lyrics" onclick="swap_lyrics_original()"/>
  <textarea id="edit_lyrics_original" placeholder="Original"  name="edit_original" class="materialize-textarea" form="editLyricsForm"></textarea>
  </div>

    <!-- romaji  -->
  <div id="div_edit_lyrics_romaji_print" class="lyrics col xl5 l5 m5 s5  left-align input-field">
    <img class="swap_lyrics" src="Pictures/change.png" alt="swap lyrics" onclick="swap_lyrics_romaji()"/>  
    <p id="edit_lyrics_romaji_print" class="flow-text" ></p>
  </div>

  <div id="div_edit_lyrics_romaji" class="lyrics col xl5 l5 m5 s5  left-align input-field">
    <img class="swap_lyrics" src="Pictures/change.png" alt="swap lyrics" onclick="swap_lyrics_romaji()"/>
    <textarea id="edit_lyrics_romaji" placeholder="Romaji"  name="edit_romaji" class="materialize-textarea" form="editLyricsForm"></textarea>
  </div>

    <!-- form  -->
  <form id="editLyricsForm" method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" class="col xl12  l12 m12 s12">
  <textarea id="edit_lyrics_original_print_form" placeholder="Original"  name="edit_lyrics_original_print" class="materialize-textarea hide" form="editLyricsForm"></textarea>
  <textarea id="edit_lyrics_romaji_print_form" placeholder="Original"  name="edit_lyrics_romaji_print" class="materialize-textarea hide" form="editLyricsForm"></textarea>

  <div class="lyrics col xl5 l5 m5 s5 offset-xl1 offset-l1 offset-m1 offset-s1 lyrics_print left-align input-field">
    <input placeholder="Title" id="edit_title" name="edit_title" type="text">
  </div>

  <div class="lyrics col xl5 l5 m5 s5 lyrics_print left-align input-field">
    <input placeholder="Tags" id="edit_tags" name="edit_tags" type="text">
  </div>
  <input type="hidden" name="edit" value="lyrics">
  <input id="selected_value" type="hidden" name="selected_value">
  <input id="edit_lyrics_id" type="hidden" name="edit_lyrics_id" >
</form>

</div> <!-- END EDIT LYRICS  -->





</div> <!-- END lyrics -->


  </div> <!-- END MAIN -->
    <!--JavaScript at end of body for optimized loading-->
    <script type="text/javascript" src="js/materialize.min.js"></script>
  </body>
</html>


<?php
//closing BDD
$mysqli->close();

if(isset($_POST['edit']) && ($_POST['edit'] == "lyrics"))
{
  echo '<script type="text/javascript">',
  'lyrics_mode();',
  'show_again("', $select_value ,'");',
  // 'document.getElementById("select_lyrics").value = "', $_POST['selected_value'].toString() ,'";',
  '</script>';


}
?>




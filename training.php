<?php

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
      <script type="text/javascript" src="js/training.js"></script>
      <!-- <link href='css/test.css' rel='stylesheet' /> -->
      <link href='css/tangochou.css' rel='stylesheet' />
      <link href='css/training.css' rel='stylesheet' />

 </head>


<body> 

<header id="header">

  <img id="menu" src="/Pictures/menu.png" onclick="document.location='training.php'">

  <img id="titre" src="/Pictures/tangochou.png" onclick="document.location='tangochou.php'">
  <img id="logout" src="/Pictures/logout.png" onclick="document.location= 'logout.php'">

</header>

<div class="main row">
<?php

function okToTrain($var)
{
    $lastTime = $var["lastTime"];
    $state = $var["state"];
    return (($state < 5) && (($lastTime == "no") || (date("Y-m-d") >= date('Y-m-d', strtotime($lastTime. ' + '.$state.' days'))))); 
}



$data_wordf = $_SESSION['data_word'];
shuffle($data_wordf);
$fin_wordf = count($data_wordf) - 1;

echo '<div id="free word" class="col xl12 l12 m12 s12">';
foreach($data_wordf as $keyf=>$wordf) {
    echo '
    <div class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 hide card front" id="',$keyf,'wf" onclick="turnf(\'',$keyf,'wf\')"> ',
        '<div class="col xl12 l12 m12 s12"> ',
            '<h1>', $wordf["word"], '</h1>', 
        ' </div>',
    ' </div>';

    

    echo '<div class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 hide card" id="',$keyf,'wfback"> ';

    echo    '<div class="col xl12 l12 m12 s12"> ',
            '<h2>', $wordf["word"], '</h2>', 
        '</div>',

        '<div class="col xl12 l12 m12 s12 kunyomi"> ',
            '<h3>', $wordf["reading"], '</h3>', 
        '</div>',

        '<div class="col xl12 l12 m12 s12 meaning"> ',
            '<h2>', $wordf["meaning"], '</h2>', 
        '</div>';

        $kanjisf = explode(";",$wordf["kanjis"]);
        foreach($kanjisf as $kanf) {
            if ($kanf !== ""){
                $kf = explode("/",$kanf);
                echo '<div class="col xl12 l12 m12 s12"> ',
                    '<h3>', $kf[0], ' - <span class="meaning">', $kf[1] ,'</span></h3>', 
                '</div>';    
            }
        }
    echo '</div>';

    if ($keyf == $fin_wordf){
        echo  '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm no" id="',$keyf,'wfno" onclick="nextf(\'',$keyf,'wf\',\'',$keyf +1 ,'wf\',',$wordf["id"], ',',$wordf["state"], ',' ,"false",',\'wf\',\'true\')"> </div>';
    } else {
        echo '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm no" id="',$keyf,'wfno" onclick="nextf(\'',$keyf,'wf\',\'',$keyf +1 ,'wf\',',$wordf["id"], ',',$wordf["state"], ',' ,"false",',\'wf\',\'false\')"> </div>';
    }

    if ($keyf == $fin_wordf){
        echo  '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm yes" id="',$keyf,'wfyes" onclick="nextf(\'',$keyf,'wf\',\'',$keyf +1 ,'wf\',',$wordf["id"], ',',$wordf["state"], ',' ,"true",',\'wf\',\'true\')"> </div>';
    } else {
        echo '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm yes" id="',$keyf,'wfyes" onclick="nextf(\'',$keyf,'wf\',\'',$keyf +1 ,'wf\',',$wordf["id"], ',',$wordf["state"], ',' ,"true",',\'wf\',\'false\')"> </div>';
    }

}
echo '</div>';

$data_word = $_SESSION['data_word'];
$tot_word = count($data_word);
$data_word = array_filter($data_word,"okToTrain");
shuffle($data_word);

$data_kanji = $_SESSION['data_kanji'];
$tot_kanji = count($data_kanji);
$data_kanji = array_filter($data_kanji,"okToTrain");
shuffle($data_kanji);

$data_hiragana = $_SESSION['data_hiragana'];
$tot_hiragana = count($data_hiragana);
$data_hiragana = array_filter($data_hiragana,"okToTrain");
shuffle($data_hiragana);

//turn('5:花火:はなび:jlpt-n2:fireworks:花/flower;火/fire;')

$fin_word = count($data_word) - 1;
$fin_kanji = count($data_kanji) - 1;
$fin_hiragana = count($data_hiragana) - 1;

echo '<div id="word" class="col xl12 l12 m12 s12">';
foreach($data_word as $key=>$word) {
    echo '
    <div class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 hide card front" id="',$key,'w" onclick="turn(\'',$key,'w\')"> ',
        '<div class="col xl12 l12 m12 s12"> ',
            '<h1>', $word["word"], '</h1>', 
            '<h4 class="phrase_simple_jp">', $word["phrase_simple_jp"], '</h4>', 
            '<h4 class="phrase_complexe_jp">', $word["phrase_complexe_jp"], '</h4>', 
        ' </div>',
    ' </div>';

    

    echo '<div class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 hide card" id="',$key,'wback"> ';

    echo    '<div class="col xl12 l12 m12 s12"> ',
            '<h2>', $word["word"], '</h2>', 
        '</div>',

        '<div class="col xl12 l12 m12 s12 kunyomi"> ',
            '<h3>', $word["reading"], '</h3>', 
        '</div>',

        '<div class="col xl12 l12 m12 s12 meaning"> ',
            '<h2>', $word["meaning"], '</h2>', 
        '</div>';

        $kanjis = explode(";",$word["kanjis"]);
        foreach($kanjis as $kan) {
            if ($kan !== ""){
                $k = explode("/",$kan);
                echo '<div class="col xl12 l12 m12 s12"> ',
                    '<h3>', $k[0], ' - <span class="meaning">', $k[1] ,'</span></h3>', 
                '</div>';    
            }
        }
    echo
        '<div class="col xl12 l12 m12 s12 phrase_simple_jp"> ',
            '<h5>', $word["phrase_simple_jp"], '</h5>', 
        '</div>',
        '<div class="col xl12 l12 m12 s12 phrase_simple_furigana"> ',
            '<h5>', $word["phrase_simple_furigana"], '</h5>', 
        '</div>',
        '<div class="col xl12 l12 m12 s12 phrase_simple_fr"> ',
            '<h5>', $word["phrase_simple_fr"], '</h5>', 
        '</div>',
        '<div class="col xl12 l12 m12 s12 phrase_complexe_jp"> ',
            '<h5>', $word["phrase_complexe_jp"], '</h5>', 
        '</div>',
        '<div class="col xl12 l12 m12 s12 phrase_complexe_furigana"> ',
            '<h5>', $word["phrase_complexe_furigana"], '</h5>', 
        '</div>',
        '<div class="col xl12 l12 m12 s12 phrase_complexe_fr"> ',
            '<h5>', $word["phrase_complexe_fr"], '</h5>', 
        '</div>';
    echo '</div>';

    if ($key == $fin_word){
        echo  '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm no" id="',$key,'wno" onclick="next(\'',$key,'w\',\'',$key +1 ,'w\',',$word["id"], ',',$word["state"], ',' ,"false",',\'w\',\'true\')"> </div>';
    } else {
        echo '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm no" id="',$key,'wno" onclick="next(\'',$key,'w\',\'',$key +1 ,'w\',',$word["id"], ',',$word["state"], ',' ,"false",',\'w\',\'false\')"> </div>';
    }

    if ($key == $fin_word){
        echo  '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm yes" id="',$key,'wyes" onclick="next(\'',$key,'w\',\'',$key +1 ,'w\',',$word["id"], ',',$word["state"], ',' ,"true",',\'w\',\'true\')"> </div>';
    } else {
        echo '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm yes" id="',$key,'wyes" onclick="next(\'',$key,'w\',\'',$key +1 ,'w\',',$word["id"], ',',$word["state"], ',' ,"true",',\'w\',\'false\')"> </div>';
    }

}
echo '</div>';


echo '<div id="kanji" class="col xl12 l12 m12 s12">';
foreach($data_kanji as $key=>$kanji) {
    echo '
    <div class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 hide card front" id="',$key,'k" onclick="turn(\'',$key,'k\')"> ',
        '<div class="col xl12 l12 m12 s12"> ',
            '<h1>', $kanji["kanji"], '</h1>', 
        ' </div>',
    ' </div>';


    echo  '<div class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 hide card" id="',$key,'kback"> ';

    echo    '<div class="col xl12 l12 m12 s12"> ',
            '<h2>', $kanji["kanji"], '</h2>', 
        '</div>',

        '<div class="col xl6 l6 m6 s6 kunyomi"> ',
            '<h3>', $kanji["kunyomi"], '</h3>', 
        '</div>',
        '<div class="col xl6 l6 m6 s6 onyomi"> ',
            '<h3>', $kanji["onyomi"], '</h3>', 
        '</div>',

        '<div class="col xl12 l12 m12 s12 meaning"> ',
            '<h2>', $kanji["meaning"], '</h2>', 
        '</div>',
        
     '</div>';

     if ($key == $fin_kanji){
        echo  '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm no" id="',$key,'kno" onclick="next(\'',$key,'k\',\'',$key +1 ,'k\',',$kanji["id"], ',',$kanji["state"], ',' ,"false",',\'k\',\'true\')"> </div>';
    } else {
        echo '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm no" id="',$key,'kno" onclick="next(\'',$key,'k\',\'',$key +1 ,'k\',',$kanji["id"], ',',$kanji["state"], ',' ,"false",',\'k\',\'false\')"> </div>';
    }

    if ($key == $fin_kanji){
        echo  '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm yes" id="',$key,'kyes" onclick="next(\'',$key,'k\',\'',$key +1 ,'k\',',$kanji["id"], ',',$kanji["state"], ',' ,"true",',\'k\',\'true\')"> </div>';
    } else {
        echo '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm yes" id="',$key,'kyes" onclick="next(\'',$key,'k\',\'',$key +1 ,'k\',',$kanji["id"], ',',$kanji["state"], ',' ,"true",',\'k\',\'false\')"> </div>';
    }

}
echo '</div>';



foreach($data_hiragana as $key=>$hiragana) {
    echo '
    <div class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 hide card front" id="',$key,'hira" onclick="turn(\'',$key,'hira\')"> ',
        '<div class="col xl12 l12 m12 s12 kunyomi"> ',
            '<h1>', $hiragana["hiragana"], '</h1>', 
        ' </div>',
    ' </div>';


    echo  '<div class="col xl10 l10 m10 s10 offset-xl1 offset-l1 offset-m1 offset-s1 hide card " id="',$key,'hiraback"> ';

    echo    '<div class="col xl12 l12 m12 s12 kunyomi"> ',
            '<h2>', $hiragana["hiragana"], '</h2>', 
        '</div>',

        '<div class="col xl12 l12 m12 s12 meaning"> ',
            '<h2>', $hiragana["romaji"], '</h2>', 
        '</div>',
        
     '</div>';

     if ($key == $fin_hiragana){
        echo  '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm no" id="',$key,'hirano" onclick="next(\'',$key,'hira\',\'',$key +1 ,'hira\',',$hiragana["id"], ',',$hiragana["state"], ',' ,"false",',\'hira\',\'true\')"> </div>';
    } else {
        echo '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm no" id="',$key,'hirano" onclick="next(\'',$key,'hira\',\'',$key +1 ,'hira\',',$hiragana["id"], ',',$hiragana["state"], ',' ,"false",',\'hira\',\'false\')"> </div>';
    }

    if ($key == $fin_hiragana){
        echo  '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm yes" id="',$key,'hirayes" onclick="next(\'',$key,'hira\',\'',$key +1 ,'hira\',',$hiragana["id"], ',',$hiragana["state"], ',' ,"true",',\'hira\',\'true\')"> </div>';
    } else {
        echo '<div class="col xl3 l3 m3 s3 offset-xl2 offset-l2 offset-m2 offset-s2 hide confirm yes" id="',$key,'hirayes" onclick="next(\'',$key,'hira\',\'',$key +1 ,'hira\',',$hiragana["id"], ',',$hiragana["state"], ',' ,"true",',\'hira\',\'false\')"> </div>';
    }

}


?>


    <div id="vocab_mode" class="col xl3 l3 m3 s10 offset-xl2 offset-l2 offset-m2 offset-s1 mod">
        <h1>Vocab</h1>
        <?php
        echo "<h3>".count($data_word)." / ".  $tot_word ."</h3>";
        ?>
        <p class="col xl6 l6 m6 s6" onclick="trainingVocab()">TRAIN </p> 
        <p class="col xl6 l6 m6 s6" onclick="trainingVocabFree()">FREE </p>         
    </div>

    <div id="kanji_mode" class="col xl3 l3 m3 s10 offset-xl2 offset-l2 offset-m2 offset-s1 mod" >
        <h1>Kanji</h1>
        <?php
        echo "<h3>".count($data_kanji)." / ".  $tot_kanji ."</h3>";
        ?>
        <p class="col xl6 l6 m6 s6" onclick="trainingKanji()">TRAIN </p> 
        <p class="col xl6 l6 m6 s6" onclick="trainingKanjiFree()">FREE </p>         
    </div>

    <div id="hiragana_mode" class="col xl3 l3 m3 s10 offset-xl2 offset-l2 offset-m2 offset-s1 mod hide" onclick="trainingHiragana()" >
        <h1>Hiragana</h1>
        <?php
        echo "<h3>".count($data_hiragana)." / ".  $tot_hiragana ."</h3>";
        ?>
    </div>



</div>






</body>
</html>
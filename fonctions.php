<?php function startsWith($haystack, $needle)
{
     $length = strlen($needle);
     return (substr($haystack, 0, $length) === $needle);
}

function endsWith($haystack, $needle)
{
    $length = strlen($needle);
    if ($length == 0) {
        return true;
    }

    return (substr($haystack, -$length) === $needle);
}

function getAnime($test, $files)
{
  $length = count($files);
  $i = 0;
  while (strpos($test, $files[$i]) === false) {
    $i++;
  }
  return ($files[$i]);
}


function isMedia($file)
{
  return (endsWith($file,".mp4") || endsWith($file,".mkv") || endsWith($file,".avi"));
}


function haveMedia($files)
{
  $res = false;
  foreach($files as $result) {
    if (isMedia($result)) {
      $res = true;
    }
  }
  return ($res);
}

function haveMP4($files)
{
  $res = false;
  foreach($files as $result) {
    if (endsWith($result,".mp4")) {
      $res = true;
    }
  }
  return ($res);
}


function firstEp($files)
{
  $res;
  $length = count($files);
  $i = 0;
  $continue = true;
  while($continue) {
    if (endsWith($files[$i],".mp4")) {
      $res = $files[$i];
      $continue = false;
    }
    $i++;
  };     
  return ($res);
}
function filtre ($files) {
  $res =array();
  foreach ($files as $result){
    if (isMedia($result)) {
      array_push($res, $result);
    }
  }
  return $res;
}


function nextEp($episode, $files)
{
  $res;
  $tab = filtre($files);
  $length = count($tab);
  $i = 0;
  $continue = true;
  $next = false;
  while($continue) {
    if ($next or ($i == $length - 1) ) {
      $res = $tab[$i];
      $continue = false;
    }
    if ($tab[$i] == $episode) {
      $next = true;
    }
    $i++;
  };     
  return ($res);
}

function prevEp($episode, $files)
{
  $res;
  $tab = filtre($files);
  $length = count($tab);
  $i = 0;
  $continue = true;
  $next = false;
  if ($tab[$i] == $episode) {
      $continue = false;
      $res = $tab[$i];
  }
  while($continue) {
    if (nextEp($tab[$i],$files) == $episode) {
        $next = true;
      }  
    if ($next or ($i == $length - 1) ) {
      $res = $tab[$i];
      $continue = false;
    }
    $i++;
  };     
  return ($res);
}



function isKanji($ch) {
  return (preg_match('/[\x{4E00}-\x{9FBF}]/u', $ch) > 0);
}

?>

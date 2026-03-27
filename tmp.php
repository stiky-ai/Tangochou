<?php

require('config.php');


/*
if ($result = $mysqli->query("SELECT * FROM Vocabulary")) {
    if ($result->num_rows > 0) {
        // $animes =mysqli_fetch_array($result, MYSQLI_ASSOC);
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $iduser = 1;
            $idvoc = $row["id"];
            $sql1 = "INSERT IGNORE  INTO `UserToVocabulary` (`user_id`, `word_id`) VALUES (
            '".$iduser."',
            '".$idvoc."'
            )";
            
            if ($mysqli->query($sql1) === TRUE) {
            } else {
                echo "Error: " . $sql1 . "<br>" . $mysqli->error;
            }
        
            
        }
    }
} else {
    echo "0 results";
}
$result->close();


if ($result = $mysqli->query("SELECT * FROM Kanji")) {
    if ($result->num_rows > 0) {
        // $animes =mysqli_fetch_array($result, MYSQLI_ASSOC);
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $iduser = 1;
            $idkanji = $row["id"];
            $sql1 = "INSERT IGNORE  INTO `UserToKanji` (`user_id`, `kanji_id`) VALUES (
            '".$iduser."',
            '".$idkanji."'
            )";
            
            if ($mysqli->query($sql1) === TRUE) {
            } else {
                echo "Error: " . $sql1 . "<br>" . $mysqli->error;
            }
            
        }
    }
} else {
    echo "0 results";
}
$result->close();



*/




if ($result = $mysqli->query("SELECT * FROM Hiragana")) {
    if ($result->num_rows > 0) {
        // $animes =mysqli_fetch_array($result, MYSQLI_ASSOC);
        // output data of each row
        while($row = $result->fetch_assoc()) {
            if ($row["id"] <= 11) {
                $iduser = 5;
                $idhiragana = $row["id"];
                $sql1 = "INSERT IGNORE  INTO `UserToHiragana` (`user_id`, `hiragana_id`, `lastTime`, `state`) VALUES (
                '".$iduser."',
                '".$idhiragana."',
                'no',
                '0'
                )";
                
                if ($mysqli->query($sql1) === TRUE) {
                } else {
                    echo "Error: " . $sql1 . "<br>" . $mysqli->error;
                }
            }
        }
    }
} else {
    echo "0 results";
}
$result->close();




?>
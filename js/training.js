function hidemods(){
    document.getElementById('kanji_mode').style.display = "none";
    document.getElementById('vocab_mode').style.display = "none";
    document.getElementById('hiragana_mode').style.display = "none";
}


function trainingVocab(){
    hidemods();
    document.getElementById('0w').classList.remove("hide");
}

function trainingVocabFree(){
    hidemods();
    document.getElementById('0wf').classList.remove("hide");
}


function trainingKanji(){
    hidemods();
    document.getElementById('0k').classList.remove("hide");
}

function trainingHiragana(){
    hidemods();
    document.getElementById('0hira').classList.remove("hide");
}




function turn(current){
    document.getElementById(current).style.display = "none";
    document.getElementById(current + "back").classList.remove("hide");
    document.getElementById(current + "no").classList.remove("hide");
    document.getElementById(current + "yes").classList.remove("hide");
}

function next(current, next, id, state, succes, db, fin){
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      }
    };
    xmlhttp.open("GET","updateCard.php?id="+id+"&state="+state+"&succ="+succes+"&data="+db+"&test="+db,true);
    xmlhttp.send();

    if(fin == "true"){
        window.location.replace("http://stiky.alwaysdata.net/training.php");
    }else{
        document.getElementById(current + "back").style.display = "none";
        document.getElementById(current + "no").style.display = "none";
        document.getElementById(current + "yes").style.display = "none";
        document.getElementById(next).classList.remove("hide");
    }
}



function turnf(current){
    document.getElementById(current).style.display = "none";
    document.getElementById(current + "back").classList.remove("hide");
    document.getElementById(current + "no").classList.remove("hide");
    document.getElementById(current + "yes").classList.remove("hide");
}

function nextf(current, next, id, state, succes, db, fin){
    if(fin == "true"){
        window.location.replace("http://stiky.alwaysdata.net/training.php");
    }else{
        document.getElementById(current + "back").style.display = "none";
        document.getElementById(current + "no").style.display = "none";
        document.getElementById(current + "yes").style.display = "none";
        document.getElementById(next).classList.remove("hide");
    }
}
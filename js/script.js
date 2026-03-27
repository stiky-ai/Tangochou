document.addEventListener("DOMContentLoaded", function () { listenKey(); }, false);


function listenKey() {
    document.addEventListener("keypress", function (e) {
        if (document.getElementsByClassName(e.key.toUpperCase()) !== undefined) {
            document.getElementsByClassName(e.key.toUpperCase())[0].scrollIntoView();
        }
    });
}


function maxator(anime) {
    document.getElementById("anime").value = anime;   
    document.getElementById("form").submit();
}

function changeTitre() {
    document.getElementById('titre').innerHTML = "coco";
}

function charge(anime) {
    document.getElementById('titre').innerHTML = anime;

}

function cinema() {
    document.getElementById("cinema").style.display = "none";
    document.getElementById("downsize").style.display = "inline";



    document.getElementById("titreEp").style.display = "none";
    document.getElementById("logo").style.display = "none";
    document.getElementById("lecteur").classList.remove('l8');
    document.getElementById("lecteur").classList.add('l12');
    document.getElementById("liste").classList.add('offset-l5');
    document.getElementById("media-video").focus();
}

function downsize() {
    document.getElementById("downsize").style.display = "none";
    document.getElementById("cinema").style.display = "inline";

    document.getElementById("titreEp").style.display = "inline-block";
    document.getElementById("logo").style.display = "inline-block";    
    document.getElementById("lecteur").classList.remove('l12');
    document.getElementById("lecteur").classList.add('l8');
    document.getElementById("liste").classList.remove('offset-l5');
    document.getElementById("media-video").focus();
}

function suivant() {
    var episode = document.getElementById("next").alt;
    var nextep = document.getElementsByClassName(episode)[0].id;
    var prevep = document.getElementsByClassName(episode)[0].title;
    var anime = "Mangas/" + document.getElementById("next").name + "/" + episode;
    document.getElementById("episode").innerHTML = episode; 
    document.getElementById("next").alt = nextep;
    document.getElementById("prev").alt = prevep;
    loadVideo(anime);
}

function precedent() {
    var episode = document.getElementById("prev").alt;
    var anime = "Mangas/" + document.getElementById("prev").name + "/" + episode;

    var nextep = document.getElementsByClassName(episode)[0].id;
    var prevep = document.getElementsByClassName(episode)[0].title;
    document.getElementById("episode").innerHTML = episode; 
    document.getElementById("next").alt = nextep;
    document.getElementById("prev").alt = prevep;
    loadVideo(anime);
}
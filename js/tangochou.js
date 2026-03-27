$(document).ready(function(){
  $('select').formSelect();

});






function resetWord(){
  document.getElementById('kanji_kanji').innerHTML = "";
  document.getElementById('kanji_kunyomi').innerHTML = "";
  document.getElementById('kanji_meaning').innerHTML = "";
  document.getElementById('kanji_onyomi').innerHTML = "";

  document.getElementById('kanji_mode').style.display = "none";
  document.getElementById('add').style.display = "none";
}

function resetKanji(){
  document.getElementById('jlpt').innerHTML = "";
  document.getElementById('word').innerHTML = "";
  document.getElementById('reading').innerHTML = "";
  document.getElementById('meaning').innerHTML = "";
  document.getElementById('k1').innerHTML = "";
  document.getElementById('k2').innerHTML = "";
  document.getElementById('k3').innerHTML = "";

  document.getElementById('word_mode').style.display = "none";
  document.getElementById('word_mode_bonus').style.display = "none";
  document.getElementById('add').style.display = "none";
}


function addImage(imageURL) {
  img = '<img class="strokes" src="'+ imageURL + '" onclick="swap()">';
  document.getElementById('kanji_strokes').innerHTML += img;
}




function getKanjiInfoFromApi(searchTerm, index) {
  dictDiv = document.getElementById('addData_form');
  var i = (index % 3) + 1; 
  console.log(i);


  fetch('https://corsproxy.io/?' + searchTerm +'%20%23kanji', {
    method: 'POST'
  }).then(function (response) {
	// The API call was successful!
	return response.text();
  }).then(function (html) {
    // This is the HTML from our response as a text string
    var parser = new DOMParser();
    var doc = parser.parseFromString(html, 'text/html');
    
    //Kanji
    var kanjielem = doc.getElementsByClassName('character')[0];
    var kanji = kanjielem.innerHTML;

    //meaning 
    var meaningelem = doc.getElementsByClassName('kanji-details__main-meanings')[0];
    var meaning = meaningelem.innerHTML.trim();

    //kunyomi
    var kunelem = doc.getElementsByClassName('kanji-details__main-readings')[0].children[0].children[1];
    var kun = kunelem.children[0].innerHTML;
    for (var j = 1; j < kunelem.children.length; j++) {
      var tmpkun = kunelem.children[j];
      kun +=  ", " + tmpkun.innerHTML;
    }

    //onyomi
    var onelem = doc.getElementsByClassName('kanji-details__main-readings')[0].children[1].children[1];
    var on = onelem.children[0].innerHTML;
    for (var j = 1; j < onelem.children.length; j++) {
      var tmpon = onelem.children[j];
      on +=  ", " + tmpon.innerHTML;
    }

    console.log(kanji + '' + kun + ' ' + on + ' ' + meaning);

    dictDiv.innerHTML += `
    <input type="hidden" name="${kanji}_kanji" value="${kanji}">
    <input type="hidden" name="${kanji}_kunyomi" value="${kun}">
    <input type="hidden" name="${kanji}_onyomi" value="${on}">
    <input type="hidden" name="${kanji}_meaning" value="${meaning}">
    <input type="hidden" name="add" value="insert">
    `;
    if (i == 1){
      // document.getElementById('k'+i).innerHTML += "<th class='tg-0lax'>";
      document.getElementById('k'+i).innerHTML += kanji;
      document.getElementById('k'+i).innerHTML += " - ";
      document.getElementById('k'+i).innerHTML += meaning;
      // document.getElementById('k'+i).innerHTML += "</th>";
    } else {
      // document.getElementById('k'+i).innerHTML += "<td class='tg-0lax'>";
      console.log(i);
      document.getElementById('k'+i).innerHTML += kanji;
      document.getElementById('k'+i).innerHTML += " - ";
      document.getElementById('k'+i).innerHTML += meaning;
      // document.getElementById('k'+i).innerHTML += "</td>";
    }
    document.getElementById('form_kanjis').value += kanji + "/"+ meaning + ";";
    // response.kanji.strokes.images.forEach(addImage);

    }).catch(function (err) {
      // There was an error
      console.log("bug ? ");
      console.warn('Something went wrong.', err);
    });
  }
  

  
function isKanji(ch) {
    return (ch >= "\u4e00" && ch <= "\u9faf") ||
	(ch >= "\u3400" && ch <= "\u4dbf");
}

function isHiragana(ch) {
  return (ch >= "\u3040" && ch <= "\u309f");
}

function isKatakana(ch) {
  return (ch >= "\u30a0" && ch <= "\u30ff");
}

function tokenize(ch) {
  var type = "";
  var tmp = "";
  var res = [];
  for (let index = 0; index < ch.length; index++) {
    if(isKanji(ch[index])){
      if (type == "kanji") {
        tmp += ch[index];
      } else if (type == ""){
        tmp = ch[index];
        type = "kanji";
      } else{
        res.push(tmp);
        tmp = ch[index];
        type = "kanji";
      }
    }
    if(isKatakana(ch[index])){
      if (type == "kata") {
        tmp += ch[index];
      } else if (type == ""){
        tmp = ch[index];
        type = "kata";
      } else{
        res.push(tmp);
        tmp = ch[index];
        type = "kata";
      }
    }
    if(isHiragana(ch[index])){
      if (type == "hira") {
        tmp += ch[index];
      } else if (type == ""){
        tmp = ch[index];
        type = "hira";
      } else{
        res.push(tmp);
        tmp = ch[index];
        type = "hira";
      }
    }
  }
  res.push(tmp);
  return res;
;
}

function translate(term) {
  resetWord();
  resetKanji();
  // document.getElementById('form_kanjis').innerHTML = "";
  // document.getElementById('kanji_list').innerHTML = "";

    dictDiv = document.getElementById('addData_form');
  const url = `https://cors-anywhere.com/https://jisho.org/api/v1/search/words/?keyword=${term}`;
  // const url = `https://kanji-cors-bypass.herokuapp.com/api/${term}`;
  fetch(url)
  .then(res => res.json())
  .then(res => {
    console.log(res);
    word = res.data[0].japanese[0].word;

    dictDiv.innerHTML = `
      <input type="hidden" name="word" value="${word}">
      <input type="hidden" name="reading" value="${res.data[0].japanese[0].reading}">
      <input type="hidden" name="jlpt" value="${res.data[0].jlpt[0]}">
      <input type="hidden" name="meaning" value="${res.data[0].senses[0].english_definitions[0]}">
      <input id="form_kanjis" type="hidden" name="kanjis" value="">
      <input id="kanji_list" type="hidden" name="kanji_list" value="">
    `;
    document.getElementById('word').innerHTML = word;
    document.getElementById('reading').innerHTML =res.data[0].japanese[0].reading;
    document.getElementById('jlpt').innerHTML =res.data[0].jlpt[0];
    document.getElementById('meaning').innerHTML =res.data[0].senses[0].english_definitions[0];

    if (isKanji(word)) {
      kanji = new Array();
      for (var i = 0; i < word.length; i++) {
        console.log(word[i]);
        if (isKanji(word[i])){
          document.getElementById('kanji_list').value += word[i] + ";";
          console.log(" : s'en est un !");
          kanji.push(word[i]);
        }
      }
      console.log("là" +document.getElementById('kanji_list').value);
      console.log(kanji);
      kanji.forEach(getKanjiInfoFromApi);
    }

  })
  .catch(err => console.log(err));
  document.getElementById('word_mode').style.display = "inline-block";
  document.getElementById('add').style.display = "inline-block";
  document.getElementById('word_mode_bonus').style.display = "inline-block";
  document.getElementById('recherche').value = term;
}

function insertVoc(term) {
  resetWord();
  resetKanji();
  // document.getElementById('form_kanjis').innerHTML = "";
  // document.getElementById('kanji_list').innerHTML = "";

    dictDiv = document.getElementById('addData_form');
    console.log(term);

    dictDiv.innerHTML = `
      <input type="hidden" name="word" value="${word}">
      <input type="hidden" name="reading" value="${res.data[0].japanese[0].reading}">
      <input type="hidden" name="jlpt" value="none">
      <input type="hidden" name="meaning" value="${res.data[0].senses[0].english_definitions[0]}">
      <input id="form_kanjis" type="hidden" name="kanjis" value="">
      <input id="kanji_list" type="hidden" name="kanji_list" value="">
    `;
    document.getElementById('word').innerHTML = word;
    document.getElementById('reading').innerHTML =res.data[0].japanese[0].reading;
    document.getElementById('jlpt').innerHTML =res.data[0].jlpt[0];
    document.getElementById('meaning').innerHTML =res.data[0].senses[0].english_definitions[0];
}







function showRelatedKanjis(elem, index) {
  var i = (index % 3) + 1; 
  k = elem.split("/");

  params = document.getElementById('kanji_'+k[0]).title;
  if (i == 1){
    // document.getElementById('k'+i).innerHTML += "<th class='tg-0lax'>";
    document.getElementById('k'+i).innerHTML += '<span class="kanji_show" onclick="show_kanji(\'' + params + '\')">' + k[0] +'</span>';
    document.getElementById('k'+i).innerHTML += " - ";
    document.getElementById('k'+i).innerHTML += "<span class='meaning'>" + k[1] + "</span>";
    // document.getElementById('k'+i).innerHTML += "</th>";
  } else {
    // document.getElementById('k'+i).innerHTML += "<td class='tg-0lax'>";
    document.getElementById('k'+i).innerHTML += '<span class="kanji_show" onclick="show_kanji(\'' + params + '\')">' + k[0] +'</span>';
    document.getElementById('k'+i).innerHTML += " - ";
    document.getElementById('k'+i).innerHTML += "<span class='meaning'>" + k[1] + "</span>";
    // document.getElementById('k'+i).innerHTML += "</td>";
  }

}

function show(data) {

  console.log("show");
  resetWord();
  resetKanji();
  word = data.split(":");

  for (var i = 0; i < word[1].length; i++) {
    if (isKanji(word[1][i])){
      params = document.getElementById('kanji_'+ word[1][i]).title;
      document.getElementById('word').innerHTML += '<span class="kanji_show" onclick="show_kanji(\'' + params + '\')">' + word[1][i] +'</span>';
    } else {
      document.getElementById('word').innerHTML +=  "<span class='kunyomi'>" + word[1][i] + "</span>";
    }
  }

  
  document.getElementById('reading').innerHTML = "<span class='kunyomi'>" + word[2] + "</span>";
  document.getElementById('jlpt').innerHTML = "<span class='meaning'>" + word[3] + "</span>";
  document.getElementById('meaning').innerHTML = "<span class='meaning'>" + word[4] + "</span>";

  tab = word[5].split(";");
  tab.pop();
  tab.forEach(showRelatedKanjis);

  document.getElementById('word_mode').style.display = "inline-block";
  document.getElementById('word_mode_bonus').style.display = "inline-block";

  // document.getElementById(data["word"]).innerHTML = "coco";
}



function show_kanji(data) {
  console.log("show_kanji");
  resetWord();
  resetKanji();
  console.log(data);

  word = data.split(";");

  document.getElementById('kanji_kanji').innerHTML = "<span class='kanji_show' onlick='show(" + word[1] + ")'>" + word[1] +"</span>";

  
  document.getElementById('kanji_meaning').innerHTML = "<span class='meaning'>" + word[2] + "</span>";
  document.getElementById('kanji_kunyomi').innerHTML = "<span class='kunyomi'>" + word[3] + "</span>";
  document.getElementById('kanji_onyomi').innerHTML = "<span class='onyomi'>" + word[4] + "</span>";


  document.getElementById('kanji_mode').style.display = "block";
  // document.getElementById('word_mode_bonus').style.display = "inline";

  // document.getElementById(data["word"]).innerHTML = "coco";
}


function swapji() {
  console.log("swapji");
  if(document.getElementById('vocabulaire_word').style.display == "none") {
    document.getElementById('vocabulaire_kanji').style.display = "none";
    document.getElementById('vocabulaire_word').style.display = "block";
  } else {
    document.getElementById('vocabulaire_kanji').style.display = "block";
    document.getElementById('vocabulaire_word').style.display = "none";
  }
}

function swapkana() {
  console.log("swapkana");
  if(document.getElementById('vocabulaire_hiragana').style.display == "none") {
    document.getElementById('vocabulaire_katakana').style.display = "none";
    document.getElementById('vocabulaire_hiranaga').style.display = "block";
  } else {
    document.getElementById('vocabulaire_katakana').style.display = "block";
    document.getElementById('vocabulaire_hiragana').style.display = "none";
  }
}

function kanjiToHira() {
  console.log("kanji to hiragana");
  if(document.getElementById('vocabulaire_word').style.display == "none") {
    document.getElementById('vocabulaire_kanji').style.display = "none";
    document.getElementById('vocabulaire_hiragana').style.display = "block";
  } else {
    document.getElementById('vocabulaire_word').style.display = "none";
    document.getElementById('vocabulaire_hiragana').style.display = "block";
  }
  document.getElementById('ktoh').style.display = "none";
  document.getElementById('swapji').style.display = "none";
  document.getElementById('htok').style.display = "block";
  document.getElementById('swapkana').style.display = "block";
}

function hiraToKanji() {
  console.log("hiragana to kanji");
    document.getElementById('vocabulaire_hiragana').style.display = "none";
    document.getElementById('vocabulaire_word').style.display = "block";
    document.getElementById('htok').style.display = "none";
    document.getElementById('swapkana').style.display = "none";
    document.getElementById('ktoh').style.display = "block";  
    document.getElementById('swapji').style.display = "block";  
}




function lyrics_mode(){
  resetKanji();
  resetWord();

  // document.getElementById('add_lyrics_original').value = "消えゆく救い途絶えるカラダ空は今も暗く止まった時計鳴らない機械声届かなくて";
  // document.getElementById('add_lyrics_romaji').value = "Kie yuku sukui Todaeru karada Sora wa ima mo kuraku  Tomatta tokei  Naranai kikai  Koe todokanakute";
  // print_Lyrics();

  if(document.getElementById('header').style.display == "none") {
    document.getElementById('bas_de_page').style.display = "inline-block";
    document.getElementById('header').style.display = "inline-block";
    document.getElementById('lyrics_query').value = "false";  
    document.getElementById('lyrics').style.display = "none";  
    document.getElementById('Lyrics_select').style.display = "none";  
    document.getElementById('translateForm').style.display = "inline-block";  
    // document.getElementById('div_lyrics_original').style.display = "none";  
    // document.getElementById('div_lyrics_romaji').style.display = "none";  
    document.getElementById('div_lyrics').style.display = "none";
    document.getElementById('edit_lyrics').style.display = "none";
    document.getElementById('edit_lyrics_original').style.display = "none";
    document.getElementById('edit_lyrics_romaji').style.display = "none";
    document.getElementById('edit_lyrics_mode').style.display = "none";
    } else {
    document.getElementById('bas_de_page').style.display = "none";
    document.getElementById('header').style.display = "none";  
    document.getElementById('lyrics_query').value = "true";  
    document.getElementById('translateForm').style.display = "none";  
    document.getElementById('Lyrics_select').style.display = "block";  
    if (document.getElementById('select_lyrics').value != "default"){
      show_lyrics();
    }
  }
}
function listenHover(){
  $( "td span" )
  .on("mouseenter", function() {   
    // highlight the mouseover target
    var testClass = this.className.split(" ");
    console.log(testClass);
    var type = testClass[1];
    var otherClass = testClass[2];
  
    $('.'+otherClass).each(function() {
      this.classList.toggle(type+"_hover");
    });
  })
  .on("mouseleave", function() {
    // highlight the mouseover target
    var testClass = this.className.split(" ");
    console.log(testClass);
    var type = testClass[1];
    var otherClass = testClass[2];
  
    $('.'+otherClass).each(function() {
      this.classList.toggle(type+"_hover");
    });
  })
  .on("click", function() {
    // highlight the mouseover target
    var testClass = this.className.split(" ");
    console.log(testClass);
    var type = testClass[1];
    var otherClass = testClass[2];
  
    $('.'+otherClass).each(function() {
      this.classList.toggle(type+"_clicked");
    });
  });
}


function show_lyrics(){
  var selected = document.getElementById('select_lyrics').value;
  var values = document.getElementById(selected).innerHTML;
  if (selected == "add"){
    document.getElementById('div_lyrics').style.display = "none";  
    document.getElementById('edit_lyrics_mode').style.display = "none";  
    document.getElementById('lyrics').style.display = "block";  
  }else {
    document.getElementById('lyrics').style.display = "none";  
    tab = values.split("%");
    console.log(tab);
    document.getElementById('edit_lyrics_id').value = tab[0];
    document.getElementById('edit_title').value = tab[1];
    document.getElementById('selected_value').value = tab[1];
    document.getElementById('edit_tags').value = tab[6];

    // original
    document.getElementById('div_lyrics').innerHTML = tab[2];
    // document.getElementById('lyrics_original_print').innerHTML = tab[3];
    document.getElementById('edit_lyrics_original').innerHTML = tab[2];
    document.getElementById('edit_lyrics_original_print').innerHTML = tab[3];
    

    // romaji 
    // document.getElementById('lyrics_romaji_print').innerHTML = tab[5];
    document.getElementById('edit_lyrics_romaji').innerHTML = tab[4];
    document.getElementById('edit_lyrics_romaji_print').innerHTML = tab[5];

    // display
    document.getElementById('div_lyrics').style.display = "inline-block";  
    document.getElementById('edit_lyrics_mode').style.display = "inline-block";
    listenHover();
  }
}

function edit_lyrics_mode(){
  resetKanji();
  resetWord();

  // hide
  document.getElementById('div_lyrics_original').style.display = "none";  
  document.getElementById('div_lyrics_romaji').style.display = "none";
  document.getElementById('Lyrics_select').style.display = "none";  
  document.getElementById('edit_lyrics_mode').style.display = "none";  
  document.getElementById('div_edit_lyrics_original_print').style.display = "none";
  document.getElementById('div_edit_lyrics_romaji_print').style.display = "none";

  // show
  document.getElementById('edit_lyrics').style.display = "block";
  document.getElementById('div_edit_lyrics_original').style.display = "inline-block";
  document.getElementById('div_edit_lyrics_romaji').style.display = "inline-block";
  document.getElementById('lyrics_query').value = "true";  
  document.getElementById('edit_lyrics_validate').style.display = "inline-block";
  document.getElementById('lyrics_mode').style.display = "none";  

  M.textareaAutoResize($('#edit_lyrics_original'));
  M.textareaAutoResize($('#edit_lyrics_romaji'));
}


function swap_lyrics_original(){
  if (document.getElementById('div_edit_lyrics_original_print').style.display == "none"){
    document.getElementById('div_edit_lyrics_original').style.display = "none";
    document.getElementById('div_edit_lyrics_original_print').style.display = "inline-block";
    M.textareaAutoResize($('#edit_lyrics_original_print'));
  } else{
    document.getElementById('div_edit_lyrics_original_print').style.display = "none";
    document.getElementById('div_edit_lyrics_original').style.display = "inline-block";
    M.textareaAutoResize($('#edit_lyrics_original'));
  }
}

function swap_lyrics_romaji(){
  if (document.getElementById('div_edit_lyrics_romaji_print').style.display == "none"){
    document.getElementById('div_edit_lyrics_romaji').style.display = "none";
    document.getElementById('div_edit_lyrics_romaji_print').style.display = "inline-block";
    M.textareaAutoResize($('#edit_lyrics_romaji_print'));
  } else{
    document.getElementById('div_edit_lyrics_romaji_print').style.display = "none";
    document.getElementById('div_edit_lyrics_romaji').style.display = "inline-block";
    M.textareaAutoResize($('#edit_lyrics_romaji'));
  }
}




function show_again(ch){
  document.getElementById('select_lyrics').value = ch;
  show_lyrics();
}



function getJSON(index, t, e, f = ""){
  res = {};
  res[index] = {};
  console.log(res,index,t,e,f);

  res[index].title = t; 
  console.log(res);

  res[index].word = e; 
  console.log(e);
 if (isKanji(e)){
  res[index].type = "kanji"; 
  res[index].furigana = f; 
 }else if (isHiragana(e)){
  res[index].type = "hiragana"; 
  res[index].furigana = ""; 
 }else if (isKatakana(e)){
  res[index].type = "katakana"; 
  res[index].furigana = ""; 
  }
  return res;
}

function getSpan(index, title, elem, furigana = ""){
  res = "";
  console.log(elem);
 if (isKanji(elem)){
  tmp = tokenize(elem);
  console.log(tmp);
  res += '<span title="'+ title +'" class="lyr_words kanji '+ index +'" >';
  tmp.forEach((char) => {
    if (isKanji(char)){
      res += '<ruby>' + char +
              '<rt>' +  furigana + '</rt>' +
            '</ruby>';
    } else {
      res += char;
    }
  });
  res +=  "</span>";
 }else if (isHiragana(elem)){
  res += '<span title="'+ title +'" class="lyr_words hiragana '+ index +'">' + 
            elem +
          "</span>";
 }else if (isKatakana(elem)){
  res += '<span title="'+ title +'" class="lyr_words katakana '+ index +'">' + 
            elem +
          "</span>";
 }
 return res;
}


function getRom(index,title,elem,mode , val = ""){
  res = "";

  if (mode == "kanji"){
    res += '<span title="'+ title +'" class="lyr_words kanji '+ index +'">' +
    elem + " " +
            "</span>";
  } else if (isKatakana(val)){
    res += '<span title="'+ title +'" class="lyr_words katakana '+ index +'">' + 
    elem + " " +
            "</span>";

  } else {
    res += '<span title="'+ title +'" class="lyr_words hiragana '+ index +'">' + 
    elem + " " +
            "</span>";
  }
  return res;
}

async function postData(url = '', data = "") {
  // Default options are marked with *
  const response = await fetch(url, {
    method: 'POST', // *GET, POST, PUT, DELETE, etc.
    // mode: 'cors', // no-cors, *cors, same-origin
    // cache: 'no-cache', // *default, no-cache, reload, force-cache, only-if-cached
    // credentials: 'same-origin', // include, *same-origin, omit
    headers: {
      'Content-Type': 'text/plain'
    },
    // redirect: 'follow', // manual, *follow, error
    // referrerPolicy: 'no-referrer', // no-referrer, *no-referrer-when-downgrade, origin, origin-when-cross-origin, same-origin, strict-origin, strict-origin-when-cross-origin, unsafe-url
    body: data // body data type must match "Content-Type" header
  });
  return response.text(); // parses JSON response into native JavaScript objects
}

function print_Lyrics(mode = "add"){
  var original;
  var romaji;
  var original_print = "<td>";
  var romaji_print = "<td>";
  var lyrics_print= '<table id="table_lyrics"><tbody><tr>';
  var lyrics_json = {
    "original": [],
    "romaji": []
    }



  var tab_romaji;
  if (mode == "add"){
    original = document.getElementById('add_lyrics_original').value;
    romaji = document.getElementById('add_lyrics_romaji').value;
  } else {
    original = document.getElementById('edit_lyrics_original').value;
    romaji = document.getElementById('edit_lyrics_romaji').value;
    document.getElementById('edit_lyrics_submit').style.display = "none";
  }
  tab_romaji = romaji.split("\n").join(" maxator ").split(" ");
  
  console.log(tab_romaji);

  const params = new URLSearchParams();
  params.append('keyword', original.split('\n').join("*"));

  fetch('https://cors-anywhere.herokuapp.com/https://jisho.org/search/', {
    method: 'POST',
    body: params
}).then(function (response) {
	// The API call was successful!
	return response.text();
}).then(function (html) {
    // This is the HTML from our response as a text string
    var parser = new DOMParser();
    var doc = parser.parseFromString(html, 'text/html');
    var words = doc.getElementsByClassName('japanese_word');
    console.log(doc);

    var index = 0;
    for (let word of words) { 
      while ((tab_romaji[index] == "maxator") || (tab_romaji[index] == "")) {
        if (tab_romaji[index] == "maxator"){
          original_print += "</td>";
          romaji_print += "</td>"; 
          lyrics_print += original_print + romaji_print + "</tr><tr>";
          original_print = "<td>";
          romaji_print = "<td>"; 
        }
        lyrics_print += "</tr><tr></tr><tr></tr><tr></tr><tr>";
        index++;
      } 
        console.log(tab_romaji[index]);     
        console.log(word);
        title = word.getAttribute('title');
        childs = word.children;
        // kanji 
        if (childs[0].hasChildNodes()) {
          furigana = childs[0].children[0].innerHTML;
          if (childs[1].children[0].children.length > 0) {
            lyrics_json.original.push(getJSON(index,title,childs[1].children[0].getAttribute('data-word'),furigana));
            original_print += getSpan(index,title,childs[1].children[0].getAttribute('data-word'),furigana);
          } else{
            original_print += getSpan(index,title,childs[1].children[0].innerHTML,furigana);
            lyrics_json.original.push(getJSON(index,title,childs[1].children[0].innerHTML,furigana));
          }
          romaji_print += getRom(index,title,tab_romaji[index],"kanji");
          console.log(romaji_print);
          // hiragana etc 
        } else if (childs[1].children.length > 0) {
          lyrics_json.original.push(getJSON(index,title,childs[1].children[0].getAttribute('data-word')));
          original_print += getSpan(index,title,childs[1].children[0].getAttribute('data-word'));
          romaji_print += getRom(index,title,tab_romaji[index],"kana",childs[1].children[0].getAttribute('data-word'));
          // ponctuation etc 
        } else {
          if (childs[1].innerHTML == "＊"){
            index--;
          } else {
            original_print += 
            ' <span title="'+ title +'" class="lyr_words nope '+ index +'">' + 
              childs[1].innerHTML +
            "</span>";
            lyrics_json.original.push(getJSON(index,title,childs[1].innerHTML));

            romaji_print += 
            ' <span title="'+ title +'" class="lyr_words nope '+ index +'">' + 
                tab_romaji[index] +
              "</span>";
          }
        }      
        console.log(original_print);
        console.log(romaji_print);
        index++;
      
    }
    original_print += "</td>";
    romaji_print += "</td>"; 
    lyrics_print += original_print + romaji_print + "</tr></tbody></table>";
    console.log(lyrics_print);
    console.log(lyrics_json);
    if (mode == "add"){
      document.getElementById('insert_lyrics').style.display = "none";
      document.getElementById('add_lyrics').style.display = "inline-block";
      document.getElementById('add_lyrics_original_print').value = lyrics_print;
      document.getElementById('add_lyrics_romaji_print').value = romaji_print;

      } else {
        console.log("coucou");
        document.getElementById('edit_lyrics_submit').style.display = "inline-block";
        document.getElementById('edit_lyrics_original_print').value = lyrics_print;
        document.getElementById('edit_lyrics_original_print_form').value = lyrics_print;
        document.getElementById('edit_lyrics_romaji_print').value = romaji_print;
        document.getElementById('edit_lyrics_romaji_print_form').value = romaji_print;
  
      } 

  
    }).catch(function (err) {
    // There was an error
    console.log("bug ? ");

    console.warn('Something went wrong.', err);
  });
}

  

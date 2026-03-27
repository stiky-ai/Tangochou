// Sample Media Player using HTML5's Media API
// 
// Ian Devlin (c) 2012
// http://iandevlin.com
// http://twitter.com/iandevlin
//
// This was written as part of an article for the February 2013 edition of .net magazine (http://netmagazine.com/)

// Wait for the DOM to be loaded before initialising the media player
document.addEventListener("DOMContentLoaded", function () { initialiseMediaPlayer(); }, false);

// Variables to store handles to various required elements
var mediaPlayer;
var playPauseBtn;
var muteBtn;
var progressBar;

function initialiseMediaPlayer() {
	// Get a handle to the player
	mediaPlayer = document.getElementById('media-video');

	// Get handles to each of the buttons and required elements
	playPauseBtn = document.getElementById('play-pause-button');
	muteBtn = document.getElementById('mute-button');
	progressBar = document.getElementById('progress-bar');

	// Hide the browser's default controls
	mediaPlayer.controls = true;

	// Add a listener for the timeupdate event so we can update the progress bar
	mediaPlayer.addEventListener('timeupdate', updateProgressBar, false);

	// Add a listener for the play and pause events so the buttons state can be updated
	mediaPlayer.addEventListener('play', function () {
		// Change the button to be a pause button
		changeButtonType(playPauseBtn, 'pause');
	}, false);
	mediaPlayer.addEventListener('pause', function () {
		// Change the button to be a play button
		changeButtonType(playPauseBtn, 'play');
	}, false);

	// need to work on this one more...how to know it's muted?
	mediaPlayer.addEventListener('volumechange', function (e) {
		// Update the button to be mute/unmute
		if (mediaPlayer.muted) changeButtonType(muteBtn, 'unmute');
		else changeButtonType(muteBtn, 'mute');
	}, false);
	mediaPlayer.addEventListener('ended', function () { this.pause(); }, false);


	mediaPlayer.addEventListener("timeupdate", function () {
		function formatTime(seconds) {
			var minutes = Math.floor(seconds / 60);
			minutes = (minutes >= 10) ? minutes : minutes;
			var hours = Math.floor(minutes / 60);
			hours = (minutes >= 10) ? hours : hours;
			var seconds = Math.floor(seconds % 60);
			seconds = (seconds >= 10) ? seconds : seconds;
			return hours + ":" + minutes + ":" + seconds;
		}
		var seconds = mediaPlayer.currentTime;
		currentTime = document.getElementById('currentTime');
		currentTime.innerHTML = formatTime(seconds);
	});


	mediaPlayer.addEventListener("timeupdate", function () {
		function formatTime(seconds) {
			var minutes = Math.floor(seconds / 60);
			minutes = (minutes >= 10) ? minutes : minutes;
			var seconds = Math.floor(seconds % 60);
			seconds = (seconds >= 10) ? seconds : seconds;
			return minutes + ":" + seconds;
		}
		var seconds = mediaPlayer.duration;
		durationTime = document.getElementById('durationTime');

		durationTime.innerHTML = formatTime(seconds);
	});

	mediaPlayer.addEventListener("timeupdate", async function () {
		if (mediaPlayer.currentTime == mediaPlayer.duration){
			waitingScreen = document.getElementById('waiting_p');
			document.getElementById('waiting').style.display = "inline";
			await new Promise(r => setTimeout(r, 1000));
			waitingScreen.innerHTML = "Next episode in 4s ..."
			await new Promise(r => setTimeout(r, 1000));
			waitingScreen.innerHTML = "Next episode in 3s ..."
			await new Promise(r => setTimeout(r, 1000));
			waitingScreen.innerHTML = "Next episode in 2s ..."
			await new Promise(r => setTimeout(r, 1000));
			waitingScreen.innerHTML = "Next episode in 1s ..."
			await new Promise(r => setTimeout(r, 1000));
			document.getElementById('waiting').style.display = "none";
			waitingScreen.innerHTML = "Next episode in 5s ..."

			suivant();
		}

	});


	mediaPlayer.addEventListener("keypress", function (e) {
		switch (e.which) {
			case 99 :
				if (document.getElementById('cinema').style.display == "none"){
					downsize();
				}else {
					cinema();
				}
				break;
			case 109 :
				toggleMute();
				break;
			case 110 :
				suivant();
				break;
			case 112 :
				precedent();
				break;
			case 115 :
				replayMedia();
				break;
			default :
		}
	});

}

function togglePlayPause() {
	// If the mediaPlayer is currently paused or has ended
	if (mediaPlayer.paused || mediaPlayer.ended) {
		// Change the button to be a pause button
		changeButtonType(playPauseBtn, 'pause');
		// Play the media
		mediaPlayer.play();
	}
	// Otherwise it must currently be playing
	else {
		// Change the button to be a play button
		changeButtonType(playPauseBtn, 'play');
		// Pause the media
		mediaPlayer.pause();
	}
}

// Stop the current media from playing, and return it to the start position
function stopPlayer() {
	mediaPlayer.pause();
	mediaPlayer.currentTime = 0;
}

// Changes the volume on the media player
function changeVolume(direction) {
	if (direction === '+') mediaPlayer.volume += mediaPlayer.volume == 1 ? 0 : 0.1;
	else mediaPlayer.volume -= (mediaPlayer.volume == 0 ? 0 : 0.1);
	mediaPlayer.volume = parseFloat(mediaPlayer.volume).toFixed(1);
}

// Toggles the media player's mute and unmute status
function toggleMute() {
	if (mediaPlayer.muted) {
		// Change the cutton to be a mute button
		changeButtonType(muteBtn, 'mute');
		// Unmute the media player
		mediaPlayer.muted = false;
	}
	else {
		// Change the button to be an unmute button
		changeButtonType(muteBtn, 'unmute');
		// Mute the media player
		mediaPlayer.muted = true;
	}
}

// Replays the media currently loaded in the player
function replayMedia() {
	mediaPlayer.currentTime += 85;
}

// Update the progress bar
function updateProgressBar() {
	// Work out how much of the media has played via the duration and currentTime parameters
	if (mediaPlayer.duration == 0) {
		var percentage = 0
	} else {
		var percentage = Math.floor((100 / mediaPlayer.duration) * mediaPlayer.currentTime);
	}
	// Update the progress bar's value
	//progressBar.value = percentage;
	// Update the progress bar's text (for browsers that don't support the progress element)
	//progressBar.innerHTML = percentage + '% played';
}




// Updates a button's title, innerHTML and CSS class to a certain value
function changeButtonType(btn, value) {
	btn.title = value;
	btn.innerHTML = value;
	btn.className = value;
}

// Loads a video item into the media player
function loadVideo() {
	for (var i = 0; i < arguments.length; i++) {
		var file = arguments[i].split('.');
		var ext = file[file.length - 1];
		// Check if this media can be played
		if (canPlayVideo(ext)) {
			// Reset the player, change the source file and load it
			resetPlayer();
			mediaPlayer.src = arguments[i];
			mediaPlayer.load();
			break;
		}
	}
	document.getElementById("media-video").focus();
	mediaPlayer.play();
}

// Checks if the browser can play this particular type of file or not
function canPlayVideo(ext) {
	var ableToPlay = mediaPlayer.canPlayType('video/' + ext);
	if (ableToPlay == '') return false;
	else return true;
}

// Resets the media player
function resetPlayer() {
	// Move the media back to the start
	mediaPlayer.currentTime = 0;
	// Ensure that the play pause button is set as 'play'
	changeButtonType(playPauseBtn, 'play');
}


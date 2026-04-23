var tag = document.createElement('script');

tag.src = "https://www.youtube.com/iframe_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

var player;
function onYouTubeIframeAPIReady() {
  player = new YT.Player('player', {
    height: '758.812',
    playerVars: { 'autoplay': 1, 'controls': 0, 'loop': 1, 'mute': 1, 'showinfo': 0, 'playlist': 'ZcBw06UbAws' },
    events: {
      'onReady': onPlayerReady,
      'onPlaybackQualityChange': onPlayerPlaybackQualityChange,
      'onStateChange': onPlayerStateChange,
      'onError': onPlayerError
    },
    width: '1349',
    videoId: 'ZcBw06UbAws',
  });
}

function onPlayerReady(event) {}
function onPlayerPlaybackQualityChange(event) {}
function onPlayerStateChange(event) {
  setTimeout(() => {
      document.getElementById('player').style.visibility = 'visible';
  }, 3000);
}
function onPlayerError(event) { console.log(event); }
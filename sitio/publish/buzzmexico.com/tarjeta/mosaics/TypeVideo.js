axios.defaults.headers.common['token'] = global_token; // for all requests

let pendingPlayers = [];
let apiLoaded = false;

window.onYouTubeIframeAPIReady = function() {
  apiLoaded = true;
  pendingPlayers.forEach(playerConfig => {
    playerConfig.instance.crearReproductor();
  });
  pendingPlayers = [];
};

export default {
  props: ['data'],
  data() {
    return {
      video_url: '',
      player: null,
      clicContado: false
    };
  },
  template: `
    <div
        :class="['frame mosaico', data.collapse !== -1 ? 'collapse' : '', data.MOSTRAR === '1' ? 'show' : '']"
        :id="data.collapse !== -1 ? 'collapse' + data.collapse : 'collapse'"
    >
        <div :id="'YouTube-video-player-' + data.ID" style="width: 100%; height: min(50vh, 50vw)"></div>
    </div>
  `,
  mounted() {
    const url = this.data.LINK;
    this.video_url = this.youtube_parser(url);
    console.log(this.video_url);

    if (this.video_url) {
      this.apiYoutube();
    }
  },
  methods: {
    youtube_parser(url) {
      const regExp = /^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#&?]*).*/;
      const match = url.match(regExp);
      return (match && match[7].length == 11) ? match[7] : false;
    },
    apiYoutube() {
      if (apiLoaded) {
        this.crearReproductor();
      } else {
        pendingPlayers.push({ instance: this, videoId: this.video_url });
        if (!window.YT) {
          const etiqueta = document.createElement('script');
          etiqueta.src = 'https://www.youtube.com/iframe_api';
          const primerEtiquetaScript = document.getElementsByTagName('script')[0];
          console.log(primerEtiquetaScript);
          primerEtiquetaScript.parentNode.insertBefore(etiqueta, primerEtiquetaScript);
        }
      }
    },
    crearReproductor() {
      const playerId = 'YouTube-video-player-' + this.data.ID;
      console.log("playerId "+playerId);
      this.reproductor = new YT.Player(playerId, {
        height: '100%',
        width: '100%',
        videoId: this.video_url,
        events: {
          'onStateChange': this.onCambioEstadoReproductor,
        },
      });
    },
    onCambioEstadoReproductor(evento) {
      if (evento.data == YT.PlayerState.PLAYING && !this.clicContado) {
        this.sumarClick();
        this.clicContado = true;
      }
    },
    sumarClick() {
      let clic = 1;
      axios.put(`${global_apiserver}/public/buzzmexico/update_clics_mosaico/?id=${this.data.ID}&nuevo_valor=${clic}`)
        .then(response => {
          console.log('Clic registrado:', response.data);
        })
        .catch(error => {
          console.error('Error al registrar el clic:', error);
        });
    },
  },
};
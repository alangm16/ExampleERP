axios.defaults.headers.common['token'] = global_token; // for all requests

export default {
    props: ['data'],
    template: `
    <div
        :class="['frame mosaico', data.collapse !== -1 ? 'collapse' : '', data.MOSTRAR === '1' ? 'show' : '']"
        :id="data.collapse !== -1 ? 'collapse' + data.collapse : 'collapse'"
    >
        <a @click="sumarClick" :href="redirectTo">
            <div class="sidebar">
                <div class="custom-element" style="display: flex;align-items: center;">
                    <div class="tile-leading">
                        <img
                            v-if="data.IMAGEN"
                            :src="globalPublicRepo + data.IMAGEN"
                            id="image-complete"
                            :class="[user.COLOR.startsWith('#') ? 'custom' : user.COLOR, 'img-center']"
                        >
                        <div
                            v-else
                            :class="'container-custom background ' + user.COLOR"
                            style="background-image: url('./tarjeta/assets/img/WHITE.PNG')"
                        ></div>
                    </div>
                    <div
                        class="custom-element-interior "
                        :class="user.COLOR.startsWith('#') ? 'custom' : user.COLOR"
                        style="border-radius: 10px"
                    >
                        <div class="custom-element-text" style="width:85%;">
                            <span class="tile-title">
                                {{ data.TITULO }}
                            </span><br>
                            <span class="tile-subtitle fix-texto-mosaicos">
                                {{ data.TEXTO }}
                            </span>
                        </div>
                        <div class="custom-element-action">
                            <span class="color" :class="user.COLOR.startsWith('#') ? 'custom' : user.COLOR">
                                <svg width="30" height="24" viewBox="0 0 42 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M41.0607 13.0607C41.6464 12.4749 41.6464 11.5251 41.0607 10.9393L31.5147 1.3934C30.9289 0.807612 29.9792 0.807612 29.3934 1.3934C28.8076 1.97918 28.8076 2.92893 29.3934 3.51472L37.8787 12L29.3934 20.4853C28.8076 21.0711 28.8076 22.0208 29.3934 22.6066C29.9792 23.1924 30.9289 23.1924 31.5147 22.6066L41.0607 13.0607ZM0 13.5H40V10.5H0V13.5Z" :fill="user.COLOR.startsWith('#') ? 'var(--color-custom)' : 'var(--color-${user.COLOR})'" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    `,
  data() {
    return {
      redirectTo: ''
    }
  },
  mounted() {
    // console.log(this.data);
    let link = "mailto:" + encodeURIComponent(this.data.TELEFONO) +
      "?subject=" + encodeURIComponent(this.data.TEXTO) +
      "&body=" + encodeURIComponent(this.data.MENSAJE);
    this.redirectTo = link;
  },
  methods: {
        sumarClick() {
            let clic = 1;
            axios.put(`${global_apiserver}/public/buzzmexico/update_clics_mosaico/?id=${this.data.ID}&nuevo_valor=${clic}`)
        }
    }
}
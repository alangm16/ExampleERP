axios.defaults.headers.common['token'] = global_token; // for all requests

export default {
    props: ['data'],
    template: /* html */`
    
    <div
        :class="['frame mosaico', data.collapse !== -1 ? 'collapse' : '', data.MOSTRAR === '1' ? 'show' : '']"
        :id="data.collapse !== -1 ? 'collapse' + data.collapse : 'collapse'"
    >
        <div class="owl-carousel owl-theme" @click="sumarClick">
            <div class="owl-item"
                v-for="(image, index) in JSON.parse(this.data.CARRUSEL_IMAGENES)"
                style="display: flex; flex-direction: column; justify-content: center; min-height: min(50vh, 30vw)"
            >
                <img
                    class="carousel-image"
                    :src="globalPublicRepo + image.IMG" alt=""
                />                
            </div>
        </div>
    </div>
    `,
    methods: {
        sumarClick() {
            let clic = 1;
            axios.put(`${global_apiserver}/public/buzzmexico/update_clics_mosaico/?id=${this.data.ID}&nuevo_valor=${clic}`)
        }
    },
}

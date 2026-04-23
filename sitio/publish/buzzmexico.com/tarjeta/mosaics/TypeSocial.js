axios.defaults.headers.common['token'] = global_token; // for all requests

export default {
    props: ['data'],
    template: `
    <div
        :class="['social-buzz mosaico', data.collapse !== -1 ? 'collapse' : '', data.MOSTRAR === '1' ? 'show' : '']"
        :id="data.collapse !== -1 ? 'collapse' + data.collapse : 'collapse'"
    >
        <ul style="text-align: center; width: 100%;">
            <template v-for="social in JSON.parse(data.REDES_SOCIALES)">
                <li @click="sumarClick"
                    class="border"
                    :class="user.COLOR.startsWith('#') ? 'custom' : user.COLOR"
                    v-if="social.LINK !== null && social.LINK !== '' && social.LINK !== 'http://'"
                >
                    <a
                        :href="social.LINK"
                        target="_blank"
                        class="fs-15"
                    >
                        <img
                            class="image-frame"
                            width="80%"
                            :src="imgSrc(social)"
                            alt="Red social"
                        />
                    </a>
                </li>
            </template>
        </ul>
    </div>
    `,
    methods: {
        imgSrc: function(social){
            //fallback para usuarios antiguos que no tienen ese campo ICONO
            let filename = social.ICONO ? social.ICONO : social.TIPO + '.png'; 
            return `./tarjeta/assets/img/social_networks/${filename}`;
        },
        sumarClick() {
            let clic = 1;
            axios.put(`${global_apiserver}/public/buzzmexico/update_clics_mosaico/?id=${this.data.ID}&nuevo_valor=${clic}`)
        }
    }
}

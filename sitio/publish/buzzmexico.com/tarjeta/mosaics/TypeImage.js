axios.defaults.headers.common['token'] = global_token; // for all requests

export default {
    props: ['data'],
    template: `
    <div
        :class="['frame mosaico', data.collapse !== -1 ? 'collapse' : '', data.MOSTRAR === '1' ? 'show' : '']"
        :id="data.collapse !== -1 ? 'collapse' + data.collapse : 'collapse'"
    >
        <img
            style="width: 100%; margin: 0 auto 0 auto; border-radius: 10px;"
            :src="globalPublicRepo + data.IMAGEN"
            @click="openLink()"
            alt="Imagen"
        />
    </div>
    `,
    methods: {
        openLink () {
            let clic = 1;
            axios.put(`${global_apiserver}/public/buzzmexico/update_clics_mosaico/?id=${this.data.ID}&nuevo_valor=${clic}`);
            if (this.data.LINK !== null && this.data.LINK !== '' && this.data.LINK !== 'http://') {
                window.open(this.data.LINK, '_blank')
            }
        }
    },
}
axios.defaults.headers.common['token'] = global_token; // for all requests

export default {
    props: ['data'],
    template: `
    <div
        :class="['frame mosaico', data.collapse !== -1 ? 'collapse' : '', data.MOSTRAR === '1' ? 'show' : '']"
        :id="data.collapse !== -1 ? 'collapse' + data.collapse : 'collapse'"
    >
        <div @click="sumarClick"
            :class="user.COLOR.startsWith('#') ? 'table background custom' : 'table background ' + user.COLOR"
        style="border-style: none; background-color: white !important;">
            <p style="color:black;" class="fix-texto-mosaicos">
                {{ data.TEXTO }}
            </p>
            <p style="color:black;" class="fix-texto-mosaicos">
                {{ data.TITULO }}
            </p>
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

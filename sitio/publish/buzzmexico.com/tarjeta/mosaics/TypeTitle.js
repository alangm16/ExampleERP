axios.defaults.headers.common['token'] = global_token;
export default {
    props: ['data'],
    template: `
    <div
        class="Redes border mosaico"
        data-bs-toggle="collapse"
        :data-bs-target="'#collapse' + data.collapse"
        aria-expanded="true"
        :aria-controls="'collapse' + data.collapse"
        :class="user.COLOR.startsWith('#') ? 'custom' : user.COLOR"
        style="background-color: white !important; border-width: thin !important;"
        @click="sumarClick"
    >
        <h3>
            <p class="fix-texto-mosaicos" style="width: 100%;">{{ data.TITULO }}</p> 
            <svg height="25" width="25" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
            viewBox="0 0 330 330" style="enable-background:new 0 0 330 330;" xml:space="preserve">
                <path id="XMLID_225_" d="M325.607,79.393c-5.857-5.857-15.355-5.858-21.213,0.001l-139.39,139.393L25.607,79.393
                c-5.857-5.857-15.355-5.858-21.213,0.001c-5.858,5.858-5.858,15.355,0,21.213l150.004,150c2.813,2.813,6.628,4.393,10.606,4.393
                s7.794-1.581,10.606-4.394l149.996-150C331.465,94.749,331.465,85.251,325.607,79.393z" :fill="user.COLOR.startsWith('#') ? 'var(--color-custom)' : 'var(--color-${user.COLOR})'"/>
        </h3>
    </div>
    `,
    methods: {
        sumarClick() {
            let clic = 1;
            axios.put(`${global_apiserver}/public/buzzmexico/update_clics_mosaico/?id=${this.data.ID}&nuevo_valor=${clic}`)
        }
    },
}

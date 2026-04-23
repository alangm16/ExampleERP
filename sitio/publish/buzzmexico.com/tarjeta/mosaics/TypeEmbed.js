axios.defaults.headers.common['token'] = global_token; // for all requests

export default {
    props: ['data'],
    data () {
        return {
            is_tiktok: false,
            tiktok_url: '',
        }
    },
    template: `
    <div
        :class="['frame mosaico', data.collapse !== -1 ? 'collapse' : '', data.MOSTRAR === '1' ? 'show' : '']"
        :id="data.collapse !== -1 ? 'collapse' + data.collapse : 'collapse'"
    >
        <div @click="sumarClick" v-if="!is_tiktok" v-html="data.TEXTO"></div>
        <iframe v-if="is_tiktok" :src="tiktok_url" :srcDoc="data.TEXTO" class="frame-tiktok"></iframe>
    </div>
    `,
    mounted() {
        if (this.data.TEXTO.includes('instagram.com/p/')) {
            instgrm.Embeds.process()
        }
        if (this.data.TEXTO.includes('tiktok.com/@')) {
            this.is_tiktok = true
            this.tiktok_url = this.data.TEXTO.match(/tiktok.com\/@[a-zA-Z0-9_]+\/video\/[a-zA-Z0-9_]+/)[0]
        }
        if (this.data.TEXTO.includes('twitter.com/i/web/status/')) {
            twttr.widgets.load()
        }
    },
    methods: {
        sumarClick() {
            let clic = 1;
            axios.put(`${global_apiserver}/public/buzzmexico/update_clics_mosaico/?id=${this.data.ID}&nuevo_valor=${clic}`)
        }
    },
}

// Canva, Facebook and Pinterest (iframes) don't need to be processed
// Instagram, TikTok and Twitter (blockquotes) need to be processed (scripts are in the head of profile.php)

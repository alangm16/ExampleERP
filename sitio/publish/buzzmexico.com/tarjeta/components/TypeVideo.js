export default {
    props: ['mosaico'],
    template: `
    <div class="row ps-3">
        <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">Link</label>
        <div
            class="col-sm-6 col-xl-7 my-md-2"
        >
            <input
                v-model="mosaico.LINK"
                id="mosaico_link"
                type="text"
                class="form-control"
                :placeholder="mosaico.text.VideoGadget.TextYTLink"
            >
        </div>
    </div>
     `,
    methods: {
        validar_prefijo_url: function(value, index, opcion = "", index_red = -1) {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                url = "http://" + value; 
                if(opcion === "mosaico_link") this.mosaicos[index].LINK = url;
            } 
        },
    },
}
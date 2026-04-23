export default {
    props: ['mosaico', 'redes_sociales'],
    template: `
        <div class="row ps-3">
            <div class="col-12">
                <div class="row mt-3" v-for="(red_mosaico,idxRedMosaico) in mosaico.REDES_SOCIALES">
                    <div class="col-sm-4 col-xl-3 d-flex justify-content-md-end mb-2 mb-sm-0">
                        <img v-if="red_mosaico.ICONO" :src="'../tarjeta/assets/img/social_networks/'+red_mosaico.ICONO" width="32px" height="32px" alt="">
                    </div>
                    <div class="col-sm-6 col-xl-7 d-flex flex-column">
                        <div class="form-group">
                            <select v-model="red_mosaico.TIPO" id="red_select_1" class="form-select">
                                <option disabled :value="''">Seleccionar red</option>
                                <option v-for="red in redes_sociales" :value="red.NOMBRE">
                                    {{red.NOMBRE}}
                                </option>
                            </select>
                            <span class="text-muted">{{mosaico.text.SocialMediaGadget.TextMedia}}</span>
                        </div>
                        <div class="form-group">
                            <input v-model="red_mosaico.LINK" v-on:blur="validar_prefijo_url(this.event.target.value, idxRedMosaico)" type="text" id="red_mosaico_" class="form-control">
                            <span class="text-muted">{{mosaico.text.SocialMediaGadget.TextSocialLink}}</span>
                        </div>
                    </div>
                </div>
        </div>
        </div>
    `,
    methods: {
        validar_prefijo_url: function(value, index_red = -1) {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                let url = "http://" + value; 
                this.mosaico.REDES_SOCIALES[index_red].LINK = url;
            } 
        },
    },
}

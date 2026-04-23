export default { 
    props: ['mosaico', 'images_mosaicos', 'file_active', 'subir_archivos', 'user', 'files_images_mosaicos'],
    template: `
        <div class="row ps-3">
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.GadgetPDF.DefaultMessage}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.MENSAJE" type="text" class="form-control" id="mosaico_mensaje" v-on:input="whatsappLink">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.GadgetPDF.NumberPhone}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TELEFONO" v-on:input="whatsappLink" id="mosaico_link" type="text" class="form-control">
                <span v-model="mosaico.LINK" type="text">
                    <a :href="mosaico.LINK" target="_blank"> 
                        {{mosaico.text.GadgetPDF.Preview}} 
                    </a>
                </span>
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.GadgetPDF.TextTitle}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TITULO" id="mosaico_titulo" type="text" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.GadgetPDF.TextSubtitle}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TEXTO" id="mosaico_texto_2" type="text" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.GadgetPDF.TextImage}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <div class="dropify-wrapper has-preview" @click="activateFile('mosaicoImg' + mosaico.ORDEN)">
                    <div class="dropify-message"><span class="file-icon">
                            <p>Seleccionar archivo</p>
                        </span>
                    </div>
                    <div class="dropify-loader" style="display: none;"></div>
                    <input accept="image/*" type="file" @change="fileUpload" :id="'mosaicoImg' + mosaico.ORDEN" style="display:none;">
                    <div class="dropify-preview" style="display: block;">
                        <span class="dropify-render">
                            <img class="" :id="'imgmosaicoImg' + mosaico.ORDEN" :src="getImageMosaico('imgmosaicoImg' + mosaico.ORDEN, mosaico, global_public_repo)">
                        </span>
                        <div class="dropify-infos">
                            <div class="dropify-infos-inner">
                                <p class="dropify-infos-message">{{mosaico.text.GadgetPDF.TextDropDown}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div>   
    `,
    methods: {
        getImageMosaico(idImageMosaico, mosaico) {
            if (this.images_mosaicos[idImageMosaico]) {
                return this.images_mosaicos[idImageMosaico];
            } else if(mosaico.IMAGEN){
                return `${global_public_repo}/${mosaico.IMAGEN}`;
            } else {
                return `../tarjeta/assets/img/no-image.png`;
            }
        },
        activateFile(id) {
            this.file_active = id;
            $(`#${this.file_active}`).trigger("click");
        },
        fileUpload(event, id) {
            if(id) this.file_active = id;
            const preview = document.querySelector(`#img${this.file_active}`);
            var file = event.target.files[0];
            var reader = new FileReader();
            reader.addEventListener('load', (event) => {
                preview.src = reader.result;
                this.images_mosaicos[`img${this.file_active}`] = reader.result;
            }, false);
            if (file) {
                reader.readAsDataURL(file);
                const idxF = this.subir_archivos.findIndex(file_to_up => file_to_up === this.file_active);
                if (idxF < 0) {
                    this.subir_archivos.push(this.file_active);
                }
                this.files_images_mosaicos[`${this.file_active}`] = file;
            }
        },
        validar_prefijo_url(value) {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {                
                let mensaje = this.mosaico.MENSAJE.replace(/ /g,'%20');
                if(this.selected === "whatsapp"){
                    let url = "http://" +"wa.me/"+ value+"/"+"?text="+mensaje; 
                    this.mosaico.LINK = url;
                }
                if(this.selected === "email"){
                    let url = "mailto:"+ value; 
                    this.mosaico.LINK = url;
                }
            } 
        },
        whatsappLink() {
            if (this.mosaico.TELEFONO && this.mosaico.MENSAJE) {
                let mensaje = this.mosaico.MENSAJE.replace(/ /g, '%20');
                let telefono = this.mosaico.TELEFONO.replace(/\D/g, ''); 
                this.mosaico.LINK = `https://api.whatsapp.com/send/?phone=${telefono}&text=${mensaje}`;
            } else {
                this.mosaico.LINK = '';
            }
        }
    },
    mounted() {
        this.whatsappLink();
    }
}

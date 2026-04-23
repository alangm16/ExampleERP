export default { //html
    props: ['mosaico', 'images_mosaicos', 'file_active', 'subir_archivos', 'user', 'files_images_mosaicos', 'files_pdfs_mosaicos'],
    template: `
        <div class="row ps-3">
            <label class=" col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.PDFGadget.TextPDFFile}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input type="file" @change="fileUpload" @click="file_active = 'mosaicoPdf' + mosaico.ORDEN" :id="'mosaicoPdf' + mosaico.ORDEN" accept="application/pdf" class="form-control">
                <span v-if="mosaico.LINK" class="text-muted"><a :href="getPdfEnlace(mosaico)" target="_blank">Ver archivo guardado</a></span>
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.PDFGadget.TextTitlePdf}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TITULO" id="mosaico_titulo" type="text" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.PDFGadget.TextSubTitle}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TEXTO" id="mosaico_texto_2" type="text" class="form-control">
            </div>
            
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.PDFGadget.TextImage}}</label>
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
                                <p class="dropify-infos-message">{{mosaico.text.PDFGadget.TextDropDown}}</p>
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
        getPdfEnlace(mosaico) {
            return `${global_public_repo}/${mosaico.LINK}`;
        },
        activateFile(id) {
            this.file_active = id;
            $(`#${this.file_active}`).trigger("click");
        },
        fileUpload(event, id) {
            if(id) this.file_active = id;
            //console.log(id);
            //console.log(event);
            const preview = document.querySelector(`#img${this.file_active}`);
            var file = event.target.files[0];
            //console.log(file);
            var reader = new FileReader();
            reader.addEventListener('load', (event) => {
                // El texto del archivo se mostrará por consola aquí
                //console.log(reader);
                //console.log(preview);
                if(file.type !== "application/pdf"){
                    preview.src = reader.result;
                    this.images_mosaicos[`img${this.file_active}`] = reader.result;
                }
            }, false);
            if (file) {
                reader.readAsDataURL(file);
                const idxF = this.subir_archivos.findIndex(file_to_up => file_to_up === this.file_active);
                if (idxF < 0) {
                    this.subir_archivos.push(this.file_active);
                }
                if(file.type === "application/pdf"){
                    this.files_pdfs_mosaicos[`${this.file_active}`] = file;
                } else {
                    this.files_images_mosaicos[`${this.file_active}`] = file;
                }
                
            }
        },
    },
}
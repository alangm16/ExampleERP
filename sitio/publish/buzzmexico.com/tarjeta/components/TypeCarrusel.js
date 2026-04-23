export default {
    props: ['mosaico', 'images_mosaicos', 'file_active','subir_archivos', 'files_images_mosaicos'],
    template: `
        <div class="row ps-3">
            <div class="my-md-2">
                <label class="col-12 col-form-label text-md-center">
                    <a @click="addImgCarrusel(mosaico)" class="btn btn-primary waves-effect waves-light">{{mosaico.text.CarouselGadget.AddImage}}</a>
                </label>
                <draggable v-model="mosaico.CARRUSEL.imagenes" :animation="200" :scroll-sensitivity="200" :force-fallback="true" handle=".mover-carrusel" ghost-class="carrusel-ghost" class="carrusel-panel">
                    <div v-for="(imagen, idxImagen) in mosaico.CARRUSEL.imagenes" :key="imagen.key" class="carrusel-elemento">
                        <div class="dropify-wrapper has-preview carrusel-imagen" @click="activateFile('mosaicoImg' + mosaico.ORDEN + '_' + carruselImgKey(mosaico, idxImagen))">
                            <div class="dropify-message"><span class="file-icon">
                                    <p>Seleccionar archivo</p>
                                </span>
                            </div>
                            <div class="dropify-loader" style="display: none;"></div>
                            <input accept="image/*" type="file" @change="fileUpload" :id="'mosaicoImg' + mosaico.ORDEN + '_' + carruselImgKey(mosaico, idxImagen)" style="display:none;">
                            <div class="dropify-preview" style="display: block;">
                                <span class="dropify-render">
                                    <img class="" :id="'imgmosaicoImg' + mosaico.ORDEN + '_' + carruselImgKey(mosaico, idxImagen)" :src="getImageCarrusel('imgmosaicoImg' + mosaico.ORDEN + '_' + carruselImgKey(mosaico, idxImagen), imagen)">
                                </span>
                                <div class="dropify-infos">
                                    <div class="dropify-infos-inner">
                                        <p class="dropify-infos-message">{{mosaico.text.CarouselGadget.TextDropDown}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: center; column-gap: 1em; margin: 0.25rem 0 0.75rem 0">
                            <i @click="deleteImgCarrusel(mosaico, idxImagen)" class="fe-trash-2 text-danger c-pointer mr-1" style="font-size: 20px;"></i>
                            <i class="fe-move text-primary c-pointer mr-1 mover-carrusel" style="font-size: 20px;"></i>
                        </div>
                    </div>
                </draggable>
            </div>
        </div>
    `,
    methods: {
        addImgCarrusel(mosaico) {
            const nextKey = mosaico.CARRUSEL.keyImg + 1;
            mosaico.CARRUSEL.imagenes.push({key: nextKey, IMG: ''});
            mosaico.CARRUSEL.keyImg = nextKey;
        },
        activateFile(id) {
                this.file_active = id;
                $(`#${this.file_active}`).trigger("click");
        },
        carruselImgKey(mosaico, idxImg) {
            return mosaico.CARRUSEL.imagenes[idxImg].key;
        },
        getImageCarrusel(idImageMosaico, imagen) {
            if (this.images_mosaicos[idImageMosaico]) {
                return this.images_mosaicos[idImageMosaico];
            } else if(imagen.IMG){
                return `${global_public_repo}/${imagen.IMG}`;
            } else {
                return `../tarjeta/assets/img/no-image.png`;
            }
        },
        deleteImgCarrusel(mosaico, idxImg) {
            const indexFile = this.subir_archivos.findIndex(file => file === `mosaicoImg${mosaico.ORDEN}_${this.carruselImgKey(mosaico, idxImg)}`);
            if (indexFile >= 0) {
                this.subir_archivos.splice(indexFile, 1);
            }
            delete this.images_mosaicos[`imgmosaicoImg${mosaico.ORDEN}_${this.carruselImgKey(mosaico, idxImg)}`];
            mosaico.CARRUSEL.imagenes.splice(idxImg, 1);
        },
        fileUpload(event, id) {
            if(id) this.file_active = id;
            // console.log(id, this.file_active);
            // console.log(event);
            const preview = document.querySelector(`#img${this.file_active}`);
            var file = event.target.files[0];
            var reader = new FileReader();
            reader.addEventListener('load', (event) => {
                // El texto del archivo se mostrará por consola aquí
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
    },
}

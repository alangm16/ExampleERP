export default { //html
    props: ['mosaico', 'images_mosaicos', 'file_active', 'subir_archivos', 'user', 'files_images_mosaicos'],
    template: `
    <div class="container">
        <div class="row ps-3">
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">Título</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TITULO" id="mosaico_titulo" type="text" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">Subtítulo</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TEXTO" id="mosaico_texto_2" type="text" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">Imagen</label>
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
                                <p class="dropify-infos-message">Seleccionar archivo para reemplazar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 

            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                Horarios &nbsp;
                <i class="mdi mdi-help-circle"></i>
            </label>
            <div class="col-sm-6 col-xl-7 my-md-2 d-flex align-items-center">
                <div class="line grey-bg-as-borderform" style="height: 1px;  width: 100%;"></div>
            </div>

            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                Dia
            </label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <select class="form-control">
                    <option
                        v-for="dia in diasSemana"
                        :selected="diaElegido == dia"
                    >
                        {{dia}}
                    </option>
                </select>
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <label class="col-sm-2 col-xl-2 col-form-label text-md-end my-md-2">
                Inicio
            </label>
            <div class="col-sm-4 col-xl-5 my-md-2">
                <input type="time" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <label class="col-sm-2 col-xl-2 col-form-label text-md-end my-md-2">
                Fin
            </label>
            <div class="col-sm-4 col-xl-5 my-md-2">
                <input type="time" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <label class="col-sm-2 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <div class="col-sm-4 col-xl-4 my-md-2">
                <a class="btn btn-primary w-100"> Agregar horario </a>
            </div>

            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                Días feriados
                <i class="mdi mdi-help-circle"></i>
            </label>
            <div class="col-sm-6 col-xl-7 my-md-2 d-flex align-items-center">
                <div class="line grey-bg-as-borderform" style="height: 1px;  width: 100%;"></div>
            </div>

            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                Día 1
            </label>
            <div class="col-sm-6 col-xl-7 my-md-2 d-flex align-items-center">
                <input type="date" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <label class="col-sm-2 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <div class="col-sm-4 col-xl-4 my-md-2">
                <a class="btn btn-primary w-100"> Agregar fecha </a>
            </div>

            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                Configuración adicional
            </label>
            <div class="col-sm-6 col-xl-7 my-md-2 d-flex align-items-center">
                <div class="line grey-bg-as-borderform" style="height: 1px;  width: 100%;"></div>
            </div>

            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <label class="col-sm-3 col-xl-3 col-form-label text-md-end my-md-2">
                Tipo reservacion
                <i class="mdi mdi-help-circle"></i>
            </label>
            <div class="col-sm-3 col-xl-4 my-md-2 d-flex align-items-center">
                <select class="form-control">
                    <option
                        v-for="tipo in tipoReservacion"
                        :selected="tipoReservacionElegida == tipo"
                    >
                        {{tipo}}
                    </option>
                </select>
            </div>

            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <label class="col-sm-3 col-xl-3 col-form-label text-md-end my-md-2">
                Cant. Max. de reservaciones
                <i class="mdi mdi-help-circle"></i>
            </label>
            <div class="col-sm-3 col-xl-4 my-md-2 d-flex align-items-center">
                <input type="number" step="1" min="1" class="form-control">
            </div>

            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
            </label>
            <label class="col-sm-3 col-xl-3 col-form-label text-md-end my-md-2">
                Duración entre reservaciones
                <i class="mdi mdi-help-circle"></i>
            </label>
            <div class="col-sm-3 col-xl-4 my-md-2 d-flex align-items-center">
                <input type="time" class="form-control">
            </div>
            


        </div>   
    </div>
    `,

    data() {
        return {
            diaElegido: 'Lunes',
            diasSemana: ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'],
            tipoReservacionElegida: 'Individual',
            tipoReservacion: ['Individual', 'Grupal'],
        }
    },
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
            //console.log(id);
            //console.log(event);
            const preview = document.querySelector(`#img${this.file_active}`);
            var file = event.target.files[0];
            var reader = new FileReader();
            reader.addEventListener('load', (event) => {
                // El texto del archivo se mostrará por consola aquí
                //console.log(reader);
                //console.log(preview);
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

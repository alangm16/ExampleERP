axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        nombre_proyecto: '',
        add_categoria: '',
        add_type: 'texto',
        add_id_seccion: '',
        secciones: {},
        reload: 0,
        errores_de_imagenes: []
    },
    mounted: async function() {
        let secciones = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/secciones/?id_proyecto=${id}`);
        if(secciones.data != null){
            this.secciones = secciones.data;
        }
        
        if(id){
            this.obtener_proyecto();
        }
    },
    updated: async function() {
        this.reload += 1;
        for (const seccion in this.secciones) {
            if(seccion == 'estructura_capital' || seccion == 'ubicacion' || seccion == 'responsables_proyecto' || seccion == 'sobre_desarrollador'){
                for(let i = 0; i < this.secciones[seccion].length; i++) {
                    if(this.secciones[seccion][i].TIPO == 'texto' && this.reload <= 1) {
                        let txt = document.getElementById(`txt-${this.secciones[seccion][i].ID}`)
                        ClassicEditor.create(txt).then(editor => this.secciones[seccion][i].editor = editor)
                    }else if(this.secciones[seccion][i].TIPO == 'imagen') {
                        if(this.secciones[seccion][i].VALUE != ''){
                            try{
                                this.secciones[seccion][i].VALUE = JSON.parse(this.secciones[seccion][i].VALUE);
                            }catch(err){}
            
                            if(this.secciones[seccion][i].VALUE.imagen){
                                document.getElementById(`img-${this.secciones[seccion][i].ID}`).src = `${GLOBAL_PUBLIC_REPO}/${this.secciones[seccion][i].VALUE.imagen}`;
                            }else{
                                document.getElementById(`img-${this.secciones[seccion][i].ID}`).src = `assets/media/clever/no-image.png`;
                            }
                        }
                    }
                }
            }
        }
        
        document.querySelectorAll('.custom-file-input').forEach(input => {
            input.addEventListener('change', () => {
                if(input.files.length > 0){
                    let img_id = input.id.substring(1);
                    let tmppath = URL.createObjectURL(input.files[0]);
                    document.getElementById(img_id).src = tmppath;
                }
            });
        });
    },
    methods: {
        obtener_proyecto: async function() {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/?id=${id}`);
                if(response.data.response === "success") {
                    this.nombre_proyecto = response.data.data[0].NOMBRE;
                };
            } catch (error) {
                console.log(error);
            }
        },
        add: function(categoria, id_seccion){
            this.add_categoria = categoria;
            this.add_id_seccion = id_seccion;
            $("#modal-add-section").modal("show");
        },
        insert: async function(){
            let response = await axios.post(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/seccion/?id_proyecto=${id}&categoria=${this.add_categoria}&tipo=${this.add_type}&id_seccion=${this.add_id_seccion}`);
            if(response.data.response == "success"){
                location.reload();
            }else{
                toastr.error( "No se creó la nueva sección, vuelve a intentar", 'ERROR');
            }
        },
        move: async function (direccion, id_seccion) {
            let response = await axios.put(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/seccion/mover/?seccion=${id_seccion}&pos=${direccion}`);
            if(response.data.response == "success"){
                location.reload();
            }else{
                toastr.error( "No se pudo mover la sección, vuelve a intentar", 'ERROR');
            }
        },
        remove: async function (id_seccion) {
            Swal.fire({
                title: '¿Estás seguro de que quieres eliminar?',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: `Si, eliminar`,
                cancelButtonText: `No, regresar`,
                icon: 'warning',
            })
            .then(async (result) => {
                if (result.isConfirmed) {
                    let response = await axios.delete(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/seccion/?seccion=${id_seccion}`);
                    if(response.data.response == "success"){
                        location.reload();
                    }else{
                        toastr.error( "No se pudo eliminar la sección, vuelve a intentar", 'ERROR');
                    }
                }
            });
        },
        save: async function (id, categoria) {
            let obj_data = {};
            let send_data = '';

            this.secciones[categoria].forEach(seccion =>{
                if(seccion.ID == id){
                    obj_data = seccion;
                    return;
                }
            });

            if(obj_data.TIPO == 'texto'){
                send_data = obj_data.editor.getData();
            }else if(obj_data.TIPO == 'mapa'){
                send_data = $(`#txt-${id}`).val();
            }else if(obj_data.TIPO == 'imagen'){
                let imgL = await this.upload_image(`iimg-${id}`);
                if (typeof imgL === 'object') {
                    this.errores_de_imagenes.push('Imagen: ' + imgL.message)
                }
                if (this.errores_de_imagenes.length > 0) {
                    await Swal.fire({
                        title: 'Error al subir la imagen',
                        html: `<p>${this.errores_de_imagenes.join('<br>')}</p>`,
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                    location.reload();
                    return;
                }

                send_data = {
                    imagen: imgL != '' ? imgL : obj_data.VALUE.imagen,
                }

                send_data = JSON.stringify(send_data);
            }
            await axios.put(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/seccion/`, { VALUE: send_data, ID: id }).then(
                res => {
                    Swal.fire(
                        '¡Excelente!',
                        'Se ha guardado correctamente',
                        'success'
                    );
                }
            )
        },
        upload_image:function(image_id) {
            let formData = new FormData();
            if(document.querySelector(`#${image_id}`).files.length === 0) {
                return '';
            }

            let imagen = document.querySelector(`#${image_id}`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let newName = arrname.join('.');
            imagen[0].name == newName;   
            var newFile = new File([imagen[0]], newName, {type: "image/webp", lastModified: imagen[0].lastModified});
            if (imagen.length > 0) {
                formData.append('myFile', newFile);
            }

            return axios.post(GLOBAL_APISERVER + `/private/repository/upload_by_name_blog/`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(function(response) {
                if(response.data.response === "ok") {
                    return response.data.filename;
                } else {
                    return response.data;
                }
            })
            .catch(function(error) {
                console.error(error);
                return '';
            });
        },
    }
})
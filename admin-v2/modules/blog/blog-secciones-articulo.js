axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        id_articulo,
        secciones: [],
        add_id: '',
        add_type: 'texto',
        reload: 0,
        articulo: {
            TITULO_ARTICULO: '',
        },
        errores_de_imagenes: [],
        url: ''
    },
    mounted: async function() {
        let secciones = await axios.get(`${GLOBAL_APISERVER}/private/blog/articulo/secciones/?articulo=${this.id_articulo}`)
        this.secciones = secciones.data.data
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        await this.getArticulo();
    },
    updated: async function() {
        this.reload += 1
        for(let i = 0; i < this.secciones.length; i++) {
            if(this.secciones[i].TIPO == 'texto' && this.reload <= 1) {
                let txt = document.getElementById(`txt-${this.secciones[i].ID}`)
                ClassicEditor.create(txt).then(editor => this.secciones[i].editor = editor)
            }
            else if(this.secciones[i].TIPO == 'imagen') {
                try{
                    this.secciones[i].VALUE = JSON.parse(this.secciones[i].VALUE)
                }catch(err){}

                // IMAGENES
                if(this.secciones[i].VALUE.imagen) {
                    document.getElementById(`img-${this.secciones[i].ID}`).src = `${GLOBAL_PUBLIC_REPO}/${this.secciones[i].VALUE.imagen}`
                }
                else
                    document.getElementById(`img-${this.secciones[i].ID}`).src = `assets/media/clever/no-image.png`

                if(this.secciones[i].VALUE.imagen_medium) {
                    document.getElementById(`imgM-${this.secciones[i].ID}`).src = `${GLOBAL_PUBLIC_REPO}/${this.secciones[i].VALUE.imagen_medium}`
                }
                else
                    document.getElementById(`imgM-${this.secciones[i].ID}`).src = `assets/media/clever/no-image.png`
                
                if(this.secciones[i].VALUE.imagen_small) {
                    document.getElementById(`imgS-${this.secciones[i].ID}`).src = `${GLOBAL_PUBLIC_REPO}/${this.secciones[i].VALUE.imagen_small}`
                }
                else
                    document.getElementById(`imgS-${this.secciones[i].ID}`).src = `assets/media/clever/no-image.png`

                // INPUTS DE LAS IMAGENES
                if(this.secciones[i].VALUE.texto != undefined)
                    document.getElementById(`caption-${this.secciones[i].ID}`).value = this.secciones[i].VALUE.texto
                
                if(this.secciones[i].VALUE.alt != undefined)
                    document.getElementById(`alt-${this.secciones[i].ID}`).value = this.secciones[i].VALUE.alt
                
                if(typeof this.secciones[i].VALUE.link === 'string')
                    document.getElementById(`url-${this.secciones[i].ID}`).value = this.secciones[i].VALUE.link

                if(this.secciones[i].VALUE.autor != undefined)
                    document.getElementById(`author-${this.secciones[i].ID}`).value = this.secciones[i].VALUE.autor

            }
        }

        document.querySelectorAll('.custom-file-input').forEach(input => {
            input.addEventListener('change', () => {
                if(input.files.length > 0){
                    let img_id = input.id.substring(1)
                    let tmppath = URL.createObjectURL(input.files[0])
                    document.getElementById(img_id).src = tmppath
                }
            })
        });
      
    },
    methods: {
        activo: async function  (){
           
            put_data ={
                ACTIVO: this.articulo.ACTIVO,
                ID:this.articulo.ID
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/blog/articulo/activo/`,
                put_data
            ).then( response => {
              
             } )

        },


        async getArticulo() {
            const respArticulo = await axios.get(`${GLOBAL_APISERVER}/private/blog/articulo/?id=${this.id_articulo}`);
            if(respArticulo.data.response === 'success') {
                this.articulo = respArticulo.data.data;
                this.articulo.ACTIVO=parseInt(this.articulo.ACTIVO);
            }

            axios.get(GLOBAL_APISERVER + '/public/website/sitio/').then(response => {
                if(response.data.data['LINK_ARTICULO'] != '')
                    this.url = response.data.data['LINK_ARTICULO'] + this.articulo.PERMALINK
            });
        },

        move: async function (direccion, id) {
            await axios.put(`${GLOBAL_APISERVER}/private/blog/articulo/seccion/mover/?seccion=${id}&pos=${direccion}`)
            location.reload()
        },
        remove: async function (id) {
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
                    await axios.delete(`${GLOBAL_APISERVER}/private/blog/articulo/seccion/?seccion=${id}`)
                    location.reload()
                }
            })
            
        },
        add: function (id) {
            this.add_id = id
            $("#modal-add-section").modal("show")
        },
        insert: async function () {
            await axios.post(`${GLOBAL_APISERVER}/private/blog/articulo/seccion/?seccion=${this.add_id}&tipo=${this.add_type}`)
            location.reload()
        },
        save: async function (id) {
            let obj_data = {}
            let send_data = ''

            this.secciones.forEach(seccion =>{
                if(seccion.ID == id){
                    obj_data = seccion
                    return
                }
            })

            if(obj_data.TIPO == 'texto')
                send_data = obj_data.editor.getData()
            else if(obj_data.TIPO == 'html')
                send_data = $(`#txt-${id}`).val()
            else if(obj_data.TIPO == 'embed')
                send_data = $(`#txt-${id}`).val()
            else if(obj_data.TIPO == 'youtube')
                send_data = $(`#txt-${id}`).val()
            else if(obj_data.TIPO == 'anuncio')
                send_data = ''
            else if(obj_data.TIPO == 'imagen'){
                let imgL = await this.upload_image(`iimg-${id}`, id)
                let imgM = await this.upload_image(`iimgM-${id}`, id)
                let imgS = await this.upload_image(`iimgS-${id}`, id)
                if (typeof imgL === 'object') {
                    this.errores_de_imagenes.push('Imagen larga: ' + imgL.message)
                }
                if (typeof imgM === 'object') {
                    this.errores_de_imagenes.push('Imagen mediana: ' + imgM.message)
                }
                if (typeof imgS === 'object') {
                    this.errores_de_imagenes.push('Imagen pequeña: ' + imgS.message)
                }
                if (this.errores_de_imagenes.length > 0) {
                    await Swal.fire({
                        title: 'Error al subir las imágenes',
                        html: `<p>${this.errores_de_imagenes.join('<br>')}</p>`,
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    })
                    location.reload()
                    return
                }

                send_data = {
                    alt: $(`#alt-${id}`).val(),
                    imagen: imgL != '' ? imgL : obj_data.VALUE.imagen,
                    imagen_medium: imgM != '' ? imgM : obj_data.VALUE.imagen,
                    imagen_small: imgS != '' ? imgS : obj_data.VALUE.imagen,
                    link: $(`#url-${id}`).val(),
                    texto: $(`#caption-${id}`).val(),
                    autor: $(`#author-${id}`).val(),
                }

                send_data = JSON.stringify(send_data)
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/blog/articulo/seccion/`,
                { VALUE: send_data, ID: id }
            ).then(
                res => {
                    Swal.fire(
                        '¡Excelente!',
                        'Se ha guardado correctamente',
                        'success'
                    )
                }
            )
        },

        upload_image:function(image_id, seccion_id) {
            let formData = new FormData()
            if(document.querySelector(`#${image_id}`).files.length === 0) {
                return ''
            }

            let imagen = document.querySelector(`#${image_id}`).files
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
                    return response.data.filename
                } else {
                    return response.data
                }
            })
            .catch(function(error) {
                console.error(error);
                return ''
            });
        },
    }
})
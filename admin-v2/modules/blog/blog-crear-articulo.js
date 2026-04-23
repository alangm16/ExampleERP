axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let vue_app = new Vue({
    el: '#vue-content',
    data: {
        imagen: '',
        title: '',
        vistaNuevoArticulo: true,
        id: null,
        button_quitar_imagen: false,
        categorias:[],
        etiquetas: null,
        form: {
            ID: '',
            TITULO_ARTICULO: '',
            CATEGORIA: '',
            AUTOR_ARTICULO: '',
            RESUMEN: '',
            IMAGEN: '',
            IMAGEN_M: '',
            IMAGEN_S: '',
            CAPTION_IMAGEN: '',
            ALT_IMAGEN: '',
            LINK_IMAGEN: '',
            PERMALINK: '',
            ETIQUETAS: '',
            STATUS: '',
            FECHA_PUBLICACION: moment().format('YYYY-MM-DD'),
            ARCHIVADO: 0
        },
        errores_de_imagenes: [],
        ID_INSTANCIA: ""
    },
    mounted: async function() {
        let th = this;
        // console.log(id);
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.obtener_categorias();
        if(id) {
            this.id = id;
            this.vistaNuevoArticulo = false;
            this.get_article_data();
        }
        var tag_control = document.querySelector('#etiquetas');
        this.etiquetas = new Tagify(tag_control);

        let imagenL = new KTImageInput('imagenL');
        imagenL.on('change', function(imageInput) {
            $("[name='imagenL']").css({ 'background-image' : '' });
            $("[name='imagenL']").css("background-position", `center`); 
        });

        let imagenM = new KTImageInput('imagenM');
        imagenM.on('change', function(imageInput) {
            $("[name='imagenM']").css({ 'background-image' : '' });
            $("[name='imagenM']").css("background-position", `center`); 
        });

        let imagenP = new KTImageInput('imagenP');
        imagenP.on('change', function(imageInput) {
            $("[name='imagenP']").css({ 'background-image' : '' });
            $("[name='imagenP']").css("background-position", `center`); 
        });
    },
    methods: {
        crear_permalink(){
            let name = this.form.TITULO_ARTICULO;
            this.form.PERMALINK=name.replace(/ /g, "_").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi,'')
        },
        subir_imagen:function(imagen_) {
            let formData = new FormData();
            if(document.querySelector(`[name="${imagen_}"]`).files.length === 0) {
                return;
            }
            //Conversión tipo imagenes a webp
            let imagen = document.querySelector(`[name="${imagen_}"]`).files;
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
            }).then(function(response) {
                if(response.data.response === "ok") {
                    return response.data.filename
                } else {
                    return response.data;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
        get_article_data: async function () {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/blog/articulo/?id='+this.id
                )
            .then(response => {
               
                this.form = response.data.data;
                this.etiquetas.addTags(this.form.ETIQUETAS.split(","));
                document.getElementById('imagenL').style.backgroundImage = `url('${GLOBAL_PUBLIC_REPO}/${this.form.IMAGEN}')`;
                document.getElementById('imagenM').style.backgroundImage = `url('${GLOBAL_PUBLIC_REPO}/${this.form.IMAGEN_M}')`;
                document.getElementById('imagenP').style.backgroundImage = `url('${GLOBAL_PUBLIC_REPO}/${this.form.IMAGEN_S}')`;

                $("#imagenL").css({ 'background-image' : `${GLOBAL_PUBLIC_REPO}/${this.form.IMAGEN}` });
                $("#imagenM").css({ 'background-image' : `${GLOBAL_PUBLIC_REPO}/${this.form.IMAGEN_M}` });
                $("#imagenP").css({ 'background-image' : `${GLOBAL_PUBLIC_REPO}/${this.form.IMAGEN_S}` });
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        guardar_articulo:async function(opcion) { 
            let th = this;
            this.form.IMAGEN = await this.subir_imagen('imagenL')
            this.form.IMAGEN_M = await this.subir_imagen('imagenM')
            this.form.IMAGEN_S = await this.subir_imagen('imagenP')
            this.form.ETIQUETAS= this.etiquetas.value.map(function(elem){return elem.value;}).join(",");
            if (typeof this.form.IMAGEN === 'object') {
                this.errores_de_imagenes.push('Imagen larga: ' + this.form.IMAGEN.message);
            }
            if (typeof this.form.IMAGEN_M === 'object') {
                this.errores_de_imagenes.push('Imagen mediana: ' + this.form.IMAGEN_M.message);
            }
            if (typeof this.form.IMAGEN_S === 'object') {
                this.errores_de_imagenes.push('Imagen pequeña: ' + this.form.IMAGEN_S.message);
            }
            if (this.errores_de_imagenes.length > 0) {
                await Swal.fire({
                    title: 'Error al subir las imágenes',
                    html: `<p>${this.errores_de_imagenes.join('<br>')}</p>`,
                    icon: 'error',
                    confirmButtonText: 'Ok'
                });
                this.errores_de_imagenes = [];
                return;
            }
            console.log('guardar nuevo',this.form)
            let instancia = this.ID_INSTANCIA;
            //console.log(this.ID_INSTANCIA)
            await axios.post(GLOBAL_APISERVER + '/private/blog/articulo/', this.form
                ).then(function(response) {
                    if (response.data.response == "success") {
                        th.errors_inputs = [];
                        Swal.fire("¡Excelente!", "Artículo creado", "success");
                        if(instancia === "5"){
                            th.irEditar(response.data.id);
                        }else{
                            th.opciones(opcion);
                        }
                    }
                    else if (response.data.response === 'warning') {
                        const {message, errors} = response.data;
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else{
                        console.log(response.data);
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_articulo: async function(opcion){
            let th = this;
            this.form.IMAGEN = await this.subir_imagen('imagenL');
            this.form.IMAGEN_M = await this.subir_imagen('imagenM');
            this.form.IMAGEN_S = await this.subir_imagen('imagenP');
            this.form.ETIQUETAS= this.etiquetas.value.map(function(elem){return elem.value;}).join(",");
            if (typeof this.form.IMAGEN === 'object') {
                this.errores_de_imagenes.push('Imagen larga: ' + this.form.IMAGEN.message);
            }
            if (typeof this.form.IMAGEN_M === 'object') {
                this.errores_de_imagenes.push('Imagen mediana: ' + this.form.IMAGEN_M.message);
            }
            if (typeof this.form.IMAGEN_S === 'object') {
                this.errores_de_imagenes.push('Imagen pequeña: ' + this.form.IMAGEN_S.message);
            }
            if (this.errores_de_imagenes.length > 0) {
                await Swal.fire({
                    title: 'Error',
                    html: `<p>${this.errores_de_imagenes.join('<br>')}</p>`,
                    type: 'error',
                    confirmButtonText: 'Ok'
                });
                this.errores_de_imagenes = [];
                return;
            }
            console.log('guardar editar',this.form);
            await axios.put(GLOBAL_APISERVER + '/private/blog/articulo/activo/', this.form
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Artículo actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_articulo(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=blog-crear-articulo&menu=blog-crear-articulo"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=blog-articulos&menu=blog-articulos"; }
            
        },
        irEditar(id){
            return location.href = "./?view=blog-secciones-articulo&menu=blog-secciones-articulo&id_articulo="+id;
        },
        obtener_categorias: async function () {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/blog/categorias/')
            .then(response => {
                //console.log(response.data.data);
                this.categorias = response.data.data;
                this.ID_INSTANCIA = response.data.data[0]['ID_INSTANCIA'];
            })
            .catch(function (error) {
                console.log(error);
            });
        },
    }
})


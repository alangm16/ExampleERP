axios.defaults.headers.common['token'] = global_token; // for all requests

const colorNames = {
    es: {
      Morado: 'Morado',
      Amarillo: 'Amarillo',
      Azul: 'Azul',
      Rojo: 'Rojo',
      Rosa: 'Rosa',
      Verde: 'Verde',
      Negro: 'Negro',
    },
    de: {
      Morado: 'Lila',
      Amarillo: 'Gelb',
      Azul: 'Blau',
      Rojo: 'Rot',
      Rosa: 'Rosa',
      Verde: 'Grün',
      Negro: 'Schwarz',
    },
    en: {
      Morado: 'Purple',
      Amarillo: 'Yellow',
      Azul: 'Blue',
      Rojo: 'Red',
      Rosa: 'Pink',
      Verde: 'Green',
      Negro: 'Black',
    }
  };

const appVue = new Vue({
    el: '#vue-content',
    data: {
        language: "es",
        text: {
            Colors: colorNames['es']
        },
        permalink: '',
        user: {
            color_used: ""
        },
        aviso_privacidad: { scroll: false, value: false },
        progressPercentage: 0,
        file_active: '',
        subir_archivos: [],
        images_mosaicos: {},
        files_images_mosaicos: {},
        color: 'black',
        caracteres: 0,
        cambioFotoPerfilFirst: 1,
        title_select_color: "",
        checked: false,
        colorDb: "",
        habilitar_seccion_sitio_web: 0
        },
    computed:{
        //Usar el lenguaje de colornames que venga depende el lenguaje
        translatedColors() {
            return colorNames[this.language];
          },
          translatedUserColor: {
            get() {
              return this.translateColor(this.user.COLOR, this.language);
            },
            set(newColor) {
              this.user.COLOR = this.translateColor(newColor, this.detectarIdioma(newColor));
            }
          }
    },
    watch: {
        user: {
            handler(newValue, oldValue) {
            //console.log("user: ",newValue.PUESTO.length);
            if(!newValue) this.caracteres = 0;
            else this.caracteres = newValue.PUESTO.length;
            if(this.caracteres == 40){
                this.color = 'red';
            }else{
                this.color = 'black';
            }
        },
        deep: true
        },
    // redes_usuario: {
    //     handler(value) {
    //         value.forEach(red => {
    //             if (red.ID_RED_SOCIAL) {
    //                 red.ICONO = this.redes_sociales.find(red_social => red_social.ID === red.ID_RED_SOCIAL).ICONO;
    //             }
    //         });
    //     },
    //     deep: true
    // },
    // 'contactame.tipo': {
    //     handler() {
    //             //this.contactame.link = '';
    //             this.contactame.saludo_contacto = '';
    //         },
    //     },
    language(newLang) {
        this.user.COLOR = this.translateColor(this.user.COLOR, newLang);
      },
        
    },
    async mounted() {
        this.Trans();
        var items = [];
        $.getJSON("../tarjeta/assets/js/countries-data.json", function(data) {
            $.each(data, function(key, val) {
                items.push(val);
            });
        });
        this.codigos = items;
        this.permalink = permalink;
        await this.getUser();
        await this.validarAvisoPrivacidad();
        // await this.getRedes();
        // await this.getRedesUsuario();

        $('.dropify').dropify({
            messages: {
                'default': 'Arrastra y suelta tu archivo o haz click aquí',
                'replace': 'Arrastra y suelta tu archivo o haz click aquí para reemplazar',
                'remove': 'Quitar',
                'error': 'Ooops, algo salio mal.'
            },
            tpl: {
                wrap: '<div class="dropify-wrapper"></div>',
                loader: '<div class="dropify-loader"></div>',
                message: '<div class="dropify-message"><span class="file-icon" /> <p>{{ default }}</p></div>',
                preview: '<div class="dropify-preview"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-infos-message">{{ replace }}</p></div></div></div>',
                filename: '',
                clearButton: '',
                errorLine: '<p class="dropify-error">{{ error }}</p>',
                errorsContainer: '<div class="dropify-errors-container"><ul></ul></div>'
            }
        });
        this.user.COLOR = this.translateColor(this.user.COLOR, this.language);
        this.color_used = this.convertToSpanishColor(this.user.COLOR);
        // this.checked=Boolean(this.active);
        // console.log("probando");
            // this.update();
        //  $(".cc-picker").show();
        //$("#txtWhatsapp").CcPicker();
        //  $("#txtWhatsapp").on("countrySelect", function(e, i){
        //      appVue.codigo_bandera = i.phoneCode;
        // });

       // this.validar_codigo_banderas(true);

    },
    methods: {
        updateUserColor() {
            this.user.color_used = this.convertToSpanishColor(this.user.COLOR);
        },
        detectarIdioma(color) {
            for (const lang in colorNames) {
              for (const value of Object.values(colorNames[lang])) {
                if (value.toLowerCase() === color.toLowerCase()) {
                  return lang;
                }
              }
            }
            return 'en'; // Default to English if not found
        },
        translateColor(color, targetLang) {
            const sourceLang = this.detectarIdioma(color);
            for (const [key, value] of Object.entries(colorNames[sourceLang])) {
              if (value.toLowerCase() === color.toLowerCase()) {
                return colorNames[targetLang][key];
              }
            }
            return color; // Devuelve el color original si no se encuentra
        },
        convertToSpanishColor(color) {
            // Convierte cualquier color recibido a su versión en español
            return this.translateColor(color, "es");
          },
        onScroll ({ target: { scrollTop, clientHeight, scrollHeight }}) {
            const scrollPercentage = (scrollTop / (scrollHeight - clientHeight)) * 100;
        
            this.progressPercentage = scrollPercentage;

            const minimumScrollPercentage = 90;

            if (scrollPercentage >= minimumScrollPercentage) {
                this.aviso_privacidad.scroll = true;
            }
        },
        async aceptarAvisoPrivacidad () {
            if(!this.aviso_privacidad.value) return Swal.fire("¡Atención!","Acepta los terminos y condiciones","warning");
            
            try {    
                const respEditarTerCon = await axios.patch(global_apiserver + '/public/buzzmexico/usuario/aviso_privacidad/?usuario=' + this.user.ID);
                if (respEditarTerCon.data.response === 'success') {
                    await this.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Términos y Condiciones aceptados' });
                    $("#modal-primer-inicio-sesion").modal("hide");
                    this.getUser();
                    // Actualizar la bandera de estado de aceptación
                    this.avisoAceptado = true;
                }else if(respEditarTerCon.data.response === 'warning') {
                    await this.showAlert({ icon: 'warning', title: '¡Algo está mal!', text: respEditarTerCon.data.message });
                }
                else {
                    await this.showAlert({ icon: 'error', title: '¡Algo está mal!', text: 'Ha ocurrido un error, intenta nuevamente más tarde' })
                }
            } catch (error) {
                // Manejar cualquier error que pueda ocurrir durante la solicitud
                console.error('Error al aceptar los términos y condiciones:', error);
                await this.showAlert({ icon: 'error', title: 'Error', text: 'Ha ocurrido un error al procesar tu solicitud' });
            }
        },
        async validarAvisoPrivacidad () {
            // Verificar si el aviso de privacidad no ha sido aceptado
            if (!this.aviso_privacidad.value) {
                console.log('Mostrando el aviso de privacidad al inicio.');
                $("#modal-primer-inicio-sesion").modal("show");
                // Agregar una entrada en el historial del navegador para evitar retroceder
                window.history.pushState(null, "", window.location.href);
                window.onpopstate = function() {
                    window.history.pushState(null, "", window.location.href);
                };
            }
            return true;
        
        },
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            let { ID, PERMALINK_PROFILE, FOTO, FONDO, TIPO, PRIMER_UPDATE_FOTO, COLOR, NOMBRE, PUESTO, FOTO_PRESENTACION_ACTIVA, PORTADA_PRESENTACION_ACTIVA, EMPRESA, HABILITAR_PERFIL_PUBLICO, AVISO_PRIVACIDAD } = resUser.data.data;
            const EMPRESA_ID = (resUser.data.data.EMPRESA_ID === null) ? false : true;
            this.title_select_color = (resUser.data.data.EMPRESA_ID === null) ? "" : `${EMPRESA} ha establecido este color para todos los perfiles`;
            FOTO_PRESENTACION_ACTIVA = FOTO_PRESENTACION_ACTIVA == 1; 
            PORTADA_PRESENTACION_ACTIVA  = PORTADA_PRESENTACION_ACTIVA == 1; 

            this.checked = HABILITAR_PERFIL_PUBLICO == 1;
            
            if (resUser.data.data.EMPRESA_ID !== null && resUser.data.data.EMPRESA_ID !== undefined) {
                const resEmpresa = await axios.get(`${global_apiserver}/public/buzzmexico/empresa/habilitar_seccion_sitio_web/?empresa_id=${resUser.data.data.EMPRESA_ID}`);
                this.habilitar_seccion_sitio_web = resEmpresa.data.habilitar_seccion_sitio_web;
            } else {
                // Usuarios individuales pueden habilitar/deshabilitar su sitio web libremente
                this.habilitar_seccion_sitio_web = 1;
            }

         

            this.user = { ID, EMPRESA_ID, PERMALINK_PROFILE, FOTO, FONDO, TIPO, PRIMER_UPDATE_FOTO, COLOR, NOMBRE, PUESTO, FOTO_PRESENTACION_ACTIVA, PORTADA_PRESENTACION_ACTIVA, EMPRESA, HABILITAR_PERFIL_PUBLICO, AVISO_PRIVACIDAD};
            console.log(this.user);
            //no esta recibiendo nada de nombre, puesto o color. hay que solucionar
            if(!this.user.COLOR){
                this.user.COLOR = 'Azul';
            }
            // console.log(this.user.COLOR);
            if (this.user.FOTO) {
                $(".img-panel-sesion").attr("src", `${global_public_repo}/${this.user.FOTO}`);
            }
            if (this.user.PERMALINK_PROFILE) $(".buzz-private").attr("href", `../${this.user.PERMALINK_PROFILE}`)

            colorDb = this.user.COLOR;
                // if (this.user.CONTACTAME) {
                //     this.contactame = JSON.parse(this.user.CONTACTAME);
                //     if (this.contactame.tipo === 'whatsapp') {
                //         if (this.contactame.link) this.contactame.numero = (this.contactame.link).slice(-10);
                //         if (this.contactame.numero) this.codigo_bandera = this.contactame.link.replace(this.contactame.numero, '');
                //     }
                // }
                // if (this.user.TIPO !== "premium") {
                //     this.contactame.tipo = 'whatsapp';
                //     if(this.contactame.link) this.contactame.numero = (this.contactame.link).slice(-10);
                //     if(this.contactame.numero) this.codigo_bandera = this.contactame.link.replace(this.contactame.numero,'');
                //     this.contactame.saludo_contacto = "Hola, te contacto a través de tu BUZZ card.";
                // }
                // this.url_redireccion = this.user.URL_REDIRECCION;

        },
            // async update(){

            //         // Obtiene el valor actualizado del campo
            //         let put_data = {	
            //             HABILITAR_PERFIL_PUBLICO: this.checked ? 1 : 0,
            //             ID: this.user.ID};
                   
                
            //         // Realiza la solicitud PUT
            //         const response = await axios.put(global_apiserver + `/public/buzzmexico/usuario/${permalink}`, put_data)
                    
            //         console.log(response);
                
            // },

            
                // update() {
                // HABILITAR_PERFIL_PUBLICO=this.checked? 1: 0;
                // return HABILITAR_PERFIL_PUBLICO;
                // },
            


            // async getRedes() {
            //     const resRedes = await axios.get(`${global_apiserver}/public/buzzmexico/redessociales/?usuario=${this.user.ID}`);
            //     if (resRedes.data.response === 'success') {
            //         this.redes_sociales = resRedes.data.data;
            //     }
            // },
            // async getRedesUsuario() {
            //     const resRedesUsuario = await axios.get(`${global_apiserver}/public/buzzmexico/redessociales/from/usuario/?usuario=${this.user.ID}`);
            //     if (resRedesUsuario.data.response === 'success') {
            //         const data = resRedesUsuario.data.data;
            //         this.redes_usuario = data.map(red_usuario => {
            //             red_usuario.status = 'database';
            //             return red_usuario;
            //         });
            //     } else {
            //         this.redes_usuario = [{ status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1, ICONO: '' }];
            //     }
            // },
            // agregarRedUsuario() {
            //     if (this.redes_usuario.length >= 4) return;

            //     this.redes_usuario.push({ status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1, ICONO: '' });
            // },
            // eliminarRedUsuario(red, idx) {
            //     if (red.status === 'database') {
            //         this.redes_usuario_borradas.push(red)
            //     }
            //     this.redes_usuario.splice(idx, 1);
            // },
        async guardarDatos() {

            // filtra imagenes que no deben subirse
            // this.filtrarSubirArchivos();


            // subiendo archivos y actualizando los atributos del usuario
            if (this.subir_archivos.length > 0) {
                const filesUpload = await this.subirArchivos();
                //console.log(filesUpload);
                // return;
                if (filesUpload.fileBackground) {
                    this.user.FONDO = filesUpload.fileBackground;
                }
                if (filesUpload.filePhoto) {
                    this.user.FOTO = filesUpload.filePhoto;
                }
            }
            // asignando un CONTACTAME nuevo al usuario
            // let newContactame = {};
            // Object.assign(newContactame, this.contactame);
            // if(this.contactame.tipo === "whatsapp") {
            //     newContactame.link= this.codigo_bandera + this.contactame.numero;
            // }
            // this.user.CONTACTAME = JSON.stringify(newContactame);
            // this.user.URL_REDIRECCION = this.url_redireccion;

            // gestionando las redes del usuario
           // await this.gestionarRedesUsuario();

            //modificando usuario
            await this.uploadUser();
        },

        async uploadUser() {
            if(!this.user.color_used){
                this.user.color_used = colorDb;
            }
            let put_data;
            if(this.user.PRIMER_UPDATE_FOTO == "1" && this.cambioFotoPerfilFirst == 0){
                if (this.user.TIPO === "premium") {
                    put_data = {
                        ID: this.user.ID,
                        FOTO: this.user.FOTO,
                        FOTO_PROFILE: this.user.FOTO_PROFILE ? this.user.FOTO_PROFILE : this.user.FOTO,
                        FONDO: this.user.FONDO,
                        SECCION: "buzz-private",
                        NOMBRE: this.user.NOMBRE,
                        PUESTO: this.user.PUESTO,
                        COLOR: this.user.color_used,
                        PRIMER_UPDATE_FOTO: this.cambioFotoPerfilFirst,
                        HABILITAR_PERFIL_PUBLICO: this.checked ? 1 : 0
                    };
                } else {
                    put_data = {
                        ID: this.user.ID,
                        FOTO: this.user.FOTO,
                        FOTO_PROFILE: this.user.FOTO_PROFILE || this.user.FOTO,
                        NOMBRE: this.user.NOMBRE,
                        PUESTO: this.user.PUESTO,
                        COLOR: this.user.color_used,
                        SECCION: "buzz-private",
                        PRIMER_UPDATE_FOTO: this.cambioFotoPerfilFirst,
                        HABILITAR_PERFIL_PUBLICO: this.checked ? 1 : 0

                    };
                }
            } else if(this.user.PRIMER_UPDATE_FOTO == "0"){
                put_data = {
                    ID: this.user.ID,
                    FOTO: this.user.FOTO,
                    FOTO_PROFILE: this.user.FOTO_PROFILE ? this.user.FOTO_PROFILE : this.user.FOTO,
                    FONDO: this.user.FONDO,
                    NOMBRE: this.user.NOMBRE,
                    PUESTO: this.user.PUESTO,
                    COLOR: this.user.color_used,
                    SECCION: "buzz-private",
                    PRIMER_UPDATE_FOTO: "ya cambiado",
                    HABILITAR_PERFIL_PUBLICO:this.checked ? 1 : 0

                };
            } else{
                //no funciona si esta como buzz-private por alguna razon
                if (this.user.TIPO === "premium") {
                    put_data = {
                        ID: this.user.ID,
                        FOTO: this.user.FOTO,
                        FOTO_PROFILE: this.user.FOTO_PROFILE ? this.user.FOTO_PROFILE : this.user.FOTO,
                        FONDO: this.user.FONDO,
                        NOMBRE: this.user.NOMBRE,
                        PUESTO: this.user.PUESTO,
                        COLOR: this.user.color_used,
                        SECCION: "buzz-private",
                        PRIMER_UPDATE_FOTO: 1,
                        HABILITAR_PERFIL_PUBLICO:this.checked ? 1 : 0

                    };
                } else {
                    put_data = {
                        ID: this.user.ID,
                        FOTO: this.user.FOTO,
                        FOTO_PROFILE: this.user.FOTO_PROFILE || this.user.FOTO,
                        NOMBRE: this.user.NOMBRE,
                        PUESTO: this.user.PUESTO,
                        COLOR: this.user.color_used,
                        SECCION: "buzz-private",
                        PRIMER_UPDATE_FOTO: 1,
                        HABILITAR_PERFIL_PUBLICO: this.checked ? 1 : 0

                    };
                }
            }
            const respEditar = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            if (respEditar.data.response === 'success') {
                await this.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Tus datos se han actualizado correctamente' })
            } else if (respEditar.data.response === 'warning') {
                await this.showAlert({ icon: 'warning', title: '¡Algo está mal!', text: respEditar.data.message });
            } else {
                await this.showAlert({ icon: 'error', title: '¡Algo está mal!', text: 'Ha ocurrido un error, intenta nuevamente más tarde' })
            }
            window.location = '';
            console.log(respEditar);
        },

        //Admin redes sociales
        // async gestionarRedesUsuario() {
        //     if (this.redes_usuario_borradas.length > 0) {
        //         await this.eliminarRedesDB();
        //     }
        //     const response = await axios.get(`${global_apiserver}/public/buzzmexico/mosaicos/?id=${this.user.ID}`)
        //     const mosaicos = response.data.data;

        //     // { status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1, ICONO: '' }
        //     // { TIPO: '', LINK: '', idx: 0, ICONO: '' },
        //     if (mosaicos && mosaicos.length === 1 && mosaicos[0].TIPO === '') {

        //         if (this.redes_usuario[0]) {
        //             this.mosaico_inicial.REDES_SOCIALES[0] = {
        //                 TIPO: this.redes_usuario[0].ICONO.split('.')[0],
        //                 LINK: this.redes_usuario[0].LINK,
        //                 idx: 0,
        //                 ICONO: this.redes_usuario[0].ICONO,
        //             }

        //         }
        //         if (this.redes_usuario[1]) {
        //             this.mosaico_inicial.REDES_SOCIALES[1] = {
        //                 TIPO: this.redes_usuario[1].ICONO.split('.')[0],
        //                 LINK: this.redes_usuario[1].LINK,
        //                 idx: 1,
        //                 ICONO: this.redes_usuario[1].ICONO,
        //             }

        //         }
        //         if (this.redes_usuario[2]) {
        //             this.mosaico_inicial.REDES_SOCIALES[2] = {
        //                 TIPO: this.redes_usuario[2].ICONO.split('.')[0],
        //                 LINK: this.redes_usuario[2].LINK,
        //                 idx: 2,
        //                 ICONO: this.redes_usuario[2].ICONO,
        //             }

        //         }
        //         if (this.mosaico_inicial.REDES_SOCIALES) {

        //             await axios.post(`${global_apiserver}/public/buzzmexico/mosaicos/?usuario_id=${this.user.ID}`,this.mosaico_inicial);
        //         }
        //     }

        //     for (let i = 0; i < 4; i++) {
        //         if (this.redes_usuario[i]) {
        //             let red = this.redes_usuario[i];
        //             red.ORDEN = i + 1;
        //             if(red.ID) {
        //                 await this.modificarRedDB(red);
        //             } else {
        //                 await this.insertarRedDB(red, this.user.ID);
        //             }
        //         }
        //     }
        // },
        // async eliminarRedesDB() {
        //     this.redes_usuario_borradas.forEach(async(red) => {
        //         await axios.delete(`${global_apiserver}/public/buzzmexico/redes_usuario/?red_id=${red.ID}`);
        //     });
        // },
        // async modificarRedDB(red) {
        //     const put_data = {
        //         ID_RED_SOCIAL: red.ID_RED_SOCIAL,
        //         LINK: red.LINK,
        //         ORDEN: red.ORDEN
        //     };
        //     await axios.put(`${global_apiserver}/public/buzzmexico/redes_usuario/?red_id=${red.ID}`,
        //         put_data);

        // },
        // async insertarRedDB(red, usuario_id) {
        //     const post_data = {
        //         ID_RED_SOCIAL: red.ID_RED_SOCIAL,
        //         LINK: red.LINK,
        //         ORDEN: red.ORDEN
        //     };
        //     await axios.post(`${global_apiserver}/public/buzzmexico/redes_usuario/?usuario_id=${usuario_id}`,
        //         post_data);
        // },
        // end redes

        // TODO: validar si es image de mosaico
        async subirArchivos() {
            const filesUpload = {};
            for (archivo of this.subir_archivos) {
                const formData = new FormData();
                // const elementFile = document.getElementById(archivo);
                // if (elementFile.files.length === 0) continue;
                var elementFile = this.files_images_mosaicos[archivo];


                if (elementFile) {
                    if (elementFile.size > 500000) { //Imagenes mayores a 500 kb se comprimen conservando formato png
                        var imgComprimida = await this.comprimirImg(elementFile);                        
    
                        //Convertir de tipo Blob a File png
                        let fotoExt = new File([imgComprimida], imgComprimida.name = "file.png", { type: "image/png" });                        
                        elementFile = fotoExt;                        
                        console.log(fotoExt);
                    } else {
                        //Compresión imagen
                        var imagenUp = await new Promise((resolve, reject) => {
                            new Compressor(elementFile, {
                                success: resolve,
                                error: reject
                            });
                        });
                        //Convertir de tipo Blob a File
                        let fotoExt = new File([imagenUp], imagenUp.name, { type: imagenUp.type });
                        elementFile = fotoExt;
                        console.log(fotoExt);
                        
                    }  
                }

                if (!elementFile) continue;
                // formData.append('myFile', elementFile.files[0]);
                formData.append('myFile', elementFile);
                const resUploadFile = await axios.post(`${global_apiserver}/public/repository/upload/`,
                    formData, { headers: { 'Content-Type': 'multipart/form-data' } });
                if (resUploadFile.data.response === 'ok') {
                    filesUpload[archivo] = resUploadFile.data.filename;
                }
            }
            return filesUpload;

        },
            
        //Compresion                     
        comprimirImg (elementFile){
            return new Promise ((resolve, reject) => {
                const canvas = document.createElement("canvas");
                const nva_imagen = new Image();

                    nva_imagen.onload = () => {
                    canvas.width = nva_imagen.width;
                    canvas.height = nva_imagen.height;
                    canvas.getContext("2d").drawImage(nva_imagen, 0,0);
                    canvas.toBlob(      //comrpesion
                        (blob) => {
                            if (blob === null) {
                                return reject(blob);
                            }else{
                                resolve(blob)
                            }
                        }, "image/webp",0.5);
                }                
                nva_imagen.src = URL.createObjectURL(elementFile)
            })
        },

        getImagePreview(idImageMosaico, img, defaultimg) {
            if (this.images_mosaicos[idImageMosaico]) {
                return this.images_mosaicos[idImageMosaico];
            } else if(img){
                return `${global_public_repo}/${img}`;
            } else {
                return defaultimg;
            }
        },
        activateFile(id) {
            this.file_active = id;
            $(`#${this.file_active}`).trigger("click");
        },
        fileUpload(event, id) {
            if (id) this.file_active = id;
            //console.log(id);
            if(id == "filePhoto"){
                this.cambioFotoPerfilFirst = 0;
            }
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
                //console.log(this.images_mosaicos);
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
        // validar_prefijo_url: function(value, index, opcion = "", index_red = -1) {
        //     if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
        //         url = "http://" + value;
        //         if (opcion === "redes_usuario") this.redes_usuario[index].LINK = url;
        //         if (opcion === "link_contacto") this.contactame.link = url;
        //         if (opcion === "url_redirecc") this.url_redireccion = url;
        //     }
        // },
        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },
        // validar_codigo_banderas: function(primeraCarga = false) {
        //     $(".cc-picker").show();
        //     let resultado;

        //     if(primeraCarga) {
        //         //prueba desde 1 hasta 4 dígitos para un código de país válido
        //         for(i = 1; i <= 4; i++ ){
        //             if(this.contactame.link) {
        //                 let codigo = (this.contactame.link).slice(0,i);

        //                 resultado = this.codigos.find( pais => pais.phoneCode === codigo);
        //                 //guarda el último código cuyo resultado fue encontrado
        //                 if(resultado) {
        //                     this.codigo_bandera = codigo;
        //                     //break;
        //                 };
        //             }

        //         }
        //         this.contactame.numero = (this.contactame.link).replace(this.codigo_bandera,'')
        //     }
        //     else {
        //         if(this.contactame.numero.length > 10) {
        //             let newNumero = (this.contactame.numero).slice(-10);
        //             this.codigo_bandera = this.contactame.numero.replace(newNumero,'');
        //             this.contactame.numero = newNumero;
        //         }
        //     }

        //     resultado = this.codigos.find( pais => pais.phoneCode === this.codigo_bandera);
        //     if(resultado) $("#txtWhatsapp").CcPicker("setCountryByCode",resultado.code);
        //     else $("#txtWhatsapp").CcPicker("setCountryByCode","mx");
        // },
        verificarCambio: async function() {
            if (this.subir_archivos.length > 0) {
                const filesUpload = await this.subirArchivos();
                if (filesUpload.fileBackground) {
                    this.user.FONDO = filesUpload.fileBackground;
                }
                if (filesUpload.filePhoto) {
                    this.user.FOTO = filesUpload.filePhoto;
                }
            }
            // if (this.contactame.tipo === "whatsapp") {
            //     this.contactame.link = $('#txtWhatsapp_phoneCode').val() + '' + this.contactame.numero;
            // }
            // this.user.CONTACTAME = JSON.stringify(this.contactame);

            // await this.gestionarRedesUsuario();

            let put_data;
            if (this.user.TIPO === "premium") {
                put_data = {
                    ID: this.user.ID,
                    FOTO: this.user.FOTO,
                    FONDO: this.user.FONDO,
                    NOMBRE: this.user.NOMBRE,
                    PUESTO: this.user.PUESTO,
                    COLOR: this.user.COLOR,
                    SECCION: "buzz-private",
                    HABILITAR_PERFIL_PUBLICO: this.HABILITAR_PERFIL_PUBLICO,

                };
            } else {
                put_data = {
                    ID: this.user.ID,
                    FOTO: this.user.FOTO,
                    NOMBRE: this.user.NOMBRE,
                    PUESTO: this.user.PUESTO,
                    COLOR: this.user.COLOR,
                    SECCION: "buzz-private",
                    HABILITAR_PERFIL_PUBLICO: this.HABILITAR_PERFIL_PUBLICO,

                };
            }
            const response = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            return response;
        },
        setCookieLang(lang) {
            var date = new Date();
            date.setTime(date.getTime() + 90 * 24 * 60 * 60 * 1000);
            console.log("Setting lang cookie to: " + lang); // Debug statement
            document.cookie = "Lang=" + lang + "; expires=" + date.toUTCString() + ";path=/";
        },
        getCookiesLang(){
            var lang = "";
            document.cookie.split('; ').forEach(
                function(cookie) {
                    if (cookie == "Lang=es" || cookie == "Lang=en" || cookie == "Lang=de") {
                        lang = cookie;
                    }
                }
            );
        
            if (lang == "" ) {
                lang = "Lang=es";
                this.setCookieLang("es");
            }
        
            return lang;
        },
        getNewTransLink() {
        var lang = this.getCookiesLang();
        if (lang == "Lang=es") {
            this.language = "es";
            console.log(global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json");
            return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json";
            //return "./text_spanish.json";
        } else if (lang == "Lang=en") {
            this.language = "en";
            return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_english.json";
        } else if (lang == "Lang=de") {
            this.language = "de";
            return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_german.json";
        }
        },
        ChangeTrans() {
            console.log(this.language);
            this.setCookieLang(this.language);
            this.Trans();
        },
        Trans() {
            var file = this.getNewTransLink();
            axios.get(file)
            .then(response => {
                console.log(response.data);
                if (response.status == 200) {
                    this.text = response.data;
                    this.text = this.text[1]
                }
            })
            .catch(error => {
                console.log(error);
            })
         }
         
    },
    
});
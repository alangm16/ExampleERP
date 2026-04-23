axios.defaults.headers.common['token'] = global_token; // for all requests


const appVue = new Vue({
    el: '#vue-content',
    data: {
        permalink: '',
        user: {},
        file_active: '',
        redes_sociales: [],
        redes_usuario: [
            { status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1, ICONO: '' },
        ],
        redes_usuario_borradas: [],
        contactame: {
            tipo: 'whatsapp',
            texto: 'Contáctame',
            link: '',
            saludo_contacto: '',
        },
        subir_archivos: [],
        images_mosaicos: {},
        files_images_mosaicos: {},
        codigo_bandera: '',
        codigos: '',
        url_redireccion: '',
        mosaico_inicial: {
            TIPO: 'redes',
            REDES_SOCIALES: [],
            ORDEN: 0,
            OCULTO: '0',
            FECHA_INICIO: null,
            FECHA_FIN: null,
        },
        cambioFotoPerfilFirst: 1
    },
    watch: {
        user: {
            handler() {},
            deep: true
        },
        redes_usuario: {
            handler(value) {
                value.forEach(red => {
                    if (red.ID_RED_SOCIAL) {
                        red.ICONO = this.redes_sociales.find(red_social => red_social.ID === red.ID_RED_SOCIAL).ICONO;
                    }
                });
            },
            deep: true
        },
        'contactame.tipo': {
            handler() {
                //this.contactame.link = '';
                this.contactame.saludo_contacto = '';
            },
        },
    },
    async mounted() {
        var items = [];
        $.getJSON("../tarjeta/assets/js/countries-data.json", function(data) {
            $.each(data, function(key, val) {
                items.push(val);
            });
        });
        this.codigos = items;
        this.permalink = permalink;
        await this.getUser();
        await this.getRedes();
        await this.getRedesUsuario();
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
        //  $(".cc-picker").show();
        $("#txtWhatsapp").CcPicker();
        $("#txtWhatsapp").on("countrySelect", function(e, i){
            appVue.codigo_bandera = i.phoneCode;
        });

        this.validar_codigo_banderas(true);
         
    },
    methods: {

        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            const { ID, PERMALINK_PROFILE, FOTO, FONDO, CONTACTAME, TIPO, URL_REDIRECCION, PRIMER_UPDATE_FOTO } = resUser.data.data
            this.user = { ID, PERMALINK_PROFILE, FOTO, FONDO, CONTACTAME, TIPO, URL_REDIRECCION, PRIMER_UPDATE_FOTO };
            if (this.user.FOTO) {
                $(".img-panel-sesion").attr("src", `${global_public_repo}/${this.user.FOTO}`);
            }
            if (this.user.PERMALINK_PROFILE) $(".buzz-profile").attr("href", `../${this.user.PERMALINK_PROFILE}`)

            if (this.user.CONTACTAME) {
                this.contactame = JSON.parse(this.user.CONTACTAME);
                if (this.contactame.tipo === 'whatsapp') {
                    if (this.contactame.link) this.contactame.numero = (this.contactame.link).slice(-10);
                    if (this.contactame.numero) this.codigo_bandera = this.contactame.link.replace(this.contactame.numero, '');
                }
            }
            if (this.user.TIPO !== "premium") {
                this.contactame.tipo = 'whatsapp';
                if(this.contactame.link) this.contactame.numero = (this.contactame.link).slice(-10);
                if(this.contactame.numero) this.codigo_bandera = this.contactame.link.replace(this.contactame.numero,'');
                this.contactame.saludo_contacto = "Hola, te contacto a través de tu BUZZ card.";
            }
            this.url_redireccion = this.user.URL_REDIRECCION;

        },

        async getRedes() {
            const resRedes = await axios.get(`${global_apiserver}/public/buzzmexico/redessociales/?usuario=${this.user.ID}`);
            if (resRedes.data.response === 'success') {
                this.redes_sociales = resRedes.data.data;
            }
        },
        async getRedesUsuario() {
            const resRedesUsuario = await axios.get(`${global_apiserver}/public/buzzmexico/redessociales/from/usuario/?usuario=${this.user.ID}`);
            if (resRedesUsuario.data.response === 'success') {
                const data = resRedesUsuario.data.data;
                this.redes_usuario = data.map(red_usuario => {
                    red_usuario.status = 'database';
                    return red_usuario;
                });
            } else {
                this.redes_usuario = [{ status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1, ICONO: '' }];
            }
        },
        agregarRedUsuario() {
            if (this.redes_usuario.length >= 4) return;

            this.redes_usuario.push({ status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1, ICONO: '' });
        },
        eliminarRedUsuario(red, idx) {
            if (red.status === 'database') {
                this.redes_usuario_borradas.push(red)
            }
            this.redes_usuario.splice(idx, 1);
        },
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
            let newContactame = {};
            Object.assign(newContactame, this.contactame);
            if(this.contactame.tipo === "whatsapp") {
                newContactame.link= this.codigo_bandera + this.contactame.numero;
            }
            this.user.CONTACTAME = JSON.stringify(newContactame);
            this.user.URL_REDIRECCION = this.url_redireccion;

            // gestionando las redes del usuario
            await this.gestionarRedesUsuario();

            //modificando usuario
            await this.uploadUser();
        },

        async uploadUser() {
            let put_data;
            if(this.user.PRIMER_UPDATE_FOTO == "1" && this.cambioFotoPerfilFirst == 0){
                if (this.user.TIPO === "premium") {
                    put_data = {
                        ID: this.user.ID,
                        FOTO: this.user.FOTO,
                        FOTO_PROFILE: this.user.FOTO_PROFILE ? this.user.FOTO_PROFILE : this.user.FOTO,
                        FONDO: this.user.FONDO,
                        CONTACTAME: this.user.CONTACTAME,
                        SECCION: "buzz-card",
                        URL_REDIRECCION: this.user.URL_REDIRECCION,
                        PRIMER_UPDATE_FOTO: this.cambioFotoPerfilFirst
                    };
                } else {
                    put_data = {
                        ID: this.user.ID,
                        FOTO: this.user.FOTO,
                        FOTO_PROFILE: this.user.FOTO_PROFILE || this.user.FOTO,
                        CONTACTAME: this.user.CONTACTAME,
                        SECCION: "buzz-card",
                        URL_REDIRECCION: this.user.URL_REDIRECCION,
                        PRIMER_UPDATE_FOTO: this.cambioFotoPerfilFirst
                    };
                }
            } else if(this.user.PRIMER_UPDATE_FOTO == "0"){
                put_data = {
                    ID: this.user.ID,
                    FOTO: this.user.FOTO,
                    FOTO_PROFILE: this.user.FOTO_PROFILE ? this.user.FOTO_PROFILE : this.user.FOTO,
                    FONDO: this.user.FONDO,
                    CONTACTAME: this.user.CONTACTAME,
                    SECCION: "buzz-card",
                    URL_REDIRECCION: this.user.URL_REDIRECCION,
                    PRIMER_UPDATE_FOTO: "ya cambiado"
                };
            } else{
                if (this.user.TIPO === "premium") {
                    put_data = {
                        ID: this.user.ID,
                        FOTO: this.user.FOTO,
                        FOTO_PROFILE: this.user.FOTO_PROFILE ? this.user.FOTO_PROFILE : this.user.FOTO,
                        FONDO: this.user.FONDO,
                        CONTACTAME: this.user.CONTACTAME,
                        SECCION: "buzz-card",
                        URL_REDIRECCION: this.user.URL_REDIRECCION,
                        PRIMER_UPDATE_FOTO: 1
                    };
                } else {
                    put_data = {
                        ID: this.user.ID,
                        FOTO: this.user.FOTO,
                        FOTO_PROFILE: this.user.FOTO_PROFILE || this.user.FOTO,
                        CONTACTAME: this.user.CONTACTAME,
                        SECCION: "buzz-card",
                        URL_REDIRECCION: this.user.URL_REDIRECCION,
                        PRIMER_UPDATE_FOTO: 1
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
        },

        //Admin redes sociales
        async gestionarRedesUsuario() {
            if (this.redes_usuario_borradas.length > 0) {
                await this.eliminarRedesDB();
            }
            const response = await axios.get(`${global_apiserver}/public/buzzmexico/mosaicos/?id=${this.user.ID}`)
            const mosaicos = response.data.data;
            
            // { status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1, ICONO: '' }
            // { TIPO: '', LINK: '', idx: 0, ICONO: '' },
            if (mosaicos && mosaicos.length === 1 && mosaicos[0].TIPO === '') {
                
                if (this.redes_usuario[0]) {
                    this.mosaico_inicial.REDES_SOCIALES[0] = {
                        TIPO: this.redes_usuario[0].ICONO.split('.')[0],
                        LINK: this.redes_usuario[0].LINK,
                        idx: 0,
                        ICONO: this.redes_usuario[0].ICONO,
                    }
                    
                }
                if (this.redes_usuario[1]) {
                    this.mosaico_inicial.REDES_SOCIALES[1] = {
                        TIPO: this.redes_usuario[1].ICONO.split('.')[0],
                        LINK: this.redes_usuario[1].LINK,
                        idx: 1,
                        ICONO: this.redes_usuario[1].ICONO,
                    }
                    
                }
                if (this.redes_usuario[2]) {
                    this.mosaico_inicial.REDES_SOCIALES[2] = {
                        TIPO: this.redes_usuario[2].ICONO.split('.')[0],
                        LINK: this.redes_usuario[2].LINK,
                        idx: 2,
                        ICONO: this.redes_usuario[2].ICONO,
                    }
                   
                }
                if (this.mosaico_inicial.REDES_SOCIALES) {
                   
                    await axios.post(`${global_apiserver}/public/buzzmexico/mosaicos/?usuario_id=${this.user.ID}`,this.mosaico_inicial);
                }
            }
           
            for (let i = 0; i < 4; i++) {
                if (this.redes_usuario[i]) {
                    let red = this.redes_usuario[i];
                    red.ORDEN = i + 1;
                    if(red.ID) {
                        await this.modificarRedDB(red);
                    } else {
                        await this.insertarRedDB(red, this.user.ID);
                    }
                }
            }
        },
        async eliminarRedesDB() {
            this.redes_usuario_borradas.forEach(async(red) => {
                await axios.delete(`${global_apiserver}/public/buzzmexico/redes_usuario/?red_id=${red.ID}`);
            });
        },
        async modificarRedDB(red) {
            const put_data = {
                ID_RED_SOCIAL: red.ID_RED_SOCIAL,
                LINK: red.LINK,
                ORDEN: red.ORDEN
            };
            await axios.put(`${global_apiserver}/public/buzzmexico/redes_usuario/?red_id=${red.ID}`,
                put_data);

        },
        async insertarRedDB(red, usuario_id) {
            const post_data = {
                ID_RED_SOCIAL: red.ID_RED_SOCIAL,
                LINK: red.LINK,
                ORDEN: red.ORDEN
            };
            await axios.post(`${global_apiserver}/public/buzzmexico/redes_usuario/?usuario_id=${usuario_id}`,
                post_data);
        },
        // end redes

        // TODO: validar si es image de mosaico
        async subirArchivos() {
            const filesUpload = {};
            for (archivo of this.subir_archivos) {
                const formData = new FormData();
                // const elementFile = document.getElementById(archivo);
                // if (elementFile.files.length === 0) continue;
                const elementFile = this.files_images_mosaicos[archivo];
                //Compresión imagen
                var imagenUp = await new Promise((resolve, reject) => {
                    new Compressor(elementFile, {
                        success: resolve,
                        error: reject
                    });
                });
                //Convertir de tipo Blob a File
                let fotoExt = new File([imagenUp], imagenUp.name, { type: imagenUp.type });
                if (!elementFile) continue;

                // formData.append('myFile', elementFile.files[0]);
                formData.append('myFile', fotoExt);
                const resUploadFile = await axios.post(`${global_apiserver}/public/repository/upload/`,
                    formData, { headers: { 'Content-Type': 'multipart/form-data' } });
                if (resUploadFile.data.response === 'ok') {
                    filesUpload[archivo] = resUploadFile.data.filename;
                }
            }
            return filesUpload;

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
        validar_prefijo_url: function(value, index, opcion = "", index_red = -1) {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                url = "http://" + value;
                if (opcion === "redes_usuario") this.redes_usuario[index].LINK = url;
                if (opcion === "link_contacto") this.contactame.link = url;
                if (opcion === "url_redirecc") this.url_redireccion = url;
            }
        },
        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },
        validar_codigo_banderas: function(primeraCarga = false) {
            $(".cc-picker").show();
            let resultado;

            if(primeraCarga) {
                //prueba desde 1 hasta 4 dígitos para un código de país válido
                for(i = 1; i <= 4; i++ ){
                    if(this.contactame.link) {
                        let codigo = (this.contactame.link).slice(0,i);

                        resultado = this.codigos.find( pais => pais.phoneCode === codigo);
                        //guarda el último código cuyo resultado fue encontrado
                        if(resultado) {
                            this.codigo_bandera = codigo;
                            //break;
                        };
                    }
                        
                }
                this.contactame.numero = (this.contactame.link).replace(this.codigo_bandera,'')
            }
            else {
                if(this.contactame.numero.length > 10) {
                    let newNumero = (this.contactame.numero).slice(-10);
                    this.codigo_bandera = this.contactame.numero.replace(newNumero,'');
                    this.contactame.numero = newNumero;
                }
            }

            resultado = this.codigos.find( pais => pais.phoneCode === this.codigo_bandera);
            if(resultado) $("#txtWhatsapp").CcPicker("setCountryByCode",resultado.code);
            else $("#txtWhatsapp").CcPicker("setCountryByCode","mx");
        },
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
            if (this.contactame.tipo === "whatsapp") {
                this.contactame.link = $('#txtWhatsapp_phoneCode').val() + '' + this.contactame.numero;
            }
            this.user.CONTACTAME = JSON.stringify(this.contactame);

            await this.gestionarRedesUsuario();

            let put_data;
            if (this.user.TIPO === "premium") {
                put_data = {
                    ID: this.user.ID,
                    FOTO: this.user.FOTO,
                    FONDO: this.user.FONDO,
                    CONTACTAME: this.user.CONTACTAME,
                    URL_REDIRECCION: this.user.URL_REDIRECCION,
                    SECCION: "buzz-card"
                };
            } else {
                put_data = {
                    ID: this.user.ID,
                    FOTO: this.user.FOTO,
                    CONTACTAME: this.user.CONTACTAME,
                    URL_REDIRECCION: this.user.URL_REDIRECCION,
                    SECCION: "buzz-card"
                };
            }
            const response = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            return response;
        },
    },

});
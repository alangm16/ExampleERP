axios.defaults.headers.common['token'] = global_token; // for all requests
import TypeVideo from './components/TypeVideo.js';
import TypeTitulo from './components/TypeTitulo.js';
import TypeEmbeded from './components/TypeEmbeded.js';
import TypeTexto from './components/TypeTexto.js';
import TypeLink from './components/TypeLink.js';
import TypeImagen from './components/TypeImagen.js';
import TypeCarrusel from './components/TypeCarrusel.js';
import TypeRedes from './components/TypeRedes.js';
import TypePDF from './components/TypePDF.js';
import TypeWhats from './components/TypeWhats.js';
import TypeEmail from './components/TypeEmail.js';

const appVue = new Vue({
    el: '#vue-content',
    data: {
        language: "es",
        text: {},
        permalink: '',
        user: {},
        file_active: '',
        redes_sociales: [],
        mosaicos: [],
        mosaicos_borrados: [],
        tipos_mosaicos: [
            { value: '', text: 'Tipo', inputs: [] },
            { value: 'video', text: 'Video', inputs: ['link'] },
            { value: 'titulo', text: 'Titulo', inputs: ['titulo'] },
            { value: 'embeded', text: 'Embeded', inputs: ['texto'] },
            { value: 'texto', text: 'Texto', inputs: ['texto', 'titulo'] },
            { value: 'link', text: 'Link', inputs: ['link', 'titulo', 'subtitulo', 'imagen'] },
            //usar el campo 'link' de nuevo causa que sea mostrado en el tipo de mosaico 'link'
            { value: 'imagen', text: 'Imagen', inputs: ['imagen', 'imgLink'] },
            { value: 'carrusel', text: 'Carrusel de imágenes', inputs: ['carrusel'] },
            { value: 'redes', text: 'Redes sociales', inputs: ['redes'] },
            { value: 'pdf', text: 'Archivo PDF', inputs: ['link', 'titulo', 'subtitulo', 'imagen']},
            { value: 'whats', text: 'Whatsapp', inputs: ['link', 'titulo', 'subtitulo', 'mensaje', 'imagen',]},
            { value: 'email', text: 'Email', inputs: ['nombre', 'email']},
        ],
        dragMosaico: false,
        subir_archivos: [],
        images_mosaicos: {},
        files_images_mosaicos: {},
        pdfs_mosaicos: {},
        files_pdfs_mosaicos: {},
        keyIdxMosaicos: 0,
    },
    watch: {
        user: {
            handler() { },
            deep: true
        },
        mosaicos: {
            handler(value) {
                value.forEach(mosaico => {
                    if (mosaico.TIPO !== 'redes') return;
                    mosaico.REDES_SOCIALES.forEach(red => {
                        if (red.TIPO) {
                            red.ICONO = this.redes_sociales.find(red_social => red_social.NOMBRE === red.TIPO).ICONO || '';
                        }
                    });
                })
            },
            deep: true
        },
    },
    async mounted() {
        this.Trans();
        this.permalink = permalink;
        await this.getUser();
        await this.getRedes();
        await this.getAllMosaicos();
        $('.dropify').dropify({
            messages: {
                'default': 'Arrastra y suelta tu archivo o haz click aquí',
                'replace': 'Arrastra y suelta tu archivo o haz click aquí para reemplazar',
                'remove':  'Quitar',
                'error':   'Ooops, algo salio mal.'
            },
            tpl: {
                wrap:            '<div class="dropify-wrapper"></div>',
                loader:          '<div class="dropify-loader"></div>',
                message:         '<div class="dropify-message"><span class="file-icon" /> <p>{{ default }}</p></div>',
                preview:         '<div class="dropify-preview"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-infos-message">{{ replace }}</p></div></div></div>',
                filename:        '',
                clearButton:     '',
                errorLine:       '<p class="dropify-error">{{ error }}</p>',
                errorsContainer: '<div class="dropify-errors-container"><ul></ul></div>'
            },
            error: {
                'fileSize': 'La imagen es muy grande, ({{ value }}B máximo. Utilice Paint o un compresor online de imágenes para disminuir su tamaño).',/*
                'minWidth': 'The image width is too small ({{ value }}}px min).',
                'maxWidth': 'The image width is too big ({{ value }}}px max).',
                'minHeight': 'The image height is too small ({{ value }}}px min).',
                'maxHeight': 'The image height is too big ({{ value }}px max).',
                'imageFormat': 'The image format is not allowed ({{ value }} only).'*/
            }
        });
    },


    components: {
        'vuedraggable': () => import('./assets-panel/libs/vue.draggable/vuedraggable.umd.min.js'),
        'type-video': TypeVideo,
        'type-titulo': TypeTitulo,
        'type-embeded': TypeEmbeded,
        'type-texto': TypeTexto,
        'type-link': TypeLink,
        'type-imagen': TypeImagen,
        'type-carrusel': TypeCarrusel,
        'type-redes': TypeRedes,
        'type-pdf': TypePDF,
        'type-whats': TypeWhats,
        'type-email': TypeEmail,
    },
    methods: {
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
                    this.text = this.text[5]
                }
            })
            .catch(error => {
                console.log(error);
            })
         },
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            let { ID, PERMALINK_PROFILE, FOTO, FOTO_PROFILE, FONDO_PROFILE, VIEWS, TIPO, PASSWORD_PERFIL, BOTON_CONTACTAME, FOTO_PUBLICO_ACTIVA, PORTADA_PUBLICO_ACTIVA} = resUser.data.data;
            FOTO_PUBLICO_ACTIVA  = FOTO_PUBLICO_ACTIVA == 1; 
            PORTADA_PUBLICO_ACTIVA  = PORTADA_PUBLICO_ACTIVA == 1; 
            this.user = { ID, PERMALINK_PROFILE, FOTO, FOTO_PROFILE, FONDO_PROFILE, VIEWS, TIPO, PASSWORD_PERFIL, BOTON_CONTACTAME, FOTO_PUBLICO_ACTIVA, PORTADA_PUBLICO_ACTIVA};
            if(this.user.FOTO) {
                $(".img-panel-sesion").attr("src",`${global_public_repo}/${this.user.FOTO}`);
            }
            if(this.user.PERMALINK_PROFILE) $(".buzz-public").attr("href", `../${this.user.PERMALINK_PROFILE}`)
        },

        async getRedes() {
            const resRedes = await axios.get(`${global_apiserver}/public/buzzmexico/redessociales/`);
            if (resRedes.data.response === 'success') {
                this.redes_sociales = resRedes.data.data;
            }
        },

        async guardarDatos() {

            // filtra imagenes que no deben subirse
            this.filtrarSubirArchivos();

            // subiendo archivos y actualizando los atributos del usuario y mosaicos
            if (this.subir_archivos.length > 0) {
                const filesUpload = await this.subirArchivos();
                console.log(filesUpload);
                // return;
                if (filesUpload.filePhotoProfile) {
                    this.user.FOTO_PROFILE = filesUpload.filePhotoProfile;
                }
                if (filesUpload.fileBackgroundProfile) {
                    this.user.FONDO_PROFILE = filesUpload.fileBackgroundProfile;
                }
                this.mosaicos.forEach(mosaico => {
                    if (mosaico.TIPO === 'imagen' || mosaico.TIPO === 'link' || mosaico.TIPO === 'pdf' || mosaico.TIPO === 'whats') {
                        if(mosaico.TIPO === 'pdf' && filesUpload[`mosaicoPdf${mosaico.ORDEN}`]) {
                            mosaico.LINK = filesUpload[`mosaicoPdf${mosaico.ORDEN}`];
                        }
                        if(filesUpload[`mosaicoImg${mosaico.ORDEN}`]) {
                            mosaico.IMAGEN = filesUpload[`mosaicoImg${mosaico.ORDEN}`];
                        }
                       
                    } else if (mosaico.TIPO === 'carrusel') {
                        mosaico.CARRUSEL.imagenes.forEach((imagen, idxImg) => {
                            if(filesUpload[`mosaicoImg${mosaico.ORDEN}_${this.carruselImgKey(mosaico, idxImg)}`]) {
                                imagen.IMG = filesUpload[`mosaicoImg${mosaico.ORDEN}_${this.carruselImgKey(mosaico, idxImg)}`];
                            }
                        });
                    }
                });
            }

            //gestionando los mosaicos
            await this.gestionarMosaicosUsuario();

            //modificando usuario
            await this.uploadUser();
        },

        async uploadUser() {
            if(document.getElementById('flexSwitchBtnContactame').checked){
                var valorBtnContactame = 1;
            } else {
                var valorBtnContactame = 0;
            }
            let put_data = {
                ID: this.user.ID,
                PERMALINK_PROFILE: this.user.PERMALINK_PROFILE,
                FOTO_PROFILE: this.user.FOTO_PROFILE,
                FONDO_PROFILE: this.user.FONDO_PROFILE,
                PASSWORD_PERFIL: this.user.PASSWORD_PERFIL,
                BOTON_CONTACTAME: valorBtnContactame,
                SECCION: "buzz-profile"
            };

            const respEditar = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            if (respEditar.data.response === 'success') {
                await this.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Tus datos se han actualizado correctamente' })
            }else if(respEditar.data.response === 'warning') {
                await this.showAlert({ icon: 'warning', title: '¡Algo está mal!', text: respEditar.data.message });
            }
            else {
                await this.showAlert({ icon: 'error', title: '¡Algo está mal!', text: 'Ha ocurrido un error, intenta nuevamente más tarde' })
            }
            console.log(put_data);
            window.location = '';
        },

        // admin mosaicos
        async gestionarMosaicosUsuario() {
            // eliminacion de mosaicos
            await this.eliminarMosaicosDB();
            let orden = 0;
            for(let mosaico of this.mosaicos) {
                orden++;
                if(mosaico.ID) {
                    await this.updateMosaicoDB(mosaico, orden);
                } else {
                    await this.insertarMosaicoDB(mosaico,orden, this.user.ID);
                }
            }

        },

        async eliminarMosaicosDB() {
            for (let mosaico of this.mosaicos_borrados) {
                await axios.delete(`${global_apiserver}/public/buzzmexico/mosaico/?mosaico_id=${mosaico.ID}`);
            }
        },

        async insertarMosaicoDB(mosaico, orden, usuario_id) {

            const post_data = this.filterDataMosaico(mosaico);
            post_data.ORDEN = orden;

            await axios.post(`${global_apiserver}/public/buzzmexico/mosaicos/?usuario_id=${usuario_id}`,
            post_data);


        },

        async updateMosaicoDB(mosaico, orden) {
            const put_data = this.filterDataMosaico(mosaico);
            put_data.ORDEN = orden;

            await axios.put(`${global_apiserver}/public/buzzmexico/mosaico/?mosaico_id=${mosaico.ID}`,put_data);
        },

        filterDataMosaico(mosaico) {
            const inputsData = this.tipos_mosaicos.find(tipoMosaico => tipoMosaico.value === mosaico.TIPO).inputs;
            const textoCase = (inputsData.indexOf('texto') >= 0 || inputsData.indexOf('subtitulo') >= 0|| inputsData.indexOf('mensaje') >= 0);
            const linkCase = (inputsData.indexOf('link') >= 0 || inputsData.indexOf('imgLink') >= 0);

            const redes_map =  mosaico.REDES_SOCIALES.map(red => {
                return {
                    TIPO: red.TIPO,
                    LINK: red.LINK
                }
            })
            const carrusel_map = mosaico.CARRUSEL.imagenes.map(imagen => {
                return {
                    key: imagen.key,
                    IMG: imagen.IMG
                }
            })

            const mostrar = mosaico.TIPO === 'titulo' ? mosaico.MOSTRAR : '1';
            
            return {
                TIPO: mosaico.TIPO,
                LINK: linkCase ? mosaico.LINK : null,
                TITULO: inputsData.indexOf('titulo') >= 0 ? mosaico.TITULO : null,
                TEXTO: textoCase ? mosaico.TEXTO : null,
                MENSAJE: inputsData.indexOf('mensaje') >= 0 ? mosaico.MENSAJE: null,
                REDES_SOCIALES: inputsData.indexOf('redes') >= 0 ? redes_map : null,
                IMAGEN: inputsData.indexOf('imagen') >= 0 ? mosaico.IMAGEN : null,
                CARRUSEL: inputsData.indexOf('carrusel') >= 0 ? carrusel_map : null,
                OCULTO: mosaico.OCULTO,
                FECHA_INICIO: mosaico.FECHA_INICIO,
                FECHA_FIN: mosaico.FECHA_FIN,
                TELEFONO: mosaico.TIPO === 'whats' ? mosaico.TELEFONO : null,
                MOSTRAR: mostrar
            };
        },

        filtrarSubirArchivos() {
            this.mosaicos.forEach(mosaico => {
                //si el tipo no es pdf, descarta los archivos pdf que se pudieran haber colocado en ese input
                if(mosaico.TIPO !== 'pdf') {
                    const indexFile = this.subir_archivos.findIndex(file => file === `mosaicoPdf${mosaico.ORDEN}`);
                    if (indexFile >= 0) {
                        this.subir_archivos.splice(indexFile, 1);
                    }
                }
                //si el tipo no es link/pdf o imagen, descarta las imágenes que se pudieran haber colocado en ese input
                if (mosaico.TIPO !== 'imagen' && mosaico.TIPO !== 'link' && mosaico.TIPO !== 'pdf' && mosaico.TIPO !== 'whats') {
                    const indexFile = this.subir_archivos.findIndex(file => file === `mosaicoImg${mosaico.ORDEN}`);
                    if (indexFile >= 0) {
                        this.subir_archivos.splice(indexFile, 1);
                    }
                }
                //revisa también los índices en caso de que el mosaico no sea de tipo carrusel, y existan imágenes ahí
                if(mosaico.TIPO !== 'carrusel') {
                    mosaico.CARRUSEL.imagenes.forEach((_imagen, idxImg) => {
                        const indexFile = this.subir_archivos.findIndex(file => file === `mosaicoImg${mosaico.ORDEN}_${this.carruselImgKey(mosaico, idxImg)}`);
                        if (indexFile >= 0) {
                            this.subir_archivos.splice(indexFile, 1);
                        }
                    });
                }
            });
        },

        async getAllMosaicos() {
            const respMosaicos = await axios.get(`${global_apiserver}/public/buzzmexico/mosaicos/?id=${this.user.ID}`);
            if (respMosaicos.data.response === 'success') {
                this.mosaicos = respMosaicos.data.data.map((mosaico, idxMosaico) => {
                    mosaico.status = 'database';
                    mosaico.ORDEN = idxMosaico + 1;
                    
                    if(mosaico.TIPO !== 'carrusel') {
                        mosaico.CARRUSEL = { keyImg: 0, imagenes: [ {key: 0, IMG: ''} ]};
                    } else {
                        //console.log(mosaico.CARRUSEL_IMAGENES);
                        let carruselImagenes = JSON.parse(mosaico.CARRUSEL_IMAGENES);
                        mosaico.CARRUSEL = {
                            keyImg: 0,
                            imagenes: carruselImagenes.map((imagen, idx) => {
                                return {
                                    key: idx,
                                    IMG: imagen.IMG,
                                }
                            })
                        };
                        mosaico.CARRUSEL.keyImg = carruselImagenes.length;
                    }

                    if (mosaico.TIPO !== 'redes') {
                        mosaico.REDES_SOCIALES = [
                            { TIPO: '', LINK: '', idx: 0, ICONO: '' },
                            { TIPO: '', LINK: '', idx: 1, ICONO: '' },
                            { TIPO: '', LINK: '', idx: 2, ICONO: '' }];
                    } else {
                        mosaico.REDES_SOCIALES = JSON.parse(mosaico.REDES_SOCIALES);
                        mosaico.REDES_SOCIALES = mosaico.REDES_SOCIALES.map((red, idx) => {
                            return {
                                TIPO: red.TIPO || '',
                                LINK: red.LINK || '',
                                idx,
                            };
                        });
                    }
                    return mosaico;

                });
            } 
        },
        

      

    
        // end admin mosaicos

        carruselImgKey(mosaico, idxImg) {
            return mosaico.CARRUSEL.imagenes[idxImg].key;
        },

        // TODO: validar si es image de mosaico
        async subirArchivos() {
            const filesUpload = {};
            for (let archivo of this.subir_archivos) {
                const formData = new FormData();
                // const elementFile = document.getElementById(archivo);
                // if (elementFile.files.length === 0) continue;


                let elementFile = this.files_images_mosaicos[archivo];

                /*var filesize = ((elementFile.size/1024)/1024).toFixed(4); // MB
                if(filesize > 5){
                    Swal.fire({
                        icon: 'warning',
                        title: 'Una imagen es muy grande',
                        html: 'Se aceptan máximo 5 MB por imagen.<br>Utilice Paint o un compresor online de imágenes para disminuir su tamaño.',
                        })
                    return;
                }*/
                console.log(elementFile.size);
                if(elementFile){                                      
                    
                    if (elementFile.size > 500000) { //Imagenes mayores a 500 kb se comprimen conservando formato png
                        var imgComprimida = await this.comprimirImg(elementFile);                        

                        //Convertir de tipo Blob a File png
                        let imagenUpFile = new File([imgComprimida], imgComprimida.name = "file.png", { type: "image/png" });                        
                        elementFile = imagenUpFile;                        
                        console.log(elementFile);
                    } else {
                        //Compresión imagen
                        var imagenUp = await new Promise((resolve, reject) => {
                            new Compressor(elementFile, {
                                quality: 0.3,
                                convertSize: 500000, //500 KB. PNG más grandes a 500 KB se comprimirán
                                success: resolve,
                                error: reject
                            });
                        });

                        //Convertir de tipo Blob a File
                        let imagenUpFile = new File([imagenUp], imagenUp.name, { type: imagenUp.type });                        
                        elementFile = imagenUpFile;                        
                        console.log(elementFile);
                    }                                                                                                                       
                    
                }                            

                if(!elementFile) continue;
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
        
        crear_permalink_profile() {
            this.user.PERMALINK_PROFILE = this.user.PERMALINK_PROFILE.trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi,'');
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
            console.log("id",id);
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
    

        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },
        verificarCambio: async function() {
            this.filtrarSubirArchivos();
            if (this.subir_archivos.length > 0) {
                const filesUpload = await this.subirArchivos();
                console.log("subir",filesUpload);
                if (filesUpload.filePhotoProfile) {
                    this.user.FOTO_PROFILE = filesUpload.filePhotoProfile;
                }
                if (filesUpload.fileBackgroundProfile) {
                    this.user.FONDO_PROFILE = filesUpload.fileBackgroundProfile;
                }
                this.mosaicos.forEach(mosaico => {
                    if (mosaico.TIPO === 'imagen' || mosaico.TIPO === 'link' || mosaico.TIPO === 'pdf'|| mosaico.TIPO === 'whats') {
                        if(mosaico.TIPO === 'pdf' && filesUpload[`mosaicoPdf${mosaico.ORDEN}`]) {
                            mosaico.LINK = filesUpload[`mosaicoPdf${mosaico.ORDEN}`];
                        }
                        if(filesUpload[`mosaicoImg${mosaico.ORDEN}`]) {
                            mosaico.IMAGEN = filesUpload[`mosaicoImg${mosaico.ORDEN}`];
                        }
                    } else if (mosaico.TIPO === 'carrusel') {
                        mosaico.CARRUSEL.imagenes.forEach((imagen, idxImg) => {
                            if(filesUpload[`mosaicoImg${mosaico.ORDEN}_${this.carruselImgKey(mosaico, idxImg)}`]) {
                                imagen.IMG = filesUpload[`mosaicoImg${mosaico.ORDEN}_${this.carruselImgKey(mosaico, idxImg)}`];
                            }
                        });
                    }
                });
            }

            await this.eliminarMosaicosDB();
            let orden = 0;
            for(let mosaico of this.mosaicos) {
                orden++;
                if(mosaico.ID) {
                    await this.updateMosaicoDB(mosaico, orden);
                } else {
                    await this.insertarMosaicoDB(mosaico,orden, this.user.ID);
                }
            }

            const put_data = {
                ID: this.user.ID,
                PERMALINK_PROFILE: this.user.PERMALINK_PROFILE,
                FOTO_PROFILE: this.user.FOTO_PROFILE,
                FONDO_PROFILE: this.user.FONDO_PROFILE,
                PASSWORD_PERFIL: this.user.PASSWORD_PERFIL,
                SECCION: "buzz-profile"
            };
            const response = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            return response;
        },
    },
});



// JavaScript (empresa.js)

axios.defaults.headers.common['token'] = global_token;

const empresaApp = new Vue({
    el: '#vue-empresa',
    data: {
        length_mosaicos: 0,
        empresa_id: '',
        nombre: '',
        permalink: window.permalink,
        logoFormulario: null,
        logoVista: null,
        hashtag: '',
        fotoPerfilVista: null,
        fotoPortadaVista: null,
        logo: '',
        tamanoLogo: '',
        color: { selected: '' },
        colorSecundario: { secundario: '' },
        tipoFondo: 'degradado',
        colores_degradado: ["#fb6456", "#56a8e6", "#ffe16b", "#62f49c", "#C65353", "#416b8b"],
        colorSolido: '#fb6456',
        colorElementos: '',
        redesSociales: [],
        redes_empresa: [],
        redesSocialesEliminadas: [],
        redSocialSeleccionada: '',
        urlRedSocial: '',
        textoBoton: '',
        urlBoton: '',
        foto_presentacion_activa: false,
        portada_presentacion_activa: false,
        redes_activas: false,
        terminacionPermalink: '',
        id_usuario: '',
        id_tabla_redes:'',
        instancia_id:'',
        mosaicos_eliminados: [],
        mosaicos: [
            { tipo: '' },
        ],
        mosaicos_empresa: [
            { tipo: '' },
        ],
        dragMosaico: false,
        redes_sociales: [],
        foto_portada_publica_activa: true,
        perfil_verificado: true,
        habilitar_perfil_publico: true,
        foto_perfil_publico_activa: true,
        es_usuario_empresarial: false,
        habilitar_seccion_sitio_web: true,
        logo_empresa_perfil: null,
        tamano_logo_empresa: null,
        existingFotoPerfil:null,
    },
    watch: {
        colores_degradado: {
            handler(val) {
                this.actualizar_degradado();
                this.colores_degradado = val;
            },
            deep: true
        },
        id_usuario: {
            handler() {},
            deep: true
        },
        habilitar_seccion_sitio_web : {
            handler(val){
                if(!val){
                    this.habilitar_perfil_publico = false;
                }
            },
            deep : true
        }
    },
    async mounted() {
        if (!this.permalink) {
            console.error("No se ha proporcionado un permalink válido.");
            return;
        }
        await this.getEmpresa();
        this.id_usuario = JSON.parse(localStorage.getItem("ID_USUARIO"));

        await this.obtener_redes_sociales();
        // let permisos;
        // permisos = await this.get_permisos();

        // if (permisos) {
        //     this.es_usuario_empresarial = true;
        // }

        this.mosaicos.forEach(mosaico => {
            if (!mosaico.CARRUSEL) {
                empresaApp.$set(mosaico, 'CARRUSEL', { keyImg: 0, imagenes: [] });
            }
        });
    },
    methods: {
        obtener_redes_sociales: async function() {
            await axios
                .get(
                    global_apiserver + '/public/buzzmexico/redessociales/?usuario=' + this.id_usuario
                )
                .then(response => {
                    this.redes_sociales = response.data.data;
                })
                .catch(error => {})
        },
        async getEmpresa() {
            try {
                let resGetEmpresa = await axios.get(`${global_apiserver}/public/buzzmexico/empresa/?permalink=${this.permalink}`);
                if (resGetEmpresa.data.response === 'success') {
                    this.empresa_id = resGetEmpresa.data.data.ID;
                    this.nombre = resGetEmpresa.data.data.NOMBRE || '';
                    this.logoFormulario = resGetEmpresa.data.data.LOGO_FORMULARIO || '';
                    this.tamanoLogo = resGetEmpresa.data.data.TAMANO_LOGO || '';
                    this.fotoPerfilVista = resGetEmpresa.data.data.FOTO_PRESENTACION || '';
                    this.existingFotoPerfil = this.fotoPerfilVista;
                    this.portadaPresentacion = resGetEmpresa.data.data.PORTADA_PRESENTACION || '';
                    this.existingFotoPortada = this.portadaPresentacion;
                    this.textoBoton = resGetEmpresa.data.data.BUTTON_CUSTOM_TEXT || '';
                    this.urlBoton = resGetEmpresa.data.data.URL_CUSTOM_BUTTON || '';
                    this.foto_presentacion_activa = resGetEmpresa.data.data.FOTO_PRESENTACION_ACTIVA === '1';
                    this.portada_presentacion_activa = resGetEmpresa.data.data.PORTADA_PRESENTACION_ACTIVA === '1';
                    this.redes_activas = resGetEmpresa.data.data.REDES_ACTIVAS === '1';
                    this.instancia_id = resGetEmpresa.data.data.ID_INSTANCIA;
                    this.foto_portada_publica_activa = resGetEmpresa.data.data.PORTADA_PUBLICO_ACTIVA == 1 ? true : false;
                    this.perfil_verificado = resGetEmpresa.data.data.PERFILES_VERIFICADOS == 1 ? true : false;
                    this.habilitar_perfil_publico = resGetEmpresa.data.data.HABILITAR_PERFIL_PUBLICO == 1;
                    this.foto_perfil_publico_activa = resGetEmpresa.data.data.FOTO_PUBLICO_ACTIVA == 1 ? true : false;
                    this.habilitar_seccion_sitio_web=resGetEmpresa.data.data.HABILITAR_SECCION_SITIO_WEB==1;
                    this.logo_empresa_perfil = resGetEmpresa.data.data.LOGO_EMPRESA_PERFIL;
                    this.existingFotoPerfil = this.logo_empresa_perfil;
                    this.tamano_logo_empresa = resGetEmpresa.data.data.TAMANO_LOGO_EMPRESA;
                    // Verifica si es color solido o degradado
                    const colorSolido = this.verificarColoresDegradado(resGetEmpresa.data.data.COLORES_DEGRADADO)
                    this.tipoFondo = colorSolido ? "solido" : "degradado"
                    if(this.tipoFondo === "solido"){
                        this.colorSolido = JSON.parse(resGetEmpresa.data.data.COLORES_DEGRADADO)[0];
                    }
                    if ( this.logo_empresa_perfil) {
                        this.logo_empresa_perfil = `${global_public_repo}/${this.logo_empresa_perfil}`;
                    }else {
                        this.logo_empresa_perfil = '../assets/images/no-image.png';
                    }
                    await this.obtener_mosaicos();
                    await this.getRedesSociales();

                    if (this.logoFormulario) {
                        this.logoVista = `${global_public_repo}/${this.logoFormulario}`;
                    } else {
                        this.logoVista = '../assets/images/no-image.png';
                    }

                    if (this.fotoPerfilVista) {
                        this.fotoPerfilVista = `${global_public_repo}/${this.fotoPerfilVista}`;
                    } else {
                        this.fotoPerfilVista = '../assets/images/no-image.png';
                    }

                    if (this.portadaPresentacion) {
                        this.fotoPortadaVista = `${global_public_repo}/${this.portadaPresentacion}`;
                    } else {
                        this.fotoPortadaVista = '../assets/images/no-image.png';
                    }

                    this.color.selected = resGetEmpresa.data.data.COLOR || '';
                    this.colorSecundario.secundario = resGetEmpresa.data.data.COLOR_SECUNDARIO || '';
                    this.colores_degradado = JSON.parse(resGetEmpresa.data.data.COLORES_DEGRADADO) || this.colores_degradado;

                    this.$forceUpdate();
                } else {
                    console.error("No se encontraron datos para este permalink:", this.permalink);
                }
            } catch (error) {
                console.error('Error al obtener los datos de la empresa:', error);
            }
        },

        async getRedesSociales() {
            try {
                let resRedesSociales = await axios.get(`${global_apiserver}/public/buzzmexico/redessocialeslinks_empresa/?id=${this.empresa_id}`);
        
                if (resRedesSociales.data.response === 'success') {
                    // Asegúrate de que la respuesta contenga datos
                    if (Array.isArray(resRedesSociales.data.data) && resRedesSociales.data.data.length > 0) {
                        const enlacesUnicos = {};
                        
                        // Filtrar redes sociales para que solo queden enlaces únicos
                        this.redesSociales = resRedesSociales.data.data.filter(red => {
                            if (!enlacesUnicos[red.LINK]) {
                                enlacesUnicos[red.LINK] = true; // Marca este enlace como visto
                                return true; // Incluye este registro
                            }
                            return false; // Ignora este registro
                        }).map(red => ({
                            nombre: this.mapRedSocialIdToName(red.ID_RED_SOCIAL),
                            url: red.LINK,
                            ID_RED_SOCIAL: red.ID_RED_SOCIAL,
                            ID_TABLA_RED_SOCIAL: red.ID
                        }));
        
                    } else {
                        console.error("No se encontraron redes sociales para esta empresa. Respuesta del servidor:", resRedesSociales.data);
                        this.redesSociales = []; // Limpia el array si no hay datos
                    }
                } else {
                    console.error("No se encontraron redes sociales para esta empresa. Respuesta del servidor:", resRedesSociales.data);
                }
            } catch (error) {
                console.error('Error al obtener las redes sociales:', error);
            }
        },        

        mapRedSocialIdToName(idRedSocial) {
            const redSocialMap = {
                '1': 'Facebook',
                '2': 'LinkedIn',
                '3': 'Instagram',
                '4': 'Twitter',
                '5': 'Youtube',
                '6': 'WhatsApp',
                '7': 'Telegram',
                '9': 'Airbnb',
                '10': 'Apple Music',
                '11': 'Behance',
                '12': 'Blogger',
                '13': 'CodePen',
                '14': 'DeviantArt',
                '15': 'Discord',
                '16': 'Dropbox',
                '17': 'Evernote',
                '18': 'Flickr',
                '19': 'Foursquare',
                '20': 'Git',
                '21': 'Github',
                '22': 'GoFundMe',
                '23': 'GoodReads',
                '24': 'Google Drive',
                '25': 'Google',
                '26': 'Kickstarter',
                '27': 'Location',
                '28': 'Messenger',
                '29': 'Onlyfans',
                '30': 'Patreon',
                '31': 'Paypal',
                '32': 'PDF',
                '33': 'Pinterest',
                '34': 'Reddit',
                '35': 'RSS',
                '36': 'Skype',
                '37': 'Slack',
                '38': 'Snapchat',
                '39': 'SoundCloud',
                '40': 'Spotify',
                '41': 'Stack Overflow',
                '42': 'Steam',
                '43': 'TikTok',
                '44': 'Tinder',
                '45': 'Trello',
                '46': 'Tripadvisor',
                '47': 'Tumblr',
                '48': 'Twitch',
                '49': 'Uber',
                '50': 'Vimeo',
                '51': 'Wattpad',
            };
            return redSocialMap[idRedSocial] || 'Facebook';  // Valor predeterminado si no se encuentra
        },

        getIdForRedSocial(nombreRedSocial) {
            const redSocialMap = {
                'facebook': 1,
                'linkedin': 2,
                'instagram': 3,
                'twitter': 4,
                'youtube': 5,
                'whatsapp': 6,
                'telegram': 7,
                'airbnb': 9,
                'apple music': 10,
                'behance': 11,
                'blogger': 12,
                'codepen': 13,
                'deviantart': 14,
                'discord': 15,
                'dropbox': 16,
                'evernote': 17,
                'flickr': 18,
                'foursquare': 19,
                'git': 20,
                'github': 21,
                'gofundme': 22,
                'goodreads': 23,
                'google drive': 24,
                'google': 25,
                'kickstarter': 26,
                'location': 27,
                'messenger': 28,
                'onlyfans': 29,
                'patreon': 30,
                'paypal': 31,
                'pdf': 32,
                'pinterest': 33,
                'reddit': 34,
                'rss': 35,
                'skype': 36,
                'slack': 37,
                'snapchat': 38,
                'soundcloud': 39,
                'spotify': 40,
                'stack overflow': 41,
                'steam': 42,
                'tiktok': 43,
                'tinder': 44,
                'trello': 45,
                'tripadvisor': 46,
                'tumblr': 47,
                'twitch': 48,
                'uber': 49,
                'vimeo': 50,
                'wattpad': 51,
            };
            return redSocialMap[nombreRedSocial.toLowerCase()] || null;
        },
        obtener_mosaicos: async function() {
            await axios
                .get(global_apiserver + '/public/buzzmexico/mosaicos_empresa/?id=' + this.empresa_id)
                .then(response => {
                    // Asignar respuesta a los mosaicos
                    let mosaicos = response.data.data;
        
                    // Verificar si los mosaicos están vacíos o indefinidos
                    if (!mosaicos || mosaicos.length === 0) {
                        // Inicializar con un mosaico vacío
                        this.mosaicos = [{
                            TIPO: '',
                            IMAGEN: null,
                            OCULTO: '0',
                            LINK: '',
                            TITULO: '',
                            TEXTO: '',
                            IMAGEN_M: null,
                            MOSTRAR: '1',
                            TELEFONO: '',
                            MENSAJE: '',
                            REDES_SOCIALES: [],
                            redsocial1: '',
                            redsocial2: '',
                            redsocial3: '',
                            link1: '',
                            link2: '',
                            link3: '',
                            archivo_ruta: null,
                            CARRUSEL: { keyImg: 0, imagenes: [{ key: 0, IMG: '' }] },
                            status: 'new'
                        }];
                    } else {
                        // Filtrar mosaicos duplicados comparando por propiedades clave
                        let seen = new Set();
                        this.mosaicos_empresa=mosaicos;
                        localStorage.setItem('mosaicos_empresa',JSON.stringify(mosaicos));
                        this.mosaicos = mosaicos.filter(mosaico => {
                            let redesSociales = JSON.parse(mosaico.REDES_SOCIALES || '[]');
                            let uniqueKey = `${mosaico.TIPO}-${mosaico.IMAGEN}-${mosaico.LINK}-${mosaico.TITULO}-${mosaico.TEXTO}-${mosaico.TELEFONO}-${mosaico.MENSAJE}-${JSON.stringify(redesSociales)}-${mosaico.CARRUSEL_IMAGENES}`;
                            
                            if (seen.has(uniqueKey)) {
                                return false; // Ya existe un mosaico con las mismas propiedades, omitir
                            } else {
                                seen.add(uniqueKey); // Si no existe, agregar al conjunto
                                return true; // Mantener el mosaico
                            }
                        });
        
                        // Procesamiento normal de los mosaicos
                        this.mosaicos.forEach((mosaico, i) => {
                            mosaico.archivo_ruta = null;
        
                            if (mosaico.IMAGEN != null) {
                                mosaico.IMAGEN_M = global_public_repo + "/" + mosaico.IMAGEN;
                            }
                            if (mosaico.TIPO == "redes") {
                                let redesSociales = JSON.parse(mosaico.REDES_SOCIALES);
                                mosaico.redsocial1 = redesSociales[0].TIPO;
                                mosaico.redsocial2 = redesSociales[1].TIPO;
                                mosaico.redsocial3 = redesSociales[2].TIPO;
                                mosaico.link1 = redesSociales[0].LINK;
                                mosaico.link2 = redesSociales[1].LINK;
                                mosaico.link3 = redesSociales[2].LINK;
                            }
                            // Manejar mosaicos de tipo "carrusel"
                            if (mosaico.TIPO === "carrusel") {
                                let carruselImagenes = JSON.parse(mosaico.CARRUSEL_IMAGENES || '[]');
                                mosaico.CARRUSEL = {
                                    keyImg: carruselImagenes.length,
                                    imagenes: carruselImagenes.map((imagen, idx) => {
                                        return {
                                            key: idx,
                                            IMG: imagen.IMG, 
                                        };
                                    })
                                };
                            }
                        });
        
        
                        // Marcar todos los mosaicos existentes como "database"
                        this.mosaicos = this.mosaicos.map(mosaico => {
                            mosaico.status = 'database';
                            return mosaico;
                        });
                    }
                })
                .catch(error => {
                    console.error("Error al obtener los mosaicos:", error);
                });
        },        
        agregarRedSocial() {
            if (this.urlRedSocial !== '' && this.redSocialSeleccionada !== '') {
                if (this.redesSociales.length<4) {
                    this.redesSociales.push({
                        nombre: this.redSocialSeleccionada,
                        url: this.urlRedSocial,
                        orden: this.redesSociales.length + 1
                    });
                }
                

                this.redSocialSeleccionada = '';
                this.urlRedSocial = '';
            } else {
                this.showAlert({ icon: 'error', title: 'Error', text: 'Debes seleccionar una red social y proporcionar una URL válida.' });
            }
        },

        eliminarRedSocial(index) {
            if (index >= 0 && index < this.redesSociales.length) {
                const redSocialAEliminar = this.redesSociales[index];
                console.log('params para eliminar: ', redSocialAEliminar.url);
                this.showAlert({
                    icon: 'warning',
                    title: 'Confirmación',
                    text: '¿Estás seguro de que deseas eliminar esta red social?',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        try {
                            let url = `${global_apiserver}/public/buzzmexico/redes_empresa/?link=${redSocialAEliminar.url}&ID_INSTANCIA=${this.instancia_id}&EMPRESA_ID=${this.empresa_id}`;
                            let response = await axios.delete(url);

                            if (response.data.response === 'success') {
                                this.showAlert({
                                    icon: 'success',
                                    title: 'Eliminada',
                                    text: 'La red social ha sido eliminada exitosamente.'
                                }).then(() => {
                                    // Recargar la página después de que el usuario haga clic en OK
                                    location.reload();
                                });
                                console.log('Redes eliminado correctamente', response.data);
                            } else {
                                this.showAlert({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Error al eliminar.'
                                }).then(() => {
                                    // Recargar la página después de que el usuario haga clic en OK
                                    location.reload();
                                });
                                console.error('Error al eliminar la red:', response.data.message);
                                console.log('Datos enviados:', response.data.data_sent);
                            }
                        } catch (error) {
                            this.showAlert({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error al eliminar.'
                            });
                            console.log('error catch', error);
                        }
                    }
                });
            } else {
                this.showAlert({ icon: 'error', title: 'Error', text: 'Índice inválido. No se pudo eliminar la red social.' });
            }
        },        

        mostrarVistaPrevia(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.logoVista = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                this.logoVista = null;
            }
        },

        mapColor(hex) {
            const colorMap = {
                '#EDB44C': 'Amarillo',
                '#75AAFF': 'Azul',
                '#A65BEE': 'Morado',
                '#CC4757': 'Rojo',
                '#57B770': 'Verde',
                '#EEA3C8': 'Rosa',
                '#000000': 'Negro'
            };
            return colorMap[hex] || (hex.startsWith('#') ? hex : '');
        },

        showInputColor: function (color) {
            const items = document.querySelectorAll(".hex-select");
            if (color.selected.startsWith("#")) {
                items.forEach((item) => {
                    item.classList.add("hex-select-active");
                });
            } else {
                items.forEach((item) => {
                    item.classList.remove("hex-select-active");
                });
            }
        },

        showInputColorSecondary: function (color) {
            const items = document.querySelectorAll(".hex-select-secondary");
            if (color.secundario.startsWith("#")) {
                items.forEach((item) => {
                    item.classList.add("hex-select-active-secondary");
                });
            } else {
                items.forEach((item) => {
                    item.classList.remove("hex-select-active-secondary");
                });
            }
        },

        async saveHexColor() {
            const colorPersonalizado = document.getElementById("HEX").value;
            const regExColor = /^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/;
            if (regExColor.test(colorPersonalizado)) {
                if (colorPersonalizado === this.colorSecundario.selected) {
                    await this.showAlert({
                        icon: 'error',
                        title: 'Color inválido',
                        text: 'El color predeterminado no puede ser igual al color secundario.',
                    });
                }

                this.color.selected = colorPersonalizado;
                await this.showAlert({
                    icon: 'success',
                    title: 'Color aplicado',
                    text: 'Asegúrate de guardar los cambios',
                });
            } else {
                await this.showAlert({
                    icon: 'error',
                    title: 'HEX inválido',
                    text: 'El código hexadecimal no es válido.',
                });
            }
        },

        async saveHexColorSecondary() {
            const colorSec = document.getElementById("HEXA").value;
            const regExColor = /^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/;
            if (regExColor.test(colorSec)) {
                if (colorSec === this.color.selected) {
                    await this.showAlert({
                        icon: 'error',
                        title: 'Color inválido',
                        text: 'El color predeterminado no puede ser igual al color secundario.',
                    });
                }

                this.colorSecundario.secundario = colorSec;
                await this.showAlert({
                    icon: 'success',
                    title: 'Color aplicado',
                    text: 'Asegúrate de guardar los cambios',
                });
            } else {
                await this.showAlert({
                    icon: 'error',
                    title: 'HEX inválido',
                    text: 'El código hexadecimal no es válido.',
                });
            }
        },

        actualizar_degradado: function () {
            $('head').append(`<style>
                .vista-previa-degradado{
                    background: 
                        linear-gradient(180deg, ${this.colores_degradado[0]} 0%, ${this.colores_degradado[1]} 100%),
                        radial-gradient(50.91% 100% at 50% 0%, ${this.colores_degradado[2]} 0%, ${this.colores_degradado[3]} 100%),
                        linear-gradient(238.72deg, ${this.colores_degradado[4]} 0%, ${this.colores_degradado[5]} 100%),
                        linear-gradient(127.43deg, #00FFFF 0%, #FF4444 100%),
                        radial-gradient(100.22% 100% at 70.57% 0%, #FF0000 0%, #00FFE0 100%),
                        linear-gradient(127.43deg, #B7D500 0%, #3300FF 100%);
                    background-blend-mode: screen, overlay, hard-light, color-burn, color-dodge, normal;
                }
            </style>`);
        },

        actualizar_solido() {
            const vistaPreviaSolido = document.querySelector('.vista-previa-color-solido');
            vistaPreviaSolido.style.backgroundColor = this.colorSolido;
        },

        async showAlert(opts) {
            return await Swal.fire(opts);
        },

        async editar_empresa() {
            this.length_mosaicos = this.mosaicos.length;
            try {
                if (document.querySelector('[name="logo_formulario"]').files.length > 0) {
                    await this.subir_logo_formulario();
                }

                if (document.querySelector('[name="foto_perfil"]').files.length > 0) {
                    await this.subirFotoPerfil();
                } else {
                    this.fotoPerfilVista = this.existingFotoPerfil;
                }

                if (document.querySelector('[name="foto_portada"]').files.length > 0) {
                    await this.subirFotoPortada();
                } else {
                    this.fotoPortadaVista = this.existingFotoPortada;
                }

                if (document.querySelector('[name="logo_empresa_perfil"]').files.length > 0) {
                    await this.subir_logo_empresa_perfil();
                } else {
                    this.logo_empresa_perfil = this.existingFotoPerfil;
                }
                const fotoPerfilFinal = this.fotoPerfilVista || this.existingFotoPerfil;
                const portadaFinal = this.fotoPortadaVista || this.existingFotoPortada;
                let put_data = {
                    ID: this.empresa_id,
                    NOMBRE: this.nombre,
                    LOGO_FORMULARIO: this.logoFormulario,
                    FOTO_PRESENTACION: fotoPerfilFinal,
                    PORTADA_PRESENTACION: portadaFinal,
                    TAMANO_LOGO: this.tamanoLogo,
                    BUTTON_CUSTOM_TEXT: this.textoBoton,
                    URL_CUSTOM_BUTTON: this.urlBoton,
                    COLOR: this.color.selected,
                    COLOR_SECUNDARIO: this.colorSecundario.secundario,
                    COLORES_DEGRADADO: this.tipoFondo === 'degradado' ? JSON.stringify(this.colores_degradado) : JSON.stringify(Array(6).fill(this.colorSolido)),
                    FOTO_PRESENTACION_ACTIVA: this.foto_presentacion_activa ? '1' : '0',
                    PORTADA_PRESENTACION_ACTIVA: this.portada_presentacion_activa ? '1' : '0',
                    REDES_ACTIVAS: this.redes_activas ? '1' : '0',
                    HABILITAR_PERFIL_PUBLICO: this.habilitar_perfil_publico? 1 : 0,
                    HABILITAR_SECCION_SITIO_WEB: this.habilitar_seccion_sitio_web? 1 : 0,
                    LOGO_EMPRESA_PERFIL: this.logo_empresa_perfil,
                    TAMANO_LOGO_EMPRESA: this.tamano_logo_empresa,
                    PERFILES_VERIFICADOS: this.perfil_verificado ? 1 : 0,
                    REDES_SOCIALES: this.redesSociales.map((red, index) => ({
                        ID_RED_SOCIAL: this.getIdForRedSocial(red.nombre),
                        NOMBRE: red.nombre,
                        URL: red.url,
                        ORDEN: index + 1
                    })),
                    REDES_SOCIALES_ELIMINADAS: this.redesSocialesEliminadas.map(red => red.ID_RED_SOCIAL),
                };
                console.log('Datos que se van a enviar al servidor:', put_data);

                const respEditar = await axios.put(`${global_apiserver}/public/buzzmexico/empresa/?permalink=${this.permalink}`, put_data);
                
                console.log('this.mosaicos_empresa en editar empresa: ', this.mosaicos_empresa);

                if (respEditar.data.response === 'success') {
                    this.redesSocialesEliminadas = [];
                
                    try {
                        await this.gestionarMosaicos();
                        await this.showAlert({
                            icon: 'success',
                            title: '¡Excelente!',
                            text: 'Tus datos se han actualizado correctamente'
                        });
                        // await this.getEmpresa();
                        window.location.reload();
                    } catch (error) {
                        console.error('Error en la actualización:', error);
                        await this.showAlert({
                            icon: 'error',
                            title: '¡Algo está mal!',
                            text: 'Ha ocurrido un error, intenta nuevamente más tarde'
                        });
                    }
                } else {
                    await this.showAlert({
                        icon: 'error',
                        title: '¡Algo está mal!',
                        text: 'Ha ocurrido un error, intenta nuevamente más tarde'
                    });
                }
                

            } catch (error) {
                console.error('Error al editar la empresa:', error);
                await this.showAlert({ icon: 'error', title: '¡Error!', text: 'Ocurrió un error al intentar guardar los cambios.' });
            }
        },

        validarDatos() {
            if (!this.nombre || !this.logoFormulario || !this.fotoPerfilVista || !this.fotoPortadaVista) {
                return false;
            }
            return true;
        },
        subir_logo_empresa_perfil: async function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="logo_empresa_perfil"]').files.length === 0) {
                return;
            }
            let imagen_subir = document.querySelector('[name="logo_empresa_perfil"]').files;

            if(imagen_subir){                                      
                if (imagen_subir[0].size > 500000) { //Imagenes mayores a 500 kb se comprimen conservando formato png
                    var imgComprimida = await this.comprimirImg(imagen_subir[0]);                        

                    //Convertir de tipo Blob a File png
                    let imagenCardFile = new File([imgComprimida], imgComprimida.name = "file.png", { type: "image/png" });                        
                    if (imagen_subir.length > 0) {
                        formData.append('myFile', imagenCardFile);
                    }
                } else {
                    //Compresión imagen
                    var imagenCard = await new Promise((resolve, reject) => {
                        new Compressor(imagen_subir[0], {
                            success: resolve,
                            error: reject
                        });
                    });
                    //Convertir de tipo Blob a File
                    let imagenCardFile = new File([imagenCard], imagenCard.name, { type: imagenCard.type });
                    if (imagen_subir.length > 0) {
                        formData.append('myFile', imagenCardFile);
                    }
                }
            }


            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.logo_empresa_perfil = response.data.filename;
                        console.log('imagen de perfil subida', );
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        subir_logo_formulario: async function () {
            let formData = new FormData();
            let th = this;

            if (document.querySelector('[name="logo_formulario"]').files.length === 0) {
                return;
            }

            let imagen_subir = document.querySelector('[name="logo_formulario"]').files;

            if (imagen_subir) {
                if (imagen_subir[0].size > 500000) {
                    var imgComprimida = await this.comprimirImg(imagen_subir[0]);
                    let imagenCardFile = new File([imgComprimida], "file.png", { type: "image/png" });
                    if (imagen_subir.length > 0) {
                        formData.append('myFile', imagenCardFile);
                    }
                } else {
                    var imagenCard = await new Promise((resolve, reject) => {
                        new Compressor(imagen_subir[0], {
                            success: resolve,
                            error: reject
                        });
                    });
                    let imagenCardFile = new File([imagenCard], imagenCard.name, { type: imagenCard.type });
                    if (imagen_subir.length > 0) {
                        formData.append('myFile', imagenCardFile);
                    }
                }
            }

            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function (response) {
                if (response.data.response === "ok") {
                    th.logoFormulario = response.data.filename;
                }
            }).catch(function (error) {
                console.error("Error al subir la imagen:", error);
            });
        },

        subirFotoPerfil: async function () {
            let formData = new FormData();
            let th = this;

            if (document.querySelector('[name="foto_perfil"]').files.length === 0) {
                return;
            }

            let imagen_subir = document.querySelector('[name="foto_perfil"]').files;

            if (imagen_subir) {
                if (imagen_subir[0].size > 500000) {
                    var imgComprimida = await this.comprimirImg(imagen_subir[0]);
                    let imagenCardFile = new File([imgComprimida], "file.png", { type: "image/png" });
                    if (imagen_subir.length > 0) {
                        formData.append('myFile', imagenCardFile);
                    }
                } else {
                    var imagenCard = await new Promise((resolve, reject) => {
                        new Compressor(imagen_subir[0], {
                            success: resolve,
                            error: reject
                        });
                    });
                    let imagenCardFile = new File([imagenCard], imagenCard.name, { type: imagenCard.type });
                    if (imagen_subir.length > 0) {
                        formData.append('myFile', imagenCardFile);
                    }
                }
            }

            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function (response) {
                if (response.data.response === "ok") {
                    th.fotoPerfilVista = response.data.filename;
                }
            }).catch(function (error) {
                console.error("Error al subir la imagen:", error);
            });
        },

        async subirFotoPortada() {
            let formData = new FormData();
            let th = this;

            if (document.querySelector('[name="foto_portada"]').files.length === 0) {
                return; // No hay archivo seleccionado
            }

            let imagen_subir = document.querySelector('[name="foto_portada"]').files;

            if (imagen_subir) {
                // Comprueba si la imagen necesita ser comprimida
                if (imagen_subir[0].size > 500000) {
                    var imgComprimida = await this.comprimirImg(imagen_subir[0]);
                    let imagenCardFile = new File([imgComprimida], "file.png", { type: "image/png" });
                    formData.append('myFile', imagenCardFile);
                } else {
                    formData.append('myFile', imagen_subir[0]);
                }
            }

            try {
                const response = await axios.post(`${global_apiserver}/public/repository/upload/`, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });

                if (response.data.response === "ok") {
                    th.fotoPortadaVista = response.data.filename;  // Guarda el nombre de archivo de la imagen subida
                    console.log("Foto de portada subida:", response.data.filename);
                } else {
                    console.error("Error al subir la foto de portada:", response.data);
                }
            } catch (error) {
                console.error("Error al subir la foto de portada:", error);
            }
        },

        comprimirImg(elementFile) {
            return new Promise((resolve, reject) => {
                const canvas = document.createElement("canvas");
                const nva_imagen = new Image();

                nva_imagen.onload = () => {
                    canvas.width = nva_imagen.width;
                    canvas.height = nva_imagen.height;
                    canvas.getContext("2d").drawImage(nva_imagen, 0, 0);
                    canvas.toBlob(
                        (blob) => {
                            if (blob === null) {
                                return reject(blob);
                            } else {
                                resolve(blob)
                            }
                        }, "image/webp", 0.5);
                }
                nva_imagen.src = URL.createObjectURL(elementFile)
            })
        },

        obtenerDatosBoton() {
            axios.get(`${global_apiserver}/public/buzzmexico/empresa/?permalink=${this.permalink}`)
                .then(response => {
                    console.log(response.data);
                    this.textoBoton = response.data.NOMBRE;
                    this.urlBoton = response.data.URL_CUSTOM_BUTTON;
                })
                .catch(error => {
                    console.error("Error al obtener los datos del botón:", error);
                });
        },

        actualizarLogo(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.logoVista = e.target.result;
                };
                reader.readAsDataURL(file);
                this.$forceUpdate();
            }
        },

        eliminarLogo() {
            this.logoFormulario = null;
            this.logoVista = '../assets/images/no-image.png';  // Establece la vista previa a una imagen predeterminada o vacía
        },
        eliminar_logo_perfil(){
            document.getElementById('logo_empresa_perfil').style.setProperty('background-image', "url(../assets/images/no-image.png)");
        },
        actualizarLogoPerfil(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.logo_empresa_perfil = e.target.result;
                    document.getElementById('logo_empresa_perfil').style.backgroundImage = `url(${this.logo_empresa_perfil})`;
                    this.$forceUpdate();
                };
                reader.readAsDataURL(file);
            }
        },
        actualizarFotoPerfil(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.fotoPerfilVista = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        },

        eliminarFotoPerfil() {
            this.fotoPerfilVista = null;
            this.fotoPerfilVista = '../assets/images/no-image.png';  // Establece la vista previa a una imagen predeterminada o vacía
        },

        actualizarFotoPortada(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.fotoPortadaVista = e.target.result;  // Actualiza la vista previa
                };
                reader.readAsDataURL(file);
            }
        },

        eliminarFotoPortada() {
            this.fotoPortadaVista = null;
            this.fotoPortadaVista = '../assets/images/no-image.png';  // Establece la vista previa a una imagen predeterminada o vacía
        },
        gestionarMosaicos: async function() {
            let size;
            let guardar = this.guardar;
            Swal.fire({
                title: 'Actualizando',
                text: 'Actualizando los mosaicos, por favor espera...',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false
            });
            // Eliminar mosaicos eliminados si hay alguno
            if (this.mosaicos_eliminados.length > 0) {
                await this.eliminarmosaicosDB();
            }
        
            // Usar for...of para manejar la asincronía correctamente
            for (const [idx, mosaico] of this.mosaicos.entries()) {
                mosaico.ORDEN = idx + 1;
        
                // Esperar 1 segundo entre cada iteración
                await new Promise(resolve => setTimeout(resolve, 1500));
        
                if (mosaico.ID) {
                    size = this.length_mosaicos;
                    console.log('Modificando mosaico existente:', mosaico.ID);
                    await this.modificarMosaico(mosaico, size, guardar);
        
                } else {
                    console.log('Insertando nuevo mosaico.', mosaico);
                    await this.insertarMosaico(mosaico, this.id_usuario, size);
                }
            }
        },        
        eliminarmosaicosDB: async function() {
            try {
                console.log('Entro al eliminar');
        
                for (let mosaico of this.mosaicos_eliminados) {
                    console.log('Intentando eliminar mosaico: ', mosaico);
        
                    // Construir los parámetros de la URL dinámicamente, omitiendo aquellos que están vacíos o indefinidos
                    const params = new URLSearchParams({
                        ID_INSTANCIA: this.instancia_id,
                        EMPRESA_ID: mosaico.EMPRESA_ID,
                        TIPO: mosaico.TIPO,
                        LINK: mosaico.LINK || '',   // Si es null o undefined, se enviará como campo vacío
                        TEXTO: mosaico.TEXTO || '',
                        REDES_SOCIALES: mosaico.REDES_SOCIALES || '',
                        IMAGEN: mosaico.IMAGEN || '',
                        TELEFONO: mosaico.TELEFONO || '',
                        MENSAJE: mosaico.MENSAJE || '',
                        CARRUSEL_IMAGENES: mosaico.CARRUSEL_IMAGENES || '',
                        TITULO: mosaico.TITULO || ""
                    });
        
                    // Realizar la solicitud DELETE
                    const response = await axios.delete(`${global_apiserver}/public/buzzmexico/mosaico_empresa/?${params.toString()}`);
        
                    // Revisar la respuesta del servidor
                    if (response.data.response === 'success') {
                        console.log('Mosaico eliminado correctamente: ', mosaico);
                        console.log('Datos eliminados: ', response.data);
                    } else {
                        console.error('Error al eliminar el mosaico: ', mosaico);
                        console.error('Mensaje de error: ', response.data.message);
                    }
                }
            } catch (error) {
                console.error('Error en la solicitud al eliminar los mosaicos:', error);
            }
        },                      
        async subir_imagenes_carrusel(file) {
            let formData = new FormData();
            formData.append('myFile', file);
            try {
                const response = await axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });
                if (response.data.response === "ok") {
                    console.log("Imagen subida con éxito: ", response.data.filename);
                    return response.data.filename;  
                } else {
                    console.error("Error al subir la imagen");
                    return null;
                }
            } catch (error) {
                console.error("Error en la subida de imagen: ", error);
                return null;
            }
        },                             
        insertarMosaico: async function(mosaico, id) {
            
            const carrusel_map = mosaico.CARRUSEL.imagenes.map(imagen => {
                return {
                    key: imagen.key,
                    IMG: imagen.IMG
                }
            });
            let post_data = {
                TIPO: mosaico.TIPO,
                LINK: mosaico.LINK,
                ORDEN: mosaico.ORDEN,
                TITULO: mosaico.TITULO,
                TEXTO: mosaico.TEXTO,
                MENSAJE: mosaico.MENSAJE,
                TELEFONO: mosaico.TELEFONO,
                MOSTRAR: mosaico.MOSTRAR,
                OCULTO: mosaico.OCULTO,
                
            }
           
            if (mosaico.TIPO === "carrusel" && mosaico.CARRUSEL.imagenes.length > 0) {
                let imagenesCarrusel = mosaico.CARRUSEL.imagenes;
            
                for (let i = 0; i < imagenesCarrusel.length; i++) {
                    let imagen = imagenesCarrusel[i];
                    if (imagen.file) {
                        let uploadedFileName = await this.subir_imagenes_carrusel(imagen.file);
                        if (uploadedFileName) {
                            imagen.IMG = uploadedFileName;
                            carrusel_map[i].IMG = uploadedFileName; 
                            console.log('imagen subida=',uploadedFileName ); 
                        }
                    }
                }
                post_data.CARRUSEL = carrusel_map;
            }
            
            if (post_data.TIPO === "imagen" || post_data.TIPO === "link" || post_data.TIPO === "pdf" || post_data.TIPO === "whats" ) {

                await this.subir_imagen_mosaico(mosaico.ORDEN - 1);
                if(post_data.TIPO === "pdf" && mosaico.archivo_ruta){
                    await this.subir_pdf_mosaico(mosaico.ORDEN - 1);
                    if(this.pdf_mosaico != null) {
                        post_data.LINK = this.pdf_mosaico;
                    }
                }
                
                post_data.REDES_SOCIALES = null;
                if (this.imagen_mosaico != null) {
                    post_data.IMAGEN = this.imagen_mosaico;

                }
            }
            if (post_data.TIPO === "redes") {
                post_data.LINK = null;
                post_data.TITULO = null;
                post_data.TEXTO = null;
                post_data.TELEFONO = null;
                let red1 = {};
                red1.TIPO = mosaico.redsocial1;
                red1.LINK = mosaico.link1;

                let red2 = {};
                red2.TIPO = mosaico.redsocial2;
                red2.LINK = mosaico.link2;
                let red3 = {};
                red3.TIPO = mosaico.redsocial3;
                red3.LINK = mosaico.link3;
                let red = [];
                await red.push(red1, red2, red3);

                post_data.REDES_SOCIALES = red;

            }
            if (post_data.TIPO === "video") {

                post_data.TITULO = null;
                post_data.TEXTO = null;
                post_data.REDES_SOCIALES = null;
                post_data.IMAGEN = null;
                post_data.TELEFONO = null;

            }
            if (post_data.TIPO === "titulo") {

                post_data.LINK = null;
                post_data.TEXTO = null;
                post_data.REDES_SOCIALES = null;
                post_data.IMAGEN = null;
                post_data.TELEFONO = null;

            }
            if (post_data.TIPO === "embeded") {

                post_data.LINK = null;
                post_data.TITULO = null;
                post_data.REDES_SOCIALES = null;
                post_data.IMAGEN = null;
                post_data.TELEFONO = null;

            }
            if (post_data.TIPO === "texto") {

                post_data.LINK = null;
                post_data.TITULO = null;
                post_data.REDES_SOCIALES = null;
                post_data.IMAGEN = null;
                post_data.TELEFONO = null;

            }
            if (post_data.TIPO === "imagen") {

                post_data.LINK = null;
                post_data.TITULO = null;
                post_data.REDES_SOCIALES = null;
                post_data.TEXTO = null;
                post_data.TELEFONO = null;

            }
            if (post_data.TIPO === "carrusel") {
                  post_data.LINK = null;
                post_data.TITULO = null;
                post_data.REDES_SOCIALES = null;
                post_data.TEXTO = null;
                post_data.TELEFONO = null;
            }
            if (post_data.TIPO === "whats") {

                post_data.REDES_SOCIALES = null;
            }

            if (post_data.TIPO !== "redes") {
                post_data.FECHA_INICIO = mosaico.FECHA_INICIO;
                post_data.FECHA_FIN = mosaico.FECHA_FIN;
            }
            if (post_data.TIPO !== "titulo") {
                post_data.MOSTRAR = '1';
            }

            await this.guardar_usu();
            await axios.post(global_apiserver + '/public/buzzmexico/mosaicos_empresa/?empresa_id=' + this.empresa_id, post_data)
            .then(function(response) {
                if (response.status== "200") {
                    console.log('mosaicos subidos correctamente', );
                }else{
                    console.log('error, mosaicos no subidos exitosamente', response.status);
                }
            });

        },
        
        modificarMosaico: async function(mosaico) {
            this.imagen_mosaico = null;
            this.pdf_mosaico = null;

            let put_data = {
                TIPO: mosaico.TIPO,
                LINK: mosaico.LINK,
                ORDEN: mosaico.ORDEN,
                TITULO: mosaico.TITULO,
                TEXTO: mosaico.TEXTO,
                IMAGEN: mosaico.IMAGEN,
                MENSAJE: mosaico.MENSAJE,
                TELEFONO: mosaico.TELEFONO,
                MOSTRAR: mosaico.MOSTRAR,
                OCULTO: mosaico.OCULTO,
                CARRUSEL_IMAGENES:mosaico.CARRUSEL_IMAGENES
            };
            console.log(`mosaico a modificar: tipo ${mosaico.TIPO} `, mosaico);
            let mosaicosRecuperados = JSON.parse(localStorage.getItem('mosaicos_empresa'));
            let fechaModificada = new Date(mosaico.FECHA_CREACION).getTime();

            // Definir el rango de 3 segundos (en milisegundos)
            let tresSegundos =  1500;
            let rangoInferior = fechaModificada - tresSegundos;
            let rangoSuperior = fechaModificada + tresSegundos;
            // Comparar el mosaico con los existentes en `this.mosaicos_empresa`
            let mosaicos_coincidentes = mosaicosRecuperados.filter(m => 
                m.EMPRESA_ID === mosaico.EMPRESA_ID &&
                m.TIPO === mosaico.TIPO && 
                (new Date(m.FECHA_CREACION).getTime() >= rangoInferior && new Date(m.FECHA_CREACION).getTime() <= rangoSuperior)
            );
            
            // Extraer IDs de mosaicos coincidentes
            let ids_mosaicos = mosaicos_coincidentes.map(m => m.ID);
            console.log('mosaicos_coincidentes', mosaicos_coincidentes);
            if (put_data.TIPO === "imagen" || put_data.TIPO === "link" || put_data.TIPO === "pdf" || put_data.TIPO === "whats") {

                await this.subir_imagen_mosaico(mosaico.ORDEN - 1);
                if(put_data.TIPO === "pdf" && mosaico.archivo_ruta){
                    await this.subir_pdf_mosaico(mosaico.ORDEN - 1);
                    if(this.pdf_mosaico != null) {
                        put_data.LINK = this.pdf_mosaico;
                    }
                }
                
                put_data.REDES_SOCIALES = null;
                if (this.imagen_mosaico != null) {
                    put_data.IMAGEN = this.imagen_mosaico;

                }
            }
            if (put_data.TIPO === "redes") {
                put_data.LINK = null;
                put_data.TITULO = null;
                put_data.TEXTO = null;
                put_data.TELEFONO = null;
                let red1 = {};
                red1.TIPO = mosaico.redsocial1;
                red1.LINK = mosaico.link1;

                let red2 = {};
                red2.TIPO = mosaico.redsocial2;
                red2.LINK = mosaico.link2;
                let red3 = {};
                red3.TIPO = mosaico.redsocial3;
                red3.LINK = mosaico.link3;
                let red = [];
                await red.push(red1, red2, red3);

                put_data.REDES_SOCIALES = red;

            }
            if (put_data.TIPO === "video") {

                put_data.TITULO = null;
                put_data.TEXTO = null;
                put_data.REDES_SOCIALES = null;
                put_data.IMAGEN = null;
                put_data.TELEFONO = null;

            }
            if (put_data.TIPO === "titulo") {

                put_data.LINK = null;
                put_data.TEXTO = null;
                put_data.REDES_SOCIALES = null;
                put_data.IMAGEN = null;
                put_data.TELEFONO = null;

            }
            if (put_data.TIPO === "embeded") {

                put_data.LINK = null;
                put_data.TITULO = null;
                put_data.REDES_SOCIALES = null;
                put_data.IMAGEN = null;
                put_data.TELEFONO = null;

            }
            if (put_data.TIPO === "texto") {

                put_data.LINK = null;
                put_data.REDES_SOCIALES = null;
                put_data.IMAGEN = null;
                put_data.TELEFONO = null;

            }
            if (put_data.TIPO === "imagen") {

                put_data.LINK = null;
                put_data.TITULO = null;
                put_data.REDES_SOCIALES = null;
                put_data.TEXTO = null;
                put_data.TELEFONO = null;

            }

            if (put_data.TIPO === "whats") {

                put_data.REDES_SOCIALES = null;
            }
            const carrusel_map = mosaico.CARRUSEL.imagenes.map(imagen => {
                return {
                    key: imagen.key,
                    IMG: imagen.IMG
                };
            });
            
            // Subir nuevas imágenes del carrusel
            if (mosaico.TIPO === "carrusel" && mosaico.CARRUSEL.imagenes.length > 0) {
                let imagenesCarrusel = mosaico.CARRUSEL.imagenes;
            
                for (let i = 0; i < imagenesCarrusel.length; i++) {
                    let imagen = imagenesCarrusel[i];
                    // Solo subir las imágenes que no tienen una URL completa (nuevas)
                    if (imagen.file) {
                        let uploadedFileName = await this.subir_imagenes_carrusel(imagen.file);
                        if (uploadedFileName) {
                            imagen.IMG = uploadedFileName;
                            carrusel_map[i].IMG = uploadedFileName;  
                        } else {
                            console.error("Error al subir la imagen en el índice: ", i);
                        }
                    }
                }
                // Asignar el mapa de imágenes al objeto put_data
                put_data.CARRUSEL = carrusel_map;
            }
            
            
            if (put_data.TIPO !== "redes") {
                put_data.FECHA_INICIO = mosaico.FECHA_INICIO;
                put_data.FECHA_FIN = mosaico.FECHA_FIN;
            }
            if (put_data.TIPO !== "titulo") {
                put_data.MOSTRAR = '1';
            }

            await this.guardar_usu();
            console.log('put_data=', put_data);
            await axios.put(`${global_apiserver}/public/buzzmexico/mosaico_empresa/?empresa_id=${this.empresa_id}`, 
                { ...put_data, EMPRESA_ID: mosaico.EMPRESA_ID, IDS: ids_mosaicos }
            ).then(function(response) {
                if (response.data.response === "success") {
                    console.log("Mosaicos actualizados correctamente:", response.data);
                } else {
                    console.error("Error al actualizar los mosaicos:", response.data.message);
                }
            }).catch(function(error) {
                console.log(error);
            });
        },
        
        guardar_usu: async function() {
            this.guardar++;
            if (this.guardar == this.mosaicos.length) {
                console.log(this.permalink);
                let customer = '';
                await axios
                    .get(global_apiserver + "/public/buzzmexico/stripe/cliente/?usuario=" + this.permalink)
                    .then(response => {
                        customer = response.data.data;
                    })
                    .catch(error => {
                        console.log(error);
                    });
                let secret = '';
                await axios
                    .get(global_apiserver + "/public/buzzmexico/stripe/suscripciones/?usuario=" + this.permalink + "&customer=" + customer)
                    .then(response => {
                        secret = response.data.data.clientSecret;
                    })
                    .catch(error => {
                        console.log(error);
                    });
                console.log(customer, secret);
                Swal.fire({
                    title: '¡Excelente!',
                    text: "Se ha actualizado el usuario",
                    icon: 'success',

                    confirmButtonColor: '#3085d6',

                    confirmButtonText: 'Continuar'
                  }).then((result) => {
                      console.log(result);
                    if (result.isConfirmed || result.isDismissed) {
                        KTApp.blockPage({
                            overlayColor: '#000000',
                            state: 'warning', // a bootstrap color
                            size: 'lg' //available custom sizes: sm|lg
                        });
                        this.opciones(this.opcion);
                    }
                })
            }

        },
        subir_imagen_mosaico: function(idx) {
            let formData = new FormData();
            let th = this;
            /* console.log(idx); */

            if (document.querySelector('[name="mosaico' + idx + '"]').files.length === 0) {
                console.log("no files");
                return;
            }
            let imagen_producto = document.querySelector('[name="mosaico' + idx + '"]').files;
            if (imagen_producto.length > 0) {
                formData.append('myFile', imagen_producto[0]);
            }

            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.imagen_mosaico = response.data.filename;
                        console.log("IMAGEN SUBIDA",response.data.filename)
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        eliminarMosaico: function(mosaico, idx) {
            if (mosaico.status === 'none') {
                this.mosaicos.splice(idx, 1);
            } else {

                this.mosaicos_eliminados.push(mosaico);
                this.mosaicos.splice(idx, 1);
            }

        },
        visibilidadMosaico(idx) {
            console.log(this.mosaicos[idx].OCULTO)
            if(this.mosaicos[idx].OCULTO === "0"){
                this.mosaicos[idx].OCULTO = "1";
            } else
            {
                this.mosaicos[idx].OCULTO = "0";
            }
            console.log(this.mosaicos[idx].OCULTO)
        },
        agendarMosaico: async function(mosaico, idx) {
            const dates = [
                mosaico.FECHA_INICIO,
                mosaico.FECHA_FIN
            ];
            const currentDate = new Date().toISOString().split('T')[0];
            const { value: formValues } = await Swal.fire({
                title: 'Agendar mosaico',
                html: '<label for="FECHA_INICIO">Desde (opcional):</label>' +
                    `<input 
                        type="date" 
                        value="${dates[0]}" 
                        id="FECHA_INICIO" 
                        class="swal2-input"
                        min="${currentDate}"
                    >` +
                    '<label for="FECHA_FIN">Hasta (opcional):</label>' +
                    `<input 
                        type="date" 
                        value="${dates[1]}" 
                        id="FECHA_FIN" 
                        class="swal2-input"
                        min="${currentDate}"
                    >`,
                showCancelButton: true,
                focusConfirm: false,
                preConfirm: () => {
                    return [
                        document.getElementById('FECHA_INICIO').value,
                        document.getElementById('FECHA_FIN').value
                    ]
                }
            });
            if (formValues) {
                formValues[0] = formValues[0] === '' ? null : formValues[0];
                formValues[1] = formValues[1] === '' ? null : formValues[1];
                if (formValues[0] !== null && formValues[1] !== null) {
                    const fechaInicio = new Date(formValues[0]);
                    const fechaFin = new Date(formValues[1]);
                    if (fechaInicio > fechaFin) {
                        await this.showAlert({ icon: 'warning', title: '¡Algo está mal!', text: 'La cronología en las fechas no es correcta.' });
                        return;
                    }
                }
                this.mosaicos[idx].FECHA_INICIO = formValues[0];
                this.mosaicos[idx].FECHA_FIN = formValues[1];
            }
        },  
        colapsarGrupoTitulo: function(idx) {
            if(this.mosaicos[idx].MOSTRAR === "0"){
                this.mosaicos[idx].MOSTRAR = "1";
            } else
            {
                this.mosaicos[idx].MOSTRAR = "0";
            }
        },
        validar_prefijo_url_mosaicos: function(value, index, tipo) {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                url = "http://" + value;
                if (tipo === 'LINK') this.mosaicos[index][tipo] = url;
                if (tipo === 'redsocial1') {
                    this.mosaicos[index].link1 = url;
                    return url;
                }
                if (tipo === 'redsocial2') {
                    this.mosaicos[index].link2 = url;
                    return url;
                }
                if (tipo === 'redsocial3') {
                    this.mosaicos[index].link3 = url;
                    return url;
                }
            }
            return value;
        },
        cambiarimagen: function(e, idx) {
            const file = e.target.files[0];
            if (file != undefined) {
                this.mosaicos[idx].IMAGEN_M = URL.createObjectURL(file);
                empresaApp.$set(this.mosaicos, idx, this.mosaicos[idx])
            }
        },
        eliminar_imagen: function(idx) {
            document.getElementById('mosaicoimg' + idx).src = "../assets/images/no-image.png";
            this.mosaicos[idx].IMAGEN = null;
            this.mosaicos[idx].IMAGEN_M = null;
        },
        eliminar_imagen_duplicada: function(){
            for (let i = 0; i < this.mosaicos.length; i++) {
                if (this.mosaicos[i].IMAGEN_M === this.mosaicos[i+1].IMAGEN_M) {
                    this.mosaicos[i+1].IMAGEN_M = null;
                    console.log("Se elimino imagen duplicada");
                }                
            }
        },
        mosaicoRutaActualizar: function(event, mosaico) {
            const file = event.target.files[0]; // Obtén el archivo seleccionado
            if (file) {
                console.log('Archivo seleccionado:', file);
                mosaico.archivo_ruta = file.name; // Guarda el nombre del archivo o manipula el archivo como necesites
                this.$forceUpdate();
            }
        },        
        mosaicoRutaArchivo:  function(mosaico) {
            if(!mosaico.archivo_ruta) return "Ningún archivo seleccionado";
            return mosaico.archivo_ruta;
        },
        getPdfEnlace(mosaico) {
            return `${global_public_repo}/${mosaico.LINK}`;
        },
        eliminarAcentos(texto) {
            return texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        },
        validar_whats: function(telefono,idx){
            if (!/^(?:f|ht)tps?\:\/\//.test(telefono)) {
                let url = "http://" +"wa.me/"+ telefono +"/"+"?text="+this.mosaicos[idx].MENSAJE; 
                this.mosaicos[idx].LINK = url;
                //console.log(this.mosaicos[idx]);
                // if(opcion === "mosaico_red_social_link") this.mosaicos[index].REDES_SOCIALES[index_red].LINK = url;
            } 
        },
        validar_mensaje: function(mensaje,idx){
            if (mensaje=="") {
                this.mosaicos[idx].MENSAJE = "Hola, te contacto a través de tu BUZZ card.";   
            } 
            if (!/^(?:f|ht)tps?\:\/\//.test(this.mosaicos[idx].TELEFONO)) {
                let url = "http://" +"wa.me/"+ this.mosaicos[idx].TELEFONO +"/"+"?text="+mensaje; 
                this.mosaicos[idx].LINK = url;
                //console.log(this.mosaicos[idx]);
                // if(opcion === "mosaico_red_social_link") this.mosaicos[index].REDES_SOCIALES[index_red].LINK = url;
            } 

        },
        subir_pdf_mosaico: function(idx) {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('#pdfFile' + idx).files.length === 0) {
                console.log("no files");
                return;
            }
            let imagen_producto = document.querySelector('#pdfFile' + idx).files;
            if (imagen_producto.length > 0) {
                formData.append('myFile', imagen_producto[0]);
            }

            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.pdf_mosaico = response.data.filename;
                        console.log("PDF SUBIDO")
                    }else{
                        console.log('PDF no subido', );
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        agregarMosaico: function() {
            this.mosaicos.push({ TIPO: '', status: 'none', IMAGEN: null, archivo_ruta: null, MENSAJE:'Hola, te contacto a través de tu BUZZ card.', OCULTO: '0', MOSTRAR: '1',CARRUSEL: { keyImg: 0, imagenes: [ {key: 0, IMG: ''} ]},}, )
            console.log('Los mosaicos al agregar',this.mosaicos );
        },
        up_array: function(idx) {
            this.mosaicos.splice(idx, 0, this.mosaicos.splice(idx - 1, 1)[0]);
        },
        down_array: function(idx) {
            this.mosaicos.splice(idx, 0, this.mosaicos.splice(idx + 1, 1)[0]);
        },
        agregarImagenCarrusel(idx) {
            if (!this.mosaicos[idx].CARRUSEL) {
                this.$set(this.mosaicos[idx], 'CARRUSEL', { keyImg: 0, imagenes: [] });
            }
            const newKey = this.mosaicos[idx].CARRUSEL.imagenes.length;
            this.mosaicos[idx].CARRUSEL.imagenes.push({ key: newKey, IMG: '' });
            this.$forceUpdate();
        },
    
        fileUpload(event, mosaicoIndex, imgIdx) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    // Asigna el resultado directamente
                    this.mosaicos[mosaicoIndex].CARRUSEL.imagenes[imgIdx].IMG = e.target.result;
                    this.mosaicos[mosaicoIndex].CARRUSEL.imagenes[imgIdx].file = file;
                    this.$forceUpdate();
                };
                reader.readAsDataURL(file);
            }
        },        
    
        eliminar_imagenCarrusel(idx, imgIdx) {
            this.mosaicos[idx].CARRUSEL.imagenes.splice(imgIdx, 1);
            this.$forceUpdate();
        },
        getImageUrl(imagen) {
            if (imagen && imagen.startsWith('data:image')) {
                return imagen;
            }
            if (imagen && !imagen.startsWith('data:image')) {
                return `${global_public_repo}/${imagen}`;
            }
            return '../assets/images/no-image.png';
        },
        left_array(idx, imgIdx) {
            // Acceder al mosaico correspondiente
            const mosaico = this.mosaicos[idx];
            if (imgIdx > 0) {
                // Intercambiar la imagen con la anterior
                const temp = mosaico.CARRUSEL.imagenes[imgIdx - 1];
                mosaico.CARRUSEL.imagenes[imgIdx - 1] = mosaico.CARRUSEL.imagenes[imgIdx];
                mosaico.CARRUSEL.imagenes[imgIdx] = temp;
                this.$forceUpdate();
            }
        },
        
        right_array(idx, imgIdx) {
            // Acceder al mosaico correspondiente
            const mosaico = this.mosaicos[idx];
            if (imgIdx < mosaico.CARRUSEL.imagenes.length - 1) {
                // Intercambiar la imagen con la siguiente
                const temp = mosaico.CARRUSEL.imagenes[imgIdx + 1];
                mosaico.CARRUSEL.imagenes[imgIdx + 1] = mosaico.CARRUSEL.imagenes[imgIdx];
                mosaico.CARRUSEL.imagenes[imgIdx] = temp;
                this.$forceUpdate();
            }
        },
        verificarColoresDegradado(coloresDegradado) {
            const colores = JSON.parse(coloresDegradado);
            const primerColor = colores[0];
            // Si todos los color son iguales es 'true', es decir es solido, si es 'false' es degradado
            return colores.every(color => color === primerColor);
        }
        
    }
});
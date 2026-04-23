axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        newUrl : "",
        length_mosaicos: 0,
        guardar: 0,
        opcion: null,
        repo: null,
        vistaNuevoUsuario: true,
        isPermalinkEdited: false,
        button_quitar_imagen: false,
        button_quitar_imagen_profile: false,
        button_quitar_fondo: false,
        button_quitar_fondo_profile: false,
        button_quitar_logo_empresa: false,
        button_quitar_imagen0: false,
        url: "",
        id_usuario: "",
        imagen: null,
        imagen_profile: null,
        nombre: "",
        empresa: "",
        permalink: "",
        permalink_profile: "",
        email: "",
        email_2: "",
        fecha: "",
        activo: true,
        verificado: true,
        puesto: "",
        telefono: "",
        telefono_2: "",
        fecha_nac: "",
        pagina_web: "",
        link_redes: null,
        update: [],
        redes_sociales: [],
        color: null,
        fondo: null,
        fondo_profile: null,
        logo_empresa: null,
        tamano_logo: null,
        imagen_mosaico: null,
        pdf_mosaico: null,
        dragMosaico: false,
        color_selected: { selected: 'Azul' },
        redes_sociales_selected: [
            { selected: '' },
            { selected: '' },
            { selected: '' },
            { selected: '' }
        ],
        qrcode: {},
        contactame_selected: 'whatsapp',
        contactame: {
            tipo: 'whatsapp',
            texto: 'Contáctame',
            link: '',
            saludo_contacto: '',
        },
        redes_usuario: [
            { status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1,ICONO: '' },
        ],
        redes_usuario_eliminadas: [],
        mosaicos_eliminados: [],
        select: '',
        mosaicos: [
            { tipo: '' },
        ],
        codigos: {},
        codigo_bandera: '',
        premium: true,
        boton_custom: {
            texto: '',
            link: '',
        },
        hashtag: "",
        pass_publi: "",
        num_visitas: 0,
        permalinkRefiere: "",
        primerPago: "", 
        url_redireccion: '',
        perfil_publico: false,
        es_usuario_empresarial: false,
        custom_save_contact: null
    },
    watch: {
        perfil_publico: {
            handler() {
                console.log(this.perfil_publico);
            }
        },
        id_usuario: {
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
    },
    mounted: async function() {
        console.log("Vue cargado correctamente!")
        this.newUrl = await this.recortarURL(window.location.href)
        var items = [];
        let permisos;
        this.permalink = this.getPermalinkFromURL();
        console.log(this.permalink)
        
        await $.getJSON("../assets/js/countries-data.json", function(data) {
            
            $.each(data, function(key, val) {
                items.push(val);
            });
        });
        this.codigos = items;
        let th = this;
        let arrows;
        if (KTUtil.isRTL()) {
            arrows = {
                leftArrow: '<i class="la la-angle-right"></i>',
                rightArrow: '<i class="la la-angle-left"></i>'
            }
        } else {
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
        }
        
        $('#fecha_nacimiento').datepicker({
            rtl: KTUtil.isRTL(),
            orientation: "top left",
            templates: arrows,
            format: 'dd/mm/yyyy',
            language: "es",
            endDate: new Date()
        }).on("changeDate", () => {
            let fecha = $('#fecha_nacimiento').val().split("/");
            th.fecha_nac = `${fecha[2]}-${fecha[1]}-${fecha[0]}`;
          
        });
        this.repo = global_public_repo
        let imagen_producto = new KTImageInput('imagen');
        imagen_producto.on('change', function(imageInput) {
            $("#image-wrapper").css("background-position", `center`);
        });

        let imagen_profile = new KTImageInput('imagen_profile');
        imagen_profile.on('change', function(imageInput) {
            $("#image-wrapper").css("background-position", `center`);
        });

        const fondo_producto = new KTImageInput('fondo');
        fondo_producto.on('change', function(imageInput) {
            $("#image-wrapper-fondo").css("background-position", `center`);
        });

        const fondo_profile = new KTImageInput('fondo_profile');
        fondo_profile.on('change', function(imageInput) {
            $("#image-wrapper-fondo").css("background-position", `center`);
        });

        let logo_empresa = new KTImageInput('logo_empresa');
        logo_empresa.on('change', function(imageInput) {
            $("#image-wrapper-logo-empresa").css("background-position", `center`);
        });
        /*  const imagen_buzz= new KTImageInput('fondo');
         imagen_buzz.on('change', function(imageInput) {
              $("#image-input-wrapper0").css("background-position", `center`);
         }); */
        // qr generador 

        this.qrcode.init = new QRCode(document.getElementById("qr-buzz-user"), {
            width: 120,
            height: 120
        });
        //input masks
        //Métodos

        //inicializa el selector de códigos de teléfono
        
        await $("#txtWhatsapp").CcPicker();

        $("#txtWhatsapp").on("countrySelect", function(e, i){
            console.log(i)
            app.codigo_bandera = i.phoneCode;
        });

        

        //Obtener todas las redes sociales
        await this.obtener_redes_sociales();

        // permisos = await this.getPermisos();

        // Validando si el usuario que ve la vista tiene permisos de empresas
        // Si es así, restringirle el accesos a ciertos componenetes.
        if (permisos) {
            this.es_usuario_empresarial = true;
        }
        // Valida si hay un Id
        if (permalink) {
            console.log("Hay permalink!")
            this.permalink = permalink;
            console.log(this.permalink);
            this.vistaNuevoUsuario = false;
            await this.obtener_producto();
            await this.generar_qr(permalink)
        }

        await this.eliminar_imagen_duplicada(); //Verifica si existe una imagen duplicada
      /*   console.log(this.link_redes); */
    },

    methods: {
        recortarURL(url) {
            // Divide la URL en segmentos usando '/' como delimitador
            var segmentos = url.split('/');
            
            // Elimina los últimos segmentos hasta alcanzar la longitud deseada
            // Suponiendo que siempre queremos eliminar los últimos dos segmentos
            // "editar-usuario/Permalink"
            if (segmentos.length > 2) {
                segmentos.splice(-2, 2);
            }
            
            // Une los segmentos de nuevo en una URL
            var urlRecortada = segmentos.join('/');
            
            // Asegúrate de que la URL termine con '/'
            if (!urlRecortada.endsWith('/')) {
                urlRecortada += '/';
            }
            return urlRecortada;
        },
        getPermalinkFromURL() {
            const url = window.location.href;
            const permalink = url.split('/').pop(); // Extrae el permalink de la URL
            return permalink;
        },
        validar_link: function(value, tipo = "") {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                let url = "http://" + value; 
                if(tipo === "link_contacto" && this.contactame.tipo === "otro") this.contactame.link = url;
                if(tipo === "pagina_web") this.pagina_web = url;
            } 
            this.validar_codigo_banderas();
        },
        validar_codigo_banderas: function(primeraCarga = false) {
            if(this.contactame.tipo==='whatsapp') {
                $(".cc-picker").show();
                let resultado;
                this.contactame.numero = this.contactame.link;
                console.log(this.contactame.numero, "num de tel");
                console.log(this.contactame.link, "link de contacto");

                if(primeraCarga) {

                    //prueba desde 1 hasta 4 dígitos para un código de país válido
                    for(i = 1; i <= 4; i++ ){
                        if(this.contactame.link) {
                            let codigo = (this.contactame.link).slice(0,i);

                            resultado = this.codigos.find( pais => pais.phoneCode === codigo);
                            //guarda el último código cuyo resultado fue encontrado
                            if(resultado) {
                                this.codigo_bandera = codigo;
                                break;
                            };
                        }
                         
                    }
                    this.contactame.link = (this.contactame.link).replace(this.codigo_bandera,'')
                }
                else {
                    console.log("cortar");
                    if(this.contactame.link.length > 12) {
                        this.contactame.link = (this.contactame.link).slice(-10);
                        if(this.contactame.numero) {
                            this.codigo_bandera = this.contactame.numero.replace(this.contactame.link,'');
                            console.log("se corta");
                        }

                    }
                    
                }

                resultado = this.codigos.find( pais => pais.phoneCode === this.codigo_bandera);
                if(resultado){ $("#txtWhatsapp").CcPicker("setCountryByCode",resultado.code);
                }else $("#txtWhatsapp").CcPicker("setCountryByCode","mx");

            }else{
                this.codigo_bandera='';
                 $(".cc-picker").hide();
            }
        },
        validar_prefijo_url_redes_usuario: function(value, index) {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                url = "http://" + value;
                this.redes_usuario[index].LINK = url;
            }
        },

        validar_prefijo_url_wame: function(value) {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                url = "http://" +"wa.me/"+ value+"/"+"?text=Hola,%20te%20contacto%20a%20través%20de%20tu%20BUZZ%20card."; 
                this.mosaico.LINK = url;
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
        crear_permalink() {
            if (!this.vistaNuevoUsuario || this.isPermalinkEdited) return;
            this.permalink = $("#textNombre").val().trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi, '');
            this.permalink_profile = this.permalink;
            this.generar_qr(this.permalink);
        },
        crear_permalink_profile() {
            this.permalink_profile = this.permalink_profile.trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi, '');
        },
        editar_permalink() {
            this.isPermalinkEdited = true; // Se ha editado manualmente
        },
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
        async getRedesUsuario() {
            const resRedesUsuario = await axios.get(global_apiserver + '/public/buzzmexico/redessociales/from/usuario/?usuario=' + this.id_usuario);
            if (resRedesUsuario.data.response === 'success') {
                const data = resRedesUsuario.data.data;
                this.redes_usuario = data.map(red_usuario => {
                    red_usuario.status = 'database';
                    red_usuario.PERMISO_EDICION = red_usuario.PERMISO_EDICION == 1;
                    return red_usuario;
                });
            } else {
                this.redes_usuario = [{ status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1, ICONO: '', PERMISO_EDICION: true }];
            }
            console.log(this.redes_usuario.ICONO);
        },

        /*obtener_mosaicos: async function() {
            let i = 0;
            await axios
                .get(
                    global_apiserver + '/private/buzzmexico/mosaicos/?id=' + this.id_usuario
                )
                .then(response => {
                    this.mosaicos = response.data.data;

                    let redes = []
                    if (this.mosaicos === undefined) {
                        this.mosaicos = [];
                        this.mosaicos.push({ TIPO: '', IMAGEN: null })
                        app.$set(this.mosaicos, 0, this.mosaicos[0])
                    } else {
                        for (i = 0; i < this.mosaicos.length; i++) {
                            this.mosaicos[i].archivo_ruta = null;

                            if (this.mosaicos[i].IMAGEN != null) {
                                this.mosaicos[i].IMAGEN_M = GLOBAL_PUBLIC_REPO + "/" + this.mosaicos[i].IMAGEN;

                            }
                            if (this.mosaicos[i].TIPO == "redes") {


                                this.mosaicos[i].REDES_SOCIALES = JSON.parse(this.mosaicos[i].REDES_SOCIALES);
                                this.mosaicos[i].redsocial1 = this.mosaicos[i].REDES_SOCIALES[0].TIPO;
                                this.mosaicos[i].redsocial2 = this.mosaicos[i].REDES_SOCIALES[1].TIPO;
                                this.mosaicos[i].redsocial3 = this.mosaicos[i].REDES_SOCIALES[2].TIPO;
                                this.mosaicos[i].link1 = this.mosaicos[i].REDES_SOCIALES[0].LINK;
                                this.mosaicos[i].link2 = this.mosaicos[i].REDES_SOCIALES[1].LINK;
                                this.mosaicos[i].link3 = this.mosaicos[i].REDES_SOCIALES[2].LINK;
                            }

                        }
                    }

                    this.mosaicos = this.mosaicos.map(mosaico => {
                        mosaico.status = 'databese'
                        return mosaico;
                    })



                })
                .catch(error => {})
        },*/

        // Mostrar mosaico sin necesidad de dar clic en "Agregar"
        obtener_mosaicos: async function() {
            await axios
                .get(
                    global_apiserver + '/public/buzzmexico/mosaicos/?id=' + this.id_usuario
                )
                .then(response => {
                    // Asignar respuesta a los mosaicos
                    this.mosaicos = response.data.data;
        
                    // Verificar si los mosaicos están vacíos o indefinidos
                    if (!this.mosaicos || this.mosaicos.length === 0) {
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
                            mosaico.status = 'databese';
                            return mosaico;
                        });
                    }
                })
                .catch(error => {
                    console.error("Error al obtener los mosaicos:", error);
                });
        },
        

        obtener_link: async function() {
            await axios
                .get(
                    global_apiserver + '/public/buzzmexico/redessocialeslinks/?id=' + this.id_usuario
                )
                .then(response => {
                    this.link_redes = response.data.data;
                    this.link_redes = this.link_redes.map(red => {
                        red.status = 'database'
                        return red;
                    });
                    if (this.link_redes.length >= 1) {
                        this.redes_usuario = this.link_redes;
                    }
                })
                .catch(error => {})
            await this.obtener_mosaicos();
        },
        generar_qr: async function(permalink) {
            if (await !this.validacion_permalink()) return;
            let link = `https://hola.buzz/c/${permalink}`;
            this.qrcode.init.makeCode(link);
            this.qrcode.link = link;
        },
        descargar_qr: function() {
            let uri = document.querySelector('#qr-buzz-user').querySelector('img').src;
            let link = document.createElement("a");
            link.download = this.nombre.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replaceAll(" ", "-") + '.jpg';
            link.href = uri;
            document.getElementById("qr-buzz-user").appendChild(link);
            link.click();
            document.getElementById("qr-buzz-user").removeChild(link);
            delete link;
        },
        obtener_producto: async function() {
            let th = this;
            await axios
            .get(
                 global_apiserver + '/public/buzzmexico/usuario/?usuario='+this.permalink
                )
            .then(async (response) => {
                console.log('usuario:')
                let usuario = response.data.data;
               console.log(usuario)
                if (usuario.CONTACTAME) {
                    this.contactame = {...JSON.parse(usuario.CONTACTAME)};
                    //if(this.contactame.tipo==='whatsapp') {
                        this.validar_codigo_banderas(true);
                    //}
                }
                if (usuario.BOTON_CUSTOM) this.boton_custom = JSON.parse(usuario.BOTON_CUSTOM);
                this.permalink_profile = usuario.PERMALINK_PROFILE;
                this.imagen = usuario.FOTO;
                this.imagen_profile = usuario.FOTO_PROFILE;
                this.fondo = usuario.FONDO;
                this.fondo_profile = usuario.FONDO_PROFILE;
                this.logo_empresa = usuario.LOGO_EMPRESA;
                this.perfil_publico = usuario.HABILITAR_PERFIL_PUBLICO == 1;
                 if(this.imagen !== null) {
                    $("#image-wrapper").css("background-image", `url('${this.repo}/${this.imagen}')`)
                                       .css("background-position", `center`); 
                } 
                if(this.imagen_profile !== null) {
                    $("#image-wrapper-profile").css("background-image", `url('${this.repo}/${this.imagen_profile}')`)
                                       .css("background-position", `center`); 
                } 
                if(this.fondo) {
                    $("#image-wrapper-fondo").css("background-image", `url('${this.repo}/${this.fondo}')`)
                                       .css("background-position", `center`);
                }
                if(this.fondo_profile) {
                    $("#image-wrapper-fondo-profile").css("background-image", `url('${this.repo}/${this.fondo_profile}')`)
                                       .css("background-position", `center`);
                }
                if(this.logo_empresa) {
                    $("#image-wrapper-logo-empresa").css("background-image", `url('${this.repo}/${this.logo_empresa}')`)
                                       .css("background-position", `center`);
                }
               
                // Las suscripciones ahora son eliminadas, por lo que todos los usuarios pasan a ser PRO
                // this.premium=true;

                if(usuario.TIPO == "premium")
                {
                    this.premium=true;
               
                }
                else
                {
                   
                    this.premium=false;
                }
                this.imagen = usuario.FOTO;
                this.nombre = usuario.NOMBRE;
                this.email = usuario.EMAIL;
                this.email_2 = usuario.EMAIL_2;
                this.fecha_nac = usuario.FECHA_NACIMIENTO;
                this.pagina_web = usuario.PAGINA_WEB;
                this.activo = usuario.ACTIVO == 1 ? true : false ;
                this.verificado = usuario.VERIFICADO == 1 ? true : false;
                this.empresa = usuario.EMPRESA;
                this.puesto = usuario.PUESTO;
                this.telefono = usuario.TELEFONO;
                this.telefono_2 = usuario.TELEFONO_2;
                this.id_usuario = usuario.ID;
                this.color_selected.selected= usuario.COLOR;
                this.hashtag = usuario.HASHTAGS_USUARIO;
                this.pass_publili = usuario.PASSWORD_PERFIL;
                this.num_visitas = usuario.VIEWS;
                this.permalinkRefiere = usuario.PERMALINK_REFIERE;
                this.primerPago = usuario.PRIMER_PAGO;
                this.url_redireccion = usuario.URL_REDIRECCION;
                this.tamano_logo = usuario.TAMANO_LOGO;
                this.custom_save_contact = usuario.CUSTOM_SAVE_CONTACT;
                if(this.fecha_nac) {
                    let fecha = this.fecha_nac.split("-");
                    $("#fecha_nacimiento").datepicker("setDate", new Date(fecha[0], parseInt(fecha[1]) - 1, fecha[2]));
                }
                axios.get(global_apiserver + '/public/website/sitio/').then(response => {
                    console.log(response.data.data['LINK_CARD']);
                    if(response.data.data['LINK_CARD'])
                        th.url = `${response.data.data['LINK_CARD']}${usuario.PERMALINK}`;
                    });
                    await this.obtener_link();
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        obtenerIdUsuario: async function() {
            const respUsuario = await axios.get(global_apiserver + '/public/buzzmexico/usuario/?usuario=' + this.permalink);
            if (respUsuario.data.response === 'success') {
                const usuario = respUsuario.data.data;
                this.id_usuario = usuario.ID;

                return true;
            } else {
                return false;
            }
        },
        limpiar:  function() {
               this.fecha_nac = ``;
                document.getElementById("fecha_nacimiento").value = "";

        },
        guardar_producto: async function(opcion) {
            // Eliminar acentos del permalink
            this.permalink = this.eliminarAcentos(this.permalink);
            this.permalink_profile = this.eliminarAcentos(this.permalink_profile);
        
            if (this.contactame.tipo === 'whatsapp') {
                this.contactame.link = $('#txtWhatsapp_phoneCode').val() + '' + $('#txtWhatsapp').val();
            }
            if (!this.validacion_permalink()) return toastr.error("El permalink contiene caracteres no permitidos");
            if (!this.validacion_email()) return toastr.error("Por favor ingresa Email ");
            if (this.boton_custom.link.trim() && !(this.boton_custom.link.startsWith('http://') || this.boton_custom.link.startsWith('https://'))) {
                return toastr.error("Por favor ingresa un link valido, debe comenzar con http:// o https://");
            }
            // KTApp.blockPage({
            //     overlayColor: '#000000',
            //     state: 'warning', // a bootstrap color
            //     size: 'lg' //available custom sizes: sm|lg
            // });
            let th = this;
            let tipo;
            await this.subir_imagen();
            await this.subir_imagen_profile();
            await this.subir_fondo();
            await this.subir_fondo_profile();
            await this.subir_logo_empresa();
        
            // Las suscripciones ahora son eliminadas, por lo que todos los usuarios pasan a ser PRO
            // tipo = "premium";
        
            if (this.premium == true) {
                tipo = "premium";
            } else {
                tipo = "freemium";
            }
            let post_data = {
                FOTO: this.imagen,
                FOTO_PROFILE: this.imagen_profile,
                LOGO_EMPRESA: this.logo_empresa,
                NOMBRE: this.nombre,
                PERMALINK: this.permalink,
                PERMALINK_PROFILE: this.permalink_profile,
                EMAIL: this.email,
                EMAIL_2: this.email_2 ? this.email_2 : null,
                FECHA_NACIMIENTO: this.fecha_nac ? this.fecha_nac : null,
                PAGINA_WEB: this.pagina_web ? this.pagina_web : null,
                ACTIVO: this.activo ? 1 : 0,
                VERIFICADO: this.verificado ? 1 : 0,
                EMPRESA: this.empresa ? this.empresa : null,
                PUESTO: this.puesto,
                TELEFONO: this.telefono,
                TELEFONO_2: this.telefono_2 ? this.telefono_2 : null,
                FONDO: this.fondo,
                FONDO_PROFILE: this.fondo_profile,
                COLOR: this.color_selected.selected,
                CONTACTAME: JSON.stringify(this.contactame),
                BOTON_CUSTOM: JSON.stringify(this.boton_custom),
                TIPO: tipo,
                HASHTAGS_USUARIO: this.hashtag,
                URL_REDIRECCION: this.url_redireccion,
                TAMANO_LOGO: this.tamano_logo,
                PASSWORD_PERFIL: this.pass_publi,
                HABILITAR_PERFIL_PUBLICO: this.perfil_publico ? 1 : 0,
                CUSTOM_SAVE_CONTACT: this.custom_save_contact
            }
            console.log(post_data.HABILITAR_PERFIL_PUBLICO, "wia");
            const respPost = await axios.post(global_apiserver + '/public/buzzmexico/usuario/', post_data);
        
            let alertSwal = null;
            if (respPost.data.response === 'success') {
                this.id_usuario = respPost.data.id;
                await this.gestionarMosaicos();
                await this.gestionarLinksRedes();
                
                let alertSwal = null;
                this.opcion = opcion;
                // KTApp.unblockPage();
            } else {
                // KTApp.unblockPage();
                alertSwal = await this.showAlert({
                    title: "Algo anda mal!",
                    text: respPost.data.message,
                    icon: "error",
                    confirmButtonText: "Ok"
                });
            }
            // KTApp.unblockPage();
        
        
        },
        editar_producto: async function(opcion) {
            this.length_mosaicos = this.mosaicos.length;
        
            let newContactame = {};
            Object.assign(newContactame, this.contactame);
            if (this.contactame.tipo === 'whatsapp') {
                newContactame.link = this.codigo_bandera + this.contactame.link;
            }
        
            // Eliminar acentos del permalink
            this.permalink = this.eliminarAcentos(this.permalink);
            this.permalink_profile = this.eliminarAcentos(this.permalink_profile);
        
            if (!this.validacion_permalink()) return toastr.error("El permalink contiene caracteres no permitidos");
            if (!this.validacion_email()) return toastr.error("Por favor ingresa Email ");
            if (this.boton_custom.link.trim() && !(this.boton_custom.link.startsWith('http://') || this.boton_custom.link.startsWith('https://'))) {
                return toastr.error("Por favor ingresa un link valido, debe comenzar con http:// o https://");
            }
            // KTApp.blockPage({
            //     overlayColor: '#000000',
            //     state: 'warning', // a bootstrap color
            //     size: 'lg' //available custom sizes: sm|lg
            // });
        
            if (this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0) {
                this.imagen = null;
            } else {
                await this.subir_imagen();
            }
            if (this.button_quitar_imagen_profile && document.querySelector('[name="imagen_profile"]').files.length === 0) {
                this.imagen_profile = null;
            } else {
                await this.subir_imagen_profile();
            }
            if (this.button_quitar_fondo && document.querySelector('[name="fondo"]').files.length === 0) {
                this.fondo = null;
            } else {
                await this.subir_fondo();
            }
            if (this.button_quitar_fondo_profile && document.querySelector('[name="fondo_profile"]').files.length === 0) {
                this.fondo_profile = null;
            } else {
                await this.subir_fondo_profile();
            }
            if (this.button_quitar_logo_empresa && document.querySelector('[name="logo_empresa"]').files.length === 0) {
                this.logo_empresa = null;
            } else {
                await this.subir_logo_empresa();
            }
            let tipo;
            // Las suscripciones ahora son eliminadas, por lo que todos los usuarios pasan a ser PRO
            // tipo = "premium";
        
            if (this.premium == true) {
                tipo = "premium";
                if (this.primerPago !== "1") {
                    const respMes = await axios.put(global_apiserver + '/public/buzzmexico/usuario/mes_gratis/?permalinkRefiere=' + this.permalinkRefiere).
                    then(function(response) {
                        console.log(response);
                    }).
                    catch(function(error) {
                        console.log(error);
                    });
                    this.primerPago = "1";
                }
            } else {
                tipo = "freemium";
            }
            var put_data = "";
            if (this.imagen_profile == null) {
                put_data = {
                    ID: this.id_usuario,
                    FOTO: this.imagen,
                    FOTO_PROFILE: this.imagen,
                    LOGO_EMPRESA: this.logo_empresa,
                    NOMBRE: this.nombre,
                    PERMALINK: this.permalink,
                    PERMALINK_PROFILE: this.permalink_profile,
                    EMAIL: this.email,
                    EMAIL_2: this.email_2 ? this.email_2 : null,
                    FECHA_NACIMIENTO: this.fecha_nac ? this.fecha_nac : null,
                    PAGINA_WEB: this.pagina_web ? this.pagina_web : null,
                    ACTIVO: this.activo ? 1 : 0,
                    VERIFICADO: this.verificado ? 1 : 0,
                    EMPRESA: this.empresa ? this.empresa : null,
                    PUESTO: this.puesto,
                    TELEFONO: this.telefono,
                    TELEFONO_2: this.telefono_2 ? this.telefono_2 : null,
                    COLOR: this.color_selected.selected,
                    FONDO: this.fondo,
                    FONDO_PROFILE: this.fondo_profile,
                    CONTACTAME: JSON.stringify(newContactame),
                    BOTON_CUSTOM: JSON.stringify(this.boton_custom),
                    TIPO: tipo,
                    HASHTAGS_USUARIO: this.hashtag,
                    PASSWORD_PERFIL: this.pass_publi,
                    PRIMER_PAGO: this.primerPago,
                    URL_REDIRECCION: this.url_redireccion,
                    TAMANO_LOGO: this.tamano_logo,
                    HABILITAR_PERFIL_PUBLICO: this.perfil_publico ? 1 : 0,
                    CUSTOM_SAVE_CONTACT: this.custom_save_contact
                };
            } else {
                put_data = {
                    ID: this.id_usuario,
                    FOTO: this.imagen,
                    FOTO_PROFILE: this.imagen_profile,
                    LOGO_EMPRESA: this.logo_empresa,
                    NOMBRE: this.nombre,
                    PERMALINK: this.permalink,
                    PERMALINK_PROFILE: this.permalink_profile,
                    EMAIL: this.email,
                    EMAIL_2: this.email_2 ? this.email_2 : null,
                    FECHA_NACIMIENTO: this.fecha_nac ? this.fecha_nac : null,
                    PAGINA_WEB: this.pagina_web ? this.pagina_web : null,
                    ACTIVO: this.activo ? 1 : 0,
                    VERIFICADO: this.verificado ? 1 : 0,
                    EMPRESA: this.empresa ? this.empresa : null,
                    PUESTO: this.puesto,
                    TELEFONO: this.telefono,
                    TELEFONO_2: this.telefono_2 ? this.telefono_2 : null,
                    COLOR: this.color_selected.selected,
                    FONDO: this.fondo,
                    FONDO_PROFILE: this.fondo_profile,
                    CONTACTAME: JSON.stringify(newContactame),
                    BOTON_CUSTOM: JSON.stringify(this.boton_custom),
                    TIPO: tipo,
                    HASHTAGS_USUARIO: this.hashtag,
                    PASSWORD_PERFIL: this.pass_publi,
                    PRIMER_PAGO: this.primerPago,
                    URL_REDIRECCION: this.url_redireccion,
                    TAMANO_LOGO: this.tamano_logo,
                    HABILITAR_PERFIL_PUBLICO: this.perfil_publico ? 1 : 0,
                    CUSTOM_SAVE_CONTACT: this.custom_save_contact
                };
            }
            console.log(put_data)
            const respEditar = await axios.put(global_apiserver + '/public/buzzmexico/usuario/sin_opcion/', put_data);
        
            let alertSwal = null;
            if (respEditar.data.response === 'success') {
                try {
                    await this.gestionarLinksRedes();
                await this.gestionarMosaicos();
                this.opcion = opcion;
                localStorage.setItem('usuariosModificados', 'true');
                Swal.fire({
                    title: '¡Excelente!',
                    text: "Se ha actualizado el usuario",
                    icon: 'success',

                    confirmButtonColor: '#3085d6',

                    confirmButtonText: 'Continuar'
                  })
                } catch (error) {
                    
                }
                // KTApp.unblockPage();
            } else if(respEditar.data.response === 'warning'){
                Swal.fire({
                    title: '¡No se ha podido actualizar el usuario!',
                    text: `${respEditar.data.message}`,
                    icon: 'warning',

                    confirmButtonText: 'Continuar'
                  })

                // KTApp.unblockPage();
                // alertSwal = await this.showAlert({
                //     title: "¡Algo anda mal!",
                //     text: respEditar.data.message,
                //     icon: "error",
                //     confirmButtonText: "Ok"
                // });
            }
        
            // KTApp.unblockPage();
        },        
        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },
        subir_imagen: async function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_producto = document.querySelector('[name="imagen"]').files;

            if(imagen_producto){                                      
                    
                if (imagen_producto[0].size > 500000) { //Imagenes mayores a 500 kb se comprimen conservando formato png
                    var imgComprimida = await this.comprimirImg(imagen_producto[0]);                        

                    //Convertir de tipo Blob a File png
                    let imagenCardFile = new File([imgComprimida], imgComprimida.name = "file.png", { type: "image/png" });                        
                    if (imagen_producto.length > 0) {
                        formData.append('myFile', imagenCardFile);
                    }                       
                    console.log(imagenCardFile);
                } else {

                    //Compresión imagen
                    var imagenCard = await new Promise((resolve, reject) => {
                        new Compressor(imagen_producto[0], {
                            success: resolve,
                            error: reject
                        });
                    });
                    //Convertir de tipo Blob a File
                    let imagenCardFile = new File([imagenCard], imagenCard.name, { type: imagenCard.type });
                    if (imagen_producto.length > 0) {
                        formData.append('myFile', imagenCardFile);
                    }
                    console.log(imagenCardFile);

                }                                                                                                                       
                
            }


            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.imagen = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        
        subir_imagen_profile: async function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="imagen_profile"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_profile = document.querySelector('[name="imagen_profile"]').files;


            if(imagen_profile){                                      
                    
                if (imagen_profile[0].size > 500000) { //Imagenes mayores a 500 kb se comprimen conservando formato png
                    var imgComprimida = await this.comprimirImg(imagen_profile[0]);                        

                    //Convertir de tipo Blob a File png
                    let imagenProfilePublic = new File([imgComprimida], imgComprimida.name = "file.png", { type: "image/png" });                        
                    if (imagen_profile.length > 0) {
                        formData.append('myFile', imagenProfilePublic);
                    }                       
                    console.log(imagenProfilePublic);
                } else {

                    //Compresión imagen
                    var imagenCard = await new Promise((resolve, reject) => {
                        new Compressor(imagen_profile[0], {
                            success: resolve,
                            error: reject
                        });
                    });
                    //Convertir de tipo Blob a File
                    let imagenProfilePublic = new File([imagenCard], imagenCard.name, { type: imagenCard.type });
                    if (imagen_profile.length > 0) {
                        formData.append('myFile', imagenProfilePublic);
                    }
                    console.log(imagenProfilePublic);

                }                                                                                                                       
                
            }

            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        console.log(response)
                        th.imagen_profile = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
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

        subir_fondo: async function() {
            const th = this;
            const formData = new FormData();
            if (document.querySelector('[name="fondo"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            const fondo_producto = document.querySelector('[name="fondo"]').files;
            //Compresión imagen
            var fondoCard = await new Promise((resolve, reject) => {
                new Compressor(fondo_producto[0], {
                    success: resolve,
                    error: reject
                });
            });
            //Convertir de tipo Blob a File
            let fondoCardFile = new File([fondoCard], fondoCard.name, { type: fondoCard.type });
            if (fondo_producto.length > 0) {
                formData.append('myFile', fondoCardFile);
            }

            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.fondo = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        subir_fondo_profile: async function() {
            const th = this;
            const formData = new FormData();
            if (document.querySelector('[name="fondo_profile"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            const fondo_profile = document.querySelector('[name="fondo_profile"]').files;
            //Compresión imagen
            var fondoProfile = await new Promise((resolve, reject) => {
                new Compressor(fondo_profile[0], {
                    success: resolve,
                    error: reject
                });
            });
            //Convertir de tipo Blob a File
            let fondoProfileFile = new File([fondoProfile], fondoProfile.name, { type: fondoProfile.type });
            if (fondo_profile.length > 0) {
                formData.append('myFile', fondoProfileFile);
            }

            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        console.log(response)
                        th.fondo_profile = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        subir_logo_empresa: async function() {
            const th = this;
            const formData = new FormData();
            if (document.querySelector('[name="logo_empresa"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            const logo_empresa = document.querySelector('[name="logo_empresa"]').files;
            //Compresión imagen
            var logoEmpresa = await new Promise((resolve, reject) => {
                new Compressor(logo_empresa[0], {
                    success: resolve,
                    error: reject
                });
            });
            //Convertir de tipo Blob a File
            let logoEmpresaFile = new File([logoEmpresa], logoEmpresa.name, { type: logoEmpresa.type });
            if (logo_empresa.length > 0) {
                formData.append('myFile', logoEmpresaFile);
            }

            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.logo_empresa = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        validacion_permalink: function() {
            let regExpPermalink = new RegExp(/^[A-Za-z0-9_-]+$/g);
            let res = regExpPermalink.test(this.permalink.trim());
            return res;
        },
        validacion_email: function() {
            let emails = new RegExp(/\S+@\S+\.\S+/);
            let res2 = emails.test(this.email.trim());
            return res2;
        },
        opciones: function(opcion) {
            //Actualizar y Seguir
            if (opcion === 1) {  window.location.reload() }

            //Guardar/Actualizar y Agregar Nuevo
            if (opcion === 2) {  window.location.reload() }

            //Guardar/Actualizar y Salir
            if (opcion === 3) { 
                let vieneDeEmpresa = localStorage.getItem('vistaUsuarioVisitada');
                return window.location.href =`${this.newUrl}/empresa/${this.permalink}`
                // if (vieneDeEmpresa == '1') {
                //     location.href = "./?view=usuario-r-buzz&menu=usuario-r-buzz";                    
                // } else if (vieneDeEmpresa == '2'){
                //     location.href = "./?view=usuario-lista-usuarios-empresariales&menu=usuario-lista-usuarios-empresariales";                    
                // } else {
                //     location.href = "./?view=usuario-r-buzz&menu=usuario-r-buzz";                    
                // }                    
            
            }

        },
        modificarContactame: function() {
            this.contactame.saludo_contacto = '';
            this.contactame.link = '';
            this.validar_codigo_banderas();

        },
        agregarMosaico: function() {
            this.mosaicos.push({ TIPO: '', status: 'none', IMAGEN: null, archivo_ruta: null, MENSAJE:'Hola, te contacto a través de tu BUZZ card.', OCULTO: '0', MOSTRAR: '1'}, )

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
        colapsarGrupoTitulo: function(idx) {
            if(this.mosaicos[idx].MOSTRAR === "0"){
                this.mosaicos[idx].MOSTRAR = "1";
            } else
            {
                this.mosaicos[idx].MOSTRAR = "0";
            }
        },
        agregarRedSocial: function() {
            const tamano_redes = this.redes_usuario.filter(red => red.status !== 'deleted').length;
            if (tamano_redes == 4) return;
            this.redes_usuario.push({ status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: tamano_redes + 1 ,ICONO: '', PERMISO_EDICION:true});
        },
        eliminarRedSocial: function(red_usuario, idx) {
            if (red_usuario.status === 'none') {
                this.redes_usuario.splice(idx, 1);
            } else {
                this.redes_usuario_eliminadas.push(red_usuario);
                this.redes_usuario.splice(idx, 1);
            }

        },
        eliminarMosaico: function(mosaico, idx) {
            if (mosaico.status === 'none') {
                this.mosaicos.splice(idx, 1);
            } else {

                this.mosaicos_eliminados.push(mosaico);
                this.mosaicos.splice(idx, 1);
            }

        },
        modificarRedSocial: function(red) {

            if (red.status === 'database') {
                red.status = 'updated';
            }

        },
        gestionarMosaicos: async function() {
            let size
            let guardar = this.guardar;
            if (this.mosaicos_eliminados.length > 0) {
                await this.eliminarmosaicosDB();
            }
            this.mosaicos.forEach(async(mosaico, idx) => {
                mosaico.ORDEN = idx + 1;


                if (mosaico.ID) {
                    size = this.length_mosaicos;

                    await this.modificarMosaico(mosaico, size, guardar);

                } else {
                    guardar++;
                    await this.insertarMosaico(mosaico, this.id_usuario, size);

                }
            })


        },
        gestionarLinksRedes: async function() {
            if (this.redes_usuario_eliminadas.length > 0) {
                await this.eliminarRedesDB();
            }

            for (let i = 0; i < 4; i++) {
                if (this.redes_usuario[i]) {
                    let red = this.redes_usuario[i];
                    red.ORDEN = i + 1;
                    if(red.ID) {
                        await this.modificarRedDB(red);
                    } else {
                        await this.insertarRedDB(red,this.id_usuario);
                        console.log(this.id_usuario);
                    }
                }
            }
           
        },
        eliminarRedesDB: async function() {

            this.redes_usuario_eliminadas.forEach(async(red) => {
                const eliminado = await axios.delete(`${global_apiserver}/public/buzzmexico/redes_usuario/?red_id=${red.ID}`);

            });
        },
        eliminarmosaicosDB: async function() {

            this.mosaicos_eliminados.forEach(async(mosaico) => {
                await axios.delete(`${global_apiserver}/public/buzzmexico/mosaico/?mosaico_id=${mosaico.ID}`);

            });
        },
        modificarRedDB: async function(red) {
            const put_data = {
                ID_RED_SOCIAL: red.ID_RED_SOCIAL,
                LINK: red.LINK,
                ORDEN: red.ORDEN
            };
            const actualizado = await axios.put(`${global_apiserver}/public/buzzmexico/redes_usuario/?red_id=${red.ID}`,
                put_data);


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
                OCULTO: mosaico.OCULTO
            };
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

            if (put_data.TIPO !== "redes") {
                put_data.FECHA_INICIO = mosaico.FECHA_INICIO;
                put_data.FECHA_FIN = mosaico.FECHA_FIN;
            }
            if (put_data.TIPO !== "titulo") {
                put_data.MOSTRAR = '1';
            }

            await this.guardar_usu();
            await axios.put(`${global_apiserver}/public/buzzmexico/mosaico/?mosaico_id=${mosaico.ID}`,
                    put_data).then(function(response) {



                })
                .catch(function(error) {
                    console.log(error);
                });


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

        insertarRedDB: async function(red, usuario_id) {
            const post_data = {
                ID_RED_SOCIAL: red.ID_RED_SOCIAL,
                LINK: red.LINK,
                ORDEN: red.ORDEN
            };
            await axios.post(`${global_apiserver}/public/buzzmexico/redes_usuario/?usuario_id=${usuario_id}`,
                post_data);
            console.log(usuario_id);


        },
        up_array: function(idx) {
            this.mosaicos.splice(idx, 0, this.mosaicos.splice(idx - 1, 1)[0]);
            console.log(this.mosaicos);
        },
        down_array: function(idx) {
            this.mosaicos.splice(idx, 0, this.mosaicos.splice(idx + 1, 1)[0]);
            console.log(this.mosaicos);
        },
        insertarMosaico: async function(mosaico, id) {

            let post_data = {

                TIPO: mosaico.TIPO,
                LINK: mosaico.LINK,
                ORDEN: mosaico.ORDEN,
                TITULO: mosaico.TITULO,
                TEXTO: mosaico.TEXTO,
                MENSAJE: mosaico.MENSAJE,
                TELEFONO: mosaico.TELEFONO,
                MOSTRAR: mosaico.MOSTRAR,
                OCULTO: mosaico.OCULTO
            }
            if (post_data.TIPO === "imagen" || post_data.TIPO === "link" || post_data.TIPO === "pdf" || post_data.TIPO === "whats") {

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
            await axios.post(global_apiserver + '/public/buzzmexico/mosaicos/?usuario_id=' + id, post_data).then(function(response) {



            })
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
                        console.log("IMAGEN SUBIDA")
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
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
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        cambiarimagen: function(e, idx) {
            const file = e.target.files[0];

            if (file != undefined) {
                this.mosaicos[idx].IMAGEN_M = URL.createObjectURL(file);
                app.$set(this.mosaicos, idx, this.mosaicos[idx])
            }
        },
        eliminar_imagen: function(idx) {
            document.getElementById('mosaicoimg' + idx).src = `${this.newUrl}assets/images/no-image.png`
            this.mosaicos[idx].IMAGEN = null;
            this.mosaicos[idx].IMAGEN_M = null;
        },
        eliminar_imagen_duplicada: function() {
            for (let i = 0; i < this.mosaicos.length - 1; i++) { // Cambiado a length - 1
                if (this.mosaicos[i].IMAGEN_M === this.mosaicos[i + 1].IMAGEN_M) {
                    this.mosaicos[i + 1].IMAGEN_M = null;
                    console.log("Se eliminó imagen duplicada");
                }                
            }
        },        
        guardar_usu: async function() {
            this.guardar++;
            if (this.guardar == this.mosaicos.length) {
                console.log(this.permalink);
                let customer = '';
                await axios
                    .get(global_apiserver + "/public/buzzmexico/stripe/cliente?usuario=" + this.permalink)
                    .then(response => {
                        customer = response.data.data;
                    })
                    .catch(error => {
                        console.log(error);
                    });
                let secret = '';
                await axios
                    .get(global_apiserver + "/public/buzzmexico/stripe/suscripciones?usuario=" + this.permalink + "&customer=" + customer)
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
                        // KTApp.blockPage({
                        //     overlayColor: '#000000',
                        //     state: 'warning', // a bootstrap color
                        //     size: 'lg' //available custom sizes: sm|lg
                        // });
                        // this.opciones(this.opcion);
                    }
                })
            }

        },
        // getPermisos: async function() {
        //     let res_permisos = await axios.get(global_apiserver + "/private/administrador/permisos_empresa_usuario/permisos_usuario/");
        //     return res_permisos.data.data[0];
        // },
        showInputColor: function(color) {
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
        saveHexColor: function() {
            const colorPersonalizado = document.getElementById("HEX").value;
            const regExColor = /^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/;
            console.log(regExColor.test(colorPersonalizado));
            if (regExColor.test(colorPersonalizado)) {
                this.color_selected.selected = colorPersonalizado;
                console.log()
                return toastr.success("Color aplicado, asegúrate de guardar los cambios");
            } else {
                return toastr.error("El código hexadecimal no es valido.");
            }
        },
        mosaicoRutaActualizar: function(event, mosaico) {
            mosaico.archivo_ruta = event.target.value;
            this.$forceUpdate();
        },
        mosaicoRutaArchivo:  function(mosaico) {
            if(!mosaico.archivo_ruta) return "Ningún archivo seleccionado";
            return mosaico.archivo_ruta;
        },
        getPdfEnlace(mosaico) {
            return `${this.repo}/${mosaico.LINK}`;
        },
        eliminarAcentos(texto) {
            return texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        },
        //METODOS PARA MOSAICOS TIPO CARRUSEL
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
    },
    computed: {
    permalinkWithoutAccents() {
        return this.eliminarAcentos(this.permalink);
    }
}
});
axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaEmpresa: true,
        empresa_id: '',
        nombre: '',
        permalink: '',
        hashtag: '',
        terminacion_permalink: '',
        logo_formulario: null,
        tamano_logo: null,
        button_quitar_logo_formulario: false,
        foto_perfil: null,
        button_quitar_foto_perfil: false,
        logo_empresa_perfil: null,
        button_quitar_logo_empresa_perfil: false,
        tamano_logo_empresa: null,
        foto_portada: null,
        button_quitar_foto_portada: false,
        foto_perfil_publico: null,
        button_quitar_foto_perfil_publico: false,
        foto_portada_publica: null,
        button_quitar_foto_portada_publica: false,
        color_selected:  { selected: 'Azul' },
        foto_perfil_activa: true,
        foto_portada_activa: true,
        editar_redes_activa: true,
        usuarios_premium_activos: false,
        button_custom_text: '',
        url_custom_button: '',
        foto_perfil_publico_activa: true,
        foto_portada_publica_activa: true,
        perfil_verificado: true,
        habilitar_perfil_publico: true,
        redes_empresa: [
            { status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: 1 },
        ],
        redes_empresa_eliminadas: [],
        redes_sociales: [],
        mosaicos: [
            { tipo: '' },
        ],
        mosaicos_eliminados: [],
        button_quitar_imagen: false,
        link_redes: null,
        guardar: 0,
        length_mosaicos: 0,
        imagen_mosaico: null,
        pdf_mosaico: null,
        colores_degradado: ["#fb6456","#56a8e6","#ffe16b","#62f49c","#C65353","#416b8b"],
        es_usuario_empresarial: false,
        tipoFondo: 'degradado',
        colorSolido: '#fb6456',
        color_secundario: { secundario: 'Amarillo' },
        habilitar_seccion_sitio_web: true,
    },
    watch:
    {
        colores_degradado: {
            handler(val) {
                this.actualizar_degradado();
                this.colores_degradado = val;
            },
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
    mounted: async function() {
        let permisos;

        this.iniciar_imagenes();
        await this.obtener_redes_sociales();

        permisos = await this.get_permisos();

        if (permisos) {
            this.es_usuario_empresarial = true;
        }

        if ( permalink === null ) {
            //await this.obtener_permalink();
            this.vistaNuevaEmpresa = true;
            //await this.obtener_empresa();
            
        }
        else {
            this.permalink = permalink;
            this.vistaNuevaEmpresa = false;
            await this.obtener_empresa();
        }

        if(this.vistaNuevaEmpresa){
            this.actualizar_degradado();
        }
    },
    methods: {
        obtener_permalink: async function() {
            await axios.get( GLOBAL_APISERVER + '/private/administrador/permisos_empresa_usuario/permalink_empresa/')
                .then(response => {
                    this.permalink = response.data.data[0].PERMALINK;
                })
                .catch(error => {
                    console.log("Ha ocurrido un error: " + error);
                })
        },
        iniciar_imagenes() {
            let logo_formulario = new KTImageInput('logo_formulario');
            logo_formulario.on('change', function(imageInput) {
                $("#image-wrapper-logo-formulario").css("background-position", `center`);
            });

            let foto_perfil = new KTImageInput('foto_perfil');
            foto_perfil.on('change', function(imageInput) {
                $("#image-wrapper-foto-perfil").css("background-position", `center`);
            });
            let logo_empresa_perfil = new KTImageInput('logo_empresa_perfil');
            logo_empresa_perfil.on('change', function(imageInput) {
                $("#image-wrapper-logo-empresa-perfil").css("background-position", `center`);
            });

            let foto_portada = new KTImageInput('foto_portada');
            foto_portada.on('change', function(imageInput) {
                $("#image-wrapper-foto-portada").css("background-position", `center`);
            });

            let foto_perfil_publico = new KTImageInput('foto_perfil_publico');
            foto_perfil_publico.on('change', function(imageInput) {
                $("#image-wrapper-foto-perfil-publico").css("background-position", `center`);
            });

            let foto_portada_publica = new KTImageInput('foto_portada_publica');
            foto_portada_publica.on('change', function(imageInput) {
                $("#image-wrapper-foto-portada-publica").css("background-position", `center`);
            });
        },
        obtener_redes_sociales: async function() {
            await axios.get( GLOBAL_APISERVER + '/private/buzzmexico/redessociales/' )
                .then(response => {
                    this.redes_sociales = response.data.data;
                })
                .catch(error => {})
        },
        obtener_empresa: async function() {
            let th = this;
            await axios
            .get( GLOBAL_APISERVER + '/private/buzzmexico/empresa/?permalink=' + this.permalink )
            .then(async (response) => {
                let empresa = response.data.data;

                this.empresa_id = empresa.ID;
                this.nombre = empresa.NOMBRE;
                this.hashtag = empresa.HASHTAG;
                this.terminacion_permalink = empresa.TERMINACION_PERMALINK;
                this.logo_formulario = empresa.LOGO_FORMULARIO;
                this.usuarios_premium_activos = empresa.PREMIUM_ACTIVO == 0;
                this.habilitar_perfil_publico = empresa.HABILITAR_PERFIL_PUBLICO == 1;
                this.habilitar_seccion_sitio_web = empresa.HABILITAR_SECCION_SITIO_WEB ==1;
                this.tamano_logo = empresa.TAMANO_LOGO;
                if ( this.logo_formulario !== null ) {
                    $("#image-wrapper-logo-formulario").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.logo_formulario}')`)
                        .css("background-position", `center`); 
                }
                this.color_selected.selected = empresa.COLOR;
                this.color_secundario.secundario = empresa.COLOR_SECUNDARIO;
                this.colores_degradado = JSON.parse(empresa.COLORES_DEGRADADO);
                const esColorSolido = this.colores_degradado.every((valor, indice, arreglo) => valor === arreglo[0]);
            

                console.log(empresa);
                
                if (esColorSolido) {
                    this.colorSolido = this.colores_degradado[0];
                    this.tipoFondo = 'solido';
                    this.colores_degradado = ["#fb6456","#56a8e6","#ffe16b","#62f49c","#C65353","#416b8b"];

                } else {
                    this.tipoFondo = 'degradado';
                    this.colorSolido = this.colores_degradado[0];

                }
                
                this.foto_perfil = empresa.FOTO_PRESENTACION;
                if ( this.foto_perfil !== null ) {
                    $("#image-wrapper-foto-perfil").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.foto_perfil}')`)
                        .css("background-position", `center`); 
                }
                this.foto_portada = empresa.PORTADA_PRESENTACION;
                if ( this.foto_portada !== null ) {
                    $("#image-wrapper-foto-portada").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.foto_portada}')`)
                        .css("background-position", `center`); 
                }
                this.logo_empresa_perfil = empresa.LOGO_EMPRESA_PERFIL;
                if ( this.logo_empresa_perfil !== null ) {
                    $("#image-wrapper-logo-empresa-perfil").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.logo_empresa_perfil}')`)
                        .css("background-position", `center`); 
                }
                this.tamano_logo_empresa = empresa.TAMANO_LOGO_EMPRESA;
                this.foto_perfil_activa = empresa.FOTO_PRESENTACION_ACTIVA == 1 ? true : false;
                this.foto_portada_activa = empresa.PORTADA_PRESENTACION_ACTIVA == 1 ? true : false;
                this.editar_redes_activa = empresa.REDES_ACTIVAS == 1 ? true : false;
                this.button_custom_text = empresa.BUTTON_CUSTOM_TEXT;
                this.url_custom_button = empresa.URL_CUSTOM_BUTTON;
                this.foto_perfil_publico = empresa.FOTO_PUBLICO;
                if ( this.foto_perfil_publico !== null ) {
                    $("#image-wrapper-foto-perfil-publico").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.foto_perfil_publico}')`)
                        .css("background-position", `center`); 
                }
                this.foto_portada_publica = empresa.PORTADA_PUBLICO;
                if ( this.foto_portada_publica !== null ) {
                    $("#image-wrapper-foto-portada-publica").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.foto_portada_publica}')`)
                        .css("background-position", `center`); 
                }
                this.foto_perfil_publico_activa = empresa.FOTO_PUBLICO_ACTIVA == 1 ? true : false;
                this.foto_portada_publica_activa = empresa.PORTADA_PUBLICO_ACTIVA == 1 ? true : false;
                this.perfil_verificado = empresa.PERFILES_VERIFICADOS == 1 ? true : false;

                await this.obtener_link();
            })
            .catch(function(error) {
                console.log(error);
            });
        },
        obtener_link: async function() {
            await axios.get( GLOBAL_APISERVER + '/private/buzzmexico/redessocialeslinks_empresa/?id=' + this.empresa_id )
                .then(response => {
                    this.link_redes = response.data.data;
                    this.link_redes = this.link_redes.map(red => {
                        red.status = 'database'
                        return red;
                    });
                    if (this.link_redes.length >= 1) {
                        this.redes_empresa = this.link_redes;
                    }
                })
                .catch(error => {});

            await this.obtener_mosaicos();
        },
        obtener_mosaicos: async function() {
            let i = 0;
            await axios.get( GLOBAL_APISERVER + '/private/buzzmexico/mosaicos_empresa/?id=' + this.empresa_id )
                .then(response => {
                    this.mosaicos = response.data.data;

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
        },
        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },
        modificarRedSocial: function( red ) {
            if ( red.status === 'database' ) {
                red.status = 'updated';
            }
        },
        validar_prefijo_url_redes_empresa: function( value, index ) {
            if ( !/^(?:f|ht)tps?\:\/\//.test( value ) ) {
                url = "http://" + value;
                this.redes_empresa[ index ].LINK = url;
            }
        },
        eliminarRedSocial: function( red_usuario, idx ) {
            if ( red_usuario.status === 'none' ) {
                this.redes_empresa.splice( idx, 1 );
            } else {
                this.redes_empresa_eliminadas.push( red_usuario );
                this.redes_empresa.splice( idx, 1 );
            }
        },
        agregarRedSocial: function() {
            const tamano_redes = this.redes_empresa.filter(red => red.status !== 'deleted').length;
            if (tamano_redes == 4) return;
            this.redes_empresa.push({ status: 'none', ID_RED_SOCIAL: '', LINK: '', ORDEN: tamano_redes + 1 });
        },
        eliminarMosaico: function( mosaico, idx ) {
            if ( mosaico.status === 'none' ) {
                this.mosaicos.splice( idx, 1 );
            } else {
                this.mosaicos_eliminados.push( mosaico );
                this.mosaicos.splice( idx, 1 );
            }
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
        up_array: function(idx) {
            this.mosaicos.splice(idx, 0, this.mosaicos.splice(idx - 1, 1)[0]);
        },
        down_array: function(idx) {
            this.mosaicos.splice(idx, 0, this.mosaicos.splice(idx + 1, 1)[0]);
        },
        colapsarGrupoTitulo: function(idx) {
            if(this.mosaicos[idx].MOSTRAR === "0"){
                this.mosaicos[idx].MOSTRAR = "1";
            } else {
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
                app.$set(this.mosaicos, idx, this.mosaicos[idx])
            }
        },
        eliminar_imagen: function( idx ) {
            document.getElementById('mosaicoimg' + idx).src = "assets/media/clever/no-image.png";
            this.mosaicos[idx].IMAGEN = null;
            this.mosaicos[idx].IMAGEN_M = null;
        },
        mosaicoRutaActualizar: function( event, mosaico ) {
            mosaico.archivo_ruta = event.target.value;
            this.$forceUpdate();
        },
        mosaicoRutaArchivo: function( mosaico ) {
            if(!mosaico.archivo_ruta) return "Ningún archivo seleccionado";
            return mosaico.archivo_ruta;
        },
        getPdfEnlace ( mosaico ) {
            return `${GLOBAL_PUBLIC_REPO}/${mosaico.LINK}`;
        },
        validar_whats: function( telefono, idx ){
            if (!/^(?:f|ht)tps?\:\/\//.test(telefono)) {
                let url = "http://" +"wa.me/"+ telefono +"/"+"?text="+this.mosaicos[idx].MENSAJE; 
                this.mosaicos[idx].LINK = url;
            }
        },
        validar_mensaje: function(mensaje,idx){
            if (mensaje=="") {
                this.mosaicos[idx].MENSAJE = "Hola, te contacto a través de tu BUZZ card.";   
            } 
            if (!/^(?:f|ht)tps?\:\/\//.test(this.mosaicos[idx].TELEFONO)) {
                let url = "http://" +"wa.me/"+ this.mosaicos[idx].TELEFONO +"/"+"?text="+mensaje; 
                this.mosaicos[idx].LINK = url;
            }
        },
        agregarMosaico: function() {
            this.mosaicos.push( { TIPO: '', status: 'none', IMAGEN: null, archivo_ruta: null, MENSAJE:'Hola, te contacto a través de tu BUZZ card.', MOSTRAR: '1'}, )
        },
        crear_permalink() {
            if (!this.vistaNuevaEmpresa) return;
            this.permalink = $("#textNombre").val().trim().replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`´~!@#$%^&*()|+=?;:'",.<>\{\}\[\]\\\/]/gi, '');
        },
        showInputColor: function( color ) {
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
        showInputColorSecondary: function( color ) {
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
        saveHexColor: function() {
            const colorPersonalizado = document.getElementById("HEX").value;
            const regExColor = /^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/;
            if (regExColor.test(colorPersonalizado)) {
                // Validar que el color personalizado no sea igual al color secundario
                if (colorPersonalizado === this.color_secundario.secundario) {
                    return toastr.error("El color predeterminado no puede ser igual al color secundario.");
                }
        
                this.color_selected.selected = colorPersonalizado;
                return toastr.success("Color aplicado, asegúrate de guardar los cambios");
            } else {
                return toastr.error("El código hexadecimal no es válido.");
            }
        },
        saveHexColorSecondary: function() {
            const colorSecundario = document.getElementById("HEXA").value;
            const regExColor = /^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/;
            if (regExColor.test(colorSecundario)) {
                // Validar que el color secundario no sea igual al color predeterminado
                if (colorSecundario === this.color_selected.selected) {
                    return toastr.error("El color secundario no puede ser igual al color predeterminado.");
                }
        
                this.color_secundario.secundario = colorSecundario;
                return toastr.success("Color aplicado, asegúrate de guardar los cambios");
            } else {
                return toastr.error("El código hexadecimal no es válido.");
            }
        },        
        guardar_empresa: async function(opcion) {
            if ( !this.validacion_permalink( this.permalink ) ) return toastr.error( "El Permalink de Login contiene caracteres no permitidos" );
            if ( !this.validacion_hashtag( this.hashtag ) ) return toastr.error( "El Hashtag contiene caracteres no permitidos" );
            if ( !this.validacion_permalink( this.terminacion_permalink ) ) return toastr.error( "La terminación de Permalink contiene caracteres no permitidos" );
            if (this.url_custom_button.trim() && !(this.url_custom_button.startsWith('http://') || this.url_custom_button.startsWith('https://'))) {
                return toastr.error("Por favor ingresa un link valido, debe comenzar con http:// o https://");
            }

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'warning',
                size: 'lg'
            });
            
            await this.subir_logo_formulario();
            await this.subir_foto_perfil();
            await this.subir_foto_portada();
            await this.subir_foto_perfil_publico();
            await this.subir_foto_portada_publica();
            await this.subir_logo_empresa_perfil();
            
            let post_data = {
                NOMBRE: this.nombre,
                PERMALINK: this.permalink,
                HASHTAG: this.hashtag,
                TERMINACION_PERMALINK: this.terminacion_permalink,
                LOGO_FORMULARIO: this.logo_formulario,
                PREMIUM_ACTIVO: this.usuarios_premium_activos? 0 : 0,
                HABILITAR_PERFIL_PUBLICO: this.habilitar_perfil_publico? 1 : 0,
                HABILITAR_SECCION_SITIO_WEB: this.habilitar_seccion_sitio_web? 1 : 0,
                TAMANO_LOGO: this.tamano_logo,
                COLOR: this.color_selected.selected,
                COLOR_SECUNDARIO: this.color_secundario.secundario,
                FOTO_PRESENTACION: this.foto_perfil,
                LOGO_EMPRESA_PERFIL: this.logo_empresa_perfil,
                TAMANO_LOGO_EMPRESA: this.tamano_logo_empresa,
                PORTADA_PRESENTACION: this.foto_portada,
                FOTO_PRESENTACION_ACTIVA: this.foto_perfil_activa ? 1 : 0,
                PORTADA_PRESENTACION_ACTIVA: this.foto_portada_activa ? 1 : 0,
                REDES_ACTIVAS: this.editar_redes_activa ? 1 : 0,
                BUTTON_CUSTOM_TEXT: this.button_custom_text,
                URL_CUSTOM_BUTTON: this.url_custom_button,
                FOTO_PUBLICO: this.foto_perfil_publico,
                PORTADA_PUBLICO: this.foto_portada_publica,
                FOTO_PUBLICO_ACTIVA: this.foto_perfil_publico_activa ? 1 : 0,
                PORTADA_PUBLICO_ACTIVA: this.foto_portada_publica_activa ? 1 : 0,
                PERFILES_VERIFICADOS: this.perfil_verificado ? 1 : 0,
                COLORES_DEGRADADO: this.tipoFondo === 'degradado' ? JSON.stringify(this.colores_degradado) : JSON.stringify(Array(6).fill(this.colorSolido)),
            }
            console.log(post_data);
            const respPost = await axios.post(GLOBAL_APISERVER + '/private/buzzmexico/empresa/', post_data);

            let alertSwal = null;
            if ( parseInt( respPost.data.id ) >= 1 ) {
                this.empresa_id = respPost.data.id;
                await this.gestionarLinksRedes();
                await this.gestionarMosaicos();
    
                KTApp.unblockPage();
                Swal.fire({
                    title: '¡Excelente!',
                    text: "Se ha guardado la empresa",
                    icon: 'success',

                    confirmButtonColor: '#3085d6',

                    confirmButtonText: 'Continuar'
                }).then((result) => {
                    if (result.isConfirmed || result.isDismissed) {
                        KTApp.blockPage({
                            overlayColor: '#000000',
                            state: 'warning', // a bootstrap color
                            size: 'lg' //available custom sizes: sm|lg
                        });
                        this.opciones(opcion);
                    }
                })
                if ( this.empresa_id === 0 ) {
                    this.vistaNuevaEmpresa = false;
                    this.opciones(1);
                }
            } else {
                KTApp.unblockPage();
                alertSwal = await this.showAlert({
                    title: "Algo anda mal!",
                    text: respPost.data.message,
                    icon: "error",
                    confirmButtonText: "Ok"
                });
            }
            KTApp.unblockPage();
        },
        editar_empresa: async function(opcion) {
            this.length_mosaicos=this.mosaicos.length;
                
            if ( !this.validacion_permalink( this.permalink ) ) return toastr.error( "El Permalink de Login contiene caracteres no permitidos" );
            if ( !this.validacion_hashtag( this.hashtag ) ) return toastr.error( "El Hashtag contiene caracteres no permitidos" );
            if ( !this.validacion_permalink( this.terminacion_permalink ) ) return toastr.error( "La terminación de Permalink contiene caracteres no permitidos" );
            if (this.url_custom_button.trim() && !(this.url_custom_button.startsWith('http://') || this.url_custom_button.startsWith('https://'))) {
                return toastr.error("Por favor ingresa un link valido, debe comenzar con http:// o https://");
            }

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'warning', // a bootstrap color
                size: 'lg' //available custom sizes: sm|lg
            });

            if (this.button_quitar_logo_formulario && document.querySelector('[name="logo_formulario"]').files.length === 0) {
                this.logo_formulario = null;
            } else {
                await this.subir_logo_formulario();
            }
            if (this.button_quitar_foto_perfil && document.querySelector('[name="foto_perfil"]').files.length === 0) {
                this.foto_perfil = null;
            } else {
                await this.subir_foto_perfil();
            }
            if (this.button_quitar_foto_portada && document.querySelector('[name="foto_portada"]').files.length === 0) {
                this.foto_portada = null;
            } else {
                await this.subir_foto_portada();
            }
            if (this.button_quitar_logo_empresa_perfil && document.querySelector('[name="logo_empresa_perfil"]').files.length === 0) {
                this.logo_empresa_perfil = null;
            } else {
                await this.subir_logo_empresa_perfil();
            }
            if (this.button_quitar_foto_perfil_publico && document.querySelector('[name="foto_perfil_publico"]').files.length === 0) {
                this.foto_perfil_publico = null;
            } else {
                await this.subir_foto_perfil_publico();
            }
            if (this.button_quitar_foto_portada_publica && document.querySelector('[name="foto_portada_publica"]').files.length === 0) {
                this.foto_portada_publica = null;
            } else {
                await this.subir_foto_portada_publica();
            }

            let put_data = {
                ID: this.empresa_id,
                NOMBRE: this.nombre,
                PERMALINK: this.permalink,
                HASHTAG: this.hashtag,
                TERMINACION_PERMALINK: this.terminacion_permalink,
                LOGO_FORMULARIO: this.logo_formulario,
                PREMIUM_ACTIVO: this.usuarios_premium_activos? 1 : 0,
                HABILITAR_PERFIL_PUBLICO: this.habilitar_perfil_publico? 1 : 0,
                HABILITAR_SECCION_SITIO_WEB: this.habilitar_seccion_sitio_web? 1 : 0,
                TAMANO_LOGO: this.tamano_logo,
                COLOR: this.color_selected.selected,
                COLOR_SECUNDARIO: this.color_secundario.secundario,
                FOTO_PRESENTACION: this.foto_perfil,
                LOGO_EMPRESA_PERFIL: this.logo_empresa_perfil,
                TAMANO_LOGO_EMPRESA: this.tamano_logo_empresa,
                PORTADA_PRESENTACION: this.foto_portada,
                FOTO_PRESENTACION_ACTIVA: this.foto_perfil_activa ? 1 : 0,
                PORTADA_PRESENTACION_ACTIVA: this.foto_portada_activa ? 1 : 0,
                REDES_ACTIVAS: this.editar_redes_activa ? 1 : 0,
                BUTTON_CUSTOM_TEXT: this.button_custom_text,
                URL_CUSTOM_BUTTON: this.url_custom_button,
                FOTO_PUBLICO: this.foto_perfil_publico,
                PORTADA_PUBLICO: this.foto_portada_publica,
                FOTO_PUBLICO_ACTIVA: this.foto_perfil_publico_activa ? 1 : 0,
                PORTADA_PUBLICO_ACTIVA: this.foto_portada_publica_activa ? 1 : 0,
                PERFILES_VERIFICADOS: this.perfil_verificado ? 1 : 0,
                COLORES_DEGRADADO: this.tipoFondo === 'degradado' ? JSON.stringify(this.colores_degradado) : JSON.stringify(Array(6).fill(this.colorSolido)),
            };

            console.log(put_data);
            const respEditar = await axios.put(GLOBAL_APISERVER + '/private/buzzmexico/empresa/', put_data);

            let alertSwal = null;
            if (respEditar.data.response === 'success') {
                await this.gestionarLinksRedes();
                await this.gestionarMosaicos();

                KTApp.unblockPage();
                Swal.fire({
                    title: '¡Excelente!',
                    text: "Se ha actualizado la empresa",
                    icon: 'success',

                    confirmButtonColor: '#3085d6',

                    confirmButtonText: 'Continuar'
                }).then((result) => {
                    if (result.isConfirmed || result.isDismissed) {
                        KTApp.blockPage({
                            overlayColor: '#000000',
                            state: 'warning', // a bootstrap color
                            size: 'lg' //available custom sizes: sm|lg
                        });
                        this.opciones(opcion);
                    }
                })
            } else {
                KTApp.unblockPage();
                alertSwal = await this.showAlert({
                    title: "¡Algo anda mal!",
                    text: respEditar.data.message,
                    icon: "error",
                    confirmButtonText: "Ok"
                });
            }

            KTApp.unblockPage();
        },
        validacion_permalink: function( permalink ) {
            let regExpPermalink = new RegExp(/^[A-Za-z0-9_-]+$/g);
            let res = regExpPermalink.test(permalink.trim());
            return res;
        },
        validacion_hashtag: function( hashtag ) {
            let regExpHashtag = new RegExp(/^#[a-zA-Z0-9_ñÑ-]+$/g);
            let res = regExpHashtag.test(hashtag.trim());
            return res;
        },
        subir_logo_formulario: async function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="logo_formulario"]').files.length === 0) {
                return;
            }
            let imagen_subir = document.querySelector('[name="logo_formulario"]').files;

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


            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.logo_formulario = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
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


            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.logo_empresa_perfil = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        subir_foto_perfil: async function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="foto_perfil"]').files.length === 0) {
                return;
            }
            let imagen_subir = document.querySelector('[name="foto_perfil"]').files;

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


            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.foto_perfil = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        subir_foto_portada: async function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="foto_portada"]').files.length === 0) {
                return;
            }
            let imagen_subir = document.querySelector('[name="foto_portada"]').files;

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


            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.foto_portada = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        subir_foto_perfil_publico: async function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="foto_perfil_publico"]').files.length === 0) {
                return;
            }
            let imagen_subir = document.querySelector('[name="foto_perfil_publico"]').files;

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


            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.foto_perfil_publico = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        subir_foto_portada_publica: async function() {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="foto_portada_publica"]').files.length === 0) {
                return;
            }
            let imagen_subir = document.querySelector('[name="foto_portada_publica"]').files;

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


            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.foto_portada_publica = response.data.filename;
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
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
        opciones: function( opcion ) {
            //Actualizar y Seguir
            if ( opcion === 1 ) { return location.href = "./?view=usuario-perfil-empresarial&menu=usuario-perfil-empresarial&permalink=" + this.permalink; }

            //Guardar/Actualizar y Agregar Nuevo
            if ( opcion === 2 ) { return location.href = "./?view=usuario-perfil-empresarial&menu=usuario-perfil-empresarial"; }

            //Guardar/Actualizar y Salir
            if ( opcion === 3 ) { location.href = "./?view=usuario-perfiles-empresariales&menu=usuario-perfiles-empresariales"; }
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
                    await this.insertarMosaico(mosaico, this.empresa_id, size);
                }
            })
        },
        eliminarmosaicosDB: async function() {
            this.mosaicos_eliminados.forEach(async(mosaico) => {
                await axios.delete(`${GLOBAL_APISERVER}/private/buzzmexico/mosaico/?mosaico_id=${mosaico.ID}`);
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

            await axios.put(`${GLOBAL_APISERVER}/private/buzzmexico/mosaico/?mosaico_id=${mosaico.ID}`, put_data)
                .then(function(response) {

                })
                .catch(function(error) {
                    console.log(error);
                });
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

            await axios.post(GLOBAL_APISERVER + '/private/buzzmexico/mosaicos_empresa/?empresa_id=' + id, post_data).then(function(response) {
            })
        },
        gestionarLinksRedes: async function() {
            if (this.redes_empresa_eliminadas.length > 0) {
                await this.eliminarRedesDB();
            }

            await this.limpiarRedesUsersEmpresa();

            for ( let i = 0; i < 4; i++ ) {
                if (this.redes_empresa[i]) {
                    let red = this.redes_empresa[i];
                    red.ORDEN = i + 1;
                    if ( red.ID ) {
                        await this.modificarRedDB( red );
                    } else {
                        await this.insertarRedDB( red, this.empresa_id );
                    }
                }
            }
        },
        limpiarRedesUsersEmpresa: async function () {
            let limpiado = await axios.delete(`${GLOBAL_APISERVER}/private/buzzmexico/clean/redes_usuario/empresa/?empresa_id=${this.empresa_id}`);
        },
        eliminarRedesDB: async function() {
            this.redes_empresa_eliminadas.forEach(async(red) => {
                let eliminado = await axios.delete(`${GLOBAL_APISERVER}/private/buzzmexico/redes_usuario/?red_id=${red.ID}`);
            });
        },
        modificarRedDB: async function(red) {
            const put_data = {
                ID_RED_SOCIAL: red.ID_RED_SOCIAL,
                LINK: red.LINK,
                ORDEN: red.ORDEN
            };
            let actualizado = await axios.put(`${GLOBAL_APISERVER}/private/buzzmexico/redes_empresa/?red_id=${red.ID}&empresa_id=${this.empresa_id}`, put_data);
        },
        insertarRedDB: async function(red, empresa_id) {
            const post_data = {
                ID_RED_SOCIAL: red.ID_RED_SOCIAL,
                LINK: red.LINK,
                ORDEN: red.ORDEN
            };
            let response = await axios.post(`${GLOBAL_APISERVER}/private/buzzmexico/redes_empresa/?empresa_id=${this.empresa_id}`, post_data);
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

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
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

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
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
        get_permisos: async function() {
            let res_permisos = await axios.get(GLOBAL_APISERVER + "/private/administrador/permisos_empresa_usuario/permisos_usuario/");
            return res_permisos.data.data[0];
        },
        actualizar_degradado: function()
        {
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
            // Actualizar la vista previa del color sólido
            const vistaPreviaSolido = document.querySelector('.vista-previa-color-solido');
            vistaPreviaSolido.style.backgroundColor = this.colorSolido;
        }
    }
});
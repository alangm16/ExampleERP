axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevoCurso: true,
    	ubicacion: 1,
        formulario: "",
        button_quitar_imagen: false,
    	id_curso: null,
    	imagen: null,
        link_video_p: null,
        dropzone_video_p: "",
        nombre_docente: "",
    	nombre: "",
        permalink: "",
        link_whatsapp: "",
        manual_pdf: null,
        presentacion_pdf: null,
        qrcode: {},
        link_zoom: "",
        qr: null,
        etiquetas: null,
        descripcion_corta: null,
        descripcion_larga: null,
    	duracion: "",
        horario: "",
        editor_descripcion: "",
        dropzone_brochure: "",
        dropzone_manual: "",
        dropzone_presentacion: "",
        categorias: [],
        op_categoria_selected: {selected: null},
        link_video: null,
        brochure_pdf: null,
        para_quien: null,
        porque_tomarlo: null,
        que_aprenderas: null,
        requisitos: null,
        creditos: 0,
        valido_certificacion: false,
        fecha_inicio: null,
        hora_inicio: null,
        fecha_fin: null,
        hora_fin: null,
        activo: true,
        es_privado: true,
        comprar_fecha_vencida: false,
        plazos: false,
        modalidad_asistencia: 'zoom',
        url: "",
        fechas:[],
        pago_usd: "",
        pago_mxn: "",
        plazo_usd_uno: "",
        plazo_mxn_uno: "",
        plazo_usd_dos: "",
        plazo_mxn_dos: "",
        cursos_en_linea: [],
    },
    mounted: async function() { // init
        let th = this;
        let imagen_curso = new KTImageInput('imagen');
        imagen_curso.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
        });
        // qr generador 
        this.qrcode.init = new QRCode(document.getElementById("qr"), {
            width: 120,
            height: 120
        });    
    	// set autosize textareas
        let text_area_desc = $('#textarea_descripcion');
        autosize(text_area_desc);
        //input masks
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false });
        $(".txt-porcentaje").inputmask({ alias : "numeric", min: 0, max: 1, rightAlign: false });
        $(".txt-numero").inputmask({ alias : "numeric", min: 0, rightAlign: false });
        //Métodos
        this.obtener_categorias();
        // Valida si hay un Id
        if(id_curso) {
        	this.id_curso = id_curso;
            this.vistaNuevoCurso = false;
        	this.obtener_curso();
            await this.obtener_fechas();
        }
        this.obtener_cursos_en_linea();
        // file type validation
        this.dropzone_brochure = new Dropzone('#brochure',{
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            maxFilesize: 800,
            addRemoveLinks: true,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/pdf,.psd",
            success : function(file, response) { 
                if(response.response === "ok") {
                    th.brochure_pdf = response.filename;
                    //th.editar_curso(1);
                }else{
                    toastr.error(response.message);
                }
            }
        });

        this.dropzone_manual = new Dropzone('#manual',{
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            maxFilesize: 800,
            addRemoveLinks: true,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/pdf,.psd",
            success : function(file, response) { 
                if(response.response === "ok") {
                    th.manual_pdf = response.filename;
                    //th.editar_curso(1);
                }else{
                    toastr.error(response.message);
                }
            }
        });

        this.dropzone_presentacion = new Dropzone('#presentacion',{
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            maxFilesize: 800,
            addRemoveLinks: true,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/pdf,.psd",
            success : function(file, response) { 
                if(response.response === "ok") {
                    th.presentacion_pdf = response.filename;
                    //th.editar_curso(1);
                }else{
                    toastr.error(response.message);
                }
            }
        });

        this.dropzone_video_p = new Dropzone('#dropzone_video_p',{
            url: GLOBAL_APISERVER + '/public/repository/upload/',
            paramName: "myFile",
            maxFiles: 1,
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: ".mp4, .webm, .ogg",
            success : function(file, response) {
                if(response.response === "ok") {
                    th.link_video_p = response.filename;
                }else{
                    toastr.error(response.message);
                }
            }
        });

        this.dropzone_video = new Dropzone('#dropzone_video',{
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: ".mp4, .webm, .ogg",
            success : function(file, response) { 
                if(response.response === "ok") {
                    th.link_video = response.filename;
                    //th.editar_curso(1);
                }else{
                    toastr.error(response.message);
                }
            }
        });

        BalloonEditor
            .create( document.querySelector( '#textarea_descripcion' ) )
            .then( editor => {
                // console.log( editor );
                this.editor_descripcion = editor;
            } )
            .catch( error => {
                console.error( error );
            } );
        BalloonEditor
            .create( document.querySelector( '#textarea_para_quien' ) )
            .then( editor => {
                // console.log( editor );
                this.para_quien = editor;
            } )
            .catch( error => {
                console.error( error );
            } );
        BalloonEditor
            .create( document.querySelector( '#textarea_porque_tomarlo' ) )
            .then( editor => {
                // console.log( editor );
                this.porque_tomarlo = editor;
            } )
            .catch( error => {
                console.error( error );
            } );
        BalloonEditor
            .create( document.querySelector( '#textarea_que_aprenderas' ) )
            .then( editor => {
                // console.log( editor );
                this.que_aprenderas = editor;
            } )
            .catch( error => {
                console.error( error );
            } );
        BalloonEditor
            .create( document.querySelector( '#textarea_requisitos' ) )
            .then( editor => {
                // console.log( editor );
                this.requisitos = editor;
            } )
            .catch( error => {
                console.error( error );
            } );
            var tag_control = document.querySelector('#input_etiquetas');
            this.etiquetas = new Tagify(tag_control);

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
        
        $('#fecha-inicio').datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: 'dd/mm/yyyy'
        }).on("changeDate", () => {
            let fecha = $('#fecha-inicio').val().split("/");
            this.fecha_inicio = `${fecha[2]}/${fecha[1]}/${fecha[0]}`; 
        });
        $('#fecha-fin').datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "top left",
            templates: arrows,
            format: 'dd/mm/yyyy'
        }).on("changeDate", () => {
            let fecha = $('#fecha-fin').val().split("/");
            this.fecha_fin = `${fecha[2]}/${fecha[1]}/${fecha[0]}`; 
        });
        
        $('#hora-inicio, #hora-fin').timepicker({
            minuteStep: 1,
            defaultTime: '',
            showSeconds: true,
            showMeridian: false,
            snapToStep: true,
        });
        $('#hora-inicio').timepicker().on('changeTime.timepicker', function(e) {
            th.hora_inicio = e.time.value;
        });
        $('#hora-fin').timepicker().on('changeTime.timepicker', function(e) {
            th.hora_fin = e.time.value;
        });
    },
    methods: {
        crear_permalink(){
            this.permalink=this.nombre.replace(/ /g, "-").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[`~!@#$%^&*()_|+=?;:'",.<>\{\}\[\]\\\/]/gi,'')
        },
        obtener_curso: function() {
        	let th = this;
        	axios
        	.get(
        		GLOBAL_APISERVER + '/private/webinars/curso/?ubi=' + this.ubicacion + '&id='+this.id_curso
        		)
        	.then(response => {
               // console.log(response);
        		let curso = response.data.data;
                this.editor_descripcion.setData( curso.DESCRIPCION_LARGA );
        		this.imagen = curso.IMAGEN;
        		if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
               	}
                this.activo = parseInt(curso.ACTIVO);
                this.es_privado = parseInt(curso.ES_PRIVADO);
                this.comprar_fecha_vencida = parseInt(curso.COMPRA_FECHA_VENCIDA);
                this.plazos = parseInt(curso.PLAZOS);
                this.modalidad_asistencia = curso.MODALIDAD_ASISTENCIA;
        		this.nombre = curso.NOMBRE;
                this.descripcion_corta = curso.DESCRIPCION_CORTA;
        		this.descripcion_larga = curso.DESCRIPCION_LARGA;
        		this.duracion = curso.DURACION;
                this.horario = curso.HORARIO;
                this.link_video_p = curso.VIDEO;
                this.nombre_docente = curso.DOCENTE;
                this.permalink = curso.PERMALINK;
                this.link_whatsapp = curso.LINK_WHATSAPP;
                this.link_zoom = curso.LINK_ZOOM;
                this.manual_pdf = curso.MANUAL_PDF;
                this.presentacion_pdf = curso.PRESENTACION_PDF;
                this.formulario= curso.FORMULARIO_CUSTOM
                this.etiquetas.addTags(curso.ETIQUETAS.split(","));
                this.op_categoria_selected.selected = curso.ID_CATEGORIA;
                this.link_video = curso.LINK_VIDEO ;
                this.brochure_pdf = curso.BROCHURE_PDF ;
                this.para_quien.setData( curso.PARA_QUIEN );
                this.porque_tomarlo.setData( curso.PORQUE_TOMARLO );
                this.que_aprenderas.setData( curso.QUE_APRENDERAS );
                this.requisitos.setData( curso.REQUISITOS );
                this.valido_certificacion = parseInt(curso.VALIDO_CERTIFICACION);
                this.creditos = curso.CREDITOS;
                this.pago_usd = curso.PAGO_USD;
                this.pago_mxn = curso.PAGO_MXN;
                this.plazo_usd_uno = curso.PLAZO_USD_UNO;
                this.plazo_mxn_uno = curso.PLAZO_MXN_UNO;
                this.plazo_usd_dos = curso.PLAZO_USD_DOS;
                this.plazo_mxn_dos = curso.PLAZO_MXN_DOS;


                if(curso.FECHA_INICIO) $('#fecha-inicio').datepicker("setDate", new Date(curso.FECHA_INICIO.replace("-","/")));
                if(curso.FECHA_FIN) $('#fecha-fin').datepicker("setDate", new Date(curso.FECHA_FIN.replace("-","/")));

                if(curso.HORA_INICIO) $('#hora-inicio').timepicker('setTime', curso.HORA_INICIO);
                if(curso.HORA_FIN) $('#hora-fin').timepicker('setTime', curso.HORA_FIN);

                if(this.link_whatsapp)this.generar_qr(this.link_whatsapp);

        	})
        	.catch(function (error) {
        		console.log(error);
        	});

            axios.get(GLOBAL_APISERVER + '/public/website/sitio/').then(response => {
                if(response.data.data['LINK_CURSO'] != '')
                    this.url = response.data.data['LINK_CURSO'] + this.permalink
            });
        },
        obtener_categorias: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/categorias/'
                )
            .then(response => {
                this.categorias = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_cursos_en_linea: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/cursos-en-linea/no-archivados/?&id='+this.id_curso
                )
            .then(response => {
                this.cursos_en_linea = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },

        webinar_activo: async function  (){
           
            put_data ={
                ACTIVO: this.activo,
                ID:this.id_curso
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/webinars/webinar/activo/`,
                put_data
            ).then( response => {
              
             } )

        },
        webinar_privado: async function(){

            put_data ={
                ES_PRIVADO: this.es_privado,
                ID: this.id_curso
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/webinars/webinar/privado/`, 
                put_data
                ).then( response => {
                    console.log(response);
                    if(response.response === "error") return toastr.error("Algo salió mal");
                })
        },
        webinar_comprar_fecha_vencida: async function(){
            put_data = {
                COMPRA_FECHA_VENCIDA: this.comprar_fecha_vencida ? 1 : 0,
                ID: this.id_curso
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/webinars/webinar/comprar_fecha_vencida/`, 
                put_data
            ).then( response => {
                if(response.response === "error") return toastr.error("Algo salió mal");
            })
        },
        webinar_valido_certificacion: async function(){
            put_data ={
                VALIDO_CERTIFICACION: this.valido_certificacion,
                ID: this.id_curso
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/webinars/webinar/valido_certificacion/`, 
                put_data
                ).then( response => {
                    console.log(response);
                    if(response.response === "error") return toastr.error("Algo salió mal");
                })
        },
        webinar_plazos: async function(){
            put_data ={
                PLAZOS: this.plazos,
                ID: this.id_curso
            }
            await axios.put(`${GLOBAL_APISERVER}/private/webinars/webinar/plazos/`,put_data).then( 
                response => {
                    if(response.response === "error") return toastr.error("Algo salió mal");
            });
        },
        obtener_fechas:async function() {
                axios
                .get(GLOBAL_APISERVER + '/private/webinars/fechas/?id='+this.id_curso)
                .then(response => { 
                    if (response.response === "error") return toastr.error("Algo salio mal");
                   // console.log(response.data.data);
                    let {data: fechas = [] } = response.data;
                    this.fechas=fechas;
                })
                .catch(function (error) {
                    console.log(error);
                })
            },
        guardar_curso:async function(opcion) {
            let th = this;
            if (this.creditos < 0) return toastr.error("Escribe la cantidad de créditos del curso con nÚmeros POSITIVOS");
        	await this.subir_imagen();
            if(this.link_whatsapp) await this.subir_qr();
            let post_data = {
                ACTIVO: this.activo,
            	IMAGEN: this.imagen,
            	NOMBRE: this.nombre,
                DESCRIPCION_CORTA: this.descripcion_corta,
            	DESCRIPCION_LARGA: this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null,
            	DURACION: this.duracion,
                HORARIO: this.horario,
                VIDEO: this.link_video_p,
                DOCENTE: this.nombre_docente,
                PERMALINK: this.permalink,
                LINK_WHATSAPP: this.link_whatsapp,
                QR_WHATSAPP: this.qr,
                LINK_ZOOM: this.link_zoom,
                MANUAL_PDF: this.manual_pdf,
                PRESENTACION_PDF: this.presentacion_pdf,
                ETIQUETAS: this.etiquetas.value.map(function(elem){return elem.value;}).join(","),
                ID_CATEGORIA: this.op_categoria_selected.selected,
                LINK_VIDEO: this.link_video ? this.link_video.trim() : null,
                BROCHURE_PDF: this.brochure_pdf,
                PARA_QUIEN: this.para_quien.getData() !== "" ? this.para_quien.getData() : null,
                PORQUE_TOMARLO: this.porque_tomarlo.getData() !== "" ? this.porque_tomarlo.getData() : null,
                QUE_APRENDERAS: this.que_aprenderas.getData() !== "" ? this.que_aprenderas.getData() : null,
                REQUISITOS: this.requisitos.getData() !== "" ? this.requisitos.getData() : null,
                CREDITOS: this.creditos,
                VALIDO_CERTIFICACION: this.valido_certificacion ? 1: 0,
                FECHA_INICIO: this.fecha_inicio,
                HORA_INICIO: this.hora_inicio,
                FECHA_FIN: this.fecha_fin,
                HORA_FIN: this.hora_fin,
                FORMULARIO_CUSTOM: this.formulario,
                ES_PRIVADO: this.es_privado ? 1: 0,
                COMPRA_FECHA_VENCIDA: this.comprar_fecha_vencida ? 1: 0,
                PLAZOS: this.plazos,
                MODALIDAD_ASISTENCIA: this.modalidad_asistencia,
                PAGO_USD : this.pago_usd,
                PAGO_MXN : this.pago_mxn,
                PLAZO_USD_UNO : this.plazo_usd_uno,
                PLAZO_MXN_UNO : this.plazo_mxn_uno,
                PLAZO_USD_DOS : this.plazo_usd_dos,
                PLAZO_MXN_DOS : this.plazo_mxn_dos,
            }

            let cursos_data = this.cursos_en_linea.filter(curso => {
                return curso.AGREGADO === true
            })

            cursos_data = cursos_data.map(curso => curso.ID)
            post_data.CURSOS = cursos_data

            // return console.log(post_data);
            await axios.post(GLOBAL_APISERVER + '/private/webinars/curso/', post_data
            	).then(function(response) {
                    console.log(response);
            		if (response.data.response == "success") {
            			Swal.fire("¡Excelente!", "Curso Guardado", "success");
                        $("#imagen").css({ 'background-image' : '' });
            			th.opciones(opcion);
            		}
            		else
                    {
                        Swal.fire({
                            title: "¡Error!",
                            text: `${response.data.message}. ${response.data.errors[0].db_message}`, 
                            icon: "error",
                            confirmButtonText: "Ok"
                        });
            		}
            	})
            	.catch(function(error){
            		console.log(error);
            	});
        },
        editar_curso: async function(opcion){
    		let th = this;
            if (this.creditos < 0) return toastr.error("Escribe la cantidad de créditos del curso con nÚmeros POSITIVOS");
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
            }else{
                await this.subir_imagen();
            }
            if(this.link_whatsapp) await this.subir_qr();
            if(this.op_categoria_selected.selected != "1"){
                this.formulario = "";
            }
    		let put_data = {
    			ID: this.id_curso,
            	IMAGEN: this.imagen,
                NOMBRE: this.nombre,
                DESCRIPCION_CORTA: this.descripcion_corta,
                DESCRIPCION_LARGA: this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null,
                DURACION: this.duracion,
                HORARIO: this.horario,
                VIDEO: this.link_video_p,
                DOCENTE: this.nombre_docente,
                PERMALINK: this.permalink,
                LINK_WHATSAPP: this.link_whatsapp,
                QR_WHATSAPP: this.qr,
                LINK_ZOOM: this.link_zoom,
                MANUAL_PDF: this.manual_pdf,
                PRESENTACION_PDF: this.presentacion_pdf,
                ETIQUETAS: this.etiquetas.value.map(function(elem){return elem.value;}).join(","),
                ID_CATEGORIA: this.op_categoria_selected.selected,
                LINK_VIDEO: this.link_video ? this.link_video.trim() : null,
                BROCHURE_PDF: this.brochure_pdf,
                PARA_QUIEN: this.para_quien.getData() !== "" ? this.para_quien.getData() : null,
                PORQUE_TOMARLO: this.porque_tomarlo.getData() !== "" ? this.porque_tomarlo.getData() : null,
                QUE_APRENDERAS: this.que_aprenderas.getData() !== "" ? this.que_aprenderas.getData() : null,
                REQUISITOS: this.requisitos.getData() !== "" ? this.requisitos.getData() : null,
                CREDITOS: this.creditos,
                VALIDO_CERTIFICACION: this.valido_certificacion ? 1: 0,
                FECHA_INICIO: this.fecha_inicio,
                HORA_INICIO: this.hora_inicio,
                FECHA_FIN: this.fecha_fin,
                HORA_FIN: this.hora_fin,
                FORMULARIO_CUSTOM: this.formulario,
                ES_PRIVADO: this.es_privado ? 1: 0,
                COMPRA_FECHA_VENCIDA: this.comprar_fecha_vencida ? 1: 0,
                PLAZOS: this.plazos,
                MODALIDAD_ASISTENCIA: this.modalidad_asistencia,
                PAGO_USD : this.pago_usd,
                PAGO_MXN : this.pago_mxn,
                PLAZO_USD_UNO : this.plazo_usd_uno,
                PLAZO_MXN_UNO : this.plazo_mxn_uno,
                PLAZO_USD_DOS : this.plazo_usd_dos,
                PLAZO_MXN_DOS : this.plazo_mxn_dos,
            }

            const cursos_edit = this.cursos_en_linea.map(item => {
                return {ID: item.ID, AGREGADO: item.AGREGADO}
            })

        //    return console.log(cursos_edit);
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/', {edit_data: put_data, cursos_edit}
                ).then(function(response) {
                   // console.log(response)
                    if(response.data.response === "success"){
                        $("#imagen").css({ 'background-image' : '' });
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Curso Actualizado",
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
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
    	},
        subir_imagen:function() {
        	let formData = new FormData();
        	let th = this;
        	if(document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
        		return;
        	}
        	let imagen_curso = document.querySelector('[name="imagen"]').files;
        	if (imagen_curso.length > 0) {
        		formData.append('myFile', imagen_curso[0]);
        	}

        	return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
        		headers: {
        			'Content-Type': 'multipart/form-data'
        		}
        	}).then(function(response) {
        		if(response.data.response === "ok") {
        			th.imagen = response.data.filename;
                    //console.log(th.imagen);
        		}
        	})
        	.catch(function(error) {
        		console.log(error);
        	});
        },
        subir_qr: async function() {
            let formData = new FormData();
            let th = this;
            let qrCanvas = document.querySelector('#qr canvas');

            return new Promise((resolve, reject) => {

                qrCanvas.toBlob(function(blob) {
                formData.append('myFile', blob, 'qr.png');

                axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                    headers: {
                    'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if(response.data.response === "ok") {
                    th.qr = response.data.filename;
                    resolve(response.data.filename);
                    }
                }).catch(function(error) {
                    console.log(error);
                    reject(error);
                });
                }, 'image/png');
            });
        },
        limpiar_campos: function(){
    		$('[data-action="cancel"]').click();
    		this.imagen = null;
    		this.sku = "";
    		this.nombre = "";
            this.link_video_p= null;
            this.dropzone_video_p= "";
            this.nombre_docente= "";
            this.permalink = "";
            this.link_whatsapp = "";
            this.link_zoom = "";
            this.etiquetas = null;
    		this.descripcion_corta = null;
            this.descripcion_larga = null;
    		this.precio = "";
    		this.cantidad = 1;
    		this.acceso_directo_select = {selected: null};
    		this.categoria = {selected: null};
    		this.caracteristicas = null;
    		this.adquisicion = {selected: null};
    		this.tipo_costo = {selected: null};
    		this.valor_costo = null;
    	},
        generar_qr: async function(link_whatsapp) {
            this.qrcode.init.makeCode(link_whatsapp);
            this.qrcode.link = link_whatsapp;
        },
    	opciones(opcion){
    		//Actualizar y Seguir
            if(opcion === 1) { return this.obtener_curso(); }
    		
    		//Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=webinars-curso&menu=webinars-curso"; }
    	
    		//Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=webinars-cursos&menu=webinars-cursos"; }
    		
    	},
        limpiar_dropzone_video: function () {
            this.link_video = null;
            this.dropzone_video.removeAllFiles(true);
        },
        limpiar_dropzone_video_p: function () {
            this.link_video_p = null;
            this.dropzone_video_p.removeAllFiles(true);
        },
    }
});
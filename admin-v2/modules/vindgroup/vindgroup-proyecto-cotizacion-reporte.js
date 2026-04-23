axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({ 
    el: '#vue-content',
    data: {        
        id: null,
        nombre: "",
        codigo: "",
        clientes: [],
        op_cliente_selected: {selected: null},
        op_status_selected: {selected: null},
        op_etapa_selected: {selected: null},
        parques: [],
        op_parque_selected: {selected: null},
        servicios: [],
        catalogo_checklist: [],
        catalogo_actividades: [],
        tipo: "",
        subtotalwtg: 0.0,
        subtotalh: 0.0,
        costowtg: 0.0,
        margen: 0,
        numtec: 0,
        wtgs_numero_maximo: 0,
        costohora: 0,
        empresa: "",
        //status_opciones: ["En proceso", "Pendiente de aprobar", "Aprobada" , "Rechazada"],
       // etapas_opciones: ["Fase de construcción", "O&M"],
        op_servicio_selected: {selected: null},
        errors_inputs: [],
        acrom_parque: "",
        acrom_serv: "",
        inicio: "",
        fin: "",
        wtg: "",
        wtgs_iniciales: 0,
        encargado: "",
        puesto: "",
        en_telefono: "",
        en_correo: "",
        wtgs: 1,
        servicio: {selected: null},
        costo: 0,
        reporte: "",
        fecha: "",
        total: 0,
        proyecto: [],
        mostrarDescargaCostos: false,
        cotizaciones: [],
        encargadosExistentes: [],
        encargadoE: "",
        showEncargadoNuevo: false,
        showListaEncargados: true,
        encargadoSeleccionado: {},
        op_encargado: {selected: ''},
        infoCotizacionProyecto: {},
        costo_total: 0,
        total_margen: 0.0,
        total_inverso: 0.0,
        suma_costos_extra: 0,
        nombre_parque: "",
        nombreDelContacto:"",
        numeroDelContacto:"",
        correoDelContacto:"",
        numCotizaciones: 0,
        variasCotizaciones: false,
        idVariasCotizaciones: [],
        errorSelect: false,
        moneda: "USD",
        horasEfectivas: 0,
        modificarJornadaLab: false,
        verificacionCuenta: "",
        mobdemobCheck: true,
        costoMobDemob: 0,
        Alcance: ["Incluye EPP","Vehículo","Combustible","Combustibles","Herramienta Básica","Generador","MOBDEMOB","Horas Extras"],
        horasJornada: "09:30",
        diasLaborales: ["1","2","3","4","5"],
        jornadaDecimal: 9.5,
        standBy1: 50,
        standBy2: 75,
        outJorandaL: 150,
        logoEmpresa: "",
        jornadaPre: "semana",
        editor: "",
        editor2: "",
        editor3: "",
        textCotizacion: "",
        textIntroduccion: "",
        textAbout: "",
        imagenFondo: '',
        nombreRedactor: "",
        puestoRedactor: "",
        id_cotizacion,
        secciones: [],
        add_id: '',
        add_type: 'texto',
        reload: 0,
        articulo: {
            TITULO_ARTICULO: '',
        },
        errores_de_imagenes: [],
        url: '',
        secciones_editables: [],
        op_empresa_selected: { selected: null },
        suma: 0,
        status_email: "",
    },    
    mounted: async function() { // init
        let th = this;
        //console.log("mounted");
        let secciones = await axios.get(`${GLOBAL_APISERVER}/private/vindgroup/cotizacion/secciones/?cotizacion=${this.id_cotizacion}`)        
        if(!secciones.data.data){
            //  await axios.post(`${GLOBAL_APISERVER}/private/vindgroup/insertar_primera_seccion/?cotizacion=${this.id_cotizacion}`);
             location.reload();
        }     
        this.secciones = secciones.data.data;  
        await this.obtener_clientes();
        this.obtener_servicios();
        console.log("correoDelContacto",this.correoDelContacto);
        $("#costoHora" ).change(function(){
        console.log("Este es mi input: ");
        });
        if(id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
            this.obtener_proyecto();
            await this.getInfromacionCotiacion();
            this.obtener_costos();
            console.log("id: " + id);
         /*    this.obtener_aerogeneradores(); */            
        }  
        this.obtener_parques();
        this.obtener_costosExtra(); 
        this.getEncargadosProyectos();                   
        //await this.getArticulo(); 
        let secciones_editables = await axios.get(`${GLOBAL_APISERVER}/private/vindgroup/secciones_editables/?id_cotizacion=${this.id_cotizacion}`);
        this.secciones_editables = secciones_editables.data.data;
        console.log("secciones_editables", this.secciones_editables);
        //dectectar cambios en el objeto
        this.sumar();
        this.$watch('secciones_editables', function (newVal, oldVal) {
            this.sumar();
        }, { deep: true });
        this.op_empresa_selected = this.empresa;

       
    },
    updated: async function () {
        let th = this;
        // Evento para cargar las imagenes de las secciones
        th.secciones_editables.forEach(function (seccion) {
                seccion.SECCIONES.forEach(function (subseccion) {
                    if (subseccion.TIPO == 'IMAGEN') {
                        if (subseccion.VALUE) {
                            document.getElementById(`imgM-${subseccion.ID}`).src = `${GLOBAL_PUBLIC_REPO}/${subseccion.VALUE}`;
                        } else if(!subseccion.VALUE){
                            document.getElementById(`imgM-${subseccion.ID}`).src = `assets/media/clever/no-image.png`;
                        }
                    }
                });
            });
                 
        // Evento para detectar cambios en los inputs de tipo file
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
        async getArticulo() {
            const respArticulo = await axios.get(`${GLOBAL_APISERVER}/private/blog/articulo/?id=${this.id_cotizacion}`);
            if (respArticulo.data.response === 'success') {
                this.articulo = respArticulo.data.data;
                this.articulo.ACTIVO = parseInt(this.articulo.ACTIVO);
            }

            axios.get(GLOBAL_APISERVER + '/public/website/sitio/').then(response => {
                if (response.data.data['LINK_ARTICULO'] != '')
                    this.url = response.data.data['LINK_ARTICULO'] + this.articulo.PERMALINK
            });
        },
        notif_envio_correo: async function () {
                //cofirmar si esta seguro de enviar el correo
            Swal.fire({
                title: '¿Estás seguro de que quieres enviar la Cotizacion?',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: `Si, enviar`,
                cancelButtonText: `No, regresar`,
                icon: 'warning',
            })
                .then(async (result) => {
                    if (result.isConfirmed) {
                        axios.get(GLOBAL_APISERVER + "/private/vindgroup/enviar_correo/?id_cotizacion="+this.id_cotizacion)
                    .then(response => {
                        console.log(response.data.Messages[0].Status);
                        if(response.data.Messages[0].Status == "success"){
                            swal.fire({
                                title: '¡Correcto!',
                                text: 'Se ha enviado el correo al Solicitante',
                                type: 'success',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then((result) => {
                                if(result.isConfirmed){
                                    th.opciones(opcion);
                                    
                                }
                            });
                        } else {
                            swal.fire({
                                title: '¡Error!',
                                text: 'No se pudo enviar el correo',
                                type: 'error',
                                icon: 'warning',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                    }).catch(error => {
                        console.log(error);
                    });
                    }
                })
            
         },
        move: async function (direccion, id) {
            await axios.put(`${GLOBAL_APISERVER}/private/vindgroup/cotizacion/seccion/mover/?seccion=${id}&pos=${direccion}`)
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
                        await axios.delete(`${GLOBAL_APISERVER}/private/vindgroup/cotizacion/seccion/?seccion=${id}`)
                        location.reload()
                    }
                })
            
            },
            add: function (id) {
                this.add_id = id
                $("#modal-add-section").modal("show")
            },
            // insert: async function () {
                //     await axios.post(`${GLOBAL_APISERVER}/private/vindgroup/cotizacion/seccion/?seccion=${this.add_id}&tipo=${this.add_type}`)
                //     location.reload()
                // },
                save_prueba: async function () {
                    // Tiempo de espera para que se cargue el editor
                    KTApp.blockPage({
                        overlayColor: '#000000',
                        state: 'primary',
                        message: 'Procesando...'
                    });
                    
            for (let i = 0; i < this.secciones_editables.length; i++) {
                for (let j = 0; j < this.secciones_editables[i].SECCIONES.length; j++) {
                    if (this.secciones_editables[i].SECCIONES[j].TIPO == 'IMAGEN') {
                        let id = this.secciones_editables[i].SECCIONES[j].ID;
                        id = `iimgM-${id}`;
                        //verificar si exite algun archivo en el input
                        if (document.getElementById(id).files.length > 0) {
                            let imgM = await this.upload_image(id);
                            if (imgM != null && imgM != undefined && imgM != "") {
                                this.secciones_editables[i].SECCIONES[j].VALUE = imgM;
                            }
                        }
                    }
                }
            }

            let send_data = this.secciones_editables;

            // Guardar el objeto secciones_editables en la base de datos
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/secciones_editables/", send_data)
                .then(response => {
                    if (response.data.response == 'success') {
                        KTApp.unblockPage();
                        Swal.fire({
                            title: '¡Éxito!',
                            text: 'Se ha guardado correctamente',
                            icon: 'success',
                            confirmButtonText: 'Aceptar',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else {
                        KTApp.unblockPage();
                        Swal.fire({
                            title: '¡Error!',
                            text: 'No se ha podido guardar',
                            icon: 'error',
                            confirmButtonText: 'Aceptar',
                        });
                    }
                }
            );
            
        },
        save: async function (id) {
            let obj_data = {};
            let send_data = '';
            
           
                
            
            // await axios.put(
            //     `${GLOBAL_APISERVER}/private/vindgroup/cotizacion/seccion/`,
            //     { VALUE: send_data, ID: id }
            // ).then(
            //     res => {
            //         Swal.fire(
            //             '¡Excelente!',
            //             'Se ha guardado correctamente',
            //             'success'
            //         );
            //         location.reload();
            //     }
            // )
        },
        sumar: function () {
            let th = this;
            let suma = 0, TABLA_CENTRAL = [];
            //OBTENER EL COSTO TOTAL
            th.secciones_editables.forEach(function (seccion) {
                seccion.SECCIONES.forEach(function (subseccion) {
                    if (subseccion.TIPO == 'TABLA_EN') {
                        if (subseccion.KEY == "tabla-c-encabezado") {
                            TABLA_CENTRAL.push(subseccion);
                        }
                    }
                });
            });

            for (let i = 0; i < TABLA_CENTRAL[0].TABLAS.TABLA_FI.length; i++) {
                let cantida = TABLA_CENTRAL[0].TABLAS.TABLA_FI[i].VALUE;
                let precio = TABLA_CENTRAL[3].TABLAS.TABLA_FI[i].VALUE;
                let total = cantida * precio;
                 // covertir dependiendo de la moneda
                // if(this.proyecto.CURRENCY == 'USD'){
                //     total = total.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
                // }else if(this.proyecto.CURRENCY == 'MXN'){
                //     total = total.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                // }else if(this.proyecto.CURRENCY == 'EUR'){
                //     total = total.toFixed(2) + ' €';
                // }
                TABLA_CENTRAL[4].TABLAS.TABLA_FI[i].VALUE = total;
            }
            th.secciones_editables.forEach(function (seccion) {
                seccion.SECCIONES.forEach(function (subseccion) {
                    if (subseccion.TIPO == 'TABLA_EN') {
                        if (subseccion.VALUE == "COSTO TOTAL") {
                            subseccion.TABLAS.TABLA_FI.forEach(function (fila) {
                                if (fila.ACTIVO == 1) {
                                    if (fila.VALUE != "") {
                                    // convertir del tolocalestring a float dependiendo de la moneda
                                        let valor = fila.VALUE;
                                        // if (th.proyecto.CURRENCY == 'USD') {
                                        //     valor = valor.replace('$', '');
                                        //     valor = valor.replace(',', '');
                                        //     valor = parseFloat(valor);
                                        // } else if (th.proyecto.CURRENCY == 'MXN') {
                                        //     valor = valor.replace('$', '');
                                        //     valor = valor.replace(',', '');
                                        //     valor = parseFloat(valor);
                                        // } else if (th.proyecto.CURRENCY == 'EUR') {
                                        //     valor = valor.replace('€', '');
                                        //     valor = valor.replace(',', '');
                                        //     valor = parseFloat(valor);
                                        // }
                                        suma += valor;
                                        
                                }
                                }
                            });

                        }
                    }
                });
            });
            // Convertir de float a tolocalestring dependiendo de la moneda
            if (this.proyecto.CURRENCY == 'USD') {
                suma = suma.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
            } else if (this.proyecto.CURRENCY == 'MXN') {

                suma = suma.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
            } else if (this.proyecto.CURRENCY == 'EUR') {
                //convertir a euro sin utilizar el tolocalestring
                suma = suma.toFixed(2) + '€';
            }
            this.suma = suma;
        },
        upload_image: async function (image_id, seccion_id) {
            let formData = new FormData();
            if (document.querySelector(`#${image_id}`).files.length === 0) {
                return ''
            }
            let imagen = document.querySelector(`#${image_id}`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let newName = arrname.join('.');
            imagen[0].name == newName;
            var newFile = new File([imagen[0]], newName, { type: "image/webp", lastModified: imagen[0].lastModified });
            if (imagen.length > 0) {
                formData.append('myFile', newFile);
            }

            return await axios.post(GLOBAL_APISERVER + `/private/repository/upload_by_name_blog/`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
                .then(function (response) {
                    if (response.data.response === "ok") {
                        return response.data.filename;
                    } else {
                        return response.data;
                    }
                })
                .catch(function (error) {
                    console.error(error);
                    return ''
                });
        },
        obtener_costos: async function () {
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/obtener_total/?id=' + this.id
                )
                .then(response => {
                    this.costo = response.data.data[0].COSTO_WTGS;
                    let valor_porcentaje = Number(this.infoCotizacionProyecto.SUBTOTAL) * (Number(this.infoCotizacionProyecto.MARGEN) / 100);
                    let total_con_margen = Number(this.costo) + Number(valor_porcentaje) + Number(this.infoCotizacionProyecto.COSTO_MOBDEMOB);
                    this.costo_total = total_con_margen;
                    console.log(this.costo);
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_proyecto: function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/proyecto-cotizador/?id=' + this.id
                )
                .then(response => {
                    console.log(response);
                    let proyecto = response.data.data[0];
                    this.proyecto = proyecto;
                    let status = proyecto.STATUS;
                    if (!status || status === "") status = "Pendiente";
                    this.nombre = proyecto.NOMBRE;
                    this.codigo = proyecto.CODIGO;
                    this.op_cliente_selected.selected = proyecto.ID_CLIENTE;
                    this.op_parque_selected.selected = proyecto.ID_PARQUE;
                    this.op_servicio_selected = proyecto.ID_SERVICIO;
                    this.op_status_selected = { selected: status };
                    this.op_etapa_selected.selected = proyecto.ETAPA;
                    this.acrom_parque = proyecto.ACROM_PARQUE;
                    this.acrom_serv = proyecto.ACROM_SERVICIO;
                    this.inicio = proyecto.FECHA_INICIO;
                    this.fin = proyecto.FECHA_FIN;
                    this.wtg = proyecto.WTGS;
                    this.encargado = proyecto.ENCARGADO_NOMBRE;
                    this.puesto = proyecto.ENCARGADO_PUESTO;
                    this.en_correo = proyecto.ENCARGADO_CORREO;
                    this.en_telefono = proyecto.ENCARGADO_TELEFONO;
                    this.servicio = proyecto.ID_SERVICIO;
                    this.total_inverso = proyecto.COTIZACION_INVERSA;
                    this.standBy1 = proyecto.PORCENTAJE_STAND_BY_1;
                    this.standBy2 = proyecto.PORCENTAJE_STAND_BY_2;
                    this.outJorandaL = proyecto.PORCENTAJE_HORA_FUERA_JORNADA;
                    this.empresa = proyecto.EMPRESA;
                    this.status_email= proyecto.STATUS_EMAIL;
                    if (proyecto.FOTO_PORTADA != null) {
                        this.imagenFondo = proyecto.FOTO_PORTADA;
                    }
                    if (proyecto.NOMBRE_REDACTOR == null) {
                        this.nombreRedactor = "Jose Rafael Fontalvo Cañas";
                    } else {
                        this.nombreRedactor = proyecto.NOMBRE_REDACTOR;
                    }
                    if (proyecto.PUESTO_REDACTOR == null) {
                        this.puestoRedactor = "Gerencia de ventas Grupo Salvacon";
                    } else {
                        this.puestoRedactor = proyecto.PUESTO_REDACTOR;
                    }
                    if (this.servicio != null) {
                        this.validar_wgts = true;
                    }
                    if (this.proyecto.PORCENTAJE_STAND_BY_1 == null) {
                        this.standBy1 = 50;
                    }
                    if (this.proyecto.PORCENTAJE_STAND_BY_2 == null) {
                        this.standBy2 = 75;
                    }
                    if (this.proyecto.PORCENTAJE_HORA_FUERA_JORNADA == null) {
                        this.outJorandaL = 150;
                    }
                })

                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_clientes: async function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/clientes/'
                )
                .then(response => {
                    this.clientes = response.data.data;
                    /* aqui iba el evento */
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_parques: async function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/parques/id_cliente/id_parque/?id=' + th.op_cliente_selected.selected + '&id_parque=' + th.op_parque_selected.selected
                )
                .then(response => {
                    console.log(response);
                    if (response.data.response == "error") {
                        th.op_cliente_selected.selected = "";
                        document.getElementById('select_parque').disabled = true;
                        this.parques = [];
                        this.codigo = "";
                        $("#mensaje-label").html("El cliente que fue seleccionado no tiene parques asignados.");
                    } else {
                        this.parques = response.data.data;
                        $("#mensaje-label").html("");
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_servicios: async function () {
            axios
                .get(
                    GLOBAL_APISERVER + '/private/vindgroup/servicios/'
                )
                .then(response => {
                    this.servicios = response.data.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        opciones(opcion) {
            //Actualizar y Seguir
            console.log(opcion);
            if (opcion === 1) { return location.href = "./?view=vindgroup-editar-proyecto-cotizacion&menu=vindgroup-editar-proyecto-cotizacion&id=" + this.id; }
            
            //Guardar/Actualizar
            if (opcion === 2) { return location.href = "./?view=vindgroup-editar-proyecto-cotizacion&menu=vindgroup-editar-proyecto-cotizacion"; }
        
            //Guardar/Actualizar y Salir
            if (opcion === 3) { location.href = "./?view=vindgroup-comercial-cotizacion&menu=vindgroup-comercial-cotizacion"; }

            // Agregar Nuevo
            if (opcion === 4) { return location.href = "./?view=vindgroup-wizard&menu=vindgroup-wizard&id=" + this.id; }
            
        },
        verificarCostosCompletos: function () {
            if (typeof (this.cotizaciones) == 'undefined') {
                this.mostrarDescargaCostos = true;
            } else {
                let suma = 0;
                let arrCotizaciones = [];
                this.cotizaciones.forEach((cotizacion) => {
                    suma += Number(cotizacion.COSTO);
                    if (cotizacion.COSTO != "0.00") {
                        arrCotizaciones.push(true);
                    }
                    this.suma_costos_extra = suma;
                });
                if (this.cotizaciones.length == arrCotizaciones.length) {
                    this.mostrarDescargaCostos = true;
                } else {
                    this.mostrarDescargaCostos = false;
                }
            }
        },
        obtener_costosExtra: function () {
            axios.get(GLOBAL_APISERVER + '/private/vindgroup/obtener_cotizaciones/?id=' + this.id)
                .then(response => {
                    //console.log(response);
                    this.cotizaciones = response.data.data;
                    if (typeof (this.cotizaciones) == 'undefined') { } else {
                        let suma = 0;
                        this.cotizaciones.forEach((item) => {
                            suma += Number(item.COSTO);
                        });
                        this.total = suma;
                    }
                    this.verificarCostosCompletos();
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        getEncargadosProyectos: function () {
            let th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener/todos/encargados/proyectos/")
                .then(response => {
                    this.encargadosExistentes = response.data.data;
                    this.$nextTick(() => {
                        $('#selectEncargado').select2({
                            placeholder: "Elige un encargado"
                        });
                        $('#selectEncargado').on("change", function (e) {
                            th.op_encargado.selected = $(this).val();
                            th.getEncargadoEspecifico();
                        });
                    });
                }).catch(error => {
                    console.log(error);
                });
        },
        getInfromacionCotiacion: async function () {
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/get/informacion/proyecto_cotizacion/?id=" + this.id)
                .then(response => {
                    this.infoCotizacionProyecto = response.data.data[0];
                }).catch(error => {
                    console.log(error);
                });
        },
        getEncargadoEspecifico: function () {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener/encargado_info/espec/?id=" + this.op_encargado.selected)
                .then(response => {
                    this.encargadoSeleccionado = response.data.data[0];
                    KTApp.unblockPage();
                }).catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        ver_cotizacion: async function () {
            axios.put(GLOBAL_APISERVER + "/private/vindgroup/cotizacion/ver/?id=" + id)
                .then(function (response) {
                
                    Swal.fire({
                        title: "Enviado",
                        comfirmButtonText: "Ok"
                    })
                })
        },
        jornadaPreChange: function () {
            if (this.jornadaPre == "semana") {
                this.diasLaborales = ["1", "2", "3", "4", "5"];
                this.horasJornada = "09:30";
                this.jornadaDecimal = 9.5;
            } else {
                this.diasLaborales = ["6", "0"];
                this.horasJornada = "10:00";
                this.jornadaDecimal = 10.0;
            }
        },
        agregar_fila: function (seccion1, grupo) {
            // ir a la seccion del grupo para insertar el nuevo campo
            let th = this;
            this.secciones_editables.forEach((seccion_editable) => {
                if (grupo == seccion_editable.GRUPO) {
                    seccion_editable.SECCIONES.forEach((seccion) => {
                        if (seccion.TIPO == "TABLA_EN") {
                            if (seccion.ORDEN_GRUPO == seccion1) {
                                let nuevoCampo = {
                                   
                                    "ID": "",
                                    "ID_INSTANCIA": seccion.ID_INSTANCIA,
                                    "ID_COTIZACION": seccion.ID_COTIZACION,
                                    "ID_COTIZACION_PAG" : seccion.ID_COTIZACION_PAG,
                                    "TIPO": seccion.TABLAS.TABLA_FI[0].TIPO,
                                    "KEY": seccion.TABLAS.TABLA_FI[0].KEY,
                                    "VALUE": "",
                                    "GRUPO": seccion.GRUPO,
                                    "ORDEN_GRUPO": seccion.ORDEN_GRUPO,
                                    "ORDEN": seccion.ORDEN,
                                    "ACTIVO": "1",
                                };
                                seccion.TABLAS.TABLA_FI.push(nuevoCampo);
                            }
                        }
                    });
                }
            });
            
        },
        agregar_fila2: function (grupo) {
            // ir a la seccion del grupo para insertar el nuevo campo
            let th = this;
            this.secciones_editables.forEach((seccion_editable) => {
                if (grupo == seccion_editable.GRUPO) {
                    seccion_editable.SECCIONES.forEach((seccion) => {
                        if (seccion.TIPO == "TABLA_EN") {
                            let nuevoCampo = {
                               
                                "ID": "",
                                "ID_INSTANCIA": seccion.ID_INSTANCIA,
                                "ID_COTIZACION": seccion.ID_COTIZACION,
                                "ID_COTIZACION_PAG" : seccion.ID_COTIZACION_PAG,
                                "TIPO": seccion.TABLAS.TABLA_FI[0].TIPO,
                                "KEY": seccion.TABLAS.TABLA_FI[0].KEY,
                                "VALUE": "",
                                "GRUPO": seccion.GRUPO,
                                "ORDEN_GRUPO": seccion.ORDEN_GRUPO,
                                "ORDEN": seccion.ORDEN,
                                "ACTIVO": "1",
                            };
                            seccion.TABLAS.TABLA_FI.push(nuevoCampo);
                        }
                    });
                }
            });
        }
        ,
        eliminar_fila: function (seccion1, grupo) {
            // ir a la seccion del grupo para eliminar el campo
            let th = this;
            this.secciones_editables.forEach((seccion_editable) => {
                if (grupo == seccion_editable.GRUPO) {
                    seccion_editable.SECCIONES.forEach((seccion) => {
                        if (seccion.TIPO == "TABLA_EN") {
                            if (seccion.ORDEN_GRUPO == seccion1) {
                                //OBTENER EL INDEX DEL ULTIMO ELEMENTO MIENTRAS SEA ACTIVO
                                let ultimoIndex = 0;
                                seccion.TABLAS.TABLA_FI.forEach((campo, index) => {
                                    if (campo.ACTIVO == "1") {
                                        ultimoIndex = index;
                                    }
                                });
                                //VERIFICAR SI LOS ULTIMOS ELEMENTOS TIENE ID
                                if (seccion.TABLAS.TABLA_FI[ultimoIndex].ID == "") {
                                    //ELIMINAR EL ULTIMO ELEMENTO
                                    seccion.TABLAS.TABLA_FI.splice(ultimoIndex, 1);
                                } else {
                                    //CAMBIAR EL ACTIVO DEL ULTIMO ELEMENTO
                                    seccion.TABLAS.TABLA_FI[ultimoIndex].ACTIVO = "0";
                                }
                            }
                        }
                    });
                }
            });
        },
        eliminar_fila2: function (grupo) {
            // ir a la seccion del grupo para eliminar el campo
            let th = this;
            this.secciones_editables.forEach((seccion_editable) => {
                if (grupo == seccion_editable.GRUPO) {
                    seccion_editable.SECCIONES.forEach((seccion) => {
                        if (seccion.TIPO == "TABLA_EN") {
                            //OBETENER EL INDEX DEL ULTIMO ELEMENTO MIENTRAS SEA ACTIVO
                            let ultimoIndex = 0;
                            seccion.TABLAS.TABLA_FI.forEach((campo, index) => {
                                if (campo.ACTIVO == "1") {
                                    ultimoIndex = index;
                                }
                            });
                            //VERIFICAR SI LOS ULTIMOS ELEMENTOS TIENE ID
                            if (seccion.TABLAS.TABLA_FI[ultimoIndex].ID == "") {
                                //ELIMINAR EL ULTIMO ELEMENTO
                                seccion.TABLAS.TABLA_FI.splice(ultimoIndex, 1);
                            } else {
                                //CAMBIAR EL ACTIVO DEL ULTIMO ELEMENTO
                                seccion.TABLAS.TABLA_FI[ultimoIndex].ACTIVO = "0";
                            }
                        }
                    });
                }
            });
        },
        modal_cotizacion_reporte: async function () {
            let th = this;
            this.reporte = "";
            moment.locale("es-MX")
            this.fecha = moment().format("DD/MM/YYYY");
            // let fecha_inicio = moment(this.proyecto.FECHA_INICIO).format("DD-MMMM-YYYY");
            // let fecha_fin = moment(this.proyecto.FECHA_FIN).format("DD-MMMM-YYYY");
            // let valor_porcentaje = Number(this.infoCotizacionProyecto.SUBTOTAL) * (Number(this.infoCotizacionProyecto.MARGEN) / 100);
            // let subtotal_margen = Number(this.infoCotizacionProyecto.SUBTOTAL) + Number(valor_porcentaje);
            // let total_con_margen = Number(this.costo) + Number(valor_porcentaje) + Number(this.infoCotizacionProyecto.COSTO_MOBDEMOB);
            //Determinar dias laborales
            // let diasLaborales = this.infoCotizacionProyecto.DIAS_LABORALES.split(',');
            // let diasTexto = "";
            //Texto moneda cotización
            // let currencyExpl = "";
            // if (this.infoCotizacionProyecto.CURRENCY == "USD") {
            //     currencyExpl = "(dólares americanos)";
            // } else if ("MXN") {
            //     currencyExpl = "(pesos mexicanos)";
            // }
            //Día de inicio 0 domingo, 1 lunes, ...
            // switch (diasLaborales[0]) {
            //     case '1':
            //         diasTexto += "Lunes a ";
            //         break;
            //     case '2':
            //         diasTexto += "Martes a ";
            //         break;
            //     case '3':
            //         diasTexto += "Miércoles a ";
            //         break;
            //     case '4':
            //         diasTexto += "Jueves a ";
            //         break;
            //     case '5':
            //         diasTexto += "Viernes a ";
            //         break;
            //     case '6':
            //         diasTexto += "Sábado a ";
            //         break;
            //     case '0':
            //         diasTexto += "Domingo a ";
            //         break;
            // }
            //Dia de termino
            // let lastIndex = (diasLaborales.length) - 1;
            // switch (diasLaborales[lastIndex]) {
            //     case '1':
            //         diasTexto += "Lunes";
            //         break;
            //     case '2':
            //         diasTexto += "Martes";
            //         break;
            //     case '3':
            //         diasTexto += "Miércoles";
            //         break;
            //     case '4':
            //         diasTexto += "Jueves";
            //         break;
            //     case '5':
            //         diasTexto += "Viernes";
            //         break;
            //     case '6':
            //         diasTexto += "Sábado";
            //         break;
            //     case '0':
            //         diasTexto += "Domingo";
            //         break;
            // }
            //Verificar si algun dato de contacto cliente está vacío
            // this.proyecto.CLIENTE == "" ? this.proyecto.CLIENTE = "-" : this.proyecto.CLIENTE;
            // this.proyecto.CLIENTE_EMPRESA == "" ? this.proyecto.CLIENTE_EMPRESA = "-" : this.proyecto.CLIENTE_EMPRESA;
            // this.proyecto.CLIENTE_RFC == "" ? this.proyecto.CLIENTE_RFC = "-" : this.proyecto.CLIENTE_RFC;
            // this.proyecto.CLIENTE_DIRECCION == "" ? this.proyecto.CLIENTE_DIRECCION = "-" : this.proyecto.CLIENTE_DIRECCION;
            // this.proyecto.CLIENTE_TELEFONO == "" ? this.proyecto.CLIENTE_TELEFONO = "-" : this.proyecto.CLIENTE_TELEFONO;
            let empresa = this.proyecto.EMPRESA;
            
            let color = "";
            let subcolor = "";
            let logo = "";
            if (empresa == "Salvacon") {
                color = "#c91517";
                subcolor = "#000066";
                // Agregar color a la varible del css --tipo-color 
                document.documentElement.style.setProperty('--tipo-color', color);
                // Agregar logo a la varible del css --tipo-color-2
                document.documentElement.style.setProperty('--tipo-subcolor', subcolor);
                logo = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/logosalvacon_blog_eba1348c539154c89ceff6dda71cc986.webp";

            } else if (empresa == "Vindgroup") {
                color = "#ffcc33";
                subcolor = "#000000";
                // Agregar color a la varible del css --tipo-color
                document.documentElement.style.setProperty('--tipo-color', color);
                document.documentElement.style.setProperty('--tipo-subcolor', subcolor);
                // Logo
                logo = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/VINDGROUP_blog_e19fd051ddf59690f56532c59cd1f898.webp";
                // logo = "https://dev.clevertechnology.com.mx/dev/joselu/clevercloud/sitio/publish/vindgroup.com.mx/assets/images/logo.png";
            } else if (empresa == "Zona Epi") {
                color = "#f7ac00";
                subcolor = "#000000";
                // Agregar color a la varible del css --tipo-color
                document.documentElement.style.setProperty('--tipo-color', color);
                document.documentElement.style.setProperty('--tipo-subcolor', subcolor);
                // Logo
                logo = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/logozonaepi_blog_3904832580acce5cbfe12131086d3691.webp";
            } else if (empresa == "Visus") {
                color = "#2a4c6f";
                subcolor = "#000000";
                // Agregar color a la varible del css --tipo-color
                document.documentElement.style.setProperty('--tipo-color', color);
                document.documentElement.style.setProperty('--tipo-subcolor', subcolor);
                // Logo
                logo = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/logovisus_blog_09074a3540806cf3d21dec253de1f371.webp";
            }
            let reporte = `
            <style>
             /* Estilos css*/
                @import url('./assets/css/vindgroup_cotizacion.css');
            </style>
            <div class="reporte">
            `;
            th.secciones_editables.forEach((seccion, index) => {
                if (seccion.GRUPO == 'PAG 1') {
                    let titulo, subtitulo, cita_para, cargo_para, cita_de, cargo_de, imagen_fodo, codigo, fecha;
                    subtitulo = this.proyecto.SERVICIO + " - " + this.proyecto.PARQUE;
                    codigo = this.proyecto.CODIGO;
                    cita_para = this.proyecto.NOMBRE_SOLICITANTE + " " + this.proyecto.APELLIDOS_SOLICITANTE;
                    cargo_para = this.proyecto.PUESTO_SOLICITANTE.toUpperCase();
                    cita_de = this.proyecto.NOMBRE_REDACTOR;
                    cargo_de = this.proyecto.PUESTO_REDACTOR.toUpperCase();
                    titulo = this.proyecto.NOMBRE;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        
                        // if (seccion.TIPO == 'TEXTO') {
                        //     if (seccion.KEY == 'parrafo-cargo-para') {
                        //         cargo_para = seccion.VALUE;
                        //     }
                            
                        // }
                        if (seccion.TIPO == 'IMAGEN') {
                            imagen_fodo = seccion.VALUE;
                        }
                    });

                    reporte += `
            <!-- Propuesta comercial -->
    <div class="contenedor page" id="${seccion.GRUPO}">
        <div class="figura-paralel__fondo">
            <img src="${GLOBAL_PUBLIC_REPO}/${imagen_fodo}" alt="">
        </div>
        <div class="figura-paralel__fondo2"></div>
        <div class="figura-paralel__fondo3"></div>
        <div class="figura-paralel__fondo4"></div>
        <div class="figura-paralel__fondo5"></div>
        <div class="figura-paralel__fondo6"></div>
        <div class="propu__logo">
            <img src="${logo}" alt="">
        </div>
        <div class="propu__title">
            <h1>${titulo}</h1>
        </div>
        <div class="propu__subtitle">
            <h2>${subtitulo}</h2>
            <div class="propu_sub">
                <div class="propu_icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                    </svg>
                </div>
                <div class="propu-group-p_1">
                    <p class="propu-group__title">PREPARADA PARA: ${cita_para}</p>
                    <p class="propu-group__parrafo">${cargo_para}</p>
                </div>
            </div>
            <div class="propu_sub">
                <div class="propu_icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                    </svg>
                </div>
                <div class="propu-group-p_1">
                    <p class="propu-group__title">PREPARADA POR: ${cita_de}</p>
                    <p class="propu-group__parrafo">${cargo_de}</p>
                </div>
            </div>
            <div class="propu_sub">
                <div class="propu_icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard-fill" viewBox="0 0 16 16">
                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm9 1.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 0-1h-4a.5.5 0 0 0-.5.5ZM9 8a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 0-1h-4A.5.5 0 0 0 9 8Zm1 2.5a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 0-1h-3a.5.5 0 0 0-.5.5Zm-1 2C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 0 2 13h6.96c.026-.163.04-.33.04-.5ZM7 6a2 2 0 1 0-4 0 2 2 0 0 0 4 0Z"/>
                    </svg>
                </div>
                <div class="propu-group-p_1">
                    <p class="propu-group__title">ID:</p>
                    <p class="propu-group__parrafo">${codigo}</p>
                </div>
            </div>
            <div class="propu_sub">
                <div class="propu_icono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-event" viewBox="0 0 16 16">
                        <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1z"/>
                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                    </svg>
                </div>
                <div class="propu-group-p_1">
                    <p class="propu-group__title">FECHA</p>
                    <p class="propu-group__parrafo">${this.fecha}</p>
                    
                </div>
            </div>
        </div>
        <div class="pagina"></div>      
    </div>
    `;
                } else if (seccion.GRUPO == 'PAG 2') {
                    let titulo, lista;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            if (seccion.KEY == 'titulo-principal') {
                                titulo = seccion.VALUE;
                            }
                        }
                    });
                    
                    reporte += `
    <!-- Indice -->
    <div class="contenedor page id="${seccion.GRUPO}">
        <div class="indice__encabezado"></div>
        <div class="indice__cuerpo">
            <div class="indice__contenido">
                <div class="indice__title">
                    <h1>${titulo}</h1>
                </div>
                <div class="tabla-de-contenido">
                    <ul>
                    `;
                    th.secciones_editables.forEach((seccion, index) => {
                        if (seccion.GRUPO != 'PAG 1' && seccion.GRUPO != 'PAG 2') {
                            seccion.SECCIONES.forEach((seccion, index) => {
                                if (seccion.TIPO == 'TITULO') {
                                    if (seccion.KEY == 'titulo-principal') {
                                        reporte += `
                        <li><a href="#${seccion.GRUPO}">${seccion.VALUE}</a><span>${seccion.GRUPO}</span></li>
                        `;
                                    }
                                }
                            });
                        }
                    });
                    reporte += `
                    </ul>
                </div>
                <div class="indice__figura"></div>
            </div>
        </div>
        <div class="indice__pie"></div>
        <div class="pagina"></div>
    </div>
    `;
                }
                else if (seccion.GRUPO == 'PAG 3') {
                    let titulo, contenido, imagen_fondo;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            if (seccion.KEY == 'titulo-principal') {
                                titulo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'parrafo-contenido') {
                                // realizar salto de linea
                                contenido = seccion.VALUE;
                                contenido = contenido.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenido = contenido.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                                //Cada vez que se encuente la palabra VINGROUP se le aplicara un estilo
                                contenido = contenido.replace(/VINGROUP/g, '<span class="vingroup">VINGROUP</span>');
                                //Cada vez que se encuente la palabra VISUS se le aplicara un estilo
                                contenido = contenido.replace(/VISUS/g, '<span class="visus">VISUS</span>');
                                //Cada vez que se encuente la palabra ZONA EPI se le aplicara un estilo
                                contenido = contenido.replace(/ZONA EPI/g, '<span class="zona-epi">ZONA EPI</span>');
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                            imagen_fondo = seccion.VALUE;
                        }
                    });
                    reporte += `
    <!-- DECLARACIÓN DE CONFIDENCIALIDAD -->
    <div id="seccion-1" class="contenedor page id="${seccion.GRUPO}">
        <div class="confi__contenido">
            <div class="confi__colum-1">
                <div class="confi__title">
                    <p>${titulo}</p>
                </div>
                <div class="confi__contenido__body">
                    <p>${contenido}</p>
                </div>
            </div>
            <div class="confi__colum-2">
                <img src="${GLOBAL_PUBLIC_REPO}/${imagen_fondo}" alt="">
            </div>
        </div>
    </div>
    `;
                }
                else if (seccion.GRUPO == 'PAG 4') {
                    let titulo, contenid_izq, contenid_der, imagen_superior, imagen_inferior;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            if (seccion.KEY == 'titulo-principal') {
                                titulo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'parrafo-izquierdo') {
                                // realizar salto de linea
                                contenid_izq = seccion.VALUE;
                                contenid_izq = contenid_izq.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenid_izq = contenid_izq.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == 'parrafo-derecho') {
                                // realizar salto de linea
                                contenid_der = seccion.VALUE;
                                contenid_der = contenid_der.replace(/\n/g, '<br>');
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                            if (seccion.KEY == 'imagen-superior') {
                                imagen_superior = seccion.VALUE;
                            }
                            if (seccion.KEY == 'imagen-inferior') {
                                imagen_inferior = seccion.VALUE;
                            }
                        }
                    });
                    reporte += `
    <!-- NUESTRA EMPRESA -->
    <div class="contenedor page">
        <div class="empresa_contenedor">
            <div class="empresa__comulna1">
                <img src="${GLOBAL_PUBLIC_REPO}/${imagen_superior}" alt="">
            </div>
            <div class="empresa__figura1">
                <h1>${titulo}</h1>
            </div>
            <div class="empresa__figura2"></div>
            <div class="empresa__comulna2">
                <div class="empresa__contenido">
                    <div class="empresa__figura3"></div>
                    <div class="empresa__card1">
                        <p>${contenid_izq}</p>
                    </div>
                    <div class="empresa__card2">
                        <p>${contenid_der}</p>
                    </div>
                    <div class="empresa__img">
                        <img src="${GLOBAL_PUBLIC_REPO}/${imagen_inferior}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    `;
                }
                else if (seccion.GRUPO == 'PAG 5') {
                    let titulo, subtitulo_1, subtitulo_2, subtitulo_3, contenido_1, contenido_2, contenido_3, imagen_1, imagen_2, imagen_3;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            if (seccion.KEY == 'titulo-principal') {
                                titulo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'SUBTITULO') {
                            if (seccion.KEY == 'subtitulo-1') {
                                subtitulo_1 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'subtitulo-2') {
                                subtitulo_2 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'subtitulo-3') {
                                subtitulo_3 = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'texto-1') {
                                // realizar salto de linea
                                contenido_1 = seccion.VALUE;
                                contenido_1 = contenido_1.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenido_1 = contenido_1.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == 'texto-2') {
                                // realizar salto de linea
                                contenido_2 = seccion.VALUE;
                                contenido_2 = contenido_2.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenido_2 = contenido_2.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == 'texto-3') {
                                contenido_3 = seccion.VALUE;
                                contenido_3 = contenido_3.replace(/\n/g, '<br>');
                                //Cada vez que se encuente la palabra SALVACOM se le aplicara un estilo
                                contenido_3 = contenido_3.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                            if (seccion.KEY == 'imagen-1') {
                                imagen_1 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'imagen-2') {
                                imagen_2 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'imagen-3') {
                                imagen_3 = seccion.VALUE;
                            }
                        }
                    });
            
                    reporte += `
    <!-- OBJETIVO, MISIÓN Y VISIÓN -->
    <div class="contenedor page">
        <div class="figura_title">
            <div class="figura1_title">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2"></div>
        </div>
        <div class="objetivo__contenido">
            <div class="objetivo_body">
                <div class="column">
                    <img src="${GLOBAL_PUBLIC_REPO}/${imagen_1}" alt="Imagen 1">
                </div>
                <div class="column">
                    <h2>${subtitulo_1}</h2>
                    <p>${contenido_1}</p>
                </div>
                <div class="column">
                    <img src="${GLOBAL_PUBLIC_REPO}/${imagen_2}" alt="Imagen 2">
                </div>
                <div class="column">
                    <h2>${subtitulo_2}</h2>
                    <p>${contenido_2}</p>
                </div>
                <div class="column">
                    <img src="${GLOBAL_PUBLIC_REPO}/${imagen_3}" alt="Imagen 3">
                </div>
                <div class="column">
                    <h2>${subtitulo_3}</h2>
                    <p>${contenido_3}</p>
                </div>
            </div>
        </div>
        <div class="objetivo__pie"></div>
    </div>
            `;
                }
                if (seccion.GRUPO == 'PAG 6') {
                    let titulo = "", parrafo = "", tabla_s_iz = "", tabla_i_iz = "", tabla_s_de = "", tabla_i_de = "";
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'parrafo-superior') {
                                parrafo = seccion.VALUE;
                                parrafo = parrafo.replace(/\n/g, '<br>');
                                parrafo = parrafo.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == 'TABLA_EN') {
                            // TABLA SUPERIOR IZQUIERDA
                            if (seccion.KEY == 'tabla-s-iz-encabezado') {
                                tabla_s_iz = `
                                <div class="tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>${seccion.VALUE}</th>
                                </tr>
                            </thead>
                            <tbody>
                            `;
                                seccion.TABLAS.TABLA_FI.forEach((fila, index) => {
                                    tabla_s_iz += `
                                    <tr>
                                        <td>${fila.VALUE}</td>
                                    </tr>
                                `;
                                });
                                tabla_s_iz += `
                            </tbody>
                        </table>
                    </div>
                                `;
                            }
                            // tabla inferior izquierda
                            if (seccion.KEY == 'tabla-i-iz-encabezado') {
                                tabla_i_iz = `
                                <div class="tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>${seccion.VALUE}</th>
                                </tr>
                            </thead>
                            <tbody>
                               `;
                                seccion.TABLAS.TABLA_FI.forEach((fila, index) => {
                                    tabla_i_iz += `
                                    <tr>
                                        <td>${fila.VALUE}</td>
                                    </tr>
                                `;
                                });
                                tabla_i_iz += `
                            </tbody>
                        </table>
                    </div>
                </div>
                `;
                                
                            }
                            // tabla superior derecha
                            if (seccion.KEY == 'tabla-s-de-encabezado') {
                                tabla_s_de = `
                                <div class="tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>${seccion.VALUE}</th>
                                </tr>
                            </thead>
                            <tbody>
                            `;
                                seccion.TABLAS.TABLA_FI.forEach((fila, index) => {
                                    tabla_s_de += `
                                <tr>
                                    <td>${fila.VALUE}</td>
                                </tr>
                            `;
                                });
                                tabla_s_de += `
                            </tbody>
                        </table>
                    </div>
                                `;
                            }
                            // tabla inferior derecha
                            if (seccion.KEY == 'tabla-i-de-encabezado') {
                                tabla_i_de = `
                                <div class="tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>${seccion.VALUE}</th>
                                </tr>
                            </thead>
                            <tbody>
                            `;
                                seccion.TABLAS.TABLA_FI.forEach((fila, index) => {
                                    tabla_i_de += `
                                <tr>
                                    <td>${fila.VALUE}</td>
                                </tr>
                            `;
                                });
                                tabla_i_de += `
                                
                            </tbody>
                        </table>
                    </div>
                                `;
                            }
                        }
                    });
                        
                    reporte += `     
    <!-- IDENTIFICACIÓN DE LA NECESIDAD -->
    <div class="contenedor page">
        <div class="figura_title1">
            <div class="figura1_title1">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2_1"></div>
        </div>
        <div class="necesida__contenido">
            <p>${parrafo}</p>
            <div class="tablas">
                <div class="necesidad-tabla__colum">
                    ${tabla_s_iz}
                    ${tabla_i_iz}
                <div class="necesidad-tabla__colum">
                    ${tabla_s_de}
                    ${tabla_i_de}
                </div>
            </div>


        </div>
    </div>
                `;
                }
                if (seccion.GRUPO == 'PAG 7') {
                    let titulo, fecha_propuesta, fecha_adjudicacion, fecha_inicio, revision_inicial, fecha_fin, precio_aerogenerador, hora_tecnico, precio_hora, moneda, WTG;
                    fecha_inicio = this.proyecto.FECHA_INICIO;
                    fecha_fin = this.proyecto.FECHA_FIN;
                    moneda = this.proyecto.CURRENCY;
                    fecha_propuesta = this.fecha;
                    // cambiar formato de fecha
                    fecha_inicio = fecha_inicio.split('-');
                    fecha_inicio = fecha_inicio[2] + '/' + fecha_inicio[1] + '/' + fecha_inicio[0];
                    fecha_fin = fecha_fin.split('-');
                    fecha_fin = fecha_fin[2] + '/' + fecha_fin[1] + '/' + fecha_fin[0];
                    if (moneda == 'USD') {
                        moneda = moneda + '(Dólares Americanos)';
                    } else if(moneda == 'MXN') {
                        moneda = moneda + '(Pesos Mexicanos)';
                    } else if (moneda == 'EUR') {
                        moneda = moneda + '(Euros)';
                    }
                    if (this.proyecto.WTGS == 'WTGS') {
                        WTG = '(no aplica)';
                    } else {
                        WTG = "";
                    }
                    
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'DATE') {
                            if (seccion.KEY == 'fecha-propuestas') {
                                fecha_propuesta = seccion.VALUE;
                                fecha_propuesta = fecha_propuesta.split('-');
                                fecha_propuesta = fecha_propuesta[2] + '/' + fecha_propuesta[1] + '/' + fecha_propuesta[0];
                            }
                            if (seccion.KEY == 'fecha-adjudicación') {
                                fecha_adjudicacion = seccion.VALUE;
                                fecha_adjudicacion = fecha_adjudicacion.split('-');
                                fecha_adjudicacion = fecha_adjudicacion[2] + '/' + fecha_adjudicacion[1] + '/' + fecha_adjudicacion[0];
                            }
                            
                            if (seccion.KEY == 'revisión-inicial') {
                                revision_inicial = seccion.VALUE;
                                revision_inicial = revision_inicial.split('-');
                                revision_inicial = revision_inicial[2] + '/' + revision_inicial[1] + '/' + revision_inicial[0];
                            }
                            
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'Precio-aerogenerador') {
                                precio_aerogenerador = parseFloat (seccion.VALUE);
                                // CONVERTIR A MONEDA LOCAL MXN
                                if(moneda == 'USD(Dólares Americanos)'){
                                    precio_aerogenerador = precio_aerogenerador.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
                                } else if (moneda == 'EUR(Euros)') {
                                    precio_aerogenerador = precio_aerogenerador.toLocaleString('de-DE', { style: 'currency', currency: 'EUR' });
                                } else {
                                    precio_aerogenerador = precio_aerogenerador.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                                }
                            }
                            if (seccion.KEY == 'hora-técnico') {
                                hora_tecnico = parseFloat(seccion.VALUE);
                                // CONVERTIR A MONEDA LOCAL MXN
                               if(moneda == 'USD(Dólares Americanos)'){
                                    hora_tecnico = hora_tecnico.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
                               } else if (moneda == 'EUR(Euros)') {
                                    hora_tecnico = hora_tecnico.toLocaleString('de-DE', { style: 'currency', currency: 'EUR' });
                               } else {
                                    hora_tecnico = hora_tecnico.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                               }
                            }
                            if (seccion.KEY == 'precio-hora') {
                                precio_hora = parseFloat(seccion.VALUE);
                                // CONVERTIR A MONEDA LOCAL MXN
                                if(moneda == 'USD(Dólares Americanos)'){
                                    precio_hora = precio_hora.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
                                } else if (moneda == 'EUR(Euros)') {
                                    precio_hora = precio_hora.toLocaleString('de-DE', { style: 'currency', currency: 'EUR' });
                                } else {
                                    precio_hora = precio_hora.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                                }
                            }
                        }
                    });



                reporte += `
    <!-- ALCANCE DEL PROYECTO -->
    <div class="contenedor page">
        <div class="figura_title2">
            <div class="figura1_title2">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2_2"></div>
        </div>
        <div class="alcance-contenido">
            <div class="alcance-columna_1">
                <div class="alcance-fila_1 alcance_logos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50%" height="50%" class="bi bi-clipboard-check logo-color" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                    <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
                    <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
                    </svg>
                </div>
                <div class="alcance-fila_2 alcance_logos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50%" height="50%" class="bi bi-stopwatch logo-color" viewBox="0 0 16 16">
                        <path d="M8.5 5.6a.5.5 0 1 0-1 0v2.9h-3a.5.5 0 0 0 0 1H8a.5.5 0 0 0 .5-.5V5.6z"/>
                        <path d="M6.5 1A.5.5 0 0 1 7 .5h2a.5.5 0 0 1 0 1v.57c1.36.196 2.594.78 3.584 1.64a.715.715 0 0 1 .012-.013l.354-.354-.354-.353a.5.5 0 0 1 .707-.708l1.414 1.415a.5.5 0 1 1-.707.707l-.353-.354-.354.354a.512.512 0 0 1-.013.012A7 7 0 1 1 7 2.071V1.5a.5.5 0 0 1-.5-.5zM8 3a6 6 0 1 0 .001 12A6 6 0 0 0 8 3z"/>
                    </svg>
                </div>
                <div class="alcance-fila_3 alcance_logos">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50%" height="50%" class="bi bi-calculator logo-color" viewBox="0 0 16 16">
                    <path d="M12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h8zM4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4z"/>
                    <path d="M4 2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5v-2zm0 4a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm3-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm3-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-4z"/>
                    </svg>
                </div>
            </div>
            <div class="alcance-columna_2">
                <div class="alcance-fila_1">
                    
                        <h1 class="alcance__title">Propuesta comercial</h1>
                        <ul class="alcance__lista">
                            <li>Costo por aerogenerador</li>
                            <li>Precio Hora Hombre Técnico Vertical Stand By ${WTG}</li>
                            <li>Precio Hora Hombre Técnico Vertical  ${WTG}</li>
                            <li>Moneda de la cotización ${moneda}</li>
                            <li>Términos y Condiciones comerciales del servicio</li>
                            <li>Plazos de ejecución</li>
                        </ul>
                    
                </div>
                <div class="alcance-fila_2">
                    <h1 class="alcance__title">Requerimientos Cronológicos</h1>
                    <div class="alcance-tabla__columna">
                        <div class="form-group">
                            <div class="form-group-label">
                            <label for="exampleFormControlInput1">Presentación de propuestas:</label>
                            </div>
                            <div class="form-group-p">
                                <p>${fecha_propuesta}</p>
                            </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group-label">
                                <label for="exampleFormControlInput1">Comienzo del Proyecto:</label>
                            </div>
                            <div class="form-group-p">
                                <p>${fecha_inicio}</p>
                            </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group-label">
                                <label for="exampleFormControlInput1">Finalización del Proyecto:</label>
                            </div>
                            <div class="form-group-p">
                                <p>${fecha_fin}</p>
                            </div>
                            </div>
                        </div>
                        <div class="alcance-tabla__columna">
                            <div class="form-group">
                                <div class="form-group-label">
                                <label for="exampleFormControlInput1">Fecha de Adjudicación:</label>
                            </div>
                            <div class="form-group-p">
                                <p>${fecha_adjudicacion}</p>
                            </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group-label">
                                <label for="exampleFormControlInput1">Revisión inicial con el cliente</label>
                            </div>
                            <div class="form-group-p">
                                <p>${revision_inicial }</p>
                            </div>
                            </div>
                        </div>
                </div>
                <div class="alcance-fila_3">
                    <h1 class="alcance__title">Requerimientos de Costes</h1>
                    <div class="form-group">
                        <div class="form-group-label_1">
                            <label for="exampleFormControlInput1">Precio por aerogenerador: <br>${moneda}</label>
                        </div>
                        <div class="form-group-p_1">
                            <p>${precio_aerogenerador}</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-group-label_1">
                            <label for="exampleFormControlInput1">HH x técnico vertical:</label>
                        </div>
                        <div class="form-group-p_1">
                            <p>${hora_tecnico}</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-group-label_1">
                            <label for="exampleFormControlInput1">Precio Hora stand by:</label>
                        </div>
                        <div class="form-group-p_1">
                            <p>${precio_hora}</p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
            `;
                    }
            
                if (seccion.GRUPO == "PAG 8") {
                    let titulo, subtitulo_1, sub_subtitulo1, contenido_1, sub_subtitulo_2, contenido_2, subtitulo_2, contenido_3, imagen;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == "TITULO") {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == "SUBTITULO") {
                            if (seccion.KEY == "subtitulo-1") {
                                subtitulo_1 = seccion.VALUE;
                            }
                            if (seccion.KEY == "subtitulo-2") {
                                subtitulo_2 = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == "SUB-SUBTITULO") {
                            if (seccion.KEY == "sub-subtitulo-1") {
                                sub_subtitulo1 = seccion.VALUE;
                            }
                            if (seccion.KEY == "sub-subtitulo-2") {
                                sub_subtitulo_2 = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == "TEXTO") {
                            if (seccion.KEY == "texto-1") {
                                contenido_1 = seccion.VALUE;
                                contenido_1 = contenido_1.replace(/\n/g, '<br>');
                                contenido_1 = contenido_1.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == "texto-2") {
                                contenido_2 = seccion.VALUE;
                                contenido_2 = contenido_2.replace(/\n/g, '<br>');
                                contenido_2 = contenido_2.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            if (seccion.KEY == "texto-3") {
                                contenido_3 = seccion.VALUE;
                                contenido_3 = contenido_3.replace(/\n/g, '<br>');
                                contenido_3 = contenido_3.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == "IMAGEN") {
                            imagen = seccion.VALUE;
                        }
                    });
                reporte += `
    <!-- ALCANCE REQUERIMIENTOS Y COSTOS -->
    <div class="contenedor page">
        <div class="figura_title2">
            <div class="figura1_title2">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2_2"></div>
        </div>
            <div class="costos-contenido">
                <div class="costos-columnas">
                    <div class="costos-objetivos">
                        <h2 class="costos-columnas__title">${subtitulo_1}</h2>
                        <h3 class="costos-columnas__subtitle">${sub_subtitulo1}</h3>
                        <p class="costos-columnas__parrafos">${contenido_1}</p>
                        <h3 class="costos-columnas__subtitle">${sub_subtitulo_2}</h3>
                        <p class="costos-columnas__parrafos">${contenido_2}</p>
                        <h2 class="costos-columnas__title">${subtitulo_2}</h2>
                        <p class="costos-columnas__parrafos_2">${contenido_3}</p>
                    </div>
                </div>
                <div class="costos-columnas">
                    <img src="${GLOBAL_PUBLIC_REPO}/${imagen}" alt="">
                </div>
            </div>
        </div>
    </div>
    `;
                     }
            
                if (seccion.GRUPO == "PAG 9") {
                    let titulo, parrafo, TABLA_EN = [], TABLA_FIS, datos = [];
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'parrafo-superior') {
                                parrafo = seccion.VALUE;
                                parrafo = parrafo.replace(/\n/g, '<br>');
                                parrafo = parrafo.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == 'TABLA_EN') {
                            //Agregar el encabezado de la tabla
                            TABLA_EN.push(seccion);
                            }
                    });
                    //GENERAR LA FILAS DE LA TABLA 
                    
                    console.log(TABLA_EN);
                    reporte += `
    <!-- COSTES O PRESUPUESTO -->
    <div class="contenedor page">
        <div class="figura_title2">
            <div class="figura1_title2">
                <h1>${titulo}</h1>
            </div>
            <div class="figura1__figura2_2"></div>
        </div>
        <div class="costes-contenido">
            <p class="costes-contenid__parrafo">${parrafo}</p>
            <div class="costes-contenido__table">
                <table class="costes__table">
                    <thead>
                      <tr>
                      `;
                    TABLA_EN.forEach((en, index) => {
                        reporte += `
                        <th>${en.VALUE}</th>
                        `;
                    });
                    reporte += `
                      </tr>
                    </thead>
                    <tbody>`;
                    //GENERAR LAS FILAS DE LA TABLA
                    for (let i = 0; i < TABLA_EN[0].TABLAS.TABLA_FI.length; i++) {
                        //verificar que la fila este activa
                        if (TABLA_EN[0].TABLAS.TABLA_FI[i].ACTIVO == 1) {
                            reporte += `<tr>`;
                            TABLA_EN.forEach((en, index) => {
                                //convertir a moneda local la coluna que pertenesca a cantidad
                                if (en.TABLAS.TABLA_FI[i].VALUE != '' && (en.VALUE == 'COSTO TOTAL' || en.VALUE == 'COSTO UNITARIO')) {
                                        datos[i] = parseFloat(en.TABLAS.TABLA_FI[i].VALUE);
                                        datos[i] = datos[i].toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                                        reporte += `<td>${datos[i]}</td>`;
                                } else {
                                    reporte += `<td>${en.TABLAS.TABLA_FI[i].VALUE}</td>`;
                                }
                                // reporte += `<td>${en.TABLAS.TABLA_FI[i].VALUE}</td>`;
                            });
                            reporte += `</tr>`;
                        }
                    }
                    reporte += `
                    </tbody>
                </table>
            </div>
            <div class="costes-contenido__total">
                <div class="form-group_costes">
                        <div class="form-group-label_costes">
                            <label for="exampleFormControlInput1">TOTAL SIN IVA</label>
                        </div>
                        <div class="form-group-p_costes">
                            <p>${th.suma}</p> 
                        </div>
                    </div>
            </div>
        </div>
    </div>
    `;
                }
                if (seccion.GRUPO == "PAG 10") {
                    let titulo, leyenda, subtitulo, parrafo, imagen_1,imagen_2;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'LEYENDA') {
                            if (seccion.KEY == 'leyenda') {
                                leyenda = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'SUBTITULO') {
                            if (seccion.KEY == 'subtitulo') {
                                subtitulo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'texto') {
                                parrafo = seccion.VALUE;
                                parrafo = parrafo.replace(/\n/g, '<br>');
                                parrafo = parrafo.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                            if (seccion.KEY == 'imagen-1') {
                                imagen_1 = seccion.VALUE;
                            }
                            if (seccion.KEY == 'imagen-2') {
                                imagen_2 = seccion.VALUE;
                            }
                        }
                    });
            reporte += `
    <!-- TÉRMINOS DE PAGO -->
    <div class="contenedor page">
        <div class="pago_contenedor">
            <div class="pago__comulna1">
                <img src="${GLOBAL_PUBLIC_REPO}/${imagen_1}" alt="">
            </div>
            <div class="pago__figura1">
                <h1>${titulo}</h1>
            </div>
            <div class="pago__figura2"></div>
            <div class="pago__comulna2">
                <div class="pago__contenido_columnas_1">
                    <p class="pago-columnas__parrafo">${leyenda}</p>
                    <img class="pago-columnas__img" src="${GLOBAL_PUBLIC_REPO}/${imagen_2}" alt="">
                </div>
                <div class="pago__contenido_columnas_2">
                    <h2 class="pago-contenido_title">${subtitulo}</h2>
                    <p class="pago-contenido__parrafo">${parrafo}</p>
                </div>
            </div>
        </div>
    </div>
    `;
                }
                if (seccion.GRUPO == "PAG 11") {
                    let titulo, conclusion, emisor, departamento, imagen;
                    emisor = this.proyecto.NOMBRE_REDACTOR;
                    departamento = this.proyecto.PUESTO_REDACTOR;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'texto') {
                                conclusion = seccion.VALUE;
                                conclusion = conclusion.replace(/\n/g, '<br>');
                                conclusion = conclusion.replace(/SALVACON/g, '<span class="salvacon">SALVACON</span>');
                            }
                            
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                                imagen = seccion.VALUE;
                        }
                    });
                        
                    reporte += `
    <!-- CONCLUSIÓN -->
    <div class="contenedor page">
        
            <div class="conclusion-columna-img">
                <div class="conclusion__comulna1">
                    <img src="${GLOBAL_PUBLIC_REPO}/${imagen}" alt="">
                </div>
            </div>
            <div class="conclusion__figura1">
                <h1>${titulo}</h1>
            </div>
            <div class="conclusion__figura2"></div>
            <div class="conclusion__figura3">
                <div class="conclusion-figura3__img">
                    <div class="conclusion-figura3_fondo">
                        <img class="conclusion-figura3__img_1" src="${logo}" alt="">
                    </div>
                </div>
            </div>
            <div class="conclusion__columna2">
                <p class="conclusion-columna2__parrafo">${conclusion}</p>
                <div class="conclusion-card__pie">
                    <p>Gracias por su interés <br> Atentamente, <br> ${emisor} <br><span>${departamento}</span></p>
                </div>
            </div>
    </div>
    `;	
                }
                if (seccion.GRUPO == "PAG 12") {
                    let titulo, nombre, correo, telefono_movil,telefono_fijo, imagen;
                    seccion.SECCIONES.forEach((seccion, index) => {
                        if (seccion.TIPO == 'TITULO') {
                            titulo = seccion.VALUE;
                        }
                        if (seccion.TIPO == 'TEXTO') {
                            if (seccion.KEY == 'nombre') {
                                nombre = seccion.VALUE;
                            }
                            if (seccion.KEY == 'correo') {
                                correo = seccion.VALUE;
                            }
                            if (seccion.KEY == 'telefono-movil') {
                                telefono_movil = seccion.VALUE;
                            }
                            if (seccion.KEY == 'telefono-oficina') {
                                telefono_fijo = seccion.VALUE;
                            }
                        }
                        if (seccion.TIPO == 'IMAGEN') {
                                imagen = seccion.VALUE;
                        }
                    });
                    reporte += `
    <!-- CONTÁCTANOS -->
    <div class="contenedor page">
        <div class="contac__comulna1">
            <img src="${GLOBAL_PUBLIC_REPO}/${imagen}" alt="">
        </div>
        <div class="contac__figura1">
            <h1>${titulo}</h1>
        </div>
        <div class="contac__figura2">
            <div class="contac__figura3">
            <div class="contac-figura3__img">
                <div class="contac-figura3_fondo">
                    <img class="conclusion-figura3__img_1" src="${logo}" alt="">
                </div>
            </div>
            </div>
        </div>
        <div class="contac-contenido__pie">
            <div class="contac-pie__columna">
                <div class="contac-group">
                    <div class="contac-group-label_1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                        </svg>
                    </div>
                    <div class="contac-group-p_1">
                        <p class="contac-group__title">Nombre</p>
                        <p class="contac-group__parrafo">${nombre}</p>
                    </div>
                </div>
                <div class="contac-group">
                    <div class="contac-group-label_1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-phone" viewBox="0 0 16 16">
                        <path d="M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h6zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H5z"/>
                        <path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
                        </svg>
                    </div>
                    <div class="contac-group-p_1">
                        <p class="contac-group__title">Teléfono</p>
                        <p class="contac-group__parrafo">${telefono_movil}</p>
                    </div>
                </div>
            </div>
            <div class="contac-pie__columna">
                <div class="contac-group_2">
                    <div class="contac-group-label_1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                        <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z"/>
                        </svg>
                    </div>
                    <div class="contac-group-p_1">
                        <p class="contac-group__title">Correo</p>
                        <p class="contac-group__parrafo">${correo}</p>
                    </div>
                </div>
                <div class="contac-group_2">
                    <div class="contac-group-label_1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                        </svg>
                    </div>
                    <div class="contac-group-p_1">
                        <p class="contac-group__title">Telefono de oficina</p>
                        <p class="contac-group__parrafo">${telefono_fijo}</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
                `;
                }
                });
                reporte +=`
            </div>
            `;
                
                
            // reporte +=`</div>
            // </div>
            // `;
        this.reporte = reporte;
        $('#modal-imprimir-cotizacion').modal('show');
        },
        print_comprobante: async function () {
            let enlace = GLOBAL_APISERVER;
            let nuevoEnlace = enlace.replace("/api", "");
            nuevoEnlace= nuevoEnlace + "/admin-v2/assets/css/vindgroup_cotizacion.css";
            console.log(nuevoEnlace);
            await $('#reporte').printThis({
            //    debug : true,
                importCSS: true,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: nuevoEnlace, 
                /*   base: true, */
                 printDelay: 1000, 
            });
        },
    }
});
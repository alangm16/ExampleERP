axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        vistaNuevoProyecto: true,
        validar_wgts: false,
        activo: true,
        id: null,
        nombre: "",
        codigo: "",
        clientes: [],
        op_cliente_selected: {selected: null},
        op_status_selected: {selected: null},
        op_etapa_selected: { selected: null },
        op_moneda_selected: { selected: null },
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
        jornadaPre: "semana",
        editor: "",
        editor2: "",
        editor3: "",
        textCotizacion: "",
        textIntroduccion: "",
        textAbout: "",
        status_email: '',
        nombreRedactor: "",
        puestoRedactor: "",
        id_encargado: "",
        empresas: [],
        op_empresa_selected: { selected: null },
        op_cliente_encargado_selected: { selected: null },
        nombreEncargado: "",
        puestoEncargado: "",
        telefonoEncargado: "",
        correoEncargado: "",
        SolicitantesExistentes: [],
        id_solicitante: "",
        op_cliente_soli_selected: { selected: null },
        nombreSoli: "",
        puestoSoli: "",
        telefonoSoli: "",
        correoSoli: "",
        apellidoSoli: "",
        op_wtgs_selected : {selected: null},
    },
    watch: {
        // op_cliente_selected :{
        //     handler(){

        //     }
        // }
    },
    mounted: async function() { // init
        let th = this;
        //console.log("mounted");

        await this.obtener_clientes();
        this.obtener_servicios();
        console.log("correoDelContacto",this.correoDelContacto);
        $("#costoHora" ).change(function(){
        console.log("Este es mi input: ");
        });
        this.getUsuario();
        if(id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
           await this.obtener_proyecto();
            await this.getInfromacionCotiacion();
            this.obtener_costos();
            console.log("id: " + id);
         /*    this.obtener_aerogeneradores(); */
            //await this.obtener_logo_empresa();
        }  
        if (this.op_cliente_selected.selected != null) {
            await this.obtener_parques();
            await this.getEncargadosProyectos();
            await this.getSolicitanteProyectos();
        }
        this.obtener_costosExtra();
        this.obtener_empresas();
        
        
        /* evento al cambiar de cliente */
        $('#select_cliente').on("change", function (e) {
            //th.op_cliente_selected.selected = $(this).val();
            this.id_solicitante = null;
            th.op_parque_selected.selected = "";
            document.getElementById('select_parque').disabled = false;
            th.obtener_parques();
            th.getEncargadosProyectos();
            th.getSolicitanteProyectos();
        });
        //this.drawTextEditor();        
        
    },
    updated: function(){
    },
    methods: {
        abrirModalEncargado: function () {
            this.op_cliente_encargado_selected.selected = this.op_cliente_selected.selected;
            $('#modalEncargado').modal('show');
        },
        agregarEncargado: async function(){
            let th = this;
            let data = {
                nombre: this.nombreEncargado,
                puesto: this.puestoEncargado,
                telefono: this.telefonoEncargado,
                correo: this.correoEncargado,
                id_cliente: this.op_cliente_encargado_selected.selected,
            };
            console.log(data);
           await axios.put(GLOBAL_APISERVER + '/private/vindgroup/encargados_insert/', data)
                .then(function (response) {
                    if (response.data.response == 'success') {
                        toastr.success(response.data.message);
                        th.getEncargadosProyectos();
                        th.nombreEncargado = "";
                        th.puestoEncargado = "";
                        th.telefonoEncargado = "";
                        th.correoEncargado = "";
                        console.log(response.data.id);
                        console.log(response);
                        //Cerrar modal
                        $('#modalEncargado').modal('hide');
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.log(error);
                }
            );
            
                
        },
        obtener_costos: async function() {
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
        crear_codigo(){     
             if(this.variasCotizaciones){//Si es más de un servicio le crea un código especial
                this.codigo = $("#select_parque").find('option').filter(':selected').attr("acrom") + '-'
                + String(new Date().getFullYear()).substr(2) + "-" + String(new Date().getMilliseconds()).substr(0);
             }else{
                this.codigo = $("#select_parque").find('option').filter(':selected').attr("acrom") + '-'
                //+ $("#select_serv").find('option').filter(':selected').attr("acrom") + "-" 
                + String(new Date().getFullYear()).substr(2); 
             }
        },
        /*obtener_aerogeneradores: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/wtgs_in_project/?proyecto=' + this.id
                )
            .then(response => {
                if (response.data.data) {
                    this.wtgs_iniciales = response.data.data.length;
                    this.wtg = this.wtgs_iniciales;
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },*/
        obtener_empresas: async function () {
           await axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/empresas/'
                )
            .then(response => {
                this.empresas = response.data.data;
                console.log(this.empresas);
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_proyecto: async function() {
            let th = this;
           await axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/proyecto-cotizador/?id='+this.id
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
                this.op_status_selected = {selected: status};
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
                this.op_empresa_selected.selected = proyecto.ID_EMPRESA;
                this.op_wtgs_selected.selected = proyecto.WTGS;
                // this.nombreDelContacto = proyecto.NOMBRE_DEL_CONTACTO;
                // this.numeroDelContacto = proyecto.NUMERO_DEL_CONTACTO;
                // this.correoDelContacto = proyecto.CORREO_DEL_CONTACTO;
                
                this.id_encargado = proyecto.ID_ENCARGADO;  
                this.status_email = proyecto.STATUS_EMAIL;
                this.op_moneda_selected.selected = proyecto.CURRENCY;
                this.id_solicitante = proyecto.ID_SOLICITANTE;
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_clientes: async function() {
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
        obtener_parques: async function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/parques/id_cliente/id_parque/?id='+th.op_cliente_selected.selected+'&id_parque='+th.op_parque_selected.selected
                )
            .then(response => {
                console.log(response);
                if(response.data.response == "error"){
                    th.op_cliente_selected.selected = "";
                    document.getElementById('select_parque').disabled = true;
                    this.parques = [];
                    this.codigo = "";
                    $("#mensaje-label").html("El cliente que fue seleccionado no tiene parques asignados.");
                } else{
                    this.parques = response.data.data;
                    $("#mensaje-label").html("");
                    console.log(this.parques);
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_servicios: async function() {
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
        guardar_proyecto: async function() { 
            let th = this;
            KTApp.blockPage({
                        overlayColor: '#000000',
                        state: 'primary',
                        message: 'Procesando...'
                    });
            let proyecto = {
                nombre: this.nombre,
                id_cliente: this.op_cliente_selected.selected,
                id_parque: this.op_parque_selected.selected,
                id_empresa: this.op_empresa_selected.selected,
                etapa: this.op_status_selected.selected,
                codigo: this.codigo,
                fecha_inicio: this.inicio,
                fecha_fin: this.fin,
                id_servicio: this.op_servicio_selected,
                id_encargado: this.id_encargado,
                nombre_solicitante: this.nombreDelContacto,
                telefono_solicitante: this.numeroDelContacto,
                correo_solicitante: this.correoDelContacto,
                nombre_redactor: this.nombreRedactor,
                puesto_redactor: this.puestoRedactor,
                moneda: this.op_moneda_selected.selected,
                id_solicitante: this.id_solicitante,
                wtg: this.op_wtgs_selected.selected,
            };
            console.log(proyecto);
            await axios.put(GLOBAL_APISERVER + '/private/vindgroup/nueva_cotizacion/', proyecto)
                .then(response => {
                    console.log(response);
                    if (response.data.response == 'success') {
                        KTApp.unblockPage();
                        Swal.fire({
                            title: '¡Éxito!',
                            text: 'Se ha guardado correctamente',
                            icon: 'success',
                            confirmButtonText: 'Aceptar',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "./?view=vindgroup-comercial-cotizacion&menu=vindgroup-comercial-cotizacion";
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
        /*validar_servicio: async function(op){
            let th = this;
            if(this.servicio != this.op_servicio_selected.selected){
                Swal.fire({
                title: '¿Estas seguro?',
                text: "Al cambiar el servicio del proyecto se eliminarán todas las evidencias (checklist y planning) para todos sus aerogeneradores. Esta acción será permanente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.editar_proyecto(op);
                }
              })
            } else {
                th.editar_proyecto(op);
            }
           
            
        },*/
        notif_envio_correo: async function () {
            let th = this;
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
                        axios.get(GLOBAL_APISERVER + "/private/vindgroup/enviar_correo/?id_cotizacion="+this.id)
                        .then((result) => {
                                location.reload();
                        });
/*                     .then(response => {
                        console.log(response);
                        console.log(response.data.Messages[0].Status);
                        if (response.data.Messages[0].Status == "success") {
                            th.status_email = 1;
                            swal.fire({
                                title: '¡Correcto!',
                                text: 'Se ha enviado el correo al Solicitante',
                                type: 'success',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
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
                    }); */
                    }
                })
            
         },
        editar_proyecto: async function(opcion){
            // Animacion de carga
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
               });
            let th = this;
            let put_data = {
                ID: this.id,
                nombre: this.nombre,
                id_cliente: this.op_cliente_selected.selected,
                id_parque: this.op_parque_selected.selected,
                id_empresa: this.op_empresa_selected.selected,
                etapa: this.op_status_selected.selected,
                codigo: this.codigo,
                fecha_inicio: this.inicio,
                fecha_fin: this.fin,
                id_servicio: this.op_servicio_selected,
                id_encargado: this.id_encargado,
                nombre_solicitante: this.nombreDelContacto,
                telefono_solicitante: this.numeroDelContacto,
                correo_solicitante: this.correoDelContacto,
                nombre_redactor: this.nombreRedactor,
                puesto_redactor: this.puestoRedactor,
                status_email: 0,
                moneda: this.op_moneda_selected.selected,
                id_solicitante: this.id_solicitante,
                wtg: this.op_wtgs_selected.selected, 
                /* status_email : 0 */
            }
            console.log(put_data);
            await axios.put(GLOBAL_APISERVER + '/private/vindgroup/proyecto-cotizador/', put_data
                ).then(function(response) {
                    console.log(response);
                    KTApp.unblockPage();
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Proyecto actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                                // if(th.op_status_selected.selected == "Aprobada"){
                                //     moment.locale("es-MX")
                                //     let fecha_inicio = moment(th.proyecto.FECHA_INICIO).format("DD-MMMM-YYYY");
                                //     axios.get(GLOBAL_APISERVER + "/public/usuarios/proyecto/aprobado/notificacion/vindgroup/?nombre="+th.proyecto.NOMBRE+"&fi="+fecha_inicio+"&template=4028426")
                                //     .then(response => {
                                //         if(response.data.response === 'success') {
                                //             swal.fire({
                                //                 title: '¡Correcto!',
                                //                 text: 'Se ha enviado el correo al planner',
                                //                 type: 'success',
                                //                 icon: 'success',
                                //                 confirmButtonText: 'Aceptar'
                                //             }).then((result) => {
                                //                 if(result.isConfirmed){
                                //                     th.opciones(opcion);
                                //                 }
                                //             });
                                //         } else {
                                //             swal.fire({
                                //                 title: '¡Error!',
                                //                 text: 'No se pudo enviar el correo',
                                //                 type: 'error',
                                //                 icon: 'warning',
                                //                 confirmButtonText: 'Aceptar'
                                //             });
                                //         }
                                //     }).catch(error => {
                                //         console.log(error);
                                //     });
                                // }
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
        validar_agregar_wgts: async function(){
            let th = this;
           
            Swal.fire({
                title: '¿Estas seguro?',
                text: "Se agregará un WTGS al proyecto",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Agregar',
                cancelButtonText: 'Cancelar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.agregar_wgts();
                }
            
              })

        },
        agregar_wgts: async function(){
            let th = this;
            let post_data = {
                ID_PROYECTO: this.id,
                WTGS: this.wtgs
            }
            await axios.post(GLOBAL_APISERVER + '/private/vindgroup/proyecto_wgts/', post_data).then(function(response) {
                console.log(response);
               if(response.data.response == "success"){
                Swal.fire({
                    title: "¡Excelente!",
                    text: "WTGS agregadp",
                    icon: "success",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    if (result.isConfirmed) {
                        th.opciones(1);
                    }
                })
                }
            })
        },
        onChangeWTG() {
            var myBox1 = document.getElementById('textWTG').value; 
            var myBox2 = document.getElementById('costoWTG').value;
            var result = document.getElementById('subtotalw'); 
            var myResult = myBox1 * myBox2;
            this.subtotalwtg = myResult;   
            let valor_con_margen = Number(this.subtotalwtg) * (1 + (Number(this.margen) / 100));
            this.total_margen = Number.parseFloat(valor_con_margen).toFixed(2); 
            if(this.tipo == "WTG"){
                let valor_cotizacion_inversa = Number(this.subtotalwtg) / Number(this.numtec);
                this.total_inverso = Number.parseFloat(valor_cotizacion_inversa).toFixed(2);
            }else if(this.tipo == "Horas"){
                let valor_cotizacion_inversa = Number(this.subtotalh) / Number(this.wtg);
                this.total_inverso = Number.parseFloat(valor_cotizacion_inversa).toFixed(2);
            }
        },   
        onChangeH() {
            var myBox1 = document.getElementById('numtec').value; 
            var myBox2 = document.getElementById('costoHora').value;
            var result = document.getElementById('subtotalh'); 
            var fecha1 = moment(this.inicio);
            var fecha2 = moment(this.fin).add(1, 'days');
            let dias = fecha2.diff(fecha1, 'days');
            let myResult = 0;
            //Si se modifica la jornada laboral
            if(this.modificarJornadaLab){
                //Convertir de hh:mm a decimal
                let arrTime = this.horasJornada.split(':');
                let decimalTime = parseInt((arrTime[1]/6)*10, 10);
                let timeNumber = parseFloat(parseInt(arrTime[0], 10) + '.' + (decimalTime<10 ? '0':'') + decimalTime);
                //Convertir arreglo de string a int array
                let arrDias = [];
                this.diasLaborales.forEach(dia => {
                    arrDias.push(Number(dia));
                })
                //Domingo 0, Lunes 1 ...
                dias = moment().weekdayCalc(this.inicio,this.fin,arrDias);
                myResult = (myBox1 * myBox2)*(dias*timeNumber);
                this.horasEfectivas = dias * timeNumber;
                this.jornadaDecimal = timeNumber;
            }else{
                myResult = (myBox1 * myBox2)*(dias*10);
                this.horasEfectivas = dias * 10;
            }
            this.subtotalh = myResult;  
            let valor_con_margen = Number(this.subtotalh) * (1 + (Number(this.margen) / 100));
            this.total_margen = Number.parseFloat(valor_con_margen).toFixed(2); 
            if(this.tipo == "WTG"){
                let valor_cotizacion_inversa = Number(this.subtotalwtg) / Number(this.numtec);
                this.total_inverso = Number.parseFloat(valor_cotizacion_inversa).toFixed(2);
            }else if(this.tipo == "Horas"){
                let valor_cotizacion_inversa = Number(this.subtotalh) / Number(this.wtg);
                this.total_inverso = Number.parseFloat(valor_cotizacion_inversa).toFixed(2);
            }
            if(!this.mobdemobCheck){
                valor_con_margen += Number(this.costoMobDemob);
                this.total_margen = Number.parseFloat(valor_con_margen).toFixed(2);
            }else{
                this.costoMobDemob = 0;
            }
        },  
        onChangeMargen() {
            var mar = document.getElementById('margen').value;
            if(this.tipo == "WTG"){
                let valor_con_margen = Number(this.subtotalwtg) * (1 + (Number(mar) / 100));
                this.total_margen = Number.parseFloat(valor_con_margen).toFixed(2);
            }else if(this.tipo == "Horas"){
                let valor_con_margen = Number(this.subtotalh) * (1 + (Number(mar) / 100));
                this.total_margen = Number.parseFloat(valor_con_margen).toFixed(2);
            }
        }, 
        onChangeParque() { 
            this.wtgs_numero_maximo = $("#select_parque").find('option').filter(':selected').attr("numwtgs"); 
            document.getElementsByName('textWTG')[0].placeholder='No. de aerogeneradores ' + this.wtgs_numero_maximo;
        },
        onChangeNumWTGS() {             
            var cantWTGS = document.getElementById('textWTG').value; 
            if(parseInt(cantWTGS)>parseInt(this.wtgs_numero_maximo)){toastr.error("El número de aerogeneradores disponible es " +this.wtgs_numero_maximo);this.wtg = 0;}else{
                this.onChangeWTG();
            }
        },
        opciones(opcion){
            //Actualizar y Seguir
            console.log(opcion);
            if(opcion === 1) { return location.href ="./?view=vindgroup-editar-proyecto-cotizacion&menu=vindgroup-editar-proyecto-cotizacion&id=" + this.id; }
            
            //Guardar/Actualizar
            if(opcion === 2) { return location.href ="./?view=vindgroup-editar-proyecto-cotizacion&menu=vindgroup-editar-proyecto-cotizacion"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=vindgroup-comercial-cotizacion&menu=vindgroup-comercial-cotizacion"; }

            // Agregar Nuevo
            if(opcion === 4) { return location.href ="./?view=vindgroup-wizard&menu=vindgroup-wizard&id=" + this.id;}
            
        },        
        verificarCostosCompletos: function(){
            if(typeof(this.cotizaciones) == 'undefined'){
                this.mostrarDescargaCostos = true;
            }else{
                let suma = 0;
                let arrCotizaciones = [];
                this.cotizaciones.forEach((cotizacion) => {
                    suma += Number(cotizacion.COSTO);
                    if(cotizacion.COSTO != "0.00"){
                        arrCotizaciones.push(true);
                    }
                    this.suma_costos_extra = suma;
                });
                if(this.cotizaciones.length == arrCotizaciones.length){
                    this.mostrarDescargaCostos = true;
                }else{
                    this.mostrarDescargaCostos = false;
                }
            }
        },
        obtener_costosExtra: function(){
            axios.get(GLOBAL_APISERVER + '/private/vindgroup/obtener_cotizaciones/?id='+this.id)
            .then(response => { 
                //console.log(response);
                this.cotizaciones = response.data.data;
                if(typeof(this.cotizaciones) == 'undefined'){}else{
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
        getEncargadosProyectos: async function(){
            let th = this;
            // borrar los encargados del select 2
            $('#selectEncargado').empty();

          await  axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_encargado_by_cliente/?id="+th.op_cliente_selected.selected)
            .then(response => {
                this.encargadosExistentes = response.data.data;
                console.log(this.encargadosExistentes);
                this.$nextTick(() => {
                    // $('#selectEncargado').select2({
                    //     placeholder: "Elige un encargado"
                    // });
                    // agregar los encargados existentes al select2
                    let encargado=[];
                    for (let i = 0; i < this.encargadosExistentes.length; i++) {
                        const element = this.encargadosExistentes[i];
                        encargado.push({ id: element.ID, text: element.ID+" - "+element.NOMBRE });
                    }
                    $('#selectEncargado').select2({
                    data: encargado,
                    placeholder: "Selecciona una opción",
                    allowClear: true,
                    language: {
                     "noResults": function(){
                         return "Sin resultados";
                     }
                    }
                    });
                    // Eliminar el posicionamiento del select2
                    if (this.vistaNuevoProyecto == true) {
                        $('#selectEncargado').val(null).trigger('change');
                    } else {
                        $('#selectEncargado').val(this.id_encargado).trigger('change');
                        console.log(this.id_encargado);
                    }

                    
                    $('#selectEncargado').on("change", function (e) { 
                        th.id_encargado = $(this).val();
                    });
                });
            }).catch(error => {
                console.log(error);
            });
        },
        getSolicitanteProyectos: async function(){
            let th = this;
            // borrar los encargados del select 2
            $('#selectSolicitante').empty();
            th.nombreDelContacto = "";
            th.correoDelContacto = "";
            th.numeroDelContacto = "";

          await  axios.get(GLOBAL_APISERVER + "/private/vindgroup/usuarios/cliente/?cliente="+th.op_cliente_selected.selected)
            .then(response => {
                this.SolicitantesExistentes = response.data.data;
                
                this.$nextTick(() => {
                    
                    // $('#selectEncargado').select2({
                    //     placeholder: "Elige un encargado"
                    // });
                    // agregar los encargados existentes al select2
                    let encargado=[];
                    for (let i = 0; i < this.SolicitantesExistentes.length; i++) {
                        const element = this.SolicitantesExistentes[i];
                        encargado.push({ id: element.ID, text: element.ID+" - "+element.NOMBRE });
                    }
                    $('#selectSolicitante').select2({
                    data: encargado,
                    placeholder: "Selecciona una opción",
                    allowClear: true,
                    language: {
                     "noResults": function(){
                         return "Sin resultados";
                     }
                    }
                    });
                    // Eliminar el posicionamiento del select2
                    if (this.vistaNuevoProyecto == true) {
                        $('#selectSolicitante').val(null).trigger('change');
                        $('#selectSolicitante').on("change", function (e) {
                            th.id_solicitante = $(this).val();
                            console.log(th.id_solicitante);
                            // ver informacion del solicitante buscado por id mientras el id sea diferente de null
                            if (th.id_solicitante != null) {
                                let solicitante = th.SolicitantesExistentes.find(solicitante => solicitante.ID == th.id_solicitante);
                                th.nombreDelContacto = solicitante.NOMBRE + " " + solicitante.APELLIDOS;
                                th.correoDelContacto = solicitante.EMAIL;
                                th.numeroDelContacto = solicitante.TELEFONO;
                            } else {
                                th.nombreDelContacto = "";
                                th.correoDelContacto = "";
                                th.numeroDelContacto = "";
                            }
                            
                        });
                    } else {
                        $('#selectSolicitante').val(this.id_solicitante).trigger('change');
                        if (th.id_solicitante != null) {
                                let solicitante = th.SolicitantesExistentes.find(solicitante => solicitante.ID == th.id_solicitante);
                                th.nombreDelContacto = solicitante.NOMBRE + " " + solicitante.APELLIDOS;
                                th.correoDelContacto = solicitante.EMAIL;
                                th.numeroDelContacto = solicitante.TELEFONO;
                            } else {
                                th.nombreDelContacto = "";
                                th.correoDelContacto = "";
                                th.numeroDelContacto = "";
                            }
                        $('#selectSolicitante').on("change", function (e) {
                            th.id_solicitante = $(this).val();
                            console.log(th.id_solicitante);
                            // ver informacion del solicitante buscado por id mientras el id sea diferente de null
                            if (th.id_solicitante != null) {
                                let solicitante = th.SolicitantesExistentes.find(solicitante => solicitante.ID == th.id_solicitante);
                                th.nombreDelContacto = solicitante.NOMBRE + " " + solicitante.APELLIDOS;
                                th.correoDelContacto = solicitante.EMAIL;
                                th.numeroDelContacto = solicitante.TELEFONO;
                            } else {
                                th.nombreDelContacto = "";
                                th.correoDelContacto = "";
                                th.numeroDelContacto = "";
                            }
                            
                        });

                    }

                        
                });
            }).catch(error => {
                console.log(error);
            });
        },
        abrirModalSolictante: function () {
            this.op_cliente_soli_selected.selected = this.op_cliente_selected.selected;
            $("#ModalSolicitante").modal("show");
        },
        agregarSolictante: async function () {
            let post_data = {
                ID_CLIENTE: this.op_cliente_soli_selected.selected,
                NOMBRE: this.nombreSoli,
                APELLIDOS: this.apellidoSoli,
                EMAIL: this.correoSoli,
                TELEFONO: this.telefonoSoli,
                PUESTO: this.puestoSoli,
                CHECK: false
                }
                console.log(post_data);
               await axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/insert/usuario/cliente/", post_data)
                    .then(response => {
                        console.log(response);
                        if (response.data.response === "error") {
                            return toastr.error(response.data.message);
                            console.log(response);
                        } else if (response.data.response === "warning") {
                            Swal.fire({
                                title: response.data.message,
                                showDenyButton: true,
                                showCancelButton: true,
                                confirmButtonText: `Si`,
                                cancelButtonText: `No, regresar`,
                                icon: 'warning',
                            }).then((result) => {
                                /* Read more about isConfirmed, isDenied below */
                                if (result.isConfirmed) {
                                    post_data.CHECK = true;
                                    axios
                                        .post(GLOBAL_APISERVER + "/private/vindgroup/insert/usuario/cliente/", post_data)
                                        .then(response => {
                                            console.log(response);
                                            if (response.data.response === "error") {
                                                return toastr.error(response.data.message);
                                                console.log(response);
                                            } else if (response.data.response === "warning") {
                                                return toastr.warning(response.data.message);
                                            } else {
                                                Swal.fire("Excelente!", "Usuario agregado", "success");
                                                this.getSolicitanteProyectos();
                                                this.nombreSoli = "";
                                                this.apellidoSoli = "";
                                                this.correoSoli = "";
                                                this.telefonoSoli = "";
                                                this.puestoSoli = "";
                                                $("#ModalSolicitante").modal("hide");
                                            }
                                        })
                                        .catch(error => {
                                            console.log(error);
                                        });
                                } else if (result.isDenied) {
                                    Swal.fire("Cambios no guardados", "", "info");
                                }
                            }
                            )
                        } else {

                            Swal.fire("Excelente!", "Usuario agregado", "success");
                            this.getSolicitanteProyectos();
                            this.nombreSoli = "";
                            this.apellidoSoli = "";
                            this.correoSoli = "";
                            this.telefonoSoli = "";
                            this.puestoSoli = "";
                            $("#ModalSolicitante").modal("hide");
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
        },
        getUsuario: async function () {
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/get/usuario/")
                .then(response => {
                let usuarios = response.data.data;
                    this.nombreRedactor = usuarios.NOMBRE + " " + usuarios.APELLIDO_PATERNO + " " + usuarios.APELLIDO_MATERNO;
                    this.puestoRedactor = usuarios.PUESTO;
            }).catch(error => {
                console.log(error);
            });
        },
        getInfromacionCotiacion: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/get/informacion/proyecto_cotizacion/?id="+this.id)
            .then(response => {
                this.infoCotizacionProyecto = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
        },
        getEncargadoEspecifico: function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
               });
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener/encargado_info/espec/?id="+this.op_encargado.selected)
            .then(response => {
                this.encargadoSeleccionado = response.data.data[0];
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        nuevoEncargado: function(){
            this.showEncargadoNuevo = true;
            this.showListaEncargados = false;
        },
        agregarServicio: function(){
            this.numCotizaciones += 1;
        },
        capturarServicioSome: function(){
            this.variasCotizaciones = true;
            let servicios = [];
            servicios.push(this.op_servicio_selected);
            for(let i = 0; i < this.numCotizaciones; i++){
                let id = document.getElementById("serviceExtra"+i).value;
                if(id == "null"){this.errorSelect = true; return toastr.error("Servicio inválido, selecciona correctamente");}else{this.errorSelect = false;}
                servicios.push(id);
            }
            this.idVariasCotizaciones = servicios;
            this.crear_codigo();
        },
        eliminarServicioSome: function(id){
            let indice = Number(id) + 1;
            let elementoHide = document.querySelector("#formService"+id);
            elementoHide.style.display = "none";
            document.getElementById("serviceExtra"+id).value = "";
            this.idVariasCotizaciones.splice(indice,1,"");
        },
        modificar_jornada: function(){
            this.modificarJornadaLab = true;
        },
        ver_cotizacion: async function(){
            axios.put(GLOBAL_APISERVER + "/private/vindgroup/cotizacion/ver/?id="+id)
            .then(function(response) {
                
                Swal.fire({
                title: "Enviado",
                comfirmButtonText: "Ok"
                })
            })    
        },        
        jornadaPreChange: function(){
            if(this.jornadaPre == "semana"){
                this.diasLaborales = [ "1", "2", "3", "4", "5"];
                this.horasJornada = "09:30";
                this.jornadaDecimal = 9.5;
            }else{
                this.diasLaborales = [ "6", "0"];
                this.horasJornada = "10:00";
                this.jornadaDecimal = 10.0;
            }
        },        
        //Formato almacenado para Requisiciones del departamento de Compras
        // modal_cotizacion_reporte: function(){
        //     let th = this;
        //     this.reporte = "";
        //     moment.locale("es-MX")
        //     this.fecha = moment().format("DD-MMMM-YYYY");
        //     let reporte = `
        //     <div class="reporte">
        //         <table>
        //             <tr>
        //                 <th  rowspan="4"> <img src="./assets/images/logo.png" alt=""></th>
        //                 <th rowspan="2" colspan="2" class="title">REPORTE DE COTIZACIÓN</th>
        //                 <td class="restrictions">Código: F7-P-25-VND</td>
                    
        //             </tr>
        //             <tr>
        //                 <td class="restrictions">Versión: 00</td>
                    
        //             </tr>
        //             <tr>
        //                 <td rowspan="2" colspan="2" class="title">${th.nombre}</td>
        //                 <td class="restrictions">Actualización: 09-12-2021</td>  
        //             </tr>
        //             <tr>
        //                 <td class="restrictions">Página 1 de 1</td>
        //             </tr>  
        //         </table>
        //         <br>
        //         <br>
        //         <table>
        //             <tr> 
        //                 <th colspan="2" class="left">Fecha de cotización:</th>
        //                 <td colspan="2" class="campo">${th.fecha}</td>
        //             </tr>
        //             <tr> 
        //                 <th class="left">Nombre del parque:</th>
        //                 <td class="campo">${th.proyecto.PARQUE}</td>
        //                 <th class="left" >Tipo de servicio:</th>
        //                 <td class="campo">${th.proyecto.SERVICIO}</td>
        //             </tr>
        //             <tr> 
        //                 <th class="left">Categoria:</th>
        //                 <td class="campo">${th.proyecto.CATEGORIA}</td>
        //                 <th class="left">Cliente:</th>
        //                 <td class="campo">${th.proyecto.CLIENTE}</td>
        //             </tr>
        //             <tr> 
        //                 <th class="left" >Nombre de encargado:</th>
        //                 <td class="campo">${th.proyecto.ENCARGADO_NOMBRE}</td>
        //                 <th class="left">Puesto de encargado:</th>
        //                 <td class="campo">${th.proyecto.ENCARGADO_PUESTO}</td>
        //             </tr>
        //             <tr> 
        //                 <th class="left">Código:</th>
        //                 <td class="campo">${th.proyecto.CODIGO}</td>
        //                 <th class="left" >WTGS:</th>
        //                 <td class="campo">${th.proyecto.WTGS}</td>
        //             </tr>
        //         </table>
        //         <table>
        //             <tr>
        //                 <th class="background actividadesm">CONCEPTO</th>
        //                 <th class="background actividadesM">DESCRIPCION</th>
        //                 <th class="background actividadesm">COSTO</th>
        //             </tr>
        //             `;
        //             th.cotizaciones.forEach((cotiz) => {
        //                 reporte += `
        //                     <tr>
        //                         <td class="espacio">${cotiz.CONCEPTO}</td>
        //                         <td class="espacio">${cotiz.DESCRIPCION}</td>
        //                         <td class="espacio">$ ${cotiz.COSTO}</td>
        //                     </tr>
        //                 `;
        //             });
        //             reporte += `
        //             <tr>
        //                 <td class="espacio"></td>
        //                 <td class="espacio total">Total</td>
        //                 <td class="espacio total">$ ${th.total}</td>
        //             </tr>
        //         </table>
        //     </div>
        //     `;
        // this.reporte = reporte;
        // $('#modal-imprimir-cotizacion').modal('show');
        // },
    }
});
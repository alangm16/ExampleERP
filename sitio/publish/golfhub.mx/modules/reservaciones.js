axios.defaults.headers.common['token'] = global_token;

toastr.options = {
    "closeButton": true,          // Mostrar botón de cerrar
    "debug": false,               // Desactivar modo debug
    "progressBar": true,          // Mostrar barra de progreso
    "positionClass": "toast-bottom-center", // Posición de la notificación
    "showDuration": "300",        // Duración de la animación de mostrar (milisegundos)
    "hideDuration": "1000",       // Duración de la animación de ocultar (milisegundos)
    "timeOut": "4000",            // Duración antes de ocultarse (milisegundos)
    "extendedTimeOut": "1000",    // Tiempo adicional al interactuar
    "showEasing": "swing",        // Efecto de easing para mostrar
    "hideEasing": "linear",       // Efecto de easing para ocultar
    "showMethod": "fadeIn",       // Método para mostrar (fadeIn)
    "hideMethod": "fadeOut",       // Método para ocultar (fadeOut)
};

// Bloqueo de bahías específicas en fecha específica (todo el dia)
const BLOQUEOS = [
  {                     // VIE 30-may-2025
    fecha : '2025-05-30',
    ids   : [
      /* P1 */ 7, 8,                     // bahías 3-4
      /* P2 */ 3, 6, 25, 26,             // bahías 13-14-23-24
      /* P3 */ 4, 5, 35, 36              // bahías 25-26-35-36
    ]
  },
  {                     // SAB 31-may-2025
    fecha : '2025-05-31',
    ids   : [
      /* P1 */ 7, 8, 9, 10,              // bahías 3-4-5-6
      /* P2 */ 3, 6, 25, 26,             // bahías 13-14-23-24
      /* P3 */ 4, 5, 35, 36              // bahías 25-26-35-36
    ]
  },
  {                     // DOM 01-may-2025
    fecha : '2025-06-01',
    ids   : [
      /* P1 */ 11, 12, 13, 14,           // bahías 7-8-9-10
      /* P2 */ 3, 6, 25, 26,             // bahías 13-14-23-24
      /* P3 */ 4, 5, 35, 36              // bahías 25-26-35-36
    ]
  }
];

//  Bloqueo de piso completo en hora específica
const BLOQUEO_PISO1 = {
  fecha      : '2025-06-12',
  pisoNombre : 'Piso 1',   
  hIni       : 10,         // 10:00
  hFin       : 12          // 12:00 
};

// Bloqueo de bahías específicas en horas específicas
const BLOQ_P1_NOCHE = {
  fecha : '2025-06-05',
  ids   : [1,2,7,8,9,10,11,12,13,14],   // IDs reales de las bahías 1-10
  hIni  : 19,   // 19:00
  hFin  : 22    // 22:00 
};

/* JUE 29-may-2025 · 07-17 h · bahia 3-4-5  */
const BLOQ_MAY29_AM = {
    fecha : '2025-05-29',
    ids   : [7,8,9],    // IDs 3-4-5
    hIni  : 7,          // 07:00
    hFin  : 17          // 17:00
};

/* VIE 30-may-2025 · 13-17 h · bahia 5-6-7-8 */
const BLOQ_MAY30_PM = {
  fecha : '2025-05-30',
  ids   : [9,10,11,12],  // IDs 5-6-7-8
  hIni  : 13,            // 13:00
  hFin  : 17             // 17:00
};


var app = new Vue({
    el: '#vue-content',
    data: {
        TOPTRACER: Object.freeze({
        ID: 61,
        NOMBRE: 'Toptracer',
        PRECIO: 30
        }),
        reservacion: {
            ZONA: 'driving zone',
            FECHA: '',
            HORA_ENTRADA: '',
            HORA_SALIDA: '',
            BAHIAS: [],
            TOTAL: 0,
            HOYOS: '',
            PAQUETE:'',
        },
        // cliente: {
        //     ID: '',
        //     EMAIL: '',
        //     NOMBRE: '',
        //     WHATSAPP: '',
        //     FECHA_NACIMIENTO:'',
        //     GENERO:''
        // },
        // cliente_message: '',
        validacion_correo:'',
        horas_entrada: [],
        horas_salida: [],
        pisos: [],
        bahias: [],
        validation_tabs: ['', 'none', 'none', 'none'],
        tabIndex: 0,
        img_simulador: "assets/images/simulador v3.png",
        img_piso: "assets/images/driving zone v3.png",
        bahias_reservadas: [],
        // flag_maximo_reservaciones: false,
        configuraciones: [],
        // Mini Golf
        HOYOS: '',
        PAQUETE:'',
        Hoyos: [
            {text: '9 hoyos', value: '9'},
            {text: '18 hoyos', value: '18'},
        ],
        switch_view_pack: '',
        banderaPrepago: false,
        usuarioPrepago: '',
        // Nuevo
        fechas_DB: [],
        fechasNoLabHrsEsp: [],
        fechasHabHrsEsp: [],
        diasNoLaborales: [],
        fechasYhorasHrsEsp: [],
        horariosEsp_DB: [],
        horariosGen_DB: [],
        horas_ocupada : [],
        horEsp: [],
        horGen: [],
        //nuevo
        servEspeciales: [],
        infoServicio: [],
        numeroDeBahia: '',
        servicioAdicional:'',
        precioServicio: 0,
        servicioSeleccionado: null, // Guardará un solo objeto con el nombre y precio del servicio
        bahiaReservacion: {
            NUEVO_CAMPO: '' // Se inicializa correctamente
        },
        bahiasSVG: {
            0: [],
            1: [],
            2: [],
            3: []
        },
        bahiasDisp: [],
        // bahiaSelected: null,
        // bahiasSeleccionadas: [],
        // indexID: -1,
        bahiasOcpTemp: [],
        bahiasReg: [],
        bahiasOcpEst: [],
        bahiasTEST: [],
        indexPiso: null,
    },
    computed: {
        formatear_fecha() {
            const fecha = new Date(this.reservacion.FECHA.replaceAll("-", "/"));
            const dia = String(fecha.getDate()).padStart(2, '0'); 
            const mes = String(fecha.getMonth() + 1).padStart(2, '0'); // El mes es 0-indexado, por eso se le suma 1
            const año = fecha.getFullYear();
            return `${dia}/${mes}/${año}`;
        },
        fechaConNombreDia() {
            const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio',
                        'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

            const fecha = new Date(this.reservacion.FECHA.replaceAll("-", "/"));
            const dia = String(fecha.getDate()).padStart(2, '0'); 
            const nombreMes = meses[fecha.getMonth()];
            const año = fecha.getFullYear();
            const nombreDia = dias[fecha.getDay()];

            return `${nombreDia} ${dia} de ${nombreMes}, ${año}`;
        },
        formatear_hora() {
            const hourEntrada = moment(new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"))).format('HH:mm a')
            const hourSalida = moment(new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`.replace(/-/g, "/"))).format('HH:mm a')
            // Lo siquiente es  para que en caso de cambiar de zona de resercacion hoyos y paquetes no causen errores
            this.reservacion.HOYOS = '';
            this.reservacion.PAQUETE = '';
            return `De ${hourEntrada} a ${hourSalida}`;
        },
        paquete_selected(){
            // const now = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"));
            // let hora_salida_5 = moment(now).add(60, 'minutes').format('HH:00:00');
            this.reservacion.HOYOS = '';
            this.obtenerHorasSalida();
            // this.reservacion.HORA_SALIDA = hora_salida_5;
            return `Paquete ${this.reservacion.PAQUETE}`;
        },
        duracion_paquete(){
            const hourEntrada = moment(new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"))).format('HH:mm a')
            const hourSalida = moment(new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"))).add(60, 'minutes').format('HH:mm a')
            this.reservacion.HOYOS = '';
            return `De ${hourEntrada} a ${hourSalida}`;
        },
        cantidad_hoyos(){
            this.obtenerHorasSalida();
            if(this.reservacion.HOYOS || this.reservacion.HOYOS != ''){
                if(this.reservacion.HOYOS == 1){
                    return `${this.reservacion.HOYOS} hoyo seleccionado`;
                }else{
                return `${this.reservacion.HOYOS} hoyos seleccionados`;
                }
            }else{
                return `Ninguno`
            }
        },
        paquetes_watch(){
            this.obtenerHorasSalida();
            if(this.switch_view_pack){
                return "Ocultar paquetes";
            }else{
                return "Mostrar paquetes";
            }
        },
        formatear_tiempo() {
            return moment(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`).format('HH:mm a');
        },
        precioTotal() {
            let total = 0;
            this.reservacion.BAHIAS.forEach(bahia_reservada => {
                console.log("Datos de bahia reservada en precioTotal()" + bahia_reservada); // datos de bahia reservada
                const config = this.asignarConfiguracion(bahia_reservada);
                console.log(config)
                if (!bahia_reservada.ID || !config.configuracion) {
                    console.log("Cayo primer if");
                    total += 0;
                } else {
                    if(this.banderaPrepago != false){
                        console.log("Cayo segundo if");
                        total = 0
                    } else {
                        console.log("Cayo tercer if");
                        const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);
                        // const bahiaAux = this.bahias.find(bahia => bahia.ID === bahia_reservada.ID);
                        const totalConfig = config.configuracion.PRECIO + config.tiempo.tiempoExtra * config.configuracion.EXTRA;
                        const totalPiso = parseFloat(pisoAux.COSTO_EXTRA);
                        // Sumar el precio del servicio adicional si existe
                        const horas = config.tiempo.horas || 0;
                        let precioServicio = 0;
                        if (bahia_reservada.SERVICIOS && bahia_reservada.SERVICIOS.length) {
                            precioServicio = bahia_reservada.SERVICIOS.reduce((ac, s) => ac + (Number(s.PRECIO) * horas), 0);
                        }
                        console.log("totalConfig" + totalConfig);
                        console.log("precioServicio" + precioServicio);
                        console.log("totalPiso" + totalPiso);
                        bahia_reservada.PRECIO = totalConfig + precioServicio;
                        total += parseFloat(totalConfig) + parseFloat(totalPiso) + precioServicio;
                    }
                }
                //CODIGO PARA TOAST
                if (bahia_reservada.TIPO==="Senior" || bahia_reservada.TIPO==="Infantil" || bahia_reservada.TIPO==="General"|| bahia_reservada.TIPO==="Mujer") {
                    const toast=document.getElementById('Toast');
                   // console.log(toast.classList);
                    if(toast.classList.contains('hide')){
                        toast.classList.remove('hide');
                        toast.classList.add('show');

                        setTimeout(()=>{
                            toast.classList.add('hide');
                            toast.classList.remove('show'); 
                        },4000);

                    }
                }
            });
            console.log(total)
            this.reservacion.TOTAL = total;
            return total.toFixed(2);
        },
        dataBahias() {
            const horas = this.validarTiempo().horas || 0;
            return this.reservacion.BAHIAS.map(bahia_reservada => {
                if (!bahia_reservada.ID) {
                    return {
                        NOMBRE: '',
                        PISO: '',
                        JUGADORES: bahia_reservada.JUGADORES,
                        PRECIO: '',
                        EXTRA: '',
                        SUBTOTAL: 0
                    };
                }
                // Verificar si hay configuración válida
                const config = this.asignarConfiguracion(bahia_reservada);
                const tieneConfiguracionValida = config.configuracion;
                
                const bahiaAux = this.bahias.find(bahia => bahia.ID === bahia_reservada.ID);
                const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);
                const obtenerNumero = (texto) => texto.replace(/\D/g, '');

                let servicioMostrado = null;
                if (bahia_reservada.SERVICIOS && bahia_reservada.SERVICIOS.length) {
                    const s = bahia_reservada.SERVICIOS[0];          // {ID, NOMBRE, PRECIO}
                    servicioMostrado = {
                    ...s,
                    PRECIO: s.PRECIO * horas                       //  precio por hora x horas
                    };
                }
                // Si no hay configuración válida, todos los valores deben ser 0
                if (!tieneConfiguracionValida) {
                    return {
                        NOMBRE: obtenerNumero(bahiaAux.NOMBRE),
                        PISO: obtenerNumero(pisoAux.NOMBRE),
                        JUGADORES: bahia_reservada.JUGADORES,
                        PRECIO: 0,
                        EXTRA: 0,
                        SUBTOTAL: 0,
                        SERVICIO: null
                    };
                }
                return {
                    NOMBRE: obtenerNumero(bahiaAux.NOMBRE),
                    PISO: obtenerNumero(pisoAux.NOMBRE),
                    JUGADORES: bahia_reservada.JUGADORES,
                    PRECIO: bahia_reservada.PRECIO,
                    EXTRA: pisoAux.COSTO_EXTRA,
                    SUBTOTAL: parseFloat(bahia_reservada.PRECIO) + parseFloat(pisoAux.COSTO_EXTRA) + (servicioMostrado?.PRECIO || 0),
                    SERVICIO:  servicioMostrado
                };
            });
        },
        estaAgregada(bahiaId, idxBahiaAgregada) {
            const agregadaIdx = this.reservacion.BAHIAS.findIndex((bahiaAgregada, idx) => bahiaAgregada.ID === bahiaId && idx !== idxBahiaAgregada);
            return agregadaIdx >= 0;
        },
        zonaFormateada() {
            switch (this.reservacion.ZONA) {
              case 'driving zone':
                return 'Bahías';
              case 'simulador':
                return 'Simulador';
              case 'mini-golf':
                return 'Mini golf';
              default:
                return this.reservacion.ZONA;
            }
        },
        bahiaFormateada() {
            switch (this.reservacion.ZONA) {
              case 'driving zone':
                return 'Bahías';
              case 'simulador':
                return 'Simulador';
              case 'mini-golf':
                return 'Mini golf';
              default:
                return this.reservacion.ZONA;
            }
        },
    },
    watch: {
        'reservacion.FECHA': {
            async handler() {
                // Limpiar todos los datos de la reserva cuando cambie la fecha
                for (const reservacion of this.reservacion.BAHIAS) {
                    reservacion.PISO = '';
                    reservacion.ID = '';
                    reservacion.TIPO = '';
                    reservacion.PRECIO = '';
                    reservacion.SERVICIOS = [];
                    reservacion.SERVICIO_ADICIONAL = '';
                    reservacion.JUGADORES = 1; // Resetear a 1 jugador por defecto
                    
                    // Limpiar errores
                    if (reservacion.errors) {
                        reservacion.errors = { PISO: '', ID: '', TIPO: '', NUEVO_CAMPO: '' };
                    }
                }
                
                
                // Limpiar el total
                this.reservacion.TOTAL = 0;
                
                // Obtener nuevas horas de entrada y gestionar bahías para la nueva fecha
                await this.obtenerHorasEntrada();
                await this.obtenerHorasSalida();
                await this.gestionarBahias()

                this.$nextTick(() => {
                    this.$forceUpdate();
                });
            }
        },
        'reservacion.HORA_ENTRADA': {
            async handler() {
                this.obtenerHorasSalida();
                await this.gestionarBahias();
            }
        },
        'reservacion.HORA_SALIDA': {
            async handler() {
                await this.gestionarBahias();
            }
        },
        'reservacion.ZONA': {
            handler(value) {
                if(value === 'mini-golf'){
                    this.obtenerHorasEntrada()
                }else{
                    this.obtenerHorasEntrada()
                }
                this.obtenerHorasSalida();
                this.reservacion.BAHIAS.forEach(bahia => {
                    bahia.PISO = '';
                    bahia.ID = '';
                    if (value === 'simulador') {
                        bahia.TIPO = '';
                    }
                });
                if (value === 'mini-golf' || value === 'simulador') {
                    while (this.reservacion.BAHIAS.length > 1) {
                      this.eliminarBahia(this.reservacion.BAHIAS.length - 1); // Elimina la última bahía
                    }
                }
            }
        },
        // cliente: {
        //     handler() {
        //         if (this.cliente.NOMBRE !== '' && this.cliente.WHATSAPP !== ''
        //             && this.cliente.EMAIL && this.cliente_message !== 'error') {
        //             this.validation_tabs[3] = '';
        //         } else {
        //             this.validation_tabs[3] = 'none';
        //         }
        //     },
        //     deep: true,
        // },
        // 'cliente.EMAIL': {
        //     async handler(val) {
        //         this.cliente_message = '';
        //         var re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        //         const validateEmail = re.test(val);
        //         if (validateEmail) {
        //             await this.obtenerUsuarioByEmail();
        //             await this.obtenerUsuarioByEmailPrepago();
        //         }
        //     }
        // },
        'reservacion.BAHIAS': {
            deep: true,
            handler() {
                this.reservacion.BAHIAS.forEach(bahia => {
                    // Si cambia el número de jugadores, limpia la categoría
                    if (bahia._lastJugadores !== undefined && bahia._lastJugadores !== bahia.JUGADORES) {
                        bahia.TIPO = '';
                        bahia.PRECIO = '';
                    }
                    // Si hay más de 1 jugador, asigna General automáticamente
                    if (bahia.JUGADORES > 1) {
                        bahia.TIPO = 'General';
                    }
                    // Guarda el valor actual para la próxima comparación
                    bahia._lastJugadores = bahia.JUGADORES;

                    // Toptracer solo si la bahía lo tiene en BD
                    const tieneTT  = bahia.ID && this.contieneServicioAdicional(bahia.ID);
                    const debeTT   = tieneTT;
                    const tieneArr = Array.isArray(bahia.SERVICIOS) && bahia.SERVICIOS.length;
                    const hayTT    = tieneArr && bahia.SERVICIOS[0].ID === this.TOPTRACER.ID;
                    if (debeTT && !hayTT) {
                        this.$set(bahia, 'SERVICIOS', [this.TOPTRACER]);
                    } else if (!debeTT && hayTT) {
                        this.$set(bahia, 'SERVICIOS', []);
                    }

                    // LIMPIAR ERRORES CUANDO SE SELECCIONA UN VALOR
                    // Limpiar error de PISO cuando se selecciona
                    if (bahia.PISO && bahia.errors && bahia.errors.PISO) {
                        bahia.errors.PISO = '';
                    }
                    
                    // Limpiar error de ID cuando se selecciona
                    if (bahia.ID && bahia.errors && bahia.errors.ID) {
                        bahia.errors.ID = '';
                    }
                    
                    // Limpiar error de TIPO cuando se selecciona
                    if (bahia.TIPO && bahia.errors && bahia.errors.TIPO) {
                        bahia.errors.TIPO = '';
                    }
                });
            }
        },
    },
    mounted: async function () {
        // TEST
        await this.obtenerHorariosEspeciales();
        await this.obtenerHorariosGenerales();
        await this.obtHorariosEspYGen()
        //Obtenemos un arreglo con todos los servicios especiales que se encuentran en todas las bahías
        await this.obtenerServiciosEspeciales();
        // console.log('Componente montado');
        this.mostrarFechaProxima();
        $("html").removeClass("scheme_dark");
        $("html").addClass("scheme_original");
        // admin Horas y fecha
        this.formatInputs();
        this.addEventsInputs();
        this.obtenerHorasEntrada();
        this.obtenerHorasSalida();
        //2. Pisos y Bahias
        await this.getConfiguraciones();
        await this.obtenerPisos();
        await this.obtenerBahias();
        // agregar bahia por default
        this.agregarBahia();
        // gestion de estados de bahias
        await this.gestionarBahias();
        let w = document.querySelector("#whatsapp");
        window.intlTelInput(w, {
            initialCountry: "auto",
            geoIpLookup: function (callback) {
                $.get('https://ipinfo.io', function () { }, "jsonp").always(function (resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "us";
                    callback(countryCode);
                });
            },
            separateDialCode: true
        });
        //this.cliente.WHATSAPP = intlTelInput(w);
        
        // Ocultar loading screen después de que todo se haya cargado
        setTimeout(() => {
            this.hideLoadingScreen();
        }, 100);
    },
    methods: {
        contieneServicioAdicional(bahiaId){
            return this.servEspeciales.some(servicio => 
                Number(servicio.ID_BAHIA) === Number(bahiaId)
            );
        },
        formatInputs() {
            const now = new Date();
            let nowEdit = new Date();
            this.reservacion.FECHA = moment(now).format('YYYY-MM-DD');
            let arrows = {
                leftArrow: '<i class="icon-left"></i>',
                rightArrow: '<i class="icon-right"></i>'
            }
            let fechasDeshabilitadas = this.fechasNoLabHrsEsp;
            let diasNoLaborales = this.diasNoLaborales;
            let fechasHabilitadas = this.fechasHabHrsEsp;
            for (const key in fechasDeshabilitadas) {
                // const fecha = new Date(fechasDeshabilitadas[key])
                // if (fecha > now && nowEdit < fecha) {
                //     nowEdit.setDate(nowEdit.getDate() + 1)
                const partes = fechasDeshabilitadas[key].split('-');
                const fecha = new Date(partes[0], partes[1] - 1, partes[2]);
                // Función para comparar solo año, mes y día
                const esMismaFecha = (d1, d2) => 
                    d1.getFullYear() === d2.getFullYear() &&
                    d1.getMonth() === d2.getMonth() &&
                    d1.getDate() === d2.getDate();    
                // Mientras `nowEdit` esté en `fechasDeshabilitadas`, avanza un día
                while (esMismaFecha(fecha, nowEdit)) {
                    nowEdit.setDate(nowEdit.getDate() + 1);
                 }
            }
            this.reservacion.FECHA = `${nowEdit.getFullYear()}-${String(nowEdit.getMonth() + 1).padStart(2, '0')}-${String(nowEdit.getDate()).padStart(2, '0')}`
            $('#fecha_reserva').datepicker({
                // todayHighlight: true, // test
                orientation: "bottom left",
                templates: arrows,
                format: 'dd/mm/yyyy',
                language: "es",
                startDate: nowEdit,
                endDate: new Date(now.setMonth(now.getMonth() + 3)),
                //daysOfWeekDisabled: this.diasNoLaborales, 
                beforeShowDay: function (date) {
                    //let formattedDate = moment(date).format('YYYY-MM-DD'); 
                    let formattedDate = date.toISOString().split('T')[0];
                    let dayOfWeek = date.getDay();
                    // Si la fecha está en la lista de habilitados mediante horarios especiales, la forzamos activa
                    if (fechasHabilitadas.includes(formattedDate)) {
                       return {
                        enabled: true, // Habilitar
                        classes: 'enabled-date',
                        };
                    }
                    // Si hay fechas en BD que queramos deshabilitar mediante horarios especiales las habilitamos 
                    if (fechasDeshabilitadas.includes(formattedDate)) {
                        return {
                            enabled: false,
                            classes: 'disabled-date',
                            tooltip: 'Fecha no disponible'
                        };
                    }
                    //Fechas no habiles de forma general
                    if (diasNoLaborales.includes(dayOfWeek)) {
                        return {
                            enabled: false,
                            classes: 'disabled-date',
                            tooltip: 'Día no laboral'
                        };
                    }
                    return {
                        enabled: true
                    };
                }
            }).datepicker('setDate', nowEdit);
        },
        async obtenerHorariosGenerales() {
            const respHorariosGen =  await  axios.get(global_apiserver + "/public/golfhub/horarios-generales/")
            let horarios_generales =  respHorariosGen.data.data
            this.horariosGen_DB = horarios_generales
            this.obtenerFechasHorGen()
        },
        async obtenerHorariosEspeciales(){
            const respHorariosEsp = await axios.get(global_apiserver + "/public/golfhub/horarios-especiales/");
            let horarios_especiales = respHorariosEsp.data.data;
            this.horariosEsp_DB = horarios_especiales
            let fechas = [];
            for (const i in horarios_especiales) {
                const diaLaboral = horarios_especiales[i].DIA_HABIL;
                const fechaApertura = moment(horarios_especiales[i].FECHA_INICIO).format('YYYY-MM-DD');
                const fechaCierre = moment(horarios_especiales[i].FECHA_FIN).format('YYYY-MM-DD');
                const horaApertura= horarios_especiales[i].HORA_INICIAL;
                const horaCierre= horarios_especiales[i].HORA_FINAL;
                const descripcion = horarios_especiales[i].DESCRIPCION
                fechas.push(
                    [diaLaboral, fechaApertura, fechaCierre,horaApertura, horaCierre,descripcion]
                )
            }
            // console.log(fechas);
            this.fechas_DB = fechas;
            this.obtenerFechasHorEsp();
        },
        obtenerFechasHorGen() {
            // const dias = {'lunes': 1, 'martes': 2, 'miércoles': 3, 'jueves': 4, 'viernes': 5, 'sábado': 6, 'domingo': 7}
            let horarios = []
            // let diasNoLaborales = []
            const horGen = this.horariosGen_DB
            for (const horGenKey in horGen) {
                horarios.push([
                    horGen[horGenKey].DIA_HABIL,
                    horGen[horGenKey].HORA_INICIAL,
                    horGen[horGenKey].HORA_FINAL,
                    horGen[horGenKey].ULTIMA_HORA,
                    horGen[horGenKey].DIA_SEMANA
                ])
            }
            return horarios
        },
        async mostrarFechaProxima() {
            try {
                if (this.horariosEsp_DB && this.horariosEsp_DB.length > 0) {
                    const hoy = moment();
                    const unaSemanaDespues = moment().add(7, 'days');
                    // Filtrar los horarios especiales en el rango de dos semanas
                    const horariosEnRango = this.horariosEsp_DB.filter(horario => {
                        const fechaInicio = moment(horario.FECHA_INICIO);
                        const fechaFin = moment(horario.FECHA_FIN);
                        return (fechaInicio.isSameOrAfter(hoy, 'day') && fechaInicio.isSameOrBefore(unaSemanaDespues, 'day')) ||
                       (fechaFin.isSameOrAfter(hoy, 'day') && fechaFin.isSameOrBefore(unaSemanaDespues, 'day')) ||
                       (fechaInicio.isSameOrBefore(hoy, 'day') && fechaFin.isSameOrAfter(hoy, 'day'));
                    });
                    if (horariosEnRango.length > 0) {
                        // Ordenar los horarios y seleccionar el más cercano
                        horariosEnRango.sort((a, b) => moment(a.FECHA_INICIO).diff(moment(b.FECHA_INICIO)));
                        const horarioProximo = horariosEnRango[0];
                        let mensajeHtml;
                        const fechaInicio = moment(horarioProximo.FECHA_INICIO);
                        const fechaFin = moment(horarioProximo.FECHA_FIN);
                        if (horarioProximo.DIA_HABIL === '0') {
                            // Rango de días no laborales
                            if(fechaInicio.format('DD/MM/YYYY') == fechaFin.format('DD/MM/YYYY')){
                                mensajeHtml = `
                                    <p>Fecha: ${fechaInicio.format('DD/MM/YYYY')}</p>
                                `;
                                console.log(horarioProximo.DESCRIPCION);
                                if(horarioProximo.DESCRIPCION){
                                    mensajeHtml += `<p>${horarioProximo.DESCRIPCION}</p>`;
                                }else{
                                    mensajeHtml += `
                                        <p>Día no laboral</p>
                                    `;
                                }
                            }else{
                                mensajeHtml = `
                                    <p>Periodo: ${fechaInicio.format('DD/MM/YYYY')} - ${fechaFin.format('DD/MM/YYYY')}</p>
                                `;
                                if(horarioProximo.DESCRIPCION){
                                    mensajeHtml += `<p>${horarioProximo.DESCRIPCION}</p>`;
                                }else{
                                    mensajeHtml += `
                                        <p>Periodo no laboral</p>
                                    `;
                                }
                            }
                        } else {
                            // Rango de días laborales especiales
                            if(fechaInicio.format('DD/MM/YYYY') == fechaFin.format('DD/MM/YYYY')){
                                mensajeHtml = `
                                    <p>Fecha: ${fechaInicio.format('DD/MM/YYYY')}</p>
                                    <p>Hora inicial: ${horarioProximo.HORA_INICIAL}</p>
                                    <p>Hora final: ${horarioProximo.HORA_FINAL}</p>
                                `;
                            }else{
                                mensajeHtml = `
                                    <p>Periodo: ${fechaInicio.format('DD/MM/YYYY')} - ${fechaFin.format('DD/MM/YYYY')}</p>
                                    <p>Hora inicial: ${horarioProximo.HORA_INICIAL}</p>
                                    <p>Hora final: ${horarioProximo.HORA_FINAL}</p>
                                `;
                            }
                            if (horarioProximo.DESCRIPCION) {
                                mensajeHtml += `<p>${horarioProximo.DESCRIPCION}</p>`;
                            }
                        }
                    }
                }
            } catch (error) {
                console.error('Error mostrando el horario especial próximo:', error);
                // await Swal.fire({
                //     title: 'Error',
                //     text: 'Hubo un problema al mostrar el horario especial.',
                //     icon: 'error',
                //     confirmButtonText: 'Aceptar'
                // });
            }
        },
        obtenerFechasHorEsp(){
            // let fechasNoLaborales = []
            const fechasNoLaborales = new Set()
            const fechasLaborales = new Set()
            let fechas_horarios = []
            const fechasDB = this.fechas_DB
            const horEspDB = this.horariosEsp_DB
            for (const horEspDBKey in horEspDB) {
                if (horEspDB[horEspDBKey].DIA_HABIL === '1') {
                    if (horEspDB[horEspDBKey].FECHA_INICIO !== horEspDB[horEspDBKey].FECHA_FIN) {
                        let minFecha = horEspDB[horEspDBKey].FECHA_INICIO.split('-')
                        let maxFecha = horEspDB[horEspDBKey].FECHA_FIN.split('-')
                        fechas_horarios.push([minFecha.join('-'), horEspDB[horEspDBKey].HORA_INICIAL, horEspDB[horEspDBKey].HORA_FINAL])
                        // if (minFecha[2] !== maxFecha[2]) {
                        //     minFecha[2] = (parseInt(minFecha[2]) + 1).toString()
                        while (minFecha[2] !== maxFecha[2]) {                      
                            minFecha[2] = (parseInt(minFecha[2]) + 1).toString().padStart(2, '0');
                            fechas_horarios.push([minFecha.join('-'), horEspDB[horEspDBKey].HORA_INICIAL, horEspDB[horEspDBKey].HORA_FINAL])
                        }
                    } else {
                        fechas_horarios.push([horEspDB[horEspDBKey].FECHA_INICIO, horEspDB[horEspDBKey].HORA_INICIAL, horEspDB[horEspDBKey].HORA_FINAL])
                    }
                }
            }
            for (const fechasDBKey in fechasDB) {
                if (fechasDB[fechasDBKey][0] === '0') {

                    let iniFecha = new Date(fechasDB[fechasDBKey][1])
                    const finFecha = new Date(fechasDB[fechasDBKey][2])

                    while (iniFecha <= finFecha) {
                        fechasNoLaborales.add(iniFecha.toISOString().split("T")[0])
                        iniFecha.setDate(iniFecha.getDate() + 1)
                    }
                }
                else{
                    let iniFecha = new Date(fechasDB[fechasDBKey][1])
                    const finFecha = new Date(fechasDB[fechasDBKey][2])
                    while (iniFecha <= finFecha) {
                        fechasLaborales.add(iniFecha.toISOString().split("T")[0])
                        iniFecha.setDate(iniFecha.getDate() + 1)
                    }
                }
            }
            this.fechasHabHrsEsp = Array.from(fechasLaborales)
            this.fechasNoLabHrsEsp = Array.from(fechasNoLaborales).sort()
            this.fechasYhorasHrsEsp = fechas_horarios
            // Nueva variable para visualizar los horarios especiales
            this.horariosEspecialesVisual = this.fechasYhorasHrsEsp.map(horario => {
                return `Fecha: ${horario[0]}, Hora Inicial: ${horario[1]}, Hora Final: ${horario[2]}`;
            });
            //console.log(this.horariosEspecialesVisual); // Aquí puedes visualizar los horarios formateados
        },
        addEventsInputs() {
            $('#fecha_reserva').change((e) => {
                this.reservacion.FECHA = e.target.value.split('/').reverse().join('-');
            });
        },
        async obtenerReservacionesPagadas(fecha, zona) {
            try {
                const response = await axios.get(global_apiserver + "/public/golfhub/reservacionesPagadas/", {
                    params: {
                        fecha: fecha,
                        zona: zona
                    }
                });
                return response.data.data;
            } catch (error) {
                console.error("Error obteniendo reservaciones pagadas:", error);
                return [];
            }
        },
        async obtenerReservacionesCreadas(fecha, zona) {
            const response = await axios.get(global_apiserver + `/public/golfhub/reservaciones_creadas/?fecha=${fecha}&zona=${zona}`)
            return (response.data.response === "success") ? response.data.data : [];
        },
        async obtenerHorasEntrada() {
            const dias = ['lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo']
            this.horas_entrada = [];
            //validacion de fechas
            const date = new Date()
            const fechaActual = [date.getFullYear(), String(date.getMonth() + 1).padStart(2, '0'), String(date.getDate()).padStart(2, '0')].join('-')
            let horaActual = date.getHours()
            // horaActual = 20
            let minutoActual = date.getMinutes()
            // minutoActual = 43
            const fechaSelected = this.reservacion.FECHA;//fecha seleccionada
            const horEsp = this.fechasYhorasHrsEsp
            const horGen = this.obtenerFechasHorGen()
            function genHoras(initHor, minHor, maxHor, zona) {
                // console.log(initHor, minHor, maxHor, zona)
                let horas = []
                let min = 0
                let max = parseInt(maxHor.split('-')[0])
                const horaMinima = parseInt(minHor.split('-')[0])
                if (fechaActual !== fechaSelected) {
                    min = parseInt(minHor.split('-')[0])
                } else if (fechaActual === fechaSelected && horaActual >= horaMinima) {
                    min = initHor + 1
                } else {
                    min = parseInt(minHor.split('-')[0])
                }
                if (fechaActual === fechaSelected && minutoActual >= 53) {
                    min += 1
                }
                for (let i = min; i < max + 1; i++) {
                    horas.push(`${i.toString().padStart(2, '0')}:00:00`)
                }
                return horas
            }
            // Obtenemos las reservaciones pagadas si la zona es 'simulador' o 'mini-golf'
            const fechaEncontrada = horEsp.find(fecha => fecha[0] === fechaSelected);
            if (fechaEncontrada) {
                // console.log("Horario especial");
                this.horas_entrada = genHoras(horaActual, fechaEncontrada[1], fechaEncontrada[2], this.reservacion.ZONA);
                const horMax = parseInt(fechaEncontrada[2].split(':')[0]);
                const faltanMenosDe7Min = (
                    fechaActual === this.reservacion.FECHA && (
                        horaActual > horMax ||
                        (horaActual === horMax - 1 && minutoActual >= 53)
                    )
                );
                if (faltanMenosDe7Min) {
                    // Asignar la fecha siguiente
                    let nowEdit = new Date();
                    nowEdit.setDate(nowEdit.getDate() + 1);
                    // Lista de fechas deshabilitadas (convertidas a Set para búsqueda rápida)
                    let fechasDeshabilitadas01 = new Set(this.fechasNoLabHrsEsp);
                     // Evitar fechas deshabilitadas
                    while (fechasDeshabilitadas01.has(nowEdit.toLocaleDateString('fr-CA'))) {
                        nowEdit.setDate(nowEdit.getDate() + 1);
                    }
                    // Formatear la fecha final
                    this.reservacion.FECHA = nowEdit.toISOString().split('T')[0]; // Guardar en formato "YYYY-MM-DD"
                    //const newStringDate = nowEdit.toLocaleDateString('fr-CA'); // Para el datepicker
                    const newStringDate = nowEdit.getDate().toString().padStart(2, '0') + "/" +
                                         (nowEdit.getMonth() + 1).toString().padStart(2, '0') + "/" +
                                          nowEdit.getFullYear();
                    // Actualizar el datepicker con la nueva fecha válida
                    $('#fecha_reserva').datepicker('setDate', newStringDate);
                }
            } else {
                // console.log("Horario general");
                let dia = new Date(fechaSelected);
                dia = dias[dia.getDay()];
                const fechaEncontrada = horGen.find(fecha => fecha[4] === dia);
                this.horas_entrada = genHoras(horaActual, fechaEncontrada[1], fechaEncontrada[2], this.reservacion.ZONA);
                const horMax = parseInt(fechaEncontrada[2].split(':')[0]);
                const faltanMenosDe7Min = (
                    fechaActual === this.reservacion.FECHA && (
                        horaActual > horMax ||
                        (horaActual === horMax - 1 && minutoActual >= 53)
                    )
                );
                if (faltanMenosDe7Min) {
                    let nowEdit = new Date();
                    nowEdit.setDate(nowEdit.getDate() + 1);
                    // Lista de fechas deshabilitadas (convertidas a Set para búsqueda rápida)
                    let fechasDeshabilitadas02 = new Set(this.fechasNoLabHrsEsp);
                    // Evitar fechas deshabilitadas
                    while (fechasDeshabilitadas02.has(nowEdit.toLocaleDateString('fr-CA'))) {
                        nowEdit.setDate(nowEdit.getDate() + 1);
                    }
                    // Formatear la fecha final
                    this.reservacion.FECHA = nowEdit.toISOString().split('T')[0]; // Guardar en formato "YYYY-MM-DD"
                    const newStringDate = nowEdit.getDate().toString().padStart(2, '0') + "/" +
                                         (nowEdit.getMonth() + 1).toString().padStart(2, '0') + "/" +
                                          nowEdit.getFullYear();
                    // Actualizar el datepicker con la nueva fecha válida
                    $('#fecha_reserva').datepicker('setDate', newStringDate);
                }
            }
            // Si la zona es 'simulador' o 'mini-golf', filtrar las horas ocupadas
            if (this.reservacion.ZONA === 'simulador' || this.reservacion.ZONA === 'mini-golf') {
                const reservacionesPagadas = await this.obtenerReservacionesPagadas(fechaSelected, this.reservacion.ZONA == 'simulador' ? this.reservacion.ZONA : 'mini-golf');
                const reservacionesCreadas = await this.obtenerReservacionesCreadas(fechaSelected, this.reservacion.ZONA == 'simulador' ? this.reservacion.ZONA : 'mini-golf');
                const checkins = await this.obtenerCheckIns(fechaSelected);
                const reservaciones = [...reservacionesPagadas, ...reservacionesCreadas];
                // Obtener las horas ocupadas por las reservaciones
                const horasOcupadas = reservaciones.flatMap(res => {
                    const horaEntrada = new Date(`1970-01-01T${res.HORA_ENTRADA}Z`);
                    const horaSalida = new Date(`1970-01-01T${res.HORA_SALIDA}Z`);
                    const horas = [];
                    // Llenar las horas ocupadas entre horaEntrada y horaSalida
                    let horaTemp = new Date(horaEntrada); // Usamos horaEntrada como base para las comparaciones
                    while (horaTemp < horaSalida) {
                        const horaFormateada = horaTemp.toISOString().split('T')[1].slice(0, 8); // "HH:MM:SS"
                        horas.push(horaFormateada);
                        horaTemp.setHours(horaTemp.getHours() + 1); // Avanzamos 1 hora
                    }
                    return horas;
                });
                this.horas_ocupada = horasOcupadas;
                const mapeoZonas = {
                    'Simuladores': 'simulador',
                    'Mini golf': 'mini-golf'
                };
                for(let i = 0; i < checkins.length; i++) {
                    const horaEntradaCheckin = moment(checkins[i].HORA_ENTRADA).format("HH:mm");
                    const horaSalidaCheckin = moment(checkins[i].HORA_SALIDA).format("HH:mm");
                    const [horaEntrada, minutosEntrada] = horaEntradaCheckin.split(":").map(Number);
                    const [horaSalida, minutosSalida] = horaSalidaCheckin.split(":").map(Number);
                    for (let j = horaEntrada; j <= horaSalida; j++) {
                        if(mapeoZonas[checkins[i].PISO] === this.reservacion.ZONA) {
                            horasOcupadas.push(`${j.toString().padStart(2, '0')}:00:00`); 
                        }
                    }
                }
                // Filtrar las horas disponibles excluyendo las horas ocupadas
                this.horas_entrada = this.horas_entrada.filter(hora => {
                    // Solo excluir las horas que estén en el rango de alguna reserva
                    return !horasOcupadas.includes(hora);
                });
            }
            if (this.horas_entrada.length === 0) {
                let siguiente = moment(this.reservacion.FECHA);
                let intentos = 0;
                const LIMITE = 14;                         // limite de intentos (2 semanas)
                while (
                    (this.diasNoLaborales.includes(siguiente.day()) ||
                        this.fechasNoLabHrsEsp.includes(siguiente.format('YYYY-MM-DD')))
                    && intentos < LIMITE
                ) {
                    siguiente.add(1, 'day');
                    intentos++;
                }
                if (intentos === LIMITE) {                    // 2 semanas sin dias hábiles
                    console.error('No se encontró un día hábil en los 60 días siguientes');
                    return;                                   // salir
                }
                this.reservacion.FECHA = siguiente.format('YYYY-MM-DD');
                $('#fecha_reserva').datepicker('setDate', siguiente.format('DD/MM/YYYY'));
                await this.obtenerHorasEntrada();             // recalcula y termina
                return;
            }
            // console.log("Horas disponibles:", this.horas_entrada);
            return this.reservacion.HORA_ENTRADA = this.horas_entrada[0];
        },
        async obtHorariosEspYGen () {
            const respHorariosEsp = await axios.get(`${global_apiserver}/public/golfhub/horarios-especiales/`);
            let horarios_especiales = respHorariosEsp.data.data;
            // Para los Horarios Especiales
            let fechasEsp = [];
            for (const i in horarios_especiales) {
                if (horarios_especiales[i].ARCHIVADO == '0') {
                    const diaLaboral = horarios_especiales[i].DIA_HABIL;
                    const fechaApertura = moment(horarios_especiales[i].FECHA_INICIO).format('YYYY-MM-DD');
                    const fechaCierre = moment(horarios_especiales[i].FECHA_FIN).format('YYYY-MM-DD');
                    const horaApertura = horarios_especiales[i].HORA_INICIAL;
                    const horaCierre = horarios_especiales[i].HORA_FINAL;
                    const ultimaHora = horarios_especiales[i].ULTIMA_HORA
                    const descripcion = horarios_especiales[i].DESCRIPCION
                    fechasEsp.push(
                        [diaLaboral, fechaApertura, fechaCierre, horaApertura, horaCierre, ultimaHora, descripcion]
                    )
                }
            }
            const respHorariosGen =  await axios.get(`${global_apiserver}/public/golfhub/horarios-generales/`)
            let horarios_generales =  respHorariosGen.data.data
            // Para los Horarios Generales
            let fechasGen = [];
            for (const i in horarios_generales) {
                const diaLaboral = horarios_generales[i].DIA_HABIL;
                const dia = horarios_generales[i].DIA_SEMANA
                const horaApertura = horarios_generales[i].HORA_INICIAL;
                const horaCierre = horarios_generales[i].HORA_FINAL;
                const ultimaHora = horarios_generales[i].ULTIMA_HORA
                fechasGen.push(
                    [diaLaboral, dia, horaApertura, horaCierre, ultimaHora]
                )
            }
            // Para los Dias no Laborales
            const dias = {'domingo': 0, 'lunes': 1, 'martes':2, 'miércoles': 3, 'jueves': 4, 'viernes': 5, 'sábado': 6}
            for (const key in horarios_generales) {
                if (horarios_generales[key].DIA_HABIL === '0') {
                    this.diasNoLaborales.push(dias[horarios_generales[key].DIA_SEMANA])               
                }
            }
            this.horEsp = fechasEsp
            this.horGen = fechasGen
            // return {horEsp: fechasEsp, horGen: fechasGen}
        },

        obtenerHorasSalida()  {
            const dias = ['lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo']
            this.horas_salida = []
            let horas = [];
            const fechaSelected = moment(this.reservacion.FECHA).format('YYYY-MM-DD')
            const diaSelected = new Date(fechaSelected).getDay()
            const horaSelected = this.reservacion.HORA_ENTRADA
            const { horariosEspeciales,horariosGenerales } = this.encontrarFechasYHorarios()
            const horEsp = horariosEspeciales
            const horGen = horariosGenerales
            if (this.reservacion.HORA_ENTRADA) {
                const fechaSelected = this.reservacion.FECHA
                const fechaEncontrada = horEsp.find(fecha => fecha[1] === fechaSelected)
                if (fechaEncontrada) {
                    // console.log('Fecha Esp', fechaEncontrada)
                    let horaIni = parseInt(this.reservacion.HORA_ENTRADA.split(':')[0])
                    let horaSalida = this.reservacion.HORA_ENTRADA.split(':')
                    for (let i = 0; i < (this.reservacion.ZONA == "simulador" ? 3 : 2); i++) {
                        horaSalida[0] = (horaIni += 1).toString().padStart(2, '0')
                        horas.push(horaSalida.join(':'))
                        if (horaSalida.join(':') == fechaEncontrada[4]) {
                            break
                        } else if (this.horas_ocupada.includes(horaSalida.join(':'))) {
                            break
                        }
                    }
                } else {
                    let dia = new Date(this.reservacion.FECHA)
                    dia = dias[dia.getDay()]
                    const fechaEncontrada = horGen.find(fecha => fecha[1] === dia)
                    // console.log('Fecha Gen', fechaEncontrada)
                    let horaIni = parseInt(this.reservacion.HORA_ENTRADA.split(':')[0])
                    let horaSalida = this.reservacion.HORA_ENTRADA.split(':')
                    for (let i = 0; i < (this.reservacion.ZONA == "simulador" ? 3 : 2); i++) {
                        horaSalida[0] = (horaIni += 1).toString().padStart(2, '0')
                        horas.push(horaSalida.join(':'))
                        if (horaSalida.join(':') == fechaEncontrada[4]) {
                            break
                        } else if (this.horas_ocupada.includes(horaSalida.join(':'))) {
                            break
                        }
                    }
                }
            }
            if (!this.reservacion.HORA_SALIDA || !horas.includes(this.reservacion.HORA_SALIDA)) {
                this.reservacion.HORA_SALIDA = horas[0] || '';  // Si el array está vacío, asigna una cadena vacía
            }
            return this.horas_salida = horas
        },
        encontrarFechasYHorarios() {
            const resHorEsp = this.horariosEsp_DB
            const resHorGen = this.horariosGen_DB
            let horEsp = []
            let horGen = []
            for (const i in resHorEsp) {
                if (resHorEsp[i].FECHA_INICIO !== resHorEsp[i].FECHA_FIN) {
                    let minFechaArr = resHorEsp[i].FECHA_INICIO.split('-')
                    let maxFechaArr = resHorEsp[i].FECHA_FIN.split('-')

                    // for (let j = parseInt(minFechaArr[2]); j < (parseInt(maxFechaArr[2]) + 1); j++) {
                    for (let j = parseInt(minFechaArr[2]); j < (parseInt(maxFechaArr[2])); j++) {
                        minFechaArr[2] = j.toString().padStart(2, '0')
                        horEsp.push([
                            resHorEsp[i].DIA_HABIL,
                            minFechaArr.join('-'),
                            resHorEsp[i].HORA_INICIAL,
                            resHorEsp[i].HORA_FINAL,
                            resHorEsp[i].ULTIMA_HORA
                        ])
                    }
                } else {
                    horEsp.push([
                        resHorEsp[i].DIA_HABIL,
                        resHorEsp[i].FECHA_INICIO,
                        resHorEsp[i].HORA_INICIAL,
                        resHorEsp[i].HORA_FINAL,
                        resHorEsp[i].ULTIMA_HORA
                    ])
                }
            }
            for (const i in resHorGen) {
                horGen.push([
                    resHorGen[i].DIA_HABIL,
                    resHorGen[i].DIA_SEMANA,
                    resHorGen[i].HORA_INICIAL,
                    resHorGen[i].HORA_FINAL,
                    resHorGen[i].ULTIMA_HORA,
                ])
            }
            return {horariosEspeciales: horEsp, horariosGenerales: horGen}
        },
        async obtenerUsuarioByEmail() {
            const respUsuario = await axios.get(`${global_apiserver}/public/golfhub/usuario/?email=${this.cliente.EMAIL}`);
        //     if (respUsuario.data.response === 'success') {
        //         const { data } = respUsuario.data;
        //         $("#whatsapp").val(data.WHATSAPP);
        //         this.cliente = {
        //             ID: data.ID,
        //             NOMBRE: data.NOMBRE,
        //             WHATSAPP: data.WHATSAPP,
        //             EMAIL: data.EMAIL,
        //             FECHA_NACIMIENTO: data.FECHA_NACIMIENTO,
        //             GENERO:data.SEXO,
        //         };
        //         this.cliente.WHATSAPP = this.cliente.WHATSAPP.replace('+', '');
        //         this.cliente.WHATSAPP = this.cliente.WHATSAPP.substring(2);
        //         this.cliente_message = 'Usuario Validado';
        //     } else {
        //         // this.cliente.ID = '';
        //          this.validacion_correo = 'no existe'
        //         // this.cliente_message = 'Este usuario no existe';
        //         // Swal.fire({
        //         //     allowOutsideClick:false,
        //         //     title: "Correo no registrado",
        //         //     text: 'Si desea continuar necesita registrarse',
        //         //     icon: "warning",
        //         //     showCancelButton: true,
        //         //     confirmButtonText: "Registrarme",
        //         //     confirmButtonColor: "#C21825",
        //         //     cancelButtonText: "Cancelar",
        //         //     cancelButtonColor: "#CCC",
        //         // }).then((result) => {
        //         //     if (result.isConfirmed) {
        //         //         window.location.href = "./nuevo-cliente";
        //         //         console.log("OK");
        //         //     }else{
        //         //         window.location.href = "./inicio";
        //         //         console.log("OK");
        //         //     }
        //         // });
        //     }
        // },

        // //Visitas Prepagadas
        // async obtenerUsuarioByEmailPrepago() {
        //     const respUsuario = await axios.get(`${global_apiserver}/public/golfhub/usuarioprepago/?email=${this.cliente.EMAIL}`);
        //     if (respUsuario.data.response === 'success') {
        //         this.usuarioPrepago = respUsuario.data.data.ID
        //         this.cliente_message = 'Usuario Validado';
        //         if(respUsuario.data.data.VISITAS >= 1){
        //             Swal.fire({
        //                 allowOutsideClick:false,
        //                 title: "Tienes disponibles " + respUsuario.data.data.VISITAS + " visitas pre-pagadas",
        //                 text: "¿Quieres usar una?",
        //                 showCancelButton: true,
        //                 confirmButtonText: "Cancelar",
        //                 confirmButtonColor: "#C21825",
        //                 cancelButtonText: "Usar Visita",
        //                 cancelButtonColor: "#CCC",
        //             }).then(async (result) => {
        //                 if (!result.isConfirmed) {
        //                     this.banderaPrepago = true;
        //                     var simuladorElement = document.getElementById('simulador');
        //                     var miniGolfElement = document.getElementById('mini-golf');
        //                     if (simuladorElement) {
        //                         simuladorElement.setAttribute('disabled', 'disabled');
        //                     }
        //                     if (miniGolfElement) {
        //                         miniGolfElement.setAttribute('disabled', 'disabled');
        //                     }
        //                     var prepago = document.getElementsByClassName('prepago');
        //                     for (var i = 0; i < prepago.length; i++) {
        //                         prepago[i].setAttribute('hidden', 'hidden');
        //                     }
        //                 }else {
        //                     var catprepago = document.getElementsByClassName('catprepago');
        //                     for (var i = 0; i < catprepago.length; i++) {
        //                         catprepago[i].setAttribute('hidden', 'hidden');
        //                     }
        //                  }
        //             });
        //         } 
        //     }
        // },
        },
        async obtenerPisos() {
            const respPisos = await axios.get(global_apiserver + "/public/golfhub/pisos/")
            if (respPisos.data.response === "error") {
                this.pisos = [];
                return;
            }
            this.pisos = respPisos.data.data;
        },
        async obtenerBahias() {
            const respBahias = await axios.get(`${global_apiserver}/public/golfhub/bahias/`);
            if (respBahias.data.response === 'success') {
                this.bahias = respBahias.data.data;
            } else {
                this.bahias = [];
            }
        },
        async gestionarBahias() {
            const now = new Date(`${this.reservacion.FECHA} 00:00:00`.replace(/-/g, "/"));
            const dateString = moment(now).format('YYYY-MM-DD');
            const reservaciones = await this.obtenerReservaciones(dateString);
            // this.flag_maximo_reservaciones = reservaciones.length >= 5;
            const checkins = await this.obtenerCheckIns(dateString);
            this.bahias_reservadas = [];
            this.bahias_reservadas.push(...reservaciones, ...checkins);
            this.getStatusBahias();
            await this.verificarCruce();
        },
        async obtenerReservaciones(dateString) {
            const reservasByDate = await axios.get(`${global_apiserver}/public/golfhub/reservaciones/bydate/?fecha=${dateString}`);
            if (!reservasByDate.data.data) {
                return [];
            }
            let data = reservasByDate.data.data;
            const bahias_reservadas = [];
            data = data.map(reserva => {
                reserva.HORA_ENTRADA = new Date(`${reserva.FECHA} ${reserva.HORA_ENTRADA}`.replace(/-/g, "/"));
                reserva.HORA_SALIDA = new Date(`${reserva.FECHA} ${reserva.HORA_SALIDA}`.replace(/-/g, "/"));
                reserva.BAHIAS = JSON.parse(reserva.BAHIAS);
                reserva.BAHIAS = reserva.BAHIAS.map(bahia => {
                    return {
                        ID_RESERVA: reserva.ID,
                        ...bahia,
                        HORA_ENTRADA: reserva.HORA_ENTRADA,
                        HORA_SALIDA: reserva.HORA_SALIDA,
                    }
                });
                bahias_reservadas.push(...reserva.BAHIAS);
                return reserva;
            });
            let bahiasRes = [];
            for (let index = 0; index < bahias_reservadas.length; index++) {
                let params = {
                    RESERVACION: bahias_reservadas[index].ID_RESERVA,
                    BAHIA: bahias_reservadas[index].ID
                }
                let resisCheckOut = await axios.get(`${global_apiserver}/public/golfhub/reservacion/hascheckout/byBahia/`, { params });
                if (resisCheckOut.data.response === 'error') {
                    bahiasRes.push(bahias_reservadas[index].ID)
                }
            }
            let res = bahias_reservadas.filter(bahia => {
                return bahiasRes.includes(bahia.ID);
            });
            return res;
        },
        async obtenerCheckIns(dateString) {
            const checkinsByDate = await axios.get(`${global_apiserver}/public/golfhub/checkins/bydate/?fecha=${dateString}`);
            if (!checkinsByDate.data.data) {
                return [];
            }
            let data = checkinsByDate.data.data;
            const bahias_reservadas = [];
            data = data.map(checkin => {
                checkin.HORA_ENTRADA = new Date(`${checkin.FECHA} ${checkin.HORA_ENTRADA}`.replace(/-/g, "/"));
                checkin.HORA_SALIDA = new Date(`${checkin.FECHA} ${checkin.HORA_SALIDA}`.replace(/-/g, "/"));
                checkin.BAHIAS = JSON.parse(checkin.BAHIAS);
                checkin.BAHIAS = checkin.BAHIAS.map(bahia => {
                    return {
                        ID_CHECKIN: checkin.ID,
                        ...bahia,
                        HORA_ENTRADA: checkin.HORA_ENTRADA,
                        HORA_SALIDA: checkin.HORA_SALIDA,
                    }
                });
                bahias_reservadas.push(...checkin.BAHIAS);
                return checkin;
            });
            let bahiasRes = [];
            for (let index = 0; index < bahias_reservadas.length; index++) {
                let params = {
                    CHECKIN: bahias_reservadas[index].ID_CHECKIN,
                    BAHIA: bahias_reservadas[index].ID
                }
                let resisCheckOutCheckIn = await axios.get(`${global_apiserver}/public/golfhub/checkin/hascheckout/byBahia/`, { params });
                if (resisCheckOutCheckIn.data.response === 'error') {
                    bahiasRes.push(bahias_reservadas[index].ID)
                }
            }
            let res = bahias_reservadas.filter(bahia => {
                return bahiasRes.includes(bahia.ID);
            });
            return res;
        },
        getStatusBahias() {
            const HORA_ENTRADA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"));
            const HORA_SALIDA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`.replace(/-/g, "/"));
            this.horas_error = HORA_ENTRADA < HORA_SALIDA;
            this.bahias = this.bahias.map(bahia => {
                let bahias_reservadas = this.bahias_reservadas.filter(bahia_reservada => bahia_reservada.ID === bahia.ID);
                if (bahias_reservadas.length === 0) {
                    bahia.status = 'disponible';
                    return bahia;
                };
                bahias_reservadas = bahias_reservadas.filter(bahia_reservada => {
                    if (HORA_ENTRADA >= bahia_reservada.HORA_ENTRADA && HORA_ENTRADA < bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    if (HORA_SALIDA > bahia_reservada.HORA_ENTRADA && HORA_SALIDA < bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    if (HORA_ENTRADA <= bahia_reservada.HORA_ENTRADA && HORA_SALIDA >= bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    return false;
                });
                if (bahias_reservadas.length > 0) {
                    bahia.status = 'ocupada';
                } else {
                    bahia.status = 'disponible';
                }
                return bahia;
            });
        },
        async verificarCruce() {
            let flag_ocupada = false;
            const bahias_ocupadas = this.bahias.filter(bahia => bahia.status === 'ocupada').map(bahia => bahia.ID);
            this.bahias.forEach(bahia => console.log("Nombre: " + bahia.nombrePiso));
            this.reservacion.BAHIAS.forEach(bahia => {
                if (bahias_ocupadas.indexOf(bahia.ID) === -1) return;
                flag_ocupada = true;
                bahia.ID = '';
            });
            if (flag_ocupada) {
                await this.showAlert({
                    icon: 'info',
                    title: 'La bahía ya no esta disponible, por favor escoge otra bahía',
                    confirmButtonText:"Ok", 
                    confirmButtonColor:"#C55751"
                });
            }
        },
        filterBahiasPorPiso(nombrePiso = '') {
            const piso = this.pisos.find(piso => piso.NOMBRE === nombrePiso);
            if (!piso) return [];
            let bahias = this.bahias.filter(bahia => bahia.ID_PISO === piso.ID);
            //console.log("recuperadas",bahias);
            bahias = bahias.filter(bahia => bahia.PUBLICA === '1');
            bahias = bahias.filter(bahia => bahia.status !== 'ocupada');
            if(this.reservacion.ZONA == "simulador" || this.reservacion.ZONA == "mini-golf") {
                this.reservacion.BAHIAS.forEach((bahia) => {
                    bahia.ID = bahias[0].ID
                    // console.log("Bahia:")
                    // console.log(bahia)
                })
            }
            return bahias;
        },
        filterPisos(idxBahia) {
            let pisos = [];
            if (this.reservacion.ZONA === 'simulador') {
                pisos = this.pisos.filter(piso => piso.NOMBRE.startsWith('Simulador'));
                this.reservacion.BAHIAS[idxBahia].PISO = pisos[0].NOMBRE;
            }else if (this.reservacion.ZONA === 'mini-golf') {
                pisos = this.pisos.filter(piso => piso.NOMBRE.startsWith('Mini golf'));
                this.reservacion.BAHIAS[idxBahia].PISO = pisos[0].NOMBRE;
            } else {
                pisos = this.pisos.filter(piso => piso.NOMBRE.startsWith('Piso'));
            }
            return pisos;
        },
        agregarBahia() {
            if (this.reservacion.BAHIAS.length >= 5) return;
            this.reservacion.BAHIAS.push({
                ID: "", NOMBRE: "", PISO: "", JUGADORES: 1, PRECIO: "",
                COSTO_EXTRA: "", TIPO: "", CLIENTES: [], SUBTOTAL: 0, 
                SERVICIOS: [], SERVICIO_ADICIONAL: "", NUEVO_CAMPO: "", 
                errors: { PISO: '', ID: '', TIPO: '' , NUEVO_CAMPO: ''}
            }
            );
        },
        eliminarBahiasSiEsSimuladorOMinigolf() {
            if (this.reservacion.ZONA === 'mini-golf' || this.reservacion.ZONA === 'simulador') {
                while (this.reservacion.BAHIAS.length > 1) {
                    this.eliminarBahia(this.reservacion.BAHIAS.length - 1); // Elimina la última bahía
                }
            }
        },
        eliminarBahia(idx) {
            // Elimina el la bahia que estaba seleccionada en el index que se borro, del array de "this.bahiasOcpTemp"
            for (const key in this.bahiasSVG[idx]) {
                if (this.bahiasSVG[idx][key].selected) {
                    this.bahiasOcpTemp = this.bahiasOcpTemp.filter(item => item !== this.bahiasSVG[idx][key].id)
                }
            }
            this.bahiasSVG[idx].length = 0
            if (this.reservacion.BAHIAS.length === 1) return;
            this.reservacion.BAHIAS.splice(idx, 1);
        },
        estaAgregada(bahiaId, idxBahiaAgregada) {
            const agregadaIdx = this.reservacion.BAHIAS.findIndex((bahiaAgregada, idx) => bahiaAgregada.ID === bahiaId && idx !== idxBahiaAgregada);
            return agregadaIdx >= 0;
        },
        cancelarCompra: function () {
            Swal.fire({
                title: "¿Seguro que no quieres realizar la compra?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar!",
                confirmButtonColor: "#152229",
                cancelButtonText: "No",
                cancelButtonColor: "#CCC",
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "./inicio";
                }
            });
        },
        async enviar_mensaje() {
            let params = "?";
            params += `nombre=${this.cliente.NOMBRE}`;
            params += `&celular=${this.cliente.WHATSAPP}`;
            params += `&correo=${this.cliente.EMAIL}`;
            params += `&mensaje=Se ha realizado una reservación`;
            const respEmail = await axios.get(global_apiserver + "/public/website/email_users/" + params);
            if (respEmail.data.response === 'success') {
                return true;
                // await this.showAlert({ icon: 'success', title: '¡Muy bien!', text: 'Se ha enviado un mensaje sobre la reservación' });
            } else {
                return false;
            }
        },
        async guardarUsuario() {
            let post_data = {
                email: this.cliente.EMAIL,
                name: this.cliente.NOMBRE,
                whatsapp: $(".iti__selected-dial-code").text() + $("#whatsapp").val(),
                fechaNacimiento: "",
                sexo: "",
                ciudad: "",
                cp: "",
                comoNosConociste: ""
            }
            this.cliente.WHATSAPP = post_data.whatsapp;
            const respUsuario = await axios.post(global_apiserver + "/public/golfhub/clientes/", post_data);
            if (respUsuario.data.response === 'error') return toastr.error(respUsuario.data.message);
            this.cliente.ID = respUsuario.data.id;
        },
        async guardarCompra() {
            const bahias_format = this.formatBahias();
            const post_data = {
                ID_CLIENTE: 0,
                ZONA: this.reservacion.ZONA,
                TOTAL: this.reservacion.TOTAL,
                FECHA: this.reservacion.FECHA,
                HORA_ENTRADA: this.reservacion.HORA_ENTRADA,
                HORA_SALIDA: this.reservacion.HORA_SALIDA,
                BAHIAS: JSON.stringify(bahias_format),
            };
            console.log('Post para DATA', post_data)
            const respPago = await axios.post(global_apiserver + "/public/golfhub/reservacion/", post_data);
            if (respPago.data.response === 'error') return toastr.err(respPago.data.message);
            if (respPago.data == 0) {
                const reservacionesPagadas = await this.obtenerReservacionesPagadas(this.reservacion.FECHA, this.reservacion.ZONA);
                const reservacionesCreadas = await this.obtenerReservacionesCreadas(this.reservacion.FECHA, this.reservacion.ZONA);
                console.log("reservacionesPagadas", this.reservacion.ZONA);
                const todasReservaciones = [...reservacionesPagadas, ...reservacionesCreadas];
                if (this.reservacion.ZONA === "driving zone") {
                    this.pintarBahiasOcupadas(todasReservaciones);
                    await this.showAlert({
                        title: `La bahía ya no esta disponible, por favor escoge otra bahía.`,
                        confirmButtonText: "Ok",
                        confirmButtonColor: "#C55751",
                    });
                } else {
                    await Swal.fire({
                        title: "La bahía ya no esta disponible, por favor escoge otra bahía",
                        confirmButtonText: "Ok",
                        confirmButtonColor: "#C55751",
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.reload();
                        }
                    });
                }
            }else if(respPago.data == -1){
                await this.showAlert({ text: `No es posible reservar 5 minutos antes.`, confirmButtonText:"Ok", confirmButtonColor:"#C55751" });
            }else if(respPago.data.response === 'error horario'){
                await this.showAlert({ icon: 'warning', title: "¡Error!", text: `${respPago.data.message}`, confirmButtonText:"Ok", confirmButtonColor:"#C55751" });
            }else{
                window.location = `./pagar=${respPago.data.id}`;
            }
        },
        pintarBahiasOcupadas(reservaciones) {
            // Recorre las reservaciones pagadas y marca las bahías ocupadas en this.bahiasSVG
            for (const idx in this.bahiasSVG) {
                for (const btn of this.bahiasSVG[idx]) {
                    btn.ocupada = false;
                    btn.pick = false;
                }
            }
            // Obtén el rango de horario seleccionado
            const HORA_ENTRADA = parseInt(this.reservacion.HORA_ENTRADA.split(':')[0], 10);
            const HORA_SALIDA  = parseInt(this.reservacion.HORA_SALIDA.split(':')[0], 10);
            reservaciones.forEach(reserva => {
                if (!reserva.HORA_ENTRADA || !reserva.HORA_SALIDA) return;
                const horaEntradaRes = parseInt(reserva.HORA_ENTRADA.split(':')[0], 10);
                const horaSalidaRes  = parseInt(reserva.HORA_SALIDA.split(':')[0], 10);
                const hayCruce = HORA_ENTRADA < horaSalidaRes && HORA_SALIDA > horaEntradaRes;
                if (!hayCruce) return;
                // Recorre todas las bahías ocupadas
                if (Array.isArray(reserva.BAHIAS)) {
                    reserva.BAHIAS.forEach(bahia => {
                        for (const idx in this.bahiasSVG) {
                            this.bahiasSVG[idx].forEach(btn => {
                                if (btn.id == bahia.ID) {
                                    btn.ocupada = true;
                                    btn.pick = false;
                                }
                            });
                        }
                    });
                }
            });
            // Actualiza el select de bahías disponibles
            this.bahiasDisp = this.bahiasDisp.filter(opt =>
                !reservaciones.some(reserva =>
                    (() => {
                        if (!reserva.HORA_ENTRADA || !reserva.HORA_SALIDA) return false;
                        const horaEntradaRes = parseInt(reserva.HORA_ENTRADA.split(':')[0], 10);
                        const horaSalidaRes  = parseInt(reserva.HORA_SALIDA.split(':')[0], 10);
                        const hayCruce = HORA_ENTRADA < horaSalidaRes && HORA_SALIDA > horaEntradaRes;
                        return hayCruce && Array.isArray(reserva.BAHIAS) && reserva.BAHIAS.some(bahia => bahia.ID == opt.ID);
                    })()
                )
            );
        },
        formatBahias() {
            let bahias_reservadas = this.reservacion.BAHIAS;
            // Calcula la cantidad de horas reservadas
            const HORA_ENTRADA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"));
            const HORA_SALIDA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`.replace(/-/g, "/"));
            const horas = (HORA_SALIDA - HORA_ENTRADA) / 3600000;
            bahias_reservadas = bahias_reservadas.map(bahia_reservada => {
                const bahiaAux = this.bahias.find(bahia => bahia.ID === bahia_reservada.ID);
                const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);
                // Multiplica el precio del servicio por las horas reservadas
                let servicios = [];
                if (Array.isArray(bahia_reservada.SERVICIOS)) {
                    servicios = bahia_reservada.SERVICIOS.map(servicio => ({
                        ...servicio,
                        PRECIO: Number(servicio.PRECIO) * horas
                    }));
                }
                const clientesAux = bahia_reservada.CLIENTES.map(cliente => ({
                    ID: cliente.ID,
                    NOMBRE: cliente.NOMBRE,
                    EMAIL: cliente.EMAIL,
                }));
                return {
                    ID: bahia_reservada.ID,
                    NOMBRE: bahiaAux.NOMBRE,
                    PISO: pisoAux.NOMBRE,
                    JUGADORES: bahia_reservada.JUGADORES,
                    PRECIO: Number(bahia_reservada.PRECIO).toFixed(2),
                    TIPO: bahia_reservada.JUGADORES > 1 ? '' : bahia_reservada.TIPO,
                    COSTO_EXTRA: pisoAux.COSTO_EXTRA,
                    CLIENTES: clientesAux,
                    SERVICIOS: servicios
                }
            });
            return bahias_reservadas;
        },
        async changeTab(idx) {
            //console.log(idx);
            $('html').scrollTop(0);
            if (idx === 0) {
                $(".sc_tabs_titles li").children().eq(0).trigger("click");
                this.tabIndex = 0;
                // Limpiar completamente todos los datos de la reserva al regresar al paso 1
                for (const reservacion of this.reservacion.BAHIAS) {
                    reservacion.PISO = '';
                    reservacion.ID = '';
                    reservacion.TIPO = '';
                    reservacion.PRECIO = '';
                    reservacion.SERVICIOS = [];
                    reservacion.SERVICIO_ADICIONAL = '';
                    reservacion.JUGADORES = 1; // Resetear a 1 jugador por defecto
                    
                    // Limpiar errores
                    if (reservacion.errors) {
                        reservacion.errors = { PISO: '', ID: '', TIPO: '', NUEVO_CAMPO: '' };
                    }
                }
                
                // Limpiar el total
                this.reservacion.TOTAL = 0;
                
                await this.obtenerHorasEntrada();
                await this.obtenerHorasSalida();
                await this.gestionarBahias();

                this.$nextTick(() => {
                    this.$forceUpdate();
                });
            }
            if (idx === 1) {
                    if (this.validation_tabs[0] !== 'none') {
                        var fechaSeleccionada = new Date(this.reservacion.FECHA.replaceAll("-", "/"));
                        let fechaSeleccionadaStr = fechaSeleccionada.toISOString().split('T')[0];
                        let fechasHabilitadas01 = this.fechasHabHrsEsp;
                        let fechasDeshabilitadas01 = this.fechasNoLabHrsEsp;
                        let fechaSeleccionadaNum = fechaSeleccionada.getDay();
                        if (this.diasNoLaborales.includes(fechaSeleccionadaNum)){
                            if (fechasHabilitadas01.includes(fechaSeleccionadaStr)){
                                //pasa sin error ya que esta en las fechas hábilitadas
                                $(".sc_tabs_titles li").children().eq(idx).trigger("click");
                                this.tabIndex = 1;
                                return;
                            }
                            //error
                            $(".sc_tabs_titles li").children().eq(0).trigger("click");
                            toastr.error("No puede hacerse una reservación en un día no laboral");
                            return;
                        }
                        if(fechasDeshabilitadas01.includes(fechaSeleccionadaStr)){
                            //error
                            $(".sc_tabs_titles li").children().eq(0).trigger("click");
                            toastr.error("No puede hacerse una reservación ya que el día esta deshábilitado");
                            return;
                        }
                        //todo correcto
                        const datos = {
                            fechasHabilitadasSetItem: this.fechasHabHrsEsp,
                            fechasDeshabilitadasSetItem: this.fechasNoLabHrsEsp,
                            diasNoLaboralesSetItem:this.diasNoLaborales
                        };
                        // Convertir a JSON y guardar
                        localStorage.setItem("datosReservacion", JSON.stringify(datos));

                        setTimeout(() => {
                            $(".sc_tabs_titles li").children().eq(idx).trigger("click");
                            this.tabIndex = 1;
                        }, 100);
                    }
            } else if (idx === 2) {
                // Validar campos específicos en lugar de mostrar modal genérico
                const hayErrores = this.validarCamposBahias();
                
                if (hayErrores) {
                    this.tabIndex = 1;
                    $(".sc_tabs_titles li").children().eq(1).trigger("click");
                    return;
                }
                
                // Si no hay errores, continuar con el proceso
                const respuesta = await this.guardarCompra();
                if (respuesta === true) {
                    $(".sc_tabs_titles li").children().eq(idx).trigger("click");
                    this.tabIndex = 2;
                }
            }
        },
        async getConfiguraciones() {
            const respConfig = await axios.get(`${global_apiserver}/public/golfhub/configuraciones/`);
            if (respConfig.data.response !== 'success') return;

            const data = respConfig.data.data;
            this.configuraciones = data.map(config => {
                return { ...config, STATUS: 'db' };
            });
        },
        asignarKey(bahia, tiempo) {
            // Función para obtener el código del día (D1 o D2)
            const getCodigoDia = () => {
                const fecha = new Date(this.reservacion.FECHA.replace(/-/g, '/')); // Convierte la fecha al formato correcto para el constructor Date
                const dia = fecha.getDay(); // Obtiene el día de la semana (0=Domingo, 1=Lunes, ..., 6=Sábado)
                // Si el día es entre martes (2) y jueves (4), devuelve 'D1'; de lo contrario, devuelve 'D2'
                return (dia >= 2 && dia <= 4) ? 'D1' : 'D2';
            };
            // Función para obtener el código del bloque horario (H1-H4)
            const getCodigoHorario = () => {
                const entrada = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/")); // Fecha y hora de entrada
                const salida = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`.replace(/-/g, "/"));   // Fecha y hora de salida
                const horaEntrada = entrada.getHours(); // Hora de entrada en formato 24h
                const horaSalida = salida.getHours();   // Hora de salida en formato 24h
                const codigoDia = getCodigoDia();
                // Bloques específicos según el código del día
                const bloques = codigoDia === 'D2'
                    ? [ { code: 'H4', start: 7, end: 22 } ] // Solo H4 para D2
                    : [ // Solo H1-H3 para D1
                        { code: 'H1', start: 7, end: 10 },
                        { code: 'H2', start: 10, end: 15 },
                        { code: 'H3', start: 15, end: 22 }
                    ];
                // Se busca el primer bloque que "choca" (intersecta) con la hora de entrada/salida
                for (const bloque of bloques) {
                    const choca = horaEntrada < bloque.end && horaSalida > bloque.start;
                    if (choca) {
                        return bloque.code; // Retorna el código del bloque si hay intersección
                    }
                }
                return 'HX'; // Si no coincide con ningún bloque, se retorna un valor por defecto
            };
            // Variables base necesarias para construir la KEY
            const zona = this.reservacion.ZONA[0] || '';         // Primer carácter de la zona
            const jugadores = bahia.JUGADORES;                   // Número de jugadores en la bahía
            const tiempoHoras = tiempo.horas;
            console.log("Número de jugadores:" + jugadores)                    // Duración de la reservación en horas
            // --- SIMULADOR: no aplica el nuevo formato con DH ---
            if (this.reservacion.ZONA === 'simulador') {
                const keyConJugadores = `Z${zona}-T${tiempoHoras}-J${jugadores}-C`;
                const keySinJugadores = `Z${zona}-T${tiempoHoras}-J0-C`;
                const existingKey = this.configuraciones.some(c => c.KEY === keyConJugadores);
                // Usa la key con jugadores si existe en DB, si no, usa la key con J0
                return existingKey ? keyConJugadores : keySinJugadores;
            }
            // --- MINI-GOLF: no aplica el nuevo formato con DH ---
            if (this.reservacion.ZONA === 'mini-golf') {
                const keyConJugadores = `Z${zona}-T${tiempoHoras}-J${jugadores}-C`;
                const keySinJugadores = `Z${zona}-T${tiempoHoras}-J0-C`;
                const existingKey = this.configuraciones.some(c => c.KEY === keyConJugadores);
                return existingKey ? keyConJugadores : keySinJugadores;
            }
            // --- BAHÍAS: aquí sí aplica el nuevo formato con día-horario (DH) ---
            const codigoDia = getCodigoDia();             // D1 o D2
            const codigoHorario = getCodigoHorario();     // H1, H2, H3, H4, o HX
            const sufijoDH = `${codigoDia}${codigoHorario}`; 
            // Si hay un paquete seleccionado, se usa como categoría en la KEY
            if (this.reservacion.PAQUETE) {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C${this.reservacion.PAQUETE}-${sufijoDH}`;
            }
            // Si se seleccionaron 18 hoyos, eso define la categoría en la KEY
            if (this.reservacion.HOYOS === '18') {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C${this.reservacion.HOYOS}-${sufijoDH}`;
            }
            // Si hay un solo jugador, se usa la primera letra del tipo como categoría
            if (jugadores == 1) {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C${bahia.TIPO[0] || ''}-${sufijoDH}`;
            }
            // Caso por defecto: se genera la key sin una categoría específica
            console.log("No se ha seleccionado un paquete o hoyos, generando clave sin categoría específica");
            return `Z${zona}-T${tiempoHoras}-J${jugadores}-C-${sufijoDH}`;
        },
        asignarConfiguracion(bahia) {
            const tiempo = this.validarTiempo();
            const key = this.asignarKey(bahia, tiempo);
            console.log("Clave: " + key);
            let configuracion = this.configuraciones.find(config => config.KEY === key);

            // Solo intenta con JUGADORES=0 si jugadores > 1
            if (!configuracion && Number(bahia.JUGADORES) > 1) {
                const newBahia = { ...bahia };
                newBahia.JUGADORES = 0;
                const newKey = this.asignarKey(newBahia, tiempo);
                configuracion = this.configuraciones.find(config => config.KEY === newKey);
            }
            return { configuracion, tiempo };
        },
        validarTiempo() {
            const HORA_ENTRADA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"));
            const HORA_SALIDA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`.replace(/-/g, "/"));
            const diferenciaTiempo = HORA_SALIDA - HORA_ENTRADA;
            const horas = diferenciaTiempo / 3600000;
            const tiempoExtra = (diferenciaTiempo - (horas * 3600000)) / 900000;
            // console.log(`HOLA EL TIEMPO A VALIDAR ES DE ${horas} y tiempo extra ${tiempoExtra} la diferencia de tiempo es ${diferenciaTiempo}`)
            return { horas, tiempoExtra };
        },
        async showAlert(opts) {
            await Swal.fire({
                ...opts,
                timer : 5000
            });
        },
        formatearHora(hora_salida) {
            // Suponiendo que hora_salida es un string en formato "HH:MM:SS"
            return hora_salida.substring(0, 5); // Esto cortará el string y dejará solo "HH:MM"
        },
        async obtenerDataBahias(piso) {
            try {
                const response = await axios.get(`${global_apiserver}/public/golfhub/bahias_by_piso/${piso}`)
                return response.data.data
            } catch (err) {
                console.log('Error obteniendo informacion de las bahías', err)
                return []
            }
        },
        async validarPiso(pisoSelected, index) {
            // Limpiar error de PISO cuando se selecciona
            if (this.reservacion.BAHIAS[index].errors && this.reservacion.BAHIAS[index].errors.PISO) {
                this.reservacion.BAHIAS[index].errors.PISO = '';
            }
            const reservacionesPagadas = await this.obtenerReservacionesPagadas(this.reservacion.FECHA, this.reservacion.ZONA);
            const reservacionesCreadas = await this.obtenerReservacionesCreadas(this.reservacion.FECHA, this.reservacion.ZONA);
            const reservaciones = [...reservacionesPagadas, ...reservacionesCreadas];
            const Piso = parseInt(pisoSelected.split(' ')[1])
            const dataBahias = await this.obtenerDataBahias(Piso) 
            const checkins = await this.obtenerCheckIns(this.reservacion.FECHA);

            this.bahiasDisp = []
            for (const key in dataBahias) {
                this.bahiasDisp.push(
                    {
                        NOMBRE: dataBahias[key].NOMBRE, 
                        ID: dataBahias[key].ID, 
                        STATUS: dataBahias[key].PUBLICA
                    }
                )
            }
            const bahiasDisp = this.bahiasDisp
            let i = 1
            let bahia = (Piso === 1) ? 1 : (Piso === 2) ? 13 : 25
            // console.log(this.bahiasSVG[index])
            if (this.bahiasSVG[index]) {
                // console.log('Ta llena')
                this.bahiasSVG[index].length = 0
            }
            // Crea el registro del diccionario (this.bahiasSVG) con respecto al index
            for (const key of bahiasDisp) { 
                // console.log(key.ID)
                this.bahiasSVG[index].push({
                    numero: bahia,
                    img: `assets/images/pisos/bahia${bahia}.svg`,
                    marginTop: i,
                    ocupada: false,
                    selected: false,
                    pick: false,
                    id: key.ID,
                    piso: Piso
                })
                i ++
                bahia ++
            }
            // Pone en ocupada las bahias que lo estan desde el panel
            for (const key in bahiasDisp) {
                if (bahiasDisp[key].STATUS == '0') {
                    const bahiaOcupada = parseInt(bahiasDisp[key].NOMBRE.split(' ')[1])
                    for (const i in this.bahiasSVG[index]) {
                        if (this.bahiasSVG[index][i].numero == bahiaOcupada) {
                            this.bahiasSVG[index][i].ocupada = true
                            this.bahiasDisp = this.bahiasDisp.filter(reg => reg.ID !== bahiasDisp[key].ID)
                        }
                    }
                }
            }
            const horaSelected = this.reservacion.HORA_ENTRADA
            const fechaSelected = this.reservacion.FECHA
            // Pone en ocupadas las bahias que ya estan reservadas
            for (const key in reservaciones) {
                const fechaRes = reservaciones[key].FECHA
                const horaEntradaRes = parseInt(reservaciones[key].HORA_ENTRADA.split(':')[0])
                const horaSalidaRes = parseInt(reservaciones[key].HORA_SALIDA.split(':')[0])
                let horasOcpRes = []
                for (let i = horaEntradaRes; i < horaSalidaRes; i++) {
                    horasOcpRes.push(`${i.toString().padStart(2, '0')}:00:00`)
                }
                const bahia = reservaciones[key].BAHIAS
                if (fechaRes === fechaSelected && horasOcpRes.includes(horaSelected)) {
                    for (const i in bahia) {
                        const bahiaOcupada = parseInt(bahia[i].NOMBRE.split(' ')[1]);
                        for (const j in this.bahiasSVG[index]) {
                            if (this.bahiasSVG[index][j].numero == bahiaOcupada) {
                                this.bahiasSVG[index][j].ocupada = true;
                                this.bahiasDisp = this.bahiasDisp.filter(reg => reg.ID !== bahia[i].ID);
                            }
                        }
                    }
                }
            }
            for(let i = 0; i < checkins.length; i++) {
                const horaEntradaCheckin = moment(checkins[i].HORA_ENTRADA).format("HH:mm");
                const horaSalidaCheckin = moment(checkins[i].HORA_SALIDA).format("HH:mm");
                const fechaCheckin = moment(checkins[i].HORA_ENTRADA).format('YYYY-MM-DD');

                const [horaEntrada, minutosEntrada] = horaEntradaCheckin.split(":").map(Number);
                const [horaSalida, minutosSalida] = horaSalidaCheckin.split(":").map(Number);
                let horasOcpCheckin = [];
                for (let i = horaEntrada; i <= horaSalida; i++) {
                    horasOcpCheckin.push(`${i.toString().padStart(2, '0')}:00:00`); 
                }
                const bahia = checkins[i].NOMBRE;
                if (fechaCheckin === fechaSelected && horasOcpCheckin.includes(horaSelected)) {
                    const bahiaOcupada = parseInt(bahia.split(' ')[1]);
                    for (const j in this.bahiasSVG[index]) {
                        if (this.bahiasSVG[index][j].numero == bahiaOcupada) {
                            this.bahiasSVG[index][j].ocupada = true;
                            this.bahiasDisp = this.bahiasDisp.filter(reg => reg.ID !== bahia[i].ID);
                        }
                    }
                }
            }
            // Bloqueo de bahías específicas en fecha específica (todo el dia)
            const bloqueo = BLOQUEOS.find(b => b.fecha === this.reservacion.FECHA);
            if (bloqueo) {
                this.bahiasSVG[index] = this.bahiasSVG[index].map(btn => {
                    if (bloqueo.ids.includes(Number(btn.id))) btn.ocupada = true;
                    return btn;
                });
                this.bahiasDisp = this.bahiasDisp.filter(
                    opt => !bloqueo.ids.includes(Number(opt.ID))
                );
            }
            //  Bloqueo de piso completo en hora específica
            if (this.reservacion.FECHA === BLOQUEO_PISO1.fecha && pisoSelected === BLOQUEO_PISO1.pisoNombre) {
            const hrIniSel = parseInt(this.reservacion.HORA_ENTRADA.split(':')[0], 10);
            const hrFinSel = parseInt(this.reservacion.HORA_SALIDA .split(':')[0], 10);
            const choca    = hrIniSel < BLOQUEO_PISO1.hFin && hrFinSel > BLOQUEO_PISO1.hIni;
            if (choca) {
                // pinta todas las bahías del piso
                this.bahiasSVG[index] = this.bahiasSVG[index].map(btn => ({ ...btn, ocupada: true }));
                // vacía el <select>
                this.bahiasDisp = [];
                }
            }
            // Bloqueo de bahías específicas en horas específicas
            [BLOQ_MAY29_AM, BLOQ_MAY30_PM, BLOQ_P1_NOCHE ].forEach(bloq => {
                if (this.reservacion.FECHA === bloq.fecha) {
                    const hrIniSel = parseInt(this.reservacion.HORA_ENTRADA.split(':')[0], 10);
                    const hrFinSel = parseInt(this.reservacion.HORA_SALIDA .split(':')[0], 10);
                    const choca    = hrIniSel < bloq.hFin && hrFinSel > bloq.hIni;
                    if (choca) {
                        // pinta en rojo las bahías bloqueadas
                        this.bahiasSVG[index] = this.bahiasSVG[index].map(btn => {
                            if (bloq.ids.includes(Number(btn.id))) btn.ocupada = true;
                            return btn;
                        });
                        // quita esas bahías del <select>
                        this.bahiasDisp = this.bahiasDisp.filter(
                            opt => !bloq.ids.includes(Number(opt.ID))
                        );
                    }
                }
            });
            this.actBahias() // Recurrencia para que se pongan en rojo las bahias seleccionadas en la anterior
        },
        actBahias(){
            // Recorre el array de bahias 
            for (const i in this.bahiasSVG) {
                for (const j in this.bahiasSVG[i]) {
                    if (this.bahiasSVG[i][j].selected) {
                        this.bahiasOcpTemp.push(this.bahiasSVG[i][j].id) // Agrega los IDs de las bahias que estan seleccionadas al arreglo "this.bahiasOcpTemp"
                    } else if (this.bahiasSVG[i][j].ocupada) {
                        this.bahiasOcpEst.push(this.bahiasSVG[i][j].id) // Agrega los IDs de las bahias que estan ocupadas al arreglo "this.bahiasOcpEst"
                    }
                }
            }
            // Elimina los repetidos en el array pa la gente rarita que cree que 3 datos de mas va poner lento el flujo de ejecucion
            for (let i = this.bahiasOcpTemp.length -1; i >=0; i--){
                if (this.bahiasOcpTemp.indexOf(this.bahiasOcpTemp[i]) !== i) { 
                    this.bahiasOcpTemp.splice(i, 1)
                }
            }
            // Elimina los repetidos en el array pa la gente rarita que cree que 3 datos de mas va poner lento el flujo de ejecucion
            for (let i = this.bahiasOcpEst.length -1; i >=0; i--){
                if (this.bahiasOcpEst.indexOf(this.bahiasOcpEst[i]) !== i) { 
                    this.bahiasOcpEst.splice(i, 1)
                }
            }
            // Crea un arreglo con los ID's de las bahias que estan seleccionadas y lo guarda en "this.bahiasReg"
            this.bahiasReg = []
            for (const key in this.reservacion.BAHIAS) {
                for (const _ in this.reservacion.BAHIAS[key]) {
                    this.bahiasReg.push(this.reservacion.BAHIAS[key].ID)
                }
            }
            // Elimina los repetidos en el array pa la gente rarita que cree que 3 datos de mas va poner lento el flujo de ejecucion
            for (let i = this.bahiasReg.length -1; i >=0; i--){
                if (this.bahiasReg.indexOf(this.bahiasReg[i]) !== i) { 
                    this.bahiasReg.splice(i, 1)
                }
            }
            // Recorre el array de bahias para hacer las validaciones...
            for (const i in this.bahiasSVG) {
                for (const j in this.bahiasSVG[i]) {
                    if (this.bahiasOcpTemp.includes(this.bahiasSVG[i][j].id) && !this.bahiasSVG[i][j].selected) { //Si esta ocupada y no esta seleccionada la pone en rojo
                        this.bahiasSVG[i][j].pick = true
                    } else if (!this.bahiasOcpTemp.includes(this.bahiasSVG[i][j].id && this.bahiasSVG[i][j].selected)) { // Si NO  esta ocupada y esta en verde de SELECCIONADO lo pone a verde normal
                        this.bahiasSVG[i][j].pick = false
                    }
                }
            }
        },
        async seleccionarBahia(index, id) {
            // Limpiar error de ID cuando se selecciona una bahía
            if (this.reservacion.BAHIAS[index].errors && this.reservacion.BAHIAS[index].errors.ID) {
                this.reservacion.BAHIAS[index].errors.ID = '';
            }
            // Valida que la bahia que se seleccione no este ocupada o seleccionada
            let bahiasSVG = this.bahiasSVG[index]
            for (const key in bahiasSVG) {
                if (!this.bahiasReg.includes(id) && !this.bahiasOcpEst.includes(id)) {
                    bahiasSVG[key].selected = false
                    this.bahiasOcpTemp = this.bahiasOcpTemp.filter(item => item !== bahiasSVG[key].id)
                }
                if (bahiasSVG[key].id === id && !bahiasSVG[key].ocupada && !bahiasSVG[key].pick) {
                    this.reservacion.BAHIAS[index].ID = id
                    bahiasSVG[key].selected = true
                    this.numeroDeBahia = bahiasSVG[key].id
                    this.reservacion.BAHIAS[index].ID = id;
                    bahiasSVG[key].selected = true;
                    this.numeroDeBahia = id;
                    const b = this.reservacion.BAHIAS[index];
                    if (this.contieneServicioAdicional(id)) {
                        b.SERVICIOS = [this.TOPTRACER];      // forzado
                    } else {
                        b.SERVICIOS = [];                    // lo quita si ya no aplica
                    }
                }
            }
        },
        async obtenerServiciosEspeciales() {
            const serviciosEsp = await axios.get(global_apiserver + "/public/golfhub/obtenerServiciosEsp/");
            this.servEspeciales = serviciosEsp.data.data;
            // this.reservacion.BAHIA.SERVICIOS = this.servEspeciales
        },
        filtrarServiciosAdicionales(bahiaId) {
            return this.servEspeciales.filter(servicio => 
                Number(servicio.ID_BAHIA) === Number(bahiaId)
            );
        },
        validarCamposBahias() {
            let hayErrores = false;
            
            // Limpiar errores previos
            this.reservacion.BAHIAS.forEach(bahia => {
                if (!bahia.errors) {
                    bahia.errors = {};
                }
                bahia.errors.PISO = '';
                bahia.errors.ID = '';
                bahia.errors.TIPO = '';
            });
            
            this.reservacion.BAHIAS.forEach((bahia, index) => {
                // Validar PISO (solo para driving zone)
                if (this.reservacion.ZONA === 'driving zone' && !bahia.PISO) {
                    bahia.errors.PISO = 'Por favor, selecciona un piso';
                    hayErrores = true;
                }
                
                // Validar ID (bahía seleccionada)
                if (!bahia.ID) {
                    if (this.reservacion.ZONA === 'driving zone') {
                        bahia.errors.ID = 'Por favor, selecciona una bahía';
                    } else if (this.reservacion.ZONA === 'simulador') {
                        bahia.errors.ID = 'Por favor, selecciona un simulador';
                    } else if (this.reservacion.ZONA === 'mini-golf') {
                        bahia.errors.ID = 'Por favor, selecciona una cancha de mini-golf';
                    }
                    hayErrores = true;
                }
                
                // Validar TIPO (categoría) - solo para driving zone con 1 jugador
                if (this.reservacion.ZONA === 'driving zone' && bahia.JUGADORES == 1 && !bahia.TIPO) {
                    bahia.errors.TIPO = 'Por favor, selecciona una categoría';
                    hayErrores = true;
                }
            });
            
            return hayErrores;
        },
        
        // Método para ocultar el loading screen
        hideLoadingScreen() {
            console.log('Intentando ocultar loading screen...');
            const loadingScreen = document.getElementById('loading-screen');
            if (loadingScreen) {
                console.log('Loading screen encontrado, ocultando...');
                loadingScreen.classList.add('hidden');
                // Remover completamente el elemento después de la animación
                setTimeout(() => {
                    if (loadingScreen && loadingScreen.parentNode) {
                        loadingScreen.parentNode.removeChild(loadingScreen);
                        console.log('Loading screen removido completamente');
                    }
                }, 500);
            } else {
                console.log('Loading screen no encontrado');
            }
        }
    }
});
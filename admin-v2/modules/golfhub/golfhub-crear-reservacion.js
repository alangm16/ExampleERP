axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

toastr.options = {
    timeOut: 0,
    extendedTimeOut: 100,
    tapToDismiss: false,
    debug: false,
    fadeOut: 10,
    positionClass: "toast-bottom-center"
};

var app = new Vue({
    el: '#vue-content',
    data: {
        reservacion: {
            ZONA: 'driving zone',
            FECHA: '',
            HORA_ENTRADA: '',
            HORA_SALIDA: '',
            BAHIAS: [],
            TOTAL: 0,
            // minigolf
            HOYOS: '',
        },
        cliente: {
            ID: '',
            EMAIL: '',
            NOMBRE: '',
            WHATSAPP: '',
        },
        horas_entrada: [],
        horas_salida: [],
        pisos: [],
        bahias: [],
        bahias_reservadas: [],
        //flag_maximo_reservaciones: false,
        configuraciones: [],
        search_cliente_error: false,
        cliente_buscado: { ID: '', NOMBRE: '', EMAIL: '', TERM: '' },
        loading_cliente: false,
        clientes_encontrados: [],
        search_cliente_message: '',
        //minigolf
        Hoyos: [
            {text: '9 hoyos', value: '9'},
            {text: '18 hoyos', value: '18'},
        ],
        horEsp: [],
        horGen: [],
        fechasNoLaborales: [],
        horas_ocupadas: [],
        diasNoLaborales: [],
        serviciosAdicionales: [],
        bahiaNombre: '',
    },
    watch: {
        'reservacion.FECHA': {
            async handler() {
                await this.obtenerHorasEntrada();
                const newDate = new Date(`${this.reservacion.FECHA} 00:00:00`.replace(/-/g, "/"));
                const stringDate = moment(newDate).format('DD/MM/YYYY');
                $('#fecha_reserva').datepicker('setDate', stringDate);
                await this.gestionarBahias();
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

                const now = new Date();
                // console.log(`La zona es ${value}`);
                if(value === 'mini golf'){
                    this.obtenerHorasEntrada();
                }else{
                    this.obtenerHorasEntrada();
                    this.reservacion.HOYOS= '';
                }

                this.obtenerHorasSalida();
                this.reservacion.BAHIAS.forEach(bahia => {
                    bahia.PISO = '';
                    bahia.ID = '';
                    if (value === 'simulador') {
                        bahia.TIPO = '';
                    }

                    // if(value == 'mini golf'){
                    //     bahia.TIPO = '';
                    //     //console.log(`bahia.TIPO de ${value} es: ${bahia.TIPO}`)
                    // }
                    // return bahia;
                });
            }
        },
        'cliente_buscado.TERM': {
            async handler(value = '') {
                this.search_cliente_error = false;
                $('#clientes_items').scrollTop(0);
                if(value.length > 3) {
                    this.loading_cliente = true;
                    const respClientes = await axios
                    .get(`${GLOBAL_APISERVER}/private/golfhub/cliente/by_term/?term=${this.cliente_buscado.TERM}`);
                    this.loading_cliente = false;
                    if(respClientes.data.response === 'success') {
                        const data = respClientes.data.data;
                        
                        this.search_cliente_error = data.length === 0;
                        this.search_cliente_message = data.length === 0 ? 'No se encontraron clientes': '';
                        this.clientes_encontrados = respClientes.data.data;
                    } else {
                        this.search_cliente_error = true;
                        this.search_cliente_message = 'No se encontraron clientes'
                        this.clientes_encontrados = [];
                    }
                    
                } else {
                    this.clientes_encontrados = [];
                }
            }
        },
        'reservacion.BAHIAS': {
            handler(newValue) {
                console.log(newValue);
            },
            deep: true,
        },
    },
    computed: {
        precioTotal() {
            let total = 0;
            this.reservacion.BAHIAS.forEach(bahia_reservada => {
                const config = this.asignarConfiguracion(bahia_reservada);
                if (!bahia_reservada.ID || !config.configuracion) {
                    total += 0;
                } else {
                    const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);
                    const totalConfig = config.configuracion.PRECIO + config.tiempo.tiempoExtra * config.configuracion.EXTRA;
                    const totalPiso = parseFloat(pisoAux.COSTO_EXTRA);
                    const servicios = Array.isArray(bahia_reservada.SERVICIOS) ? bahia_reservada.SERVICIOS : [];
                    const totalServicios = servicios.reduce((sum, s) => sum + parseFloat(s.PRECIO_ADICIONAL), 0);
                    bahia_reservada.PRECIO = totalConfig;
                    total += parseFloat(totalConfig) + parseFloat(totalPiso) + totalServicios;
                }
            });
            this.reservacion.TOTAL = total;
            return total;
        },
        dataBahias() {
            return this.reservacion.BAHIAS.map(bahia_reservada => {
                if (!bahia_reservada.ID) {
                    return {
                        NOMBRE: '',
                        PISO: '',
                        JUGADORES: bahia_reservada.JUGADORES,
                        PRECIO: '',
                        SUBTOTAL: 0,
                        SERVICIOS: []
                    };
                }
                const bahiaAux = this.bahias.find(bahia => bahia.ID === bahia_reservada.ID);
                const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);
        
                const servicios = Array.isArray(bahia_reservada.SERVICIOS) ? bahia_reservada.SERVICIOS : [];
        
                return {
                    NOMBRE: bahiaAux.NOMBRE,
                    PISO: pisoAux.NOMBRE,
                    JUGADORES: bahia_reservada.JUGADORES,
                    PRECIO: bahia_reservada.PRECIO,
                    SUBTOTAL: parseFloat(bahia_reservada.PRECIO) + parseFloat(pisoAux.COSTO_EXTRA) + 
                      servicios.reduce((sum, s) => sum + parseFloat(s.PRECIO_ADICIONAL), 0),
                    SERVICIOS: servicios,
                };
            });
        },
        format_date() {
            const fecha = new Date(this.reservacion.FECHA.replaceAll("-", "/")).toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' })
            const hourEntrada = moment(new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"))).format('HH:mm a')
            const hourSalida = moment(new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`.replace(/-/g, "/"))).format('HH:mm a')
            return `${fecha} de ${hourEntrada} a ${hourSalida}`;
        }
    },
    mounted: async function () {
        // Obtener Horarios Especiales y Generales
        await this.obtHorariosEspYGen()

        // Preparar horas y fecha
        this.formatInputs();
        this.addEventsInputs();
        await this.obtenerHorasEntrada();
        this.obtenerHorasSalida();

        // Validacion para saltar dia si ya no hay horas o no es laboral (cuando un horario tiene 00:00:00)
        if (!this.horas_entrada || this.horas_entrada.includes('00:00:00')) {
            let fechaActual = new Date(this.reservacion.FECHA)
            fechaActual.setDate(fechaActual.getDate() + 1)
            this.reservacion.FECHA = fechaActual.toISOString().split('T')[0]
        }


        // Obtener las configuraciones, pisos y bahias
        await this.getConfiguraciones();
        await this.obtenerPisos();
        await this.obtenerBahias();

        // Agregar bahia
        this.agregarBahia();

        // gestion de estados de bahias
        await this.gestionarBahias();
    },
    methods: {
        formatInputs() {
            const now = new Date();
            this.reservacion.FECHA = moment(now).format('YYYY-MM-DD');

            const fechasNoLabs = this.fechasNoLaborales
            const diasNoLabs = this.diasNoLaborales

            // Función que verifica si el día de la semana es no laborable
            const esDiaNoLaboral = (fecha) => {
                const diaSemana = moment(fecha).day()
                return diasNoLabs.includes(diaSemana)
            }
            // Función que incrementa un dia al datapiker si esta en fechasNoLabs
            while (fechasNoLabs.includes(this.reservacion.FECHA) || esDiaNoLaboral(this.reservacion.FECHA)) {
                now.setDate(now.getDate() + 1)
                this.reservacion.FECHA = moment(now).format('YYYY-MM-DD')
            }

            let arrows = {
                leftArrow: '<i class="fas fa-angle-left"></i>',
                rightArrow: '<i class="fas fa-angle-right"></i>'
            }
            $('#fecha_reserva').datepicker({
                todayHighlight: true,
                orientation: "bottom left",
                templates: arrows,
                format: 'dd/mm/yyyy',
                language: "es",
                startDate: new Date(),
                endDate: new Date(now.setMonth(now.getMonth() + 1)),
                daysOfWeekDisabled: [1], // Monday = 1
                beforeShowDay: function (date) {
                    let formattedDate = moment(date).format('YYYY-MM-DD');

                    if (fechasNoLabs.includes(formattedDate)) {
                        return {
                            enabled: false,
                            classes: 'disabled-date',
                            tooltip: 'Fecha no disponible'
                        }
                    } 
                    return {
                        enabled: true
                    }

                }
                
            }).datepicker('setDate', 'now');
        },   
        addEventsInputs() {
            $('#fecha_reserva').change((e) => {
                this.reservacion.FECHA = e.target.value.split('/').reverse().join('-');
            });
        },
        async obtenerReservacionesPagadas(fecha, zona) {
            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservacionesPagadas/`, {
                    params: {
                        fecha: fecha,
                        zona: zona
                    }
                });
                
                // console.log(fecha);
                // console.log(zona);
                console.log(response.data);  // Verifica toda la respuesta para asegurarte de la estructura
                console.log(response.data.data);  // Accede a la lista de reservaciones
                
                // Suponiendo que la respuesta de la API devuelve un array de reservaciones en 'data'
                return response.data.data;  // Cambiar 'reservaciones' a 'data' como en la API
            } catch (error) {
                //console.error("Error obteniendo reservaciones pagadas:", error);
                return [];
            }
        },
        async obtHorariosEspYGen () {
            const respHorariosEsp = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/horarios-especiales/obtener/`);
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
            // Para fechas no Laborales Especiales
            for (const key in fechasEsp) {
                if (fechasEsp[key][0] === '0') {
                    let fechaIni = new Date(fechasEsp[key][1])
                    const fechaFin = new Date(fechasEsp[key][2])
                    while (fechaIni <= fechaFin) {
                        const fechaFormateada = fechaIni.toISOString().split('T')[0]; // Formatea como 'YYYY-MM-DD'
                        this.fechasNoLaborales.push(fechaFormateada)
                        fechaIni.setDate(fechaIni.getDate() + 1) // Incrementar en un día
                    }
                }
            }
            const respHorariosGen =  await axios.get(`${GLOBAL_APISERVER}/private/golfhub/horarios-generales/obtener/`)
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
        async obtenerHorasEntrada() {
            // const now = new Date();
            const dias = {0: 'lunes', 1: 'martes', 2: 'miércoles', 3: 'jueves', 4: 'viernes', 5: 'sábado', 6: 'domingo'}
            const horEsp = this.horEsp
            const horGen = this.horGen
            const fechaActual = moment(new Date()).format('YYYY-MM-DD')
            const horaActual = new Date().getHours()
            // const horaActual = 19
            const fechaSelected = moment(this.reservacion.FECHA).format('YYYY-MM-DD')
            const diaSelected = new Date(fechaSelected).getDay()
            
            for (const key in horGen) {
                if (dias[diaSelected] === horGen[key][1]) {
                    this.horas_entrada = []
                    const horaIni = parseInt([horGen[key][2].split(':')][0])
                    const horaFin = parseInt([horGen[key][3].split(':')][0])
                    // console.log('Ran Hors Gen:', horaIni, horaFin)
                    if (fechaActual === fechaSelected) {
                        for (let i = horaActual + 1; i < horaFin + 1; i++) {
                            this.horas_entrada.push(`${i.toString().padStart(2, '0')}:00:00`)
                        }
                        if (horaActual >= horaFin && fechaActual === fechaSelected) {
                            // Asignar la fecha siguiente
                            const tomorrow = new Date()
                            tomorrow.setDate(tomorrow.getDate() + 1)
                            this.reservacion.FECHA = moment(tomorrow).format('YYYY-MM-DD')
        
                            // Actualizar el datepicker
                            const newStringDate = moment(tomorrow).format('DD/MM/YYYY')
                            $('#fecha_reserva').datepicker('setDate', newStringDate)
                        }
                    } else if (fechaSelected > fechaActual) {
                        for (let i = horaIni; i < horaFin + 1; i++) {
                            this.horas_entrada.push(`${i.toString().padStart(2, '0')}:00:00`)
                        }
                    }
                    this.reservacion.HORA_ENTRADA = this.horas_entrada[0];
                }
            }
            for (const key in horEsp) {
                const fechaIni = horEsp[key][1]
                const fechaFin = horEsp[key][2]
                if (moment(fechaSelected).isBetween(fechaIni, fechaFin, null, '[]')) {
                    this.horas_entrada = []
                    const horaIni = parseInt([horEsp[key][3].split(':')][0])
                    const horaFin = parseInt([horEsp[key][4].split(':')][0])
                    // console.log('Ran Hors Esp:', horaIni, horaFin)
                    if (fechaActual === fechaSelected) {
                        for (let i = horaActual + 1; i < horaFin + 1; i++) {
                            this.horas_entrada.push(`${i.toString().padStart(2, '0')}:00:00`)
                        }
                        if (horaActual >= horaFin && fechaActual === fechaSelected) {
                            // Asignar la fecha siguiente
                            const tomorrow = new Date()
                            tomorrow.setDate(tomorrow.getDate() + 1)
                            this.reservacion.FECHA = moment(tomorrow).format('YYYY-MM-DD')
        
                            // Actualizar el datepicker
                            const newStringDate = moment(tomorrow).format('DD/MM/YYYY')
                            $('#fecha_reserva').datepicker('setDate', newStringDate)
                        }
                    } else if (fechaSelected > fechaActual) {
                        for (let i = horaIni; i < horaFin + 1; i++) {
                            this.horas_entrada.push(`${i.toString().padStart(2, '0')}:00:00`)
                        }
                    }
                    this.reservacion.HORA_ENTRADA = this.horas_entrada[0];
                }
            }
            this.horas_ocupadas = []
            // Si la zona es 'simulador' o 'mini-golf', filtrar las horas ocupadas
            if (this.reservacion.ZONA === 'simulador' || this.reservacion.ZONA === 'mini-golf') {
                const reservaciones = await this.obtenerReservacionesPagadas(fechaSelected, this.reservacion.ZONA)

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
                this.horas_ocupadas = horasOcupadas
                // console.log('This', this.horas_ocupadas)
                this.horas_entrada = this.horas_entrada.filter(hora => !horasOcupadas.includes(hora))
            }
            this.reservacion.HORA_ENTRADA = this.horas_entrada[0]
        },
        obtenerHorasSalida() {
            // const now = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"));
            const dias = {0: 'lunes', 1: 'martes', 2: 'miércoles', 3: 'jueves', 4: 'viernes', 5: 'sábado', 6: 'domingo'}
            const horEsp = this.horEsp
            const horGen = this.horGen
            const fechaSelected = moment(this.reservacion.FECHA).format('YYYY-MM-DD')
            const diaSelected = new Date(fechaSelected).getDay()
            const horaSelected = this.reservacion.HORA_ENTRADA

            this.horas_salida = []

            let fechaEntontrada = {estado: false, horario: []}
            
            for (const key in horGen) {
                if (dias[diaSelected] === horGen[key][1]) {
                    // console.log('Horario Gen')
                    fechaEntontrada = {estado: true, horario: [dias[diaSelected], horGen[key][4]]}
                    break
                }
            }

            for (const key in horEsp) {
                const fechaIni = horEsp[key][1]
                const fechaFin = horEsp[key][2]
                if (moment(fechaSelected).isBetween(fechaIni, fechaFin, null, '[]')) {
                    fechaEntontrada = {estado: true, horario: [fechaSelected, horEsp[key][5]]}
                    break
                }
            }

            if (this.reservacion.ZONA === 'driving zone' || this.reservacion.ZONA === 'mini golf') {
                let horaIni = parseInt(horaSelected.split(':')[0])
                let horaSalida = horaSelected.split(':')
                if (fechaEntontrada['estado']) {
                    for (let i = 0; i < 2; i++) {
                        horaSalida[0] = (horaIni += 1).toString().padStart(2, '0')
                        this.horas_salida.push(horaSalida.join(':'))
                        if (horaSalida.join(':') == fechaEntontrada['horario'][1]) {
                            break
                        } else if (this.horas_ocupadas.includes(horaSalida.join(':'))) {
                            break
                        }
                    }
                }
            } else if (this.reservacion.ZONA === 'simulador') {
                let horaIni = parseInt(horaSelected.split(':')[0])
                let horaSalida = horaSelected.split(':')
                if (fechaEntontrada['estado']) {
                    for (let i = 0; i < 3; i++) {
                        horaSalida[0] = (horaIni += 1).toString().padStart(2, '0')
                        this.horas_salida.push(horaSalida.join(':'))
                        if (horaSalida.join(':') == fechaEntontrada['horario'][1]) {
                            break
                        } else if (this.horas_ocupadas.includes(horaSalida.join(':'))) {
                            break
                        }
                    }
                }    
            }

            this.reservacion.HORA_SALIDA = this.horas_salida[0]
        },
        async getConfiguraciones() {
            const respConfig = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/configuraciones/`);
            if (respConfig.data.response !== 'success') return;

            const data = respConfig.data.data;
            this.configuraciones = data.map(config => {
                return { ...config, STATUS: 'db' };
            });
        },
        async obtenerPisos() {
            const respPisos = await axios.get(GLOBAL_APISERVER + "/private/golfhub/pisos/")
            if (respPisos.data.response === "error") {
                this.pisos = [];
                return;
            }
            this.pisos = respPisos.data.data;
        },
        async obtenerBahias() {
            const respBahias = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/bahias/reservacion/`);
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
            //this.flag_maximo_reservaciones = reservaciones.length >= 5;
            const checkins = await this.obtenerCheckIns(dateString);
            this.bahias_reservadas = [];
            this.bahias_reservadas.push(...reservaciones, ...checkins);
            this.getStatusBahias();
            await this.verificarCruce();
        },
        async obtenerReservaciones(dateString) {
            const reservasByDate = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservaciones/bydate/alt/?fecha=${dateString}`);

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
                let resisCheckOut = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservacion/hascheckout/byBahia/`, { params });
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
            const checkinsByDate = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/checkins/bydate/?fecha=${dateString}`);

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
                let resisCheckOutCheckIn = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/checkin/hascheckout/byBahia/`, { params });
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
            this.reservacion.BAHIAS.forEach(bahia => {
                if (bahias_ocupadas.indexOf(bahia.ID) === -1) return;
                flag_ocupada = true;
                bahia.ID = '';
            });
            if (flag_ocupada) {
                await this.showAlert({
                    icon: 'info',
                    title: 'Cruce de horarios',
                    text: 'Algunas bahias seleccionadas no están disponibles para el horario establecido'
                });
            }
        },
        filterBahiasPorPiso(nombrePiso = '') {
            const piso = this.pisos.find(piso => piso.NOMBRE === nombrePiso);
            if (!piso) return [];
            let bahias = this.bahias.filter(bahia => bahia.ID_PISO === piso.ID);
            bahias = bahias.filter(bahia => bahia.PUBLICA === '1');
            bahias = bahias.filter(bahia => bahia.status !== 'ocupada');
            return bahias;
        },
        filterPisos(idxBahia) {
            let pisos = [];
            if (this.reservacion.ZONA === 'simulador') {
                pisos = this.pisos.filter(piso => piso.NOMBRE.startsWith('Simulador'));
                this.reservacion.BAHIAS[idxBahia].PISO = pisos[0].NOMBRE;
            }else if (this.reservacion.ZONA === 'mini golf') {
                pisos = this.pisos.filter(piso => piso.NOMBRE.startsWith('Mini golf'));
                this.reservacion.BAHIAS[idxBahia].PISO = pisos[0].NOMBRE;
            } else {
                pisos = this.pisos.filter(piso => piso.NOMBRE.startsWith('Piso'));
            }
            return pisos;
        },
        agregarBahia() {
            if (this.reservacion.BAHIAS.length >= 2) return;
            this.reservacion.BAHIAS.push({
                ID: "", NOMBRE: "", PISO: "", JUGADORES: 1, PRECIO: "",
                COSTO_EXTRA: "", TIPO: "", CLIENTES: [], SUBTOTAL: 0
            }
            );
        },
        eliminarBahia(idx) {
            if (this.reservacion.BAHIAS.length === 1) return;
            this.reservacion.BAHIAS.splice(idx, 1);
        },
        estaAgregada(bahiaId, idxBahiaAgregada) {
            const agregadaIdx = this.reservacion.BAHIAS.findIndex((bahiaAgregada, idx) => bahiaAgregada.ID === bahiaId && idx !== idxBahiaAgregada);
            return agregadaIdx >= 0;
        },
        async buscarCliente() {
            this.search_cliente_error = false;
            this.cliente_buscado = { ID: '', NOMBRE: '', EMAIL: '' };
            $("#modal-buscar-usuario").modal("show");
        },
        elegirCliente( clienteElegido ){
            this.cliente.ID = clienteElegido.ID;
            this.cliente.NOMBRE = clienteElegido.NOMBRE;
            this.cliente.EMAIL = clienteElegido.EMAIL;
            this.cliente.WHATSAPP = clienteElegido.WHATSAPP;

            this.cliente_buscado = { ID: '', NOMBRE: '', EMAIL: '' };
            $('#modal-buscar-usuario').modal('hide');
        },
        asignarKey(bahia, tiempo) {

            const zona = this.reservacion.ZONA?.[0] || '';
            const jugadores = bahia.JUGADORES <= 0 ? 1 : bahia.JUGADORES;
            const tiempoHoras = tiempo.horas;

            // === Obtener código de día y horario según FECHA y HORA_ENTRADA ingresadas ===
            const obtenerCodigoDiaHorario = () => {
                const [h, m] = this.reservacion.HORA_ENTRADA.split(':').map(Number);
                const fechaCompleta = new Date(`${this.reservacion.FECHA}T${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:00`);

                const diaSemana = fechaCompleta.getDay(); // 0 = domingo, ..., 6 = sábado
                const horaInicio = fechaCompleta.getHours();
                const horaFinal = horaInicio + tiempoHoras;

                const codigoDia = (diaSemana >= 2 && diaSemana <= 4) ? 'D1' : 'D2';

                const bloques = codigoDia === 'D2'
                    ? [{ code: 'H4', start: 7, end: 22 }]
                    : [
                        { code: 'H1', start: 7, end: 10 },
                        { code: 'H2', start: 10, end: 15 },
                        { code: 'H3', start: 15, end: 22 }
                    ];

                for (const bloque of bloques) {
                    const choca = horaInicio < bloque.end && horaFinal > bloque.start;
                    if (choca) return `${codigoDia}${bloque.code}`;
                }

                return `${codigoDia}HX`;
            };

            const sufijoDH = obtenerCodigoDiaHorario();

            // === MINI GOLF: sin sufijo DH ===
            if (this.reservacion.ZONA === 'mini golf') {
                const keyConJugadores = `Z${zona}-T${tiempoHoras}-J${jugadores}-C`;
                const keySinJugadores = `Z${zona}-T${this.reservacion.HOYOS}-J1-C`;
                const existingKey = this.configuraciones.some(c => c.KEY === keyConJugadores);
                return existingKey ? keyConJugadores : keySinJugadores;
            }

            // === SIMULADOR: sin sufijo DH ===
            if (this.reservacion.ZONA === 'simulador') {
                const keyConJugadores = `Z${zona}-T${tiempoHoras}-J${jugadores}-C`;
                const keySinJugadores = `Z${zona}-T${tiempoHoras}-J0-C`;
                const existingKey = this.configuraciones.some(c => c.KEY === keyConJugadores);
                return existingKey ? keyConJugadores : keySinJugadores;
            }

            // === HOYOS ===
            if (this.reservacion.HOYOS === '18') {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C18-${sufijoDH}`;
            }

            if (this.reservacion.HOYOS === '9') {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C-${sufijoDH}`;
            }

            // === Un solo jugador (puede usar tipo de bahía si lo hay) ===
            if (jugadores === 1) {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C${bahia.TIPO?.[0] || ''}-${sufijoDH}`;
            }

            // === Caso por defecto ===
            return `Z${zona}-T${tiempoHoras}-J${jugadores}-C-${sufijoDH}`;

        },
        validarTiempo() {
            const HORA_ENTRADA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`.replace(/-/g, "/"));
            const HORA_SALIDA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`.replace(/-/g, "/"));
            const diferenciaTiempo = HORA_SALIDA - HORA_ENTRADA;
            const horas = diferenciaTiempo / 3600000;
            const tiempoExtra = (diferenciaTiempo - (horas * 3600000)) / 900000;
            return { horas, tiempoExtra };
        },
        asignarConfiguracion(bahia) {
            const tiempo = this.validarTiempo();
            const key = this.asignarKey(bahia, tiempo);
            let configuracion = this.configuraciones.find(config => config.KEY === key);
            if (!configuracion) {
                const newBahia = { ...bahia };
                newBahia.JUGADORES = 0;
                const newKey = this.asignarKey(newBahia, tiempo);
                configuracion = this.configuraciones.find(config => config.KEY === newKey);
            }
            return { configuracion, tiempo };
        },
        formatBahias() {
            let bahias_reservadas = this.reservacion.BAHIAS || [];
            
            bahias_reservadas = bahias_reservadas.map(bahia_reservada => {
                const bahiaAux = this.bahias.find(bahia => bahia.ID === bahia_reservada.ID);
                const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);
        
                const clientesAux = (bahia_reservada.CLIENTES || []).map(cliente => {
                    return {
                        ID: cliente.ID,
                        NOMBRE: cliente.NOMBRE,
                        EMAIL: cliente.EMAIL,
                    };
                });
                
                const serviciosAux = (bahia_reservada.SERVICIOS || []).map(servicio => ({
                    "ID SERVICIO": servicio.ID,
                    NOMBRE: servicio.NOMBRE,
                    COSTO: servicio.PRECIO_ADICIONAL
                }));
                
                return {
                    ID: bahia_reservada.ID,
                    NOMBRE: bahiaAux.NOMBRE,
                    PISO: pisoAux.NOMBRE,
                    JUGADORES: bahia_reservada.JUGADORES,
                    PRECIO: bahia_reservada.PRECIO,
                    TIPO: bahia_reservada.JUGADORES > 1 ? '' : bahia_reservada.TIPO,
                    CLIENTES: clientesAux,
                    SERVICIOS: serviciosAux,
                }
            });;
            return bahias_reservadas;
        },
        formatPlayerSummary(bahias) {
            // Return a summary of players 
            return bahias
                .map(b => `${b.JUGADORES}`)
                .join(', ');
        },      
        async sendEmailReserva(id_reservacion) {
            // Group services by ID
            const groupedServices = {};

            this.reservacion.BAHIAS.forEach(bahia => {
                if (Array.isArray(bahia.SERVICIOS)) {
                    bahia.SERVICIOS.forEach(service => {
                        const id = service.ID || service.id;
                        const name = service.NOMBRE || service.nombre;
                        const price = parseFloat(service.PRECIO_ADICIONAL || service.precio) || 0;

                        if (groupedServices[id]) {
                            groupedServices[id].precio += price;
                        } else {
                            groupedServices[id] = { nombre: name, precio: price };
                        }
                    });
                }
            });

            // Grouped service names to display in email
            const serviceNames = Object.values(groupedServices)
                .map(service => service.nombre)
                .join(', ');

            // Total sum of services
            const totalServices = Object.values(groupedServices)
                .reduce((acc, service) => acc + service.precio, 0);

            // Calculate subtotal and total
            const totalReservation = parseFloat(this.reservacion.TOTAL) || 0;
            const subtotal = totalReservation - totalServices;

            // Currency, date, and time formatters
            const formatCurrency = value => `$${Math.round(value).toLocaleString("es-MX")} MXN`;
            const formatDate = dateStr => {
                const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

                const [yyyy, mm, dd] = dateStr.split('-').map(Number);
                const date = new Date(yyyy, mm - 1, dd);

                if (isNaN(date.getTime())) {
                    console.warn("Fecha inválida:", dateStr);
                    return dateStr;
                }

                const diaNombre = dias[date.getDay()];
                const mesNombre = meses[date.getMonth()];

                return `${diaNombre} ${String(dd).padStart(2, '0')} de ${mesNombre}, ${yyyy}`;
            };
            
            const formatTime = timeStr => {
                const [hourStr, minute] = timeStr.split(":");
                const hour = parseInt(hourStr, 10);
                const ampm = hour >= 12 ? "pm" : "am";
                const hour12 = hour % 12 === 0 ? 12 : hour % 12;
                return `${hour12}:${minute} ${ampm}`;
            };

            // Bay name formatter (only if numers "driving zone")
            const formatBahiaNames = (names) => {
                if (this.reservacion.ZONA === 'driving zone') {
                    return names.map(name => name.replace(/\D/g, '')).join(', ');
                }
                return names.join(', ');
            };

            // GET bay names from ID
            const bahiaNames = this.reservacion.BAHIAS.map(b => {
                const match = this.bahias.find(x => x.ID === b.ID);
                return match ? match.NOMBRE : '';
            }).filter(Boolean);

            // GET resume of players
            const playerSummary = this.formatPlayerSummary(this.reservacion.BAHIAS);

            // Email template selection based on addittional services
            const templateId = 7084954;

            let tablaHTML = `
                <table border="1" cellpadding="6" cellspacing="0" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif;">
                    <thead style="background-color: #f2f2f2;">
                        <tr>
                            <th>Bahía</th>
                            <th>Jugadores</th>
                            <th>Servicio adicional</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            let totalCalculado = 0;

            this.reservacion.BAHIAS.forEach((bahia, index) => {
                const idBahia = bahia.ID;
                const nombreBahia = this.bahias.find(b => b.ID === idBahia)?.NOMBRE || `ND-${index + 1}`;
                const displayZona = /^bahía\s*/i.test(nombreBahia) ? nombreBahia.replace(/^bahía\s*/i, '') : nombreBahia;
                const numLimpio = parseInt(displayZona.replace(/\D/g, '')) || 0;
                const jugadores = bahia.JUGADORES || 0;

                let servicios = [];

                if (numLimpio >= 1 && numLimpio <= 12) {
                    servicios = [{ nombre: "Toptracer", precio: 30.00 }];
                }

                const servicioDesc = servicios.length > 0
                    ? servicios.map(s => s.nombre).join(", ")
                    : "Sin servicio adicional";

                const totalServicios = servicios.reduce((sum, s) => sum + s.precio, 0);
                const precioBahia = parseFloat(bahia.PRECIO) || 0;
                const totalBahia = precioBahia + totalServicios;

                totalCalculado += totalBahia;

                tablaHTML += `
                    <tr>
                        <td>${displayZona}</td>
                        <td>${jugadores}</td>
                        <td>${servicioDesc}</td>
                        <td>${formatCurrency(totalBahia)}</td>
                    </tr>
                `;
            });

            tablaHTML += `
                    <tr style="font-weight: bold; background-color: #e6e6e6;">
                        <td colspan="3" style="text-align: right;">Total</td>
                        <td>${formatCurrency(totalReservation)}</td>
                    </tr>
                </tbody>
            </table>
            `;

            // Data to be send by email
            const postData = {
                name: this.cliente.NOMBRE,
                id_compra: id_reservacion, 
                fecha: formatDate(this.reservacion.FECHA),
                hora_entrada: formatTime(this.reservacion.HORA_ENTRADA),
                hora_salida: formatTime(this.reservacion.HORA_SALIDA),
                cliente: this.cliente.NOMBRE,
                zona: bahiaNames.length > 1 ? "Bahías" : "Bahía",
                bahias: formatBahiaNames(bahiaNames),
                zona2: bahiaNames.length > 1 ? "bahías" : "bahía",
                subtotal: formatCurrency(subtotal),
                nombre_servicio: serviceNames,
                jugadores: playerSummary,
                precio: formatCurrency(totalServices),
                tabla: tablaHTML,
                total: formatCurrency(totalReservation),
                templateId: templateId,
                subject: 'Detalles de tu reservación'
            };

            console.log('Datos del correo:', postData);

            // Additional emails
            const correosAdicionales = [
                this.cliente.EMAIL,
                'tanya.gonzalez@clevercloud.mx',
                'its@jesssm.me'
            ];

            // Sending emails
            for (const email of correosAdicionales) {
                try {
                    const response = await axios.post(
                        `${GLOBAL_APISERVER}/private/golfhub/checkin/email/?correo=${email}`,
                        postData
                    );
                } catch (error) {
                    await Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: `No se pudo enviar el correo a ${email}`,
                        confirmButtonText: 'Aceptar'
                    });
                }
            }
        },
        async crearReservacion() {

            try {
                // Customer validation, ensure client ID is present
                if (this.cliente.ID === '') {
                    await this.showAlert({ icon: 'info', title: 'Faltan datos del cliente', text: 'Por favor ingresa los datos del cliente.' });
                    return;
                }

                // Bay validation
                // Validate all required bay fields are filled out depending zone type
                let flagBahia = false;
                if (this.reservacion.ZONA === 'driving zone') {
                    this.reservacion.BAHIAS.forEach(bahia => {
                        if (bahia.JUGADORES === 1) {
                            if (bahia.PISO === '' || bahia.ID === '' || bahia.TIPO === '') {
                                flagBahia = true;
                            }
                        } else {
                            if (bahia.PISO === '' || bahia.ID === '') {
                                flagBahia = true;
                            }
                        }
                    });
                } else if (this.reservacion.ZONA === 'simulador') {
                    this.reservacion.BAHIAS.forEach(bahia => {
                        if (bahia.PISO === '' || bahia.ID === '') {
                            flagBahia = true;
                        }
                    });
                }

                if (flagBahia) {
                    await this.showAlert({ icon: 'info', title: 'Falta seleccionar piso, bahía o categoría', text: 'Por favor selecciona un piso, una bahía y una categoría.' });
                    return;
                }

                // Format bay data
                const bahias_format = this.formatBahias();

                const post_data = {
                    ID_CLIENTE: this.cliente.ID,
                    ZONA: this.reservacion.ZONA,
                    TOTAL: this.reservacion.TOTAL,
                    FECHA: this.reservacion.FECHA,
                    HORA_ENTRADA: this.reservacion.HORA_ENTRADA,
                    HORA_SALIDA: this.reservacion.HORA_SALIDA,
                    BAHIAS: JSON.stringify(bahias_format),
                };

                // Sending reservation to API
                const respPayment = await axios.post(
                    GLOBAL_APISERVER + "/private/golfhub/reservacion/alt/", 
                    post_data
                );
                
            // Extraer JSON dentro del string recibido en respPayment.data
            const rawData = respPayment.data;
            const jsonStart = rawData.indexOf('{');

            if (jsonStart === -1) {
                await this.showAlert({
                    icon: 'error',
                    title: 'Error',
                    text: 'Respuesta del servidor no contiene datos válidos.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            const jsonString = rawData.substring(jsonStart);

            let parsedData;
            try {
                parsedData = JSON.parse(jsonString);
            } catch (err) {
                await this.showAlert({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo interpretar la respuesta del servidor.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            if (parsedData.response === 'error' || !parsedData.id) {
                await this.showAlert({
                    icon: 'warning',
                    title: 'Error',
                    text: parsedData.message || 'No se pudo crear la reservación.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            const idReservation = parsedData.id;

            await this.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Se creó la reservación.' });

            await this.sendEmailReserva(idReservation);

                // Cleaning form
                this.reservacion.ZONA = 'driving zone';
                this.reservacion.FECHA = '';
                this.reservacion.HORA_ENTRADA = '';
                this.reservacion.HORA_SALIDA = '';
                this.reservacion.BAHIAS = [];
                this.reservacion.TOTAL = 0;
                this.cliente.ID = '';
                this.cliente.EMAIL = '';
                this.cliente.NOMBRE = '';
                this.cliente.WHATSAPP = '';
                this.formatInputs();
                await this.obtenerHorasEntrada();
                this.obtenerHorasSalida();
                this.agregarBahia();

            } catch (error) {
                // Show user error alert if something goes wrong
                await this.showAlert({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error al crear la reservación',
                    confirmButtonText: 'Aceptar'
                });
            }


        },
        async showAlert(opts) {
            await Swal.fire(opts);
        },
        async obtServiAdicionales({ id_bahia, bahiaReservacion }) {
            //console.log("ID de la bahía que se está enviando:", id_bahia);
            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/servicios-adicionales/${id_bahia}`);
        
                //console.log("Respuesta de la API:", response.data); 
        
                if (response.data && Array.isArray(response.data.data)) {
                    this.$set(bahiaReservacion, 'SERVICIOS_DISPONIBLES', response.data.data);
                    //console.log("Servicios adicionales asignados a la bahía:", bahiaReservacion.SERVICIOS_DISPONIBLES);
                } else {
                    //console.error("No se encontraron servicios adicionales para la bahía seleccionada.", id_bahia);
                    this.$set(bahiaReservacion, 'SERVICIOS_DISPONIBLES', []);
                }
            } catch (error) {
                //console.error("Error al obtener los servicios adicionales:", error);
                this.$set(bahiaReservacion, 'SERVICIOS_DISPONIBLES', []);
            }
        },
        estaSeleccionado(bahia, servicio) {
            return Array.isArray(bahia.SERVICIOS) && 
                   bahia.SERVICIOS.some(s => s.ID === servicio.ID);
        },
        toggleServicio(bahia, servicio) {
            if (!Array.isArray(bahia.SERVICIOS)) {
                Vue.set(bahia, 'SERVICIOS', []);
            }
    
            const index = bahia.SERVICIOS.findIndex(s => s.ID === servicio.ID);
            if (index === -1) {
                bahia.SERVICIOS.push(servicio);
            } else {
                bahia.SERVICIOS.splice(index, 1);
            }
        },
        handleBahiaChange(index) {
            //console.log('ID de la bahía seleccionada:', this.reservacion.BAHIAS[index].ID);
            
            const idSeleccionada = this.reservacion.BAHIAS[index].ID;
        
            if (!idSeleccionada) {
                //console.error('ID de la bahía no está definido correctamente.');
                return;
            }
        
            const bahiaSeleccionada = this.bahias.find(bahia => bahia.ID === idSeleccionada);
            if (bahiaSeleccionada) {
                //console.log('Bahía seleccionada:', bahiaSeleccionada.NOMBRE);
                this.bahiaNombre = bahiaSeleccionada.NOMBRE;
                
                this.obtServiAdicionales({ id_bahia: idSeleccionada, bahiaReservacion: this.reservacion.BAHIAS[index] });
            } else {
                //console.log('No se encontró la bahía seleccionada');
            }
        }
    }
});
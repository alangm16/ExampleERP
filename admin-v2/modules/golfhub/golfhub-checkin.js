axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {

        reservacion: {
            ZONA: 'driving zone',
            FECHA: '',
            HORA_ENTRADA: '',
            HORA_SALIDA: '',
            TIPO_PAGO: 'efectivo',
            TIPO_TARJETA: '',
            BAUCHER: '',
            MONTO: '',
            CAMBIO: 0,
            BAHIAS: [],
            SERVICIOS_ADICIONALES: [],
            HOYOS: '',
            TOTAL: 0,
            CONCEPTO: ''
        },
        cliente: {
            ID: '',
            EMAIL: '',
            NOMBRE: '',
            WHATSAPP: '',
        },
        format_date: '',
        pisos: [],
        bahias: [],
        bahias_reservadas: [],
        servicios_adicionales: [],
        servicios_seleccionados: [],
        bahias_disponibles: [],
        cliente_buscado: { ID: '', NOMBRE: '', EMAIL: '', TERM: '' },
        cliente_point: {},
        clientes_encontrados: [],
        search_cliente_error: false,
        search_cliente_message: '',
        loading_cliente: false,
        horas_error: false,
        horas_entrada: [],
        horas_salida: [],
        data_checkin: {tipo: '', ID: '', inputDisabled: false},
        editar_bahias: true,
        configuraciones: [],
        Hoyos: [
            {text: '9 hoyos', value: '9'},
            {text: '18 hoyos', value: '18'},
      ],
      fueraDeHorario: false,
      alertaHorario: '',
      banderaPrepago: false,
      usuarioPrepago: '',
      hash: '',
      hashbandera: false,
      horas_entrada_miniGolf : [],
    },
    watch: {
        reservacion: {
            async handler(){
                this.format_date = this.formatDate();
                this.getStatusBahias();
                let flag_ocupada = false;

                $(function () {
                    $('[data-toggle="tooltip"]').tooltip()
                })

                const bahias_ocupadas = this.bahias.filter(bahia => bahia.status === 'ocupada').map(bahia => bahia.ID);
                // console.log(bahias_ocupadas);
                this.reservacion.BAHIAS.forEach(bahia => {
                    if(bahia.JUGADORES > 1)
                    {
                        bahia.TIPO = "";
                    };
                    if(bahias_ocupadas.indexOf(bahia.ID) === -1) return;
                    flag_ocupada = true;
                    bahia.ID = '';
                });
                if(flag_ocupada) {
                    await this.showAlert({
                        icon: 'info',
                        title: 'Cruce de horarios',
                        text: 'Algunas bahias seleccionadas no están disponibles para el horario establecido'
                    });
                }
            },
            deep: true
        },
        'reservacion.HORA_ENTRADA': {
            handler() {
                const inputDisabled = this.data_checkin.inputDisabled;
                if(inputDisabled) return;

                const now = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`)
                this.reservacion.HORA_SALIDA = moment(now).add(1, 'hours').format('HH:mm:00');
                this.horas_salida = this.getAddHours( this.reservacion.HORA_SALIDA, 2, false );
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
        'reservacion.ZONA': {
            handler(value) {
                const now = new Date();
                console.log(`La zona es ${value}`);
                if(value === 'mini golf'){
                    this.reservacion.HORA_SALIDA = moment(now).add(1, 'hours').format('HH:mm:00');
                }
               
                if (!this.editar_bahias) {
                    this.editar_bahias = true;
                    return;
                }
                this.reservacion.BAHIAS = this.reservacion.BAHIAS.map(bahia => {
                 
                   //bahia.ID = '';
                   //bahia.PISO = '';
                    if(value == 'simulador') {
                        bahia.TIPO = '';
                        console.log(`bahia.TIPO de ${value} es: ${bahia.TIPO}`)
                    }
                    if(value == 'mini golf'){
                        bahia.TIPO = '';
                        console.log(`bahia.TIPO de ${value} es: ${bahia.TIPO}`)
                    }
                    return bahia;
                });
            }
        },
        hash(hashmodal) {
            if (hashmodal.length === 8) {
                this.scanearCodigo(hashmodal);
                $('#modal-hash-tarjeta').modal('hide');
            }
        },
        'reservacion.HOYOS' : {
            handler(value){
                this.reservacion.HORA_SALIDA = moment(this.reservacion.HORA_ENTRADA, 'HH:mm:ss').add(value, 'hours').format('HH:mm:ss');
            }
        }
    },
    computed: {
        precio_total() {
            let total = 0;
            this.reservacion.BAHIAS.forEach( bahia_reservada => {
                const config = this.asignarConfiguracion(bahia_reservada);
                if(!bahia_reservada.ID || !config.configuracion) {
                    total += 0;
                } else {
                    if(this.banderaPrepago != false){
                        total = 0
                    } else {
                        const pisoAux = this.pisos.find(piso => piso.NOMBRE == bahia_reservada.PISO);
                        const totalPiso = Number(pisoAux?.COSTO_EXTRA) || 0;   // 0 si pisoAux es undefined
                        const totalConfig = Number(config.configuracion.PRECIO) + config.tiempo.tiempoExtra * Number(config.configuracion.EXTRA);
                        const horas  = config.tiempo.horas || 0;
                        const extras = Array.isArray(bahia_reservada.SERVICIOS)
                    ? bahia_reservada.SERVICIOS.reduce(
                        (ac, s) => ac + (Number(s.PRECIO_ADICIONAL) || 0) * horas, 
                        0
                        )
                    : 0;
                        bahia_reservada.PRECIO = totalConfig;
                        total += totalConfig + totalPiso + extras;
                        // const bahiaAux = this.bahias.find( bahia => bahia.ID === bahia_reservada.ID );
                        // total += parseFloat(bahiaAux.PRECIO) + parseFloat(pisoAux.COSTO_EXTRA);
                    }
                }
            });
            this.reservacion.TOTAL = total;
            return total;
        },
        dataBahias() {
            const horasReserva = this.validarTiempo().horas || 0;
            return this.reservacion.BAHIAS.map( bahia_reservada => {
                if(!bahia_reservada.ID){
                    return {
                        NOMBRE: '',
                        JUGADORES: bahia_reservada.JUGADORES,
                        PRECIO: '',
                        EXTRA: '',  
                        SERVICIOS_SELECCIONADOS: [],
                        SUBTOTAL: 0
                    };
                } 
                const bahiaAux = this.bahias.find(bahia => bahia.ID == bahia_reservada.ID);
               //console.log("this.pisos);
                const pisoAux = this.pisos.find( piso => piso.NOMBRE == bahia_reservada.PISO );
                const extras = Array.isArray(bahia_reservada.SERVICIOS)
                    ? bahia_reservada.SERVICIOS
                        .reduce((ac, s) => ac + Number(s.PRECIO_ADICIONAL) * horasReserva, 0)
                    : 0;
                //console.log(pisoAux);
                const subtotal = this.banderaPrepago
                ? 0
                : Number(bahia_reservada.PRECIO)      
                    + extras                             
                    + Number(pisoAux.COSTO_EXTRA);        
                return {
                    NOMBRE: bahiaAux.NOMBRE,
                    JUGADORES: bahia_reservada.JUGADORES,
                    PRECIO: bahia_reservada.PRECIO,
                    EXTRA: pisoAux.COSTO_EXTRA,
                    SERVICIOS_SELECCIONADOS: bahia_reservada.SERVICIOS || [],
                    //SUBTOTAL: parseFloat(bahia_reservada.PRECIO) + parseFloat(pisoAux.COSTO_EXTRA),
                    SUBTOTAL: subtotal,
                };
            });
        },
    },
    mounted: async function () {
        const now = new Date();
        const dateString = this.obtenerFecha();
        this.reservacion.FECHA = moment(now).format('YYYY-MM-DD');
        this.reservacion.HORA_ENTRADA = moment(now).format('HH:mm:00');
        if(this.reservacion.ZONA === 'mini golf'){
            this.reservacion.HORA_SALIDA = moment(now).add(1, 'hours').format('HH:mm:00');
        }
        

        // verificar horas de entrada
        this.horas_entrada = this.getAddHours( this.reservacion.HORA_ENTRADA, 5 );
        this.horas_entrada_miniGolf = this.horas_entrada?.slice(1)?.map((h, idx) => {
            const idHour = idx + 1;
            return {
                hora : `${moment.duration(idHour, 'hours').asMinutes()} minutos`,
                value : idHour
            }
        });
        this.horas_salida = this.getAddHours( this.reservacion.HORA_SALIDA, 2, false );

        // Obtener datos de bahias y pisos
        await this.obtenerPisos();
        await this.obtenerBahias();

        // Obtener Horarios Especiales y Generales
        this.obtHorariosEspYGen()

        // preparar reservacion
        this.data_checkin = data_checkin;
        if(this.data_checkin.tipo.length > 0) {
            this.editar_bahias = false;
            await this.obtenerReservaById();
        }
        

        await this.getConfiguraciones();
        await this.obtenerReservaciones(dateString);
        await this.obtenerCheckIns(dateString);
       
        await  this.getStatusBahias();
        if(id_bahia) {
            //agregar bahia por id
            this.agregarBahiabyId(id_bahia);     
        }
        await this.alertaHorarioReservas();
        // WhatsApp

        this.configurarPrecargaMapaBahias();  
    },
    methods: {
        //Visitas Prepagadas
        async obtenerUsuarioByEmailPrepago(email) {
            const respUsuario = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/usuarioprepago/?email=${email}`);
            if (respUsuario.data.response === 'success') {
                this.usuarioPrepago = respUsuario.data.data.ID
                if(respUsuario.data.data.VISITAS >= 1){
                    Swal.fire({
                        allowOutsideClick:false,
                        title: "CUENTAS CON VISITAS DISPONIBLES",
                        text: "Al usar una visita de prepago solo puedes utilizar una bahía",
                        showCancelButton: true,
                        confirmButtonText: "Usar Visita",
                        confirmButtonColor: "#C21825",
                        cancelButtonText: "Cancelar",
                        cancelButtonColor: "#CCC",
                    }).then(async (result) => {
                        if (result.isConfirmed) {
                            if(this.reservacion.BAHIAS.length >= 1){
                                this.reservacion.BAHIAS.splice(0)
                            }
                            this.agregar_bahia();
                            this.banderaPrepago = true;
                            this.reservacion.TIPO_PAGO = 'otro'
                            this.reservacion.OTRO = 'prepago'
                        }
                    });
                }else {
                    await this.showAlert({icon: 'warning', title: 'TUS VISITAS DE PREPAGO SE HAN AGOTADO'})
                    .then(
                        this.reservacion.TIPO_PAGO = '',
                        this.reservacion.OTRO = '',
                        this.cliente.EMAIL= '',
                        this.cliente.NOMBRE= '',
                        this.cliente.WHATSAPP= '',
                    );
                }
            }
        },

        modalScanearCodigo() {
            this.hash = '';
            $('#modal-hash-tarjeta').modal('show');
        },

        async scanearCodigo(hash) {
            try {
                const respHashTarjeta = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/hashtarjeta/?hashusuario=${hash}`);
                const respUsuario = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/usuarioprepago/?email=${respHashTarjeta.data.email}`);
                this.cliente.ID= respHashTarjeta.data.id
                this.cliente.EMAIL= respHashTarjeta.data.email
                this.cliente.NOMBRE= respHashTarjeta.data.nombre
                this.cliente.WHATSAPP= respHashTarjeta.data.whatsapp
                if (respUsuario.data.response === 'success') {
                    this.usuarioPrepago = respUsuario.data.data.ID
                    if(respUsuario.data.data.VISITAS >= 1){
                        this.hashbandera = true
                        if(this.reservacion.BAHIAS.length >= 1){
                            this.reservacion.BAHIAS.splice(0)
                        }
                        this.agregar_bahia();
                        this.banderaPrepago = true;
                        this.reservacion.TIPO_PAGO = 'otro'
                        this.reservacion.OTRO = 'prepago'
                        await this.showAlert({icon: 'success', title: 'PREPAGO DISPONIBLE'})
                    }else {
                        await this.showAlert({icon: 'warning', title: 'TUS VISITAS DE PREPAGO SE HAN AGOTADO'})
                        .then(
                            this.reservacion.TIPO_PAGO = '',
                            this.reservacion.OTRO = '',
                            this.cliente.EMAIL= '',
                            this.cliente.NOMBRE= '',
                            this.cliente.WHATSAPP= '',
                        );
                    }
                } else {
                    await this.showAlert({icon: 'warning', title: 'ERROR CON QR DE TARJETA '});
                }
            } catch (error) {
                console.error('Error con QR de la tarjeta:', error);
            }
        },
        async agregarBahiabyId(id) {
            const bahiaByid = await this.bahias.find(bahia => bahia.ID == id);
            this.reservacion.ZONA = bahiaByid.TIPO_BAHIA;
            const pisoByid = await this.pisos.find(piso => piso.ID == bahiaByid.ID_PISO);
            if (bahiaByid) {
                this.reservacion.BAHIAS.push({
                    ID: bahiaByid.ID,
                    NOMBRE: pisoByid.NOMBRE,
                    PISO: pisoByid.NOMBRE,
                    JUGADORES: 1,
                    PRECIO: bahiaByid.PRECIO,
                    COSTO_EXTRA: 0,
                    TIPO: bahiaByid.TIPO_BAHIA || '',
                    CLIENTES: [{ idx: 1, ID: '', NOMBRE: '', EMAIL: '' }],
                    SERVICIOS: []
                });
                // Obtener servicios adicionales
                const { data } = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/servicios-adicionales/${bahiaByid.ID}`);
                const servicios = data.data || [];
                const bahiaAgregada = this.reservacion.BAHIAS[this.reservacion.BAHIAS.length - 1];
                if (servicios.length > 0) {
                    bahiaAgregada.SERVICIOS = servicios.map(s => ({
                        ID: s.ID,
                        NOMBRE: s.NOMBRE,
                        PRECIO_ADICIONAL: s.PRECIO_ADICIONAL
                    }));
                }
            }
        },
        async obtenerReservaById() {
            let url = `${GLOBAL_APISERVER}/private/golfhub/`;
            if(this.data_checkin.tipo === 'reservacion') {
                url += `reservacion/by_id/?id=${this.data_checkin.ID}`;
            } else if( this.data_checkin.tipo === 'checkin' ) {
                url += `checkin/by_id/?id=${this.data_checkin.ID}`;
            }
            const respReservacion = await axios.get(url);
            if(respReservacion.data.response !== 'success') return;
          //  console.log(respReservacion);
            const data = respReservacion.data.data[0];
            data.BAHIAS = JSON.parse(data.BAHIAS);
            this.reservacion.ZONA = data.ZONA;
            data.BAHIAS.forEach( bahia => {
                let clientes = [];
                if(bahia.CLIENTES.length == 0 ) {
                  
                 for (let i = 0; i < bahia.JUGADORES; i++) {
                     clientes.push({ idx: i+1, ID: '', NOMBRE: '', EMAIL: '' });
                 }
                }else {
                   
                    clientes =  bahia.CLIENTES
                }
               
                const subtotal = parseFloat(bahia.COSTO_EXTRA) + parseFloat(bahia.PRECIO);
                this.reservacion.BAHIAS.push({
                    ID: bahia.ID , NOMBRE: bahia.NOMBRE, PISO: bahia.PISO, JUGADORES: bahia.JUGADORES, SERVICIOS: bahia.SERVICIOS || [], PRECIO: bahia.PRECIO,
                    COSTO_EXTRA:bahia.COSTO_EXTRA, TIPO:bahia.TIPO || '', CLIENTES: clientes,SUBTOTAL: subtotal}
                );
            });

            if(this.data_checkin.tipo === 'checkin'){
                this.reservacion.TIPO_TARJETA = data.TIPO_TARJETA;
                this.reservacion.BAUCHER = data.BAUCHER;
                this.reservacion.MONTO = data.MONTO;
                this.reservacion.CAMBIO = data.CAMBIO;
                this.reservacion.OTRO = data.OTRO;
                this.reservacion.TOTAL = data.TOTAL;
                
            }

            this.reservacion.FECHA = data.FECHA;
            this.reservacion.HORA_ENTRADA = data.HORA_ENTRADA;
            this.reservacion.HORA_SALIDA = data.HORA_SALIDA;
            this.reservacion.TIPO_PAGO = data.TIPO_PAGO || 'mercadopago';
            this.cliente = {
                EMAIL: data.EMAIL,
                NOMBRE: data.NOMBRE,
                WHATSAPP: data.WHATSAPP,
                ID: data.ID_CLIENTE,
            };
            
        },
        async obtenerPisos() {
            const respPisos = await axios.get(GLOBAL_APISERVER + "/private/golfhub/pisos/");
            if(respPisos.data.response === 'success') {
                this.pisos = respPisos.data.data;
            }
            // console.log(this.pisos);
        },
        agregar_bahia() {
            if (this.reservacion.BAHIAS.length >= 4) return;
            let piso;
            if(this.reservacion.ZONA === 'simulador'){
                piso = 'Simuladores';
            }else if(this.reservacion.ZONA === 'mini golf'){
                piso = 'Mini golf';
            }else{
                piso = '';
            }
            this.reservacion.BAHIAS.push({
                ID:"", NOMBRE:"", PISO: piso, JUGADORES: 1, PRECIO: "",
                COSTO_EXTRA:"", TIPO:"", CLIENTES:[{ idx:1, ID: '', NOMBRE: '', EMAIL: '' }],  SERVICIOS: [], SUBTOTAL:90}
            );
            console.log(piso);
        },
        eliminar_bahia(idx) {
            this.reservacion.BAHIAS.splice(idx, 1);
        },
        adminClientes(bahia) {
            const lengthClientes = bahia.JUGADORES;
            while(bahia.CLIENTES.length !== lengthClientes) {
                if(bahia.CLIENTES.length < lengthClientes) {
                    bahia.CLIENTES.push({ idx: bahia.CLIENTES.length + 2, ID: '', NOMBRE: '', EMAIL: '' });
                } else {
                    bahia.CLIENTES.pop();
                }
            }
        },
        obtenerFecha() {
            const now = new Date();
            const dateString = moment(now).format('YYYY-MM-DD')
            return dateString;
        },
        formatDate() {
            const format = new Date(this.reservacion.FECHA.replaceAll("-", "/")).toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' });
            return `${format} de ${moment(this.reservacion.HORA_ENTRADA, 'HH:mm:ss').format('h:mm a')} a ${moment(this.reservacion.HORA_SALIDA, 'HH:mm:ss').format('h:mm a')} horas`;
        },
        async obtenerBahias() {
            const resBahias = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/bahias/`);

            if (!resBahias.data.data) {
                this.bahias = [];
            }
            if(resBahias.data.response === 'success') {
                const data = resBahias.data.data.map(bahia => {
                    let TIPO_BAHIA;
                    if(`${bahia.NOMBRE}`.startsWith('Simulador')){
                            TIPO_BAHIA = 'simulador';
                        }else if(`${bahia.NOMBRE}`.startsWith('Mini golf')){
                            TIPO_BAHIA = 'mini golf';
                        }else{
                            TIPO_BAHIA = 'driving zone';
                        }
                    return {
                        ...bahia,
                        TIPO_BAHIA,
                    }
                });
                this.bahias = data;
                // console.log(this.bahias);
            }
            
        },
        async obtenerReservaciones(dateString) {
            const reservasByDate = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservaciones/bydate/?fecha=${dateString}`);

            if (!reservasByDate.data.data) {
                return [];
            }

            let data = reservasByDate.data.data;

            if(this.data_checkin.tipo === 'reservacion') {
                data = data.filter(checkin => checkin.ID !== this.data_checkin.ID );
            }

            data = data.map(reserva => {
                reserva.HORA_ENTRADA = new Date(`${reserva.FECHA} ${reserva.HORA_ENTRADA}`);
                reserva.HORA_SALIDA = new Date(`${reserva.FECHA} ${reserva.HORA_SALIDA}`);
                reserva.BAHIAS = JSON.parse(reserva.BAHIAS);
                reserva.BAHIAS = reserva.BAHIAS.map(bahia => {
                    return {
                        ID_RESERVA: reserva.ID,
                        ...bahia,
                        HORA_ENTRADA: reserva.HORA_ENTRADA,
                        HORA_SALIDA: reserva.HORA_SALIDA,
                    }
                });
                this.bahias_reservadas.push(...reserva.BAHIAS);
                return reserva;
            });
            let bahiasDisp = [];
            for (let index = 0; index < this.bahias_reservadas.length; index++) {
                let params = {
                    RESERVACION: this.bahias_reservadas[index].ID_RESERVA,
                    BAHIA: this.bahias_reservadas[index].ID
                }
                let resisCheckOut = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservacion/hascheckout/byBahia/`, { params });
                if(resisCheckOut.data.response === 'error') {
                    bahiasDisp.push(this.bahias_reservadas[index].ID)
                }
            }
            let res = this.bahias_reservadas.filter(bahia => {
                return bahiasDisp.includes(bahia.ID);
            });
            this.bahias_reservadas = res;
        },
        calcular_cambio(){
            this.reservacion.CAMBIO =  this.reservacion.MONTO - this.reservacion.TOTAL;
            if(this.reservacion.CAMBIO < 0 ){
                this.reservacion.CAMBIO = 0;       
            }
        },
        resetear(){
            if(this.reservacion.TIPO_PAGO == 'efectivo')
            {
                this.reservacion.TIPO_TARJETA= '';
                this.reservacion.BAUCHER = '';
                this.reservacion.OTRO = '';
            }else if(this.reservacion.TIPO_PAGO == 'tarjeta'){
                this.reservacion.CAMBIO= 0;
                this.reservacion.MONTO= 0;
                this.reservacion.OTRO = '';
            }else{
                this.reservacion.TIPO_TARJETA= '';
                this.reservacion.BAUCHER = '';
                this.reservacion.CAMBIO= 0;
                this.reservacion.MONTO= 0;
            }
        },
        async obtenerCheckIns(dateString) {
            const checkinsByDate = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/checkins/bydate/?fecha=${dateString}`);
            
            if (!checkinsByDate.data.data) {
                return [];
            }

            let data = checkinsByDate.data.data;

            if(this.data_checkin.tipo === 'checkin') {
                data = data.filter(checkin => checkin.ID !== this.data_checkin.ID );
            }

            data = data.map(checkin => {
                checkin.HORA_ENTRADA = new Date(`${checkin.FECHA} ${checkin.HORA_ENTRADA}`);
                checkin.HORA_SALIDA = new Date(`${checkin.FECHA} ${checkin.HORA_SALIDA}`);
                checkin.BAHIAS = JSON.parse(checkin.BAHIAS);
                checkin.BAHIAS = checkin.BAHIAS.map(bahia => {
                    return {
                        ID_CHECKIN: checkin.ID,
                        ...bahia,
                        HORA_ENTRADA: checkin.HORA_ENTRADA,
                        HORA_SALIDA: checkin.HORA_SALIDA,
                    }
                });
                this.bahias_reservadas.push(...checkin.BAHIAS);
                return checkin;
            });
            let bahiasDisp = [];
            for (let index = 0; index < this.bahias_reservadas.length; index++) {
                let params = {
                    CHECKIN: this.bahias_reservadas[index].ID_CHECKIN,
                    BAHIA: this.bahias_reservadas[index].ID
                }
                let resisCheckOutCheckIn = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/checkin/hascheckout/byBahia/`, { params });
                if(resisCheckOutCheckIn.data.response === 'error') {
                    bahiasDisp.push(this.bahias_reservadas[index].ID)
                }
            }
            let res = this.bahias_reservadas.filter(bahia => {
                return bahiasDisp.includes(bahia.ID);
            });
            this.bahias_reservadas = res;
        },
        filtrarBahiasPorZona() {
            let zona = this.reservacion.ZONA;
            let bahias = this.bahias.filter(bahia => bahia.TIPO_BAHIA === zona);
            bahias = bahias.filter( bahia => bahia.status === 'disponible');
            console.log(`Las bahias en "disponible" son ${bahias}`)
            let bahiasOrd = new Array(bahias.length);  
            console.log(`Las bahias en "disponible" en arreglo son ${bahiasOrd}`) 
            bahias.forEach((bahia, index) => {
                bahiasOrd[index] = parseInt(bahia.NOMBRE.match(/\d+/g)[0]);
                // console.log(`Las bahias dentro de el forEach son ${bahiasOrd[index]}`)
            });
            let naturalOrder = (a, b) => a - b;
            bahiasOrd = structuredClone(bahiasOrd).sort(naturalOrder);
            bahias.forEach((bahia) => {
                let posicion = bahiasOrd.indexOf(parseInt(bahia.NOMBRE.match(/\d+/g)[0]));
                bahiasOrd[posicion] = bahia;
            });
            return bahiasOrd;
        },
        cambiarPisoBahia(bahia) {
            const bahiaSeleccionada = this.bahias.find(bahiaS => bahiaS.ID === bahia.ID);
            const piso = this.pisos.find(piso => piso.ID === bahiaSeleccionada.ID_PISO);
            bahia.PISO = piso.NOMBRE || '';
            this.obtenerServiciosAdicionales(bahia.ID);
        },
        async obtenerServiciosAdicionales(idBahia) {
            const { data } = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/servicios-adicionales/${idBahia}`);
            const servicios = data.data || [];
            const b = this.reservacion.BAHIAS.find(bh => bh.ID === idBahia);
            if (b) b.SERVICIOS = servicios;             
        },
        filtrarBahiasPorPiso(nombrePiso) {

            let bahias = [];
            const piso = this.pisos.find(element => element.NOMBRE === nombrePiso);
            if(piso) {
                bahias = this.bahias.filter( bahia => bahia.ID_PISO === piso.ID && bahia.status === 'disponible');
            } else {
                return [];
            }
            return bahias;
        },
        estaAgregada(bahiaId, idxBahiaAgregada) {
            const agregadaIdx = this.reservacion.BAHIAS.findIndex((bahiaAgregada, idx) => bahiaAgregada.ID === bahiaId && idx !== idxBahiaAgregada); 
            return agregadaIdx >= 0;
        },
        getStatusBahias() {
            const HORA_ENTRADA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`);
            const HORA_SALIDA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`);
            console.log("HORA_SALIDA:" + this.reservacion.HORA_SALIDA);
            console.log(HORA_ENTRADA, HORA_SALIDA);
            this.horas_error = HORA_ENTRADA < HORA_SALIDA;

            console.log(this.horas_error);

            this.bahias = this.bahias.map( bahia => {
                let bahias_reservadas = this.bahias_reservadas.filter(bahia_reservada => bahia_reservada.ID === bahia.ID);

                if (bahias_reservadas.length === 0 ){
                    bahia.status = 'disponible';
                    return bahia;
                };

                bahias_reservadas = bahias_reservadas.filter( bahia_reservada => {
                    if(HORA_ENTRADA >= bahia_reservada.HORA_ENTRADA && HORA_ENTRADA < bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    if( HORA_SALIDA > bahia_reservada.HORA_ENTRADA && HORA_SALIDA < bahia_reservada.HORA_SALIDA ) {
                        return true;
                    }
                    if(HORA_ENTRADA <= bahia_reservada.HORA_ENTRADA && HORA_SALIDA >= bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    return false;
                });
                
                if(bahias_reservadas.length > 0) {
                    bahia.status = 'ocupada';
                } else {
                    bahia.status = 'disponible';
                }

                return bahia;
            });

        },
        async buscarCliente(cliente) {
            this.search_cliente_error = false;
            this.cliente_buscado = { ID: '', NOMBRE: '', EMAIL: '' };
            this.cliente_point = cliente;

                $('.modal').on('shown.bs.modal', function() {
                    $(this).find('[autofocus]').focus();
                });

            $("#modal-buscar-usuario").modal("show");  
        },

        async elegirCliente( clienteElegido ){
            const duplicado = this.verificarClienteDuplicado(clienteElegido.ID)
            if(duplicado && this.cliente_point !== this.cliente && clienteElegido.ID !== this.cliente_point.ID) {
                this.search_cliente_error = true;
                this.search_cliente_message = 'Ese cliente ya ha sido utilizado';
                return;
            }

            this.cliente_point.ID = clienteElegido.ID;
            this.cliente_point.NOMBRE = clienteElegido.NOMBRE;
            this.cliente_point.EMAIL = clienteElegido.EMAIL;
            this.cliente_point.WHATSAPP = clienteElegido.WHATSAPP;

            this.usuarioPrepago = this.cliente_point.EMAIL;
            await this.obtenerUsuarioByEmailPrepago(this.cliente_point.EMAIL)

            this.cliente_buscado = { ID: '', NOMBRE: '', EMAIL: '' };
            this.cliente_point = {};
            $('#modal-buscar-usuario').modal('hide');
        },
        verificarClienteDuplicado(IdCliente) {
            const clientes = this.reservacion.BAHIAS.map(bahia => bahia.CLIENTES).flat();
            const duplicado = clientes.findIndex(cliente => cliente.ID == IdCliente);
            return duplicado >= 0;
        },
        getAddHours( hour, numHours, hourStart = true ) {
            const now = new Date(`${this.reservacion.FECHA} ${hour}`);
            const hours = [hour];
            for(let hourIdx = 1; hourIdx < 3; hourIdx++) {
                const newHour = moment(now).add(hourIdx, 'hours').format('HH:mm:00');
                if(newHour.startsWith('23') && hourStart ) break;
                if(newHour.startsWith('00')) break;
                hours.push(newHour);
            }
            return hours;
        },
        async guardarCheckin() {

            const validacionesFinales = await this.validaciones();
                
            if(!validacionesFinales) return;

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            setInterval("location.reload()",120000);

            const bahias_format = this.formatBahias();
            const bahiasEmail = [...bahias_format.map(bahia => bahia.NOMBRE)];
            const serviciosEmail = bahias_format.flatMap(bahia => bahia.SERVICIOS.map(servicio => ({
                nombre: servicio.NOMBRE,
                precio: servicio.COSTO
            })));
            
            const post_data = {
                ID_CLIENTE: this.cliente.ID,
                TIPO_PAGO: this.reservacion.TIPO_PAGO,
                ZONA: this.reservacion.ZONA,
                TOTAL: this.reservacion.TOTAL,
                TIPO_TARJETA: this.reservacion.TIPO_TARJETA,
                BAUCHER: this.reservacion.BAUCHER,
                MONTO: this.reservacion.MONTO,
                CAMBIO: this.reservacion.CAMBIO,
                FECHA: this.reservacion.FECHA,
                HORA_ENTRADA: this.reservacion.HORA_ENTRADA,
                HORA_SALIDA: this.reservacion.HORA_SALIDA,
                BAHIAS: JSON.stringify(bahias_format),
                OTRO: this.reservacion.OTRO,
                CONCEPTO: this.reservacion.CONCEPTO
            };

            console.log("Monto: "+ this.reservacion.MONTO);
            console.log("Total: "+ this.reservacion.TOTAL);

            try{
            // User alert for Succes status
            const handleSuccessCheckin = async (idCheckin) => {
                const sendEmail = await this.sendEmailCheckin(idCheckin, bahiasEmail, serviciosEmail);
                const messageEmail = sendEmail ? 'Te enviamos un correo con la información de la reserva' : '';
                await this.showAlert ({
                    icon: 'success',
                    title: 'Checkin registrado',
                    text: `Se ha registrado correctamente el checkin. ${messageEmail}`,
                    timer: 1000,
                    showConfirmButton: false
                });
                window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias'
            };

            // User alert for Error status
            const handleErrorCheckin = async () => {
                await this.showAlert({
                    icon: 'error',
                    title: 'Algo salió mal',
                    text: 'El checkin no ha sido registrado, intente de nuevo'
                })
                window.location= './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias'
                KTApp.unblockPage();
            };

            // Payment type validations
            const isCashPayment = this.reservacion.TIPO_PAGO === 'efectivo' && this.reservacion.MONTO >= this.reservacion.TOTAL;
            const isCardPayment = this.reservacion.TIPO_PAGO === 'tarjeta' && this.reservacion.BAUCHER != '' && this.reservacion.TIPO_TARJETA != '';
            const isOtherPayment = this.reservacion.TIPO_PAGO == 'otro' && this.reservacion.OTRO !== '';
            const isCourtesy = this.reservacion.TIPO_PAGO == 'cortesia' && this.reservacion.CONCEPTO !== '';

            if (isCashPayment || isCardPayment || isOtherPayment || isCourtesy ){
                const postCheckin = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/checkin/`,post_data);

                if(postCheckin.data.response === 'success'){
                    const idCheckin = postCheckin.data.id;

                    if(isOtherPayment){
                        await axios.put(`${GLOBAL_APISERVER}/private/golfhub/reducir_visitas/?usuario=${this.usuarioPrepago}`)
                    }
                    await handleSuccessCheckin(idCheckin);
                }else {
                    await handleErrorCheckin();
                }
            }else {
                // User alert for another
                await this.showAlert({
                    icon: 'Error',
                    title: 'Algo salió mal',
                    text: 'Error monto insuficiente (Efectivo) o campo vacío en (Baucher/Tarjeta/Otro/Concepto)'
                });
                KTApp.unblockPage();
            }
            }catch (error) {
                console.error('Error inesperando en el proceso del checkin', error)
                await this.showAlert({
                    icon: 'Error',
                    title: 'Error',
                    text: 'Ocurrió un error inesperado, intenta nuevamente'
                });
                KTApp.unblockPage();
            }
        },
        async guardarDataCheckin() {
            const bahias_format = this.formatBahias();

            const post_data = {
                ID_CLIENTE: this.cliente.ID,
                TIPO_PAGO: this.reservacion.TIPO_PAGO,
                ZONA: this.reservacion.ZONA,
                TOTAL: this.reservacion.TOTAL,
                FECHA: this.reservacion.FECHA,
                HORA_ENTRADA: this.reservacion.HORA_ENTRADA,
                HORA_SALIDA: this.reservacion.HORA_SALIDA,
                BAHIAS: JSON.stringify(bahias_format),
            };
            
            let url = `${GLOBAL_APISERVER}/private/golfhub/`;
            url += this.data_checkin.tipo === 'checkin' ? `checkin/?id=${this.data_checkin.ID}`: `reservacion/?id=${this.data_checkin.ID}`;

            
            const postCheckin = await axios.put(url,post_data);
            console.log(postCheckin);
            if(postCheckin.data.response === 'success') {
                console.log(postCheckin);
                await this.showAlert({icon: 'success', title: 'Datos guardados', text: 'Se ha guardado tu información correctamente'});
                window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
            } else {
                await this.showAlert({icon: 'error', title: 'Algo salió mal', text: 'No se ha guardado correctamente tu información, intente de nuevo'});
                window.location = './?view=golfhub-checkin&menu=golfhub-checkin';
            }
        },
        formatBahias() {
            let bahias_reservadas = this.reservacion.BAHIAS;
            bahias_reservadas = bahias_reservadas.map(bahia_reservada => {
                const bahiaAux = this.bahias.find( bahia => bahia.ID === bahia_reservada.ID );
                const pisoAux = this.pisos.find( piso => piso.NOMBRE === bahia_reservada.PISO );
                
                const clientesAux = bahia_reservada.CLIENTES.map( cliente => {
                    return {
                        ID: cliente.ID,
                        NOMBRE: cliente.NOMBRE,
                        EMAIL: cliente.EMAIL,
                    };
                });
                return {
                    ID: bahia_reservada.ID,
                    NOMBRE: bahiaAux.NOMBRE,
                    PISO: pisoAux.NOMBRE,
                    JUGADORES: bahia_reservada.JUGADORES,
                    PRECIO: bahia_reservada.PRECIO,
                    TIPO: bahia_reservada.JUGADORES > 1 ? '' : bahia_reservada.TIPO,
                    COSTO_EXTRA: pisoAux.COSTO_EXTRA,
                    CLIENTES: clientesAux,
                    SERVICIOS: Array.isArray(bahia_reservada.SERVICIOS)
                    ? bahia_reservada.SERVICIOS.map(s => ({
                        "ID SERVICIO": s.ID || s.ID_SERVICIO_ADICIONAL,
                        NOMBRE: s.NOMBRE,
                        COSTO: s.PRECIO_ADICIONAL
                        }))
                    : []
                    }
            });
            return bahias_reservadas;
        },
        formatJugadoresString(bahias) {
            return bahias.map(bahia => `${bahia.JUGADORES}`).join(', ');
        },
        async sendEmailCheckin(id_checkin, bahiasEmail, serviciosEmail) {
            const serviciosAgrupados = {};

            serviciosEmail.forEach(servicio => {
                const id = servicio.ID || servicio.id;
                const nombre = servicio.nombre;
                const precio = parseFloat(servicio.precio) || 0;

                if (serviciosAgrupados[id]) {
                    serviciosAgrupados[id].precio += precio;
                } else {
                    serviciosAgrupados[id] = { nombre, precio };
                }
            });

            const totalServicios = Object.values(serviciosAgrupados).reduce((acc, servicio) => acc + servicio.precio, 0) || 0;
            const totalReserva = parseFloat(this.reservacion.TOTAL) || 0;
            const subtotal = totalReserva - totalServicios;

            const formatMXN = value => `$${Math.round(value).toLocaleString("es-MX")} MXN`;

            const formatFecha = fechaStr => {
                const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

                const [yyyy, mm, dd] = fechaStr.split('-').map(Number);
                const date = new Date(yyyy, mm - 1, dd); // Mes 0-indexado

                if (isNaN(date.getTime())) {
                    console.warn("Fecha inválida:", fechaStr);
                    return fechaStr;
                }

                const diaNombre = dias[date.getDay()];
                const mesNombre = meses[date.getMonth()];

                return `${diaNombre} ${String(dd).padStart(2, '0')} de ${mesNombre}, ${yyyy}`;
            };

            const formatHora = horaStr => {
                const [hora, minuto] = horaStr.split(':').map(Number);
                const ampm = hora >= 12 ? 'pm' : 'am';
                const hora12 = hora % 12 || 12;
                return `${hora12}:${String(minuto).padStart(2, '0')} ${ampm}`;
            };

            const formatBahias = bahias => {
                if (this.reservacion.ZONA === 'driving zone') {
                    return bahias.map(bahia => bahia.replace(/\D/g, '')).join(', ');
                }
                return bahias.join(', ');
            };

            const jugadoresBahias = this.formatJugadoresString(this.reservacion.BAHIAS);
            const templateId = 7084954;
            const bahias = this.reservacion.BAHIAS || [];

            let hayZonaNoBahia = bahias.some(b => {
                const nombre = b.numero || b.BAHIA || b.id || (bahiasEmail && bahiasEmail[bahias.indexOf(b)]) || "";
                return !/^bahía\s*/i.test(nombre.trim());
            });

            let columnaZonaTitulo = hayZonaNoBahia ? "Zona" : "Bahía";

            let tablaHTML = `
                <table border="1" cellpadding="6" cellspacing="0" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif;">
                    <thead style="background-color: #f2f2f2;">
                        <tr>
                            <th>${columnaZonaTitulo}</th>
                            <th>Jugadores</th>
                            <th>Servicio adicional</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            let totalCalculado = 0;
            bahias.forEach((bahia, index) => {
                let rawZona = bahia.numero || bahia.BAHIA || bahia.id || (bahiasEmail && bahiasEmail[index]) || `ND-${index + 1}`;
                let jugadores = bahia.JUGADORES;

                let displayZona = /^bahía\s*/i.test(rawZona) ? rawZona.replace(/^bahía\s*/i, '') : rawZona;

                const numLimpio = parseInt(String(displayZona).replace(/\D/g, ''));
                let servicios = [];

                if (numLimpio >= 1 && numLimpio <= 12) {
                    servicios = [{ nombre: "Toptracer", precio: 30.00 }];
                }

                const servicioDesc = servicios.length > 0
                    ? servicios.map(s => s.nombre).join(", ")
                    : "Sin servicio adicional";

                const totalServiciosBahia = servicios.reduce((sum, s) => sum + (parseFloat(s.precio) || 0), 0);
                const precioBahia = parseFloat(bahia.PRECIO) || 0;
                const totalBahia = precioBahia + totalServiciosBahia;

                totalCalculado += totalBahia;

                tablaHTML += `
                    <tr>
                        <td>${displayZona}</td>
                        <td>${jugadores}</td>
                        <td>${servicioDesc}</td>
                        <td>${formatMXN(totalBahia)}</td>
                    </tr>
                `;
            });

            tablaHTML += `
                    <tr style="font-weight: bold; background-color: #e6e6e6;">
                        <td colspan="3" style="text-align: right;">Total</td>
                        <td>${formatMXN(totalReserva)}</td>
                    </tr>
                </tbody>
            </table>
            `;

            const post_data = {
                name: this.cliente.NOMBRE,
                id_compra: id_checkin,
                fecha: formatFecha(this.reservacion.FECHA),
                hora_entrada: formatHora(this.reservacion.HORA_ENTRADA),
                hora_salida: formatHora(this.reservacion.HORA_SALIDA),
                cliente: this.cliente.NOMBRE,
                zona: bahiasEmail.length > 1 ? "Bahías" : "Bahía",
                bahias: formatBahias(bahiasEmail),
                zona2: bahiasEmail.length > 1 ? "bahías" : "bahía",
                subtotal: formatMXN(subtotal),
                nombre_servicio: Object.values(serviciosAgrupados).map(s => s.nombre).join(', '),
                jugadores: jugadoresBahias,
                precio: formatMXN(totalServicios),
                total: formatMXN(totalReserva),
                tabla: tablaHTML,
                templateId: templateId
            };

            console.log(post_data);

            const correosAdicionales = [
                this.cliente.EMAIL,
                'tanya.gonzalez@clevercloud.mx',
                'its@jesssm.me'
            ];
    
            for (const correo of correosAdicionales) {
                try {
                    const response = await axios.post(
                        `${GLOBAL_APISERVER}/private/golfhub/checkin/email/?correo=${correo}`,
                        post_data
                    );
                    console.log(`Correo enviado a ${correo}:`, response.data);
                } catch (error) {
                    console.error(`Error al enviar correo a ${correo}:`, error);
                    await Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: `No se pudo enviar el correo a ${correo}`,
                        confirmButtonText: 'Aceptar'
                    });
                }
            }
        },        
        async validaciones() {
            const bahiaErrorIndex = this.reservacion.BAHIAS.findIndex( bahia => bahia.ID === '' );
            
            if(this.reservacion.BAHIAS.length === 0) {
                await this.showAlert({icon: 'info', title: 'Agrega una bahía', text: 'Antes de pagar, se debe agregar una bahía'});
                KTApp.unblockPage();
                return false;
            } else if(bahiaErrorIndex >= 0) {
                await this.showAlert({icon: 'info', title: 'Verifica las bahías', text: 'Algunas bahías no han sido seleccionadas'});
                KTApp.unblockPage();
                return false;
            } else if(!this.horas_error) {
                await this.showAlert({icon: 'info', title: 'Verifica las horas seleccionadas', text: 'Tu hora de salida debe ser menor a la hora de entrada'});
                KTApp.unblockPage();
                return false;
            } else if( this.cliente.ID === '' ){
                await this.showAlert({icon: 'info', title: 'Faltan datos del cliente', text: 'Es necesario agregar los datos del cliente'});
                KTApp.unblockPage();
                return false;
            }else if( this.reservacion.TIPO_PAGO == "cortesia" && this.reservacion.CONCEPTO == ""){
                await this.showAlert({icon: 'info', title: 'Falta el campo de concepto', text: 'Es necesario completar el campo concepto en caso de pago por cortesía'});
                KTApp.unblockPage();
                return false;
            }else{
                return true;
            }
        },
        async getConfiguraciones() {
            const respConfig = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/configuraciones/`);
            if(respConfig.data.response !== 'success') return;
            
            const data = respConfig.data.data;
            this.configuraciones = data.map(config => {
                return {...config, STATUS: 'db'};
            });
        },
        asignarKey(bahia, tiempo){

            const zona = this.reservacion.ZONA[0] || '';
            const jugadores = bahia.JUGADORES <= 0 ? 1 : bahia.JUGADORES;
            const tiempoHoras = tiempo.horas;

            // === Obtener código del día según el día actual ===
            const getCodigoDia = () => {
                const fechaActual = new Date();
                const dia = fechaActual.getDay(); // 0 = domingo, 1 = lunes, ..., 6 = sábado
                return (dia >= 2 && dia <= 4) ? 'D1' : 'D2'; // Martes a jueves: D1; resto: D2
            };

            // === Obtener código del horario según la hora actual del sistema ===
            const getCodigoHorario = () => {
                const now = new Date();
                const horaActual = now.getHours();
                const horaFinal = horaActual + tiempoHoras;

                const codigoDia = getCodigoDia();

                const bloques = codigoDia === 'D2'
                    ? [{ code: 'H4', start: 7, end: 22 }]
                    : [
                        { code: 'H1', start: 7, end: 10 },
                        { code: 'H2', start: 10, end: 15 },
                        { code: 'H3', start: 15, end: 22 }
                    ];

                for (const bloque of bloques) {
                    const choca = horaActual < bloque.end && horaFinal > bloque.start;
                    if (choca) return bloque.code;
                }

                return 'HX'; // Por defecto si no entra en ningún rango
            };

            const codigoDia = getCodigoDia();         // D1 o D2
            const codigoHorario = getCodigoHorario(); // H1, H2, H3, H4, HX
            const sufijoDH = `${codigoDia}${codigoHorario}`;

            // === MINI GOLF: no usa sufijo DH ===
            if (this.reservacion.ZONA === 'mini golf') {
                const keyConJugadores = `Z${zona}-T${tiempoHoras}-J${jugadores}-C`;
                const keySinJugadores = `Z${zona}-T${this.reservacion.HOYOS}-J1-C`;
                const existingKey = this.configuraciones.some(c => c.KEY === keyConJugadores);
                return existingKey ? keyConJugadores : keySinJugadores;
            }

            // === SIMULADOR: tampoco usa sufijo DH ===
            if (this.reservacion.ZONA === 'simulador') {
                const keyConJugadores = `Z${zona}-T${tiempoHoras}-J${jugadores}-C`;
                const keySinJugadores = `Z${zona}-T${tiempoHoras}-J0-C`;
                const existingKey = this.configuraciones.some(c => c.KEY === keyConJugadores);
                return existingKey ? keyConJugadores : keySinJugadores;
            }

            // === BAHÍAS: utilizan el formato completo con sufijo DH ===
            if (this.reservacion.PAQUETE) {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C${this.reservacion.PAQUETE}-${sufijoDH}`;
            }

            if (this.reservacion.HOYOS === '18') {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C18-${sufijoDH}`;
            }

            if (jugadores === 1) {
                return `Z${zona}-T${tiempoHoras}-J${jugadores}-C${bahia.TIPO[0] || ''}-${sufijoDH}`;
            }

            // === Caso por defecto ===
            return `Z${zona}-T${tiempoHoras}-J${jugadores}-C-${sufijoDH}`;
        },
        asignarConfiguracion(bahia) {
            const tiempo = this.validarTiempo();
            const key = this.asignarKey(bahia, tiempo);
            let configuracion = this.configuraciones.find(config => config.KEY === key);
            if(!configuracion) {
                const newBahia = {...bahia};
                newBahia.JUGADORES = 0;
                const newKey = this.asignarKey(newBahia, tiempo);
                configuracion = this.configuraciones.find(config => config.KEY === newKey);
            }
            return {configuracion, tiempo};
        },
        validarTiempo(){
            const HORA_ENTRADA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_ENTRADA}`);
            const HORA_SALIDA = new Date(`${this.reservacion.FECHA} ${this.reservacion.HORA_SALIDA}`);
            console.log("Hora de entrada: " + HORA_ENTRADA);
            console.log("Hora de salida: " + HORA_SALIDA);
            const diferenciaTiempo = HORA_SALIDA - HORA_ENTRADA;
            const horas = diferenciaTiempo / 3600000;
            const tiempoExtra = (diferenciaTiempo - (horas * 3600000)) / 900000;
            return {horas, tiempoExtra};
      },
        verificarHorario(obj) {
            console.log("Objeto:");
            console.log(obj.hora_actual);

            
            // Formatear a 24 horas
            const time1 = obj.hora_actual;

            const [hour, minute, second, period] = time1.match(/(\d+):(\d+):(\d+)\s*(a\.m\.|p\.m\.)/i).slice(1);
            let hour24 = (period.toLowerCase() === "p.m." && hour !== "12") ? parseInt(hour) + 12 : parseInt(hour);
            hour24 = (period.toLowerCase() === "a.m." && hour === "12") ? 0 : hour24; // Manejar medianoche
            const formattedTime1 = `${String(hour24).padStart(2, '0')}:${minute}:${second}`;
    

            const dias = {0: 'Domingo', 1: 'Lunes', 2: 'Martes', 3:'Miércoles', 4: 'Jueves', 5: 'Viernes', 6: 'Sábado'}
            if (formattedTime1 > obj.RESERVA_ENTRADA && formattedTime1 < obj.RESERVA_SALIDA && obj.HABIL != 0) {
                this.alertaHorario = ``;
                this.fueraDeHorario = false;
                return;
            } else if (obj.HABIL === '0') {
                this.alertaHorario = `<div class="alert alert-danger" role="alert">Vista al Bosque se encuentra fuera del horario de reservas. Hoy ${dias[obj.dia]} no es día laboral</div>`
                this.fueraDeHorario = true;
            } else {
                this.alertaHorario = `<div class="alert alert-danger" role="alert">Vista al Bosque se encuentra fuera del horario de reservas. El horario para hoy ${dias[obj.dia]} es de ${obj.RESERVA_ENTRADA} a.m. a ${obj.RESERVA_SALIDA} p.m.</div>`
                this.fueraDeHorario = true;
            }
        },
        async obtHorariosEspYGen () {
            const respHorariosEsp = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/horarios-especiales/obtener/`);
            let horarios_especiales = respHorariosEsp.data.data;

            let fechasEsp = [];
            for (const i in horarios_especiales) {
                if (horarios_especiales[i].ARCHIVADO === '0') {
                    const diaLaboral = horarios_especiales[i].DIA_HABIL;
                    const fechaApertura = moment(horarios_especiales[i].FECHA_INICIO).format('YYYY-MM-DD');
                    const fechaCierre = moment(horarios_especiales[i].FECHA_FIN).format('YYYY-MM-DD');
                    const horaApertura= horarios_especiales[i].HORA_INICIAL;
                    const horaCierre= horarios_especiales[i].HORA_FINAL;
                    const descripcion = horarios_especiales[i].DESCRIPCION
                    fechasEsp.push(
                        [diaLaboral, fechaApertura, fechaCierre,horaApertura, horaCierre, descripcion]
                    )
                }
            }

            const respHorariosGen =  await  axios.get(`${GLOBAL_APISERVER}/private/golfhub/horarios-generales/obtener/`)
            let horarios_generales =  respHorariosGen.data.data

            let fechasGen = [];
            for (const i in horarios_generales) {
                const diaLaboral = horarios_generales[i].DIA_HABIL;
                const dia = horarios_generales[i].DIA_SEMANA
                const horaApertura= horarios_generales[i].HORA_INICIAL;
                const horaCierre= horarios_generales[i].HORA_FINAL;
                fechasGen.push(
                    [diaLaboral, dia, horaApertura, horaCierre]
                )
            }

            return {horEsp: fechasEsp, horGen: fechasGen}
        },
        async alertaHorarioReservas() {
            const dias = {'domingo': 0, 'lunes': 1, 'martes': 2, 'miércoles': 3, 'jueves': 4, 'viernes': 5, 'sábado': 6}
            let hora = new Date();
            let hora_actual = hora.toLocaleTimeString('es-MX');
            let dia = hora.getDay();
            let fecha = moment(hora).format('YYYY-MM-DD')
            
            const {horEsp, horGen} = await this.obtHorariosEspYGen()
            

            for (const key in horEsp) {
                let fechaIni = moment(horEsp[key][1]).format('YYYY-MM-DD');
                let fechaFin = moment(horEsp[key][2]).format('YYYY-MM-DD');
                
                if (moment(fecha).isBetween(fechaIni, fechaFin, null, '[]')) { 
                    const RESERVA_ENTRADA = horEsp[key][3]
                    const RESERVA_SALIDA = horEsp[key][4]
                    const HABIL = horEsp[key][0]
                    const obj = {
                        RESERVA_ENTRADA, RESERVA_SALIDA, hora_actual, dia, HABIL
                    }
                    this.verificarHorario(obj);
                } else {
                    for (const key in horGen) {
                        if (dias[horGen[key][1]] === dia) {
                            const RESERVA_ENTRADA = horGen[key][2]
                            const RESERVA_SALIDA = horGen[key][3]
                            const HABIL = horGen[key][0]
                            const obj = {
                                RESERVA_ENTRADA, RESERVA_SALIDA, hora_actual, dia, HABIL
                            }
                            this.verificarHorario(obj);
                        }
                    }
                }

            }
        },
        async showAlert(opts){
                
                const alerta = await Swal.fire({
                    ...opts,
                    showConfirmButton: false,
                    timer: 2000,
                });
                return alerta;
        },


        configurarPrecargaMapaBahias() {
            const urlMapaBahias = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
            let mapaPrecargado = false;
      
            const precargarMapaBahias = () => {
              if (mapaPrecargado) return;
              mapaPrecargado = true;
              fetch(urlMapaBahias, {
                method: 'GET',
                credentials: 'include'
              }).then(() => {
                console.log("1");
              }).catch(err => {
                console.warn("Falló la precarga del mapa", err);
              });
            };
      
            // Hover sobre el botón
            this.$nextTick(() => {
              const boton = document.querySelector('#botonPagar');
              if (boton) {
                boton.addEventListener('mouseenter', precargarMapaBahias);
                boton.addEventListener('focus', precargarMapaBahias);
              }
            });
      
            // Scroll hasta cierto punto
            const precargaScroll = () => {
              if (window.scrollY > 300) {
                precargarMapaBahias();
                window.removeEventListener('scroll', precargaScroll);
              }
            };
            window.addEventListener('scroll', precargaScroll);
          },




    },

});
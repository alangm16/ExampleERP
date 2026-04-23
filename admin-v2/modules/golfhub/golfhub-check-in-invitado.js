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
            TOTAL: 0,
            //minigolf
            HOYOS: '',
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
                console.log(bahias_ocupadas);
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
                    this.reservacion.HORA_SALIDA = moment(now).add(15, 'minutes').format('HH:mm:00');
                    console.log(this.reservacion.HORA_SALIDA)
                }else{
                    this.reservacion.HOYOS= "";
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
                    const pisoAux = this.pisos.find(piso => piso.NOMBRE == bahia_reservada.PISO);
                    const totalConfig = config.configuracion.PRECIO + config.tiempo.tiempoExtra * config.configuracion.EXTRA;
                    const totalPiso = parseFloat(pisoAux.COSTO_EXTRA);
                    bahia_reservada.PRECIO = totalConfig;
                    total += parseFloat(totalConfig) + parseFloat(totalPiso);
                    // const bahiaAux = this.bahias.find( bahia => bahia.ID === bahia_reservada.ID );
                    // total += parseFloat(bahiaAux.PRECIO) + parseFloat(pisoAux.COSTO_EXTRA);

                }
            });
            this.reservacion.TOTAL = total;
            return total;
        },
        dataBahias() {
            return this.reservacion.BAHIAS.map( bahia_reservada => {
                if(!bahia_reservada.ID){
                    return {
                        NOMBRE: '',
                        JUGADORES: bahia_reservada.JUGADORES,
                        PRECIO: '',
                        EXTRA: '',
                        SUBTOTAL: 0
                    };
                } 
                const bahiaAux = this.bahias.find(bahia => bahia.ID == bahia_reservada.ID);
               // console.log(this.pisos);
                const pisoAux = this.pisos.find( piso => piso.NOMBRE == bahia_reservada.PISO );
                //console.log(pisoAux);
                return {
                    NOMBRE: bahiaAux.NOMBRE,
                    JUGADORES: bahia_reservada.JUGADORES,
                    PRECIO: bahia_reservada.PRECIO,
                    EXTRA: pisoAux.COSTO_EXTRA,
                    SUBTOTAL: parseFloat(bahia_reservada.PRECIO) + parseFloat(pisoAux.COSTO_EXTRA),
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
            this.reservacion.HORA_SALIDA = moment(now).add(15, 'minutes').format('HH:mm:00');
        }else{
            this.reservacion.HORA_SALIDA = moment(now).add(1, 'hours').format('HH:mm:00');
        }

        // Obtener Horarios Especiales y Generales
        await this.obtHorariosEspYGen()

        // verificar horas de entrada
        this.horas_entrada = this.getAddHours( this.reservacion.HORA_ENTRADA, 5 );
        this.horas_salida = this.getAddHours( this.reservacion.HORA_SALIDA, 2, false );

        // Obtener datos de bahias y pisos
        await this.obtenerPisos();
        await this.obtenerBahias();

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
    },
    methods: {
        async agregarBahiabyId(id) {
            const bahiaByid = await this.bahias.find( bahia => bahia.ID == id );
            this.reservacion.ZONA = bahiaByid.TIPO_BAHIA;
            const pisoByid = await this.pisos.find( piso => piso.ID == bahiaByid.ID_PISO );
                if(bahiaByid) {
                    if(bahiaByid.TIPO_BAHIA == "simulador")
                    {
                        this.reservacion.BAHIAS.push({
                            ID:  bahiaByid.ID, NOMBRE: pisoByid.NOMBRE, PISO: pisoByid.NOMBRE, JUGADORES:1, PRECIO: bahiaByid.PRECIO,
                            COSTO_EXTRA:0, TIPO:bahiaByid.TIPO_BAHIA || '', CLIENTES: [{ idx:1, ID: '', NOMBRE: '', EMAIL: '' }],}
                        );  
                    }
                    else if(bahiaByid.TIPO_BAHIA == "mini golf")
                    {
                        this.reservacion.BAHIAS.push({
                            ID:  bahiaByid.ID, NOMBRE: pisoByid.NOMBRE, PISO: pisoByid.NOMBRE, JUGADORES:1, PRECIO: bahiaByid.PRECIO,
                            COSTO_EXTRA:0, TIPO:bahiaByid.TIPO_BAHIA || '', CLIENTES: [{ idx:1, ID: '', NOMBRE: '', EMAIL: '' }],}
                        );
                    }
                    else
                    {
                        this.reservacion.BAHIAS.push({
                            ID:  bahiaByid.ID, NOMBRE: pisoByid.NOMBRE, PISO: pisoByid.NOMBRE, JUGADORES:1, PRECIO: bahiaByid.PRECIO,
                            COSTO_EXTRA:0, TIPO:"" || '', CLIENTES: [{ idx:1, ID: '', NOMBRE: '', EMAIL: '' }],}
                        ); 
                    }  
                //  console.log(this.reservacion.BAHIAS);
               /* await this.reservacion.BAHIAS.push({
                    ID: bahiaByid.ID,
                    PISO: pisoByid.NOMBRE,
                    JUGADORES: 1,
                    SUBTOTAL: 0,
                    PRECIO: bahiaByid .PRECIO,
                    CLIENTES:  [{ idx:1, ID: '', NOMBRE: '', EMAIL: '' }],
                }); */
            }
           // this.reservacion.ZONA = bahiaByid.TIPO_BAHIA;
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
                    ID: bahia.ID , NOMBRE: bahia.NOMBRE, PISO: bahia.PISO, JUGADORES: bahia.JUGADORES, PRECIO: bahia.PRECIO,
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
                COSTO_EXTRA:"", TIPO:"", CLIENTES:[{ idx:1, ID: '', NOMBRE: '', EMAIL: '' }],SUBTOTAL:90}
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
            return `${format} de ${this.reservacion.HORA_ENTRADA} a ${this.reservacion.HORA_SALIDA} horas`;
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
            // console.log(`Las bahias en "disponible" son ${bahias}`)
            let bahiasOrd = new Array(bahias.length);  
            // console.log(`Las bahias en "disponible" en arreglo son ${bahiasOrd}`) 
            bahias.forEach((bahia, index) => {
                bahiasOrd[index] = parseInt(bahia.NOMBRE.match(/\d+/g)[0]);
                console.log(`Las bahias dentro de el forEach son ${bahiasOrd[index]}`)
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
            // console.log(HORA_ENTRADA, HORA_SALIDA);
            this.horas_error = HORA_ENTRADA < HORA_SALIDA;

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

        elegirCliente( clienteElegido ){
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

            const bahias_format = this.formatBahias();
            const bahiasEmail = [...bahias_format.map(bahia => bahia.NOMBRE)];
            const post_data = {
                ID_CLIENTE: "0",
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
            };
            if(this.reservacion.MONTO >= this.reservacion.TOTAL && this.reservacion.TIPO_PAGO == 'efectivo')
            {
                const postCheckin = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/checkin/`,post_data);

                if(postCheckin.data.response === 'success') {
                    const idCheckin = postCheckin.data.id;
                    const sendEmail = await this.sendEmailCheckin(idCheckin, bahiasEmail);
                    const messageEmail = sendEmail ? 'Te enviamos un correo con la información de la reserva' : '';
                    await this.showAlert({icon: 'success', title: 'Checkin registrado', text: `Se ha registrado correctamente el checkin. ${messageEmail}`});
                    window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
                }
                else{
                    await this.showAlert({icon: 'error', title: 'Algo salió mal', text: 'El checkin no ha sido registrado, intente de nuevo'});
                    window.location = './?view=golfhub-checkin&menu=golfhub-checkin';
                }
            }
            else if(this.reservacion.TIPO_PAGO == 'tarjeta' && this.reservacion.BAUCHER != '' && this.reservacion.TIPO_TARJETA != '')
            {
                const postCheckin = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/checkin/`,post_data);
                if(postCheckin.data.response === 'success') {
                    await this.showAlert({icon: 'success', title: 'Checkin registrado', text: 'Se ha registrado correctamente el checkin'});
                    window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
                }
                else{
                    await this.showAlert({icon: 'error', title: 'Algo salió mal', text: 'El checkin no ha sido registrado, intente de nuevo'});
                    window.location = './?view=golfhub-checkin&menu=golfhub-checkin';
                }

            }
            else if(this.reservacion.TIPO_PAGO == 'otro' && this.reservacion.OTRO != '') {
                const postCheckin = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/checkin/`,post_data);
                if(postCheckin.data.response === 'success') {
                    await this.showAlert({icon: 'success', title: 'Checkin registrado', text: 'Se ha registrado correctamente el checkin'});
                    window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
                } else {
                    await this.showAlert({icon: 'error', title: 'Algo salió mal', text: 'El checkin no ha sido registrado, intente de nuevo'});
                    window.location = './?view=golfhub-checkin&menu=golfhub-checkin';
                }
            }
            else{
                await this.showAlert({icon: 'error', title: 'Error', text: 'Error monto insuficiente(Efectivo) o campo vacio en (baucher/T-tarjeta)'});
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
                    INVITADO: "1",
                }
            });
            return bahias_reservadas;
        },
        async sendEmailCheckin(id_checkin, bahiasEmail) {
            const post_data = {
				"name": this.cliente.NOMBRE,
				"id_compra": id_checkin,
				"fecha": this.reservacion.FECHA,
				"hora_entrada": this.reservacion.HORA_ENTRADA,
				"hora_salida": this.reservacion.HORA_SALIDA,
				"cliente": this.cliente.NOMBRE,
				"bahias": `${bahiasEmail}`,
			};
            
			const respEmail = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/checkin/email/?correo=${this.cliente.EMAIL}`,
			post_data);
			if(respEmail.data.response === 'success') return true;

            return false;
        },
        async validaciones() {
            const bahiaErrorIndex = this.reservacion.BAHIAS.findIndex( bahia => bahia.ID === '' );
            
            if(this.reservacion.BAHIAS.length === 0) {
                await this.showAlert({icon: 'info', title: 'Agrega una bahía', text: 'Antes de pagar, se debe agregar una bahía'});
                return false;
            } else if(bahiaErrorIndex >= 0) {
                await this.showAlert({icon: 'info', title: 'Verifica las bahías', text: 'Algunas bahías no han sido seleccionadas'});
                return false;
            } else if(!this.horas_error) {
                await this.showAlert({icon: 'info', title: 'Verifica las horas seleccionadas', text: 'Tu hora de salida debe ser menor a la hora de entrada'});
                return false;
            } else{
                let isSelectedTipo = "";
                let numJugadores = 0;
                this.reservacion.BAHIAS.every(bahia => {
                    if(bahia.JUGADORES <= 1 && bahia.TIPO =="")
                    {
                        isSelectedTipo = bahia.TIPO;
                        numJugadores = bahia.JUGADORES;
                        return false;
                    }
                    else
                    {
                        isSelectedTipo = bahia.TIPO;
                        numJugadores = bahia.JUGADORES;
                        return true;
                    }
                   
                });
                if(numJugadores<=1 && isSelectedTipo=="" && this.reservacion.ZONA != 'simulador' && this.reservacion.ZONA != 'mini golf')
                {
                    toastr.error("Para las bahias con 1 jugador debes seleccionar el tipo de bahia");
                    return false;
                }
                else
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
            if(this.reservacion.HOYOS === '18'){
                console.log(`18 HOYOS SELECCIONDOS, por lo tanto la configuracion es seleccionada la cual es: ${this.reservacion.HOYOS}`);
                console.log(`Z${this.reservacion.ZONA[0] || ''}-T${tiempo.horas}-J${bahia.JUGADORES}-C${this.reservacion.HOYOS || ''}`);
                return `Z${this.reservacion.ZONA[0] || ''}-T${tiempo.horas}-J${bahia.JUGADORES}-C${this.reservacion.HOYOS || ''}`;
            }else if(this.reservacion.HOYOS === '9'){
                console.log(`9 HOYOS SELECCIONDOS, por lo tanto la configuracion es seleccionada la cual es: ${this.reservacion.HOYOS}`)
                console.log(`Z${this.reservacion.ZONA[0] || ''}-T${tiempo.horas}-J${bahia.JUGADORES}-C`);
                return `Z${this.reservacion.ZONA[0] || ''}-T${tiempo.horas}-J${bahia.JUGADORES}-C`;
            }else{
                console.log(`Z${this.reservacion.ZONA[0] || ''}-T${tiempo.horas}-J${bahia.JUGADORES}-C${bahia.TIPO[0] || ''}`);
                return `Z${this.reservacion.ZONA[0] || ''}-T${tiempo.horas}-J${bahia.JUGADORES}-C${bahia.TIPO[0] || ''}`;
            }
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
            const diferenciaTiempo = HORA_SALIDA - HORA_ENTRADA;
            const horas = diferenciaTiempo / 3600000;
            const tiempoExtra = (diferenciaTiempo - (horas * 3600000)) / 900000;
            return {horas, tiempoExtra};
        },
        verificarHorario(obj) {
            const dias = {0: 'Domingo', 1: 'Lunes', 2: 'Martes', 3:'Miércoles', 4: 'Jueves', 5: 'Viernes', 6: 'Sábado'}
            if (obj.hora_actual > obj.RESERVA_ENTRADA && obj.hora_actual < obj.RESERVA_SALIDA && obj.HABIL != 0) {
                this.alertaHorario = ``;
                this.fueraDeHorario = false;
                return;
            } else if (obj.HABIL === '0') {
                this.alertaHorario = `<div class="alert alert-danger" role="alert">GolfHub se encuentra fuera del horario de reservas. Hoy ${dias[obj.dia]} no es día laboral</div>`
                this.fueraDeHorario = true;
            } else {
                this.alertaHorario = `<div class="alert alert-danger" role="alert">GolfHub se encuentra fuera del horario de reservas. El horario para hoy ${dias[obj.dia]} es de ${obj.RESERVA_ENTRADA} a.m. a ${obj.RESERVA_SALIDA} p.m.</div>`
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

            console.log(fechasEsp, fechasGen)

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
    },
});
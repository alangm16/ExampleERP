axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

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
  pisoNombre : 'Piso 1',   // como aparece en la tabla «pisos»
  hIni       : 10,         // 10:00
  hFin       : 12          // 12:00 (exclusivo)
};

// Bloqueo de bahías específicas en horas específicas
const BLOQ_P1_NOCHE = {
  fecha : '2025-06-05',
  ids   : [1,2,7,8,9,10,11,12,13,14],   // IDs reales de las bahías 1-10
  hIni  : 19,   // 19:00
  hFin  : 22    // 22:00 
};

/* JUE 29-may-2025 · 07-17 h · bays 3-4-5  */
const BLOQ_MAY29_AM = {
  fecha : '2025-05-29',
  ids   : [7,8,9],    // IDs 3-4-5
  hIni  : 7,          // 07:00
  hFin  : 17          // 17:00
};

/* VIE 30-may-2025 · 13-17 h · bays 5-6-7-8 */
const BLOQ_MAY30_PM = {
  fecha : '2025-05-30',
  ids   : [9,10,11,12],  // IDs 5-6-7-8
  hIni  : 13,            // 13:00
  hFin  : 17             // 17:00
};

const appBahia = new Vue({
    el: "#vue-content",
    data: {
        FECHA: '',
        HORA: '',
        HORA2: '',
        error_rango_horas: false,
        HORA_ENTRADA: '',
        HORA_SALIDA: '',
        HORA_SALIDA_BD: '',
        subtotal: '',
        bahias_reservadas: [],
        pisos: [],
        bahias: [],
        tiempo_recarga: 0,
        loading: null,
        reservacion_modal: {
            ID: '',
            ZONA: '',
            FECHA: '',
            HORA_ENTRADA: '',
            HORA_SALIDA: '',
            TIPO_PAGO: '',
            BAHIAS: [],
            title_modal: '',
            tipo: '',
            NOMBRE: '',
            EMAIL: '',
            TOTAL: '',
        },
        validaciones: {
            horas: true,
            bahias: true,
            cliente: true,
        },
        bahias_modal: [],
        bahias_reservadas_modal: [],
        cliente_modal: { ID: '', NOMBRE: '', EMAIL: '', WHATSAPP: '' },
        cliente_buscado: { ID: '', NOMBRE: '', EMAIL: '', TERM: '' },
        cliente_point: {},
        clientes_encontrados: [],
        search_cliente_error: false,
        search_cliente_message: '',
        loading_cliente: false,

    },
    watch: {
        reservacion_modal: {
            async handler() {
                await this.gestionarBahiasModal();

                if (!this.cliente_modal.ID) {
                    this.validaciones.cliente = false;
                } else {
                    this.validaciones.cliente = true;
                }

                const flagBahias = this.reservacion_modal.BAHIAS.find(bahia => bahia.ID === '');
                this.validaciones.bahias = flagBahias ? false : true;
                if (this.reservacion_modal.BAHIAS.length === 0) this.validaciones.bahias = false;

                const hora_entrada = new Date(`${this.reservacion_modal.FECHA} ${this.reservacion_modal.HORA_ENTRADA}`);
                const hora_salida = new Date(`${this.reservacion_modal.FECHA} ${this.reservacion_modal.HORA_SALIDA}`);
                this.validaciones.horas = hora_salida > hora_entrada;


            },
            deep: true,
        },
        'reservacion_modal.HORA_ENTRADA': {
            handler(value) {
            }
        },
        'reservacion_modal.HORA_SALIDA': {
            handler(value) {
            }
        },
        'reservacion_modal.ZONA': {
            handler(_, oldValue) {
                if (oldValue === '') return;
                this.validaciones.bahias = false;
                this.reservacion_modal.BAHIAS.forEach(bahia => {
                    bahia.PISO = '';
                    bahia.ID = '';
                });
            }
        },
        async FECHA() {
            await this.gestionarBahiasGlobales();
        },
        async HORA() {
            await this.gestionarBahiasGlobales();
        },
        async HORA2() {
            await this.gestionarBahiasGlobales();
        },
        'cliente_buscado.TERM': {
            async handler(value = '') {
                this.search_cliente_error = false;
                $('#clientes_items').scrollTop(0);
                if (value.length > 3) {
                    this.loading_cliente = true;
                    const respClientes = await axios
                        .get(`${GLOBAL_APISERVER}/private/golfhub/cliente/by_term/?term=${this.cliente_buscado.TERM}`);
                    this.loading_cliente = false;
                    if (respClientes.data.response === 'success') {
                        const data = respClientes.data.data;

                        this.search_cliente_error = data.length === 0;
                        this.search_cliente_message = data.length === 0 ? 'No se encontraron clientes' : '';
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
        'cliente_modal.ID': {
            handler() {
                if (this.cliente_modal.ID.length > 0) {
                    this.validaciones.cliente = true;
                } else {
                    this.validaciones.cliente = false;
                }
            },
        },
    },
    computed: {
        precio_total() {
            let total = 0;
            this.reservacion_modal.BAHIAS.forEach(bahia_reservada => {
                if (!bahia_reservada.ID) {
                    total += 0;
                } else {
                    const bahiaAux = this.bahias_modal.find(bahia => bahia.ID === bahia_reservada.ID);
                    const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);
                    total += parseFloat(pisoAux.COSTO_EXTRA) + parseFloat(bahia_reservada.EXTRA || 0);
                }
            });
            total = total + parseFloat(this.subtotal);
            this.reservacion_modal.TOTAL = total;
            return total;
        },
        formatDate() {
            return new Date(this.FECHA.replaceAll("-", "/")).toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' })
        },
        formatHour() {
            return moment(new Date(`${this.FECHA} ${this.HORA}`)).format('HH:mm a')
        },
        reservacionValida() {
            return this.validaciones.horas && this.validaciones.bahias && this.validaciones.cliente;
        },
        horas_salida_modal() {

        },
        filtrarBahiaPorPiso(idPiso) {
            // let bahias = this.bahias.filter(bahia => bahia.ID_PISO === idPiso);
            // bahias = bahias.map(bahia => {
            //     bahia.styles = this.stylesByStatus(bahia.status);
            //     if (bahia.status === 'disponible') {
            //         bahia.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin`;
            //     } else if (bahia.bahias_reservadas?.length > 0) {
            //         bahia.precio_BAHIA = bahia.bahias_reservadas[0].PRECIO;
            //         if (bahia.bahias_reservadas[0].ID_CHECKIN) {
            //             bahia.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin&id_checkin=${bahia.bahias_reservadas[0].ID_CHECKIN}`;
            //         } else if (bahia.bahias_reservadas[0].ID_RESERVA) {
            //             bahia.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin&id_reserva=${bahia.bahias_reservadas[0].ID_RESERVA}`;
            //         }
            //     }
            //     return bahia;
            // });
            // // return [];
            // return bahias;
            const agrupadas = {};

            this.pisos.forEach(piso => {
              agrupadas[piso.ID] = this.bahias
                .filter(bahia => bahia.ID_PISO === piso.ID)
                .map(bahia => {
                  // Evita mutar el original si es necesario
                  const bahiaClon = { ...bahia };
        
                  bahiaClon.styles = this.stylesByStatus(bahia.status);
        
                  if (bahia.status === 'disponible') {
                    bahiaClon.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin`;
                  } else if (bahia.bahias_reservadas?.length > 0) {
                    bahiaClon.precio_BAHIA = bahia.bahias_reservadas[0].PRECIO;
                    const reserva = bahia.bahias_reservadas[0];
        
                    if (reserva.ID_CHECKIN) {
                      bahiaClon.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin&id_checkin=${reserva.ID_CHECKIN}`;
                    } else if (reserva.ID_RESERVA) {
                      bahiaClon.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin&id_reserva=${reserva.ID_RESERVA}`;
                    }
                  }
        
                  return bahiaClon;
                });
            });
        
            return agrupadas;
        },
    },
    async mounted() {
        this.loading = true;

        this.pisos = await this.obtenerPisos();
        this.bahias = await this.obtenerBahias();
        this.bahias_modal = await this.obtenerBahias();

        // tiempo inicial
        const now = new Date();
        
        if (now.getHours() >= 21) {

            // Swal.fire({
            //     icon: 'error',
            //     title: 'Oops...',
            //     text: '¡Estas fuera del horario de aplicacion de filtros!',
            //   })

            // $('#hora_seleccionada').prop('disabled', true)
            // $('#hora_seleccionada2').prop('disabled', true)
            // $('#fecha_seleccionada').prop('disabled', true)

        }

        this.FECHA = moment(now).format('YYYY-MM-DD');
        this.HORA = moment(now).format('HH:mm:00');
        this.HORA2 = moment(now).add(1, 'hours').format('HH:mm:00');
        this.formatInputs();
        this.loading = false;
        this.actionOnHideModal();


    },
    methods: {
        resetear_filtros() {
            const now = new Date();

            if (now.getHours() >= 21) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '¡No se puede borrar los filtros despues de las 21 hrs!',
                  })
                return
            }

            this.FECHA = moment(now).format('YYYY-MM-DD');
            this.HORA = moment(now).format('HH:mm:00');
            this.HORA2 = moment(now).add(1, 'hours').format('HH:mm:00');
            this.formatInputs();
            $('#hora_seleccionada').timepicker('setTime', this.HORA);
            $('#hora_seleccionada2').timepicker('setTime', this.HORA2);


        },
        actionOnHideModal() {
            $('#modal-ver-reserva').on('hidden.bs.modal', (event) => {
                this.reservacion_modal = {
                    ID: '',
                    ZONA: '',
                    FECHA: '',
                    HORA_ENTRADA: '',
                    HORA_SALIDA: '',
                    TIPO_PAGO: '',
                    BAHIAS: [],
                    title_modal: '',
                    tipo: '',
                    NOMBRE: '',
                    EMAIL: '',
                    TOTAL: '',
                    INVITADO: '',
                };
            });
        },
        formatInputs() {
            const now = new Date();
            // this.FECHA = moment(now).format('YYYY-MM-DD');
            let arrows = {
                leftArrow: '<i class="icon-left"></i>',
                rightArrow: '<i class="icon-right"></i>'
            }
            $('#fecha_seleccionada').datepicker({
                todayHighlight: true,
                orientation: "bottom left",
                templates: arrows,
                format: 'dd/mm/yyyy',
                language: "es",
                startDate: new Date(),
                endDate: new Date(now.setMonth(now.getMonth() + 1))
            }).datepicker('setDate', 'now');

            $('#hora_seleccionada').timepicker({
                format: 'hh:mm:ss',
                showMeridian: false,
                defaultTime: this.HORA,
                showSeconds: true,
                interval: 5,
            }).on('changeTime.timepicker', function (e) {
                let h = e.time.hours;
                if (h > 21) {
                    $('#hora_seleccionada').timepicker('setTime', '08:00:00 AM');
                }

                if (h < 08) {
                    $('#hora_seleccionada').timepicker('setTime', '21:00:00 PM');
                }
            });

            $('#hora_seleccionada2').timepicker({
                format: 'hh:mm:ss',
                showMeridian: false,
                defaultTime: this.HORA2,
                showSeconds: true,
                interval: 5,
            }).on('changeTime.timepicker', function (e) {
                let h = e.time.hours;
                if (h > 21) {
                    $('#hora_seleccionada2').timepicker('setTime', '08:00:00 AM');
                }

                if (h < 08) {
                    $('#hora_seleccionada2').timepicker('setTime', '21:00:00 PM');
                }
            });

            this.addEventsInputs();
        },
        formatInputsModal() {
            const hora_entrada = this.reservacion_modal.HORA_ENTRADA
            const hora_salida = this.reservacion_modal.HORA_SALIDA
            $('#hora_salida_modal').timepicker({
                format: 'hh:mm:ss',
                showMeridian: false,
                defaultTime: hora_salida,
                showSeconds: true,
                interval: 5,
            });
            $('#hora_entrada_modal').timepicker({
                format: 'hh:mm:ss',
                showMeridian: false,
                defaultTime: hora_entrada,
                showSeconds: true,
                interval: 5,
            });
            this.addEventsInputs();
            this.addEventsInputsModal();
        },
        addEventsInputs() {
            $('#fecha_seleccionada').change((e) => {
                this.FECHA = e.target.value.split('/').reverse().join('-');
            });
            $('#hora_seleccionada').change((e) => {
                const horaSelect = e.target.value;
                const hora = new Date(`${this.FECHA} ${horaSelect}`);
                this.HORA = moment(hora).format('HH:mm:00');
            });
            $('#hora_seleccionada2').change((e) => {
                const horaSelect = e.target.value;
                const hora = new Date(`${this.FECHA} ${horaSelect}`);
                this.HORA2 = moment(hora).format('HH:mm:00');
            });
        },
        addEventsInputsModal() {
            $('#hora_entrada_modal').change((e) => {
                const horaSelect = e.target.value;
                const hora = new Date(`${this.FECHA} ${horaSelect}`);
                this.reservacion_modal.HORA_ENTRADA = moment(hora).format('HH:mm:00');
            });
            $('#hora_salida_modal').change((e) => {
                const horaSelect = e.target.value;
                const hora = new Date(`${this.FECHA} ${horaSelect}`);
                this.reservacion_modal.HORA_SALIDA = moment(hora).format('HH:mm:00');
            });
        },
        async obtenerBahias() {
            const resBahias = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/bahias/`);

            if (!resBahias.data.data) {
                return [];
            }

            if (resBahias.status === 200) {
                let data = resBahias.data.data;
                return data;
            } else {
                return [];
            }
        },
        async obtenerPisos() {
            const resPisos = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/pisos/`);

            if (!resPisos.data.data) return [];

            return resPisos.data.data;
        },
        async gestionarBahiasGlobales() {
            const dateSelected = new Date(`${this.FECHA} 00:00:00`);
            const dateString = moment(dateSelected).format('YYYY-MM-DD');

            let reservaciones = await this.obtenerReservaciones(dateString);
            const checkins = await this.obtenerCheckIns(dateString);
            this.bahias_reservadas = [];
            let bahiasSinCheckout = [];
            for (let i = 0; i < reservaciones.length; i++) {
                let params = {
                    RESERVACION: reservaciones[i].ID_RESERVA,
                    BAHIA: reservaciones[i].ID,
                }
                let resisCheckOut = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservacion/hascheckout/byBahia/`, { params });
                if (resisCheckOut.data.response === 'success') { }
                else if (reservaciones[i].STATUS !== 'checkin') {
                    reservaciones[i].ESTADO = "true";
                    bahiasSinCheckout.push(reservaciones[i]);
                } else {
                    reservaciones[i].ESTADO = "false";
                    bahiasSinCheckout.push(reservaciones[i]);
                }

            }
            reservaciones = bahiasSinCheckout;
            let bahiasSinCheckoutCheckin = [];
            for (let i = 0; i < checkins.length; i++) {
                let params = {
                    CHECKIN: checkins[i].ID_CHECKIN,
                    BAHIA: checkins[i].ID
                }
                let resisCheckOutCheckIn = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/checkin/hascheckout/byBahia/`, { params });
                if (resisCheckOutCheckIn.data.response === 'error') {
                    bahiasSinCheckoutCheckin.push(checkins[i]);
                }
            }

            this.bahias_reservadas = [...reservaciones, ...bahiasSinCheckoutCheckin];
            this.bahias_reservadas = this.bahias_reservadas.sort((a, b) => a.HORA_ENTRADA - b.HORA_ENTRADA);

            this.getStatusBahiasGlobales();
        },
        async obtenerReservaciones(dateString) {
            const reservasByDate = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservaciones/bydate/?fecha=${dateString}`);

            if (!reservasByDate.data.data) {
                return [];
            }

            let data = reservasByDate.data.data;
            const bahias_reservadas = [];

            data = data.map(reserva => {
                reserva.HORA_ENTRADA = new Date(`${reserva.FECHA} ${reserva.HORA_ENTRADA}`);
                reserva.HORA_SALIDA = new Date(`${reserva.FECHA} ${reserva.HORA_SALIDA}`);
                reserva.BAHIAS = JSON.parse(reserva.BAHIAS);
                reserva.BAHIAS = reserva.BAHIAS.map(bahia => {
                    return {
                        ID_RESERVA: reserva.ID,
                        ...bahia,
                        STATUS: reserva.STATUS,
                        HORA_ENTRADA: reserva.HORA_ENTRADA,
                        HORA_SALIDA: reserva.HORA_SALIDA,
                    }
                });
                bahias_reservadas.push(...reserva.BAHIAS);
                return reserva;
            });

            return bahias_reservadas;
        },
        async obtenerCheckIns(dateString) {
            const checkinsByDate = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/checkins/bydate/?fecha=${dateString}`);

            if (!checkinsByDate.data.data) {
                return [];
            }

            let data = checkinsByDate.data.data;
            const bahias_reservadas = [];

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
                bahias_reservadas.push(...checkin.BAHIAS);
                return checkin;
            });

            return bahias_reservadas;
        },
        getStatusBahiasGlobales() {
            const horaSelect = new Date(`${this.FECHA} ${this.HORA}`);
            const horaSelect2 = new Date(`${this.FECHA} ${this.HORA2}`);
            const now = new Date();
            if (horaSelect > horaSelect2) {
                this.error_rango_horas = true;
                return;
            } else {
                this.error_rango_horas = false;
            }
            const siguienteHoraString = moment(horaSelect2).add(1, 'hour').format('HH:00:00');
            const siguienteHoraString2 = moment(now).add(-3, 'minute').format('HH:mm:00');
            const horaSiguiente = new Date(`${this.FECHA} ${siguienteHoraString}`);
            const porExpirar = new Date(`${this.FECHA} ${siguienteHoraString2}`);

            this.bahias = this.bahias.map(bahia => {
                let bahias_reservadas = this.bahias_reservadas.filter(bahia_reservada => bahia_reservada.ID === bahia.ID);
                
                //  Bloqueo de piso completo en hora específica
                if (this.FECHA === BLOQUEO_PISO1.fecha && this.pisos.find(p => p.ID === bahia.ID_PISO)?.NOMBRE === BLOQUEO_PISO1.pisoNombre && horaSelect.getHours()  < BLOQUEO_PISO1.hFin && horaSelect2.getHours() > BLOQUEO_PISO1.hIni) {
                    bahia.status = 'ocupada';
                    bahia.bahias_reservadas = [{
                        HORA_ENTRADA: new Date(`${BLOQUEO_PISO1.fecha} 10:00:00`),
                        HORA_SALIDA : new Date(`${BLOQUEO_PISO1.fecha} 12:00:00`)
                    }];
                    return bahia;            // salta al siguiente
                }

                // Bloqueo de bahías específicas en fecha específica (todo el dia)
                const bloqueo = BLOQUEOS.find(b => b.fecha === this.FECHA);
                if (bloqueo && bloqueo.ids.includes(Number(bahia.ID))) {
                    bahia.status = 'ocupada';
                    bahia.bahias_reservadas = [{
                        HORA_ENTRADA: new Date(`${bloqueo.fecha} 00:00:00`),
                        HORA_SALIDA : new Date(`${bloqueo.fecha} 23:59:59`)
                    }];
                    return bahia;        
                }

                // Bloqueo de bahías específicas en horas específicas
                if (this.FECHA === BLOQ_P1_NOCHE.fecha && BLOQ_P1_NOCHE.ids.includes(Number(bahia.ID)) && horaSelect.getHours()  < BLOQ_P1_NOCHE.hFin && horaSelect2.getHours() > BLOQ_P1_NOCHE.hIni) {
                    bahia.status = 'ocupada';
                    bahia.bahias_reservadas = [{
                        HORA_ENTRADA: new Date('2025-06-05 19:00:00'),
                        HORA_SALIDA : new Date('2025-06-05 22:00:00')
                    }];
                    return bahia;
                }

                if (bahias_reservadas.length === 0) {
                    bahia.bahias_reservadas = [];
                    bahia.status = 'disponible';
                    return bahia;
                };

                bahias_reservadas = bahias_reservadas.filter(bahia_reservada => {
                    // if (horaSelect >= bahia_reservada.HORA_ENTRADA && horaSelect < bahia_reservada.HORA_SALIDA) {
                    //     return true;
                    // }
                    // return false;
                    if (horaSelect >= bahia_reservada.HORA_ENTRADA && horaSelect < bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    if (horaSelect2 > bahia_reservada.HORA_ENTRADA && horaSelect2 < bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    if (horaSelect <= bahia_reservada.HORA_ENTRADA && horaSelect2 >= bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    return false;
                });
                bahia.bahias_reservadas = bahias_reservadas;
                if (bahias_reservadas.length > 0) {
                    let tiempo_restante = moment(bahias_reservadas[0].HORA_SALIDA).diff(moment(porExpirar), 'minutes');
                    bahia.estado = '';
                    if (tiempo_restante < 10 && tiempo_restante > 0) {
                        bahia.estado = 'Quedan ' + tiempo_restante + ' min.';
                    }
                    if (bahias_reservadas[0].ESTADO == "true") {
                        bahia.status = 'reservada';

                    } else {
                        bahia.status = 'ocupada';
                    }


                } else {
                    bahia.status = 'disponible';
                }
                //        console.log(bahia);
                return bahia;
            });
            this.bahias = this.bahias.map(bahia => {
                
                //  Bloqueo de piso completo en hora específica
                if (this.FECHA === BLOQUEO_PISO1.fecha && this.pisos.find(p => p.ID === bahia.ID_PISO)?.NOMBRE === BLOQUEO_PISO1.pisoNombre && horaSelect.getHours()  < BLOQUEO_PISO1.hFin &&
                    horaSelect2.getHours() > BLOQUEO_PISO1.hIni
                ) {
                    bahia.status = 'ocupada';
                    bahia.bahias_reservadas = [{
                        HORA_ENTRADA: new Date(`${BLOQUEO_PISO1.fecha} 10:00:00`),
                        HORA_SALIDA : new Date(`${BLOQUEO_PISO1.fecha} 12:00:00`)
                    }];
                    return bahia;            // salta al siguiente
                }
                
                // Bloqueo de bahías específicas en fecha específica (todo el dia)
                const bloqueo = BLOQUEOS.find(b => b.fecha === this.FECHA);
                if (bloqueo && bloqueo.ids.includes(Number(bahia.ID))) {
                    bahia.status = 'ocupada';
                    bahia.bahias_reservadas = [{
                        HORA_ENTRADA: new Date(`${bloqueo.fecha} 00:00:00`),
                        HORA_SALIDA : new Date(`${bloqueo.fecha} 23:59:59`)
                    }];
                    return bahia;         
                }

                // Bloqueo de bahías específicas en horas específicas
                [BLOQ_MAY29_AM, BLOQ_MAY30_PM, BLOQ_P1_NOCHE ].some(bloq => {
                if (
                    this.FECHA === bloq.fecha &&
                    bloq.ids.includes(Number(bahia.ID)) &&
                    horaSelect.getHours()  < bloq.hFin &&
                    horaSelect2.getHours() > bloq.hIni
                ) {
                    bahia.status = 'ocupada';
                    bahia.bahias_reservadas = [{
                    HORA_ENTRADA: new Date(`${bloq.fecha} ${String(bloq.hIni).padStart(2,'0')}:00:00`),
                    HORA_SALIDA : new Date(`${bloq.fecha} ${String(bloq.hFin).padStart(2,'0')}:00:00`)
                    }];
                    return true;   
                }
                return false;
                });
                if (bahia.status === 'ocupada') return bahia;
                if (bahia.status === 'reservada') return bahia;

                let bahias_reservadas = this.bahias_reservadas.filter(bahia_reservada => bahia_reservada.ID === bahia.ID);
                if (bahias_reservadas.length === 0) return bahia;


                bahias_reservadas = bahias_reservadas.filter(bahia_reservada => {
                    if (horaSiguiente >= bahia_reservada.HORA_ENTRADA && horaSiguiente < bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    return false;
                });

                bahia.bahias_reservadas = bahias_reservadas;
                if (bahias_reservadas.length > 0) {
                    bahia.status = 'reservada';
                }

                return bahia;
            });

        },
        async gestionarBahiasModal() {
            const dateSelected = new Date(`${this.reservacion_modal.FECHA} 00:00:00`);
            const dateString = moment(dateSelected).format('YYYY-MM-DD');

            const reservaciones = await this.obtenerReservaciones(dateString);
            const checkins = await this.obtenerCheckIns(dateString);
            this.bahias_reservadas_modal = [];
            this.bahias_reservadas_modal = [...reservaciones, ...checkins];

            this.getStatusBahias();
            await this.verificarCruce();
        },
        async verificarCruce() {
            let flag_ocupada = false;
            const bahias_ocupadas = this.bahias_modal.filter(bahia => bahia.status === 'ocupada').map(bahia => bahia.ID);
            this.reservacion_modal.BAHIAS.forEach(bahia => {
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
        // para el proceso de re-compra
        getStatusBahias() {
            const HORA_ENTRADA = new Date(`${this.reservacion_modal.FECHA} ${this.reservacion_modal.HORA_ENTRADA}`);
            const HORA_SALIDA = new Date(`${this.reservacion_modal.FECHA} ${this.reservacion_modal.HORA_SALIDA}`);
            // this.horas_error = HORA_ENTRADA < HORA_SALIDA;
            const siguienteHoraString = moment(HORA_SALIDA).add(15, 'minutes').format('HH:mm:00');
            const horaSiguiente = new Date(`${this.FECHA} ${siguienteHoraString}`);

            this.bahias_modal = this.bahias_modal.map(bahia => {
                let bahias_reservadas = this.bahias_reservadas_modal.filter(bahia_reservada => bahia_reservada.ID == bahia.ID);
                //console.log(bahias_reservadas);
                // bahias_reservadas_modal = bahias_reservadas_modal.filter( bahia_reservada => {});
                if (bahias_reservadas.length === 0) {
                    bahia.bahias_reservadas = [];
                    bahia.status = 'disponible';
                    return bahia;
                };

                if (this.reservacion_modal.tipo == 'checkin') {
                    bahias_reservadas = bahias_reservadas.filter(bahiaCheckin => {
                        if (!bahiaCheckin.ID_CHECKIN) return true;
                        return bahiaCheckin.ID_CHECKIN !== this.reservacion_modal.ID;
                    });
                }

                if (this.reservacion_modal.tipo == 'reservacion') {
                    bahias_reservadas = bahias_reservadas.filter(bahiaReserva => {
                        if (!bahiaReserva.ID_RESERVA) return true;
                        return bahiaReserva.ID_RESERVA !== this.reservacion_modal.ID;
                    });
                }

                bahias_reservadas = bahias_reservadas.sort((a, b) => a.HORA_ENTRADA - b.HORA_ENTRADA);
                bahia.bahias_reservadas = bahias_reservadas;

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


            this.bahias_modal = this.bahias_modal.map(bahia => {
                if (bahia.status === 'ocupada') return bahia;

                let bahias_reservadas = this.bahias_reservadas_modal.filter(bahia_reservada => bahia_reservada.ID === bahia.ID);
                if (bahias_reservadas.length === 0) return bahia;

                if (this.reservacion_modal.tipo === 'checkin') {
                    bahias_reservadas = bahias_reservadas.filter(bahiaCheckin => {
                        if (!bahiaCheckin.ID_CHECKIN) return true;
                        return bahiaCheckin.ID_CHECKIN !== this.reservacion_modal.ID;
                    });
                }

                if (this.reservacion_modal.tipo === 'reservacion') {
                    bahias_reservadas = bahias_reservadas.filter(bahiaReserva => {
                        if (!bahiaReserva.ID_RESERVA) return true;
                        return bahiaReserva.ID_RESERVA !== this.reservacion_modal.ID;
                    });
                }

                bahias_reservadas = bahias_reservadas.filter(bahia_reservada => {
                    if (horaSiguiente >= bahia_reservada.HORA_ENTRADA && horaSiguiente < bahia_reservada.HORA_SALIDA) {
                        return true;
                    }
                    return false;
                });

                bahia.bahias_reservadas = bahias_reservadas;
                if (bahias_reservadas.length > 0) {
                    bahia.status = 'reservada';
                }

                return bahia;
            });
        },
        getHorasSalidaModal() {
            const horaSalida = new Date(`${this.reservacion_modal.FECHA} ${this.reservacion_modal.HORA_SALIDA}`);
            const horaSalidaString = moment(horaSalida).format('HH:mm:00');
            const horas_salida = [horaSalidaString];
            const bahias_reservadas = this.bahias_modal.filter(bahia => bahia.status == 'reservada');
            if(bahias_reservadas.length > 0) return horas_salida;
            horas_salida.push(moment(horaSalida).add(60, 'minutes').format('HH:mm:00'));         

            return horas_salida;
        },
        stylesByStatus(status) {
            const styles = {
                'disponible': { text: 'Disponible', bg_color: 'bg-light-light', button: 'btn-primary' },
                'reservada': { text: 'Reservada', bg_color: 'bg-light-warning', button: 'btn-primary' },
                'ocupada': { text: 'Ocupada', bg_color: 'bg-light-danger', button: 'btn-primary' },
            };
            return styles[status] || { text: '', bg_color: '', button: '' };
        },
        // filtrarBahiaPorPiso(idPiso) {
        //     let bahias = this.bahias.filter(bahia => bahia.ID_PISO === idPiso);
        //     bahias = bahias.map(bahia => {
        //         bahia.styles = this.stylesByStatus(bahia.status);
        //         if (bahia.status === 'disponible') {
        //             bahia.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin`;
        //         } else if (bahia.bahias_reservadas?.length > 0) {
        //             bahia.precio_BAHIA = bahia.bahias_reservadas[0].PRECIO;
        //             if (bahia.bahias_reservadas[0].ID_CHECKIN) {
        //                 bahia.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin&id_checkin=${bahia.bahias_reservadas[0].ID_CHECKIN}`;
        //             } else if (bahia.bahias_reservadas[0].ID_RESERVA) {
        //                 bahia.styles.url = `./?view=golfhub-checkin&menu=golfhub-checkin&id_reserva=${bahia.bahias_reservadas[0].ID_RESERVA}`;
        //             }
        //         }
        //         return bahia;
        //     });
        //     // return [];
        //     return bahias;
        // },
        filtrarBahiasPorPisoModal(nombrePiso) {
            let bahias = [];
            const piso = this.pisos.find(element => element.NOMBRE === nombrePiso);
            if (piso) {
                bahias = this.bahias_modal.filter(bahia => bahia.ID_PISO === piso.ID && bahia.status !== 'ocupada');
            } else {
                return [];
            }
            return bahias;
        },
        filterPisos(idxBahia) {
            let pisos = [];
            if (this.reservacion_modal.ZONA === 'simulador') {
                pisos = this.pisos.filter(piso => piso.NOMBRE.startsWith('Simulador'));
                this.reservacion_modal.BAHIAS[idxBahia].PISO = pisos[0].NOMBRE;
            } else {
                pisos = this.pisos.filter(piso => piso.NOMBRE.startsWith('Piso'));
            }
            return pisos;
        },
        estaAgregada(bahiaId, idxBahiaAgregada) {
            const agregadaIdx = this.reservacion_modal.BAHIAS.findIndex((bahiaAgregada, idx) => bahiaAgregada.ID === bahiaId && idx !== idxBahiaAgregada);
            return agregadaIdx >= 0;
        },
        agregar_bahia() {
            if (this.reservacion_modal.BAHIAS.length >= 2) return;
            this.reservacion_modal.BAHIAS.push({
                ID: "", NOMBRE: "", PISO: "", JUGADORES: 1, PRECIO: "",
                COSTO_EXTRA: "", EXTRA: 0, TIPO: "", CLIENTES: [{ idx: 1, ID: '', NOMBRE: '', EMAIL: '' }], INVITADO: "", SUBTOTAL: 90
            }
            );
        },
        eliminar_bahia(idx) {
            this.reservacion_modal.BAHIAS.splice(idx, 1);
        },
        adminClientes(bahia) {
            const lengthClientes = bahia.JUGADORES;
            while (bahia.CLIENTES.length !== lengthClientes) {
                if (bahia.CLIENTES.length < lengthClientes) {
                    bahia.CLIENTES.push({ idx: bahia.CLIENTES.length + 2, ID: '', NOMBRE: '', EMAIL: '' });
                } else {
                    bahia.CLIENTES.pop();
                }
            }
        },
        async obtenerReservaById(data_checkin) {
            let url = `${GLOBAL_APISERVER}/private/golfhub/`;
            if (data_checkin.tipo === 'reservacion') {
                url += `reservacion/by_id/?id=${data_checkin.ID}`;
            } else if (data_checkin.tipo === 'checkin') {
                url += `checkin/by_id/?id=${data_checkin.ID}`;
            }
            const respReservacion = await axios.get(url);

            if (respReservacion.data.response !== 'success') return;
            const data = respReservacion.data.data[0];
            this.reservacion_modal.BAHIAS = [];

            this.reservacion_modal.ID = data.ID;
            this.reservacion_modal.ZONA = data.ZONA;
            this.reservacion_modal.FECHA = data.FECHA;
            this.reservacion_modal.HORA_ENTRADA = data.HORA_ENTRADA;
            this.reservacion_modal.HORA_SALIDA = data.HORA_SALIDA;
            this.reservacion_modal.HORA_SALIDA_BD = data.HORA_SALIDA;
            this.reservacion_modal.TIPO_PAGO = data.TIPO_PAGO || 'mercadopago';
            this.cliente_modal = {
                EMAIL: data.EMAIL,
                NOMBRE: data.NOMBRE,
                WHATSAPP: data.WHATSAPP,
                ID: data.ID_CLIENTE,
            };

            data.BAHIAS = JSON.parse(data.BAHIAS);
            data.BAHIAS.forEach(bahia => {
                let clientes = [];
                if (bahia.CLIENTES.length == 0) {

                    for (let i = 0; i < bahia.JUGADORES; i++) {
                        clientes.push({ idx: i + 1, ID: '', NOMBRE: '', EMAIL: '' });
                    }
                } else {

                    clientes = bahia.CLIENTES
                }
                this.subtotal = parseFloat(bahia.COSTO_EXTRA) + parseFloat(data.TOTAL);
                this.reservacion_modal.BAHIAS.push({
                    ID: bahia.ID , NOMBRE: bahia.NOMBRE, PISO: bahia.PISO, JUGADORES: bahia.JUGADORES, PRECIO: bahia.PRECIO,
                    COSTO_EXTRA:bahia.COSTO_EXTRA, EXTRA: 0,TIPO:bahia.TIPO || '', CLIENTES: clientes,HORA_SALIDA: bahia.HORA_SALIDA || data.HORA_SALIDA, INVITADO: bahia.INVITADO}
                );
            });

        },

        llenarCheckin(bahia) {

            const now = new Date();
            this.reservacion_modal.title_modal = 'Datos del checkin';
            this.reservacion_modal.tipo = 'nuevo';

            this.reservacion_modal.ZONA = bahia.TIPO === 'simulador' ? 'simulador' : 'driving zone';
            this.reservacion_modal.FECHA = moment(now).format('YYYY-MM-DD');
            this.reservacion_modal.HORA_ENTRADA = moment(now).format('HH:mm:00');
            this.reservacion_modal.HORA_SALIDA = moment(now).add(1, 'hours').format('HH:mm:00');
            this.reservacion_modal.TIPO_PAGO = 'efectivo';
            this.reservacion_modal.BAHIAS = [];
            this.cliente_modal = {
                EMAIL: '',
                NOMBRE: '',
                WHATSAPP: '',
                ID: '',
            };
            this.agregar_bahia();
            const piso = this.pisos.find(piso => piso.ID === bahia.ID_PISO);
            this.reservacion_modal.BAHIAS[0].PISO = piso.NOMBRE;
            this.reservacion_modal.BAHIAS[0].ID = bahia.ID;

            $("#modal-ver-reserva").modal("show");

        },

        stringHoras(bahia) {
            if (!bahia.bahias_reservadas) return '';
            const horaEntrada = bahia.bahias_reservadas[0].HORA_ENTRADA;
            const horaSalida = bahia.bahias_reservadas[0].HORA_SALIDA;
            return `${moment(horaEntrada).format('HH:mm')} - ${moment(horaSalida).format('HH:mm')}`;
        },

        async verReserva(bahia) {

            if (bahia.bahias_reservadas[0].ID_RESERVA) {
                this.reservacion_modal.title_modal = 'Datos de la reservacion';
                this.reservacion_modal.tipo = 'reservacion';
                await this.obtenerReservaById({
                    tipo: 'reservacion',
                    ID: bahia.bahias_reservadas[0].ID_RESERVA,
                });
            } else if (bahia.bahias_reservadas[0].ID_CHECKIN) {
                this.reservacion_modal.title_modal = 'Datos del checkin';
                this.reservacion_modal.tipo = 'checkin';
                await this.obtenerReservaById({
                    tipo: 'checkin',
                    ID: bahia.bahias_reservadas[0].ID_CHECKIN,
                });
            }
            $('#modal-ver-reserva').on('shown.bs.modal', (event) => {
                window.location = `#bahiaReservada${bahia.ID}`;
            });
            $("#modal-ver-reserva").modal("show");



        },
        async buscarCliente(cliente) {
            this.search_cliente_error = false;
            this.cliente_buscado = { ID: '', NOMBRE: '', EMAIL: '' };
            this.cliente_point = cliente;
            $("#modal-buscar-usuario").modal("show");
        },
        elegirCliente(clienteElegido) {
            const duplicado = this.verificarClienteDuplicado(clienteElegido.ID)
            if (duplicado && this.cliente_point !== this.cliente_modal && clienteElegido.ID !== this.cliente_point.ID) {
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
            const clientes = this.reservacion_modal.BAHIAS.map(bahia => bahia.CLIENTES).flat();
            const duplicado = clientes.findIndex(cliente => cliente.ID == IdCliente);
            return duplicado >= 0;
        },
        async guardarCheckin() {

            const validacionesFinales = await this.validaciones();

            if (!validacionesFinales) return;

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
            const postCheckin = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/checkin/`, post_data);

            if (postCheckin.data.response === 'success') {
                await this.showAlert({ icon: 'success', title: 'Checkin registrado', text: 'Se ha registrado correctamente el checkin' });
                window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
            } else {
                await this.showAlert({ icon: 'error', title: 'Algo salió mal', text: 'El checkin no ha sido registrado, intente de nuevo' });
                window.location = './?view=golfhub-checkin&menu=golfhub-checkin';
            }

        },
        async guardarDataCheckin() {
            let horas_extra = 0;
            if(this.reservacion_modal.BAHIAS.length != 1 && this.reservacion_modal.HORA_SALIDA_BD!=this.reservacion_modal.HORA_SALIDA){
                horas_extra = 1;
            }
            const bahias_format = this.formatBahias();
            const post_data = {
                ID_CLIENTE: this.cliente_modal.ID,
                TIPO_PAGO: this.reservacion_modal.TIPO_PAGO,
                ZONA: this.reservacion_modal.ZONA,
                TOTAL: this.reservacion_modal.TOTAL,
                FECHA: this.reservacion_modal.FECHA,
                HORA_ENTRADA: this.reservacion_modal.HORA_ENTRADA,
                HORA_SALIDA: this.reservacion_modal.HORA_SALIDA,
                BAHIAS: JSON.stringify(bahias_format),
            };

            if (this.reservacion_modal.tipo === 'nuevo') {
                const postCheckin = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/checkin/`, post_data);

                if (postCheckin.data.response === 'success') {
                    await this.showAlert({ icon: 'success', title: 'Checkin registrado', text: 'Se ha registrado correctamente el checkin' });
                    window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
                } else {
                    await this.showAlert({ icon: 'error', title: 'Algo salió mal', text: 'El checkin no ha sido registrado, intente de nuevo' });
                    window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
                }
                return;
            }


            let url = `${GLOBAL_APISERVER}/private/golfhub/`;
            url += this.reservacion_modal.tipo === 'checkin'
                ? `checkin/?id=${this.reservacion_modal.ID}`
                : `reservacion/?id=${this.reservacion_modal.ID}`;
            const postCheckin = await axios.put(url,post_data);
            if(postCheckin.data.response === 'success') {
                if(horas_extra == 1){
                    await this.alertHoras();
                }
                await this.showAlert({icon: 'success', title: 'Datos guardados', text: 'Se ha guardado tu información correctamente'});
                window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
            } else {
                await this.showAlert({ icon: 'error', title: 'Algo salió mal', text: 'No se ha guardado correctamente tu información, intente de nuevo' });
                window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
            }
        },
        formatBahias() {
            let bahias_reservadas = this.reservacion_modal.BAHIAS;
            bahias_reservadas = bahias_reservadas.map(bahia_reservada => {
                const bahiaAux = this.bahias_modal.find(bahia => bahia.ID === bahia_reservada.ID);
                const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);

                const clientesAux = bahia_reservada.CLIENTES.map(cliente => {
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
                    PRECIO: bahiaAux.PRECIO,
                    TIPO: (bahia_reservada.JUGADORES > 1) || this.reservacion_modal.ZONA === 'simulador' ? '' : bahia_reservada.TIPO,
                    COSTO_EXTRA: pisoAux.COSTO_EXTRA,
                    EXTRA: bahia_reservada.EXTRA || 0,
                    CLIENTES: clientesAux,
                    HORA_SALIDA: bahia_reservada.HORA_SALIDA,
                    INVITADO: bahia_reservada.INVITADO
                }
            });
            return bahias_reservadas;
        },
        addExtraBahia(ind) {
            this.reservacion_modal.BAHIAS.forEach((bahia,index) => {
                if(ind==index){
                    if(bahia.PISO=="Simuladores"){
                        bahia.EXTRA += 350;
                    }else if(bahia.TIPO=="Infantil"){
                        bahia.EXTRA += 100;
                    }else{
                        bahia.EXTRA += 200;
                    }
                    this.reservacion_modal.HORA_SALIDA = bahia.HORA_SALIDA;
                }
            });
        },
        async gestionarCheckout(action, index) {
            const now = new Date();
            const HORA_SALIDA = moment(now).format('HH:mm:00');
            if (action === 'data') {
                const queryParam = this.reservacion_modal.tipo === 'checkin' ?
                    `id_checkin=${this.reservacion_modal.ID}` :
                    `id_reserva=${this.reservacion_modal.ID}`;
                window.location = `?view=golfhub-checkin&menu=golfhub-checkin&${queryParam}`;
                return;
            }
            let url = `${GLOBAL_APISERVER}/private/golfhub/`;
            let url2 = url + 'checkout/envio_correo/';
            let put_data = {};
            let post_data = {};
            let bahiaId = this.reservacion_modal.BAHIAS[index].ID;

            const horaActual = moment(now).format('HH:mm:00');
            const putDataHoraSalida = {
                ID: this.reservacion_modal.ID,
                HORA_SALIDA: horaActual 
            };

            if (this.reservacion_modal.tipo === 'checkin') {
                url += 'checkin/put_checkout/';
                put_data = { HORA_SALIDA, ID_CHECKIN: this.reservacion_modal.ID, ID_BAHIA: bahiaId };
                post_data = {
                    mail: this.cliente_modal.EMAIL,
                    name: this.cliente_modal.NOMBRE,
                    fecha: this.reservacion_modal.FECHA,
                    hora: this.reservacion_modal.HORA_ENTRADA
                };
            } else {
                url += 'reservacion/put_finalizar/';
                put_data = { HORA_SALIDA, ID_RESERVACION: this.reservacion_modal.ID, ID_BAHIA: bahiaId };
                post_data = {
                    mail: this.cliente_modal.EMAIL,
                    name: this.cliente_modal.NOMBRE,
                    fecha: this.reservacion_modal.FECHA,
                    hora: this.reservacion_modal.HORA_ENTRADA
                };
            }
            $("#modal-ver-reserva").modal("hide");
            const respCheckout = await axios.put(url, put_data);

            // Actualizar hora de salida
            try {
                const respPUTHoraSalida = axios.put(`${GLOBAL_APISERVER}/private/golfhub/actualizar-hora-salida/`, putDataHoraSalida);
                if (respPUTHoraSalida.data.response === 'success') {
                    console.log('PUT Correcto');
                } else {
                    console.log('PUT Error');
                }
            } catch (error) {
                console.error('Error en la solicitud PUT:', error);
            }

            if (respCheckout.data.response === 'success') {
                // await axios.post(url2, post_data);
                await this.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Se ha realizado el checkout' });

                setTimeout(function() {
                    window.location = '';  
                }, 2000);  

            } else {
                await this.showAlert({ icon: 'error', title: '¡Algo anda mal!', text: 'Algo salió mal, intente de nuevo' });
            }
        },
        async showAlert(opts) {
            return Swal.fire({
                ...opts,
                showConfirmButton: false,
                timer: 1500,
            });
        },
        async alertHoras(){
            return Swal.fire({
                icon: 'info', 
                title: 'Advertencia', 
                text: 'Tu reservación se actualizó con la hora extra añadida',
                showConfirmButton: false,
                timer: 3000,
                });
        },
        irACheckin(id_bahia) {
            window.location.href = `./?view=golfhub-checkin&menu=golfhub-checkin&id_bahia=${id_bahia}`;
          }

    },
});

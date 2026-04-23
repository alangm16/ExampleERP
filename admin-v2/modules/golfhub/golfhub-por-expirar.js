axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

const vueApp = new Vue({
    el: '#vue-content',
    data: {
        fecha: '',
        hora_inicio: '',
        hora_final: '',
        horas_finales: [],
        hora_seleccionada: 1,
        bahias: [],
        bahias_reservadas: [],
        bahias_por_expirar: [],
        table: {},
    },
    async mounted() {
        // administración de fechas
        const now = new Date();
        this.fecha = moment(now).format('YYYY-MM-DD');
        this.getDate();
        this.intervalDate();

        // obtención de datos
        await this.gestionarReservaciones();
        this.filtrarBahiasExpirar();
        this.generarTabla();

    },
    watch: {
        async hora_inicio() {
            this.hora_final = this.change_hora_final;
            await this.gestionarReservaciones();
            this.filtrarBahiasExpirar();
            this.updateTable();
        },
        async hora_final() {
            await this.gestionarReservaciones();
            this.filtrarBahiasExpirar();
            this.updateTable();
        }
    },
    computed: {
        change_hora_final() {
            const hora_seleccionada = this.horas_finales.find(hora => hora.value === this.hora_seleccionada);
            return hora_seleccionada.hora_final;
        }
    },
    methods: {
        getDate() {
            const now = new Date();
            this.hora_inicio = moment(now).format('HH:mm:00');
            if(this.hora_final === '') {
                this.hora_final = moment(now).add(10, 'minutes').format('HH:mm:00');
            }
            this.horas_finales = [];
            for(let i = 1; i <= 3; i++) {
                const hora_final = moment(now).add(10 * i, 'minutes').format('HH:mm:00')
                this.horas_finales.push({value: i, text: `${i*10} minutos`, hora_final});
            }
        },
        intervalDate() {
            setInterval(()=> {
                this.getDate();
            }, 60000);
        },
        async gestionarReservaciones() {
            const checkins = await this.obtenerCheckIns(this.fecha);
            const reservaciones = await this.obtenerReservaciones(this.fecha);
            this.bahias_reservadas = [...checkins, ...reservaciones];
            this.bahias_reservadas = this.bahias_reservadas.sort((a,b) => a.HORA_SALIDA - b.HORA_SALIDA);
            console.log(this.bahias_reservadas);
        },
        async obtenerCheckIns(dateString) {
            const checkinsByDate = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/checkins/bydate/?fecha=${dateString}`);
            
            if (!checkinsByDate.data.data) {
                return [];
            }

            let data = checkinsByDate.data.data;

            let bahias_reservadas = [];

            data = data.map(checkin => {
                checkin.HORA_ENTRADA = new Date(`${checkin.FECHA} ${checkin.HORA_ENTRADA}`);
                checkin.HORA_SALIDA = new Date(`${checkin.FECHA} ${checkin.HORA_SALIDA}`);
                checkin.TIEMPO_RESTANTE = this.getTiempoRestante(checkin.HORA_SALIDA);
                checkin.BAHIAS = JSON.parse(checkin.BAHIAS);
                checkin.BAHIAS = checkin.BAHIAS.map(bahia => {
                    return {
                        ID_CHECKIN: checkin.ID,
                        ...bahia,
                        HORA_ENTRADA: checkin.HORA_ENTRADA,
                        HORA_SALIDA: checkin.HORA_SALIDA,
                        TIEMPO_RESTANTE: checkin.TIEMPO_RESTANTE,
                    }
                });
                bahias_reservadas.push(...checkin.BAHIAS);
                return checkin;
            });
            return bahias_reservadas;
        },
        
        async obtenerReservaciones(dateString) {
            const reservasByDate = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservaciones/bydate/checkin/?fecha=${dateString}`);
            if (!reservasByDate.data.data) {
                return [];
            }

            let data = reservasByDate.data.data;

            let bahias_reservadas = [];

            data = data.map(reserva => {
                reserva.HORA_ENTRADA = new Date(`${reserva.FECHA} ${reserva.HORA_ENTRADA}`);
                reserva.HORA_SALIDA = new Date(`${reserva.FECHA} ${reserva.HORA_SALIDA}`);
                reserva.TIEMPO_RESTANTE = this.getTiempoRestante(reserva.HORA_SALIDA);
                reserva.BAHIAS = JSON.parse(reserva.BAHIAS);
                reserva.BAHIAS = reserva.BAHIAS.map(bahia => {
                    return {
                        ID_RESERVA: reserva.ID,
                        ID_CHECKIN: reserva.ID,
                        ...bahia,
                        HORA_ENTRADA: reserva.HORA_ENTRADA,
                        HORA_SALIDA: reserva.HORA_SALIDA,
                        TIEMPO_RESTANTE: reserva.TIEMPO_RESTANTE,
                    }
                });
                bahias_reservadas.push(...reserva.BAHIAS);
                return reserva;
            });
            return bahias_reservadas;
        },

        filtrarBahiasExpirar() {
            
            const HORA_ENTRADA = new Date(`${this.fecha} ${this.hora_inicio}`);
            const HORA_SALIDA = new Date(`${this.fecha} ${this.hora_final}`);


            const bahias_por_expirar = this.bahias_reservadas.filter( bahia_reservada => {
                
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
                // if(bahia_reservada.HORA_SALIDA >= HORA_ENTRADA && bahia_reservada.HORA_SALIDA <= HORA_SALIDA) {
                //     return true;
                // }
                // return false;
            });

            this.bahias_por_expirar = bahias_por_expirar;
        },
        generarTabla() {
            this.table = $('#datatable-bahias').DataTable({
                searching: false,
                responsive: true,
                dom: 'ftip',
                pageLength: 100,
                data: this.bahias_por_expirar,
                columns: [
                    {data: 'ID', width: "5%",
                    render: function(data, type, full, meta) { 
                        return `
                            <label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                <input type="checkbox" value="1">
                                <span></span>
                            </label>
                            `;
                    }},
                    {data: 'NOMBRE', width: "19%", render : function(data, type, row, meta) {
                      
                        return `<div class="font-weight-bolder font-size-lg mb-0">${data}</div>`;
                    }},
                    {data: 'HORA_ENTRADA', width: "19%", render: (data, type, row, meta) => {
                        const hora_entrada = moment(data).format('HH:mm:00');
                        return `<div class="text-center font-size-lg mb-0">${hora_entrada}</div>`;
                    }},
                    {data: 'HORA_SALIDA', width: "19%", render: (data, type, row, meta) => {
                        const hora_salida = moment(data).format('HH:mm:00');
                        return `<div class="text-center font-size-lg mb-0">${hora_salida}</div>`;
                    }},
                    {data: 'ID_CHECKIN', width: "19%", render : function(data, type, row, meta) {
                        return `<div class="text-center font-size-lg mb-0">${data}</div>`;
                    }},
                    {data: 'TIEMPO_RESTANTE', width: "19%", render : function(data, type, row, meta) {
                        return `<div class="text-center font-size-lg mb-0">${data} ${data > 1 ? 'minutos': 'minuto'}</div>`;
                    }},
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    // search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty:      "No se encontraron bahías",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No se encontraron registros",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
                columnDefs: [
                    {
                        targets: -1,
                        orderable: false,
                    }
                ],
            });                    
            $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-bahias').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
            });
            $('#datatable-bahias').on('click','tr',function(){
                var data = $('#datatable-bahias').DataTable().row(this).data();
                if(data.ID_RESERVA) {
                    window.location.href = "./?view=golfhub-checkin&menu=golfhub-checkin&id_reserva="+data.ID_RESERVA;            
                } else {
                    window.location.href = "./?view=golfhub-checkin&menu=golfhub-checkin&id_checkin="+data.ID_CHECKIN;            
                }
                console.log("ok");
                console.log(data.ID);
            });
            KTApp.unblockPage();
        },
        updateTable() {
            this.table.clear();
            this.table.rows.add(this.bahias_por_expirar);
            this.table.draw();
        },
        getTiempoRestante(date) {
            const now = new Date();
            const minutosRestantes =  ((date - now) / 1000) / 60;
            return Math.round(minutosRestantes);
        }
    }

});
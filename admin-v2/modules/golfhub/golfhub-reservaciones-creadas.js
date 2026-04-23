axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        reservacion: {
            ID: '',
            ZONA: 'driving zone',
            FECHA: '',
            HORA_ENTRADA: '',
            HORA_SALIDA: '',
            TIPO_PAGO: 'efectivo',
            TIPO_TARJETA: '',
            BAUCHER: '',
            MONTO: '',
            CAMBIO: 0,
            OTRO: '',
            BAHIAS: [],
            TOTAL: 0,
        },
        cliente: {
            ID: '',
            EMAIL: '',
            NOMBRE: '',
            WHATSAPP: '',
        },
        table: "",
        pisos: [],
        bahias: []
    },
    computed: {
        dataBahias() {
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
                const bahiaAux = this.bahias.find(bahia => bahia.ID === bahia_reservada.ID);
                const pisoAux = this.pisos.find(piso => piso.NOMBRE === bahia_reservada.PISO);
                return {
                    NOMBRE: bahiaAux.NOMBRE,
                    PISO: pisoAux.NOMBRE,
                    JUGADORES: bahia_reservada.JUGADORES,
                    PRECIO: bahia_reservada.PRECIO,
                    EXTRA: pisoAux.COSTO_EXTRA,
                    SUBTOTAL: parseFloat(bahia_reservada.PRECIO) + parseFloat(pisoAux.COSTO_EXTRA),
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
    mounted: function () {
        let th = this;
        this.obtener_reservaciones();
        this.obtenerPisos();
        this.obtenerBahias();
        $("#datatable-reservaciones").on("click", ".pagar-reservacion", function() {
            th.pagarReservacion(this.value);
        });
    },
    methods: {
        obtener_reservaciones: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            axios.get(GLOBAL_APISERVER + "/private/golfhub/reservaciones/creadas/")
                .then(response => {
                    this.crear_tabla(response.data.data);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        crear_tabla: function(reservaciones) {
            this.table = $('#datatable-reservaciones').DataTable({
                responsive: true,
                data: reservaciones,
                columns: [
                    {data: 'NOMBRE',
                        render: function(data, type, row, meta) {
                            return `<p class="mb-0">${data}</p><p class="mb-0 text-muted">${row["EMAIL"]}</p>`;
                        }
                    },
                    {data: 'FECHA', 
                        render: function (data, type, row, meta) {
                            const fecha = new Date(data.replaceAll("-", "/")).toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' });
                            return ` <span class="font-weight-boldest">${fecha}</span>
                                de <span class="font-weight-boldest">${row["HORA_ENTRADA"]}</span> a <span class="font-weight-boldest">${row["HORA_SALIDA"]}</span>
                            `;
                        }
                    },
                    {data: 'ZONA'},
                    {data: 'TOTAL', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    {data: 'ID'},
                    {data: 'BAHIAS', width: "15%", className: "dt-center", render: function(data, type, full, meta) {
                        let bahias = JSON.parse(data);
                        let size = bahias.length;
                        let bahias_template = "";
                        for (let j = 0; j < size ; j++) {
                            bahias_template += `<span class="font-weight-bold text-dark-75 text-hover-primary d-block"><span class="mr-1">${bahias[j].NOMBRE}.</span> <span class="mr-1">Jugadores: ${bahias[j].JUGADORES}.</span> <span class="mr-1">Precio: $${bahias[j].PRECIO}</span> Extra por piso $${bahias[j].COSTO_EXTRA}</span>`;
                        }
                        data = bahias_template;
                        return data;
                    }},
                    {data: 'WHATSAPP'}
                ],
                order: [
                    [1, "DESC"]
                ],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(_TOTAL_ registros con estos filtros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                },
                columnDefs: [
                    {
                        targets: 4,
                        orderable: false,
                        render: function(data, type, row, meta) { 
                            return `<button value="${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 pagar-reservacion" data-toggle="tooltip" data-placement="top" data-original-title="Pagar">
                            <i class="fab fa-amazon-pay"></i>
                            </button>
                            `;
                        },
                    }
                ],
            });
        },
        pagarReservacion: async function(idReservacion) {
            const respReservacion = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservacion/by_id/?id=${idReservacion}`);
            if(respReservacion.data.response === 'success') {
                this.reservacion.ID = respReservacion.data.data[0].ID;
                this.reservacion.ZONA = respReservacion.data.data[0].ZONA;
                this.reservacion.FECHA = respReservacion.data.data[0].FECHA;
                this.reservacion.HORA_ENTRADA = respReservacion.data.data[0].HORA_ENTRADA;
                this.reservacion.HORA_SALIDA = respReservacion.data.data[0].HORA_SALIDA;
                this.reservacion.BAHIAS = JSON.parse(respReservacion.data.data[0].BAHIAS);
                this.reservacion.TOTAL = respReservacion.data.data[0].TOTAL;
                this.cliente.ID = respReservacion.data.data[0].ID_CLIENTE;
                this.cliente.EMAIL = respReservacion.data.data[0].EMAIL;
                this.cliente.NOMBRE = respReservacion.data.data[0].NOMBRE;
                this.cliente.WHATSAPP = respReservacion.data.data[0].WHATSAPP;
            }
            $("#modal-reservacion").modal("show");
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
        calcular_cambio(){
            this.reservacion.CAMBIO =  this.reservacion.MONTO - this.reservacion.TOTAL;
            if(this.reservacion.CAMBIO < 0 ){
                this.reservacion.CAMBIO = 0;       
            }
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
        async confirmarPago() {
            if(this.reservacion.TIPO_PAGO === 'efectivo'){
                if(this.reservacion.MONTO === ''){
                    Swal.fire("Falta el monto","Por favor ingresa el monto", "info");
                    return
                }
                if(parseFloat(this.reservacion.MONTO) != parseFloat(this.reservacion.TOTAL) && this.reservacion.CAMBIO === 0){
                    Swal.fire("Monto insuficiente","Por favor ingresa un monto por lo menos igual al total", "info");
                    return
                }
            }else if(this.reservacion.TIPO_PAGO === 'tarjeta'){
                if(this.reservacion.TIPO_TARJETA === ''){
                    Swal.fire("Falta tipo de tarjeta","Por favor elije un tipo de tarjeta", "info");
                    return
                }
                if(this.reservacion.BAUCHER === ''){
                    Swal.fire("Falta el baucher","Por favor ingresa el baucher", "info");
                    return
                }
            }else if(this.reservacion.TIPO_PAGO === 'otro'){
                console.log(this.reservacion.OTRO);
                if(this.reservacion.OTRO === ''){
                    Swal.fire("Falta referencia","Por favor ingresa la referencia", "info");
                    return
                }
            }
            const put_data = {
                ID: this.reservacion.ID,
                TIPO_PAGO: this.reservacion.TIPO_PAGO,
                OTRO: this.reservacion.OTRO,
                TIPO_TARJETA: this.reservacion.TIPO_TARJETA,
                BAUCHER: this.reservacion.BAUCHER,
                MONTO: this.reservacion.MONTO,
                CAMBIO: this.reservacion.CAMBIO,
                STATUS: 'pagada'
            };
            const respPago = await axios.put(GLOBAL_APISERVER + "/private/golfhub/reservacion/pagar/", put_data);
            if(respPago.data.response === 'success') {
                setTimeout(function(){
                    location.reload();
                },3000);
                $("#modal-reservacion").modal("hide");
                Swal.fire("Pago exitoso","El pago se realizó correctamente", "success");
            }else if(respPago.data.response === 'error') {
                Swal.fire("Algo salió mal","Por favor vuelve a intentarlo", "error");
            }else if(respPago.data == 0){
                Swal.fire("Algo salió mal","Parece que existe un cruce de horario.", "error");
            }
        },
        cerrarModalReservacion() {
            this.reservacion.ZONA = 'driving zone';
            this.reservacion.FECHA = '';
            this.reservacion.HORA_ENTRADA = '';
            this.reservacion.HORA_SALIDA = '';
            this.reservacion.TIPO_PAGO = 'efectivo';
            this.reservacion.TIPO_TARJETA = '';
            this.reservacion.BAUCHER = '';
            this.reservacion.MONTO = '';
            this.reservacion.CAMBIO = 0;
            this.reservacion.OTRO = '';
            this.reservacion.BAHIAS = [];
            this.reservacion.TOTAL = 0;
            this.cliente.ID = '';
            this.cliente.EMAIL = '';
            this.cliente.NOMBRE = '';
            this.cliente.WHATSAPP = '';
        }
    },
});
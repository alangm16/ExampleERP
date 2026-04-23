axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

const appReserva = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hi Vue',
        id_bahia: null,
        id_reserva: null,
        id_checkin: null,
        reserva: null,
        urlService: '',
        reservacion: {},
        zonas_disponibles: [
            { text: 'Driving zone', value: 'driving zone' },
            { text: 'Simulador', value: 'simulador' },
        ],
        pagos_disponibles: [
            { text: 'Efectivo', value: 'efectivo' },
            { text: 'Tarjeta', value: 'tarjeta' },
        ],
        clientes: [],
        cliente_buscado: { ID: '', NOMBRE: '', EMAIL: '' },
        cliente_point: {},
        cliente_no_encontrado: false,
        cliente_principal: { ID: '', NOMBRE: '', EMAIL: '' },
        bahia: {},
    },
    async mounted() {

        await this.getRequestID();

    },

    methods: {
        async getRequestID() {
            if (id_bahia) {
                this.id_bahia = id_bahia;
                this.urlService = 'checkin/';
                await this.getBahia();
                return;
            } else if (id_reserva) {
                this.id_reserva = id_reserva;
                this.urlService = 'reservacion/bahias/';
                await this.getReservacion();
                return;
            } else if (id_checkin) {
                this.id_checkin = id_checkin;
                this.urlService = 'checkin/bahias/';
                await this.getCheckin();
                return;
            } else {
                console.log('Sin nada');
                window.location = './';
            }
        },

        mapReservacion(data) {
            this.reservacion.BAHIAS = JSON.parse(this.reservacion.BAHIAS);
            this.reservacion.BAHIAS = this.reservacion.BAHIAS.map(bahia => {

                bahia.CLIENTES.length = bahia.JUGADORES;

                let idx = 0
                for (cliente of bahia.CLIENTES) {
                    if (!cliente || cliente.ID.length === 0) {
                        this.clientes.push({ idx, bahiaID: bahia.ID, ID: '', NOMBRE: '', EMAIL: '' })
                    } else {
                        this.clientes.push({ idx, bahiaID: bahia.ID, ...cliente });
                    }
                    idx++;
                }

                return bahia;
            });
        },

        async getCheckin() {
            const reserva = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/checkin/by_id/?id=${this.id_checkin}`);

            if (!reserva.data.data[0]) return;

            this.reservacion = reserva.data.data[0];
          this.mapReservacion();
        },

        async getReservacion() {
            const reserva = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/reservacion/by_id/?id=${this.id_reserva}`);

            if (!reserva.data.data[0]) return;

            this.reservacion = reserva.data.data[0];
            this.mapReservacion();
        },

        buscarCliente(cliente) {
            this.cliente_point = cliente;
            $("#modal-buscar-usuario").modal("show");
            return cliente;
        },

        filterClientesByBahiaId(bahiaId) {
            return this.clientes.filter(cliente => cliente.bahiaID === bahiaId);
        },

        async buscarClienteDB() {
            const respCliente = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/cliente/by_term/?term=${this.cliente_buscado.EMAIL}`);
           console.log(respCliente);
            const cliente = respCliente.data.data[0];
             if (!cliente) {
                this.cliente_no_encontrado = true;
                return;
            } 

            this.cliente_no_encontrado = false;
            this.cliente_buscado = { ...respCliente.data.data[0] };

            if (this.id_bahia) {
                this.reservacion.NOMBRE = this.cliente_buscado.NOMBRE;
            }

            this.cliente_point.ID = this.cliente_buscado.ID;
            this.cliente_point.NOMBRE = this.cliente_buscado.NOMBRE;
            this.cliente_point.EMAIL = this.cliente_buscado.EMAIL;

            this.cliente_buscado = { ID: '', NOMBRE: '', EMAIL: '' };
            $('#modal-buscar-usuario').modal('hide');

        },

        async actualizarReserva() {

            if (this.urlService !== 'checkin/') {

                this.reservacion.BAHIAS = this.reservacion.BAHIAS.map(bahia => {
                    bahia.CLIENTES = this.clientes.filter(cliente => cliente.bahiaID === bahia.ID).map(cliente => {
                        return {
                            ID: cliente.ID,
                            NOMBRE: cliente.NOMBRE,
                            EMAIL: cliente.EMAIL,
                        };
                    });
    
                    return bahia;
                });
    
    
                const put_data = {
                    BAHIAS: JSON.stringify(this.reservacion.BAHIAS),
                };

                const editarBahia = await axios.put(`${GLOBAL_APISERVER}/private/golfhub/${this.urlService}?id=${this.reservacion.ID}`,
                    put_data);
                console.log(editarBahia.data);
                if(editarBahia.data.response === 'success') {
                    this.showAlert({
                        title: "¡Excelente!",
                        text: "Jugadores agregados",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    });
                } else {
                    this.showAlert({
                        title: "¡Algo salió mal!",
                        text: "Verifica que los datos sean correctos",
                        icon: "error",
                        comfirmButtonText: "Ok"
                    });
                }
            } else {
                this.insertarCheckin();
            }

        },

        async insertarCheckin() {
            const post_data = {...this.reservacion};
            post_data.ID_ClIENTE = this.cliente_principal.ID;
            this.bahia.SUBTOTAL = parseFloat(this.bahia.PRECIO) + parseFloat(this.bahia.COSTO_EXTRA);
            this.bahia.SUBTOTAL = Math.round(this.bahia.SUBTOTAL);
            post_data.BAHIAS = [this.bahia];
            post_data.BAHIAS[0].CLIENTES = this.clientes.map( cliente => {
                delete cliente.idx;
                return cliente;
            });
            delete post_data.NOMBRE;
            post_data.BAHIAS = JSON.stringify(post_data.BAHIAS);
            console.log(post_data);


            const postCheckin = await axios.post(`${GLOBAL_APISERVER}/private/golfhub/${this.urlService}`,post_data);
            if(postCheckin.data.response === "success") {
                this.showAlert({
                    title: "¡Excelente!",
                    text: "Checkin agregado",
                    icon: "success",
                    comfirmButtonText: "Ok"
                });
            } else {
                this.showAlert({
                    title: "¡Algo no va bien!",
                    text: "Verifica que la información sea correcta",
                    icon: "error",
                    comfirmButtonText: "Ok"
                });
            }

        },

        async getBahia() {
            let bahia = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/bahia/?id=${this.id_bahia}`);
            const pisos = await this.getPisos();


            const now = new Date();
            this.reservacion = {
                ID_ClIENTE: '',
                NOMBRE: '',
                TIPO_PAGO: '',
                ZONA: '',
                TOTAL: 0,
                FECHA: moment(now).format('YYYY-MM-DD'),
                HORA_ENTRADA: moment(now).format('HH:00:00'),
                HORA_SALIDA: moment(now).add(1, 'hours').format('HH:00:00'),
            };

            const dataBahia = bahia.data.data;
            dataBahia.PISO = pisos.find(piso => piso.ID === dataBahia.ID_PISO).NOMBRE;

            this.bahia = {
                ID: dataBahia.ID,
                NOMBRE: dataBahia.NOMBRE,
                PISO: dataBahia.PISO,
                JUGADORES: 0,
                PRECIO: dataBahia.PRECIO,
                COSTO_EXTRA: 0,
                TIPO: "",
                CLIENTES: []
            };
        },

        async getPisos() {
            const pisos = await axios.get(`${GLOBAL_APISERVER}/private/golfhub/pisos/`);

            return pisos.data.data;
        },

        changeJugadoresBahia() {

            this.clientes.length = this.bahia.JUGADORES;
            let idx = 0
            for (cliente of this.clientes) {
                if (!cliente || cliente.ID.length === 0) {
                    this.clientes[idx] = { idx, ID: '', NOMBRE: '', EMAIL: '' };
                } else {
                    this.clientes[idx] = { idx, ...cliente };
                }
                idx++;
            }
        },

        async showAlert(opts) {
            const alerta = await Swal.fire(opts);
            
            if(alerta.isConfirmed && opts.icon === 'success') {
                window.location = './?view=golfhub-mapa-bahias&menu=golfhub-mapa-bahias';
            }
        },

    },
});
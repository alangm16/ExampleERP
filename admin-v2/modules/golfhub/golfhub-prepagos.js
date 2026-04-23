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
        cliente: {
            ID: '',
            EMAIL: '',
            NOMBRE: '',
            WHATSAPP: '',
        },
        configuraciones: [],
        search_cliente_error: false,
        cliente_buscado: { ID: '', NOMBRE: '', EMAIL: '', TERM: '' },
        loading_cliente: false,
        clientes_encontrados: [],
        search_cliente_message: '',
        usuario_a_agregar: {},
        paquete:{
            ID: '',
            VISITAS: '',
            TOTAL_VISITAS:'',
            VIGENCIA: '', 
            PRECIO: '', 
            fechaVencimiento: '',
            DIAS_REGALO:'',
        },  
        visitas: [], 
        visitasSeleccionadas: null, 
        prepago:{
            TIPO_PAGO: 'efectivo',
            MONTO: '',
            CAMBIO: 0,
        },
        prepagos: [],
    },
    watch: {
        'cliente_buscado.TERM': {
            async handler(value = '') {
                this.search_cliente_error = false;
                $('#clientes_items').scrollTop(0);
                if(value.length > 3) {
                    this.loading_cliente = true;
                    const respClientes = await axios
                    .get(GLOBAL_APISERVER + `/private/golfhub/cliente/by_term/?term=${this.cliente_buscado.TERM}`);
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
        
    },
    mounted: function () {
        let th = this;
        $("#agregar_usuario").on("click", function() {
            th.show_modal_nuevo_usuario();
        });
        this.get_visitas();
        this.cargarPrepagos();
    },
    methods: {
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
        
        async show_modal_nuevo_usuario() {
            $("#modal-nuevo-usuario-label").html("Agregar usuarios");
            $("#modal-nuevo-usuario").modal("show");
            $("#txtNombre").val("");
            $("#txtEmail").val("");
            $("#txtWhatsApp").val("");
            $("#txtFecha").val("");
            $("#txtSexo").val("");
            $("#txtPais").val("");
            
            this.usuario_a_agregar = {};
            KTApp.unblockPage();
        },
        async guardar_usuario() {
            if(!this.usuario_a_agregar.NOMBRE) return toastr.error("Escribe Nombre");
            if(!this.usuario_a_agregar.EMAIL) return toastr.error("Escribe Email");
            if(!this.usuario_a_agregar.WHATSAPP) return toastr.error("Escribe WhatsApp");
            if(!this.usuario_a_agregar.FECHA_NACIMIENTO) return toastr.error("Escribe Fecha de Nacimiento");
            if(!this.usuario_a_agregar.PAIS) return toastr.error("Escribe Pais");

            let post_data = {
                name: this.usuario_a_agregar.NOMBRE,
                email: this.usuario_a_agregar.EMAIL,
                whatsapp: this.usuario_a_agregar.WHATSAPP,
                fechaNacimiento: this.usuario_a_agregar.FECHA_NACIMIENTO,
                pais: this.usuario_a_agregar.PAIS,

            }

            axios
                .post(GLOBAL_APISERVER + `/private/golfhub/clientes/`, post_data)
                .then(response => {
                    if(response.data.response === "error") {
                        return toastr.error(response.data.message);  
                    } 
                    Swal.fire("¡Excelente!", "Usuario registrado correctamente", "success");
                    // Llamar a la función elegirCliente() con los datos guardados
                    this.elegirCliente({
                        NOMBRE: this.usuario_a_agregar.NOMBRE,
                        EMAIL: this.usuario_a_agregar.EMAIL,
                        WHATSAPP: this.usuario_a_agregar.WHATSAPP,
                        ID: response.data.id
                    });
                    $('#modal-nuevo-usuario').modal('hide');
                })
                .catch(error => {
                    console.error('Error al registrar el usuario:', error);
                });
        },
        get_visitas: async function()
        {
            axios
                .get(GLOBAL_APISERVER + `/private/golfhub/numVisitas/`)
                .then(response =>{
                    const data = response.data.data;
                    // Iterar sobre los datos y extraer el campo VISITAS
                    data.forEach(item => {
                        this.visitas.push(item.VISITAS);
                    });
                })
                .catch(error => {
                    console.error('Error al obtener las visitas:', error);
                });
        },
        datosPaquete: function() {
            axios
                .get(GLOBAL_APISERVER + `/private/golfhub/datosPaquete/?visitas=${this.visitasSeleccionadas}`)
                .then(response => {
                    const data = response.data.data;
                    this.paquete.ID = data[0].ID;
                    this.paquete.VISITAS = data[0].VISITAS;
                    this.paquete.VIGENCIA = data[0].DIAS_VIGENCIA;
                    this.paquete.PRECIO = data[0].PRECIO;
                    this.paquete.DIAS_REGALO = data[0].DIAS_REGALO;

                    let fechaActual = new Date();
                    const diasVigencia = parseInt(this.paquete.VIGENCIA);
                    const fechaVencimiento = new Date(fechaActual.getTime() + (diasVigencia * 24 * 60 * 60 * 1000));
                    this.paquete.fechaVencimiento = fechaVencimiento.toISOString().split('T')[0]; // Formato yyyy-mm-dd
                    
                    const visitas = parseInt(this.paquete.VISITAS);
                    const diasRegalo = parseInt(this.paquete.DIAS_REGALO);
                    this.paquete.TOTAL_VISITAS = visitas + diasRegalo;
                })
                .catch(error => {
                    console.error('Error al obtener los datos del paquete:', error);
                });
        },
        calcular_cambio(){
            this.prepago.CAMBIO =  this.prepago.MONTO - this.paquete.PRECIO;
            if(this.prepago.CAMBIO < 0 ){
                this.prepago.CAMBIO = 0;       
            }
        },

        cargarPrepagos: function() {
            axios
                .get(GLOBAL_APISERVER + `/private/golfhub/prepagos/`)
                .then(response => {
                    this.prepagos = response.data.data;
                })
                .catch(error => {
                    console.error('Error al obtener la lista de prepagos:', error);
                });
        },
        
        async crearPrepago() {
            if(this.cliente.ID === ''){
                Swal.fire("Faltan datos del cliente", "Por favor ingresa los datos del cliente", "info");
                return;
            }
            if(this.paquete.ID === ''){
                Swal.fire("Faltan datos del paquete", "Por favor ingresa los datos del paquete", "info");
                return;
            }

            const clienteEnPrepagos = this.prepagos.find(prepago => prepago.ID_CLIENTE === this.cliente.ID && prepago.EMAIL === this.cliente.EMAIL);
            if (clienteEnPrepagos) {
                const clienteSinVisitas = this.prepagos.find(prepago => prepago.ID_CLIENTE === this.cliente.ID && prepago.VISITAS == 0);
                if (clienteSinVisitas){
                    this.updatePrepago();
                }else{
                    Swal.fire("¡Error!", "El cliente cuenta con un prepago de visitas vigente", "warning");
                }
            } else {
                this.insertPrepago();
            }
            
            this.cliente.ID = '';
            this.cliente.EMAIL = '';
            this.cliente.NOMBRE = '';
            this.cliente.WHATSAPP = '';
            this.paquete.ID = '';
            this.paquete.VISITAS = '';
            this.paquete.TOTAL_VISITAS = '',
            this.paquete.VIGENCIA = '';
            this.paquete.PRECIO = '';
            this.paquete.fechaVencimiento = '';
            this.paquete.DIAS_REGALO = '',
            this.visitasSeleccionadas = '';
            this.prepago.TIPO_PAGO = 'efectivo';
            this.prepago.MONTO = '';
            this.prepago.CAMBIO = '';
        },
        insertPrepago: async function() {
            const post_data = {
                ID_PAQUETE_PREPAGO: this.paquete.ID,
                ID_CLIENTE: this.cliente.ID,
                NOMBRE: this.cliente.NOMBRE,
                EMAIL: this.cliente.EMAIL,
                VISITAS: this.paquete.TOTAL_VISITAS,
                TIPO_PAGO: this.prepago.TIPO_PAGO,
                VIGENCIA: this.paquete.VIGENCIA,
                TOTAL: this.paquete.PRECIO,
            };

            axios
                .post(GLOBAL_APISERVER + `/private/golfhub/prepago/`, post_data)
                .then(response=>{
                    if(response.data.response === "error"){
                        Swal.fire("¡Error!", response.data.message, "warning");
                        return;  
                    } 
                    Swal.fire("¡Excelente!", "Se creó el prepago", "success");
                    location.reload();
                })
                .catch(error=>{
                    console.error('Error al insertar el prepago', error);
                });
        },
        
        updatePrepago: async function() {
            const put_data = {
                ID_PAQUETE_PREPAGO: this.paquete.ID,
                VISITAS: this.paquete.TOTAL_VISITAS,
                TIPO_PAGO: this.prepago.TIPO_PAGO,
                VIGENCIA: this.paquete.VIGENCIA,
                TOTAL: this.paquete.PRECIO,
            };
            axios
                .put(GLOBAL_APISERVER + `/private/golfhub/prepago/?ID=${this.cliente.ID}`, put_data)
                .then(response => {
                    if(response.data.response === "error"){
                        Swal.fire("¡Error!", response.data.message, "warning");
                        return;  
                    } 
                    Swal.fire("Excelente!","Se actualizó el prepago", "success");
                    location.reload();
                })
                .catch(error => {
                    console.error('Error al actualizar el prepago', error);
                });           
        },
    }
});
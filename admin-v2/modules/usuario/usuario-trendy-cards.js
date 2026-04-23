axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

new bootstrap.Tooltip(document.getElementById('tooltip-clave'), {})

var app = new Vue ({
    el: '#vue-content',
    data:{
        clave:'',
        cliente: {
            ID: '',
            EMAIL: '',
            NOMBRE: '',
        },
        cliente_buscado: { ID: '', NOMBRE: '', EMAIL: '', TERM: '' },
        cliente_point: {},
        clientes_encontrados: [],
        search_cliente_error: false,
        search_cliente_message: '',
        loading_cliente: false,
    },
    watch: {
        'cliente_buscado.TERM': {
            async handler(value = '') {
                this.search_cliente_error = false;
                $('#clientes_items').scrollTop(0);
                if(value.length > 3) {
                    this.loading_cliente = true;
                    const respClientes = await axios
                    .get(`${GLOBAL_APISERVER}/private/buzzmexico/usuario/by_term/?term=${this.cliente_buscado.TERM}`);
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
    methods:{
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
            this.cliente_point.ID = clienteElegido.ID;
            this.cliente_point.NOMBRE = clienteElegido.NOMBRE;
            this.cliente_point.EMAIL = clienteElegido.EMAIL;

            this.cliente_buscado = { ID: '', NOMBRE: '', EMAIL: '' };
            this.cliente_point = {};
            $('#modal-buscar-usuario').modal('hide');
        },

        saveTrendyCard: async function() {
            const response = await axios.put(GLOBAL_APISERVER + '/private/buzzmexico/redireccion_admin/', {
                CLAVE: this.clave,
                ID_USUARIO: this.cliente.ID
            })
        
            const data = response.data
        
            if (data.response === 'error')
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                }).then(() => {window.location.reload()})
            else
                Swal.fire({
                    title: 'Éxito',
                    text: data.message,
                    icon: 'success',
                }).then(() => {window.location.reload()})
        },
    }
});
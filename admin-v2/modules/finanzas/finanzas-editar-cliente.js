axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoCliente: true,
        cliente: {
            ID: null,
            NOMBRE_CLIENTE: "",
        },
        //repo: GLOBAL_PUBLIC_REPO,
    },
    mounted: async function() {
        KTApp.blockPage({
            overlayColor: '#000000',
            state: 'primary',
            message: 'Procesando...'
        });

        if(id) {
            this.vistaNuevoCliente = false;
            this.cliente.ID = id;
            await this.obtenerCliente();
        }

        KTApp.unblockPage();
    },
    methods: {
        obtenerCliente: async function() {
            
            await axios
                .get(`${GLOBAL_APISERVER}/private/finanzas/cliente/?id=${this.cliente.ID}`)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.cliente = response.data.data;

                    //console.log(this.cliente);
                })
                .catch(error => {
                    console.log(error);
                });
            
        },

        guardarCliente: async function(opcion) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .post(`${GLOBAL_APISERVER}/private/finanzas/cliente/`, this.cliente)
                .then(async response => {
                    if(response.data.response === "error") return toast.error(response.data.message);
                    KTApp.unblockPage();
                    await Swal.fire("¡Excelente!", "Nuevo cliente añadido", "success");
                    if(opcion === 1) {
                        return location.href = `./?view=finanzas-editar-cliente&menu=finanzas-clientes&id=${response.data.id}`;
                    }
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                })
            
        },
        editarCliente: async function(opcion) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .put(`${GLOBAL_APISERVER}/private/finanzas/cliente/`, this.cliente)
                .then(async response => {
                    if(response.data.response === "error") return toast.error(response.data.message);
                    KTApp.unblockPage();
                    await Swal.fire("¡Excelente!", "Cambios guardados", "success");
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
            
        },
  
        opciones: function(opcion) {
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtenerCliente(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=finanzas-editar-cliente&menu=finanzas-clientes"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=finanzas-clientes&menu=finanzas-clientes"; }
            
        },
    },
});
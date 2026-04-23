axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoSubscriptor: true,
        subscriptor: {
            ID: null,
            NOMBRE: "",
            EMAIL: "",
            NOTAS: ""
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
            this.vistaNuevoSubscriptor = false;
            this.subscriptor.ID = id;
            await this.obtener_subscriptor();
        }

        KTApp.unblockPage();
    },
    methods: {
        obtener_subscriptor: async function() {
            
            await axios
                .get(`${GLOBAL_APISERVER}/private/website/subscriptor/?id=${this.subscriptor.ID}`)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.subscriptor = response.data.data;

                    console.log(this.subscriptor);
                })
                .catch(error => {
                    console.log(error);
                });
            
        },

        guardar_subscriptor: async function(opcion) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .post(`${GLOBAL_APISERVER}/private/website/subscriptor/`, this.subscriptor)
                .then(async response => {
                    if(response.data.response === "error") return toast.error(response.data.message);
                    KTApp.unblockPage();
                    await Swal.fire("¡Excelente!", "Nuevo subscriptor añadido", "success");
                    if(opcion === 1) {
                        return location.href = `./?view=website-editar-subscriptor&menu=website-subscriptores&id=${response.data.id}`;
                    }
                    this.opciones(opcion);
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                })
            
        },
        editar_subscriptor: async function(opcion) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .put(`${GLOBAL_APISERVER}/private/website/subscriptor/`, this.subscriptor)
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
            if(opcion === 1) { return this.obtener_subscriptor(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=website-editar-subscriptor&menu=website-subscriptores"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=website-subscriptores&menu=website-subscriptores"; }
            
        },
    },
});
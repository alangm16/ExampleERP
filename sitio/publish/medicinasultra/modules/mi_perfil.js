axios.defaults.headers.common['token'] = "36ccb15e53dab717908508d5a727371805e"; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
// axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-content',
    data: {
        nombre_usuario: "",
        cliente: [],
        showModal: false,
        password: "",
        id_usuario:"",
        direccion:"",
        telefono:"",
        informacion:"",
    },
    mounted: function ()
    {

        this.get_detalles_usuario();
        
    },
    methods: {
        get_detalles_usuario: async function()
        {
            let response = await axios.get(global_apiserver + '/public/usuarios/get/usuario/?email=' + usuario);
            if(response.data.response == "success")
            {
                this.nombre_usuario = response.data.data.NOMBRE;
                this.id_usuario= response.data.data.ID;
                this.cliente = response.data.data;
             
            }
            let data = {
                ID: this.id_usuario,
            }
            let response2 = await axios.get(global_apiserver + '/public/nodum/usuario/informacion-especifica/?id='+ data.ID);
            if(response2.data.response == "success")
            {            
                this.informacion = response2.data.message;
                this.direccion = response2.data.message.DIRECCION; 
                this.telefono = response2.data.message.TELEFONO_1;
            }
        },
        mostrarModal: function() {
            this.showModal = true;
        },
        cerrarModal: function(){
            this.showModal = false;
        },
        confirmarCambio: async function(){
            try
            {
                const request_url = new URL(global_apiserver + '/public/nodum/verificar-contrasena/');
                let data =  {
                                ID: this.id_usuario,
                                password: this.password
                };

                let response = null;
                response = await axios.post(request_url, data);

                if (response.data.response == "success")
                {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    setTimeout(() => {
                        Swal.close();
                    }, 3000);
                    window.location.href = 'restablecer_contraseña';
                }else{
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    setTimeout(() => {
                        Swal.close();
                    }, 3000);
                }
            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
            this.password = "";
            this.showModal = false;  
        }
        }
    });

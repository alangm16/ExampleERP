axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        //Variables requeridas para cualquier formulario
        vistaIsNuevo: true,
        id: null,
        errors_inputs: [],
        //Variables de acuerdo con el formaulario
        textNombre: "",
        textTipo: "",
        parques: [],
        parque: "",
        area: ""
    },
    mounted: async function(){
        this.id = id;
        // Se activa el flujo para actualizar un registro exsitente
        if(id) {
            this.vistaIsNuevo = false;
            this.obtener_proveedores();
        }
        // se activa el flujo para insertar un nuevo registro
        else{
            this.vistaIsNuevo = true;
        }
        this.obtener_parques();
    },
    methods: {
        cancel: async function (){
            //Variables requeridas para cualquier formulario
            this.vistaIsNuevo = true,
            this.id = null,
            this.errors_inputs = [],
            //Variables de acuerdo con el formaulario
            this.textNombre = "",
            this.textTipo = ""
        },
        obtener_parques: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_parques_filtro_superadmin/');            
            this.parques = response.data.data;            
        },
        obtener_proveedores: async function() {
            let th = this;
            await axios.get(GLOBAL_APISERVER + "/private/zonaepi/get_proveedor_by_id/?id="+id)
            .then(response => {
                console.log(response.data.proveedor);   
                let proveedor = response.data.proveedor;
                document.getElementById("textRS").value = proveedor.RAZON_SOCIAL;
                document.getElementById("textRFC").value = proveedor.RFC;
                document.getElementById("textTELEFONO").value = proveedor.TELEFONO;
                document.getElementById("textEMAIL").value = proveedor.EMAIL;
                document.getElementById("textCONTACTO").value = proveedor.CONTACTO;
                this.parque = proveedor.ID_PARQUE;                
                if (proveedor.AREA == null){
                    this.area = "";
                }
                else{
                    this.area = proveedor.AREA;
                }                
            })
            this.id = id;
            this.$forceUpdate();  

        },
        guardar: async function() {
            let th = this;

            //Si es nuevo, se inserta
            if (th.vistaIsNuevo) { //Voy a insertar
                let data = {
                    RAZON_SOCIAL: document.getElementById("textRS").value,
                    RFC: document.getElementById("textRFC").value,
                    TELEFONO: document.getElementById("textTELEFONO").value,
                    EMAIL: document.getElementById("textEMAIL").value,
                    CONTACTO: document.getElementById("textCONTACTO").value,
                    PARQUE: this.parque,
                    AREA: this.area,
                    CASE: 1
                }
                console.log(data);
                await axios.post(GLOBAL_APISERVER + "/private/zonaepi/insert_proveedores/",data)
                .then(response => {
                    console.log(response);
                    if(response.data.response == "success"){
                        Swal.fire({
                            title: '¡Excelente!',
                            text: 'Proveedor Insertado',
                            icon: 'success',
                            showConfirmButton: true,
                            textConfirmButton: 'Aceptar'
                        }).then(value => {
                            if(value.isConfirmed){                            
                                location.reload();
                            }
                        })
                    }else{
                        Swal.fire({
                            title: 'Error',
                            text: 'No se ha podido insertar el proveedor, intenta más tarde',
                            icon: 'error',
                            showConfirmButton: true,
                            textConfirmButton: 'Aceptar'
                        });
                    }
                }).catch(error => {
                    console.log(error);
                });
            }
            //Si no es nuevo, es por qué ya existe y se actualiza
            else { //Voy a actualizar
                let data = {
                    RAZON_SOCIAL: document.getElementById("textRS").value,
                    RFC: document.getElementById("textRFC").value,
                    TELEFONO: document.getElementById("textTELEFONO").value,
                    EMAIL: document.getElementById("textEMAIL").value,
                    CONTACTO: document.getElementById("textCONTACTO").value,
                    PARQUE: this.parque,
                    AREA: this.area,
                    CASE: 0,
                    ID: this.id
                }
                console.log(data);
                await axios.post(GLOBAL_APISERVER + "/private/zonaepi/insert_proveedores/",data)
                .then(response => {
                    console.log(response);
                    if(response.data.response == "success"){
                        Swal.fire({
                            title: '¡Excelente!',
                            text: 'Se edito la información del Proveedor',
                            icon: 'success',
                            showConfirmButton: true,
                            textConfirmButton: 'Aceptar'
                        }).then(value => {
                            if(value.isConfirmed){                            
                                location.reload();
                            }
                        })
                    }else{
                        Swal.fire({
                            title: 'Error',
                            text: 'No se ha podido editar el proveedor, intenta más tarde',
                            icon: 'error',
                            showConfirmButton: true,
                            textConfirmButton: 'Aceptar'
                        });
                    }
                }).catch(error => {
                    console.log(error);
                });
            }

            
        }
    },
});
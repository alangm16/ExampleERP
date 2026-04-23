axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        clientes: [],
        cliente_a_agregar: {}, // agregar nuevo cliente
        op_nuevo_cliente: 'nuevo',
        op_parque: [], 
        parques: [],
        vistaNuevoCliente: true
    },
    mounted: function() { // init
        let th = this;
        this.obtener_parques();
        if(id) {
            this.obtener_cliente(id);
            th.obtener_parques_actuales(id);
            th.op_nuevo_cliente = "existente";
            th.vistaNuevoCliente = false;
        }
   
    },
    methods: {
        obtener_cliente: function(id_cliente) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/cliente/?id="+id_cliente)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE_CONTACTO, TELEFONO_CONTACTO, EMAIL_CONTACTO, RFC,NOMBRE_EMPRESA, DIRECCION_EMPRESA, RAZON_SOCIAL } = response.data.data[0];
                    $("#txtNombre").val(NOMBRE_CONTACTO);
                    $("#txtTel").val(TELEFONO_CONTACTO);
                    $("#txtEmail").val(EMAIL_CONTACTO);
                    $("#txtRFC").val(RFC);
                    $("#txtEmpresa").val(NOMBRE_EMPRESA);
                    $("#txtRazon").val(RAZON_SOCIAL);
                    $("#txtDir").val(DIRECCION_EMPRESA);
                    this.cliente_a_agregar.ID = ID;
                    this.cliente_a_agregar.NOMBRE = NOMBRE_CONTACTO;
                    this.cliente_a_agregar.EMPRESA = NOMBRE_EMPRESA;
                    this.cliente_a_agregar.RAZON_SOCIAL = RAZON_SOCIAL;
                    this.cliente_a_agregar.TELEFONO = TELEFONO_CONTACTO;
                    this.cliente_a_agregar.EMAIL = EMAIL_CONTACTO;
                    this.cliente_a_agregar.RFC = RFC;
                    this.cliente_a_agregar.DIRECCION = DIRECCION_EMPRESA;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_cliente: function(opcion) {
            let th = this;
            let valoresCheck = [];
            $("input[type=checkbox]:checked").each(function(){
                valoresCheck.push(this.value);
            });
            if(!this.cliente_a_agregar.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.cliente_a_agregar.TELEFONO) return toastr.error("Escribe un teléfono");
            if(!this.cliente_a_agregar.EMAIL) return toastr.error("Escribe un email");
            if(!this.cliente_a_agregar.RFC) return toastr.error("Escribe un RFC");
            if(!this.cliente_a_agregar.EMPRESA) return toastr.error("Escribe nombre de empresa");
            if(!this.cliente_a_agregar.DIRECCION) return toastr.error("Escribe la dirección");
            if(this.op_nuevo_cliente === "existente") {
                let put_data = {
                    ID: this.cliente_a_agregar.ID,
                    NOMBRE_CONTACTO: this.cliente_a_agregar.NOMBRE,
                    TELEFONO_CONTACTO: this.cliente_a_agregar.TELEFONO,
                    EMAIL_CONTACTO: this.cliente_a_agregar.EMAIL,
                    RFC: this.cliente_a_agregar.RFC,
                    NOMBRE_EMPRESA: this.cliente_a_agregar.EMPRESA,
                    RAZON_SOCIAL: this.cliente_a_agregar.RAZON_SOCIAL,
                    DIRECCION_EMPRESA: this.cliente_a_agregar.DIRECCION,
                    ID_PARQUE: valoresCheck
                }
                axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/cliente/", put_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        }                        
                        Swal.fire("Excelente!","Cliente editado", "success");                         
                        th.opciones(opcion);
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
            else if(this.op_nuevo_cliente === "nuevo") {
                let post_data = {
                    NOMBRE_CONTACTO: this.cliente_a_agregar.NOMBRE,
                    TELEFONO_CONTACTO: this.cliente_a_agregar.TELEFONO,
                    EMAIL_CONTACTO: this.cliente_a_agregar.EMAIL,
                    RFC: this.cliente_a_agregar.RFC,
                    NOMBRE_EMPRESA: this.cliente_a_agregar.EMPRESA,
                    RAZON_SOCIAL: this.cliente_a_agregar.RAZON_SOCIAL,
                    DIRECCION_EMPRESA: this.cliente_a_agregar.DIRECCION,
                    ID_PARQUE: valoresCheck
                }  
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/cliente/", post_data)
                    .then(response => {
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        }                                             
                        Swal.fire("Excelente!","Cliente agregado", "success");                        
                        th.opciones(opcion);
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
        },
        opciones(opcion){
            //Guardar/Actualizar y Salir
            if(opcion === 1) { return location.href ="./?view=vindgroup-clientes&menu=vindgroup-clientes";}
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=vindgroup-editar-cliente&menu=vindgroup-clientes"; }
        
            //Actualizar y seguir aquí
            if(opcion === 3) { location.reload(); }
        },
        obtener_parques: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/parques/")
                .then(response => {
                    if(response.data.response === "error") return;
                    this.parques = response.data.data;
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_parques_actuales: function(id_cliente){
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/parques/id_cliente/?id="+id_cliente)
                .then(response => {
                    this.clientes= response.data.data;
                    this.op_parque = this.clientes;
                    if(this.op_parque==undefined || this.op_parque == '' || this.op_parque == null){
                        this.op_parque = [];
                    }
                    else
                    {
                        this.op_parque = this.op_parque.map(function (item) {
                            return item.ID;
                        });
                    }
                }).catch(error => {
                    console.log(error);
                });    
        }, 
    }
});
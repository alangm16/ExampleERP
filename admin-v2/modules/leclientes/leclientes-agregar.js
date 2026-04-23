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
       
        if(id) {
            this.obtener_cliente(id);
            th.op_nuevo_cliente = "existente";
            th.vistaNuevoCliente = false;
        }
   
    },
    methods: {
        obtener_cliente: function(id_cliente) {
            axios
                .get( GLOBAL_APISERVER + "/private/leconsultoria/clientes-pruebas/?id="+id_cliente)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID,ID_INSTANCIA,ID_USUARIO_PUBLICO, NOMBRE, TELEFONO,EMAIL ,COLONIA, CP,MUNICIPIO, ESTADO, FUNCIONALIDAD } = response.data.data[0];
                    $("#txtNombre").val(NOMBRE);
                    $("#txtTel").val(TELEFONO);
                    $("#txtEmail").val(EMAIL);
                    $("#txtColonia").val(COLONIA);
                    $("#txtRFC").val(CP);
                    $("#txtEmpresa").val(MUNICIPIO);
                    $("#txtDir").val(ESTADO);
                    $("#txtRazon").val(FUNCIONALIDAD);
                    
                    this.cliente_a_agregar.ID = ID;
                    this.cliente_a_agregar.ID_INSTANCIA = ID_INSTANCIA;
                    this.cliente_a_agregar.ID_USUARIO_PUBLICO = ID_USUARIO_PUBLICO;
                    this.cliente_a_agregar.NOMBRE = NOMBRE;
                    this.cliente_a_agregar.EMAIL = EMAIL;
                    this.cliente_a_agregar.MUNICIPIO = MUNICIPIO;
                    this.cliente_a_agregar.FUNCIONALIDAD = FUNCIONALIDAD;
                    this.cliente_a_agregar.TELEFONO = TELEFONO;
                    this.cliente_a_agregar.COLONIA = COLONIA;
                    this.cliente_a_agregar.CP = CP;
                    this.cliente_a_agregar.ESTADO = ESTADO;

                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_cliente: function(opcion)
        {
            let th = this;
            let valoresCheck = [];
            $("input[type=checkbox]:checked").each(function()
            {
                valoresCheck.push(this.value);
            });
            if(!this.cliente_a_agregar.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.cliente_a_agregar.EMAIL) return toastr.error("Escribe un EMAIL");
            if(!this.cliente_a_agregar.TELEFONO) return toastr.error("Escribe un teléfono");
            if(!this.cliente_a_agregar.COLONIA) return toastr.error("Escribe un Colonia");
            if(!this.cliente_a_agregar.CP) return toastr.error("Escribe un Codigo Postal");
            if(!this.cliente_a_agregar.MUNICIPIO) return toastr.error("Escribe nombre del Municipio");
            if(!this.cliente_a_agregar.ESTADO) return toastr.error("Escribe la dirección");
            if(!this.cliente_a_agregar.FUNCIONALIDAD) return toastr.error("Detalla una funcionalidad");
            if(this.op_nuevo_cliente === "existente")
            {
                let put_data = {
                    ID: this.cliente_a_agregar.ID,
                    ID_INSTANCIA: this.cliente_a_agregar.ID_INSTANCIA,
                    ID_USUARIO_PUBLICO: this.cliente_a_agregar.ID_USUARIO_PUBLICO,
                    NOMBRE: this.cliente_a_agregar.NOMBRE,
                    EMAIL: this.cliente_a_agregar.EMAIL,
                    TELEFONO: this.cliente_a_agregar.TELEFONO,
                    COLONIA: this.cliente_a_agregar.COLONIA,
                    CP: this.cliente_a_agregar.CP,
                    MUNICIPIO: this.cliente_a_agregar.MUNICIPIO,
                    FUNCIONALIDAD: this.cliente_a_agregar.FUNCIONALIDAD,
                    ESTADO: this.cliente_a_agregar.ESTADO,
                }
                axios
                    .put(GLOBAL_APISERVER + "/private/leconsultoria/clientes-usuarios/", put_data)
                    .then(response =>
                    {
                        if(response.data.response === "error")
                        {
                            return toastr.error(response.data.message);
                        }
                    }),
                    axios
                    .put(GLOBAL_APISERVER + "/private/leconsultoria/clientes-editar/", put_data)
                    .then(response =>
                    {
                        if(response.data.response === "error")
                        {
                            return toastr.error(response.data.message);
                        }
                        Swal.fire("Excelente!", "Cliente editado", "success");
                        th.opciones(opcion);
                    })
                    .catch(error =>
                    {
                        console.log(error);
                    })
            }
            else if(this.op_nuevo_cliente === "nuevo")
            {
                console.log(opcion);
                let post_data = {
                    NOMBRE: this.cliente_a_agregar.NOMBRE,
                    TELEFONO: this.cliente_a_agregar.TELEFONO,
                    EMAIL: this.cliente_a_agregar.EMAIL,
                    COLONIA: this.cliente_a_agregar.COLONIA,
                    CP: this.cliente_a_agregar.CP,
                    MUNICIPIO: this.cliente_a_agregar.MUNICIPIO,
                    FUNCIONALIDAD: this.cliente_a_agregar.FUNCIONALIDAD,
                    ESTADO: this.cliente_a_agregar.ESTADO
                }
                respuesta = axios.post(GLOBAL_APISERVER + "/private/leconsultoria/clientes-prueba/", post_data)
                    .then(response =>
                    {
                        if(response.data.response === "error")
                        {
                            return Swal.fire("Error", response.data.message, "error");
                        }
                        Swal.fire("Excelente!", "Cliente agregado", "success");
                        th.opciones(opcion);
                    })

                console.log(respuesta);
            }
        },
        opciones(opcion)
        {
            //Guardar/Actualizar y Salir
            if(opcion === 1)
            {
                return location.href = "./?view=leclientes-lista&menu=leclientes-lista";
            }
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2)
            {
                return location.href = "./?view=leclientes-agregar&menu=leclientes-agregar";
            }
            //Actualizar y seguir aquí
            if(opcion === 3)
            {
                location.reload();
            }
        }
    }
});
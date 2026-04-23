axios.defaults.headers.common['token'] = global_token; // for all requests
var app = new Vue({
    el: '#vue-content',
    data: {
        empleado:{},
        empleado2:{},
        imagen: null,
        activo: {},
        id_empleado:'',
        id_empleado2: '',
        empresa: "",
        id_empresa: "",
        id_empresa2 : "",
        global_reposerver: "",
        status: true,
        id_activo: '',
        activo_a_editar: {},
        op_categorias: '',
        categorias:["Tecnología", "Automoviles", "Oficina"],
        servicios: []
    },
    mounted: function(){
        let th=this;
        if(id_empleado != ''){
            this.id_empleado=id_empleado;
            if(id_empleado2 != ''){
                this.id_empleado2=id_empleado2;
            }
            this.obtenerEmpleado();
        }
        if(id_activo != ''){
            this.id_activo = id_activo;
            this.obtenerActivo(this.id_activo);
        }
        th.global_reposerver= global_reposerver + '/public';
        this.obtenerEmpresa();
        $('#calendario_1').datepicker({
            dateFormat: "dd-mm-yy"
        });
    },
    methods: {
        obtenerActivo: function(_id){
            axios
            .get(
                global_apiserver + '/public/pearo/activo_asignado/?id='+_id
                )
            .then(response => {
                let {NOMBRE, ID_EMPLEADO} = response.data.data; 
                this.activo = {NOMBRE, ID_EMPLEADO};
                let info_activo = response.data.data[0];
                this.activo.NUMERO_SERIE = info_activo.NUMERO_SERIE;
                this.activo.NOMBRE = info_activo.NOMBRE;
                this.activo.CATEGORIA = info_activo.CATEGORIA;
                this.activo.FECHA_ASIGNACION = info_activo.FECHA_ASIGNACION.split(' ')[0].split('-').reverse().join('-');
                this.activo_a_editar.ID_EMPLEADO = info_activo.ID_EMPLEADO;
                this.activo_a_editar.ID_ACTIVO = _id;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtenerEmpresa: function(){
            axios
                .get( global_apiserver + "/public/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    let info_empresa = response.data.data[0];
                    this.empresa = info_empresa.NOMBRE;
                    this.id_empresa = info_empresa.ID;
                    this.obtenerServicios();
                }).catch(error => {
                    console.log(error);
                });
            if(id_empleado2 != ""){
                axios
                    .get( global_apiserver + "/public/pearo/empresa_empleado/?id="+id_empleado2)
                    .then(response => {
                        let info_empresa = response.data.data[0];
                        this.id_empresa2 = info_empresa.ID;
                    }).catch(error => {
                        console.log(error);
                    });
            }
        },
        obtenerServicios: async function(){
            await axios.get( global_apiserver + "/public/pearo/obtener_servicios_empresa/?id_empresa="+this.id_empresa)
            .then(response => {
                this.servicios = response.data.data;
            }).catch(error => {
                console.log(error);
            })
        },
        obtenerEmpleado:function(){
            axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error"){return Swal.fire({title: "Error",text: response.data.message,icon: "error",comfirmButtonText: "Ok"});};
                    this.empleado = response.data.data[0];
                    this.imagen = this.empleado.FOTO;                    
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
            if(id_empleado2 != ""){
                axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado2)
                .then(response => {
                    if(response.data.response === "error") {return Swal.fire({title: "Error",text: response.data.message,icon: "error",comfirmButtonText: "Ok"});};
                    this.empleado2 = response.data.data[0];
                }).catch(error => {
                    console.log(error);
                });
            }
        },
        editar_activo: async function(action) {
            if(!this.activo.NUMERO_SERIE){return Swal.fire({title: "Error",text: "Escribe un número de serie",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.activo.NOMBRE){return Swal.fire({title: "Error",text: "Escribe una descripción",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.activo.CATEGORIA){return Swal.fire({title: "Error",text: "Escribe una categoría",icon: "error",comfirmButtonText: "Ok"});};
            this.activo_a_editar.NOMBRE =this.activo.NOMBRE;
            this.activo_a_editar.NUMERO_SERIE =this.activo.NUMERO_SERIE;
            this.activo_a_editar.CATEGORIA =this.activo.CATEGORIA;
            this.activo_a_editar.FECHA_ASIGNACION = $('#calendario_1').val().split('-').reverse().join('-');
            await axios.put(global_apiserver + '/public/pearo/actualizar_activo/', this.activo_a_editar)
                .then(response => {
                    if (response.data.response == "error") {
                        return Swal.fire({title: "Error",text: response.data.message,icon: "error",comfirmButtonText: "Ok"});
                    } else {
                        console.log(response);
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Activo editado con éxito",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        })
                        if(action == '2')
                            location.href = "./employeeList-assets&id_empleado="+id_empleado ;
                        if(action == '3')
                            location.href = "./employeeList-assets&id_empleado="+id_empleado +"&id_empleado2="+id_empleado2;
                            
                    }
                }). catch(error => {
                    console.log(error);
                });
        },
        add_activo: async function(accion){
            if(!this.activo.NUMERO_SERIE){return Swal.fire({title: "Error",text: "Escribe un número de serie",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.activo.NOMBRE){return Swal.fire({title: "Error",text: "Escribe una descripción",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.activo.CATEGORIA){return Swal.fire({title: "Error",text: "Escribe una categoría",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.activo.FECHA_ADQUISICION){return Swal.fire({title: "Error",text: "Escribe una fecha de adquisición",icon: "error",comfirmButtonText: "Ok"});};
            
    
            if(id_empleado2 != ""){
                this.activo.ID_EMPRESA = this.id_empresa2;
                this.activo.ID_EMPLEADO = this.id_empleado2;
            }else{
                this.activo.ID_EMPRESA = this.id_empresa;
                this.activo.ID_EMPLEADO = this.id_empleado;
            }
            
            await axios
                    .post(global_apiserver + "/public/pearo/insertar_activo/", this.activo)
                    .then(response => {
                        console.log(response)
                        if (response.data.response === "success") {
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Activo añadido con éxito",
                                icon: "success",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed)                          
                                    if(accion == '1')
                                        location.reload();
                                    if(accion == '2' )                      
                                            location.href = "./employeeList-assets&id_empleado="+id_empleado;
                                    if(accion == '3' )   
                                        if (result.isConfirmed)  
                                            location.href = "./employeeList-assets&id_empleado="+id_empleado;                            })

                        } 
                        else {
                            toastr.error(response.data.message);
                        }
                    }). catch(function(error) {
                        console.log(error);
                    });
        },
    },
});
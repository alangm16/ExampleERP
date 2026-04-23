axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        empleado:{},
        empleado2:{},
        imagen: null,
        activo: true,
        id_empleado:"",
        id_empleado2:"",
        empresa: "",
        id_empresa: "",
        global_reposerver: "",
        status: true,
        //documentoss: [],
        msnjeBnven:"",
        actividades:"",
        documentos:{vitae:false, ine:false, nss:false, infonavit:false, curp:false, rfc:false, anteced:false},
        reload:0,
        nothire: false,
    },
    mounted: function(){
       th=this;
        if(id_empleado != ''){
            this.id_empleado=id_empleado;
            if(id_empleado2 != ''){
                this.id_empleado2=id_empleado2;
            }
            this.obtenerEmpleado();
            if(this.id_empleado2 !== ''){
                this.idd = this.id_empleado2;
                this.id_empleado2 = this.id_empleado;
                this.id_empleado = this.idd;
            }
            this.cargar_hire(id_empleado);
       }
       th.global_reposerver= global_reposerver + '/public';
        this.obtenerEmpresa();
                    //this.obtener_documento();
    },
    methods: {
        obtenerEmpresa: function(){
            axios
                .get( global_apiserver + "/public/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerEmpleado:function(){

            if(this.id_empleado2 != ""){
                axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado2)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado = response.data.data[0];
                    //this.imagen = this.empleado.FOTO;                    
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
                axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado2 = response.data.data[0];
                    this.imagen = this.empleado2.FOTO;                    
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
            } else {
            axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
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
            }
        },
        cargar_hire: function(id_empleado){
            axios
            .get( global_apiserver + "/public/pearo/obtener_hire/?id_empleado="+id_empleado)
            .then(response => {
                if(response.data.response === "error") return;
                    if(response.data.message != "Datos obtenidos"){
                        //console.log("reponse vacio");
                        this.nothire = true;
                        }else{
                            this.msnjeBnven=response.data.data[0].MENSAJE_BIENVENIDA;
                            this.actividades=response.data.data[0].ACTIVIDADES_TODO;
                            this.documentos = JSON.parse(response.data.data[0].DOCUMENTOS_REQUERIDOS);
                        }
                console.log(response); 
            })
            .catch(function (error) {
                console.log(error);
            })
        }, 
    },
});
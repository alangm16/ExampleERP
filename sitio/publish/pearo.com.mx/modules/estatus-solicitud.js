axios.defaults.headers.common['token'] = global_token; // for all requests
var id_jefe='';
var app = new Vue({
    el: '#vue-content',
    data: {
        empleado:{},
        empleado2:{},
        imagen: null,
        activo: true,
        id_empleado:'',
        id_empleado2:'',
        empresa: "",
        id_empresa: "",
        global_reposerver: "",
        status: true,
        solicitudes: [],
        nothire: false,
    },
    mounted: async function(){
       th=this;
        if(id_empleado != ''){
            this.id_empleado=id_empleado;
            if(id_empleado2 != ''){
                this.id_empleado2=id_empleado2;
            }
            this.cargar_hire(id_empleado);
        }
        th.global_reposerver= global_reposerver + '/public';
        await this.obtenerEmpleado();
        await this.obtenerSolicitudesEmpleado();
    },
    methods: {
        obtenerEmpleado:function(){
            if(this.id_empleado2 != ""){
                axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado2)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado = response.data.data[0];                    
                    this.nombre_jefe=(!response.data.nombre_jefe) ? "Este empleado no tiene jefe directo": response.data.nombre_jefe;
                    this.link_jefe = (!response.data.nombre_jefe)?"#":"./perfilEmpleado&id_empleado="+this.empleado.JEFE_DIRECTO;       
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
                    this.status = parseInt(this.empleado2.STATUS);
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
                    this.foto = this.imagen;                      
                    $('#op_paises').val(this.empleado.PAIS).trigger('change.select2');
                    this.nombre_jefe=(!response.data.nombre_jefe) ? "Este empleado no tiene jefe directo": response.data.nombre_jefe;
                    this.link_jefe = (!response.data.nombre_jefe)?"#":"./perfilEmpleado&id_empleado="+this.empleado.JEFE_DIRECTO;
                    id_jefe=this.empleado.JEFE_DIRECTO;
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
        obtenerSolicitudesEmpleado: async function(){
            await axios.get(global_apiserver + "/public/pearo/obtener/solicitudes/all/vacantes/empleado/?id="+this.id_empleado)
            .then(response => {
                //console.log(response);
                this.solicitudes = response.data.data;
                this.solicitudes.forEach(solicitud => {
                    if(solicitud.FASE == null && solicitud.NOMBRE == null){
                        solicitud.NOMBRE = "Candidatos";
                    }
                    let avance = 1;
                    let pasos = 0;
                    solicitud.PASOS.forEach(paso => {
                        if(paso.ID_FASE != "0") pasos ++;
                    });
                    solicitud.PASOS.forEach(fase => {
                        if(fase.ID_FASE != 0){
                            fase.PROGRESO = Number(avance*100 / pasos).toFixed(2);
                            avance++;
                        }else{
                            fase.PROGRESO = 0;
                        }
                    });
                    //Determinar el progreso de la vacante
                    let progress = solicitud.PASOS.find(item => {
                        return (item.NOMBRE) == solicitud.NOMBRE;
                    });
                    if(progress == undefined){
                        progress = solicitud.PASOS.find(item => {
                            return (item.NOMBRE) == solicitud.FASE;
                        });
                    }
                    solicitud.PROGRESO = progress.PROGRESO;
                });
            }).catch(error => {
                console.log(error);
            });
        },
        cargar_hire: function(id_empleado){
            axios
            .get( global_apiserver + "/public/pearo/obtener_hire/?id_empleado="+id_empleado)
            .then(response => {
                if(response.data.response === "error") return;
                    if(response.data.message != "Datos obtenidos"){
                        //console.log("reponse vacio");
                        this.nothire = true;
                        }
                //console.log(response); 
            })
            .catch(function (error) {
                console.log(error);
            })
        }, 
    },
});
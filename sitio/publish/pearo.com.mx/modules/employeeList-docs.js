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
        dropzone_archivo: "",
        archivo_a_editar: "",
        opcion_guardado: "",
        documento: "",
        seleccion:"",
        archivo:null,
        documentos: [],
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
       th.global_reposerver = global_reposerver + '/public';
        this.obtenerEmpresa();
        this.obtener_documento();

        this.dropzone_archivo = new Dropzone('#kt_dropzone_2', {
            url: global_apiserver + '/public/repository/upload/', 
            paramName: "myFile", 
            maxFiles: 1,
            addRemoveLinks: true,
            headers: {
                'token': global_token
                  },
         acceptedFiles: "application/pdf",
            success: function(file, response) {
                if (response.response === "ok") {
                    th.archivo = response.filename;
                } else {
                    toastr.error(response.message);
                }
            }
        });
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

        obtener_documento: async function() {
            try {
                let response = await axios.get(global_apiserver + "/public/pearo/empleados/documentos/?id_empleado=" + id_empleado)
                console.log(response.data);
                
            for (var key in response.data.data) {
                if(response.data.data[key].NOMBRE == "CV"){
                 document.getElementById("sin_cv_fecha").style.display = "none";
                 document.getElementById("con_cv_fecha").innerHTML = response.data.data[key].FECHA_CREACION;                   
                 document.getElementById("sin_cv_boton").style.display = "none";
                 document.getElementById("con_cv_boton").style.display = ""; 
                 document.getElementById("con_cv_boton").setAttribute("href", global_reposerver+"/public/"+ response.data.data[key].ARCHIVO);
                 document.getElementById("sin_cv_status").style.display = "none";
                 document.getElementById("con_cv_status").style.display = "";
                }
                 if(response.data.data[key].NOMBRE == "INE"){
                 document.getElementById("sin_ine_fecha").style.display = "none";
                 document.getElementById("con_ine_fecha").innerHTML = response.data.data[key].FECHA_CREACION;                   
                 document.getElementById("sin_ine_boton").style.display = "none";
                 document.getElementById("con_ine_boton").style.display = ""; 
                 document.getElementById("con_ine_boton").setAttribute("href", global_reposerver+"/public/"+ response.data.data[key].ARCHIVO);
                 document.getElementById("sin_ine_status").style.display = "none";
                 document.getElementById("con_ine_status").style.display = "";
                }
                if(response.data.data[key].NOMBRE == "NSS"){
                 document.getElementById("sin_nss_fecha").style.display = "none";
                 document.getElementById("con_nss_fecha").innerHTML = response.data.data[key].FECHA_CREACION;                   
                 document.getElementById("sin_nss_boton").style.display = "none";
                 document.getElementById("con_nss_boton").style.display = ""; 
                 document.getElementById("con_nss_boton").setAttribute("href", global_reposerver+"/public/"+ response.data.data[key].ARCHIVO);
                 document.getElementById("sin_nss_status").style.display = "none";
                 document.getElementById("con_nss_status").style.display = "";
                }
                if(response.data.data[key].NOMBRE == "INFONAVIT"){
                 document.getElementById("sin_info_fecha").style.display = "none";
                 document.getElementById("con_info_fecha").innerHTML = response.data.data[key].FECHA_CREACION;                   
                 document.getElementById("sin_info_boton").style.display = "none";
                 document.getElementById("con_info_boton").style.display = ""; 
                 document.getElementById("con_info_boton").setAttribute("href", global_reposerver+"/public/"+ response.data.data[key].ARCHIVO);
                 document.getElementById("sin_info_status").style.display = "none";
                 document.getElementById("con_info_status").style.display = "";
                }
                 if(response.data.data[key].NOMBRE == "CURP"){
                 document.getElementById("sin_curp_fecha").style.display = "none";
                 document.getElementById("con_curp_fecha").innerHTML = response.data.data[key].FECHA_CREACION;                   
                 document.getElementById("sin_curp_boton").style.display = "none";
                 document.getElementById("con_curp_boton").style.display = ""; 
                 document.getElementById("con_curp_boton").setAttribute("href", global_reposerver+"/public/"+ response.data.data[key].ARCHIVO);
                 document.getElementById("sin_curp_status").style.display = "none";
                 document.getElementById("con_curp_status").style.display = "";
                }
                if(response.data.data[key].NOMBRE == "RFC"){
                 document.getElementById("sin_rfc_fecha").style.display = "none";
                 document.getElementById("con_rfc_fecha").innerHTML = response.data.data[key].FECHA_CREACION;                   
                 document.getElementById("sin_rfc_boton").style.display = "none";
                 document.getElementById("con_rfc_boton").style.display = "";                   
                 document.getElementById("con_rfc_boton").setAttribute("href", global_reposerver+"/public/"+ response.data.data[key].ARCHIVO);
                 document.getElementById("sin_rfc_status").style.display = "none";
                 document.getElementById("con_rfc_status").style.display = "";
                }
                if(response.data.data[key].NOMBRE == "Comprobación de antecedentes"){
                 document.getElementById("sin_CA_fecha").style.display = "none";
                 document.getElementById("con_CA_fecha").innerHTML = response.data.data[key].FECHA_CREACION;                   
                 document.getElementById("con_CA_boton").style.display = "";                   
                 document.getElementById("sin_CA_boton").style.display = "none";
                 document.getElementById("con_CA_boton").setAttribute("href", global_reposerver+"/public/"+ response.data.data[key].ARCHIVO);
                 document.getElementById("sin_CA_status").style.display = "none";
                 document.getElementById("con_CA_status").style.display = "";
                }
                if(response.data.data[key].NOMBRE == "Constancia de situación fiscal"){
                    document.getElementById("sin_const_fecha").style.display = "none";
                    document.getElementById("con_const_fecha").innerHTML = response.data.data[key].FECHA_CREACION;                   
                    document.getElementById("con_const_boton").style.display = "";                   
                    document.getElementById("sin_const_boton").style.display = "none";
                    document.getElementById("con_const_boton").setAttribute("href", global_reposerver+"/public/"+ response.data.data[key].ARCHIVO);
                    document.getElementById("sin_const_status").style.display = "none";
                    document.getElementById("con_const_status").style.display = "";
                   }
            }                
            } catch (error) {
                console.log(error);
            }

        },
        show_modal_nuevo_archivo:function(numero) {
            switch(numero){
                case '1':
                this.seleccion = "CV";
                break;
                case '2':
                this.seleccion = "INE";
                break;
                case '3':
                this.seleccion = "NSS";
                break;
                case '4':
                this.seleccion = "INFONAVIT";
                break;
                case '5':
                this.seleccion = "CURP";
                break;
                case '6':
                this.seleccion = "RFC";
                break;
                case '7':
                this.seleccion = "Comprobación de antecedentes";
                break;
                case '8':
                this.seleccion = "Constancia de situación fiscal";
                break;   
            }
            $("#modal-nuevo-archivo").modal("show");
        },
        insertar_archivo:async function() {
            try {
             let post_data = {
               ID_EMPLEADO: id_empleado,
               ARCHIVO: this.archivo,
               NOMBRE: this.seleccion,
            }

                await axios.post(global_apiserver +'/public/pearo/empleado/documento/', post_data
                ).then(function(response) {
                    if (response.data.response == "success") {
                        console.log(response);
                        location.reload();
                    }
                    else{
                        console.log(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
                
            } catch (error) {
                console.log(error);   
            }
        },
        cargar_hire:function(id_empleado){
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
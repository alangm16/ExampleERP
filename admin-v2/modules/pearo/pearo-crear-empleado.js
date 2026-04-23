axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
var id_jefe='';
var app = new Vue({
    el: '#vue-content',
    data: {
        empleado:{},
        vistaNuevoEmpleado: true,
        button_quitar_imagen: false,
        imagen: null,
        activo: true,
        id_empleado:null,
        empresa: "",
        id_empresa: "",
        status: true,
        permisos : [],
        permiso: {selected: ''},
        op_paises:'',
        latam_paises: ["Argentina","Bolivia","Brasil","Chile","Colombia","Costa Rica","Cuba","Ecuador","El Salvador","Guayana Francesa","Granada","Guatemala","Guayana","Haití","Honduras","Jamaica","México","Nicaragua","Paraguay","Panamá","Perú","Puerto Rico","República Dominicana","Surinam","Uruguay","Venezuela"],
        latam_paise: [],
        empleados_jefes:[],
        op_empleados:[],
        op_empresa:{selected: ''},
        empresas:{},
        select2_datos: [],
    },
    
    mounted:function(){
       th=this;
       if(id_empresa){
        this.id_empresa=id_empresa;
        this.vistaNuevoEmpleado=true;
       }else if(id_empleado){
        this.id_empleado=id_empleado;
        this.vistaNuevoEmpleado=false;
        this.obtenerEmpleado();
        this.obtenerEmpresa();
        console.log(this.vistaNuevoEmpleado);
       }
       let imagen_producto = new KTImageInput('imagen');
        imagen_producto.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`);
           
        }); 
		this.mostrar_permisos();
		this.obtenerEmpleados();
		this.obtener_empresas();
        
        this.cambiarNombreTitulo(); 
        
    },
    methods: {
        guardar_empleado: async function (opcion) {
            let th = this;
            await this.subir_imagen();
            if(!this.empleado.NOMBRE) return toastr.error("Escribe un nombre");
            if(!$('#op_empresa').val()) return toastr.error("Asigna una empresa");
            if(!this.empleado.PERMISOS) return toastr.error("Elige un permiso");
            if(!this.empleado.EMAIL) return toastr.error("Escribe un e-mail");
            if(!this.empleado.TELEFONO) return toastr.error("Escribe un telefono");
            if(!this.empleado.FECHA_NACIMIENTO) return toastr.error("Escribe la fecha de nacimiento");
            if(!this.empleado.STATUS) return toastr.error("Escribe el status");
            if(!this.empleado.PUESTO) return toastr.error("Escribe un puesto");
            if(!this.empleado.FECHA_INGRESO) return toastr.error("Escribe una fecha de ingreso");
            if(!this.empleado.RESUMEN) return toastr.error("Escribe una descripcion del empleado");
            if(!this.empleado.SUELDO) return toastr.error("Escribe el ingreso economico");
            if(!this.empleado.BENEFICIOS) return toastr.error("Escribe sus beneficios");
            if(!this.empleado.NSS) return toastr.error("Escribe el Numero de seguridad social");
            if(!this.empleado.CURP) return toastr.error("Escribe el CURP");
            if(!this.empleado.RFC) return toastr.error("Es el RFC");
            if(!this.empleado.AREA) return toastr.error("Asinga un area");
            if(!$('#op_empleados').val()) return toastr.error("Asigna un jefe");
            if(!$('#op_paises').val()) return toastr.error("Asigna un país");
            if(!this.empleado.DIRECCION) return toastr.error("Escribe una dirección");
            if(!this.empleado.CUENTA_BANCARIA) return toastr.error("Escribe una cuenta bancaria");
            if(!this.empleado.CLAVE) return toastr.error("Escribe una clave");
            if(!this.empleado.BANCO) return toastr.error("Escribe un banco");
            this.empleado.ACTIVOS_ASIGNADOS = "";//para que no aparezca null
            this.empleado.FOTO = this.imagen;
            this.id_empresa = $('#op_empresa').val();
            this.empleado.PAIS = $('#op_paises').val();
            this.empleado.JEFE_DIRECTO = $('#op_empleados').val();
            post_data = this.empleado;
            console.log(post_data);
            console.log(this.id_empresa);
            await axios
            .post(GLOBAL_APISERVER + "/private/pearo/empleado/?id_empresa="+this.id_empresa, post_data)
            .then(response => {  
                console.log(response);              
                if (response.data.error) {
                    toastr.error(response.data.message);
                } else {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Empleado creado con éxito",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            th.opciones(opcion);
                        }else{
                            th.opciones(opcion);
                        }
                    })
                }
            }). catch(error => {
                console.log(error);
            }
            );
        },
        obtenerEmpresa: function(){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                    
                }).catch(error => {
                    console.log(error);
                });
        },
        empleado_activo: async function  (){
            put_data ={
                STATUS: this.status,
                ID:this.id_empleado
            }
            await axios.put(
                `${GLOBAL_APISERVER}/private/pearo/empleado/activo/`,
                put_data
            ).then( response => {
             } )
        },
        obtenerEmpleado:function(){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/empleado/?id="+id_empleado)
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message+"vggg");
                    this.empleado = response.data.data[0];
                    console.log(this.empleado);
                    this.imagen = this.empleado.FOTO;
                    id_jefe=this.empleado.JEFE_DIRECTO;
                    this.obtenerEmpleados();
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerEmpleados:function(){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/obtener_todos_empleados/")
                .then(response => {
                    this.empleados_jefes = response.data;
                    $('#op_empleados').val(this.empleado.JEFE_DIRECTO).trigger('change.select2');
                    $('#op_empresa').val(this.id_empresa).trigger('change.select2');
                    $('#op_paises').val(this.empleado.PAIS).trigger('change.select2');
                });
        },
        editar_empleado: async function (opcion) {
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
            }else{
                await this.subir_imagen();
            }
            if(!this.empleado.NOMBRE) return toastr.error("Escribe un nombre");
            if(!$('#op_empresa').val()) return toastr.error("Asigna una empresa");
            if(!this.empleado.PERMISOS) return toastr.error("Elige un permiso");
            if(!this.empleado.EMAIL) return toastr.error("Escribe un e-mail");
            if(!this.empleado.TELEFONO) return toastr.error("Escribe un telefono");
            if(!this.empleado.FECHA_NACIMIENTO) return toastr.error("Escribe la fecha de nacimiento");
            if(!this.empleado.STATUS) return toastr.error("Escribe el status");
            if(!this.empleado.PUESTO) return toastr.error("Escribe un puesto");
            if(!this.empleado.FECHA_INGRESO) return toastr.error("Escribe una fecha de ingreso");
            if(!this.empleado.RESUMEN) return toastr.error("Escribe una descripcion del empleado");
            if(!this.empleado.SUELDO) return toastr.error("Escribe el ingreso economico");
            if(!this.empleado.BENEFICIOS) return toastr.error("Escribe sus beneficios");
            if(!this.empleado.NSS) return toastr.error("Escribe el Numero de seguridad social");
            if(!this.empleado.CURP) return toastr.error("Escribe el CURP");
            if(!this.empleado.RFC) return toastr.error("Escribe el RFC");
            if(!this.empleado.AREA) return toastr.error("Asinga un area");
            if(!$('#op_empleados').val()) return toastr.error("Asigna un jefe");
            if(!$('#op_paises').val()) return toastr.error("Asigna un país");
            if(!this.empleado.DIRECCION) return toastr.error("Escribe una dirección");
            if(!this.empleado.CUENTA_BANCARIA) return toastr.error("Escribe una cuenta bancaria");
            if(!this.empleado.CLAVE) return toastr.error("Escribe una clave");
            if(!this.empleado.BANCO) return toastr.error("Escribe un banco");
            this.empleado.ACTIVOS_ASIGNADOS = "";//para que no aparezca null
            this.empleado.FOTO = this.imagen;
            if(!this.empleado.FECHA_NACIMIENTO) return toastr.error("Escribe la fecha de nacimiento");        
            this.empleado.STATUS = this.status;
            this.empleado.ID_EMPRESA = $('#op_empresa').val(); 
            this.empleado.PAIS = $('#op_paises').val();
            this.empleado.JEFE_DIRECTO = $('#op_empleados').val();
            put_data = this.empleado;
            await  axios
                    .put(GLOBAL_APISERVER + "/private/pearo/empleado/", put_data)
                    .then(response => {
                        if (response.data.error) {
                            toastr.error(response.data.mensaje);
                        } else {
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Empleado actualizado con éxito",
                                icon: "success",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    th.opciones(opcion);
                                }else{
                                    th.opciones(opcion);
                                }
                            });
                        }
                    }). catch(error => {
                        console.log(error);
                    });
        },
        subir_imagen:function() {
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_producto = document.querySelector('[name="imagen"]').files;
            if (imagen_producto.length > 0) {
                formData.append('myFile', imagen_producto[0]);
            }

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                console.log(response);
                if(response.data.response === "ok") {
                    th.imagen = response.data.filename;
                    //console.log(th.imagen);
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
        opciones(opcion){
          //Actualizar y Seguir
          if(opcion === 1) {  //recargar pagina
            return location.reload(); 
            }
          //Guardar/Actualizar y Agregar Nuevo
          if(opcion === 2) { return location.href ="./?view=pearo-crear-empleado&menu=pearo-crear-empleado&id_empresa=" + this.id_empresa; }
          //Guardar/Actualizar y Salir
          if(opcion === 3) { location.href ="./?view=pearo-empleados&menu=pearo-empleados"; }    
        },
        mostrar_permisos: function() {
            let th = this;
            this.permisos = [
                {"TIPO": "usuario"},
                {"TIPO": "administrador"}
            ];
        },cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
            console.log(vista);
        },
        obtener_empresas: async function() {
            await axios
               .get(GLOBAL_APISERVER + '/private/pearo/empresas/')
               .then(response => {
                   //console.log(response.data.data);
                   let activos = response.data.response === "success" ? response.data.data : {};
                   this.empresas = activos;
                   
                   for (let index = 0; index < this.empresas.length; index++) {
                    const element = this.empresas[index];
                    this.select2_datos.push({id:element.ID,text:element.NOMBRE_EMPRESA});
                }
                //Agregar datos al select2 de empresas
                $('#op_empresa').select2({
                    width: "100%",
                    height: "100px",
                    data: this.select2_datos,
                    placeholder: "Selecciona una opción",
                    allowClear: true,
                    language: {
                     "noResults": function(){
                         return "Sin resultados";
                     }
                    }
                });
                //Eliminar posicion del select2 de empresas
                $('#op_empresa').val(null).trigger('change.select2');

                //Agregar datos al select2 de empleados
                for (let index = 0; index < this.empleados_jefes.length; index++) {
					
                    const element = this.empleados_jefes[index];
                    this.op_empleados.push({id:element.ID,text:element.NOMBRE});
                }

				//console.log(this.op_empleados);

                $('#op_empleados').select2({
                    width: "100%",
                    height: "100px",
                    data: this.op_empleados,
                    placeholder: "Selecciona una opción",
                    allowClear: true,
                    language: {
                        "noResults": function(){
                            return "Sin resultados";
                        }
                    }
                });

                //Eliminar posicion del select2 de empleados
                $('#op_empleados').val(null).trigger('change.select2');

                //Agregar datos al select2 de paises
                for (let index = 0; index < this.latam_paises.length; index++) {
                    this.latam_paise.push({id:this.latam_paises[index],text:this.latam_paises[index]}); 
                }
                $('#op_paises').select2({
                    width: "100%",
                    height: "100px",
                    data: this.latam_paise,
                    placeholder: "Selecciona una opción",
                    allowClear: true,
                    language: {
                        "noResults": function(){
                            return "Sin resultados";
                        }
                    }
                });
                    //Eliminar posicion del select2 de paises
                $('#op_paises').val(null).trigger('change.select2');
               })
               .catch(function (error) {
                   console.log(error);
               })
       },
    },
    beforeUpdate: function () {
        /*setTimeout(function(){
            $('#op_empleados').val(id_jefe).trigger('change.select2');
        }, 500);*/
        $('div:contains("No se encuentran datos con estos parámetros")').css('opacity', '0');
    },
});
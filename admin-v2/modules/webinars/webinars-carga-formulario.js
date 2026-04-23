axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        sel_webinar: {},
        webinar: "",
        fechas: [],
        fecha: "",
        precio: {
            COSTO: ""
        },
        usuarios: [],
        no_usuarios: 1

    },
    watch: {
        usuarios: {
            handler() {
                this.no_usuarios = this.usuarios.length;
            }
        },
        webinar: {
            async handler() {
                await this.obtenerFechas();
            }
        },
        fecha: {
            async handler() {
                if(this.fecha == "") {
                    this.precio.COSTO = "";
                    for(usuario of this.usuarios)
                    {
                        usuario.datos_pago.pago = "";
                    }
                }
                else { 
                    await this.obtenerPrecio();
                    
                    for(usuario of this.usuarios)
                    {
                        this.usuarioLimpiarCampos(usuario);
                        usuario.datos_pago.precio.PRECIO = this.precio.COSTO;
                        usuario.datos_pago.precio.CAMBIO = "";
                        usuario.datos_pago.precio.TOTAL = this.precio.COSTO;
                    }
                }
                
                
            }
        }
    },
    mounted:function(){
        this.obtenerWebinars();

        this.nuevoUsuario();

        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
    },
    methods: {

        resizeUsuarios: function() {
            if(this.no_usuarios === this.usuarios.length) return;
            if(this.no_usuarios < 1) this.no_usuarios = 1;

            if(this.no_usuarios > this.usuarios.length) {
                let filas = this.no_usuarios - this.usuarios.length;
                for(i = 0; i < filas; i++) {
                    this.nuevoUsuario();
                }
            }
            else {
                let filas = this.usuarios.length - this.no_usuarios;
                this.usuarios.splice(this.no_usuarios,filas);
            }

        },

        nuevoUsuario: function() {
            let nuevo_usuario = {
                datos: {
                    NOMBRE: "",
                    EMAIL: "",
                    TELEFONO: ""
                },
                datos_pago: {
                    pago: "",
                    tipo: "",
                    tipo_pago: "",
                    cupon: {
                        NOMBRE: ""
                    },
                    response_cupon: {},
                    //efectivo
                    paga_con: "",
                    precio: {
                        PRECIO: this.precio.COSTO,
                        CAMBIO: "",
                        TOTAL: this.precio.COSTO
                    },
                    //crédito/débito
                    folio: "",
                    //transferencia
                    banco: "",
                    cuenta: "",
                    referencia: "",
                    date: "",
                    hora: ""
                },
                errores: []
            };
            this.usuarios.push(nuevo_usuario);
        },

        eliminarUsuario : function(idx) {
            this.usuarios.splice(idx, 1);
        },

        usuarioLimpiarCampos : function(usuario) {
            usuario.datos_pago.paga_con = "",
            usuario.datos_pago.precio.CAMBIO = "",
            usuario.datos_pago.precio.TOTAL = "",
            //crédito/débito
            usuario.datos_pago.folio = "",
            //transferencia
            usuario.datos_pago.banco = "",
            usuario.datos_pago.cuenta = "",
            usuario.datos_pago.referencia = "",
            usuario.datos_pago.date = "",
            usuario.datos_pago.hora = ""
        },

        buscarUsuario: function(usuario, evento) {
            if(evento.target.value.trim() === "") return;

            axios
            .get(GLOBAL_APISERVER + '/private/webinars/cliente_val/?email='+evento.target.value.trim())
            .then(response => {
                //console.log(response);
                if(response.data.response === "success") usuario.datos = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
                
            });
        },

        buscarCupon: function(usuario){
            let cupon = usuario.datos_pago.cupon.NOMBRE;
            usuario.datos_pago.TOTAL =this.precio.COSTO;
            axios
            .get(GLOBAL_APISERVER + '/private/webinars/cupon_by_name/?cupon='+cupon)
            .then(response => {
                //console.log(response); 
                if(response.data.response === "success"){
                usuario.datos_pago.response_cupon = {};
                usuario.datos_pago.cupon = {};
                
                usuario.datos_pago.cupon = response.data.data;
                
                if(parseFloat(this.precio.TOTAL) >=parseFloat(response.data.data.MINIMO_COMPRA)) {
                    if(usuario.datos_pago.cupon.TIPO == 'cantidad' ) {
                        usuario.datos_pago.precio.TOTAL = usuario.datos_pago.precio.TOTAL-usuario.datos_pago.cupon.VALOR;
                        usuario.datos_pago.precio.porcentaje= parseFloat(usuario.datos_pago.cupon.VALOR).toFixed(2);

                    } else {
                        usuario.datos_pago.precio.porcentaje =  (usuario.datos_pago.precio.TOTAL*usuario.datos_pago.cupon.VALOR)/100;    
                        usuario.datos_pago.precio.TOTAL  = usuario.datos_pago.precio.TOTAL-usuario.datos_pago.precio.porcentaje;
                        usuario.datos_pago.precio.porcentaje= parseFloat(usuario.datos_pago.precio.porcentaje).toFixed(2);
                    }
                    usuario.datos_pago.precio.TOTAL=parseFloat(usuario.datos_pago.precio.TOTAL).toFixed(2);

                    if(usuario.datos_pago.precio.TOTAL == 0) {
                        usuario.datos_pago.pago='5'; 
                        this.obtenerTipo(usuario);
                    }
                    usuario.datos_pago.cupon.NOMBRE = cupon;
                    usuario.datos_pago.cupon.VALIDAR=true;
                    toastr.success("Cupón aplicado");
                    //swal.fire("cupón aplicado");
                } else {
                usuario.datos_pago.cupon = {};
                usuario.datos_pago.cupon.VALIDAR=false;
                //usuario.datos_pago.cupon.TEXTO="No se cumple mínimo de compra";
                //swal.fire("no se cumple mínimo de compra");
                toastr.warning("No se cumple mínimo de compra");
             }

            } else {
                usuario.datos_pago.cupon = {};
                usuario.datos_pago.cupon.VALIDAR=false;
                if(response.data.response === "warning") {
                    usuario.datos_pago.response_cupon.response = "warning";
                    usuario.datos_pago.response_cupon.message = response.data.message;
                    toastr.warning(response.data.message);
                } else {
                    toastr.error(response.data.message);
                }
             }
            })
            .catch(function (error) {
                console.log(error);
                
            });


        },
     
        obtenerWebinars: function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/cursos/no_borrados/'
                )
            .then(response => {             
                this.sel_webinar = response.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },

        obtenerFechas: function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/fecha/?id='+this.webinar
                )
            .then(response => {
                if (response.data.response == "success") {
                this.fechas = response.data.data;

                for (var i = 0; i< this.fechas.length; i++) {
                    this.fechas[i].FECHA_INICIO = this.fechas[i].FECHA_INICIO.substr(0,10).split('-').reverse().join('/');
                   
                }
                if(this.fechas.length === 1) {
                    this.fecha =  this.fechas[0].ID;
                    //this.obtener_precio();
                }
                } else {
                    this.fechas = [];
                    this.fecha = "";
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },

         obtenerPrecio: async function() {
            await axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/costo/?id='+this.fecha
                )
            .then(response => {
                //console.log(response);
            
                this.precio = response.data.data;
                this.precio.TOTAL =this.precio.COSTO;
                
            })
            .catch(function (error) {
                console.log(error);
            });
        },

        obtenerCambio: function(usuario, evento) {
            if(evento.target.value.trim() === "") {
                usuario.datos_pago.precio.CAMBIO = "";
                return;
            }
            usuario.datos_pago.precio.CAMBIO=usuario.datos_pago.paga_con-usuario.datos_pago.precio.TOTAL;
            usuario.datos_pago.precio.CAMBIO=parseFloat(usuario.datos_pago.precio.CAMBIO).toFixed(2);
        },
        obtenerTipo: function(usuario) {
            //console.log(usuario);
                
            if(usuario.datos_pago.pago=="1") {
                usuario.datos_pago.tipo="Efectivo"
                usuario.datos_pago.tipo_pago=""
                
            }
            if(usuario.datos_pago.pago=="2") {
                usuario.datos_pago.tipo="Tarjeta"
                usuario.datos_pago.tipo_pago="Debito"
                
            }
            if(usuario.datos_pago.pago=="3") {
                usuario.datos_pago.tipo="Tarjeta"
                usuario.datos_pago.tipo_pago="Credito"
            }
            if(usuario.datos_pago.pago=="4") {
                usuario.datos_pago.tipo="Transferencia"
                usuario.datos_pago.tipo_pago=""
            }
            if(usuario.datos_pago.pago=="5") {
                usuario.datos_pago.tipo="Cupon"
                usuario.datos_pago.tipo_pago=""
            }
           
        },

        inscribirUsuarios: async function() {

            let post_usuarios = this.usuarios.map((usu, idx) =>{

                let post_cupon = usu.datos_pago.cupon.VALIDAR
                ? JSON.stringify({
                    CUPON: usu.datos_pago.cupon.CUPON,
                    TIPO: usu.datos_pago.cupon.TIPO,
                    VALOR: usu.datos_pago.cupon.VALOR
                })
                : "";

                return {
                    ID: idx,
                    NOMBRE: usu.datos.NOMBRE,
                    APELLIDOS: '',
                    EMAIL: usu.datos.EMAIL,
                    TELEFONO: usu.datos.TELEFONO,
                    TIPO_DE_PAGO: usu.datos_pago.tipo,
                    CUPON: post_cupon,
                    CUPON_ID: usu.datos_pago.cupon.ID,
                    TOTAL: usu.datos_pago.precio.TOTAL,
                    //Efectivo
                    PAGA_CON: usu.datos_pago.pago == "1" ? usu.datos_pago.paga_con : null,
                    CAMBIO: usu.datos_pago.precio.CAMBIO != "" ? usu.datos_pago.precio.CAMBIO : '0.00',
                    //Tarjeta
                    TIPO_TARJETA: (usu.datos_pago.pago == "2" || usu.datos_pago.pago == "3") 
                        ? usu.datos_pago.tipo_pago : null,
                    FOLIO_BAUCHER: (usu.datos_pago.pago == "2" || usu.datos_pago.pago == "3") 
                    ? usu.datos_pago.folio : null,
                    // Transferencia
                    BANCO: usu.datos_pago.pago == "4" ? usu.datos_pago.banco : null,
                    CUENTA: usu.datos_pago.pago == "4" ? usu.datos_pago.cuenta : null,
                    REFERENCIA: usu.datos_pago.pago == "4" ? usu.datos_pago.referencia : null,
                    FECHA: usu.datos_pago.pago == "4" ? usu.datos_pago.date : null,
                    HORA: usu.datos_pago.pago == "4" ? usu.datos_pago.hora : null,
                    STATUS: "pagada"
                }
            });

            let post_data = {
                ID: this.fecha,
                tipo: "webinar",
                usuarios: post_usuarios
            };

            this.usuarios.forEach(usu => {
                usu.errores = [];
            });

            await axios
            .post(
                GLOBAL_APISERVER + '/private/webinars/bulk/inscripcion_usuarios/', post_data
                )
            .then(async response => {
                console.log(response);

                if(response.data.response === "success") {
                    let msg;
                    if(response.data.insertados.length == 1) msg = "1 usuario registrado correctamente. ";
                    else msg = `${response.data.insertados.length} usuarios registrados correctamente. `;
                    if(response.data.inscritos.length == 1) msg += "1 usuario inscrito correctamente.";
                    else msg += `${response.data.inscritos.length} usuarios inscritos correctamente.`;

                    for(key of response.data.insertados) {
                        await this.restablecerPassword(this.usuarios[key]);
                    }

                    for(key of response.data.inscritos) {
                        await this.sendEmailBienvenida(this.usuarios[key]);
                    }

                    Swal.fire({
                        title: '¡Excelente!',
                        text: msg,
                        icon: 'success',
                        confirmButtonText: 'Ok'
                    })
                    .then(result => {
                        location.replace(document.referrer);
                    });
                }
                if(response.data.response === "error") {
                    let msgErrores = response.data.message;

                    let iterator =Object.keys(msgErrores);
                    for(key of iterator) {
                        if(this.usuarios[key]) {
                            this.usuarios[key].errores = msgErrores[key];
                        }
                    }
                    Swal.fire({
                        title: '¡Atención!',
                        text: "Uno o varios usuarios no se insertaron. Por favor, verifica los datos.",
                        icon: 'warning',
                        confirmButtonText: 'Ok'
                    });
                }
                
            })
            .catch(function (error) {
                console.log(error);
                Swal.fire({
                    title: '¡Algo anda mal!',
                    text: "Por favor, intenta de nuevo más tarde.",
                    icon: 'error',
                    confirmButtonText: 'Ok'
                });
            });
        },

        async restablecerPassword(usuario) {
            const resResetPassword = await axios
            .get(`${GLOBAL_APISERVER}/public/usuarios/get/usuario/?email=${usuario.datos.EMAIL}`);
            if(resResetPassword.data.response === 'success') {
                const data = resResetPassword.data.data;
                await this.sendEmailRecuperarPassword(usuario, data);
                toastr.success(`Se ha enviado un email a ${usuario.datos.NOMBRE} para establecer su contraseña`);
                
            }
        },
       
        async sendEmailRecuperarPassword(usuario, data) {
            //console.log(data);
            let url = `${GLOBAL_APISERVER}/public/usuarios/recuperapass/usuarios/publicos/?email=${usuario.datos.EMAIL}`;
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3372685&einstancia=${data.EMAIL_INSTANCIA}&tipo=asignacion`;

            const resSendEmail = await axios.get(url);
            return resSendEmail;
        },

        async sendEmailBienvenida(usuario) {
            const currentWebinar = this.sel_webinar.find(webinar => webinar.ID === this.webinar)
            const post_data = {
                NOMBRE_CURSO: currentWebinar.NOMBRE
            };

            const respEmail = await axios.post(
                `${GLOBAL_APISERVER}/public/website/email_usuario_publico/?correo=${usuario.datos.EMAIL}&template=bienvenida-curso`,
            post_data);
            console.log(respEmail);
            if(respEmail.data.response === 'success') {
                toastr.success(`Se ha enviado un email de bienvenida a ${usuario.datos.NOMBRE}`);
            }
        }
    },
    filters: {
        divisa: function (value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            });
            return formatter.format(value);
        }
    }
});
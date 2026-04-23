axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        img_simulador:"assets/images/simulador v3.png",
        img_piso:"assets/images/driving zone v3.png",
        zona: "",
        fecha_text: "",
        fecha: "",
        select_hora_de: "",
        tiempo: { a: "", b: "" },
        select_tiempo: { selected: "" },
        pisos: [],
        bahias_a_reservar: [],
        bahias_disponibles: [],
        usuario: { NOMBRE: '', CHECK: false},
        bahias_reservadas: [],
        nombres_bahias: [
            { text: 'Elige una Bahia', value: '' },
            { text: 'Bahia 1', value: 'Bahia 1' },
            { text: 'Bahia 2', value: 'Bahia 2' },
            { text: 'Bahia 3', value: 'Bahia 3' },
            { text: 'Bahia 4', value: 'Bahia 4' },
        ],
        tipo_bahia_seleccionado: { value: '', active: 0 },
        bahia_generada: {
            nombre: '',
            jugadores: 0,
            precio: 525.99,
            extra: 0.0,
            tipos: [
                { text: 'Senior', value: 'Senior', cantidad: 0 },
                { text: 'General', value: 'General', cantidad: 0 },
                { text: 'Infantil', value: 'Infantil', cantidad: 0 },
                { text: 'Mujer', value: 'Mujer', cantidad: 0 },
            ],
        },
        bahias:[],
        servicios:[],
        id:'',
        datos:'',
        fecha:'',
        fecha2:'',
        servicioNombre: '',
        servicioPrecio: '',
        cliente_message: '',
        cliente: {
            ID: '',
            EMAIL: '',
            NOMBRE: '',
            WHATSAPP: '',
            FECHA_NACIMIENTO:'',
            GENERO:''
        },
        banderaPrepago: false,
        usuarioPrepago: '',
        isDisabled: false,
        validacion_correo: '',
        debounceTimer: null,
        showModalPassword: false,
        password: '',
        confirmPassword: '',
        isDisabledPassword: true,
        email: '',
        type_eye_input: false,
        showModalLogin: false,
        getDatos: true,
        showRulesPassword: false,
        chkTerminosSelected: false,
        existClient: false,
        hasPassword: false,
        validEmail: false,
        mensajeContador: "Tienes 3 min para pagar tu reservación:",
        tiempoRestante: "3:00",
        intervaloTemporizador: null,
        mostrarSoloAlerta: false,
        chkNoReembolsosSelected: false,
    },
    watch : {
        'cliente.EMAIL': {
            async handler(val) {
                this.isDisabled = false;
                this.validEmail = false;
                this.cliente_message = '';

                if (!val) {
                    this.existClient = false;
                    return;
                }

                // Expresión regular para validar el formato del correo
                //var re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const validateEmail = re.test(val);

                // Si el correo tiene un formato válido, intentar obtener el usuario
                if (!validateEmail) {
                    this.cliente_message = "El email ingresado no es válido.";
                    return; // No continúa con la validación del usuario
                }
                // Si el email es válido, buscar el usuario
                this.validEmail = true;
                await this.obtenerUsuarioByEmail();
            },
            immediate: true 
        },
        'confirmPassword': {
            handler(value){
                clearTimeout(this.debounceTimer);

                if (value === '') {
                    this.isDisabledPassword = true;
                    return;
                }

                this.debounceTimer = setTimeout(() => {
                    if(this.password != ''){
                        if(this.password  == this.confirmPassword){
                            this.isDisabledPassword = false;
                            return;
                        }
                    } 

                    Swal.fire({
                        allowOutsideClick: false,
                        title: "Contraseña incorrecta",
                        text: 'Las contraseñas ingresadas no coinciden',
                        icon: "warning",
                    })

                    }, 2000); 
            }
        }, 
        'password': {
            handler(value){
                
                clearTimeout(this.debounceTimer);

                this.debounceTimer = setTimeout(() => {

                    if(this.password == '') {
                        return ''
                    }

                    const regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[?!@#$%^&*_\-+=]).{8,}$/;

                    if(!regex.test(this.password)) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Contraseña incorrecta',
                            text: 'La contraseña debe seguir las reglas establecidas'
                            });
                        location.href = "#form";
                        return '';
                    }
    
                    this.isDisabledPassword = true;


                }, 2000)

            }
        }
    },
    computed: {
        formatear_fecha() {
            console.log(this.datos.FECHA);
            // Verifica que la fecha esté definida antes de continuar
            if (!this.datos.FECHA) {
                console.error('La fecha no está definida');
                return '';
            }

            const fecha = new Date(this.datos.FECHA.replaceAll("-", "/"));
            const dia = String(fecha.getDate()).padStart(2, '0');
            const mes = String(fecha.getMonth() + 1).padStart(2, '0'); // El mes es 0-indexado, por eso se le suma 1
            const año = fecha.getFullYear();

            console.log(`${dia}/${mes}/${año}`);

            return `${dia}/${mes}/${año}`;
        },
        fechaConNombreDia() {
            if (!this.datos.FECHA) return '';

            const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio',
                        'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

            const fecha = new Date(this.datos.FECHA.replaceAll("-", "/"));
            const dia = String(fecha.getDate()).padStart(2, '0');
            const mesNombre = meses[fecha.getMonth()];
            const año = fecha.getFullYear();
            const diaSemana = dias[fecha.getDay()];

            return `${diaSemana} ${dia} de ${mesNombre}, ${año}`;
        },
        formatear_hora() {
            this.datos.FECHA=this.datos.FECHA+' ';
            return moment(this.datos.FECHA + this.datos.HORA_ENTRADA).format('HH:mm a');
        },
        formatear_tiempo() {
            return moment(this.datos.FECHA + this.datos.HORA_SALIDA).format('HH:mm a');
        },
        total_compra() {
            var result = 0.0;
            this.bahias.forEach(function (bahia, index) {
                result += parseFloat(Number(bahia.PRECIO) + Number(bahia.COSTO_EXTRA));
            });
            result += Number(this.servicioPrecio);
            return result.toFixed(2);
        },
        zonaFormateada() {
            switch (this.datos.ZONA) {
              case 'driving zone':
                return 'Bahías';
              case 'simulador':
                return 'Simulador';
              case 'mini-golf':
                return 'Mini golf';
              default:
                return this.datos.ZONA;
            }
        },
        bahiasFormateadas() {
            return this.bahias.map(bahia => ({
                ...bahia,
                NOMBRE: this.datos.ZONA === 'driving zone' ? bahia.NOMBRE.replace(/\D/g, '') : bahia.NOMBRE,
                PISO: this.datos.ZONA === 'driving zone' ? bahia.PISO.replace(/\D/g, '') : bahia.PISO
            }));
        }
    },
    mounted: async function () {
        let self = this;
        const estadoGuardado = sessionStorage.getItem('chkTerminosSelected');
        if (estadoGuardado !== null) {
            this.chkTerminosSelected = JSON.parse(estadoGuardado);
        }
        const estadoGuardado2 = sessionStorage.getItem('chkNoReembolsosSelected');
        if (estadoGuardado2 !== null) {
            this.chkNoReembolsosSelected = JSON.parse(estadoGuardado);
        }

        $("#txtEmail").val("");

        this.cliente.EMAIL = '';
        let th = this;
        //console.log(respuesta);
        $("#place_order").click(async function(event){
            
            var fechaSeleccionada = new Date(th.datos.FECHA.replaceAll("-", "/"));
            // if(fechaSeleccionada.getDay()==1)
            // {
            //     event.preventDefault();
            //     await Swal.fire({
            //         title: "Prohibidas las reservaciones en día lunes",
            //         text: "Ocurrió un error inesperado en la página, la fecha elegida fue en día lunes.",
            //         icon: "error",
            //     }).then((result) => {
                    
            //         if (result.isConfirmed) {
            //             window.location.href = "./inicio";
            //         }
            //     });
            // }
            
            
        });
        this.id=id;
        $("html").removeClass("scheme_dark");
        $("html").addClass("scheme_original");
        
         await this.obtener_bahias();
        $("sc_tab_2-2_tab").prop('disabled', true);

        const registroExitoso = sessionStorage.getItem('registroExitoso');

        if (registroExitoso === 'true') {
            // Limpiar la señal para que no se ejecute nuevamente en futuros retornos
            sessionStorage.removeItem('registroExitoso');
        }
        if(window.login_golfhub == "with session") {
            this.getDatos = false;
            
            this.cliente.ID = window.id_golfhub;

            // petición para agregar el id del usuario a la orden
            const responseAddUser = await axios.put(`${global_apiserver}/public/golfhub/reservacion/id_cliente/?id_reservacion=${this.id}&id_cliente=${this.cliente.ID}`);
            
            console.log(responseAddUser);

            console.log("Orden:" + this.id)
            console.log("Cliente:" + this.cliente.ID)
        }
        this.cargarReservaYContador();
        
        // Ocultar loading screen después de que todo se haya cargado
        setTimeout(() => {
            this.hideLoadingScreen();
        }, 100);
    },
    methods: {
        obtener_bahias: async function() {
          await axios
                .get(global_apiserver + "/public/golfhub/reservacion/by_id/?id="+this.id)
                .then(response => {
                     //console.log(response); 
                    if(response.data.response === "error") return;
                    // Consigue la zona de la reservacion
                    this.zona = response.data.data[0].ZONA
                    this.bahias = JSON.parse(response.data.data[0].BAHIAS);
                    this.datos=response.data.data[0];
                    this.fecha=new Date(this.datos.FECHA.replaceAll("-", "/")).toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' })
                    this.servicioNombre = this.bahias[0].SERVICIOS[0].NOMBRE;
                    this.servicioPrecio = this.bahias[0].SERVICIOS[0].PRECIO;
                })
                .catch(error => {
                    console.log(error);
                })
        },
         suma_precio_extra(precio = 0, costo_extra = 0) {
            return (Number(precio) + Number(costo_extra)).toFixed(2);
        },
        tieneServicio() {
            return this.bahias.some(bahia =>
                bahia.SERVICIOS &&
                Array.isArray(bahia.SERVICIOS) &&
                bahia.SERVICIOS.length > 0
            )
        },
        precioServicioFormateado(precio) {
            return parseFloat(precio);
        },
        calcularSubtotal(bahia) {
            // Precio base de la bahía
            let subtotal = parseFloat(bahia.PRECIO) || 0;

            // Sumar servicios si existen
            if (bahia.SERVICIOS && bahia.SERVICIOS.length > 0) {
                subtotal += bahia.SERVICIOS.reduce((sum, servicio) => {
                    return sum + (parseFloat(servicio.PRECIO) || 0);
                }, 0);
            }

            return subtotal.toFixed(2); // Formato con 2 decimales
        },
        calcularTotal() {
            return this.bahias.reduce((total, bahia) => {
                return total + parseFloat(this.calcularSubtotal(bahia));
            }, 0).toFixed(2);
        },
        async habilitarTerminos () {
            sessionStorage.setItem('chkTerminosSelected', JSON.stringify(this.chkTerminosSelected));
        },
        async habilitarPoliticasReembolso () {
            sessionStorage.setItem('chkNoReembolsosSelected', JSON.stringify(this.chkTerminosSelected));
        },
         cancelar_compra: function () {
            Swal.fire({
                html: '<h4 style="color: #0C2F43; font-weight: bold" >¿Seguro que no quieres realizar la compra?</h4>',
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar!",
                confirmButtonColor: "#22655E", // Color del botón de confirmación
                cancelButtonText: "No",
                cancelButtonColor: "#C55751", // Color del botón de cancelar
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "./inicio";
                    console.log("OK");
                }
            });
        },
        async obtenerUsuarioByEmail() {
            const respUsuario = await axios.get(`${global_apiserver}/public/golfhub/usuario/?email=${this.cliente.EMAIL}`);
            
            if (respUsuario.data.response === 'success') {
                const { data } = respUsuario.data;
                $("#whatsapp").val(data.WHATSAPP);
                this.cliente = {
                    ID: data.ID,
                    NOMBRE: data.NOMBRE,
                    WHATSAPP: data.WHATSAPP,
                    EMAIL: data.EMAIL,
                    FECHA_NACIMIENTO: data.FECHA_NACIMIENTO,
                    GENERO:data.SEXO,
                };
                this.cliente.WHATSAPP = this.cliente.WHATSAPP.replace('+', '');
                this.cliente.WHATSAPP = this.cliente.WHATSAPP.substring(2);
                this.cliente_message = 'Usuario válido, acepta los Términos y Condicones para continuar con el proceso de pago';
                this.existClient = true;
        
                // petición para agregar el id del usuario a la orden
                await axios.put(`${global_apiserver}/public/golfhub/reservacion/id_cliente/?id_reservacion=${this.id}&id_cliente=${this.cliente.ID}`);

                const resUsuarioContra = await axios.get(`${global_apiserver}/public/golfhub/usuario/contrasenia/?id=${this.cliente.ID}`);
                this.hasPassword = resUsuarioContra.data ? true : false;
                
            } else {
                this.cliente.ID = '';
                this.validacion_correo = 'no existe'
                this.existClient = false;
            }
        },
        async validacionPrepago() {
            let validate = true;
            let title = "";
            let text = "";
            let buttonText = "";
            let link = "";

            if (window.login_golfhub === "with session") 
            {
                if (!this.chkTerminosSelected) {
                    await Swal.fire({
                        title: "Acepta los términos y condiciones para continuar con el pago",
                        icon: "error",
                        confirmButtonText: "Entendido",
                        confirmButtonColor: "#22655E"
                    });
                    return false;
                }
                if (!this.chkNoReembolsosSelected) {
                    await Swal.fire({
                        title: "Para continuar con el pago por favor confirma que estas de acuerdo con nuestras políticas.",
                        icon: "error",
                        confirmButtonText: "Entendido",
                        confirmButtonColor: "#22655E"
                    });
                    return false;
                }
                return true;
            }
           else if (!this.existClient) 
            {
                  // Si faltan las dos cosas (correo y TyC)
                  if ((!this.cliente.EMAIL || !this.validEmail) && !this.chkTerminosSelected) {
                  await Swal.fire({
                  title: "Ingresa tu email para iniciar sesión y acepta los términos y condiciones para continuar con el pago",
                  icon: "error",
                  confirmButtonText: "Entendido",
                  confirmButtonColor: "#22655E"
              });
                  return false;
        }
                  // Si falta solo el correo
                  else if (!this.cliente.EMAIL || !this.validEmail) {
                  await Swal.fire({
                  title: "Debes llenar el campo con un email válido para iniciar sesión y continuar con el pago",
                  icon: "error",
                  confirmButtonText: "Entendido",
                  confirmButtonColor: "#22655E"
             });
                  return false;
        }
                 // Si falta solo TyC
                 else if (!this.chkTerminosSelected) {
                 await Swal.fire({
                 title: "Acepta los términos y condiciones para continuar con el pago",
                 icon: "error",
                 confirmButtonText: "Entendido",
                 confirmButtonColor: "#22655E"
            });
                return false;
         }

                 // Si el correo no existe en la BD
                 title = "Correo no registrado";
                 text = "Si desea continuar necesita registrarse";
                 buttonText = "Registrarme";
                 link = `./nuevo-cliente?pago=${this.id}`;
                 validate = false;
            
            }
            else
            {
                if (this.hasPassword)
                {
                    if(window.login_golfhub == "not session" || !window.login_golfhub)
                    {
                        title = "No hay una sesión iniciada";
                        text = "Si desea continuar debe iniciar sesión con su cuenta";
                        buttonText = "Iniciar sesión";
                        link = `./login?id=${this.id}`;
                        validate = false;
                    }
                }
                else
                {
                    title = "No hay contraseña";
                    text = "Si desea continuar debe registrar una contraseña para su cuenta";
                    buttonText = "Registrar";
                    link = `./registrar-password?id=${this.cliente.ID}&email=${this.cliente.EMAIL}&pago=${this.id}`;
                    validate = false;
                }
            }

            await Swal.fire({
                allowOutsideClick:false,
                title: title,
                text: text,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: buttonText,
                confirmButtonColor: "#22655E",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C55751",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.cliente.EMAIL = "";
                    window.location.href = link;
                }
            });
            
            return validate;
        },

        //Visitas Prepagadas
        async obtenerUsuarioByEmailPrepago() {
            const respUsuario = await axios.get(`${global_apiserver}/public/golfhub/usuarioprepago/?email=${this.cliente.EMAIL}`);
            if (respUsuario.data.response === 'success') {
                this.usuarioPrepago = respUsuario.data.data.ID
                this.cliente_message = 'Usuario Validado';
                if(respUsuario.data.data.VISITAS >= 1){
                    Swal.fire({
                        allowOutsideClick:false,
                        title: "Tienes disponibles " + respUsuario.data.data.VISITAS + " visitas pre-pagadas",
                        text: "¿Quieres usar una?",
                        showCancelButton: true,
                        confirmButtonText: "Cancelar",
                        confirmButtonColor: "#C55751",
                        cancelButtonText: "Usar Visita",
                        cancelButtonColor: "#CCDED8",
                    }).then(async (result) => {
                        if (!result.isConfirmed) {
                            console.log(this.usuarioPrepago)
                            if(this.zona === 'mini-golf'){
                                Swal.fire({
                                    allowOutsideClick:false,
                                    title: "No puedes usar prepago con mini-golf",
                                    text: 'Si desea continuar debe realizar el pago',
                                    icon: "warning",
                                })
                                return
                            }else if(this.zona === 'simulador'){
                                Swal.fire({
                                    allowOutsideClick:false,
                                    title: "No puedes usar prepago con simulador",
                                    text: 'Si desea continuar debe realizar el pago',
                                    icon: "warning",
                                })
                                return
                            }
                            // Si llega a este punto es porque selecciono driving zone
                            this.banderaPrepago = true;
                            var prepago = document.getElementsByClassName('prepago');
                            for (var i = 0; i < prepago.length; i++) {
                                prepago[i].setAttribute('hidden', 'hidden');
                            }
                            if(this.banderaPrepago == true){
                                Swal.fire({
                                    allowOutsideClick:false,
                                    title: "Todo listo",
                                    showCancelButton: true,
                                    confirmButtonText: "Confimar Visita",
                                    confirmButtonColor: "#CCDED8",
                                    cancelButtonText: "Cancelar",
                                    cancelButtonColor: "#C55751",
                                }).then(async (result) => {
                                    if (result.isConfirmed) {
                                        Swal.fire({
                                            allowOutsideClick:false,
                                            title: "Visita confirmada",
                                            text: "Te esperamos",
                                            confirmButtonText: "Volver al Inicio",
                                            confirmButtonColor: "#CCDED8",
                                        }).then(async (result) => {
                                            if (result.isConfirmed) {
                                                const restarVisita = await axios.put(`${global_apiserver}/public/golfhub/reducir_visitas/?usuario=${this.usuarioPrepago}`);
                                                if (restarVisita.data.response === 'success') {
                                                    // se pasa el status de la orden a pagada
                                                    // agregar eso
                                                    const update_pago = {
                                                        STATUS : 'pagada',
                                                        ID : this.id
                                                    }
                                                    const cambiar_status = await axios.put(`${global_apiserver}/public/golfhub/reservacion/status/`, update_pago);
                                                    if(cambiar_status.data.response === 'success'){
                                                        window.location.href = "./inicio";
                                                    }else{
                                                        Swal.fire({
                                                            allowOutsideClick:false,
                                                            title: "Hubo un problema con su prepago",
                                                            text: 'Contacte a soporte',
                                                            icon: "warning",
                                                        })
                                                    }
                                                } else {
                                                    console.log("ERROR")
                                                }
                                            
                                            }
                                        });
                                    }else {
                                        window.location.href = "./inicio";
                                    }
                                });
                            } 
                        }else {
                            var catprepago = document.getElementsByClassName('catprepago');
                            for (var i = 0; i < catprepago.length; i++) {
                                catprepago[i].setAttribute('hidden', 'hidden');
                            }
                         }
                    });
                } 
            }
        },
        async guardarContrasenia() {

            if(!this.isDisabledPassword) {
                this.showModalPassword = false;

                const resGuardado = await axios.put(`${global_apiserver}/public/golfhub/usuario/contrasenia/?id=${this.cliente.ID}`, {"PASSWORD": this.password});
                if(resGuardado.data.response == "ok") {
                    return Swal.fire({
                        allowOutsideClick: false,
                        title: "Contraseña guardada",
                        text: 'La contraseña fue guardada correctamente',
                        icon: "success",
                    })
                }

                return Swal.fire({
                    allowOutsideClick: false,
                    title: "Contraseña no guardada",
                    text: 'La contraseña no fue guardada correctamente',
                    icon: "warning",
                })
            }
        },
        mostrarContraseña(){
            return this.type_eye_input = !this.type_eye_input
        },
        handleFocus() {
            this.showRulesPassword = true;
        },
        handleBlur() {
            this.showRulesPassword = false;
        },
        async redirigirMercadoPago() {
            if (this.isDisabled) return;
            
            const validacionSesion = await this.validacionPrepago();
            if (!validacionSesion) return;
        
            await this.obtener_bahias();
        
            const reservacionesPagadas = await this.obtenerReservacionesPagadas(this.datos.FECHA, this.zona);
            const reservacionesCreadas = await this.obtenerReservacionesCreadas(this.datos.FECHA, this.zona);
            const conflicto = this.existeConflictoDeBahias(reservacionesPagadas, this.bahias);
            const duplicados = this.existeDuplicados(reservacionesCreadas, this.bahias);
        
            if (conflicto || duplicados) {
                Swal.fire({
                    title: "Bahía(s) reservada(s)",
                    text: "Una o más bahías de tu reservación ya han sido ocupadas. Por favor vuelve a realizar el proceso de tu reserva.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = "./reservaciones";
                    }
                });
            } else {
                const url = document.getElementById('place_order').dataset.url;
                window.location.href = url;
            }
        },
        async obtenerReservacionesPagadas(fecha, zona) {
            try {
                const response = await axios.get(global_apiserver + "/public/golfhub/reservacionesPagadas/", {
                    params: {
                        fecha: fecha,
                        zona: zona
                    }
                });
                return response.data.data;
            } catch (error) {
                console.error("Error obteniendo reservaciones pagadas:", error);
                return [];
            }
        },
        async obtenerReservacionesCreadas(fecha, zona) {
            const response = await axios.get(global_apiserver + `/public/golfhub/reservaciones_creadas/?fecha=${fecha}&zona=${zona}`)
            return (response.data.response === "success") ? response.data.data : [];
        },
        existeConflictoDeBahias(reservaciones, bahiasActuales) {
            const horaEntradaActual = this.datos.HORA_ENTRADA;
            const horaSalidaActual = this.datos.HORA_SALIDA;
            return reservaciones.some(res => {
                // Validación de cruce de horarios
                const horaEntradaR = res.HORA_ENTRADA;
                const horaSalidaR = res.HORA_SALIDA;
                const hayCruceHorario = horaEntradaActual < horaSalidaR && horaSalidaActual > horaEntradaR;

                if (!hayCruceHorario) return false;

                // Verifica si alguna bahía coincide
                const bahiasReservadas = typeof res.BAHIAS === 'string' ? JSON.parse(res.BAHIAS) : res.BAHIAS || [];
                return bahiasReservadas.some(b => bahiasActuales.some(b2 => b.ID === b2.ID));
            });
        },
        existeDuplicados(reservacionesCreadas, bahiasActuales) {
            const horaEntradaActual = this.datos.HORA_ENTRADA;
            const horaSalidaActual = this.datos.HORA_SALIDA;
            const clienteActual = this.datos.ID_CLIENTE;
            const duplicados = reservacionesCreadas.filter(reservacion => {
                const mismoHorario = horaEntradaActual < reservacion.HORA_SALIDA && horaSalidaActual > reservacion.HORA_ENTRADA;
                const mismaBahia = reservacion.BAHIAS?.some(b => bahiasActuales.some(b2 => b.ID === b2.ID));
                return mismoHorario && mismaBahia;
            });

            if (duplicados.length <= 1) return false;
            return (duplicados[0].ID_CLIENTE == clienteActual) ? false : true;
        },
        cargarReservaYContador: async function () {
            axios
                .get(global_apiserver + "/public/golfhub/reservacion/by_id/?id=" + this.id)
                .then(response => {
                    if (response.data.response === "error") return;
                    this.reservacion = response.data.data[0];
                    this.iniciarContador();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        iniciarContador: async function() {
            if (!this.reservacion || !this.reservacion.FECHA_CREACION) {
                console.error("FECHA_CREACION no está definida en la reservación:", this.reservacion);
                return;
            }
            if (this.reservacion.STATUS !== "creada") {
                this.mostrarAlertaTiempoFinalizado();
                return;
            }
            const fechaCreacionStr = this.reservacion.FECHA_CREACION.replace(' ', 'T');
            const fechaCreacion = new Date(fechaCreacionStr);
            // Suma 15 minutos (900,000 ms)
            const fechaLimite = new Date(fechaCreacion.getTime() + 3 * 60 * 1000);
            const actualizarTemporizador = () => {
                const ahora = new Date();
                let diff = fechaLimite - ahora;
                if (diff <= 0) {
                    this.tiempoRestante = "00:00";
                    clearInterval(this.intervaloTemporizador);
                    this.marcarNoProcesada();
                    return;
                }
                const minutos = Math.floor(diff / 60000);
                const segundos = Math.floor((diff % 60000) / 1000);

                this.tiempoRestante =
                    (minutos < 10 ? "0" : "") + minutos + ":" +
                    (segundos < 10 ? "0" : "") + segundos;
            };
            actualizarTemporizador();
            this.intervaloTemporizador = setInterval(actualizarTemporizador, 1000);
        },
        marcarNoProcesada: function() {
            axios
                .put(global_apiserver + "/public/golfhub/reservacion/noProcesada/", {
                    ID: this.reservacion.ID,
                    STATUS: "no procesada"
                })
                .then(response => {
                    this.reservacion.STATUS = "no procesada";
                    this.mostrarAlertaTiempoFinalizado();
                })
                .catch(error => {
                    console.error("Error al actualizar status:", error);
                });
        },
        mostrarAlertaTiempoFinalizado: async function() {
            if (this.reservacion.STATUS !== "creada") {
                this.mostrarSoloAlerta = true;
                Swal.fire({
                    allowOutsideClick: false,
                    title: "El tiempo para completar el pago de tu reservación ha finalizado. \n" + "Crea una nueva reservación.",
                    icon: "warning",
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "#22655E"
                }).then(() => {
                    window.location.href = "./reservaciones";
                });
            }
        },
        
        // Método para ocultar el loading screen
        hideLoadingScreen() {
            console.log('Intentando ocultar loading screen...');
            const loadingScreen = document.getElementById('loading-screen');
            if (loadingScreen) {
                console.log('Loading screen encontrado, ocultando...');
                loadingScreen.classList.add('hidden');
                // Remover completamente el elemento después de la animación
                setTimeout(() => {
                    if (loadingScreen && loadingScreen.parentNode) {
                        loadingScreen.parentNode.removeChild(loadingScreen);
                        console.log('Loading screen removido completamente');
                    }
                }, 500);
            } else {
                console.log('Loading screen no encontrado');
            }
        }
    }
});
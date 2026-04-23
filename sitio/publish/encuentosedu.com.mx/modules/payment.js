axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-inscripcion',
    data:
    {
        tipo_curso: '',
        compra_repetida: false,
        paymentSelected: "mercado_pago",
        contrasenaCoincide: true,
        user_logged: false,
        inscripcion:
        {
            NOMBRE: "",
            CORREO: "",
            CONTRASENA: "",
            CONTRASENA_CONFIRMA: "",
            CELULAR: "",
            COLEGIO: "",
            GRADO_ESTUDIOS: "",
            ESTADO: "",
            FECHA_NACIMIENTO: "",
            SEXO: "",
            NUM_ALUMNOS: "",
            precio_total: 0,
            precio_teorico: 0,
            precio_completo: 0,
            tipo_curso: 'completo',
        },
        obj_orden: {},
        datos_curso: {},
        id_usuario: 0,
        cupon: {},
        cupon_json_string: null,
        id_cupon: null,
        cupones_usados: [],
        precio: {},
        edad_invalida: false,
        isDropdownVisible: false,
        isDropdownVisibleEstado: false,
        mostrar_password: false,
        mostrar_password_confirm: false,
        telefono_valido: false,
        nombre_valido: false,
        estadosMexico: [
            "Aguascalientes", "Baja California", "Baja California Sur", "Campeche",
            "Chiapas", "Chihuahua", "Ciudad de México", "Coahuila", "Colima",
            "Durango", "Estado de México", "Guanajuato", "Guerrero", "Hidalgo",
            "Jalisco", "Michoacán", "Morelos", "Nayarit", "Nuevo León", "Oaxaca",
            "Puebla", "Querétaro", "Quintana Roo", "San Luis Potosí", "Sinaloa",
            "Sonora", "Tabasco", "Tamaulipas", "Tlaxcala", "Veracruz", "Yucatán",
            "Zacatecas"
        ]
    },

    mounted: async function()
    {
        this.user_logged = logged ? true : false;
        await this.formularioRegistro();
        await this.handlePayment();
        await this.getInfoCurso();

        const formPayment = document.getElementById("formPayment");
        formPayment.addEventListener("submit", (event) => {
            if (!this.validarFormulario()) {
                event.preventDefault();
            }
        });
    },

    methods:
    {
        validar_telefono: function(event) 
        {
            let valor = event.target.value.replace(/\D/g, '');
            if (valor.length > 10) valor = valor.slice(0, 10);
            event.target.value = valor;
            this.inscripcion.CELULAR = valor;
            
            if(valor.length < 10) {
                $('#valida-telefono-longitud').removeClass('d-none').addClass('d-block');
                this.telefono_valido = false;
            } else {
                $('#valida-telefono-longitud').removeClass('d-block').addClass('d-none');
                this.telefono_valido = true;
            }
        },

        validar_nombre: function(event)
        {
            let nombre = event.target.value;
            const cursorPosition = event.target.selectionStart;
            
            if(nombre.length === 0)
            {
                this.nombre_valido = false;
                $('#valida-nombre-palabras').removeClass('d-block').addClass('d-none');
                this.inscripcion.NOMBRE = '';
                return;
            }
            
            let nombreFormateado = nombre.replace(/\b\w/g, function(char) 
            {
                return char.toUpperCase();
            });
            
            nombreFormateado = nombreFormateado.replace(/\B\w/g, function(char) 
            {
                return char.toLowerCase();
            });
            
            if(nombreFormateado !== nombre)
            {
                this.inscripcion.NOMBRE = nombreFormateado;
                event.target.value = nombreFormateado;
                
                this.$nextTick(() => 
                {
                    const input = event.target;
                    input.setSelectionRange(cursorPosition, cursorPosition);
                });
            }
            else
            {
                this.inscripcion.NOMBRE = nombre;
            }
            
            const palabras = nombreFormateado.trim().split(/\s+/).filter(p => p.length > 0);
            
            if(palabras.length < 3)
            {
                $('#valida-nombre-palabras').removeClass('d-none').addClass('d-block');
                this.nombre_valido = false;
            }
            else
            {
                $('#valida-nombre-palabras').removeClass('d-block').addClass('d-none');
                this.nombre_valido = true;
            }
        },

        capitalizar_nombre: function(event)
        {
            let nombre = event.target.value.trim();
            
            if(nombre.length === 0)
            {
                this.inscripcion.NOMBRE = '';
                return;
            }
            
            nombre = nombre.split(/\s+/).map(palabra => 
            {
                if(palabra.length === 0) return palabra;
                return palabra.charAt(0).toUpperCase() + palabra.slice(1).toLowerCase();
            }).join(' ');
            
            this.inscripcion.NOMBRE = nombre;
            event.target.value = nombre;
        },

        validar_email: function(email)
        {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },

        validar_alumnos: function()
        {
            let valor = event.target.value.replace(/\D/g, '');
            if (valor === '') valor = '0';
            event.target.value = valor;
            this.inscripcion.NUM_ALUMNOS = parseInt(valor);
        },

        validar_colegio: function()
        {
            this.inscripcion.COLEGIO = this.inscripcion.COLEGIO.toUpperCase();
            const colegio = this.inscripcion.COLEGIO;
            if(colegio.length < 3) {
                $('#valida-colegio-longitud').removeClass('d-none').addClass('d-block');
            } else {
                $('#valida-colegio-longitud').removeClass('d-block').addClass('d-none');
            }
        },

        validarFormulario: function()
        {
            if(!this.user_logged)
            {
                const campos_requeridos = [
                    this.inscripcion.NOMBRE,
                    this.inscripcion.CORREO,
                    this.inscripcion.CONTRASENA,
                    this.inscripcion.CONTRASENA_CONFIRMA,
                    this.inscripcion.CELULAR,
                    this.inscripcion.COLEGIO,
                    this.inscripcion.GRADO_ESTUDIOS,
                    this.inscripcion.ESTADO,
                    this.inscripcion.FECHA_NACIMIENTO,
                    this.inscripcion.SEXO
                ];

                if(campos_requeridos.some(campo => !campo))
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos incompletos',
                        text: 'Por favor completa todos los campos obligatorios'
                    });
                    return false;
                }

                if(!this.nombre_valido)
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Nombre incompleto',
                        text: 'El nombre debe tener mínimo 3 palabras'
                    });
                    return false;
                }
                
                if(!this.telefono_valido)
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Teléfono inválido',
                        text: 'El número de teléfono debe tener 10 dígitos'
                    });
                    return false;
                }
                
                if(!this.contrasenaCoincide)
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Contraseñas no coinciden',
                        text: 'Las contraseñas deben ser iguales'
                    });
                    return false;
                }
            }

            return true;
        },

        handlePayment: async function()
        {
            const queryParams = new URLSearchParams(window.location.search);

            if(queryParams.get("status") == "approved" && queryParams.get("external_reference"))
            {
                let idInscripcion = queryParams.get("external_reference").replace("inscripcion-", "");

                let inscripcionUpdate = {
                    ID: idInscripcion,
                    STATUS: "pagada"
                }
                await axios.put(global_apiserver + '/public/webinars/inscripcion/status/', inscripcionUpdate, { headers: { 'Content-Type': 'application/json', } }).then(response =>
                {
                    Swal.fire(
                    {
                        icon: 'success',
                        title: "Aprobado",
                        text: "El pago fue realizado con éxito, ya te encuentras inscrito al curso, redirigiendo a tu perfil.",
                        allowOutsideClick: false
                    }).then(result =>
                    {
                        if(result.isConfirmed)
                        {
                            window.location = "./start"
                        }
                    });
                }).catch(error =>
                {
                    console.log(error)
                })
            }
            else if(queryParams.get("status") == "approved")
            {
                window.location = "./start";
            }
            else if(queryParams.get("status") == "failed")
            {
                let idInscripcion = queryParams.get("external_reference").replace("inscripcion-", "");
                let inscripcionUpdate = {
                    ID: idInscripcion,
                    STATUS: "rechazado"
                }
                await axios.put(global_apiserver + '/public/webinars/inscripcion/status/', inscripcionUpdate, { headers: { 'Content-Type': 'application/json', } }).then(response =>
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: "Error",
                        text: "Ocurrio un error al procesar el pago",
                        allowOutsideClick: false
                    }).then(result =>
                    {
                        if(result.isConfirmed)
                        {
                            window.location = "./payment";
                        }
                    });
                })
            }
            else if(queryParams.get("status") == "pending")
            {
                let idInscripcion = queryParams.get("external_reference").replace("inscripcion-", "");
                let inscripcionUpdate = {
                    ID: idInscripcion,
                    STATUS: "pendiente"
                }
                await axios.put(global_apiserver + '/public/webinars/inscripcion/status/', inscripcionUpdate, { headers: { 'Content-Type': 'application/json', } }).then(response =>
                {
                    Swal.fire(
                    {
                        icon: 'warning',
                        title: "Pendiente",
                        text: "Tu pago está siendo procesado, en cuando tengamos confirmación de la institución financiera nos pondremos en contacto contigo",
                        allowOutsideClick: false
                    }).then(result =>
                    {
                        if(result.isConfirmed)
                        {
                            window.location = "./payment";
                        }
                    });
                })
            }
        },

        seleccionarTipoCurso(tipo)
        {
            this.tipo_curso = tipo;
            this.inscripcion.tipo_curso = tipo;
            // COMENTADO: Opción de curso teórico eliminada del frontend
            // this.inscripcion.precio_total = tipo === 'teorico' ? this.inscripcion.precio_teorico : tipo === 'completo' ? this.inscripcion.precio_completo : 0;
            this.inscripcion.precio_total = tipo === 'completo' ? this.inscripcion.precio_completo : 0;
        },

        changePayment(payment)
        {
            this.paymentSelected = payment;
        },

        getInfoCurso: async function()
        {
            let response = await axios.get(global_apiserver + '/public/cursos/curso_by_permalink/?permalink=educacion-emocional-matea');

            if(response.data.response == "success")
            {
                this.datos_curso = response.data.data;
                this.inscripcion.precio_completo = this.datos_curso.COSTO;
                // COMENTADO: Opción de curso teórico eliminada del frontend
                // this.inscripcion.precio_teorico = this.datos_curso.COSTO_ALTERNATIVO;
                this.inscripcion.precio_total = this.inscripcion.precio_completo;
            }
            else
            {
                Swal.fire({
                    title: "Atención!",
                    text: "Error al conseguir la información del curso, avisa al administrador",
                    icon: "error",
                });
            }
        },

        formularioRegistro: async function()
        {
            if(!logged)
            {
                const btnSesion = document.querySelector("#btnSesion")
                const btnSesionMobile = document.querySelector("#btnSesionMobile")
                if(btnSesion)
                {
                    btnSesion.addEventListener("click", () =>
                    {
                        modal.showModal();
                    })
                }
                if(btnSesionMobile)
                {
                    btnSesionMobile.addEventListener("click", () =>
                    {
                        modal3.showModal();
                    })
                }
                const linkRegistro = document.querySelector("#registro-link")
                if(linkRegistro)
                {
                    linkRegistro.addEventListener("click", () => {
                        if(screen.width >= 1200)
                        {
                            modal.showModal();
                        }
                        else
                        {
                            modal3.showModal();
                        }
                    })
                }
            }

            const btncerrar = document.querySelector("#btncerrar")
            const btncerrar2 = document.querySelector("#btncerrar2")
            const btncerrar3 = document.querySelector("#btncerrar3")
            const btncerrar4 = document.querySelector("#btncerrar4")
            const modal = document.querySelector("#modal")
            const modal2 = document.querySelector("#modal2")
            const modal3 = document.querySelector("#modal3")
            const modal4 = document.querySelector("#modal4")

            if(btncerrar && modal)
            {
                btncerrar.addEventListener("click", () => {
                    modal.close();
                })
            }
            if(btncerrar2 && modal2)
            {
                btncerrar2.addEventListener("click", () => {
                    modal2.close();
                })
            }
            if(btncerrar3 && modal3)
            {
                btncerrar3.addEventListener("click", () => {
                    modal3.close();
                })
            }
            if(btncerrar4 && modal4)
            {
                btncerrar4.addEventListener("click", () => {
                    modal4.close();
                })
            }
        },

        validarContraseña: async function()
        {
            this.contrasenaCoincide = this.inscripcion.CONTRASENA === this.inscripcion.CONTRASENA_CONFIRMA;
            const pswd = this.inscripcion.CONTRASENA;

            if(pswd.length < 8)
            {
                $('#valida-longitud').removeClass('d-none').addClass('d-block');
            }
            else
            {
                $('#valida-longitud').removeClass('d-block').addClass('d-none');
            }

            if(!/[A-Z]/.test(pswd))
            {
                $('#valida-mayuscula').removeClass('d-none').addClass('d-block');
            }
            else
            {
                $('#valida-mayuscula').removeClass('d-block').addClass('d-none');
            }

            if(!/\d/.test(pswd))
            {
                $('#valida-numero').removeClass('d-none').addClass('d-block');
            }
            else
            {
                $('#valida-numero').removeClass('d-block').addClass('d-none');
            }

            if(pswd.length === 0)
            {
                $('#valida-longitud').removeClass('d-block').addClass('d-none');
                $('#valida-numero').removeClass('d-block').addClass('d-none');
                $('#valida-mayuscula').removeClass('d-block').addClass('d-none');
            }
        },

        validarEdad()
        {
            const edad_minima = 18;
            const fecha_nacimiento = new Date(this.inscripcion.FECHA_NACIMIENTO);
            const hoy = new Date();

            if(isNaN(fecha_nacimiento.getTime()))
            {
                this.edad_invalida = true;
                return;
            }

            let edad = hoy.getFullYear() - fecha_nacimiento.getFullYear();
            const mes = hoy.getMonth() - fecha_nacimiento.getMonth();

            if(mes < 0 || (mes === 0 && hoy.getDate() < fecha_nacimiento.getDate()))
            {
                edad--;
            }

            if(edad < edad_minima)
            {
                this.edad_invalida = true;
            }
            else
            {
                this.edad_invalida = false;
            }
        },

        abrirCalendario2005: function(event)
        {
            const input = event.target;
            
            if(!this.inscripcion.FECHA_NACIMIENTO || this.inscripcion.FECHA_NACIMIENTO === '')
            {
                const fecha2005 = '2005-01-01';
                input.value = fecha2005;
                this.inscripcion.FECHA_NACIMIENTO = fecha2005;
                
                setTimeout(() => 
                {
                    input.showPicker();
                }, 10);
            }
            else
            {
                input.showPicker();
            }
        },

        toggleDropdown()
        {
            this.isDropdownVisible = !this.isDropdownVisible;
        },

        seleccionar_sexo(opcion, event)
        {
            event.stopPropagation();
            this.inscripcion.SEXO = opcion;
            this.isDropdownVisible = false;
        },

        toggleDropdownEstado()
        {
            this.isDropdownVisibleEstado = !this.isDropdownVisibleEstado;
        },

        seleccionar_estado(opcion, event)
        {
            event.stopPropagation();
            this.inscripcion.ESTADO = opcion;
            this.isDropdownVisibleEstado = false;
        },

        togglePassword(field)
        {
            if(field === 'password')
            {
                this.mostrar_password = !this.mostrar_password;
            }
            else
            {
                this.mostrar_password_confirm = !this.mostrar_password_confirm;
            }
        },

        agregarUsuario: async function()
        {
            let response = await axios.post(`${global_apiserver}/public/elearning/nuevo_usuario/`, this.inscripcion);

            if(response.data.response == "success")
            {
                Swal.fire({
                    icon: 'success',
                    title: response.data.title,
                    html: response.data.message
                });
            }
            else
            {
                Swal.fire({
                    icon: 'error',
                    title: response.data.title,
                    html: response.data.message
                });
            }

            const modal2 = document.querySelector("#modal2");
            const modal4 = document.querySelector("#modal4");
            if (modal2) modal2.close();
            if (modal4) modal4.close();
        },

        buscar_cupon: async function()
        {
            if(!this.cupon.NOMBRE || this.cupon.NOMBRE.trim() === '')
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Ingresa un cupón',
                    text: 'Por favor escribe el código del cupón'
                });
                return;
            }

            let response = await axios.get(global_apiserver + '/public/webinars/cupon_by_name/?cupon=' + this.cupon.NOMBRE);

            if(response.data.response === "success")
            {
                const cuponData = response.data.data;

                // Verificar si el cupón ya fue usado
                if(this.cupones_usados.includes(cuponData.CUPON))
                {
                    Swal.fire({
                        icon: 'error',
                        title: 'El cupón ya se usó.'
                    });
                    return;
                }

                // Aplicar descuento
                if(cuponData.TIPO == 'cantidad') {
                    this.inscripcion.precio_total = parseFloat((this.inscripcion.precio_total - cuponData.VALOR).toFixed(2));
                    // COMENTADO: Opción de curso teórico eliminada del frontend
                    // this.inscripcion.precio_teorico = parseFloat((this.inscripcion.precio_teorico - cuponData.VALOR).toFixed(2));
                    this.inscripcion.precio_completo = parseFloat((this.inscripcion.precio_completo - cuponData.VALOR).toFixed(2));
                } else { // porcentaje
                    const descuento_total = (this.inscripcion.precio_total * cuponData.VALOR) / 100;
                    // COMENTADO: Opción de curso teórico eliminada del frontend
                    // const descuento_teorico = (this.inscripcion.precio_teorico * cuponData.VALOR) / 100;
                    const descuento_completo = (this.inscripcion.precio_completo * cuponData.VALOR) / 100;

                    this.inscripcion.precio_total = parseFloat((this.inscripcion.precio_total - descuento_total).toFixed(2));
                    // COMENTADO: Opción de curso teórico eliminada del frontend
                    // this.inscripcion.precio_teorico = parseFloat((this.inscripcion.precio_teorico - descuento_teorico).toFixed(2));
                    this.inscripcion.precio_completo = parseFloat((this.inscripcion.precio_completo - descuento_completo).toFixed(2));
                }

                this.id_cupon = cuponData.ID;
                this.cupones_usados.push(cuponData.CUPON);

                const cuponInfo = {
                    CUPON: cuponData.CUPON,
                    TIPO: cuponData.TIPO,
                    VALOR: cuponData.VALOR
                };
                this.cupon_json_string = JSON.stringify(cuponInfo);

                this.cupon = {
                    NOMBRE: this.cupon.NOMBRE
                };

                Swal.fire({
                    icon: 'success',
                    title: 'Cupón aplicado correctamente',
                    text: `Descuento de ${cuponData.TIPO === 'porcentaje' ? cuponData.VALOR + '%' : 'MXN $' + cuponData.VALOR} aplicado`
                });

            }
            else if(response.data.response == "warning")
            {
                Swal.fire({
                    icon: 'warning',
                    title: response.data.message
                });
            }
            else
            {
                Swal.fire({
                    icon: 'error',
                    title: 'Cupón inválido',
                    text: 'Verifica el código del cupón'
                });
            }
        },
    }
});
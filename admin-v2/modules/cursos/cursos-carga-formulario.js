axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        sel_curso: [],
        cursos_filtrados: [],
        curso: "",
        curso_seleccionado: null,
        busqueda_curso: "",
        mostrar_dropdown: false,
        precio:
        {
            COSTO: 0
        },
        usuarios: [],
        no_usuarios: 1,
        cargando: false,
        validando: false
    },
    watch:
    {
        usuarios:
        {
            handler()
            {
                this.no_usuarios = this.usuarios.length;
            }
        },

        curso:
        {
            async handler()
            {
                if(this.curso && this.curso !== "")
                {
                    const curso_encontrado = this.sel_curso.find(c => c.ID == this.curso);
                    if(curso_encontrado)
                    {
                        this.curso_seleccionado = curso_encontrado;
                        this.busqueda_curso = curso_encontrado.NOMBRE;
                    }
                    await this.obtenerPrecio();
                    for(let usuario of this.usuarios)
                    {
                        this.usuarioLimpiarCampos(usuario);
                        usuario.datos_pago.precio.PRECIO = this.precio.COSTO;
                        usuario.datos_pago.precio.CAMBIO = "";
                        usuario.datos_pago.precio.TOTAL = this.precio.COSTO;
                    }
                }
                else
                {
                    this.curso_seleccionado = null;
                    this.busqueda_curso = "";
                }
            }
        }
    },

    mounted: async function()
    {
        await this.obtenerCursos();
        this.nuevoUsuario();
        this.configurarToastr();
        this.inicializarDropdown();
    },

    methods:
    {
        configurarToastr: function()
        {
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

        inicializarDropdown: function()
        {
            const self = this;
            document.addEventListener('click', function(event)
            {
                const dropdown = document.getElementById('dropdown-cursos');
                if(dropdown && !dropdown.contains(event.target))
                {
                    self.mostrar_dropdown = false;
                }
            });
        },

        filtrarCursos: function()
        {
            if(!this.busqueda_curso || this.busqueda_curso.trim() === "")
            {
                this.cursos_filtrados = this.sel_curso.slice();
            }
            else
            {
                const busqueda = this.busqueda_curso.toLowerCase().trim();
                this.cursos_filtrados = this.sel_curso.filter(curso =>
                {
                    const nombre = (curso.NOMBRE || "").toLowerCase();
                    let descripcion_texto = "";
                    if(curso.DESCRIPCION)
                    {
                        descripcion_texto = curso.DESCRIPCION.replace(/<[^>]*>/g, "").replace(/&nbsp;/g, " ").toLowerCase();
                    }
                    return nombre.includes(busqueda) || descripcion_texto.includes(busqueda);
                });
            }
            this.mostrar_dropdown = true;
        },

        seleccionarCurso: function(curso)
        {
            this.curso = curso.ID;
            this.curso_seleccionado = curso;
            this.busqueda_curso = curso.NOMBRE;
            this.mostrar_dropdown = false;
        },

        limpiarDescripcion: function(descripcion)
        {
            if(!descripcion) return "";
            let texto = descripcion.replace(/<[^>]*>/g, "");
            texto = texto.replace(/&nbsp;/g, " ");
            texto = texto.replace(/&amp;/g, "&");
            texto = texto.replace(/&lt;/g, "<");
            texto = texto.replace(/&gt;/g, ">");
            texto = texto.replace(/&quot;/g, '"');
            texto = texto.trim();
            if(texto.length > 100)
            {
                texto = texto.substring(0, 100) + "...";
            }
            return texto;
        },

        validarEmail: function(email)
        {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return regex.test(email);
        },

        validarTelefono: function(telefono)
        {
            const regex = /^[0-9]{10}$/;
            return regex.test(telefono.replace(/\s+/g, ''));
        },

        validarNumero: function(valor)
        {
            return !isNaN(parseFloat(valor)) && isFinite(valor) && parseFloat(valor) > 0;
        },

        resizeUsuarios: function()
        {
            if(this.no_usuarios === this.usuarios.length) return;
            if(this.no_usuarios < 1)
            {
                this.no_usuarios = 1;
                return;
            }
            if(this.no_usuarios > 150)
            {
                this.no_usuarios = 150;
                toastr.warning("El número máximo de usuarios es 150");
                return;
            }
            if(this.no_usuarios > this.usuarios.length)
            {
                let filas = this.no_usuarios - this.usuarios.length;
                for(let i = 0; i < filas; i++)
                {
                    this.nuevoUsuario();
                }
            }
            else
            {
                let filas = this.usuarios.length - this.no_usuarios;
                this.usuarios.splice(this.no_usuarios, filas);
            }
        },

        nuevoUsuario: function()
        {
            let nuevo_usuario = {
                datos:
                {
                    NOMBRE: "",
                    EMAIL: "",
                    TELEFONO: ""
                },
                datos_pago:
                {
                    pago: "",
                    tipo: "",
                    tipo_pago: "",
                    cupon:
                    {
                        NOMBRE: "",
                        VALIDAR: false
                    },
                    response_cupon: {},
                    paga_con: "",
                    precio:
                    {
                        PRECIO: this.precio.COSTO || 0,
                        CAMBIO: "",
                        TOTAL: this.precio.COSTO || 0
                    },
                    folio: "",
                    banco: "",
                    cuenta: "",
                    referencia: "",
                    date: "",
                    hora: ""
                },
                errores: [],
                validando: false
            };
            this.usuarios.push(nuevo_usuario);
        },

        eliminarUsuario: function(idx)
        {
            if(this.usuarios.length <= 1)
            {
                toastr.warning("Debe haber al menos un usuario");
                return;
            }
            Swal.fire({
                title: '¿Eliminar usuario?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.usuarios.splice(idx, 1);
                    toastr.success("Usuario eliminado");
                }
            });
        },

        usuarioLimpiarCampos: function(usuario)
        {
            usuario.datos_pago.paga_con = "";
            usuario.datos_pago.precio.CAMBIO = "";
            usuario.datos_pago.precio.TOTAL = this.precio.COSTO || 0;
            usuario.datos_pago.folio = "";
            usuario.datos_pago.banco = "";
            usuario.datos_pago.cuenta = "";
            usuario.datos_pago.referencia = "";
            usuario.datos_pago.date = "";
            usuario.datos_pago.hora = "";
        },

        buscarUsuario: async function(usuario, evento)
        {
            let email = evento.target.value.trim();
            if(email === "")
            {
                usuario.datos.NOMBRE = "";
                usuario.datos.TELEFONO = "";
                return;
            }
            if(!this.validarEmail(email))
            {
                toastr.warning("El formato del correo electrónico no es válido");
                return;
            }
            usuario.validando = true;
            let response = await axios.get(GLOBAL_APISERVER + '/private/webinars/cliente_val/?email=' + email);
            usuario.validando = false;
            if(response.data.response === "success")
            {
                usuario.datos = response.data.data;
                toastr.success("Usuario encontrado");
            }
            else
            {
                toastr.info("Usuario no encontrado, complete los datos manualmente");
            }
        },

        buscarCupon: async function(usuario)
        {
            let cupon = usuario.datos_pago.cupon.NOMBRE.trim();
            if(cupon === "")
            {
                usuario.datos_pago.cupon.VALIDAR = false;
                usuario.datos_pago.precio.TOTAL = this.precio.COSTO || 0;
                return;
            }
            if(!this.curso || this.curso === "")
            {
                toastr.warning("Debe seleccionar un curso primero");
                return;
            }
            usuario.validando = true;
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/cupon_by_name/?cupon=' + cupon);
            usuario.validando = false;
            if(response.data.response === "success")
            {
                usuario.datos_pago.response_cupon = {};
                usuario.datos_pago.cupon = response.data.data;
                let precio_base = parseFloat(this.precio.COSTO) || 0;
                let minimo_compra = parseFloat(response.data.data.MINIMO_COMPRA) || 0;
                if(precio_base >= minimo_compra)
                {
                    let total = precio_base;
                    if(usuario.datos_pago.cupon.TIPO === 'cantidad')
                    {
                        total = total - parseFloat(usuario.datos_pago.cupon.VALOR);
                        usuario.datos_pago.precio.porcentaje = parseFloat(usuario.datos_pago.cupon.VALOR).toFixed(2);
                    }
                    else
                    {
                        let descuento = (total * parseFloat(usuario.datos_pago.cupon.VALOR)) / 100;
                        usuario.datos_pago.precio.porcentaje = parseFloat(descuento).toFixed(2);
                        total = total - descuento;
                    }
                    usuario.datos_pago.precio.TOTAL = Math.max(0, parseFloat(total).toFixed(2));
                    if(parseFloat(usuario.datos_pago.precio.TOTAL) === 0)
                    {
                        usuario.datos_pago.pago = '5';
                        this.obtenerTipo(usuario);
                    }
                    usuario.datos_pago.cupon.NOMBRE = cupon;
                    usuario.datos_pago.cupon.VALIDAR = true;
                    toastr.success("Cupón aplicado correctamente");
                }
                else
                {
                    usuario.datos_pago.cupon = {NOMBRE: cupon, VALIDAR: false};
                    toastr.warning("No se cumple el mínimo de compra requerido");
                }
            }
            else
            {
                usuario.datos_pago.cupon = {NOMBRE: cupon, VALIDAR: false};
                if(response.data.response === "warning")
                {
                    usuario.datos_pago.response_cupon.response = "warning";
                    usuario.datos_pago.response_cupon.message = response.data.message;
                    toastr.warning(response.data.message);
                }
                else
                {
                    toastr.error(response.data.message || "Error al validar el cupón");
                }
            }
        },

        obtenerCursos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/cursos/no_borrados/');
            if(Array.isArray(response.data))
            {
                this.sel_curso = response.data;
            }
            else if(response.data.response === "success" && response.data.data)
            {
                this.sel_curso = response.data.data;
            }
            else if(response.data.CODIGO_ERROR)
            {
                toastr.error("Error al cargar los cursos: " + (response.data.MENSAJE_ERROR || "Error desconocido"));
                this.sel_curso = [];
            }
            else
            {
                this.sel_curso = [];
                toastr.warning("No se encontraron cursos disponibles");
            }
            this.cursos_filtrados = this.sel_curso.slice();
        },

        obtenerPrecio: async function()
        {
            if(!this.curso || this.curso === "")
            {
                return;
            }
            let response = await axios.get(GLOBAL_APISERVER + '/private/cursos/costo/?id=' + this.curso);
            if(response.data.response === "success")
            {
                this.precio = response.data.data;
                this.precio.COSTO = parseFloat(this.precio.COSTO) || 0;
                this.precio.TOTAL = this.precio.COSTO;
            }
            else
            {
                toastr.error("Error al obtener el precio del curso");
            }
        },

        obtenerCambio: function(usuario, evento)
        {
            let valor = evento.target.value.trim();
            if(valor === "")
            {
                usuario.datos_pago.precio.CAMBIO = "";
                return;
            }
            if(!this.validarNumero(valor))
            {
                toastr.warning("Ingrese un monto válido");
                usuario.datos_pago.paga_con = "";
                usuario.datos_pago.precio.CAMBIO = "";
                return;
            }
            let paga_con = parseFloat(valor);
            let total = parseFloat(usuario.datos_pago.precio.TOTAL) || 0;
            if(paga_con < total)
            {
                toastr.warning("El monto pagado debe ser mayor o igual al total");
                usuario.datos_pago.paga_con = "";
                usuario.datos_pago.precio.CAMBIO = "";
                return;
            }
            usuario.datos_pago.precio.CAMBIO = (paga_con - total).toFixed(2);
        },

        obtenerTipo: function(usuario)
        {
            switch(usuario.datos_pago.pago)
            {
                case "1":
                    usuario.datos_pago.tipo = "Efectivo";
                    usuario.datos_pago.tipo_pago = "";
                    break;
                case "2":
                    usuario.datos_pago.tipo = "Tarjeta";
                    usuario.datos_pago.tipo_pago = "Debito";
                    break;
                case "3":
                    usuario.datos_pago.tipo = "Tarjeta";
                    usuario.datos_pago.tipo_pago = "Credito";
                    break;
                case "4":
                    usuario.datos_pago.tipo = "Transferencia";
                    usuario.datos_pago.tipo_pago = "";
                    break;
                case "5":
                    usuario.datos_pago.tipo = "Cupon";
                    usuario.datos_pago.tipo_pago = "";
                    break;
                default:
                    usuario.datos_pago.tipo = "";
                    usuario.datos_pago.tipo_pago = "";
            }
        },

        validarUsuario: function(usuario, idx)
        {
            usuario.errores = [];
            if(!usuario.datos.NOMBRE || usuario.datos.NOMBRE.trim() === "")
            {
                usuario.errores.push("El nombre es requerido");
            }
            if(!usuario.datos.EMAIL || usuario.datos.EMAIL.trim() === "")
            {
                usuario.errores.push("El correo electrónico es requerido");
            }
            else if(!this.validarEmail(usuario.datos.EMAIL))
            {
                usuario.errores.push("El formato del correo electrónico no es válido");
            }
            if(!usuario.datos.TELEFONO || usuario.datos.TELEFONO.trim() === "")
            {
                usuario.errores.push("El teléfono es requerido");
            }
            else if(!this.validarTelefono(usuario.datos.TELEFONO))
            {
                usuario.errores.push("El teléfono debe tener 10 dígitos");
            }
            if(!usuario.datos_pago.pago || usuario.datos_pago.pago === "")
            {
                usuario.errores.push("Debe seleccionar un tipo de pago");
            }
            if(usuario.datos_pago.pago === "1")
            {
                if(!usuario.datos_pago.paga_con || usuario.datos_pago.paga_con === "")
                {
                    usuario.errores.push("Debe especificar el monto pagado");
                }
                else if(!this.validarNumero(usuario.datos_pago.paga_con))
                {
                    usuario.errores.push("El monto pagado debe ser un número válido");
                }
            }
            if(usuario.datos_pago.pago === "2" || usuario.datos_pago.pago === "3")
            {
                if(!usuario.datos_pago.folio || usuario.datos_pago.folio.trim() === "")
                {
                    usuario.errores.push("El folio es requerido");
                }
            }
            if(usuario.datos_pago.pago === "4")
            {
                if(!usuario.datos_pago.banco || usuario.datos_pago.banco.trim() === "")
                {
                    usuario.errores.push("El banco es requerido");
                }
                if(!usuario.datos_pago.cuenta || usuario.datos_pago.cuenta.trim() === "")
                {
                    usuario.errores.push("La cuenta es requerida");
                }
                if(!usuario.datos_pago.referencia || usuario.datos_pago.referencia.trim() === "")
                {
                    usuario.errores.push("La referencia es requerida");
                }
                if(!usuario.datos_pago.date || usuario.datos_pago.date === "")
                {
                    usuario.errores.push("La fecha es requerida");
                }
                if(!usuario.datos_pago.hora || usuario.datos_pago.hora === "")
                {
                    usuario.errores.push("La hora es requerida");
                }
            }
            return usuario.errores.length === 0;
        },

        validarFormulario: function()
        {
            if(!this.curso || this.curso === "")
            {
                toastr.error("Debe seleccionar un curso");
                return false;
            }
            if(this.usuarios.length === 0)
            {
                toastr.error("Debe agregar al menos un usuario");
                return false;
            }
            let todos_validos = true;
            this.usuarios.forEach((usuario, idx) =>
            {
                if(!this.validarUsuario(usuario, idx))
                {
                    todos_validos = false;
                }
            });
            if(!todos_validos)
            {
                toastr.error("Por favor, corrija los errores en el formulario");
            }
            return todos_validos;
        },

        inscribirUsuarios: async function()
        {
            if(!this.validarFormulario())
            {
                return;
            }
            Swal.fire({
                title: '¿Confirmar inscripción?',
                text: `Se inscribirán ${this.usuarios.length} usuario(s) al curso`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, confirmar',
                cancelButtonText: 'Cancelar'
            }).then(async (result) =>
            {
                if(!result.isConfirmed)
                {
                    return;
                }
                this.cargando = true;
                let post_usuarios = this.usuarios.map((usu, idx) =>
                {
                    let post_cupon = "";
                    if(usu.datos_pago.cupon && usu.datos_pago.cupon.VALIDAR)
                    {
                        post_cupon = JSON.stringify({
                            CUPON: usu.datos_pago.cupon.CUPON,
                            TIPO: usu.datos_pago.cupon.TIPO,
                            VALOR: usu.datos_pago.cupon.VALOR
                        });
                    }
                    return {
                        ID: idx,
                        NOMBRE: usu.datos.NOMBRE.trim(),
                        APELLIDOS: '',
                        EMAIL: usu.datos.EMAIL.trim(),
                        TELEFONO: usu.datos.TELEFONO.trim(),
                        TIPO_DE_PAGO: usu.datos_pago.tipo,
                        CUPON: post_cupon,
                        CUPON_ID: usu.datos_pago.cupon && usu.datos_pago.cupon.ID ? usu.datos_pago.cupon.ID : null,
                        TOTAL: parseFloat(usu.datos_pago.precio.TOTAL) || 0,
                        PAGA_CON: usu.datos_pago.pago === "1" ? parseFloat(usu.datos_pago.paga_con) : null,
                        CAMBIO: usu.datos_pago.precio.CAMBIO && usu.datos_pago.precio.CAMBIO !== "" ? parseFloat(usu.datos_pago.precio.CAMBIO) : 0,
                        TIPO_TARJETA: (usu.datos_pago.pago === "2" || usu.datos_pago.pago === "3") ? usu.datos_pago.tipo_pago : null,
                        FOLIO_BAUCHER: (usu.datos_pago.pago === "2" || usu.datos_pago.pago === "3") ? usu.datos_pago.folio.trim() : null,
                        BANCO: usu.datos_pago.pago === "4" ? usu.datos_pago.banco.trim() : null,
                        CUENTA: usu.datos_pago.pago === "4" ? usu.datos_pago.cuenta.trim() : null,
                        REFERENCIA: usu.datos_pago.pago === "4" ? usu.datos_pago.referencia.trim() : null,
                        FECHA: usu.datos_pago.pago === "4" ? usu.datos_pago.date : null,
                        HORA: usu.datos_pago.pago === "4" ? usu.datos_pago.hora : null,
                        STATUS: "pagada"
                    };
                });
                let post_data = {
                    ID: this.curso,
                    tipo: "curso",
                    usuarios: post_usuarios
                };
                this.usuarios.forEach(usu =>
                {
                    usu.errores = [];
                });
                let response = await axios.post(GLOBAL_APISERVER + '/private/webinars/bulk/inscripcion_usuarios/', post_data);
                this.cargando = false;
                if(response.data.response === "success")
                {
                    let msg = "";
                    if(response.data.insertados && response.data.insertados.length > 0)
                    {
                        if(response.data.insertados.length === 1)
                        {
                            msg = "1 usuario registrado correctamente. ";
                        }
                        else
                        {
                            msg = `${response.data.insertados.length} usuarios registrados correctamente. `;
                        }
                        for(let key of response.data.insertados)
                        {
                            if(this.usuarios[key])
                            {
                                await this.restablecerPassword(this.usuarios[key]);
                            }
                        }
                    }
                    if(response.data.inscritos && response.data.inscritos.length > 0)
                    {
                        if(response.data.inscritos.length === 1)
                        {
                            msg += "1 usuario inscrito correctamente.";
                        }
                        else
                        {
                            msg += `${response.data.inscritos.length} usuarios inscritos correctamente.`;
                        }
                        for(let key of response.data.inscritos)
                        {
                            if(this.usuarios[key])
                            {
                                await this.sendEmailBienvenida(this.usuarios[key]);
                            }
                        }
                    }
                    Swal.fire({
                        title: '¡Excelente!',
                        text: msg,
                        icon: 'success',
                        confirmButtonText: 'Ok'
                    }).then((_result) =>
                    {
                        location.replace(document.referrer);
                    });
                }
                else if(response.data.response === "error")
                {
                    let msgErrores = response.data.message || {};
                    let iterator = Object.keys(msgErrores);
                    for(let key of iterator)
                    {
                        if(this.usuarios[key])
                        {
                            this.usuarios[key].errores = Array.isArray(msgErrores[key]) ? msgErrores[key] : [msgErrores[key]];
                        }
                    }
                    Swal.fire({
                        title: '¡Atención!',
                        text: "Uno o varios usuarios no se insertaron. Por favor, verifica los datos.",
                        icon: 'warning',
                        confirmButtonText: 'Ok'
                    });
                }
                else
                {
                    Swal.fire({
                        title: '¡Error!',
                        text: response.data.message || "Ocurrió un error al procesar la solicitud",
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                }
            });
        },

        async restablecerPassword(usuario)
        {
            let resResetPassword = await axios.get(`${GLOBAL_APISERVER}/public/usuarios/get/usuario/?email=${usuario.datos.EMAIL}`);
            if(resResetPassword.data.response === 'success')
            {
                let data = resResetPassword.data.data;
                await this.sendEmailRecuperarPassword(usuario, data);
                toastr.success(`Se ha enviado un email a ${usuario.datos.NOMBRE} para establecer su contraseña`);
            }
        },

        async sendEmailRecuperarPassword(usuario, data)
        {
            let url = `${GLOBAL_APISERVER}/public/usuarios/recuperapass/usuarios/publicos/?email=${usuario.datos.EMAIL}`;
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3372685&einstancia=${data.EMAIL_INSTANCIA}&tipo=asignacion`;
            await axios.get(url);
        },

        async sendEmailBienvenida(usuario)
        {
            let nombre_curso = "";
            if(this.sel_curso && Array.isArray(this.sel_curso))
            {
                let curso_encontrado = this.sel_curso.find(c => c.ID == this.curso);
                if(curso_encontrado)
                {
                    nombre_curso = curso_encontrado.NOMBRE;
                }
            }
            let post_data = {
                NOMBRE_CURSO: nombre_curso
            };
            let respEmail = await axios.post(`${GLOBAL_APISERVER}/public/website/email_usuario_publico/?correo=${usuario.datos.EMAIL}&template=bienvenida-curso`, post_data);
            if(respEmail.data.response === 'success')
            {
                toastr.success(`Se ha enviado un email de bienvenida a ${usuario.datos.NOMBRE}`);
            }
        }
    },

    filters:
    {
        divisa: function(value)
        {
            if(isNaN(parseFloat(value)))
            {
                return "$0.00";
            }
            let formatter = new Intl.NumberFormat('es-MX',
            {
                style: 'currency',
                currency: 'MXN'
            });
            return formatter.format(value);
        }
    }
});

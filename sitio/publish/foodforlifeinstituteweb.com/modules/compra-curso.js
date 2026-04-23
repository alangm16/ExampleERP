axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        GLOBAL_ID: GLOBAL_ID,
        logueado: false,
        logueado_email: false,
        compra_repetida: false,
        response_cupon: {},
        id_usuario: "",
        fechas: [],
        precio: {},
        datos_curso: [],
        costo: '',
        curso: '',
        fecha: '',
        nombre: '',
        apellidos: '',
        email: '',
        password: '',
        telefono: '',
        tab_seleccionada: 1,
        obj_orden: {},
        val_id_usuario: '',
        cupon: {},
        terminos: false,
        fecha_nac: ''
    },

    mounted: async function()
    {
        this.curso = curso;
        if(usuario)
        {
            await this.obtener_usuario(usuario);
        }
        else if(GLOBAL_ID)
        {
            const res = await axios.post(global_apiserver + '/public/cursos/sin_login/validar_sesion_webinar/', { GLOBAL_ID },);
            if(res.data.response === 'success')
            {
                this.establecer_usuario_logueado(res.data.usuario);
            }
        }

        if(id_curso_pago != 0)
        {
            await this.obtener_datos_inscripcion();
        }

        this.obtener_curso();

    },

    methods:
    {
        establecer_usuario_logueado: function(usuarioData)
        {
            this.logueado = true;
            this.logueado_email = true;
            this.id_usuario = usuarioData.ID_WEBINAR_USUARIO;
            this.nombre = usuarioData.NOMBRE;
            this.apellidos = usuarioData.APELLIDO;
            this.email = usuarioData.EMAIL;
            this.password = usuarioData.PASSWORD || '';
            this.telefono = usuarioData.TELEFONO || '';
            this.fecha_nac = usuarioData.FECHA_NACIMIENTO || '';
            localStorage.setItem('usuario_pago', JSON.stringify(usuarioData));
            if(typeof window.usuario !== 'undefined')
            {
                window.usuario = usuarioData.EMAIL;
            }
            else
            {
                Object.defineProperty(window, 'usuario',
                {
                    value: usuarioData.EMAIL,
                    writable: true,
                    configurable: true
                });
            }
            this.$forceUpdate();
        },

        validacion_campos()
        {
            if(this.logueado)
            {
                this.obtener_nombre();
                return;
            }
            const campos = ["nombre", "email", "pass", "telefono"];
            for(let id_campo of campos)
            {
                const input = document.getElementById(id_campo);
                if(input && !input.checkValidity())
                {
                    input.reportValidity();
                    input.focus();
                    return;
                }
            }
            this.obtener_nombre();
        },

        cambiarTab(nuevaTab)
        {
            if(nuevaTab === 2 && !this.terminos)
            {
                Swal.fire(
                {
                    title: 'Atención',
                    text: 'Debes aceptar los términos y condiciones para continuar.',
                    icon: 'warning',
                    confirmButtonText: 'Ok'
                });
                return;
            }
            this.tab_seleccionada = nuevaTab;
        },

        obtener_usuario: async function()
        {
            await axios.get(global_apiserver + '/public/webinars/usuario_by_email_data/?usuario=' + usuario)
                .then(response =>
                {
                    const usuario_data = response.data;
                    if(usuario)
                    {
                        this.id_usuario = usuario_data.ID_WEBINAR_USUARIO
                        this.logueado = true;
                        this.nombre = usuario_data.NOMBRE;
                        this.apellidos = usuario_data.APELLIDO;
                        this.email = usuario_data.EMAIL;
                        this.telefono = usuario_data.TELEFONO;
                        this.password = usuario_data.PASSWORD;
                        this.fecha_nac = usuario_data.FECHA_NACIMIENTO;
                        this.logueado_email = true;
                    }
                })
                .catch(error =>
                {
                    toast.error(error);
                })
        },

        update_usuario: async function()
        {
            put_data = {
                ID: this.id_usuario,
                NOMBRE: this.nombre,
                APELLIDO: this.apellidos,
                EMAIL: this.email,
                TELEFONO: this.telefono,
                FECHA_NACIMIENTO: this.fecha_nac
            }
            await axios.put(global_apiserver + '/public/webinars/modificar/', put_data)
                .then(response =>
                {})
        },

        obtener_datos_inscripcion: async function()
        {
            await axios.get(global_apiserver + '/public/cursos/inscripcion/?inscripcion=' + id_curso_pago)
                .then(response =>
                {
                    this.nombre = response.data.data.NOMBRE;
                    this.apellidos = response.data.data.APELLIDO;
                    this.email = response.data.data.EMAIL;
                    this.fecha = response.data.data.ID_curso;
                    this.telefono = response.data.data.TELEFONO;
                    this.fecha_nac = response.data.data.FECHA_NACIMIENTO;
                    this.costo = '$' + response.data.data.COSTO;
                    this.precio.TOTAL = response.data.data.COSTO;
                    if(response.data.data.CUPON)
                    {
                        var cupon = JSON.parse(response.data.data.CUPON);
                        this.cupon.CUPON = cupon.CUPON;
                        this.precio.porcentaje = parseFloat(response.data.data.DESCUENTO).toFixed(2);
                        this.precio.TOTAL = parseFloat(response.data.data.TOTAL).toFixed(2);
                        this.cupon.VALIDAR = true;
                    }
                })
                .catch(function(error)
                {
                    toast.error(error);
                });
        },

        async obtener_curso()
        {
            axios.get(global_apiserver + '/public/cursos/curso_by_permalink/?permalink=' + permalink)
                .then(response =>
                {
                    this.datos_curso = response.data.data;
                    const costo_valor = parseFloat(response.data.data.COSTO || 0);
                    const porcentaje_descuento = parseFloat(response.data.data.PORCENTAJE_DESCUENTO || 0);
                    this.precio.TOTAL = costo_valor;
                    if(porcentaje_descuento > 0)
                    {
                        this.precio.PRECIO_INFLADO = parseFloat((costo_valor / (1 - (porcentaje_descuento / 100))).toFixed(2));
                        this.precio.PORCENTAJE_DESCUENTO = porcentaje_descuento;
                    }
                    else
                    {
                        this.precio.PRECIO_INFLADO = null;
                        this.precio.PORCENTAJE_DESCUENTO = 0;
                    }
                    this.costo = '$' + costo_valor;
                    this.validar_compra_repetida();
                })
                .catch(function(error)
                {
                    toast.error(error);
                });
        },

        validar_compra_repetida: async function()
        {
            await axios.get(global_apiserver + '/public/cursos/compra_repetida/?usuario=' + this.id_usuario + '&curso=' + this.datos_curso.ID)
                .then(response =>
                {
                    if(response.data.data)
                    {
                        this.compra_repetida = true;
                    }
                    else
                    {
                        this.compra_repetida = false;
                    }
                })
                .catch(function(error)
                {
                    toast.error(error);
                });
        },

        async guardar_usuario()
        {
            let th = this;
            let post_data = {
                NOMBRE: this.nombre,
                APELLIDO: this.apellidos,
                EMAIL: this.email,
                TELEFONO: this.telefono,
                FECHA_NACIMIENTO: this.fecha_nac
            }
            return axios.post(global_apiserver + '/public/webinars/cliente/', post_data);
        },

        async obtener_nombre()
        {
            if(this.terminos != true)
            {
                return Swal.fire(
                {
                    title: "¡Atención!",
                    text: "Debes aceptar los terminos y condiciones",
                    icon: "warning",
                    confirmButtonText: "Ok"
                })
            }
            else
            {
                if(this.tab_seleccionada == 1 && (!this.nombre || !this.email || !this.telefono))
                {
                    return Swal.fire(
                    {
                        title: "¡Atención!",
                        text: "Tus datos deben estar completos",
                        icon: "warning",
                        confirmButtonText: "Ok"
                    })
                }
                else
                {
                    if(this.compra_repetida == true) return Swal.fire(
                    {
                        title: '¡Atención!',
                        text: "Ya estas inscrito a este curso ",
                        icon: 'warning',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                    });
                    if(this.logueado == true || this.logueado_email == true)
                    {
                        const response = await axios.get(global_apiserver + '/public/webinars/usuario_validar/?email=' + this.email)
                        const usuario_existe = response.data.validacion;
                        if(usuario_existe)
                        {
                            this.val_id_usuario = response.data.data[0].ID;
                            this.id_usuario = this.val_id_usuario;
                            this.update_usuario();
                            this.obj_orden.ID = this.val_id_usuario;
                            if(id_curso_pago != 0)
                            {
                                await this.actualizar_orden();
                            }
                            else
                            {
                                await this.btn_crear_orden();
                            }
                            return;
                        }
                    }
                    else
                    {
                        localStorage.removeItem('usuario_pago');
                        localStorage.removeItem('hash_sesion');
                        const registro = await axios.post(global_apiserver + '/public/cursos/sin_login/registro_usuario/', { NOMBRE: this.nombre, APELLIDO: this.apellidos, EMAIL: this.email, PASSWORD: this.password, TELEFONO: this.telefono, });
                        if(registro.data.response === "success")
                        {
                            localStorage.setItem('hash_sesion', registro.data.token || registro.data.usuario.HASH);
                            this.establecer_usuario_logueado(registro.data.usuario);
                            this.obj_orden.ID = this.id_usuario;
                            await this.restablecerPassword(this.email);
                            if(id_curso_pago != 0)
                            {
                                await this.actualizar_orden();
                            }
                            else
                            {
                                await this.btn_crear_orden();
                            }
                        }
                        else if(registro.data.response === "error")
                        {
                            if(registro.data.message && registro.data.message.toLowerCase().includes("correo"))
                            {
                                return Swal.fire(
                                {
                                    title: '¡Correo existente!',
                                    text: registro.data.message,
                                    icon: 'error',
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'Entendido'
                                });
                            }
                            return Swal.fire(
                            {
                                title: '¡Algo salió mal!',
                                text: registro.data.message,
                                icon: 'error',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'Ok'
                            });
                        }
                    }
                }
            }
        },

        async btn_crear_orden()
        {
            if(!this.datos_curso.ID)
            {
                await this.obtener_curso();
            }
            if(!this.id_usuario)
            {
                Swal.fire(
                {
                    title: 'Error',
                    text: 'No se pudo validar el usuario, intente de nuevo',
                    icon: 'error'
                });
                return;
            }
            let cupon = null;
            if(this.cupon.ID)
            {
                cupon = {};
                cupon.CUPON = this.cupon.CUPON;
                cupon.TIPO = this.cupon.TIPO;
                cupon.VALOR = this.cupon.VALOR;
                await this.uso_cupon(this.cupon.ID);
                cupon = JSON.stringify(cupon);
            }
            this.obj_orden.ID_CURSO = this.datos_curso.ID;
            this.obj_orden.TIPO_DE_PAGO = "pendiente";
            if(this.precio.TOTAL == 0)
            {
                this.obj_orden.TIPO_DE_PAGO = "cupon";
            }

            this.obj_orden.CURSO = curso;
            this.obj_orden.curso = this.curso;
            this.obj_orden.PRECIO = this.precio.TOTAL;
            this.obj_orden.CUPON = cupon;
            this.obj_orden.LUGAR_INSCRIPCION = "sitio";
            localStorage.setItem('usuario_pago', JSON.stringify(
            {
                nombre: this.nombre,
                apellido: this.apellidos,
                email: this.email,
                telefono: this.telefono
            }));
            axios.post(global_apiserver + '/public/cursos/pago/', this.obj_orden)
                .then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        localStorage.setItem('usuario_pago', JSON.stringify(
                        {
                            nombre: app.nombre,
                            apellido: app.apellidos,
                            email: app.email,
                            telefono: app.telefono
                        }));
                        window.location = "./pagar-curso?inscripcion=" + response.data.id;
                    }
                    else if(response.data.response == "warning")
                    {
                        Swal.fire(
                        {
                            title: '¡Atención!',
                            text: response.data.message,
                            icon: 'warning',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Ok'
                        });
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: "¡Atención!",
                            text: response.data.message,
                            icon: "warning",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                window.location = "./inicio";
                            }
                            else
                            {}
                        })
                    }
                })
                .catch(function(error)
                {
                    toast.error(error);
                });
        },

        buscar_cupon()
        {
            axios.get(global_apiserver + '/public/webinars/cupon_by_name/?cupon=' + this.cupon.NOMBRE)
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.cupon = {};
                        this.response_cupon = {};
                        this.cupon = response.data.data;
                        this.cupon.VALIDAR = true;
                        if(parseInt(this.precio.TOTAL) > this.cupon.MINIMO_COMPRA)
                        {
                            if(this.cupon.TIPO == 'cantidad')
                            {
                                this.precio.TOTAL = this.precio.TOTAL - this.cupon.VALOR;
                                this.precio.porcentaje = parseFloat(this.cupon.VALOR).toFixed(2);
                                this.precio.TOTAL = parseFloat(this.precio.TOTAL).toFixed(2);
                            }
                            else
                            {
                                this.precio.porcentaje = (this.precio.TOTAL * this.cupon.VALOR) / 100;
                                this.precio.TOTAL = this.precio.TOTAL - this.precio.porcentaje;
                                this.precio.porcentaje = parseFloat(this.precio.porcentaje).toFixed(2);
                                this.precio.TOTAL = parseFloat(this.precio.TOTAL).toFixed(2);
                            }
                        }
                        else
                        {
                            this.cupon = {};
                            this.cupon.VALIDAR = false;
                            this.cupon.TEXTO = "no se cumple mínimo de compra";
                            this.precio.porcentaje = 0;
                        }
                    }
                    else
                    {
                        if(response.data.response === "warning")
                        {
                            this.response_cupon.response = "warning";
                            this.response_cupon.message = response.data.message;
                        }
                        this.cupon = {};
                        this.cupon.VALIDAR = false;
                        this.cupon.TEXTO = "verifica el nombre del cupón";
                        this.precio.porcentaje = 0;
                    }
                })
                .catch(function(error)
                {
                    toast.error(error);
                })
        },

        async uso_cupon(id)
        {
            let th = this;
            let put_data = {
                ID: id
            }
            await axios.put(`${global_apiserver}/public/webinars/cupon_uso/`, put_data).then(function(response) {})
                .catch(function(error)
                {
                    toast.error(error);
                });
        },

        async actualizar_orden()
        {
            let cupon = null;
            this.obj_orden.TIPO_DE_PAGO = "pendiente";
            if(this.cupon.ID)
            {
                cupon = {};
                cupon.CUPON = this.cupon.CUPON;
                cupon.TIPO = this.cupon.TIPO;
                cupon.VALOR = this.cupon.VALOR;
                await this.uso_cupon(this.cupon.ID);
                cupon = JSON.stringify(cupon);
                if(this.precio.TOTAL == 0)
                {
                    this.obj_orden.TIPO_DE_PAGO = "cupon";
                }
            }
            this.obj_orden.ID_PAGO = id_curso_pago;
            this.obj_orden.PRECIO = this.precio.TOTAL;
            this.obj_orden.CUPON = cupon;
            axios.put(global_apiserver + '/public/cursos/inscripcion/', this.obj_orden).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        window.location = "./pagar-curso?inscripcion=" + id_curso_pago;
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: "¡Atención!",
                            text: response.data.message,
                            icon: "warning",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                window.location = "./inicio";
                            }
                            else
                            {}
                        })
                    }
                })
                .catch(function(error)
                {
                    toast.error(error);
                });
        },

        formatPrice(price)
        {
            if(!price) return '0.00';
            return parseFloat(price).toLocaleString('en-US',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        async restablecerPassword(email)
        {
            const res_reset_password = await axios.get(`${global_apiserver}/public/usuarios/get/usuario/?email=${email}`);
            if(res_reset_password.data.response === 'success')
            {
                const data = res_reset_password.data.data;
                await this.sendEmailRecuperarPassword(email, data);
            }
        },

        async sendEmailRecuperarPassword(email, data)
        {
            let url = `${global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=${email}`;
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3372685&einstancia=${data.EMAIL_INSTANCIA}&tipo=asignacion`;
            const res_send_email = await axios.get(url);
            return res_send_email;
        },
    }
});
window.addEventListener('pageshow', function()
{
    if(app)
    {
        app.terminos = false;
        const checkbox = document.getElementById('chkTerminos');
        if(checkbox) checkbox.checked = false;
    }
});
window.addEventListener('popstate', function(event)
{
    if(!app.terminos)
    {
        Swal.fire(
        {
            title: 'Atención',
            text: 'Debes aceptar los términos y condiciones para continuar.',
            icon: 'warning',
            confirmButtonText: 'Ok'
        });
        history.go(-1);
    }
});

axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_usuario: "",
        GLOBAL_ID: GLOBAL_ID, // ID del usuario publico
        id_webinar: "",
        logueado: false,
        logueado_email: false,
        compra_repetida: false,
        response_cupon: {},
        id_usuario: "",
        fechas: [],
        precio: {},
        datos_webinar: [],
        costo: '',
        webinar: '',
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
        fecha_nac: '',
        modalidad_seleccionada: modalidad_defecto
    },

    mounted: async function()
    {
        this.webinar = webinar;
        await this.obtener_fechas();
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
        if(id_webinar_pago != 0)
        {
            await this.obtener_datos_inscripcion(usuario);
        }
        if(id_fecha)
        {
            let query_fecha = this.fechas.find(fecha => fecha.ID == id_fecha);
            if(query_fecha)
            {
                this.fecha = id_fecha;
                this.obtener_precio();
            }
            else
            {
                Swal.fire(
                {
                    icon: "warning",
                    title: "Atención",
                    text: "No existe la fecha solicitada"
                })
            }
        }
    },

    methods:
    {
        establecer_usuario_logueado: function(usuarioData)
        {
            this.logueado = true;
            this.logueado_email = true;
            this.id_usuario = usuarioData.ID;
            this.nombre = usuarioData.NOMBRE;
            this.apellidos = usuarioData.APELLIDO;
            this.email = usuarioData.EMAIL;
            this.password = usuarioData.PASSWORD || '';
            this.telefono = usuarioData.TELEFONO || '';
            this.fecha_nac = usuarioData.FECHA_NACIMIENTO || '';
            this.$forceUpdate();
        },

        resetUsuario()
        {
            this.logueado = false;
            this.logueado_email = false;
            this.id_usuario = "";
            this.nombre = "";
            this.apellidos = "";
            this.email = "";
            this.telefono = "";
            this.password = "";
            this.val_id_usuario = "";
            this.compra_repetida = false;
            this.cupon = {};
            this.obj_orden = {};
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

        obtener_usuario: async function()
        {
            await axios.get(global_apiserver + '/public/webinars/usuario_by_email_data/?usuario=' + usuario)
                .then(response =>
                {
                    const usuario_data = response.data;
                    if(usuario)
                    {
                        this.id_usuario = usuario_data.ID;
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
            axios.put(global_apiserver + '/public/webinars/modificar/', put_data);
        },

        validar_compra_repetida: async function(show_alert = false)
        {
            if(!this.id_usuario || !this.fecha) return;
            const response = await axios.get(global_apiserver + '/public/webinars/validar_compra_repetida/?usuario=' + this.id_usuario + '&webinar=' + this.fecha);
            if(response.data.response === "success")
            {
                this.compra_repetida = true;
                if(show_alert)
                {
                    await Swal.fire(
                    {
                        title: '¡Atención!',
                        text: "Ya estas inscrito a este webinar",
                        icon: 'warning',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                    });
                }
            }
            else
            {
                this.compra_repetida = false;
            }
        },

        obtener_datos_inscripcion: async function()
        {
            const respuesta = await axios.get(global_apiserver + '/public/webinars/inscripcion/?inscripcion=' + id_webinar_pago)
            if(respuesta.data.response === 'success')
            {
                this.nombre = respuesta.data.data.NOMBRE;
                this.apellidos = respuesta.data.data.APELLIDO;
                this.email = respuesta.data.data.EMAIL;
                this.id_webinar = respuesta.data.data.ID_WEBINAR;
                this.fecha = respuesta.data.data.ID_WEBINAR;
                this.telefono = respuesta.data.data.TELEFONO;
                this.fecha_nac = respuesta.data.data.FECHA_NACIMIENTO;
                this.costo = '$' + respuesta.data.data.COSTO;
                this.precio.TOTAL = respuesta.data.data.COSTO;
                if(respuesta.data.data.CUPON)
                {
                    var cupon = JSON.parse(respuesta.data.data.CUPON);
                    this.cupon.CUPON = cupon.CUPON;
                    this.precio.porcentaje = parseFloat(respuesta.data.data.DESCUENTO).toFixed(2);
                    this.precio.TOTAL = parseFloat(respuesta.data.data.TOTAL).toFixed(2);
                    this.cupon.VALIDAR = true;
                }
            }
            else
            {
                toast.error('Error al obtener los datos de la inscripción');
            }
        },

        obtener_fechas: async function()
        {
            const response = await axios.get(global_apiserver + '/public/webinars/fecha/?id=' + this.webinar);
            
            if(response.data.response === 'success' && response.data.data)
            {
                const fechas_crudas = response.data.data;
                const fechas_de_pago = []; 

                for(var i = 0; i < fechas_crudas.length; i++)
                {
                    let fecha_item = fechas_crudas[i];
                    
                    try {
                        const resCosto = await axios.get(global_apiserver + '/public/webinars/costo/?id=' + fecha_item.ID);
                        
                        if(resCosto.data.response === 'success' && resCosto.data.data)
                        {
                            let costo = parseFloat(resCosto.data.data.COSTO);
                            if(costo > 0)
                            {
                                fecha_item.FECHA_INICIO = fecha_item.FECHA_INICIO.substr(0, 10).split('-').reverse().join('/');
                                fechas_de_pago.push(fecha_item);
                            }
                        }
                    } catch (error) {
                    }
                }

                this.fechas = fechas_de_pago;
                
                if(this.fechas.length > 0)
                {
                    this.seleccionar_fecha_mas_cercana();
                }
                
                if(this.fechas.length === 0)
                {
                }
            }
            else
            {
                toast.error('No se obtuvieron fechas válidas');
                this.fechas = [];
            }
        },

        esFechaVencida: function(fecha_str)
        {
            if(!fecha_str) return false;
            const partes = fecha_str.split('/');
            const fecha_date = new Date(partes[2], partes[1] - 1, partes[0]);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            return fecha_date < hoy;
        },
        seleccionar_fecha_mas_cercana: function()
        {
            if(this.fechas.length === 0) return;
            
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            
            const fechas_futuras = [];
            const fechas_pasadas = [];
            
            for(let i = 0; i < this.fechas.length; i++)
            {
                const fecha_str = this.fechas[i].FECHA_INICIO;
                const partes = fecha_str.split('/');
                const fecha_date = new Date(partes[2], partes[1] - 1, partes[0]);
                fecha_date.setHours(0, 0, 0, 0);
                
                const fecha_obj = {
                    ID: this.fechas[i].ID,
                    FECHA_INICIO: fecha_str,
                    fecha_date: fecha_date
                };
                
                if(fecha_date >= hoy)
                {
                    fechas_futuras.push(fecha_obj);
                }
                else
                {
                    fechas_pasadas.push(fecha_obj);
                }
            }
            
            fechas_futuras.sort((a, b) => a.fecha_date - b.fecha_date);
            fechas_pasadas.sort((a, b) => b.fecha_date - a.fecha_date);
            
            if(fechas_futuras.length > 0)
            {
                this.fecha = fechas_futuras[0].ID;
                this.obtener_precio();
            }
            else if(fechas_pasadas.length > 0)
            {
                this.fecha = fechas_pasadas[0].ID;
                this.obtener_precio();
            }
        },

        obtener_precio: async function()
        {
            const respuesta = await axios.get(global_apiserver + '/public/webinars/costo/?id=' + this.fecha)
            if(respuesta.data.response === 'success')
            {
                this.datos_webinar = respuesta.data.data;
                const costo_valor = parseFloat(respuesta.data.data.COSTO || 0);
                const porcentaje_descuento = parseFloat(respuesta.data.data.PORCENTAJE_DESCUENTO || 0);
                this.precio.PRECIO = costo_valor;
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
                this.costo = "$ " + this.formatPrice(costo_valor);
                this.precio.porcentaje = 0;
                if(this.id_usuario)
                {
                    await this.validar_compra_repetida(true);
                }
            }
            else
            {
                toast.error('Error al obtener el precio del curso');
            }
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
            return axios.post(global_apiserver + '/public/webinars/cliente/', post_data).catch(function(error)
            {
                toast.error(error);
            });
        },

        async obtener_nombre()
        {
            if(this.terminos != true)
            {
                Swal.fire(
                {
                    title: "¡Atención!",
                    text: "Debes aceptar los términos y condiciones",
                    icon: "warning",
                    confirmButtonText: "Ok"
                })
            }
            else
            {
                if(this.fecha == false) Swal.fire("¡Atención!", "Tus datos deben estar completos", "warning")
                else if(this.tab_seleccionada == 1 && !this.logueado && (this.nombre == "" || this.email == "" || this.telefono == "" || this.password == ""))
                {
                    Swal.fire(
                    {
                        title: "¡Atención!",
                        text: "Tus datos deben estar completos",
                        icon: "warning",
                        confirmButtonText: "Ok"
                    })
                }
                else
                {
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
                            
                            await this.validar_compra_repetida(true);
                            if(this.compra_repetida)
                            {
                                return;
                            }
                            
                            if(id_webinar_pago != 0)
                            {
                                this.actualizar_orden();
                            }
                            else
                            {
                                this.btn_crear_orden();
                            }
                            return;
                        }
                    }
                    else
                    {
                        const registro = await axios.post(global_apiserver + '/public/cursos/sin_login/registro_usuario/', { NOMBRE: this.nombre, APELLIDO: this.apellidos, EMAIL: this.email, PASSWORD: this.password, TELEFONO: this.telefono, });
                        if(registro.data.response === "success")
                        {
                            this.establecer_usuario_logueado(registro.data.usuario);
                            this.obj_orden.ID = registro.data.id_usuario;
                            
                            await this.validar_compra_repetida(true);
                            if(this.compra_repetida)
                            {
                                return;
                            }
                            
                            await this.restablecerPassword(this.email);
                            if(id_webinar_pago != 0)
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
            this.obj_orden.TIPO_DE_PAGO = "pendiente";
            if(this.precio.TOTAL == 0)
            {
                this.obj_orden.TIPO_DE_PAGO = "cupon";
            }
            this.obj_orden.CURSO = curso;
            this.obj_orden.WEBINAR = this.webinar;
            this.obj_orden.PRECIO = this.precio.TOTAL;
            this.obj_orden.CUPON = cupon;
            this.obj_orden.MODALIDAD_ASISTENCIA = this.modalidad_seleccionada;
            this.obj_orden.LUGAR_INSCRIPCION = "sitio";
            this.obj_orden.ID_WEBINAR = this.fecha;
            axios.post(global_apiserver + '/public/webinars/pago/', this.obj_orden).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        window.location = "./pagar?inscripcion=" + encodeURIComponent(response.data.data.id);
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
                            title: "Error",
                            text: response.data.message,
                            icon: "error",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {})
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
            this.obj_orden.ID_PAGO = id_webinar_pago;
            this.obj_orden.PRECIO = this.precio.TOTAL;
            this.obj_orden.CUPON = cupon;
            this.obj_orden.MODALIDAD_ASISTENCIA = this.modalidad_seleccionada;
            axios.put(global_apiserver + '/public/webinars/inscripcion/', this.obj_orden).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        window.location = "./pagar?inscripcion=" + encodeURIComponent(id_webinar_pago);
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: "Error",
                            text: response.data.message,
                            icon: "error",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                window.location = "../inicio";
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
            const resSendEmail = await axios.get(url);
            return resSendEmail;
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

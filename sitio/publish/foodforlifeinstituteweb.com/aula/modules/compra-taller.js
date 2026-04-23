axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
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
        telefono: '',
        tab_seleccionada: 1,
        obj_orden: {},
        val_id_usuario: '',
        cupon: {},
        terminos: '',
        fecha_nac: '',
        modalidad_seleccionada: modalidad_defecto
    },

    mounted: async function()
    {
        console.log("VueJS OK");
        this.webinar = webinar;
        await this.obtener_fechas();
        console.log(usuario);
        if(usuario)
        {
            await this.obtener_usuario(usuario);
        }
        if(id_webinar_pago != 0)
        {
            await this.obtener_datos_inscripcion(usuario);
        }
        if(id_fecha)
        {
            let query_fecha = this.fechas.find(fecha => fecha.ID == id_fecha);
            //console.log(query_fecha);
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
        obtener_usuario: async function()
        {
            await axios.get(global_apiserver + '/public/webinars/usuario_by_email_data/?usuario=' + usuario)
                .then(response =>
                {
                    usuario = response.data;
                    if(usuario)
                    {
                        this.id_usuario = usuario.ID;
                        this.logueado = true;
                        this.nombre = usuario.NOMBRE;
                        this.apellidos = usuario.APELLIDO;
                        this.email = usuario.EMAIL;
                        this.telefono = usuario.TELEFONO;
                        this.fecha_nac = usuario.FECHA_NACIMIENTO;
                        this.logueado_email = true;
                    }
                })
                .catch(error =>
                {
                    console.log(error);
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
                {
                    console.log(response);
                })
        },

        validar_compra_repetida: function(show_alert = false)
        {
            if(!this.id_usuario) return;
            axios.get(global_apiserver + '/public/webinars/validar_compra_repetida/?usuario=' + this.id_usuario + '&webinar=' + this.fecha)
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        this.compra_repetida = true;
                        if(show_alert)
                        {
                            return Swal.fire(
                            {
                                title: '¡Atención!',
                                text: "Ya estas inscrito a este curso en esa fecha por favor elije otra",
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
                })
                .catch(error =>
                {
                    console.log(error);
                })
        },

        obtener_datos_inscripcion: async function()
        {
            await axios.get(global_apiserver + '/public/webinars/inscripcion/?inscripcion=' + id_webinar_pago)
                .then(response =>
                {
                    //console.log(response.data.data);
                    this.nombre = response.data.data.NOMBRE;
                    this.apellidos = response.data.data.APELLIDO;
                    this.email = response.data.data.EMAIL;
                    this.fecha = response.data.data.ID_WEBINAR;
                    this.telefono = response.data.data.TELEFONO;
                    this.fecha_nac = response.data.data.FECHA_NACIMIENTO;
                    this.costo = '$' + response.data.data.COSTO;
                    this.precio.TOTAL = response.data.data.COSTO;
                    if(response.data.data.CUPON)
                    {
                        var cupon = JSON.parse(response.data.data.CUPON);
                        //   this.cupon.NOMBRE=cupon.CUPON;
                        this.cupon.CUPON = cupon.CUPON;
                        this.precio.porcentaje = parseFloat(response.data.data.DESCUENTO).toFixed(2);
                        this.precio.TOTAL = parseFloat(response.data.data.TOTAL).toFixed(2);
                        this.cupon.VALIDAR = true;
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        obtener_fechas: async function()
        {
            await axios.get(global_apiserver + '/public/webinars/fecha/?id=' + this.webinar)
                .then(response =>
                {
                    //console.log(response.data.data);
                    this.fechas = response.data.data;
                    for(var i = 0; i < this.fechas.length; i++)
                    {
                        this.fechas[i].FECHA_INICIO = this.fechas[i].FECHA_INICIO.substr(0, 10).split('-').reverse().join('/');
                    }
                    if(this.fechas.length === 1)
                    {
                        this.fecha = this.fechas[0].ID;
                        this.obtener_precio();
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        obtener_precio()
        {
            axios.get(global_apiserver + '/public/webinars/costo/?id=' + this.fecha)
                .then(response =>
                {
                    // console.log(response.data.data);
                    this.datos_webinar = response.data.data
                    this.precio.PRECIO = this.datos_webinar.COSTO;
                    // var precio=this.datos_webinar.COSTO;
                    this.costo = "$ " + this.datos_webinar.COSTO;
                    this.webinar = this.datos_webinar.ID;
                    this.precio.porcentaje = 0;
                    this.precio.TOTAL = this.datos_webinar.COSTO;
                    this.validar_compra_repetida(true);
                })
                .catch(function(error)
                {
                    console.log(error);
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
                console.log(error);
            });
        },

        async obtener_nombre()
        {
            // $('#chkTerminos').is(':checked');
            if(this.terminos != true)
            {
                Swal.fire(
                {
                    title: "Atención!",
                    text: "Debes aceptar los terminos y condiciones",
                    icon: "error",
                    comfirmButtonText: "Ok"
                })
            }
            else
            {
                if(this.fecha == false) Swal.fire("Atención!", "Tus datos deben estar completos", "error")
                else if(this.tab_seleccionada == 1 && !this.logueado && (this.nombre == "" || this.apellidos == "" || this.email == "" || this.telefono == "" || this.fecha_nac == ""))
                {
                    Swal.fire(
                    {
                        title: "Atención!",
                        text: "Tus datos deben estar completos",
                        icon: "error",
                        comfirmButtonText: "Ok"
                    })
                }
                else
                {
                    if(this.compra_repetida) return Swal.fire(
                    {
                        title: '¡Atención!',
                        text: "Ya estas inscrito a este curso en esa fecha por favor elije otra",
                        icon: 'warning',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                    });
                    axios.get(global_apiserver + '/public/webinars/usuario_validar/?email=' + this.email)
                        .then(async response =>
                        {
                            this.val_id_usuario = response.data.validacion;
                            //console.log("validacion usuario",response); 
                            if(this.val_id_usuario)
                            {
                                this.update_usuario();
                                this.val_id_usuario = response.data.data;
                                this.val_id_usuario = this.val_id_usuario[0].ID;
                                this.obj_orden.ID = this.val_id_usuario;
                                if(id_webinar_pago != 0)
                                {
                                    this.actualizar_orden();
                                }
                                else
                                {
                                    this.btn_crear_orden();
                                }
                            }
                            else
                            {
                                await this.guardar_usuario()
                                    .then(response =>
                                    {
                                        //console.log("guardar usuario",response);
                                        if(!response)
                                        {
                                            Swal.fire(
                                            {
                                                title: '¡Algo salió mal!',
                                                text: 'error no controlado',
                                                icon: 'error',
                                                confirmButtonColor: '#3085d6',
                                                confirmButtonText: 'Ok'
                                            });
                                        }
                                        else if(response.data.response === "error")
                                        {
                                            Swal.fire(
                                            {
                                                title: '¡Algo salió mal!',
                                                text: response.data.message,
                                                icon: 'error',
                                                confirmButtonColor: '#3085d6',
                                                confirmButtonText: 'Ok'
                                            });
                                        }
                                        else
                                        {
                                            this.restablecerPassword(this.email);
                                            this.obtener_nombre();
                                        }
                                    })
                                    .catch(error =>
                                    {
                                        console.log(error);
                                    });
                            }
                        })
                        .catch(function(error)
                        {
                            console.log(error);
                        });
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
            this.obj_orden.TIPO_DE_PAGO = "mercado_pago";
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
            // console.log(this.obj_orden);
            axios.post(global_apiserver + '/public/webinars/pago/', this.obj_orden).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        window.location = "../pagar/" + response.data.id;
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
                            title: "Atención!",
                            text: response.data.message,
                            icon: "error",
                            comfirmButtonText: "Ok"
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
                    console.log(error);
                });
        },

        buscar_cupon()
        {
            axios.get(global_apiserver + '/public/webinars/cupon_by_name/?cupon=' + this.cupon.NOMBRE)
                .then(response =>
                {
                    /*  console.log(response); */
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
                    console.log(error);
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
                    console.log(error);
                });
        },

        async actualizar_orden()
        {
            let cupon = null;
            this.obj_orden.TIPO_DE_PAGO = "mercado_pago";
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
            // console.log(this.obj_orden);
            axios.put(global_apiserver + '/public/webinars/inscripcion/', this.obj_orden).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        window.location = "../pagar/" + id_webinar_pago;
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: "Atención!",
                            text: response.data.message,
                            icon: "error",
                            comfirmButtonText: "Ok"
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
                    console.log(error);
                });
        },

        async restablecerPassword(email)
        {
            const resResetPassword = await axios.get(`${global_apiserver}/public/usuarios/get/usuario/?email=${email}`);
            //console.log(resResetPassword);
            if(resResetPassword.data.response === 'success')
            {
                const data = resResetPassword.data.data;
                await this.sendEmailRecuperarPassword(email, data);
                //console.log("email de contraseña enviado");
            }
        },

        async sendEmailRecuperarPassword(email, data)
        {
            //console.log(data);
            let url = `${global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=${email}`;
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3372685&einstancia=${data.EMAIL_INSTANCIA}&tipo=asignacion`;
            const resSendEmail = await axios.get(url);
            return resSendEmail;
        },
    }
});

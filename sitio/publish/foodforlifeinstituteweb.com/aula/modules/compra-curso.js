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
        datos_curso: [],
        costo: '',
        curso: '',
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
        fecha_nac: ''
    },

    mounted: async function()
    {
        console.log("VueJS OK");
        this.curso = curso;
        if(usuario)
        {
            await this.obtener_usuario(usuario);
        }
        this.obtener_curso();
        if(id_curso_pago != 0)
        {
            await this.obtener_datos_inscripcion();
        }
    },

    methods:
    {
        obtener_usuario: async function()
        {
            await axios.get(global_apiserver + '/public/webinars/usuario_by_email_data/?usuario=' + usuario)
                .then(response =>
                {
                    // console.log(usuario);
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
                    // console.log(response);
                })
        },

        obtener_datos_inscripcion: async function()
        {
            await axios.get(global_apiserver + '/public/cursos/inscripcion/?inscripcion=' + id_curso_pago)
                .then(response =>
                {
                    // console.log(response);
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

        async obtener_curso()
        {
            axios.get(global_apiserver + '/public/cursos/curso_by_permalink/?permalink=' + permalink)
                .then(response =>
                {
                    // console.log(response);
                    this.datos_curso = response.data.data;
                    this.costo = '$' + response.data.data.COSTO;
                    this.precio.TOTAL = response.data.data.COSTO;
                    this.validar_compra_repetida();
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        },

        validar_compra_repetida: async function()
        {
            await axios.get(global_apiserver + '/public/cursos/compra_repetida/?usuario=' + this.id_usuario + '&curso=' + this.datos_curso.ID)
                .then(response =>
                {
                    // console.log(response);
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
            return axios.post(global_apiserver + '/public/webinars/cliente/', post_data);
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
                if(this.tab_seleccionada == 1 && !this.logueado && (this.nombre == "" || this.apellidos == "" || this.email == "" || this.telefono == "" || this.fecha_nac == ""))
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
                    //console.log(this.compra_repetida);
                    if(this.compra_repetida == true) return Swal.fire(
                    {
                        title: '¡Atención!',
                        text: "Ya estas inscrito a este curso ",
                        icon: 'warning',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Ok'
                    });
                    axios.get(global_apiserver + '/public/webinars/usuario_validar/?email=' + this.email)
                        .then(async response =>
                        {
                            this.val_id_usuario = response.data.validacion;
                            // console.log(response); 
                            if(this.val_id_usuario)
                            {
                                this.val_id_usuario = response.data.data;
                                this.val_id_usuario = this.val_id_usuario[0].ID;
                                this.id_usuario = this.val_id_usuario;
                                this.update_usuario();
                                this.obj_orden.ID = this.val_id_usuario;
                                if(id_curso_pago != 0)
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
                                        console.log(response);
                                        if(response.data.response === "error")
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
            this.obj_orden.ID_CURSO = this.datos_curso.ID;
            this.obj_orden.TIPO_DE_PAGO = "mercado_pago";
            if(this.precio.TOTAL == 0)
            {
                this.obj_orden.TIPO_DE_PAGO = "cupon";
            }
            this.obj_orden.CURSO = curso;
            this.obj_orden.curso = this.curso;
            this.obj_orden.PRECIO = this.precio.TOTAL;
            this.obj_orden.CUPON = cupon;
            this.obj_orden.LUGAR_INSCRIPCION = "sitio";
            // console.log(this.obj_orden);
            axios.post(global_apiserver + '/public/cursos/pago/', this.obj_orden).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        window.location = "../pagar-curso/" + response.data.id;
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
            this.obj_orden.ID_PAGO = id_curso_pago;
            this.obj_orden.PRECIO = this.precio.TOTAL;
            this.obj_orden.CUPON = cupon;
            // console.log(this.obj_orden);
            axios.put(global_apiserver + '/public/cursos/inscripcion/', this.obj_orden).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        window.location = "../pagar-curso/" + id_curso_pago;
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

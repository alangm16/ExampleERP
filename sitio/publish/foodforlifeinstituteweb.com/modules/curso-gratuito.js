axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['global_reposerver'] = global_reposerver;

var appCursoGratuito = new Vue(
{
    el: '#curso-gratuito-app',
    data:
    {
        permalink: '',
        curso: null,
        fechas: [],
        id_usuario: "",
        GLOBAL_ID: typeof GLOBAL_ID !== 'undefined' ? GLOBAL_ID : null,
        logueado: false,
        logueado_email: false,
        compra_repetida: false,
        webinar: '',
        fecha: '',
        nombre: '',
        apellidos: '',
        email: '',
        password: '',
        telefono: '',
        obj_orden: {},
        val_id_usuario: '',
        terminos: false,
        fecha_nac: '',
        modalidad_seleccionada: modalidad_defecto,
        procesando: false,
        whatsapp: {}
    },

    computed:
    {
        tiene_requisitos: function()
        {
            return this.curso && this.curso.REQUISITOS && this.curso.REQUISITOS.trim() !== '' && this.curso.REQUISITOS.trim() !== '.';
        },

        password_min_length: function()
        {
            return this.password && this.password.length >= 8;
        },

        password_has_uppercase: function()
        {
            return this.password && /[A-Z]/.test(this.password);
        },

        password_has_number: function()
        {
            return this.password && /\d/.test(this.password);
        },
    },

    mounted: async function()
    {
        this.permalink = permalink;
        this.webinar = webinar;
        await this.get_dropin_information();
        await this.obtener_fechas();
        if(usuario)
        {
            await this.obtener_usuario(usuario);
        }
        else if(this.GLOBAL_ID)
        {
            const res = await axios.post(global_apiserver + '/public/cursos/sin_login/validar_sesion_webinar/', { GLOBAL_ID: this.GLOBAL_ID });
            if(res.data.response === 'success')
            {
                this.establecer_usuario_logueado(res.data.usuario);
            }
        }
        if(this.fechas.length === 1)
        {
            this.fecha = this.fechas[0].ID;
            if(this.id_usuario)
            {
                await this.validar_compra_repetida();
            }
        }
        this.$nextTick(() =>
        {
            const toggle = document.getElementById("togglePass");
            const input = document.getElementById("pass");
            if(toggle && input)
            {
                toggle.addEventListener("click", function()
                {
                    const icon = this.querySelector("i");
                    input.type = input.type === "password" ? "text" : "password";
                    icon.classList.toggle("fa-eye");
                    icon.classList.toggle("fa-eye-slash");
                });
            }
        });
    },

    methods:
    {
        async get_dropin_information()
        {
            const response = await axios.get(global_apiserver + "/public/webinars/webinar/?permalink=" + this.permalink);
            this.curso = response.data.data;
        },

        establecer_usuario_logueado: function(usuario_data)
        {
            this.logueado = true;
            this.logueado_email = true;
            this.id_usuario = usuario_data.ID;
            this.nombre = usuario_data.NOMBRE;
            this.apellidos = usuario_data.APELLIDO;
            this.email = usuario_data.EMAIL;
            this.telefono = usuario_data.TELEFONO || '';
            this.fecha_nac = usuario_data.FECHA_NACIMIENTO || '';
            this.$forceUpdate();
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
                        this.fecha_nac = usuario_data.FECHA_NACIMIENTO;
                        this.logueado_email = true;
                    }
                })
                .catch(error =>
                {
                    toastr.error(error);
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

        obtener_fechas: async function()
        {
            const response = await axios.get(global_apiserver + '/public/webinars/fecha/?id=' + this.webinar);
            if(response.data.response === 'success' && response.data.data)
            {
                const fechas_crudas = response.data.data;
                const fechas_gratuitas = [];
                for(var i = 0; i < fechas_crudas.length; i++)
                {
                    let fecha_item = fechas_crudas[i];
                    const res_costo = await axios.get(global_apiserver + '/public/webinars/costo/?id=' + fecha_item.ID);
                    if(res_costo.data.response === 'success' && res_costo.data.data)
                    {
                        let costo = parseFloat(res_costo.data.data.COSTO);
                        if(costo === 0)
                        {
                            fecha_item.FECHA_INICIO = fecha_item.FECHA_INICIO.substr(0, 10).split('-').reverse().join('/');
                            fechas_gratuitas.push(fecha_item);
                        }
                    }
                }
                this.fechas = fechas_gratuitas;
                if(this.fechas.length > 0)
                {
                    await this.seleccionar_fecha_mas_cercana();
                }
                if(this.fechas.length === 0)
                {}
            }
            else
            {
                toastr.error('No se obtuvieron fechas válidas');
                this.fechas = [];
            }
        },

        es_fecha_vencida: function(fecha_str)
        {
            if(!fecha_str) return false;
            const partes = fecha_str.split('/');
            const fecha_date = new Date(partes[2], partes[1] - 1, partes[0]);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            return fecha_date < hoy;
        },

        seleccionar_fecha_mas_cercana: async function()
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
            }
            else if(fechas_pasadas.length > 0)
            {
                this.fecha = fechas_pasadas[0].ID;
            }
            if(this.fecha && this.id_usuario)
            {
                await this.validar_compra_repetida();
            }
        },

        validar_password_tiempo_real()
        {
            this.$forceUpdate();
        },

        validacion_campos()
        {
            if(this.logueado)
            {
                this.inscribir();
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
            this.inscribir();
        },

        async inscribir()
        {
            if(!this.terminos)
            {
                Swal.fire(
                {
                    title: "¡Atención!",
                    text: "Debes aceptar los términos y condiciones",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return;
            }
            if(!this.fecha)
            {
                Swal.fire(
                {
                    title: "¡Atención!",
                    text: "Debes seleccionar una fecha",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return;
            }
            if(!this.logueado && (!this.nombre || !this.email || !this.telefono || !this.password))
            {
                Swal.fire(
                {
                    title: "¡Atención!",
                    text: "Tus datos deben estar completos",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return;
            }
            if(!this.logueado)
            {
                Swal.fire(
                {
                    title: "¡Atención!",
                    text: "La contraseña no cumple con los requisitos. Debe tener mínimo 8 caracteres, 1 letra mayúscula y 1 número",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                const input = document.getElementById("pass");
                if(input)
                {
                    input.focus();
                }
                return;
            }
            this.procesando = true;
            if(this.logueado || this.logueado_email)
            {
                const response = await axios.get(global_apiserver + '/public/webinars/usuario_validar/?email=' + this.email);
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
                        this.procesando = false;
                        return;
                    }
                    await this.crear_inscripcion_gratuita();
                    return;
                }
            }
            else
            {
                const registro = await axios.post(global_apiserver + '/public/cursos/sin_login/registro_usuario/', { NOMBRE: this.nombre, APELLIDO: this.apellidos, EMAIL: this.email, PASSWORD: this.password, TELEFONO: this.telefono });
                if(registro.data.response === "success")
                {
                    this.establecer_usuario_logueado(registro.data.usuario);
                    this.obj_orden.ID = registro.data.id_usuario;
                    await this.validar_compra_repetida(true);
                    if(this.compra_repetida)
                    {
                        this.procesando = false;
                        return;
                    }
                    await this.restablecer_password(this.email);
                    await this.crear_inscripcion_gratuita();
                }
                else if(registro.data.response === "error")
                {
                    this.procesando = false;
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
        },

        async crear_inscripcion_gratuita()
        {
            this.obj_orden.TIPO_DE_PAGO = "cupon";
            this.obj_orden.CURSO = curso;
            this.obj_orden.WEBINAR = this.webinar;
            this.obj_orden.PRECIO = 0;
            this.obj_orden.CUPON = null;
            this.obj_orden.MODALIDAD_ASISTENCIA = this.modalidad_seleccionada;
            this.obj_orden.LUGAR_INSCRIPCION = "sitio";
            this.obj_orden.ID_WEBINAR = this.fecha;
            const response = await axios.post(global_apiserver + '/public/webinars/pago/', this.obj_orden);
            if(response.data.response == "success")
            {
                const id_pago = response.data.data.id;
                this.obj_orden.STATUS = "pagada";
                this.obj_orden.ID_PAGO = id_pago;
                await axios.put(global_apiserver + '/public/webinars/inscripcion_cupon/', this.obj_orden);
                await this.completar_inscripcion_gratuita(id_pago);
            }
            else if(response.data.response == "warning")
            {
                this.procesando = false;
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
                this.procesando = false;
                Swal.fire(
                {
                    title: "Error",
                    text: response.data.message,
                    icon: "error",
                    confirmButtonText: "Ok"
                });
            }
        },

        async completar_inscripcion_gratuita(id_pago)
        {
            let resp_pago = await axios.get(`${global_apiserver}/public/webinars/inscripcion/usuario/?inscripcion=${id_pago}`);
            if(resp_pago.data.response === 'success')
            {
                const pago = resp_pago.data.data;
                if(!pago.ID_USUARIO_PUBLICO)
                {
                    const post_data = {
                        NOMBRE: pago.USUARIO,
                        EMAIL: pago.EMAIL,
                        TELEFONO: pago.TELEFONO,
                        APELLIDOS: pago.APELLIDO
                    };
                    await axios.post(`${global_apiserver}/public/webinars/post/usuario_publico_webinar/`, post_data);
                }
                const post_data_email = {
                    NOMBRE_CURSO: pago.NOMBRE,
                    FECHA_INICIO: pago.FECHA_INICIO
                };
                await axios.post(`${global_apiserver}/public/website/email_usuario_publico/?correo=${pago.EMAIL}&template=bienvenida`, post_data_email);
                this.procesando = false;
                if(this.curso && this.curso.LINK_WHATSAPP)
                {
                    this.whatsapp.GRUPO_WHATSAPP = "1";
                    this.whatsapp.ID = id_pago;
                    await axios.put(global_apiserver + '/public/webinars/inscripcion/grupo_whatsapp/', this.whatsapp);
                    Swal.fire(
                    {
                        title: "¡Inscripción exitosa!",
                        text: "Te has inscrito correctamente al curso. Únete al grupo de WhatsApp para más información.",
                        icon: "success",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                    setTimeout(() =>
                    {
                        window.location.href = this.curso.LINK_WHATSAPP;
                    }, 2000);
                }
                else
                {
                    Swal.fire(
                    {
                        title: "¡Inscripción exitosa!",
                        text: "Te has inscrito correctamente. Recibirás un correo con más información.",
                        icon: "success",
                        confirmButtonText: "Ok"
                    });
                }
            }
            else
            {
                this.procesando = false;
                Swal.fire(
                {
                    title: "Error",
                    text: "No se pudo completar la inscripción",
                    icon: "error",
                    confirmButtonText: "Ok"
                });
            }
        },

        async restablecer_password(email)
        {
            const res_reset_password = await axios.get(`${global_apiserver}/public/usuarios/get/usuario/?email=${email}`);
            if(res_reset_password.data.response === 'success')
            {
                const data = res_reset_password.data.data;
                await this.send_email_recuperar_password(email, data);
            }
        },

        async send_email_recuperar_password(email, data)
        {
            let url = `${global_apiserver}/public/usuarios/recuperapass/usuarios/publicos/?email=${email}`;
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=3372685&einstancia=${data.EMAIL_INSTANCIA}&tipo=asignacion`;
            const res_send_email = await axios.get(url);
            return res_send_email;
        },

        validar_formulario_inscripcion: function()
        {
            if(!this.terminos)
            {
                Swal.fire({
                    title: "¡Atención!",
                    text: "Debes aceptar los términos y condiciones",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return false;
            }

            if(!this.fecha)
            {
                Swal.fire({
                    title: "¡Atención!",
                    text: "Debes seleccionar una fecha",
                    icon: "warning",
                    confirmButtonText: "Ok"
                });
                return false;
            }

            if(!this.logueado)
            {
                if(!this.nombre || !this.nombre.trim())
                {
                    Swal.fire({ title: "¡Atención!", text: "Captura tu nombre.", icon: "warning", confirmButtonText: "Ok" });
                    return false;
                }

                if(!this.apellidos || !this.apellidos.trim())
                {
                    Swal.fire({ title: "¡Atención!", text: "Captura tus apellidos.", icon: "warning", confirmButtonText: "Ok" });
                    return false;
                }

                if(!this.email || !this.email.trim())
                {
                    Swal.fire({ title: "¡Atención!", text: "Captura tu correo electrónico.", icon: "warning", confirmButtonText: "Ok" });
                    return false;
                }

                const email_ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email.trim());
                if(!email_ok)
                {
                    Swal.fire({ title: "¡Atención!", text: "El correo electrónico no es válido.", icon: "warning", confirmButtonText: "Ok" });
                    return false;
                }

                if(!this.telefono || !this.telefono.trim())
                {
                    Swal.fire({ title: "¡Atención!", text: "Captura tu teléfono.", icon: "warning", confirmButtonText: "Ok" });
                    return false;
                }

                const tel_ok = /^[0-9]{10,15}$/.test(this.telefono.trim());
                if(!tel_ok)
                {
                    Swal.fire({ title: "¡Atención!", text: "El teléfono debe contener solo números (10 a 15 dígitos).", icon: "warning", confirmButtonText: "Ok" });
                    return false;
                }
            }

            return true;
        },

        on_submit_inscripcion: async function()
        {
            if(this.procesando) return;

            const ok = this.validar_formulario_inscripcion();
            if(!ok) return;

            this.procesando = true;

            const payload = {
                id_webinar: this.fecha,
                email: (this.email || '').trim(),
                modalidad_asistencia: this.modalidad_seleccionada || '',
                lugar_inscripcion: 'sitio',
                tipo_de_pago: 'cupon',
                cupon: null,
                global_reposerver: (axios.defaults.headers.common['global_reposerver'] || '').toString().trim()
            };

            if(!this.logueado)
            {
                payload.nombre = (this.nombre || '').trim();
                payload.apellido = (this.apellidos || '').trim();
                payload.telefono = (this.telefono || '').trim();
            }

            let response = null;

            try
            {
                response = await axios.post(global_apiserver + '/public/webinars/inscripcion_webinar_gratis/', payload);
            }
            catch(err)
            {
                this.procesando = false;
                Swal.fire({
                    title: "Error",
                    text: "No se pudo conectar con el servidor. Intenta nuevamente.",
                    icon: "error",
                    confirmButtonText: "Ok"
                });
                return;
            }

            if(response.data && response.data.response === 'success')
            {
                this.procesando = false;

                if(this.curso && this.curso.LINK_WHATSAPP)
                {
                    Swal.fire({
                        title: "¡Inscripción exitosa!",
                        text: "Te has inscrito correctamente. Serás redirigido al grupo de WhatsApp.",
                        icon: "success",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        timer: 2000,
                        timerProgressBar: true
                    });

                    setTimeout(() =>
                    {
                        window.location.href = this.curso.LINK_WHATSAPP;
                    }, 2000);

                    return;
                }

                Swal.fire({
                    title: "¡Inscripción exitosa!",
                    text: "Te has inscrito correctamente. Recibirás un correo con más información.",
                    icon: "success",
                    confirmButtonText: "Ok"
                });

                return;
            }

            this.procesando = false;

            const msg = (response.data && response.data.message) ? response.data.message : 'No se pudo completar la inscripción.';
            Swal.fire({
                title: "No se pudo completar la inscripción",
                text: msg,
                icon: "error",
                confirmButtonText: "Ok"
            });
        }

    }
});

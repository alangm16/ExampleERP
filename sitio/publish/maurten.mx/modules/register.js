axios.defaults.headers.common['token'] = global_token;

var appContent = new Vue(
{
    el: '#vue-content',
    data:
    {
        nombre: '',
        apellidos: '',
        email: '',
        telefono: '',
        password: '',
        confirmar_password: '',
        mostrar_password: false,
        mostrar_confirmar_password: false,
        errores_campos: {
            NOMBRE: false,
            APELLIDOS: false,
            EMAIL: false,
            TELEFONO: false,
            PASSWORD: false,
            CONFIRMAR_PASSWORD: false
        },
    },
    mounted: function()
    {
    },
    methods:{
        validar_campos: async function()
        {
            this.errores_campos.NOMBRE = false;
            this.errores_campos.APELLIDOS = false;
            this.errores_campos.EMAIL = false;
            this.errores_campos.TELEFONO = false;
            this.errores_campos.PASSWORD = false;
            this.errores_campos.CONFIRMAR_PASSWORD = false;

            const campos_faltantes = [];
            let hay_errores = false;

            if(!this.nombre || this.nombre.trim() === '')
            {
                campos_faltantes.push("Nombre completo");
                this.errores_campos.NOMBRE = true;
                hay_errores = true;
            }
            else if(this.nombre.trim().length < 2)
            {
                campos_faltantes.push("Nombre completo (mínimo 2 caracteres)");
                this.errores_campos.NOMBRE = true;
                hay_errores = true;
            }

            if(!this.apellidos || this.apellidos.trim() === '')
            {
                campos_faltantes.push("Apellidos");
                this.errores_campos.APELLIDOS = true;
                hay_errores = true;
            }
            else
            {
                const apellidos_palabras = this.apellidos.trim().split(/\s+/).filter(palabra => palabra.length > 0);
                if(apellidos_palabras.length < 2)
                {
                    campos_faltantes.push("Apellidos (debe tener al menos 2 palabras)");
                    this.errores_campos.APELLIDOS = true;
                    hay_errores = true;
                }
            }

            if(!this.email || this.email.trim() === '')
            {
                campos_faltantes.push("Correo electrónico");
                this.errores_campos.EMAIL = true;
                hay_errores = true;
            }
            else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email))
            {
                campos_faltantes.push("Correo electrónico (formato inválido)");
                this.errores_campos.EMAIL = true;
                hay_errores = true;
            }

            if(!this.telefono || this.telefono.trim() === '')
            {
                campos_faltantes.push("Teléfono");
                this.errores_campos.TELEFONO = true;
                hay_errores = true;
            }
            else
            {
                const telefono_limpio = this.telefono.replace(/\D/g, '');
                if(telefono_limpio.length < 10 || telefono_limpio.length > 15)
                {
                    campos_faltantes.push("Teléfono (debe tener entre 10 y 15 dígitos)");
                    this.errores_campos.TELEFONO = true;
                    hay_errores = true;
                }
            }

            if(!this.password || this.password.trim() === '')
            {
                campos_faltantes.push("Contraseña");
                this.errores_campos.PASSWORD = true;
                hay_errores = true;
            }
            else if(this.password.length < 8 || !/[A-Z]/.test(this.password) || !/[0-9]/.test(this.password))
            {
                campos_faltantes.push("Contraseña (debe tener al menos 8 caracteres, una mayúscula y un número)");
                this.errores_campos.PASSWORD = true;
                hay_errores = true;
            }

            if(!this.confirmar_password || this.confirmar_password.trim() === '')
            {
                campos_faltantes.push("Confirmar contraseña");
                this.errores_campos.CONFIRMAR_PASSWORD = true;
                hay_errores = true;
            }
            else if(this.password !== this.confirmar_password)
            {
                campos_faltantes.push("Las contraseñas no coinciden");
                this.errores_campos.CONFIRMAR_PASSWORD = true;
                hay_errores = true;
            }

            if(hay_errores)
            {
                this.$nextTick(() =>
                {
                    let mensaje = "Por favor corrige los siguientes campos:<br><ul style='text-align: left; margin-top: 10px;'>";
                    campos_faltantes.forEach(campo => {
                        mensaje += "<li>" + campo + "</li>";
                    });
                    mensaje += "</ul>";
                    Swal.fire({
                        title: "Error",
                        html: mensaje,
                        icon: "error",
                        confirmButtonText: "Ok"
                    });
                });
                return false;
            }

            return true;
        },

        validar_campo_nombre: function()
        {
            if(!this.nombre || this.nombre.trim() === '')
            {
                this.errores_campos.NOMBRE = true;
            }
            else if(this.nombre.trim().length < 2)
            {
                this.errores_campos.NOMBRE = true;
            }
            else
            {
                this.errores_campos.NOMBRE = false;
            }
        },

        validar_campo_apellidos: function()
        {
            if(!this.apellidos || this.apellidos.trim() === '')
            {
                this.errores_campos.APELLIDOS = true;
            }
            else
            {
                const apellidos_palabras = this.apellidos.trim().split(/\s+/).filter(palabra => palabra.length > 0);
                if(apellidos_palabras.length < 2)
                {
                    this.errores_campos.APELLIDOS = true;
                }
                else
                {
                    this.errores_campos.APELLIDOS = false;
                }
            }
        },

        validar_campo_email: function()
        {
            if(!this.email || this.email.trim() === '')
            {
                this.errores_campos.EMAIL = true;
            }
            else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email))
            {
                this.errores_campos.EMAIL = true;
            }
            else
            {
                this.errores_campos.EMAIL = false;
            }
        },

        validar_campo_telefono: function()
        {
            if(!this.telefono || this.telefono.trim() === '')
            {
                this.errores_campos.TELEFONO = true;
            }
            else
            {
                const telefono_limpio = this.telefono.replace(/\D/g, '');
                if(telefono_limpio.length < 10 || telefono_limpio.length > 15)
                {
                    this.errores_campos.TELEFONO = true;
                }
                else
                {
                    this.errores_campos.TELEFONO = false;
                }
            }
        },

        validar_campo_password: function()
        {
            if(!this.password || this.password.trim() === '')
            {
                this.errores_campos.PASSWORD = true;
            }
            else if(this.password.length < 8 || !/[A-Z]/.test(this.password) || !/[0-9]/.test(this.password))
            {
                this.errores_campos.PASSWORD = true;
            }
            else
            {
                this.errores_campos.PASSWORD = false;
            }
            if(this.confirmar_password)
            {
                this.validar_campo_confirmar_password();
            }
        },

        validar_campo_confirmar_password: function()
        {
            if(!this.confirmar_password || this.confirmar_password.trim() === '')
            {
                this.errores_campos.CONFIRMAR_PASSWORD = true;
            }
            else if(this.password !== this.confirmar_password)
            {
                this.errores_campos.CONFIRMAR_PASSWORD = true;
            }
            else
            {
                this.errores_campos.CONFIRMAR_PASSWORD = false;
            }
        },

        guardar_usuario: async function()
        {
            if(!await this.validar_campos())
                return;
            
            let data = {
                "nombre": this.nombre,
                "apellidos": this.apellidos,
                "email": this.email,
                "telefono": this.telefono,
                "password": this.password,
            };

            let response = await axios.post(global_apiserver + '/public/nodum/register/usuarios/publicos/', data);
            
            Swal.fire({
                title: response.data.title,
                text: response.data.message,
                icon: response.data.response,
                confirmButtonText: "Ok"
            });

            if(response.data.response === 'success')
            {
                let email_usuario = this.email;
                setTimeout(async () => {
                    await this.enviar_correo_bienvenida(email_usuario);
                    setTimeout(() => {
                        window.location.href = './login';
                    }, 500);
                }, 1000);
            }
        },

        enviar_correo_bienvenida: async function(email)
        {
            if(!email)
            {
                email = this.email;
            }
            await axios.get(global_apiserver + '/public/nodum/bienvenida/maurten/?email=' + encodeURIComponent(email));
        }
    }
});


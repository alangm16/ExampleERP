axios.defaults.headers.common['token'] = global_token;

var appNavbar = new Vue({
    el: '#vue-navbar',
    data: {
        nombre_usuario: "",
    },
    mounted: function()
    {
        this.get_detalles_usuario();
    },
    methods: {
        get_detalles_usuario: async function()
        {
            if(!usuario) 
            {
                this.nombre_usuario = "Usuario";
                return;
            }
            let response = await axios.get(global_apiserver + '/public/usuarios/get/usuario/?email=' + usuario);
            if(response.data && response.data.response == "success" && response.data.data)
            {
                this.nombre_usuario = response.data.data.NOMBRE || "Usuario";
            }
            else
            {
                this.nombre_usuario = usuario ? usuario.split('@')[0] : "Usuario";
            }
        }
    }
});

var appContent = new Vue({
    el: '#vue-content',
    data: {
        tab_activo: 'pedidos',
        subtab_direcciones: 'envio',
        cantidades_registros: [5, 10, 15, 25, 50],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 10,
        cantidad_total_registros: 0,
        cantidad_registros: 0,
        pedidos: [],
        direcciones: [],
        estados: [],
        estado_seleccionado: '',
        municipios: [],
        municipio_seleccionado: '',
        mostrar_form_direccion: false,
        esta_editando_direccion: false,
        clave_municipio: '',
        clave_estado: '',
        codigos_cp: [],
        codigos_cp_all: [],
        cp_loading: false,
        colonias: [],
        clave_colonia: '',
        direccion_form: {
            RFC: '',
            CALLE: '',
            NUMERO_EXTERNO: '',
            NUMERO_INTERNO: '',
            COLONIA: '',
            CODIGO_POSTAL: '',
            MUNICIPIO: '',
            ESTADO: ''
        },
        datos_usuario: {
            NOMBRE: '',
            APELLIDOS: '',
            EMAIL: '',
            TELEFONO: ''
        },
        password_actual: '',
        password_nueva: '',
        password_confirmar: '',
        mostrar_password_actual: false,
        mostrar_password_nueva: false,
        mostrar_password_confirmar: false,
        codigo_postal_valido: true,
        mensaje_codigo_postal: '',
        errores_campos: {
            RFC: false,
            CALLE: false,
            NUMERO_EXTERNO: false,
            COLONIA: false,
            CODIGO_POSTAL: false,
            ESTADO: false,
            MUNICIPIO: false
        },
        errores_campos_cuenta: {
            NOMBRE: false,
            APELLIDOS: false,
            TELEFONO: false
        },
        direcciones_envio: [],
        direccion_envio_seleccionada_id: '',
        direccion_envio_form: {
            ID: null,
            NOMBRE_DIRECCION: '',
            CALLE: '',
            NUMERO_EXTERNO: '',
            NUMERO_INTERNO: '',
            COLONIA: '',
            CALLE_1: '',
            CALLE_2: '',
            CODIGO_POSTAL: '',
            MUNICIPIO: '',
            ESTADO: '',
            REFERENCIAS: '',
            TELEFONO_CONTACTO: '',
            PREDETERMINADA: 0
        },
        clave_estado_envio: '',
        clave_municipio_envio: '',
        clave_colonia_envio: '',
        municipios_envio: [],
        codigos_cp_envio: [],
        colonias_envio: [],
        cargando_direccion_envio: false,
        codigo_postal_valido_envio: true,
        mensaje_codigo_postal_envio: '',
        errores_campos_envio: {
            CALLE: false,
            NUMERO_EXTERNO: false,
            COLONIA: false,
            CODIGO_POSTAL: false,
            ESTADO: false,
            MUNICIPIO: false,
            REFERENCIAS: false
        },
    
    },
    mounted: async function()
    {
        await this.get_datos_usuario();
        await this.get_estados();
        
        if(GLOBAL_ID && GLOBAL_ID !== '0')
        {
            await this.get_pedidos();
            await this.filtrar_pedidos();
            await this.get_direcciones();
            await this.get_direcciones_envio();
        }
    },
    watch:
    {
        clave_estado: function(nueva_clave)
        {
            if(nueva_clave)
            {
                const estado = this.estados.find(item => item.clave === nueva_clave);
                this.direccion_form.ESTADO = estado ? estado.nombre : '';
                this.clave_municipio = '';
                const codigo_postal_valido = this.direccion_form.CODIGO_POSTAL && this.direccion_form.CODIGO_POSTAL.length === 5;
                if(!codigo_postal_valido)
                {
                    this.clave_colonia = '';
                    this.direccion_form.COLONIA = '';
                    this.colonias = [];
                }
                this.direccion_form.MUNICIPIO = '';
                this.municipios = [];
                this.errores_campos.ESTADO = false;
                this.errores_campos.MUNICIPIO = true;
                this.get_municipios();
                if(codigo_postal_valido)
                {
                    this.get_colonias_por_cp();
                }
                this.validar_codigo_postal();
            }
            else
            {
                this.direccion_form.ESTADO = '';
                this.clave_municipio = '';
                this.clave_colonia = '';
                this.direccion_form.MUNICIPIO = '';
                this.direccion_form.COLONIA = '';
                this.municipios = [];
                this.colonias = [];
                this.validar_campo_estado();
            }
        },
        
        clave_municipio: function(nueva_clave)
        {
            if(nueva_clave)
            {
                const municipio = this.municipios.find(item => item.clave === nueva_clave);
                this.direccion_form.MUNICIPIO = municipio ? municipio.nombre : '';
                this.errores_campos.MUNICIPIO = false;
            }
            else
            {
                this.direccion_form.MUNICIPIO = '';
                this.validar_campo_municipio();
            }
        },

        clave_colonia: function(nueva_clave)
        {
            if(nueva_clave)
            {
                const colonia = this.colonias.find(item => item.CLAVE === nueva_clave);
                this.direccion_form.COLONIA = colonia ? colonia.NOMBRE_ASENTAMIENTO : '';
                this.errores_campos.COLONIA = false;
            }
            else
            {
                this.direccion_form.COLONIA = '';
            }
        },

        'direccion_form.CODIGO_POSTAL': function(nuevo)
        {
            const prefijo = (nuevo || '').replace(/\D/g, '');
            if(prefijo.length < 3 || prefijo.length > 5)
            {
                this.codigos_cp = [];
                return;
            }
            this.buscar_cp_facturacion(prefijo);
        },

        clave_estado_envio: function(nueva_clave, clave_anterior)
        {
            if(this.cargando_direccion_envio)
            {
                return;
            }

            if(nueva_clave)
            {
                const estado = this.estados.find(item => item.clave === nueva_clave);
                this.direccion_envio_form.ESTADO = estado ? estado.nombre : '';
                this.clave_municipio_envio = '';
                this.clave_colonia_envio = '';
                this.direccion_envio_form.MUNICIPIO = '';
                this.direccion_envio_form.COLONIA = '';
                
                const codigo_postal_valido = this.direccion_envio_form.CODIGO_POSTAL && this.direccion_envio_form.CODIGO_POSTAL.length === 5;
                if(!codigo_postal_valido)
                {
                    this.clave_colonia_envio = '';
                    this.direccion_envio_form.COLONIA = '';
                    this.colonias_envio = [];
                }
                
                if(clave_anterior && clave_anterior !== nueva_clave && this.direccion_envio_seleccionada_id && this.direccion_envio_seleccionada_id !== 'nueva' && this.direccion_envio_seleccionada_id !== '')
                {
                    this.direccion_envio_form.CODIGO_POSTAL = '';
                    this.codigos_cp_envio = [];
                }
                
                this.errores_campos_envio.ESTADO = false;
                this.errores_campos_envio.MUNICIPIO = true;
                this.municipios_envio = [];
                this.get_municipios_envio();
                if(codigo_postal_valido)
                {
                    this.get_colonias_por_cp_envio();
                }
                this.validar_codigo_postal_envio();
            }
            else
            {
                this.direccion_envio_form.ESTADO = '';
                this.clave_municipio_envio = '';
                this.clave_colonia_envio = '';
                this.direccion_envio_form.MUNICIPIO = '';
                this.direccion_envio_form.COLONIA = '';
                this.municipios_envio = [];
                this.colonias_envio = [];
            }
        },

        clave_municipio_envio: function(nueva_clave)
        {
            if(nueva_clave)
            {
                const municipio = this.municipios_envio.find(item => item.clave === nueva_clave);
                this.direccion_envio_form.MUNICIPIO = municipio ? municipio.nombre : '';
                this.errores_campos_envio.MUNICIPIO = false;
            }
            else
            {
                this.direccion_envio_form.MUNICIPIO = '';
                this.validar_campo_municipio_envio();
            }
        },

        clave_colonia_envio: function(nueva_clave)
        {
            if(nueva_clave)
            {
                const colonia = this.colonias_envio.find(item => item.CLAVE === nueva_clave);
                this.direccion_envio_form.COLONIA = colonia ? colonia.NOMBRE_ASENTAMIENTO : '';
                this.errores_campos_envio.COLONIA = false;
            }
            else
            {
                this.direccion_envio_form.COLONIA = '';
            }
        },

        'direccion_envio_form.CODIGO_POSTAL': function(nuevo)
        {
            const prefijo = (nuevo || '').replace(/\D/g, '');
            if(prefijo.length < 3 || prefijo.length > 5)
            {
                this.codigos_cp_envio = [];
                if(prefijo.length !== 5)
                {
                    this.colonias_envio = [];
                    this.clave_colonia_envio = '';
                }
                return;
            }
            this.buscar_cp_envio(prefijo);
            if(prefijo.length === 5)
            {
                this.get_colonias_por_cp_envio();
            }
            this.validar_codigo_postal_envio();
        },
    },
    computed: {
        direcciones_envio_ordenadas: function()
        {
            if(!this.direcciones_envio || this.direcciones_envio.length === 0)
            {
                return [];
            }
            
            const copia = [...this.direcciones_envio];
            const ids_vistos = new Set();
            const direcciones_unicas = copia.filter(d => {
                if(ids_vistos.has(d.ID))
                {
                    return false;
                }
                ids_vistos.add(d.ID);
                return true;
            });
            
            const principal = direcciones_unicas.find(d => (d.PREDETERMINADA == 1 || d.ES_PRINCIPAL == 1));
            const otras = direcciones_unicas.filter(d => d.ID !== principal?.ID);
            
            if(principal)
            {
                return [principal, ...otras];
            }
            return direcciones_unicas;
        }
    },
    methods: {
        formatear_direccion: function(pedido)
        {
            if(!pedido.CALLE && !pedido.COLONIA && !pedido.CODIGO_POSTAL)
            {
                return '';
            }
            let partes = [];
            if(pedido.CALLE)
            {
                partes.push(pedido.CALLE);
            }
            if(pedido.COLONIA)
            {
                partes.push(pedido.COLONIA);
            }
            if(pedido.CODIGO_POSTAL)
            {
                partes.push('C.P. ' + pedido.CODIGO_POSTAL);
            }
            return partes.join(', ');
        },

        get_pedidos: async function()
        {
            if(!usuario) return;
            let url = global_apiserver + '/public/nodum/cliente/pedidos/info?email=' + encodeURIComponent(usuario);
            if(GLOBAL_ID && GLOBAL_ID !== '0')
            {
                url += '&id_usuario=' + GLOBAL_ID;
            }
            let response = await axios.get(url);
            if(response.data && response.data.NUM_PEDIDOS !== undefined)
            {
                this.cantidad_total_registros = response.data.NUM_PEDIDOS;
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
            }
        },

        filtrar_pedidos: async function()
        {
            if(!usuario) return;
            let url = global_apiserver + '/public/nodum/cliente/pedidos/info?email=' + encodeURIComponent(usuario) + '&paginas=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida;
            if(GLOBAL_ID && GLOBAL_ID !== '0')
            {
                url += '&id_usuario=' + GLOBAL_ID;
            }
            let response = await axios.get(url);
            if(response.data && response.data.response == "success")
            {
                this.pedidos = response.data.data || [];
                this.cantidad_registros = this.pedidos.length;
            }
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_pedidos();
        },

        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio();
            await this.filtrar_pedidos();
        },

        mover_pagina: async function(_p)
        {
            if(_p < 1 || _p > this.total_de_paginas) return;
            this.pagina_actual = _p;
            await this.filtrar_pedidos();
        },

        show_modal_pedido: async function(_id)
        {
            appModalVerPedido.id_pedido = _id;
            await appModalVerPedido.get_info_pedido();
        },

        continuar_compra: function(_id)
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para continuar con tu compra", "error", "Entendido");
                return;
            }
        
            if(!_id)
            {
                global_crear_swalfire_sin_accion("Error", "No se pudo identificar el pedido", "error", "Entendido");
                return;
            }
            
            window.location.href = './payment?orden=' + _id + '&id_usuario=' + GLOBAL_ID;
        },

        estatus_entregado: async function(_id)
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para marcar el pedido como entregado", "error", "Entendido");
                return;
            }
            
            if(!_id)
            {
                global_crear_swalfire_sin_accion("Error", "No se pudo identificar el pedido", "error", "Entendido");
                return;
            }
            
            let response = await axios.post(global_apiserver + '/public/nodum/cliente/pedidos/estatus/entregado/?id_pedido=' + _id);
            if(response.data && response.data.response == "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Entendido");
                await this.filtrar_pedidos();
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Entendido");
            }
        },

        rastrear_pedido: async function(_id)
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para rastrear el pedido", "error", "Entendido");
                return;
            }

            if(!_id)
            {
                global_crear_swalfire_sin_accion("Error", "No se pudo identificar el pedido", "error", "Entendido");
                return;
            }

            const pedido = this.pedidos.find(p => p.ID == _id);
            
            if(!pedido)
            {
                global_crear_swalfire_sin_accion("Error", "No se encontró el pedido", "error", "Entendido");
                return;
            }

            if(!pedido.NUMERO_RASTREO)
            {
                global_crear_swalfire_sin_accion("Advertencia", "Este pedido aún no tiene número de rastreo asignado", "warning", "Entendido");
                return;
            }

            window.open("https://www.dhl.com/mx-es/home/rastreo.html?tracking-id=" + pedido.NUMERO_RASTREO + "&submit=1", "_blank");
        },

        get_datos_usuario: async function()
        {
            if(!usuario) return;
            let response = await axios.get(global_apiserver + '/public/usuarios/get/usuario/?email=' + usuario);
            if(response.data && response.data.response == "success" && response.data.data)
            {
                this.datos_usuario = {
                    NOMBRE: response.data.data.NOMBRE || '',
                    APELLIDOS: response.data.data.APELLIDOS || '',
                    EMAIL: response.data.data.EMAIL || usuario,
                    TELEFONO: response.data.data.TELEFONO || ''
                };
            }
        },

        validar_datos_cuenta: function()
        {
            this.errores_campos_cuenta.NOMBRE = false;
            this.errores_campos_cuenta.APELLIDOS = false;
            this.errores_campos_cuenta.TELEFONO = false;

            const campos_faltantes = [];
            let hay_errores = false;

            if(!this.datos_usuario.NOMBRE || this.datos_usuario.NOMBRE.trim() === '')
            {
                campos_faltantes.push("Nombre completo");
                this.errores_campos_cuenta.NOMBRE = true;
                hay_errores = true;
            }
            else if(this.datos_usuario.NOMBRE.trim().length < 2)
            {
                campos_faltantes.push("Nombre completo (mínimo 2 caracteres)");
                this.errores_campos_cuenta.NOMBRE = true;
                hay_errores = true;
            }

            if(!this.datos_usuario.APELLIDOS || this.datos_usuario.APELLIDOS.trim() === '')
            {
                campos_faltantes.push("Apellidos");
                this.errores_campos_cuenta.APELLIDOS = true;
                hay_errores = true;
            }
            else
            {
                const apellidos_palabras = this.datos_usuario.APELLIDOS.trim().split(/\s+/).filter(palabra => palabra.length > 0);
                if(apellidos_palabras.length < 2)
                {
                    campos_faltantes.push("Apellidos (debe tener al menos 2 palabras)");
                    this.errores_campos_cuenta.APELLIDOS = true;
                    hay_errores = true;
                }
            }

            if(!this.datos_usuario.TELEFONO || this.datos_usuario.TELEFONO.trim() === '')
            {
                campos_faltantes.push("Teléfono");
                this.errores_campos_cuenta.TELEFONO = true;
                hay_errores = true;
            }
            else
            {
                const telefono_limpio = this.datos_usuario.TELEFONO.replace(/\D/g, '');
                if(telefono_limpio.length < 10 || telefono_limpio.length > 15)
                {
                    campos_faltantes.push("Teléfono (debe tener entre 10 y 15 dígitos)");
                    this.errores_campos_cuenta.TELEFONO = true;
                    hay_errores = true;
                }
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
                    global_crear_swalfire_sin_accion("Error", mensaje, "error", "Entendido");
                });
                return false;
            }

            return true;
        },

        validar_campo_nombre: function()
        {
            if(!this.datos_usuario.NOMBRE || this.datos_usuario.NOMBRE.trim() === '')
            {
                this.errores_campos_cuenta.NOMBRE = true;
            }
            else if(this.datos_usuario.NOMBRE.trim().length < 2)
            {
                this.errores_campos_cuenta.NOMBRE = true;
            }
            else
            {
                this.errores_campos_cuenta.NOMBRE = false;
            }
        },

        validar_campo_apellidos: function()
        {
            if(!this.datos_usuario.APELLIDOS || this.datos_usuario.APELLIDOS.trim() === '')
            {
                this.errores_campos_cuenta.APELLIDOS = true;
            }
            else
            {
                const apellidos_palabras = this.datos_usuario.APELLIDOS.trim().split(/\s+/).filter(palabra => palabra.length > 0);
                if(apellidos_palabras.length < 2)
                {
                    this.errores_campos_cuenta.APELLIDOS = true;
                }
                else
                {
                    this.errores_campos_cuenta.APELLIDOS = false;
                }
            }
        },

        limpiar_error_nombre: function()
        {
            if(this.datos_usuario.NOMBRE && this.datos_usuario.NOMBRE.trim().length >= 2)
            {
                this.errores_campos_cuenta.NOMBRE = false;
            }
        },

        limpiar_error_apellidos: function()
        {
            const palabras = this.datos_usuario.APELLIDOS.trim().split(/\s+/).filter(p => p.length > 0);
            if(palabras.length >= 2)
            {
                this.errores_campos_cuenta.APELLIDOS = false;
            }
        },

        limpiar_error_telefono: function()
        {
            this.datos_usuario.TELEFONO = this.datos_usuario.TELEFONO.replace(/\D/g, '');
            const telefono_limpio = this.datos_usuario.TELEFONO.replace(/\D/g, '');
            if(telefono_limpio.length >= 10 && telefono_limpio.length <= 15)
            {
                this.errores_campos_cuenta.TELEFONO = false;
            }
        },

        validar_campo_telefono: function()
        {
            if(!this.datos_usuario.TELEFONO || this.datos_usuario.TELEFONO.trim() === '')
            {
                this.errores_campos_cuenta.TELEFONO = true;
            }
            else
            {
                const telefono_limpio = this.datos_usuario.TELEFONO.replace(/\D/g, '');
                if(telefono_limpio.length < 10 || telefono_limpio.length > 15)
                {
                    this.errores_campos_cuenta.TELEFONO = true;
                }
                else
                {
                    this.errores_campos_cuenta.TELEFONO = false;
                }
            }
        },

        actualizar_datos: async function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para actualizar tus datos", "error", "Entendido");
                return;
            }

            if(!this.validar_datos_cuenta())
            {
                return;
            }
            
            let data = {
                "NOMBRE": this.datos_usuario.NOMBRE.trim(),
                "APELLIDOS": this.datos_usuario.APELLIDOS.trim(),
                "TELEFONO": this.datos_usuario.TELEFONO ? this.datos_usuario.TELEFONO.trim() : '',
            };
        
            let response = await axios.put(global_apiserver + '/public/usuarios/actualizar/usuario/?id_usuario=' + GLOBAL_ID, data);

            if(response.data.response === 'success')
            {
                global_crear_swalfire_sin_accion(
                    response.data.title || "Actualizado",
                    response.data.message || "Los datos se actualizaron correctamente",
                    response.data.response,
                    "Entendido"
                );
            }
            else
            {
                global_crear_swalfire_sin_accion(
                    response.data.title || "Error",
                    response.data.message || "No se pudieron actualizar los datos",
                    response.data.response || "error",
                    "Entendido"
                );
            }
        },

        cambiar_password: async function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para cambiar tu contraseña", "error", "Entendido");
                return;
            }

            if(this.password_actual === '' || this.password_nueva === '' || this.password_confirmar === '')
            {
                global_crear_swalfire_sin_accion("Error", "Todos los campos son obligatorios", "warning", "Entendido");
                return;
            }

            if(this.password_nueva !== this.password_confirmar)
            {
                global_crear_swalfire_sin_accion("Error", "Las contraseñas no coinciden", "error", "Entendido");
                return;
            }

            if(this.password_nueva.length < 8 || !/[A-Z]/.test(this.password_nueva) || !/[0-9]/.test(this.password_nueva))
            {
                global_crear_swalfire_sin_accion("Error", "La contraseña debe tener al menos 8 caracteres, una mayúscula y un número", "error", "Entendido");
                return;
            }

            let data = {
                "password_actual": this.password_actual,
                "password_nueva": this.password_nueva,
                "password_confirmar": this.password_confirmar
            };

            let response = await axios.put(global_apiserver + '/public/usuarios/cambiar/password/?id_usuario=' + GLOBAL_ID, data);

            if(response.data)
            {
                global_crear_swalfire_sin_accion(
                    response.data.title || "Contraseña actualizada",
                    response.data.message || "Tu contraseña se ha actualizado correctamente",
                    response.data.response || "success",
                    "Entendido"
                );

                if(response.data.response === 'success')
                {
                    this.password_actual = '';
                    this.password_nueva = '';
                    this.password_confirmar = '';
                }
            }
        },

        agregar_direccion: function()
        {
            this.limpiar_formulario_direccion();
            this.mostrar_form_direccion = true;
        },

        cancelar_form_direccion: function()
        {
            this.mostrar_form_direccion = false;
            this.limpiar_formulario_direccion();
        },

        validar_direccion_base: async function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para actualizar tus datos", "error", "Entendido");
                return false;
            }     

            if(!this.datos_usuario.EMAIL)
            {
                global_crear_swalfire_sin_accion("Error", "No se encontró el correo asociado al usuario", "error", "Entendido");
                return false;
            }

            this.errores_campos.RFC = false;
            this.errores_campos.CALLE = false;
            this.errores_campos.NUMERO_EXTERNO = false;
            this.errores_campos.COLONIA = false;
            this.errores_campos.CODIGO_POSTAL = false;
            this.errores_campos.ESTADO = false;
            this.errores_campos.MUNICIPIO = false;

            const campos_faltantes = [];
            
            if(this.direccion_form.RFC === '')
            {
                campos_faltantes.push("RFC");
                this.errores_campos.RFC = true;
            }
            
            if(this.direccion_form.CALLE === '')
            {
                campos_faltantes.push("Calle");
                this.errores_campos.CALLE = true;
            }
            
            if(this.direccion_form.NUMERO_EXTERNO === '')
            {
                campos_faltantes.push("Número externo");
                this.errores_campos.NUMERO_EXTERNO = true;
            }
            
            if(this.clave_colonia === '' || !this.clave_colonia)
            {
                campos_faltantes.push("Colonia");
                this.errores_campos.COLONIA = true;
            }
            
            if(this.direccion_form.CODIGO_POSTAL === '')
            {
                campos_faltantes.push("Código postal");
                this.errores_campos.CODIGO_POSTAL = true;
            }
            
            if(this.clave_estado === '' || this.direccion_form.ESTADO === '')
            {
                campos_faltantes.push("Estado");
                this.errores_campos.ESTADO = true;
            }
            
            if(this.clave_municipio === '' || this.direccion_form.MUNICIPIO === '')
            {
                campos_faltantes.push("Municipio");
                this.errores_campos.MUNICIPIO = true;
            }

            if(campos_faltantes.length > 0)
            {
                let mensaje = "Faltan los siguientes campos obligatorios:<br><ul style='text-align: left; margin-top: 10px;'>";
                campos_faltantes.forEach(campo => {
                    mensaje += "<li>" + campo + "</li>";
                });
                mensaje += "</ul>";
                global_crear_swalfire_sin_accion("Error", mensaje, "error", "Entendido");
                return false;
            }

            const rfc_formato = /^([A-Z&Ñ]{3}[0-9]{6}[A-Z0-9]{3}|[A-Z&Ñ]{4}[0-9]{6}[A-Z0-9]{3})$/;
            if(!rfc_formato.test(this.direccion_form.RFC))
            {
                this.errores_campos.RFC = true;
                global_crear_swalfire_sin_accion("Error", "El RFC no cumple el formato oficial", "error", "Entendido");
                return false;
            }

            const codigo_valido = await this.validar_codigo_postal();
            if(!codigo_valido)
            {
                this.errores_campos.CODIGO_POSTAL = true;
                global_crear_swalfire_sin_accion("Error", this.mensaje_codigo_postal || "El código postal no coincide con el estado seleccionado", "error", "Entendido");
                return false;
            }

            return true;
        },

        guardar_direccion: async function()
        {
            if(!await this.validar_direccion_base())
            {
                return;
            }

            const estado_elegido = this.estados.find(estado => estado.clave === this.clave_estado);

            let data =
            {
                email: this.datos_usuario.EMAIL,
                direccion:
                {
                    RFC: this.direccion_form.RFC,
                    CALLE: this.direccion_form.CALLE,
                    NUMERO_EXTERNO: this.direccion_form.NUMERO_EXTERNO,
                    NUMERO_INTERNO: this.direccion_form.NUMERO_INTERNO || '',
                    COLONIA: this.direccion_form.COLONIA,
                    CODIGO_POSTAL: this.direccion_form.CODIGO_POSTAL,
                    MUNICIPIO: this.direccion_form.MUNICIPIO,
                    ESTADO: estado_elegido ? estado_elegido.nombre : '',
                    CLAVE_ESTADO: this.clave_estado,
                    CLAVE_MUNICIPIO: this.clave_municipio,
                    CLAVE_COLONIA: this.clave_colonia
                }
            };

            let response = await axios.post(global_apiserver + '/public/nodum/guardar/direccion_facturacion_perfil/', data);

            if(response.data && response.data.response === "success")
            {
               global_crear_swalfire_sin_accion(
                    response.data.title || "Dirección guardada",
                    response.data.message || "La dirección se guardó correctamente",
                    response.data.response || "success",
                    "Entendido"
                );
                await this.get_direcciones();
                this.mostrar_form_direccion = true;
                this.esta_editando_direccion = true;
            }
            else
            {
                global_crear_swalfire_sin_accion(
                    response.data && response.data.title ? response.data.title : "Error",
                    response.data && response.data.message ? response.data.message : "No se pudo guardar la dirección de facturación",
                    response.data && response.data.response ? response.data.response : "error",
                    "Entendido"
                );
            }
        },

        get_direcciones: async function()
        {
            if(!this.datos_usuario.EMAIL) return;
        
            let response = await axios.get(
                `${global_apiserver}/public/nodum/obtener/direccion_facturacion/usuario/?email=${encodeURIComponent(this.datos_usuario.EMAIL)}`
            );
        
            if(!response.data || response.data.response !== "success")
            {
                this.direcciones = [];
                this.limpiar_formulario_direccion();
                return;
            }
        
            const direccion = response.data.data;
        
            if(!direccion || (Array.isArray(direccion) && direccion.length === 0))
            {
                this.direcciones = [];
                this.limpiar_formulario_direccion();
                this.mostrar_form_direccion = false;
                return;
            }
        
            this.direcciones = Array.isArray(direccion) ? direccion : [direccion];
            const registro = this.direcciones[0];
        
            if(!registro)
            {
                this.direcciones = [];
                this.limpiar_formulario_direccion();
                this.mostrar_form_direccion = false;
                this.esta_editando_direccion = false;
                return;
            }

            const sin_direccion = !registro.VIALIDAD && !registro.NO_EXTERIOR && !registro.CLAVE_CODIGO_POSTAL && !registro.MUNICIPIO && !registro.ESTADO && !registro.RFC;
            if(sin_direccion)
            {
                this.direcciones = [];
                this.limpiar_formulario_direccion();
                this.mostrar_form_direccion = false;
                this.esta_editando_direccion = false;
                return;
            }
        
            this.direccion_form =
            {
                RFC: registro.RFC || '',
                CALLE: registro.VIALIDAD || '',
                NUMERO_EXTERNO: registro.NO_EXTERIOR || '',
                NUMERO_INTERNO: registro.NO_INTERIOR || '',
                COLONIA: registro.COLONIA || '',
                CODIGO_POSTAL: registro.CLAVE_CODIGO_POSTAL || '',
                MUNICIPIO: registro.MUNICIPIO || '',
                ESTADO: registro.ESTADO || ''
            };
        
            this.clave_estado = registro.CLAVE_ESTADO || '';
            await this.get_municipios();
            this.clave_municipio = registro.CLAVE_MUNICIPIO || '';
            
            if(this.direccion_form.CODIGO_POSTAL && this.direccion_form.CODIGO_POSTAL.length === 5)
            {
                await this.get_colonias_por_cp();
                if(registro.CLAVE_COLONIA)
                {
                    this.clave_colonia = registro.CLAVE_COLONIA;
                }
                else if(this.colonias.length > 0)
                {
                    const colonia_encontrada = this.colonias.find(c => c.NOMBRE_ASENTAMIENTO === registro.COLONIA);
                    if(colonia_encontrada)
                    {
                        this.clave_colonia = colonia_encontrada.CLAVE;
                    }
                }
            }
        
            this.mostrar_form_direccion = true;
            this.esta_editando_direccion = true;
        },

        actualizar_direccion: async function()
        {
            if(!this.esta_editando_direccion)
            {
                return;
            }

            if(!await this.validar_direccion_base())
            {
                return;
            }

            const estado_elegido = this.estados.find(estado => estado.clave === this.clave_estado);

            let data =
            {
                email: this.datos_usuario.EMAIL,
                direccion:
                {
                    RFC: this.direccion_form.RFC,
                    CALLE: this.direccion_form.CALLE,
                    NUMERO_EXTERNO: this.direccion_form.NUMERO_EXTERNO,
                    NUMERO_INTERNO: this.direccion_form.NUMERO_INTERNO || '',
                    COLONIA: this.direccion_form.COLONIA,
                    CODIGO_POSTAL: this.direccion_form.CODIGO_POSTAL,
                    MUNICIPIO: this.direccion_form.MUNICIPIO,
                    ESTADO: estado_elegido ? estado_elegido.nombre : '',
                    CLAVE_ESTADO: this.clave_estado,
                    CLAVE_MUNICIPIO: this.clave_municipio,
                    CLAVE_COLONIA: this.clave_colonia
                }
            };

            let response = await axios.put(global_apiserver + '/public/nodum/actualizar/direccion_facturacion/usuario/', data);

            if(response.data && response.data.response === "success")
            {
                global_crear_swalfire_sin_accion(
                    response.data.title || "Dirección actualizada",
                    response.data.message || "La dirección se actualizó correctamente",
                    response.data.response || "success",
                    "Entendido"
                );
                await this.get_direcciones();
            }
            else
            {
                global_crear_swalfire_sin_accion(
                    response.data && response.data.title ? response.data.title : "Error",
                    response.data && response.data.message ? response.data.message : "No se pudo actualizar la dirección de facturación",
                    response.data && response.data.response ? response.data.response : "error",
                    "Entendido"
                );
            }
        },

        eliminar_direccion: function(id)
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0') return;
            
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    let response = await axios.delete(global_apiserver + '/public/nodum/direcciones/eliminar/?id=' + id);
                    if(response.data)
                    {
                        Swal.fire({
                            title: response.data.title || "Eliminado",
                            text: response.data.message || "La dirección se eliminó correctamente",
                            icon: response.data.response || "success",
                            confirmButtonText: "Ok"
                        });
                        if(response.data.response === 'success')
                        {
                            await this.get_direcciones();
                        }
                    }
                }
            });
        },

        limpiar_formulario_direccion: function()
        {
            this.direccion_form =
            {
                RFC: '',
                CALLE: '',
                NUMERO_EXTERNO: '',
                NUMERO_INTERNO: '',
                COLONIA: '',
                CODIGO_POSTAL: '',
                MUNICIPIO: '',
                ESTADO: ''
            };
            this.clave_estado = '';
            this.clave_municipio = '';
            this.clave_colonia = '';
            this.municipios = [];
            this.colonias = [];
            this.errores_campos.RFC = false;
            this.errores_campos.CALLE = false;
            this.errores_campos.NUMERO_EXTERNO = false;
            this.errores_campos.COLONIA = false;
            this.errores_campos.CODIGO_POSTAL = false;
            this.errores_campos.ESTADO = false;
            this.errores_campos.MUNICIPIO = false;
            if(this.direcciones.length === 0)
            {
                this.mostrar_form_direccion = false;
                this.esta_editando_direccion = false;
            }
        },

        get_estados: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/obtener/estados/');
            if(response.data && response.data.response === "success")
            {
                this.estados = (response.data.data || []).map(estado =>
                {
                    return {
                        clave: estado.CLAVE,
                        nombre: estado.NOMBRE_ESTADO
                    };
                });

                if(this.estados.length > 0 && !this.direccion_form.CLAVE_ESTADO)
                {
                    this.direccion_form.CLAVE_ESTADO = '';
                }
            }
        },

        get_municipios: async function()
        {
            if(!this.clave_estado) return;
        
            let response = await axios.get(
                `${global_apiserver}/public/nodum/obtener/municipios_por_estado/?estado_seleccionado=${encodeURIComponent(this.clave_estado)}`
            );
        
            if(response.data && response.data.response === "success")
            {
                this.municipios = (response.data.data || []).map(municipio =>
                {
                    return {
                        clave: municipio.CLAVE,
                        nombre: municipio.DESCRIPCION
                    };
                });
            }
        },

        get_colonias_por_cp: async function()
        {
            if(!this.direccion_form.CODIGO_POSTAL || this.direccion_form.CODIGO_POSTAL.length !== 5) 
            {
                this.colonias = [];
                this.clave_colonia = '';
                return;
            }
        
            let response = await axios.get(
                `${global_apiserver}/public/nodum/obtener/colonias_por_codigo_postal/?codigo_postal=${encodeURIComponent(this.direccion_form.CODIGO_POSTAL)}`
            );
        
            if(response.data && response.data.response === "success")
            {
                this.colonias = response.data.data || [];
                if(this.colonias.length === 0)
                {
                    this.clave_colonia = '';
                }
            }
            else
            {
                this.colonias = [];
                this.clave_colonia = '';
            }
        },

        obtener_nombre_direccion_envio: function(direccion)
        {
            if(direccion.PREDETERMINADA == 1 || direccion.ES_PRINCIPAL == 1)
            {
                return "Dirección principal";
            }
            
            const direcciones_ordenadas = this.direcciones_envio_ordenadas;
            const index = direcciones_ordenadas.findIndex(d => d.ID === direccion.ID);
            
            if(index === 0)
            {
                return "Dirección principal";
            }
            else if(index > 0)
            {
                return `Dirección ${index + 1}`;
            }
            return "Dirección sin nombre";
        },

        cargar_direccion_envio_seleccionada: function()
        {
            if(this.direccion_envio_seleccionada_id === 'nueva')
            {
                this.limpiar_formulario_direccion_envio();
                return;
            }
            
            if(!this.direccion_envio_seleccionada_id)
            {
                this.limpiar_formulario_direccion_envio();
                return;
            }
            
            const direccion = this.direcciones_envio.find(d => d.ID == this.direccion_envio_seleccionada_id);
            
            if(direccion)
            {
                this.cargando_direccion_envio = true;
                
                this.direccion_envio_form = {
                    ID: direccion.ID,
                    NOMBRE_DIRECCION: direccion.NOMBRE_DIRECCION || '',
                    CALLE: direccion.VIALIDAD || direccion.CALLE || '',
                    NUMERO_EXTERNO: direccion.NO_EXTERIOR || direccion.NUMERO_EXTERNO || '',
                    NUMERO_INTERNO: direccion.NO_INTERIOR || direccion.NUMERO_INTERNO || '',
                    COLONIA: direccion.COLONIA || '',
                    CALLE_1: direccion.ENTRE_CALLES ? (direccion.ENTRE_CALLES.split(' & ')[0] || '') : (direccion.CALLE_1 || ''),
                    CALLE_2: direccion.ENTRE_CALLES ? (direccion.ENTRE_CALLES.split(' & ')[1] || '') : (direccion.CALLE_2 || ''),
                    CODIGO_POSTAL: direccion.CLAVE_CODIGO_POSTAL || direccion.CODIGO_POSTAL || '',
                    MUNICIPIO: direccion.MUNICIPIO || '',
                    ESTADO: direccion.ESTADO || '',
                    REFERENCIAS: direccion.REFERENCIAS || '',
                    INDICACIONES: direccion.INDICACIONES || '',
                    TELEFONO_CONTACTO: direccion.TELEFONO_CONTACTO || '',
                    PREDETERMINADA: direccion.PREDETERMINADA == 1 || direccion.ES_PRINCIPAL == 1 ? 1 : 0
                };
                this.clave_estado_envio = direccion.CLAVE_ESTADO || direccion.ESTADO || '';
                this.get_municipios_envio().then(async () => {
                    this.clave_municipio_envio = direccion.CLAVE_MUNICIPIO || direccion.MUNICIPIO || '';
                    
                    const municipio_encontrado = this.municipios_envio.find(m => m.clave === this.clave_municipio_envio);
                    if(municipio_encontrado)
                    {
                        this.direccion_envio_form.MUNICIPIO = municipio_encontrado.nombre;
                    }
                    
                    if(this.direccion_envio_form.CODIGO_POSTAL && this.direccion_envio_form.CODIGO_POSTAL.length === 5)
                    {
                        await this.get_colonias_por_cp_envio();
                        if(direccion.CLAVE_COLONIA)
                        {
                            this.clave_colonia_envio = direccion.CLAVE_COLONIA;
                            const colonia_encontrada = this.colonias_envio.find(c => c.CLAVE === direccion.CLAVE_COLONIA);
                            if(colonia_encontrada)
                            {
                                this.direccion_envio_form.COLONIA = colonia_encontrada.NOMBRE_ASENTAMIENTO;
                            }
                        }
                        else if(this.colonias_envio.length > 0)
                        {
                            const colonia_encontrada = this.colonias_envio.find(c => c.NOMBRE_ASENTAMIENTO === direccion.COLONIA);
                            if(colonia_encontrada)
                            {
                                this.clave_colonia_envio = colonia_encontrada.CLAVE;
                                this.direccion_envio_form.COLONIA = colonia_encontrada.NOMBRE_ASENTAMIENTO;
                            }
                        }
                    }
                    
                    this.cargando_direccion_envio = false;
                });
            }
        },

        agregar_nueva_direccion_envio: function()
        {
            this.direccion_envio_seleccionada_id = 'nueva';
            this.limpiar_formulario_direccion_envio();
        },

        cancelar_form_direccion_envio: function()
        {
            this.direccion_envio_seleccionada_id = '';
            this.limpiar_formulario_direccion_envio();
        },

        limpiar_formulario_direccion_envio: function()
        {
            this.direccion_envio_form = {
                ID: null,
                NOMBRE_DIRECCION: '',
                CALLE: '',
                NUMERO_EXTERNO: '',
                NUMERO_INTERNO: '',
                COLONIA: '',
                CALLE_1: '',
                CALLE_2: '',
                CODIGO_POSTAL: '',
                MUNICIPIO: '',
                ESTADO: '',
                REFERENCIAS: '',
                TELEFONO_CONTACTO: '',
                PREDETERMINADA: 0
            };
            this.clave_estado_envio = '';
            this.clave_municipio_envio = '';
            this.clave_colonia_envio = '';
            this.municipios_envio = [];
            this.codigos_cp_envio = [];
            this.colonias_envio = [];
            this.codigo_postal_valido_envio = true;
            this.mensaje_codigo_postal_envio = '';
            this.errores_campos_envio.CALLE = false;
            this.errores_campos_envio.NUMERO_EXTERNO = false;
            this.errores_campos_envio.COLONIA = false;
            this.errores_campos_envio.CODIGO_POSTAL = false;
            this.errores_campos_envio.ESTADO = false;
            this.errores_campos_envio.MUNICIPIO = false;
            this.errores_campos_envio.REFERENCIAS = false;
        },

        get_municipios_envio: async function()
        {
            if(!this.clave_estado_envio) 
            {
                this.municipios_envio = [];
                return;
            }
        
            let response = await axios.get(
                `${global_apiserver}/public/nodum/obtener/municipios_por_estado/?estado_seleccionado=${encodeURIComponent(this.clave_estado_envio)}`
            );
        
            if(response.data && response.data.response === "success")
            {
                this.municipios_envio = (response.data.data || []).map(municipio =>
                {
                    return {
                        clave: municipio.CLAVE,
                        nombre: municipio.DESCRIPCION
                    };
                });
            }
            else
            {
                this.municipios_envio = [];
            }
        },

        get_colonias_por_cp_envio: async function()
        {
            if(!this.direccion_envio_form.CODIGO_POSTAL || this.direccion_envio_form.CODIGO_POSTAL.length !== 5) 
            {
                this.colonias_envio = [];
                this.clave_colonia_envio = '';
                return;
            }
        
            let response = await axios.get(
                `${global_apiserver}/public/nodum/obtener/colonias_por_codigo_postal/?codigo_postal=${encodeURIComponent(this.direccion_envio_form.CODIGO_POSTAL)}`
            );
        
            if(response.data && response.data.response === "success")
            {
                this.colonias_envio = response.data.data || [];
                if(this.colonias_envio.length === 0)
                {
                    this.clave_colonia_envio = '';
                }
            }
            else
            {
                this.colonias_envio = [];
                this.clave_colonia_envio = '';
            }
        },

        get_direcciones_envio: async function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                this.direcciones_envio = [];
                return;
            }

            let response = await axios.get(
                `${global_apiserver}/public/nodum/direcciones_envio/obtener/usuario/?id_usuario=${GLOBAL_ID}`
            );

            if(response.data && response.data.response === "success")
            {
                const direcciones = response.data.data || [];
                const direcciones_unicas = [];
                const ids_vistos = new Set();
                
                direcciones.forEach(dir => {
                    if(!ids_vistos.has(dir.ID))
                    {
                        ids_vistos.add(dir.ID);
                        
                        const estado_encontrado = this.estados.find(e => e.clave === dir.CLAVE_ESTADO);
                        if(estado_encontrado)
                        {
                            dir.ESTADO = estado_encontrado.nombre;
                        }
                        
                        direcciones_unicas.push(dir);
                    }
                });
                
                this.direcciones_envio = direcciones_unicas;
            }
            else
            {
                this.direcciones_envio = [];
            }
        },

        validar_codigo_postal_envio: async function()
        {
            this.codigo_postal_valido_envio = true;
            this.mensaje_codigo_postal_envio = '';
            this.errores_campos_envio.CODIGO_POSTAL = false;
     
            const codigo = (this.direccion_envio_form.CODIGO_POSTAL || '').trim();
            const estado_clave = this.clave_estado_envio;
            const estado_nombre = this.direccion_envio_form.ESTADO;
     
            if(codigo === '')
            {
                this.errores_campos_envio.CODIGO_POSTAL = true;
                return false;
            }
     
            if(codigo.length < 3 || !estado_clave)
            {
                return true;
            }
     
            let response = await axios.get(
                `${global_apiserver}/public/nodum/filtro_codigo_postal/?q=${encodeURIComponent(codigo)}&estado=${encodeURIComponent(estado_clave)}&limit=1`
            );
     
            if(response.data && response.data.response === "success" && Array.isArray(response.data.data) && response.data.data.length > 0)
            {
                return true;
            }
     
            if(estado_nombre)
            {
                response = await axios.get(
                    `${global_apiserver}/public/nodum/filtro_codigo_postal/?q=${encodeURIComponent(codigo)}&estado=${encodeURIComponent(estado_nombre)}&limit=1`
                );
                if(response.data && response.data.response === "success" && Array.isArray(response.data.data) && response.data.data.length > 0)
                {
                    return true;
                }
            }
     
            this.codigo_postal_valido_envio = false;
            this.mensaje_codigo_postal_envio = "El código postal no pertenece al estado seleccionado.";
            this.errores_campos_envio.CODIGO_POSTAL = true;
            return false;
        },

        validar_direccion_envio: async function()
        {
            this.errores_campos_envio.CALLE = false;
            this.errores_campos_envio.NUMERO_EXTERNO = false;
            this.errores_campos_envio.COLONIA = false;
            this.errores_campos_envio.CODIGO_POSTAL = false;
            this.errores_campos_envio.ESTADO = false;
            this.errores_campos_envio.MUNICIPIO = false;
            this.errores_campos_envio.REFERENCIAS = false;

            const campos_faltantes = [];
            let hay_errores = false;

            if(!this.clave_estado_envio || this.direccion_envio_form.ESTADO === '')
            {
                campos_faltantes.push("Estado");
                this.errores_campos_envio.ESTADO = true;
                hay_errores = true;
            }

            if(!this.clave_municipio_envio || this.direccion_envio_form.MUNICIPIO === '')
            {
                campos_faltantes.push("Municipio");
                this.errores_campos_envio.MUNICIPIO = true;
                hay_errores = true;
            }

            if(!this.direccion_envio_form.CODIGO_POSTAL || this.direccion_envio_form.CODIGO_POSTAL.length !== 5)
            {
                campos_faltantes.push("Código postal (debe tener 5 dígitos)");
                this.errores_campos_envio.CODIGO_POSTAL = true;
                hay_errores = true;
            }

            if(!this.clave_colonia_envio || !this.clave_colonia_envio)
            {
                campos_faltantes.push("Colonia");
                this.errores_campos_envio.COLONIA = true;
                hay_errores = true;
            }

            if(!this.direccion_envio_form.CALLE || this.direccion_envio_form.CALLE.trim() === '')
            {
                campos_faltantes.push("Calle");
                this.errores_campos_envio.CALLE = true;
                hay_errores = true;
            }

            if(!this.direccion_envio_form.NUMERO_EXTERNO || this.direccion_envio_form.NUMERO_EXTERNO.trim() === '')
            {
                campos_faltantes.push("Número externo");
                this.errores_campos_envio.NUMERO_EXTERNO = true;
                hay_errores = true;
            }

            if(!this.direccion_envio_form.REFERENCIAS || this.direccion_envio_form.REFERENCIAS.trim() === '')
            {
                campos_faltantes.push("Referencias");
                this.errores_campos_envio.REFERENCIAS = true;
                hay_errores = true;
            }

            if(hay_errores)
            {
                this.$nextTick(() =>
                {
                    let mensaje = "Faltan los siguientes campos obligatorios:<br><ul style='text-align: left; margin-top: 10px;'>";
                    campos_faltantes.forEach(campo => {
                        mensaje += "<li>" + campo + "</li>";
                    });
                    mensaje += "</ul>";
                    global_crear_swalfire_sin_accion("Error", mensaje, "error", "Entendido");
                });
                return false;
            }

            const codigo_valido = await this.validar_codigo_postal_envio();
            if(!codigo_valido)
            {
                this.errores_campos_envio.CODIGO_POSTAL = true;
                global_crear_swalfire_sin_accion("Error", this.mensaje_codigo_postal_envio || "El código postal no coincide con el estado seleccionado", "error", "Entendido");
                return false;
            }

            return true;
        },

        guardar_direccion_envio: async function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para guardar una dirección de envío", "error", "Entendido");
                return;
            }

            if(!await this.validar_direccion_envio())
            {
                return;
            }

            const quiere_principal = this.direccion_envio_form.PREDETERMINADA == 1;
            const tiene_principal = this.direcciones_envio.some(d => d.ES_PRINCIPAL == 1 || d.PREDETERMINADA == 1);

            if(quiere_principal && tiene_principal)
            {
                const resultado = await Swal.fire({
                    title: "Dirección principal existente",
                    html: "Ya tienes una dirección principal de envío. Si agregas esta nueva dirección como principal, la anterior dejará de serlo.<br><br>¿Deseas continuar?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sí, continuar",
                    cancelButtonText: "Cancelar"
                });

                if(!resultado.isConfirmed)
                {
                    return;
                }
            }

            const estado_elegido = this.estados.find(estado => estado.clave === this.clave_estado_envio);
            const municipio_elegido = this.municipios_envio.find(municipio => municipio.clave === this.clave_municipio_envio);
            const colonia_elegida = this.colonias_envio.find(colonia => colonia.CLAVE === this.clave_colonia_envio);

            let data = {
                ID_USUARIO: parseInt(GLOBAL_ID),
                CALLE: this.direccion_envio_form.CALLE.trim(),
                NUMERO_EXTERNO: this.direccion_envio_form.NUMERO_EXTERNO.trim(),
                NUMERO_INTERNO: this.direccion_envio_form.NUMERO_INTERNO ? this.direccion_envio_form.NUMERO_INTERNO.trim() : '',
                CODIGO_POSTAL: this.direccion_envio_form.CODIGO_POSTAL.trim(),
                ESTADO: estado_elegido ? estado_elegido.nombre : this.direccion_envio_form.ESTADO,
                MUNICIPIO: municipio_elegido ? municipio_elegido.nombre : this.direccion_envio_form.MUNICIPIO,
                COLONIA: colonia_elegida ? colonia_elegida.NOMBRE_ASENTAMIENTO : this.direccion_envio_form.COLONIA.trim(),
                CLAVE_ESTADO: this.clave_estado_envio,
                CLAVE_MUNICIPIO: this.clave_municipio_envio,
                CLAVE_COLONIA: this.clave_colonia_envio,
                CALLE_1: this.direccion_envio_form.CALLE_1 ? this.direccion_envio_form.CALLE_1.trim() : '',
                CALLE_2: this.direccion_envio_form.CALLE_2 ? this.direccion_envio_form.CALLE_2.trim() : '',
                REFERENCIAS: this.direccion_envio_form.REFERENCIAS.trim(),
                INDICACIONES: this.direccion_envio_form.INDICACIONES ? this.direccion_envio_form.INDICACIONES.trim() : '',
                PREDETERMINADA: this.direccion_envio_form.PREDETERMINADA == 1 ? 1 : 0
            };

            let response = await axios.post(global_apiserver + '/public/nodum/agregar/direccion/envio/', data);

            if(response.data && response.data.response === "success")
            {
                global_crear_swalfire_sin_accion(
                    response.data.title || "Dirección guardada",
                    response.data.message || "La dirección de envío se guardó correctamente",
                    response.data.response || "success",
                    "Entendido"
                );
                await this.get_direcciones_envio();
                this.direccion_envio_seleccionada_id = '';
                this.limpiar_formulario_direccion_envio();
            }
            else
            {
                global_crear_swalfire_sin_accion(
                    response.data && response.data.title ? response.data.title : "Error",
                    response.data && response.data.message ? response.data.message : "No se pudo guardar la dirección de envío",
                    response.data && response.data.response ? response.data.response : "error",
                    "Entendido"
                );
            }
        },

        actualizar_direccion_envio: async function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para actualizar una dirección de envío", "error", "Entendido");
                return;
            }

            if(!this.direccion_envio_seleccionada_id || this.direccion_envio_seleccionada_id === '' || this.direccion_envio_seleccionada_id === 'nueva')
            {
                global_crear_swalfire_sin_accion("Error", "Debes seleccionar una dirección para actualizar", "error", "Entendido");
                return;
            }

            if(!await this.validar_direccion_envio())
            {
                return;
            }

            const quiere_principal = this.direccion_envio_form.PREDETERMINADA == 1;
            const direccion_actual = this.direcciones_envio.find(d => d.ID == this.direccion_envio_seleccionada_id);
            const es_principal_actual = direccion_actual && (direccion_actual.ES_PRINCIPAL == 1 || direccion_actual.PREDETERMINADA == 1);
            const tiene_otra_principal = this.direcciones_envio.some(d => d.ID != this.direccion_envio_seleccionada_id && (d.ES_PRINCIPAL == 1 || d.PREDETERMINADA == 1));

            if(quiere_principal && !es_principal_actual && tiene_otra_principal)
            {
                const resultado = await Swal.fire({
                    title: "Dirección principal existente",
                    html: "Ya tienes una dirección principal de envío. Si actualizas esta dirección como principal, la anterior dejará de serlo.<br><br>¿Deseas continuar?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sí, continuar",
                    cancelButtonText: "Cancelar"
                });

                if(!resultado.isConfirmed)
                {
                    return;
                }
            }

            const estado_elegido = this.estados.find(estado => estado.clave === this.clave_estado_envio);
            const municipio_elegido = this.municipios_envio.find(municipio => municipio.clave === this.clave_municipio_envio);
            const colonia_elegida = this.colonias_envio.find(colonia => colonia.CLAVE === this.clave_colonia_envio);

            let data = {
                ID: parseInt(this.direccion_envio_seleccionada_id),
                ID_USUARIO: parseInt(GLOBAL_ID),
                CALLE: this.direccion_envio_form.CALLE.trim(),
                NUMERO_EXTERNO: this.direccion_envio_form.NUMERO_EXTERNO.trim(),
                NUMERO_INTERNO: this.direccion_envio_form.NUMERO_INTERNO ? this.direccion_envio_form.NUMERO_INTERNO.trim() : '',
                CODIGO_POSTAL: this.direccion_envio_form.CODIGO_POSTAL.trim(),
                ESTADO: estado_elegido ? estado_elegido.nombre : this.direccion_envio_form.ESTADO,
                MUNICIPIO: municipio_elegido ? municipio_elegido.nombre : this.direccion_envio_form.MUNICIPIO,
                COLONIA: colonia_elegida ? colonia_elegida.NOMBRE_ASENTAMIENTO : this.direccion_envio_form.COLONIA.trim(),
                CLAVE_ESTADO: this.clave_estado_envio,
                CLAVE_MUNICIPIO: this.clave_municipio_envio,
                CLAVE_COLONIA: this.clave_colonia_envio,
                CALLE_1: this.direccion_envio_form.CALLE_1 ? this.direccion_envio_form.CALLE_1.trim() : '',
                CALLE_2: this.direccion_envio_form.CALLE_2 ? this.direccion_envio_form.CALLE_2.trim() : '',
                REFERENCIAS: this.direccion_envio_form.REFERENCIAS.trim(),
                INDICACIONES: this.direccion_envio_form.INDICACIONES ? this.direccion_envio_form.INDICACIONES.trim() : '',
                PREDETERMINADA: this.direccion_envio_form.PREDETERMINADA == 1 ? 1 : 0
            };

            let response = await axios.put(global_apiserver + '/public/nodum/direcciones_envio/actualizar/usuario/', data);

            if(response.data && response.data.response === "success")
            {
                global_crear_swalfire_sin_accion(
                    response.data.title || "Dirección actualizada",
                    response.data.message || "La dirección de envío se actualizó correctamente",
                    response.data.response || "success",
                    "Entendido"
                );
                
                const id_seleccionado = this.direccion_envio_seleccionada_id;
                await this.get_direcciones_envio();
                
                if(id_seleccionado && id_seleccionado !== 'nueva' && id_seleccionado !== '')
                {
                    this.direccion_envio_seleccionada_id = id_seleccionado;
                    await this.cargar_direccion_envio_seleccionada();
                }
            }
            else
            {
                global_crear_swalfire_sin_accion(
                    response.data && response.data.title ? response.data.title : "Error",
                    response.data && response.data.message ? response.data.message : "No se pudo actualizar la dirección de envío",
                    response.data && response.data.response ? response.data.response : "error",
                    "Entendido"
                );
            }
        },

        eliminar_direccion_envio: function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0')
            {
                global_crear_swalfire_sin_accion("Error", "Debes iniciar sesión para eliminar una dirección de envío", "error", "Entendido");
                return;
            }
            
            if(!this.direccion_envio_seleccionada_id || this.direccion_envio_seleccionada_id === '' || this.direccion_envio_seleccionada_id === 'nueva')
            {
                global_crear_swalfire_sin_accion(
                    "Error",
                    "No se puede eliminar una dirección que no está guardada",
                    "error",
                    "Entendido"
                );
                return;
            }
            
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    let response = await axios.put(global_apiserver + '/public/nodum/direcciones_envio/archivar/usuario/',
                        {
                            id_usuario: GLOBAL_ID,
                            id_direccion: this.direccion_envio_form.ID
                        }
                    );
                    
                    if(response.data)
                    {
                        global_crear_swalfire_sin_accion(
                            response.data.title || "Eliminado",
                            response.data.message || "La dirección de envío se eliminó correctamente",
                            response.data.response || "success",
                            "Entendido"
                        );
 
                        if(response.data.response === 'success')
                        {
                            await this.get_direcciones_envio();
                            this.direccion_envio_seleccionada_id = '';
                            this.limpiar_formulario_direccion_envio();
                        }
                    }
                }
            });
        },

        buscar_cp_envio: async function(prefijo)
        {
            const estado_clave = this.clave_estado_envio || '';
            let response = await axios.get(`${global_apiserver}/public/nodum/filtro_codigo_postal/`, {
                params:
                {
                    q: prefijo,
                    estado: estado_clave
                }
            });

            if(response.data && response.data.response === 'success')
            {
                this.codigos_cp_envio = response.data.data || [];
                const cp_5 = (this.direccion_envio_form.CODIGO_POSTAL || '').slice(0, 5);
                if(cp_5.length === 5)
                {
                    const hit = this.codigos_cp_envio.find(item => String(item.CLAVE).padStart(5, '0') === cp_5);
                    if(hit)
                    {
                        const estado = this.estados.find(e => e.clave === hit.ESTADO);
                        if(estado && this.clave_estado_envio !== estado.clave)
                        {
                            this.clave_estado_envio = estado.clave;
                        }
                    }
                }
            }
            else
            {
                this.codigos_cp_envio = [];
            }
        },

        validar_codigo_postal: async function()
        {
            this.codigo_postal_valido = true;
            this.mensaje_codigo_postal = '';
            this.errores_campos.CODIGO_POSTAL = false;
     
            const codigo = (this.direccion_form.CODIGO_POSTAL || '').trim();
            const estado_clave = this.clave_estado;
            const estado_nombre = this.direccion_form.ESTADO;
     
            if(codigo === '')
            {
                this.errores_campos.CODIGO_POSTAL = true;
                return false;
            }
     
            if(codigo.length < 3 || !estado_clave)
            {
                return true;
            }
     
            let response = await axios.get(
                `${global_apiserver}/public/nodum/filtro_codigo_postal/?q=${encodeURIComponent(codigo)}&estado=${encodeURIComponent(estado_clave)}&limit=1`
            );
     
            if(response.data && response.data.response === "success" && Array.isArray(response.data.data) && response.data.data.length > 0)
            {
                return true;
            }
     
            if(estado_nombre)
            {
                response = await axios.get(
                    `${global_apiserver}/public/nodum/filtro_codigo_postal/?q=${encodeURIComponent(codigo)}&estado=${encodeURIComponent(estado_nombre)}&limit=1`
                );
                if(response.data && response.data.response === "success" && Array.isArray(response.data.data) && response.data.data.length > 0)
                {
                    return true;
                }
            }
     
            this.codigo_postal_valido = false;
            this.mensaje_codigo_postal = "El código postal no pertenece al estado seleccionado.";
            this.errores_campos.CODIGO_POSTAL = true;
            return false;
        },

        buscar_cp_facturacion: async function(prefijo)
        {
            this.cp_loading = true;

            const estado_clave = this.clave_estado || '';
            let response = await axios.get(`${global_apiserver}/public/nodum/filtro_codigo_postal/`, {
                params:
                {
                    q: prefijo,
                    estado: estado_clave
                }
            });

            if(response.data && response.data.response === 'success')
            {
                this.codigos_cp = response.data.data || [];
                const cp_5 = (this.direccion_form.CODIGO_POSTAL || '').slice(0, 5);
                if(cp_5.length === 5)
                {
                    const hit = this.codigos_cp.find(item => String(item.CLAVE).padStart(5, '0') === cp_5);
                    if(hit)
                    {
                        const estado = this.estados.find(e => e.clave === hit.ESTADO);
                        if(estado && this.clave_estado !== estado.clave)
                        {
                            this.clave_estado = estado.clave;
                        }
                    }
                }
                this.codigo_postal_valido = this.codigos_cp.some(item =>
                    String(item.CLAVE).padStart(5, '0') === (this.direccion_form.CODIGO_POSTAL || '').slice(0,5)
                );
                this.mensaje_codigo_postal = this.codigo_postal_valido ? '' : 'El código postal no pertenece al estado seleccionado.';
            }
            else
            {
                this.codigos_cp = [];
            }

            const cp_5 = (this.direccion_form.CODIGO_POSTAL || '').slice(0, 5);
            if(cp_5.length === 5)
            {
                const coincide = this.codigos_cp.some(item =>
                    String(item.CLAVE).padStart(5, '0') === cp_5 && (!estado_clave || item.ESTADO === estado_clave)
                );
                if(!coincide)
                {
                    const response = await axios.get(`${global_apiserver}/public/nodum/filtro_codigo_postal/`, {
                        params:
                        {
                            q: prefijo,
                            estado: ''
                        }
                    });
                    this.codigos_cp_all = (response.data && response.data.response === 'success') ? response.data.data : [];
                    const encontrar_codigo = this.codigos_cp_all.find(item => String(item.CLAVE).padStart(5, '0') === cp_5);
                    if(encontrar_codigo)
                    {
                        const estado_correcto = this.estados.find(e => e.clave === encontrar_codigo.ESTADO);
                        if(estado_correcto && !this.clave_estado)
                        {
                            this.clave_estado = estado_correcto.clave;
                        }
                        if(estado_correcto && this.clave_estado && this.clave_estado !== estado_correcto.clave)
                        {
                            this.codigo_postal_valido = false;
                            this.mensaje_codigo_postal = `El código postal pertenece a ${estado_correcto.nombre}.`;
                        }
                    }
                }
            }

            this.cp_loading = false;
        },

        validar_campo_rfc: function()
        {
            if(this.direccion_form.RFC === '')
            {
                this.errores_campos.RFC = true;
            }
            else
            {
                const rfc_formato = /^([A-Z&Ñ]{3}[0-9]{6}[A-Z0-9]{3}|[A-Z&Ñ]{4}[0-9]{6}[A-Z0-9]{3})$/;
                if(!rfc_formato.test(this.direccion_form.RFC))
                {
                    this.errores_campos.RFC = true;
                }
                else
                {
                    this.errores_campos.RFC = false;
                }
            }
        },

        validar_campo_calle: function()
        {
            this.errores_campos.CALLE = this.direccion_form.CALLE === '';
        },

        validar_campo_numero_externo: function()
        {
            this.errores_campos.NUMERO_EXTERNO = this.direccion_form.NUMERO_EXTERNO === '';
        },

        validar_campo_colonia: function()
        {
            this.errores_campos.COLONIA = this.clave_colonia === '' || !this.clave_colonia;
        },

        validar_campo_estado: function()
        {
            this.errores_campos.ESTADO = this.clave_estado === '' || this.direccion_form.ESTADO === '';
        },

        validar_campo_municipio: function()
        {
            this.errores_campos.MUNICIPIO = this.clave_municipio === '' || this.direccion_form.MUNICIPIO === '';
        },

        validar_campo_codigo_postal: function()
        {
            if(this.direccion_form.CODIGO_POSTAL === '')
            {
                this.errores_campos.CODIGO_POSTAL = true;
            }
            else
            {
                this.validar_codigo_postal();
            }
        },

        validar_campo_estado_envio: function()
        {
            this.errores_campos_envio.ESTADO = this.clave_estado_envio === '' || this.direccion_envio_form.ESTADO === '';
        },

        validar_campo_municipio_envio: function()
        {
            this.errores_campos_envio.MUNICIPIO = this.clave_municipio_envio === '' || this.direccion_envio_form.MUNICIPIO === '';
        },

        validar_campo_colonia_envio: function()
        {
            this.errores_campos_envio.COLONIA = this.clave_colonia_envio === '' || !this.clave_colonia_envio;
        },

        validar_campo_codigo_postal_envio: function()
        {
            if(this.direccion_envio_form.CODIGO_POSTAL === '')
            {
                this.errores_campos_envio.CODIGO_POSTAL = true;
            }
            else
            {
                this.validar_codigo_postal_envio();
            }
        },

        validar_campo_calle_envio: function()
        {
            this.errores_campos_envio.CALLE = this.direccion_envio_form.CALLE === '';
        },

        validar_campo_numero_externo_envio: function()
        {
            this.errores_campos_envio.NUMERO_EXTERNO = this.direccion_envio_form.NUMERO_EXTERNO === '';
        },

        validar_campo_referencias_envio: function()
        {
            this.errores_campos_envio.REFERENCIAS = this.direccion_envio_form.REFERENCIAS === '';
        },
    }
});

var appModalVerPedido = new Vue({
    el: '#modalverpedido',
    data: {
        id_pedido: "",
        pedido_productos: [],
        pedido_detalle: []
    },
    mounted: function()
    {
    },
    methods: {
        global_numero_a_moneda_mxn: function(_valor_numerico)
        {
            return global_numero_a_moneda_mxn(_valor_numerico);
        },

        get_info_pedido: async function()
        {
            if(!this.id_pedido) return;
            
            let response = await axios.get(global_apiserver + '/public/nodum/ventas/info/pedidos/?id_pedido=' + this.id_pedido);
            if(response.data && response.data.response == "success" && response.data.data)
            {
                this.pedido_productos = response.data.data.PRODUCTOS || [];
                this.pedido_detalle = response.data.data.DETALLE || {};
                
                if(this.pedido_detalle.CUPON && this.pedido_detalle.CUPON !== null && this.pedido_detalle.CUPON !== '')
                {
                    let subtotal = parseFloat(this.pedido_detalle.SUBTOTAL) || 0;
                    let costo_envio = parseFloat(this.pedido_detalle.COSTO_ENVIO) || 0;
                    let total_antes_descuento = subtotal + costo_envio;
                    
                    let descuento_cupon = 0;
                    let valor_cupon_original = parseFloat(this.pedido_detalle.VALOR_CUPON) || 0;
                    let maximo_descuento = parseFloat(this.pedido_detalle.MAXIMO_DESCUENTO) || 0;
                    
                    if(this.pedido_detalle.TIPO_CUPON === 'Porcentaje')
                    {
                        descuento_cupon = total_antes_descuento * (valor_cupon_original / 100);
                        if(maximo_descuento > 0)
                        {
                            if(descuento_cupon > maximo_descuento)
                            {
                                descuento_cupon = maximo_descuento;
                            }
                        }
                    }
                    else if(this.pedido_detalle.TIPO_CUPON === 'Cantidad')
                    {
                        descuento_cupon = valor_cupon_original;
                        if(maximo_descuento > 0)
                        {
                            if(descuento_cupon > maximo_descuento)
                            {
                                descuento_cupon = maximo_descuento;
                            }
                        }
                    }
                    
                    if(descuento_cupon > total_antes_descuento)
                    {
                        descuento_cupon = total_antes_descuento;
                    }
                    
                    this.pedido_detalle.DESCUENTO_CUPON = descuento_cupon;
                    this.pedido_detalle.TOTAL = total_antes_descuento - descuento_cupon;
                    
                    if(this.pedido_detalle.TOTAL < 0)
                    {
                        this.pedido_detalle.TOTAL = 0;
                    }
                }
                
                this.mostrar_modal();
            }
            else
            {
                Swal.fire({
                    title: "Advertencia",
                    html: "No se encontraron detalles del pedido",
                    icon: 'warning',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
            }
        },

        mostrar_modal: function()
        {
            document.getElementById('modalverpedido').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        },

        cerrar_modal: function()
        {
            document.getElementById('modalverpedido').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
});
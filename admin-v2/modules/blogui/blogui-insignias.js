axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-insignias',
    data: {
        solicitudes: [],
        verificados: [],
        cargando: false,
        registros_pagina: 10,
        procesando_id: null,
        tab_activo: "solicitudes",
        paginacion:
        {
            solicitudes: { pagina_actual: 1, total_de_paginas: 0, total_de_registros: 0 },
            verificados: { pagina_actual: 1, total_de_paginas: 0, total_de_registros: 0 }
        }
    },
    computed:
    {
        listado_actual: function()
        {
            return this.tab_activo === "verificados" ? this.verificados : this.solicitudes;
        },
        pagina_actual_tab: function()
        {
            const paginacion_tab = this.paginacion[this.tab_activo] || {};
            return paginacion_tab.pagina_actual || 1;
        },
        total_de_paginas_tab: function()
        {
            const paginacion_tab = this.paginacion[this.tab_activo] || {};
            return paginacion_tab.total_de_paginas || 0;
        },
        total_de_registros_tab: function()
        {
            const paginacion_tab = this.paginacion[this.tab_activo] || {};
            return paginacion_tab.total_de_registros || 0;
        }
    },
    mounted: async function()
    {
        this.establecer_tab_inicial();
        this.actualizar_parametro_tab();
        await this.obtener_listado_actual();
    },
    methods:
    {
        obtener_listado_actual: async function()
        {
            if(this.tab_activo === "verificados")
            {
                await this.obtener_verificados();
            }
            else
            {
                await this.obtener_solicitudes();
            }
        },

        obtener_solicitudes: async function()
        {
            const self = this;
            self.cargando = true;
            const pagina = self.paginacion.solicitudes.pagina_actual;
            await axios.get(GLOBAL_APISERVER.replace(/\/+$/,'') + `/private/custom-blogui/insignias/pendientes/?pagina=${pagina}&registros_pagina=${self.registros_pagina}`).then(function(response)
            {
                if(response.data.response == "success")
                {
                    const data = response.data.data || {};
                    const pagination = data.pagination || {};
                    self.solicitudes = data.items || [];
                    self.paginacion.solicitudes.total_de_registros = pagination.total_de_registros ? parseInt(pagination.total_de_registros) : 0;
                    self.paginacion.solicitudes.total_de_paginas = pagination.total_de_paginas ? parseInt(pagination.total_de_paginas) : 0;
                    self.paginacion.solicitudes.pagina_actual = pagination.pagina_actual ? parseInt(pagination.pagina_actual) : self.paginacion.solicitudes.pagina_actual;
                }
                else
                {
                    toastr.error(response.data.message, response.data.title);
                }
                self.cargando = false;
            }).catch(function(error)
            {
                console.log("GET insignias pendientes error:", error);
                const msg = error.response && error.response.data && error.response.data.message ? error.response.data.message : (error.message || "No se pudo obtener la información");
                const dbg = error.response && error.response.data && error.response.data.debug ? error.response.data.debug : "";
                const full = dbg ? msg + " <br>" + dbg : msg;
                toastr.error(full, "Error");
                self.cargando = false;
            });
        },

        obtener_verificados: async function()
        {
            const self = this;
            self.cargando = true;
            const pagina = self.paginacion.verificados.pagina_actual;
            await axios.get(GLOBAL_APISERVER.replace(/\/+$/,'') + `/private/custom-blogui/insignias/verificados/?pagina=${pagina}&registros_pagina=${self.registros_pagina}`).then(function(response)
            {
                if(response.data.response == "success")
                {
                    const data = response.data.data || {};
                    const pagination = data.pagination || {};
                    self.verificados = data.items || [];
                    self.paginacion.verificados.total_de_registros = pagination.total_de_registros ? parseInt(pagination.total_de_registros) : 0;
                    self.paginacion.verificados.total_de_paginas = pagination.total_de_paginas ? parseInt(pagination.total_de_paginas) : 0;
                    self.paginacion.verificados.pagina_actual = pagination.pagina_actual ? parseInt(pagination.pagina_actual) : self.paginacion.verificados.pagina_actual;
                }
                else
                {
                    toastr.error(response.data.message, response.data.title);
                }
                self.cargando = false;
            }).catch(function(error)
            {
                console.log("GET insignias verificados error:", error);
                const msg = error.response && error.response.data && error.response.data.message ? error.response.data.message : (error.message || "No se pudo obtener la información");
                const dbg = error.response && error.response.data && error.response.data.debug ? error.response.data.debug : "";
                const full = dbg ? msg + " <br>" + dbg : msg;
                toastr.error(full, "Error");
                self.cargando = false;
            });
        },

        mover_pagina: async function(pagina)
        {
            const tab = this.tab_activo;
            const paginacion_tab = this.paginacion[tab] || {};

            if(pagina < 1 || (paginacion_tab.total_de_paginas && pagina > paginacion_tab.total_de_paginas))
            {
                return;
            }
            this.paginacion[tab].pagina_actual = pagina;
            await this.obtener_listado_actual();
        },

        cambiar_tab: async function(tab)
        {
            if(tab !== "solicitudes" && tab !== "verificados")
            {
                return;
            }

            this.tab_activo = tab;
            this.actualizar_parametro_tab();
            await this.obtener_listado_actual();
        },

        actualizar_parametro_tab: function()
        {
            const params = new URLSearchParams(window.location.search);
            params.set("tab", this.tab_activo);
            const nueva_url = window.location.pathname + "?" + params.toString();
            window.history.replaceState(null, "", nueva_url);
        },

        confirmar_aceptar: function(id_usuario)
        {
            const self = this;
            Swal.fire(
            {
                title: "¿Aceptar solicitud?",
                html: "La insignia de verificación se activará para este usuario.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Aceptar",
                cancelButtonText: "Cancelar"
            }).then(function(result)
            {
                if(result.isConfirmed)
                {
                    self.ejecutar_cambio_insignia(id_usuario, "aceptar");
                }
            });
        },

        confirmar_quitar: function(id_usuario)
        {
            const self = this;
            Swal.fire(
            {
                title: "¿Quitar insignia?",
                html: "El usuario dejará de mostrarse como verificado.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Quitar insignia",
                cancelButtonText: "Cancelar"
            }).then(function(result)
            {
                if(result.isConfirmed)
                {
                    self.ejecutar_cambio_insignia(id_usuario, "quitar");
                }
            });
        },

        confirmar_rechazar: function(id_usuario)
        {
            const self = this;
            Swal.fire(
            {
                title: "¿Rechazar solicitud?",
                html: "El usuario deberá volver a solicitar la insignia si cumple los requisitos.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Rechazar",
                cancelButtonText: "Cancelar"
            }).then(function(result)
            {
                if(result.isConfirmed)
                {
                    self.ejecutar_cambio_insignia(id_usuario, "rechazar");
                }
            });
        },

        ejecutar_cambio_insignia: async function(id_usuario, accion)
        {
            const self = this;

            if(self.procesando_id)
            {
                return;
            }

            self.procesando_id = id_usuario;
            let endpoint = "/private/custom-blogui/insignias/aceptar/";

            if(accion === "rechazar")
            {
                endpoint = "/private/custom-blogui/insignias/rechazar/";
            }
            else if(accion === "quitar")
            {
                endpoint = "/private/custom-blogui/insignias/quitar/";
            }

            await axios.put(GLOBAL_APISERVER + endpoint, {ID_USUARIO: id_usuario}, {headers: {"Content-Type": "application/json"}}).then(async function(response)
            {
                if(response.data.response == "success")
                {
                    toastr.success(response.data.message, response.data.title);
                    await self.obtener_listado_actual();
                }
                else
                {
                    const mensaje_error = response.data.debug ? response.data.message + " <br>" + response.data.debug : response.data.message;
                    toastr.error(mensaje_error, response.data.title);
                }
                self.procesando_id = null;
            }).catch(function(error)
            {
                const message = error.response && error.response.data && error.response.data.message ? error.response.data.message : "No se pudo actualizar la solicitud";
                const debug = error.response && error.response.data && error.response.data.debug ? error.response.data.debug : "";
                const full_message = debug ? message + " <br>" + debug : message;
                toastr.error(full_message, "Error");
                self.procesando_id = null;
            });
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha)
            {
                return "—";
            }
            const fecha_objeto = new Date(fecha);
            if(isNaN(fecha_objeto.getTime()))
            {
                return "—";
            }
            const dia = ("0" + fecha_objeto.getDate()).slice(-2);
            const mes = ("0" + (fecha_objeto.getMonth() + 1)).slice(-2);
            const anio = fecha_objeto.getFullYear();
            return dia + "/" + mes + "/" + anio;
        },

        fecha_registro: function(item)
        {
            if(!item)
            {
                return null;
            }
            if(this.tab_activo === "verificados")
            {
                return item.FECHA_VERIFICACION || item.FECHA_SOLICITUD || item.FECHA_ACTUALIZACION;
            }
            return item.FECHA_SOLICITUD || item.FECHA_ACTUALIZACION || item.FECHA_VERIFICACION;
        },

        establecer_tab_inicial: function()
        {
            const params = new URLSearchParams(window.location.search);
            const tab_param = params.get("tab");
            if(tab_param === "verificados")
            {
                this.tab_activo = "verificados";
            }
        }
    }
});

axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        predios_asignados: [],
        predios_no_asignados: [],
        total_registros: 0,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        paginas_totales: 1,
        vista_actual: 'domicilios',
        paseos: [],
        tipos_predio: [],
        filtro_paseo: '',
        filtro_tipo_predio: '',
        busqueda: '',
        paseos_sin_asignar: [],
        domicilios_paseo: [],
        todos_seleccionados: false,
        obj_domicilio:
        {
            PASEO: '',
            TIPO_PREDIO: '',
            IDS_DOMICILIOS: [],
        },
        obj_domicilio_editar:
        {
            ID: null,
            PASEO: '',
            TIPO_PREDIO: '',
            NUMERO_PREDIO: '',
            SECCION: '',
            OBSERVACIONES: '',
        },
        obj_predio:
        {
            CLAVE: '',
            NOMBRE: '',
            DESCRIPCION: '',
            ACTIVO: true,
        },
        obj_predio_editar:
        {
            ID: null,
            CLAVE: '',
            NOMBRE: '',
            DESCRIPCION: '',
            ES_ACTIVO: true,
        },
    },
    watch:
    {
        'obj_domicilio.IDS_DOMICILIOS': function()
        {
            this.verificar_todos_seleccionados();
        }
    },

    computed:
    {
        tipos_predio_activos: function()
        {
            return this.tipos_predio.filter(tipo => tipo.ES_ACTIVO == 1);
        }
    },

    mounted: function()
    {
        this.obtener_paseos();
        this.obtener_tipos_predio();
        this.get_all_predios_asignados();
    },

    methods:
    {
        cambiar_cantidad_registros()
        {
            this.pagina_actual = 1;
            this.get_all_predios_asignados();
        },

        cambiar_vista(vista)
        {
            this.vista_actual = vista;
            this.pagina_actual = 1;
            this.filtro_paseo = '';
            this.filtro_tipo_predio = '';
            this.busqueda = '';
            if(vista === 'domicilios')
            {
                this.get_all_predios_asignados();
            }
            else if(vista === 'tipos_predio')
            {
                this.obtener_tipos_predio();
            }
        },

        async get_all_predios_asignados()
        {
            let url = GLOBAL_APISERVER + '/private/domtech/get_all_predios_asignados/';
            let params = [];
            params.push(`pagina=${this.pagina_actual}`);
            params.push(`limite=${this.cantidad_registros_elegida}`);
            if(this.filtro_paseo)
            {
                params.push(`paseo=${encodeURIComponent(this.filtro_paseo)}`);
            }
            if(this.filtro_tipo_predio)
            {
                params.push(`id_tipo_predio=${this.filtro_tipo_predio}`);
            }
            if(this.busqueda && this.busqueda.trim() !== '')
            {
                params.push(`busqueda=${encodeURIComponent(this.busqueda.trim())}`);
            }
            if(params.length > 0)
            {
                url += '?' + params.join('&');
            }
            let response = await axios.get(url);
            if(response.data.response === "success")
            {
                this.predios_asignados = response.data.data || [];
                this.total_registros = response.data.total || 0;
                this.paginas_totales = response.data.paginas || 1;
            }
        },

        buscar()
        {
            this.pagina_actual = 1;
            this.get_all_predios_asignados();
        },

        async get_all_predios_no_asignados()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_all_predios_no_asignados');
            if(response.data.response === "success")
            {
                this.predios_no_asignados = response.data.data || [];
            }
        },

        aplicar_filtros()
        {
            this.pagina_actual = 1;
            this.get_all_predios_asignados();
        },

        limpiar_filtros()
        {
            this.filtro_paseo = '';
            this.filtro_tipo_predio = '';
            this.busqueda = '';
            this.pagina_actual = 1;
            this.get_all_predios_asignados();
        },

        async obtener_paseos()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/obtener_paseos/');
            if(response.data.response === "success")
            {
                this.paseos = response.data.data || [];
            }
        },

        async obtener_tipos_predio()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_all_tipos_predio/');
            if(response.data.response === "success")
            {
                this.tipos_predio = response.data.data || [];
            }
        },

        async mover_pagina(pagina)
        {
            if(pagina >= 1 && pagina <= this.paginas_totales)
            {
                this.pagina_actual = pagina;
                if(this.vista_actual === 'domicilios')
                {
                    await this.get_all_predios_asignados();
                }
                else if(this.vista_actual === 'tipos_predio')
                {
                    this.obtener_tipos_predio();
                }
            }
        },

        async show_modal_asignar_tipo_predio()
        {
            this.obj_domicilio = {
                PASEO: '',
                TIPO_PREDIO: '',
                IDS_DOMICILIOS: [],
            };
            this.domicilios_paseo = [];
            this.todos_seleccionados = false;
            await this.obtener_paseos_sin_asignar();
            $('#modal-insertar-domicilio').modal('show');
        },

        async obtener_paseos_sin_asignar()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_paseos_con_domicilios_sin_asignar/');
            if(response.data.response === "success")
            {
                this.paseos_sin_asignar = response.data.data || [];
            }
        },

        async cargar_domicilios_paseo()
        {
            if(!this.obj_domicilio.PASEO)
            {
                this.domicilios_paseo = [];
                this.obj_domicilio.IDS_DOMICILIOS = [];
                this.todos_seleccionados = false;
                return;
            }
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_domicilios_sin_asignar_por_paseo/?paseo=' + encodeURIComponent(this.obj_domicilio.PASEO));
            if(response.data.response === "success")
            {
                this.domicilios_paseo = response.data.data || [];
                this.obj_domicilio.IDS_DOMICILIOS = [];
                this.todos_seleccionados = false;
            }
        },

        toggle_domicilio(id)
        {
            const index = this.obj_domicilio.IDS_DOMICILIOS.indexOf(id);
            if(index > -1)
            {
                this.obj_domicilio.IDS_DOMICILIOS.splice(index, 1);
            }
            else
            {
                this.obj_domicilio.IDS_DOMICILIOS.push(id);
            }
            this.verificar_todos_seleccionados();
        },

        seleccionar_todos_domicilios()
        {
            this.$nextTick(() =>
            {
                if(this.todos_seleccionados)
                {
                    this.obj_domicilio.IDS_DOMICILIOS = this.domicilios_paseo.map(d => d.ID);
                }
                else
                {
                    this.obj_domicilio.IDS_DOMICILIOS = [];
                }
            });
        },

        verificar_todos_seleccionados()
        {
            if(this.domicilios_paseo.length === 0)
            {
                this.todos_seleccionados = false;
                return;
            }
            this.todos_seleccionados = this.obj_domicilio.IDS_DOMICILIOS.length === this.domicilios_paseo.length;
        },

        async show_modal_editar_domicilio(id)
        {
            const domicilio = this.predios_asignados.find(p => p.ID === id);
            if(domicilio)
            {
                this.obj_domicilio_editar = {
                    ID: domicilio.ID,
                    PASEO: domicilio.PASEO || '',
                    NUMERO_PREDIO: domicilio.NUMERO_DE_PREDIO || domicilio.NUMERO_PREDIO || '',
                    TIPO_PREDIO: domicilio.ID_TIPO_PREDIO || domicilio.TIPO_PREDIO || '',
                    SECCION: domicilio.SECCION || '',
                    OBSERVACIONES: domicilio.OBSERVACIONES || '',
                };
                $('#modal-editar-domicilio').modal('show');
            }
        },

        async guardar_domicilio()
        {
            if(!this.obj_domicilio.PASEO)
            {
                toastr.error("El campo Paseo es obligatorio");
                return;
            }
            if(!this.obj_domicilio.IDS_DOMICILIOS || this.obj_domicilio.IDS_DOMICILIOS.length === 0)
            {
                toastr.error("Debe seleccionar al menos un domicilio");
                return;
            }
            if(!this.obj_domicilio.TIPO_PREDIO)
            {
                toastr.error("El campo Tipo de predio es obligatorio");
                return;
            }
            let datos = {
                ID_TIPO_PREDIO: this.obj_domicilio.TIPO_PREDIO,
                IDS_DOMICILIOS: this.obj_domicilio.IDS_DOMICILIOS
            };
            let response = await axios.post(GLOBAL_APISERVER + '/private/domtech/asignar_tipo_predio_domicilios/', datos);
            if(response.data.response === "success")
            {
                toastr.success(response.data.message || "Tipo de predio asignado correctamente");
                $('#modal-insertar-domicilio').modal('hide');
                await this.get_all_predios_asignados();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo asignar el tipo de predio");
            }
        },

        async actualizar_domicilio()
        {
            if(!this.obj_domicilio_editar.PASEO || this.obj_domicilio_editar.PASEO.trim() === "")
            {
                toastr.error("El campo Paseo es obligatorio");
                return;
            }
            if(!this.obj_domicilio_editar.NUMERO_PREDIO || this.obj_domicilio_editar.NUMERO_PREDIO.trim() === "")
            {
                toastr.error("El campo Número de predio es obligatorio");
                return;
            }
            if(!this.obj_domicilio_editar.TIPO_PREDIO)
            {
                toastr.error("El campo Tipo de predio es obligatorio");
                return;
            }
            if(!this.obj_domicilio_editar.SECCION || this.obj_domicilio_editar.SECCION.trim() === "")
            {
                toastr.error("El campo Sección es obligatorio");
                return;
            }
            if(!this.obj_domicilio_editar.OBSERVACIONES || this.obj_domicilio_editar.OBSERVACIONES.trim() === "")
            {
                toastr.error("El campo Observaciones es obligatorio");
                return;
            }
            let datos = {
                ID: this.obj_domicilio_editar.ID,
                PASEO: this.obj_domicilio_editar.PASEO.trim(),
                NUMERO_DE_PREDIO: this.obj_domicilio_editar.NUMERO_PREDIO.trim(),
                ID_TIPO_PREDIO: this.obj_domicilio_editar.TIPO_PREDIO,
                SECCION: this.obj_domicilio_editar.SECCION.trim(),
                OBSERVACIONES: this.obj_domicilio_editar.OBSERVACIONES.trim()
            };
            let response = await axios.put(GLOBAL_APISERVER + '/private/domtech/update_domicilio/', datos);
            if(response.data.response === "success")
            {
                toastr.success("Domicilio actualizado correctamente");
                $('#modal-editar-domicilio').modal('hide');
                await this.get_all_predios_asignados();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo actualizar el domicilio");
            }
        },

        show_modal_insertar_predio()
        {
            this.obj_predio = {
                CLAVE: '',
                NOMBRE: '',
                DESCRIPCION: '',
                ACTIVO: true,
            };
            $('#modal-insertar-predio').modal('show');
        },

        async show_modal_editar_predio(id)
        {
            const predio = this.tipos_predio.find(p => p.ID === id);
            if(predio)
            {
                this.obj_predio_editar = {
                    ID: predio.ID,
                    CLAVE: predio.CLAVE || '',
                    NOMBRE: predio.NOMBRE || '',
                    DESCRIPCION: predio.DESCRIPCION || '',
                    ES_ACTIVO: predio.ES_ACTIVO == 1,
                };
                $('#modal-editar-predio').modal('show');
            }
        },

        async guardar_predio()
        {
            if(!this.obj_predio.NOMBRE)
            {
                toastr.error("El campo Nombre es obligatorios");
                return;
            }
            let response = await axios.post(GLOBAL_APISERVER + '/private/domtech/insert_tipo_predio/', this.obj_predio);
            if(response.data.response === "success")
            {
                toastr.success("Predio guardado correctamente");
                $('#modal-insertar-predio').modal('hide');
                await this.obtener_tipos_predio();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo guardar el predio");
            }
        },

        async actualizar_predio()
        {
            if(!this.obj_predio_editar.NOMBRE)
            {
                toastr.error("El campo Nombre es obligatorio");
                return;
            }
            let response = await axios.put(GLOBAL_APISERVER + "/private/domtech/update_tipo_predio/", this.obj_predio_editar);
            if(response.data.response === "success")
            {
                toastr.success("Predio actualizado correctamente");
                $('#modal-editar-predio').modal('hide');
                await this.obtener_tipos_predio();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo actualizar el predio");
            }
        },

        show_modal_editar(id)
        {
            if(this.vista_actual === 'domicilios')
            {
                this.show_modal_editar_domicilio(id);
            }
            else if(this.vista_actual === 'tipos_predio')
            {
                this.show_modal_editar_predio(id);
            }
        },

        eliminar_domicilio(id)
        {
            const domicilio = this.predios_asignados.find(p => p.ID === id);
            Swal.fire(
            {
                title: "¿Estás seguro?",
                html: `Se eliminará el domicilio <strong>${domicilio ? domicilio.PASEO + ' - ' + (domicilio.NUMERO_DE_PREDIO || domicilio.NUMERO_PREDIO) : ''}</strong><br><br>Esta acción también eliminará todas las relaciones de habitantes y etiquetas asociadas a este domicilio.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.confirmar_eliminacion_domicilio(id);
                }
            });
        },

        async confirmar_eliminacion_domicilio(id)
        {
            let endpoint = '/private/domtech/delete_domicilio/?id=' + id;
            let response = await axios.delete(GLOBAL_APISERVER + endpoint);
            if(response.data.response === "success")
            {
                toastr.success("Domicilio eliminado correctamente");
                await this.get_all_predios_asignados();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo eliminar el domicilio");
            }
        },

        eliminar_registro(id)
        {
            Swal.fire(
            {
                title: "¿Estás seguro?",
                html: "Se eliminará el tipo de predio seleccionado",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    this.confirmar_eliminacion(id);
                }
            });
        },

        async confirmar_eliminacion(id)
        {
            let endpoint = '/private/domtech/delete_tipo_predio/?id=' + id;
            let response = await axios.delete(GLOBAL_APISERVER + endpoint);
            if(response.data.response === "success")
            {
                toastr.success("Tipo de predio eliminado correctamente");
                await this.obtener_tipos_predio();
            }
            else
            {
                toastr.error(response.data.message || "No se pudo eliminar el tipo de predio");
            }
        },
    }
});

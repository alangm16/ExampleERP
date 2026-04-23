axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

Vue.directive('select2-appSubheader', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appSubheader.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSubheader.$forceUpdate();
        });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: 
    {
        busqueda: "",
        total_de_resultados: "",
        filtros_activos: false,
    },

    mounted: function () {},

    methods: 
    {
        ejecutar_busqueda: async function () 
        {
            app.busqueda = this.busqueda;
            app.bloquear_elemento('body', '#000000', 0.2, null, null);
            await app.cambiar_cantidad_registros();
            app.desbloquear_elemento('body');
            await app.obtener_carruseles();
        },

        limpiar_filtros: function () 
        {
            this.filtros_activos = false;
            app.bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio_carrusel().then(() => 
            {
                app.desbloquear_elemento('body');
            });
        },

        show_modal_insertar: function () 
        {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";
            $("#modal-titulo").html('Nuevo carrusel');
            $("#modal-carrusel").modal('show');
        }
    }
});

var app = new Vue({
    el: '#vue-app',
    data: 
    {
        lista_carruseles: [],
        fila_expandida: null,
        filtros_activos: false,
        cantidades_registros: [5, 10, 15, 20],
        total_de_paginas: 0,
        pagina_actual: 1,
        cantidad_registros_elegida: 5,
        cantidad_total_registros: 0,
    },

    mounted() 
    {
        this.obtener_carruseles(); // Solo cuenta y calcula páginas
        this.filtrar_carruseles(); // Carga carruseles página 1
    },
    
    methods: {
        alternar_fila(_id) 
        {
            this.fila_expandida = (this.fila_expandida === _id) ? null : _id;
        },

        bloquear_elemento: function (_obj, _overlayColor, _opacity, _state, _message) 
        {
            let block_options = {};
            if (_overlayColor) block_options.overlayColor = _overlayColor;
            if (_opacity) block_options.opacity = _opacity;
            if (_state) block_options.state = _state;
            if (_message) block_options.message = _message;
            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function (_obj) 
        {
            KTApp.unblock(_obj);
        },
        // Calcula la cantidad total de registros
        obtener_carruseles: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/website/all_carruseles/`, 
            {
                params: 
                {
                    busqueda: appSubheader.busqueda
                }
            });
            this.cantidad_total_registros = parseInt(response.data.TOTAL_REGISTROS);
            appSubheader.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        // Realiza la búsqueda de carruseles y aplica la paginación según la página y registros seleccionados
        filtrar_carruseles: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/website/all_carruseles/`, 
            {
                params: 
                {
                    busqueda: appSubheader.busqueda,
                    pagina: this.pagina_actual,
                    registros_pagina: this.cantidad_registros_elegida,
                }
            });
            this.lista_carruseles = response.data.data; //Este es el que sirve para actualizar la tabla
        },

        ir_inicio_carrusel: async function () 
        {
            this.pagina_actual = 1;
            await this.obtener_carruseles();
        },

        cambiar_cantidad_registros: async function () 
        {
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            await this.ir_inicio_carrusel();
            await this.filtrar_carruseles();
            this.desbloquear_elemento(document.body);
        },

        mover_pagina: async function (_p) 
        {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_carruseles();
            this.desbloquear_elemento('body');
        },

        archivar_carrusel(_id) 
        {
            Swal.fire({
                title: '¿Deseas eliminar este carrusel?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar'
            }).then(result => 
            {
                if (result.isConfirmed) 
                {
                    axios.delete(GLOBAL_APISERVER + '/private/website/delete_carrusel/' + _id)
                        .then(() => 
                        {
                            Swal.fire('Eliminado', 'El carrusel fue archivado correctamente', 'success');
                            this.obtener_carruseles(); // Solo cuenta y calcula páginas
                            this.filtrar_carruseles(); // Carga carruseles página 1
                        }).catch(() => 
                        {
                            Swal.fire('Error', 'No se pudo eliminar el carrusel', 'error');
                        });
                }
            });
        },

        show_modal_editar: async function (_id) 
        {
            appModal.limpiar_campos();
            try 
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/website/single_carrusel/' + _id);
                const carrusel = response.data.data;

                if (carrusel && carrusel.ID) 
                {
                    appModal.obj_carrusel = 
                    {
                        ID: carrusel.ID,
                        TITULO: carrusel.TITULO,
                        DESCRIPCION: carrusel.DESCRIPCION,
                        ESTATUS: carrusel.ESTATUS,
                        TIPO: carrusel.TIPO
                    };

                    appModal.opcion = "editar";
                    $("#modal-titulo").html('Editar carrusel');
                    $("#modal-carrusel").modal('show');
                } 
                else 
                {
                    console.error("No se encontró el carrusel con ese ID");
                    Swal.fire('Error', 'No se encontró el carrusel solicitado', 'error');
                }
            } 
            catch (error) 
            {
                console.error("Error al obtener carrusel:", error);
                Swal.fire('Error', 'Ocurrió un error al obtener el carrusel', 'error');
            }
        }
    }
});

var appModal = new Vue({
    el: '#modal-carrusel',
    data: 
    {
        opcion: "", // puede ser "insertar" o "editar",
        obj_carrusel: 
        {
            ID: '',
            TITULO: '',
            DESCRIPCION: '',
            ESTATUS: '',
            TIPO: '',
        }
    },

    mounted: function () {},

    methods: {
        guardar_carrusel() 
        {
            let data = Object.assign({}, this.obj_carrusel);
            
            // Validación detallada con mensajes específicos
            let errores = [];
            
            if (!data.TITULO || data.TITULO.trim() === "") {
                errores.push("• El título es obligatorio");
            }
            
            if (!data.DESCRIPCION || data.DESCRIPCION.trim() === "") {
                errores.push("• La descripción es obligatoria");
            }
            
            if (data.ESTATUS === null || data.ESTATUS === undefined || data.ESTATUS === "") {
                errores.push("• Debes seleccionar un estatus");
            }
            
            if (data.TIPO === null || data.TIPO === undefined || data.TIPO === "") {
                errores.push("• Debes seleccionar un tipo");
            }
            
            if (errores.length > 0) {
                Swal.fire({
                    title: 'Error de validación',
                    html: '<div style="text-align: left;">' + 
                           '<p><strong>Corrige los siguientes errores:</strong></p>' +
                           '<ul style="margin: 0; padding-left: 20px;">' +
                           errores.map(error => '<li>' + error + '</li>').join('') +
                           '</ul></div>',
                    icon: 'error',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            if (this.opcion === 'insertar') 
            {
                // Insertar nuevo carrusel 
                axios.post(GLOBAL_APISERVER + '/private/website/post_carrusel/', data)
                    .then(res => 
                    {
                        if (res.data.response === 'success') 
                        {
                            Swal.fire('¡Listo!', 'Carrusel agregado correctamente', 'success');
                            $('#modal-carrusel').modal('hide');
                            app.obtener_carruseles();
                            app.filtrar_carruseles();
                        }
                    }).catch(err => console.error(err));
            } 
            else 
            {
                // Actualizar carrusel existente
                axios.put(GLOBAL_APISERVER + '/private/website/put_carrusel/' + data.ID, data)
                    .then(res => 
                    {
                        if (res.data.response === 'success') 
                        {
                            Swal.fire('¡Listo!', 'Carrusel actualizado correctamente', 'success');
                            $('#modal-carrusel').modal('hide');
                            app.obtener_carruseles();
                            app.filtrar_carruseles();
                        }
                    }).catch(err => console.error(err));
            }
        },

        limpiar_campos: function () 
        {
            this.obj_carrusel.ID = "";
            this.obj_carrusel.TITULO = "";
            this.obj_carrusel.DESCRIPCION = "";
            this.obj_carrusel.ESTATUS = "";
            this.obj_carrusel.TIPO = "";
        },
    }
});

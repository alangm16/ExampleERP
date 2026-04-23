axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    vuetify: new Vuetify(),
    data: {
        busqueda: "",
        fecha_inicial: null,
        fecha_final: null,
        total_de_resultados: "",
        status: "",
        cliente: "",
        almacen: "",
        status_ordenes: [],
        clientes: [],
        almacenes: [],
        countdownInterval: null,
        lista_workflow: [], // <== aquí sí se tiene que declarar
    },
    mounted: async function () {
        await this.get_all_status_ordenes();
        await this.get_all_clientes();
        await this.get_all_almacenes();
    },
    methods: {
        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Buscando órdenes de fabricación...");

            await app.ir_inicio();
            await app.get_total_resultados();
            await app.filtra_ordenes_fabricacion();

            desbloquear_elemento('body');
        },

        get_all_status_ordenes: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/fabricacion/lista/status_ordenes/');
            this.status_ordenes = response.data.data;
            appModal.status_ordenes = this.status_ordenes;
        },

        get_all_clientes: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_clientes/');
            this.clientes = response.data.data;
            appModal.clientes = this.clientes;
        },

        get_all_almacenes: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            this.almacenes = response.data.data;
            appModal.almacenes = this.almacenes;
        },

        mostrar_modal_insertar: function() {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";
            $("#modal-titulo").html('Nueva orden de fabricación');
            $("#vue-modal-insertar-editar").modal('show');
        },

        limpiar_filtros: function() {
            this.busqueda = "";
            this.status = "";
            this.cliente = "";
            this.almacen = "";
            this.fecha_inicial = null;
            this.fecha_final = null;
            this.buscar();
        },
        show_modal_workflow: async function() 
        {
            try 
            {
                KTApp.blockPage({message: 'Preparando workflows...'});
                // Limpiar datos previos si es necesario
                appModalWorkflow.limpiar_campos();
                // Cargar workflows existentes (GET)
                await appModalWorkflow.cargar_workflow();
                // Mostrar modal
                $("#modal-workflow").modal("show");
            } 
            catch (error) 
            {
                console.error("Error al abrir modal de workflow:", error);
                toastr.error("Error al abrir el modal de workflows");
            } 
            finally 
            {
                KTApp.unblockPage();
            }
        },
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        ordenes_fabricacion: [], // Arreglo que obtiene todos los registros obtenidos 
        total_de_paginas: null,
        total_de_registros: 0,
        pagina_actual: 1,
        cantidades_registros: [10, 25, 50, 100], // Arreglo con las posibles opciones para mostrar registros
        cantidad_registros_elegida: 50 // Variable que almacena la opción elegida del anterior 
    },
    mounted: async function(){
        bloquear_elemento('body', '#000000', 0.2, null, "Cargando órdenes de fabricación...");
        await this.get_total_resultados(); 
        await this.filtra_ordenes_fabricacion();
        desbloquear_elemento('body');
    },
    methods: {
        get_total_resultados: async function()
        {   
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/fabricacion/ordenes_fabricacion/?busqueda=' + appSearch.busqueda + '&status='+ appSearch.status + '&cliente='+ appSearch.cliente + '&almacen='+ appSearch.almacen + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final);
            this.total_de_registros = parseInt(response.data.data.num_total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        filtra_ordenes_fabricacion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/fabricacion/ordenes_fabricacion/?busqueda=${appSearch.busqueda}&status=${appSearch.status}&cliente=${appSearch.cliente}&almacen=${appSearch.almacen}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.ordenes_fabricacion = response.data.data.data;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        ir_inicio: async function()
        {   // Regresa a la primera página de la table
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()   
        { // Filtra los registros mediante paginación al modificar el select de registros
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtra_ordenes_fabricacion();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        { // Filtra los registros con los botones de paginación 
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtra_ordenes_fabricacion();
            desbloquear_elemento('body');
        },

        obtener_clase_estado: function(estado) 
        {
            switch(estado) {
                case 'CREADA':
                    return 'label-light-primary';
                case 'EN_PROCESO':
                    return 'label-light-warning';
                case 'COMPLETADA':
                    return 'label-light-success';
                case 'CANCELADA':
                    return 'label-light-danger';
                default:
                    return 'label-light-default';
            }
        },

        obtener_ancho_progreso: function(orden) 
        {
            // Lógica para calcular el progreso basado en los campos de la orden
            let progreso = 0;
            
            if (parseInt(orden.DETALLE_CARGADO) === 1) progreso += 33;
            if (parseInt(orden.FECHA_INICIO_REAL)) progreso += 33;
            if (parseInt(orden.FECHA_FIN_REAL)) progreso += 34;
            
            return progreso;
        },

        obtener_clase_progreso: function(orden) 
        {
            let progreso = this.obtener_ancho_progreso(orden);
            if (progreso >= 100) return 'bg-success';
            if (progreso >= 75) return 'bg-info';
            if (progreso >= 50) return 'bg-warning';
            if (progreso >= 25) return 'bg-primary';
            return 'bg-secondary';
        },

        mostrar_modal_editar: async function (_id) 
        {
            appModal.limpiar_campos();
            Swal.fire({
                title: 'Procesando',
                html: 'Cargando datos de la orden de fabricación...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/fabricacion/orden_fabricacion/?id='+_id);
            Swal.close();
            appModal.obj_orden = response.data.data || {};
            appModal.opcion = "editar";
            $("#modal-titulo").html('Editar orden de fabricación');
            $("#vue-modal-insertar-editar").modal('show');
        },

        ver_detalle: function(_id) 
        {
            // Redirigir a la vista de detalle
            window.location.href = '?view=kubotix_fabricacion-orden-fabricacion-detalle&id=' + _id;
        },

        eliminar_registro: function(_id)
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado(
                "¿Estás seguro qué deseas eliminar esta orden de fabricación?",
                "Esta acción no se puede deshacer",
                "warning",
                "Si, deseo borrarlo",
                async function() {
                    try 
                    {
                        Swal.fire({
                            title: 'Procesando',
                            html: 'Eliminando orden de fabricación...',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/fabricacion/orden_fabricacion/?id='+_id);
                        Swal.close();

                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                        if(response.data.response === "success")
                        {
                            await th.get_total_resultados();
                            await th.filtra_ordenes_fabricacion();
                        }
                    } 
                    catch (error) 
                    {
                        Swal.close();
                        global_crear_swalfire_sin_accion("Error", "No se pudo eliminar la orden de fabricación", "error", "Aceptar");
                    }
                }
            );
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion: "", //puede ser "insertar" o "editar",
        obj_orden: {
            ID: "",
            CODIGO: "",
            ID_CLIENTE: "",
            ID_ALMACEN: "",
            ID_STATUS: "",
            FECHA_INICIO_PLANEADA: "",
            FECHA_FIN_PLANEADA: "",
            COMENTARIOS: ""
        },
        clientes: [],
        almacenes: [],
        status_ordenes: []
    },
    computed: {
        // Propiedad computada para determinar si los campos están deshabilitados
        camposDeshabilitados: function() 
        {
            return this.opcion === "editar";
        }
    },
    methods: {
        guardar: async function()
        {
            if (!this.validarCampos())
                return;

            let send_data = this.obj_orden;
            if(this.opcion == "insertar")
            {
                Swal.fire({
                    title: 'Procesando',
                    html: 'Creando orden de fabricación...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/fabricacion/orden_fabricacion/', send_data);
                Swal.close();

                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                if(response.data.response === "success")
                {
                    $("#vue-modal-insertar-editar").modal('hide');
                    await app.get_total_resultados();
                    await app.filtra_ordenes_fabricacion();
                    this.limpiar_campos();
                }
            }
            
            else if (this.opcion == "editar")
            {
                Swal.fire({
                    title: 'Procesando',
                    html: 'Actualizando orden de fabricación...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/fabricacion/orden_fabricacion/', send_data);
                Swal.close();
                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                if(response.data.response === "success")
                {
                    $("#vue-modal-insertar-editar").modal('hide');
                    await app.get_total_resultados();
                    await app.filtra_ordenes_fabricacion();
                    this.limpiar_campos();
                }
            }
        },

        validarCampos: function() 
        {
            // Validar que todos los campos obligatorios estén completos (excepto comentarios)
            if (!this.obj_orden.ID_CLIENTE || this.obj_orden.ID_CLIENTE === "") 
            {
                Swal.fire({
                    title: "Campo requerido",
                    text: "Debe seleccionar un cliente",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return false;
            }

            if (!this.obj_orden.ID_ALMACEN || this.obj_orden.ID_ALMACEN === "") 
            {
                Swal.fire({
                    title: "Campo requerido",
                    text: "Debe seleccionar un almacén",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return false;
            }

            if (!this.obj_orden.ID_STATUS || this.obj_orden.ID_STATUS === "") 
            {
                Swal.fire({
                    title: "Campo requerido",
                    text: "Debe seleccionar un status",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return false;
            }

            if (!this.obj_orden.FECHA_INICIO_PLANEADA || this.obj_orden.FECHA_INICIO_PLANEADA === "") 
            {
                Swal.fire({
                    title: "Campo requerido",
                    text: "Debe seleccionar una fecha de inicio planeada",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return false;
            }

            if (!this.obj_orden.FECHA_FIN_PLANEADA || this.obj_orden.FECHA_FIN_PLANEADA === "") 
            {
                Swal.fire({
                    title: "Campo requerido",
                    text: "Debe seleccionar una fecha de fin planeada",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return false;
            }

            // Validar que la fecha de fin sea posterior o igual a la fecha de inicio
            if (new Date(this.obj_orden.FECHA_FIN_PLANEADA) < new Date(this.obj_orden.FECHA_INICIO_PLANEADA)) 
            {
                Swal.fire({
                    title: "Fechas inválidas",
                    text: "La fecha de fin debe ser posterior o igual a la fecha de inicio",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return false;
            }

            return true;
        },

        limpiar_campos: function ()
        {
            this.obj_orden.ID = "";
            this.obj_orden.CODIGO = "";
            this.obj_orden.ID_CLIENTE = "";
            this.obj_orden.ID_ALMACEN = "";
            this.obj_orden.ID_STATUS = "";
            this.obj_orden.FECHA_INICIO_PLANEADA = "";
            this.obj_orden.FECHA_FIN_PLANEADA = "";
            this.obj_orden.COMENTARIOS = "";
        }
    }
});


var appModalWorkflow = new Vue({
    el: '#modal-workflow',
    data: 
    {
        lista_workflow: [],
        workflow_seleccionado: null,  // ID seleccionado para editar in line :D
        obj_workflow: 
        {
            ID: '',
            NOMBRE: '',
            ORDEN: '',
        },
        // Drag
        drag: false,
        indice_anterior: null,
        elementos_anteriores: [],
    },

    mounted: async function()
    {
        await this.cargar_workflow();
    },

    components:
    {
        draggable: vuedraggable
    },

    methods: 
    {
        guardar_pasos_workflow: async function () 
        {
            for (let i = 0; i < this.lista_workflow.length; i++) 
            {
                let paso = this.lista_workflow[i];
                const nuevo_orden = i + 1;
                // Solo si el ORDEN realmente cambió
                if(paso.ID && paso.ORDEN !== nuevo_orden) 
                {
                    paso.ORDEN = nuevo_orden; // Solo actualiza los que ya existen (tienen ID)
                    try 
                    {
                        const res = await axios.put(GLOBAL_APISERVER + '/private/kubotix/fabricacion/put_workflows_ordenes_fabricacion/',paso);
                        console.log("Respuesta PUT:", res.data);
                    } 
                    catch (error) 
                    {
                        console.error("Error actualizando paso ID " + paso.ID, error);
                        Swal.fire('Error', 'No se pudo actualizar el orden del paso ' + paso.NOMBRE, 'error');
                    }
                }
                else
                {
                    paso.ORDEN = nuevo_orden; // Aun si no se actualiza en backend, lo dejas en memoria
                }
            }
            Swal.fire('¡Listo!', 'Orden de pasos actualizado correctamente', 'success');
            await this.cargar_workflow();
        },
        limpiar_campos: function ()
        {
            this.obj_workflow.ID = "";
            this.obj_workflow.NOMBRE = "";
            this.obj_workflow.ORDEN = "";
        },
        async cargar_workflow()
        {
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/fabricacion/all_workflows_ordenes_fabricacion/');
                
                if (response.data.response === 'success') 
                {
                    this.lista_workflow = response.data.data;
                    console.log("Workflows cargados:", this.lista_workflow); // Checa que se estan cargando
                } 
                else 
                {
                    console.error("Error al cargar workflows:", response.data.message);
                    this.lista_workflow = []; // Limpiamos la lista si no hubo éxito
                }
            } 
            catch (error) 
            {
                console.error("Error en la petición de workflows:", error);
                this.lista_workflow = []; // Por si hay error de red u otro
            }
        },
        async agregar_workflow() 
        {
            const nombre_paso = this.obj_workflow.NOMBRE?.trim();
            if (!nombre_paso) 
            {
                Swal.fire('Advertencia', 'Debes ingresar un nombre para el nuevo paso.', 'warning');
                return;
            }
            try 
            {
                const siguiente_orden = this.lista_workflow.length > 0
                    ? Math.max(...this.lista_workflow.map(p => p.ORDEN)) + 1
                    : 1;
                const nuevo_paso = 
                {
                    NOMBRE: nombre_paso,
                    ORDEN: siguiente_orden
                };
                const res = await axios.post(GLOBAL_APISERVER + '/private/kubotix/fabricacion/post_workflows_ordenes_fabricacion/', nuevo_paso);
                if (res.data.response === 'success') 
                {
                    // Suponiendo que el backend devuelve el paso con su ID asignado
                    const paso_guardado = res.data.data;
                    this.lista_workflow = [...this.lista_workflow, paso_guardado];
                    this.obj_workflow.NOMBRE = '';
                    Swal.fire('¡Listo!', 'Paso agregado correctamente.', 'success');
                    await this.cargar_workflow(); // Recarga completa para sincronizar
                } 
                else 
                {
                    Swal.fire('Error', res.data.message || 'No se pudo agregar el paso.', 'error');
                }
            } catch (error) 
            {
                console.error(error);
                Swal.fire('Error', 'Ocurrió un error al agregar el paso.', 'error');
            }
        },
        inicio_drag: function(_event)
        {
            this.indice_anterior = _event.oldIndex;
            this.elementos_anteriores = [...this.lista_workflow];
        },
        final_drag: function (_event) 
        {
            if (this.indice_anterior !== _event.newIndex) 
            {
                const nuevo_indice = _event.newIndex;
                const th = this;
                Swal.fire(
                {
                    title: '¿Estás seguro?',
                    text: "¿Deseas mover este proceso a la posición " + (nuevo_indice + 1) + "?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, mover',
                    cancelButtonText: 'No, cancelar'
                }).then(async (result) => 
                {
                    if (result.isConfirmed) 
                    {
                        bloquear_elemento('body', '#000000', 0.2, null, "Guardando orden de pasos...");
                        // Guardar el nuevo orden en la base de datos
                        await th.guardar_pasos_workflow();
                        desbloquear_elemento('body');

                    }
                    else 
                    {
                        // Restaurar el orden original usando la copia guardada
                        th.lista_workflow = [...th.elementos_anteriores];
                    }
                });
            }
        },
        async actualizar_nombre_paso(_item) 
        {
            try 
            {
                const res = await axios.put(GLOBAL_APISERVER + '/private/kubotix/fabricacion/put_workflows_ordenes_fabricacion/', _item);
                console.log("Nombre actualizado", res.data);
                Swal.fire('Actualizado', 'El nombre del paso fue actualizado correctamente', 'success');
                    this.workflow_seleccionado = null;
                    await this.cargar_workflow();
            } 
            catch (error) 
            {
                console.error(error);
                Swal.fire('Error', 'No se pudo actualizar el paso.', 'error');
            }
        },
        cancelar_edicion() 
        {
            this.workflow_seleccionado = null;
            this.cargar_workflow(); // Recarga para restaurar el nombre original
        },
        async eliminar_paso(_paso) 
        {
            const confirm = await Swal.fire(
            {
                title: '¿Estás seguro?',
                text: 'Esta acción eliminará el paso del workflow permanentemente.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });
            if (confirm.isConfirmed) 
            {
                await axios.delete(GLOBAL_APISERVER + '/private/kubotix/fabricacion/delete_workflows_ordenes_fabricacion/' + _paso.ID);
                Swal.fire('Eliminado', 'Paso eliminado correctamente', 'success');
                await this.cargar_workflow(); // Recarga la lista actualizada
                await this.guardar_pasos_workflow(); // Reordena y guarda los pasos restantes
            }
        },

    }
});

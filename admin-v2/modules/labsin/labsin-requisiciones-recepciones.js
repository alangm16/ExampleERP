axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSubheader = new Vue(
{
    el: '#vue-app-subheader',
    data:
    {
        busqueda: '',
        total_de_resultados: 0,
        filtro_estado: '',
        fecha_desde: '',
        fecha_hasta: ''
    },
    methods:
    {
        buscar_recepciones: function()
        {
            app.buscar_recepciones();
        },

        aplicar_filtros: function()
        {
            app.aplicar_filtros();
        },

        limpiar_filtros: function()
        {
            app.limpiar_filtros();
        }
    }
});

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        recepciones: [],
        obj_recepcion: {
            ID_RECEPCION: null,
            ID_REQUISICION: '',
            ID_PROVEEDOR: '',
            NUMERO_FACTURA: '',
            FECHA_FACTURA: '',
            OBSERVACIONES: ''
        },
        detalle_seleccionado: {
            ID_RECEPCION: null,
            NUMERO_RECEPCION: '',
            FECHA_RECEPCION: '',
            PROVEEDOR_NOMBRE: '',
            NUMERO_REQUISICION: '',
            RECEPTOR: '',
            ESTADO: '',
            NUMERO_FACTURA: '',
            FECHA_FACTURA: '',
            TOTAL_RECIBIDO: 0,
            OBSERVACIONES: '',
            items: []
        },
        modo_edicion: false
    },

    mounted: async function()
    {
        this.load_datos_ejemplo();
        this.initialize_tooltips();
    },

    methods:
    {
        load_datos_ejemplo: function()
        {
            this.recepciones = [
                {
                    ID_RECEPCION: 1,
                    NUMERO_RECEPCION: 'REC-2024-001',
                    FECHA_RECEPCION: '2024-01-16',
                    PROVEEDOR_NOMBRE: 'Química Avanzada S.A.',
                    NUMERO_REQUISICION: 'REQ-2024-001',
                    RECEPTOR: 'admin@labsin.com',
                    ESTADO: 'COMPLETADA',
                    NUMERO_FACTURA: 'FAC-001-2024',
                    FECHA_FACTURA: '2024-01-15',
                    TOTAL_RECIBIDO: 2500.00,
                    OBSERVACIONES: 'Todos los productos recibidos en buen estado'
                },
                {
                    ID_RECEPCION: 2,
                    NUMERO_RECEPCION: 'REC-2024-002',
                    FECHA_RECEPCION: '2024-01-17',
                    PROVEEDOR_NOMBRE: 'Equipos Científicos México',
                    NUMERO_REQUISICION: 'REQ-2024-003',
                    RECEPTOR: 'carlos.lopez@labsin.com',
                    ESTADO: 'EN_PROCESO',
                    NUMERO_FACTURA: 'FAC-002-2024',
                    FECHA_FACTURA: '2024-01-16',
                    TOTAL_RECIBIDO: 12000.00,
                    OBSERVACIONES: 'Falta un equipo por entregar'
                },
                {
                    ID_RECEPCION: 3,
                    NUMERO_RECEPCION: 'REC-2024-003',
                    FECHA_RECEPCION: '2024-01-18',
                    PROVEEDOR_NOMBRE: 'Consumibles Lab Express',
                    NUMERO_REQUISICION: 'REQ-2024-002',
                    RECEPTOR: 'maria.garcia@labsin.com',
                    ESTADO: 'PENDIENTE',
                    NUMERO_FACTURA: '',
                    FECHA_FACTURA: '',
                    TOTAL_RECIBIDO: 0.00,
                    OBSERVACIONES: 'Pendiente de recepción'
                }
            ];

            appSubheader.total_de_resultados = this.recepciones.length;
        },

        initialize_tooltips: function()
        {
            $('[data-toggle="tooltip"]').tooltip();
        },

        buscar_recepciones: async function()
        {
            if(!appSubheader.busqueda.trim())
            {
                this.load_datos_ejemplo();
                return;
            }

            const busqueda_lower = appSubheader.busqueda.toLowerCase();
            const recepciones_filtradas = this.recepciones.filter(recepcion => 
                recepcion.NUMERO_RECEPCION.toLowerCase().includes(busqueda_lower) ||
                recepcion.PROVEEDOR_NOMBRE.toLowerCase().includes(busqueda_lower) ||
                recepcion.NUMERO_REQUISICION.toLowerCase().includes(busqueda_lower) ||
                recepcion.RECEPTOR.toLowerCase().includes(busqueda_lower)
            );

            this.recepciones = recepciones_filtradas;
            appSubheader.total_de_resultados = this.recepciones.length;
        },

        aplicar_filtros: function()
        {
            let recepciones_filtradas = this.recepciones;

            if(appSubheader.filtro_estado)
            {
                recepciones_filtradas = recepciones_filtradas.filter(recepcion => 
                    recepcion.ESTADO === appSubheader.filtro_estado
                );
            }

            if(appSubheader.fecha_desde)
            {
                recepciones_filtradas = recepciones_filtradas.filter(recepcion => 
                    recepcion.FECHA_RECEPCION >= appSubheader.fecha_desde
                );
            }

            if(appSubheader.fecha_hasta)
            {
                recepciones_filtradas = recepciones_filtradas.filter(recepcion => 
                    recepcion.FECHA_RECEPCION <= appSubheader.fecha_hasta
                );
            }

            this.recepciones = recepciones_filtradas;
            appSubheader.total_de_resultados = this.recepciones.length;
            toastr.success('Filtros aplicados correctamente');
        },

        limpiar_filtros: function()
        {
            appSubheader.filtro_estado = '';
            appSubheader.fecha_desde = '';
            appSubheader.fecha_hasta = '';
            this.load_datos_ejemplo();
            toastr.info('Filtros limpiados');
        },

        show_modal_insertar: function()
        {
            this.modo_edicion = false;
            this.obj_recepcion = {
                ID_RECEPCION: null,
                ID_REQUISICION: '',
                ID_PROVEEDOR: '',
                NUMERO_FACTURA: '',
                FECHA_FACTURA: '',
                OBSERVACIONES: ''
            };
            document.getElementById('modal-titulo').textContent = 'Nueva recepción';
            $('#vue-modal-insertar-editar').modal('show');
        },

        show_modal_editar: async function(id_recepcion)
        {
            this.modo_edicion = true;
            const recepcion = this.recepciones.find(r => r.ID_RECEPCION == id_recepcion);
            if(recepcion)
            {
                this.obj_recepcion = {
                    ID_RECEPCION: recepcion.ID_RECEPCION,
                    ID_REQUISICION: recepcion.NUMERO_REQUISICION.split('-')[2],
                    ID_PROVEEDOR: this.get_proveedor_id_by_name(recepcion.PROVEEDOR_NOMBRE),
                    NUMERO_FACTURA: recepcion.NUMERO_FACTURA,
                    FECHA_FACTURA: recepcion.FECHA_FACTURA,
                    OBSERVACIONES: recepcion.OBSERVACIONES
                };
                document.getElementById('modal-titulo').textContent = 'Editar recepción';
                $('#vue-modal-insertar-editar').modal('show');
            }
        },

        get_proveedor_id_by_name: function(nombre)
        {
            const proveedores = {
                'Química Avanzada S.A.': '1',
                'Equipos Científicos México': '2',
                'Consumibles Lab Express': '3'
            };
            return proveedores[nombre] || '';
        },

        ver_detalles: function(id_recepcion)
        {
            const recepcion = this.recepciones.find(r => r.ID_RECEPCION == id_recepcion);
            if(recepcion)
            {
                this.detalle_seleccionado = {
                    ID_RECEPCION: recepcion.ID_RECEPCION,
                    NUMERO_RECEPCION: recepcion.NUMERO_RECEPCION,
                    FECHA_RECEPCION: recepcion.FECHA_RECEPCION,
                    PROVEEDOR_NOMBRE: recepcion.PROVEEDOR_NOMBRE,
                    NUMERO_REQUISICION: recepcion.NUMERO_REQUISICION,
                    RECEPTOR: recepcion.RECEPTOR,
                    ESTADO: recepcion.ESTADO,
                    NUMERO_FACTURA: recepcion.NUMERO_FACTURA,
                    FECHA_FACTURA: recepcion.FECHA_FACTURA,
                    TOTAL_RECIBIDO: recepcion.TOTAL_RECIBIDO,
                    OBSERVACIONES: recepcion.OBSERVACIONES,
                    items: [
                        {
                            PRODUCTO_NOMBRE: 'Ácido Sulfúrico 98%',
                            CANTIDAD_SOLICITADA: 5,
                            CANTIDAD_RECIBIDA: 5,
                            UNIDAD_MEDIDA: 'L',
                            PRECIO_UNITARIO: 150.00,
                            TOTAL: 750.00,
                            ESTADO: 'COMPLETO'
                        },
                        {
                            PRODUCTO_NOMBRE: 'Tubos de Ensayo 15ml',
                            CANTIDAD_SOLICITADA: 100,
                            CANTIDAD_RECIBIDA: 100,
                            UNIDAD_MEDIDA: 'piezas',
                            PRECIO_UNITARIO: 2.50,
                            TOTAL: 250.00,
                            ESTADO: 'COMPLETO'
                        },
                        {
                            PRODUCTO_NOMBRE: 'Guantes de Nitrilo',
                            CANTIDAD_SOLICITADA: 50,
                            CANTIDAD_RECIBIDA: 50,
                            UNIDAD_MEDIDA: 'piezas',
                            PRECIO_UNITARIO: 30.00,
                            TOTAL: 1500.00,
                            ESTADO: 'COMPLETO'
                        }
                    ]
                };
                $('#vue-modal-detalles').modal('show');
            }
        },

        iniciar_recepcion: function(id_recepcion)
        {
            Swal.fire(
            {
                title: "¿Iniciar recepción?",
                text: "Esta acción cambiará el estado a 'En proceso'",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#007bff",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, iniciar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    const index = this.recepciones.findIndex(r => r.ID_RECEPCION == id_recepcion);
                    if(index !== -1)
                    {
                        this.recepciones[index].ESTADO = 'EN_PROCESO';
                        toastr.success('Recepción iniciada correctamente');
                    }
                }
            });
        },

        completar_recepcion: function(id_recepcion)
        {
            Swal.fire(
            {
                title: "¿Completar recepción?",
                text: "Esta acción cambiará el estado a 'Completada'",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, completar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    const index = this.recepciones.findIndex(r => r.ID_RECEPCION == id_recepcion);
                    if(index !== -1)
                    {
                        this.recepciones[index].ESTADO = 'COMPLETADA';
                        toastr.success('Recepción completada correctamente');
                    }
                }
            });
        },

        rechazar_recepcion: function(id_recepcion)
        {
            Swal.fire(
            {
                title: "¿Rechazar recepción?",
                text: "Esta acción cambiará el estado a 'Rechazada'",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, rechazar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    const index = this.recepciones.findIndex(r => r.ID_RECEPCION == id_recepcion);
                    if(index !== -1)
                    {
                        this.recepciones[index].ESTADO = 'RECHAZADA';
                        toastr.success('Recepción rechazada correctamente');
                    }
                }
            });
        },

        validar_formulario: function()
        {
            if(!this.obj_recepcion.ID_REQUISICION)
            {
                toastr.error('La requisición es obligatoria');
                return false;
            }

            if(!this.obj_recepcion.ID_PROVEEDOR)
            {
                toastr.error('El proveedor es obligatorio');
                return false;
            }

            return true;
        },

        guardar: async function()
        {
            if(!this.validar_formulario())
            {
                return;
            }

            if(this.modo_edicion)
            {
                const index = this.recepciones.findIndex(r => r.ID_RECEPCION == this.obj_recepcion.ID_RECEPCION);
                if(index !== -1)
                {
                    this.recepciones[index] = {
                        ...this.recepciones[index],
                        NUMERO_FACTURA: this.obj_recepcion.NUMERO_FACTURA,
                        FECHA_FACTURA: this.obj_recepcion.FECHA_FACTURA,
                        OBSERVACIONES: this.obj_recepcion.OBSERVACIONES
                    };
                    toastr.success('Recepción actualizada correctamente');
                }
            }
            else
            {
                const proveedores = {
                    '1': 'Química Avanzada S.A.',
                    '2': 'Equipos Científicos México',
                    '3': 'Consumibles Lab Express'
                };

                const requisiciones = {
                    '1': 'REQ-2024-001',
                    '2': 'REQ-2024-002',
                    '3': 'REQ-2024-003'
                };

                const nueva_recepcion = {
                    ID_RECEPCION: this.recepciones.length + 1,
                    NUMERO_RECEPCION: 'REC-2024-' + String(this.recepciones.length + 1).padStart(3, '0'),
                    FECHA_RECEPCION: new Date().toISOString().split('T')[0],
                    PROVEEDOR_NOMBRE: proveedores[this.obj_recepcion.ID_PROVEEDOR],
                    NUMERO_REQUISICION: requisiciones[this.obj_recepcion.ID_REQUISICION],
                    RECEPTOR: 'admin@labsin.com',
                    ESTADO: 'PENDIENTE',
                    NUMERO_FACTURA: this.obj_recepcion.NUMERO_FACTURA,
                    FECHA_FACTURA: this.obj_recepcion.FECHA_FACTURA,
                    TOTAL_RECIBIDO: 0.00,
                    OBSERVACIONES: this.obj_recepcion.OBSERVACIONES
                };
                this.recepciones.push(nueva_recepcion);
                toastr.success('Recepción creada correctamente');
            }

            appSubheader.total_de_resultados = this.recepciones.length;
            $('#vue-modal-insertar-editar').modal('hide');
        },

        eliminar_registro: function(id_recepcion)
        {
            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    const index = this.recepciones.findIndex(r => r.ID_RECEPCION == id_recepcion);
                    if(index !== -1)
                    {
                        this.recepciones.splice(index, 1);
                        appSubheader.total_de_resultados = this.recepciones.length;
                        toastr.success('Recepción eliminada correctamente');
                    }
                }
            });
        }
    }
}); 
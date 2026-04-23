axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        nombre_seleccionado: "",
        estatus_elegido: "",
        fecha_inicial: null,
        fecha_final: null,

        id_promo: null,

        ListaNombre: [
            {id: "1", value: "Todas las promociones"},
            {id: "2", value: "Compra X y llévate X gratis"},
            {id: "3", value: "Porcentaje de descuento"},
            {id: "4", value: "Producto Gratis"},
            {id: "5", value: "Compra X y llévate X a tal % de Descuento"},
        ],

        listaEstatus: [
            {id: "1", value: "Todos los estatus"},
            {id: "2", value: "Caducada"},
            {id: "3", value: "Vigente"},
            {id: "4", value: "Pronto a caducar"},
        ]
    },
    mounted: function () {
        this.nombre_seleccionado = this.ListaNombre[0].value;
        this.estatus_elegido = this.listaEstatus[0].value;
    },
    methods: {

        buscar_nombre_seleccionado: async function()
        {
            app.filtrar_por_nombre_y_estatus();
        },
        
        buscar_estatus_seleccionado: async function()
        {
            app.filtrar_por_nombre_y_estatus();
        },
    },
});

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        promociones: [],
        lista_promociones: [],
        lista_promociones_nombre: [],
        lista_promociones_estatus: []
    },

    mounted: function () {
        this.filtrar_por_nombre_y_estatus();
    },
    methods: {
        showAlert: function(options) {
            return Swal.fire(options); 
        },

        filtrar_por_nombre_y_estatus: async function () {
            if ($.fn.DataTable.isDataTable('#datatable-promociones')) {
                $('#datatable-promociones').DataTable().destroy();
            }
        
            // Inicializar la lista de promociones filtradas
            this.promociones = [];
        
            // Obtener todas las promociones (hacer una sola llamada a la API)
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/supersoya/promociones_completas/`);
                const todasPromociones = response.data.data;
                const fechaActual = new Date();
        
                let promocionesFiltradas = todasPromociones.filter(promo => promo.ARCHIVADO !== "1");
        
                // Filtrar por nombre de promoción si se seleccionó uno específico
                if (appSearch.nombre_seleccionado !== "Todas las promociones") {
                    let opcion;
                    switch (appSearch.nombre_seleccionado) {
                        case "Compra X y llévate X gratis":
                            opcion = "1";
                            break;
                        case "Porcentaje de descuento":
                            opcion = "2";
                            break;
                        case "Producto Gratis":
                            opcion = "3";
                            break;
                        case "Compra X y llévate X a tal % de Descuento":
                            opcion = "4";
                            break;
                    }
        
                    if (opcion) {
                        promocionesFiltradas = promocionesFiltradas.filter(promo => promo.TIPO_DESC === opcion);
                    }
                }
        
                // Filtrar por estatus si se seleccionó uno específico
                if (appSearch.estatus_elegido !== "Todos los estatus") {
                    promocionesFiltradas = promocionesFiltradas.filter(promo => {
                        const fechaFin = new Date(promo.FECHA_FIN);
                        const diferenciaDias = (fechaFin - fechaActual) / (1000 * 60 * 60 * 24);
        
                        if (appSearch.estatus_elegido === "Caducada") {
                            return fechaFin < fechaActual;
                        } else if (appSearch.estatus_elegido === "Pronto a caducar") {
                            return diferenciaDias <= 3 && diferenciaDias >= 0;
                        } else if (appSearch.estatus_elegido === "Vigente") {
                            return diferenciaDias > 3;
                        }
                        return true;
                    });
                }
        
                // Filtrar promociones con CANTIDAD_PERMITIDA no vacía
                this.promociones = promocionesFiltradas.filter(promo => promo.CANTIDAD_PERMITIDA >= 0);
        
                console.log("Datos nombre y estatus: ", this.promociones);
            } catch (error) {
                console.error("Error al obtener las promociones:", error);
            }
        
            this.crear_la_tabla();
        },
        

        eliminar_promocion: async function(id) {

            this.id_promo = id;
            // Mostrar alerta de confirmación antes de proceder con el archivado
            const result = await this.showAlert({
                icon: 'warning',
                title: '¿Está seguro de que desea eliminar esta promoción?',
                text: 'Esta acción no se puede deshacer.',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });
        
            // Verificar si el usuario confirmó la eliminación
            if (result.isConfirmed) {
                try {
                    // Realizar la solicitud PUT al backend para archivar la promoción
                    let url = `${GLOBAL_APISERVER}/private/supersoya/archivar_promocion/?id=${this.id_promo}`;
                    console.log("Request URL:", url); // Imprimir la URL para verificarla
                    let response = await axios.put(url);
            
                    if (response.data.status === 'success') {
                        // Mostrar alerta de éxito
                        this.showAlert({
                            icon: 'success',
                            title: 'Promoción Eliminada',
                            text: 'La promoción ha sido eliminada con éxito.'
                        }).then(() => {
                            // Refrescar la página o actualizar la lista de promociones
                            // window.location.reload();
                        });
                    } else {
                        // Mostrar alerta de error con mensaje del servidor
                        this.showAlert({
                            icon: 'error',
                            title: 'Error al eliminar',
                            text: response.data.message
                        });
                    }
                } catch (error) {
                    console.error('Error al eliminar la promoción:', error);
                    // Mostrar alerta de error general
                    this.showAlert({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al intentar eliminar la promoción.'
                    });
                }
            }
        },

        crear_la_tabla: async function() {
            // Crear la tabla con los datos filtrados
            this.table = $('#datatable-promociones').DataTable({
                pageLength: 20,
                dom: 'lrtip',
                lengthChange: false,
                responsive: true,
                data: this.promociones,
                columnDefs: [
                    {
                        targets: 2, // Índice de la columna donde está la descripción
                        render: function(data, type, row, meta) {
                            return `<div style="min-width: 200px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis;">${data}</div>`;
                        }
                    },
                    {
                        targets: 3, // Índice de la columna donde está el estatus
                        render: function(data, type, row, meta) {
                            return `<div style="min-width: 150px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis;">${data}</div>`;
                        }
                    }
                ],
                columns: [
                    {
                        data: null,
                        render: function(data, type, row) {
                            let tipoDescripcion = '';
                            switch (row.TIPO_DESC) {
                                case "1":
                                    tipoDescripcion = "Compra X y llévate X gratis";
                                    break;
                                case "2":
                                    tipoDescripcion = "Porcentaje de descuento";
                                    break;
                                case "3":
                                    tipoDescripcion = "Producto Gratis";
                                    break;
                                case "4":
                                    tipoDescripcion = "Compra X y llévate X a tal % de Descuento";
                                    break;
                                default:
                                    tipoDescripcion = "Tipo Desconocido";
                            }
        
                            return `
                                <div>
                                    <strong style="text-decoration: none;">${tipoDescripcion}</strong><br>
                                    <span style="text-decoration: none;">${row.DESCRIPCION || 'Sin descripción'}</span>
                                </div>
                            `;
                        }
                    },
                    {
                        data: 'FECHA_FIN',
                        className: "text-center",
                        render: function(data, type, row) {
                            let fechaActual = new Date();
                            let fechaFin = new Date(data);
                            let diferenciaDias = (fechaFin - fechaActual) / (1000 * 60 * 60 * 24);
        
                            if (fechaFin < fechaActual) {
                                return '<strong class="text-danger py-3 px-5 rounded text-decoration-none" style="background-color: rgba(204, 155, 155, 0.7);">Caducada</strong>';
                            } else if (diferenciaDias <= 3 && diferenciaDias >= 0) {
                                return '<strong class="badge badge-warning text-decoration-none" style="background-color: rgba(202, 204, 155, 0.7); color: rgb(255, 140, 0); padding: 1.5em 0.2em; border-radius: 8px; font-weight: 700;">Pronto a caducar</strong>';
                            } else {
                                return '<strong class="py-3 px-8 rounded text-decoration-none" style="background-color: rgba(110, 194, 140, 0.7); color: green">Vigente</strong>';
                            }
                        }
                    },
                    {
                        data: null,
                        className: "text-center",
                        render: function(data, type, row) {
                            const fechaInicio = row.FECHA_INICIO ? new Date(row.FECHA_INICIO).toISOString().split('T')[0] : 'Sin fecha';
                            const fechaFin = row.FECHA_FIN ? new Date(row.FECHA_FIN).toISOString().split('T')[0] : 'Sin fecha';
        
                            return `
                                <div>
                                    <span style="text-decoration: none;"><strong>Inicio:</strong> ${fechaInicio}</span><br>
                                    <span style="text-decoration: none;"><strong>Fin:</strong> ${fechaFin}</span>
                                </div>
                            `;
                        }
                    },
                    { data: 'CANTIDAD_PERMITIDA', className: "text-center" , render: function (data, type, row) {
                        return data === "0" ? "Sin límite" : data;
                    }},
                    {
                        data: 'DIAS',
                        className: "text-center",
                        render: function(data, type, row) {
                            if (data) {
                                const diasMap = { 
                                    "1": "Domingo", 
                                    "2": "Lunes", 
                                    "3": "Martes", 
                                    "4": "Miércoles", 
                                    "5": "Jueves", 
                                    "6": "Viernes", 
                                    "7": "Sábado", 
                                    "0": "Todos los días" 
                                };
        
                                const diasArray = data.split(', ').map(dia => diasMap[dia.trim()] || "Desconocido");
        
                                if (diasArray.includes("Todos los días")) {
                                    return `
                                        <button type="button" class="btn btn-secondary" data-container="body" data-toggle="tooltip" data-placement="bottom" title="Todos los días">
                                            7
                                        </button>
                                    `;
                                } else if (diasArray.length > 1) {
                                    let diasLista = '<ul style="margin: 0; padding-left: 1rem;">';
                                    diasArray.forEach(dia => {
                                        diasLista += `<li>${dia}</li>`;
                                    });
                                    diasLista += '</ul>';
        
                                    return `
                                        <button type="button" class="btn btn-secondary" data-container="body" data-toggle="tooltip" data-placement="bottom" data-html="true" title="${diasArray}">
                                            ${diasArray.length}
                                        </button>
                                    `;
                                } else if (diasArray.length === 1) {
                                    return `
                                        <button type="button" class="btn btn-secondary" data-container="body" data-toggle="tooltip" data-placement="bottom" title="${diasArray[0]}">
                                            1
                                        </button>
                                    `;
                                }
                            } else {
                                return `<button type="button" class="btn btn-secondary" disabled>N/A</button>`;
                            }
                        }
                    },
                    {
                        data: 'NOMBRE_PRODUCTO',
                        className: "text-center"
                    },
                    {
                        data: 'TNOMBRE',
                        className: "text-center",
                        render: function(data, type, row) {
                            if (!data || data.trim() === '') {
                                return `<button type="button" class="btn btn-secondary" disabled>N/A</button>`;
                            }
        
                            let sucursalesArray = data.split('<br>').map(sucursal => sucursal.trim());
        
                            if (sucursalesArray.length > 1) {
                                let sucursalesLista = '<ul>';
                                sucursalesArray.forEach(sucursal => {
                                    sucursalesLista += `<li>${sucursal}</li>`;
                                });
                                sucursalesLista += '</ul>';
                                return `
                                    <button type="button" class="btn btn-secondary" data-toggle="tooltip" data-placement="bottom" data-html="true" title="${sucursalesLista}">
                                        ${sucursalesArray.length}
                                    </button>
                                `;
                            } else if (sucursalesArray.length === 1) {
                                return `
                                    <button type="button" class="btn btn-secondary" data-toggle="tooltip" data-placement="bottom" title="${sucursalesArray[0]}">
                                        1
                                    </button>
                                `;
                            } else {
                                return `<button type="button" class="btn btn-secondary" disabled>N/A</button>`;
                            }
                        }
                    },
                    {
                        data: null,
                        className: "text-center",
                        orderable: false,
                        render: function(data, type, row) {
                            return `
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton_${row.ID}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Opciones
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton_${row.ID}">
                                        <a class="dropdown-item btn-eliminar" href="#" data-id="${row.ID_PROMO}">Eliminar</a>
                                        <a class="dropdown-item btn-editar" href="#" data-id='${JSON.stringify(row).replace(/"/g, '&quot;')}'>Editar</a>
                                    </div>
                                </div>
                            `;
                        }
                    }
                ],
                order: [[0, 'asc']],
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total",
                    infoEmpty: "No se encontraron usuarios",
                    infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                },
                footerCallback: function (row, data, start, end, display) {
                    var column = 2;
                    var api = this.api(),
                        data;

                    var intVal = function (i) {
                        return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                    };

                    var total = api.column(column).data().reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    var pageTotal = api.column(column, {
                        page: 'current'
                    }).data().reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    $(api.column(column).footer()).html(
                        '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Usuarios)',
                    );
                },
            });

            $('#customSearch').on('keyup', function () {
                _tabla.search(this.value).draw();
            });
            $('#datatable-promociones tbody').on('click', '.btn-view-card-config', function () {
                var email = $(this).data('email');
                this.buscarTarjetasUsuario(email);
            });

            // $('#datatable-promociones tbody').on('click', 'tr', function() {
            //     console.log("Fila detectada:", $(this).text());
            // });
            
            $('#datatable-promociones .btn-eliminar').on('click', async (e) =>  {
                e.preventDefault();
                const id = $(e.currentTarget).data('id');
                await this.eliminar_promocion(id);
                this.filtrar_por_nombre_y_estatus();
            });

            $('#datatable-promociones .btn-editar').on('click', async (e) =>  {
                e.preventDefault();
                const data = $(e.currentTarget).data('id');
                window.location.href = "./?view=supersoya-promociones-y-descuentos&id_promo="+data.ID_PROMO;          
                // this.editarPromocion(data);
            });
            
        },
    },
});

//Codigo que ordena el contenido del tooltip
$(document).ready(function() {
    $('#datatable-promociones').on('draw.dt', function() {
        $('[data-toggle="tooltip"]').tooltip({
            html: true 
        });
    });
});

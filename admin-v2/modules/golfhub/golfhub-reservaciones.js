axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        dias: [],
        dia_selected: null,
        table: "",
        busqueda_term: '',
        fecha_Inicial: null,
        fecha_Final: null,
        zonaElegida: '',
        rango_fechas_reserva: ''
    },
    mounted: function() { // init

        ///setInterval("location.reload()",120000);

        if(dia) {
            this.dia_selected = dia;
        }
        for (let i = 0; i < 8; i++) {
            let fecha = new Date();
            fecha.setDate(fecha.getDate() + i);
            let options = { year: 'numeric', month: 'long', day: 'numeric' };
            fecha_text = fecha.toLocaleDateString("es-ES", options);
            let aux_fecha = fecha_text.split(" ");
            fecha_text = aux_fecha[0] + ' de ' + aux_fecha[2].toUpperCase().slice(0,3) ; 
            
            // fecha para realizar consulta

            let fecha_y_m_d = `${fecha.getFullYear()}-${fecha.getMonth() + 1}-${fecha.getDate()}`;
            if(i==0){
                this.dias.push({
                    NOMBRE: "Hoy",
                    INDEX: i + 1,
                    FECHA: fecha_y_m_d
                });}
                else if (i==1){
                    this.dias.push({
                        NOMBRE: "Mañana",
                        INDEX: i + 1,
                        FECHA: fecha_y_m_d
                    });
                
            }else{
            this.dias.push({
                NOMBRE: fecha_text,
                INDEX: i + 1,
                FECHA: fecha_y_m_d
            });
            }
        }

        let fechaHoy = new Date();
        let fechaHoyFormato = `${fechaHoy.getFullYear()}-${String(fechaHoy.getMonth() + 1).padStart(2,'0')}-${fechaHoy.getDate()}`;
        this.dias.push({
            NOMBRE: "Búsqueda",
            INDEX: 9,
            FECHA: fechaHoyFormato
        });

        this.fecha_Inicial = this.dias[0].FECHA;
        this.fecha_Final = this.dias[0].FECHA;
     
        this.obtener_reservaciones(this.dias[this.dia_selected - 1].FECHA, this.dias[this.dia_selected - 1].NOMBRE);
    },
    methods: {
        obtener_reservaciones: function(dia, dia_nombre) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            setInterval("location.reload()",120000);

            axios
                .get( GLOBAL_APISERVER + "/private/golfhub/reservaciones/bydate/?fecha=" + dia )
                .then(response => {
                   // console.log(response);
                    this.crear_tabla(response.data.data, dia_nombre);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        obtenerFacturas: async function () {
            this.dia_selected = 9;

            axios.get(GLOBAL_APISERVER + "/private/golfhub/reservaciones/byrange/", {
                params: {
                    fecha_inicio: this.fecha_Inicial,
                    fecha_fin: this.fecha_Final,
                    zona_elegida: this.zonaElegida
                }
            })
            .then(response => {
                if(!response.data.data || !Array.isArray(response.data.data) || response.data.data.length ===0) {
                    this.rango_fechas_reserva = "No se encontraron reservaciones para la busqueda actual.";
                    return;
                }
                if ($.fn.DataTable.isDataTable('#datatable-reservaciones')) {
                    $('#datatable-reservaciones').DataTable().destroy();
                }
                this.rango_fechas_reserva = "Rango de busqueda: " + this.formatearFecha(this.fecha_Inicial) + " a " + this.formatearFecha(this.fecha_Final);
                this.crear_tabla_busqueda(response.data.data)
            })
            .catch(error => {
                console.error(error);
            });
        },formatearFecha: function(fecha) {
            let partes = fecha.split("-");
           return `${partes[2]}/${partes[1]}/${partes[0]}`;
        },
        crear_tabla_busqueda: function(reservaciones) {
            const save = this;
            this.table = $('#datatable-reservaciones').DataTable({
                responsive: true,
                data: reservaciones,
                columns: [
                    {data: 'FECHA', 
                    render: function (data, type, row, meta) {
                        return ` <span class="font-weight-boldest">${save.formatearFecha(row["FECHA"])}</span>
                            de <span class="font-weight-boldest">${row["HORA_ENTRADA"]}</span> a <span class="font-weight-boldest">${row["HORA_SALIDA"]}</span>
                        `;
                    }
                },
                    {data: 'NOMBRE',
                        render: function(data, type, row, meta) {
                            return `<p class="mb-0">${data}</p><p class="mb-0 text-muted">${row["EMAIL"]}</p>`;
                        }
                    },
                   
                    {data: 'ZONA'},
                    {data: 'TOTAL', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    {data: 'ID'},
                    {data: 'BAHIAS', width: "15%", className: "dt-center", render: function(data, type, full, meta) {
                        let bahias = JSON.parse(data);
                        let size = bahias.length;
                        let bahias_template = "";
                        for (let j = 0; j < size ; j++) {
                            bahias_template += `<span class="font-weight-bold text-dark-75 text-hover-primary d-block"><span class="mr-1">${bahias[j].NOMBRE}.</span> 
                            <span class="mr-1">Jugadores: ${bahias[j].JUGADORES}.</span> 
                            <span class="mr-1">Precio: $${bahias[j].PRECIO}.</span> 
                            ${(bahias[j]?.SERVICIOS || []).length > 0
                            ? `${(bahias[j].SERVICIOS).map (servicio =>{
                                const precioMostrar = servicio?.COSTO ?? servicio?.PRECIO;
                                return precioMostrar !== undefined ? `${servicio?.NOMBRE}: $${precioMostrar}` : '';
                            }).filter(Boolean).join(', ')}`
                            : ''}
                            </span>`;
                            //if(j !== size -1) bahias_template += "<br>";
                        }
                        data = bahias_template;
                        return data;
                    }},
                    {data: 'ID'},
                    {data: 'WHATSAPP'}
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [
                    [0, "desc"] // ORDEN DE TABLA
                ],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(_TOTAL_ registros con estos filtros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                },
                // columnDefs: [
                //     { responsivePriority: 10001, targets: 5 }
                // ],
                columnDefs: [
                    {
                        targets: 4,
                        orderable: false,
                        render: function(data, type, row, meta) { 
                            return `<a href="./?view=golfhub-datos-reserva&menu=golfhub-datos-reserva&id_reserva=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Check-in">
                            <i class="fas fa-calendar-check"></i>
                            </a>
                            `;
                        },
                    }
                ],
            });

            $('#export_print').on('click', function(e) {
                e.preventDefault();
                th.table.button(0).trigger();
            });

            $('#export_copy').on('click', function(e) {
                e.preventDefault();
                th.table.button(1).trigger();
            });

            $('#export_excel').on('click', function(e) {
                e.preventDefault();
                th.table.button(2).trigger();
            });

            $('#export_csv').on('click', function(e) {
                e.preventDefault();
                this.table.button(3).trigger();
            });

            $('#export_pdf').on('click', function(e) {
                e.preventDefault();
                th.table.button(4).trigger();
            });
            $('[data-toggle="tooltip"]').tooltip();

            document.getElementById('busqueda_term').focus();
        },
        crear_tabla: function(reservaciones, dia_nombre) {
            const save = this;
            this.table = $('#datatable-reservaciones').DataTable({
                responsive: true,
                data: reservaciones,
                columns: [
                    {data: 'FECHA', 
                    render: function (data, type, row, meta) {
                        return ` <span class="font-weight-boldest">${dia_nombre}</span>
                            de <span class="font-weight-boldest">${row["HORA_ENTRADA"]}</span> a <span class="font-weight-boldest">${row["HORA_SALIDA"]}</span>
                        `;
                    }
                },
                    {data: 'NOMBRE',
                        render: function(data, type, row, meta) {
                            return `<p class="mb-0">${data}</p><p class="mb-0 text-muted">${row["EMAIL"]}</p>`;
                        }
                    },
                   
                    {data: 'ZONA'},
                    {data: 'TOTAL', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    {data: 'ID'},
                    {data: 'BAHIAS', width: "15%", className: "dt-center", render: function(data, type, full, meta) {
                        let bahias = JSON.parse(data);
                        let size = bahias.length;
                        let bahias_template = "";
                        for (let j = 0; j < size ; j++) {
                            bahias_template += `<span class="font-weight-bold text-dark-75 text-hover-primary d-block"><span class="mr-1">${bahias[j].NOMBRE}.</span> 
                            <span class="mr-1">Jugadores: ${bahias[j].JUGADORES}.</span> 
                            <span class="mr-1">Precio: $${bahias[j].PRECIO}.</span> 
                            ${(bahias[j]?.SERVICIOS || []).length > 0
                            ? `${(bahias[j].SERVICIOS).map (servicio =>{
                                const precioMostrar = servicio?.COSTO ?? servicio?.PRECIO;
                                return precioMostrar !== undefined ? `${servicio?.NOMBRE}: $${precioMostrar}` : '';
                            }).filter(Boolean).join(', ')}`
                            : ''}
                            </span>`;
                            //if(j !== size -1) bahias_template += "<br>";
                        }
                        data = bahias_template;
                        return data;
                    }},
                    {data: 'ID'},
                    {data: 'WHATSAPP'}
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [
                    [0, "desc"] // ORDEN DE TABLA
                ],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(_TOTAL_ registros con estos filtros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                },
                // columnDefs: [
                //     { responsivePriority: 10001, targets: 5 }
                // ],
                columnDefs: [
                    {
                        targets: 4,
                        orderable: false,
                        render: function(data, type, row, meta) { 
                            return `<a href="./?view=golfhub-datos-reserva&menu=golfhub-datos-reserva&id_reserva=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Check-in">
                            <i class="fas fa-calendar-check"></i>
                            </a>
                            `;
                        },
                    }
                ],
            });

            $('#export_print').on('click', function(e) {
                e.preventDefault();
                th.table.button(0).trigger();
            });

            $('#export_copy').on('click', function(e) {
                e.preventDefault();
                th.table.button(1).trigger();
            });

            $('#export_excel').on('click', function(e) {
                e.preventDefault();
                th.table.button(2).trigger();
            });

            $('#export_csv').on('click', function(e) {
                e.preventDefault();
                this.table.button(3).trigger();
            });

            $('#export_pdf').on('click', function(e) {
                e.preventDefault();
                th.table.button(4).trigger();
            });
            $('[data-toggle="tooltip"]').tooltip();

            document.getElementById('busqueda_term').focus();
        },
        async buscarReserva() {
            let url = `${GLOBAL_APISERVER}/private/golfhub/`;
            url += `reservacion/by_id/?id=${this.busqueda_term}`;

            const respReserva = await axios.get(url);
            
            if(respReserva.data.response === 'success'){
                data = respReserva.data.data[0];
                window.location = `./?view=golfhub-checkin&menu=golfhub-checkin&id_reserva=${data.ID}`;
            } else {
                toastr.error('No existe reservación con ese ID')
            }
            console.log(respReserva);
        }
    }
});
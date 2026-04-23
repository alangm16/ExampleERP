axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaActual: 'reportes',
        tableReportes: null,
        tableApelaciones: null,
        filtroTipoReporte: '',
        filtroFechaDesde: '',
        filtroFechaHasta: '',
        tiposReporte: [
            { value: 'comentario', label: 'Comentarios' },
            { value: 'articulo', label: 'Artículos' },
            { value: 'usuario', label: 'Usuarios' }
        ],
        motivosReporte: {
            comentario: [
                { value: 'spam', label: 'Spam' },
                { value: 'inappropriate', label: 'Contenido inapropiado' },
                { value: 'harassment', label: 'Acoso' },
                { value: 'hate', label: 'Discurso de odio' },
                { value: 'violence', label: 'Violencia' },
                { value: 'self-harm', label: 'Autolesión' },
                { value: 'other', label: 'Otro' }
            ],
            articulo: [
                { value: 'spam', label: 'Spam' },
                { value: 'inappropriate', label: 'Contenido inapropiado' },
                { value: 'harassment', label: 'Acoso' },
                { value: 'hate', label: 'Discurso de odio' },
                { value: 'violence', label: 'Violencia' },
                { value: 'self-harm', label: 'Autolesión' },
                { value: 'sexual', label: 'Contenido sexual' },
                { value: 'other', label: 'Otro' }
            ],
            usuario: [
                { value: 'spam', label: 'Spam' },
                { value: 'inappropriate', label: 'Contenido inapropiado' },
                { value: 'harassment', label: 'Acoso' },
                { value: 'hate', label: 'Discurso de odio' },
                { value: 'other', label: 'Otro' }
            ]
        }
    },
    mounted: function() {
        this.cargarReportes();

        const th = this;
        
        // Manejar el select con jQuery
        $(document).on('change', 'select[ref="selectTipoReporte"]', function() {
            const valor = $(this).val();
            th.filtroTipoReporte = valor;
            th.aplicarFiltros();
        });
        
        // Los inputs de fecha solo actualizan las variables, no aplican filtros automáticamente
        $(document).on('change', 'input[v-model="filtroFechaDesde"]', function() {
            const valor = $(this).val();
            th.filtroFechaDesde = valor;
            th.aplicarFiltros();
        });
        
        $(document).on('change', 'input[v-model="filtroFechaHasta"]', function() {
            const valor = $(this).val();
            th.filtroFechaHasta = valor;
            th.aplicarFiltros();
        });
        
        // Manejar el botón filtrar con jQuery
        $(document).on('click', 'button.btn-primary', function(e) {
            e.preventDefault();
            th.aplicarFiltros();
        });
        
        // Manejar el botón limpiar con jQuery
        $(document).on('click', 'button.btn-secondary', function(e) {
            e.preventDefault();
            th.limpiarFiltros();
        });

        $(document).on('click', '.btn-mantener', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            const tipo = $(this).data('tipo');
            if (!Number.isFinite(id) || !tipo) return;
            th.gestionarReporte(id, tipo, 'mantener');
        });

        $(document).on('click', '.btn-eliminar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const id = parseInt($(this).data('id'), 10);
            const tipo = $(this).data('tipo');
            if (!Number.isFinite(id) || !tipo) return;
            th.gestionarReporte(id, tipo, 'eliminar');
        });

    $(document).on('click', '.btn-aprobar-apelacion', function (e) {
        e.preventDefault(); e.stopPropagation();
        const id = parseInt($(this).data('id'), 10);
        if (Number.isFinite(id)) th.gestionarApelacion(id, 'aprobar');
        });

    $(document).on('click', '.btn-rechazar-apelacion', function (e) {
        e.preventDefault(); e.stopPropagation();
        const id = parseInt($(this).data('id'), 10);
        if (Number.isFinite(id)) th.gestionarApelacion(id, 'rechazar');
        });
    },
    watch: {
        // Los watchers de fecha se removieron - solo se aplicarán al hacer clic en "Filtrar"
    },
    methods: {

        cambiarVista: function(vista) {
            if (this.vistaActual === vista) return;

            if (this.tableReportes) {
                this.tableReportes.destroy();
                this.tableReportes = null;
            }
            if (this.tableApelaciones) {
                this.tableApelaciones.destroy();
                this.tableApelaciones = null;
            }

            this.vistaActual = vista;
            this.$nextTick(() => {
                if (vista === 'reportes') {
                    this.cargarReportes();
                } else if (vista === 'apelaciones') {
                    this.cargarApelaciones();
                }
            });
        },

        onTipoReporteChange: function(event) {
            this.filtroTipoReporte = event.target.value;
            this.aplicarFiltros();
        },
        aplicarFiltros: function() {
            if (this.vistaActual === 'reportes') {
                this.cargarReportes();
            } else if (this.vistaActual === 'apelaciones') {
                this.cargarApelaciones();
            }
        },
        limpiarFiltros: function() {
            this.filtroTipoReporte = '';
            this.filtroFechaDesde = '';
            this.filtroFechaHasta = '';
            
            // Limpiar también el select visualmente usando jQuery
            $('select[ref="selectTipoReporte"]').val('').trigger('change');
            
            // Limpiar también los inputs de fecha visualmente usando jQuery
            $('input[v-model="filtroFechaDesde"]').val('');
            $('input[v-model="filtroFechaHasta"]').val('');
            
            this.cargarReportes();
        },

cargarReportes: function() {
    let th = this;
    let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/reportes-abiertos?";
    const params = new URLSearchParams();
    
    if (this.filtroTipoReporte) params.append('filtro_tipo_reporte', this.filtroTipoReporte);
    if (this.filtroFechaDesde) params.append('filtro_fecha_desde', this.filtroFechaDesde);
    if (this.filtroFechaHasta) params.append('filtro_fecha_hasta', this.filtroFechaHasta);
      endpoint += params.toString();
     
      axios.get(endpoint).then(response => {
          if (response.data.response !== 'success') {
            Swal.fire("Error", "No se pudieron cargar los reportes: " + response.data.message, "error");
            return;
        }
        if ($.fn.dataTable.isDataTable('#datatable-reportes')) {
            $('#datatable-reportes').DataTable().destroy();
        }
        th.tableReportes = $('#datatable-reportes').DataTable({
            data: response.data.data,
            pageLength: 50,
            dom: 'lrtip',
            lengthChange: false,
            responsive: true,
            searching: false,
            order: [],
            columns: [
                { data: 'tipo_reporte', className: 'text-center', render: data => `<span class="label label-lg label-light-info label-inline font-weight-bold">${data}</span>` },
                { data: 'fecha_reporte' },
                { data: 'motivo_reporte', render: data => data },
                { data: 'contenido_reportado' },
                { data: 'usuario_reportado' },
                { data: 'usuario_reportante' },
                { data: 'titulo_articulo' },
                { data: 'cantidad_reportes', className: 'text-center', render: data => `<span class="label label-lg label-light-danger label-inline font-weight-bold">${data}</span>` },
                { data: null }
            ],
            language: {
                info: "Mostrando _TOTAL_ reportes",
                infoEmpty: "No se encontraron reportes",
                zeroRecords: "No hay reportes con los filtros aplicados",
                emptyTable: "¡Excelente! No hay reportes abiertos."
            },
            columnDefs: [{
                targets: -1,
                orderable: false,
                render: (data, type, full) => {
                    const tipo = full.tipo_reporte.toLowerCase();
                    const id = full.id_reportado;
                    const url = full.url_contenido || '#';
                    return ` <div class="dropdown"> <button class="btn btn-sm btn-light-primary dropdown-toggle" type="button" data-toggle="dropdown">Acciones</button> <div class="dropdown-menu dropdown-menu-right"> <a class="dropdown-item" href="${url}" target="_blank" rel="noopener">Ir al contenido</a> <div class="dropdown-divider"></div> <button class="dropdown-item btn-mantener" type="button" data-id="${id}" data-tipo="${tipo}">Mantener ${tipo}</button> <button class="dropdown-item btn-eliminar" type="button" data-id="${id}" data-tipo="${tipo}">Eliminar ${tipo}</button> </div> </div>`
                }
            }]
        });
    }).catch(error => Swal.fire("Error Crítico", "Falló la comunicación con el servidor.", "error"));
},
        refrescarTabla: function() {

            this.cargarReportes();
        },
        gestionarReporte: function(id, tipo, accion) {
            let th = this;
            const tipoCapitalizado = tipo.charAt(0).toUpperCase() + tipo.slice(1);
            const confirmacionMsg = accion === 'eliminar'
                ? `¿Estás seguro de que deseas ELIMINAR el ${tipo} y cerrar todos sus reportes?`
                : `¿Estás seguro de que deseas MANTENER el ${tipo} y cerrar todos sus reportes?`;
            
            const titulo = accion === 'eliminar' ? `¡Confirmar Eliminación de ${tipoCapitalizado}!` : `¡Confirmar Aprobación de ${tipoCapitalizado}!`;

            Swal.fire({
                title: titulo,
                text: confirmacionMsg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: `Sí, ${accion}lo`,
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const endpointAccion = GLOBAL_APISERVER + "/private/custom-blogui/resolver-reporte";
                    
                    let postData = {
                        id_reportado: parseInt(id), 
                        tipo_reporte: tipo,
                        accion: accion
                    };
                    if (accion === 'eliminar') {
                        postData.confirmacion = true;
                    }
                    axios.post(endpointAccion, postData)
                        .then(function(response) {
                            if (response.data.response === 'success') {
                                Swal.fire('¡Éxito!', response.data.message, 'success');
                                th.refrescarTabla(); 
                            } else {
                                Swal.fire('Error', response.data.message, 'error');
                            }
                        })
                        .catch(function(error) {
                            Swal.fire('Error de Conexión', 'No se pudo completar la acción. Revisa la consola.', 'error');
                            console.error(`Error al resolver reporte para ${tipo} ${id}:`, error);
                        });
                }
            });
        },
        cargarApelaciones: function() {
            let th = this;
            let endpoint = GLOBAL_APISERVER + "/private/custom-blogui/comentario/apelaciones?";
            const params = new URLSearchParams();
            if (this.filtroTipoReporte) params.append('filtro_tipo_reporte', this.filtroTipoReporte);
            if (this.filtroFechaDesde) params.append('filtro_fecha_desde', this.filtroFechaDesde);
            if (this.filtroFechaHasta) params.append('filtro_fecha_hasta', this.filtroFechaHasta);
            endpoint += params.toString();
            axios.get(endpoint).then(response => {
                if (response.data.response !== 'success') {
                    Swal.fire("Error", "No se pudieron cargar las apelaciones: " + response.data.message, "error");
                    return;
                }
                    if ($.fn.dataTable.isDataTable('#datatable-apelaciones')) {
                    $('#datatable-apelaciones').DataTable().destroy();
                }
        th.tableApelaciones = $('#datatable-apelaciones').DataTable({
                    data: response.data.data,
            pageLength: 50, dom: 'lrtip', lengthChange: false, responsive: true, searching: false, order: [],
            columns: [
                { data: 'tipo_reporte', className: 'text-center', render: d => `<span class="label label-lg label-light-info label-inline font-weight-bold">${d}</span>` },
                { data: 'fecha_apelacion' },
                { data: 'contenido' },
                { data: 'usuario' },
                { data: 'titulo_articulo' },
                { data: 'cantidad_reportes', className: 'text-center', render: data => `<span class="label label-lg label-light-danger label-inline font-weight-bold">${data}</span>` },
                { data: 'texto_apelacion', render: data => `<div style=\"max-width:300px; white-space:normal; font-style:italic;\">\"${data}\"</div>` },
                { data: null }
            ],
            language: { info: "Mostrando _TOTAL_ apelaciones", infoEmpty: "No se encontraron apelaciones", zeroRecords: "No hay apelaciones pendientes.", emptyTable: "No hay apelaciones pendientes en este momento." },
            columnDefs: [{ targets: -1, orderable: false, render: (data, type, full) => ` <div class="dropdown"> <button class="btn btn-sm btn-light-primary dropdown-toggle" type="button" data-toggle="dropdown">Acciones</button> <div class="dropdown-menu dropdown-menu-right"> <button class="dropdown-item btn-aprobar-apelacion" type="button" data-id="${full.id_apelacion}">Restaurar</button> <button class="dropdown-item btn-rechazar-apelacion" type="button" data-id="${full.id_apelacion}">Mantener eliminado</button> </div> </div>` }]
                });
            }).catch(error => Swal.fire("Error Crítico", "Falló la comunicación con el servidor.", "error"));
        },
gestionarApelacion: function (idApelacion, accion) {
  const isAprobar = (accion === 'aprobar');
  const decision  = isAprobar ? 'restaurar' : 'mantener';
  const endpoint  = GLOBAL_APISERVER + "/private/custom-blogui/comentario/resolver-apelacion";
  console.log('[resolver-apelacion] POST ->', endpoint, { id_apelacion: idApelacion, decision });

  Swal.fire({
    title: isAprobar ? 'Restaurar comentario' : 'Mantener eliminado',
    text: isAprobar
      ? 'Se restaurará el comentario y se cerrarán los reportes asociados. ¿Confirmas?'
      : 'Se mantendrá eliminado y se cerrarán los reportes asociados. ¿Confirmas?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Confirmar',
    cancelButtonText: 'Cancelar'
  }).then((res) => {
    if (!res.isConfirmed) return;

    axios.post(endpoint, {
      id_apelacion: parseInt(idApelacion, 10),
      decision: decision
    })
    .then(resp => {
      console.log('[resolver-apelacion] status:', resp.status, 'data:', resp.data);
      if (resp.data && resp.data.response === 'success') {
        Swal.fire('¡Éxito!', resp.data.message || 'Apelación resuelta.', 'success');
        // refresca la lista actual
        if (this.vistaActual === 'apelaciones') this.cargarApelaciones();
        if (this.vistaActual === 'reportes') this.cargarReportes();
      } else {
        Swal.fire('Error', (resp.data && resp.data.message) || 'No fue posible resolver la apelación.', 'error');
      }
    })
    .catch(err => {
      let msg = 'No se pudo completar la acción.';
      if (err.response) {

        console.error('[resolver-apelacion] ERROR RESPUESTA:', err.response.status, err.response.data);
        msg = (err.response.data && err.response.data.message)
          ? `(${err.response.status}) ${err.response.data.message}`
          : `(${err.response.status}) Error del servidor`;
      } else if (err.request) {
        console.error('[resolver-apelacion] ERROR SIN RESPUESTA (Network Error):', err.message, err.request);
        msg = 'Sin respuesta del servidor (revisa URL, protocolo https/http o CORS).';
      } else {
        console.error('[resolver-apelacion] ERROR:', err.message);
        msg = err.message || msg;
      }
      Swal.fire('Error de Conexión', msg, 'error');
    });
  });
},

    },
});

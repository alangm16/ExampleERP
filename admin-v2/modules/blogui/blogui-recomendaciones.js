axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: '#vue-recomendaciones',
    data: {
        currentStep: 1,
        usuariosPrueba: [],
        destinatariosFinales: [],
        totalUsuarios: 0,
        recomendacionesGeneradas: false,
        usuariosSeleccionadosPrueba: new Set(),
        usuariosSeleccionadosFinales: new Set(),
        datosUsuariosPrueba: {},
        datosUsuariosFinales: {}
    },
    mounted: function () {
        let th = this;

        // Inicializar wizard
        th.inicializarWizard();
    },
    methods: {
        inicializarWizard: function () {
            let th = this;

            // BOTÓN GENERAR RECOMENDACIONES (PASO 1)
            $('#btn-iniciar-generacion').on('click', function () {
                th.generarRecomendaciones();
            });

            // NAVEGACIÓN: BOTÓN SIGUIENTE
            $('#btn-wizard-next').off('click').on('click', function () {
                th.handleNext();
            });

            // NAVEGACIÓN: BOTÓN ANTERIOR
            $('#btn-wizard-prev').off('click').on('click', function () {
                if (th.currentStep > 1) {
                    let nuevoPaso = th.currentStep - 1;
                    th.currentStep = nuevoPaso;
                    th.retrocederPaso(nuevoPaso);
                }
            });
        },

        // ============================================
        // PASO 1: GENERAR RECOMENDACIONES
        // ============================================
        generarRecomendaciones: function () {
            let th = this;
            const button = $('#btn-iniciar-generacion');
            const workerUrl = `${GLOBAL_APISERVER}/private/custom-blogui/recomendaciones/procesar-lote/`;
            const statusUrl = `${GLOBAL_APISERVER}/private/custom-blogui/recomendaciones/estado/`;

            let totalUsuarios = 0;
            let usuariosProcesados = 0;

            function procesarLote(pagina = 1) {
                axios.post(workerUrl, { pagina: pagina })
                    .then(response => {
                        const data = response.data;
                        usuariosProcesados += data.procesados;

                        if (totalUsuarios > 0) {
                            const porcentaje = Math.floor((usuariosProcesados / totalUsuarios) * 100);
                            $('#progress-bar').css('width', porcentaje + '%').text(porcentaje + '%');
                            $('#progress-text').text(`Procesados: ${usuariosProcesados} de ${totalUsuarios} usuarios`);
                        }

                        if (data.terminado === false) {
                            procesarLote(pagina + 1);
                        } else {
                            th.recomendacionesGeneradas = true;

                            // Actualizar barra de progreso
                            $('#progress-bar')
                                .removeClass('progress-bar-animated')
                                .css('width', '100%')
                                .css('background-color', '#0048bc')
                                .text('100%');

                            $('#progress-text').html(
                                '<i class="fas fa-check-circle text-primary"></i> ' +
                                '¡Completado! Se generaron recomendaciones para ' +
                                usuariosProcesados + ' usuarios'
                            );

                            // DESHABILITAR PERMANENTEMENTE EL BOTÓN
                            button.prop('disabled', true)
                                .removeClass('btn-primary')
                                .addClass('btn-primary')
                                .html('<i class="fas fa-check-circle"></i> Recomendaciones generadas');

                            // HABILITAR BOTÓN SIGUIENTE
                            $('#btn-wizard-next').prop('disabled', false);

                            // Notificación de éxito
                            Swal.fire({
                                icon: 'success',
                                title: '¡Completado!',
                                text: `Se generaron recomendaciones para ${usuariosProcesados} usuarios`,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error procesando lote:', error);

                        //RESTAURAR BOTÓN SOLO EN CASO DE ERROR (para que pueda reintentar)
                        button.prop('disabled', false)
                            .html('<i class="fas fa-sync"></i> Generar recomendaciones');

                        $('#progress-container').addClass('d-none');

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'El proceso falló. Intenta nuevamente.'
                        });
                    });
            }

            //INICIAR GENERACIÓN
            button.prop('disabled', true)
                .html('<i class="fa fa-spinner fa-spin"></i> Generando...');

            $('#progress-container').removeClass('d-none');
            $('#btn-wizard-next').prop('disabled', true);

            // Obtener total de usuarios
            axios.get(statusUrl)
                .then(res => {
                    totalUsuarios = res.data.data.total_a_procesar;
                    th.totalUsuarios = totalUsuarios;

                    if (totalUsuarios === 0) {
                        button.prop('disabled', false)
                            .html('<i class="fas fa-sync"></i> Generar recomendaciones');

                        $('#progress-container').addClass('d-none');

                        Swal.fire({
                            icon: 'info',
                            title: 'Sin usuarios',
                            text: 'No se encontraron usuarios activos para generar recomendaciones.'
                        });
                        return;
                    }

                    //Iniciar proceso por lotes
                    procesarLote(1);
                })
                .catch(err => {
                    console.error('Error obteniendo estado:', err);

                    button.prop('disabled', false)
                        .html('<i class="fas fa-sync"></i> Generar recomendaciones');

                    $('#progress-container').addClass('d-none');

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo obtener el total de usuarios.'
                    });
                });
        },

        // NAVEGACIÓN
        handleNext: function () {
            let th = this;

            if (th.currentStep === 1) {
                // Validar que se hayan generado recomendaciones
                if (!th.recomendacionesGeneradas) {
                    Swal.fire('Atención', 'Primero debes generar las recomendaciones', 'warning');
                    return;
                }
                // Avanzar al paso 2 y cargar usuarios de prueba
                th.currentStep = 2;
                th.avanzarPaso(2);
                th.cargarUsuariosPrueba();
            } else if (th.currentStep === 2) {
                // Validar selección de usuarios de prueba
                const seleccionadosPrueba = $('.row-checkbox-test:checked').length;
                if (seleccionadosPrueba === 0) {
                    Swal.fire('Atención', 'Debes seleccionar al menos un usuario de prueba', 'warning');
                    return;
                }
                // Guardar usuarios de prueba
                th.guardarUsuariosPrueba();
            } else if (th.currentStep === 3) {
                th.validarPaso3();
            }
        },

        // ============================================
        // PASO 2: USUARIOS DE PRUEBA
        // ============================================
        cargarUsuariosPrueba: function () {
            let th = this;

            th.usuariosSeleccionadosPrueba.clear();
            th.datosUsuariosPrueba = {};

            //MOSTRAR LOADER DENTRO DE LA TABLA (sin afectar scroll)
            const tableWrapper = $('#datatable-test').closest('.table-responsive');
            const loadingHTML = `
                <div class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        <p class="mt-3 text-muted">Cargando usuarios...</p>
                    </div>
                </div>
            `;

            // Guardar HTML original para restaurar
            const originalTableHTML = `
                <table class="table table-hover table-bordered" id="datatable-test">
                    <thead class="thead-light">
                        <tr>
                            <th width="50" class="no-sort"><input type="checkbox" id="select-all-checkbox-test"></th>
                            <th>Nombre</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            `;

            // Reemplazar tabla con loader
            tableWrapper.html(loadingHTML);

            axios.get(`${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/`)
                .then(response => {
                    const usuarios = response.data.data;

                    // Restaurar estructura de tabla
                    tableWrapper.html(originalTableHTML);

                    if ($.fn.DataTable.isDataTable('#datatable-test')) {
                        $('#datatable-test').DataTable().destroy();
                    }

                    const tableTest = $('#datatable-test').DataTable({
                        data: usuarios,
                        pageLength: 10,
                        columns: [
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                render: function (data, type, row) {
                                    const isChecked = th.usuariosSeleccionadosPrueba.has(row.ID) ? 'checked' : '';
                                    th.datosUsuariosPrueba[row.ID] = {
                                        id: row.ID,
                                        nombre: row.NOMBRE,
                                        email: row.EMAIL
                                    };
                                    return `
                                        <input type="checkbox"
                                            class="row-checkbox-test"
                                            data-user-id="${row.ID}"
                                            data-user-name="${row.NOMBRE}"
                                            data-user-email="${row.EMAIL}"
                                            ${isChecked}>
                                    `;
                                }
                            },
                            { data: 'NOMBRE' },
                            { data: 'EMAIL' }
                        ],
                        columnDefs: [
                            { targets: 0, orderable: false, className: 'no-sort' }
                        ],
                        footerCallback: function (row, data, start, end, display) { },
                        language: {
                            search: "Buscar:",
                            lengthMenu: "Mostrar _MENU_ registros",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios"
                        },
                        drawCallback: function () {
                            th.restaurarSeleccionesPrueba();
                        }
                    });

                    th.setupCheckboxHandlersPrueba(tableTest);
                })
                .catch(error => {
                    // Restaurar tabla en caso de error
                    tableWrapper.html(originalTableHTML);
                    console.error(error);
                    Swal.fire('Error', 'No se pudieron cargar usuarios de prueba', 'error');
                });
        },

        setupCheckboxHandlersPrueba: function (table) {
            let th = this;

            $('#select-all-checkbox-test').off('change').on('change', function () {
                const isChecked = $(this).prop('checked');
                const tableData = table.rows({ search: 'applied' }).data();

                tableData.each(function (row) {
                    const userId = parseInt(row.ID);
                    if (isChecked) {
                        th.usuariosSeleccionadosPrueba.add(userId);
                    } else {
                        th.usuariosSeleccionadosPrueba.delete(userId);
                    }
                });

                $('.row-checkbox-test:visible').prop('checked', isChecked);
                th.actualizarContadorPrueba();
            });

            $(document).off('change', '.row-checkbox-test').on('change', '.row-checkbox-test', function () {
                const userId = parseInt($(this).data('user-id'));
                const isChecked = $(this).prop('checked');

                if (isChecked) {
                    th.usuariosSeleccionadosPrueba.add(userId);
                } else {
                    th.usuariosSeleccionadosPrueba.delete(userId);
                    $('#select-all-checkbox-test').prop('checked', false);
                }

                th.actualizarContadorPrueba();
            });

            $('#btn-enviar-pruebas').off('click').on('click', function () {
                th.enviarCorreosPrueba();
            });
        },

        restaurarSeleccionesPrueba: function () {
            let th = this;
            $('.row-checkbox-test:visible').each(function () {
                const userId = parseInt($(this).data('user-id'));
                $(this).prop('checked', th.usuariosSeleccionadosPrueba.has(userId));
            });

            const table = $('#datatable-test').DataTable();
            const visibleIds = [];
            table.rows({ search: 'applied' }).data().each(function (row) {
                visibleIds.push(row.ID);
            });

            const allVisibleSelected = visibleIds.length > 0 && visibleIds.every(id => th.usuariosSeleccionadosPrueba.has(id));
            $('#select-all-checkbox-test').prop('checked', allVisibleSelected && visibleIds.length > 0);
        },

        actualizarContadorPrueba: function () {
            let th = this;
            const table = $('#datatable-test').DataTable();
            const total = table.rows({ search: 'applied' }).count();
            const seleccionados = th.usuariosSeleccionadosPrueba.size;
            $('#selected-count-test').text(`${seleccionados} de ${total} usuarios seleccionados`);
        },

        guardarUsuariosPrueba: function () {
            let th = this;
            th.usuariosPrueba = [];
            th.usuariosSeleccionadosPrueba.forEach(userId => {
                if (th.datosUsuariosPrueba[userId]) {
                    th.usuariosPrueba.push(th.datosUsuariosPrueba[userId]);
                }
            });
        },

        enviarCorreosPrueba: function () {
            let th = this;
            th.guardarUsuariosPrueba();

            if (th.usuariosPrueba.length === 0) {
                Swal.fire('Atención', 'Debes seleccionar usuarios de prueba', 'warning');
                return;
            }

            const idsUsuarios = th.usuariosPrueba.map(u => u.id);

            Swal.fire({
                title: 'Enviando correos de prueba',
                html: `
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;"></div>
                        <p class="mb-0">Se enviarán correos a <strong>${idsUsuarios.length}</strong> usuarios</p>
                        <small class="text-muted">Por favor espera, esto puede tomar unos segundos...</small>
                    </div>
                `,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                customClass: {
                    popup: 'swal2-no-border'
                }
            });

            axios.post(`${GLOBAL_APISERVER}/private/custom-blogui/recomendaciones/enviar-prueba/`, {
                usuarios_prueba: idsUsuarios
            })
                .then(response => {
                    Swal.close();
                    const data = response.data;

                    // Construir detalles HTML
                    let detallesHTML = '';
                    if (data.detalles && data.detalles.length > 0) {
                        detallesHTML = '<hr><div style="max-height: 200px; overflow-y: auto; text-align: left;"><small><strong>Detalles:</strong><br>';
                        data.detalles.forEach(detalle => {
                            detallesHTML += `<strong>${detalle.usuario}</strong>: ${detalle.mensaje}<br>`;
                        });
                        detallesHTML += '</small></div>';
                    }

                    Swal.fire({
                        icon: data.errores > 0 ? 'warning' : 'success',
                        title: 'Pruebas completadas',
                        html: `
                            <strong>Enviados exitosamente:</strong> ${data.enviados}<br>
                            <strong>Errores:</strong> ${data.errores}<br>
                            <strong>Total procesados:</strong> ${data.total}
                            ${detallesHTML}
                        `,
                        confirmButtonText: 'Paso 3',
                        width: '600px'
                    }).then(() => {
                        th.currentStep = 3;
                        th.avanzarPaso(3);
                        th.cargarDestinatariosFinales();
                    });
                })
                .catch(error => {
                    Swal.close();
                    console.error('Error enviando pruebas:', error);

                    let mensajeError = 'No se pudieron enviar las pruebas.';
                    if (error.response && error.response.data) {
                        mensajeError += ' ' + (error.response.data.message || '');
                    }

                    Swal.fire('Error', mensajeError, 'error');
                });
        },

        // ============================================
        // PASO 3: DESTINATARIOS FINALES
        // ============================================
        cargarDestinatariosFinales: function () {
            let th = this;

            th.usuariosSeleccionadosFinales.clear();
            th.datosUsuariosFinales = {};

            axios.get(`${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/`)
                .then(response => {
                    const usuarios = response.data.data;

                    if ($.fn.DataTable.isDataTable('#datatable-destinatarios')) {
                        $('#datatable-destinatarios').DataTable().destroy();
                    }

                    const tableDestinatarios = $('#datatable-destinatarios').DataTable({
                        data: usuarios,
                        pageLength: 10,
                        columns: [
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                render: function (data, type, row) {
                                    const isChecked = th.usuariosSeleccionadosFinales.has(row.ID) ? 'checked' : '';
                                    th.datosUsuariosFinales[row.ID] = {
                                        id: row.ID,
                                        nombre: row.NOMBRE,
                                        email: row.EMAIL
                                    };
                                    return `<input type="checkbox" class="row-checkbox" data-user-id="${row.ID}" data-user-name="${row.NOMBRE}" data-user-email="${row.EMAIL}" ${isChecked}>`;
                                }
                            },
                            { data: 'NOMBRE' },
                            { data: 'EMAIL' }
                        ],
                        columnDefs: [
                            { targets: 0, orderable: false, className: 'no-sort' }
                        ],
                        footerCallback: function (row, data, start, end, display) { },
                        language: {
                            search: "Buscar:",
                            lengthMenu: "Mostrar _MENU_ registros",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios"
                        },
                        drawCallback: function () {
                            th.restaurarSeleccionesFinales();
                        }
                    });

                    th.setupCheckboxHandlersFinales(tableDestinatarios);
                })
                .catch(error => {
                    console.error(error);
                    Swal.fire('Error', 'No se pudieron cargar destinatarios', 'error');
                });
        },

        setupCheckboxHandlersFinales: function (table) {
            let th = this;

            $('#select-all-checkbox').off('change').on('change', function () {
                const isChecked = $(this).prop('checked');
                const tableData = table.rows({ search: 'applied' }).data();

                tableData.each(function (row) {
                    const userId = parseInt(row.ID); // Ensure integer
                    if (isChecked) {
                        th.usuariosSeleccionadosFinales.add(userId);
                    } else {
                        th.usuariosSeleccionadosFinales.delete(userId);
                    }
                });

                $('.row-checkbox:visible').prop('checked', isChecked);
                th.actualizarContador();
            });

            $(document).off('change', '.row-checkbox').on('change', '.row-checkbox', function () {
                const userId = parseInt($(this).data('user-id'));
                const isChecked = $(this).prop('checked');

                if (isChecked) {
                    th.usuariosSeleccionadosFinales.add(userId);
                } else {
                    th.usuariosSeleccionadosFinales.delete(userId);
                    $('#select-all-checkbox').prop('checked', false);
                }

                th.actualizarContador();
            });
        },

        restaurarSeleccionesFinales: function () {
            let th = this;
            $('.row-checkbox:visible').each(function () {
                const userId = parseInt($(this).data('user-id'));
                $(this).prop('checked', th.usuariosSeleccionadosFinales.has(userId));
            });

            const table = $('#datatable-destinatarios').DataTable();
            const visibleIds = [];
            table.rows({ search: 'applied' }).data().each(function (row) {
                visibleIds.push(row.ID);
            });

            const allVisibleSelected = visibleIds.length > 0 && visibleIds.every(id => th.usuariosSeleccionadosFinales.has(id));
            $('#select-all-checkbox').prop('checked', allVisibleSelected && visibleIds.length > 0);
        },

        actualizarContador: function () {
            let th = this;
            const table = $('#datatable-destinatarios').DataTable();
            const total = table.rows({ search: 'applied' }).count();
            const seleccionados = th.usuariosSeleccionadosFinales.size;
            $('#selected-count').text(`${seleccionados} de ${total} usuarios seleccionados`);
        },

        validarPaso3: function () {
            let th = this;

            if (th.usuariosSeleccionadosFinales.size === 0) {
                Swal.fire('Atención', 'Debes seleccionar al menos un destinatario', 'warning');
                return;
            }

            th.destinatariosFinales = [];
            th.usuariosSeleccionadosFinales.forEach(userId => {
                if (th.datosUsuariosFinales[userId]) {
                    th.destinatariosFinales.push(th.datosUsuariosFinales[userId]);
                }
            });

            th.currentStep = 4;
            th.avanzarPaso(4);
            th.mostrarConfirmacion();
        },

        //=============================================
        //PASO 4: CONFIRMACIÓN
        //=============================================
        mostrarConfirmacion: function () {
            let th = this;
            const totalDestinatarios = th.destinatariosFinales.length;
            const fechaActual = new Date().toLocaleDateString('es-MX', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            $('#total-destinatarios-confirmacion').text(totalDestinatarios);
            $('#total-correos-alerta').text(totalDestinatarios);
            $('#fecha-envio-confirmacion').text(fechaActual);

            $('#btn-confirmar-envio').off('click').on('click', function () {
                th.iniciarEnvioMasivo();
            });
        },

        iniciarEnvioMasivo: function () {
            let th = this;
            Swal.fire({
                title: '¿Confirmar envío masivo?',
                html: `Se enviarán <strong>${th.destinatariosFinales.length}</strong> correos de recomendaciones.<br><small class="text-muted">Esta acción no se puede deshacer.</small>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#0048bc',
                cancelButtonColor: '#F64E60'
            }).then((result) => {
                if (result.isConfirmed) {
                    th.currentStep = 5;
                    th.avanzarPaso(5);
                    th.enviarCorreosMasivos();
                }
            });
        },

        enviarCorreosMasivos: function () {
            let th = this;
            const idsSeleccionados = th.destinatariosFinales.map(u => u.id);
            const totalDestinatarios = idsSeleccionados.length;

            let totalEnviados = 0;
            let totalErrores = 0;
            let detallesErrores = [];
            const tiempoInicio = Date.now();

            $('#stat-pendientes').text(totalDestinatarios);

            function procesarLoteEnvio(pagina = 1) {
                axios.post(`${GLOBAL_APISERVER}/private/custom-blogui/usuarios/verificados/enviar-recomendaciones-lote/`, {
                    usuarios_seleccionados: idsSeleccionados,
                    pagina: pagina
                })
                    .then(response => {
                        const data = response.data;
                        //resultados acumulados
                        totalEnviados += data.enviados || 0;
                        totalErrores += data.errores || 0;

                        // se agregan detalles de errores si existen
                        if (data.detalles && Array.isArray(data.detalles)) {
                            detallesErrores = detallesErrores.concat(data.detalles);
                        }

                        // calculo de estadusticas
                        const procesados = totalEnviados + totalErrores;
                        const porcentaje = Math.min(100, Math.floor((procesados / totalDestinatarios) * 100));
                        const pendientes = Math.max(0, totalDestinatarios - procesados);

                        $('#progress-bar-envio').css('width', porcentaje + '%').text(porcentaje + '%');
                        $('#progress-text-envio').text(`Procesados: ${procesados} de ${totalDestinatarios}`);
                        $('#stat-enviados').text(totalEnviados);
                        $('#stat-errores').text(totalErrores);
                        $('#stat-pendientes').text(pendientes);

                        if (data.terminado === false) {
                            procesarLoteEnvio(pagina + 1);
                        } else {
                            $('#progress-bar-envio').removeClass('progress-bar-animated').css('width', '100%').text('100%').css('background-color', '#0048bc');
                            const tiempoFin = Date.now();
                            const duracionSegundos = Math.floor((tiempoFin - tiempoInicio) / 1000);

                            setTimeout(() => {
                                th.mostrarResultados(totalEnviados, totalErrores, totalDestinatarios, duracionSegundos, detallesErrores);
                            }, 500);
                        }
                    })
                    .catch(error => {
                        console.error('Error en lote de envio (pagina ' + pagina + '):', error);
                        // Mostrar error pero continuar mostrando resultados parciales
                        const tiempoFin = Date.now();
                        const duracionSegundos = Math.floor((tiempoFin - tiempoInicio) / 1000);

                        Swal.fire({
                            icon: 'error',
                            title: 'Error en el envío',
                            html: `
                            Ocurrió un error durante el proceso en la página ${pagina}.<br>
                            <small class="text-muted">Enviados hasta ahora: ${totalEnviados}</small>
                        `,
                            confirmButtonText: 'Ver resultados parciales'
                        }).then(() => {
                            // Mostrar resultados parciales
                            th.mostrarResultados(totalEnviados, totalErrores, totalDestinatarios, duracionSegundos, detallesErrores);
                        });
                    });
            }
            procesarLoteEnvio(1);
        },

        mostrarResultados: function (enviados, errores, total, duracion, detalles) {
            let th = this;

            $('#progress-envio-container').addClass('d-none');
            $('#resultado-final-container').removeClass('d-none');

            // Actualizar valores
            $('#result-total').text(total);
            $('#result-enviados').text(enviados);
            $('#result-errores').text(errores);
            $('#result-duracion').text(duracion + 's');

            // Mostrar notificación final
            Swal.fire({
                icon: errores > 0 ? 'warning' : 'success',
                title: 'Envío Completado',
                html: `
                    <strong>Total procesados:</strong> ${total}<br>
                    <strong>Enviados exitosamente:</strong> ${enviados}<br>
                    <strong>Errores:</strong> ${errores}<br>
                    <strong>Duración:</strong> ${duracion}s
                `,
                confirmButtonText: 'Aceptar'
            });
        },



        // ============================================
        // NAVEGACIÓN ENTRE PASOS
        // ============================================
        avanzarPaso: function (step) {
            let th = this;

            $('.wizard-content').addClass('d-none');
            $(`#step-${step}`).removeClass('d-none');

            $('.wizard-step').removeClass('active');
            $(`.wizard-step[data-step="${step}"]`).addClass('active');

            for (let i = 1; i < step; i++) {
                $(`.wizard-step[data-step="${i}"]`).addClass('completed');
            }

            if (step > 1) {
                $('#btn-wizard-prev').removeClass('d-none');
            } else {
                $('#btn-wizard-prev').addClass('d-none');
            }

            if (step === 4 || step === 5 || step === 2) {
                $('#btn-wizard-next').addClass('d-none');
            } else {
                $('#btn-wizard-next').removeClass('d-none');
            }
        },

        retrocederPaso: function (step) {
            let th = this;

            $('.wizard-content').addClass('d-none');
            $(`#step-${step}`).removeClass('d-none');

            $('.wizard-step').removeClass('active completed');
            for (let i = 1; i <= step; i++) {
                if (i === step) {
                    $(`.wizard-step[data-step="${i}"]`).addClass('active');
                } else {
                    $(`.wizard-step[data-step="${i}"]`).addClass('completed');
                }
            }

            if (step === 1) {
                $('#btn-wizard-prev').addClass('d-none');
            }

            if (step === 4 || step === 5) {
                $('#btn-wizard-next').addClass('d-none');
            } else {
                $('#btn-wizard-next').removeClass('d-none');
            }
        }
    }
});

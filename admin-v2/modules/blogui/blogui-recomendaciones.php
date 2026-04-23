<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <a onclick="window.history.back();"
                class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
                data-placement="top" data-original-title="Regresar">
                <i class="far fa-caret-square-left"></i>
            </a>
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Recomendaciones</h5>
        </div>
    </div>
</div>

<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-recomendaciones"
    style="padding: 0px; position: relative; top: 15px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-body">

                    <!-- Pasos de progreso (5 pasos) -->
                    <div class="wizard-steps d-flex justify-content-between mb-5 position-relative">
                        <div class="wizard-step active" data-step="1">
                            <div class="step-circle">1</div>
                            <div class="step-label">Generar recomendaciones</div>
                        </div>
                        <div class="wizard-step" data-step="2">
                            <div class="step-circle">2</div>
                            <div class="step-label">Pruebas de envío</div>
                        </div>
                        <div class="wizard-step" data-step="3">
                            <div class="step-circle">3</div>
                            <div class="step-label">Destinatarios</div>
                        </div>
                        <div class="wizard-step" data-step="4">
                            <div class="step-circle">4</div>
                            <div class="step-label">Confirmación</div>
                        </div>
                        <div class="wizard-step" data-step="5">
                            <div class="step-circle">5</div>
                            <div class="step-label">Resultado</div>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- PASO 1: GENERAR RECOMENDACIONES -->
                    <!-- ============================================ -->
                    <div class="wizard-content" id="step-1">
                        <div class="text-center py-5">
                            <h3 class="mb-3">Generar Recomendaciones</h3>
                            <p class="text-muted mb-5">
                                Genera las recomendaciones personalizadas para tus usuarios antes de enviar los correos
                            </p>

                            <div class="mb-4">
                                <i class="fas fa-magic fa-4x text-primary mb-3"></i>
                            </div>

                            <button class="btn btn-primary mr-2" id="btn-iniciar-generacion">
                                <i class="fas fa-sync"></i> Generar
                            </button>

                            <div class="mt-4 d-none" id="progress-container">
                                <div class="progress" style="height: 30px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated"
                                        role="progressbar" id="progress-bar" style="width: 0%">0%</div>
                                </div>
                                <p class="text-muted mt-2" id="progress-text">Procesando...</p>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- PASO 2: PRUEBAS DE ENVIO -->
                    <!-- ============================================ -->
                    <div class="wizard-content d-none" id="step-2">
                        <h5 class="mb-3">Seleccionar usuarios de prueba</h5>
                        <p class="text-muted mb-4">
                            Selecciona usuarios para enviar correos de prueba y verificar que todo funcione
                            correctamente
                        </p>

                        <div class="alert alert-primary mb-4">
                            <i class="fas fa-info-circle mr-2"></i>
                            Los correos de prueba se enviarán solo a los usuarios seleccionados aquí.
                            Esto te permite verificar el formato y contenido antes del envío masivo.
                        </div>

                        <p class="text-muted mb-3" id="selected-count-test">0 de 0 usuarios seleccionados</p>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="datatable-test">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="select-all-checkbox-test">
                                        </th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <div class="mt-4 text-center">
                            <button class="btn btn-primary" id="btn-enviar-pruebas">
                                <i class="fas fa-paper-plane"></i> Enviar
                            </button>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- PASO 3: DESTINATARIOS FINALES -->
                    <!-- ============================================ -->
                    <div class="wizard-content d-none" id="step-3">
                        <h5 class="mb-3">Seleccionar destinatarios</h5>
                        <p class="text-muted mb-4">
                            Selecciona los usuarios que recibirán las recomendaciones por correo
                        </p>

                        <p class="text-muted mb-3" id="selected-count">0 de 0 usuarios seleccionados</p>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="datatable-destinatarios">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50" class="no-sort">
                                            <input type="checkbox" id="select-all-checkbox">
                                        </th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- PASO 4: CONFIRMACION DE ENVIO  -->
                    <!-- ============================================ -->

                    <div class="wizard-content d-none" id="step-4">
                        <h5 class="mt-3">Confirmación de envío</h5>
                        <p class="text-muted mb-4">
                            Revisa los detalles antes de enviar las recomendaciones
                        </p>

                        <!-- Resumen del envío -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5 class="text-primary mb-3">Asunto del correo</h5>
                                        <h6 class="font-weight-bold">¡Tenemos nuevos bloguis para ti!</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="text-primary mb-3">Total de destinatarios</h6>
                                        <h4 class="font-weight-bold" id="total-destinatarios-confirmacion">0</h4>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="text-primary mb-3">Fecha de envío</h5>
                                        <h6 class="font-weight-bold" id="fecha-envio-confirmacion">-</h6>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Botón de confirmación -->
                        <div class="text-center">
                            <button class="btn btn-primary mr-2" id="btn-confirmar-envio">
                                <i class="fas fa-paper-plane"></i> Enviar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- PASO 5: RESULTADO DEL ENVIO  -->
                <!-- ============================================ -->
                <div class="wizard-content d-none" id="step-5">
                    <h5 class="mb-3 text-center">Envío de Recomendaciones</h5>
                    <p class="text-muted mb-4 text-center">
                        Procesando el envío de correos...
                    </p>

                    <!-- Progreso de envío -->
                    <div class="mt-4 mx-4 mb-5" id="progress-envio-container">
                        <div class="progress" style="height: 30px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                role="progressbar" id="progress-bar-envio" style="width: 0%">0%</div>
                        </div>
                        <p class="text-muted text-center mt-2" id="progress-text-envio">Procesando envíos...</p>

                        <!-- Estadísticas en tiempo real -->
                        <div class="row mt-4">
                            <div class="col-md-4 text-center">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h3 class="text-primary mb-0" id="stat-enviados">0</h3>
                                        <small class="text-muted">Enviados</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h3 class="text-primary mb-0" id="stat-errores">0</h3>
                                        <small class="text-muted">Errores</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h3 class="text-primary mb-0" id="stat-pendientes">0</h3>
                                        <small class="text-muted">Pendientes</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resultado final (se muestra al terminar) -->
                    <div class="mt-5 d-none mx-8 mb-5" id="resultado-final-container">
                        <div class="card border-primary bg-light">
                            <div class="card-header text-white" style="background-color: #0048bc;">
                                <h5 class="mb-0"><i class="fas fa-check-circle"></i> Envío Completado</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <h3 class="text-primary" id="result-total">0</h3>
                                        <small class="text-body">Total procesados</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h3 class="text-primary" id="result-enviados">0</h3>
                                        <small class="text-body">Enviados exitosamente</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h3 class="text-primary" id="result-errores">0</h3>
                                        <small class="text-body">Errores</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h3 class="text-primary" id="result-duracion">0s</h3>
                                        <small class="text-body">Duración</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- Footer con lo botones de navegación -->
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-primary d-none" id="btn-wizard-prev">
                        <i class="fas fa-arrow-left"></i> Anterior
                    </button>
                    <button type="button" class="btn btn-primary ml-auto" id="btn-wizard-next">
                        Siguiente <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

            </div>
            <!--end::Card-->
        </div>
    </div>
</div>

<style>
.card-body .dataTables_filter label {
    width: 60% !important;
}

.swal2-confirm {
    background-color: #0048bc !important;
    border-color: #0048bc !important;
}
/* Estilos para los pasos en el wizard */
.wizard-steps {
    padding: 0 20px;
}

.wizard-step {
    text-align: center;
    flex: 1;
    position: relative;
    z-index: 1;
}

.wizard-step::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 50%;
    width: 100%;
    height: 2px;
    background: #E4E6EF;
    z-index: -1;
}

.wizard-step:last-child::before {
    display: none;
}

.step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #E4E6EF;
    color: #7E8299;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin: 0 auto;
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
}

.wizard-step.active .step-circle {
    background: #0048bc;
    color: white;
    box-shadow: 0 0 0 4px rgba(0, 72, 188, 0.2);
}

.wizard-step.completed .step-circle {
    background: #cfe2ff;
    color: #0048bc;
    box-shadow: 0 0 0 3px rgba(0, 72, 188, 0.1);
}

.wizard-step.completed .step-circle::after {
    font-weight: bold;
}

.step-label {
    margin-top: 10px;
    font-size: 12px;
    color: #7E8299;
    font-weight: 500;
}

.wizard-step.active .step-label {
    color: #0048bc;
    font-weight: 600;
}

.wizard-step.completed .step-label {
    color: #0048bc;
}

/* Estilos checkbox */
#datatable-destinatarios th input[type="checkbox"],
#datatable-destinatarios td input[type="checkbox"],
#datatable-test th input[type="checkbox"],
#datatable-test td input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.bg-light-success {
    background-color: #C9F7F5 !important;
}

.bg-light-danger {
    background-color: #FFE2E5 !important;
}

#btn-iniciar-generacion.completed {
    background-color: #9eb9e6 !important;
    border-color: #9eb9e6 !important;
}
th.no-sort::before,
th.no-sort::after,
th.sorting_disabled::before,
th.sorting_disabled::after {
    display: none !important;
    content: none !important;
}
</style>
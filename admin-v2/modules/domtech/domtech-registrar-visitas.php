<style>
.paseo-seleccionado {
    background-color: #007bff; /* Cambia esto al color que desees para resaltar */
    color: #000; /* Cambia esto al color de texto deseado */
}
@media (max-width: 767px) { 
    .datos{
        position: sticky;
        top: 55px;
        z-index: 10;

    }
 }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

<!--begin::Content  -->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="rv_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Registrar visita
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Entry-->
    <div class="d-flex justify-content-center align-items-center mt-5">
        <!-- begin::Container -->
        <div class="container d-flex justify-content-between row">
            <!-- begin::Input and ListGroup -->
            <div class="col-sm-12 col-12 col-md-3 input-listgroup-container datos order-md-1 order-0 pt-0" style="width: 20%;" v-cloak>
                <div class="card py-5 px-5">
                    <label class="fw-bold d-md-none" style="font-size: 1.4rem;">Datos de visitante</label>
                    <div class="d-sm-flex d-flex d-md-inline">
                        <div class="form-group col-sm-6 col-6 col-md-12 px-0" style="width: 100%; margin-left: 8px;">
                            <label for="NumeroCasa" style="font-size: 1.4rem;">No. casa:</label>
                            <input v-model="paseo.numeroCasa" type="number" class="form-control" id="numCasa" placeholder="No. casa" :style="{ fontSize: '16px', ...estilosNumCasa }" maxlength="4">
                        </div>
                        <div class="form-group col-sm-6 col-6 col-md-12 px-0" style="width: 100%; margin-left: 8px;">
                            <label for="FolioQR" style="font-size: 1.4rem;">Folio:</label>
                            <input v-model="FolioQR" type="number" class="form-control" id="FolioQR" placeholder="No. folio" :style="{ fontSize: '16px', ...estilosFolio }">
                        </div>
                    </div>
                    <div class="d-flex flex-row-reverse d-md-none m-2">
                        <button class="btn btn-primary btn-sm me-3" @click="validarCampos" :disabled="paseo.numeroCasa === '' || paseo.paseo === ''" style="font-size: 1.4rem;">Continuar</button>
                    </div>
                    <div class="form-group d-none d-lg-block" style="width: 90%; border-top: 1px solid #ccc; padding-top: 1rem; margin-left: 8px;">
                        <label for="InfoVisita" style="font-size: 1.4rem;">Resumen:</label>
                        <!-- begin::ListGroup -->
                        <div class="card" style="width: 100%;">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item" style="font-size: 1.4rem;">Paseo: <span style="margin-left: 1rem; font-weight: bold;">{{paseo.paseo}}</span> </li>
                                <li class="list-group-item" style="font-size: 1.4rem;">No. casa: <span style="margin-left: 1rem; font-weight: bold;">{{paseo.numeroCasa}}</span> </li>
                                <div id="qr" style="display: none;"></div>
                                <li class="list-group-item" style="font-size: 1.4rem;">Folio QR: <span style="margin-left: 1rem; font-weight: bold;">{{FolioQR}}</span></li>
                            </ul>
                        </div>
                        <!-- end::ListGroup -->
                    </div>
                </div>
                
            </div>
            <!-- end::Input and ListGroup -->

            <!-- begin::Cards -->
            <div class="cards-container col-sm-12 col-12 col-md-9 order-md-0 order-1" style="width: 80%;">
                <div class="card py-5 px-5">
                    <div class="row justify-content-center flex-wrap" id="paseosCards">
                        <div class="col-md-3 col-lg-s col-sm-4 col-xs-2 mb-3 px-3" @click="asignarPaseo(paseo)" v-for="paseo in paseosData" :key="paseo.ID" v-cloak>
                            <div v-bind:id="'select-' + paseo.PASEO" class="card border-primary" style="width: 100%; height: 6rem; cursor: pointer;">
                                <div class="card-body text-primary">
                                    <p class="card-title text-center fw-bold" style="font-size: 1.4rem; font-weight: 500;">{{ paseo.PASEO | ultimoNombre }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end::Cards -->

            
        </div>
        <!-- end::Container -->
    </div>
    <!-- Botones -->
    <div class="container mt-3" v-cloak>
        <button class="btn btn-primary btn-xl me-3 d-none d-md-block" @click="validarCampos" :disabled="paseo.numeroCasa === '' || paseo.paseo === ''" style="font-size: 1.4rem;">Continuar</button>
        <!-- <button class="btn btn-primary btn-xl" @click="Registrar" style="font-size: 1.4rem;" :disabled="FolioQR === '' || visita.amberso === '' || visita.reverso === '' ">Registrar</button> -->
        <!-- <button @click="crearQR">Prueba</button> -->
    </div>
    <!--end::Entry-->
    <!--begin::ModalFoto-->
    <div class="modal fade" id="FotoModal" aria-hidden="true" aria-labelledby="ModalFoto" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5">Tomar foto {{ tipoDeFoto }}</h1>
                    <button type="button" @click="cerrarModal" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close" style="border: none;"><span class="fas fa-times fa-2x text-white" aria-hidden="true" style="border: none;"></span></button>
                </div>
                <div class="modal-body">
                    <!-- begin::Espacio para tomar foto -->
                    <div class="d-flex justify-content-center">
                        <video ref="camera" v-if="cameraVisible" style="max-width: 100%;" autoplay playsinline muted></video>
                    </div>
                    <!-- Previsualización de la foto -->
                    <div class="d-flex justify-content-center mt-2">
                        <img id="photo" alt="Foto tomada" style="max-width: 100%;">
                    </div>
                    <div class="d-flex justify-content-center mt-2">
                        <button class="btn btn-primary" id="capture" @click="capturePhoto">Tomar Foto {{ tipoDeFoto }}</button>
                    </div>
                    <!-- end::Espacio para tomar foto -->
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" :disabled="!fotoTomadaAmberso" @click="segundaFoto">Continuar</button>
                </div>
            </div>
        </div>
    </div>
<!--end::ModalFoto-->
    <!--begin::ModalExito-->
    <div class="modal fade" id="ExitoModal" aria-hidden="true" aria-labelledby="ModalExito" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow">
                <div class="modal-header bg-success">
                    <span class="far fa-circle-check fa-2x text-white"></span>
                    <h1 class="modal-title text-white ms-2 mt-2" style="font-size: 1.6rem; background: none;">Visita Registrada</h1>
                    <button type="button" class="btn-closer" data-bs-dismiss="modal" aria-label="Close" style="border: none; background: inherit;"><span class="fas fa-times fa-2x" aria-hidden="true" style="border: none;"></span></button>
                </div>
                <div class="modal-body">
                    <p class="text-dark fs-5" style="font-size: 1.6rem;">
                        <span class="font-weight-bold" style="font-size: 1.6rem;">Número de Casa:</span> {{ visita.numero_Casa }}
                    </p>
                    <p class="text-dark fs-5" style="font-size: 1.6rem;">
                        <span class="font-weight-bold" style="font-size: 1.6rem;">Paseo:</span> {{ visita.paseo }}
                    </p>
                    <p class="text-dark fs-5" style="font-size: 1.6rem;">
                        <span class="font-weight-bold" style="font-size: 1.6rem;">Fecha de Entrada:</span> {{ visita.FECHA_ENTRADA }}
                    </p>
                    <p class="text-dark fs-5" style="font-size: 1.6rem;">
                        <span class="font-weight-bold" style="font-size: 1.6rem;">Folio QR:</span> {{ visita.folio }}
                    </p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary btn-xl me-5" @click="limpiarCampos" style="font-size: 1.1rem;">Continuar</button>
                </div>
            </div>
        </div>
    </div>
    <!--end::ModalExito-->
    <!--begin::ModalNoHayQR-->
    <!--     <div class="modal fade" id="ModalNoQR" aria-hidden="true" aria-labelledby="ModalNoQR" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow">
                <div class="modal-header bg-danger">
                    <span class="fas fa-exclamation-triangle fa-2x text-white " aria-hidden="true"></span>
                    <h1 class="modal-title fs-4 text-white ms-2 mt-2">Error</h1>
                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p class="text-dark fs-4">No existen QR disponibles</p>
                    <button class="btn btn-warning mt-4" @click="crearQR">Generar un nuevo QR</button>
                </div>
            </div>
        </div>
    </div> -->
    <!--end::ModalNoHayQR-->
    <!--begin::ModalNoPaseo-->
    <div class="modal fade" id="ModalNoExistePaseo" aria-hidden="true" aria-labelledby="ModalNoExistePaseo" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow">
                <div class="modal-header bg-danger" style="position: relative;">
                    <span class="fas fa-exclamation-triangle fa-2x text-white" aria-hidden="true"></span>
                    <h1 class="modal-title text-white" style="position: absolute; left: 4.7rem; top: 1.6rem; font-size: 1.6rem;">Error</h1>
                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close" style="border: none;"><span class="fas fa-times fa-2x text-white" aria-hidden="true" style="border: none;"></span></button>
                </div>
                <div class="modal-body text-center">
                    <p class="text-dark" style="font-size: 1.6rem;">{{ errorRegistro }}</p>
                </div>
            </div>
        </div>
    </div>
    <!--end::ModalNoPaseo-->
    <!--begin::ModalOcupado-->
    <div class="modal fade" id="ModalOcupado" aria-hidden="true" aria-labelledby="ModalOcupado" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded shadow">
                <div class="modal-header bg-danger">
                    <h1 class="modal-title fs-5 text-white">Hubo un problema</h1>
                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-dark">Ya no hay cupos para más visitas.</p>
                </div>
            </div>
        </div>
    </div>
    <!--end::ModalOcupado-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</div>
<!--end::Content-->
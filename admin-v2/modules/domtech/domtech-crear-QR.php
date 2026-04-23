<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Lista QR´s
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center">
                    <span class="text-dark-50 font-weight-bold">Domtech</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
            <!--begin::Buttons-->
            <div class="d-flex">
                <button @click="actualizarTabla()" class="btn btn-outline-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Actualizar">
                    Actualizar
                </button>
            </div>
            <!--end::Buttons-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Card header-->
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" href="#">
                                        <span class="nav-icon">
                                            <i class="fas fa-clipboard-check"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Lista de QR´s</span>
                                    </a>
                                </li>
                                <li class="nav-item ml-auto mr-3">
                                    <button class="btn btn-success" style="margin-top: 1.8rem;" @click="descargarTodosQR()">Descargar todo</button>
                                </li>
                                <li class="nav-item ml-auto mr-3">
                                    <button class="btn btn-primary" style="margin-top: 1.8rem;" @click="mostrarModalQR()">Generar QR</button>
                                </li>
                            </ul>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card header-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table v-cloak class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-qr">
                            <thead>
                                <tr>
                                    <th>QR</th>
                                    <th>FOLIO</th>
                                    <th>STATUS</th>
                                    <th>ID</th>
                                    <th>DESCARGAR</th>
                                    <th></th>
                                </tr>
                            </thead>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!--end::Content-->
    <!--begin::ModalQR-->
    <div class="modal fade" id="ModalQR" aria-hidden="true" aria-labelledby="ModalQR" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5">Generar QR</h1>
                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close" style="border: none;">
                        <span class="fas fa-times fa-2x text-white" aria-hidden="true" style="border: none;"></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-check form-check">
                        <input class="form-check-input" type="radio" id="radio1" value="1" v-model="numQR">
                        <label class="form-check-label" for="radio1">1</label>
                    </div>
                    <div class="form-check form-check">
                        <input class="form-check-input" type="radio" id="radio2" value="mas" v-model="numQR">
                        <label class="form-check-label" for="radio2">Más</label>
                    </div>
                    <div class="border-bottom mb-3"></div>
                    <!-- Input para el caso "1" -->
                    <div class="form-row align-items-center mb-3" v-if="numQR === '1'">
                        <div class="col-auto">
                            <label for="Folio" class="col-form-label">Folio:</label>
                        </div>
                        <div class="col-auto">
                            <input type="number" class="form-control" id="Folio" v-model="Folio" />
                        </div>
                    </div>
                    <!-- Input para el caso "mas" -->
                    <div v-if="numQR === 'mas'">
                        <div class="form-group row">
                            <label for="folioInicio" class="col-form-label col-md-3">Folio Inicial:</label>
                            <div class="col-md-9">
                                <input type="number" class="form-control" id="folioInicio" v-model="folioInicio">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="folioFinal" class="col-form-label col-md-3">Folio Final:</label>
                            <div class="col-md-9">
                                <input type="number" class="form-control" id="folioFinal" v-model="folioFinal">
                            </div>
                        </div>
                    </div>
                    <div id="qr" style="display: none;"></div>
                    <div :id="'qr_' + Folio" style="display: none;"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" @click="generarQR()" :disabled="!puedeGenerarQR">Generar</button>
                </div>
            </div>
        </div>
    </div>
    <!--end::ModalQR-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.7.0/jszip.min.js"></script>
</div>
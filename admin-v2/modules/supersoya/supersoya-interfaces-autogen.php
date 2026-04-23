<div class="d-flex flex-column flex-column-fluid" id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">

            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <div class="d-flex mb-2">
        <!--begin::Container-->
        <div class="container-fluid" id="header-existencia-producto-tienda">
            <div class="card card-custom gutter-b">
                <div class="col-12 card-body">
                    <div class="d-flex">
                        <div class="col-1 flex-shrink-0 text-center">
                            <i class="flaticon-interface-10 icon-2x"></i>
                        </div>
                        <div class="col-11 flex-grow-1">
                            <div class="col-12 d-flex flex-row text-dark-75 align-items-center">
                                <span class="col-3 font-weight-bolder font-size-h4 text-center">Interfaz de provisión</span>
                                <div class="col-5 d-inline-flex align-items-center">
                                    <label for="date-ingreso" class="align-middle">Fecha</label>
                                    <input type="date" name="date-ingreso" class="form-control ml-5" v-model="fechaActIng">
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="generarInterfazProvision">
                                        <i class="icon text-dark-50 flaticon-download-1"></i>
                                        Descargar interfaz de provisión
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <div class="d-flex mb-2">
        <!--begin::Container-->
        <div class="container-fluid" id="header-existencia-producto-tienda">
            <div class="card card-custom gutter-b">
                <div class="col-12 card-body">
                    <div class="d-flex">
                        <div class="col-1 flex-shrink-0 text-center">
                            <i class="flaticon-interface-10 icon-2x"></i>
                        </div>
                        <div class="col-11 flex-grow-1">
                            <div class="col-12 d-flex flex-row text-dark-75 align-items-center">
                                <span class="col-3 font-weight-bolder font-size-h4 text-center">Interfaz de traspasos</span>
                                <div class="col-5 d-inline-flex align-items-center">
                                    <label for="date-ingreso" class="align-middle">Fecha</label>
                                    <input type="date" name="date-ingreso" class="form-control ml-5" v-model="fechaActTra">
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="generarInterfazTraspasos">
                                        <i class="icon text-dark-50 flaticon-download-1"></i>
                                        Descargar interfaz de traspasos
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <div class="d-flex mb-2">
        <!--begin::Container-->
        <div class="container-fluid" id="header-existencia-producto-tienda">
            <div class="card card-custom gutter-b">
                <div class="col-12 card-body">
                    <div class="d-flex">
                        <div class="col-1 flex-shrink-0 d-flex justify-content-center align-items-center">
                            <i class="flaticon-interface-10 icon-2x"></i>
                        </div>
                        <div class="col-11 flex-grow-1">
                            <div class="col-12 d-flex flex-row text-dark-75 align-items-center">
                                <span class="col-3 font-weight-bolder font-size-h4 text-center">Interfaz pago a proveedores</span>
                                <div class="col-5">
                                    <div class="d-flex align-items-center flex-row">
                                        <div class="col-3 d-flex justify-content-end">
                                            <label for="date-ingreso" class="align-middle">Fecha inicial</label>
                                        </div>
                                        <input type="date" name="date-ingreso" class="form-control col-9" v-model="fechaActPagIni">
                                    </div>
                                    <div class="d-flex align-items-center mt-3 flex-row">
                                        <div class="col-3 d-flex justify-content-end">
                                            <label for="date-ingreso" class="align-middle">Fecha final</label>
                                        </div>
                                        <input type="date" name="date-ingreso" class="form-control col-9" v-model="fechaActPagFin">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="generarInterfazPagoProveedores">
                                        <i class="icon text-dark-50 flaticon-download-1"></i>
                                        Descargar interfaz pago a proveedores
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <div class="d-flex mb-2">
        <!--begin::Container-->
        <div class="container-fluid" id="header-existencia-producto-tienda">
            <div class="card card-custom gutter-b">
                <div class="col-12 card-body">
                    <div class="d-flex">
                        <div class="col-1 flex-shrink-0 text-center">
                            <i class="flaticon-interface-10 icon-2x"></i>
                        </div>
                        <div class="col-11 flex-grow-1">
                            <div class="col-12 d-flex flex-row text-dark-75 align-items-center">
                                <span class="col-3 font-weight-bolder font-size-h4 text-center">Interfaz de ingresos</span>
                                <div class="col-5 d-inline-flex align-items-center">
                                    <label for="date-ingreso" class="align-middle">Fecha</label>
                                    <input type="date" name="date-ingreso" class="form-control ml-5" v-model="fechaActIngre">
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="generarInterfazIngresos">
                                        <i class="icon text-dark-50 flaticon-download-1"></i>
                                        Descargar interfaz de ingresos
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
</div>
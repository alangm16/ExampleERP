<style>
    .text-orange {
        color: #fd7e14 !important;
    }

    .bg-light-orange {
        background-color: #fff2e2 !important;
    }

    .text-yellow {
        color: #ffc107 !important;
    }

    .bg-light-yellow {
        background-color: #f7f3c9 !important;
    }
</style>

<div id="vue-content" class="d-flex flex-column flex-column-fluid">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <!--begin::Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Cotizaciones de la requisición
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--begin::Actions-->
                <!--begin::Dropdown-->
                <div class="dropdown dropdown-inline ml-2">
                    <span>
                        <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 agregar-cotizacion">
                            <i class="icon text-dark-50 flaticon2-plus"></i> Nueva cotización
                        </button>
                    </span>
                </div>
                <!--end::Dropdown-->
                <!--end::Actions-->
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <div>
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid" v-cloak>
                <div class="d-flex flex-row" style=" height: 100%;">
                    <!--begin::Aside-->
                    <div class="flex-row-auto offcanvas-mobile w-300px w-xxl-350px align-self-start" id="kt_profile_aside">
                        <!--begin::Profile Card-->
                        <div class="card card-custom" style=" height: 100%;">
                            <!--begin::Body-->
                            <div class="card-body pt-4">
                                <!--begin::Toolbar-->
                                <div class="d-flex justify-content-end">
                                    <div class="dropdown dropdown-inline">
                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                        </div>
                                    </div>
                                </div>
                                <!--end::Toolbar-->
                                <!--begin::User-->
                                <div class="d-flex align-items-center">
                                    <div>
                                        <span class="font-weight-bolder font-size-h5 text-dark-75">Folio: {{requi.FOLIO}}</span>
                                        <div v-if="requi.STATUS == '1'">
                                            <a class="text-muted text-hover-primary">Aceptada</a>
                                        </div>
                                        <div class="mt-2">
                                        </div>
                                    </div>
                                </div>
                                <!--end::User-->
                                <!--begin::Contact-->
                                <div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="font-weight-bold mr-2">Fecha de solicitud:</span>
                                        <a class="text-muted text-hover-primary">{{requi.FECHA_REQ}}</a>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="font-weight-bold mr-2">Solicitante:</span>
                                        <a class="text-muted text-hover-primary">{{requi.SOLICITANTE}}</a>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="font-weight-bold mr-2">Puesto:</span>
                                        <a class="text-muted text-hover-primary">{{requi.PUESTO}}</a>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="font-weight-bold mr-2">Departamento:</span>
                                        <a class="text-muted text-hover-primary">{{requi.DEPARTAMENTO}}</a>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="font-weight-bold mr-2">Empresa:</span>
                                        <a class="text-muted text-hover-primary">{{requi.EMPRESA}}</a>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="font-weight-bold mr-2">Fecha límite:</span>
                                        <a class="text-muted text-hover-primary">{{requi.FECHA_LIMITE}}</a>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="font-weight-bold mr-2">Observaciones:</span>
                                        <a class="text-muted text-hover-primary">{{requi.OBSERVACIONES}}</a>
                                    </div>
                                </div>
                                <div v-for="(itemReq, index) in itemsReq">
                                    <div class="accordion accordion-solid accordion-toggle-plus" :id='"accordionExample" + index'>
                                        <div class="card">
                                            <div class="card-header" :id='"headingOne"+index'>
                                                <div class="card-title collapsed" data-toggle="collapse" :data-target='"#collapseOne"+index'>
                                                    {{itemReq.DESCRIPCION}}
                                                </div>
                                            </div>
                                            <div :id='"collapseOne"+index' class="collapse" :data-parent='"#accordionExample" + index'>
                                                <div class="card-body">
                                                    <!--begin::Entry-->
                                                    <div class="d-flex flex-column-fluid">
                                                        <!--begin::Container-->
                                                        <div class="card card-custom">
                                                            <div class="card-body p-0">
                                                                <!--begin: Wizard-->
                                                                <div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                                                    <!--begin: Wizard Nav-->
                                                                    <div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">ITEM:</span>
                                                                            <a class="text-muted text-hover-primary">{{index+1}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Crítico:</span>
                                                                            <a v-if="itemReq.CRITICO == 0" class="text-muted text-hover-primary"><span class="badge rounded-pill bg-light-success text-success font-size-sm">No</span></a>
                                                                            <a v-else class="text-muted text-hover-primary"><span class="badge rounded-pill bg-light-danger text-danger font-size-sm">Si</span></a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Categoría:</span>
                                                                            <a class="text-muted text-hover-primary">{{itemReq.CATEGORIA_COMPRA}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">¿El producto o servicio es Nuevo?:</span>
                                                                            <a class="text-muted text-hover-primary" v-if="itemReq.NUEVO == '0'">No</a>
                                                                            <a class="text-muted text-hover-primary" v-if="itemReq.NUEVO == '1'">Si</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Rubro de Gasto:</span>
                                                                            <a class="text-muted text-hover-primary">{{itemReq.RUBRO_GASTO}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Actividad:</span>
                                                                            <a class="text-muted text-hover-primary">{{itemReq.ACTIVIDAD}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Código:</span>
                                                                            <a class="text-muted text-hover-primary">{{itemReq.CODIGO}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Cantidad:</span>
                                                                            <a class="text-muted text-hover-primary">{{itemReq.CANTIDAD}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Unidad:</span>
                                                                            <a class="text-muted text-hover-primary">{{itemReq.UNIDAD}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Precio Unitario:</span>
                                                                            <a class="text-muted text-hover-primary">{{itemReq.PRECIO_UNITARIO}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Criterios de aceptación:</span>
                                                                            <a class="text-muted text-hover-primary">{{itemReq.CRITERIOS_ACEPTACION}}</a>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="font-weight-bold mr-2">Archivos:</span>
                                                                            <div v-if="itemReq.ARCHIVOS.length == 0">
                                                                                <a class="text-muted text-hover-primary">No hay archivos</a>
                                                                            </div>
                                                                            <div v-else>
                                                                                <div v-for="(archivo, index) in itemReq.ARCHIVOS">
                                                                                    <a :href="repo+'/'+archivo.ARCHIVO" target="_blank" class="text-muted text-hover-primary">{{archivo.NOMBRE}}</a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <!-- <span class="font-weight-bold mr-2">Completar info ITEM:</span> -->
                                                                            <button type="button" class="btn btn-primary" v-on:click="ver_item(itemReq)">
                                                                                Ver ITEM
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <!--end: Wizard Nav-->
                                                                </div>
                                                                <!--end: Wizard-->
                                                            </div>
                                                        </div>
                                                        <!--end::Container-->
                                                    </div>
                                                    <!--end::Entry-->
                                                </div>
                                            </div>
                                        </div>
                                    </div><br>
                                </div>
                                <!--end::Contact-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Profile Card-->
                    </div>
                    <!--end::Aside-->
                    <div class="flex-row-fluid ml-lg-8">
                        <!--begin::Card-->
                        <div class="card card-custom">
                            <div class="card-body pt-md-8 px-md-15">
                                <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-cotizaciones">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Proveedor</th>
                                            <th>Precio</th>
                                            <th>Moneda</th>
                                            <th>Fecha de entrega estimada</th>
                                            <th>Logistica</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <!--end::Card-->
                        <!--begin::Card-->
                        <div class="card card-custom" style="margin-top: 10px !important;" v-if="critico">
                            <div class="card-header py-3">
                                <div>
                                    <div class="card-title align-items-start flex-column">
                                        <h3 v-if="areCotizaciones" class="card-label font-weight-bolder text-dark">Criterios de selección de proveedor</h3>
                                        <h3 v-else class="card-label font-weight-bolder text-dark">No existen cotizaciones</h3>
                                    </div>
                                </div>
                            </div>
                            <div v-if="areCotizaciones" class="card-body pt-md-8 px-md-15">
                                <div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample1">
                                    <div class="card">
                                        <div class="card-header" id="headingOne3">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseOne3">
                                                Precio (P)
                                            </div>
                                        </div>
                                        <div id="collapseOne3" class="collapse" data-parent="#accordionExample1">
                                            <div class="card-body">
                                                <!--begin::Entry-->
                                                <div class="d-flex flex-column-fluid">
                                                    <!--begin::Container-->
                                                    <div class="container">
                                                        <div class="card card-custom">
                                                            <div class="card-body p-0">
                                                                <!--begin: Wizard-->
                                                                <div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                                                    <!--begin: Wizard Nav-->
                                                                    <!--begin::Wizard Step 1 Nav-->
                                                                    <div class="form-group row" style="width: 100% !important;">
                                                                        <div class="form-group row col-12" style="padding-top: 2% !important;" v-for="cotizacion in cotizacionesEval">
                                                                            <label class="col-6 col-form-label" style="padding-left: 4% !important; ">{{cotizacion.PROVEEDOR}}</label>
                                                                            <div class="col-6">
                                                                                <div class="input-group">
                                                                                    <select @change="calificar()" v-model="cotizacion.CALIFP" class="form-control" id="CALIF_P" style="width: 100% !important;">
                                                                                        <option value="30">30</option>
                                                                                        <option value="25">25</option>
                                                                                        <option value="15">15</option>
                                                                                        <option value="5">5</option>
                                                                                        <option value="0" selected>0</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Wizard Step 1 Nav-->
                                                                    <!--end: Wizard Nav-->
                                                                </div>
                                                                <!--end: Wizard-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end::Container-->
                                                </div>
                                                <!--end::Entry-->
                                            </div>
                                        </div>
                                    </div>
                                </div><br>
                                <div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample2">
                                    <div class="card">
                                        <div class="card-header" id="headingTwo3">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseTwo3">
                                                Tiempo de Entrega (TE)
                                            </div>
                                        </div>
                                        <div id="collapseTwo3" class="collapse" data-parent="#accordionExample2">
                                            <div class="card-body">
                                                <!--begin::Entry-->
                                                <div class="d-flex flex-column-fluid">
                                                    <!--begin::Container-->
                                                    <div class="container">
                                                        <div class="card card-custom">
                                                            <div class="card-body">
                                                                <!--begin: Wizard-->
                                                                <div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                                                    <!--begin: Wizard Nav-->
                                                                    <!--begin::Wizard Step 1 Nav-->
                                                                    <div class="form-group row" style="width: 100% !important;">
                                                                        <div class="form-group row col-12" style="padding-top: 2% !important;" v-for="cotizacion in cotizacionesEval">
                                                                            <label class="col-6 col-form-label" style="padding-left: 4% !important; ">{{cotizacion.PROVEEDOR}}</label>
                                                                            <div class="col-6">
                                                                                <div class="input-group">
                                                                                    <select @change="calificar()" v-model="cotizacion.CALIFTE" class="form-control" id="CALIF_TE" style="width: 100% !important;">
                                                                                        <option value="25">25</option>
                                                                                        <option value="15">15</option>
                                                                                        <option value="10">10</option>
                                                                                        <option value="0" selected>0</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Wizard Step 1 Nav-->
                                                                    <!--end: Wizard Nav-->
                                                                </div>
                                                                <!--end: Wizard-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end::Container-->
                                                </div>

                                                <!--end::Entry-->
                                            </div>
                                        </div>
                                    </div>
                                </div><br>
                                <div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample3">
                                    <div class="card">
                                        <div class="card-header" id="headingThree3">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseThree3">
                                                Garantia o cobertura del producto o servicio (G)
                                            </div>
                                        </div>
                                        <div id="collapseThree3" class="collapse" data-parent="#accordionExample3">
                                            <div class="card-body">
                                                <!--begin::Entry-->
                                                <div class="d-flex flex-column-fluid">
                                                    <!--begin::Container-->
                                                    <div class="container">
                                                        <div class="card card-custom">
                                                            <div class="card-body">
                                                                <!--begin: Wizard-->
                                                                <div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                                                    <!--begin: Wizard Nav-->
                                                                    <!--begin::Wizard Step 1 Nav-->
                                                                    <div class="form-group row" style="width: 100% !important;">
                                                                        <div class="form-group row col-12" style="padding-top: 2% !important;" v-for="cotizacion in cotizacionesEval">
                                                                            <label class="col-6 col-form-label" style="padding-left: 4% !important; ">{{cotizacion.PROVEEDOR}}</label>
                                                                            <div class="col-6">
                                                                                <div class="input-group">
                                                                                    <select @change="calificar()" v-model="cotizacion.CALIFG" class="form-control" id="CALIF_G" style="width: 100% !important;">
                                                                                        <option value="20">20</option>
                                                                                        <option value="15">15</option>
                                                                                        <option value="10">10</option>
                                                                                        <option value="0" selected>0</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Wizard Step 1 Nav-->
                                                                    <!--end: Wizard Nav-->
                                                                </div>
                                                                <!--end: Wizard-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end::Container-->
                                                </div>

                                                <!--end::Entry-->
                                            </div>
                                        </div>
                                    </div>
                                </div><br>
                                <div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample4">
                                    <div class="card">
                                        <div class="card-header" id="headingFour3">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseFour3">
                                                Términos de pago (TP)
                                            </div>
                                        </div>
                                        <div id="collapseFour3" class="collapse" data-parent="#accordionExample4">
                                            <div class="card-body">
                                                <!--begin::Entry-->
                                                <div class="d-flex flex-column-fluid">
                                                    <!--begin::Container-->
                                                    <div class="container">
                                                        <div class="card card-custom">
                                                            <div class="card-body">
                                                                <!--begin: Wizard-->
                                                                <div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                                                    <!--begin: Wizard Nav-->
                                                                    <!--begin::Wizard Step 1 Nav-->
                                                                    <div class="form-group row" style="width: 100% !important;">
                                                                        <div class="form-group row col-12" style="padding-top: 2% !important;" v-for="cotizacion in cotizacionesEval">
                                                                            <label class="col-6 col-form-label" style="padding-left: 4% !important; ">{{cotizacion.PROVEEDOR}}</label>
                                                                            <div class="col-6">
                                                                                <div class="input-group">
                                                                                    <select @change="calificar()" v-model="cotizacion.CALIFTP" class="form-control" id="CALIF_TP" style="width: 100% !important;">
                                                                                        <option value="15">15</option>
                                                                                        <option value="10">10</option>
                                                                                        <option value="5">5</option>
                                                                                        <option value="0" selected>0</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Wizard Step 1 Nav-->
                                                                    <!--end: Wizard Nav-->
                                                                </div>
                                                                <!--end: Wizard-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end::Container-->
                                                </div>

                                                <!--end::Entry-->
                                            </div>
                                        </div>
                                    </div>
                                </div><br>
                                <div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample5">
                                    <div class="card">
                                        <div class="card-header" id="headingFive3">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseFive3">
                                                Sistema de Gestión Integrado (SGI)
                                            </div>
                                        </div>
                                        <div id="collapseFive3" class="collapse" data-parent="#accordionExample5">
                                            <div class="card-body">
                                                <!--begin::Entry-->
                                                <div class="d-flex flex-column-fluid">
                                                    <!--begin::Container-->
                                                    <div class="container">
                                                        <div class="card card-custom">
                                                            <div class="card-body">
                                                                <!--begin: Wizard-->
                                                                <div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                                                    <!--begin: Wizard Nav-->
                                                                    <!--begin::Wizard Step 1 Nav-->
                                                                    <div class="form-group row" style="width: 100% !important;">
                                                                        <div class="form-group row col-12" style="padding-top: 2% !important;" v-for="cotizacion in cotizacionesEval">
                                                                            <label class="col-6 col-form-label" style="padding-left: 4% !important; ">{{cotizacion.PROVEEDOR}}</label>
                                                                            <div class="col-6">
                                                                                <div class="input-group">
                                                                                    <select @change="calificar()" v-model="cotizacion.CALIFSGI" class="form-control" id="CALIF_SGI" style="width: 100% !important;">
                                                                                        <option value="10">10</option>
                                                                                        <option value="5">5</option>
                                                                                        <option value="0" selected>0</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Wizard Step 1 Nav-->
                                                                    <!--end: Wizard Nav-->
                                                                </div>
                                                                <!--end: Wizard-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end::Container-->
                                                </div>

                                                <!--end::Entry-->
                                            </div>
                                        </div>
                                    </div>
                                </div><br>
                                <div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample6">
                                    <div class="card">
                                        <div class="card-header" id="headingSix3">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseSix3">
                                                Puntaje total
                                            </div>
                                        </div>
                                        <div id="collapseSix3" class="collapse" data-parent="#accordionExample6">
                                            <div class="card-body">
                                                <!--begin::Entry-->
                                                <div class="d-flex flex-column-fluid">
                                                    <!--begin::Container-->
                                                    <div class="container">
                                                        <div class="card card-custom">
                                                            <div class="card-body">
                                                                <!--begin: Wizard-->
                                                                <div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                                                    <!--begin: Wizard Nav-->
                                                                    <!--begin::Wizard Step 1 Nav-->
                                                                    <div class="form-group row" style="width: 100% !important;">
                                                                        <div class="form-group row col-12" v-for="(cotizacion, index) in cotizacionesEval">
                                                                            <label class="col-6 col-form-label" style="padding-left: 4% !important; ">{{cotizacion.PROVEEDOR}}</label>
                                                                            <div @change="calificar()" class="col-6">
                                                                                <p :id="'CALIFICACION'+index" class="badge rounded-pill bg-light-danger text-danger font-size-sm">{{cotizacion.CALIFICACION}}</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Wizard Step 1 Nav-->
                                                                    <!--end: Wizard Nav-->
                                                                </div>
                                                                <!--end: Wizard-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end::Container-->
                                                </div>

                                                <!--end::Entry-->
                                            </div>
                                        </div>
                                    </div>
                                </div><br>
                                <div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample7">
                                    <div class="card">
                                        <div class="card-header" id="headingSeven3">
                                            <div class="card-title collapsed" data-toggle="collapse" data-target="#collapseSeven3">
                                                Proveedor seleccionado
                                            </div>
                                        </div>
                                        <div id="collapseSeven3" class="collapse" data-parent="#accordionExample7">
                                            <div class="card-body">
                                                <!--begin::Entry-->
                                                <div class="d-flex flex-column-fluid">
                                                    <!--begin::Container-->
                                                    <div class="container">
                                                        <div class="card card-custom">
                                                            <div class="card-body">
                                                                <!--begin: Wizard-->
                                                                <div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
                                                                    <!--begin: Wizard Nav-->
                                                                    <div class="form-group row" style="width: 100% !important;">
                                                                        <div class="form-group row col-12" style="padding-top: 2% !important;">
                                                                            <label class="col-5 col-form-label" style="padding-left: 4% !important; ">Elige un proveedor</label>
                                                                            <div class="col-7">
                                                                                <div class="input-group">
                                                                                    <select v-model="cotizacion_elegida" class="form-control" id="cot_elegida" style="width: auto !important;">
                                                                                        <option v-for="cotizacion in cotizacionesEval" :value="cotizacion.ID">{{cotizacion.PROVEEDOR}}</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!--end: Wizard Nav-->
                                                                </div>
                                                                <!--end: Wizard-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end::Container-->
                                                </div>

                                                <!--end::Entry-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Card-->
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!-- Modal-->
    <div class="modal fade" id="modal-nueva-cotizacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nueva-cotizacion-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-cotizacion-label">Agregar cotizacion</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Proveedor</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <select v-model="select_proveedor" class="form-control select2" id="select_proveedores" style="width: 100% !important;">
                                        <option v-for="proveedor in proveedoresFind" :value="proveedor.ID">
                                            ({{proveedor.ID}}) {{proveedor.RAZON_SOCIAL}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Precio</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            $
                                        </span>
                                    </div>
                                    <input id="txtPrecio" v-model="cotizacion_a_agregar.PRECIO" class="form-control" type="number">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Moneda</label>
                            <div class="col-9">                                
                                <select name="moneda" id="moneda" class="form-control">
                                    <option value="#">Selecciona un tipo de moneda</option>
                                    <option value="Pesos">$MXN Pesos</option>
                                    <option value="Dolares">$USD Dolares</option>
                                    <option value="Euros">€EUR Euros</option>
                                </select>
                            </div>  
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Fecha de entrega estimada</label>
                            <div class="col-9">
                                <div class="input-group date">
                                    <input id="datepicker" name="fecha" type="text" class="form-control" readonly placeholder="Seleccione una fecha" />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-calendar-check-o"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Logística</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <select v-model="select_logistica" class="form-control select2" id="select_logisticas" style="width: 100% !important;">
                                        <option value="EXW"><strong style="font-weight: bold !important;">EXW:</strong> En fábrica (lugar de entrega designado)</option>
                                        <option value="FCA">FCA: Franco transportista (lugar de entrega designado)</option>
                                        <option value="CPT">CPT: Transporte pagado hasta (lugar de destino designado)</option>
                                        <option value="CIP">CIP: Transporte y seguros pagados hasta (lugar de destino designado)</option>
                                        <option value="DAP">DAP: Entrega en lugar (lugar de destino designado)</option>
                                        <option value="DPU">DPU: Entrega y descarga en el lugar convenido (lugar de destino designado)</option>
                                        <option value="DDP">DDP: Entrega derechos pagados (lugar de destino designado)</option>
                                        <option value="FAS">FAS: Franco al costado del buque (puerto de embarque designado)</option>
                                        <option value="FOB">FOB: Franco a bordo</option>
                                        <option value="CFR">CFR: Costo y flete</option>
                                        <option value="CIF">CIF: Costo, seguro y flete</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Vinculación de productos</label>
                            <div class="col-9">
                                <div v-for="(itemReq, index) in itemsReq" class="row" style="margin-bottom: 5px;">
                                    <span class="font-weight-bold mr-2 col-8">{{itemReq.DESCRIPCION}}</span>
                                    <label style="max-width: 14px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4 col-4 pb-2">
                                        <input :id='"checkbox"+index' type="checkbox">
                                        <span @click="vincularItems(itemReq.ID, index)"></span>
                                    </label>
                                    <div v-show="itemsSelected[index].ESTADO == '0'">
                                        <div class="input-group-append col-11">
                                            <span class="input-group-text">
                                                $
                                            </span>
                                            <input :id='"precioU"+index' @change="agregarPrecioItems(itemReq.ID, index)" class="form-control" type="number">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row" v-if="op_nueva_cotizacion == 'existente'">
                            <div class="col-12">
                                <div v-if="archivos.length > 0">
                                    <span class="col-3 col-form-label">Archivos</span>
                                    <div v-for="(archivo, index) in archivos">
                                        <li class="text-hover-primary mb-1 mt-1">{{archivo.NOMBRE}}
                                            <button type="button" class="close" @click="download(archivo.ARCHIVO)">
                                                <i class="fa fa-download"></i>
                                            </button>
                                        </li>
                                    </div>
                                </div>
                                <div v-else>
                                    <span class="col-3 col-form-label">Archivos</span>
                                    <li class="text-hover-primary mb-1 mt-1">No hay archivos adjuntos</li>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-12">
                                <div id="dropzone_fotos_wtgs" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
                                    <div class="dropzone-msg dz-message needsclick">
                                        <h3 class="dropzone-msg-title">
                                            Archivos
                                        </h3>
                                        <span class="dropzone-msg-desc">Arrastra aquí o da click para seleccionar</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 text-center py-5">
                                <a id="remove_file_dropzone" @click="elimiar_archivo()" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="guardar_cotizacion()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal-->
    <div class="modal fade" id="modal-orden-compra" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-orden-compra-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-orden-compra-label">Nueva Orden de compra</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>
                        <div class="form-group row">
                            <label class="col-3  mb-3 col-form-label">Fecha</label>
                            <div class="col-9 mb-3">
                                <div class="input-group date">
                                    <input id="datepicker2" name="fecha2" type="text" class="form-control" readonly placeholder="Seleccione una fecha" />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-calendar-check-o"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <label class="col-3 col-form-label">Folio Requisición</label>   
                            <div class="col-9">
                                <div class="input-group date">
                                    <input id="folioReq" name="freq" type="text" class="form-control" v-model="requi.FOLIO" disabled/>
                                </div>
                            </div> 
                            <label class="col-3 col-form-label">ID Cotización</label>   
                            <div class="col-9">
                                <div class="input-group date">
                                    <input id="folioReq" name="freq" type="text" class="form-control" v-model="ordenCompra.IDCOTI" disabled/>
                                </div>
                            </div>                          
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="guardar_orden_compra()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-ver-item" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-ver-item-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-ver-item-label">Información ITEM</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>
                        <div class="form-group row">
                            <div class="col-12">
                                <label for="fechaL" class="form-label">¿El Producto o Servicio es Nuevo?</label>
                                <!-- <div> -->
                                    <label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4 align-items-center">
                                        <input id="checkNuevo" type="checkbox">
                                        <span @click=""></span>
                                    </label>
                                    <!-- </div> -->
                            </div>
                            <div class="col-12">
                                <label for="rubro" class="form-label">Rubro de gasto</label>
                                <select name="rubro" id="rubro" class="form-control">
                                    <option value="#">Selecciona una categoría</option>
                                    <option value="operativo">Operativo</option>
                                    <option value="administrativo">Administrativo</option>
                                </select>
                            </div>                       
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="guardar_item()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>
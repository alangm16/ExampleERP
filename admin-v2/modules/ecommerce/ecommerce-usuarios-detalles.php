<?php
  echo "<script> var id = ". ($_REQUEST["id"] ? $_REQUEST["id"] : "null") . ";" . "</script>";
?>

<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    {{nombre}}
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Revisa y gestiona tus órdenes de compra</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <!--begin::Card header-->
                <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                    <!--begin::Toolbar-->
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link">
                                    <span class="nav-text font-size-lg">Datos Generales</span>
                                </a>
                            </li>
                            <!--end::Item-->
                        </ul>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <form class="form" id="kt_form">
                  <div class="form-group row my-5">
                    <label class="col-form-label col-2 text-lg-right text-left">Nombre</label>
                    <div class="col-3">
												<input id="nombre" v-model="nombre" class="form-control form-control-lg form-control-solid" type="text" disabled>
                    </div>
                  </div>
                  <div class="form-group row my-5">
                    <label class="col-form-label col-2 text-lg-right text-left">Email</label>
                    <div class="col-3">
												<input id="email" v-model="email" class="form-control form-control-lg form-control-solid" type="text" disabled>
                    </div>
                  </div>
                  <div class="form-group row my-5">
                    <label class="col-form-label col-2 text-lg-right text-left">Teléfono</label>
                    <div class="col-3">
												<input id="tel" v-model="tel" class="form-control form-control-lg form-control-solid" type="text" disabled>
                    </div>
                  </div>
                  <div class="form-group row my-5">
                    <label class="col-form-label col-2 text-lg-right text-left">Fecha de nacimiento</label>
                    <div class="col-3">
												<input id="fecha" v-model="fecha" class="form-control form-control-lg form-control-solid" type="text" disabled>
                    </div>
                  </div>
                </form>
                <form class="form" id="kt_form">
                    <div class="tab-content">
                        <!--begin::Tab-->
                        <div class="tab-pane show active px-7" role="tabpanel">
                            <!--begin::Row-->
                            <div class="card-body">
                                <!--begin: Datatable-->
                                <table class="table table-separate table-head-custom table-checkable  display nowrap" id="datatable-ventas">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Método de pago</th>
                                            <th>Total</th>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Productos</th>
                                            <!-- <th>Acciones</th> -->
                                            <!-- <th></th> -->
                                        </tr>
                                    </thead>
                                </table>
                                <!--end: Datatable-->
                            </div>      
                            <!--end::Row-->
                        </div>
                        <!--end::Tab-->
                    </div>
                </form>
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
</div>
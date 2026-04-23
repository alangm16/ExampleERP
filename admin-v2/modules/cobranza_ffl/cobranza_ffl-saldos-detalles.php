<?php
echo "<script> var id = ". ($_REQUEST["id"] ? $_REQUEST["id"] : "null") .";"
    ."if(!id) location.href = './?view=cobranza_ffl-saldos&menu=cobranza_ffl-saldos'; </script>";
    echo "<script> var id = ". ($_REQUEST["id"] ? $_REQUEST["id"] : "null") .";" .
    "var id_saldo = ". ($_REQUEST["id"] ? $_REQUEST["id"] : "null") .";" . "</script>";
?>
<style>
  span.dtr-data {
    display: block;
    width: 100%;
    white-space: normal;
  }

  .dataTables_wrapper .dataTable th,
  .dataTables_wrapper .dataTable td {
    vertical-align: top
  }
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
  <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <!--begin::Details-->
      <div class="d-flex align-items-center flex-wrap mr-2">
        <!--begin::Title-->
        <a onclick="location.href= './?view=cobranza_ffl-saldos&menu=cobranza_ffl-saldos'" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
          <i class="far fa-caret-square-left"></i>
        </a>
        <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
          <?= $VISTA->VISTA; ?>
        </h5>
        <!--end::Title-->
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200" v-cloak></div>
        <!--begin::Search-->
        <div class="input-group input-group-sm input-group-solid max-w-175px">
          <input id="searchOuter" type="text" class="form-control pl-4" placeholder="Buscar" />
          <div class="input-group-append">
            <span class="input-group-text">
              <span class="svg-icon svg-icon-md">
                <!--begin::Svg Icon | path:assets/media/svg/icons/General/Search.svg-->
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                  <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <rect x="0" y="0" width="24" height="24" />
                    <path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                    <path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero" />
                  </g>
                </svg>
                <!--end::Svg Icon-->
              </span>
            </span>
          </div>
        </div>
        <!--end::Search-->
      </div>
      <!--end::Details-->
      <!--begin::Toolbar-->
      <div class="d-flex align-items-center">
        <!--begin::Dropdown-->
        <a @click="show_modal_ver_visitas()" data-toggle="tooltip" data-placement="top" data-original-title="Agregar Detalle" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
          <i class="fa fa-plus-square " aria-hidden="true"></i>
        </a>
        <a @click="show_modal_nueva_vista('insertar')" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nueva vista">
          <i class="far fa-plus-square"></i>
        </a>

        <button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
          <i class="fas fa-download "></i>
        </button>
        <!--end::Dropdown-->
        <!-- <a href="./?view=website-editar-subscriptor&menu=website-subscriptores" class="btn btn-success btn-sm">
                        <i class="ki ki-plus icon-sm"></i> Agregar subscriptor
                    </a> -->
        <!--end::Actions-->
      </div>
      <!--end::Toolbar-->
    </div>
  </div>
  <!--begin::Entry-->
  <div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Profile 4-->
      <div class="row" data-sticky-container>
        <!--begin::Content-->
        <div class="col-md-12 col-xl-12" style="top: -5px;">
          <div class="tab-content">
            <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="datos_del_saldo">
              <!--begin::Card Datos de producto-->
              <div class="card card-custom" style="margin-bottom: -30px;">
                <!--begin::Header-->
                <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                  <!--begin::Toolbar-->
                  <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                    <li class="nav-item mb-2 mr-3">
                      <a href="./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=<?= $_REQUEST["id"] ?>" class="nav-link">
                        <span class="nav-icon mr-2">
                          &nbsp;<i class="fas fa-info-circle"></i>
                        </span>
                        <span class="nav-text font-size-lg">Datos Generales</span>
                      </a>
                    </li>
                    <li class="nav-item mb-2 mr-3">
                      <a href="javascript:void(0)" class="nav-link active">
                        <span class="nav-icon mr-2">
                          &nbsp;<i class="fas fa-clipboard"></i>
                        </span>
                        <span class="nav-text font-size-lg">Detalles</span>
                      </a>
                    </li>
                  </ul>
                  <!--end::Toolbar-->
                </div>
                <!--end::Header-->
                <!--begin::Header-->
                <div class="card-header py-3">
                  <h3 class="card-title d-flex align-items-start justify-content-center flex-column">
                    <span class="card-label font-weight-bolder text-dark">Detalles</span>
                  </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body" v-cloak>
                  <div class="">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-saldos-detalles" width="100%">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Monto</th>
                          <th>Tipo de pago</th> <!-- mercado pago/stripe -->
                          <th>Cuenta</th>
                          <th>Lugar de cobro</th>
                          <th>Fecha</th>
                          <th>Fecha de Pago</th>
                          <th>Pago</th>
                          <th>Acciones</th>

                          <!-- <th>Acciones</th> -->
                        </tr>
                      </thead>
                    </table>
                    <!--end: Datatable-->
                  </div>
                </div>
              </div>
            </div>
            <!--end::Body-->
          </div>
          <!--end::Card Datos de producto-->
        </div>
      </div>
    </div>
    <!--end::Content-->
  </div>
  <!--end::Profile 4-->

  <!-- Modal -->
  <div class="modal fade" id="modal-ver-visitas" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-ver-visitas-label" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 70%;">
      <div class="modal-content" style="padding: 15px;">
        <div class="d-flex" style="display: flex; justify-content: space-between;">
          <div class="d-flex align-items-center flex-wrap mr-2">
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
              Saldos
            </h5>
            <!--end::Title-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            <span class="text-muted font-weight-bold mr-4">Detalle del Saldo</span>
          </div>
          <div>
            <a @click="guardarSaldo" id="btnGuardar" data-toggle="tooltip" data-placement="top" data-original-title="Guardar" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
              <i class="fas fa-save "></i>
            </a>
            <a @click="archivarSaldo" data-toggle="tooltip" v-show="showModule" @submit.prevent="onSubmit" data-placement="top" data-original-title="Archivar" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
              <i class="fa fa-archive "></i>
            </a>
            <button type="button" class="close p-2" @click="hide_moda_saldo">
              <i aria-hidden="true" class="ki ki-close"></i>
            </button>
          </div>
        </div>
        <hr>
        <div class="d-flex flex-column flex-column-fluid">
          <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
              <!--begin::Card-->
              <div class="card card-custom">
                <!--begin::Card header-->
                <div class="py-2 py-lg-4 subheader-solid" id="kt_subheader">
                </div>
                <div class="card-body">
                  <form class="form" id="kt_form">
                    <div class="tab-content">
                      <!--begin::Tab-->
                      <div class="tab-pane show active px-7" id="producto_datos_generales" role="tabpanel">
                        <!--begin::Row-->
                        <div class="row">
                          <div class="col-xl-1"></div>
                          <div class="col-xl-8 my-2">
                            <!--begin::Row-->
                            <div class="row">
                              <label class="col-3"></label>
                              <div class="col-9">
                                <h6 class="text-dark font-weight-bold mb-10">Detalles</h6>
                              </div>
                            </div>
                            <!--end::Row-->
                            <!--begin::Group-->
                            <div class="form-group row" v-show="showModule">
                              <label class="col-form-label col-3 text-lg-right text-left">Id del Saldo:</label>
                              <div class="col-4">
                                <input v-model="id_balance" class="form-control form-control-lg form-control-solid" type="text" disabled>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-form-label col-3 text-lg-right text-left">Monto:</label>
                              <div class="col-9">
                                <input class="form-control form-control-lg form-control-solid" v-model="ammount" type="text" maxlength="40">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-form-label col-3 text-lg-right text-left">ID de Pago:</label>
                              <div class="col-9">
                                <input class="form-control form-control-lg form-control-solid" v-model="id_Pago" type="text" maxlength="100">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-form-label col-3 text-lg-right text-left">Estatus:</label>
                              <div class="col-9">
                                <select v-model="Pago" class="form-control">
                                  <option value="aprobado">pagado</option>
                                  <option value="pendiente">pendiente</option>
                                </select>
                              </div>

                              <!--  <div class="col-9">
                                  <input  class="form-control form-control-lg form-control-solid" v-model="Pago" type="text" maxlength="100">
                                </div> -->
                            </div>
                            <div class="form-group row">
                              <label class="col-form-label col-3 text-lg-right text-left">Fecha de Pago:</label>
                              <div class="col-4">
                                <input class="form-control form-control-lg form-control-solid" v-model="Fecha_Pago" type="date">
                              </div>
                            </div>
                            <!-- <div class="form-group row">
                                <label class="col-form-label col-3 text-lg-right text-left">¿ID de Mercado Pago?</label>
                                <div class="col-1">
                                  <input type="radio" id="mp" value="id_MP" v-model="checkedMethod" class="form-control form-control-sm form-control-solid">
                                </div>
                                <div class="col-2"></div>
                                <label class="col-form-label col-3 text-lg-right text-left">¿ID de Stripe?</label>
                                <div class="col-1">
                                  <input type="radio" id="stripe" value="id_Stripe" v-model="checkedMethod" class="form-control form-control-sm form-control-solid">
                                </div>
                              </div> -->
                            <div class="form-group row">
                              <label class="col-form-label col-3 text-lg-right text-left">Cuenta:</label>
                              <div class="col-9">
                                <input class="form-control form-control-lg form-control-solid" v-model="account" type="text" maxlength="100">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-form-label col-3 text-lg-right text-left">Lugar de Cobro:</label>
                              <div class="col-9">
                                <input class="form-control form-control-lg form-control-solid" v-model="paymentPlace" type="text" maxlength="50">
                              </div>
                            </div>
                            <!-- <div class="form-group row" v-show="false">
                              <label class="col-form-label col-3 text-lg-right text-left">Fecha de Creación:</label>
                                <div class="col-4">
                                  <input  class="form-control form-control-lg form-control-solid" v-model="date" type="date">
                                </div>
                              </div> -->

                            <!-- <ul>
                                <li><p>{{ammount}}</p></li>
                                <li><p>{{paymentMethod}}</p></li>
                                <li><p>{{checkedMethod}}</p></li>
                                <li><p>{{account}}</p></li>
                                <li><p>{{paymentPlace}}</p></li>
                              </ul> -->

                          </div>
                          <!--end::Group-->
                        </div>
                      </div>
                      <!--end::Row-->
                    </div>
                    <!--end::Tab-->
                </div>
                </form>
              </div>
              <!--begin::Card body-->
            </div>
            <!--end::Card-->
          </div>
          <!--end::Container-->
        </div>
      </div>
    </div>
  </div><!-- END:Modal -->
</div>
<!--end::Container-->

<!-- Modal-->
<div class="modal fade" id="modal-nueva-vista" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-vista-label" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modal-nueva-vista-label">Agregar / Editar vista</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group row" v-show="showModule">
          <label class="col-form-label col-3 text-lg-right text-left">Id del Saldo:</label>
          <div class="col-9">
            <input v-model="id_balance" class="form-control form-control-lg form-control-solid" type="text" disabled>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-form-label col-3 text-lg-right text-left">Monto:</label>
          <div class="col-9">
            <input class="form-control form-control-lg form-control-solid" v-model="ammount" type="text" maxlength="40">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-form-label col-3 text-lg-right text-left">ID de Pago:</label>
          <div class="col-9">
            <input class="form-control form-control-lg form-control-solid" v-model="id_Pago" type="text" maxlength="100">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-form-label col-3 text-lg-right text-left">Estatus:</label>
          <div class="col-9">
            <select v-model="Pago" class="form-control">
              <option value="aprobado">pagado</option>
              <option value="pendiente">pendiente</option>
            </select>
          </div>

          <!--  <div class="col-9">
                          <input  class="form-control form-control-lg form-control-solid" v-model="Pago" type="text" maxlength="100">
                        </div> -->
        </div>
        <div class="form-group row">
          <label class="col-form-label col-3 text-lg-right text-left">Fecha de Pago:</label>
          <div class="col-9">
            <input class="form-control form-control-lg form-control-solid" v-model="Fecha_Pago" type="date">
          </div>
        </div>
        <!-- <div class="form-group row">
                        <label class="col-form-label col-3 text-lg-right text-left">¿ID de Mercado Pago?</label>
                        <div class="col-1">
                          <input type="radio" id="mp" value="id_MP" v-model="checkedMethod" class="form-control form-control-sm form-control-solid">
                        </div>
                        <div class="col-2"></div>
                        <label class="col-form-label col-3 text-lg-right text-left">¿ID de Stripe?</label>
                        <div class="col-1">
                          <input type="radio" id="stripe" value="id_Stripe" v-model="checkedMethod" class="form-control form-control-sm form-control-solid">
                        </div>
                      </div> -->
        <div class="form-group row">
          <label class="col-form-label col-3 text-lg-right text-left">Cuenta:</label>
          <div class="col-9">
            <input class="form-control form-control-lg form-control-solid" v-model="account" type="text" maxlength="100">
          </div>
        </div>
        <div class="form-group row">
          <label class="col-form-label col-3 text-lg-right text-left">Lugar Cobro:</label>
          <div class="col-9">
            <input class="form-control form-control-lg form-control-solid" v-model="paymentPlace" type="text" maxlength="50">
          </div>
        </div>
        <!-- <div class="form-group row" v-show="false">
                      <label class="col-form-label col-3 text-lg-right text-left">Fecha de Creación:</label>
                        <div class="col-4">
                          <input  class="form-control form-control-lg form-control-solid" v-model="date" type="date">
                        </div>
                      </div> -->

        <!-- <ul>
                        <li><p>{{ammount}}</p></li>
                        <li><p>{{paymentMethod}}</p></li>
                        <li><p>{{checkedMethod}}</p></li>
                        <li><p>{{account}}</p></li>
                        <li><p>{{paymentPlace}}</p></li>
                      </ul> -->



      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" v-on:click="guardar_vista()">
          Guardar
        </button>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
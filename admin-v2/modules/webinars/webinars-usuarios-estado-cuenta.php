<?php
echo "<script> var id = " . ($_REQUEST["id"] ? $_REQUEST["id"] : "null") . "; </script>"
?>

<style>
  .row{
    margin: 1.25rem 0 !important;
  }
</style>
<div class="content d-flex flex-row flex-column-fluid" id="detallesUsuario" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Details-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
            <i class="far fa-caret-square-left"></i>
            </a>
            <!--begin::Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
            Estado de Cuenta
            </h5>
            <!--end::Title-->
            <!--begin::Separator-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
            <!--end::Separator-->
            <!--begin::Search Form-->
            <div class="d-flex align-items-center" id="kt_subheader_search">
            <span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
            </div>
            <!--end::Search Form-->
        </div>
        <!--end::Details-->

        </div>
    </div>
    <!--end::Container-->
    <div class="d-flex flex-column-fluid col-12">
        <!--begin::Container-->
        <div class="container" v-cloak style="width: 100% !important;">
        <!--begin::Card-->
        <div class="card card-custom" style="width:100%">
            <div class="card-body">
                <!-- <label class="col-form-label col-12 font-weight-bold">Nombre:<p>{{nombre}}</p> </label>
                <label class="col-form-label col-12 font-weight-bold">Correo:<p>{{email}}</p> </label> -->
            <div class="form-group row">
                <label for="fechaInicial" class="col-form-label col-sm-2">Fecha inicial:</label>
                    <div class="col-sm-4">
                        <input type="date" class="form-control" id="fechaInicial" v-model="fechaInicial">
                    </div>
                <label for="fechaFinal" class="col-form-label col-sm-2">Fecha final:</label>
                    <div class="col-sm-4">
                        <input type="date" class="form-control" id="fechaFinal" v-model="fechaFinal">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 text-right">
                        <button type="button" class="btn btn-primary" id="filtrarPorFecha" @click="filtrarPorFecha">Filtrar</button>
                        <button id="btn-borrar-filtro" class="btn btn-danger" @click="borrarFiltros">Borrar filtros</button>
                    </div>
            </div>
            <div>
                
            </div>
            <!--begin: Datatable-->
            <table class="table table-separate table-hover table-head-custom table-checkable display nowrap space" id="datatable-cursos" width="100%">
                <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Fecha</th>
                    <th class="text-center">Descripción</th>
                    <!-- <th class="text-center">Concepto</th> -->
                    <!-- <th class="text-center">Pedido</th> -->
                    <th class="text-center">Medio</th>
                    <!-- <th class="text-center">Cantidad</th> -->
                    <th class="text-center">Importe</th>
                    <th class="text-center">Cargo</th>
                    <!-- <th class="text-center">Abono</th> -->
                    <th class="text-center">Saldo</th>
                    <!-- <th class="text-center">Opciones</th> -->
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
</div>
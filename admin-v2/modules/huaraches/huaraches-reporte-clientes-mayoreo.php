<?php
    $reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
    $ubicaciones = json_decode($reponse)->data;
    $monthStart = date('01/m/Y');;
    $monthEnd = date('t/m/Y');
?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content"
    style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();"
                    class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
                    data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Huraraches > Reporte de ventas a clientes por mayoreo
                </h5>
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <button class="btn btn-primary btn-primary--icon mr-2" @click="all_info_sucursales"
                    v-if="all_sucursales==false">
                    <span>
                        <i class="far fa-building"></i>
                        <span>Todas las sucursales</span>
                    </span>
                </button>
                <button class="btn btn-primary btn-primary--icon mr-2" @click="una_sucursal"
                    v-else-if="all_sucursales==true">
                    <span>
                        <i class="far fa-building"></i>
                        <span>Una sucursal</span>
                    </span>
                </button>
                <div class="dropdown">
                    <button class="btn btn-light-primary dropdown-toggle" type="button"
                        <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?>
                        id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php if($_SESSION["ubicacion"]->NOMBRE){ echo $_SESSION["ubicacion"]->NOMBRE; } else { echo 'Selecciona sucursal'; } ?>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <?php
                        foreach ($ubicaciones as $key => $value) {
                            $params = http_build_query(array_merge($_GET, array('new_sucursal'=>$value->ID)));
                            echo '<a class="dropdown-item" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
                        } 
                    ?>
                    </div>
                </div>
                &nbsp;
                <!--begin::Actions-->
                <a id="export_excel" class="btn btn-primary btn-hover-primary btn-sm mr-2">
                    <i class="fas fa-download"></i>
                    Descargar excel
                </a>
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid flex-column">
        <div id="clevercloud-loanding">
            <img src="assets/images/clevercloud-loader.gif" alt="">
        </div>
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-body pt-15 px-18">
                    <!--begin: Search Form-->
                    <form class="">
                        <div class="row mb-8 align-middle">
                            <div class="col-lg-4 mb-lg-0 mb-6">
                                <label>Rango de fechas:</label>
                                <div class="input-daterange input-group" id="rango_fechas">
                                    <input type="text" class="form-control datatable-input" name="fecha_inicial"
                                        value="<?=$monthStart?>" placeholder="Desde" autocomplete="off" />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-ellipsis-h"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control datatable-input" name="fecha_final"
                                        value="<?=$monthEnd?>" placeholder="Hasta" autocomplete="off" />
                                </div>
                            </div>
                            <div class="col-lg-3 mb-lg-0 mb-3">
                                <label>Clientes:</label>
                                <select class="form-control custom-select" id="select_usuarios" v-model="usuario"
                                    style="width:90%">
                                    <option value="">Todos</option>
                                    <option v-for="cliente in clientes_ventas" :value=cliente.ID>{{cliente.NOMBRE}}
                                    </option>
                                </select>
                            </div>
                            <div class="col-lg-4 align-self-end">
                                <button class="btn btn-primary btn-primary--icon" @click="actualizar_tabla">
                                    <span>
                                        <i class="la la-search"></i>
                                        <span>Buscar</span>
                                    </span>
                                </button>&#160;&#160;
                                <button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros">
                                    <span>
                                        <i class="la la-close"></i>
                                        <span>Quitar Filtros</span>
                                    </span>
                                </button>
                            </div>
                            <!--<div class="col-sm-12 col-md-4 d-flex">
                                <div>
                                    <p class="mb-0">
                                        <span class="font-weight-bolder">Total de ventas por mayoreo: </span>${{total_mayoreo}}
                                    </p>
                                </div>
                            </div>-->
                        </div>
                    </form>
                    <!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable display nowrap"
                        id="datatable-clientes" width="100%">
                        <thead>
                            <tr>
                                <th>ID venta</th>
                                <th>Nombre</th>
                                <th>Teléfono</th>
                                <th>Total</th>
                                <th>Productos</th>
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
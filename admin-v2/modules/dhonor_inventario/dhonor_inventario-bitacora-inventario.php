<?php
$currentDay = date("d/m/Y");
?>
<!--begin::Page Vendors Styles(used by this page)-->
<style>
    @media screen and (max-width: 1124px) {
        #op_ordenar{
            width: 100px !important;
        }
    }
    .dtr-control
    {
        margin-left: 10px;
    }
</style>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Bitácora de inventario</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center flex-wrap">
                <div class="mr-3" style="width: 200px;">
                    <div class="input-daterange input-group input-group-sm" id="rango_fechas_subheader">
                        <input type="text" class="form-control" name="fecha_inicial" placeholder="Desde" autocomplete="off" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-ellipsis-h"></i>
                            </span>
                        </div>
                        <input type="text" class="form-control" name="fecha_final" placeholder="Hasta" autocomplete="off"/>
                    </div>
                </div>
                <div class="mr-3" style="width: 150px;">
                    <select class="form-control form-control-sm" v-model="filtro_tipo_movimiento" id="filtro_tipo_movimiento_subheader">
                        <option value="">Todos los tipos</option>
                        <option v-for="tipo in tipos_movimiento" :value="tipo.TIPO_MOVIMIENTO" :key="tipo.TIPO_MOVIMIENTO">
                            {{tipo.TIPO_MOVIMIENTO}}
                        </option>
                    </select>
                </div>
                <div class="mr-3" style="width: 150px;">
                    <select class="form-control form-control-sm" v-model="filtro_almacen" id="filtro_almacen_subheader">
                        <option value="">Todos los almacenes</option>
                        <option v-for="almacen in almacenes" :value="almacen.ID_ALMACEN" :key="almacen.ID_ALMACEN">
                            {{almacen.NOMBRE}}
                        </option>
                    </select>
                </div>
                <div class="mr-3" style="width: 200px;">
                    <div class="input-group input-group-sm">
                        <input type="text" placeholder="Buscar movimientos" class="form-control" v-model="busqueda_global">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-search"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default mr-2" @click="aplicar_filtros" contenteditable="false" style="cursor: pointer;"> 
                    Buscar 
                </a>
                <a class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default" @click="limpiar_filtros" contenteditable="false" style="cursor: pointer;"> 
                    Limpiar 
                </a>
            </div>
            <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
                {{total_de_resultados}} resultados
            </span>
        </div>
        <div class="d-flex align-items-center">
            <!-- <div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Exportar bitácora">
                <button type="button" class="btn btn-light-primary btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Exportar a...
                </button>
                <div class="dropdown-menu dropdown-menu-sm">
                    <ul class="navi">
                        <li class="navi-item">
                            <a href="#" id="export_pdf" class="navi-link">
                                <span class="navi-icon">
                                    <i class="far fa-file-pdf"></i>
                                </span>
                                <span class="navi-text">PDF</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="#" id="export_excel" class="navi-link">
                                <span class="navi-icon">
                                    <i class="far fa-file-excel"></i>
                                </span>
                                <span class="navi-text">Excel</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div> -->
        </div>
    </div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-body table-responsive">
                    <table class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Tipo de movimiento</th>
                                <th>Producto</th>
                                <th>Almacén origen</th>
                                <th>Almacén destino</th>
                                <th>Stock anterior</th>
                                <th>Stock posterior</th>
                                <th>Cantidad</th>
                                <th>Costo unitario</th>
                                <th>Costo total</th>
                                <th>Observaciones</th>
                                <th>Fecha movimiento</th>
                                <th>Usuario</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="movimientos_bitacora.length > 0">
                                <tr v-for="movimiento in movimientos_bitacora" :key="movimiento.ID_MOVIMIENTO">
                                    <td>
                                        <span class="font-weight-bold text-primary">{{movimiento.FOLIO_MOVIMIENTO}}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">{{movimiento.TIPO_MOVIMIENTO}}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-dark-75 font-weight-bolder font-size-lg mb-0">{{movimiento.NOMBRE}}</span>
                                            <span class="text-muted font-weight-bold">SKU: {{movimiento.SKU}}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-primary">{{movimiento.ALMACEN_ORIGEN || '-'}}</span>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-info">{{movimiento.ALMACEN_DESTINO || '-'}}</span>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold">{{parseFloat(movimiento.STOCK_ANTERIOR).toFixed(2)}}</span>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-success">{{parseFloat(movimiento.STOCK_POSTERIOR).toFixed(2)}}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">{{parseFloat(movimiento.CANTIDAD).toFixed(2)}}</span>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-success">${{parseFloat(movimiento.COSTO_UNITARIO).toFixed(2)}}</span>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-success">${{parseFloat(movimiento.COSTO_TOTAL).toFixed(2)}}</span>
                                    </td>
                                    <td>
                                        <span v-if="movimiento.OBSERVACIONES" class="text-muted small" :title="movimiento.OBSERVACIONES">
                                            {{movimiento.OBSERVACIONES.length > 50 ? movimiento.OBSERVACIONES.substring(0, 50) + '...' : movimiento.OBSERVACIONES}}
                                        </span>
                                        <span v-else>-</span>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <p class="font-weight-bolder text-primary mb-0">{{formatear_fecha(movimiento.FECHA_HORA_MOVIMIENTO)}}</p>
                                            <p class="text-muted font-size-sm mb-0">{{formatear_hora(movimiento.FECHA_HORA_MOVIMIENTO)}}</p>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold">{{movimiento.NOMBRE_USUARIO || '-'}}</span>
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="13" class="text-center text-muted py-4">
                                        No se encontraron movimientos
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Cuerpo de la vista -->

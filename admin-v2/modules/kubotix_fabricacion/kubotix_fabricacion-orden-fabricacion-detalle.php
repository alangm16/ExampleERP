<?php
// Obtener el ID de la orden desde la URL
$id_orden = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id_orden) {
    echo '<div class="alert alert-danger">Error: No se proporcionó ID de orden</div>';
    return;
}
?>

<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Orden de fabricación</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <span v-if="num_productos" id="kt_subheader_total" class="text-dark-50 font-weight-bold" v-cloak>
                    {{num_productos}} productos
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin productos
                </span>
            </div>
        </div>
        <!-- End of Info -->

        <!-- Start of Toolbar -->
        <div class="btn-group dropdown">
            <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Descargar
            </button>
            <!--div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" @click="exportar_excel">Excel</a>
            </div-->
        </div>
        <!-- End of Toolbar -->
    </div>
</div>

<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="orden" class="card card-custom card-body " style="height: 74vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">
                        <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{ orden.CODIGO }}</h1>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold label-light-primary label-inline" style="width: 100px;"> CREADO </div>
                        </div>

                        <hr />
                        <p><b>Cliente: </b>{{ orden.CLIENTE}}</p>
                        <p><b>Almacén: </b>{{ orden.ALMACEN}}</p>

                        <hr />

                        <p v-if="orden.FECHA_INICIO_PLANEADA"><b>Fecha inicio planeada: </b>{{ formatear_fecha(orden.FECHA_INICIO_PLANEADA) }}</p>
                        <p v-else>
                            <b>Fecha inicio planeada: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <p v-if="orden.FECHA_FIN_PLANEADA"><b>Fecha fin planeada: </b>{{ formatear_fecha(orden.FECHA_FIN_PLANEADA) }}</p>
                        <p v-else>
                            <b>Fecha fin planeada: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <p v-if="orden.FECHA_INICIO_REAL"><b>Fecha inicio real: </b>{{ formatear_fecha(orden.FECHA_INICIO_REAL) }}</p>
                        <p v-else>
                            <b>Fecha inicio real: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <p v-if="orden.FECHA_FIN_REAL"><b>Fecha fin real: </b>{{ formatear_fecha(orden.FECHA_FIN_REAL) }}</p>
                        <p v-else>
                            <b>Fecha fin real: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <hr />

                        <h5 class="d-flex align-self-center justify-content-center align-items-center">Comentarios adicionales</h5>
                        <br>
                        <p v-if="orden.COMENTARIOS" class="card p-2 mt-3" style="white-space: pre-line;">{{ orden.COMENTARIOS }}</p>
                        <p v-else class=" d-flex align-self-center justify-content-center align-items-center text-muted">Sin comentarios</p>

                    </div>

                    <div class="mt-2">
                        <div class="text-gray font-weight-light mb-0">
                            <p class="mb-0">Fecha de creación: {{ formatear_fecha_hora(orden.FECHA_CREACION) }}</p>
                            <p class="mb-0">Ultima actualización: {{ formatear_fecha_hora(orden.FECHA_ACTUALIZACION) }}</p>
                        </div>
                    </div>

                    <!-- End of Left Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
            <div class="col-sm-9 pl-3 h-100">
                <div v-if="orden" class="card card-custom" style="height: 74vh;" v-cloak>
                    <!-- Start of Right Column -->

                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="" @click="establecer_filtro()">
                                        <span class="nav-text font-size-lg">Todos</span>
                                    </button>
                                </li>
                                <!--li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro('en_proceso')">
                                        <span class="nav-text font-size-lg">En Proceso</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro('completado')">
                                        <span class="nav-text font-size-lg">Completados</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro('con_incidencias')">
                                        <span class="nav-text font-size-lg">Con incidencias</span>
                                    </button>
                                </li-->
                            </ul>
                        </div>
                    </div>

                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <table class="table table-head-custom">
                            <thead>
                                <tr class="align-middle text-center">
                                    <th class="align-middle">ID</th>
                                    <th class="align-middle" style="width: 250px;">Producto</th>
                                    <th>Cantidad Solicitada</th>
                                    <th>Cantidad Fabricada</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="productos_filtrados.length > 0">
                                    <tr v-for="producto in productos_filtrados" role="row" class="odd">
                                        <td class="text-center font-weight-bold" style="width: 5%;">{{ producto.ID }}</td>
                                        <td class="text-center">
                                            <div class="font-weight-bold font-size-lg">{{ producto.NOMBRE_PRODUCTO }}</div>
                                            <div class="text-muted">{{ producto.CODIGO_PRODUCTO }}</div>
                                        </td>
                                        <td class="text-center">{{ producto.CANTIDAD_SOLICITADA }}</td>
                                        <td class="text-center">{{ producto.CANTIDAD_FABRICADA || 0 }}</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="4" class="text-center pt-20">
                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <!-- End of Table Content -->
                    </div>

                    <!-- End of Right Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener los detalles de la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>

                <!-- Tabla oculta para generar el excel de los productos -->
                <div style="display: none!important;">
                    <!-- Start of Table Content -->
                    <table class="table" id="tabla-productos" data-cols-width="10,25,30,15,15,20,25">
                        <thead class="thead">
                            <tr class="align-middle text-center">
                                <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">ID</th>
                                <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SKU</th>
                                <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRODUCTO</th>
                                <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SOLICITADOS</th>
                                <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">FABRICADOS</th>
                                <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">COSTO INDIVIDUAL</th>
                                <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">INCIDENCIAS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="productos.length > 0">
                                <tr v-for="producto in productos">
                                    <td class="text-center" data-a-h="center">{{ producto.ID }}</td>
                                    <td data-a-h="center">{{ producto.CODIGO_PRODUCTO }}</td>
                                    <td data-a-h="center">{{ producto.NOMBRE_PRODUCTO }}</td>
                                    <td class="text-center" data-t="n" data-a-h="center">{{ producto.CANTIDAD_SOLICITADA }}</td>
                                    <td class="text-center" data-t="n" data-a-h="center">{{ producto.CANTIDAD_FABRICADA || 0 }}</td>
                                    <td class="text-center" data-t="n" data-a-h="center">{{ producto.PRECIO_UNITARIO || 0 }}</td>
                                    <td data-a-h="center">{{ producto.INCIDENCIAS || 'Sin Incidencias' }}</td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="7" class="text-center pt-20">
                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                        <h5 class="text-dark-50">
                                            <i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados
                                        </h5>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <!-- End of Table Content -->
                </div>
                <!-- Termina tabla oculta para generar el excel de los productos -->
            </div>
        </div>
    </div>
</div>

<script>
    var global_id_orden = '<?= $id_orden ?>';
</script> 
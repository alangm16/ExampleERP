<?php
// Obtener el ID del lote desde la URL
$id_lote = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id_lote) {
    echo '<div class="alert alert-danger">Error: No se proporcionó ID de lote</div>';
    return;
}
?>

<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Lote</h6>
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
    </div>
</div>

<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="lote" class="card card-custom card-body " style="height: 74vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">
                        <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{ lote.CODIGO_LOTE }}</h1>

                        <hr />
                        <p><b>Fecha caducidad: </b>{{ formatear_fecha(lote.FECHA_CADUCIDAD) }}</p>
                        <p><b>Temperatura recepción: </b>{{ lote.TEMPERATURA_RECEPCION }}</p>
                        <p><b>Fecha ingreso: </b>{{ formatear_fecha_hora(lote.FECHA_INICIO_PLANEADA) }}</p>
                        <p v-if="lote.FOLIO_REQUISICION"><b>Requisición: </b>{{ lote.FOLIO_REQUISICION }}</p>

                    </div>

                    <div class="mt-2">
                        <div class="text-gray font-weight-light mb-0">
                            <p class="mb-0">Fecha de creación: {{ formatear_fecha_hora(lote.FECHA_CREACION) }}</p>
                            <p class="mb-0">Ultima actualización: {{ formatear_fecha_hora(lote.FECHA_ACTUALIZACION) }}</p>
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
                <div v-if="lote" class="card card-custom" style="height: 74vh;" v-cloak>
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
                                    <th class="align-middle">Almacén</th>
                                    <th>Existencias</th>
                                    <th>Costo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="productos_filtrados.length > 0">
                                    <tr v-for="producto in productos_filtrados" role="row" class="odd">
                                        <td class="text-center font-weight-bold" style="width: 5%;">{{ producto.ID }}</td>
                                        <td class="text-center">
                                            <div class="font-weight-bold font-size-lg">{{ producto.NOMBRE_PRODUCTO }}</div>
                                            <div class="text-muted">{{ producto.SKU }}</div>
                                        </td>
                                        <td class="text-center">{{ producto.NOMBRE_ALMACEN }}</td>
                                        <td class="text-center">{{ (Number(producto.EXISTENCIAS) || 0).toFixed(2) }}</td>
                                        <td class="text-center">{{ (Number(producto.COSTO) || 0).toFixed(2) }}</td>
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
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener los detalles del lote</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var global_id_lote = '<?= $id_lote ?>';
</script> 
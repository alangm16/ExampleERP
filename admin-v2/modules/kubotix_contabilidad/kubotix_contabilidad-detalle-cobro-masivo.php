<!-- Toolbar -->
<div class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Detalles del Cobro</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
        </div>
        <!-- End of Info -->
    </div>
</div>


<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="id_corte_masivo" class="card card-custom card-body " style="height: 74vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">

                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">PAGO MASIVO</h3>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">{{detalles_corte.ID}}</div>
                        </div>

                        <hr />
                        <p><b>Cliente: </b>{{detalles_corte.CLIENTE}}</p>
                        <p><b>Vendedor: </b>{{detalles_corte.VENDEDOR}}</p>
                        <p><b>Fecha:</b> {{detalles_corte.FECHA_CREACION}}</p>
                        <p><b>Forma de Pago: </b>{{detalles_corte.FORMA_DE_PAGO}}</p>
                        <p><b>Monto Total: </b>{{detalles_corte.MONTO_TOTAL}}</p>

                        <hr />
                        <h6 class="d-flex align-self-center justify-content-center align-items-center">Comentarios adicionales</h6>
                        <p v-if="detalles_corte.DESCRIPCION" class="p-2 mt-3">{{detalles_corte.DESCRIPCION}}</p>
                        <p v-else class="d-flex align-self-center justify-content-center align-items-center text-muted">Sin comentarios</p>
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
                <div v-if="id_corte_masivo" class="card card-custom" style="height: 74vh;" v-cloak>
                    <!-- Start of Right Column -->
                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" :class="{ 'active': active_tab === 'detalles' }" @click="mostrar_modulo('detalles')">
                                        <span class="nav-text font-size-lg">Detalles</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" :class="{ 'active': active_tab === 'ingresos' }" @click="mostrar_modulo('ingresos')">
                                        <span class="nav-text font-size-lg">Ingresos</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <!-- Tabla Detalles -->
                        <template v-if="active_tab === 'detalles'">
                            <table class="table table-head-custom">
                                <thead>
                                    <tr>
                                        <th>Remision</th>
                                        <th>Nombre del producto</th>
                                        <th>Piezas cobradas</th>
                                        <th>Total</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="detalles_items_corte">
                                        <tr v-for="(index, clave) in detalles_items_corte">
                                            <td>{{index.CODIGO_INTERNO}}</td>
                                            <td>{{index.NOMBRE_PRODUCTO}}</td>
                                            <td>{{index.PIEZAS_COBRADAS}}</td>
                                            <td>{{index.COSTO_PIEZA}}</td>
                                            <td>{{index.TOTAL_PRODUCTO}}</td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="14" class="text-center pt-20">
                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </template>
                        <!-- Tabla Detalles -->
                        <!-- Tabla Ingresos -->
                        <template v-if="active_tab === 'ingresos'">
                            <table class="table table-head-custom">
                                <thead>
                                    <tr class="align-middle text-center">
                                        <th>ID</th>
                                        <th>MONTO VENTAS</th>
                                        <th>FORMA</th>
                                        <th>FECHA</th>
                                        <th>DESCRIPCION</th>
                                        <th>REMISION</th>
                                        <th>ACCIONES</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if=" detalles_ingresos_corte > 0 || Object.keys(detalles_ingresos_corte).length > 0">
                                        <tr v-for="index in detalles_ingresos_corte">
                                            <td class="text-center">{{index.ID_INGRESO}}</td>
                                            <td class="text-center">{{index.MONTO_INGRESO}}</td>
                                            <td class="text-center">{{index.FORMA}}</td>
                                            <td class="text-center">{{index.FECHA_CREACION}}</td>
                                            <td class="text-center">{{index.DESCRIPCION}}</td>
                                            <td class="text-center">{{index.CODIGO_INTERNO}}</td>
                                            <td class="text-center">
                                                <div class="btn-group dropdown">
                                                    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Opciones
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item" @click="mostrar_modal_detalles_item(index)">Revisar</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="14" class="text-center pt-20">
                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </template>
                        <!-- Tabla Ingresos -->
                    </div>
                    <!-- END of Table Content -->
                    <!-- End of Right Column -->
                </div>
            </div>

        </div>
    </div>


    <!--Modal para mostrar informacion del Item-->
    <div class="modal fade" id="modal-informacion-item" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-titulo">Producto</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-body d-flex justify-content-center" style="background-color: none;">
                        <table class="table table-head-custom">
                            <thead>
                                <tr class="align-middle text-center">
                                    <th>ID</th>
                                    <th>NOMBRE DEL PRODUCTO</th>
                                    <th>REMISION PERTENECIENTE</th>
                                    <th>PIEZAS COBRADAS</th>
                                    <th>SKU</th>
                                    <th>TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="detalles_items_ingreso">
                                    <tr v-for="index in detalles_items_ingreso">
                                        <td class="text-center">{{index.ID_PRODUCTO}}</td>
                                        <td class="text-center">{{index.NOMBRE_PRODUCTO}}</td>
                                        <td class="text-center">{{index.CODIGO_INTERNO}}</td>
                                        <td class="text-center">{{index.PIEZAS_COBRADAS}}</td>
                                        <td class="text-center">{{index.SKU}}</td>
                                        <td class="text-center">{{index.TOTAL_PRODUCTO}}</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="14" class="text-center pt-20">
                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    var global_id_corte_masivo = '<?= $_POST['id_corte_masivo'] ?? '' ?>';
</script>
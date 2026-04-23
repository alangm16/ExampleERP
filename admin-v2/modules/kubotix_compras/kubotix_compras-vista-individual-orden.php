<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Orden de compra</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold" v-cloak>
                    {{total_de_resultados}} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin resultados
                </span>
            </div>
        </div>
        <!-- End of Info -->

        <!-- Start of Toolbar -->
        <div class="dropdown" v-if="detalle_carga == 1">
            <button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base dropdown-toggle"
                type="button"
                id="dropdownMenuButton"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false">
                Descarga
            </button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" href="#" @click="modal_orden_compra"> Descargar PDF </a>
                <a class="dropdown-item" href="#" @click="descargar_excel"> Descargar Excel </a>
            </div>
        </div>
        <span v-else class="d-inline-block" data-container="body" data-toggle="popover" data-placement="right" data-html="true"
            title="Descarga desabilitada" data-content="La descarga estará disponible una vez que se complete la carga de detalles de la compra.">
            <button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base" style="pointer-events: none;" type="button" disabled>Descarga</button>
        </span>
        <!-- End of Toolbar -->
        
    </div>
</div>


<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="id_orden" class="card card-custom card-body " style="height: 74vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">

                        <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{ orden.CODIGO_INTERNO }}</h1>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">{{ orden.ESTADO }}</div>
                        </div>

                        <hr />
                        <p><b>Proveedor: </b>{{ orden.NOMBRE_PROVEEDOR }}</p>
                        <p><b>Almacén: </b>{{ orden.NOMBRE_ALMACEN }}</p>

                        <hr />

                        <p v-if="orden.FECHA_SOLICITUD"><b>Fecha de solicitud: </b>{{ orden.FECHA_SOLICITUD }}</p>
                        <p v-else>
                            <b>Fecha de solicitud: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <p v-if="orden.FECHA_PROGRAMADA_RECEPCION"><b>Fecha programada: </b>{{ orden.FECHA_PROGRAMADA_RECEPCION }}</p>
                        <p v-else>
                            <b>Fecha programada: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <p v-if="orden.FECHA_RECIBIDO"><b>Fecha de recepción: </b>{{ orden.FECHA_RECIBIDO }}</p>
                        <p v-else>
                            <b>Fecha de recepción: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <hr />

                        <h5 class="d-flex align-self-center justify-content-center align-items-center">Comentarios adicionales</h5>
                        <p v-if="orden.COMENTARIOS" class="card p-2 mt-3" style="white-space: pre-line;">{{ orden.COMENTARIOS }}</p>
                        <p v-else class="d-flex align-self-center justify-content-center align-items-center text-muted">Sin comentarios</p>

                    </div>

                    <div class="mt-2">
                        <div class="text-gray font-weight-light mb-0">
                            <p class="mb-0">Fecha de creación: {{ orden.FECHA_ELABORACION }}</p>
                            <p class="mb-0">Ultima actualización: {{ orden.FECHA_ACTUALIZACION }}</p>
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
                <div v-if="id_orden" class="card card-custom" style="height: 74vh;" v-cloak>
                    <!-- Start of Right Column -->

                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="" @click="establecer_filtro()">
                                        <span class="nav-text font-size-lg">Todos</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(1)">
                                        <span class="nav-text font-size-lg">Recibidos</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(2)">
                                        <span class="nav-text font-size-lg">No recibidos</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(3)">
                                        <span class="nav-text font-size-lg">Con incidencias</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(4)">
                                        <span class="nav-text font-size-lg">Devoluciones</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <table class="table table-head-custom">
                            <thead>
                                <tr class="align-middle">
                                    <th class="align-middle" v-if="filtro != 4">ID</th>
                                    <th class="align-middle" v-if="filtro != 4">Producto</th>
                                    <th class="align-middle text-center" v-if="filtro == 4">Folio devolución</th>
                                    <th v-if="filtro != 4">Cantidad Solicitada</th>
                                    <th v-if="filtro != 4">Cantidad Recibida</th>
                                    <th v-if="filtro != 4">Costo Individual</th>
                                    <th class="align-middle align-self-center justify-content-center text-center" v-if="filtro != 4">Incidencias</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="detalles.length > 0 || Object.keys(detalles).length > 0">
                                    <tr v-for="(index, clave) in detalles">
                                        <td class="text-center" v-if="filtro != 4">{{ index.ID }}</td>

                                        <td v-if="filtro == 4">
                                            <div class="accordion accordion-light accordion-light-borderless accordion-svg-toggle">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <div class="card-title collapsed" data-toggle="collapse" :data-target="'#collapse' + clave">
                                                            <span class="svg-icon svg-icon-primary">
                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                                        <path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
                                                                        <path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999) "></path>
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                            <div class="card-label pl-4 d-flex justify-content-between align-items-center">
                                                                {{ clave }}
                                                                <button type="button" class="btn btn-light-primary" @click.stop="modal_orden_devolucion_individual(index)">
                                                                    <i class="fas fa-file-download p-0"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div :id="'collapse' + clave" class="collapse">
                                                        <table class="datatable-bordered datatable-head-custom datatable-table w-100" id="kt_datatable">
                                                            <thead class="datatable-head">
                                                                <tr class="datatable-row align-middle text-center">
                                                                    <th class="datatable-cell datatable-cell-sort">
                                                                        <span>ID</span>
                                                                    </th>

                                                                    <th class="datatable-cell datatable-cell-sort">
                                                                        <span>Status</span>
                                                                    </th>

                                                                    <th class="datatable-cell datatable-cell-sort">
                                                                        <span>Producto</span>
                                                                    </th>

                                                                    <th class="datatable-cell datatable-cell-sort">
                                                                        <span>Devolución</span>
                                                                    </th>

                                                                    <th class="datatable-cell datatable-cell-sort">
                                                                        <span>Comentario</span>
                                                                    </th>

                                                                    <th class="datatable-cell datatable-cell-sort">
                                                                        <span>Incidencias</span>
                                                                    </th>

                                                                    <th class="datatable-cell datatable-cell-sort">
                                                                        <span>Motivo</span>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="datatable-body">
                                                                <tr class="datatable-row text-center" v-for="(item, i) in index" :key="i">
                                                                    <td class="datatable-cell" v-if="item">
                                                                        {{ item.ID }}
                                                                    </td>

                                                                    <td class="datatable-cell">
                                                                        <span><span class="label font-weight-bold label-lg label-light-primary label-inline" v-if="item"> {{ item.STATUS }}</span></span>
                                                                    </td>

                                                                    <td class="datatable-cell" v-if="item">
                                                                        {{ item.NOMBRE_PRODUCTO }} <br />
                                                                        <a class="text-muted">{{ item.SKU }}<a>
                                                                    </td>

                                                                    <td class="datatable-cell" v-if="item">
                                                                        Planificados: {{item.CANTIDAD_POR_DEVOLVER}} <br />
                                                                        Devueltos: {{ item.CANTIDAD_DEVUELTA !== null ? item.CANTIDAD_DEVUELTA : 0 }}
                                                                    </td>

                                                                    <td class="datatable-cell" v-if="item">
                                                                        {{ item.COMENTARIOS_DEVOLUCION == null ? "-" : item.COMENTARIOS_DEVOLUCION}}
                                                                    </td>

                                                                    <td class="datatable-cell" v-if="item">
                                                                        {{ item.COMENTARIOS == null ? "Sin incidencias" : item.COMENTARIOS }}
                                                                    </td>

                                                                    <td class="datatable-cell" v-if="item">
                                                                        {{ item.MOTIVO }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td v-if="filtro != 4">
                                            <a>{{ index.NOMBRE_PRODUCTO }}<a><br>
                                                    <a class="text-muted">{{ index.SKU }}<a>
                                        </td>


                                        <td class="text-center" v-if="filtro != 4">{{ index.CANTIDAD_SOLICITADA }}</td>
                                        <td class="text-center" v-if="filtro != 4">{{ index.CANTIDAD_RECIBIDA }}</td>

                                        <td class="text-center" v-if="filtro != 4">{{ index.COSTO_INDIVIDUAL }}</td>

                                        <td v-if="index.COMENTARIOS" style="max-width: 200px;" v-if="filtro != 4">{{ index.COMENTARIOS }}</td>
                                        <template v-else>
                                            <td class="align-middle text-center text-muted" v-if="filtro != 4">Sin Incidencias</td>
                                        </template>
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
                        <!-- End of Table Content -->

                    </div>

                    <!-- Tabla oculta para generar el excel de orden de compra -->
                    <div style="display: none!important;">
                        <table class="table" id="tabla-orden-compra" :data-cols-width="colum_excel">
                            <thead class="thead">
                                <tr>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">ID</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRODUCTO</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">CANTIDAD SOLICITADA</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">CANTIDAD RECIBIDA</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">COSTO INDIVIDUAL</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">INCIDENCIAS</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">CARACTERÍSTICAS DEL PRODUCTO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="compra in compras_excel.filter(c => {
                                            const estadosValidos = ['CONFIRMADA', 'RECIBIDA', 'COMPLETADA'];
                                            return !estadosValidos.includes(orden.ESTADO) || c.CANTIDAD_RECIBIDA !== null;
                                        })" 
                                    :key="compra.ID" 
                                    role="row" 
                                    class="odd">
                                    <td data-a-h="center">{{ compra.ID }}</td>
                                    <td data-a-h="center">{{ compra.NOMBRE_PRODUCTO }}</td>
                                    <td data-a-h="center">{{ compra.CANTIDAD_SOLICITADA }}</td>
                                    <td data-a-h="center">{{ compra.CANTIDAD_RECIBIDA }}</td>
                                    <td data-a-h="center">{{ compra.COSTO_INDIVIDUAL }}</td>
                                    <td data-a-h="center">{{ compra.COMENTARIOS }}</td>
                                    <td data-a-h="center">{{ compra.CARACTERISTICAS_PRODUCTO }}</td>
                                </tr>
                                <tr>
                                    <td colspan="7">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td colspan="2" data-a-h="right"><strong>COMENTARIOS:</strong></td>
                                    <td colspan="5" data-a-h="left">{{ orden.COMENTARIOS ?? 'Sin comentarios' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Termina tabla oculta para generar el excel de orden de compra -->

                    <!--begin::Pagination-->
                    <div class="container mb-5" v-if="total_de_paginas">
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                            <div class="d-flex flex-wrap py-2">
                                <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                    <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                </a>
                                <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                    <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                </a>
                                <span class="text-muted ml-10 mr-10 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
                                <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                    Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                </a>
                                <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                    <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!--end:: Pagination-->


                    <!-- End of Right Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 74vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener los detalles de la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-imprimir-orden-compra" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Orden de compra</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-body d-flex justify-content-center" style="background-color: none;">
                    <div id="reporte" v-html="reporte"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal devolucion individual -->
<div class="modal fade" id="vue-modal-imprimir-devolucion-individual" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Devolución</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-body " style="background-color: none;">
                    <div id="orden_devolucion" v-html="orden"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
            </div>
        </div>
    </div>
</div>

<script>
    var global_id_orden = '<?= $_POST['id_orden_entrada'] ?? '' ?>';
</script>
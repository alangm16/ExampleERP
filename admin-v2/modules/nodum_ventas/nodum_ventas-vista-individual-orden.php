<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Orden de venta</h6>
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

        <div class="btn-group dropdown">
					<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Descargar
					</button>

				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                    <a class="dropdown-item" @click="exportar_excel">Excel</a>

                    <a class="dropdown-item" @click="modal_orden_venta" v-if="detalle_cargado == 1">PDF</a>
                        <span v-else class="d-inline-block" data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                            title="Descarga desabilitada" data-content="
                            La descarga estará disponible una vez que se complete la carga de detalles de la venta.
                            ">
                            <a class="dropdown-item" style="pointer-events: none;" type="button" disabled>PDF</a>
                        </span>               
				</div>
		</div>        


        <!-- <button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base" @click="exportar_excel">Excel</button>

        <button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base" @click="modal_orden_venta" v-if="detalle_cargado == 1">Descargar</button>
            <span v-else class="d-inline-block" data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                title="Descarga desabilitada" data-content="
                La descarga estará disponible una vez que se complete la carga de detalles de la venta.
                ">
                <button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base" style="pointer-events: none;" type="button" disabled>Descargar</button>
            </span> -->
        
        <!-- End of Toolbar -->
    </div>
</div>


<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="id_orden" class="card card-custom card-body " style="height: 85vh;" v-cloak>
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">

                        <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{ orden.CODIGO_INTERNO }}</h1>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">{{ orden.ESTADO }}</div>
                        </div>

                        <hr />
                        <p><b>Cliente: </b>{{ orden.NOMBRE_CLIENTE }}</p>
                        <p v-if="orden.AGENTE"><b>Agente de venta: </b>{{ orden.AGENTE }}</p>
                        <p v-else><b>Agente de venta: </b>Sin especificar</p>
                        <p><b>Almacén: </b>{{ orden.NOMBRE_ALMACEN }}</p>
                        <p v-if="orden.TIPO_PAGO"><b>Tipo de Pago: </b>{{ orden.TIPO_PAGO }}</p>
                        <p v-else>
                            <b>Tipo de Pago: </b><span class="text-muted">Sin especificar</span>
                        </p>

                        <hr />

                        <p v-if="orden.FECHA_PROGRAMADA_ENVIO"><b>Fecha prog. de envio: </b>{{ orden.FECHA_PROGRAMADA_ENVIO }}</p>
                        <p v-else>
                            <b>Fecha prog. de envio: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <p v-if="orden.FECHA_ESTIMADA_LLEGADA"><b>Fecha prog. de llegada: </b>{{ orden.FECHA_ESTIMADA_LLEGADA }}</p>
                        <p v-else>
                            <b>Fecha prog. de llegada: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <p v-if="orden.FECHA_RECEPCION"><b>Fecha de recepción: </b>{{ orden.FECHA_RECEPCION }}</p>
                        <p v-else>
                            <b>Fecha de recepción: </b><span class="text-muted">Sin programar</span>
                        </p>

                        <hr />

                        <h5 class="d-flex align-self-center justify-content-center align-items-center">Comentarios adicionales</h5>
                        <p v-if="orden.COMENTARIOS" class="card p-2 mt-3" style="white-space: pre-line;">{{ orden.COMENTARIOS }}</p>
                        <p v-else class=" d-flex align-self-center justify-content-center align-items-center text-muted">Sin comentarios</p>
                    </div>

                    <div class="mt-2">
                        <div class="text-gray font-weight-light mb-0">
                            <p v-if="orden.USUARIO_CREACION" class="mb-0">Creador por: {{ orden.USUARIO_CREACION }}</p>
                            <p class="mb-0">Fecha de creación: {{ orden.FECHA_CREACION }}</p>
                            <p class="mb-0">Ultima actualización: {{ orden.FECHA_ACTUALIZACION }}</p>
                        </div>
                    </div>

                    <!-- End of Left Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 85vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>

            <div class="col-sm-9 pl-3 h-100">
                <div v-if="id_orden" class="card card-custom" style="height: 85vh;" v-cloak>
                    <!-- Start of Right Column -->

                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="" @click="establecer_filtro()">
                                        <span class="nav-text font-size-lg">Todos</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <table class="table table-head-custom" >
                            <thead>
                                <tr class="align-middle text-center" >
                                    <th class="align-middle" >ID</th>
                                    <th class="align-middle" style="width: 250px;">Producto</th>
                                    <th>SOLICITADOS</th>
                                    <th>ENVIADOS</th>
                                    <th>PRECIO</th>
                                    <th>DESCUENTO P/U</th>
                                    <th>SUBTOTAL</th>
                                    <th class="align-middle align-self-center justify-content-center text-center">Incidencias</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="detalles.length > 0 || Object.keys(detalles).length > 0">
                                    <tr v-for="(index, clave) in detalles">
                                        <td class="text-center" >{{ index.ID }}</td>
                                        <td>
                                            <a>{{ index.NOMBRE_PRODUCTO }}<a><br>
                                            <a class="text-muted">SKU:{{ index.SKU }}<a>
                                        </td>
                                        <td class="text-center">{{ index.CANTIDAD_SOLICITADA }}</td>
                                        <td class="text-center">{{ index.CANTIDAD_ENVIADA }}</td>
                                        <td class="text-center">{{ index.PRECIO_VENTA_PUBLICO }}</td>
                                        <td class="text-center">{{ (parseFloat(index.DESCUENTO_PORCENTUAL) * parseFloat(index.PRECIO_VENTA_PUBLICO) /100)}}</td>
                                        <td class="text-center">{{ (parseInt(index.CANTIDAD_ENVIADA??index.CANTIDAD_SOLICITADA) * parseFloat(index.PRECIO_VENTA_PUBLICO) - (parseFloat(index.DESCUENTO_PORCENTUAL) * parseFloat(index.PRECIO_VENTA_PUBLICO) /100 * parseInt(index.CANTIDAD_ENVIADA??index.CANTIDAD_SOLICITADA)) ) }}</td>
                                        <template>
                                            <td v-if="index.COMENTARIOS" style="max-width: 200px;" class="align-middle text-center">{{ index.COMENTARIOS }}</td>
                                            <td v-else class="align-middle text-center text-muted" >Sin Incidencias</td>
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

                <!-- Tabla oculta para generar el excel de los productos -->

                <div  style="display: none!important;">
                     <!-- Start of Table Content -->
                    <table class="table table-head-custom" id="tabla-productos" data-cols-width="10,25,25,20,15,15,25,25,20">
                            <thead>
                                <tr class="align-middle text-center">
                                    <th class="align-middle" data-a-h="center">ID</th>
                                    <th class="align-middle" data-a-h="center">SKU</th>
                                    <th class="align-middle" data-a-h="center" style="width: 250px;">Producto</th>
                                    <th data-a-h="center">SOLICITADOS</th>
                                    <th data-a-h="center">ENVIADOS</th>
                                    <th data-a-h="center">PRECIO</th>
                                    <th data-a-h="center">DESCUENTO P/U</th>
                                    <th data-a-h="center">SUBTOTAL</th>
                                    <th data-a-h="center" class="align-middle align-self-center justify-content-center text-center">Incidencias</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="detalles.length > 0 || Object.keys(detalles).length > 0">
                                    <tr v-for="(index, clave) in productos">
                                        <td class="text-center" data-a-h="center">{{ index.ID }}</td>
                                        <td  data-a-h="center"> {{index.SKU}}</td>
                                        <td data-a-h="center">
                                            <a>{{ index.NOMBRE_PRODUCTO }}
                                            <a>
                                        </td>
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.CANTIDAD_SOLICITADA }}</td>
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.CANTIDAD_ENVIADA }}</td>
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.PRECIO_VENTA_PUBLICO }}</td>
                                        <td class="text-center">{{ (parseFloat(index.DESCUENTO_PORCENTUAL) * parseFloat(index.PRECIO_VENTA_PUBLICO) /100)}}</td>
                                        <td class="text-center">{{ (parseInt(index.CANTIDAD_ENVIADA??index.CANTIDAD_SOLICITADA) * parseFloat(index.PRECIO_VENTA_PUBLICO) - (parseFloat(index.DESCUENTO_PORCENTUAL) * parseFloat(index.PRECIO_VENTA_PUBLICO) /100 * parseInt(index.CANTIDAD_ENVIADA??index.CANTIDAD_SOLICITADA)) ) }}</td>
                                        <template>
                                            <td v-if="index.COMENTARIOS" style="max-width: 200px;" class="align-middle text-center">{{ index.COMENTARIOS }}</td>
                                            <td v-else class="align-middle text-center text-muted" data-a-h="center">Sin Incidencias</td>
                                        </template>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td data-a-h="center">Descuento general: {{descuento_excel}}</td>
                                        <td data-a-h="center">Total: {{total_excel}}</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                    <td colspan="14" class="text-center pt-20">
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
<!-- Modal-->
<div class="modal fade" id="vue-modal-imprimir-orden-venta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-titulo">Orden de venta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                <div class="modal-body " style="background-color: none;">
                                <div id="orden" v-html="orden" ></div>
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
    var global_id_orden = '<?= $_POST['id_orden_venta'] ?? '' ?>';
</script>
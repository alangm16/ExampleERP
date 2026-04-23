<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Orden de traslado</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    {{total_de_resultados}} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin resultados
                </span>
            </div>
        </div>
        <!-- End of Info -->

        <!-- Start of Toolbar -->
        <div class="d-flex align-items-center">
            <div class="ml-2" data-toggle="tooltip" data-placement="top" v-bind:data-original-title="descargar_orden? 'Descarga la orden' : 'El documento estará listo cuando hayas cargado productos a la orden'">
                <a @click="show_modal_generar_pdf()" class="btn btn-sm btn-light-primary px-4 font-weight-bold font-size-base" v-bind:class="descargar_orden?'':'disabled'" > Descarga orden </a>
            </div>
		</div>
        <!-- End of Toolbar -->
    </div>
</div>


<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2" v-cloak>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="id_orden" class="card card-custom card-body " style="height: 80vh; overflow-y:auto!important;" >
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1">

                        <h2 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{ orden.CODIGO_INTERNO }}</h2>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">{{ orden.NOMBRE_STATUS }}</div>
                        </div>

                        <hr /> 
                        <p><b>Origen: </b>{{ orden.NOMBRE_ALMACEN_ORIGEN }}</p>
                        <p><b>Destino: </b>{{ orden.NOMBRE_ALMACEN_DESTINO }}</p>

                        <hr /> <!-- Información de envío -->

                        <p v-if="orden.FECHA_PROGRAMADA_ENVIO"><b>Programado de envío: </b>{{ orden.FECHA_PROGRAMADA_ENVIO }}</p>

                        <p v-if="orden.FECHA_ENVIADO"><b>Enviado el: </b>{{ orden.FECHA_ENVIADO }}</p>

                        <p v-if="orden.NOMBRE_USUARIO_ENVIO"><b>Por: </b>{{ orden.NOMBRE_USUARIO_ENVIO }}</p>

                        <hr /> <!-- Información de recepción -->

                        <p v-if="orden.FECHA_ESTIMADA_RECEPCION"><b>Estimado de recepción: </b>{{ orden.FECHA_ESTIMADA_RECEPCION }}</p>
                        <p v-if="orden.FECHA_RECIBIDO"><b>Recibido el: </b>{{ orden.FECHA_RECIBIDO }}</p>
                        <p v-if="orden.NOMBRE_USUARIO_RECEPCION"><b>Por: </b>{{ orden.NOMBRE_USUARIO_RECEPCION }}</p>

                        <hr /> <!-- Comentarios y sugerencias-->

                        <h5 class="d-flex align-self-center justify-content-center align-items-center">Comentarios adicionales</h5>
                        <p v-if="orden.COMENTARIOS" class="card p-2 mt-3" style="white-space: pre-line;">{{ orden.COMENTARIOS }}</p>
                        <p v-else class="d-flex align-self-center justify-content-center align-items-center text-muted">Sin comentarios</p>

                        <h5 class="d-flex align-self-center justify-content-center align-items-center mt-4">Observaciones</h5>
                        <p v-if="orden.DETALLE_CARGADO == 0" class="text-gray font-weight-light mb-0">- No se ha cargado el detalle de productos (necesario para poder confirmar la orden) </p>
                        <p v-if="!orden.FECHA_ENVIADO" class="text-gray font-weight-light mb-0">- No se ha enviado esta orden</p>
                        <p v-if="!orden.FECHA_RECIBIDO" class="text-gray font-weight-light mb-0">- La orden no ha sido recibida en el almacén de destino.</p>
                        <p v-if="orden.FECHA_ENVIADO && orden.FECHA_RECIBIDO && orden.DETALLE_CARGADO != 0 && orden.NOMBRE_STATUS == 'COMPLETADA' " class="text-gray font-weight-light mb-0">- Esta orden terminó su ciclo de vida</p>

                    </div>

                    <div class="mt-3 pt-2" style="border-top:solid 1px #FDFDFD">
                        <div class="text-gray font-weight-light mb-0">
                            <p class="mb-0">Fecha de creación: {{ orden.FECHA_CREACION }}</p> 
                            <p class="mb-0">Ultima actualización: {{ orden.FECHA_ACTUALIZACION }}</p>
                        </div>
                    </div>

                    <!-- End of Left Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 80vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
            <div class="col-sm-9 pl-3 h-100">
                <div v-if="id_orden" class="card card-custom" style="height: 80vh;" v-cloak>
                    <!-- Start of Right Column -->

                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(null)">
                                        <span class="nav-text font-size-lg">Todos</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(1)">
                                        <span class="nav-text font-size-lg">Enviados</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(2)">
                                        <span class="nav-text font-size-lg">Recibidos</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(3)">
                                        <span class="nav-text font-size-lg">Incidencias al enviar</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(4)">
                                        <span class="nav-text font-size-lg">Incidencias al recibir</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <table class="table table-head-custom">
                            <thead>
                                <tr class="align-middle text-center">
                                    <th class="text-left">PRODUCTO</th>
                                    <th class="align-middle">PLANIFICADOS</th>
                                    <th>ENVIADOS</th>
                                    <th>RECIBIDOS</th>
                                    <th class="align-middle align-self-center justify-content-center text-center">INCIDENCIAS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="orden.PRODUCTOS_FILTRADOS && orden.PRODUCTOS_FILTRADOS.length > 0">
                                    <tr v-for="producto in orden.PRODUCTOS_FILTRADOS">
                                        <td class="text-left">
                                            {{ producto.NOMBRE_PRODUCTO }} <br>
                                            <span class="text-muted">
                                                {{ producto.SKU }}
                                                ({{ producto.ID_PRODUCTO }})
                                            </span>
                                        </td>
                                        <td class="text-center">{{ producto.CANTIDAD_PLANIFICADA }}</td>
                                        <td class="text-center">{{ producto.CANTIDAD_ENVIADA?? '-' }}</td>
                                        <td class="text-center">{{ producto.CANTIDAD_RECIBIDA?? '-' }}</td>

                                        <td>
                                            <span v-if="producto.ID_INCIDENCIA_ENVIO">
                                                Al enviar: {{ producto.NOMBRE_INCIDENCIA_ENVIO }} <br>
                                                <span class="text-muted"> {{ producto.COMENTARIOS_INCIDENCIA_ENVIO }} </span>
                                            </span>
                                            <span v-else class="align-middle text-center text-muted"> - Sin incidencias al enviar</span>

                                            <br>

                                            <span v-if="producto.ID_INCIDENCIA_RECEPCION">
                                                Al recibir: {{ producto.NOMBRE_INCIDENCIA_RECEPCION }} <br>
                                                <span class="text-muted"> {{ producto.COMENTARIOS_INCIDENCIA_RECEPCION }} </span>
                                            </span>
                                            <span v-else class="align-middle text-center text-muted"> - Sin incidencias al recibir</span>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="14" class="text-center pt-20">
                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Debes realizar la carga de productos de tu orden para poder visualizarlos</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <!-- End of Table Content -->

                    </div>
                    <!-- End of Right Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 80vh;">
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
<div class="modal fade" id="vue-modal-imprimir-orden" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-titulo">Orden de traslado ({{status}})</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                <div class="modal-body d-flex justify-content-center" style="background-color: none;">
                                <div id="reporte" v-html="reporte" ></div>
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
    var global_id_orden = '<?= $_POST['id_orden_traslado'] ?? '' ?>';
</script>
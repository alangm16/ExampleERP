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
                        <p><b>Cliente: </b>{{ orden.NOMBRE_CLIENTE }}</p>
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
                        <br>
                        <p v-if="orden.COMENTARIOS" class="card p-2 mt-3" style="white-space: pre-line;">{{ orden.COMENTARIOS }}</p>
                        <p v-else class=" d-flex align-self-center justify-content-center align-items-center text-muted">Sin comentarios</p>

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
                                        <span class="nav-text font-size-lg">Enviados</span>
                                    </button>
                                </li>
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(2)">
                                        <span class="nav-text font-size-lg">No enviados</span>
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
                                <li class="nav-item mr-3">
                                    <button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="establecer_filtro(5)">
                                        <span class="nav-text font-size-lg">Archivos</span>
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
                                    <!-- Nueva celda vacía para el ícono -->
                                    <th style="width: 30px;" v-if="CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA == true"></th>

                                    <th class="align-middle" v-if="filtro != 4 && filtro != 5">ID</th>
                                    <th v-if="filtro == 4">Folio Devolución</th>
                                    <th class="align-middle" style="width: 250px;" v-if="filtro != 4 && filtro != 5">Producto</th>
                                    <th v-if="filtro != 4 && filtro != 5">Cantidad Solicitada</th>
                                    <th v-if="filtro != 4 && filtro != 5">Cantidad Enviada</th>
                                    <th v-if="filtro != 4 && filtro != 5">Costo Individual</th>
                                    <th v-if="filtro != 4 && filtro != 5 && CONFIG.CNT_GRL_PERMISO_FACTURACION">Factura</th>
                                    <th class="align-middle align-self-center justify-content-center text-center" v-if="filtro != 4 && filtro != 5">Incidencias</th>

                                     <!--Archivos (filtro 5) -->
                                    <th v-if="filtro == 5">ID</th>
                                    <th v-if="filtro == 5" style="width: 150px;">Nombre</th>
                                    <th v-if="filtro == 5">Usuario</th>
                                    <th v-if="filtro == 5">Fecha</th>
                                    <th v-if="filtro == 5">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- ARCHIVOS(5) -->
                                <template v-if="filtro == 5">
                                    <template v-if="archivos_orden.length > 0">
                                        <tr v-for="archivo in archivos_orden" role="row" class="odd">
                                            <td class="text-center font-weight-bold" style="width: 5%;">{{ archivo.ID }}</td>
                                            <td class="text-center">
                                                <div class="font-weight-bold font-size-lg">{{ archivo.IDENTIFICADOR }}</div>
                                            </td>
                                            <td class="text-center">
                                                <div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted">{{ archivo.USUARIO_CREACION }}</span></div>
                                                <div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted">{{ archivo.USUARIO_ACTUALIZACION }}</span></div>
                                            </td>
                                            <td class="text-center">
                                                <div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted">{{ archivo.FECHA_CREACION }}</span></div>
                                                <div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted">{{ archivo.FECHA_ACTUALIZACION }}</span></div>
                                            </td>
                                            <td class="text-center">
                                                <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="Ver pdf" title="Ver pdf" @click="ver_archivo(archivo.ID, archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)" v-if="archivo.NOMBRE_REPOSITORIO.endsWith('.pdf')">
                                                    <i class="fas fa-file-pdf fa-xl"></i>
                                                </a>
                                                <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="ver imagen" title="Ver imagen" @click="ver_archivo(archivo.ID, archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)" v-else-if="archivo.NOMBRE_REPOSITORIO.endsWith('.png') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpg') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpeg') || archivo.NOMBRE_REPOSITORIO.endsWith('.gif')">
                                                    <i class="fas fa-file-image fa-xl"></i>
                                                </a>
                                                <div class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" v-else>
                                                    <i class="fas fa-file fa-xl"></i>
                                                </div>
                                                <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="Descargar archivo" download title="Descargar archivo" @click="descargar_archivo_orden(archivo.ID, archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)">
                                                    <i class="fa fa-download fa-xl"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="5" class="text-center pt-20">
                                                <h2 class="text-dark-50 my-5">No se han encontrado archivos.</h2>
                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de haber agregado archivos a esta orden de venta</h5>
                                            </td>
                                        </tr>
                                    </template>
                                </template>
                                <template v-if="filtro != 5 && (detalles.length > 0 || Object.keys(detalles).length > 0)">
                                    <template v-for="(index, clave) in detalles">
                                        <tr @click="alternar_fila(index.ID)" style="cursor: pointer;" :key="index.ID">
                                            <!-- Ícono de expandir -->
                                            <td style="width: 30px; text-align: center;" v-if="CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA == true">
                                                <i v-if="fila_expandida === index.ID" class="fas fa-angle-down"></i>
                                                <i v-else class="fas fa-angle-right"></i>
                                            </td>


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
                                                                    <div>
                                                                        <div class="font-weight-bold">{{ clave }}</div>
                                                                        <div class="text-muted font-size-sm" v-if="index[0] && index[0].FECHA_ENTRADA">
                                                                            Fecha de entrada: {{ index[0].FECHA_ENTRADA }}
                                                                        </div>
                                                                    </div>
                                                                    <button type="button" class="btn btn-light-primary"  @click.stop="modal_orden_devolucion_individual(index)">
                                                                        <i class="fas fa-file-download p-0"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div :id="'collapse' + clave" class="collapse" >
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
                                                                        
                                                                        <th class="datatable-cell datatable-cell-sort">
                                                                            <span>Fecha de creación</span>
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
                                                                            {{ item.NOMBRE_PRODUCTO }} <br/>
                                                                            <a class="text-muted">{{ item.SKU }}<a>
                                                                        </td>

                                                                        <td class="datatable-cell" v-if="item">
                                                                            Planificados: {{item.CANTIDAD_POR_DEVOLVER}} <br/>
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
                                                                        
                                                                        <td class="datatable-cell" v-if="item">
                                                                            {{ item.FECHA_CREACION }}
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
                                            <td class="text-center" v-if="filtro != 4">{{ index.CANTIDAD_ENVIADA }}</td>
                                            <td class="text-center" v-if="filtro != 4">{{ index.COSTO_INDIVIDUAL }}</td>
                                            <td class="text-center" v-if="filtro != 4 && CONFIG.CNT_GRL_PERMISO_FACTURACION" v-html="get_estado_facturacion(index.FACTURADO)"></td>
                                            <template v-if="filtro != 4">
                                                <td v-if="index.COMENTARIOS" style="max-width: 200px;" class="align-middle text-center">{{ index.COMENTARIOS }}</td>
                                                <td v-else class="align-middle text-center text-muted">Sin Incidencias</td>
                                            </template>                                 
                                        </tr>

                                        <!-- Fila expandida :D -->
                                        <tr v-if="fila_expandida === index.ID && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA === true">
                                            <td colspan="100%" class="bg-light">
                                                <div class="p-3" style="word-wrap: break-word; white-space: normal;">
                                                    <p>
                                                        <strong>COMENTARIOS:</strong><br>
                                                        <span v-if="index.COMENTARIOS_EXTRA">{{ index.COMENTARIOS_EXTRA }}</span>
                                                        <span v-else class="text-muted">Sin comentarios adicionales</span>
                                                    </p>
                                                    <p>
                                                        <strong>OBSERVACIONES:</strong><br>
                                                        <span v-if="index.OBSERVACION">{{ index.OBSERVACION }}</span>
                                                        <span v-else class="text-muted">Sin observaciones adicionales</span>
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </template>
                                <template v-else-if="filtro != 5">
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
                    <table class="table" id="tabla-productos" data-cols-width="10,25,30,15,15,20,25,25,20,15,20">
                            <thead class="thead">
                                <tr class="align-middle text-center">
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">ID</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SKU</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRODUCTO</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SOLICITADOS</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">ENVIADOS</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">COSTO INDIVIDUAL</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRECIO VENTA PÚBLICO</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">DESCUENTO PORCENTUAL</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">DESCUENTO EFECTIVO</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SUBTOTAL</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">TOTAL</th>
                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">INCIDENCIAS</th>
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
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.COSTO_INDIVIDUAL }}</td>
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.PRECIO_VENTA_PUBLICO }}</td>
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.DESCUENTO_PORCENTUAL }}</td>
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.DESCUENTO_EFECTIVO }}</td>
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.CANTIDAD_ENVIADA? (parseInt(index.CANTIDAD_ENVIADA) * (parseFloat(index.PRECIO_VENTA_PUBLICO) ) ) : (parseInt(index.CANTIDAD_SOLICITADA) * (parseFloat(index.PRECIO_VENTA_PUBLICO)))  }}</td>
                                        <td class="text-center" data-t="n" data-a-h="center">{{ index.CANTIDAD_ENVIADA? (parseInt(index.CANTIDAD_ENVIADA) * (parseFloat(index.PRECIO_VENTA_PUBLICO) - parseFloat(index.DESCUENTO_EFECTIVO)) ) : (parseInt(index.CANTIDAD_SOLICITADA) * (parseFloat(index.PRECIO_VENTA_PUBLICO) - parseFloat(index.DESCUENTO_EFECTIVO)))  }}</td>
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
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <!-- <td data-a-h="center">Descuento general: {{descuento_excel}}</td> -->
                                        <td data-a-h="center">TOTAL: {{total_excel}}</td>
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
                        <div id="orden_devolucion" v-html="orden" ></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
                </div>
            </div>
        </div>
</div>

<!-- Modal Visor-->
<div class="modal fade" id="visor_archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="min-height: 500px;">
        <div class="modal-content"  style="min-height: 500px;">
            <div class="modal-header">
                <h5 class="modal-title" id="archivo-title" style="color:rgb(55,0,0)">Archivo </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="bodyModal">
                <object id="pdfViewer" data="#" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">
                    <p><a href="#">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa</a></p>
                </object>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    var global_id_orden = '<?= $_POST['id_orden_salida'] ?? '' ?>';
</script>
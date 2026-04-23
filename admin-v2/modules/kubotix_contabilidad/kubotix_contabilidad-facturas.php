<?php
	$busqueda = $_REQUEST['busqueda'];
	if (!$busqueda) {
		$busqueda = "";
	}
?>
<script>
    var global_busqueda = '<?= $busqueda ?? '' ?>';
</script>

<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <!--begin::Info-->
    <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                Facturas emitidas 
				<span style="font-size: 1em; cursor: pointer" data-container="body" data-trigger="hover" data-toggle="popover" data-placement="bottom" data-html="true" title="Timbres disponibles" :data-content="'Aun tienes ' + timbres_restantes + ' timbres disponibles para facturar'">
                    ?
                </span>	
            </h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda" name="BUSQUEDA" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Buscar facturas" data-toggle="tooltip" data-placement="top" data-original-title="Buscar facturas por UUID, RFC o nombre" class="form-control">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"></rect>
                                            <path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                            <path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
                                        </g>
                                    </svg>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ml-2 btn-group">
                <button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    + 
                    <i class="fas fa-filter icon-sm"></i>
                        Filtros
                </button>
                <div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 35vw;">
                    <form class="px-8 py-8">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Elige un cliente</label> <br>
                                    <select @click="" class="form-control form-control-sm form-control-solid" data-var-name="cliente_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un cliente" v-select2-appsearch>
                                        <option :value="null">Todos los clientes</option>
                                        <option v-for="cliente in lista_clientes" :value="cliente.NOMBRE">{{ cliente.NOMBRE }}</option>
                                    </select>
                                </div>  
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Elige un tipo</label> <br>
                                    <select @click="" class="form-control form-control-sm form-control-solid" data-var-name="tipo_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un tipo" v-select2-appsearch>
                                        <option :value="null">Tipo de facturas</option>
                                        <option v-for="tipo in lista_tipo" :value="tipo.DESCRIPCION">{{ tipo.DESCRIPCION }} ({{ tipo.DESCRIPCION }})</option>
                                    </select>
                                </div>  
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" @click="ejecutar_busqueda()">
                    Buscar
                </a>
            <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                {{total_de_resultados}} resultados
            </span>
            <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                Sin resultados
            </span>
        </div>    
         <!-- Descarga masiva de facturas -->
         <div class="btn-group ml-auto mx-3">
            <button :disabled="!deshabilitar_botones_descarga || isDescargando" class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default" @click="handle_tipo_descarga()" :title="`Descargar: ${downloadLabel}`" >
                Descargar {{ numero_facturas_seleccionadas }} {{ downloadLabel }}
            </button>
            <button :disabled="!deshabilitar_botones_descarga || isDescargando" type="button" class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="sr-only">Cambiar tipo de descarga</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="#" @click.prevent="set_tipo_descarga('ambos')">PDF y XML</a>
                <a class="dropdown-item" href="#" @click.prevent="set_tipo_descarga('pdf')">Solo PDF</a>
                <a class="dropdown-item" href="#" @click.prevent="set_tipo_descarga('xml')">Solo XML</a>
            </div>
        </div>     
        <!-- <div class="d-flex align-items-center">
			<div class="btn-group">
				<button type="button" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" @click="decargar_archivos()"><i class="fas fa-file-download icon-lg"></i> Descargar</button>
			</div>
		</div> -->
        <!--end::Info-->
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom" style="height: 100%;">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-facturas">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" v-model="seleccionar_todo" @change="agregar_todas_las_facturas_a_seleccion()" />
                                    </th>
                                    <th>ID</th>
                                    <th>FOLIO FACTURA</th>
                                    <th>TIPO</th>
                                    <th width="20%">CLIENTE</th>
                                    <th width="25%">UUID</th>
                                    <th>FACTURACION</th>
                                    <th>STATUS</th>
                                    <th>FECHA</th>
                                    <th>MONTO</th>
                                    <th>ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="facturas.length > 0">
                                    <tr v-for="(f, i) in facturas" :key="f.id">
                                        <td v-if="f.STATUS == 'Creado'">
                                            <input type="checkbox" v-model="f.CHECKED" :disabled="f.STATUS !== 'Creado'" @change="agregar_factura_a_seleccion(f)" />
                                        </td>
                                        <td>{{ f.ID_FACTURA }}</td>
                                        <td>{{ f.FOLIO_FACTURA }}</td>
                                        <td>{{ f.TIPO_FACTURA }}</td>
                                        <td width="20%" style="max-width: 90px; ">
                                            {{ f.RAZON_SOCIAL_CLIENTE }}<br>
                                            <span class="text-muted">RFC: {{ f.RFC_RECEPTOR }}</span>
                                        </td>                                        
                                        <!-- <td width="30%" style="max-width: 90px; ">
                                            <div class="accordion accordion-light accordion-light-borderless accordion-svg-toggle">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <div class="card-title collapsed py-0" data-toggle="collapse" :data-target="'#collapseCliente' + i">
                                                            {{ f.UUID }}
                                                        </div>
                                                    </div>
                                                    <div :id="'collapseCliente' + i" class="collapse">
                                                        <div class="card-body mt-5">
                                                            <div class="container">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <div class="font-weight-bold">
                                                                            <p class="text-muted">Lugar de expedicion: <br><span class="text-dark-75">{{ f.LUGAR_EXPEDICION_FACTURA }}</span></p>
                                                                            <p class="text-muted">Cantidad facturada: <br><span class="text-dark-75">{{ f.CANTIDAD_FACTURADA }}</span></p>
                                                                            <p class="text-muted">Forma de pago: <br><span class="text-dark-75">{{ f.FORMA_PAGO }}</span></p>
                                                                            <p class="text-muted">Metodo de pago: <br><span class="text-dark-75">{{ f.METODO_PAGO }}</span></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td> -->
                                        <td>
                                            <span>
                                                {{f.UUID}}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="label label-inline font-weight-bold label-light-secondary text-dark">
                                                {{f.TICKET_GENERAL_O_ABIERTO }}
											</span>
                                        </td>
                                        <td>
                                            <span class="label label-inline font-weight-bold" :class="{'label-light-success': f.STATUS == 'Creado', 'label-light-warning': f.STATUS == 'Borrador'}">
                                                {{f.STATUS }}
											</span>
                                        </td>
                                        <td>{{ f.FECHA_EXPEDICION_FACTURA }}</td>
                                        <td>
                                            <span v-if="f.SUBTOTAL !== undefined && f.SUBTOTAL !== null">
                                                SUBTOTAL: {{ f.SUBTOTAL }}<br>
                                            </span>
                                            <span v-if="f.TOTAL !== undefined && f.TOTAL !== null">
                                                TOTAL: {{ f.TOTAL }}
                                            </span>
                                            <span v-if="!f.SUBTOTAL && !f.TOTAL" class="text-muted">No aplica</span>
                                        </td>
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a v-if="f.STATUS == 'Borrador'"class="dropdown-item" v-if="f.TICKET_GENERAL_O_ABIERTO =='ABIERTO'" @click="editar_factura(f.ID_FACTURA)">Editar</a>
                                                    <a v-if="f.STATUS == 'Creado'" class="dropdown-item" @click="visualizar_opciones_factura(f.TICKET_GENERAL_O_ABIERTO, f.ID_FACTURA)">Ver PDF</a>
                                                    <a v-if="f.STATUS == 'Creado'" class="dropdown-item" @click="descargar_opciones_factura(f.TICKET_GENERAL_O_ABIERTO, f.ID_FACTURA)">Descargar PDF</a>
                                                    <a v-if="f.STATUS == 'Creado'" class="dropdown-item" @click="descargar_xml(f.ID_FACTURA)">Descargar XML</a>
                                                    <a v-if="f.STATUS == 'Creado'" class="dropdown-item" @click="descargar_archivos_zip(f.TICKET_GENERAL_O_ABIERTO, f.ID_FACTURA)">Descargar ZIP</a>
                                                    <a v-if="f.STATUS == 'Creado'" class="dropdown-item" @click="cancelar_factura(f.ID_FACTURA)">Cancelar factura</a>
                                                    <a v-else class="dropdown-item disabled">Cancelar factura</a>
                                                    <a v-if="f.STATUS == 'Cancelado'" class="dropdown-item" @click="descargar_xml_cancelado(f.ID_FACTURA)">Descargar XML</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                                </template>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                        <div v-if="facturas.length > 0" class="col-12">
                            <!--begin::Pagination-->
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <div class="ml-2 my-auto">
                                        Ver
                                    </div>
                                    <!-- Select de registros visibles por página en tabla-->
                                    <div class="mr-6 my-auto ml-3">
                                        <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                            <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                        </select>
                                    </div>
                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </a>
                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
                                    <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                                </div>
                            </div>
                            <!--end:: Pagination-->
                        </div>
                    </div>
                    <!-- Tabla oculta para generar el excel facturas -->
					<div style="display: none!important;">
						<table class="table" id="tabla-facturas" :data-cols-width="anchoColumnas">
							<thead class="thead">
								<tr>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true" >ID</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true" >UUID</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">CANTIDAD SOLICITADA</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">CANTIDAD FACTURADA</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">FECHA EXPEDICION FACTURA</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">LUGAR EXPEDICION FACTURA</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">TIPO FACTURA</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">PRECIO REGISTRADO</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">SUBTOTAL</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">TOTAL</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">STATUS</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">NOMBRE</th>
                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">EMAIL</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">RFC</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="factura in exportar_facturas">
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{ factura.ID }}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{factura.UUID}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{factura.CANTIDAD_SOLICITADA ?? 'No aplica' }}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-a-wrap="true">
										{{factura.CANTIDAD_FACTURADA ?? 'No aplica' }}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-a-wrap="true">
										{{factura.FECHA_EXPEDICION_FACTURA}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-a-wrap="true">
										{{factura.LUGAR_EXPEDICION_FACTURA}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{factura.TIPO_FACTURA}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{factura.PRECIO_REGISTRADO ?? 'No aplica' }}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{factura.SUBTOTAL ?? 'No aplica' }}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{factura.TOTAL ?? 'No aplica' }}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{factura.STATUS}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{factura.NOMBRE}}
									</td>
                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{factura.EMAIL}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{factura.RFC}}
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el excel del inventario -->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!-- Formulario para enviar por método más seguro que permalink el id de la orden de salida a cargar -->
    <form id="form-cargar-id-factura" method="POST" action="" style="display:none;">
        <input type="hidden" id="id_factura" name="id_factura" value="">
    </form>
    <!-- Fin form -->
</div>

<div class="modal fade" id="visor_factura" tabindex="-1" role="dialog" aria-labelledby="modal-titulo" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Vista previa de la factura</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="background-color: none;">
                <!-- Aquí se muestra el iframe para la vista previa del PDF -->
                <iframe id="iframePreviewPDF" width="100%" height="650" frameborder="0"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal-->
<div class="modal fade" id="vue-modal-cancelar-factura" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo-cancelar-factura">Cancelar Factura</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body">
                <div class="form-group">
                    <label>
                        Motivo de cancelación <span class="text-danger">*</span>
                    </label>
                    <select @click="" class="form-control" v-model="motivo_cancelacion" data-toggle="tooltip" data-placement="top" title="Selecciona el motivo de la cancelación">
                        <option :value="null">Elige un motivo</option>
						<option v-for="forma_cancelacion in lista_formas_cancelacion" :key="forma_cancelacion.ID" :value="forma_cancelacion.ID">{{forma_cancelacion.DESCRIPCION}}</option>
                    </select>
                    <span class="form-text text-muted">
                        Selecciona el motivo de la cancelación de la factura.
                    </span>
                </div>

                <div class="form-group" v-if="motivo_cancelacion === '01'">
                    <label>
                        Folio relacionado <span class="text-danger">*</span>
                    </label>
                    <input type="text" v-model="uuid_relacionado" class="form-control" placeholder="Ingresa el folio relacionado" title="Ingresa el folio relacionado">
                    <span class="form-text text-muted">
                        Ingresa el folio relacionado para la cancelación.
                    </span>
                </div>
            </div>
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button @click="cancelar_factura()" type="button" class="btn btn-danger font-weight-bold">Cancelar factura</button>
            </div>
        </div>
    </div>
</div>
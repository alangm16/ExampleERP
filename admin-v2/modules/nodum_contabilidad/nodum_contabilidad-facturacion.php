<!-- INICIA: Subheader de la vista -->
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Facturación</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" type="text" placeholder="Buscar por cliente o ID" class="form-control" @keyup.enter="buscar()">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;">
                    Buscar
                </a>
			</div>
            <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
                {{total_registros}} resultados
            </span>
		</div>
	</div>
</div>

<!-- INICIA: Cuerpo de la vista -->
<div class="content d-flex flex-column flex-column-fluid" id="vue-facturacion" v-cloak style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="tabla-facturas" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
                                    <th>Numero de pedido</th>
                                    <th>Sucursal</th>
									<th>Cliente</th>
									<th>Fecha movimiento</th>
									<th>Tipo de pago</th>
									<th>Estado</th>
									<th>Monto</th>
									<th>ID factura</th>
									<th>Acciones</th>
								</tr>
							</thead>
                            <tbody>
                                <template v-for="factura in facturas">
                                    <tr role="row" class="odd">
                                        <td>{{ factura.ID }}</td>
                                        <td>{{ factura.ALMACEN }}</td>
                                        <td>{{ factura.NOMBRE_CLIENTE }}</td>
                                        <td>{{ factura.FECHA_CREACION }}</td>
                                        <td>{{ factura.TIPO_PAGO }}</td>
                                        <td>
                                            <span v-if="factura.STATUS_FACTURA == 'Creado'" class="label label-lg label-light-primary label-inline">Activo</span>
                                            <span v-else class="label label-lg label-light-danger label-inline">{{ factura.STATUS_FACTURA || 'N/A' }}</span>
                                        </td>
                                        <td>${{ factura.PRECIO_TOTAL || '0.00' }}</td>
										<td>{{ factura.ID_FACTURA }}</td>
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                                                <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                    <a @click="ver_detalle_factura(factura.ID)" class="dropdown-item" style="cursor: pointer;">Ver detalles</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a v-if="factura.STATUS_FACTURA == 'Creado'" @click="cancelar_factura(factura.ID_FACTURA, factura.ID)" class="dropdown-item text-danger" style="cursor: pointer;">Cancelar factura</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<a @click="primera_pagina()" :class="{'disabled': pagina_actual <= 1}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual - 1)" :class="{'disabled': pagina_actual <= 1}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior 
									</a>
									<span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_de_paginas}}</span>
									<a @click="mover_pagina(pagina_actual + 1)" :class="{'disabled': pagina_actual >= total_de_paginas}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;"> 
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="ultima_pagina()" :class="{'disabled': pagina_actual >= total_de_paginas}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-double-arrow-next icon-xs"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- MODAL VISTA PREVIA FACTURA -->
	<div class="modal fade" id="modal-vista-previa-factura" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-vista-previa-factura" aria-hidden="true" v-cloak>
		<div class="modal-dialog modal-xl" role="document" style="max-width: 95%; height: 90vh; margin: 1.75rem auto;">
			<div class="modal-content" style="height: 90vh; display: flex; flex-direction: column;">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold">Vista previa de factura</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body p-0" style="flex-grow: 1; overflow: hidden; background-color: #F3F6F9; position: relative; display: flex; flex-direction: column;">
					<div v-show="cargando_factura" class="factura-preview-loading">
						<div class="spinner spinner-primary spinner-lg"></div>
						<p class="text-dark font-weight-bold mt-5">Cargando vista previa...</p>
					</div>
					<div v-show="error_factura" class="factura-preview-error">
						<div class="text-center">
							<i class="flaticon2-delete text-danger" style="font-size: 4rem;"></i>
						</div>
						<h4 class="font-weight-bold text-center mt-5">Error al cargar la factura</h4>
						<p class="text-muted text-center mt-3">{{mensaje_error_factura}}</p>
					</div>
					<div v-show="!cargando_factura && !error_factura" class="factura-pdf-viewer-container" style="width: 100%; height: 100%; overflow: hidden;">
						<iframe id="iframePreviewPDF" width="100%" height="100%" frameborder="0" style="border: none; display: block;"></iframe>
					</div>
				</div>
				<div class="modal-footer">
					<div class="mr-auto">
						<span v-show="!cargando_factura && !error_factura" class="text-success font-weight-bold">
							<i class="flaticon2-check-mark text-success mr-2"></i> Factura timbrada correctamente
						</span>
					</div>
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button v-show="!cargando_factura && !error_factura" type="button" @click="descargar_pdf_factura()" class="btn btn-primary font-weight-bold">Descargar PDF</button>
					<button v-show="!cargando_factura && !error_factura" type="button" @click="descargar_xml_factura()" class="btn btn-primary font-weight-bold">Descargar XML</button>
					<button v-show="!cargando_factura && !error_factura" type="button" @click="descargar_zip_factura()" class="btn btn-primary font-weight-bold">Descargar ZIP</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Cuerpo de la vista -->
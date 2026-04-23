<style>
.label-morado {
    background-color: #AF08D8 !important;
    color: #ffffff !important;
    border-color: #8a06ab !important;
}

.label-morado:hover {
    background-color: #8a06ab !important;
    color: #ffffff !important;
}

    @media (max-width: 768px) {
    #vue-search .subheader-separator {
        display: none;
    }
    #vue-search h6 {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    #vue-search .d-flex.align-items-center {
        width: 100%;
        margin-left: 0 !important;
    }
    #vue-search .ml-5 {
        margin-left: 0 !important;
    }
    #vue-search span.text-dark-50 {
        width: 100%;
        margin-left: 0 !important;
        margin-top: 0.5rem;
    }

    #vue-modal-revision .modal-dialog {
        margin: 0;
        max-width: 100%;
        height: 100vh;
        display: flex;
        align-items: stretch;
    }
    #vue-modal-revision .modal-content {
        max-height: 100vh;
        height: 100vh;
        border-radius: 0;
        margin: 0;
    }
    #vue-modal-revision .modal-header {
        padding: 0.75rem 1rem;
        flex-shrink: 0;
    }
    #vue-modal-revision .modal-body {
        max-height: calc(100vh - 140px);
        padding: 0.75rem;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }
    #vue-modal-revision .modal-footer {
        padding: 0.75rem;
        flex-shrink: 0;
        flex-wrap: wrap;
    }
    #vue-modal-revision .input-mobile {
        font-size: 16px;
        min-height: 44px;
    }
    #vue-modal-revision .col-6,
    #vue-modal-revision .col-12 {
        margin-bottom: 1rem;
    }
    #vue-modal-revision .btn-footer-mobile {
        min-height: 44px;
        font-size: 0.95rem;
        width: 100%;
        margin-bottom: 0.5rem;
    }
    #vue-modal-revision .separator {
        margin: 1rem 0 !important;
    }
    #vue-modal-revision .card {
        margin-bottom: 0.75rem;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    #vue-modal-revision .card-body {
        padding: 1rem;
    }
    #vue-modal-revision .card .row {
        margin-left: -0.5rem;
        margin-right: -0.5rem;
    }
    #vue-modal-revision .card .row > [class*="col-"] {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }

    #vue-content .col-12 .d-flex.justify-content-between {
        float: none !important;
    }
    #vue-content .col-12 .d-flex.flex-wrap {
        width: 100%;
        justify-content: center;
    }
    #vue-content .col-12 .d-flex.flex-wrap > div:first-child {
        width: 100%;
        justify-content: center;
        margin-bottom: 1rem;
    }
}

@media (min-width: 769px) {
    #vue-modal-revision .btn-footer-mobile {
        width: auto;
        margin-bottom: 0;
    }
}

@media (max-width: 576px) {
    #vue-content .card-body {
        padding: 0.5rem;
    }
    #vue-content .table-responsive {
        font-size: 0.875rem;
    }
}
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Pedidos en revisión</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()"
							id="kt_subheader_search_form" placeholder="Busca por folio o cliente" class="form-control">
						<div class="input-group-append">
							<a class="input-group-text" @click="ejecutar_busqueda()" style="cursor: pointer;">
								<i class="fa fa-search"></i>
							</a>
						</div>
					</div>
				</div>
				<a class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()" style="cursor: pointer;">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content"
	style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body">
						<div class="table-responsive d-none d-md-block">
							<table class="table table-separate table-head-custom table-checkable" id="datatable-pedidos">
								<thead>
									<tr>
										<th>Folio</th>
										<th>Cliente</th>
										<th>Fecha</th>
										<th>Prioridad</th>
										<th>Estatus</th>
										<th>Acciones</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="pedidos.length > 0">
										<tr role="row" class="odd" v-for="p in pedidos">
											<td>
												<div class="font-weight-bold text-dark">
													{{p.FOLIO_MICROSIP || p.PEDIDO_ID}}
												</div>
											</td>
											<td>
												<div class="font-weight-bold text-muted">
													{{p.NOMBRE_CLIENTE}}
												</div>
											</td>
											<td>
												<div class="font-weight-bold text-muted">
													{{p.FECHA}}
												</div>
											</td>
											<td>
												<span class="label label-inline font-weight-bold" :class="{
													'label-success': p.PRIORIDAD == 'BAJA',
													'label-warning': p.PRIORIDAD == 'ALTA',
													'label-danger': p.PRIORIDAD == 'CRITICA',
													'label-morado': p.PRIORIDAD == 'EXTREMA'
												}">
													{{p.PRIORIDAD || 'Sin prioridad'}}
												</span>
											</td>
											<td>
												<span class="label label-inline font-weight-bold" :class="{
													'label-light-warning': p.STATUS_WEB == 'EN REVISION',
													'label-light-primary': p.STATUS_WEB == 'REVISION DE INVENTARIO'
												}">
													{{p.STATUS_WEB}}
												</span>
											</td>
											<td>
												<div class="btn-group dropdown">
													<button type="button"
														class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
														data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														Opciones
													</button>
													<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
														<a class="dropdown-item"
															@click="iniciar_revision(p.ID_PEDIDO, p.FOLIO_MICROSIP, p.NOMBRE_CLIENTE, p.ID_FOLIO_ANTERIOR, p.ID_FOLIO_SIGUIENTE, p.STATUS_WEB)" style="cursor: pointer;">
															{{p.STATUS_WEB == 'EN REVISION' ? 'Continuar revisión' :
															'Iniciar revisión'}}
														</a>
													</div>
												</div>
											</td>
										</tr>
									</template>
									<template v-else>
										<tr>
											<td colspan="6" class="text-center">
												<h2 class="text-dark-50 my-5">No se han encontrado pedidos en revisión</h2>
												<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de
													limpiar los filtros de búsqueda</h5>
											</td>
										</tr>
									</template>
								</tbody>
							</table>
						</div>

						<div class="d-md-none">
							<template v-if="pedidos.length > 0">
								<div class="card mb-3" v-for="p in pedidos" :key="p.ID_PEDIDO" style="border-left: 4px solid #0048BC;">
									<div class="card-body">
										<div class="d-flex justify-content-between align-items-start mb-2">
											<div>
												<h6 class="font-weight-bold text-dark mb-1">{{ p.FOLIO_MICROSIP || p.PEDIDO_ID }}</h6>
												<p class="text-muted mb-0 small">{{ p.NOMBRE_CLIENTE }}</p>
											</div>
											<span class="label label-inline font-weight-bold" :class="{
												'label-success': p.PRIORIDAD == 'BAJA',
												'label-warning': p.PRIORIDAD == 'ALTA',
												'label-danger': p.PRIORIDAD == 'CRITICA',
												'label-morado': p.PRIORIDAD == 'EXTREMA'
											}" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
												{{p.PRIORIDAD || 'Sin prioridad'}}
											</span>
										</div>
										<div class="row mt-3">
											<div class="col-6 mb-2">
												<small class="text-muted d-block">Fecha</small>
												<span class="font-weight-bold">{{ p.FECHA }}</span>
											</div>
											<div class="col-6 mb-2">
												<small class="text-muted d-block">Estatus</small>
												<span class="label label-inline font-weight-bold" :class="{
													'label-light-warning': p.STATUS_WEB == 'EN REVISION',
													'label-light-primary': p.STATUS_WEB == 'REVISION DE INVENTARIO'
												}" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
													{{p.STATUS_WEB}}
												</span>
											</div>
										</div>
										<div class="mt-3">
											<button type="button" class="btn btn-primary btn-sm w-100 font-weight-bold" @click="iniciar_revision(p.ID_PEDIDO, p.FOLIO_MICROSIP, p.NOMBRE_CLIENTE, p.ID_FOLIO_ANTERIOR, p.ID_FOLIO_SIGUIENTE, p.STATUS_WEB)" style="cursor: pointer;">
												<i class="fas fa-clipboard-check mr-2"></i>{{p.STATUS_WEB == 'EN REVISION' ? 'Continuar revisión' : 'Iniciar revisión'}}
											</button>
										</div>
									</div>
								</div>
							</template>
							<template v-else>
								<div class="text-center py-5">
									<h2 class="text-dark-50">No se han encontrado pedidos en revisión</h2>
									<h5 class="text-dark-50 mt-3"><i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda</h5>
								</div>
							</template>
						</div>
						<div class="col-12 mt-3" v-if="pedidos.length > 0">
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<div class="ml-2 my-auto">Ver</div>
									<div class="mr-6 my-auto ml-3" style="width:110px;">
										<select @change="cambiar_cantidad_registros"
										class="form-control form-control-sm form-control-solid"
										v-model="cantidad_registros_elegida">
											<option v-for="(item, index) in cantidades_registros" :key="index" :value="item">{{ item }} registros</option>
										</select>
									</div>
									<a @click="mover_pagina(1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==1)?'opacity:0.5;pointer-events:none;':''">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==1)?'opacity:0.5;pointer-events:none;':''">
										<i class="ki ki-bold-arrow-back icon-xs"></i> <span class="d-none d-sm-inline">Anterior</span>
									</a>
									<span class="text-muted mx-2 my-auto">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
									<a @click="mover_pagina(pagina_actual+1)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==total_de_paginas)?'opacity:0.5;pointer-events:none;':''">
										<span class="d-none d-sm-inline">Siguiente </span><i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==total_de_paginas)?'opacity:0.5;pointer-events:none;':''">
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
</div>

<div id="vue-modal-revision" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog"
	aria-labelledby="staticBackdrop" aria-modal="true" v-cloak>
	<div class="modal-dialog modal-lg" role="document" style="max-width: 800px;">
		<div class="modal-content" style="max-height: 90vh; display: flex; flex-direction: column;">
			<div class="modal-header" style="background: linear-gradient(135deg, #0047bc 0%, #0066ff 100%); border-bottom: 3px solid #003a9e;">
				<h5 class="modal-title text-white font-weight-bold" id="modal-revision-title">
					<i class="fas fa-clipboard-check mr-2"></i>Revisión de pedido: {{pedido_revision.folio || '—'}}
				</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar modal" style="opacity: 1; text-shadow: none;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body" style="flex: 1; overflow-y: auto; max-height: calc(90vh - 120px); padding: 1.5rem;">
				<div class="table-responsive d-none d-md-block">
					<table class="table table-separate table-head-custom table-checkable">
						<thead>
							<tr>
								<th style="width: 60px; text-align: center;"></th>
								<th>Producto</th>
								<th style="width: 150px; text-align: center;">Cantidad solicitada</th>
								<th style="width: 200px;">Cantidad disponible</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="producto in productos_revision" :key="producto.ID">
								<td style="text-align: center; vertical-align: middle;">
									<label class="checkbox checkbox-xl checkbox-outline checkbox-primary"
										style="transform: scale(1.8); display: inline-block; cursor: pointer;">
										<input type="checkbox" v-model="producto.IGUALAR_CANTIDAD"
											@click="aplicar_igualar_cantidad_producto(producto, $event)"
											style="cursor: pointer;">
										<span
											style="border: 1.5px solid #0048bc; background-color: #ffffff; border-radius: 4px;"></span>
									</label>
								</td>
								<td>
									<span class="font-weight-bold">{{producto.NOMBRE_PRODUCTO}}</span>
								</td>
								<td class="text-center">
									<span
										class="font-weight-bolder text-primary" style="font-size: 1.5rem; line-height: 1.2;">{{producto.CANTIDAD_REQUERIDA}}</span>
								</td>
								<td>
									<input type="number" v-model.number="producto.CANTIDAD_DISPONIBLE"
										@input="validar_cantidad(producto)" class="form-control form-control-sm input-mobile" min="0"
										:max="producto.CANTIDAD_REQUERIDA" placeholder="0">
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="d-md-none">
					<div class="card mb-3" v-for="producto in productos_revision" :key="producto.ID" style="border-left: 4px solid #0048BC;">
						<div class="card-body" style="padding: 1rem;">
							<div class="d-flex align-items-start mb-3">
								<label class="checkbox checkbox-xl checkbox-outline checkbox-primary mb-0 mr-3"
									style="transform: scale(1.6); display: inline-block; cursor: pointer; flex-shrink: 0;">
									<input type="checkbox" v-model="producto.IGUALAR_CANTIDAD"
										@click="aplicar_igualar_cantidad_producto(producto, $event)"
										style="cursor: pointer;">
									<span
										style="border: 1.5px solid #0048bc; background-color: #ffffff; border-radius: 4px;"></span>
								</label>
								<div class="flex-grow-1">
									<h6 class="font-weight-bold mb-0" style="word-break: break-word; line-height: 1.4;">{{producto.NOMBRE_PRODUCTO}}</h6>
								</div>
							</div>
							<div class="row">
								<div class="col-6 mb-3">
									<small class="text-muted d-block mb-2">Cantidad solicitada</small>
									<span class="font-weight-bolder text-primary d-block" style="font-size: 1.75rem; line-height: 1.2;">{{producto.CANTIDAD_REQUERIDA}}</span>
								</div>
								<div class="col-6 mb-3">
									<small class="text-muted d-block mb-1">Cantidad disponible</small>
									<input type="number" v-model.number="producto.CANTIDAD_DISPONIBLE"
										@input="validar_cantidad(producto)" class="form-control input-mobile" min="0"
										:max="producto.CANTIDAD_REQUERIDA" placeholder="0">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="separator separator-solid my-7"></div>
				<div class="form-group mb-0" style="background: #f8f9fa; border: 2px solid #0048BC; border-radius: 8px; padding: 1.5rem;">
					<label class="font-weight-bold mb-3 d-flex align-items-center" style="font-size: 1.1rem; color: #0048BC;">
						<i class="fas fa-sticky-note mr-2" style="font-size: 1.25rem;"></i>Agregar Notas de revisión
					</label>
					<textarea v-model="pedido_revision.notas" class="form-control input-mobile" rows="5"
						placeholder="Ingrese observaciones o notas sobre la revisión del pedido" style="font-size: 1rem; min-height: 120px; border: 1px solid #dee2e6; border-radius: 6px;"></textarea>
					<small class="form-text text-muted mt-2">
						<i class="fas fa-info-circle mr-1"></i>Estas notas serán visibles para el equipo de empacado y envío
					</small>
				</div>
			</div>
			<div class="modal-footer border-top" style="position: sticky; bottom: 0; background: white; z-index: 10; border-top: 1px solid #ddd; padding: 1rem 1.5rem;">
				<button type="button" class="btn btn-light-primary font-weight-bold btn-footer-mobile" data-dismiss="modal" aria-label="Cerrar modal sin guardar">
					Cancelar
				</button>
				<button type="button" class="btn btn-primary font-weight-bold btn-footer-mobile" @click="finalizar_revision()" aria-label="Finalizar revisión del pedido">
					Finalizar revisión
				</button>
			</div>
		</div>
	</div>
</div>
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">
				Pagos masivos
			</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div>
				<div class="ml-2 btn-group">
					<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						+
						<i class="fas fa-filter icon-sm"></i>
						Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label>Elige un proveedor</label> <br>
										<select v-model="proveedor_elegido" class="form-control form-control-sm form-control-solid" data-var-name="proveedor_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" v-select2-appsearch>
											<option :value="null">Todos los proveedores</option>
											<option v-for="proveedor in lista_proveedores" :value="proveedor.ID" :data-proveedor-nombre="proveedor.NOMBRE">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
										</select>
									</div>
								</div>
								<div class="dropdown-divider col-12 mb-6"></div>
								<div class="col-6">
									<div class="form-group">
										<label>A partir de fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_inicial">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Hasta la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_final">
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="ml-2" style="width: 7%">
				<a @click="aplicar_filtros()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<!-- Terminan filtros de búsqueda -->
		</div>
		<div class="d-flex align-items-center">
			<a @click="abrir_modal_corte()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar pago masivo"> Agregar corte </a>
		</div>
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
						<table class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>ID</th>
									<th>PROVEEDOR</th>
									<th>MONTO TOTAL</th>
									<th>FECHA</th>
									<th>ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_cortes.length > 0">
									<tr v-for="corte in lista_cortes" role="row" class="odd">
										<td>{{corte.ID}}</td>
										<td>{{corte.NOMBRE}}</td>
										<td>{{corte.MONTO_TOTAL}}</td>
										<td>{{corte.FECHA_CREACION}}</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalles_corte_masivo(corte.ID)" v-if="">Revisar</a>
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
						<!-- Formulario para enviar por método más seguro que permalink el id del corte masivo-->
						<form id="form_ver_detalle_corte_masivo" method="POST" action="" style="display:none;">
							<input type="hidden" id="id_corte_masivo" name="id_corte_masivo" value="">
						</form>
						<!-- Fin form -->
						<div v-if="lista_cortes.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<div class="ml-2 my-auto">
										Ver
									</div>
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
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>

<!-- Modal-->
<div class="modal fade" id="modal_ir_corte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Crear un nuevo corte</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<h6>Elige el proveedor a quien pertenecerá el pago</h6>
				<form class="px-8 py-8">
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label>Elige un proveedor</label> <br>
								<select v-model="proveedor_elegido" data-var-name="proveedor_elegido" class="form-control form-control-sm form-control-solid" v-select2-appmodalcorte>
									<option :value="null">Todos los proveedores</option>
									<option v-for="proveedor in proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
								</select>
							</div>
						</div>
					</div>
				</form>
				<div class="pt-3"></div>
				<!-- Formulario para enviar por método más seguro que permalink el id del cliente -->
				<form id="form-ir-pago-masivo" method="POST" action="" style="display:none;">
					<input type="hidden" id="id_proveedor_salida" name="id_proveedor_salida" value="">
				</form>
				<!-- Fin form -->
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
				<div class="d-flex align-items-center">
					<a @click="ir_a_pago_masivo(proveedor_elegido)" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Ir al corte"> Continuar </a>
				</div>
			</div>
		</div>
	</div>
</div>
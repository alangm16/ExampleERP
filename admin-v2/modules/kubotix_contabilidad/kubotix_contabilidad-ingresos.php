<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Ingresos</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-2">
				<select @click="" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1"
					data-var-name="forma_pago_elegida" data-toggle="tooltip" data-placement="top"
					data-original-title="Selecciona un tipo de pago" v-select2-appsearch>
					<option :value="null">Todos los tipos de pago</option>
					<option v-for="forma_pago in lista_formas_pago" :value="forma_pago">{{forma_pago}}</option>
				</select>
			</div>
			<div class="ml-7 btn-group">
				<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button"
					data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					+
					<i class="fas fa-filter icon-sm"></i>
					Filtros
				</button>
				<div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
					<form class="px-8 py-8">
						<div class="row">
							<div class="col-6">
								<div class="form-group">
									<label>A partir de fecha ...</label> <br>
									<input type="date" class="form-control form-control-sm form-control-solid"
										v-model="fecha_inicial">
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label>Hasta la fecha ...</label> <br>
									<input type="date" class="form-control form-control-sm form-control-solid"
										v-model="fecha_final">
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>

			<div class="ml-2">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3"
					data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros">
					Buscar</a>
			</div>
			<span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				{{total_de_resultados}} resultados
			</span>
			<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				Sin resultados
			</span>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">
				Total: {{ parseFloat(monto_total ? monto_total : 0) | formatCurrency }}
			</span>

			<!-- Terminan filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()"
				class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip"
				data-placement="top" data-original-title="Generar un ingreso"> Agregar ingreso</a>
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
			<div class="card card-custom" style="height: 100%;">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
							<thead>
								<tr>
									<th>ID</th>
									<th>DESCRIPCIÓN</th>
									<th>TIPO</th>
									<th>MONTO $</th>
									<th style="width: 15%;">FECHAS</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_ingresos.length > 0">
									<tr v-for="ingreso in lista_ingresos">
										<td>
											{{ ingreso.ID }}
										</td>
										<td v-if="!ingreso.DESCRIPCION">
											<span class="font-italic"> - Sin descripción - </span><br>
											<span class="text-muted" v-if="ingreso.CLIENTE  || ingreso.CODIGO_INTERNO">
												{{ ingreso.CODIGO_INTERNO || ingreso.CLIENTE ? 'Pertenece a :' :
												'Pertenece a : ' }}
												{{ ingreso.CODIGO_INTERNO ? ingreso.CODIGO_INTERNO : ingreso.CLIENTE }}
											</span>
										</td>
										<td v-else>
											<span v-if="ingreso.DESCRIPCION">{{ingreso.DESCRIPCION}} <br></span>
											<span class="text-muted" v-if="ingreso.CLIENTE  || ingreso.CODIGO_INTERNO">
												{{ ingreso.CODIGO_INTERNO || ingreso.CLIENTE ? 'Pertenece a :' :
												'Pertenece a : ' }}
												{{ ingreso.CODIGO_INTERNO ? ingreso.CODIGO_INTERNO : ingreso.CLIENTE }}
											</span>

										</td>
										<td>
											{{ ingreso.FORMA }}
										<td>
											{{ ingreso.MONTO }}
										<td>
											{{ ingreso.FECHA_MOVIMIENTO}}
										</td>
										<td class="text-center">
											<div class="btn-group dropdown"
												v-if="!ingreso.ID_CUENTA_POR_COBRAR || permiso_detalle">
												<button type="button"
													class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
													data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalles(ingreso.ID)"
														v-if="permiso_detalle">Revisar</a>
													<a class="dropdown-item"
														@click="show_modal_editar(ingreso.ID, ingreso.DESCRIPCION, ingreso.FORMA, ingreso.REFERENCIA, ingreso.MONTO, ingreso.FECHA_MOVIMIENTO, ingreso.ID_CATEGORIA_PRIMARIA, ingreso.ID_CATEGORIA_SECUNDARIA, ingreso.ID_CUENTA_POR_COBRAR, ingreso.ID_DOCUMENTO)"
														v-if="(!ingreso.ID_CUENTA_POR_COBRAR || (ingreso.ID_CUENTA_POR_COBRAR && CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR))&&PERMISO_ACTUALIZACION && puedeModificar(ingreso.FECHA_MOVIMIENTO)">Editar</a>
													<div class="dropdown-divider"
														v-if="PERMISO_ELIMINACION && puedeModificar(ingreso.FECHA_MOVIMIENTO) && FEATURE_NUBEESTANCIA">
													</div>
													<a class="dropdown-item text-danger"
														@click="eliminar_ingreso(ingreso.ID,ingreso.STATUS)"
														v-if="PERMISO_ELIMINACION && puedeModificar(ingreso.FECHA_MOVIMIENTO) && FEATURE_NUBEESTANCIA"><strong>Eliminar</strong></a>
												</div>
											</div>
											<div v-else class="font-weight-bolder font-size-lg text-center">
												-
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de
												limpiar los filtros de busqueda</h5>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div v-if="lista_ingresos.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap"
								style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">

									<div class="ml-2 my-auto">
										Ver
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" style="width: 110px;">
										<select @change="cambiar_cantidad_registros"
											class="form-control form-control-sm form-control-solid"
											v-model="cantidad_registros_elegida" data-toggle="tooltip"
											data-placement="top"
											data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item
												}} registros</option>
										</select>
									</div>
									<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''"
										class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)"
										v-bind:class="(pagina_actual==1)?'disabled':''"
										class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>

									<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
										{{total_de_paginas}}</span>

									<a @click="mover_pagina(pagina_actual+1)"
										v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
										class="btn btn-sm btn-light mr-2 my-1">
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)"
										v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
										class="btn btn-icon btn-sm btn-light mr-2 my-1">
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

<!-- Start of Modal -->
<div class="modal fade" id="vue-modal-insertar-editar" data-app>
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Agregar ingreso</h5>
				<button type="button" class="close" data-dismiss="modal"><i aria-hidden="true"
						class="ki ki-close"></i></button>
			</div>
			<div class="modal-body">
				<div class="container-fluid">
					<div class="row">
						<div class="pb-0 col-6">
							<div class="form-group mb-0">
								<label>Descripcion<span class="text-danger">*</span></label>
								<input type="text" v-model="descripcion_elegida" maxlength="100" class="form-control"
									placeholder="ej. Pago de internet">
								<small class="form-text text-muted">Descripcion del ingreso.</small>
							</div>
						</div>
						<div class="pb-0 col-6">
							<div class="form-group mb-0">
								<label>Forma de pago<span class="text-danger">*</span></label>
								<select class="form-control" v-model="forma_pago_elegida" data-toggle="tooltip"
									data-placement="top" data-original-title="Selecciona la forma de pago">
									<option disabled selected style="display:none;" value="">Selecciona la forma de pago
									</option>
									<option v-for="forma_pago in lista_formas_pago" :value="forma_pago">{{forma_pago}}
									</option>
								</select>
								<small class="form-text text-muted">Método en que se realizó el pago</small>
							</div>
						</div>
						<div class="pb-0 col-6">
							<div class="form-group mb-0">
								<label>Referencia</label>
								<input type="text" v-model="referencia_elegida" maxlength="100" class="form-control"
									placeholder="Agrega una referencia (del pago, voucher, CEP, etc...)">
								<small class="form-text text-muted">Referencia de pago</small>
							</div>
						</div>
						<div class="pb-0 col-6">
							<div class="form-group mb-0">
								<label>Monto Total<span class="text-danger">*</span></label>
								<input type="number" min="1" required pattern="[0-9.]+" required v-model="monto_elegido"
									maxlength="100" class="form-control" placeholder="">
								<small class="form-text text-muted">Total del ingreso.</small>
							</div>
						</div>
						<div class="pb-0 col-6" v-if="permiso_mov_historico">
							<div class="form-group mb-0">
								<label>Asigna la fecha histórica<span class="text-danger">*</span></label>
								<label class="checkbox-list">
									<div class="checkbox">
										<input type="checkbox" name="Checkboxes" v-model="check_fecha_historica" />
										<span> </span>
										<label class="form-check-label">
											Fecha histórica
										</label>
									</div>
									<div class="input-group" v-if="check_fecha_historica">
										<input type="datetime-local" placeholder="Ingrese Fecha" class="form-control"
											v-model="fecha_historica" v-bind:max="fecha_hoy" />
									</div>
								</label>
							</div>
						</div>
						<div class="pb-0 col-6" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
							<div class="form-group mb-0">
								<label class="d-block">Categorización Primaria<span class="text-danger">*</span></label>
								<!-- <select class="form-control" v-model="categoria_primaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categorización">
									<option disabled selected style="display:none;" value="">Seleccione una categorización</option>
									<option v-for="categoria in lista_categoria" :value="categoria.ID" v-if="categoria.TIPO == 'INGRESO' && categoria.ORDEN == 1">{{categoria.NOMBRE_CATEGORIA}}</option>
								</select> -->
								<v-autocomplete id="categoria_primaria" v-model="categoria_primaria"
									:items="filtar_categorias(1)" item-value="ID" item-text="NOMBRE_CATEGORIA" outlined
									dense clearable placeholder="Selecciona una categorización"
									:rules="[v => !!v || 'Seleccione una Categoría Primaria']"></v-autocomplete>
								<small class="form-text text-muted">Categoría primaria a la que pertenece</small>
								<!-- Modificar esta sección -->
							</div>
						</div>
						<div class="pb-0 col-6" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
							<div class="form-group mb-0">
								<label class="d-block">Categorización Secundaria<span
										class="text-danger">*</span></label>
								<!-- <select class="form-control" v-model="categoria_secundaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categorización">
									<option disabled selected style="display:none;" value="">Seleccione una categorización</option>
									<option v-for="categoria in lista_categoria" :value="categoria.ID" v-if="categoria.TIPO == 'INGRESO' && categoria.ORDEN == 2">{{categoria.NOMBRE_CATEGORIA}}</option>
								</select> -->
								<v-autocomplete id="categoria_secundaria" v-model="categoria_secundaria"
									:items="filtar_categorias(2)" item-value="ID" item-text="NOMBRE_CATEGORIA" outlined
									dense clearable placeholder="Selecciona una categorización"
									:rules="[v => !!v || 'Seleccione una Categoría Secundaria']"></v-autocomplete>
								<small class="form-text text-muted">Categoría secundaria a la que pertenece</small>
								<!-- Modificar esta sección -->
							</div>
						</div>
						<div v-if="FEATURE_NUBEESTANCIA" class="pb-0 col-6">
							<div class="form-group mb-0">
								<label>Documento</label>
								<select class="form-control" v-model="documento_elegido" data-toggle="tooltip"
									data-placement="top" data-original-title="Selecciona el tipo de documento">
									<option disabled selected style="display:none;" value="">
										Selecciona el documento
									</option>
									<option v-for="doc in lista_documentos" :value="doc.ID_DOCUMENTO">
										{{ doc.NOMBRE }}
									</option>
								</select>
								<small class="form-text text-muted">Tipo de documento asociado al ingreso</small>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-group pb-0 col-6 m-auto">
							<div class="row">
								<div class="col text-center">
									<label>
										Sube diferentes archivos relacionados al ingreso
									</label>
									<label>
										<a class="btn btn-light-primary" @click="agregar_archivo"> + Añadir</a>
									</label>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-group pb-0 col-6" v-for="(archivo, index) in lista_archivos"
							:key="archivo.CONTROL">
							<div class="row">
								<div class="col-8">
									<input type="text" maxlength="100" v-model="archivo.IDENTIFICADOR"
										class="form-control" placeholder="Identificador/Nombre del archivo">
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-primary ml-4" @click="limpiar_dropzone(index)">
										<i class="fa fa-eraser icon-nm"></i>
									</a>
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-danger ml-4" @click="quitar_archivo(index)">
										<i class="far fa-trash-alt icon-nm"></i>
									</a>
								</div>
							</div>
							<div :id="'dropzone-archivo-' + archivo.CONTROL"
								class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title" v-if="archivo.ID == ''">
										1 Solo archivo: xml, txt, xlsx o PDF.
									</h3>
									<div v-else>
										<i :class="archivo.FILETYPE_ICON" class="icon-3x"> </i> <br>
										<span class="text-muted">{{identificador_extension(archivo.IDENTIFICADOR,
											archivo.NOMBRE_REPOSITORIO)}}</span>
									</div>

									<span class="dropzone-msg-desc" v-if="archivo.ID == ''">Arrastra tu archívo y
										suéltalo o haz clic aquí.</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold"
					data-dismiss="modal">Cerrar</button>
				<button @click="guardar_ingreso()" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>


<!-- Modal detalles ingreso -->
<div class="modal fade" id="vue-modal-detalles-ingresos" data-backdrop="static" tabindex="-1" role="dialog"
	aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="titulo-ingresos">Ingresos</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>

			<div class="modal-body ">

				<div class="container">
					<div class="row">
						<h2 class="h2 text-dark font-weight-bold col-12  mb-5">Detalles</h2>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-1">Descripción: <span
								class="text-muted">{{detalles_ingresos.DESCRIPCION}}</span></div>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-2">Referencia: <span
								class="text-muted">{{detalles_ingresos.REFERENCIA}}</span></div>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-2">Tipo: <span
								class="text-muted">{{detalles_ingresos.FORMA}}</span></div>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-2">Monto: <span
								class="text-muted">{{parseFloat(detalles_ingresos.MONTO) | formatCurrency}}</span></div>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-2">Usuario creación: <span
								class="text-muted">{{detalles_ingresos.USUARIO_CREACION}}</span></div>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-2">Fecha creación: <span
								class="text-muted">{{detalles_ingresos.FECHA_CREACION}}</span></div>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-2"
							v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
							Primera categoría:
							<span class="text-muted">
								{{ detalles_ingresos.CATEGORIAS && detalles_ingresos.CATEGORIAS.PRIMERA?
								detalles_ingresos.CATEGORIAS.PRIMERA.NOMBRE_CATEGORIA : 'No disponible' }}
							</span><br>
							Segunda categoría:
							<span class="text-muted">
								{{ detalles_ingresos.CATEGORIAS && detalles_ingresos.CATEGORIAS.SEGUNDA?
								detalles_ingresos.CATEGORIAS.SEGUNDA.NOMBRE_CATEGORIA : 'No disponible' }}
							</span><br>
						</div>
						<div v-if="FEATURE_NUBEESTANCIA" class="col-xl-4 font-weight-bold font-size-lg mb-2"> Documento:
							<span class="text-muted">{{ detalles_ingresos.NOMBRE_DOCUMENTO ?
								detalles_ingresos.NOMBRE_DOCUMENTO : 'Sin documento' }}</span></div>
						<div class="col-xl-4 offset-xl-4 font-weight-bold font-size-lg mb-2">Fecha movimiento: <span
								class="text-muted">{{detalles_ingresos.FECHA_MOVIMIENTO}}</span></div>
					</div>

					<div class=" mt-5 mb-5"></div>

					<ul class="nav nav-tabs nav-tabs-line nav-bold">
						<li class="nav-item" v-if="hay_detalles">
							<a class="nav-link " ref="tabs" data-toggle="tab" id="tab1-tab" href="#tab_detalles"
								:class="{'active': hay_detalles}">Detalles</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" id="tab2-tab" href="#tab_archivos"
								:class="{'active': !hay_detalles}">Archivos</a>
						</li>
					</ul>

					<div class="tab-content mt-5" id="myTabContent">
						<div class="tab-pane fade" id="tab_detalles" role="tabpanel" aria-labelledby="tab_detalles"
							v-if="hay_detalles" :class="{'show active': hay_detalles}">
							<div class="row" v-if="hay_detalles">
								<div class="container-fluid" v-cloak>
									<table id="datatable-productos"
										class="table table-separate  table-head-custom table-checkable">
										<thead class="sticky-top bg-white" style="top: 25px;">
											<tr>
												<th style="width: 30%!important;">Producto</th>
												<th style="width: 20%!important;">Cliente</th>
												<th style="width: 17%!important;" class="text-center">Unidades cobradas
												</th>
												<th style="width: 18%!important;" class="text-center">Costo por unidad
												</th>
												<th style="width: 15%!important;" class="text-center">Total</th>

											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true" data-height="300"
										style="height: 40vh!important; max-height: 50vh!important; overflow: auto;">
										<table id="datatable-productos"
											class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template>
													<tr role="row" class="odd" v-for="ingreso in ingreso_detallado">
														<td style="width: 30%!important;">
															<div class="font-weight-bold font-size-lg">
																{{ingreso.NOMBRE_PRODUCTO}} </div>
															<div class="font-weight-bold font-size-lg mb-0">SKU: <span
																	class="mb-0 text-muted"> {{ingreso.SKU}} </span>
														</td>
														<td style="width: 20%!important;">
															<div class="font-weight-bold font-size-lg mb-0">
																{{ingreso.CLIENTE}}</div>
														</td>
														<td style="width: 17%!important;">
															<div class="font-weight-bold font-size-lg mb-0 text-center">
																{{ingreso.PIEZAS_COBRADAS}} </div>
														</td>
														<td style="width: 18%!important;">
															<div class="font-weight-bold font-size-lg mb-0 text-center">
																{{parseFloat(ingreso.COSTO_PIEZA) | formatCurrency}}
															</div>
														</td>
														<td style="width: 15%!important;">
															<div class="font-weight-bold font-size-lg mb-0 text-center">
																{{parseFloat(ingreso.SUBTOTAL) | formatCurrency}} </div>
														</td>
													</tr>
												</template>

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>


						<div class="tab-pane fade" id="tab_archivos" role="tabpanel" aria-labelledby="tab_archivos"
							:class="{'show active': !hay_detalles}">
							<div class="row">
								<div class="container-fluid" v-cloak>
									<table id="datatable-productos"
										class="table table-separate  table-head-custom table-checkable">
										<thead class="sticky-top bg-white" style="top: 25px;">
											<tr>
												<th style="width: 25%!important;">Nombre</th>
												<th style="width: 25%!important;">Usuario</th>
												<th style="width: 25%!important;">Fecha</th>
												<th style="width: 15%!important;" class="text-center">Acciones</th>
											</tr>
										</thead>
									</table>
									<div class="scrollable-card-perfil-view" data-scroll="true"
										style="height: 40vh!important; max-height: 50vh!important; overflow: auto;">
										<table id="datatable-productos"
											class="table table-separate  table-head-custom table-checkable">
											<tbody>
												<template v-if="ingreso_archivos.length > 0">
													<tr role="row" class="odd" v-for="archivo in ingreso_archivos">
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg">
																{{archivo.IDENTIFICADOR}} </div>
														</td>
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg mb-0">Creación:
																<span class="mb-0 text-muted">
																	{{archivo.USUARIO_CREACION}} </span></div>
															<div class="font-weight-bold font-size-lg mb-0">
																Actualización: <span class="mb-0 text-muted">
																	{{archivo.USUARIO_ACTUALIZACION}} </span>
														</td>
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg mb-0">Creación:
																<span class="mb-0 text-muted">
																	{{archivo.FECHA_CREACION}} </span></div>
															<div class="font-weight-bold font-size-lg mb-0">
																Actualización: <span class="mb-0 text-muted">
																	{{archivo.FECHA_ACTUALIZACION}} </span>
														</td>
														<td style="width: 15%!important;" class="text-center">
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"
																data-original-title="ver archivo" title="ver archivo"
																@click="ver_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)"
																v-if="archivo.NOMBRE_REPOSITORIO.endsWith('.pdf')">
																<i class="fas fa-file-pdf fa-xl"></i>
															</a>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"
																data-original-title="ver archivo" title="ver archivo"
																@click="ver_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)"
																v-else-if="archivo.NOMBRE_REPOSITORIO.endsWith('.png') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpg') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpeg') || archivo.NOMBRE_REPOSITORIO.endsWith('.gif')">
																<i class="fas fa-file-image fa-xl"></i>
															</a>
															<div class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"
																v-else>
																-
															</div>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"
																data-original-title="Descargar archivo" download
																title="Descargar archivo"
																@click="descargar_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)">
																<i class="fa fa-download fa-xl"></i>
															</a>
														</td>
													</tr>
												</template>
												<template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado
																resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i>
																Asegurese de haber agregado archivos a este ingreso</h5>
														</td>
													</tr>
												</template>

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- end of tab content -->

				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold"
					data-dismiss="modal">Cerrar</button>
				<button type="button" class="btn btn-light-primary font-weight-bold" @click="abrirModalTicket()"
					v-if="CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA">Imprimir</button>
			</div>
		</div>
	</div>
</div>

<!-- Ticket de ingreso -->
<div class="modal fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="ticketModalLabel"
	aria-hidden="true" id="vue-modal-ticket-ingresos">
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md" role="document" v-cloak>
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Ticket de ingreso</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="modal-body " style="background-color: none;">
					<div id="ticket" v-html="ticket" class="mx-2" style="max-width: 400px;"></div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold"
					data-dismiss="modal">Cerrar</button>
				<button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade " id="visor_archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
	aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document" style="min-height: 500px;">
		<div class="modal-content" style="min-height: 500px;">
			<div class="modal-header">
				<h5 class="modal-title" id="archivo-title" style="color:rgb(55,0,0)">Archivo </h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body" id="bodyModal">
				<object id="pdfViewer" data="#" type="application/pdf" width="100%" height="100%"
					style="min-height: 500px;">
					<p> <a href="#">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña
							completa </a></p>
				</object>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>
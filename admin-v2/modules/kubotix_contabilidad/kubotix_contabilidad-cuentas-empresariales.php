<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Cuentas empresariales</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-2">
				<select  class="form-control form-control-sm form-control-solid" data-var-name="banco_elegido" v-select2-appsearch>
					<option value="" selected>Todos los Bancos</option>
					<option :value="b.BANCO" v-for="b in bancos">{{ b.BANCO }}</option>
				</select>
			</div>

			<div class="ml-2">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				{{total_de_resultados}} resultados
			</span>
			<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				Sin resultados
			</span>
			<!-- Terminan filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Crear una nueva cuenta">Agregar cuenta</a>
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
						<table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
							<thead>
								<tr>
									<th>ID</th>
									<th>TITULAR</th>
									<th>TARJETA</th>
									<th>DATOS BANCARIOS</th>
									<th >
										PUNTO DE VENTA
										<span style="font-size: 1em; cursor: pointer"
										data-container="body" data-toggle="popover" data-placement="top"
										data-html="true" title="¿Que significa esto?"
												data-content="Significa si la cuenta aparecera en el punto de venta"
										>
											<sup>?</sup>
										</span>
									</th>
									<th>ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_cuentas.length > 0">
									<tr v-for="cuenta in lista_cuentas" class="text-justify">
										<td>
											{{ cuenta.ID }}
										<td>
											{{ cuenta.TITULAR_CUENTA }}
										</td>

										<td>{{ formatNumeroTarjeta(cuenta.NO_TARJETA) }}</td>

										<td class="text-nowrap pb-3 text-justify">
											<p class="my-0">Banco: {{ cuenta.BANCO.toUpperCase() }}</p>
											<p class="my-0 text-muted font-weight-bold">No cuenta: {{ cuenta.NO_CUENTA }}</p>
											<p class="my-0 text-muted font-weight-bold">CLABE: {{ cuenta.CLABE_INTERBANCARIA }}</p>
										</td>

										<td>
											{{ cuenta.VISIBLE_POS === "1" ? "SI" : "NO"}}
                                        </td>

										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="show_modal_editar(cuenta.ID, cuenta.TITULAR_CUENTA, cuenta.NO_TARJETA, cuenta.NO_CUENTA, cuenta.CLABE_INTERBANCARIA, cuenta.VISIBLE_POS, cuenta.BANCO)">Editar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_ingreso(cuenta.ID)">Eliminar</a>
											    </div>
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                        		</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div v-if="lista_cuentas.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" >
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-back icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
							        </a>

							        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>

							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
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
<div class="modal fade" id="vue-modal-insertar-editar">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Agregar cuenta</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="container-fluid">
                <div class="row mb-3">
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Titular de la cuenta<span class="text-danger">*</span></label>
							<input type="text" v-model="titular_cuenta" maxlength="100" class="form-control" placeholder="ej. Juan Pérez González" >
							<small class="form-text text-muted">Nombre de la persona titular de la cuenta.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Banco<span class="text-danger">*</span></label>
							<input type="text" v-model="banco" maxlength="100" class="form-control" placeholder="ej. Santander">
							<small class="form-text text-muted">Banco de la cuenta.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Número de cuenta<span class="text-danger">*</span></label>
							<input type="text" v-model="no_cuenta" maxlength="20" class="form-control" placeholder="ej. 0123456789">
							<small class="form-text text-muted">Numero de cuenta.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Número de tarjeta<span class="text-danger">*</span></label>
							<input type="text" v-model="numero_tarjeta" maxlength="16" class="form-control" placeholder="ej. 0123456789012345">
							<small class="form-text text-muted">Número de la tarjeta de la cuenta.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Clabe interbancaria<span class="text-danger">*</span></label>
							<input type="text" v-model="clabe" maxlength="18" class="form-control" placeholder="ej. 0123456789012345">
							<small class="form-text text-muted">Clabe interbancaria de la cuenta.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>¿Quieres que aparezca en punto de venta?</label>
							<div class="radio-inline">
								<label class="radio">
									<input type="radio" checked="checked" name="radios3" value="1" v-model="visible_pos" />
									<span></span>
									Si
								</label>
								<label class="radio">
									<input type="radio" name="radios3" value="0" v-model="visible_pos" />
									<span></span>
									No
								</label>
							</div>
						</div>
					</div>
                </div>
				
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button @click="guardar_cuenta()" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>
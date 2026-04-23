<!-- INICIA: Subheader de la vista -->
<div id="vue-app" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Clientes</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" @keyup.enter="buscar_clientes" type="text" placeholder="Buscar clientes" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar_clientes" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> 
                    Buscar 
                </a>
				<a @click="limpiar_busqueda" v-if="busqueda" class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-2" contenteditable="false" style="cursor: pointer;"> 
                    Limpiar 
                </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
                {{total_de_resultados}} resultados
            </span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nuevo cliente" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Nuevo cliente
            </a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="datatable-clientes" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
                                    <th>ID</th>
									<th>Folio Cliente</th>
									<th>Nombre Cliente</th>
									<th>Nombre Contacto</th>
									<th>Telefono Principal</th>
									<th>Telefono Secundario</th>
									<th>Email</th>
									<th>Direccion</th>
									<th>Fecha Evento</th>
									<th>Tipo Evento</th>
									<th>Observaciones</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="clientes.length > 0">
									<template v-for="c in clientes">
										<tr role="row" class="odd">
											<td>
												{{c.ID_CLIENTE}}
											</td>
											<td>
												{{c.FOLIO_CLIENTA}}
											</td>
											<td>
												{{c.NOMBRE_CLIENTE}}
											</td>
											<td>
												{{c.NOMBRE_CONTACTO}}
											</td>
											<td>
												{{c.TELEFONO_PRINCIPAL}}
											</td>
											<td>
												{{c.TELEFONO_SECUNDARIO}}
											</td>
											<td>
												{{c.EMAIL}}
											</td>
											<td>
												{{c.DIRECCION}}
											</td>
											<td>
												{{c.FECHA_EVENTO}}
											</td>
											<td>
												{{c.TIPO_EVENTO}}
											</td>
											<td>
												{{c.OBSERVACIONES}}
											</td>
											<td>
												<div class="btn-group dropdown">
													<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
													<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
														<a class="dropdown-item" @click="show_modal_editar(c.ID_CLIENTE);">Editar</a>
														<div class="dropdown-divider"></div>
														<a class="dropdown-item" @click="eliminar_registro(c.ID_CLIENTE)">Eliminar</a>
													</div>
												</div>
											</td>
										</tr>
									</template>
								</template>
								<template v-else>
									<tr>
										<td colspan="12" class="text-center py-5">
											<div class="text-muted">
												<i class="fas fa-truck fa-3x mb-3"></i>
												<h5 class="text-muted">No hay clientes registrados</h5>
												<p class="text-muted">Haz clic en "Nuevo cliente" para crear tu primer cliente</p>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap">
								<div class="d-flex align-items-center">
									<span class="text-muted mr-3">Mostrar:</span>
									<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" style="width: 80px;">
										<option v-for="(cantidad, index) in cantidades_registros" :value="cantidad">{{ cantidad }}</option>
									</select>
									<span class="text-muted ml-2">registros</span>
								</div>
								<div class="d-flex flex-wrap py-2 mr-3">
									<a @click="ir_primera_pagina" :class="{'disabled': pagina_actual == 1}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="ir_pagina_anterior" :class="{'disabled': pagina_actual == 1}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior 
									</a>
									<span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_de_paginas}}</span>
									<a @click="ir_pagina_siguiente" :class="{'disabled': pagina_actual == total_de_paginas}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;"> 
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="ir_ultima_pagina" :class="{'disabled': pagina_actual == total_de_paginas}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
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
<!-- FIN: Cuerpo de la vista -->

<!-- INICIA: Modal para editar e insertar clientes -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nuevo cliente</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Folio cliente <span class="text-danger">*</span></label>
							<input v-model="FOLIO_CLIENTE" type="text" placeholder="Máximo 5 caracteres" class="form-control" maxlength="5">
							<span class="form-text text-muted">Máximo 5 caracteres alfanuméricos (ej: "NOV01", "DAM15", "XV001")</span>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Nombre cliente <span class="text-danger">*</span> </label>
							<input v-model="NOMBRE_CLIENTE" type="text" placeholder="Escribe el nombre del cliente" class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Nombre contacto </label>
							<input v-model="NOMBRE_CONTACTO" type="text" placeholder="Escribe el nombre del contacto" class="form-control">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Telefono principal </label>
							<input v-model="TELEFONO_PRINCIPAL" type="text" placeholder="Numero de telefono principal" class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Telefono secundario </label>
							<input v-model="TELEFONO_SECUNDARIO" type="text" placeholder="Numero de telefono secundario" class="form-control">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Email </label>
							<input v-model="EMAIL" type="email" placeholder="Correo electrónico" class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Direccion </label>
							<input v-model="DIRECCION" type="text" placeholder="Dirección completa del cliente" class="form-control">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label> Fecha evento </label>
							<input v-model="FECHA_EVENTO" type="date" class="form-control">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label> Tipo evento </label>
							<select v-model="TIPO_EVENTO" class="form-control">
								<option value="">Selecciona tipo de evento</option>
								<option value="Boda">Boda</option>
								<option value="XV Años">XV Años</option>
								<option value="Quinceañera">Quinceañera</option>
								<option value="Otro">Otro</option>
							</select>
						</div>
					</div>
				</div>
				<div class="form-group">
					<label> Observaciones </label>
					<textarea v-model="OBSERVACIONES" placeholder="Escribe alguna observación" class="form-control" rows="3"></textarea>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar clientes -->

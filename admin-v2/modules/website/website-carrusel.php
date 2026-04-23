<!-- INICIA: Subheader Carrusel -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Carruseles</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Búsqueda -->
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" v-model="busqueda" @keyup.enter="ejecutar_busqueda()" placeholder="Buscar por título o ID" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a class="btn btn-light-primary btn-sm font-weight-bold ml-3" @click="ejecutar_busqueda()">Buscar</a>
			</div>
			<!-- Resultados -->
			<span class="text-dark-50 font-weight-bold ml-5">{{ total_de_resultados }} resultados</span>
		</div>
			<!-- Boton para insertar banners -->
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar('insertar')" class="btn btn-primary btn-sm font-weight-bold px-4">Agregar Carrusel</a>
		</div>
	</div>
</div>
<!-- FIN: Subheader Carrusel -->


<!-- INICIA: Cuerpo principal -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid" style="padding: 0px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-body table-responsive">
					<table class="table table-separate table-head-custom table-checkable">
						<thead>
							<tr>
								<th>ID</th>
								<th>TITULO</th>
								<th>DESCRIPCION</th>
								<th>ESTATUS</th>
								<th>TIPO</th>
								<th>ACCIONES</th>
							</tr>
						</thead>
						<tbody>
							<template v-for="carrusel in lista_carruseles">
								<!-- Fila principal -->
									<tr role="row" class="odd">
									<td>{{ carrusel.ID }}</td>
									<td>{{ carrusel.TITULO }}</td>
									<td>{{ carrusel.DESCRIPCION }}</td>
									<td>
										<span
											class="badge badge-pill font-weight-bold px-3 py-2"
											:class="Number(carrusel.ESTATUS) === 0 ? 'badge-success' : 'badge-warning'"
										>
											{{ Number(carrusel.ESTATUS) === 0 ? 'Publicado' : 'Oculto' }}
										</span>
									</td>
                                    <td>
                                    {{ Number(carrusel.TIPO) === 0 ? 'Carrusel' : 'Imagen estatica' }}
                                    </td>
									<td>
										<div class="btn-group dropdown">
											<button class="btn btn-sm btn-default dropdown-toggle" data-toggle="dropdown">Opciones</button>
											<div class="dropdown-menu">
												<a class="dropdown-item" @click.stop="show_modal_editar(carrusel.ID)">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item" @click.stop="archivar_carrusel(carrusel.ID)">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
							</template>

						</tbody>
					</table>
					<!-- Seleccionar cantidad de registros por pagina -->
					<div class="col-12">
						<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							<div class="d-flex flex-wrap py-2 mr-3">
								<div class="ml-2 my-auto">
									Ver 
								</div>
								<div class="mr-6 my-auto ml-3" style="width: 110px;">
								<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
									<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
								</select>
								</div>
								<!-- Paginación -->
								<div class="d-flex justify-content-end mt-3">
									<a @click="mover_pagina(1)" :class="pagina_actual === 1 ? 'disabled' : ''" class="btn btn-light btn-sm mr-2">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual - 1)" :class="pagina_actual === 1 ? 'disabled' : ''" class="btn btn-light btn-sm mr-2">
										Anterior
									</a>
									<span class="mt-2 mr-2">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
									<a @click="mover_pagina(pagina_actual + 1)" :class="pagina_actual === total_de_paginas ? 'disabled' : ''" class="btn btn-light btn-sm mr-2">
										Siguiente
									</a>
									<a @click="mover_pagina(total_de_paginas)" :class="pagina_actual === total_de_paginas ? 'disabled' : ''" class="btn btn-light btn-sm">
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
</div> <!-- FIN: Cuerpo principal -->


<!-- INICIA: Modal de carrusel -->
<div class="modal fade" id="modal-carrusel" data-backdrop="static" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nuevo carrusel</h5>
				<button type="button" class="close" data-dismiss="modal"><i class="ki ki-close"></i></button>
			</div>
			<div class="modal-body">	
				<div class="form-group">
					<label>Título</label>
					<input v-model="obj_carrusel.TITULO" class="form-control" />
				</div>
				<div class="form-group">
					<label>Descripción</label>
					<textarea v-model="obj_carrusel.DESCRIPCION" class="form-control" rows="2"></textarea>
				</div>
				<div class="form-group">
					<label>Estatus</label>
					<select v-model.number="obj_carrusel.ESTATUS" class="form-control">
						<option :value="0">Publicado</option>
						<option :value="1">Oculto</option>
					</select>
				</div>
				<div class="form-group">
					<label>Tipo</label>
					<select v-model.number="obj_carrusel.TIPO" class="form-control">
						<option :value="0">Carrusel</option>
						<option :value="1">Imagen estatica</option>
					</select>
				</div>		
			</div>
			<div class="modal-footer">
				<button class="btn btn-light" data-dismiss="modal">Cancelar</button>
				<button class="btn btn-primary" @click="guardar_carrusel()">Guardar</button>
			</div>
		</div>
	</div>
</div>

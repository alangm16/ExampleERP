<style>
	.table-container {
		max-height: 70vh;
		overflow-y: auto;
	}
	.sticky {
		position: sticky;
		top: 0;
		background-color: white;
		z-index: 10;
	}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Historial visitas</h6>
				<!-- Sección de Búsqueda -->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
				<div class="d-flex flex-wrap align-items-center">
					<div class="ml-5 mb-2" style="width: 245px;">
						<div class="input-group input-group-sm">
							<input type="text" placeholder="Buscar " class="form-control" v-model="buscar">
						</div>
					</div>
					<a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3 mb-2"
						id="btnBuscar"
						style="cursor: pointer;"
						@click="buscarRegistros">Buscar
					</a>
					<a class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-3 mb-2"
						id="btnLimpiar"
						style="cursor: pointer;"
						@click="restablecerBusqueda">Limpiar
					</a>
				</div>
				<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_registros}} resultados</span>
			</div>
		</div>
	</div>
	<div class="d-flex flex-column-fluid" id="vue-app" v-cloak>
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 p-0">
					<div class="card-body table-responsive">
						<!-- Se agregó 'table-bordered' para mejorar la visualización de la tabla -->
						<div class="table-container" >
							<table class="table table-separate table-hover table-head-custom table-checkable text-center">
								<thead>
									<tr>
										<th class="sticky">Id</th>
										<th class="sticky">Paseo</th>
										<th class="sticky">Número Casa</th>
										<th class="sticky">Folio</th>
										<th class="sticky">INE Anverso</th>
										<th class="sticky">INE Reverso</th>
										<th class="sticky">Fecha Entrada</th>
										<th class="sticky">Fecha Salida</th>
									</tr>
								</thead>
								<tbody>
									<tr v-for="(registro, index) in registros" :key="registro.ID">
										<td class="text-nowrap">{{ registro.ID }}</td>
										<td class="text-nowrap">{{ registro.PASEO }}</td>
										<td class="text-nowrap">{{ registro.NUMERO_CASA }}</td>
										<td class="text-nowrap">{{ registro.FOLIO }}</td>
										<td>
											<img :src="generarImagen(registro.IMAGEN_AMBERSO)" width="50" height="50" class="imagen-ampliable" @click="mostrarImagenAmpliada(registro.IMAGEN_AMBERSO, 'Frente')">
										</td>
										<td>
											<img :src="generarImagen(registro.IMAGEN_REVERSO)" width="50" height="50" class="imagen-ampliable" @click="mostrarImagenAmpliada(registro.IMAGEN_REVERSO, 'Reverso')">
										</td>
										<td class="text-nowrap">{{ registro.FECHA_ENTRADA }}</td>
										<td class="text-nowrap">{{ registro.FECHA_SALIDA }}</td>
									</tr>
								</tbody>
							</table>
						</div>
						<!-- Se corrigió la estructura de los botones de paginación -->
						<div v-if="registros.length > 0" class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap">
								<div class="d-flex flex-wrap py-2">
									<div class="ml-2 my-auto">Ver</div>
									<div class="mr-6 my-auto ml-3" style="width: 110px;">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
								</div>
								<div class="d-flex flex-wrap pagination-container">
									<!-- Se eliminó la clase 'disabled' ya que Vue maneja la desactivación con ':disabled' -->
									<a @click="mover_pagina(1)" :disabled="pagina_actual==1" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" :disabled="pagina_actual==1" class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>
									<span class="text-muted ml-3 mr-3 mt-2 pagina-texto">Página {{ pagina_actual }} de {{ paginas_totales }}</span>
									<a @click="mover_pagina(pagina_actual+1)" :disabled="pagina_actual==paginas_totales" class="btn btn-sm btn-light mr-2 my-1">
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(paginas_totales)" :disabled="pagina_actual==paginas_totales" class="btn btn-icon btn-sm btn-light mr-2 my-1">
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
	<div class="modal fade" id="imagenModal" tabindex="-1" role="dialog" aria-labelledby="imagenModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content rounded">
				<div class="modal-header">
					<h1 class="modal-title fs-5">Vista de la credencial - {{ tipoFoto }}</h1>
					<button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"><span class="fas fa-times fa-2x text-white" aria-hidden="true"></span></button>
				</div>
				<div class="modal-body text-center">
					<img id="imgSeleccionada" :src="imagenAmpliada" alt="Imagen ampliada" class="img-fluid rounded shadow">
				</div>
			</div>
		</div>
	</div>
</div>
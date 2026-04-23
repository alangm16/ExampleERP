<!-- INICIA: Subheader Carrusel -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Banners</h6>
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
			<a @click="show_modal_insertar('insertar')" class="btn btn-primary btn-sm font-weight-bold px-4">Agregar Banner</a>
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
								<th>CARRUSELES</th>
								<th>VISTA PREVIA</th>
								<th>TITULO</th>
								<th>DESCRIPCION</th>
								<th>ORDEN</th>
								<th>ESTATUS</th>
								<th>ACCIONES</th>
							</tr>
						</thead>
						<tbody>
							<template v-for="banner in lista_banners">
								<!-- Fila principal (click para expandir) -->
								<tr @click="alternar_fila(banner.ID)" style="cursor: pointer;">
									<td>
										{{ banner.ID }}
									</td>
									<td>
										{{ obtener_titulo_carrusel(banner.ID_CARRUSEL) }}
									</td>
                                    <!-- COLUMNA DE LA TABLA (IMAGEN): -->
									<td>
										<!-- Si es URL directa -->
										<img v-if="banner.TIPO === 'URL_IMAGEN'" :src="banner.IMAGEN" style="max-width: 100px;" />
										<!-- Si es video de YouTube -->
										<img v-else-if="banner.TIPO === 'URL_VIDEO_YT'" :src="get_youtube_thumbnail(banner.IMAGEN)" width="100" height="60" alt="Miniatura video YouTube"/>
										<!-- Si es imagen subida -->
										<img v-else-if="banner.TIPO === 'SUBIR_IMAGEN'" :src="base_image_url + banner.IMAGEN" style="max-width: 100px;" />
									</td>
									<td>
										{{ banner.TITULO }}			
									</td>
									<td>
										{{ banner.DESCRIPCION }}
									</td>
									<td>
										{{ banner.ORDEN }}
									</td>
									<td>
										<span class="badge badge-pill font-weight-bold px-3 py-2" :class="Number(banner.ESTATUS) === 0 ? 'badge-success' : 'badge-warning'">{{ Number(banner.ESTATUS) === 0 ? 'Publicado' : 'Oculto' }}</span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button class="btn btn-sm btn-default dropdown-toggle" data-toggle="dropdown">Opciones</button>
											<div class="dropdown-menu">
												<a class="dropdown-item" @click.stop="show_modal_editar(banner.ID)">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item" @click.stop="archivar_banner(banner.ID)">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!-- Fila extra (detalles extendidos) -->
								<tr v-if="fila_expandida === banner.ID">
									<td colspan="8" class="bg-light">
										<div class="p-3" style="word-wrap: break-word; white-space: normal;">
											<p>
											<strong>TIPO:</strong>
											{{ banner.TIPO === 'URL_IMAGEN' ? 'URL de la imagen' : banner.TIPO === 'SUBIR_IMAGEN' ? 'Subida desde el dispositivo' : banner.TIPO === 'URL_VIDEO_YT' ? 'Video de YouTube' : 'Desconocido' }}
											</p>
											<p>
												<strong>IMAGEN:</strong><br>
												<span style="word-break: break-all; display: inline-block; max-width: 100%;">{{ banner.IMAGEN || 'Sin enlace' }}</span>
											</p>
											<p>
												<strong>LINK URL:</strong><br>
												<span style="word-break: break-all; display: inline-block; max-width: 100%;">{{ banner.LINK_URL || 'Sin enlace' }}</span>
											</p>
											<p>
												<strong>MENSAJE:</strong><br>
												<span style="word-break: break-all; display: inline-block; max-width: 100%;">{{ banner.MENSAJE || 'Sin mensaje' }}</span>
											</p>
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
</div>
<!-- FIN: Cuerpo principal -->


<!-- INICIA: Modal de banner -->
<div class="modal fade" id="modal-banner" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">{{ obj_banner.ID ? 'Editar banner' : 'Nuevo banner' }}</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
				<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form @submit.prevent="guardar_banner">
				<div class="form-row">
					<!-- Seleccionar carrusel -->
					<div class="form-group col-md-4">
						<label>Carruseles</label>
						<select v-model.number="obj_banner.ID_CARRUSEL" class="form-control" required>
							<option disabled value="">Selecciona un carrusel</option>
							<option v-for="c in lista_carruseles" :key="c.ID" :value="c.ID"> {{ c.ID }} - {{ c.TITULO }} </option>
						</select>
					</div>
					<!-- Tipo de imagen -->
					<div class="form-group col-md-4">
					<label>Tipo de imagen</label>
					<select v-model="obj_banner.TIPO" class="form-control" required>
						<option disabled value="">Selecciona un tipo de imagen</option>
						<option value="URL_IMAGEN">URL de la imagen</option>
						<option value="URL_VIDEO_YT">Video de YouTube</option>
						<option value="SUBIR_IMAGEN">Subir desde dispositivo</option>
					</select>
					</div>
				</div>
				<!-- Imagen -->
				<div class="form-group">
					<label>Imagen</label>
					<!-- TIPO: URL_IMAGEN -->
					<div v-if="obj_banner.TIPO === 'URL_IMAGEN'">
						<textarea v-model="obj_banner.IMAGEN" class="form-control" rows="2" placeholder="Pega aquí la URL de la imagen (http://...)" required ></textarea>
						<!-- Vista previa con tipo URL_IMAGEN -->
						<img v-if="obj_banner.IMAGEN" :src="obj_banner.IMAGEN" class="img-fluid mt-3 border rounded" style="max-height: 200px; object-fit: contain;" alt="Vista previa imagen URL"/>
					</div>
					<!-- TIPO: URL_VIDEO_YT -->
					<div v-else-if="obj_banner.TIPO === 'URL_VIDEO_YT'">
						<textarea v-model="obj_banner.IMAGEN" class="form-control" rows="2" placeholder="Pega aquí la URL del video de YouTube (https://www.youtube.com/watch?v=...)" required></textarea>
						<div v-if="obj_banner.IMAGEN" class="mt-3" style="max-width: 320px;">
							<img :src="get_youtube_thumbnail(obj_banner.IMAGEN)" alt="Miniatura video YouTube" class="img-fluid border rounded" style="max-height: 180px; object-fit: contain;"/>
						</div>
					</div>
					<!-- TIPO: SUBIR_IMAGEN -->
					<div v-else-if="obj_banner.TIPO === 'SUBIR_IMAGEN'">
						<label class="custom-file">
						<input type="file" class="custom-file-input" @change="handleFileChange"/>
						<span class="custom-file-label">{{ selected_file ? selected_file.name : 'Selecciona imagen...' }}</span>
						</label>
						<div class="mt-3 d-flex align-items-center">
						<button type="button" class="btn btn-primary mb-2" @click="uploadImage">Subir imagen</button>
						</div>
						<!-- Vista previa con tipo SUBIR_IMAGEN -->
						<div v-if="obj_banner.IMAGEN" class="mt-3">
						<img :src="base_image_url + obj_banner.IMAGEN" class="img-fluid border rounded" style="max-height: 200px; object-fit: contain;" alt="Vista previa imagen subida"/>
						</div>
					</div>
				</div>
				<!-- Titulo -->
				<div class="form-group">
					<label>Título</label>
					<input v-model="obj_banner.TITULO" type="text" class="form-control" placeholder="Título del banner" required/>
				</div>
				<!-- Descripcion -->
				<div class="form-group">
					<label>Descripción</label>
					<textarea v-model="obj_banner.DESCRIPCION" class="form-control" rows="2" placeholder="Descripción breve"></textarea>
				</div>
				<!-- Mensaje -->
				<div class="form-group">
					<label>Mensaje</label>
					<textarea v-model="obj_banner.MENSAJE" class="form-control" rows="2" placeholder="Mensaje breve para el sitio web"></textarea>
				</div>
				<!-- Link de redireccion -->
				<div class="form-group">
					<label>Link URL</label>
					<input v-model="obj_banner.LINK_URL" type="url" class="form-control" placeholder="Enlace de redireccion (http://...)"/>
				</div>
				<!-- Orden -->
				<div class="form-row">
					<div class="form-group col-md-6">
					<label>Orden</label>
					<input v-model.number="obj_banner.ORDEN" type="number" min="0" class="form-control" placeholder="Orden en el carrusel"/>
					</div>
					<!-- Estatus -->
					<div class="form-group col-md-6">
					<label>Estatus</label>
					<select v-model.number="obj_banner.ESTATUS" class="form-control" required>
						<option disabled value="">Selecciona un estatus</option>
						<option :value="0">Publicado</option>
						<option :value="1">Oculto</option>
					</select>
					</div>
				</div>
				<!-- Botones de cancelar y guardar -->
				<div class="modal-footer">
					<button class="btn btn-light" data-dismiss="modal">Cancelar</button>
					<button class="btn btn-primary" @click="guardar_carrusel()">Guardar</button>
				</div>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal de banner -->

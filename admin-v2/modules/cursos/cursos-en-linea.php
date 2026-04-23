<style>
#datatable-cursos th:nth-child(2),
#datatable-cursos td:nth-child(2)
{
    min-width: 120px;
    width: 120px;
}
#datatable-cursos th:nth-child(4),
#datatable-cursos td:nth-child(4)
{
    min-width: 600px;
    width: 600px;
}
.imagen-curso
{
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.descripcion-html
{
    max-width: 100%;
    word-wrap: break-word;
}
.descripcion-html p
{
    margin-bottom: 0.5rem;
}
.descripcion-html ul,
.descripcion-html ol
{
    margin-bottom: 0.5rem;
    padding-left: 1.5rem;
}
.descripcion-html li
{
    margin-bottom: 0.25rem;
}
</style>
<div id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Mis cursos</h6>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
				<div class="d-flex align-items-center">
					<div class="ml-5" style="width:245px;">
						<div class="input-group input-group-sm">
							<input type="text" class="form-control" placeholder="Buscar curso..." v-model="filtro" @keyup.enter="ejecutar_busqueda" :disabled="isLoading">
							<div class="input-group-append">
								<span class="input-group-text">
									<div v-if="isLoading" class="spinner spinner-sm spinner-primary"></div>
									<i v-else class="la la-search"></i>
								</span>
							</div>
						</div>
					</div>
				</div>
				<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{ total_de_resultados }} resultados</span>
			</div>
			<div class="d-flex align-items-center">
				<a href="./?view=cursos-editar&menu=cursos-editar" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2">
					Nuevo curso
				</a>
			</div>
		</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" style="padding:0; position:relative; top:5px;">
		<div class="d-flex flex-column-fluid">
			<div class="container-fluid" v-cloak>
				<div class="card card-custom">
					<div class="card-body table-responsive">
						<table class="table table-separate table-head-custom table-checkable" id="datatable-cursos">
							<thead>
								<tr>
									<th>ID</th>
									<th class="text-center">Imagen</th>
									<th class="text-center">Nombre</th>
									<th class="text-center">Descripción</th>
									<th class="text-center">Duración</th>
									<th class="text-center">Activo</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<tr v-if="isLoading">
									<td colspan="7" class="text-center py-10">
										<div class="spinner spinner-primary spinner-lg"></div>
										<p class="mt-3 text-muted">Cargando cursos...</p>
									</td>
								</tr>
								<tr v-else-if="!isLoading && (!cursos || cursos.length === 0)">
									<td colspan="7" class="text-center py-10">
										<i class="fas fa-search fa-3x text-muted mb-3"></i>
										<p class="text-muted">No se encontraron cursos con los criterios seleccionados.</p>
										<button @click="limpiar_filtros()" class="btn btn-light-primary btn-sm">Limpiar filtros</button>
									</td>
								</tr>
								<template v-else v-for="c in cursos" :key="c.ID">
									<tr role="row" class="odd">
										<td>{{ c.ID }}</td>
										<td class="text-center">
											<img v-if="c.IMAGEN" :src="ruta_a_imagen(c.IMAGEN)" alt="Imagen del curso" class="imagen-curso">
											<img v-else src="assets/media/clever/no-image.png" alt="Sin imagen" class="imagen-curso">
										</td>
										<td>{{ c.NOMBRE }}</td>
										<td>
											<div class="descripcion-html" v-html="c.DESCRIPCION || ''"></div>
										</td>
										<td>{{ c.DURACION }}</td>
										<td class="text-center">
											<span :class="c.ACTIVO == 1 ? 'label label-lg font-weight-bold label-success label-inline' : 'label label-lg font-weight-bold label-warning label-inline'">
												{{ c.ACTIVO == 1 ? 'activo' : 'inactivo' }}
											</span>
										</td>
										<td class="text-center">
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu">
													<a class="dropdown-item" :href="'./?view=cursos-editar&menu=cursos-editar&id_curso=' + c.ID">Editar</a>
													<a class="dropdown-item" :href="'./?view=cursos-evidencias&menu=cursos-evidencias&id=' + c.ID">Ver evidencias</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_curso(c.ID)">Eliminar</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float:right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<div class="ml-2 my-auto">Ver</div>
									<div class="mr-6 my-auto ml-3">
										<select @change="cambiar_cantidad_registros"
												class="form-control form-control-sm form-control-solid mr-3"
												v-model="cantidad_registros_elegida"
												data-toggle="tooltip" data-placement="top"
												data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
									<a @click="mover_pagina(1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> anterior
									</a>
									<span class="text-muted ml-20 mr-20 mt-3">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
									<a @click="mover_pagina(pagina_actual+1)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
										siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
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
<?= $_REQUEST['id_curso'] ? '<script>var id_curso = '.$_REQUEST['id_curso'].'</script>' : '<script>var id_curso = null </script>'?>;
<style>
	#modal-proyectos .modal-dialog {
		width: 90%;
		max-width: 1000px;
	}

	#modal-proyectos .modal-content {
		max-width: 100%;
		height: 110%;
	}

	#modal-proyectos .list {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(300px, 2fr));
	}
	#modal-proyectos .modal-body ul li {
		max-width: 95%;
	}
</style>

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Reporte directorio</h5>
		</div>
		<!--end::Info-->
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-15 px-15 pt-md-15 px-md-18 row">
					<div class="col-12 col-md-6">
						<h5 class="card-title" style="color:#3699FF">Categorías</h5>
						<p v-for="categoria in categorias" @click="getProyectos('categoria_n1', `${categoria.ID}`)">
							<strong v-if="!categoria.NOMBRE_CATEGORIA_N1">Sin categoría:</strong>
							<strong v-else>{{categoria.NOMBRE_CATEGORIA_N1}}:</strong>
							&nbsp;
							<span class="badge badge-pill badge-secondary">{{categoria.CANTIDAD}}</span>
						</p>
						<br>
						<br>

						<h5 class="card-title" style="color:#3699FF">Subcategorías</h5>
						<p v-for="subcategoria in subcategorias" @click="getProyectos('categoria_n2', `${subcategoria.ID}`)">
							<strong v-if="!subcategoria.NOMBRE_CATEGORIA_N2">Sin subcategoría:</strong>
							<strong v-else>{{subcategoria.NOMBRE_CATEGORIA_N2}}:</strong>
							&nbsp;
							<span class="badge badge-pill badge-secondary">{{subcategoria.CANTIDAD}}</span>
						</p>
						<br>
						<br>
					</div>
					<div class="col-12 col-md-6">
						<h5 class="card-title" style="color:#3699FF">Ubicaciones N1</h5>
						<p v-for="ubicacion in ubicaciones_n1" @click="getProyectos('ubicacion_n1', `${ubicacion.ID}`)">
							<strong v-if="!ubicacion.NOMBRE_UBICACION_N1">Sin ubicación:</strong>
							<strong v-else>{{ubicacion.NOMBRE_UBICACION_N1}}:</strong>
							&nbsp;
							<span class="badge badge-pill badge-secondary">{{ubicacion.CANTIDAD}}</span>
						</p>
						<br>
						<br>

						<h5 class="card-title" style="color:#3699FF">Ubicaciones N2</h5>
						<p v-for="ubicacion in ubicaciones_n2" @click="getProyectos('ubicacion_n2', `${ubicacion.ID}`)">
							<strong v-if="!ubicacion.NOMBRE_UBICACION_N2">Sin ubicación:</strong>
							<strong v-else>{{ubicacion.NOMBRE_UBICACION_N2}}:</strong>
							&nbsp;
							<span class="badge badge-pill badge-secondary">{{ubicacion.CANTIDAD}}</span>
						</p>
						<br>
						<br>
					</div>
				</div>
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->

	<div class="modal" tabindex="-1" role="dialog" id="modal-proyectos">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Proyectos asociados</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<ul v-if="proyectos.length > 0" class="list">
					<li v-for="proyecto in proyectos">{{proyecto}}</li>
				</ul>
				<p v-else>
					No hay proyectos
				</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
			</div>
			</div>
		</div>
	</div>
</div>
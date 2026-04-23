<style>
	#datatable-categorias {
		cursor: pointer;
	}
</style>
<!--begin::Page Vendors Styles(used by this page)-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Inventario > Categorías</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<div id="kt_subheader_search" class="d-flex align-items-center">
					<span id="kt_subheader_total" class="text-dark-50 font-weight-bold">Administra las categorías para tus productos</span>
				</div>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<div class="dropdown dropdown-inline ml-2">
				<a class="btn btn-primary font-weight-bold btn-sm mr-3" data-toggle="tooltip" title="Agregar categoría" href="./?view=inventario-categoria&menu=inventario-categorias">
					<i class="far fa-plus-square"></i>
					Agregar categoría
				</a>
				</div>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<div id="clevercloud-loading">
				<img src="assets/images/clevercloud-loader.gif">
			</div>
			<!--begin::Container-->
			<div class="container" v-cloak>
				<!--begin::Card-->
				<div class="card card-custom">
					<div class="card-body pt-md-15 px-md-18">
						<div class="card card-custom px-3 py-5" style="display: none; width: 100%" id="acciones-en-lote">
							<label><b>Acciones en lote:&nbsp;&nbsp;&nbsp;</b></label>
							<a class="btn btn-light-primary btn-sm mr-2" type="button" @click="borrar_en_lote">
								Eliminar
							</a>
						</div>
						<br>
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-categorias">
							<thead>
								<tr>
									<th></th>
									<th>ID</th>
									<th>Categoría</th>
									<th>Cantidad de productos</th>
								</tr>
							</thead>
						</table>
						<!--end: Datatable-->
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
		<div class="modal fade" id="modal-nueva-categoria" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nueva-categoria-label" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modal-nueva-categoria-label">Agregar / Editar categoría</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Categoría</label>
							<div class="col-9">
								<input  v-model="categoria" class="form-control form-control-lg form-control-solid" type="text">
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-categoria" v-on:click="eliminar_categoria(null)" v-if="id_categoria != ''">
                            <i class="fas fa-trash"></i>
                        </a>
						<button type="button" class="btn grey btn-secondary" @click="limpiar_campos()" data-dismiss="modal">Cancelar</button>
						<button type="button" class="btn btn-primary" @click="guardar_categoria()">
							Guardar
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
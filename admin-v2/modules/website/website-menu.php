<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Menú</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<div id="kt_subheader_search" class="d-flex align-items-center">

				</div>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a>
				<a @click="show_modal_nuevo_menu('insertar')" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nueva menu">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-menu">
									<thead>
										<tr>
											<th>ID</th>
											<th>IMAGEN</th>
											<th>NOMBRE</th>
											<th>DESCRIPCION</th>
											<th>PRECIO</th>
											<th>ESTATUS</th>
											<th></th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>
							<!--end::Row-->
						</div>
						<!--end::Tab-->
					</div>
				</form>
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-nuevo-menu" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-menu-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-menu-label">Agregar / Editar menu</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Estatus: </label>
						<div class="col-9">
							<span class="switch switch-primary">
								<label>
									<input v-model="menu_a_editar.STATUS" type="checkbox" checked="checked" name="select"/>
									<span></span>
								</label>
							</span>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-left">Imagen</label>
						<div class="col-9">
							<div class="image-input image-input-outline" v-bind:class="[!imagen ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
								<div class="image-input-wrapper" id="image-wrapper"></div>
								<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
									<i class="fa fa-pen icon-sm text-muted"></i>
									<input type="file" name="imagen" accept=".png, .jpg, .jpeg">
									<input type="hidden" name="imagen_remove">
								</label>
								<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
									<i class="ki ki-bold-close icon-xs text-muted"></i>
								</span>
								<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
									<i class="ki ki-bold-close icon-xs text-muted"></i>
								</span>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="menu_a_editar.NOMBRE" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripcion: </label>
						<div class="col-9">
							<div class="input-group">
								<textarea class="form-control" v-model="menu_a_editar.DESCRIPCION" rows="3"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Precio: </label>
						<div class="col-9">
							<div class="input-group">
							<input v-model="menu_a_editar.PRECIO" @keyup="menu_a_editar.PRECIO = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-moneda" >
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Categoria: </label>
						<div class="col-9">
							<div class="input-group">
								<select v-model="menu_a_editar.CATEGORIA" class="form-control">
									<option v-for="categoria in categorias" :value="categoria.ID">{{categoria.NOMBRE}}</option>
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_menu()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!--end::Modal-->
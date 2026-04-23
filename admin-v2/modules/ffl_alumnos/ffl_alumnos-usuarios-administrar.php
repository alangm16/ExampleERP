<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex justify-content-between align-items-end">
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h5 class="text-dark font-weight-bold mr-3">Buscar usuario</h5>
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" class="form-control" id="custom-search-input">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<div id="custom-total-container">
					<h5 id="total-usuarios" class="ml-5 text-dark-50 font-weight-bold"></h5>
				</div>
			</div>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
		<a href="./?view=webinars-usuarios-conf-usuario&menu=webinars-usuarios-conf-usuario"
				data-toggle="tooltip" data-placement="top"
				data-original-title="Clic para crear nuevo usuario"
				class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base"
				contenteditable="false" style="cursor: pointer;">
				Nuevo usuario
			</a>
		</div>
		<!--end::Toolbar-->
	</div>
</div>

<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pb-0">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-usuarios">
							<thead>
								<tr>
									<th>Nombre</th>
									<th>Email</th>
									<th>Teléfono</th>
									<th>Fecha de Creación</th>
									<th>Opciones</th>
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
	</div>
</div>

<!-- INICIA: Modal para editar e insertar contraseñas -->
<div id="vue-modal-editar-pssw" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Editar contraseña</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label>Usuario/correo electrónico <span class="text-danger">*</span></label>
					<input v-model="obj_perfil.email" type="text" placeholder="Correo electrónico del usuario" class="form-control">
				</div>
				<div class="form-group">
					<label>Contraseña <span class="text-danger">*</span></label>
					<div class="input-group">
						<input :type="showPassword ? 'text' : 'password'" v-model="obj_perfil.new_password" placeholder="Escribe una contraseña válida" class="form-control">
						<div class="input-group-append">
							<button class="btn btn-outline-secondary" type="button" @click="togglePasswordVisibility()">
								<i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
							</button>
						</div>
					</div>
				</div>
				<div class="form-group">
					<label>Confirmar Contraseña <span class="text-danger">*</span></label>
					<div class="input-group">
						<input :type="showConfirmPassword ? 'text' : 'password'" v-model="obj_perfil.confirm_password" placeholder="Confirma la contraseña" class="form-control">
						<div class="input-group-append">
							<button class="btn btn-outline-secondary" type="button" @click="toggleConfirmPasswordVisibility()">
								<i :class="showConfirmPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
							</button>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
					<button @click="guardarContraseña()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar contraseñas -->
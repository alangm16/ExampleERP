<div class="content d-flex flex-column flex-column-fluid" id="vue-content" >
	<div v-cloak> 
		<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Usuarios del cliente
					</h5>
					<!--end::Title-->
					<!--begin::Separator-->
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<!--end::Separator-->
					<!--begin::Search Form-->
					<div class="d-flex align-items-center" id="kt_subheader_search">
						<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{cliente}}</span>
					</div>
					<!--end::Search Form-->
				</div>
				<!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            <!--begin::Actions-->
            	<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<span>
						<button type="button" class="btn btn-primary font-weight-bold btn-sm agregar-usuario" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo usuario" >
							Nuevo usuario
						</button>
					</span>
				</div>
				<!--end::Dropdown-->
            <!--end::Actions-->
            </div>
			<!--end::Toolbar-->

			</div>
		</div>
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container-fluid">
				<!--begin::Card-->
				<div class="card card-custom">
					<!--begin::Card header-->
					<div class="card-header card-header-tabs-line nav-tabs-line-3x">
						<!--begin::Toolbar-->
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
								<!--begin::Item-->
								<li class="nav-item mr-3">
									<a class="nav-link" href="?view=vindgroup-editar-cliente&menu=vindgroup-clientes&id=<?php echo $_REQUEST['id'] ?>">
										<span class="nav-icon">
											<i class="far fa-id-card"></i>
										</span>
										<span class="nav-text font-size-lg">Datos Generales</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link active" href="#">
										<span class="nav-icon">
											<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="nav-text font-size-lg">Usuarios</span>
									</a>
								</li>
								<!--end::Item-->
							</ul>
						</div>
						<!--end::Toolbar-->
					</div>
					<!--end::Card header-->
					<!--begin::Card body-->
					<div class="card-body">

	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-6 pb-0">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-usuarios">
							<thead>
								<tr>
									<th>ID</th>
									<th>Nombre</th>
									<th>Apellidos</th>
									<th>Puesto</th>
									<th>E-mail</th>
									<th>Teléfono</th>
									<th>Acciones</th>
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

	<!-- Modal-->
	<div class="modal fade" id="modal-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-usuario-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-usuario-label">Agregar usuario</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtNombre" v-model="usuario_a_agregar.NOMBRE" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Apellidos</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtAp" v-model="usuario_a_agregar.APELLIDOS" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Puesto</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtPuesto" v-model="usuario_a_agregar.PUESTO" class="form-control" type="text">
								</div>		
							</div>
						</div>						
						<div class="form-group row">
							<label class="col-3 col-form-label">E-mail</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtE-mail" v-model="usuario_a_agregar.EMAIL" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Teléfono</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtTel" v-model="usuario_a_agregar.TELEFONO" class="form-control" type="text">
								</div>		
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_usuario()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>

					</div>
					<!--begin::Card body-->
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
	</div>
</div>

<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>; 
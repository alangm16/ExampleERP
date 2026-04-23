<?= $_REQUEST['id_tab'] ? '<script>var id_tab = ' . $_REQUEST['id_tab'] . '</script>' : '<script>var id_tab = 2; </script>' ?>

<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content">
	<div class="subheader py-2 py-lg-2 subheader-solid" id="kt_subheader">
		<div class="container-fluid align-items-center d-flex bd-highlight flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center  flex-wrap mr-2">
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
				</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<!--begin::Search-->
				<div class="input-group input-group-sm bd-highlight input-group-solid max-w-175px mr-2">
					<input id="searchOuter" type="text" v-model="buscar" @keyup.Enter="buscar_filtro" class="form-control pl-4" placeholder="Buscar activos" />
					<div class="input-group-append">
						<span class="input-group-text">
							<span class="svg-icon svg-icon-md">
								<!--begin::Svg Icon | path:assets/media/svg/icons/General/Search.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<rect x="0" y="0" width="24" height="24" />
										<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
										<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero" />
									</g>
								</svg>
								<!--end::Svg Icon-->
							</span>
						</span>
					</div>
				</div>
				<!--end::Search-->
			</div>
			<!--begin::Categorias-->
			<div class=" bd-highlight max-w-175px">
				<select class="form-control form-control-sm datatable-input" v-model="op_categoria" id="op_categoria" style="width: 100%"> -->
					<!-- <option :value = "{selected: ''}">-- Cualquier categoría --</option> -->
					<option v-for="cat in categoria" :value="cat">
						{{cat}}
					</option>
				</select>


			</div>

			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200">
			</div>

			<div class=" bd-highlight ">
				<select class="form-control" v-model="prueba" id="op_empresa" style="width: 100%"> -->
					<option value=" ">-- Mostrar todo --</option>
					<option v-for="emp in empresas" v-bind:value="emp.ID">
						{{emp.NOMBRE}}
					</option>
				</select>
			</div>
			<!--end::Categorias-->

			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex ml-auto p-2 bd-highlight align-items-center">
				<!--begin::Actions-->
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<a @click="show_modal_nuevo_activo('insertar', 0)" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo activo">
						<i class="icon text-dark-50 far fa-plus-square"></i> Nuevo activo
					</a>
				</div>
				<!--end::Dropdown-->
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container-fluid" v-cloak>
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x" style="padding: 1rem 1.5rem;">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--end::Item-->
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							<li class="nav-item mr-3">
								<a class="nav-link">
									<span class="nav-text font-size-lg">Mostrar:</span>
								</a>
							</li>
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" v-bind:class="[id_tab === 1 ? 'active' : '']" href="?view=pearo-empresa-activos&menu=pearo-empresas&id_tab=1">
									<span class="nav-text font-size-lg">Todos</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" v-bind:class="[id_tab === 2 ? 'active' : '']" href="?view=pearo-empresa-activos&menu=pearo-empresas&id_tab=2">
									<span class="nav-text font-size-lg">Asignados</span>
								</a>
							</li>

							<li class="nav-item mr-3">
								<a class="nav-link" v-bind:class="[id_tab === 3 ? 'active' : '']" href="?view=pearo-empresa-activos&menu=pearo-empresas&id_tab=3">
									<span class="nav-text font-size-lg">Sin asignar</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card-->
				<!-- <div class="card card-custom">
				<div class="card-body pt-md-0 px-md-0 pb-0">
					<div class="mb-7" style="margin: 1rem;">
						<div class="row align-items-center">
							<div class="col-lg-10 col-xl-12">
								<div class="row align-items-center">
									<div class="col-md-7 my-2 my-md-0" style="margin-left: 10px; max-width: 35%;">
										<div class="input-icon">
											<input type="text" v-model="buscar"class="form-control" @keyup.Enter="buscar_filtro" 
											placeholder="Buscar activos" id="kt_datatable_search_query_2" />
											<span>
												<i class="flaticon2-search-1 text-muted"></i>
											</span>
										</div>
									</div>
									<div class="col-md-4 my-2 my-md-0 px-0" style="max-width: 20%;">
										<div class="d-flex align-items-center">
										<select class="form-control datatable-input" v-model="op_categoria" id="op_categoria" style="width: 100%">
											
											<option v-for="cat in categoria" :value="cat">
												{{cat}}
											</option>
										</select>
										</div>
									</div>
									<button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros" style="margin: 5px 10px; height: 20px; padding: inherit;">
										<span>
											<i class="la la-close"></i>
											<span>Borrar los filtros</span>
										</span>
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div> -->
				<!--begin::Card-->
				<div class="card card-custom">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-activos">
							<thead>
								<tr>
									<th>Nombre</th>
									<th v-if="id_tab=='1'">Fecha de adquisición</th>
									<th>Categoría</th>
									<th>Número de serie</th>
									<th v-if="id_tab=='2'">Empleado</th>
									<th v-if="id_tab=='2'">Fecha de asignación</th>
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
		<!-- Modal-->
		<div class="modal fade" id="modal-nuevo-activo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-activo-label" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modal-nuevo-activo-label">Agregar / Editar Activo</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-3 col-form-label">No. Serie: </label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="activo_a_editar.NUMERO_SERIE" class="form-control" type="text">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre: </label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="activo_a_editar.NOMBRE" class="form-control" type="text">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Categoria: </label>
							<div class="col-9">
								<div class="input-group">
									<select v-model="activo_a_editar.CATEGORIA" class="form-control">
										<option disabled value="">Seleccione un elemento</option>
										<option v-for="cat in categoria">{{cat}}</option>
									</select>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de adquisición: </label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="activo_a_editar.FECHA_ADQUISICION" class="form-control" type="date">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Empresa: </label>
							<div class="col-9">
								<div class="input-group">
									<select class="form-control" style="width: 100%" v-model="activo_a_editar.ID_EMPRESA"> 
										<option value=" ">-- Mostrar todo --</option>
										<option v-for="emp in empresas" v-bind:value="emp.ID" >
											{{emp.NOMBRE}}
										</option>
									</select>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="guardar_activo()">
							<i class="icon text-dark-50 fas fa-save"></i> Guardar
						</button>
					</div>
				</div>
			</div>
		</div>
		<!--Modal-->
		<!-- Modal-->
		<div class="modal fade" id="modal-devolver-activo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-devolver-activo-label" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modal-devolver-activo-label">Devolver Activo</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-3 col-form-label">Observaciones: </label>
							<div class="col-9">
								<div class="input-group">
									<textarea v-model="activo_a_devolver.OBSERVACIONES" class="form-control" rows="5"></textarea>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de devolución: </label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.trim="activo_a_devolver.FECHA_DEVOLUCION" class="form-control" type="datetime-local">
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-primary" v-on:click="aceptar_devolver_activo()">
							Aceptar y devolver
						</button>
					</div>
				</div>
			</div>
		</div>
		<!--Modal-->
		<!-- Modal-->
		<div class="modal fade" id="modal-asignar-activo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-asignar-activo-label" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modal-asignar-activo-label">Asignar Activo</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-3 col-form-label">Empleado: </label>
							<div class="col-9">
								<div class="input-group">
									<select v-model="activo_a_asignar.EMPLEADO" class="form-control">
										<option disabled value="">Seleccione un empleado</option>
										<option v-for="emp in empleados" :value="emp.ID">{{emp.NOMBRE}}</option>
									</select>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de asignación: </label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.trim="activo_a_asignar.FECHA_ASIGNACION" class="form-control" type="datetime-local">
								</div>
							</div>
						</div>
						<!-- <div class="form-group row">
						<label class="col-3 col-form-label">Fecha de devolución (opcional): </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="activo_a_asignar.FECHA_DEVOLUCION" class="form-control" type="datetime-local">
							</div>
						</div>
					</div> -->
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-primary" v-on:click="aceptar_asignar_activo()">
							Aceptar y asignar
						</button>
					</div>
				</div>
			</div>
		</div>
		<!--Modal-->
	</div>
</div>
<?= $_REQUEST['id_empresa'] ? '<script>var id_empresa = ' . $_REQUEST['id_empresa'] . '</script>' : '<script>var id_empresa = null </script>' ?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<h5 id="vistaNombre" v-if="vistaNuevoActivo" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
				</h5>
				<h5 id="vistaNombre" v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Activos Disponibles
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
                <!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<a v-bind:href="'./?view=pearo-crear-empresa&menu=pearo-crear-empleado&id_empresa='+
					id_empresa" class="text-dark-50 font-weight-bold"id="kt_subheader_total">{{ empresa }}</a>
				</div>
				<!-- <span class="switch switch-primary switch-sm ml-5"><label><input @change="empresa_activa()" v-model="activo" type="checkbox" dname="select"> <span></span></label></span> -->
				<!--end::Search Form-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search-->
				<div class="input-group input-group-sm input-group-solid max-w-175px">
				<input id="searchOuter" type="text" class="form-control pl-4" placeholder="Buscar" />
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
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<!--<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a>-->
				<a @click="show_modal_nuevo_activo('insertar', '<?php echo($_REQUEST['id_empleado'])?>')" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo activo">
					<i class="icon text-dark-50 far fa-plus-square"></i> Asignar activo
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a href="?view=pearo-crear-empleado&menu=pearo-crear-empleado&id_empleado=<?php echo($_REQUEST['id_empleado'])?>" class="nav-link">
									<span class="nav-icon">
										<i class="flaticon-edit-1"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a href="?view=pearo-empleados-documentos&menu=pearo-crear-empleado&id_empleado=<?php echo($_REQUEST['id_empleado'])?>" class="nav-link">
									<span class="nav-icon">
										<i class="fas fa-list"></i>
									</span>
									<span class="nav-text font-size-lg">Documentos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a href="?view=pearo-empleados-activos-asignados&menu=pearo-crear-empleado&id_empleado=<?php echo($_REQUEST['id_empleado'])?>" class="nav-link active" data-toggle="tab">
									<span class="nav-icon">
										<i class="fas fa-list"></i>
									</span>
									<span class="nav-text font-size-lg">Activos Asignados</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales123312423523" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-activos">
									<thead>
										<tr>
											<th>No. serie</th>
											<th>Descripción</th>
											<th>Categoria</th>
											<th>Fecha de asignación</th>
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
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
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
						<label class="col-3 col-form-label">Descripción: </label>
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
						<label class="col-3 col-form-label">Fecha de asignación: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.trim="activo_a_editar.FECHA_ASIGNACION" class="form-control" type="date">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
                     Cancelar
                    </button>
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="guardar_activo()">
						Guardar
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
</div>

<?= $_REQUEST['id_empleado'] ? '<script>var id_empleado = '.$_REQUEST['id_empleado'].'</script>' : '<script>var id_empleado = null </script>'?>; 
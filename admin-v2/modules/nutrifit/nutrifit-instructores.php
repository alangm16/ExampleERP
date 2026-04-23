<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<div id="vue-content">
	<div class="subheader py-2 py-lg-2 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
				</h5>
				<!--end::Title-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
					<!--begin::Dropdown-->
				  <div class="dropdown dropdown-inline ml-2">
					  <span>
						  <button type="button" class="btn btn-primary font-weight-bold btn-sm agregar-instructor" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo instructor" >
							  Nuevo instructor
						  </button>
					  </span>
				  </div>
					<!--end::Dropdown-->
				<!--end::Actions-->
				</div>
				<!--end::Dropdown-->
      </div>
			<!--end::Toolbar-->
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
                  <a class="nav-link active" data-toggle="tab" href="#anuncio_datos_generales">
                    <span class="nav-text font-size-lg">Lista de personal</span>
                  </a>
                </li>
                <li class="nav-item mr-3">
                  <a class="nav-link disabled" data-toggle="tab" href="#anuncio_datos_generales">
                    <span class="nav-text font-size-lg">Gestión horarios</span>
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

            <div class="row">
              <div class="col-xl-12">
                <!--begin::Row-->
                <!--begin::Entry-->
                <div class="d-flex flex-column-fluid">
                <!--begin::Container-->
                <div class="container-fluid" v-cloak> 
                <!--begin: Datatable-->
                      <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-instructores" width="100%">
                        <thead class="text-center">
                          <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Foto</th>
                            <th>Información</th>
                            <th>Fecha de registro</th>
                            <th>Configuración</th>
                          </tr>
                        </thead>
                      </table>
                      <!--end: Datatable-->
                </div>
                <!--end::Row-->
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--begin::Card body-->
        </div>
        <!--end::Card-->
      </div>
      <!--end::Container-->
    </div>
	</div>

  	<!-- Modal-->
	<div class="modal fade" id="modal-nuevo-instructor" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-instructor-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-instructor-label">Agregar instructor</h5>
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
									<input id="txtNombre" v-model="instructor.NOMBRE" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Email</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtEmail" v-model="instructor.EMAIL" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<!--begin:: FOTO-->
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Foto</label>
							<div class="col-9">
								<div class="image-input image-input-outline" v-bind:class="[ editarUsuario || !foto_instructor ? 'image-input-empty':'' ]" id="foto_instructor" style="background-image: url(assets/media/clever/no-image.png)">
									<div class="image-input-wrapper" id="image-wrapper-foto-instructor"></div>
									<label @click="button_quitar_foto_instructor = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
										<i class="fa fa-pen icon-sm text-muted"></i>
										<input type="file" name="foto_instructor" accept=".png, .jpg, .jpeg">
										<input type="hidden" name="imagen_remove">
									</label>
									<span @click="button_quitar_foto_instructor = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
										<i class="ki ki-bold-close icon-xs text-muted"></i>
									</span>
									<span @click="button_quitar_foto_instructor = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
										<i class="ki ki-bold-close icon-xs text-muted"></i>
									</span>
								</div>
							</div>
						</div>
						<!--end::FOTO-->
						<div class="form-group row">
							<label class="col-3 col-form-label">Información</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtInfo" v-model="instructor.INFORMACION" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Costo por cita</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtInfo" v-model="instructor.COSTO_CITA" class="form-control" type="text">
								</div>		
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_instructor()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
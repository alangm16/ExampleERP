<style>
 .dtr-data
 {
    max-width: 60vw !important;
    overflow-wrap: break-word !important;
 }
</style>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Inversionistas</h5>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="./?view=crowfounding-editar-inversionista&menu=crowfounding-editar-inversionista"  class="btn btn-success btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo inversionista">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container" v-cloak> 
				<!--begin::Card-->

				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" :href="'./?view=crowfounding-inversionistas&menu=crowfounding-inversionistas'">
									<span class="nav-icon">
										<i class="fa fa-users"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#datatable-usuarios-detalles">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Detalles Inversionistas</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>

				<div class="card card-custom d-block w-100" style="max-width:100%! important;">
					<div class="card-header flex-wrap border-0 pt-6 pb-0 d-block w-100" >
						<div class="card-body d-block w-100">
							<!--begin: Datatable-->
							<table class="table table-separate table-hover table-head-custom table-checkable d-block w-100" id="datatable-usuarios-detalles">
								<thead>
									<tr>
										<th>Nombre</th>
                                        <th>Apellidos</th>
										<th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Género</th>
                                        <th>Fecha Nacimiento</th>
                                        <th>Estado Nacimiento</th>
                                        <th>Nacionalidad</th>
										<th>CURP</th>
                                        <th>Pasaporte</th>
                                        <th>RFC</th>
                                        <th>Inversión</th>
                                        <th>Representante legal</th>
                                        <th>Propietario</th>
                                        <th>Domicilio</th>
                                        <th>Etapa</th>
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

<!-- Modal -->
<div class="modal fade " id="visorArchivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="min-height: 500px;">
    <div class="modal-content"  style="min-height: 500px;">
      <div class="modal-header">
        <h5 class="modal-title" id="visorArchivosTitle" style="color:rgb(55,0,0)">Pasaporte de: </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="bodyModal">
        <object id="pdfViewer" data="#" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">
			<p> <a href="#">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p>
		</object>
	 </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
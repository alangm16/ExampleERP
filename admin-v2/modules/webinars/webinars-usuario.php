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
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Alumnos:</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<div id="kt_subheader_search" class="d-flex align-items-center">
					<span id="kt_subheader_total" class="text-dark-50 font-weight-bold">{{nombre}} - {{fechas}} - {{hora}}</span>
				</div>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="?view=webinars-inscripcion&menu=webinars-inscripcion&id_curso=<?php echo $_REQUEST['id_curso']; ?>"   class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Inscribir usuario">
					<i class="fas fa-user-plus"></i>
				</a>
				<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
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
				<!--begin::Card header-->
			
				<!--end::Card header-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Filtros-->
								<label for="">Filtros</label>
								<div class="row align-items-center mb-3">
									
									<div class="col-xl-2 col-lg-4 col-6 my-lg-0 my-2 px-2" >
										<div class="d-flex align-items-center">
										<select class="form-control" v-model="sel_filtros_status" id="sel_filtros_status" style="width: 100%">
											<!--<option :value = "{selected: ''}">-- cualquier editorial --</option>-->
											<option v-for="filtro in filtros_status" :value="filtro">{{filtro}}</option>
										</select>
										</div>
									</div>
									<div  v-if="sel_filtros_status !== ''">
										<button class="btn btn-secondary btn-secondary--icon mx-2" @click="sel_filtros_status = ''">
											<span>
												<i class="la la-close"></i>
												<span>Borrar filtros</span>
											</span>
										</button>
									</div>
								</div>
								<!--end: Filtros-->
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-usuarios">
									<thead>
										<tr>
											<th>Nombre</th>
											<th>Correo</th>
											<!--<th>Teléfono</th>-->
											<!--<th>Fecha de nacimiento</th>-->
											<th>Estatus</th>
											<th>Tipo de pago</th>
											<th>Cupón</th>
											<th>Descuento</th>
											<th>Monto de pago</th>
											<!-- <th>Monto de pago con descuento</th> -->
											<th>ID de Pago</th>
											<th>Whatsapp</th>
											<th>Lugar de inscripción</th>
											<th>Modalidad de asistencia</th>
											<th>Fecha y hora del pago</th>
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
	
</div>

<?= $_REQUEST['id_curso'] ? '<script>var id_curso = '.$_REQUEST['id_curso'].'</script>' : '<script>var id_curso = null </script>'?>; 
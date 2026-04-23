<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Caracteristicas adicionales</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
			<!--begin::Dropdown-->
            	<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar">
            		<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            			<i class="fas fa-download"></i>
            		</button>
            		<div class="dropdown-menu dropdown-menu-sm">
            			<ul class="navi">
            				<li class="navi-item">
            					<a href="#" id="export_pdf" class="navi-link">
            						<span class="navi-icon">
            							<i class="far fa-file-pdf"></i>
            						</span>
            						<span class="navi-text">PDF</span>
            					</a>
            				</li>
            			</ul>
            		</div>
            	</div>
            	<!--end::Dropdown-->
				<a @click="show_modal_nueva_caracteristica('insertar')" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nueva vista">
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
				<!--begin::Card header-->
			
				<!--end::Card header-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-caracteristicas">
									<thead>
										<tr>
                                        <th>Caracteristica</th>
									<th>Descripción</th>
									<th>Categoría</th>
									<th>Acciones</th>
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
	<div class="modal fade" id="modal-nueva-caracteristica" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-caracteristica-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-caracteristica-label">Agregar / Editar vista</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                <div class="form-group row">
						<label class="col-3 col-form-label">Caracteristica: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="caracteristica_a_editar.CARACTERISTICA"  class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción: </label>
						<div class="col-9">
							<div class="input-group">
								<input  class="form-control" v-model="caracteristica_a_editar.DESCRIPCION" type="text">
							</div>							
						</div>
					</div>
					<div v-if="!allCategorias" class="form-group row">
						<label class="col-3 col-form-label">Categoria: </label>
						<div class="col-9">
							<div class="input-group">
								<select  class="form-control form-control-lg form-control-solid" v-model="nombreCaracteristica">
									<option value="">Seleccione una categoria</option>
									<option v-for="car in categoria" :value=car.ID>{{car.CATEGORIA}}</option>
								</select>
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label"></label>
						<div class="col-9 d-flex align-items-center">
							<div class="form-check">
								<input v-model="allCategorias" class="form-check-input" style="width:1.2em; height:1.2em;" type="checkbox" id="mostrar-en-todas-las-categorias">
      							<label class="form-check-label ml-2" style="margin-top:3px" for="mostrar-en-todas-las-categorias">Mostrar en todas las categorías</label>
							</div>							
						</div>
					</div>
					
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="btn_guardar_caracteristica_modal()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
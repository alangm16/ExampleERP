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
					<!--begin::Search-->
					<div class="input-group input-group-sm input-group-solid mt-2 mb-2 mr-4 max-w-175px">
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
				<div class="input-group input-group-sm input-group-solid max-w-175px">
				<select class="form-control"  v-model="prueba" id="op_empresa">
						<option value=" ">-- Mostrar todo --</option>
							<option v-for="emp in empresas" v-bind:value="emp.ID">
							{{emp.NOMBRE}}
						</option>
					</select>		
				</div>
				</div>
				<!--end::Details-->
				<!--begin::Toolbar-->
				<div class="d-flex align-items-center">
				<!--begin::Actions-->
					<!--begin::Dropdown-->
					<div class="dropdown dropdown-inline ml-2">
						<a href="#" id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
							<i class="icon fas fa-download text-dark-50"></i> Descargar Excel
						</a>
					</div>
					<!--end::Dropdown-->
				<!--end::Actions-->
				</div>
				<!--end::Dropdown-->
            <!--end::Actions-->
            </div>
			<!--end::Toolbar-->
        </div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-empleados" width="100%">
							<thead class="text-center">
								<tr>
									<th>ID</th>
									<th>Nombre</th>
									<th>Permisos</th>
									<th>Email</th>
									<th>Telefono</th>
									<th>Fecha de nacimiento</th>
									<th>País</th>
									<th>Dirección</th>	
									<th></th>							
									<th>Acciones</th>
								</tr>
							</thead>
						</table>
						<!--end: Datatable-->
					</div>			
				<!--end::Card-->
			</div>
	</div>
	<div class="modal fade" id="modal-new-hire" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-new-hire-label" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-new-hire-label">New hire packet</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="row">
							<h2>Mensaje de bienvenida</h2>
						</div>
						<div class="col-15">
							<textarea class="editor" id="txtarea" name="txtarea" v-model="msnjeBnven"></textarea>
						</div>
						<div class="form-group row" style="margin-bottom: 4px">
							<h2>Documentos requeridos</h2>
							<div class="col-9">
								<div >
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="vitae" v-model="documentos.vitae"/>
											<span style="margin-right:15px;"></span>
											Curriculum Vitae
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg" >
											<input type="checkbox" id="ine" v-model="documentos.ine"/>
											<span style="margin-right:15px;"></span>
											INE
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="nss" v-model="documentos.nss"/>
											<span style="margin-right:15px;"></span>
											NSS
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="infonavit" v-model="documentos.infonavit"/>
											<span style="margin-right:15px;"></span>
											INFONAVIT
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="curp" v-model="documentos.curp"/>
											<span style="margin-right:15px;"></span>
											CURP
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="rfc" v-model="documentos.rfc"/>
											<span style="margin-right:15px;"></span>
											RFC
										</label>
									</div>
									<div class="form-group" style="margin-bottom:4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="anteced" v-model="documentos.anteced"/>
											<span style="margin-right:15px;"></span>
											COMPROBACION DE ANTECEDENTES
										</label>
									</div>
								</div>		
							</div>
						</div>
						<div class="col-15">
							<h2>Actividades por hacer</h2>
								<div class="col-15">
									<textarea class="editor" id="txtarea2" name="txtarea2" v-model="actividades"></textarea>
								</div>		
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_hire()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>

</div>


<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Usuarios</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
			    <div class="ml-5" style="width: 245px;">
			    	<div class="input-group input-group-sm">
			    		<input type="search" class="form-control" id="customSearch" placeholder="Buscar aquí">
			    		<div class="input-group-append">
			    			<span class="input-group-text">
			    				<i class="la la-search"></i>
			    			</span>
			    		</div>
			    	</div>
			    </div>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--
				<button class="btn btn-success btn-sm" id="btn-descargar-estadisticas">
            <i class="fa fa-file-excel"></i>
            Descargar todo (Excel)
         </button>
-->
					<button class="btn btn-primary btn-sm ml-2" id="btn-exportar-usuarios">
						  <i class="fa fa-download"></i>
								Exportar Usuarios Verificados (Excel)
					</button>

					<button type="button" class="btn btn-primary btn-sm ml-2" id="btn-generar-recomendaciones">
							<i class="fas fa-sync"></i> Generar Lista de Recomendaciones
					</button>

					<button class="btn btn-primary btn-sm ml-2" id="btn-enviar-recomendaciones">
							<i class="fa fa-paper-plane"></i> Enviar Recomendaciones
					</button>
				<!--begin::Actions-->
				<!--a href="./?view=cursos-usuarios-conf-usuario&menu=cursos-usuarios-conf-usuario"  class="btn btn-success btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo usuario">
					<i class="far fa-plus-square"></i>
				</a-->
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
		<div class="d-flex flex-column-fluid">
			<!--begin::Container al agregarle fluid se hace el container al 100%-->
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
										<th>Email</th>
                                        <th>No. Articulos</th>
                                        <th>Miembro Desde...</th>
																				<th>Estadísticas</th>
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
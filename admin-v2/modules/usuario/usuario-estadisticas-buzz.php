<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Estadísticas</h5>
		</div>
		<!--end::Info-->
 
	</div>
</div>
<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom gutter-b">
				<div class="card-header flex-wrap border-0">
					<div class="card-body">
						<h3>Número total de usuarios: {{estadisticas.totalUsuarios}}</h3>
						<h4>Vistas totales a perfiles: {{estadisticas.vistasTotales}}</h4>
					</div>			
				</div>
			</div>
			<!--end::Card-->
			<div class="row justify-content-center">
				<div class="col-md-6">
					<div class="card card-custom gutter-b">
						<div class="card-header h-auto">
							<div class="card-title">
								<h3 class="card-label">Usuarios nuevos en el último mes</h3>
							</div>
						</div>
						<div class="card-body">
							<div id="chart_usuarios_nuevos"></div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card card-custom gutter-b">
						<div class="card-header h-auto">
							<div class="card-title">
								<h3 class="card-label">Usuarios activos (última semana)</h3>
							</div>
						</div>
						<div class="card-body">
							<div id="chart_usuarios_activos"></div>
						</div>
					</div>
				</div>
			</div>

			<div class="row justify-content-center">
				<!-- <div class="col-md-6">
					<div class="card card-custom gutter-b">
						<div class="card-header h-auto">
							<div class="card-title">
								<h3 class="card-label">Tipo de plan de los usuarios</h3>
							</div>
						</div>
						<div class="card-body">
							<div id="chart_usuarios_plan"></div>
						</div>
					</div>
				</div> -->
				<div class="col-md-6">
					<div class="card card-custom gutter-b">
						<div class="card-header h-auto">
							<div class="card-title">
								<h3 class="card-label">Perfil de usuario</h3>
							</div>
						</div>
						<div class="card-body">
							<div id="chart_usuarios_perfil"></div>
						</div>
					</div>
				</div>
			</div>

			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>
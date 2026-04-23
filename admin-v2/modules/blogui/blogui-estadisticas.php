<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Estadísticas</h5>
            <span class="text-muted font-weight-bold">Panel de administración de Blogui</span>
        </div>
        <!--end::Info-->
    </div>
</div>

<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container" v-cloak>
            
            <!-- KPI Cards Section -->
            <div class="row mb-5">
                <!-- Total de usuarios -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted font-weight-bold font-size-sm">Total de usuarios</span>
                                <h2 class="font-weight-bolder mt-2 mb-0">{{ estadisticas.kpis.totalUsuarios }}</h2>
                                <!-- <span class="text-primary font-weight-bold font-size-sm">
                                    <i class="flaticon2-arrow-up"></i> +12% este mes
                                </span> -->
                            </div>
                            <div class="symbol symbol-circle symbol-50 symbol-light-primary">
                                <span class="symbol-label">
                                    <i class="fas fa-users icon-2x text-primary"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloguis escritos -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted font-weight-bold font-size-sm">Bloguis escritos</span>
                                <h2 class="font-weight-bolder mt-2 mb-0">{{ estadisticas.kpis.bloguisEscritos }}</h2>
                                <!-- <span class="text-primary font-weight-bold font-size-sm">
                                    <i class="flaticon2-arrow-up"></i> +8% este mes
                                </span> -->
                            </div>
                            <div class="symbol symbol-circle symbol-50 symbol-light-primary">
                                <span class="symbol-label">
                                    <i class="fas fa-pen icon-2x text-primary"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloguis leídos -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted font-weight-bold font-size-sm">Bloguis leídos</span>
                                <h2 class="font-weight-bolder mt-2 mb-0">{{ estadisticas.kpis.bloguisLeidos }}</h2>
                                <!-- <span class="text-primary font-weight-bold font-size-sm">
                                    <i class="flaticon2-arrow-up"></i> +15% este mes
                                </span> -->
                            </div>
                            <div class="symbol symbol-circle symbol-50 symbol-light-primary">
                                <span class="symbol-label">
                                    <i class="fas fa-book-open icon-2x text-primary"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Engagement de Usuarios Title -->
            <h3 class="font-weight-bolder mb-4">Engagement de Usuarios</h3>

            <!-- Engagement de Usuarios Section - Cards separadas -->
            <div class="row mb-5">
                <!-- Usuarios que han escrito -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-body">
                            <span class="text-muted font-weight-bold font-size-sm d-block mb-2">Usuarios que han escrito</span>
                            <h3 class="font-weight-bolder mb-3">{{ estadisticas.porcentajes.pctEscritos }}%</h3>
                            <div class="progress progress-xs mb-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     :style="{ width: estadisticas.porcentajes.pctEscritos + '%' }"></div>
                            </div>
                            <span class="text-muted font-size-sm">{{ estadisticas.porcentajes.usuariosEscritos }} de {{ estadisticas.kpis.totalUsuarios }} usuarios</span>
                        </div>
                    </div>
                </div>

                <!-- Usuarios que han leído -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-body">
                            <span class="text-muted font-weight-bold font-size-sm d-block mb-2">Usuarios que han leído</span>
                            <h3 class="font-weight-bolder mb-3">{{ estadisticas.porcentajes.pctLeidos }}%</h3>
                            <div class="progress progress-xs mb-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     :style="{ width: estadisticas.porcentajes.pctLeidos + '%' }"></div>
                            </div>
                            <span class="text-muted font-size-sm">{{ estadisticas.porcentajes.usuariosLeidos }} de {{ estadisticas.kpis.totalUsuarios }} usuarios</span>
                        </div>
                    </div>
                </div>

                <!-- Usuarios que han interactuado -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-body">
                            <span class="text-muted font-weight-bold font-size-sm d-block mb-2">Usuarios que han interactuado</span>
                            <h3 class="font-weight-bolder mb-3">{{ estadisticas.porcentajes.pctInteractuados }}%</h3>
                            <div class="progress progress-xs mb-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     :style="{ width: estadisticas.porcentajes.pctInteractuados + '%' }"></div>
                            </div>
                            <span class="text-muted font-size-sm">{{ estadisticas.porcentajes.usuariosInteractuados }} de {{ estadisticas.kpis.totalUsuarios }} usuarios</span>
                        </div>
                    </div>
                </div>

                <!-- Usuarios solo registrados -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-body">
                            <span class="text-muted font-weight-bold font-size-sm d-block mb-2">Usuarios solo registrados</span>
                            <h3 class="font-weight-bolder mb-3">{{ estadisticas.porcentajes.pctSoloRegistrados }}%</h3>
                            <div class="progress progress-xs mb-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     :style="{ width: estadisticas.porcentajes.pctSoloRegistrados + '%' }"></div>
                            </div>
                            <span class="text-muted font-size-sm">{{ estadisticas.porcentajes.usuariosSoloRegistrados }} de {{ estadisticas.kpis.totalUsuarios }} usuarios</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tendencias Mensuales Title -->
			<div class="d-flex justify-content-between align-items-center mb-4">
				<h3 class="font-weight-bolder mb-0">Tendencias Mensuales</h3>
				<select class="form-control form-control-sm font-weight-bold" 
						style="width: auto;"
						v-model.number="filtroTendencias" 
						@change="getTendencias">
					<option :value="3">Últimos 3 meses</option>
					<option :value="6">Últimos 6 meses</option>
					<option :value="12">Últimos 12 meses</option>
				</select>
			</div>


            <!-- Tendencias Mensuales Section - Cards separadas -->
            <div class="row mb-5">
                <!-- Nuevos usuarios por mes -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-header border-0">
                            <h3 class="card-title font-weight-bold">Nuevos usuarios por mes</h3>
                        </div>
                        <div class="card-body pt-0">
                            <div id="chart_nuevos_usuarios"></div>
                        </div>
                    </div>
                </div>

                <!-- Bloguis escritos por mes -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-header border-0">
                            <h3 class="card-title font-weight-bold">Bloguis escritos por mes</h3>
                        </div>
                        <div class="card-body pt-0">
                            <div id="chart_bloguis_escritos_mes"></div>
                        </div>
                    </div>
                </div>

                <!-- Bloguis leídos por mes -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card card-custom gutter-b">
                        <div class="card-header border-0">
                            <h3 class="card-title font-weight-bold">Bloguis leídos por mes</h3>
                        </div>
                        <div class="card-body pt-0">
                            <div id="chart_bloguis_leidos_mes"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Charts Section -->
			<div class="row">
				<!-- Usuarios con más bloguis -->
				<div class="col-lg-6 col-md-6 mb-4">
					<div class="card card-custom gutter-b">
						<div class="card-header border-0">
							<h3 class="card-title font-weight-bolder">Usuarios con más bloguis</h3>
						</div>
						<div class="card-body pt-0">
							<div id="chart_usuarios_bloguis"></div>
						</div>
					</div>
				</div>

				<!-- Bloguis con más vistas -->
				<div class="col-lg-6 col-md-6 mb-4">
					<div class="card card-custom gutter-b">
						<div class="card-header border-0">
							<h3 class="card-title font-weight-bolder">Bloguis con más vistas</h3>
						</div>
						<div class="card-body pt-0">
							<div id="chart_bloguis_lecturas"></div>
						</div>
					</div>
				</div>
			</div>

			<!-- Segunda fila: Usuarios con más lecturas -->
			<div class="row">
				<!-- Usuarios con más lecturas -->
				<div class="col-lg-12 col-md-12 mb-4">
					<div class="card card-custom gutter-b">
						<div class="card-header border-0">
							<h3 class="card-title font-weight-bolder">Usuarios con más lecturas</h3>
						</div>
						<div class="card-body pt-0">
							<div id="chart_usuarios_vistas"></div>
						</div>
					</div>
				</div>
			</div>


        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>

<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<style>
.dropdown-menu label.dropdown-item {
    cursor: pointer;
    user-select: none;
}
.dropdown-menu label.dropdown-item:hover {
    background-color: #f8f9fa;
}
.dropdown-menu label.dropdown-item input[type="checkbox"] {
    cursor: pointer;
}
.dataTables_wrapper .dataTables_length {
    display: none !important;
}
.dataTables_wrapper .dataTables_paginate {
    display: none !important;
}
.dataTables_wrapper .row:first-child {
    margin-bottom: 0 !important;
}
.dataTables_wrapper .dataTables_scroll {
    padding-top: 0 !important;
}
#datatable-alumnos_wrapper > .row:first-child {
    display: none !important;
}
#datatable-alumnos_wrapper > .row:last-child {
    display: none !important;
}
#datatable-alumnos thead th.sorting,
#datatable-alumnos thead th.sorting_asc,
#datatable-alumnos thead th.sorting_desc {
    cursor: default !important;
}
#datatable-alumnos thead th.sorting:before,
#datatable-alumnos thead th.sorting:after,
#datatable-alumnos thead th.sorting_asc:before,
#datatable-alumnos thead th.sorting_asc:after,
#datatable-alumnos thead th.sorting_desc:before,
#datatable-alumnos thead th.sorting_desc:after {
    display: none !important;
}
.dataTables_wrapper {
    padding: 0 !important;
    margin: 0 !important;
}
.dataTables_wrapper .row {
    margin: 0 !important;
}
.dataTables_wrapper .dataTables_scrollBody {
    margin-top: 0 !important;
    padding-top: 0 !important;
}
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Webinars</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
			<div class="d-flex align-items-center" id="kt_subheader_search">
				<button @click="vista_activa = 'estadisticas'" :class="vista_activa === 'estadisticas' ? 'btn-primary' : 'btn-light-primary'" class="btn btn-sm font-weight-bold mr-2">
					<i class="fas fa-chart-bar icon-sm"></i> Estadísticas
				</button>
				<button @click="vista_activa = 'alumnos'" :class="vista_activa === 'alumnos' ? 'btn-primary' : 'btn-light-primary'" class="btn btn-sm font-weight-bold">
					<i class="fas fa-users icon-sm"></i> Lista de alumnos
				</button>
			</div>
		</div>
		<div v-if="vista_activa === 'alumnos'" class="d-flex align-items-center">
			<div class="d-flex align-items-center mr-3">
				<label class="text-dark font-size-sm font-weight-bold mb-0 mr-2" style="white-space: nowrap;">Webinars incluidos</label>
				<div class="dropdown" style="width: 280px;">
					<button class="btn btn-light btn-sm dropdown-toggle w-100 text-left d-flex justify-content-between align-items-center" type="button" data-toggle="dropdown">
						<span v-if="filtros.webinars_incluidos.length === 0">Seleccionar...</span>
						<span v-else>{{filtros.webinars_incluidos.length}} seleccionados</span>
					</button>
					<div class="dropdown-menu" style="width: 280px; max-height: 300px; overflow-y: auto;" @click.stop>
						<div class="px-3 pt-2 pb-2">
							<input type="text" v-model="busqueda_incluidos" placeholder="Buscar..." class="form-control form-control-sm" @click.stop>
						</div>
						<div class="dropdown-divider"></div>
						<label v-for="webinar in webinars_filtrados_incluidos" :key="webinar.ID" class="dropdown-item mb-0" style="cursor: pointer;">
							<input type="checkbox" :value="webinar.ID" v-model="filtros.webinars_incluidos" class="mr-2">
							{{webinar.ID}} - {{webinar.NOMBRE}}
						</label>
						<div v-if="webinars_filtrados_incluidos.length === 0" class="dropdown-item text-muted">No hay webinars disponibles</div>
					</div>
				</div>
				<div v-if="filtros.webinars_incluidos.length > 0" class="ml-3 d-flex align-items-center">
					<label class="checkbox checkbox-primary mb-0">
						<input type="checkbox" v-model="filtros.incluidos_todos">
						<span></span>
					</label>
					<span class="text-dark font-size-sm font-weight-bold ml-2">Debe cursar todos</span>
				</div>
			</div>
			<div class="d-flex align-items-center mr-3">
				<label class="text-dark font-size-sm font-weight-bold mb-0 mr-2" style="white-space: nowrap;">Webinars excluidos</label>
				<div class="dropdown" style="width: 280px;">
					<button class="btn btn-light btn-sm dropdown-toggle w-100 text-left d-flex justify-content-between align-items-center" type="button" data-toggle="dropdown">
						<span v-if="filtros.webinars_excluidos.length === 0">Seleccionar...</span>
						<span v-else>{{filtros.webinars_excluidos.length}} seleccionados</span>
					</button>
					<div class="dropdown-menu" style="width: 280px; max-height: 300px; overflow-y: auto;" @click.stop>
						<div class="px-3 pt-2 pb-2">
							<input type="text" v-model="busqueda_excluidos" placeholder="Buscar..." class="form-control form-control-sm" @click.stop>
						</div>
						<div class="dropdown-divider"></div>
						<label v-for="webinar in webinars_filtrados_excluidos" :key="webinar.ID" class="dropdown-item mb-0" style="cursor: pointer;">
							<input type="checkbox" :value="webinar.ID" v-model="filtros.webinars_excluidos" class="mr-2">
							{{webinar.ID}} - {{webinar.NOMBRE}}
						</label>
						<div v-if="webinars_filtrados_excluidos.length === 0" class="dropdown-item text-muted">No hay webinars disponibles</div>
					</div>
				</div>
			</div>
			<button @click="exportar_csv_excel()" class="btn btn-primary btn-sm font-weight-bold">
				<i class="fas fa-download icon-sm"></i> Generar CSV/Excel
			</button>
		</div>
	</div>
</div>
<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Sección Estadísticas-->
			<div v-show="vista_activa === 'estadisticas'">
				<div class="row">
					<div class="col-lg-6 col-xl-6">
						<div class="card card-custom gutter-b">
							<div class="card-body d-flex align-items-center p-6">
								<div class="d-flex flex-column flex-grow-1 py-2 py-lg-13">
									<a href="#" class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 text-hover-primary">{{estadisticas.total_cursos}}</a>
									<span class="font-weight-bold text-dark-50 font-size-lg mt-2">Total de cursos</span>
								</div>
								<span class="svg-icon svg-icon-primary svg-icon-3x">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"/>
											<path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3"/>
											<path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C15.8807119,2 17,3.11928813 17,4.5 L17,19.5 C17,20.8807119 15.8807119,22 14.5,22 L9.5,22 C8.11928813,22 7,20.8807119 7,19.5 L7,4.5 C7,3.11928813 8.11928813,2 9.5,2 L11,2 Z" fill="#000000"/>
											<rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2" rx="1"/>
											<rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2" rx="1"/>
											<rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2" rx="1"/>
											<rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2" rx="1"/>
											<rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2" rx="1"/>
											<rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2" rx="1"/>
										</g>
									</svg>
								</span>
							</div>
						</div>
					</div>
					<div class="col-lg-6 col-xl-6">
						<div class="card card-custom gutter-b">
							<div class="card-body d-flex align-items-center p-6">
								<div class="d-flex flex-column flex-grow-1 py-2 py-lg-13">
									<a href="#" class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 text-hover-primary">{{estadisticas.total_usuarios}}</a>
									<span class="font-weight-bold text-dark-50 font-size-lg mt-2">Total de estudiantes</span>
								</div>
								<span class="svg-icon svg-icon-primary svg-icon-3x">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<polygon points="0 0 24 0 24 24 0 24"/>
											<path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
											<path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
										</g>
									</svg>
								</span>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-12">
						<div class="card card-custom gutter-b">
							<div class="card-header">
								<div class="card-title">
									<h3 class="card-label">Estudiantes por webinars</h3>
								</div>
							</div>
							<div class="card-body">
								<div id="chart_usuarios_webinars"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-12">
						<div class="card card-custom gutter-b">
							<div class="card-header">
								<div class="card-title">
									<h3 class="card-label">Estudiantes por cursos en línea</h3>
								</div>
							</div>
							<div class="card-body">
								<div id="chart_usuarios_cursos"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-12">
						<div class="card card-custom gutter-b">
							<div class="card-header">
								<div class="card-title">
									<h3 class="card-label">Cursos por tipo</h3>
								</div>
							</div>
							<div class="card-body">
								<div id="chart_tipo_cursos"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--end::Sección Estadísticas-->
			<!--begin::Sección Lista de Alumnos-->
			<div v-show="vista_activa === 'alumnos'">
				<div class="card card-custom">
					<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
						<div class="card-body table-responsive">
							<table id="datatable-alumnos" class="table table-separate table-head-custom table-checkable">
								<thead>
									<tr>
										<th style="text-align: center;">ID</th>
										<th>Alumno</th>
										<th>Correo electrónico</th>
										<th style="text-align: center;">Teléfono</th>
										<th style="text-align: center;">Fecha de registro</th>
									</tr>
								</thead>
								<tbody>
									<template v-for="alumno in lista_alumnos">
										<tr role="row" class="odd">
											<td style="text-align: center;">{{alumno.ID_ALUMNO}}</td>
											<td>{{alumno.NOMBRE}} {{alumno.APELLIDO}}</td>
											<td>{{alumno.EMAIL}}</td>
											<td style="text-align: center;">{{alumno.TELEFONO}}</td>
											<td style="text-align: center;">{{alumno.FECHA_CREACION}}</td>
										</tr>
									</template>
								</tbody>
							</table>
							<div class="col-12">
								<div class="d-flex justify-content-between align-items-center flex-wrap">
									<div class="dataTables_info" style="padding-top: 0.75rem;">
										<span v-if="lista_alumnos.length > 0">Mostrando {{(pagina_actual - 1) * 50 + 1}} a {{Math.min(pagina_actual * 50, total_alumnos_filtrados || lista_alumnos.length)}} de {{total_alumnos_filtrados || lista_alumnos.length}} alumnos</span>
									</div>
									<div class="d-flex flex-wrap py-2 mr-3">
										<a @click="primera_pagina()" :class="{'disabled': pagina_actual === 1}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
											<i class="ki ki-bold-double-arrow-back icon-xs"></i>
										</a>
										<a @click="pagina_anterior()" :class="{'disabled': pagina_actual === 1}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
											<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
										</a>
										<span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_paginas}}</span>
										<a @click="pagina_siguiente()" :class="{'disabled': pagina_actual === total_paginas}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
											Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
										</a>
										<a @click="ultima_pagina()" :class="{'disabled': pagina_actual === total_paginas}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
											<i class="ki ki-bold-double-arrow-next icon-xs"></i>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--end::Sección Lista de Alumnos-->
		</div>
		<!--end::Container-->
	</div>
</div>
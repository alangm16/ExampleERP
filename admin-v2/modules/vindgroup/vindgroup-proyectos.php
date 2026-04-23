<!--begin::Page Vendors Styles(used by this page)-->
<style>
    span.dtr-data {
        display: block;
        width: 100%;
        white-space: normal;
    },
    .dataTables_wrapper .dataTable th, .dataTables_wrapper .dataTable td {
        vertical-align: top
    }
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Lista de proyectos
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            	<!--begin::Dropdown-->
            	<div class="dropdown dropdown-inline ml-2">
					<a href="./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos" class="btn btn-primary btn-hover-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo proyecto">
						Nuevo proyecto
					</a>
				</div>
            	<!--end::Dropdown-->
            	<!--end::Actions-->
            </div>
			<!--end::Toolbar-->
        </div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 
			<div class="accordion accordion-solid accordion-panel accordion-svg-toggle" id="accordionExample8" style="margin-bottom: 10px;">
				<div class="card">
					<div class="card-header" id="headingOne8">
						<div class="card-title collapsed" data-toggle="collapse" data-target="#collapseOne8" aria-expanded="false">
							<div class="card-label">Filtrar por categoría y/o por status</div>
							<span class="svg-icon">
								<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-right.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<polygon points="0 0 24 0 24 24 0 24"></polygon>
										<path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
										<path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)"></path>
									</g>
								</svg>
								<!--end::Svg Icon-->
							</span>
						</div>
					</div>
					<div id="collapseOne8" class="collapse" data-parent="#accordionExample8" style="">
						<div class="card-body">
							<!--begin: Search Form-->
							<form class="">
								<div class="row mb-8 align-middle">
									<div class="col-lg-3 mb-lg-0 mb-6">
										<label>Categorías:</label>
										<select class="form-control datatable-input" v-model="op_categoria">
											<option :value = "{selected: ''}">-- cualquier categoría --</option>
											<option v-for="categoria in categorias" :value="{selected: categoria}">
												{{categoria}}
											</option>
										</select>
									</div>
									<div class="col-lg-3 mb-lg-0 mb-6">
										<label>Status:</label>
										<select class="form-control datatable-input" v-model="op_status">
											<option :value = "{selected: ''}">-- cualquier status --</option>
											<option :value = "{selected: 'Activo'}">Activo</option>
											<option :value = "{selected: 'Próximo a comenzar'}">Próximo a comenzar</option>
											<option :value = "{selected: 'Finalizado'}">Finalizado</option>
										</select>
									</div>
									<div class="col-lg-3 align-self-end">
										<button class="btn btn-primary btn-primary--icon" @click="actualizar_tabla(op_categoria.selected, op_status.selected)">
											<span>
												<i class="la la-search"></i>
												<span>Buscar</span>
											</span>
										</button>&#160;&#160;
										<button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros">
											<span>
												<i class="la la-close"></i>
												<span>Limpiar</span>
											</span>
										</button>
									</div>
								</div>
							</form>
							<!--end: Search Form-->
						</div>
					</div>
				</div>
			</div>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-8 px-md-15">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-proyectos">
						<thead>
							<tr>
								<th>Nombre</th>
								<th>Avance</th>
								<th>Evidencias</th>
								<th>Horas</th>
								<th>Servicio</th>
								<th>Parque eólico</th>
								<th></th>
								<th>Categoría</th>
								<th>Estado</th>
								
								<th>Código</th>
								<th>Inicio</th>
								<th>Cliente</th>
								<th>WTGS</th>
								<th>Encargado</th>
								<th>Puesto</th>
								<th>Teléfono</th>
								<th>Correo</th>
								<th>Etapa del proyecto</th>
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
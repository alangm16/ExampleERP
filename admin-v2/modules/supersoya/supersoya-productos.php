<?= $_REQUEST['id_tab'] ? '<script>var id_tab = '.$_REQUEST['id_tab'].'</script>' : '<script>var id_tab = 2; </script>'?>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content">
<div class="subheader py-2 py-lg-2 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
              <!--   <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a> -->
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<!--begin::subheader separation-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<!--end::subheader separation-->
                <?php if(isset($_REQUEST["id_tab"]) && $_REQUEST["id_tab"] == 1): ?>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Todos
                    </h5>
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
					<!--begin::Search-->
					<div class="input-group input-group-sm input-group-solid max-w-175px">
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
					<div class="row ml-1">
						<div class="col-lg-12 col-md-9 col-sm-12">
							<select class="form-control selectpicker" onchange="location = this.value;">
								<option value="#" selected="selected">Todos</option>
								<option value="./?view=supersoya-productos&menu=supersoya-productos">Activos</option>
								<option value="./?view=supersoya-productos&menu=supersoya-productos&id_tab=3">Inactivos</option>
							</select>
						</div>
					</div>
                <?php elseif(isset($_REQUEST["id_tab"]) && $_REQUEST["id_tab"] == 3): ?>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Inactivos
                    </h5>
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
					<!--begin::Search-->
					<div class="input-group input-group-sm input-group-solid max-w-175px">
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
					<div class="row ml-1">
						<div class="col-lg-12 col-md-9 col-sm-12">
							<select class="form-control selectpicker" onchange="location = this.value;">
								<option value="#" selected="selected">Inactivos</option>
								<option value="./?view=supersoya-productos&menu=supersoya-productos">Activos</option>
								<option value="./?view=supersoya-productos&menu=supersoya-productos&id_tab=1">Todos</option>
							</select>
						</div>
					</div>
                <?php else: ?>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Activos
                    </h5>
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
					<!--begin::Search-->
					<div class="input-group input-group-sm input-group-solid max-w-175px">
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
					<div class="row ml-1">
						<div class="col-lg-12 col-md-9 col-sm-12">
							<select class="form-control selectpicker" onchange="location = this.value;">
								<option value="#" selected="selected">Activos</option>
								<option value="./?view=supersoya-productos&menu=supersoya-productos&id_tab=1">Todos</option>
								<option value="./?view=supersoya-productos&menu=supersoya-productos&id_tab=3">Inactivos</option>
							</select>
						</div>
					</div>
                <?php endif; ?>
				<!--begin::subheader separation-->
				<!--end::subheader separation-->
                <!--begin::Separator-->
				<!-- <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div> -->
				<!--end::Separator-->
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            <!--begin::Actions-->
            	<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<!-- <a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
						<i class="fas fa-download"></i>
					</a> -->
				</div>
				<!--end::Dropdown-->
            <!--end::Actions-->
            </div>
			<!--end::Toolbar-->
        </div>
</div>
<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative;">                
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">		
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 			
			<!--begin::Card-->
			<div class="card card-custom">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-productos" width="100%">
							<thead class="text-center">
								<tr>
									<th class="text-center">Activo</th>
									<th class="text-center">Clave</th>
									<th class="text-center">Nombre</th>
                                    <th class="text-center">Proveedor</th>
                                    <th class="text-center">Precio Venta</th>
									<th class="text-center">Costo</th>
                                    <th class="text-center">Unidad</th>
								</tr>
							</thead>
						</table>
						<!--end: Datatable-->
					</div>			
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>

</div>
</div>
<?php
    $reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
    $ubicaciones = json_decode($reponse)->data;
?>

<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Productos con poco inventario
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            	<!--begin::Actions-->
                <div class="dropdown">
				<button class="btn btn-light-primary dropdown-toggle" type="button" <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?> id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<?php if($_SESSION["ubicacion"]->NOMBRE){ echo $_SESSION["ubicacion"]->NOMBRE; } else { echo 'Selecciona sucursal'; } ?>
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
				<?php
					foreach ($ubicaciones as $key => $value) {
						$params=http_build_query(array_merge($_GET,array('new_sucursal'=>$value->ID)));
						echo '<a class="dropdown-item" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
					}
				?>
				</div>
			</div>
                &nbsp;  
            	<a href="./?view=inventario-carga-productos&amp;menu=inventario-carga-productos" class="btn btn-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Importar productos">
            		<i class="fas fa-file-import"></i>
				</a>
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
            				<li class="navi-item">
            					<a href="#" id="export_excel" class="navi-link">
            						<span class="navi-icon">
            							<i class="far fa-file-excel"></i>
            						</span>
            						<span class="navi-text">Excel</span>
            					</a>
            				</li>
            			</ul>
            		</div>
            	</div>
            	<!--end::Dropdown-->
            	<a href="./?view=inventario-producto&menu=inventario-producto" class="btn btn-success btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto">
            		<i class="far fa-plus-square"></i>
            	</a>
            	<!--end::Actions-->
            </div>
			<!--end::Toolbar-->
        </div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-15 px-md-18">
					<!--begin: Search Form-->
					
					<!--end: Search Form-->
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-productos">
						<thead>
							<tr>
								<th>Imagen</th>
								<th>SKU</th>
								<th>Nombre</th>
								<th>Categoria</th>
								<th>Precio</th>
								<th>Cantidad</th>
								<th></th>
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

	<!-- Modal elegir sucursal -->
	<div class="modal fade" id="modal-permisos-a-ubicacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-permisos-a-ubicacion-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-permisos-a-ubicacion-label">Elige sucursal
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-5">
						<div class="col-12 row d-flex align-items-center mb-3">
							<?php
								foreach ($ubicaciones as $key => $value) {
									$params = http_build_query(array_merge($_GET, array('new_sucursal'=>$value->ID)));
									echo '<a class="btn btn-block btn-primary text-weight-bold" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
								} 
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


</div>
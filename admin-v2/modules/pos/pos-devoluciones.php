<?php
$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
$ubicaciones = json_decode($reponse)->data;
?>
<?= $_REQUEST['id_tab'] ? '<script>var id_tab = '.$_REQUEST['id_tab'].'</script>' : '<script>var id_tab = 1; </script>'?>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Details-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<!--begin::Title-->
			<!-- <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a> -->
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				Devoluciones
			</h5>
			<!--end::Title-->
		</div>
		<!--end::Details-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<div class="dropdown">
				<button class="btn btn-light-primary btn-sm dropdown-toggle mr-2" type="button" <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?> id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<?php if($_SESSION["ubicacion"]->NOMBRE){ echo $_SESSION["ubicacion"]->NOMBRE; } else { echo 'Selecciona sucursal'; } ?>
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
					<?php
					foreach ($ubicaciones as $key => $value) {
						$params = http_build_query(array_merge($_GET, array('new_sucursal'=>$value->ID)));
						echo '<a class="dropdown-item" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
					} 
					?>
				</div>
			</div>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card header-->
			<div class="card-header card-header-tabs-line nav-tabs-line-3x" style="padding: 1rem 1.5rem;">
				<!--begin::Toolbar-->
				<div class="card-toolbar">
					<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
						<!--begin::Item-->
						<li class="nav-item mr-3">
							<a class="nav-link" v-bind:class="[id_tab === 1 ? 'active' : '']" href="?view=pos-devoluciones&menu=pos-devoluciones&id_tab=1">
								<span class="nav-text font-size-lg">Garantías</span>
							</a>
						</li>
						<li class="nav-item mr-3">
							<a class="nav-link" v-bind:class="[id_tab === 2 ? 'active' : '']" href="?view=pos-devoluciones&menu=pos-devoluciones&id_tab=2">
								<span class="nav-text font-size-lg">Cambios</span>
							</a>
						</li>
						<!--end::Item-->
					</ul>
				</div>
				<!--end::Toolbar-->
			</div>
			<!--end::Card header-->
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-8 px-md-13">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-devoluciones">
						<thead>
							<tr>
								<th></th>
								<th><?php if ($_REQUEST['id_tab'] == 1) { echo 'Producto'; } else { echo "Producto anterior"; } ?></th>
								<th>Motivo</th>
								<th>Cantidad</th>
								<th><?php if ($_REQUEST['id_tab'] == 1) { echo 'Estado'; } else { echo "Producto nuevo"; } ?></th>
								<th style="width: 70px">Fecha devolución</th>
								<th style="width: 70px">Fecha venta</th>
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
</div>
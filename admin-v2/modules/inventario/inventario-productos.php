<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;
?>
<?= $_REQUEST['id_tab'] ? '<script>var id_tab = '.$_REQUEST['id_tab'].'</script>' : '<script>var id_tab = 2; </script>'?>
<!--begin::Page Vendors Styles(used by this page)-->

<script>
	this.id_instancia = <?php echo $_SESSION['usuario']->ID_INSTANCIA?>;
</script>

<style>
		@media screen and (max-width: 1124px) {
		
		#op_ordenar{
			width: 100px !important;
		}
	}
	.dtr-control
	{
		margin-left: 10px;
	}
	.dataTables_wrapper table.dataTable.dtr-inline.collapsed > tbody > tr[role="row"] > td:first-child:before{
		margin-left: 30px;
	}
</style>
<div id="vue-content">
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
				Productos en inventario 
			</h5>
			<!--end::Title-->
		</div>
		<!--end::Details-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<?php
				if ($_SESSION['usuario']->ID_INSTANCIA == 15) {
			?>
				<!-- <button class="btn btn-light-primary mr-2" v-on:click="actualizar_inventario_metabooks">
					Actualizar inventario
				</button> -->
			<?php
				}
			?>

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
			<a href="./?view=inventario-carga-productos&amp;menu=inventario-carga-productos" class="btn btn-transparent-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Importar productos">
				Importar
			</a>
			<!--begin::Dropdown-->
			<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Exportar productos">
				<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					Exportar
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
			<a href="./?view=inventario-producto&menu=inventario-producto" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto">
				Nuevo producto
			</a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px;">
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
                                <a class="nav-link" v-bind:class="[id_tab === 1 ? 'active' : '']" href="?view=inventario-productos&menu=inventario-productos&id_tab=1">
                                    <span class="nav-text font-size-lg">Todos</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 2 ? 'active' : '']" href="?view=inventario-productos&menu=inventario-productos&id_tab=2">
                                    <span class="nav-text font-size-lg">Activo</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 3 ? 'active' : '']" href="?view=inventario-productos&menu=inventario-productos&id_tab=3">
                                    <span class="nav-text font-size-lg">Borrador</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 4 ? 'active' : '']" href="?view=inventario-productos&menu=inventario-productos&id_tab=4">
                                    <span class="nav-text font-size-lg">Inactivos</span>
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
				<div class="card-body pt-md-0 px-md-0 pb-0">
					<div class="mb-7" style="margin: 1rem;">
						<div class="row align-items-center">
							<div class="col-lg-10 col-xl-12">
								<div class="row align-items-center">
									<div class="col-md-7 my-2 my-md-0" style="margin-left: 10px; max-width: 35%;">
										<div class="input-icon">
											<input type="text" v-model="buscar"class="form-control"
											 @keyup.Enter="buscar_filtro" 
											placeholder="Buscar productos" id="kt_datatable_search_query_2" />
											<span>
												<i class="flaticon2-search-1 text-muted"></i>
											</span>
											<span style='left: 280px;' v-if="buscar !=''">
												<a href="#" @click="quitar_busqueda">
												<i class='fas fa-times'></i>
												</a>
											</span>
										</div>
									</div>
									<div class="col-md-4 my-2 my-md-0 px-0" style="max-width: 13%;">
										<div class="d-flex align-items-center">
										<select class="form-control datatable-input" v-model="op_categoria" id="op_categoria" style="width: 100%">
											<!--<option :value = "{selected: ''}">-- cualquier categoría --</option>-->
											<option v-for="categoria in categorias" :value="categoria.CATEGORIA">
												{{categoria.CATEGORIA}}
											</option>
										</select>
										</div>
									</div>
									<div class="col-md-4 my-2 my-md-0 px-0" style="max-width: 17%;">
										<div v-if="valida_instancia()"  class="d-flex align-items-center">
										<select class="form-control datatable-input" v-model="op_proveedor" id="op_proveedor" style="width: 100%">
											<!--<option :value = "{selected: ''}">-- cualquier proveedor --</option>-->
											<option v-for="proveedor in proveedores" v-bind:value="proveedor.NOMBRE">{{proveedor.NOMBRE}}</option>
										</select>
										</div>
									</div>
									<div class="col-md-4 my-2 my-md-0 px-0" style="max-width: 17%;">
										<div v-if="valida_instancia()"  class="d-flex align-items-center">
										<select class="form-control datatable-input" v-model="op_editorial" id="op_editorial" style="width: 100%">
											<!--<option :value = "{selected: ''}">-- cualquier editorial --</option>-->
											<option v-for="editorial in editoriales" v-bind:value="editorial.NOMBRE">{{editorial.NOMBRE}}</option>
										</select>
										</div>
									</div>
									<div class="col-md-4 my-2 my-md-0" style="max-width: 15%;">
										<div v-if="valida_instancia()"  class="d-flex align-items-center">
										<select class="form-control datatable-input" v-model="op_ordenar" id="op_ordenar" style="width: 100%" @change="ordenar()">
											<option :value = "{selected: ''}">Ordenar</option>
											<option value="inventario_bajo">Inventario bajo</option>
											<option value="inventario_alto">Inventario alto</option>
											<option value="creacion_antiguo"> Creación (más antiguo primero)</option>
											<option value="creacion_reciente">Creación (más reciente primero)</option>
											<option value="orden_asc">Nombre del producto A-Z</option>
											<option value="orden_desc">Nombre del producto Z-A</option>
										</select>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-xl-4 mt-lg-0" v-if="filtrado">
										<button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros" style="margin: 5px 10px; height: 20px; padding: inherit;">
											<span>
												<i class="la la-close"></i>
												<span>Borrar los filtros</span>
											</span>
										</button>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card card-custom px-3 py-5" style="display: inline-block; width: 100%" id="acciones-en-lote">
				<label><b>Acciones en lote:&nbsp;&nbsp;&nbsp;</b></label>
				<a class="btn btn-light-primary btn-sm mr-2" type="button" @click="seleccionar_en_lote">
					Seleccionar Todos
				</a>
				<a class="btn btn-light-primary btn-sm mr-2" type="button" @click="quitar_seleccion_en_lote" >
					Quitar selección 
				</a>
				<a class="btn btn-light-primary btn-sm mr-2" type="button" @click="borrar_en_lote">
					Eliminar
				</a>
			</div>

			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-0 px-md-0">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-productos">
						<thead>

							<tr>
								<th></th>
								<th></th>
								<th></th>
								<th>Producto</th>
								<th>SKU</th>
								<th>Precio</th>
								<th>Existencias</th>
								<th>Categoría</th>
								<th style="display: none;">Subcategoría</th>
								<th style="display: none;">Segmento</th>
								<th style="display: none;">Subsegmento</th>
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
</div>
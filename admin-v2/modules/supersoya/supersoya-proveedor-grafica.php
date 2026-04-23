<style>
    .now-wrap-th {
        white-space: nowrap;
    }

    thead tr:nth-child(1) th {
        background: white;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .td-hover:hover {
        cursor: pointer;
    }

    #first_table::-webkit-scrollbar {
        display: none;
    }

    table th,
    table td {
        font-size: 12px !important;
        vertical-align: middle;
    }
    #table-ordenes.table-striped tbody tr:nth-of-type(odd){
        background-color: #f9fafc;
    }
	/*Ajuste de filtros*/
	@media (max-width: 1980px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 70px;
		}
	}
</style>
<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoProveedor" id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<h5 v-else id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombreProv}}</span>
				</div>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
				<!--end::Search Form-->
                <!--begin::Header-->
				<div class="d-flex align-items-center">
					<div class="p-2 max-w-500px shadow-sm">
						<div class="d-flex">
							<div class="form-check" style="margin-right: 10px;">
								<input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="unidad" v-model="checkFiltro" checked>
								<label class="form-check-label" for="exampleRadios1">Por unidad</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="valor" v-model="checkFiltro">
								<label class="form-check-label" for="exampleRadios1">Por valor</label>
							</div>
						</div>
					</div>
					<!--begin::Data range-->
					<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
						<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
						<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
					</a>
					<!--end::Data range-->
					<a v-on:click="getProductos" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
						<i class="icon text-dark-50 flaticon-search"></i> Filtrar
					</a>
				</div>
			    <!--end::Header-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<!-- <a href="#" @click="descargaExcel()" id="export_excel" class="btn btn-outline-primary btn-hover-primary mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					Descargar
				</a> -->
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Content-->
				<div class="col-md-12 col-xl-12">
						<!--start::Card Historial de ventas-->
						<div id="historial_ventas" role="tabpanel" aria-labelledby="historial_ventas">
							<div class="card card-custom" id="card_proveedor">
								<div class="card-header card-header-tabs-line nav-tabs-line-3x">
									<!--begin::Toolbar-->
									<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard-list"></i>
												</span>
												<span class="nav-text font-size-lg">Datos Generales</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor-historial-ventas&menu=supersoya-proveedor-historial-ventas&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard"></i>
												</span>
												<span class="nav-text font-size-lg">Historial de ventas</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proovedor-historial-compras&menu=supersoya-proovedor-historial-compras&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard-list"></i>
												</span>
												<span class="nav-text font-size-lg">Historial Compras</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor-productos&menu=supersoya-proveedor-productos&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-boxes"></i>
												</span>
												<span class="nav-text font-size-lg">Todos los productos</span>
											</a>
										</li>
                                        <li class="nav-item mb-2 mr-3">
											<a class="nav-link active">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas la-chart-pie"></i>
												</span>
												<span class="nav-text font-size-lg">Grafica</span>
											</a>
										</li>
									</ul>
									<!--end::Toolbar-->
								</div>
								<!--begin::Entry-->
								<div class="card-body p-7" id="card-body">
							<div class="row">
								<div class="col-xl-2"></div>
								<div class="col-xl-8">
									<div id="chart">
									</div>
								</div>
							</div>
							<!-- <div v-if="existenElementos"></div> -->
							<!-- <div v-else class="alert alert-light" role="alert">No hay ventas disponibles para la fecha elegida</div> -->
						</div>
							</div>
						</div>
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
</div>

<?= $_REQUEST['id_proveedor'] ? '<script>var id_proveedor = '.$_REQUEST['id_proveedor'].'</script>' : '<script>var id_proveedor = null </script>'?> 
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
	@media (max-width: 1366px) {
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
<?= $_REQUEST['tclave'] ? '<script>var tclave = ' . $_REQUEST['tclave'] . '</script>' : '<script>var tclave = null </script>' ?>
<!--begin::Content-->
<div class="d-flex flex-column flex-column-fluid" id="vue-content">
	<!--begin::Subheader-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold mr-5" id="kt_subheader_total">{{tnombre}}</span>
				</div>
				<!--end::Search Form-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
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
				<a v-on:click="getCantidadesDetallada" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
					<i class="icon text-dark-50 flaticon-search"></i> Filtrar
				</a>
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" @click="descargaExcel()" id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="icon text-dark-50 flaticon-download-1"></i> Descargar a Excel
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--end::Subheader-->
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Content-->
				<div class="col-md-12 col-xl-12" style="top: -5px;">
					<div class="tab-content">
						<div class="tab-pane fade show active" id="datos_de_la_tienda" role="tabpanel" aria-labelledby="datos_de_la_tienda">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_producto" style="margin-bottom: -30px;">
								<!--begin::Header-->
								<div class="card-header card-header-tabs-line nav-tabs-line-3x">
									<!--begin::Toolbar-->
										<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-store-alt"></i>
													</span>
													<span class="nav-text font-size-lg">Datos de la tienda</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-ventas&menu=supersoya-tienda-ventas&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-clipboard"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-grafico&menu=supersoya-tienda-grafico&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-chart-pie"></i>
													</span>
													<span class="nav-text font-size-lg">Graficos</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-ticket-promedio-vend&menu=supersoya-ticket-promedio-vend&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-file-invoice-dollar"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas por vendedor</span>
												</a>
											</li>
                                            <li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-ventas-detalladas&menu=supersoya-tienda-ventas-detalladas&tclave='+tclave" class="nav-link active">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-file-invoice-dollar"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas detalladas</span>
												</a>
											</li>
                      <li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-existencias&menu=supersoya-tienda-existencias&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-boxes"></i>
													</span>
													<span class="nav-text font-size-lg">Existencias</span>
												</a>
											</li>
										</ul>
										<!--end::Toolbar-->
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body" style="margin-top: 0px !important;">
									<div class="row justify-content-center" id="both_tables">
                                        
										<!--begin::Table-->
                                        <div class="col-md-12 pr-0">
                                            <div v-show="existenDias" class="table-responsive" style="height: 60vh;" id="second_table">
                                            <h5>Ventas detalladas</h5>
                                                <table class="table" style="height: 30vh">
                                                    <thead class="thead">
                                                        <tr>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Fecha</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Ventas</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                Total Unidad
                                                            </td>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
																{{obtener_valor_sumatorias('cantidad')}}
                                                            </td>
                                                        </tr>
														<tr>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                Total Valor
                                                            </td>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
																${{obtener_valor_sumatorias('valor')}}
                                                            </td>
														</tr>
														<tr v-for="(dia, index) in dias">
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                {{dia.ATMFECHA}}
                                                            </td>
															<td v-for="cantidad in dia.CANTIDADES" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
																<div v-if="checkFiltro == 'unidad'">{{cantidad.TOTAL_CANTIDAD}}</div>
																<div v-else-if="checkFiltro == 'valor'">${{cantidad.TOTAL_PRECIO}}</div>
                                                            </td>
														</tr>
                                                        <tr>
															<td class="font-size-lg text-center now-wrap-th p-0">
																Proyeccion total:
															</td>
															<td class="font-size-lg text-center now-wrap-th p-0">
																<div v-if="checkFiltro == 'unidad'">{{proyeccion.UNIDAD}}</div>
																<div v-else-if="checkFiltro == 'valor'">${{proyeccion.PRECIO}}</div>
															</td>
														</tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!--end::Table-->
									</div>
                                    
								</div>
								<!--end::Body-->
							</div>
							<!--end::Card Datos de producto-->
						</div>
					</div>
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
</div>

<style type="text/css">
	.mouse {
		cursor: pointer !important;
	}
</style>
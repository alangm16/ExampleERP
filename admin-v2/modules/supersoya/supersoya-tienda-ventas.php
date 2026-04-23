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
				<div class="p-2 max-w-500px shadow-sm" id="kt_subheader_search" v-show="showFilterProv">
					<!-- <span class="text-dark-50 font-weight-bold mr-5" id="kt_subheader_total">{{tnombre}}</span> -->
                    <select v-model="selectTienda" class="form-control select2" id="select_tienda">
                        <option v-for="(tienda, clave) in tiendas" :value="clave" :key="clave">
                            {{tienda.toString()}}
                        </option>
                    </select>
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
				<a v-on:click="getCantidades" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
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
												<a :href="'./?view=supersoya-tienda-ventas&menu=supersoya-tienda-ventas&tclave='+tclave" class="nav-link active">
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
												<a :href="'./?view=supersoya-ventas-detalladas&menu=supersoya-ventas-detalladas&tclave='+tclave" class="nav-link">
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
                                            <div v-show="existenElementos" class="table-responsive" style="height: 30vh; margin-top: -20px !important;" id="second_table">
                                            <h6>Ventas</h6>    
                                            <table class="table" style="height: 10vh;">
                                                    <thead class="thead">
                                                        <tr>
															<th class="now-wrap-th text-center font-size-lg" scope="col"></th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Venta c/Imp</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">IEPS</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">IVA</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Venta s/Imp</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Dev c/Imp</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Dev IEPS</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Dev IVA</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Dev s/Imp</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Venta Neta</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Costo</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Utilidad</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Margen</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Trans</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Ticket Prom</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                               
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('venta_c_imp')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('ieps')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('iva')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('venta_s_imp')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('dev_c_imp')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('dev_ieps')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('dev_iva')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('dev_s_imp')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('venta_neta')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('costo')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('utilidad')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                {{getDataValues('margen')}}%
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                {{getDataValues('trans')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('ticket_prom')}}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                
                                            </div>
                                        </div>
                                        <!--end::Table-->
										<!--begin::Table-->
                                        <div class="col-md-12 pr-0">
                                            <div v-show="existenElementos" class="table-responsive" style="height: 30vh; margin-top: -20px !important;" id="second_table">
                                            <h6>Desglose de ventas por vendedor</h6>
                                                <table class="table" style="height: 30vh">
                                                    <thead class="thead">
                                                        <tr>
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">Vendedor</th>
															<th class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">Ticket Prom c/Imp</th>
															<th class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">Ticket Prom s/Imp</th>
															<th class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"># Transacciones</th>
															<th class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">Ventas totales</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="vendedor in vendedores">
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                               {{vendedor.NOMBRE_VENDEDOR}}
                                                            </td>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                               $ {{vendedor.VALORES[0].TICKET_PROM_C_IMP}}
                                                            </td>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                               $ {{vendedor.VALORES[0].TICKET_PROM_S_IMP}}
                                                            </td>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                               {{vendedor.VALORES[0].NUM_TRANS}}
                                                            </td>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                               $ {{vendedor.VALORES[0].VENTA_TOTAL}}
                                                            </td>
														</tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!--end::Table-->
									</div>
									<div class="row justify-content-center" id="both_tables_excel">
                                        <!--begin::Table-->
                                        <div class="col-md-12 pr-0">
                                            <div  v-show="existenElementos" class="table-responsive" style="height: 0vh; margin-top: -20px !important;" id="second_table">
                                                <table class="table" style="height: 25vh">
                                                <td>Filtro: {{checkFiltro}}</td>
											        </tr>
											    <tr>
												    <td >Rango de dias: {{fechainicio}} a {{fechafin}}</td>	
											    </tr>
                                                    <thead class="thead">
                                                        <tr>
															<th class="now-wrap-th text-center font-size-lg" scope="col"></th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Venta c/Imp</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">IEPS</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">IVA</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Venta s/Imp</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Dev c/Imp</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Dev IEPS</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Dev IVA</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Dev s/Imp</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Venta Neta</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Costo</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Utilidad</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Margen</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Trans</th>
                                                            <th class="now-wrap-th text-center font-size-lg" scope="col">Ticket Prom</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
															<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                               
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('venta_c_imp')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('ieps')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('iva')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('venta_s_imp')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('dev_c_imp')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('dev_ieps')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('dev_iva')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('dev_s_imp')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('venta_neta')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('costo')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('utilidad')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                {{getDataValues('margen')}}%
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                {{getDataValues('trans')}}
                                                            </td>
                                                            <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                                ${{getDataValues('ticket_prom')}}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!--end::Table-->
										<!--begin::Table-->
                                        <div class="col-md-12 pr-0">
                                            <div v-show="existenDias" class="table-responsive" style="height: 0vh" id="second_table">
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
														<tr v-for="(diaR, indexR) in diasRest">
															<td class="font-size-lg text-center now-wrap-th p-0">
																{{diaR.ATMFECHA}}
															</td>
															<td v-for="proyec in diaR.TOTALES" class="font-size-lg text-center now-wrap-th p-0">
																<div v-if="checkFiltro == 'unidad'">{{proyec.UNIDAD}}</div>
																<div v-else-if="checkFiltro == 'valor'">${{proyec.PRECIO}}</div>
															</td>
														</tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!--end::Table-->
									</div>
                                    <div v-if="existenElementos"></div>
							        <div v-else class="alert alert-light" role="alert">No hay ventas disponibles para la fecha elegida</div>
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
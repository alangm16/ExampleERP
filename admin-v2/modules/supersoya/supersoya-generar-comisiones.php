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

	.table-totals td{
		background-color: white;
		border-top: 2px solid black;
		border-bottom: 2px solid black;
	}

	.table-brief{
		margin-bottom: 0;
	}

	#a-imprimir .main-table {
		margin-bottom: 5rem;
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
<div id="vue-content" class="d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative;">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
				<!--begin::subheader separation-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<!--end::subheader separation-->
				<div class="d-flex align-items-center">
					<div class="d-flex mr-3">
						<div class="max-w-300px mt-0 mb-2 mr-1">
							<select v-model="tienda" class="form-control datatable-input" >
								<option v-for="i_tienda in todasLasTiendas" :value="i_tienda.TCLAVE">{{i_tienda.TNOMBRE}}</option>
							</select>
						</div>
						<div class="max-w-300px mt-0 mb-2 mr-1">
							<select class="mr-2 form-control selectpicker" v-model="anio" v-cloak>
								<option v-for="i_anio in anios" :value="i_anio">{{i_anio}}</option>
							</select>
						</div>
						<div class="max-w-300px mt-0 mb-2">
							<select class=" form-control selectpicker" v-model="mes" v-cloak>
								<option v-for="i_mes in meses" :value="i_mes.val">{{i_mes.mes}}</option>
							</select>
						</div>
					</div>
                    

					<div class="radio-inline">
						<label class="radio">
							<input type="radio" value="1" v-model="quincena">
							<span></span>
							1a. Quincena
						</label>
						<label class="radio">
							<input type="radio" value="2" v-model="quincena">
							<span></span>
							2a. Quincena
						</label>
					</div>

					
                    
					<a v-on:click="getDatos()" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
						<i class="icon text-dark-50 flaticon-search"></i> Filtrar
					</a>
				</div>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" @click="modalPDF()" id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Imprimir reportes">
					<i class="icon text-dark-50 flaticon-download-1"></i> Descargar a PDF
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div>
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container-fluid" v-cloak>
				<!--begin::Card-->
				<div class="">
					<div class="card-header flex-wrap border-0 pt-6 pb-0">
						<div class="card-body p-7" id="card-body">
							<div class="row">
								<div class="col-md-12 pr-0" id="a-imprimir">
									<div v-if="!existenElementos" role="alert" class="alert alert-light" v-cloak>Selecciona una tienda, año, mes y quincena para consultar las comisiones.</div>
									<p v-if="datosTiendas[0]">{{datosTiendas[0].datosExtra.QUINCENA == '1' ? 'Adelanto por ' : ''}}Comisiones del {{datosTiendas[0].datosExtra.FECHA_INICIO}} al {{datosTiendas[0].datosExtra.FECHA_FIN}}</p>
									<div v-for="tienda in datosTiendas">
										<div v-show="existenElementos" class="table-responsive">
											<table class="table table-brief">
												<thead class="thead">
													<tr>
														<th class="now-wrap-th text-center" scope="col">Tienda</th>
														<th class="now-wrap-th text-center" scope="col">Venta s/Imp</th>
														<th class="now-wrap-th text-center" scope="col">Presupuesto</th>
														<th class="now-wrap-th text-center" scope="col">% cumplimiento{{tienda.datosExtra.QUINCENA == '1' ? ' estimado' : ''}}</th>
													</tr>
												</thead>
												<tbody>
													<tr class="table-totals">

														<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">
															<a class="text-black" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.datosExtra.TIENDA.TCLAVE" target="_blank">{{tienda.datosExtra.TIENDA ? tienda.datosExtra.TIENDA.TCLAVE + ' ' + tienda.datosExtra.TIENDA.TNOMBRE : ''}}</a>
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">
															{{tienda.datosExtra.TOTAL_SIN_IMPUESTO | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">
															{{(tienda.datosExtra.PRESUPUESTO ? tienda.datosExtra.PRESUPUESTO : '') | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">
															{{(tienda.datosExtra.PORCENTAJE_CUMPL ? tienda.datosExtra.PORCENTAJE_CUMPL : '') | porcentaje}}
														</td>

													</tr>
												</tbody>
											</table>
										</div>
										<div v-show="existenElementos" class="table-responsive main-table" >
											
											<table class="table" >
												<thead class="thead">
													<tr>
														<th class="now-wrap-th text-center" scope="col"># NUMNOI</th>
														<th class="now-wrap-th text-center" scope="col">Vendedor</th>
														<th class="now-wrap-th text-center" scope="col"># Ventas</th>
														<th class="now-wrap-th text-center" scope="col">Venta s/Imp</th>
														<th class="now-wrap-th text-center" scope="col">Venta c/Imp</th>
														<th class="now-wrap-th text-center" scope="col">Comisión %</th>
														<th v-show="tienda.datosExtra.QUINCENA != '1'" class="now-wrap-th text-center" scope="col">Com Mensual $</th>
														<th class="now-wrap-th text-center" scope="col">% Venta</th>
														<th class="now-wrap-th text-center" scope="col">Adelanto Com $</th>
														<th v-show="tienda.datosExtra.QUINCENA != '1'" class="now-wrap-th text-center" scope="col">Com Restante $</th>
														<th v-show="tienda.datosExtra.QUINCENA != '1'" class="now-wrap-th text-center" scope="col">% Cumpl. Vendedor</th>
														<th class="now-wrap-th text-center" scope="col">Ticket Prom c/Imp</th>
														<th class="now-wrap-th text-center" scope="col">Ticket Prom s/Imp</th>
														<th class="now-wrap-th text-center" scope="col"># Transacciones</th>
														<th v-show="tienda.datosExtra.QUINCENA != '1'" class="now-wrap-th text-center" scope="col">Total $</th>
													</tr>
												</thead>
												<tbody>
													<!-- vendedores -->
													<tr v-for="vendedor in tienda.vendedoresVentas">
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.NUMNOI === '0' ? '' : vendedor.NUMNOI}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.EMPLEADO}}
														</td>
														<!-- <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.NUMERO_VENTAS[0].NUMERO_VENTAS}}
														</td> -->
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.NUMERO_VENTAS}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.VENTA_SIN_IMPUESTO | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.VENTA_CON_IMPUESTO | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PORCENTAJE_COM | porcentaje}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.COM_MENSUAL | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PORCENTAJE_VENTA | porcentaje}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.ADELANTO_COM | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.COM_RESTANTE | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PORCENTAJE_CUMPL | porcentaje}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PROMEDIO_TICKET_C_IMP | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PROMEDIO_TICKET_S_IMP | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.NUM_TRANS}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.COM_RESTANTE | divisa}}
														</td>
													</tr>
													<!-- totales vendedores -->
													<tr class="table-totals">
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="3">
															Total:
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{tienda.datosExtra.TOTAL_SIN_IMPUESTO | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="2">
															
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.VENDEDORES.COM_MENSUAL : '') | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.VENDEDORES.ADELANTO_COM : '') | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.VENDEDORES.COM_RESTANTE : '') | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.VENDEDORES.COM_RESTANTE : '') | divisa}}
														</td>
													</tr>
													<!-- gerentes -->
													<tr v-for="gerente in tienda.gerentesVentas">
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.NUMNOI}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{`${gerente.EMPLEADO} (${gerente.emp_clave === 'GTE' ? 'Gerente' : 'Subgerente'})`}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.VENTA_SIN_IMPUESTO | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.PORCENTAJE_COM | porcentaje}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.COM_MENSUAL | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.ADELANTO_COM | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.COM_RESTANTE | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.COM_RESTANTE | divisa}}
														</td>
													</tr>
													<!-- totales gerentes -->
													<tr class="table-totals">
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="6">
															
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.GERENTES.COM_MENSUAL : '') | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.GERENTES.ADELANTO_COM : '') | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.GERENTES.COM_RESTANTE : '') | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.GERENTES.COM_RESTANTE : '') | divisa}}
														</td>
													</tr>
													<!-- totales generales -->
													<tr class="table-totals">
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="3">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="3">
															Total Comisiones {{tienda.datosExtra.TIENDA ? tienda.datosExtra.TIENDA.TNOMBRE : ''}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.COM_MENSUAL : '') | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.ADELANTO_COM : '') | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.COM_RESTANTE : '') | divisa}}
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td v-show="tienda.datosExtra.QUINCENA != '1'" class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{(tienda.datosExtra.TOTAL ? tienda.datosExtra.TOTAL.COM_RESTANTE : '') | divisa}}
														</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
                                    
								</div>
							</div>
						</div>			
					</div>
					<!--end::Card-->
				</div>
				<!--end::Container-->
			</div>
			<!--end::Entry-->
		</div>
	</div>
	<div class="modal fade" id="modal-imprimir" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="select_tiendas-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content d-flex flex-column"  style="min-height: 80vh;">
				<div class="modal-header">
                    <h5 class="modal-title">Descargar PDF</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<object id="objpdf" type="application/pdf" class="flex-grow-1"> </object>
				<div class="modal-footer">
                    <!-- <button type="button" class="btn btn-primary">Seleccionar todas</button> -->
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>
</div>

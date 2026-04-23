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

    table th, table td {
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

	/* Estilo base del select */
	.select-picker {
	color: #7E8299;
	border: 1px solid #E4E6EF;
	border-radius: 7px;
	padding: 10px 30px 10px 10px;
	appearance: none;
	-webkit-appearance: none;
	-moz-appearance: none;
	background-image: url('data:image/svg+xml,<svg class="" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 50"><path fill="%237E8299" d="M20,0 L0,5 L50,50 L100,5 L80,0 L50,25 L20,0"/>"/></svg>') !important;
	background-repeat: no-repeat;
	background-position: right 10px center;
	background-size: 40px 40px;
	}

	.select-picker option{
	margin: 100px 0 !important;
	font-size: 1.03em !important;
	color: #7E8299 !important;
	min-height: 2em!important;
	}

	.select-picker option:hover {
		box-shadow: 0 0 10px 100px #FFFFFF inset !important;
	}

	.select-picker option:hover{
	background-color: #F3F6F9 !important;
	}

	/* Estilo al seleccionar una opción */
	.select-picker:focus {
	outline: none;
	border-color: #007bff;
	box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
	}

	/* Estilo al pasar el mouse por encima */
	.select-picker:hover {
	border-color: #007bff;
	}

	/* Estilo al abrir el select */
	.select-picker:active, .select-picker:focus {
		border-radius: 7px 7px 0 0;
		/*color: #007bff;*/
	}

	/* Estilo al seleccionar una opción */
	.select-picker option:checked {
	background-color: #F3F6F9;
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
							<select class="mr-2 form-control selectpicker"  @change="getSemanasPorMes" v-model="anio" v-cloak>
								<option v-for="i_anio in anios" :value="i_anio">{{i_anio}}</option>
							</select>
						</div>
						<div class="max-w-300px mt-0 mb-2">
							<select class=" form-control selectpicker" @change="getSemanasPorMes" v-model="mes" v-cloak>
								<option v-for="i_mes in meses" :value="i_mes.mes">{{i_mes.mes}}</option>
							</select>
						</div>
						<div class="max-w-300px mt-0 mb-2 ml-1">
							<select class="form-control select-picker" v-model="semana" id="select-semanas" v-cloak>
								<option v-for="semana in semanas" :value="semana.NO_SEMANA">Semana {{semana.NO_SEMANA}}</option>
							</select>
						</div>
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
				<a href="#" @click="exportarExcel" id="export_excel" v-show="showDownExcelBtn" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Imprimir reportes">
					<i class="icon text-dark-50 flaticon-download-1"></i> Descargar a Excel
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
									<div v-if="!existenElementos" role="alert" class="alert alert-light" v-cloak>Selecciona una tienda, año, mes y semana para consultar las comisiones.</div>
									<p v-if="datosTiendas[0]"> Comisiones del {{datosTiendas[0].datosGenerales.FECHA_INICIO}} al {{datosTiendas[0].datosGenerales.FECHA_FIN}}</p>
									<div v-for="tienda in datosTiendas">
										<div v-show="existenElementos" class="table-responsive">
											<table class="table table-brief">
												<thead class="thead">
													<tr>
														<th class="now-wrap-th text-center" scope="col">Tienda</th>
														<th class="now-wrap-th text-center" scope="col">Venta s/Imp</th>
														<th class="now-wrap-th text-center" scope="col">Presupuesto</th>
														<th class="now-wrap-th text-center" scope="col">% cumplimiento</th>
													</tr>
												</thead>
												<tbody>
													<tr class="table-totals">
														<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">
															<a class="text-black" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.datosGenerales.TIENDA.TCLAVE" target="_blank">{{tienda.datosGenerales.TIENDA ? tienda.datosGenerales.TIENDA.TCLAVE + ' ' + tienda.datosGenerales.TIENDA.TNOMBRE : ''}}</a>
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">
															{{tienda.datosGenerales.TOTAL_SIN_IMPUESTO_GENERAL | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">
															{{(tienda.datosGenerales.PRESUPUESTO_GENERAL ? tienda.datosGenerales.PRESUPUESTO_GENERAL : '') | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap=th p-0">
															{{(tienda.datosGenerales.PORCENTAJE_CUMPLIMIENTO_GENERAL ? tienda.datosGenerales.PORCENTAJE_CUMPLIMIENTO_GENERAL : '') | porcentaje}}
														</td>

													</tr>
												</tbody>
											</table>
										</div>
										<div v-show="existenElementos" class="table-responsive main-table" >
											
											<table class="table" >
												<thead class="thead">
													<tr>
                                                        <th class="now-wrap-th text-center" scope="col">Puesto</th>
														<th class="now-wrap-th text-center" scope="col">No. de empleado</th>
														<th class="now-wrap-th text-center" scope="col">Nombre</th>
														<th class="now-wrap-th text-center" scope="col"># Tickets</th>
														<th class="now-wrap-th text-center" scope="col"># Artículos Vendidos</th>
														<th class="now-wrap-th text-center" scope="col">Presupuesto</th>
														<th class="now-wrap-th text-center" scope="col">Venta s/Imp</th>
														<th class="now-wrap-th text-center" scope="col">Porcentaje individual</th>
                                                        <th class="now-wrap-th text-center" scope="col">Porcentaje departamento</th>
														<th class="now-wrap-th text-center" scope="col">Comisión %</th>
														<th class="now-wrap-th text-center" scope="col">Comsión</th>
													</tr>
												</thead>
												<tbody>
													<!-- vendedores -->
													<tr v-for="vendedor in tienda.vendedoresVentas">
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PUESTO}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.NUMNOI === '0' ? '' : vendedor.NUMNOI}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.NOMBRE}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.NUM_TICKETS}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.NUM_ARTICULOS_VENDIDOS}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PRESUPUESTO | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.VENTA_SIN_IMPUESTO | divisa}}
														</td>
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PORCENTAJE_INDIVIDUAL | porcentaje}}
														</td>
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PORCENTAJE_DEPARTAMENTO | porcentaje}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.PORCENTAJE_COMISION | porcentaje}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{vendedor.COMISION_EFECTIVA | divisa}}
														</td>
													</tr>
													<!-- totales vendedores -->
													<tr class="table-totals">
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="5">
															Total:
														</td>
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															<!--{{tienda.datosGenerales.RESUMEN_VENDEDORES.TOTAL_PRESUPUESTO_SIN_IMPUESTO | divisa}}-->
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{tienda.datosGenerales.RESUMEN_VENDEDORES.TOTAL_VENTA_SIN_IMPUESTO | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="3">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{tienda.datosGenerales.RESUMEN_VENDEDORES.TOTAL_COMISIONES  | divisa}}
														</td>
													</tr>
													<!-- gerentes -->
													<tr v-for="gerente in tienda.gerentesVentas">
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.PUESTO}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.NUMNOI === '0' ? '' : gerente.NUMNOI}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.NOMBRE}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.PRESUPUESTO | divisa}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.VENTA_SIN_IMPUESTO | divisa}}
														</td>
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.PORCENTAJE_INDIVIDUAL | porcentaje}}
														</td>
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.PORCENTAJE_DEPARTAMENTO | porcentaje}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.PORCENTAJE_COMISION | porcentaje}}
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{gerente.COMISION_EFECTIVA | divisa}}
														</td>
													</tr>
													<!-- totales gerentes -->
													<tr class="table-totals">
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="5">
															Total:
														</td>
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															<!--{{tienda.datosGenerales.RESUMEN_GERENTES.TOTAL_PRESUPUESTO_SIN_IMPUESTO | divisa}}-->
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															<!--{{tienda.datosGenerales.RESUMEN_GERENTES.TOTAL_VENTA_SIN_IMPUESTO | divisa}}-->
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="3">
															
														</td>
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{tienda.datosGenerales.RESUMEN_GERENTES.TOTAL_COMISIONES  | divisa}}
														</td>
													</tr>
													<!-- totales generales -->
													<tr class="table-totals">
														<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" colspan="10">
															Total Comisiones {{tienda.datosGenerales.TIENDA ? tienda.datosGenerales.TIENDA.TNOMBRE : ''}}
														</td>
                                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
															{{ tienda.datosGenerales.TOTAL_COMISIONES | divisa}}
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
				<div>
					<div v-show="existenElementos" class="" >
						<table class="table" id="tabla-comisiones-semanales" data-cols-width="10,15,20,15,30,15,15,15,15,15,15" style="display: none;">
							<thead class="thead">
								<tr>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">Semana</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center">Sucursal</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center">Puesto</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">No. de empleado</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">Nombre</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center"># Tickets</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center"># Artículos Vendidos</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center">Presupuesto</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">Venta s/Imp</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">Porcentaje individual</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">Porcentaje departamento</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center">Comisión %</th>
									<th class="now-wrap-th text-center" scope="col" data-a-h="center">Comisión</th>
								</tr>
							</thead>
							<tbody v-for="tienda in datosTiendas">
								<!-- vendedores -->
								<tr v-for="vendedor in tienda.vendedoresVentas">
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										{{semana}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										{{tienda.datosGenerales.TIENDA.TNOMBRE}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{vendedor.PUESTO}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										{{vendedor.NUMNOI === '0' ? '' : vendedor.NUMNOI}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">
										{{vendedor.NOMBRE}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{vendedor.NUM_TICKETS}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{vendedor.NUM_ARTICULOS_VENDIDOS}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{vendedor.PRESUPUESTO}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{vendedor.VENTA_SIN_IMPUESTO}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n">
										{{vendedor.PORCENTAJE_INDIVIDUAL | porcentajeExcel}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n">
										{{vendedor.PORCENTAJE_DEPARTAMENTO | porcentajeExcel}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n">
										{{vendedor.PORCENTAJE_COMISION | porcentajeExcel}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{vendedor.COMISION_EFECTIVA}}
									</td>
								</tr>
								<!-- gerentes -->
								<tr v-for="gerente in tienda.gerentesVentas">
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" >
										{{semana}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										{{tienda.datosGenerales.TIENDA.TNOMBRE}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										{{gerente.PUESTO}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										{{gerente.NUMNOI === '0' ? '' : gerente.NUMNOI}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										{{gerente.NOMBRE}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
										
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{gerente.PRESUPUESTO}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{gerente.VENTA_SIN_IMPUESTO}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n">
										{{gerente.PORCENTAJE_INDIVIDUAL | porcentajeExcel}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n">
										{{gerente.PORCENTAJE_DEPARTAMENTO | porcentajeExcel}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n">
										{{gerente.PORCENTAJE_COMISION | porcentajeExcel}}
									</td>
									<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0"  data-t="n" data-num-fmt="#,##0.00;-#,##0.00">
										{{gerente.COMISION_EFECTIVA}}
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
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
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>
</div>

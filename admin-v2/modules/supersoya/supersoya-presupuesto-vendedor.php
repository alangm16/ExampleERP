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
	.row-totales{
		border-top: 2px solid black !important;
		background-color: white !important;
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
					<div class="max-w-300px mt-0 mb-2 mr-1">
						<select v-model="tienda" v-cloak class="form-control datatable-input">
							<option value="#">Selecciona una tienda</option>
							<option v-for="i_tienda in tiendas" :value="i_tienda.TCLAVE">{{i_tienda.TNOMBRE}}</option>
						</select>
					</div>
					<div class="max-w-300px mt-0 mb-2 mr-1">
						<select v-model="anio" v-cloak class="form-control selectpicker">
							<option v-for="i_anio in anios" :value="i_anio">{{i_anio}}</option>
						</select>
					</div>
					<div class="max-w-300px mt-0 mb-2">
						<select v-model="mes" v-cloak class="form-control selectpicker">
							<option value="#">Selecciona un mes</option>
							<option v-for="i_mes in meses" :value="i_mes.val">{{i_mes.mes}}</option>
						</select>
					</div>
					<a v-on:click="getAllData" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
						<i class="icon text-dark-50 flaticon-search"></i> Filtrar
					</a>
				</div>
			</div>
			<!--end::Info-->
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
	<div>
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container-fluid" v-cloak>
				<!--begin::Card-->
				<div class="">
					<div class="card-header flex-wrap border-0 pt-6 pb-0">
						<div class="card-body p-7" id="card-body" style="padding-top: 0px !important;">
							<div class="row">
								<div class="col-md-12 pr-0">
									<div v-show="existenElementos" class="table-responsive" style="height: 70vh" id="second_table">
										<table class="table" style="height: 50vh">
											<thead class="thead">
												<tr>
													<th class="now-wrap-th text-center" scope="col">Fecha</th>
													<th class="now-wrap-th text-center" scope="col">Día</th>
													<th class="now-wrap-th text-center" scope="col" v-for="vendedor in vendedores">{{vendedor.VENDEDOR_NOMBRE}}</th>
													<th class="now-wrap-th text-center" scope="col">Ventas Directas</th>
													<th class="now-wrap-th text-center" scope="col">%</th>
													<th class="now-wrap-th text-center" scope="col">Ventas Barra</th>
													<th class="now-wrap-th text-center" scope="col">%</th>
													<th class="now-wrap-th text-center" scope="col">Venta dentro del presupuesto</th>
													<th class="now-wrap-th text-center" scope="col">%</th>
													<th class="now-wrap-th text-center" scope="col">Venta TAE</th>
													<th class="now-wrap-th text-center" scope="col">Venta Subtotal</th>
													<th class="now-wrap-th text-center" scope="col">Venta Impuestos</th>
													<th class="now-wrap-th text-center" scope="col">Venta Total</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="(dia, index) in dias">
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														{{dia.FECHA}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														{{dia.NOMBRE_DIA}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" v-for="(venta_v, indexV) in dia.VENTAS_VENDEDORES_DIA">
														${{obtenerVentasVendedorValor(index, indexV)}}<br> {{obtenerVentasVendedorPorcentaje(index, indexV)}}%
													</td>
													<!-- style="min-width: 130px !important;" -->
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														${{obtenerVentasDirectasValor(index)}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														{{obtenerVentasDirectasPorcentaje(index)}}%
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														${{obtenerVentasBarraValor(index)}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														{{obtenerVentasBarraPorcentaje(index)}}%
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														${{obtenerVentasPresupuestoValor(index)}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														{{obtenerVentasPresupuestoPorcentaje(index)}}%
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														${{obtenerVentasTAEValor(index)}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														${{obtenerVentasSubtotal(index)}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														${{obtenerVentasImpuestos(index)}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
														${{obtenerVentasTotal(index)}}
													</td>
												</tr>
												<tr>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0" colspan="2">
														TOTAL
													</td>
													<td v-for="(total, index) in totalesVendedor" class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0" :style="applyStyle(index)">
														${{obtenerVentasVendedorValorTotal(index)}}<br> {{obtenerVentasVendedorPorcentajeTotal(index)}}%
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasDirectasTotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasDirectasPorcentajeTotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasBarraTotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasBarraPorcentajeTotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasDentroPrTotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasDentroPrPorcentajeTotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasTAETotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasSubtotalTotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasImpuestosTotal()}}
													</td>
													<td class="font-size-lg text-center font-weight-boldest row-totales now-wrap-th p-0">
														${{obtenerVentasTotalTotal()}}
													</td>
												</tr>
											</tbody>
										</table>
									</div>
									<div v-if="existenElementos"></div>
									<div v-else class="alert alert-light" role="alert">Selecciona una tienda, año y mes</div>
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
</div>

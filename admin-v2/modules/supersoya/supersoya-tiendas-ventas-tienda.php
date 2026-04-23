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
</style>
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: -5px;">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
				<!--begin::subheader separation-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<!--end::subheader separation-->
				<div class="d-flex align-items-center">
					<!--begin::Data range-->
					<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
						<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
						<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
					</a>
					<!--end::Data range-->
					<a v-on:click="getValores" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
						<i class="icon text-dark-50 flaticon-search"></i> Filtrar
					</a>
				</div>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" @click="descargaExcel()" id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel" v-show="existenElementos">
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
				<div class="card" id="card_body" style="margin-bottom: -30px;">
					<div class="card-body p-7" id="card-body">
						<div class="row">
							<div class="col-md-12 pr-0">

								<div v-show="existenElementos" class="table-responsive" style="height: 70vh" id="second_table">
									<table class="table" style="height: 50vh">
										<thead class="thead">
											<tr>
												<th class="now-wrap-th text-center" scope="col">Tienda</th>
												<th class="now-wrap-th text-center" scope="col">Unidades Vend</th>
												<th class="now-wrap-th text-center" scope="col">Venta c/Imp</th>
												<th class="now-wrap-th text-center" scope="col">IEPS</th>
												<th class="now-wrap-th text-center" scope="col">IVA</th>
												<th class="now-wrap-th text-center" scope="col">Venta s/Imp</th>
												<th class="now-wrap-th text-center" scope="col">Dev c/Imp</th>
												<th class="now-wrap-th text-center" scope="col">Dev IEPS</th>
												<th class="now-wrap-th text-center" scope="col">Dev IVA</th>
												<th class="now-wrap-th text-center" scope="col">Dev s/Imp</th>
												<th class="now-wrap-th text-center" scope="col">Venta Neta</th>
												<th class="now-wrap-th text-center" scope="col">Costo</th>
												<th class="now-wrap-th text-center" scope="col">Utilidad</th>
												<th class="now-wrap-th text-center" scope="col">Margen</th>
												<th class="now-wrap-th text-center" scope="col">Trans</th>
												<th class="now-wrap-th text-center" scope="col">Ticket Prom</th>
											</tr>
										</thead>
										<tbody>
											<tr v-for="tienda in tiendas">
												<td class="font-size-lg text-center font-weight-boldest now-wrap-th">
												<a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.ID_TIENDA">
													{{tienda.NOMBRE_TIENDA}}
												</a>
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													{{tienda.UNIDADESVEND[0].UNIDADES_VENDIDAS}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.VENTAS[0].VENTA_C_IMP}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.VENTAS[0].IEPS}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.VENTAS[0].IVA}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.VENTAS[0].VENTA_S_IMP}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.DEVOLUCIONES[0].DEV_C_IMP}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.DEVOLUCIONES[0].DEV_IEPS}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.DEVOLUCIONES[0].DEV_IVA}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.DEVOLUCIONES[0].DEV_S_IMP}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.VENTA_NETA}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.COSTO[0].COSTO}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.UTILIDAD}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													{{tienda.MARGEN}}%
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													{{tienda.VENTAS[0].MOVIMIENTOS}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{tienda.VENTAS[0].TICKET_PROM}}
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div v-if="!existenElementos" role="alert" class="alert alert-light" v-cloak>Por favor selecciona los filtros para tu búsqueda.</div>
								<div v-show="existenElementos" class="table-responsive" style="height: 0vh" id="excel_table">
									<table class="table" style="height: 0vh">
										<thead class="thead">
											<tr>
												<th class="now-wrap-th text-center" scope="col">Tienda</th>
												<th class="now-wrap-th text-center" scope="col">Unidades Vend</th>
												<th class="now-wrap-th text-center" scope="col">Venta c/Imp</th>
												<th class="now-wrap-th text-center" scope="col">IEPS</th>
												<th class="now-wrap-th text-center" scope="col">IVA</th>
												<th class="now-wrap-th text-center" scope="col">Venta s/Imp</th>
												<th class="now-wrap-th text-center" scope="col">Dev c/Imp</th>
												<th class="now-wrap-th text-center" scope="col">Dev IEPS</th>
												<th class="now-wrap-th text-center" scope="col">Dev IVA</th>
												<th class="now-wrap-th text-center" scope="col">Dev s/Imp</th>
												<th class="now-wrap-th text-center" scope="col">Venta Neta</th>
												<th class="now-wrap-th text-center" scope="col">Costo</th>
												<th class="now-wrap-th text-center" scope="col">Utilidad</th>
												<th class="now-wrap-th text-center" scope="col">Margen</th>
												<th class="now-wrap-th text-center" scope="col">Trans</th>
												<th class="now-wrap-th text-center" scope="col">Ticket Prom</th>
											</tr>
										</thead>
										<tbody>
											<tr v-for="tienda in tiendas">
												<td class="font-size-lg text-center font-weight-boldest now-wrap-th">
												<a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.ID_TIENDA">
													{{tienda.NOMBRE_TIENDA}}
												</a>
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="#,##0" data-a-wrap="true">
													{{tienda.UNIDADESVEND[0].UNIDADES_VENDIDAS.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.VENTAS[0].VENTA_C_IMP.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.VENTAS[0].IEPS.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.VENTAS[0].IVA.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.VENTAS[0].VENTA_S_IMP.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.DEVOLUCIONES[0].DEV_C_IMP.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.DEVOLUCIONES[0].DEV_IEPS.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.DEVOLUCIONES[0].DEV_IVA.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.DEVOLUCIONES[0].DEV_S_IMP.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.VENTA_NETA.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.COSTO[0].COSTO.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.UTILIDAD.toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													{{tienda.MARGEN}}%
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="#,##0" data-a-wrap="true">
													{{tienda.VENTAS[0].MOVIMIENTOS.replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{tienda.VENTAS[0].TICKET_PROM.toString().replace(/[,\s]/g, '')}}
												</td>
											</tr>
										</tbody>
									</table>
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

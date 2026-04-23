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
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: -5px;">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
				<!--begin::subheader separation-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<!--end::subheader separation-->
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
				<div class="row ml-1">
					<div class="col-lg-12 col-md-9 col-sm-12">
						<select class="form-control selectpicker" v-model="select_rango">
							<option :value = "{selected: 'd'}" selected="selected">Día</option>
							<option :value = "{selected: 's'}" >Semana</option>
							<option :value = "{selected: 'm'}" >Mes</option>
							<option :value = "{selected: 'a'}" >Año</option>
						</select>	
					</div>
				</div>
				<a v-on:click="getCantidades" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
					<i class="icon text-dark-50 flaticon-search"></i> Filtrar
				</a>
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
				<div class="card card-custom" style="margin-bottom: -30px;">
					<div class="card-body p-7 w-100" id="card-body">
						<div class="row">
							<div class="col-md-12 pr-0">

								<div v-show="existenElementos" class="table-responsive" style="height: 65vh" id="second_table">
									<table class="table" style="height: 50vh">
										<thead class="thead">
											<tr>
												<th class="now-wrap-th text-center" scope="col">Fecha</th>
												<th class="now-wrap-th text-center" scope="col">Total Unidad</th>
												<th class="now-wrap-th text-center" scope="col">Total Valor</th>
												<th v-for="tienda in tiendas" class="now-wrap-th text-center" scope="col">
												<a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.TCLAVE">{{tienda.TNOMBRE}}</a></th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td class="font-size-lg text-center font-weight-boldest">Total Unidad</td>
												<td class="font-size-lg text-center font-weight-boldest">
													{{obtener_valor_sumatorias('cantidad')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{obtener_valor_sumatorias('valor')}}
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center">
													{{obtener_unidad_tienda(indext)}} 
												</td>
											</tr>
											<tr>
												<td class="font-size-lg text-center font-weight-boldest">Total Valor</td>
												<td class="font-size-lg text-center font-weight-boldest">
													{{obtener_valor_sumatorias('cantidad')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													${{obtener_valor_sumatorias('valor')}}
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center">
													{{obtener_valor_tienda(indext)}}
												</td>
											</tr>
											<tr v-for="(dia,indexd) in dias">
												<td class="font-size-lg text-center font-weight-boldest now-wrap-th">
													<div v-if="select_rango.selected != 'd'">
													{{numeroATexto(dia.ATMFECHA.toString(), 2022)}}</div>
													<div v-else>
													{{numeroATexto(dia.DIA.toString(), 2022)}}</div>
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													<!-- holas -->
													<div v-if="select_rango.selected != 'd'">
													{{dia.TOTAL_DIA[indexd].TOTAL_TOTAL_CANTIDAD}}</div>
													<div v-else>
													{{dia.TOTAL_DIA[0].TOTAL_TOTAL_CANTIDAD}}</div>
												</td>
												<td class="font-size-lg text-center font-weight-boldest">
													<div v-if="select_rango.selected != 'd'">
													${{dia.TOTAL_DIA[indexd].TOTAL_TOTAL_PRECIO}}</div>
													<div v-else>
													${{dia.TOTAL_DIA[0].TOTAL_TOTAL_PRECIO}}</div>
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center font-weight-boldest">
													<div v-if="checkFiltro == 'unidad'">{{obtener_unidad_tienda_en_rango(indext, indexd)}}</div>
													<div v-else-if="checkFiltro == 'valor'">${{obtener_valor_tienda_en_rango(indext, indexd)}}</div>
												</td>
											</tr>
											<tr>
											<tr v-for="(diaR, indexR) in diasRest">
												<td class="font-size-lg text-center now-wrap-th">
													{{diaR.ATMFECHA}}
												</td>
												<td class="font-size-lg text-center">
													{{obtener_sumatoria_dia_proyeccion(indexR, 'cantidad')}}
												</td>
												<td class="font-size-lg text-center">
													${{obtener_sumatoria_dia_proyeccion(indexR, 'valor')}}
												</td>
												<td v-for="proyec in diaR.TOTALES" class="font-size-lg text-center">
													<div v-if="checkFiltro == 'unidad'">{{proyec.UNIDAD}} numero</div>
													<div v-else-if="checkFiltro == 'valor'">${{proyec.PRECIO}}</div>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div v-if="checkFiltro == 'unidad'" v-show="existenElementos" class="table-responsive" style="height: 0vh" id="main_table">
									<table class="table table-striped" style="height: 50vh">
									<tr v-for="(diaR, indexR) in diasRest">
												<td class="font-size-lg text-center">
													{{diaR.ATMFECHA}}
												</td>
												<td class="font-size-lg text-center">
													{{obtener_sumatoria_dia_proyeccion(indexR, 'cantidad')}}
												</td>
												<td class="font-size-lg text-center" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{obtener_sumatoria_dia_proyeccion(indexR, 'valor')}}
												</td>
												<td v-for="proyec in diaR.TOTALES" class="font-size-lg text-center" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													<div v-if="checkFiltro == 'unidad'">{{proyec.UNIDAD.toString().replace(/[,\s]/g, '')}}</div>
													<div v-else-if="checkFiltro == 'valor'">{{proyec.PRECIO.toString().replace(/[,\s]/g, '')}}</div>
												</td>
												<tr>
												<td>Filtro: {{checkFiltro}}</td>
											</tr>
											<tr>
											  <td>Rango: {{select_rango.selected}}</td>
											</tr>
											<tr>
												<td v-if="dias.length > 1">Rango de dias: {{dias[0][1]}} a {{dias[dias.length - 1][1]}}</td>	
											</tr>
											</tr>
										<thead class="thead-dark">
											<tr>
												<th class="now-wrap-th text-center" scope="col">Fecha</th>
												<th class="now-wrap-th text-center" scope="col">Total Unidad</th>
												<th class="now-wrap-th text-center" scope="col">Total Valor</th>
												<th v-for="tienda in tiendas" class="now-wrap-th text-center" scope="col">
												<a class="text-white" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.TCLAVE">{{tienda.TNOMBRE}}</a></th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td class="font-size-lg text-center font-weight-boldest">Total Unidad</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n"  data-a-wrap="true">
													{{obtener_valor_sumatorias('cantidad').toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n"  data-a-wrap="true">
													{{obtener_valor_sumatorias('valor').toString().replace(/[,\s]/g, '')}}
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center" data-t="n"  data-a-wrap="true">
													{{obtener_unidad_tienda(indext).toString().replace(/[,\s]/g, '')}}
												</td>

											</tr>
											<tr>
												<td class="font-size-lg text-center font-weight-boldest">Total Valor este</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n"  data-a-wrap="true">
													{{obtener_valor_sumatorias('cantidad').toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n"  data-a-wrap="true">
													{{obtener_valor_sumatorias('valor').toString().replace(/[,\s]/g, '')}}
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center" data-t="n"  data-a-wrap="true">
													{{obtener_valor_tienda(indext).toString().replace(/[,\s]/g, '')}}
												</td>
											</tr>
											<tr v-for="(dia,indexd) in dias">
												<td class="font-size-lg text-center font-weight-boldest">
													<div v-if="select_rango.selected != 'd'">
													{{numeroATexto(dia.ATMFECHA.toString(), 2022)}}</div>
													<div v-else>
													{{numeroATexto(dia.DIA.toString(), 2022)}}</div>
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n"  data-a-wrap="true">
													<div v-if="select_rango.selected != 'd'">
													{{dia.TOTAL_DIA[indexd].TOTAL_TOTAL_CANTIDAD.replace(/[,\s]/g, '')}}</div>
													<div v-else>
													{{dia.TOTAL_DIA[0].TOTAL_TOTAL_CANTIDAD.replace(/[,\s]/g, '')}}</div>
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" >
													<div v-if="select_rango.selected != 'd'">
													{{dia.TOTAL_DIA[indexd].TOTAL_TOTAL_PRECIO.replace(/[,\s]/g, '')}}</div>
													<div v-else>
													{{dia.TOTAL_DIA[0].TOTAL_TOTAL_PRECIO.replace(/[,\s]/g, '')}}</div>
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center font-weight-boldest" data-t="n"  data-a-wrap="true">
													<div v-if="checkFiltro == 'unidad'">{{obtener_unidad_tienda_en_rango(indext, indexd).toString().replace(/[,\s]/g, '')}}</div>
													<div v-else-if="checkFiltro == 'valor'">{{obtener_valor_tienda_en_rango(indext, indexd).toString().replace(/[,\s]/g, '')}}</div>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div v-if="checkFiltro == 'valor'" v-show="existenElementos" class="table-responsive" style="height: 0vh" id="main_table">
									<table class="table table-striped" style="height: 50vh">
									<tr v-for="(diaR, indexR) in diasRest">
												<td class="font-size-lg text-center">
													{{diaR.ATMFECHA}}
												</td>
												<td class="font-size-lg text-center">
													{{obtener_sumatoria_dia_proyeccion(indexR, 'cantidad')}}
												</td>
												<td class="font-size-lg text-center" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{obtener_sumatoria_dia_proyeccion(indexR, 'valor')}}
												</td>
												<td v-for="proyec in diaR.TOTALES" class="font-size-lg text-center" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													<div v-if="checkFiltro == 'unidad'">{{proyec.UNIDAD.toString().replace(/[,\s]/g, '')}}</div>
													<div v-else-if="checkFiltro == 'valor'">{{proyec.PRECIO.toString().replace(/[,\s]/g, '')}}</div>
												</td>
												<tr>
												
											</tr>
											<tr>
											<td>Filtro: {{checkFiltro}}</td>
											</tr>
											<tr>
											  <td>Rango: {{select_rango.selected}}</td>
											</tr>
											<tr>
												<td v-if="dias.length > 1">Rango de dias: {{dias[0][1]}} a {{dias[dias.length - 1][1]}}</td>	
											</tr>
											</tr>
										<thead class="thead-dark">
											<tr>
												<th class="now-wrap-th text-center" scope="col">Fecha</th>
												<th class="now-wrap-th text-center" scope="col">Total Unidad</th>
												<th class="now-wrap-th text-center" scope="col">Total Valor</th>
												<th v-for="tienda in tiendas" class="now-wrap-th text-center" scope="col">
												<a class="text-white" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.TCLAVE">{{tienda.TNOMBRE}}</a></th>
												<!-- <td class="font-size-lg text-center">Filtro</td>
												<td class="font-size-lg text-center">Rango</td>
												<td class="font-size-lg text-center">Rango de dias</td> -->
											</tr>
										</thead>
										<tbody>
											<tr>
												<td class="font-size-lg text-center font-weight-boldest">Total Unidad</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{obtener_valor_sumatorias('cantidad').toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{obtener_valor_sumatorias('valor').toString().replace(/[,\s]/g, '')}}
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{obtener_unidad_tienda(indext).toString().replace(/[,\s]/g, '')}}
												</td>

											</tr>
											<tr>
												<td class="font-size-lg text-center font-weight-boldest">Total Valor este</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{obtener_valor_sumatorias('cantidad').toString().replace(/[,\s]/g, '')}}
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{obtener_valor_sumatorias('valor').toString().replace(/[,\s]/g, '')}}
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													{{obtener_valor_tienda(indext).toString().replace(/[,\s]/g, '')}}
												</td>
												<!-- <td class="font-size-lg text-center">{{checkFiltro}}</td>
												<td class="font-size-lg text-center">{{select_rango.selected}}</td>
												<td class="font-size-lg text-center" v-if="dias.length > 1">De: {{dias[0][1]}} a {{dias[dias.length - 1][1]}}</td> -->
											</tr>
											<tr v-for="(dia,indexd) in dias">
												<td class="font-size-lg text-center font-weight-boldest">
													<div v-if="select_rango.selected != 'd'">
													{{numeroATexto(dia.ATMFECHA.toString(), 2022)}}</div>
													<div v-else>
													{{numeroATexto(dia.DIA.toString(), 2022)}}</div>
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="#,##0" data-a-wrap="true">
													<div v-if="select_rango.selected != 'd'">
													{{dia.TOTAL_DIA[indexd].TOTAL_TOTAL_CANTIDAD.replace(/[,\s]/g, '')}}</div>
													<div v-else>
													{{dia.TOTAL_DIA[0].TOTAL_TOTAL_CANTIDAD.replace(/[,\s]/g, '')}}</div>
												</td>
												<td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)">
													<div v-if="select_rango.selected != 'd'">
													{{dia.TOTAL_DIA[indexd].TOTAL_TOTAL_PRECIO.replace(/[,\s]/g, '')}}</div>
													<div v-else>
													{{dia.TOTAL_DIA[0].TOTAL_TOTAL_PRECIO.replace(/[,\s]/g, '')}}</div>
												</td>
												<td v-for="(tienda, indext) in tiendas" class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
													<div v-if="checkFiltro == 'unidad'">{{obtener_unidad_tienda_en_rango(indext, indexd).toString().replace(/[,\s]/g, '')}}</div>
													<div v-else-if="checkFiltro == 'valor'">{{obtener_valor_tienda_en_rango(indext, indexd).toString().replace(/[,\s]/g, '')}}</div>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								
							</div>
						</div>
						<div v-if="existenElementos"></div>
						<div v-else class="alert alert-light" role="alert">No hay ventas disponibles para la fecha elegida</div>
					</div>			
					<!--end::Card-->
				</div>
				<!--end::Container-->
			</div>
			<!--end::Entry-->
		</div>
	</div>
</div>

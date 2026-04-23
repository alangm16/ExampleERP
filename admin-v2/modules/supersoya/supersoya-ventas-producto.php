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
	.fix-scroll-x{
		position: sticky;
		top: 0px;
		left: 0px;
		z-index: 10;
		background-color: white;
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
<div class="d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar a Página Anterior">
					<i class="far fa-caret-square-left"></i>
				</a>
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">({{id}}) {{IDESC}}</span>
				</div>&nbsp;&nbsp;&nbsp;
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<div class="max-w-300px mt-0 mb-2 mr-1">
					<select  v-model="select_rango" class="form-control selectpicker">
						<option :value = "{selected: 'd'}">Día</option>
						<option :value = "{selected: 's'}">Semana</option>
						<option :value = "{selected: 'm'}" selected>Mes</option>
						<option :value = "{selected: 'a'}">Año</option>
					</select>	
				</div>
				<div class="max-w-300px mt-0 mb-2 mr-1">
					<select class="form-control selectpicker" v-model="select_mostrar">
						<option :value = "{selected: 'u'}">Unidad</option>
						<option :value = "{selected: 'v'}">Valor</option>
					</select>
				</div>
				<!--begin::Data range-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
					<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
					<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
				</a>&nbsp;&nbsp;
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<!--end::Data range-->
				<button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="obtener_ventas_del_producto" id="botonBuscar">
					<span>
						<i class="icon text-dark-50 flaticon-search"></i>
						<span>Filtrar</span>
					</span>
				</button>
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
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom" id="card_body">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-producto&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active">
									<span class="nav-icon">
										<i class="fas fa-truck"></i>
									</span>
									<span class="nav-text font-size-lg">Ventas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-kardex&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Kardex</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-controles&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="far fa-keyboard"></i>
									</span>
									<span class="nav-text font-size-lg">Controles</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-precio&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-money-check-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Precio</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-existencias-productos&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-boxes"></i>
									</span>
									<span class="nav-text font-size-lg">Existencias</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-ventas-grafico&menu=supersoya-ventas_&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas la-chart-pie"></i>
									</span>
									<span class="nav-text font-size-lg">Graficos</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--Begin::Flex-->
				<div class="flex-wrap border-0 pt-0 pb-0">
					<div class="card-body p-7" id="card body">
					<div class="row" id="both_tables">
						<div v-show="rangosOrden.length > 0 && select_rango.selected == rango_seleccionado" class="pl-0 ">
							<div class="table-responsive" style="height: 60vh" id="second_table">
								<table class="table" style="height: 50vh">
									<thead class="thead">
										<tr>
											<th class="font-size-lg now-wrap-th" scope="col" style="position: sticky;top: 0px;left: 0px;z-index: 15;background-color: white;">Nombre</th>
											<th class="now-wrap-th text-center" scope="col">Total</th>
											<th v-for="rango in rangosOrden" class="now-wrap-th text-center" style="text-transform: capitalize;" scope="col">{{numeroATexto(rango)}}</th>
										</tr>
									</thead>
									<tbody>
											<div v-if="select_mostrar.selected == 'u'">	
												<tr>
													<th class="now-wrap-th p-0 fix-scroll-x col-1" scope="row">Total Unidad</th>
													<td class="text-center font-weight-boldest now-wrap-th p-0">
														{{sucursal_total_unidades}} 
													</td>
													<!-- <td class="text-center font-weight-boldest" v-for="total in total_unidades_rango"> -->
													<td class="text-center font-weight-boldest col-1" v-for="total in rangosOrden">
														{{obtenerTotalUnidad(total)}} 
													</td>
												</tr>
											</div>
											<div v-if="select_mostrar.selected == 'v'">
												<tr>
													<th class="now-wrap-th p-0 fix-scroll-x" scope="row">Total Valor</th>
													<td class="text-center font-weight-boldest now-wrap-th p-0">
														${{dos_decimales(sucursal_total_valor)}} 
													</td>
													<!-- <td class="text-center font-weight-boldest" v-for="total2 in total_valor_rango"> -->
													<td class="text-center font-weight-boldest" v-for="total2 in rangosOrden">
														${{obtenerTotalValor(total2)}}
													</td>
												</tr>
											</div>
										<tr v-for="(sucursal, index) in sucursales">
											<th class="now-wrap-th p-0 fix-scroll-x" scope="row"><a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + sucursal.ID">{{sucursal.NOMBRE}}</a></th>
											<td class="text-center td-hover font-weight-boldest now-wrap-th p-0" v-bind:title="sucursal.NOMBRE">
												<div v-if="select_mostrar.selected == 'u'">	
													{{sucursal.TOTAL_UNIDAD_DE_SUCURSAL}} 
												</div>
												<div v-if="select_mostrar.selected == 'v'">	
													{{dos_decimales(sucursal.TOTAL_VALOR_DE_SUCURSAL)}}
												</div>
											</td>
											<td data-toggle="tooltip" v-bind:title="sucursal.NOMBRE" v-for="(rango, indext) in rangosOrden" class="text-center td-hover now-wrap-th p-0">
												<div v-if="select_mostrar.selected == 'u'">	
													{{obtener_total_unidades_de_semana(sucursal.ID, rango)}} 
												</div>
												<div v-if="select_mostrar.selected == 'v'">	
													{{obtener_total_valor_de_semana(sucursal.ID, rango)}}
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="table-responsive" style="height: 0vh" id="second_table_excel">
								<table class="table" style="height: 50vh">
									<tr>
										<td>Filtro: {{filtro}}</td>
									</tr>
									<tr>
										<td>Rango: {{rangofechas}}</td>
									</tr>
									<tr>
										<td >Rango de dias: {{fechainicio}} a {{fechafin}}</td>	
									</tr>
									<thead class="thead">
										<tr>
											<th class="font-size-lg now-wrap-th" scope="col">Nombre</th>
											<th class="now-wrap-th text-center" scope="col">Total</th>
											<th v-for="rango in rangosOrden" class="now-wrap-th text-center" style="text-transform: capitalize;" scope="col">{{numeroATexto(rango)}}</th>
										</tr>
									</thead>
									<tbody>
											<div v-if="select_mostrar.selected == 'u'">	
												<tr>
													<th class="now-wrap-th p-0" scope="row">Total Unidad</th>
													<td class="text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="0.00" data-a-wrap="true">
														{{sucursal_total_unidades}}
													</td>
													<td class="text-center font-weight-boldest now-wrap-th p-0" v-for="total in total_unidades_rango" data-t="n" data-num-fmt="0.00" data-a-wrap="true">
														{{total}}
													</td>
												</tr>
											</div>
											<div v-if="select_mostrar.selected == 'v'">
												<tr>
													<th class="now-wrap-th p-0" scope="row">Total Valor</th>
													<td class="text-center font-weight-boldest now-wrap-th p-0" data-t="n" data-num-fmt="0.00" data-a-wrap="true">
														{{sucursal_total_valor}}
													</td>
													<td class="text-center font-weight-boldest now-wrap-th p-0" v-for="total2 in total_valor_rango" data-t="n" data-num-fmt="0.00" data-a-wrap="true">
														{{total2}}
													</td>
												</tr>
											</div>
										<tr v-for="(sucursal, index) in sucursales">
											<th class="now-wrap-th p-0" scope="row"><a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + sucursal.ID">{{sucursal.NOMBRE}}</a></th>
											<td class="text-center td-hover font-weight-boldest now-wrap-th p-0" v-bind:title="sucursal.NOMBRE" data-t="n" data-num-fmt="0.00" data-a-wrap="true">
												<div v-if="select_mostrar.selected == 'u'">	
													{{sucursal.TOTAL_UNIDAD_DE_SUCURSAL}}
												</div>
												<div v-if="select_mostrar.selected == 'v'">	
													{{sucursal.TOTAL_VALOR_DE_SUCURSAL}}
												</div>
											</td>
											<td data-toggle="tooltip" v-bind:title="sucursal.NOMBRE" v-for="(rango, indext) in rangosOrden" class="text-center td-hover now-wrap-th p-0" data-t="n" data-num-fmt="0.00" data-a-wrap="true">
												<div v-if="select_mostrar.selected == 'u'">	
													{{obtener_total_unidades_de_semana(sucursal.ID, rango)}}
												</div>
												<div v-if="select_mostrar.selected == 'v'">	
													{{obtener_total_valor_de_semana(sucursal.ID, rango)}}
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<!--End: Table-->
						<div v-if="select_rango.selected == '' && rangosOrden.length == 0" class="alert alert-light" role="alert">
							Elije un tipo de rango, un rango de fechas y presiona Buscar. <b>No cambiar el Tipo de rango </b> a menos que se desee realizar una nueva consulta.
						</div>
						<div v-if="select_rango.selected != '' && rangosOrden.length == 0 && !flag_busqueda" class="alert alert-light" role="alert">
							No se encontraron ventas para este producto en el rango de fechas definido.
						</div>
						<div v-if="!flag_busqueda && select_rango.selected != rango_seleccionado" class="alert alert-light" role="alert">
							Se ha cambiado el tipo de rango. La tabla se eliminará cada que se cambie el tipo de rango.
						</div>
					</div>
					</div>
					<!--end::Card body-->
				</div>
				<!--end::Flex-->
            </div>
			<!--end::Card-->
        </div>
		<!--end::Container-->
    </div>
	<!--end::Entry-->
</div>
<?= $_REQUEST['iclave'] ? '<script>var id = '.$_REQUEST['iclave'].';</script>' : '<script>var id = null; </script>'?>
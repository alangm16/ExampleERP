<!-- Content -->
<diV id="vue-content" class="content flex-column-fluid py-0"  style="margin-top: -4vh;" v-cloak>
    <div class="container-fluid">
        <div class="card card-custom custom-margin card-body">
			<div class="d-flex">
				<!--begin: Pic-->
				<div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">
					<div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
						<span class="font-size-h3 symbol-label font-weight-boldest">{{iniciales}}
					</div>
				</div>
				<!--end: Pic-->
				<!--begin: Info-->
				<div class="flex-grow-1">
					<!--begin: Title-->
					<div class="d-flex align-items-center justify-content-between flex-wrap">
						<div class="mr-3">
							<!--begin::Name-->
							<a  class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">{{info}}
							    <i class="flaticon2-correct text-success icon-md ml-2"></i>
                            </a>
							<!--end::Name-->
							<!--begin::Contacts-->
							<div class="d-flex flex-wrap my-2">
								<a class="text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                    <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">								
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M21,12.0829584 C20.6747915,12.0283988 20.3407122,12 20,12 C16.6862915,12 14,14.6862915 14,18 C14,18.3407122 14.0283988,18.6747915 14.0829584,19 L5,19 C3.8954305,19 3,18.1045695 3,17 L3,8 C3,6.8954305 3.8954305,6 5,6 L19,6 C20.1045695,6 21,6.8954305 21,8 L21,12.0829584 Z M18.1444251,7.83964668 L12,11.1481833 L5.85557487,7.83964668 C5.4908718,7.6432681 5.03602525,7.77972206 4.83964668,8.14442513 C4.6432681,8.5091282 4.77972206,8.96397475 5.14442513,9.16035332 L11.6444251,12.6603533 C11.8664074,12.7798822 12.1335926,12.7798822 12.3555749,12.6603533 L18.8555749,9.16035332 C19.2202779,8.96397475 19.3567319,8.5091282 19.1603533,8.14442513 C18.9639747,7.77972206 18.5091282,7.6432681 18.1444251,7.83964668 Z" fill="#000000" />
                                                <circle fill="#000000" opacity="0.3" cx="19.5" cy="17.5" r="2.5" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>{{correo}}
                                </a>
							</div>
							<!--end::Contacts-->
						</div>
                        <div  class=" d-flex justify-content-center flex-row my-lg-0 my-1">
                            <input v-model="fecha_inicial" type="date" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Fecha inicial del reporte">
                            <input v-model="fecha_final" type="date"  class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Fecha final de búsqueda">
                            <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" @click="ejecutar_busqueda()">
                                Buscar
                            </a>
						</div>
					</div>
					<!--end: Title-->
					<!--begin: Content-->
					<div class="d-flex align-items-center flex-wrap justify-content-between">
						<div class="d-flex flex-wrap align-items-center py-2">
							<div class="d-flex align-items-center mr-10">
								<div class="mr-6">
									<div class="font-weight-bold mb-2 text-center">
                                        Reporte de ventas eternas
                                    </div>
								</div>
							</div>
						</div>
					</div>
					<!--end: Content-->
				</div>
				<!--end: Info-->
			</div>
        </div>
    </div>
</div>

<div class="separator separator-solid my-2">
</div>

<!--begin: Items-->
<div class="d-flex align-items-center flex-wrap" v-cloak>
    <div class="container-fluid">
        <div class="card card-custom gutter-b" >
            <!--begin::Header-->
            <div class="card-header card-header-tabs-line">
                <div class="w-100">
                    <div class="row align-items-center">
                        <div class="col-md-7 col-sm-7 card-toolbar">
                            <ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" data-toggle="tab" href="#view_tab_analisis">
                                        <span class="nav-text">Estadísticas de ventas</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body px-0" >
                    <div class="tab-content" >
                        <div class="tab-pane active" id="view_tab_analisis" role="tabpanel">
                            <div>
                                <div class="row" v-cloak>
                                    <div class="col-6 px-8">			                    
                                        <div id="grafica_productos_mas_vendidos"></div>
                                    </div>	
                                    <div class="col-6 px-8">				                    
                                        <div id="grafica_productos_menos_vendidos"></div>
                                    </div>
                                </div>
                                <div class="row mt-5" v-cloak>
                                    <div class="font-weight-bold mb-2 text-center w-100">
                                        <br><h3 class="nav-text">RECAUDACIÓN POR MES</h3>
                                    </div>	
                                    <div class="col-12 px-10" >				                    
                                        <div id="grafica_recaudacion_mes"></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="container-fluid my-auto" v-cloak>
                                        <div class="mb-6" >
                                            <div class="font-weight-bold mb-2 text-center mt-5 mb-2">
                                                <br><h3 class="nav-text">VENTAS POR CLIENTE</h3>
                                            </div>
                                                <table id="datatable-clientes" class="table table-separate  table-head-custom table-checkable">
                                                    <thead  class="bg-white" style="top: 95px;">
                                                        <tr>
                                                            <th style="width: 10%!important;">ID</th>
                                                            <th style="width: 20%!important;">Nombre</th>
                                                            <th style="width: 30%!important;">Informacion general</th>
                                                            <th style="width: 20%!important;">Compras</th>
                                                            <th style="width: 20%!important;">Total</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            <div class="scrollable-card-perfil-view" style="height: 46vh!important; max-height: 46vh!important; overflow-y: auto;">
                                                <table id="datatable-ventas" class="table table-separate  table-head-custom table-checkable">
                                                    <template v-if="ven_clientes.length > 0">
                                                        <tr role="row" class="odd" v-for="cliente in ven_clientes">
                                                            <td style="width: 10%!important;">
                                                                <div class="font-weight-bold font-size-lg"> {{cliente.ID}} </div>
                                                            </td>
                                                            <td style="width: 20%!important;">
                                                                <div class="font-weight-bold font-size-lg"> {{cliente.NOMBRE}} </div>
                                                            </td>
                                                            <td style="width: 30%!important;">
                                                                <span style="width: 250px;">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="ml-4">
                                                                            <div class="text-dark-75 font-weight-bold font-size-lg mb-0" v-if="cliente.EMAIL">Email: {{cliente.EMAIL}}</div>
                                                                            <div href="#" class="text-muted font-weight-bold text-hover-primary" v-if="cliente.TELEFONO_1">Telefono: {{cliente.TELEFONO_1}}</div>
                                                                            <a href="#" class="text-muted font-weight-bold text-hover-primary" v-if="cliente.DIRECCION">Direccion: {{cliente.DIRECCION}}</a>
                                                                        </div>
                                                                    </div>
                                                                </span>
                                                            </td>
                                                            <td style="width: 20%!important;">
                                                                <div class="font-weight-bold font-size-lg mb-0"> {{cliente.COMPRAS}} </div>
                                                            </td>
                                                            <td style="width: 20%!important;">
                                                                <div class="font-weight-bold font-size-lg mb-0"> {{cliente.TOTAL}} </div>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td colspan="4" class="text-center">
                                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </table>
                                            </div>
                                            <!-- Start of Pagination -->
                                            <div class="col-12" v-if="ven_clientes.length > 0">
                                                <!--begin::Pagination-->
                                                <div class="d-flex justify-content-center align-items-center flex-wrap">
                                                    <div class="d-flex flex-wrap py-2 mr-3">
                                                        <div class="ml-2 my-auto">
                                                            Ver
                                                        </div>
                                                        <!-- Select de registros visibles por página en tabla-->
                                                        <div class="mr-6 my-auto ml-3">
                                                            <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                                                <option :value="null">Todos</option>
                                                                <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                            </select>
                                                        </div>
                                                        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                                        </a>
                                                        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                                        </a>
                                                        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
                                                        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                                            Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                                        </a>
                                                        <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            <!--end:: Pagination-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" v-cloak>
                                    <div class="font-weight-bold mb-2 text-center mt-5 w-100">
                                        <br><h3 class="nav-text">VENTAS POR SEMANA</h3>
                                    </div>	
                                    <div class="col-12 px-10" >				                    
                                        <div id="grafica_ventas_semana"></div>
                                    </div>
                                </div>
                                <div class="row" >
                                        <div class="container-fluid my-auto pb-5" v-cloak>
                                            <div class="font-weight-bold mb-2 text-center mt-5 mb-1">
                                                <h3 class="nav-text">VENTAS POR EMPLEADO</h3>
                                            </div>
                                            <table id="datatable-empleados" class="table table-separate  table-head-custom table-checkable">
                                                <thead  class="bg-white" style="top: 95px;">
                                                    <tr>
                                                        <th style="width: 15%!important;">ID</th>
                                                        <th style="width: 35%!important;">Nombre</th>
                                                        <th style="width: 30%!important;">Email</th>
                                                        <th style="width: 20%!important;">Ventas</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                            <div class="scrollable-card-perfil-view" style="max-height: 46vh!important;">
                                                <table id="datatable-ventass" class="table table-separate  table-head-custom table-checkable">
                                                        <template v-if="ven_empleado.length > 0">
                                                            <tr role="row" class="odd" v-for="empleado in ven_empleado">
                                                                <td style="width: 15%!important;">
                                                                    <div class="font-weight-bold font-size-lg"> {{empleado.ID}} </div>
                                                                </td>
                                                                <td style="width: 35%!important;">
                                                                    <div class="font-weight-bold font-size-lg"> {{empleado.NOMBRE}} </div>
                                                                </td>
                                                                <td style="width: 30%!important;">
                                                                    <div class="font-weight-bold font-size-lg mb-0"> {{empleado.EMAIL}} </div>
                                                                </td>
                                                                <td style="width: 20%!important;">
                                                                    <div class="font-weight-bold font-size-lg mb-0"> {{empleado.VENTAS}} </div>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="4" class="text-center">
                                                                    <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                                    <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                </div>
                            </div>								
                                <div class="row">
                                    <div class="container-fluid my-auto" v-cloak>
                                        <div class="mb-6">
                                            <div class="font-weight-bold mb-2 text-center mt-5 mb-2">
                                                <br><h3 class="nav-text">RECAUDIACIÓN Y TARIFAS</h3>
                                            </div>
                                            <table id="datatable-ventas" class="table table-separate table-head-custom table-checkable">
                                                <thead class="bg-white" style="top: 95px;">
                                                    <tr>
                                                        <th style="width: 27%!important;">Producto</th>
                                                        <th style="width: 20%!important;">Número de Ventas</th>
                                                        <th style="width: 32%!important;">Recaudación de Ventas</th>
                                                        <th style="width: 21%!important;">Tarifa Promedio</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                            <div class="scrollable-card-perfil-view" style="height: 46vh!important; max-height: 46vh!important; overflow-y: auto;">
                                                <table id="datatable-ventas-externas" class="table table-separate table-head-custom table-checkable">
                                                     <template v-if="ven_externas.length > 0">
                                                        <tr v-for="venta in ven_externas" :key="venta.PRODUCTO">
                                                            <td style="width: 30%!important;">{{ venta.PRODUCTO }}</td>
                                                            <td style="width: 20%!important;">{{ venta.NUMERO_VENTAS }}</td>
                                                            <td style="width: 30%!important;">${{ venta.RECAUDACION_VENTAS }}</td>
                                                            <td style="width: 20%!important;">${{ venta.TARIFA_PROMEDIO }}</td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td colspan="4" class="text-center">
                                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </table>
                                            </div>
                                            <!-- Start of Pagination -->
                                            <div class="col-12" v-if="ven_externas.length > 0">
                                                <!--begin::Pagination-->
                                                <div class="d-flex justify-content-center align-items-center flex-wrap">
                                                    <div class="d-flex flex-wrap py-2 mr-3">
                                                        <div class="ml-2 my-auto">
                                                            Ver
                                                        </div>
                                                        <!-- Select de registros visibles por página en tabla-->
                                                        <div class="mr-6 my-auto ml-3">
                                                            <select @change="cambiar_cantidad_registros_ventas" class="form-control form-control-sm form-control-solid px-6" v-model="cantidad_registros_elegida_ventas" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                                                <option :value="null">Todos</option>
                                                                <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                            </select>
                                                        </div>
                                                        <a @click="mover_pagina_ventas(1)" v-bind:class="(pagina_actual_ventas == 1) ? 'disabled' : ''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                                        </a>
                                                        <a @click="mover_pagina_ventas(pagina_actual_ventas - 1)" v-bind:class="(pagina_actual_ventas == 1) ? 'disabled' : ''" class="btn btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                                        </a>
                                                        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual_ventas}} de {{total_de_paginas_ventas}}</span>
                                                        <a @click="mover_pagina_ventas(pagina_actual_ventas + 1)" v-bind:class="(pagina_actual_ventas == total_de_paginas_ventas) ? 'disabled' : ''" class="btn btn-sm btn-light mr-2 my-1">
                                                            Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                                        </a>
                                                        <a @click="mover_pagina_ventas(total_de_paginas_ventas)" v-bind:class="(pagina_actual_ventas == total_de_paginas_ventas) ? 'disabled' : ''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <!--end:: Pagination-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="container-fluid my-auto" v-cloak>
                                        <div class="mb-6">
                                            <div class="font-weight-bold mb-5 text-center mt-5 mb-2">
                                                <br><h3 class="nav-text">VENTAS POR HALLAZGOS</h3>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="mr-3" style="width: 220px;">
                                                    <select v-model="caracteristica_seleccionada" @change="limpiar_detalle(); get_detalles_caracteristica() " class="form-control form-control-sm form-control-solid" data-original-title="Selecciona un hallazgo">
                                                        <option :value="null">Elige un hallazgo</option>
                                                        <option v-for="(caracteristica, index) in caracteristicas_limpiadas" :key="index" :value="caracteristicas[index]" style="width: 10%!important;" > {{ caracteristica }} </option>
                                                    </select>
                                                </div>
                                                <div style="width: 220px;">
                                                    <select v-model="detalle_seleccionado" class="form-control form-control-sm form-control-solid"  data-original-title="Selecciona un detalle">
                                                        <option :value="null">Elige un detalle</option>
                                                        <option v-for="detalle in detalles_caracteristica" :key="detalle.DETALLE" :value="detalle.DETALLE" style="width: 10%!important;">{{ detalle.DETALLE }}</option>
                                                    </select>
                                                </div>
                                                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" @click="get_hallazgos(), filtrar_hallazgos()">
                                                    Buscar
                                                </a>
                                            </div>
                                            <table id="datatable-hallazgos" class="table table-separate table-head-custom table-checkable">
                                                <thead class="bg-white" style="top: 95px;">
                                                    <tr>
                                                        <th style="width: 12%!important;">Producto</th>
                                                        <th style="width: 10%!important;">Número de ventas</th>
                                                        <th style="width: 10%!important;">Recaudación de ventas</th>
                                                        <th style="width: 10%!important;" v-for="caracteristica in caracteristicas_completas" :key="caracteristica" style="width: 10%!important;">{{ caracteristica }}</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                            <div class="scrollable-card-perfil-view" style="height: 46vh!important; max-height: 46vh!important; overflow-y: auto;">
                                                <table id="datatable-hallazgos-content" class="table table-separate table-head-custom table-checkable">
                                                    <tbody>
                                                        <template v-if="ven_hallazgos && ven_hallazgos.length > 0">
                                                            <tr v-for="hallazgo in ven_hallazgos">
                                                                <td style="width: 15%!important;">{{ hallazgo.PRODUCTO }}</td>
                                                                <td style="width: 10%!important;">{{ hallazgo.NUMERO_VENTAS }}</td>
                                                                <td style="width: 10%!important;">${{ hallazgo.RECAUDACION_VENTAS }}</td>
                                                                <td style="width: 10%!important;" v-for="caracteristica in caracteristicas_completas" :key="caracteristica">{{ hallazgo[caracteristica] }}</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="7" class="text-center" style="text-align: center; vertical-align: middle;">
                                                                    <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                                    <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- Start of Pagination -->
                                            <div class="col-12" v-if="ven_hallazgos && ven_hallazgos.length > 0">
                                                <!--begin::Pagination-->
                                                <div class="d-flex justify-content-center align-items-center flex-wrap">
                                                    <div class="d-flex flex-wrap py-2 mr-3">
                                                        <div class="ml-2 my-auto">
                                                            Ver
                                                        </div>
                                                        <!-- Select de registros visibles por página en tabla-->
                                                        <div class="mr-6 my-auto ml-3">
                                                            <select @change="cambiar_cantidad_registros_hallazgos" class="form-control form-control-sm form-control-solid px-6" v-model="cantidad_registros_elegida_hallazgos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                                                <option :value="null">Todos</option>
                                                                <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                            </select>
                                                        </div>
                                                        <a @click="mover_pagina_hallazgos(1)" v-bind:class="(pagina_actual_hallazgos == 1) ? 'disabled' : ''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                                        </a>
                                                        <a @click="mover_pagina_hallazgos(pagina_actual_hallazgos - 1)" v-bind:class="(pagina_actual_hallazgos == 1) ? 'disabled' : ''" class="btn btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                                        </a>
                                                        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual_hallazgos}} de {{total_de_paginas_hallazgos}}</span>
                                                        <a @click="mover_pagina_hallazgos(pagina_actual_hallazgos + 1)" v-bind:class="(pagina_actual_hallazgos == total_de_paginas_hallazgos) ? 'disabled' : ''" class="btn btn-sm btn-light mr-2 my-1">
                                                            Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                                        </a>
                                                        <a @click="mover_pagina_hallazgos(total_de_paginas_hallazgos)" v-bind:class="(pagina_actual_hallazgos == total_de_paginas_hallazgos) ? 'disabled' : ''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                                            <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <!--end:: Pagination-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
									<div class="col-lg-6" v-if="datos_grafica_de_area">
										<!--begin::Card-->
											<div class="card-header">
												<div class="card-title">
													<span class="card-label">{{grafica_de_area_caracteristica}}</span>
												</div>
											</div>
											<div class="card-body">
												<!--begin::Chart-->
												<div id="area_chart_1"></div>
												<!--end::Chart-->
											</div>
										<!--end::Card-->
									</div>
									<div class="col-lg-6" v-if="datos_grafica_de_pastel">
										<!--begin::Card-->
											<div class="card-header">
												<div class="card-title">
                                                    <span class="card-label">{{grafica_de_pastel_caracteristica}}</span>
												</div>
											</div>
											<div class="card-body">
												<!--begin::Chart-->
												<div id="pie_chart_1" class="d-flex justify-content-center"></div>
												<!--end::Chart-->
											</div>
										<!--end::Card-->
									</div>
								</div>
                        </div>					
                    </div>
                </div>
                <!--end::Body-->
            </div>
        </div>
    </div>
</div>
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Ventas por producto</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
		</div>
	</div>
</div>

<!-- Content -->
<div id="vue-content" class="content flex-column-fluid py-0"  style="margin-top: 2vh;" v-cloak>
    <div class="container-fluid">
        <div class="card card-custom custom-margin card-body">
			<div class="d-flex">
				<div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">					
					<div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
						<span class="font-size-h3 symbol-label font-weight-boldest">{{info.INICIALES}}
					</div>
				</div>
				<div class="flex-grow-1">
					<div class="d-flex align-items-center justify-content-between flex-wrap">
						<div class="mr-3">
							<a  class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">{{info.TITULO}}
							<i class="flaticon2-correct text-success icon-md ml-2"></i></a>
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
								</span>{{info.CORREO_CONTACTO}}</a>
								
							</div>
						</div>
					</div>
				</div>
			</div>			
			<div class="separator separator-solid my-7"></div>
							
			<div class="d-flex flex-column-fluid">
				<!--begin::Container-->
				<div class="container" v-cloak> 
                    <!--begin::Card-->
                    <div class="card-body pt-md-15 px-md-18">
                        <!--begin:: Search Form-->
                        <form class="" @submit.prevent="obtener_reporte_venta()">
                            <div class="d-flex flex-wrap">
                                <div style="width: 20vw;" class="mr-3">
                                    <label>Rango de fechas:</label>
                                    <div class="input-daterange input-group">
                                        <input type="date" class="form-control form-control-sm form-control-solid" name="fecha_inicial" v-model="fecha_inicial" placeholder="Desde" autocomplete="off" value="<?= $thirtyDaysBefore ?>" style="margin-right: 10px;" />
                                        
                                        <input type="date" class="form-control form-control-sm form-control-solid" name="fecha_final" v-model="fecha_final" placeholder="Hasta" autocomplete="off" value="<?= $currentDay ?>"/>
                                    </div>
                                </div>
                                <div class="form-group mr-3" style="margin-bottom: 0px; width: 180px;">
                                    <label>Elige un almacén</label> <br>
                                    <select  class="form-control form-control-sm form-control-solid" v-model ="almacen" data-var-name="almacen" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" >
                                        <option :value="null">Todos los almacenes</option>
                                        <option v-for="a in almacenes" :value="a.ID">{{ a.NOMBRE_ALMACEN }} ({{ a.CLAVE }})</option>
                                    </select>
                                </div>                               
                                <div class="mt-3 align-self-end">
                                    <span class="mr-3">
                                        <button type="button" @click="alternar_orden" class="btn btn-primary btn-primary--icon">
                                            <span>
                                                <i class="la " :class="orden_ascendente ? 'la-sort-amount-desc' : 'la-sort-amount-asc'"></i>
                                                <span>{{ orden_ascendente ? 'Orden descendente' : 'Orden ascendente' }}
                                            </span>
                                        </button>
                                    </span>
                                    <span class="mr-3">
                                         <button type="button" @click ="obtener_reporte_venta()" class="btn btn-primary btn-primary--icon">
                                            <span>
                                                <i class="la la-search"></i>
                                                <span>Buscar</span>
                                            </span>
                                        </button>
                                    </span>
                                    <span class="mr-3">
                                        <button type="button" class="btn btn-primary btn-primary--icon" @click="limpiar_registros">
                                            <span>
                                                <i class="la la-close"></i>
                                                <span>Limpiar registros</span>
                                            </span>
                                        </button>
                                    </span>
                                    <span class="mr-3">
                                        <button type="button" class="btn btn-primary btn-primary--icon" @click="descargar_archivo()">
                                            <span>
                                                <i class="fas fa-file-download icon-lg"></i>
                                                <span>Descargar</span>
                                            </span>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </form>
                        <!--end:: Search Form-->
                    </div>
					<!--end::Card-->

                    <div class="card-body pt-md-0 px-md-0">
                        <table class="table table-separate table-head-custom table-checkable display nowrap" id="datatable-ventas">
                            <thead>
                                <tr>
                                    <th>Ticket</th>
                                    <th>Producto</th>
                                    <th>Almacén</th>
                                    <th>Cantidad</th>
                                    <th>Fecha de venta</th>
                                    <th>Método de pago</th>
                                    <th>Costo</th>
                                    <th>Precio</th>
                                    <th>Ganancia</th>
                                </tr>
                            </thead>
                            <tbody>
                            <template v-if="lista_ventas.length > 0">
                                <tr v-for="reporte in lista_ventas">
                                    <td>{{ reporte.TICKET }}</td>
                                    <td>{{ reporte.PRODUCTO }}</td>
                                    <td>{{ reporte.ALMACEN }}</td>
                                    <td>{{ reporte.CANTIDAD_VENDIDA }}</td>
                                    <td>{{ reporte.FECHA_VENTA }}</td>
                                    <td>{{ reporte.PAGO }}</td>
                                    <td>{{ convertir_numero_a_moneda(reporte.COSTO) }}</td>
                                    <td>{{ convertir_numero_a_moneda(reporte.PRECIO) }}</td>
                                    <td>{{ convertir_numero_a_moneda(reporte.GANANCIA) }}</td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="14" class="text-center">
                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber seleccionado un rango de fechas correcto.</h5>
                                    </td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                        <!-- Start of Pagination -->
						<div class="col-12" v-if="lista_ventas.length > 0">
							<div class="d-flex justify-content-center align-items-center flex-wrap">
								<div class="d-flex flex-wrap py-2 mr-3">
									<div class="ml-2 my-auto">Ver</div>  
									<div class="mr-6 my-auto ml-3">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option :value="-1">Todos</option>
											<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
											<option v-if="registros_elegidos !== -1" :value="registros_elegidos" disabled hidden>Todos</option>
										</select>
									</div>
									<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>
                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
									<a @click="mover_pagina(pagina_actual+1)"  v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
											Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>  
									<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-next icon-xs"></i>
									</a>
								</div> 
							</div>
                        </div>
						<!--end:: Pagination-->

                        <!-- Tabla oculta para generar el excel -->
                        <div style="display: none!important;">
                            <table class="table" id="tabla-reporte-ticket" :data-cols-width="colum_excel_reporte">
                                <thead class="thead">
                                    <tr>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">TICKET</th>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRODUCTO</th>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">ALMACEN</th>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">CANTIDAD</th>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">FECHA DE VENTA</th>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">MÉTODO DE PAGO</th>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">COSTO</th>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">PRECIO</th>
                                        <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">GANANCIA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(info, infoIndex) in datos_excel_agrupados">
                                        <tr v-for="(item, itemIndex) in info" :key="infoIndex+'-'+itemIndex" role="row" class="odd">
                                            <td data-a-h="center">{{ item.TICKET }}</td>
                                            <td data-a-h="center">{{ item.PRODUCTO }}</td>
                                            <td data-a-h="center">{{ item.ALMACEN }}</td>
                                            <td data-a-h="center">{{ item.CANTIDAD_VENDIDA }}</td>
                                            <td data-a-h="center">{{ item.FECHA_VENTA }}</td>
                                            <td data-a-h="center">{{ item.PAGO }}</td>
                                            <td data-a-h="center">{{ item.COSTO }}</td>
                                            <td data-a-h="center">{{ item.PRECIO }}</td>
                                            <td data-a-h="center">{{ item.GANANCIA }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <!-- Termina tabla oculta para generar el excel -->
                    </div>
				</div>
				<!--end::Container-->
			</div>
        </div>		
    </div>
</div>
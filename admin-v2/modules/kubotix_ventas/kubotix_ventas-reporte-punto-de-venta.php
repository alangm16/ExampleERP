<!-- Content -->
<div id="vue-content" class="content flex-column-fluid py-0"  style="margin-top: -4vh;" v-cloak>
    <div class="container-fluid">   
		<div class="card card-custom card-stretch gutter-b shadow p-7 mb-5 bg-white rounded">
    		<div class="d-flex" style="margin-bottom: 20px;">
        		<div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">
            		<div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
                		<span class="font-size-h3 symbol-label font-weight-boldest">{{info.INICIALES}}</span>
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
						<div class="my-lg-0 my-1">
							<a href="./?view=kubotix_ventas-reporte-ventas-mes&menu=kubotix_ventas-reporte-ventas-mes" class="btn btn-sm btn-light-primary font-weight-bolder mr-3" data-toggle="tooltip" data-placement="top" data-original-title="Ver reporte de ventas">Ventas por productos</a>
							<a class="btn btn-sm btn-light-primary font-weight-bolder mr-3" @click="abrir_modal_reporte()">Reporte</a>
						</div>
					</div>
					<div class="d-flex align-items-center flex-wrap justify-content-between">
						<div class="d-flex flex-wrap align-items-center py-2">
							<div class="d-flex align-items-center mr-10">    
								<div class="mr-6">
									<div class="font-weight-bold mb-2 text-center">Mes del reporte:</div>
										<input id="date-input" class="form-control form-control-sm text-center rounded" type="month" v-model="fecha_filtro" style="background-color: #fff; cursor: pointer;" @change="cambiar_fechas" :max="mes_max">
									</div>                                   
								</div>    
								<div class="form-group mr-3 text-center" style="margin-bottom: 0px; width: 180px;">
                                    <label class="font-weight-bold">Elige un almacén:</label> <br>
                                    <select  @change="get_data_ventas()"  class="form-control form-control-sm rounded " v-model ="almacen" data-var-name="almacen" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" >
                                        <option :value="null">Todos los almacenes</option>
                                        <option v-for="a in almacenes" :value="a.ID">{{ a.NOMBRE_ALMACEN }} ({{ a.CLAVE }})</option>
                                    </select>
                                </div>                      
							</div>
						</div>
					</div>
    			</div>
				<!--begin: Items-->
				<div class="d-flex align-items-center flex-wrap">
					<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
						<span class="mr-4">
							<i class="flaticon-piggy-bank icon-2x text-muted font-weight-bold"></i>
						</span>
						<div class="d-flex flex-column text-dark-75">
							<span class="font-weight-bolder font-size-sm">Ventas</span>
							<span class="font-weight-bolder font-size-h5">
								<span class="text-dark-50 font-weight-bold"></span>{{convertir_numero_a_moneda(ventas_totales)}}
							</span>
						</div>
					</div>
					<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
						<span class="mr-4">
							<i class="flaticon-coins icon-2x text-muted font-weight-bold"></i>
						</span>
						<div class="d-flex flex-column text-dark-75">
							<span class="font-weight-bolder font-size-sm">Ganancias</span>
							<span class="font-weight-bolder font-size-h5">
								<span class="text-dark-50 font-weight-bold"></span>{{convertir_numero_a_moneda(ganancias)}}
							</span>
						</div>
					</div>
					<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
						<span class="mr-4">
							<i class="flaticon-shopping-basket icon-2x text-muted font-weight-bold"></i>
						</span>
						<div class="d-flex flex-column text-dark-75">
							<span class="font-weight-bolder font-size-sm">Ventas promedio</span>
							<span class="font-weight-bolder font-size-h5">
								<span class="text-dark-50 font-weight-bold"></span>{{convertir_numero_a_moneda(ventas_promedio)}}
							</span>
						</div>
					</div>
					<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
						<span class="mr-4">
							<i class="flaticon-price-tag icon-2x text-muted font-weight-bold"></i>
						</span>
						<div class="d-flex flex-column text-dark-75">
							<span class="font-weight-bolder font-size-sm">Número de ventas</span>
							<span class="font-weight-bolder font-size-h5">
								<span class="text-dark-50 font-weight-bold"></span>{{numero_ventas}}
							</span>
						</div>
					</div>
					<!-- <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
						<span class="mr-4">
							<i class="flaticon-pie-chart icon-2x text-muted font-weight-bold"></i>
						</span>
						<div class="d-flex flex-column text-dark-75">
							<span class="font-weight-bolder font-size-sm">Número de devoluciones</span>
							<span class="font-weight-bolder font-size-h5">
								<span class="text-dark-50 font-weight-bold"></span>{{numero_devoluciones}}
							</span>
						</div>
					</div> -->
				</div>
			</div>	

			<!--begin: Items-->
			<div class="row row-paddingless py-5" style="margin-top: 2vh;" id="kt_blockui_card">
				<div class="col-lg-6 pr-lg-5">
					<div class="card card-custom card-stretch gutter-b shadow p-3 mb-5 bg-white rounded " >
						<div class="card-header border-0 py-2">
							<h3 class="card-title align-items-start flex-column">
								<span class="card-label font-weight-bolder text-dark">Resumen de ventas</span>
							</h3>							
						</div>
						<div class="card-body pt-1">
							<div data-scroll="true" style="height: 60vh!important; max-height: 60vh!important;">
								<div class="row" v-cloak>
									<div class="col-12 px-10" >				                    
										<div id="grafica_ventas_tiempo"></div>
									</div>
								</div>			
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-6">
					<div class="card card-custom card-stretch gutter-b shadow p-3 mb-5 bg-white rounded " >
						<div class="card-header border-0 py-2">
							<h3 class="card-label">
								<span class="d-block text-dark font-weight-bolder">Crecimiento de ventas</span>
							</h3>
						</div>
						<div class="card-body d-flex justify-content-center align-items-center">
							<div class="text-center font-weight-bolder" :class="crecimiento_ventas > 0 ? 'text-success' : 'text-danger'" style="font-size: 5em">
								<strong>{{crecimiento_ventas}}%</strong>
							</div>
						</div>
						<div class="card-body pt-1">
							<div class="table-responsive">
								<table class="table table-borderless mb-0">
									<tbody>
										<tr>
											<td class="w-40px align-middle pb-6 pl-0 pr-2">
												<div class="symbol symbol-40 symbol-light-primary">
													<span class="symbol-label">
														<span class="svg-icon svg-icon-lg svg-icon-primary">															
															<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																	<rect x="0" y="0" width="24" height="24"/>
																	<path fill="#000000" d="M19,4 L17,4 L17,2 L15,2 L15,4 L9,4 L9,2 L7,2 L7,4 L5,4 C3.8954305,4 3,4.8954305 3,6 L3,20 C3,21.1045695 3.8954305,22 5,22 L19,22 C20.1045695,22 21,21.1045695 21,20 L21,6 C21,4.8954305 20.1045695,4 19,4 Z M5,20 L5,10 L19,10 L19,20 L5,20 Z M8,7 L16,7 L16,9 L8,9 L8,7 Z"/>
																	<rect fill="#000000" opacity="0.3" x="5" y="5" width="14" height="2"/>
																</g>
															</svg>		
														</span>
													</span>
												</div>
											</td>
											<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
												<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg">Ventas del mes actual</a>
											</td>
											<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{convertir_numero_a_moneda(ventas_totales)}}</td>
										</tr>
										<tr>
											<td class="w-40px pb-6 pl-0 pr-2">
												<div class="symbol symbol-40 symbol-light-primary align-middle">
													<span class="symbol-label">
														<span class="svg-icon svg-icon-lg svg-icon-primary">
															<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																	<rect x="0" y="0" width="24" height="24"/>
																	<path fill="#000000" d="M19,4 L17,4 L17,2 L15,2 L15,4 L9,4 L9,2 L7,2 L7,4 L5,4 C3.8954305,4 3,4.8954305 3,6 L3,20 C3,21.1045695 3.8954305,22 5,22 L19,22 C20.1045695,22 21,21.1045695 21,20 L21,6 C21,4.8954305 20.1045695,4 19,4 Z M5,20 L5,10 L19,10 L19,20 L5,20 Z M8,7 L16,7 L16,9 L8,9 L8,7 Z"/>
																	<rect fill="#000000" opacity="0.3" x="5" y="5" width="14" height="2"/>
																</g>
															</svg>															
														</span>
													</span>
												</div>
											</td>
											<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
												<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg">Ventas del mes anterior</a>
											</td>
											<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{convertir_numero_a_moneda(ventas_totales_mes_anterior)}}</td>
										</tr>					
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-6 pr-lg-5">
					<div class="card card-custom card-stretch gutter-b shadow p-3 mb-5 bg-white rounded " >
						<div class="card-header border-0 py-2">
							<h3 class="card-title align-items-start flex-column">
								<span class="card-label font-weight-bolder text-dark">Ventas por formas de pago</span>
							</h3>
						</div>
						<div class="card-body pt-1">
							<div class="table-responsive">
								<table class="table table-borderless mb-0">
									<tbody>
										<tr>
											<td class="w-40px align-middle pb-6 pl-0 pr-2">
												<div class="symbol symbol-35 symbol-light-primary mr-4 flex-shrink-0">
													<div class="symbol-label">
														<span class="svg-icon svg-icon-lg svg-icon-primary">
															<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																	<rect x="0" y="0" width="24" height="24"/>
																	<path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) "/>
																	<path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z" fill="#000000"/>
																</g>
															</svg>
														</span>
													</div>
												</div>
											</td>
											<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
												<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg" @click="abrir_modal_formas_pago('VENTAS_DIRECTAS')">Efectivo</a>
											</td>
											<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{convertir_numero_a_moneda(ventas.PAGO_EFECTIVO)}}</td>
										</tr>
										<tr>
											<td class="w-40px pb-6 pl-0 pr-2">
												<div class="symbol symbol-40 symbol-light-primary align-middle">
													<span class="symbol-label">
														<span class="svg-icon svg-icon-lg svg-icon-primary">
															<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																	<rect x="0" y="0" width="24" height="24" />
																	<rect fill="#000000" x="4" y="4" width="7" height="7" rx="1.5" />
																	<path d="M5.5,13 L9.5,13 C10.3284271,13 11,13.6715729 11,14.5 L11,18.5 C11,19.3284271 10.3284271,20 9.5,20 L5.5,20 C4.67157288,20 4,19.3284271 4,18.5 L4,14.5 C4,13.6715729 4.67157288,13 5.5,13 Z M14.5,4 L18.5,4 C19.3284271,4 20,4.67157288 20,5.5 L20,9.5 C20,10.3284271 19.3284271,11 18.5,11 L14.5,11 C13.6715729,11 13,10.3284271 13,9.5 L13,5.5 C13,4.67157288 13.6715729,4 14.5,4 Z M14.5,13 L18.5,13 C19.3284271,13 20,13.6715729 20,14.5 L20,18.5 C20,19.3284271 19.3284271,20 18.5,20 L14.5,20 C13.6715729,20 13,19.3284271 13,18.5 L13,14.5 C13,13.6715729 13.6715729,13 14.5,13 Z" fill="#000000" opacity="0.3" />
																</g>
															</svg>
														</span>
													</span>
												</div>
											</td>
											<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
												<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg" @click="abrir_modal_formas_pago('VENTAS_TARJETA')">Tarjeta</a> 
											</td>
											<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{convertir_numero_a_moneda(ventas.PAGO_TARJETA)}}</td>
										</tr>
										<tr>
											<td class="w-40px pb-6 pl-0 pr-2">
												<div class="symbol symbol-40 symbol-light-primary align-middle">
													<span class="symbol-label">
														<span class="svg-icon svg-icon-lg svg-icon-primary">
															<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																	<polygon points="0 0 24 0 24 24 0 24" />
																	<path d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
																	<path d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z" fill="#000000" fill-rule="nonzero" />
																</g>
															</svg>
														</span>
													</span>
												</div>
											</td>
											<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
												<a class="text-dark-75 text-hover-primary link-open-modal  mb-1 font-size-lg" @click="abrir_modal_formas_pago('VENTAS_TRANSFERENCIA')">Transferencia</a>
											</td>
											<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{convertir_numero_a_moneda(ventas.PAGO_TRANSFERENCIA)}}</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="card-footer border-0">
							<div class="flex-grow-1">
								<div class="text-dark-50 font-weight-bold">Total de ventas</div>
								<div class="font-weight-bolder font-size-h3">{{convertir_numero_a_moneda(ventas_totales)}}</div>
							</div>
							<div class="progress progress-xs">
								<div class="progress-bar bg-primary" role="progressbar" style="width: 100%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
							</div>
						</div>
					</div>
				</div>
							
				<div class="col-lg-6">
					<div class="card card-custom card-stretch gutter-b shadow p-3 mb-5 bg-white rounded " >
						<div class="card-header border-0 py-2">
							<h3 class="card-title align-items-start flex-column">
								<span class="d-block text-dark font-weight-bolder">Productos más vendidos</span>
							</h3>
						</div>
						<div class="card-body pt-1">
							<div class="table-responsive">
								<table class="table table-borderless mb-0">
									<tbody>
										<h6 v-if="mas_vendidos.length === 0" > No hay productos más vendidos en este mes. </h6>
										<tr v-for="producto in mas_vendidos">
											<td class="w-40px align-middle pb-6 pl-0 pr-2">
												<div class="symbol symbol-40 symbol-light-primary">
													<span class="symbol-label">
														<span class="svg-icon svg-icon-lg svg-icon-primary">
															<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																	<rect x="0" y="0" width="24" height="24" />
																	<path d="M12,4.56204994 L7.76822128,9.6401844 C7.4146572,10.0644613 6.7840925,10.1217854 6.3598156,9.76822128 C5.9355387,9.4146572 5.87821464,8.7840925 6.23177872,8.3598156 L11.2317787,2.3598156 C11.6315738,1.88006147 12.3684262,1.88006147 12.7682213,2.3598156 L17.7682213,8.3598156 C18.1217854,8.7840925 18.0644613,9.4146572 17.6401844,9.76822128 C17.2159075,10.1217854 16.5853428,10.0644613 16.2317787,9.6401844 L12,4.56204994 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
																	<path d="M3.5,9 L20.5,9 C21.0522847,9 21.5,9.44771525 21.5,10 C21.5,10.132026 21.4738562,10.2627452 21.4230769,10.3846154 L17.7692308,19.1538462 C17.3034221,20.271787 16.2111026,21 15,21 L9,21 C7.78889745,21 6.6965779,20.271787 6.23076923,19.1538462 L2.57692308,10.3846154 C2.36450587,9.87481408 2.60558331,9.28934029 3.11538462,9.07692308 C3.23725479,9.02614384 3.36797398,9 3.5,9 Z M12,17 C13.1045695,17 14,16.1045695 14,15 C14,13.8954305 13.1045695,13 12,13 C10.8954305,13 10,13.8954305 10,15 C10,16.1045695 10.8954305,17 12,17 Z" fill="#000000" />
																</g>
															</svg>
														</span>
													</span>
												</div>
											</td>
											<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
												{{producto.NOMBRE_PRODUCTO}}
											</td>
											<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{producto.CANTIDAD_TOTAL}}</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<div>
<!-- Modal-->
<div class="modal fade" id="modalTipoPago" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered  modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{nom_modal}}: {{total_de_registros}} registros</h5>
				<ul class="nav nav-light-primary nav-pills nav-pills-sm nav-dark-75" v-if="check == 'VENTAS_DIRECTAS' || check == 'VENTAS_PRODUCTOS'">
					<li class="nav-item">
						<a class="nav-link py-2 px-4 " data-toggle="tab" @click="agregar_datos('VENTAS_DIRECTAS', fecha_filtro)" :class="{'active': check == 'VENTAS_DIRECTAS'}">Ventas por tickets</a>
					</li>					
				</ul>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
				<div class="container-fluid">
					<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
						<thead class="sticky-top bg-white" style="top: 25px;">
							<tr>
								<th style="width: 15%!important;" v-for="columna in colum_names">{{columna? columna.replace('_', " ") : columna}}</th>
								
							</tr>
						</thead>
					</table>
					<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 53vh!important; max-height: 53vh!important;">
						<table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
							<tbody>
								<template v-if="productos.length > 0">
									<tr role="row" class="odd" v-for="producto in productos">
										<td style="width: 15%!important;" v-for="columna in colum_names" :key="columna">
											<div class="font-weight-bold font-size-lg"> {{producto[columna] | check_empty}}</div>
										</td>
										
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
					</div>
					<!-- Tabla oculta para generar el excel del inventario -->
					<div style="display: none!important;">
						<table class="table" id="tabla-productos-x-cliente" :data-cols-width="arreglo_columna">
							<tbody>
								<template v-if="productos.length > 0">
									<tr>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" style="width: 15%!important;" v-for="columna in colum_names">{{columna? columna.replace('_', " ") : columna}}</th>
									</tr>
									<tr role="row" class="odd" v-for="producto in productos_excel">
										<td style="width: 15%!important;" v-for="columna in colum_names" :key="columna">
											<div class="font-weight-bold font-size-lg"> {{producto[columna] | check_empty}}</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el excel del inventario -->

					<!-- Start of Pagination -->
					<div class="col-12" v-if="productos.length > 0">
						<!--begin::Pagination-->
						<div class="d-flex justify-content-center align-items-center flex-wrap">
							<div class="d-flex flex-wrap py-2 mr-3">
								<div class="ml-2 my-auto">Ver</div>
								<!-- Select de registros visibles por página en tabla-->
								<div class="mr-6 my-auto ml-3">
									<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid px-6" v-model="registros_elegidos" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
										<option :value="null">Todos</option>
										<option v-for="(item, index) in cantidad_de_registros" :value="item">{{ item }} registros</option>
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
            <div class="modal-footer">
				<a class="btn btn-light-primary font-weight-bold font-size-base  ml-3" @click="generar_excel">Descargar</a>
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="vue-modal-imprimir-reporte" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document"> 
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Reporte de punto de venta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                <div class="d-flex justify-content-center">
                    <div id="reporte" v-html="reporte"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
            </div>
        </div>
    </div>
</div>
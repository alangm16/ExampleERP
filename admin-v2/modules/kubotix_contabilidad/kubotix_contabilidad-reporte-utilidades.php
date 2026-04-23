<style>
	.apexcharts-title-text {
		font-weight: 600 !important;
	}

	.unavailable-month {
		/* gris */
		background-color: #e6e6e6 !important;

	}

	.custom-margin {
		margin-top: 0;
		/* Márgen por defecto */
	}

	@media (max-width: 991px) {
		.custom-margin {
			margin-top: 40px;
			/* Márgen para pantallas pequeñas */
		}
	}
</style>
<!-- Content -->
<div id="vue-content" class="content flex-column-fluid py-0" style="margin-top: -4vh;" v-cloak>
	<div class="container-fluid">
		<div class="card card-custom custom-margin card-body">
			<div class="d-flex">
				<!--begin: Pic-->
				<div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">
					<!-- <div class="symbol symbol-50 symbol-lg-120">
						<img alt="Pic" src="assets/media/project-logos/3.png" />
					</div> -->
					<div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
						<span class="font-size-h3 symbol-label font-weight-boldest">{{info.INICIALES}}
					</div>
				</div>
				<!--end: Pic-->
				<!--begin: Info-->
				<div class="flex-grow-1">
					<!--begin: Title-->
					<div class="d-flex align-items-center justify-content-between flex-wrap">
						<div class="mr-3">
							<!--begin::Name-->
							<a class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">{{info.TITULO}}
								<i class="flaticon2-correct text-success icon-md ml-2"></i></a>
							<!--end::Name-->
							<!--begin::Contacts-->
							<div class="d-flex flex-wrap my-2">
								<a class="text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
									<span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
										<!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Mail-notification.svg-->
										<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<rect x="0" y="0" width="24" height="24" />
												<path d="M21,12.0829584 C20.6747915,12.0283988 20.3407122,12 20,12 C16.6862915,12 14,14.6862915 14,18 C14,18.3407122 14.0283988,18.6747915 14.0829584,19 L5,19 C3.8954305,19 3,18.1045695 3,17 L3,8 C3,6.8954305 3.8954305,6 5,6 L19,6 C20.1045695,6 21,6.8954305 21,8 L21,12.0829584 Z M18.1444251,7.83964668 L12,11.1481833 L5.85557487,7.83964668 C5.4908718,7.6432681 5.03602525,7.77972206 4.83964668,8.14442513 C4.6432681,8.5091282 4.77972206,8.96397475 5.14442513,9.16035332 L11.6444251,12.6603533 C11.8664074,12.7798822 12.1335926,12.7798822 12.3555749,12.6603533 L18.8555749,9.16035332 C19.2202779,8.96397475 19.3567319,8.5091282 19.1603533,8.14442513 C18.9639747,7.77972206 18.5091282,7.6432681 18.1444251,7.83964668 Z" fill="#000000" />
												<circle fill="#000000" opacity="0.3" cx="19.5" cy="17.5" r="2.5" />
											</g>
										</svg>
										<!--end::Svg Icon-->
									</span>{{info.CORREO_CONTACTO}}</a>
								<!-- <a href="#" class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
								<span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
									
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<mask fill="white">
												<use xlink:href="#path-1" />
											</mask>
											<g />
											<path d="M7,10 L7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 L17,10 L18,10 C19.1045695,10 20,10.8954305 20,12 L20,18 C20,19.1045695 19.1045695,20 18,20 L6,20 C4.8954305,20 4,19.1045695 4,18 L4,12 C4,10.8954305 4.8954305,10 6,10 L7,10 Z M12,5 C10.3431458,5 9,6.34314575 9,8 L9,10 L15,10 L15,8 C15,6.34314575 13.6568542,5 12,5 Z" fill="#000000" />
										</g>
									</svg>
								</span>PR Manager</a>
								<a href="#" class="text-muted text-hover-primary font-weight-bold">
								<span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24" />
											<path d="M9.82829464,16.6565893 C7.02541569,15.7427556 5,13.1079084 5,10 C5,6.13400675 8.13400675,3 12,3 C15.8659932,3 19,6.13400675 19,10 C19,13.1079084 16.9745843,15.7427556 14.1717054,16.6565893 L12,21 L9.82829464,16.6565893 Z M12,12 C13.1045695,12 14,11.1045695 14,10 C14,8.8954305 13.1045695,8 12,8 C10.8954305,8 10,8.8954305 10,10 C10,11.1045695 10.8954305,12 12,12 Z" fill="#000000" />
										</g>
									</svg>
								</span>Melbourne</a> -->
							</div>
							<!--end::Contacts-->
						</div>
						<div class="my-lg-0 my-1">
							<a class="btn btn-sm btn-light-primary font-weight-bolder mr-3" @click="abrir_modal_reporte()">Reporte</a>
							<div class="btn-group" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
								<button type="button" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" @click="descargar_archivos()"><i class="fas fa-file-download icon-lg"></i> Descargar</button>
								<button type="button" class="btn btn-light-primary dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
									<span class="sr-only">Toggle Dropdown</span>
								</button>
								<div class="dropdown-menu" aria-labelledby="dropdownMenuReference">
									<a @click="descargar_archivo_excel_resultados_egresos_ingresos()" class="dropdown-item"> <i class="fas fas fa-file-excel icon-lg pr-3 text-primary"></i> Excel</a>
									<a @click="descargar_archivo_pdf_resultados()" class="dropdown-item"> <i class="fas fas fa-file-pdf icon-lg pr-3 text-primary"></i> PDF</a>
								</div>
							</div>
							<!-- <a href="#" class="btn btn-sm btn-info font-weight-bolder text-uppercase">New Task</a> -->
						</div>
					</div>
					<!--end: Title-->
					<!--begin: Content-->
					<div class="d-flex align-items-center flex-wrap justify-content-between">
						<!-- <div class="flex-grow-1 font-weight-bold text-dark-50 py-5 py-lg-2 mr-5">I distinguish three main text objectives could be merely to inform people.
						<br />A second could be persuade people. You want people to bay objective.</div> -->
						<div class="d-flex flex-wrap align-items-center py-2">
							<div class="d-flex align-items-center mr-10">
								<div class="d-flex justify-content-center flex-row my-lg-0 my-1">
									<input id="datepicker-inicio" class="form-control form-control-sm text-center rounded" type="text" readonly placeholder="Selecciona un mes" style="background-color: #fff; cursor: pointer;" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona el mes del inicio del reporte">
									<input id="datepicker-fin" class="form-control form-control-sm text-center rounded" type="text" readonly placeholder="Selecciona un mes" style="background-color: #fff; cursor: pointer;" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona el mes del final del reporte">
								</div>
								<!-- <div class="">
									<div class="font-weight-bold mb-2">Due Date</div>
									<span class="btn btn-sm btn-text btn-light-danger text-uppercase font-weight-bold">10 June, 2021</span>
								</div> -->
							</div>
							<!-- <div class="flex-grow-1 flex-shrink-0 w-150px w-xl-300px mt-4 mt-sm-0">
								<span class="font-weight-bold">Progress</span>
								<div class="progress progress-xs mt-2 mb-2">
									<div class="progress-bar bg-success" role="progressbar" style="width: 63%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
								</div>
								<span class="font-weight-bolder text-dark">78%</span>
							</div> -->
						</div>
					</div>
					<!--end: Content-->
				</div>
				<!--end: Info-->
			</div>
			<!--begin: Items-->
			<div class="d-flex align-items-center flex-wrap">
				<!--begin: Item-->
				<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
					<span class="mr-4">
						<i class="flaticon-piggy-bank icon-2x text-muted font-weight-bold"></i>
					</span>
					<div class="d-flex flex-column text-dark-75">
						<span class="font-weight-bolder font-size-sm">Ventas</span>
						<span class="font-weight-bolder font-size-h5">
							<span class="text-dark-50 font-weight-bold"></span>{{ventas_totales | formatCurrency}}</span>
					</div>
				</div>
				<!--end: Item-->
				<!--begin: Item-->
				<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
					<span class="mr-4">
						<i class="flaticon-coins icon-2x text-muted font-weight-bold"></i>
					</span>
					<div class="d-flex flex-column text-dark-75">
						<span class="font-weight-bolder font-size-sm">Ingresos</span>
						<span class="font-weight-bolder font-size-h5">
							<span class="text-dark-50 font-weight-bold"></span>{{ingresos_totales | formatCurrency}}</span>
					</div>
				</div>
				<!--end: Item-->
				<!--begin: Item-->
				<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
					<span class="mr-4">
						<i class="flaticon-shopping-basket icon-2x text-muted font-weight-bold"></i>
					</span>
					<div class="d-flex flex-column text-dark-75">
						<span class="font-weight-bolder font-size-sm">Compras</span>
						<span class="font-weight-bolder font-size-h5">
							<span class="text-dark-50 font-weight-bold"></span>{{compras_totales | formatCurrency}}</span>
					</div>
				</div>
				<!--end: Item-->
				<!--begin: Item-->
				<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
					<span class="mr-4">
						<i class="flaticon-price-tag icon-2x text-muted font-weight-bold"></i>
					</span>
					<div class="d-flex flex-column text-dark-75">
						<span class="font-weight-bolder font-size-sm">Egresos</span>
						<span class="font-weight-bolder font-size-h5">
							<span class="text-dark-50 font-weight-bold"></span>{{egresos_totales | formatCurrency}}</span>
					</div>
				</div>
				<!--end: Item-->
				<!--begin: Item-->
				<div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
					<span class="mr-4">
						<i class="flaticon-pie-chart icon-2x text-muted font-weight-bold"></i>
					</span>
					<div class="d-flex flex-column text-dark-75">
						<span class="font-weight-bolder font-size-sm">Utilidad</span>
						<span class="font-weight-bolder font-size-h5" :class="{'text-success': utilidad > 0, 'text-danger': utilidad < 0}">
							<span class="text-dark-50 font-weight-bold"></span>
							{{utilidad | formatCurrency}}
						</span>
					</div>
				</div>
				<!--end: Item-->


			</div>
			<!--begin: Items-->
		</div>
		<div class="row row-paddingless py-5" style="margin-top: 2vh;" id="kt_blockui_card">
			<div class="col-lg-6 pr-lg-5">
				<!--begin::Advance Table Widget 3-->
				<div class="card card-custom card-stretch gutter-b shadow p-3 mb-5 bg-white rounded ">
					<!--begin::Header-->
					<div class="card-header border-0 py-5">
						<h3 class="card-title align-items-start flex-column">
							<span class="card-label font-weight-bolder text-dark">Ingresos</span>
							<!-- <span class="text-muted mt-3 font-weight-bold font-size-sm">More than 400+ new members</span> -->
						</h3>
						<!-- <div class="card-toolbar">
							</div> -->
					</div>
					<!--end::Header-->
					<!--begin::Body-->
					<div class="card-body pt-2">
						<!--begin::Table-->
						<div class="table-responsive">
							<table class="table table-borderless mb-0">
								<tbody>
									<!--begin::Item-->
									<tr>
										<td class="w-40px align-middle pb-6 pl-0 pr-2">
											<!--begin::Symbol-->
											<div class="symbol symbol-35 symbol-light-primary mr-4 flex-shrink-0">
												<div class="symbol-label">
													<span class="svg-icon svg-icon-lg svg-icon-primary">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Shopping/Cart3.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<rect x="0" y="0" width="24" height="24" />
																<path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
																<path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z" fill="#000000" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>
												</div>
											</div>
											<!--end::Symbol-->
										</td>
										<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
											<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg" @click="abrir_modal_ingresos('VENTAS_DIRECTAS')">Por punto de venta</a>
										</td>
										<!-- <td class="font-weight-bold text-muted text-right align-middle pb-6">4600 Users</td> -->
										<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{ventas.VENTAS_DIRECTAS | formatCurrency}}</td>
									</tr>
									<!--end::Item-->
									<!--begin::Item-->
									<tr>
										<td class="w-40px pb-6 pl-0 pr-2">
											<!--begin::Symbol-->
											<div class="symbol symbol-40 symbol-light-primary align-middle">
												<span class="symbol-label">
													<span class="svg-icon svg-icon-lg svg-icon-primary">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Layout/Layout-4-blocks.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<rect x="0" y="0" width="24" height="24" />
																<rect fill="#000000" x="4" y="4" width="7" height="7" rx="1.5" />
																<path d="M5.5,13 L9.5,13 C10.3284271,13 11,13.6715729 11,14.5 L11,18.5 C11,19.3284271 10.3284271,20 9.5,20 L5.5,20 C4.67157288,20 4,19.3284271 4,18.5 L4,14.5 C4,13.6715729 4.67157288,13 5.5,13 Z M14.5,4 L18.5,4 C19.3284271,4 20,4.67157288 20,5.5 L20,9.5 C20,10.3284271 19.3284271,11 18.5,11 L14.5,11 C13.6715729,11 13,10.3284271 13,9.5 L13,5.5 C13,4.67157288 13.6715729,4 14.5,4 Z M14.5,13 L18.5,13 C19.3284271,13 20,13.6715729 20,14.5 L20,18.5 C20,19.3284271 19.3284271,20 18.5,20 L14.5,20 C13.6715729,20 13,19.3284271 13,18.5 L13,14.5 C13,13.6715729 13.6715729,13 14.5,13 Z" fill="#000000" opacity="0.3" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>
												</span>
											</div>
											<!--end::Symbol-->
										</td>
										<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
											<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg" @click="abrir_modal_ingresos('VENTAS_GENERALES')">Por órdenes de venta</a>
										</td>
										<!-- <td class="font-weight-bold text-muted text-right align-middle pb-6">7200 Users</td> -->
										<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{ventas.VENTAS_GENERALES | formatCurrency}}</td>
									</tr>
									<!--end::Item-->
									<!--begin::Item-->
									<tr>
										<td class="w-40px pb-6 pl-0 pr-2">
											<!--begin::Symbol-->
											<div class="symbol symbol-40 symbol-light-primary align-middle">
												<span class="symbol-label">
													<span class="svg-icon svg-icon-lg svg-icon-primary">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24" />
																<path d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
																<path d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z" fill="#000000" fill-rule="nonzero" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>
												</span>
											</div>
											<!--end::Symbol-->
										</td>
										<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
											<a class="text-dark-75 text-hover-primary link-open-modal  mb-1 font-size-lg" @click="abrir_modal_ingresos('INGRESOS_CUENTAS')">Por cuentas por cobrar</a>
										</td>
										<!-- <td class="font-weight-bold text-muted text-right align-middle pb-6">890 Users</td> -->
										<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{ventas.INGRESOS_CUENTAS | formatCurrency}}</td>
									</tr>
									<!--end::Item-->
									<!--begin::Item-->
									<tr>
										<td class="w-40px pl-0 pr-2">
											<!--begin::Symbol-->
											<div class="symbol symbol-40 symbol-light-primary align-middle">
												<span class="symbol-label">
													<span class="svg-icon svg-icon-lg svg-icon-primary">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Home/Library.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<rect x="0" y="0" width="24" height="24" />
																<path d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z M10,3 L11,3 C11.5522847,3 12,3.44771525 12,4 L12,20 C12,20.5522847 11.5522847,21 11,21 L10,21 C9.44771525,21 9,20.5522847 9,20 L9,4 C9,3.44771525 9.44771525,3 10,3 Z" fill="#000000" />
																<rect fill="#000000" opacity="0.3" transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519)" x="16.3255682" y="2.94551858" width="3" height="18" rx="1" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>
												</span>
											</div>
											<!--end::Symbol-->
										</td>
										<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
											<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg" @click="abrir_modal_ingresos('INGRESOS_OTROS')">Ingresos directos</a>
										</td>
										<!-- <td class="font-weight-bold text-muted text-right align-middle">6370 Users</td> -->
										<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle">{{ventas.OTROS_INGRESOS | formatCurrency}}</td>
									</tr>
									<!--end::Item-->
								</tbody>
							</table>
						</div>
						<!--end::Table-->
					</div>
					<!--end::Body-->
					<div class="card-footer border-0">
						<!--begin::Stats-->
						<div class="flex-grow-1">
							<div class="text-dark-50 font-weight-bold">Total ingresos</div>
							<div class="font-weight-bolder font-size-h3">{{ventas.TOTAL_INGRESOS | formatCurrency}}</div>
						</div>
						<!--end::Stats-->
						<!--begin::Progress-->
						<div class="progress progress-xs">
							<div class="progress-bar bg-primary" role="progressbar" style="width: 100%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
						<!--end::Progress-->
					</div>
				</div>
				<!--end::Advance Table Widget 3-->
			</div>
			<div class="col-lg-6">
				<!--begin::Charts Widget 3-->
				<div class="card card-custom card-stretch gutter-b shadow p-3 mb-5 bg-white rounded">
					<!--begin::Header-->
					<div class="card-header h-auto border-0">
						<div class="card-title py-5">
							<h3 class="card-label">
								<span class="d-block text-dark font-weight-bolder">Egresos</span>
								<!-- <span class="d-block text-muted mt-2 font-size-sm">More than 500+ new orders</span> -->
							</h3>
						</div>
					</div>
					<!--end::Header-->
					<!--begin::Body-->
					<div class="card-body pt-2">
						<!--begin::Table-->
						<div class="table-responsive">
							<table class="table table-borderless mb-0">
								<tbody>
									<!--begin::Item-->
									<tr>
										<td class="w-40px align-middle pb-6 pl-0 pr-2">
											<!--begin::Symbol-->
											<div class="symbol symbol-40 symbol-light-primary">
												<span class="symbol-label">
													<span class="svg-icon svg-icon-lg svg-icon-primary">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Shopping/Cart3.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<rect x="0" y="0" width="24" height="24" />
																<path d="M12,4.56204994 L7.76822128,9.6401844 C7.4146572,10.0644613 6.7840925,10.1217854 6.3598156,9.76822128 C5.9355387,9.4146572 5.87821464,8.7840925 6.23177872,8.3598156 L11.2317787,2.3598156 C11.6315738,1.88006147 12.3684262,1.88006147 12.7682213,2.3598156 L17.7682213,8.3598156 C18.1217854,8.7840925 18.0644613,9.4146572 17.6401844,9.76822128 C17.2159075,10.1217854 16.5853428,10.0644613 16.2317787,9.6401844 L12,4.56204994 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
																<path d="M3.5,9 L20.5,9 C21.0522847,9 21.5,9.44771525 21.5,10 C21.5,10.132026 21.4738562,10.2627452 21.4230769,10.3846154 L17.7692308,19.1538462 C17.3034221,20.271787 16.2111026,21 15,21 L9,21 C7.78889745,21 6.6965779,20.271787 6.23076923,19.1538462 L2.57692308,10.3846154 C2.36450587,9.87481408 2.60558331,9.28934029 3.11538462,9.07692308 C3.23725479,9.02614384 3.36797398,9 3.5,9 Z M12,17 C13.1045695,17 14,16.1045695 14,15 C14,13.8954305 13.1045695,13 12,13 C10.8954305,13 10,13.8954305 10,15 C10,16.1045695 10.8954305,17 12,17 Z" fill="#000000" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>
												</span>
											</div>
											<!--end::Symbol-->
										</td>
										<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
											<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg" @click="abrir_modal_ingresos('COMPRAS')">Por órdenes de compra</a>
										</td>
										<!-- <td class="font-weight-bold text-muted text-right align-middle pb-6">4600 Users</td> -->
										<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{egresos.TOTAL_COMPRAS | formatCurrency}}</td>
									</tr>
									<!--end::Item-->
									<!--begin::Item-->
									<tr>
										<td class="w-40px pb-6 pl-0 pr-2">
											<!--begin::Symbol-->
											<div class="symbol symbol-40 symbol-light-primary align-middle">
												<span class="symbol-label">
													<span class="svg-icon svg-icon-lg svg-icon-primary">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Layout/Layout-4-blocks.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<rect x="0" y="0" width="24" height="24" />
																<rect fill="#000000" x="4" y="4" width="7" height="7" rx="1.5" />
																<path d="M5.5,13 L9.5,13 C10.3284271,13 11,13.6715729 11,14.5 L11,18.5 C11,19.3284271 10.3284271,20 9.5,20 L5.5,20 C4.67157288,20 4,19.3284271 4,18.5 L4,14.5 C4,13.6715729 4.67157288,13 5.5,13 Z M14.5,4 L18.5,4 C19.3284271,4 20,4.67157288 20,5.5 L20,9.5 C20,10.3284271 19.3284271,11 18.5,11 L14.5,11 C13.6715729,11 13,10.3284271 13,9.5 L13,5.5 C13,4.67157288 13.6715729,4 14.5,4 Z M14.5,13 L18.5,13 C19.3284271,13 20,13.6715729 20,14.5 L20,18.5 C20,19.3284271 19.3284271,20 18.5,20 L14.5,20 C13.6715729,20 13,19.3284271 13,18.5 L13,14.5 C13,13.6715729 13.6715729,13 14.5,13 Z" fill="#000000" opacity="0.3" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>
												</span>
											</div>
											<!--end::Symbol-->
										</td>
										<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
											<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg" @click="abrir_modal_ingresos('GASTOS_GENERALES')"> Por cuentas por pagar</a>
										</td>
										<!-- <td class="font-weight-bold text-muted text-right align-middle pb-6">7200 Users</td> -->
										<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{egresos.TOTAL_GASTOS_GENERALES | formatCurrency}}</td>
									</tr>
									<!--end::Item-->
									<!--begin::Item-->
									<tr>
										<td class="w-40px pb-6 pl-0 pr-2">
											<!--begin::Symbol-->
											<div class="symbol symbol-40 symbol-light-primary align-middle">
												<span class="symbol-label">
													<span class="svg-icon svg-icon-lg svg-icon-primary">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Home/Library.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<rect x="0" y="0" width="24" height="24" />
																<path d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z M10,3 L11,3 C11.5522847,3 12,3.44771525 12,4 L12,20 C12,20.5522847 11.5522847,21 11,21 L10,21 C9.44771525,21 9,20.5522847 9,20 L9,4 C9,3.44771525 9.44771525,3 10,3 Z" fill="#000000" />
																<rect fill="#000000" opacity="0.3" transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519)" x="16.3255682" y="2.94551858" width="3" height="18" rx="1" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>
												</span>
											</div>
											<!--end::Symbol-->
										</td>
										<td class="font-size-lg font-weight-bolder text-dark-75 align-middle  pb-6">
											<a class="text-dark-75 text-hover-primary link-open-modal mb-1 font-size-lg" @click="abrir_modal_ingresos('OTRO_GASTOS')">Egresos directos</a>
										</td>
										<!-- <td class="font-weight-bold text-muted text-right align-middle pb-6">890 Users</td> -->
										<td class="font-weight-bolder font-size-lg text-dark-75 text-right align-middle pb-6">{{egresos.TOTAL_OTROS_GASTOS | formatCurrency}}</td>
									</tr>
									<!--end::Item-->
								</tbody>
							</table>
						</div>
						<!--end::Table-->
					</div>
					<!--end::Body-->
					<div class="card-footer border-0">
						<!--begin::Stats-->
						<div class="flex-grow-1">
							<div class="text-dark-50 font-weight-bold">Total egresos</div>
							<div class="font-weight-bolder font-size-h3">{{egresos.TOTAL_EGRESOS | formatCurrency}}</div>
						</div>
						<!--end::Stats-->
						<!--begin::Progress-->
						<div class="progress progress-xs">
							<div class="progress-bar bg-primary" role="progressbar" style="width: 100%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
						<!--end::Progress-->
					</div>
				</div>
				<!--end::Charts Widget 3-->
			</div>
		</div>
		<div class="card card-custom custom-margin card-body">
			<!--begin::Card-->
			<div class="card card-custom gutter-b">
				<div class="card-body">
					<!--begin::Chart-->
					<div id="grafica_ingresos_egresos"></div>
					<!--end::Chart-->
				</div>
			</div>
			<!--end::Card-->
		</div>
	</div>
</div>


<!-- Modal-->
<div class="modal fade" id="modalIngresos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered  modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">{{nom_modal}}: {{total_de_registros}} registros</h5>
				<ul class="nav nav-light-primary nav-pills nav-pills-sm nav-dark-75" v-if="check == 'VENTAS_DIRECTAS' || check == 'VENTAS_PRODUCTOS'">
					<li class="nav-item">
						<a class="nav-link py-2 px-4 " data-toggle="tab" @click="agregar_datos('VENTAS_DIRECTAS', fecha_inicio, fecha_fin)" :class="{'active': check == 'VENTAS_DIRECTAS'}">Ventas por tickets</a>
					</li>
					<li class="nav-item">
						<a class="nav-link py-2 px-4" data-toggle="tab" @click="agregar_datos('VENTAS_PRODUCTOS', fecha_inicio, fecha_fin)" :class="{'active': check == 'VENTAS_PRODUCTOS'}">Ventas por productos</a>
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
											<div class="font-weight-bold font-size-lg"> {{producto[columna] | checkEmpty}}</div>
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
											<div class="font-weight-bold font-size-lg"> {{producto[columna] | checkEmpty}}</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el excel del inventario -->

					<!-- Tabla oculta para generar el excel de estado de resultados EGRESOS -->
					<div style="display: none!important;">
						<table class="table" id="tabla-estado-resultados" data-cols-width="40,25,15">
							<thead>
								<tr style="width: 15%!important;" class="now-wrap-th text-center" scope="colgroup">
									<th data-a-h="center" data-f-bold="true" colspan="3">ESTADO DE RESULTADOS {{info_empresa.TITULO}} DEL {{fecha_inicio}} AL {{fecha_fin}}</th>
								</tr>
							</thead>
							<tbody>
								<tr></tr>
								<tr>

									<th style="width: 15%!important;" class="now-wrap-th text-center" data-a-h="center" scope="col" colspan="3" data-fill-color="E5E5E5" data-f-bold="true">INGRESOS</th>

								</tr>
								<tr></tr>
								<template v-for="(ingreso, index) in ingresos_excel">
									<tr>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-f-bold="true" style="width: 15%!important;" v-for="">{{ingreso.CATEGORIA_PRIMARIA}}</th>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg"></div>
										</td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg"></div>
										</td>
									</tr>
									<tr>
										<td class="now-wrap-th text-center" scope="col" data-a-h="center" style="width: 15%!important;" v-for=""></td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg">{{ingreso.CATEGORIA_SECUNDARIA}}</div>
										</td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg">$ {{ingreso.MONTO_TOTAL}}</div>
										</td>
									</tr>
									<tr>
										<td class="now-wrap-th text-center" scope="col" data-a-h="center" style="width: 15%!important;" v-for=""></td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg">TOTAL MONTO</div>
										</td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg">$ {{ingreso.MONTO_TOTAL}}</div>
										</td>
									</tr>
									<tr></tr>
								</template>
								<tr></tr>
								<tr>

									<th style="width: 15%!important; background-color: yellow" class="now-wrap-th text-center" data-a-h="center" scope="col" colspan="3" data-fill-color="E5E5E5" data-f-bold="true">EGRESOS</th>

								</tr>
								<tr></tr>
								<template v-for="(egreso, index) in egresos_excel">
									<tr>
										<th class="now-wrap-th text-center" scope="col" data-a-h="center" data-f-bold="true" style="width: 15%!important;" v-for="">{{egreso.CATEGORIA_PRIMARIA}}</th>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg"></div>
										</td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg"></div>
										</td>
									</tr>
									<tr>
										<td class="now-wrap-th text-center" scope="col" data-a-h="center" style="width: 15%!important;" v-for=""></td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg">{{egreso.CATEGORIA_SECUNDARIA}}</div>
										</td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg">$ {{egreso.MONTO_TOTAL}}</div>
										</td>
									</tr>
									<tr>
										<td class="now-wrap-th text-center" scope="col" data-a-h="center" style="width: 15%!important;" v-for=""></td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg">TOTAL MONTO</div>
										</td>
										<td style="width: 15%!important;" v-for="">
											<div class="font-weight-bold font-size-lg">$ {{egreso.MONTO_TOTAL}}</div>
										</td>
									</tr>
									<tr></tr>
								</template>
								<tr></tr>
								<tr>
									<td data-f-bold="true">UTILIDAD</td>
									<td></td>
									<td data-f-bold="true">$ {{utilidad}}</td>
								</tr>
							</tbody>
						</table>
					</div>
					<!-- Termina tabla oculta para generar el  estado de resultados -->

					<!-- Start of Pagination -->
					<div class="col-12" v-if="productos.length > 0">
						<!--begin::Pagination-->
						<div class="d-flex justify-content-center align-items-center flex-wrap">
							<div class="d-flex flex-wrap py-2 mr-3">
								<div class="ml-2 my-auto">
									Ver
								</div>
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

<!-- Modal-->
<div class="modal fade" id="vue-modal-imprimir-reporte-utilidad" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Reporte de utilidad</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="modal-body d-flex justify-content-center" style="background-color: none;">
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

<!-- Modal -->
<div class="modal fade" id="modal-ver-pdf" tabindex="-1" data-backdrop="static" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="exampleModalLabel">Ver pdf</h1>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<!-- IFRAME PDF PREVIEW -->
				<iframe id="iframePreviewPdf" width="100%" height="650"></iframe>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
				<button type="button" class="btn btn-primary font-weight-bold" @click="downloadPdf()">Descargar</button>
				<!-- <button type="button" class="btn btn-primary">Save changes</button> -->
			</div>
		</div>
	</div>
</div>
<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<!--end::Title-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<!--<div class="d-flex align-items-center">
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i> Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" v-on:click="subir_archivo_excel(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" v-on:click="subir_archivo_excel(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Guardar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div>-->
				<!--end::Dropdown-->

			<!--</div>-->
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#producto_datos_generales">
									<span class="nav-icon">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Selected-file.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<polygon points="0 0 24 0 24 24 0 24"/>
													<path d="M4.85714286,1 L11.7364114,1 C12.0910962,1 12.4343066,1.12568431 12.7051108,1.35473959 L17.4686994,5.3839416 C17.8056532,5.66894833 18,6.08787823 18,6.52920201 L18,19.0833333 C18,20.8738751 17.9795521,21 16.1428571,21 L4.85714286,21 C3.02044787,21 3,20.8738751 3,19.0833333 L3,2.91666667 C3,1.12612489 3.02044787,1 4.85714286,1 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
													<path d="M6.85714286,3 L14.7364114,3 C15.0910962,3 15.4343066,3.12568431 15.7051108,3.35473959 L20.4686994,7.3839416 C20.8056532,7.66894833 21,8.08787823 21,8.52920201 L21,21.0833333 C21,22.8738751 20.9795521,23 19.1428571,23 L6.85714286,23 C5.02044787,23 5,22.8738751 5,21.0833333 L5,4.91666667 C5,3.12612489 5.02044787,3 6.85714286,3 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero"/>
												</g>
											</svg><!--end::Svg Icon-->
										</span>
									</span>
									<span class="nav-text font-size-lg">Archivos</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="producto_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
									<!--begin::Row-->
									<div class="row">
										<label class="col-3"></label>
									<div class="col-9">
										<h6 class="text-dark font-weight-bold mb-10">Arrastra las facturas que deseas cargar al sistema.</h6>
									</div>
									</div>
									<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<div id="dropzone_facturas" class="dropzone dropzone-default dropzone-success dz-clickable p-25">
													<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">
															Archivos XML
														</h3> 
														<span class="dropzone-msg-desc">Arrastralos o da click aqui</span>
													</div>
												</div>
											</div>
											<div class="col-12 text-center py-5">
												<a @click="elimiar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivos</a>
											</div>
										</div>
										<!--end::Group-->
									</div>
								</div>
								<!--end::Row-->
							</div>
							<!--end::Tab-->
						</div>
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<div v-show="hasfact==true">
			<div class="card-header card-header-tabs-line nav-tabs-line-3x" style="padding: 1rem 1.5rem;">
				<div class="card-toolbar">
					<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
						<li class="nav-item mr-3">
							<div v-if="id_tab==1">
								<a class="nav-link active"><span class="nav-text font-size-lg">Facturas ya procesadas</span></a>
							</div>
							<div v-else>
								<a v-on:click="carga_facturas(1)" class="nav-link"><span class="nav-text font-size-lg">Facturas ya procesadas</span></a>
							</div>							
						</li> 
						<li class="nav-item mr-3">
							<div v-if="id_tab==2">
								<a class="nav-link active"><span class="nav-text font-size-lg">Facturas no procesadas y entregadas</span></a>
							</div>
							<div v-else>
								<a v-on:click="carga_facturas(2)" class="nav-link"><span class="nav-text font-size-lg">Facturas no procesadas y entregadas</span></a>
							</div>							
						</li>
						<li class="nav-item mr-3">
							<div v-if="id_tab==3">
								<a class="nav-link active"><span class="nav-text font-size-lg">Facturas no procesadas y no entregadas</span></a>
							</div>
							<div v-else>
								<a v-on:click="carga_facturas(3)" class="nav-link"><span class="nav-text font-size-lg">Facturas no procesadas y no entregadas</span></a>
							</div>
						</li>
					</ul>
				</div>
			</div>
			<div class="card card-custom">
				
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-facturas" width="100%">
							<thead class="text-center">
								<tr>
									<th class="text-center">Folio</th>
									<th class="text-center">Proveedor</th>
									<th class="text-center">Subtotal</th>									
									<th class="text-center">Total</th>
                                    <th class="text-center">UUID</th>                                    									                              
								</tr>
							</thead>
						</table>						
						<!--end: Datatable-->
					</div>			
				<!--end::Card-->
			</div>
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
</div>
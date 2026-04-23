<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding:0px;">

	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Bahías en operaciones
				</h5>
				<!--end::Title-->
			</div>
			<!--end::Details-->

			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">

				<p class="m-0">
					Bahías en operación de {{hora_inicio}} - {{hora_final}}
				</p>

			</div>
			<!--end::Toolbar-->
		</div>
	</div>

	<div class="d-flex flex-column-fluid">
		<div class="container">

			<div class="accordion accordion-solid accordion-panel accordion-svg-toggle" id="accordionExample8" style="margin-bottom: 10px;">
				<div class="card">
					<div class="card-header" id="headingOne8">
						<div class="card-title collapsed" data-toggle="collapse" data-target="#collapseOne8" aria-expanded="false">
							<div class="card-label">Filtros</div>
							<span class="svg-icon">
								<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-right.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<polygon points="0 0 24 0 24 24 0 24"></polygon>
										<path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
										<path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999)"></path>
									</g>
								</svg>
								<!--end::Svg Icon-->
							</span>
						</div>
					</div>
					<div id="collapseOne8" class="collapse" data-parent="#accordionExample8" style="">
						<div class="card-body">
							<!--begin: Search Form-->
							<form>

								<div class="row mb-8 align-middle">

									<div class="col-lg-4 mb-lg-0 mb-6">
										<label>Desde:</label>
										<div class="input-group timepicker">
											<div class="input-group-prepend">
												<span class="input-group-text">
													<i class="la la-clock-o"></i>
												</span>
											</div>
											<input v-model="hora_inicio" class="form-control" disabled="true" placeholder="Select time" type="time">

										</div>
									</div>

									<div class="col-lg-4 mb-lg-0 mb-6">
										<label>Hasta:</label>
										<div class="input-group timepicker ml-2">
											<div class="input-group-prepend">
												<span class="input-group-text">
													<i class="la la-clock-o"></i>
												</span>
											</div>
											<select @change="hora_final = change_hora_final" v-model="hora_seleccionada" class="form-control">
												<option
													v-for="hora_f in horas_finales"
													:value="hora_f.value">{{hora_f.hora_final}}</option>
											</select>
										</div>
									</div>

								</div>
							</form>
							<!--end: Search Form-->
						</div>
					</div>
				</div>
			</div>

			<div class="card card-custom">
				<div class="card-body pt-md-0 px-md-0">
					<table id="datatable-bahias" class="table table-separate table-hover table-head-custom table-checkable p-2">
						<thead>
							<tr>
								<th></th>
								<th>Bahía</th>
								<th class="text-center">Entrada</th>
								<th class="text-center">Salida</th>
								<th class="text-center">ID Checkin</th>
								<th class="text-center">Tiempo restante</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>

</div>
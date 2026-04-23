<div id="vue-content">
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader"  >
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Control de caja</h5>
			
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<h5 class="text-dark font-weight-bold " style="text-align: end;">Mínimo: {{minimo}} - Máximo: {{maximo}} &nbsp; &nbsp; Total: {{total}} </h5>
		
		
		<!--end::Toolbar-->
	</div>
</div>
 <br>
<div class="d-flex flex-column-fluid">
								
							<!--begin::Container-->
							<div class="container-fluid">
								<!--begin::Card-->
								<div class="row">
									<div class="col-lg-6">
										<!--begin::Advance Table Widget 3-->
										<div class="card card-custom card-stretch gutter-b">
											<!--begin::Header-->
											<div class="card-header border-0 py-5">
												<h3 class="card-title align-items-start flex-column">
													<span class="card-label font-weight-bolder text-dark">Tipo de caja</span>
												</h3>
												<div class="card-toolbar">
												
												</div>
											</div>
											<!--end::Header-->
											<!--begin::Body-->
											<div class="card-body pt-0 pb-3">
												<!--begin::Table-->
												
												<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-etiquetas" style=" text-align: center;" >
																<thead>
																	<tr>
																		<th>Tipo de caja</th>
																		<th>Saldo</th>
																		
																	</tr>
																</thead>
																
														</table>
												
												<!--end::Table-->
											</div>
											<!--end::Body-->
										</div>
										<!--end::Advance Table Widget 3-->
									</div>
									<div class="col-lg-6">
										<!--begin::Charts Widget 3-->
										<div class="card card-custom card-stretch gutter-b">
											<!--begin::Header-->
											<div class="card-header h-auto border-0">
												<div class="card-title py-5">
													<h3 class="card-label">
														<span class="d-block text-dark font-weight-bolder">Proporción en caja</span>
													</h3>
												</div>
												
											</div>
											<!--end::Header-->
											<!--begin::Body-->
											<div class="card-body">
												<div id="chart_control" class="d-flex justify-content-center"  ></div>
											</div>
											<!--end::Body-->
										</div>
										<!--end::Charts Widget 3-->
									</div>
								</div>
								<div class="card card-custom gutter-b">
								<div class="card-header border-0 py-5">
												<h3 class="card-title align-items-start flex-column">
													<span class="card-label font-weight-bolder text-dark">Movimientos en caja</span>
												</h3>
												<div class="card-toolbar" style="z-index: 2;">
												<button v-on:click="retiro_modal()"  class="btn btn-light-danger font-weight-bold mr-2">
													<i class="fas fa-minus-circle"></i> Retiro
												</button>
												<button  v-on:click="ingreso_modal()" class="btn btn-success font-weight-bold mr-2">
													<i class="fas fa-plus-circle"></i> Ingreso
												</button>

												</div>
											</div>
									<div class="card-body">
									<div class="card-body pt-md-15 px-md-18 " style="margin-top: -100px;">
											
											<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-movimientos" >
													<thead>
														<tr>
															<th>Fecha</th>
															<th>Cocepto</th>
															<th>Tipo de caja</th>
															<th>Entrada</th>
															<th>Salida</th>
															<th>Saldo</th>
															
														</tr>
													</thead>
													
											</table>
												<!--end: Datatable-->
										</div>	
									
									</div>
								<!--end::Card-->
								
								</div>
							<!--end::Container-->
						</div>
						<div class="modal fade" id="modal-nuevo-retiro" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-retiro-label" aria-hidden="true">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title" id="modal-nuevo-retiro-label">Retiro</h5>
										<button  type="button" class="close" data-dismiss="modal" aria-label="Close">
											<i aria-hidden="true" class="ki ki-close"></i>
										</button>
									</div>
									<div class="modal-body">
										<div class="form-group row">
											<label class="col-3 col-form-label">Cantidad: </label>
											<div class="col-9">
												<div class="input-group">
												<input v-model="retiro" class="form-control txt-moneda" type="number">
												</div>		 
											</div>
										</div>
										<div class="form-group row">
											<label class="col-3 col-form-label">Etiqueta: </label>
											<div class="col-9">
												<div class="input-group">
												<select class="form-control" name="etiqueta" v-model="tipo">
												<option value="">Seleccione una etiqueta</option>
													<option v-for= "e in etiquetas" :value=e.ID> {{e.NOMBRE}} </option>	
												</select>
												</div>		 
											</div>
										</div>
										<div class="form-group row">
											<label class="col-3 col-form-label">Concepto </label>
											<div class="col-9">
												<div class="input-group">
												<input v-model="concepto" class="form-control " type="text">
												</div>		 
											</div>
										</div>
									</div>
									<div class="modal-footer">
										<button  type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
											Cancelar
										</button>
										<button  v-on:click="guardar('retiro')" type="button" class="btn btn-primary">
											Guardar
										</button>
									</div>
								</div>
							</div>
						</div>
						<div class="modal fade" id="modal-nuevo-ingreso" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-ingreso-label" aria-hidden="true">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title" id="modal-nuevo-ingreso-label">Ingreso</h5>
										<button  type="button" class="close" data-dismiss="modal" aria-label="Close">
											<i aria-hidden="true" class="ki ki-close"></i>
										</button>
									</div>
									<div class="modal-body">
										<div class="form-group row">
											<label class="col-3 col-form-label">Cantidad: </label>
											<div class="col-9">
												<div class="input-group">
												<input v-model="ingreso" class="form-control txt-moneda" type="number">
												</div>		 
											</div>
										</div>
										<div class="form-group row">
											<label class="col-3 col-form-label">Etiqueta: </label>
											<div class="col-9">
												<div class="input-group">
												<select class="form-control" name="etiqueta" v-model="tipo">
												<option value="">Seleccione una etiqueta</option>
													<option v-for= "e in etiquetas" :value=e.ID> {{e.NOMBRE}} </option>	
												</select>
												</div>		 
											</div>
										</div>
										<div class="form-group row">
											<label class="col-3 col-form-label">Concepto </label>
											<div class="col-9">
												<div class="input-group">
												<input v-model="concepto" class="form-control " type="text">
												</div>		 
											</div>
										</div>
									</div>
									<div class="modal-footer">
										<button  type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
											Cancelar
										</button>
										<button  v-on:click="guardar('ingreso')" type="button" class="btn btn-primary">
											Guardar
										</button>
									</div>
								</div>
							</div>
						</div>
</div>						
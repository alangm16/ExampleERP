<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoProyecto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo proyecto
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar proyecto
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoProyecto" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{proyecto.NOMBRE}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<span data-toggle="modal" data-target="#modal-nuevo-inversionista">
						<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Agregar inversionista">
							<i class="far fa-plus-square"></i>
						</button>
					</span>
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=crowfounding-editar-proyecto&menu=crowfounding-editar-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="flaticon-edit-1"></i>
									</span>
									<span class="nav-text font-size-lg">Datos generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=crowfounding-fotos-proyecto&menu=crowfounding-fotos-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de Fotos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas fa-tags"></i>
									</span>
									<span class="nav-text font-size-lg">Inversionistas</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=crowfounding-archivos-proyecto&menu=crowfounding-archivos-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-file-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Archivos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=crowfounding-noticias-proyecto&menu=crowfounding-noticias-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-newspaper"></i>
									</span>
									<span class="nav-text font-size-lg">Noticias</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-analisis-proyecto&menu=crowfounding-analisis-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Análisis</span>
                                </a>
                            </li>
                            <!--end::Item-->
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-detalles-proyecto&menu=crowfounding-detalles-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Detalles</span>
                                </a>
                            </li>
                            <!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-inversionistas">
									<thead>
										<tr>
											<th>Plazo inicial de inversión</th>
											<th>Plazo final de inversion</th>
											<th>Nombre</th>
											<th>Monto Invertido</th>
											<th>Deuda</th>
											<th>Capital</th>
											<th>Ganancia deuda</th>
											<th>Ganancia capital</th>
											<th></th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>
							<!--end::Row-->
						</div>
						<!--end::Tab-->
					</div>
				</form>
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-nuevo-inversionista" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-inversionista-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-inversionista-label">Agregar inversionista</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Plazo de Inversion</label>
						<div class="col-9">
							<div class='input-group' id='kt_daterangepicker_4'>
								<input type='text' class="form-control" readonly placeholder="Elije un rango de fecha"/>
								<div class="input-group-append">
									<span class="input-group-text"><i class="la la-calendar-check-o"></i></span>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Inversionistas</label>
						<div class="col-9">
							<select class="form-control custom-select" id="select_inversionistas" v-model="op_inversionista" style="width: 100%">
								<option v-for="inversionista in inversionistas_not_in_project" :value="inversionista.ID">{{inversionista.NOMBRE}}</option>
							</select>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Monto Invertido</label>
						<div class="col-9">
							<input class="form-control txt-moneda" @keyup="inversionista.MONTO_INVERTIDO = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Deuda</label>
						<div class="col-9">
							<input v-model="inversionista.DEUDA" @change="validar_deuda" class="form-control" />
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label" data-toggle="tooltip" data-placement="top" title="Porcentaje personalizado">Deuda personalizada ({{proyecto.DEUDA}}%)</label>
							<div class="col-9">
								<input v-model="deuda_personalizada" class="form-control" :disabled="check_deuda==false"/>
								<label class="checkbox checkbox-primary text-muted"><input v-model="check_deuda" type="checkbox" name="checkbox1"><span></span>Ajustar porcentaje deuda personalizada</label>
							</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Capital</label>
						<div class="col-9">
							<input v-model="inversionista.CAPITAL" @change="validar_capital" class="form-control"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label" data-toggle="tooltip" data-placement="top" title="Porcentaje personalizado">Capital personalizado ({{proyecto.CAPITAL}}%)</label>
							<div class="col-9">
								<input v-model="capital_personalizado" class="form-control" :disabled="check_capital==false"/>
								<label class="checkbox checkbox-primary text-muted"><input v-model="check_capital" type="checkbox" name="checkbox1"><span></span>Ajustar porcentaje capital</label>
							</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Tasa Anual</label>
						<div class="col-9">
							<input class="form-control txt-d2" @keyup="inversionista.TASA_ANUAL = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">TIR Estimada</label>
						<div class="col-9">
							<input class="form-control txt-d2" @keyup="inversionista.TIR_ESTIMADA = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Pago Intereses</label>
						<div class="col-9">
							<select v-model="inversionista.PAGO_INTERESES" class="form-control">
								<option v-for="interes in intereses" :value="interes">{{interes}}</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
						Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="agregar_inversionista()">
						Agregar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-editar-inversionista" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-inversionista-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-editar-inversionista-label">Editar inversionista</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Plazo de Inversion</label>
						<div class="col-9">
							<div class='input-group' id='kt_daterangepicker_3'>
								<input type='text' class="form-control" readonly placeholder="Elije un rango de fecha"/>
								<div class="input-group-append">
									<span class="input-group-text"><i class="la la-calendar-check-o"></i></span>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Monto Invertido</label>
						<div class="col-9">
							<input v-model="inversionista_editar.MONTO_INVERTIDO" class="form-control txt-moneda" @keyup="inversionista_editar.MONTO_INVERTIDO = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Deuda</label>
						<div class="col-9">
							<input v-model="inversionista_editar.DEUDA" @blur="validar_deuda_u" class="form-control txt-moneda" @keyup="inversionista_editar.DEUDA = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label" data-toggle="tooltip" data-placement="top" title="Porcentaje personalizado">Ganancia deuda ({{proyecto.DEUDA}}%)</label>
						<div class="col-9">
							<input v-model="inversionista_editar.VAL_DEUDA" class="form-control txt-moneda" @keyup="inversionista_editar.VAL_DEUDA = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Capital</label>
						<div class="col-9">
							<input v-model="inversionista_editar.CAPITAL" @blur="validar_capital_u" class="form-control txt-moneda" @keyup="inversionista_editar.CAPITAL = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label" data-toggle="tooltip" data-placement="top" title="Porcentaje personalizado">Ganancia capital ({{proyecto.CAPITAL}}%)</label>
						<div class="col-9">
							<input v-model="inversionista_editar.VAL_CAPITAL" class="form-control txt-moneda" @keyup="inversionista_editar.VAL_CAPITAL = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Tasa Anual</label>
						<div class="col-9">
							<input v-model="inversionista_editar.TASA_ANUAL" class="form-control txt-d2" @keyup="inversionista_editar.TASA_ANUAL = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">TIR Estimada</label>
						<div class="col-9">
							<input v-model="inversionista_editar.TIR_ESTIMADA" class="form-control txt-d2" @keyup="inversionista_editar.TIR_ESTIMADA = this.event.target.value;"/>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Pago Intereses</label>
						<div class="col-9">
							<select v-model="inversionista_editar.PAGO_INTERESES" class="form-control">
								<option v-for="interes in intereses" :value="interes">{{interes}}</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
						Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="editar_inversionista_proyecto()">
						Actualizar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-ver-pagos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-inversionista-label" aria-hidden="true">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-ver-pagos-label">Historial de pagos</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<div class="col-12">
							<div class="accordion accordion-solid accordion-toggle-plus" id="accordionExample3">
								<div class="card mb-0">
									<div class="card-header" id="headingOne3">
										<div class="card-title" data-toggle="collapse" data-target="#collapseOne3">
											Información de pagos
										</div>
									</div>
									<div id="collapseOne3" class="collapse show">
										<div class="card-body">
											<div class="form-group row">
												<div class="col-lg-4">
													<label class="font-weight-bolder">Inversionista:</label>
													<span class="d-block">{{proyecto_inversionista.NOMBRE_INVERSIONISTA}}</span>
												</div>
												<div class="col-lg-4">
													<label class="font-weight-bolder">Proyecto:</label>
													<span class="d-block">{{nombre}}</span>
												</div>
												<div class="col-lg-4">
													<label class="font-weight-bolder">Monto Invertido:</label>
													<span class="d-block">{{'$ ' + formatear_numero_moneda(proyecto_inversionista.MONTO_INVERTIDO)}}</span>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-lg-4">
													<label class="font-weight-bolder">Total de pagos:</label>
													<span class="d-block">{{'$ ' + formatear_numero_moneda(proyecto_inversionista.TOTAL_PAGOS)}}</span>
												</div>
												<div class="col-lg-4">
													<label class="font-weight-bolder">Por pagar:</label>
													<span class="d-block">{{'$ ' + formatear_numero_moneda(proyecto_inversionista.POR_PAGAR)}}</span>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="card mb-0">
									<div class="card-header" id="headingTwo3">
										<div class="card-title collapsed" data-toggle="collapse" data-target="#collapseTwo3">
											Agregar pago
										</div>
									</div>
									<div id="collapseTwo3" class="collapse">
										<div class="card-body">
											<div class="form-group row">
												<div class="col-12">
													<label>Pago</label>
													<input type="text" :disabled="proyecto_inversionista.POR_PAGAR === 0" class="form-control txt-moneda" @keyup="nuevo_pago.PAGO = this.event.target.value;" placeholder="Search for..." />
													<span v-if="proyecto_inversionista.POR_PAGAR === 0" class="text-muted">Ya se ha cubierto toda la inversión</span>
												</div>
												<div class="col-12">
													<label>Tipo de pago</label>
													<select :disabled="proyecto_inversionista.POR_PAGAR === 0" v-model="nuevo_pago.TIPO_PAGO" class="form-control">
														<option v-for="tipo in tipo_pago" :value="tipo">{{tipo}}</option>
													</select>
													<span v-if="proyecto_inversionista.POR_PAGAR === 0" class="text-muted">Ya se ha cubierto toda la inversión</span>
												</div>
												<div class="col-12">
													<label>+IVA</label>
													<input type="text" :disabled="proyecto_inversionista.POR_PAGAR === 0" class="form-control txt-moneda" @keyup="nuevo_pago.IVA = this.event.target.value;" placeholder="Search for..." />
													<span v-if="proyecto_inversionista.POR_PAGAR === 0" class="text-muted">Ya se ha cubierto toda la inversión</span>
												</div>
												<div class="col-12">
													<label>-IVA Retenido</label>
													<input type="text" :disabled="proyecto_inversionista.POR_PAGAR === 0" class="form-control txt-moneda" @keyup="nuevo_pago.IVA_RETENIDO = this.event.target.value;" placeholder="Search for..." />
													<span v-if="proyecto_inversionista.POR_PAGAR === 0" class="text-muted">Ya se ha cubierto toda la inversión</span>
												</div>
												<div class="col-12">
													<label>-ISR Retenido</label>
													<input type="text" :disabled="proyecto_inversionista.POR_PAGAR === 0" class="form-control txt-moneda" @keyup="nuevo_pago.ISR_RETENIDO = this.event.target.value;" placeholder="Search for..." />
													<span v-if="proyecto_inversionista.POR_PAGAR === 0" class="text-muted">Ya se ha cubierto toda la inversión</span>
												</div>
												<div class="col-12 mt-5">
													<div class="dropzone dropzone-default dropzone-primary dz-clickable py-5" id="dropzone_archivo">
														<div class="dropzone-msg dz-message needsclick my-0">
															<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
															<span class="dropzone-msg-desc">Solo imágenes o pdf</span>
														</div>
													</div>
												</div>
											</div>
											<button v-on:click="agregar_pago_archivo" :disabled="proyecto_inversionista.POR_PAGAR === 0" class="btn btn-primary" type="button">Agregar</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<div class="col-12">
							<!--begin: Datatable-->
							<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-inversionistas-pagos">
								<thead>
									<tr>
										<th>Monto</th>
										<th>Tipo de pago</th>
										<th>+IVA</th>
										<th>-IVA Retenido</th>
										<th>-ISR Retenido</th>
										<th>Fecha</th>
										<th>Archivo</th>
										<th></th>
									</tr>
								</thead>
							</table>
							<!--end: Datatable-->
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
						Cerrar</button>
				</div>
			</div>
		</div>
	</div>
</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . ';</script>' : '<script>var id = null; </script>' ?>
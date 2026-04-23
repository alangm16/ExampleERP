<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak >
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5  class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					FECHAS: 
				</h5>
				
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				
				<!--begin::Dropdown-->
				<div  class="dropdown dropdown-inline ml-2">
					<a class="btn btn-primary btn-hover-primary btn-sm btn-icon ml-2" data-toggle="tooltip" title="Agregar fecha" @click="btn_agregar_fecha()">
						<i class="far fa-calendar-plus"></i>
					</a>
					
				</div>
				<!--end::Dropdown-->

			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-body pt-md-15 px-md-18">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li  class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-icono&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Íconos</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-profesor&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-chalkboard-teacher"></i>
									</span>
									<span class="nav-text font-size-lg">Profesores</span>
								</a>
							</li>
							<li  class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-temario&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-list-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Temario</span>
								</a>
							</li>
							<li  class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="flaticon-calendar-with-a-clock-time-tools"></i>
									</span>
									<span class="nav-text font-size-lg">Fechas</span>
									<span v-if="fechas.length === 0"class="label label-lg label-light-warning label-inline">Añadir</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-beneficios&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-thumbs-up"></i>
									</span>
									<span class="nav-text font-size-lg">Beneficios</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-testimoniales&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-comment-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Testimoniales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-curso-preguntas&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-question-circle"></i>
									</span>
									<span class="nav-text font-size-lg">Preguntas frecuentes</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=webinars-cursos-seguimiento&menu=webinars-cursos&id_curso=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-chart-line"></i>
									</span>
									<span class="nav-text font-size-lg">Seguimiento</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
						
					</div>
					
					<br> <br> 
					<table class="table table-separate table-head-custom table-checkable" id="datatable-fechas">
						<thead>
							<tr>
								<th>Nombre</th>
								<th>Descripción</th>
								<th>Docente</th>
								<th>Costo</th>
								<th>Porcentaje descuento</th>
								<th>Fecha inicio</th>
								<th>Fecha final</th>
								<th>Acciones</th>
							</tr>
						</thead>
					</table>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->

		<div class="modal fade" id="modal-agregar-fecha" tabindex="-1" role="dialog"  aria-modal="false">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" >Escribe la información de la fecha</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de inicio </label>
							<div class="col-9">
								<div class="input-group">
									<input class="form-control" type="date"  id="example-date-input" v-model="fecha_inicio"/>
								</div>							
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de termino </label>
							<div class="col-9">
								<div class="input-group">
									<input class="form-control" type="date"  id="example-date-input" v-model="fecha_final"/>
								</div>							
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Hora inicio</label>
							<div class="col-9">
								<div class="input-group">
									<input class="form-control" type="time" value="00:00:00" v-model="hora_inicio"/>
								</div>							
							</div>
						</div>

						<div class="form-group row">
							<label class="col-3 col-form-label">Hora final</label>
							<div class="col-9">
								<div class="input-group">
									<input class="form-control" type="time" value="00:00:00" v-model="hora_final"/>
								</div>							
							</div>
						</div>
						<!-- Campo Docente -->
						<div class="form-group row">
							<label class="col-3 col-form-label">Docente</label>
							<div class="col-9">
								<input type="text" class="form-control" v-model="docente">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Costo</label>
							<div class="col-9">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">$</span>

									</div>
									<input type="text" class="form-control" aria-label="Amount (to the nearest dollar)" v-model="precio"/>
								</div>							
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Porcentaje descuento</label>
							<div class="col-9">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">%</span>
									</div>
									<input type="text" class="form-control" v-model="porcentaje_descuento"/>
								</div>
							</div>
						</div>
						<div class="form-group row" v-if="mostrar_vista_previa">
							<label class="col-3 col-form-label">Vista previa</label>
							<div class="col-9">
								<div class="card card-custom shadow-sm">
									<div class="card-body p-5">
										<div class="text-center mb-4">
											<span class="text-dark-50 font-size-sm font-weight-normal">Precio con descuento</span>
										</div>
										<div class="text-center mb-6">
											<span class="text-primary font-weight-bolder font-size-h1">$ {{precio_con_descuento_format}}</span>
										</div>
										<div class="separator separator-dashed separator-border-2 my-4"></div>
										<div class="row">
											<div class="col-6">
												<div class="d-flex flex-column">
													<span class="text-dark-50 font-size-sm mb-1">Precio original</span>
													<span class="text-dark font-weight-bold font-size-h4" style="text-decoration: line-through;">$ {{precio_original_format}}</span>
												</div>
											</div>
											<div class="col-6 text-right">
												<div class="d-flex flex-column align-items-end">
													<span class="text-dark-50 font-size-sm mb-1">Descuento aplicado</span>
													<span class="text-primary font-weight-bold font-size-h4">{{porcentaje_descuento ? porcentaje_descuento + '%' : '--'}}</span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Descripción</label>
							<div class="col-9">
								<div class="input-group">
									<textarea class="form-control" v-model="descripcion" rows="3"></textarea>
								</div>							
							</div>
						</div>						
					</div>
					<div class="modal-footer">
						<button type="button" class="btn grey btn-secondary" data-dismiss="modal" @click="limpiar_campos()">Cancelar</button>
						<button type="button" class="btn btn-primary" @click="insertar_fecha">Aceptar</button>
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="modal-editar-fecha" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-fecha-label" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" >Editar fecha</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de inicio </label>
							<div class="col-9">
								<div class="input-group">
									<input class="form-control" type="date"  id="example-date-input" v-model="fecha_inicio"/>
								</div>							
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de termino </label>
							<div class="col-9">
								<div class="input-group">
									<input class="form-control" type="date"  id="example-date-input" v-model="fecha_final"/>
								</div>							
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Hora inicio</label>
							<div class="col-9">
								<div class="input-group">
									<input class="form-control" type="time" value="00:00:00" v-model="hora_inicio"/>
								</div>							
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Hora final</label>
							<div class="col-9">
								<div class="input-group">
									<input class="form-control" type="time" value="00:00:00" v-model="hora_final"/>
								</div>							
							</div>
						</div>
						<!-- Campo Docente -->
						<div class="form-group row">
							<label class="col-3 col-form-label">Docente</label>
							<div class="col-9">
								<input type="text" class="form-control" v-model="docente">
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Costo</label>
							<div class="col-9">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">$</span>

									</div>
									<input type="text" class="form-control" aria-label="Amount (to the nearest dollar)" v-model="precio"/>
								</div>							
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Porcentaje descuento</label>
							<div class="col-9">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">%</span>
									</div>
									<input type="text" class="form-control" v-model="porcentaje_descuento"/>
								</div>
							</div>
						</div>
						<div class="form-group row" v-if="mostrar_vista_previa">
							<label class="col-3 col-form-label">Vista previa</label>
							<div class="col-9">
								<div class="card card-custom shadow-sm">
									<div class="card-body p-5">
										<div class="text-center mb-4">
											<span class="text-dark-50 font-size-sm font-weight-normal">Precio con descuento</span>
										</div>
										<div class="text-center mb-6">
											<span class="text-primary font-weight-bolder font-size-h1">$ {{precio_con_descuento_format}}</span>
										</div>
										<div class="separator separator-dashed separator-border-2 my-4"></div>
										<div class="row">
											<div class="col-6">
												<div class="d-flex flex-column">
													<span class="text-dark-50 font-size-sm mb-1">Precio original</span>
													<span class="text-dark font-weight-bold font-size-h4" style="text-decoration: line-through;">$ {{precio_original_format}}</span>
												</div>
											</div>
											<div class="col-6 text-right">
												<div class="d-flex flex-column align-items-end">
													<span class="text-dark-50 font-size-sm mb-1">Descuento aplicado</span>
													<span class="text-primary font-weight-bold font-size-h4">{{porcentaje_descuento ? porcentaje_descuento + '%' : '--'}}</span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Descripción</label>
							<div class="col-9">
								<div class="input-group">
									<textarea class="form-control" v-model="descripcion" rows="3"></textarea>
								</div>							
							</div>
						</div>						
					</div>
					<div class="modal-footer">
						<button type="button" class="btn grey btn-secondary" data-dismiss="modal"  @click="limpiar_campos()">Cancelar</button>
						<button type="button" class="btn btn-primary" @click="editar_fecha">Aceptar</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>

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
					<span  class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoProyecto" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item"> 
								<a href="#" @click="guardar_proyecto(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_proyecto(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_proyecto(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_proyecto(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->

			</div>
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
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<div v-show="vistaNuevoProyecto==false">
								<li class="nav-item mr-3">
									<a class="nav-link" href="?view=leproyectos-formatos-proyecto&menu=leproyectos-proyectos&id=<?php echo $_REQUEST['id'] ?>">
										<span class="nav-icon">
											<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="nav-text font-size-lg">Formatos</span>
									</a>
								</li>
							</div>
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
								<div class="tab-pane show active px-7" id="proyecto_datos_generales" role="tabpanel">
									<!--begin::Row-->
									<div class="row">
										<div class="col-xl-1"></div>
										<div class="col-xl-8 my-2">
											<!--begin::Row-->
											<div class="row">
												<label class="col-3"></label>
												<div class="col-9">
													<h6 class="text-dark font-weight-bold mb-10">Generales</h6>
												</div>
											</div>
											<!--end::Row-->
											<!--begin::Group-->
											<!-- <div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Activo</label>
												<div class="col-3">
													<span class="switch switch-primary">
														<label>
															<input v-model="activo" type="checkbox" checked="checked" name="select" />
															<span></span>
														</label>
													</span>
												</div>
											</div> -->
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Nombre del proyecto</label>
												<div class="col-9">
													<input type="text" id="textNombre" v-model.trim="nombre" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Cliente </label>
												<div class="col-9">
													<select id="select_cliente" class="form-control" v-model.trim="op_cliente_selected" >
														<option v-for="cliente in clientes" v-bind:value="{selected: cliente.ID}">{{cliente.NOMBRE}}</option>
													</select>
													<span class="form-text text-danger" v-show="errors_inputs.includes('CLIENTE')">Debe seleccionar un cliente</span>
												</div>
											</div>
											
											
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Estado del proyecto</label>
												<div class="col-9">
													<select id="select_status" class="form-control" v-model="estado">
														<option v-for="statu in status_opciones" v-bind:value="statu">{{statu}}</option>
													</select>
												</div>
											</div>
											<!--end::Group-->

											<!--begin::Group-->
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row d-flex justify-content-center">
												
											<div class="col-11 ">
												<table class="table table-responsive">
													<thead class="thead-dark">
														<tr class ="text-center">
															<th scope="col">SUJETOS OBLIGADOS</th>
															<th scope="col">MEDIDAS DE APLICACION PRIORITARIA</th>
															<th scope="col">CLASIFICACIÓN</th>
															
														</tr>
													</thead>
													<tbody>
														<tr>
															<th scope="row">ART. 74 FR. I , FR. lll Se excluyen incisos h y m</th>
															<td><p>1.- Capacitación actualizada. <br> 2.- Participacion en simulacros. <br> 3.- Procedimientos específicos cuando aplique.</p></td>
															<td>
															<div class="checkbox-inline d-flex justify-content-center">
															<label class="checkbox checkbox-success ">
																<input type="radio" id="uno" value="1" v-model="ley" name="Checkboxes5"/>
																<span></span>
															</label>
															</div>
															</td>
															
														</tr>
														<tr>
															<th scope="row">ART. 74 FR. lV</th>
															<td><p>1.- Procedimientos específicos. <br> 2.- Simulacros (2 de gabinete y uno de campo). <br> 3.- Programa específico de protección civil si aplica.</p></td>
															<td>
																<div class="checkbox-inline d-flex justify-content-center">
																	<label class="checkbox checkbox-success">
																		<input type="radio" id="dos" value="2" v-model="ley" name="Checkboxes5"/>
																		<span></span>
																	</label>
																</div>
															</td>
														</tr>
														<tr>
															<th scope="row">ART. 74 FR. ll y ART. 80</th>
															<td><p>1.- Procedimientos de emergencias específicos <br> 2. Simulacros evaluados por la autoridad correspondiente <br> 3.- Capacidad especializada <br> 4.- Dictamenes por unidades de verificación vigentes</p></td>
															<td>
																<div class="checkbox-inline d-flex justify-content-center">
																	<label class="checkbox checkbox-success">
																		<input type="radio" id="tres" value="3" v-model="ley" name="Checkboxes5"/>
																		<span></span>
																	</label>
																</div>
															</td>
														</tr>
													</tbody>
												</table>
											</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div>
												<!--end::Group-->
												<!--begin::Group-->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Poblacion fija</label>
													<div class="col-3">
														<input type="number" id="texpobla_fija" placeholder="Poblacion fija" v-model="poblacion_fija" class="form-control">
													</div>
													<label class="col-form-label col-3 text-lg-right text-left">Poblacion flotante</label>
													<div class="col-3">
														<input type="number" id="textpobla_flota" placeholder="Poblacion flotante" v-model="poblacion_flotante" class="form-control ">
													</div>
												</div>
												<!--end::Group-->
												<!--begin::Group-->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Numero de edificios</label>
													<div class="col-3">
														<input type="number" id="texnum_edif" placeholder="Numero de edificios" v-model="numero_edif" class="form-control">
													</div>
													<label class="col-form-label col-3 text-lg-right text-left">Nivel del edificio</label>
													<div class="col-3">
														<input type="number" id="textnivel_edif" placeholder="Nivel del edificio" v-model="nivel_edif"class="form-control">
													</div>
												</div>
											</div>
											
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Nombre del consultor</label>
												<div class="col-9">
													<input placeholder="Nombre del consultor" type="text"   v-model.trim="consultor.NOMBRE" class="form-control">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Correo del consultor</label>
												<div class="col-9">
													<input placeholder="Correo del consultor" type="text"  v-model.trim="consultor.EMAIL" class="form-control">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Nº de Registro</label>
												<div class="col-9">
													<input placeholder="Nombre del supervisor" type="text"  v-model.trim="supervisor" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Fecha de inicio</label>
												<div class="col-9">
													<div class="input-group date">
													<input class="form-control" type="date" v-model="inicio">
													<div class="input-group-append">
														<span class="input-group-text">
															<i class="la la-calendar-check-o"></i>
														</span>
													</div>
												</div>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Tipo de acta constitutiva</label>
												<div class="col-9">
													<select id="select_acta" class="form-control" v-on:click="check_tipo_acta()" v-model.trim="op_acta_selected" >
														<option v-for="acta in actas" v-bind:value="{selected: acta.ID}">{{acta.TIPO_ACTA}}</option>
													</select>
												</div>
											</div>
											<!--end::Group-->
											<div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Acta constitutiva</label>
                                                    <div class="col-9" style="margin-top:15px">
                                                        <!--begin: Wizard Nav-->
                                                            <div >
                                                            <!--begin::Wizard Step 1 Nav-->
                                                            <div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;" >
                                                            <input  v-model="option_acta[0]['RESPONSABLE']" type="checkbox"  v-bind:value="true" >
                                                            <span></span>
                                                            Responsable
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['R_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Responsable
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['COORDINADOR']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Coordinador Operativo
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['C_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Coordinador Operativo
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['JEFE_EDIFICIO']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Jefe de Edificio
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['J_E_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Jefe de Edificio
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['JEFE_PISO']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Jefe de Piso
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['J_P_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Jefe de Piso
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['JEFE_AUXILIOS']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Jefe de la Brigada de Primeros Auxilios
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['J_A_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Jefe de Brigada de Primeros Auxilios
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['JEFE_PREVENCION']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Jefe de la Brigada de Prevención de Incendios
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['PREVENCION_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Jefe de la Brigada Prevención de Incendios
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['JEFE_EVACUACION']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Jefe de la Brigada de Evacuación
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['EVACUACION_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Jefe de la Brigada de Evacuación
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['JEFE_BUSQUEDA']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Jefe de la Brigada de Búsqueda y Rescate
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['J_B_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Jefe de la Brigada de Búsqueda y Rescate
                                                            </label>    
                                                            </div>
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['JEFE_MATERIALES_P']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Jefe de la Brigada de Materiales Peligrosos
                                                            </label>    
                                                            </div>
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['J_MAT_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Jefe de la Brigada de Materiales Peligrosos
                                                            </label>    
                                                            </div>                                                            <!--end::Wizard Step 1 Nav-->
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['JEFE_MULTI']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Jefe de la Brigada Multifuncional
                                                            </label>    
                                                            </div>
                                                            <!--end::Wizard Step 1 Nav-->
															<!--begin::Wizard Step 1 Nav-->
															<div class="checkbox-list" >     
                                                            <label class="checkbox checkbox-success checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="option_acta[0]['J_M_SUPLENTE']" type="checkbox" v-bind:value="true" />
                                                            <span></span>
                                                            Suplente del Jefe de Brigada Multifuncional
                                                            </label>    
                                                            </div>
                                                            <!--end::Wizard Step 1 Nav-->
                                                            </div>
                                                            <!--end: Wizard Nav-->  
															<span class="form-text text-danger" v-show="vistaNuevoProyecto==false">*No se puede modificar <strong>Acta constitutiva</strong> </span>
                                                    </div>
                                            </div>
											<!--begin::Group-->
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
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
	</div>

	<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>

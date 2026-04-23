<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>
<?= $_REQUEST['id_empresa'] ? '<script>var id_empresa = '.$_REQUEST['id_empresa'].'</script>' : '<script>var id_empresa = null </script>'?>
<style>
	.nav .nav-link .nav-text {
		color: #3F4254;
	}

	.nav.nav-pills.nav-light-primary .show>.nav-link,
	.nav.nav-pills.nav-light-primary .nav-link:hover:not(.active) {
		background-color: #F3F6F9;
	}

	.nav.nav-pills.nav-light-primary .nav-link.active {
		background-color: #F3F6F9;
	}

	.nav-icon .svg-icon svg {
		height: 22px;
		width: 22px;
	}

	div.dataTables_wrapper div.dataTables_filter input {
		width: 100% !important;
		
	}
	@media screen and (max-width: 1024px) {
		div.dataTables_wrapper div.dataTables_filter input {
		width: 80% !important;
		
	}
	
		
	}
	@media screen and (max-width: 1200px) {
		.stickyjs{
		position: sticky !important;
		width: 100% !important;
		}
		}
	
		
	
</style>
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
				<h5 id="vistaNombre" v-if="vistaNuevoVacante" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
				</h5>
				<h5 id="vistaNombre" v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar vacante
				</h5>
                <!--begin::Separator-->
                <div v-if="!vistaNuevoVacante" class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center mt-2 mb-2 mr-5"  id="kt_subheader_search">
                    <span v-if="!vistaNuevoVacante" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{vacanteData.TITULO}}</span>
                </div>
                <!--end::Search Form-->
				<div v-if="!vistaNuevoVacante" class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<div class=" bd-highlight max-w-175px ">
				<select class="form-control"  v-model="prueba" id="op_empresa" style="width: 100%" :disabled="vistaNuevoVacante == false" >
					<!-- <option value=" ">-- Mostrar todo --</option> -->
						<option v-for="emp in empresas" v-bind:value="emp.ID">
						{{emp.NOMBRE}}
					</option>
				</select>		
			</div>
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--begin::Dropdown-->
                <div v-if="vistaNuevoVacante" class="dropdown dropdown-inline ml-2">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="icon text-dark-50 fas fa-save"></i>
                        Guardar y Generar PDF &nbsp;
						<i class="icon text-dark-50 fas fa-file-pdf"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-sm">
                        <ul class="navi">
                            <li class="navi-item">
                                <a href="#" @click="guardar_vacante(2)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Guardar y agregar una nueva vacante</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="guardar_vacante(3)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-hourglass-1"></i>
                                    </span>
                                    <span class="navi-text">Guardar y regresar a Vacantes</span>
                                </a>
                            </li>
							<li class="navi-item">
                                <a href="#" @click="guardar_vacante(5)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Guardar y agregar una nueva vacante. <b>Generar PDF</b></span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="guardar_vacante(6)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-hourglass-1"></i>
                                    </span>
                                    <span class="navi-text">Guardar y regresar a Vacantes. <b>Generar PDF</b></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!--end::Dropdown-->
                <!--begin::Dropdown-->
                <div v-else class="dropdown dropdown-inline ml-2">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="icon text-dark-50 fas fa-save"></i>
                        Actualizar y Generar PDF &nbsp;
						<i class="icon text-dark-50 fas fa-file-pdf"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-sm">
                        <ul class="navi">
                            <li class="navi-item">
                                <a href="#" @click="editar_vacante(1)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-writing"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y seguir editando</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="editar_vacante(2)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y agregar una nueva vacante</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="editar_vacante(3)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-hourglass-1"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y regresar a Vacantes</span>
                                </a>
                            </li>
							<li class="navi-item">
                                <a href="#" @click="editar_vacante(4)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-writing"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y seguir editando. <b>Generar PDF</b></span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="editar_vacante(5)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y agregar una nueva vacante. <b>Generar PDF</b></span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="editar_vacante(6)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-hourglass-1"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y regresar a Vacantes. <b>Generar PDF</b></span>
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
	<div class="d-flex flex-column-fluid"><!--begin::Entry-->
		<div class="container-fluid"><!--begin::Container-->
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Aside-->
				<div class="col-md-5 col-xl-3" id="">
					<!--begin::Card-->
					<div class="card card-customsticky" data-sticky="true" data-margin-top="134" data-sticky-class="stickyjs">
						<div class="card-body">
							<ul class="nav flex-column nav-light-primary nav-bold nav-pills">
								<li class="nav-item mb-2">
									<a class="nav-link py-4 active" data-toggle="tab" href="#datos_de_contacto">
										<span class="nav-text font-size-lg">Datos de contacto</span>
									</a>
								</li>
								<li class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#caracteristicas_del_puesto">
										<span class="nav-text font-size-lg">Características del puesto</span>
									</a>
								</li>
								<li class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#educacion">
										<span class="nav-text font-size-lg">Educación, competencias y habilidades</span>
									</a>
								</li>
								<li class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#sueldo_prestaciones">
										<span class="nav-text font-size-lg">Sueldo y prestaciones</span>
									</a>
								</li>
								<li class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#reclutamiento">
										<span class="nav-text font-size-lg">Proceso de reclutamiento</span>
									</a>
								</li>
								<li class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#aspectos_laborales">
										<span class="nav-text font-size-lg">Aspectos laborales</span>
									</a>
								</li>
								<li v-if="!vistaNuevoVacante"  class="nav-item mb-2">
									<a class="nav-link py-4" @click="confirmarSalida()">
										<span class="nav-icon">
											<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="nav-text font-size-lg">Solicitudes</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<!--end::Card-->
				</div>
				<!--end::Aside-->
				<!--begin::Content-->
				<div class="col-md-7 col-xl-9" v-if="id_empresa != '' && id_empresa != null">
					<div class="tab-content">
						<div class="tab-pane fade show active" id="datos_de_contacto" role="tabpanel" aria-labelledby="datos_de_contacto">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_datos_de_contacto">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Datos de Contacto</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Razón social de la empresa</label>
													<input v-model="empresaData.RAZON_SOCIAL" type="text" class="form-control" disabled/>
												</div>
												<div class="col-6">
													<label>Nombre comercial de la empresa</label>
													<input v-model="empresaData.NOMBRE_EMPRESA" type="text" class="form-control" disabled/>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Giro de la empresa</label>
													<input v-model="empresaData.GIRO_EMPRESA" type="text" class="form-control" disabled/>
												</div>
												<div class="col-6">
													<label>Tamaño de la empresa</label>
													<input v-model="empresaData.TAMANO_EMPRESA" type="text" class="form-control" disabled/>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Dirección física</label>
													<input v-model="empresaData.DIRECCION_EMPRESA" type="text" class="form-control" disabled/>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Nombre del contacto</label>
													<input v-model.trim="empresaData.NOMBRE_CONTACTO" type="text" class="form-control" disabled/>
												</div>
												<div class="col-6">
													<label>Puesto del contacto</label>
													<input v-model.trim="empresaData.PUESTO_CONTACTO" type="text" class="form-control" disabled/>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Teléfonos del contacto</label>
													<input v-model.trim="empresaData.TELEFONO_CONTACTO" type="text" class="form-control" disabled/>
												</div>
												<div class="col-6">
													<label>Email del contacto</label>
													<input v-model.trim="empresaData.EMAIL_CONTACTO" type="text" class="form-control" disabled/>
												</div>
											</div><!--end::Group-->
										</div>
									</div>
								</div><!--end::Body-->
							</div><!--end::Card Datos de contacto-->
						</div><!--end::Tab Pane Datos de contacto-->
						<div class="tab-pane fade" id="caracteristicas_del_puesto" role="tabpanel" aria-labelledby="caracteristicas_del_puesto">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_caracteristicas_del_puesto">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Características del puesto</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Nombre del puesto a cubrir</label>
													<input v-model.trim="vacanteData.TITULO" type="text" class="form-control" />
												</div>
												<div class="col-6">
													<label>Número de posiciones a reclutar</label>
													<input v-model="vacanteData.NUMERO_POSICIONES" type="number" class="form-control" min="0"/>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Lugar de trabajo</label>
													<select class="form-control datatable-input" v-model="paisElegido" id="input-job-location">
														<option value="" selected>Elige una opción</option>
                                        				<option v-for="pais in latam_paises" :value="pais" v-bind:value="pais" v-bind:key="pais">{{pais}}</option>
                                    				</select>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Detalles del trabajo</label>
													<input v-model.trim="vacanteData.JOB_DETAILS" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Objetivo del puesto</label>
													<input v-model.trim="vacanteData.OBJETIVO_PUESTO" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Actividades del puesto</label>
													<input v-model.trim="vacanteData.ACTIVIDADES_PUESTO" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>¿A qué puesto reportará?</label>
													<input v-model.trim="vacanteData.PUESTO_A_REPORTAR" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Días de trabajo</label>
													<select class="form-control datatable-input" v-model="diasElegidos" id="input-dias-trabajo" multiple="multiple">
														<option value="" disabled selected>ctrl al hacer clic: elección múltiple</option>
														<option :value = "'Lunes'">Lunes</option>
														<option :value = "'Martes'">Martes</option>
														<option :value = "'Miércoles'">Miércoles</option>
														<option :value = "'Jueves'">Jueves</option>
														<option :value = "'Viernes'">Viernes</option>
														<option :value = "'Sábado'">Sábado</option>
														<option :value = "'Domingo'">Domingo</option>
                                    				</select>
												</div>
												<div class="col-6">
													<label>Horario laboral</label>
													<input v-model.trim="vacanteData.HORARIO_LABORAL" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Dirección de oficina</label>
													<input v-model.trim="vacanteData.LUGAR_TRABAJO" type="text" class="form-control"/>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Rango de edad</label>
													<input v-model.trim="vacanteData.RANGO_EDAD" type="text" class="form-control" />
												</div>
												<div class="col-6">
													<div>Sexo: {{ vacanteData.SEXO }}</div>
													<input type="radio" id="one" value="Masculino" v-model="vacanteData.SEXO" />
													<label for="one">Masculino</label>
													<input type="radio" id="two" value="Femenino" v-model="vacanteData.SEXO" />
													<label for="two">Femenino</label>
													<input type="radio" id="three" value="Indistinto" v-model="vacanteData.SEXO" />
													<label for="three">Indistinto</label>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Estado civil</label>
													<input v-model.trim="vacanteData.ESTADO_CIVIL" type="text" class="form-control" />
												</div>
												<div class="col-6">
													<label>¿Tendrá gente a su cargo?</label>
													<input v-model.trim="vacanteData.GENTE_A_CARGO" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>¿Con qué otros actores internos de la compañía se relaciona?</label>
													<input v-model.trim="vacanteData.ACTORES_INTERNOS" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>¿Con qué actores externos a la compañía se relaciona?</label>
													<input v-model.trim="vacanteData.ACTORES_EXTERNOS" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Siguiente nivel de promoción de la posición</label>
													<input v-model.trim="vacanteData.SIGUIENTE_POSICION" type="text" class="form-control" />
												</div>
											</div><!--end::Group-->
										</div>
									</div>
								</div><!--end::Body-->
							</div><!--end::Card Características del puesto-->
						</div><!--end::Tab Pane Características del puesto-->
						<div class="tab-pane fade" id="educacion" role="tabpanel" aria-labelledby="educacion">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_educacion">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Educación, competencias y habilidades</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Escolaridad</label>
													<input v-model.trim="vacanteData.ESCOLARIDAD" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Experiencia requerida</label>
													<input v-model.trim="vacanteData.EXPERIENCIA_REQUERIDA" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Competencia requerida</label>
													<input v-model.trim="vacanteData.COMPETENCIAS_REQUERIDAS" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Habilidades, conocimientos u otros requerimientos</label>
													<input v-model.trim="vacanteData.CONOCIMIENTOS" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Responsabilidades clave</label>
													<input v-model.trim="vacanteData.RESPONSABILIDADES_CLAVE" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Responsabilidades compartidas (áreas internas / áreas externas)</label>
													<input v-model.trim="vacanteData.RESPONSABILIDADES_COMPARTIDAS" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Alcance de la posición (Regional/Local/Global)</label>
													<input v-model.trim="vacanteData.ALCANCE_POSICION" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-3">
													<label>Porcentaje de paquetería Office</label>
													<input v-model.trim="vacanteData.PAQUETERIA_OFFICE" type="number" class="form-control" min="0" max="100" placeholder="% de 0 - 100."/>
												</div>
												<div class="col-9">
													<label>¿Para qué función(es) lo(s) utiliza?</label>
													<input v-model.trim="vacanteData.FUNCION_PAQUETERIA" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-3">
													<label>Porcentaje de paquetería de software adicionales</label>
													<input v-model.trim="vacanteData.SOFTWARE_ADICIONAL" type="number" class="form-control" min="0" max="100" placeholder="% de 0 - 100 ."/>
												</div>
												<div class="col-9">
													<label>¿Para qué función(es) lo(s) utiliza?</label>
													<input v-model.trim="vacanteData.FUNCION_SOFTWARE" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Herramientas, maquinaria o equipo a utilizar (Describir)</label>
													<input v-model.trim="vacanteData.HERRAMIENTAS" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Idiomas adicionales (especificar idioma y nivel: básico, intermedio, avanzado) </label>
													<input v-model.trim="vacanteData.IDIOMAS" type="text" class="form-control" />
												</div>
											</div><!--end::Group-->
										</div>
									</div>
								</div><!--end::Body-->
							</div><!--end::Card Educacion...-->
						</div><!--end::Tab Pane Educacion...-->
						<div class="tab-pane fade" id="sueldo_prestaciones" role="tabpanel" aria-labelledby="sueldo_prestaciones">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_sueldo_prestaciones">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Sueldo y prestaciones</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-6">
													<label>Sueldo mensual</label>
													<div class="input-group-prepend">
														<span class="input-group-text">$</span>
													<input type="text" id="sueldo"class="form-control txt-moneda" placeholder="0.0" v-on:blur="cambiar_formato()"/>
													</div>
												</div>
												<div class="col-6">
													<label>Periodo de pago</label>
													<select class="form-control form-control-alternative" v-model="periodoElegido">
														<option value="" selected>Elige una opción</option>
														<option :value = "'Diario'">Diario</option>
														<option :value = "'Semanal'">Semanal</option>
														<option :value = "'Quincenal'">Quincenal</option>
														<option :value = "'Mensual'">Mensual</option>
													</select>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Prestaciones</label>
													<select class="form-control form-control-alternative" v-model="prestacionElegida">
														<option value="" selected>Elige una opción</option>
														<option :value = "'Sin prestaciones'">Sin prestaciones</option>
														<option :value = "'Prestaciones de ley'">Prestaciones de ley</option>
														<option :value = "'Superiores a la ley'">Superiores a la ley</option>
													</select>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<!--<div v-if="prestacionElegida.selected == 'Superiores a la ley'" class="form-group row">
												<div class="col-12">
													<label>Especificar prestaciones </label>
													<input type="text" class="form-control" disabled/>
												</div>
											</div>-->
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-5">
													<label>Porcentaje de comisiones por venta</label>
													<input v-model.trim="vacanteData.COMISION_VENTA" type="number" class="form-control" min="0" max="100" placeholder="Vacío para N/A. % de 0 a 100."/>
												</div>
												<div class="col-7">
													<label>Ganancia promedio mensual de comisiones (en pesos mexicanos)</label>
													<input v-model.trim="vacanteData.GANANCIA_PROMEDIO" type="number" class="form-control" min="0" max="100" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Métricas de ventas mensuales (objetivos de venta) </label>
													<input v-model.trim="vacanteData.METRICAS_VENTA" type="text" class="form-control" />
												</div>
											</div><!--end::Group-->
										</div>
									</div>
								</div><!--end::Body-->
							</div><!--end::Card Sueldo y prestaciones-->
						</div><!--end::Tab Pane Sueldo y prestaciones-->
						<div class="tab-pane fade" id="reclutamiento" role="tabpanel" aria-labelledby="reclutamiento">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_reclutamiento">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Proceso de reclutamiento</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-2">
													<label>Número de entrevistas con el cliente</label>
													<input v-model.trim="vacanteData.NUMERO_ENTREVISTAS" type="number" class="form-control" min="0" />
												</div>
												<div class="col-10">
													<label>¿Quién(es) entrevisa(n) (nombre/posición)</label>
													<input v-model.trim="vacanteData.ENTREVISTADOR" type="text" class="form-control" /> <br>
													<label>Entrevistador sustituto (nombre/posición) en caso de ausencia del entrevistador principal</label>
													<input v-model.trim="vacanteData.ENTREVISTADOR_SUSTITUTO" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-5">
													<label>¿Aplican alguna prueba psicométrica?</label>
												</div>
												<div class="col-1">
													<input v-model="check_prueba_psicometrica" type="checkbox" class="form-control" />
												</div>
												<div class="col-6">
													<input v-if="check_prueba_psicometrica" type="text" class="form-control" v-model="vacanteData.PRUEBA_PSICOMETRICA"/>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-5">
													<label>¿Aplican algún estudio socioeconómcio, médico o de otro tipo?</label>
												</div>
												<div class="col-1">
													<input type="checkbox" v-model="check_estudio_socioeconomico" class="form-control" />
												</div>
												<div class="col-6">
                                        			<input v-if="check_estudio_socioeconomico" type="text" class="form-control" v-model="vacanteData.ESTUDIO_SOCIOECONOMICO"/>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Durante la entrevista, ¿Qué particularidad es importante observar?</label>
													<input v-model.trim="vacanteData.PARTICULARIDAD_OBSERVAR" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Application form</label>
													<input v-model.trim="vacanteData.APPLICATION_FORM" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Fases del proceso de contratación</label>
													<select class="form-control form-control-alternative" v-model="fasesElegidas" multiple="multiple">
														<option value="" disabled selected>Elige múltiples opciones al presionar ctrl al momento de hacer clic</option>
														<option v-for="option in option_fases_contratacion" :value="option">
															{{ option }}
														</option>
													</select>
												<div class="form-group">
													<div class="checkbox-inline">
														<label class="checkbox">
															<input type="checkbox" v-model="fase_adicional"/>
															<span></span>
															Agregar fase adicional
														</label>												 
													</div>
												</div>
												<div class="form-group row">
													<div class="col-12" v-if="fase_adicional === true">
														<label>Fase adicional</label>
														<input type="text" class="form-control" v-model="fase_agregada"> 
													</div>
												</div>
												<div class="form-group">
													<div class="checkbox-inline">
														<label class="checkbox">
															<input type="checkbox" v-model="background_requerido"/>
															<span></span>
															Background check requerido
														</label>												 
													</div>
												</div>
												<div class="col-12" v-if="background_requerido === true && fasePersonalizadaBackground === false">
													<label>Fases del proceso de contratación en donde se realizará el background check</label>
													<select class="form-control form-control-alternative" v-model="faseSeleccionadaBackground">
														<option value="" disabled selected>Fases de contratación</option>
														<option v-for="option in fasesElegidas" :value="option">
															{{ option }}
														</option>
													</select>
												</div>
												<div class="form-group" v-if="fase_adicional === true && background_requerido === true">
													<div class="checkbox-inline">
														<label class="checkbox mt-2">
															<input type="checkbox" v-model="fasePersonalizadaBackground"/>
															<span></span>
															Seleccionar fase adicional para realizar background check
														</label>												 
													</div>
												</div>
												<div class="form-group" v-if="fase_adicional === true && background_requerido === true && fasePersonalizadaBackground === true">
													<select class="form-control form-control-alternative" v-model="faseSeleccionadaBackground">
														<option :value="fase_agregada" selected>{{fase_agregada}}</option>
													</select>
												</div>
												</div>
											</div>
											<!--end::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Preguntas de aplicaciones personalizadas</label>
													<input v-model.trim="vacanteData.CUSTOM_APPLICATION_QUESTION" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Motivos potenciales de posible rechazo del candidato</label>
													<input v-model.trim="vacanteData.MOTIVOS_RECHASO" type="text" class="form-control" />
												</div>
											</div><!--end::Group-->
										</div>
									</div>
								</div><!--end::Body-->
							</div><!--end::Card reclutamiento-->
						</div><!--end::Tab Pane reclutamiento-->
						<div class="tab-pane fade" id="aspectos_laborales" role="tabpanel" aria-labelledby="aspectos_laborales">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_aspectos_laborales">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Aspectos laborales</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-3">
													<label>Contratación directa por la empresa</label>
                                                    </div><div class="col-2">
													<input v-model.trim="checkContratacion" type="checkbox" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-3">
													<label>Contractor / Freelancer</label>
                                                    </div><div class="col-2">
													<input v-model.trim="checkContractor" type="checkbox" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-3">
													<label>Tercerizado con Pearo</label>
                                                </div><div class="col-2">
													<input v-model.trim="checkTercerizado" type="checkbox" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-5">
													<label>Tipo de contrato de servicios</label>
													<select class="form-control form-control-alternative" v-model="tipoContratoElegido">
														<option value="" selected>Elige una opción</option>
														<option :value = "'Temporal'">Temporal</option>
														<option :value = "'Prácticas'">Prácticas</option>
														<option :value = "'Formación y aprendizaje'">Formación y aprendizaje</option>
													</select>
												</div>
											</div><!--end::Group-->
										</div>
									</div>
								</div><!--end::Body-->
							</div><!--end::Card Aspectos laborales-->
						</div><!--end::Tab Pane Aspectos laborales-->
					</div><!--end::Tab Content-->
				</div><!--end::Content-->
				<div v-else>Seleccione una empresa a cual asignarle la vacante.</div>
			</div><!--end::Profile 4-->
		</div><!--end::Container-->
	</div><!--end::Entry-->
</div>
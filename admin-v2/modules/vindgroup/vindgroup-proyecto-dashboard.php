<style>
		@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
		}
		.title{
			font-size: 11px;
		}
		.reporte{
			align-items: center;
			display: flex;
			flex-direction: column;
			background-color: none;
			margin-top: 40px;
		}
		.red{
			background-color: #ff0000;
		}
		#reporte{
			background-color: none;
		}
		.reporte table, .reporte  th, .reporte td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
			font-family: 'Arial_Narrow';
        }
                
        .espacio  {
            height:26px;

           
		}
        .campo {
            width: 120px;
        }
        .left {
            text-align: left !important;
            height: 30px;
            background-color: #b6b5b5;
            width: 100px;
        }
        table {
             width: 90%; 
			 background-color: none;
        }
        .restrictions{
            font-size: 9px;
        }
        .background{
            background-color: #b6b5b5; 
        }
		.actividades{
			 min-width: 250px;
			 text-align: left;
		}
		.horas{
			min-width: 50px;
		}
		.wtg{
			min-width: 70px;
		}
		
			table {

			overflow-x:auto;
			}
			table td {
			word-wrap: break-word;
			max-width: 500px;
			}
			#datatable-actividades td {
			white-space:inherit;
			}
</style>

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
				<span class="text-dark font-weight-bold mt-2 mb-2 mr-5" id="kt_subheader_total">{{proyecto.NOMBRE}}&nbsp;&nbsp;&nbsp;&nbsp;</span>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Dashboard</span>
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
		<div class="container-fluid" v-cloak>
			<!--begin::Profile Personal Information-->
			<div class="d-flex flex-row"style=" height: 100%;">
				<!--begin::Aside-->
				<div class="flex-row-auto offcanvas-mobile w-300px w-xxl-350px" id="kt_profile_aside">
					<!--begin::Profile Card-->
					<div class="card card-custom"style=" height: 100%;">
						<!--begin::Body-->
						<div class="card-body pt-4">
							<!--begin::Toolbar-->
							<div class="d-flex justify-content-end">
								<div class="dropdown dropdown-inline">
									<div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
									</div>
								</div>
							</div>
							<!--end::Toolbar-->
							<!--begin::User-->
							<div class="d-flex align-items-center">
								<div>
									<span class="font-weight-bolder font-size-h5 text-dark-75">{{proyecto.NOMBRE}}</span>
									<div class="text-muted">Código: {{proyecto.CODIGO}}</div>
									<div class="mt-2">	
									</div>
								</div>
							</div>
							<!--end::User-->
							<!--begin::Contact-->
							<div class="py-9">
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Servicio:</span>
									<a class="text-muted text-hover-primary">{{proyecto.SERVICIO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Inicio:</span>
									<a class="text-muted text-hover-primary">{{proyecto.FECHA_INICIO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Categoria:</span>
									<a class="text-muted text-hover-primary">{{proyecto.CATEGORIA}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Estado:</span>
									<a class="text-muted text-hover-primary">{{proyecto.STATUS}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Parque eólico:</span>
									<a class="text-muted text-hover-primary">{{proyecto.PARQUE}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Cliente:</span>
									<span class="text-muted text-hover-primary">{{proyecto.CLIENTE}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">WTGS:</span>
									<span class="text-muted text-hover-primary">{{proyecto.WTGS}}</span>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Encargado:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ENCARGADO_NOMBRE}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Puesto:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ENCARGADO_PUESTO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Teléfono:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ENCARGADO_TELEFONO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Correo:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ENCARGADO_CORREO}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Etapa del proyecto:</span>
									<a class="text-muted text-hover-primary">{{proyecto.ETAPA}}</a>
								</div>
							</div>
							<!--end::Contact-->
							<!--begin::Nav-->
							<div class="navi navi-bold navi-hover navi-active navi-link-rounded">
								
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="far fa-id-card"></i>
										</span>
										<span class="navi-text font-size-lg">Datos Generales</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="?view=vindgroup-wizard&menu=vindgroup-wizard&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Servicio a realizar</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-tecnicos&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fab fa-phabricator"></i>
										</span>
										<span class="navi-text font-size-lg">Técnicos</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="?view=vindgroup-actividades&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<polygon points="0 0 24 0 24 24 0 24"/>
												<path d="M23.3743557,18.8971143 C22.131715,21.0494311 18.4102262,21.2272253 15.0621778,19.2942286 C11.7141295,17.361232 10.0073593,14.0494311 11.25,11.8971143 C12.4926407,9.74479751 16.2141295,9.56700338 19.5621778,11.5 C22.9102262,13.4329966 24.6169963,16.7447975 23.3743557,18.8971143 Z" fill="#000000" opacity="0.3"/>
												<ellipse fill="#000000" opacity="0.3" transform="translate(12.500000, 9.000000) rotate(-180.000000) translate(-12.500000, -9.000000) " cx="12.5" cy="9" rx="4.5" ry="7"/>
												<path d="M1.25,18.8971143 C0.00735931295,16.7447975 1.71412946,13.4329966 5.06217783,11.5 C8.41022619,9.56700338 12.131715,9.74479751 13.3743557,11.8971143 C14.6169963,14.0494311 12.9102262,17.361232 9.56217783,19.2942286 C6.21412946,21.2272253 2.49264069,21.0494311 1.25,18.8971143 Z" fill="#000000" opacity="0.3"/>
											</g>
										</svg>
										</span>
										<span class="navi-text font-size-lg">Aerogeneradores</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-reporte-diario&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4">
										<span class="navi-icon mr-2">
											<span class="svg-icon">
												<!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
												<i class="fas fa-calendar-day"></i>
												<!--end::Svg Icon-->
											</span>
										</span>
										<span class="navi-text font-size-lg">Reporte diario</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-reporte-semanal&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-calendar-week"></i>
										</span>
										<span class="navi-text font-size-lg">Reporte semanal</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-actividad&menu=vindgroup-proyectos&id=<?php echo($_REQUEST["id"])?>" class="navi-link py-4"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="navi-text font-size-lg">Actividad</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-proyecto-materiales&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>" class="navi-link py-4 "  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-shapes"></i>
										</span>
										<span class="navi-text font-size-lg">Materiales</span>
									</a>
								</div>

								<div class="navi-item mb-2">
									<a href="#" class="navi-link py-4 active"  data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
												<i class="fas fa-chart-pie"></i>
										</span>
										<span class="navi-text font-size-lg">Dashboard</span>
									</a>
								</div>
								
							</div>
							<!--end::Nav-->
						</div>
						<!--end::Body-->
					</div>
					<!--end::Profile Card-->
				</div>
				<!--end::Aside-->
				<!--begin::Content-->
				<div class="flex-row-fluid ml-lg-8">
				<!--begin::Card-->
				<div class="card card-custom" style=" height: 100%;">
 					<div class="card-header py-3">
  						<div>
							<div class="card-title align-items-start flex-column">
								<h3 class="card-label font-weight-bolder text-dark">Dashboard</h3>
							</div>
							<div>
  							 
  						</div>
						</div>
  						
					 </div>
					 <div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
					<!--begin::Entry-->
						<div class="d-flex flex-column-fluid">
						<!--begin::Container-->
							<div class="container" v-cloak> 
								<div class="card-body pt-md-10 px-md-15">
								<!--begin: Datatable-->
									<form class="form" id="kt_form">
							<div class="tab-content">
								<!--begin::Tab-->
								<div class="tab-pane show active px-7" id="proyecto_datos_generales" role="tabpanel">
									<!--begin::Row-->
									<div class="row">
                                        <div class="col-12 row justify-content-center">
                                <div class="col-lg-4">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Numero de técnicos</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.TECNICOS}}</h4>
                                        <p>Técnicos trabajando</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Aerogeneradores terminados</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.WTGS_completos}} de {{totales.WTGS}}</h4>
                                        <p>Número de WTGs al 100%</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Horas totales trabajadas</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.HORAS | numero}}</h4>
                                        <p>Total de horas trabajadas</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Horas totales stand-by</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.HORAS_STANDBY | numero}}</h4>
                                        <p>Total de horas stand-by</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                            </div>
									</div>
                                    <div class="row">
                <div class="col-12">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    Horas trabajadas en {{current_year}}
                                </h3>
                            </div>
                            <div class="d-flex align-items-center flex-wrap mr-2">
                                <label>Tipo de rango:&nbsp;</label><br>
                                <select  v-model="select_rango">
                                    <option :value = "{selected: 'd'}">Día</option>
                                    <option :value = "{selected: 's'}">Semana</option>
                                    <option :value = "{selected: 'm'}">Mes</option>
                                </select>&nbsp;&nbsp;
                                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                                <label>Rango de fechas:&nbsp;</label><br>
                                <a  class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
                                    <span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
                                    <span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
                                </a>&nbsp;&nbsp;
                                <button class="btn btn-primary btn-primary--icon" @click="obtener_datos" id="botonBuscar">
                                    <span>
                                        <i class="la la-search"></i>
                                        <span>Buscar</span>
                                    </span>
                                </button>&nbsp;&nbsp;
                            </div>
                        </div>
                        <div class="card-body" >
                            <div class="d-flex">
                            </div>
                            <!--begin::Chart-->
                            <div id="chart"></div>
                            <!--end::Chart-->
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
            </div>
									<!--end::Row-->
								</div>
								<!--end::Tab-->
							</div>
						</form>
									<!--end: Datatable-->
								</div>	
								<!--end::Card-->
							</div>
							<!--end::Container-->
						</div>
						<!--end::Entry-->
					</div>
					<!--end::Card-->
				</div>
 				</div>
			</div>
		</div>
	</div>

</div>

	<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>

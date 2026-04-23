<style>
	@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
		}
	   .reporte-semanal{
            align-items: center;
            display: flex;
            flex-direction: column; 
            writing-mode: rl;
        }
        .reporte-semanal table, .reporte-semanal  th, .reporte-semanal td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
			font-family: 'ArialNarrow';
        }
		.title{
			font-size: 11px;
		}
		.reporte table, .reporte  th, .reporte td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
        }
                
        .espacio  {
            height:26px;
		}
        .campo {
            width: 60px;
        }
        .left {
            text-align: left !important;
        }
		.rigth{
			text-align: right !important;
		}
		.dark-left{
			text-align: left !important;
			background-color: #000;
			color: #fff;
		}
		.img{
			height: 120px;
			width: 200px;
		}
		.img-h{
			height: 200px;
			width: 50%;
			
		}
		.heigth{
			height: 120px;
		}
		.vertical{
            writing-mode: vertical-rl;
            transform: rotate(180deg);
			background-color: #FFE6FF;
        }
		.blue-left{
			text-align: left !important;
			background-color: #05238A;
			color: #fff;
		}
		.aqua-left{
			text-align: left !important;
			background-color: #00FFFF;
		}
        table {
             width: 95%; 
			 background-color: none;
			 font-family: 'ArialNarrow';
			 font-size: 9px;
        }
        .restrictions{
            font-size: 9px;
        }
        .background{
            background-color: #b6b5b5; 
        }
		.fecha{
			font-size: 7px;
			width: 40px;
		
		}
		.page {
			min-height: 940px;
			width: 100%;
		}
		.reporte{
			height: 30px;
		}
		.dark{
			background-color: #000;
			color: #fff;
		}
		.gray{
			background-color: #b6b5b5;
			color: #000;
			text-align: left;
		}
</style>
<?php
$response = file_get_contents(GLOBAL_APISERVER.'/private/vindgroup/checklist_wtg/?wtg='.$_REQUEST['id'].'&filtro=todos', false, $context);
$totalPre = json_decode($response)->data;
$total = count($totalPre);
$response2 = file_get_contents(GLOBAL_APISERVER.'/private/vindgroup/checklist_wtg/?wtg='.$_REQUEST['id'].'&filtro=contestadas', false, $context);
$contestadosPre = json_decode($response2)->data;
$terminados = count($contestadosPre);
//Calcular porcentaje
$porcentaje = intval(($terminados/$total)*100);
?>
<?= $_REQUEST['id_tab'] ? '<script type="application/javascript">var id_tab = '.$_REQUEST['id_tab'].'</script>' : '<script type="application/javascript">var id_tab = 1; </script>'?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div id="clevercloud-loading">
		<img src="assets/images/clevercloud-loader.gif">
	</div>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Aerogenerador
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<!--<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{proyecto.NOMBRE}}&nbsp;&nbsp;&nbsp;&nbsp;</span>
				</div>-->
				<!--end::Search Form-->
				<!--begin::Separator-->
				<!--<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>-->
				<!--end::Separator-->
				<!--begin::Search Form-->
				<!--<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{proyecto.SERVICIO}}</span>
				</div>-->
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid" id="informacion-mostrada">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Profile Personal Information-->
			<div class="d-flex flex-row">
				<!--begin::Aside-->
				<div class="flex-row-auto offcanvas-mobile w-300px w-xxl-350px" id="kt_profile_aside">
					<!--begin::Profile Card-->
					<div class="card card-custom card-stretch">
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
									<a href="#" class="font-weight-bolder font-size-h5 text-dark-75 text-hover-primary">{{wtg.NOMBRE}}</a>
									<!--<div class="text-muted">{{proyecto.PARQUE}}</div>-->
									<div class="mt-2">
										
									</div>
								</div>
							</div>
							<!--end::User-->
							<!--begin::Contact-->
							<div class="py-9">
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Cliente:</span>
									<a href="" class="text-muted text-hover-primary ver-cliente" key="{{proyecto.ID_CLIENTE}}">{{proyecto.CLIENTE}}</a>							
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Parque:</span>
									<a href="" class="text-muted text-hover-primary ver-parque">{{proyecto.PARQUE}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Servicio:</span>
									<a v-bind:href="'./?view=vindgroup-servicios-actividades&menu=vindgroup-servicios&id='+ proyecto.ID_SERVICIO" class="text-muted text-hover-primary">{{proyecto.SERVICIO}}</a>	
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Proyecto:</span>
									<a v-bind:href="'./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id='+
									proyecto.ID" class="text-muted text-hover-primary">{{proyecto.NOMBRE}}&nbsp;&nbsp;&nbsp;&nbsp;</a>
								</div>
								<!--<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Usuarios por elevador:</span>
									<a href="#" class="text-muted text-hover-primary">{{wtg.USUARIOS_ELEVADOR}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Última inspección:</span>
									<a href="#" class="text-muted text-hover-primary">{{wtg.ULTIMA_INSPECCION}}</a>
								</div>
								<div class="d-flex align-items-center mb-2">
									<span class="font-weight-bold mr-2">Próxima inspección:</span>
									<a href="#" class="text-muted text-hover-primary">{{wtg.PROXIMA_INSPECCION}}</a>
								</div>-->
							</div> 							
							<!--end::Contact-->
							<!--begin::Nav-->
							<div class="navi navi-bold navi-hover navi-active navi-link-rounded">
								
								<div class="navi-item mb-2">
									<a href="?view=vindgroup-aerogenerador-actividades&menu=vindgroup-aerogenerador&id=<?php echo($_REQUEST["id"])?>&proyecto=<?php echo($_REQUEST["proyecto"])?>" class="navi-link py-4">
										<span class="navi-icon mr-2">
											<span class="svg-icon">
												<!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24" />
														<path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
														<path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero" />
													</g>
												</svg>
												<!--end::Svg Icon-->
											</span>
										</span>
										<span class="navi-text font-size-lg">Actividades</span>
									</a>
								</div>
								<div class="navi-item mb-2">
									<a href="#" class="navi-link py-4 active">
										<span class="navi-icon mr-2">
											<span class="svg-icon">
												<!--begin::Svg Icon | path:assets/media/svg/icons/Code/Compiling.svg-->
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<rect x="0" y="0" width="24" height="24" />
														<path d="M2.56066017,10.6819805 L4.68198052,8.56066017 C5.26776695,7.97487373 6.21751442,7.97487373 6.80330086,8.56066017 L8.9246212,10.6819805 C9.51040764,11.267767 9.51040764,12.2175144 8.9246212,12.8033009 L6.80330086,14.9246212 C6.21751442,15.5104076 5.26776695,15.5104076 4.68198052,14.9246212 L2.56066017,12.8033009 C1.97487373,12.2175144 1.97487373,11.267767 2.56066017,10.6819805 Z M14.5606602,10.6819805 L16.6819805,8.56066017 C17.267767,7.97487373 18.2175144,7.97487373 18.8033009,8.56066017 L20.9246212,10.6819805 C21.5104076,11.267767 21.5104076,12.2175144 20.9246212,12.8033009 L18.8033009,14.9246212 C18.2175144,15.5104076 17.267767,15.5104076 16.6819805,14.9246212 L14.5606602,12.8033009 C13.9748737,12.2175144 13.9748737,11.267767 14.5606602,10.6819805 Z" fill="#000000" opacity="0.3" />
														<path d="M8.56066017,16.6819805 L10.6819805,14.5606602 C11.267767,13.9748737 12.2175144,13.9748737 12.8033009,14.5606602 L14.9246212,16.6819805 C15.5104076,17.267767 15.5104076,18.2175144 14.9246212,18.8033009 L12.8033009,20.9246212 C12.2175144,21.5104076 11.267767,21.5104076 10.6819805,20.9246212 L8.56066017,18.8033009 C7.97487373,18.2175144 7.97487373,17.267767 8.56066017,16.6819805 Z M8.56066017,4.68198052 L10.6819805,2.56066017 C11.267767,1.97487373 12.2175144,1.97487373 12.8033009,2.56066017 L14.9246212,4.68198052 C15.5104076,5.26776695 15.5104076,6.21751442 14.9246212,6.80330086 L12.8033009,8.9246212 C12.2175144,9.51040764 11.267767,9.51040764 10.6819805,8.9246212 L8.56066017,6.80330086 C7.97487373,6.21751442 7.97487373,5.26776695 8.56066017,4.68198052 Z" fill="#000000" />
													</g>
												</svg>
												<!--end::Svg Icon-->
											</span>
										</span>
										<span class="navi-text font-size-lg">Checklist</span>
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
					<div class="card card-custom card-stretch">
						<!--begin::Header-->
						<div class="card-header py-3">
							<div class="card-title align-items-start flex-column">
								<h3 class="card-label font-weight-bolder text-dark">Checklist</h3>
							</div>
							<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" v-on:click="modal_reporte()" aria-haspopup="true" aria-expanded="false">
								<i class="fas fa-download"></i>
							</button>
						</div>
						<!--end::Header-->
						<!--begin::Form-->
						<form class="form">
							<!--begin::Body-->
							<div class="card-body" id="card_preguntas">
							<?php if($total != 0){ ?>
							<div class="d-flex mt-4 mt-sm-0">
								<span class="font-weight-bold mr-4">Progreso</span>
								<div class="progress progress-xs mt-2 mb-2 flex-shrink-0 w-75 w-xl-75">
									<div class="progress-bar bg-primary" role="progressbar" style="width: <?= $porcentaje; ?>%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
								</div>
								<span class="font-weight-bolder text-dark ml-4"><?= $porcentaje; ?>%</span>
							</div>
								<div class="accordion accordion-toggle-arrow" :id='"accordion_"'>
									<!--begin::Toolbar-->
									<div class="card-toolbar">
										<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
											<!--begin::Item-->
											<li class="nav-item mr-3">
												<a class="nav-link" v-bind:class="[id_tab === 1 ? 'active' : '']" href="?view=vindgroup-aerogenerador-checklist&menu=vindgroup-aerogenerador&id=<?php echo $_REQUEST['id'] ?>&proyecto=<?php echo $_REQUEST['proyecto'] ?>&id_tab=1">
													<span class="nav-text font-size-lg">Todas</span>
												</a>
											</li>
											<?php if($porcentaje == 0){}else{ ?>
												<li class="nav-item mr-3">
												<a class="nav-link" v-bind:class="[id_tab === 2 ? 'active' : '']" href="?view=vindgroup-aerogenerador-checklist&menu=vindgroup-aerogenerador&id=<?php echo $_REQUEST['id'] ?>&proyecto=<?php echo $_REQUEST['proyecto'] ?>&id_tab=2">
													<span class="nav-text font-size-lg">Contestadas</span>
												</a>
											</li>
											<?php } ?>
											<?php if($porcentaje == 100){}else{ ?>
											<li class="nav-item mr-3">
												<a class="nav-link" v-bind:class="[id_tab === 3 ? 'active' : '']" href="?view=vindgroup-aerogenerador-checklist&menu=vindgroup-aerogenerador&id=<?php echo $_REQUEST['id'] ?>&proyecto=<?php echo $_REQUEST['proyecto'] ?>&id_tab=3">
													<span class="nav-text font-size-lg">Faltantes</span>
												</a>
											</li>
											<?php } ?>
											<div v-if="evidenciasLength > 0">
												<li class="nav-item mr-3">
													<a class="nav-link" v-bind:class="[id_tab === 4 ? 'active' : '']" href="?view=vindgroup-aerogenerador-checklist&menu=vindgroup-aerogenerador&id=<?php echo $_REQUEST['id'] ?>&proyecto=<?php echo $_REQUEST['proyecto'] ?>&id_tab=4">
														<span class="nav-text font-size-lg">Evidencia</span>
													</a>
												</li>
											</div>
											<!--end::Item-->
										</ul>
									</div>
									<!--end::Toolbar-->
							<?php }else{?>
								<div class="alert alert-secondary d-flex justify-content-center" role="alert">Este aerogenerador no tiene checklist</div>
							<?php } ?>
									<div class="card" v-for="(pregunta, index) in checklist">
										<div class="card-header">
											<div class="card-title d-flex" data-toggle="collapse" :data-target='"#collapse_" + index' >
												<span>{{ index+1 }} - {{ pregunta.PREGUNTA }}</span>
												<span v-if="pregunta.APROBADA_VND !== null || pregunta.APROBADA_CLIENTE !== null" class="mr-9">
													<i v-show="pregunta.APROBADA_VND === 1" data-toggle="tooltip" title="Aprobada por equipo control de calida!" class="ml-1 py-3 fas fa-check-circle text-primary"></i>
													<i v-show="pregunta.APROBADA_CLIENTE === 1" data-toggle="tooltip" title="Aprobada por cliente!" class="ml-1 py-3 fas fa-check-circle text-primary"></i>
													<i v-show="pregunta.APROBADA_VND === 0" data-toggle="tooltip" data-theme="dark" title="Rechazada por equipo control de calida!" class="ml-1 py-3 fas fa-times-circle text-danger"></i>
													<i v-show="pregunta.APROBADA_CLIENTE === 0" data-toggle="tooltip" data-theme="dark" title="Rechazada por cliente!" class="ml-1 py-3 fas fa-times-circle text-danger"></i>
												</span>
											</div>
										</div>
										<div :id='"collapse_" + index'  class="collapse" :data-parent='"#accordion_"'>
											<div class="card-body">
												<div class="form-group d-flex">
													<!--begin::Info-->
													<div class="d-flex flex-column flex-row-fluid">
														<!--begin::Info-->
														<div class="form-group">
															<p class="text-dark-75 text-hover-primary font-size-lg font-weight-bolder">Check de control de calidad:</p>
															<div class="form-group">
																<div class="radio-inline">
																	<label class="radio">
																		<input v-model="pregunta.APROBADA_VND" :value="null" type="radio" :name="'radio'+index"/>
																		<span></span>
																		Sin evaluar
																	</label>
																	<label class="radio">
																		<input v-model="pregunta.APROBADA_VND" :value="0" type="radio" :name="'radio'+index"/>
																		<span></span>
																		Rechazada
																	</label>
																	<label class="radio">
																		<input v-model="pregunta.APROBADA_VND" :value="1" type="radio" :name="'radio'+index"/>
																		<span></span>
																		Aprobada
																	</label>
																</div>
															</div>	
															<div>
																<label for="exampleTextarea">
																	Comentarios para tecnico 
																</label>
																<textarea v-model="pregunta.COMENTARIOS_PARA_TECNICO" max="500" placeholder="Máximo 500 carácteres" class="form-control" id="exampleTextarea" rows="3"></textarea>
															</div>
														</div>
														<div v-if="pregunta.APROBADA_VND === 1">
															<p class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder pr-6">Check de Cliente:</p>
															<div class="form-group">
																<div class="radio-inline">
																	<label class="radio radio-disabled">
																		<input disabled v-model="pregunta.APROBADA_CLIENTE" :value="null" type="radio" :name="'radioc'+index"/>
																		<span></span>
																		Sin evaluar
																	</label>
																	<label class="radio radio-disabled">
																		<input disabled v-model="pregunta.APROBADA_CLIENTE" :value="0" type="radio" :name="'radioc'+index"/>
																		<span></span>
																		Rechazada
																	</label>
																	<label class="radio radio-disabled">
																		<input disabled v-model="pregunta.APROBADA_CLIENTE" :value="1" type="radio" :name="'radioc'+index"/>
																		<span></span>
																		Aprobada
																	</label>
																</div>
															</div>
															<div class="form-group">
																<label>Comentarios de cliente: </label>
																<p :class="[!pregunta.COMENTARIOS_DE_CLIENTE ? 'text-muted': '']" class="mb-0">{{pregunta.COMENTARIOS_DE_CLIENTE ? pregunta.COMENTARIOS_DE_CLIENTE : 'sin comentarios'}}</p>
															</div>
														</div>
														<div class="form-group">
															<a class="btn btn-primary"
															   v-on:click="guardar_cambios_check_preguntas(pregunta.ID_PRE, pregunta.APROBADA_VND, pregunta.COMENTARIOS_PARA_TECNICO)" >
															   Guardar
															</a>
														</div>
														<div class="form-group separator separator-solid separator-border-2"></div>
														<div class="d-flex align-items-center flex-wrap">
															<a href="#" class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder pr-6" :class="{'text-muted' : !pregunta.RESPUESTA}">{{ pregunta.RESPUESTA ? pregunta.RESPUESTA : 'sin asignar'}}</a>
														</div>
														<!--end::Info-->
													</div>
													<!--end::Info-->
												</div>
												<div class="form-group">
													<div class="d-flex flex-column flex-row-fluid">
														<p class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder pr-6">Comentarios:</p>
														<p class="mb-1" v-if="pregunta.COMENTARIOS">{{ pregunta.COMENTARIOS }}</p>
													</div>
												</div>
												<div class="form-group separator separator-solid separator-border-2"></div>
												<div class="form-group">
												<div class="form-group d-flex">
													<div class="d-flex flex-column flex-row-fluid">
														<p class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder pr-6">Parte:</p>
														<p :class="{'text-muted' : !pregunta.PARTE}" class="mb-1">{{ pregunta.PARTE ? pregunta.PARTE : 'sin asignar' }}</p>
													</div>
												</div>
												<div class="form-group separator separator-solid separator-border-2"></div>
												<div>
													<div class="row">
														<div class="col-xl-1"></div> 
														<div class="col-xl-10 my-2">
															<div class="row">
																<div class="col-12 mb-8">
																	<h5 class="text-dark font-weight-bold">Evidencias</h5>
																</div>
																<div class="col-sm-6 col-md-4 d-flex flex-column form-group" v-for="foto in pregunta.EVIDENCIAS">
																	<div>
																		<a v-bind:href="repo + foto.EVIDENCIA"/ data-group="1" class="galleryItem" target="_blank">
																			<img v-bind:src="repo + foto.EVIDENCIA"/ class="img-thumbnail img-fluid">
																		</a>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<!--end::Body-->
						</form>
						<!--end::Form-->
					</div>
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile Personal Information-->
		</div>
		<!--end::Container-->
	</div>

		<!-- Modal Cliente-->
	<div class="modal fade" id="modal-cliente" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-cliente-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-cliente-label">Cliente</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtNombre" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Teléfono</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtTel" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Email</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtEmail" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Empresa</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtEmpresa" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Razón social</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtRazon" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Dirección</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtDir" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal Parque-->
	<div class="modal fade" id="modal-parque" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-parque" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-cliente-label">Parque</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre del parque</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtNombreParque" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Modalidad</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtMod" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Ubicación</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtUbic" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Desarrollador/<br>Inversionista</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtDes" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fabricante</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtFab" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Construcción</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtConst" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">COD</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtCOD" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Estado</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtEstado" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Capacidad (MW)</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtCapacidad" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Aerogeneradores</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtAero" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Status</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtStatus" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Acrónimo</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txtAcronimo" class="form-control" type="text" readonly="readonly">
								</div>		
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-reportes-diarios-label">
                                Reporte pdf
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <i aria-hidden="true" class="ki ki-close"></i>
                            </button>
                        </div>
                        <div class="modal-body d-flex justify-content-center" style="background-color: none;">
					        <div id="reporte" v-html="reporte" ></div>
				        </div>
                        <div class="modal-footer">
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
						Imprimir
					</button>
				</div>
            </div>
        </div>
    </div>


</div>
<?= $_REQUEST['id'] ? '<script type="application/javascript">var id = '.$_REQUEST['id'].';</script>' : '<script type="application/javascript">var id = null; </script>'?>
<?= $_REQUEST['proyecto'] ? '<script type="application/javascript">var id_proy = '.$_REQUEST['proyecto'].';</script type="application/javascript">' : '<script>var id_proy = null; </script>'?>
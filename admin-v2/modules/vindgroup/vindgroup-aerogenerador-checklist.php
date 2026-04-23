<style>
	@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow-nuevo.ttf');
		}
.reporte-semanal{
    display: flex;
    flex-direction: column;
    margin: 0 auto;
    background-color: white;
    font-family: 'ArialNarrow';
}
.cabecera{
    height: 10%;
    width: 10%;
}
.logo{
    border: 1px solid #000;
	text-align: center;
	height: 80px;

}
.logo img{
    width: auto;
	height: 100%;
}
.titulo-checklist{
    border: 1px solid #000;
    font-weight: bold;
	text-align: center;
}
.tabla-checklist{
    border-collapse: collapse;
}
.tabla-checklist td{
    border: 1px solid #000;
    font-size: 13.3px;
}
/* establecer tamaño de la primera columna y tercera*/
.tabla-checklist td:nth-child(1){
    width: 20%;
    background-color: #D9D9D9;
    font-weight: bold;
    text-align: right;
    padding-right: 5px;
}
.tabla-checklist td:nth-child(3){
    width: 20%;
    background-color: #D9D9D9;
    font-weight: bold;
    text-align: left;
    padding-left: 5px;
    padding-right: 5px;
}
/* establecer tamaño de la segunda columna */
.tabla-checklist td:nth-child(2), .tabla-checklist td:nth-child(4){
    width: 30%;
    padding-left: 10px;
}

.tabla-checklist-resumen{
    border-collapse: collapse;
    margin-top: 30px;
}
.etiquetas-resumen{
    border: 1px solid #000;
    font-weight: bold;
    text-align: center;
    padding: 5px;
    background-color: #D9D9D9;
}
.color-blue{
    background-color: #bdd7ee;
}
.tabla-checklist-resumen td{
    border: 1px solid #000;
    font-size: 13.3px;
}
/* establecer tamaño de la primera columna y tercera*/
.filas-resumen td:nth-child(1){
    width: 3%;
    text-align: center;
    padding: 0 10px 0px 10px;
}
.filas-resumen td:nth-child(2){
    width: 30%;
    text-align: left;
    padding: 0 10px 0px 10px;
}
/* establecer tamaño de la tercer columna */
.filas-resumen td:nth-child(3){
    width: 8%;
    text-align: center;
    padding: 0 10px 0px 10px;
}
/* establecer tamaño de la cuarta columna */
.filas-resumen td:nth-child(4){
    width: 15%;
    text-align: justify;
    padding: 0 10px 0px 10px;
}
/* establecer tamaño de la quinta columna */
.filas-resumen td:nth-child(5){
    width: 15%;
    padding: 10px;
}

.evidencia-checklits{
    width: 100%;
    height: auto;
    max-width: 100%;
    max-height: 100%;
}
		/* ----------------------------- */
	   /* .reporte-semanal{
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
			font-size: 10px;
			color: #000;
        }
		.title{
			font-size: 11px;
		}
		.reporte table, .reporte  th, .reporte td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
        }
		.tabla-checklist th {
			width: 25%;
		}
		.evidencia-pdf {
			height: 120px;
			width: auto;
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
		.gray-align-r{
			text-align: right !important;
			padding-right: 5px;
			font-weight: bold;
			
		}
		.while-align-l{
			text-align: left !important;
			padding-left: 10px;
			font-weight: normal;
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
			background-color: #D9D9D9;
			color: #000;
			text-align: left;
		} */
</style>
<?php
$response = file_get_contents(GLOBAL_APISERVER.'/private/vindgroup/checklist_wtg/?wtg='.$_REQUEST['id'].'&filtro=todos', false, $context);
$totalPre = json_decode($response)->data;
$total = count($totalPre);
$response2 = file_get_contents(GLOBAL_APISERVER.'/private/vindgroup/checklist_wtg/?wtg='.$_REQUEST['id'].'&filtro=contestadas', false, $context);
$contestadosPre = json_decode($response2)->data;
// var_dump($contestadosPre);
// var_dump($totalPre);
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
							<div class="card-title align-items-center">
								<h3 class="card-label font-weight-bolder text-dark">Checklist</h3>
								<span v-if="checkCompletado" class="mr-9">
									<i v-show="estadoChecklist == '5' && revisadoCalidad" class="ml-1 py-3 fas fa-check-circle text-primary"></i>
									<i v-show="estadoChecklist == '0' || estadoChecklist == '3'" class="ml-1 py-3 fas fa-times-circle text-danger"></i>
								</span>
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
								<div class="container-fluid py-5 mt-4 mt-sm-0">
									<div class="row text-muted">
										<div class="col text-center" :class="{'text-success': checkCompletado}">
											<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-clipboard-check-fill" viewBox="0 0 16 16">
												<path d="M6.5 0A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3Zm3 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3Z"/>
												<path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1A2.5 2.5 0 0 1 9.5 5h-3A2.5 2.5 0 0 1 4 2.5v-1Zm6.854 7.354-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708.708Z"/>
											</svg>
											<h6 class="mt-1">Checklist Contestado</h6>
										</div>
										<div class="col-1 text-center">
											<i class="fas fa-arrow-right fa-2x" :class="{'text-success': estadoChecklist > 0}"></i>
										</div>
										<div class="col text-center" :class="{'text-success': estadoChecklist > 1}">
											<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-fill-check" viewBox="0 0 16 16">
												<path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514ZM11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
												<path d="M2 13c0 1 1 1 1 1h5.256A4.493 4.493 0 0 1 8 12.5a4.49 4.49 0 0 1 1.544-3.393C9.077 9.038 8.564 9 8 9c-5 0-6 3-6 4Z"/>
											</svg>
											<h6 class="mt-1">Revisión Coordinación</h6>
										</div>
										<div class="col-1 text-center">
											<i class="fas fa-arrow-right fa-2x" :class="{'text-success': revisadoCoordinacion}"></i>
										</div>
										<div class="col text-center" :class="{'text-success': estadoChecklist == 5}">
											<!-- <i class="fas fa-check-square fa-3x"></i> -->
											<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
												<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
											</svg>
											<h6 class="mt-1">Revisión Calidad</h6>
										</div>
									</div>
								</div>
							<div class="d-flex mt-4 mt-sm-0">
								<span class="font-weight-bold mr-4">Progreso</span>
								<div class="progress progress-xs mt-2 mb-2 flex-shrink-0 flex-grow-1">
									<div class="progress-bar bg-primary" role="progressbar" style="width: <?= $porcentaje; ?>%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
								</div>
								<span class="font-weight-bolder text-dark ml-4"><?= $porcentaje; ?>%</span>
							</div>
							<div class="form-group d-flex align-items-center mt-2">
								<div class="col-6 p-0">
									<span class="font-size-lg font-weight-bold mr-4">Estado del checklist </span>
									<span v-if="!checkCompletado" class="badge rounded-pill bg-light-warning text-warning font-size-sm">Checklist incompleto</span>
									<span v-if="estadoChecklist == '0'" class="badge rounded-pill bg-light-danger text-danger font-size-sm">Rechazado coordinación</span>
									<span v-if="estadoChecklist == '1'" class="badge rounded-pill bg-light-warning text-warning font-size-sm">Sin evaluar coordinación</span>
									<span v-if="estadoChecklist == '2'" class="badge rounded-pill bg-light-success text-success font-size-sm">Aprobado coordinación</span>
									<span v-if="estadoChecklist == '3'" class="badge rounded-pill bg-light-danger text-danger font-size-sm">Rechazado calidad</span>
									<span v-if="estadoChecklist == '4'" class="badge rounded-pill bg-light-warning text-warning font-size-sm">Sin evaluar calidad</span>
									<span v-if="estadoChecklist == '5'" class="badge rounded-pill bg-light-success text-success font-size-sm">Aprobado calidad</span>		
								</div>
								<!-- BOTONES PARA COORDINACIÓN -->
								<div v-if="!revisadoCoordinacion" class="col-6 p-0 d-flex justify-content-end">
									<a v-if="allRevisadasCoord" class="btn btn-primary font-weight-bold btn-sm mr-2" v-on:click="terminarRevision('coordinacion')">
										Terminar revisión
									</a>
									<a class="btn btn-primary font-weight-bold btn-sm" v-on:click="aprobarChecklistCoordinacion()" :class="{ 'disabled': !checkCompletado }">
										Aprobar checklist
									</a>
								</div>
								<!-- BOTONES PARA CALIDAD -->
								<div v-if="revisadoCoordinacion" class="col-6 p-0 d-flex justify-content-end">
									<a v-if="!revisadoCalidad && allRevisadasCalidad" class="btn btn-primary font-weight-bold btn-sm mr-2" v-on:click="terminarRevision('calidad')">
										Terminar revisión
									</a>
									<a v-if="estadoChecklist != 5" class="btn btn-primary font-weight-bold btn-sm" v-on:click="aprobarChecklistCalidad()">
										Aprobar checklist
									</a>
								</div>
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
												<span v-if="pregunta.APROBADA_VND !== null">
													<i v-show="pregunta.APROBADA_VND === 0" data-toggle="tooltip" data-theme="dark" title="Rechazada por departamento de coordinación." class="ml-1 py-3 fas fa-times-circle text-danger"></i>
												</span>
												<span v-else>
													<i v-show="pregunta.ID_RES !== null && aceptadoCoordinacion == false" data-toggle="tooltip" title="Contestada" class="ml-1 py-3 fas fa-check-circle text-primary"></i>
												</span>
												<span v-if="pregunta.APROBADA_CALIDAD !== null && pregunta.APROBADA_VND !== 0">
													<i v-show="pregunta.APROBADA_CALIDAD === 0 || pregunta.APROBADA_CALIDAD === 2" data-toggle="tooltip" data-theme="dark" title="Rechazada por departamento de control de calidad." class="ml-1 py-3 fas fa-times-circle text-danger"></i>
												</span>
												<span v-if="pregunta.RESPUESTA_ACTUALIZADA && pregunta.APROBADA_VND !== null && estadoChecklist <= 2" class="badge rounded-pill bg-light-warning text-warning font-size-sm">Respuesta actualizada</span>
												<span v-if="pregunta.APROBADA_CALIDAD == 2 && revisadoCoordinacion" class="badge rounded-pill bg-light-warning text-warning font-size-sm">Respuesta actualizada</span>
											</div>
										</div>
										<div :id='"collapse_" + index'  class="collapse" :data-parent='"#accordion_"'>
											<div class="card-body">
												<div class="form-group d-flex">
													<!--begin::Info-->
													<div class="d-flex flex-column flex-row-fluid">
														<!--REVISIÓN COORDINACIÓN-->
														<!-- <div v-if="pregunta.APROBADA_VND == null || pregunta.APROBADA_VND == 0 || pregunta.APROBADA_CALIDAD == 0"> -->
														<div v-if="!revisadoCoordinacion">
															<div class="form-group">
																<p class="text-dark-75 mb-1 font-size-lg font-weight-bolder pr-6">Revisión coordinación:</p>
																	<label for="exampleTextarea">
																		Comentarios para técnico 
																	</label>
																	<textarea v-model="pregunta.COMENTARIOS_PARA_TECNICO" max="500" placeholder="Máximo 500 carácteres" class="form-control" id="exampleTextarea" rows="3"></textarea>
															</div>
															<div class="form-group">
																<a class="btn btn-danger mr-2"
																v-on:click="guardar_cambios_check_preguntas(pregunta.ID_PRE, 0, pregunta.COMENTARIOS_PARA_TECNICO, 'coordinacion', pregunta.APROBADA_CALIDAD)" >
																Reportar pregunta coordinación
																</a>
																<a v-if="pregunta.APROBADA_VND!== 1" class="btn btn-primary"
																v-on:click="guardar_cambios_check_preguntas(pregunta.ID_PRE, 1, pregunta.COMENTARIOS_PARA_TECNICO, 'coordinacion', pregunta.APROBADA_CALIDAD)" >
																Aprobar pregunta coordinación
																</a>
															</div>
															<div v-if="pregunta.APROBADA_CALIDAD == 0" class="form-group">
															<div class="form-group separator separator-solid separator-border-2"></div>
																<div class="d-flex flex-column flex-row-fluid">
																	<p class="text-dark-75 mb-1 font-size-lg font-weight-bolder pr-6">Comentarios de calidad:</p>
																	<p class="mb-1">{{ pregunta.COMENTARIOS_PARA_COORDINACION ? pregunta.COMENTARIOS_PARA_COORDINACION : 'Sin comentarios.' }}</p>
																</div>
															</div>
														</div>
														<!--REVISIÓN CALIDAD-->
														<!-- <div v-if="pregunta.APROBADA_VND === 1 && pregunta.APROBADA_CALIDAD != 0"> -->
														<div v-if="revisadoCoordinacion">
															<p class="text-dark-75 mb-1 font-size-lg font-weight-bolder pr-6">Revisión calidad:</p>
															<div class="form-group">
																<label for="exampleTextarea">
																	Comentarios para coordinación 
																</label>
																<textarea v-model="pregunta.COMENTARIOS_PARA_COORDINACION" max="500" placeholder="Máximo 500 carácteres" class="form-control" id="exampleTextarea" rows="3"></textarea>
															</div>
															<div class="form-group">
																<a class="btn btn-danger mr-2"
																v-on:click="guardar_cambios_check_preguntas(pregunta.ID_PRE, 0, pregunta.COMENTARIOS_PARA_COORDINACION, 'calidad', pregunta.APROBADA_CALIDAD)" >
																Reportar pregunta calidad
																</a>
																<a v-if="pregunta.APROBADA_CALIDAD !== 1" class="btn btn-primary"
																v-on:click="guardar_cambios_check_preguntas(pregunta.ID_PRE, 1, pregunta.COMENTARIOS_PARA_COORDINACION, 'calidad', pregunta.APROBADA_CALIDAD)" >
																Aprobar pregunta calidad
																</a>
															</div>
															<div class="form-group separator separator-solid separator-border-2"></div>
															<div class="form-group">
																<div class="d-flex flex-column flex-row-fluid">
																	<p class="text-dark-75 mb-1 font-size-lg font-weight-bolder pr-6">Comentarios al técnico:</p>
																	<p class="mb-1">{{ pregunta.COMENTARIOS_PARA_TECNICO ? pregunta.COMENTARIOS_PARA_TECNICO : 'Sin comentarios.' }}</p>
																</div>
															</div>
														</div>
														<div class="form-group separator separator-solid separator-border-2"></div>
														<div class="d-flex align-items-center flex-wrap">
															<p class="text-dark-75 mb-1 font-size-lg font-weight-bolder pr-5">Respuesta:</p>
															<p class="mb-1" :class="{'text-muted' : !pregunta.RESPUESTA}">{{ pregunta.RESPUESTA ? pregunta.RESPUESTA : 'sin asignar'}}</p>
														</div>
														<!--end::Info-->
													</div>
													<!--end::Info-->
												</div>
												<div class="form-group">
													<div class="d-flex flex-column flex-row-fluid">
														<p class="text-dark-75 mb-1 font-size-lg font-weight-bolder pr-6">Comentarios:</p>
														<p class="mb-1" v-if="pregunta.COMENTARIOS">{{ pregunta.COMENTARIOS }}</p>
													</div>
												</div>
												<div class="form-group separator separator-solid separator-border-2"></div>
												<div class="form-group">
												<div class="form-group d-flex">
													<div class="d-flex flex-column flex-row-fluid">
														<p class="text-dark-75 mb-1 font-size-lg font-weight-bolder pr-6">Parte:</p>
														<p :class="{'text-muted' : !pregunta.PARTE}" class="mb-1">{{ pregunta.PARTE ? pregunta.PARTE : 'sin asignar' }}</p>
													</div>
												</div>
												<div class="form-group separator separator-solid separator-border-2"></div>
												<div>
													<div class="row">
														<div class="col-xl-1"></div> 
														<div class="col-xl-10 my-2">
															<div class="row">
																<div class="col-12 mb-8 d-flex justify-content-between">
																	<h5 class="text-dark font-weight-bold">Evidencias</h5>
																	<div>
																		<button
																		  type="button"
																		  class="btn btn-primary"
																		  v-if="papelera == 1"
																		  @click="mostrar_evidencias">
																		  <i class="fas fa-angle-double-left"></i></button>
																		<button type="button" class="btn btn-light" @click="reestablecer_evidencias">Reestablecer evidencias</button>
																	</div>
																</div>
																<div
																  class="col-12 font-weight-bolder"
																  v-if="pregunta.FOTOS.length > 0">
																  <hr>
																  <h6>FOTOS:</h6>
																</div>
																<div
																  class="col-sm-6 col-md-4 d-flex flex-column form-group mb-4"
																  style="margin: 0 auto"
																  v-for="foto in pregunta.FOTOS">
																	<div>
																		<a v-bind:href="repo + foto.EVIDENCIA"/ data-group="1" class="galleryItem" target="_blank">
																			<img v-bind:src="repo + foto.EVIDENCIA"/ class="img-thumbnail img-fluid">
																		</a>
																	</div>
																	<button
																	  type="button"
																	  v-if="papelera == 0"
																	  v-on:click="actualizar_evidencia(pregunta.ID_RES, foto.EVIDENCIA, 'Eliminar' , 'FOTO' )"
																	  class="btn btn-light-primary font-weight-bold">
																	  Eliminar
																	  </button>
																	<button
																	  type="button"
																	  v-if="papelera == 1"
																	  v-on:click="actualizar_evidencia(pregunta.ID_RES, foto.EVIDENCIA, 'Reestablecer' , 'FOTO' )"
																	  class="btn btn-light-dark font-weight-bold">
																	  Reestablecer
																	  </button>
																</div>
																<div class="clear w-100"></div>
																<div
																  class="col-12 font-weight-bolder"
																  v-if="pregunta.VIDEOS.length > 0">
																  <hr>
																  <h6>VIDEOS:</h6>
																</div>
																<div
																  class="col-sm-12 col-md-6 d-flex flex-column form-group mb-4"
																  style="margin: 0 auto"
																  v-for="video in pregunta.VIDEOS">
																	<div class="embed-responsive embed-responsive-21by9 mb-1">
																		<a v-bind:href="repo + video.EVIDENCIA"/ data-group="1" class="galleryItem" target="_blank">
																			<video controls>
																				<source :src="repo + video.EVIDENCIA" type="video/mp4">
																			</video>
																		</a>
																	</div>
																	<button
																	  type="button"
																	  v-if="papelera == 0"
																	  v-on:click="actualizar_evidencia(pregunta.ID_RES, video.EVIDENCIA, 'Eliminar' , 'VIDEO' )"
																	  class="btn btn-light-primary font-weight-bold">
																	  Eliminar
																	  </button>
																	<button
																	  type="button"
																	  v-if="papelera == 1"
																	  v-on:click="actualizar_evidencia(pregunta.ID_RES, video.EVIDENCIA, 'Reestablecer' , 'VIDEO' )"
																	  class="btn btn-light-dark font-weight-bold">
																	  Reestablecer
																	  </button>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="d-flex justify-content-end" v-if="pregunta.ID_RES != null">
													<button type="button" v-on:click="modal_dropzone(pregunta.ID_RES)" class="btn btn-light-primary font-weight-bold">
														Agregar evidencias
													</button>
												</div>	
												<!-- AQUI VA EL DROPZONE-->
												<!-- <div class="col-11">
														<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_1">
															<div class="dropzone-msg dz-message needsclick">
																<h3>Inserte aquí sus imagenes</h3>
															</div>
														</div>
												</div> -->
												<!-- <input type="file" accept="image/*"  id="file-input" v-model="fotoprueba" @change="uploadImage($event)"> -->												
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

	<!-- modal Dropzone-->
    <div class="modal" id="modalDropzone" data-backdrop="static" tabindex="-1" role="dialog" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content d-flex flex-column" style="min-height: 9vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Cargar evidencias</h5>
                    <button type="button" class="close" @click="cerrarModalCargarXML()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-12">
                            <div id="dropzone_imagenes" class="dropzone dropzone-default dropzone-success dz-clickable p-25">
                                <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">
                                        Imagen
                                    </h3> 
                                    <span class="dropzone-msg-desc">Arrastralos o da click aqui</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="modal-footer">                    
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="cerrarModalCargarXML()">Cerrar</button>
					<!-- <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="guardarImagen()">Guardar Imagen</button> -->
                </div>                
            </div>
        </div>
    </div>


</div>
<?= $_REQUEST['id'] ? '<script type="application/javascript">var id = '.$_REQUEST['id'].';</script>' : '<script type="application/javascript">var id = null; </script>'?>
<?= $_REQUEST['proyecto'] ? '<script type="application/javascript">var id_proy = '.$_REQUEST['proyecto'].';</script type="application/javascript">' : '<script>var id_proy = null; </script>'?>
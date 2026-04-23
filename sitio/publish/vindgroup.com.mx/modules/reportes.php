<?php
$usuario = $_SESSION['usuario']->ID_USUARIO;
$usuario = $_SESSION['usuario'];
$aerogenerador = $_REQUEST['id'];
$proyecto = $_REQUEST['proyecto'];
require 'validar_sesion.php';
?>
<script>
	<?php echo 'var usuario = "' . $usuario . '";'; ?>
	<?php echo 'var correo = "' . $usuario . '";'; ?>
	var global_apiserver = `<?= $global_apiserver; ?>`;
	var proyecto = <?= $proyecto; ?>;
</script>
<style>
	.reportes-download:hover {
		cursor: pointer;
	}

	@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
	}

	.title {
		font-size: 11px;
	}

	.reporte {
		align-items: center;
		display: flex;
		flex-direction: column;
		background-color: none;
		margin-top: 10px;
	}

	.red {
		background-color: #ff0000;
	}

	#reporte, #reporte_checklist_pdf {
		background-color: none;
		width: 100%;
		color: black;
	}

	.reporte table,
	.reporte th,
	.reporte td {
		border: 1px solid black;
		border-collapse: collapse;
		text-align: center;
		font-family: 'Arial_Narrow';
	}

	.espacio {
		height: 26px;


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

	.restrictions {
		font-size: 9px;
	}

	.background {
		background-color: #b6b5b5;
	}

	.actividades {
		min-width: 250px;
		text-align: left;
	}

	.horas {
		min-width: 50px;
	}

	.wtg {
		min-width: 70px;
	}

	.texto-f {
		width: 100%;
		text-align: justify;
		margin-bottom: 10px;
		line-height: 25px;
	}

	.titulo-cliente {
		width: 100%;
		font-size: 15px;
		margin-bottom: 20px;
		margin-top: 15px;
		text-align: left;
	}

	.header-logo {
		width: 100%;
	}

	.header-img {
		width: 30%;
		text-align: center;
		float: left;
	}

	.header-title {
		width: 66%;
		font-size: 20px;
		float: right;
	}

	.header-empresa {
		width: 100%;
		text-align: center;
		font-size: 17px;
	}

	.tabla-estilo {
		margin-top: 5px;
		margin-bottom: 20px;
	}

	.clearfix {
		clear: both;
	}
	
	/* #wtg_table > td:first-child:hover{
		background-color: green;
	} */
	#wtg_table:first-child {
	color: #18272F;
	position: relative;
	text-decoration: none;
	cursor: pointer;
	}

	#wtg_table::before {
	content: '';
	position: absolute;
	width: 100%;
	height: 4px;
	border-radius: 4px;
	background-color: #18272F;
	bottom: 0;
	left: 0;
	transform-origin: right;
	transform: scaleX(0);
	transition: transform .3s ease-in-out;
	cursor: pointer;
	}

	#wtg_table:hover::before {
	transform-origin: left;
	transform: scaleX(1);
	cursor: pointer;
	}
	.no-ok-text{
		color: red;
		font-weight: bold;
	}


</style>
<section class="ls section_padding_top_110 section_padding_bottom_100" id="vue-content">

	<div class="container">
		<div class="row justify-content-center">
			<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
				<!--begin::Item-->
				<li class="nav-item ms-5 mr-3">
					<a class="nav-link" href="">
						<span class="nav-text font-size-lg">Ver Reportes</span>
					</a>
				</li>
				<!--<li class="nav-item mr-5">
								<a class="nav-link active" :href="'aerogeneradores/'+id_proyecto">
									<span class="nav-text font-size-lg">Todos los aerogeneradores</span>
								</a>
							</li>-->
				<!--end::Item-->
			</ul>
		</div>

		<div class="row justify-content-center">

			<div class="row">
				<article class="vertical-item content-with-meta post format-video">
					<div id="containerReportes" class="col-sm-12">
						<h2 class="entry-title topmargin_10 text-center">
							Descarga tus reportes
						</h2>
						<!-- Nav tabs -->
						<ul class="nav nav-tabs" role="tablist">
							<li id="tabReportesSemanales" class="active">
								<a href="#tab4" role="tab" data-toggle="tab">Previsualización trabajo semanal</a>
							</li>
							<li id="tabReportesDiarios">
								<a href="#tab5" role="tab" data-toggle="tab">Previsualización trabajo diario</a>
							</li>
							<li id="tabAerogeneradores">
								<a href="#tab8" role="tab" data-toggle="tab">Aerogeneradores Intervenidos</a>
							</li>
							<li id="tabGraficas" v-show="showGrafica">
								<a href="#tab6" role="tab" data-toggle="tab" @click="crearGraficaHoras()">Gráficas de horas trabajadas</a>
							<li v-show="showCotizacion">
								<a href="#tab7" role="tab" data-toggle="tab">Cotización del proyecto</a>
							</li>
						</ul>
						<div class="tab-content top-color-border">
							<div class="tab-pane fade in active" id="tab4">
								<div class="loader"></div>
								<ul class="list-group" v-if="semanas.FECHA=='No hay datos'">
									<h4>No hay reportes en este proyecto</h4>
								</ul>
								<ul class="list-group" v-else>
									<li class="list-group-item fs-2" v-for="(semana, index) in semanas.slice().reverse()">
										<h4 style="float: left !important;">{{semana.FORMATO}}</h4><i class="fa fa-download fa-2x ms-2" style="margin-left: 10px !important;" aria-hidden="true" @click="reporteClickS(semana.FECHA)"></i>
										<span v-if="!semana.visto">Nuevo</span>
										<div class="input-group input-group-lg" style="margin: 5px;">
											<div v-for="fechaWeek in reportesFirmadosWeek">
												<div v-if="fechaWeek == semana.FECHA">
													<h5><span style="background: yellow; color: black; padding: 2px; font-size: 15px; letter-spacing: 1px;">Ya firmado</span></h5>
												</div>
											</div>
										</div>
										<table class="table table-dark">
											<thead class="thead-dark">
												<tr>
													<th scope="col">Nombre</th>
													<th scope="col">Comienzo</th>
													<th scope="col">Fin</th>
													<th scope="col">Duracion</th>
													<th scope="col">%Completado</th>
													<th scope="col">Total de horas Trabajadas</th>
													<th scope="col">Total de horas Efectivas</th>
													<th scope="col">Total de horas Extras</th>
													<th scope="col">Total de horas Stand By 1</th>
													<th scope="col">Total de horas Stand By 2</th>
													<th scope="col">Total de WTG's</th>
												</tr>
											</thead>
											<tbody>
												<td>SEMANA {{semana.INFO.NUM_SEMANA}}</td>
												<td>{{semana.FECHA_INICIO}}</td>
												<td>{{semana.FECHA_FIN}}</td>
												<td>{{semana.INFO.DURACION}} dia(s)</td>
												<td>100%</td>
												<td>{{semana.NEW_INFO.TOTALG_HORAS_TOTAL_DE_HORAS || semana.INFO.HORAS_TOTALES}}</td>
												<td>{{semana.NEW_INFO.TOTALG_HORAS_EFECTIVAS || semana.INFO.HORAS_EFECTIVAS}}</td>
												<td>{{semana.NEW_INFO.TOTALG_HORAS_EXTRA || semana.INFO.HORAS_EXTRA}}</td>
												<td>{{semana.NEW_INFO.TOTALG_HORAS_STAND_BY_1 || semana.INFO.HORAS_STAND_BY_1}}</td>
												<td>{{semana.NEW_INFO.TOTALG_HORAS_STAND_BY_2 || semana.INFO.HORAS_STAND_BY_2}}</td>
												<td>{{semana.INFO.TOTAL_WTGS}}</td>
											</tbody>
										</table>
									</li>
								</ul>
							</div>
							<div class="tab-pane fade" id="tab5">
								<ul class="list-group" v-if="dias.FECHA=='No hay datos'">
									<h4>No hay reportes en este proyecto</h4>
								</ul>
								<ul class="list-group" v-else>
									<li class="list-group-item fs-2" v-for="(dia, index) in dias.slice().reverse()">
										<h4 style="float: left !important;">{{dia.FORMATO}}</h4><i class="fa fa-download fa-2x ms-2" style="margin-left: 10px !important;" aria-hidden="true" @click="reporteClick(dia.FECHA)"></i>
										<div class="input-group input-group-lg" style="margin: 5px;">
											<div v-for="horas in horast_dias">
												<div v-if="horas.FECHA == dia.FECHA">
													<h5>TOTAL HORAS TRABAJADAS: {{horas.TOTAL_TRABAJADAS}} <br> TOTAL HORAS STAND BY (1): {{horas.TOTAL_STAND_BY_1}}<br> TOTAL HORAS STAND BY (2): {{horas.TOTAL_STAND_BY_2}}<br> TOTAL DE HORAS: {{horas.TOTAL_DE_HORAS}}</h5>
												</div>
											</div>
										</div>
										<div class="input-group input-group-lg" style="margin: 5px;">
											<div v-for="fechaDay in reportesFirmadosDay">
												<div v-if="fechaDay == dia.FECHA">
													<h5><span style="background: yellow; color: black; padding: 2px; font-size: 15px; letter-spacing: 1px;">Ya firmado</span></h5>
												</div>
											</div>
										</div>
									</li>
								</ul>
							</div>
							<div class="tab-pane fade" id="tab6">
								<ul class="list-group">
									<h4>Gráfica con las horas trabajadas en el proyecto</h4>
								</ul>
								<div id="chartHoras"></div>
							</div>
							<div class="tab-pane fade" id="tab7">
								<h3>Cotización del proyecto</h3>
								<ul class="list-group">
									<li class="list-group-item fs-2">
										<h4 style="float: left !important;">Reporte de cotización</h4><i class="fa fa-download fa-2x ms-2" style="margin-left: 10px !important;" aria-hidden="true" @click="modal_cotizacion_reporte()"></i>
									</li>
								</ul>
							</div>
							<div class="tab-pane fade" id="tab8">
								<h3>Aerogeneradores Intervenidos {{informacion_de_aerogeneradores.length}} de {{proyecto.WTGS}}</h3>
								<table class="table_template darklinks black" id="datatable-aerogeneradores" style="width: 100%;">
									<thead>
										<tr>
											<th>No</th>
											<th>Servicio</th>
											<th>Aerogenerador</th>
											<th>Fabricante</th>
											<th>Modelo</th>
											<th>Contratista</th>
											<th>Fecha de revision</th>
											<th>Estado</th>
											<th>Acciones</th>
										</tr>
									</thead>
									<tbody>
										<tr v-for="({ CONTRATISTA, FABRICANTE, ID, NOMBRE, NO_OK, SERVICIO, FECHA_DE_REVISION, CLIENTE, CATEGORIA, ENCARGADO_NOMBRE, PARQUE, LOGO, CHECKLIST_WTG, CODIGO }, i) in informacion_de_aerogeneradores" :key="i">
											<td >{{ i + 1}}</td>
											<td > {{ SERVICIO }}</td>
											<td v-if="NO_OK" @click="red_checklist( ID )"> <span id="wtg_table" class="no-ok-text">{{NOMBRE}}</span></td>
											<td v-else>{{NOMBRE}}</td>
											<td>{{FABRICANTE || "Sin Fabricante"}}</td>
											<td> {{ NOMBRE }} </td>
											<td>{{CONTRATISTA || "Sin Contratista "}}</td>
											<td>{{ FECHA_DE_REVISION }}</td>
											<td class="no-ok-text"  v-if="NO_OK">NO OK</td>
											<td v-else>OK</td>
											<td >
												<button v-on:click="modal_reporte( { CONTRATISTA, FABRICANTE, ID, NOMBRE, NO_OK, SERVICIO, FECHA_DE_REVISION, CLIENTE, CATEGORIA, ENCARGADO_NOMBRE, PARQUE, LOGO, CHECKLIST_WTG, CODIGO } )">
													<i class="glyphicon glyphicon-download-alt"></i>
												</button>
											</td>
										</tr>
									</tbody>
								</table>
							</div>

						</div>
						<!--<div class="col-sm-4">

									</div>	-->

				</article>
			</div>
			<!--eof .col-sm-8 (main content)-->


		</div>
	</div>
	<!-- Modal-->
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" style="width:1100px;">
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
					<div id="reporte" v-html="reporte"></div>
				</div>
				<div class="modal-footer">
					<button type="button" data-dismiss="modal" style="margin-bottom: 0; margin-left: 5px;" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
						Imprimir
					</button>
					<button v-if="bandFirma == false" @click="guardarFirma()" type="button" data-dismiss="modal" class="btn btn-warning">
						Firmar
					</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal descargar cotización PDF-->
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir-cotizacion" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-imprimir-cotizacion-label">
						Cotización pdf
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center" style="background-color: none;">
					<div id="reporte" v-html="reporte"></div>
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
	<!-- Modal horasExtras-->
	<<div class="modal fade bd-example-modal-lg" id="modal-horasExtras" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" style="width:1100px;">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-hoeas-extras-label">
						Reporte pdf
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center" style="background-color: none;">
					<div id="reporte" v-html="reporte"></div>
				</div>
				<div class="modal-footer">
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>

				</div>
			</div>
		</div>
	</div>
	<!-- Inicio modal pdf checklist -->
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir-checklist-pdf" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
					        <div id="reporte_checklist_pdf" v-html="reporte_checklist_pdf" ></div>

				        </div>
                        <div class="modal-footer">
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button v-on:click="print_comprobante_checklist_pdf" type="button" class="btn btn-primary">
						Imprimir
					</button>
				</div>
            </div>
        </div>
    </div>
	<!-- Fin modal pdf checklist -->
</section>
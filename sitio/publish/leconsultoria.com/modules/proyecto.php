<style>
        .centro{
            text-align: center;
        }
        .orange{
            background-color: rgb(255, 128, 0);
        }
	.reportes-download:hover{
		cursor: pointer;
	}
		@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
		}
		.title{
			font-size: 11px;
		}
		.documento{
			align-items: center;
			display: flex;
			flex-direction: column;
			background-color: none;
			margin-top: 10px;
		}
		.red{
			background-color: #ff0000;
		}
		#documento{
			background-color: none;
			width: 100%;
			color: black;
			font-family: 'Arial';
			font-size: 12pt;
			text-align: justify;
		}
		.documento table, .documento  th, .documento td {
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
		.texto-f{
		width: 100%;
		text-align: justify;
		margin-bottom: 10px;
		line-height: 25px;
		}
		.titulo-cliente{
			width: 100%;
			font-size: 15px;
			margin-bottom: 20px;
			margin-top: 15px;
			text-align: left;
		}
		.header-logo{
			width: 100%;
		}
		.header-img{
			width: 30%;
			text-align: center;
			float: left;
		}
		.header-title{
			width: 66%;
			font-size: 20px;
			float: right;
		}
		.header-empresa{
			width: 100%;
			text-align: center;
			font-size: 17px;
		}
		.tabla-estilo{
			margin-top: 5px;
			margin-bottom: 20px;
		}
		.clearfix{
			clear: both;
		}
		/* Estilos de firmas de los formularios*/
		.d-flex1 {
  		display: -webkit-box !important;
  		display: -ms-flexbox !important;
  		display: flex !important; 
		}

		.justify-content-start1 {
  		-webkit-box-pack: start !important;
  		-ms-flex-pack: start !important;
  		justify-content: flex-start !important; 
		}

		.text-center1{
			text-align: center;
		}
		.text-muted1 {
  		color: #B5B5C3 !important; 
		}
		
		.col-41 {
  		-webkit-box-flex: 0;
 		-ms-flex: 0 0 30%;
  		flex: 0 0 30%;
  		max-width: 30%;
 		position: relative;
  		width: 100%;
 		padding-right: 12.5px;
  		padding-left: 12.5px; 
		}
</style>
<script>
	var id=<?=$_REQUEST["id"];?>;
</script>
		<div class="container" id="vue-content" v-cloak>
			<div id="wizard_container">
				<form name="example-1" id="wrapped" method="POST">
					<input id="website" name="website" type="text" value="">
					<!-- Leave input above for security protection, read docs for details -->
					<div id="middle-wizard">
						
						<!-- First branch What Type of Project ============================== -->
						<div class="step" data-state="branchtype">
							<div class="question_title">
								<h3>{{proyecto.NOMBRE}}</h3>							
							</div>
							<div class="row align-items-start">
								<div class="col-lg-12" v-if="acta.length == 1">
									<div class="item">
										<label class=" text-left" v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '1' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 1"><strong>1.1 ACTA CONSTITUTIVA de la UIPC</strong></label>
										<label class="text-left" v-else><strong>1.1.1 ACTA CONSTITUTIVA de la UIPC (con brigada multifuncional)</strong></label>
										<!-- button para ir a formulario -->
										<div class="text-right" style="display: grid;">
											<a :href="'../crear-acta/'+proyecto.ID" class="btn btn-success">
												<i class="fa fa-plus"></i>
												<span>Iniciar</span>
											</a>
										</div>										
									</div>
								</div>
								<div class="col-lg-12" v-else-if="acta.length == 2">
									<div class="item">
										<label class=" text-left" v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '1' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 1"><strong>1.1 ACTA CONSTITUTIVA de la UIPC</strong>
											<a @click="ver_documento_pdf(acta[1].ID,'1.1 ACTA CONSTITUTIVA de la UIPC')" class="btn btn-info" style="margin-left: 83.5%;">
														<i class="fa fa-plus"></i>
														<span style="border: none;display: contents;">Ver</span>
											</a>
											<a :href="'../acta/'+proyecto.ID" class="btn btn-success" >
													<i class="fa fa-plus"></i>
													<span style="border: none;display: contents;">Revisar</span>
											</a>	
										</label>
										<label class="text-left" v-else><strong>1.1.1 ACTA CONSTITUTIVA de la UIPC (con brigada multifuncional)</strong>
											<a @click="ver_documento_pdf(acta[1].ID,'1.1.1 ACTA CONSTITUTIVA de la UIPC (con brigada multifuncional)')" class="btn btn-info" style="margin-left: 83.5%;">
														<i class="fa fa-plus"></i>
														<span style="border: none;display: contents;">Ver</span>
											</a>
											<a :href="'../acta/'+proyecto.ID" class="btn btn-success" >
													<i class="fa fa-plus"></i>
													<span style="border: none;display: contents;">Revisar</span>
											</a>										
										</label>
										<div class="progress">
											<div class="progress-bar" role="progressbar" style="width: 100%;background: darkturquoise;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">100%</div>
										</div>																			
									</div>
								</div>
								
							</div>
							<br>
							<br>
							<div v-for="cuestionarios in cuestionario">
								<!-- /row-->
								<div class="row align-items-start" v-if="cuestionarios.NOMBRE !== '1.3 ORGANIGRAMA DE LA UNIDAD INTERNA DE PROTECCIÓN CIVIL (UIPC)' && cuestionarios.NOMBRE !== '1.3.1 ORGANIGRAMA DE LA UNIDAD INTERNA DE PROTECCIÓN CIVIL (UIPC) (Con brigada multifuncional)'">
									<div class="col-lg-12">
										<div class="item">
											<label class=" text-left"><strong>{{cuestionarios.NOMBRE}}</strong>
												<a @click="ver_documento_pdf(cuestionarios.ID,cuestionarios.NOMBRE)" class="btn btn-info" style="margin-left:85%;">
													<i class="fa fa-plus"></i>
													<span style="border: none;display: contents;">Ver</span>													
												</a>
												<a :href="'../crear-formato/'+cuestionarios.ID" class="btn btn-success">
													<i class="fa fa-plus"></i>
													<span style="border: none;display: contents;">Iniciar</span>
												</a>												
											</label>
											<!-- barra de progreso -->
											<div class="progress">
												<div class="progress-bar" role="progressbar":style="'width: '+cuestionarios.AVANCE+'%;background: darkturquoise;'" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">{{cuestionarios.AVANCE}}%</div>
											</div>
											<!-- button para ir a formulario -->
											<!-- <div class="text-right" style="display: grid;">
												<a :href="'../crear-formato/'+cuestionarios.ID" class="btn btn-success">
													<i class="fa fa-plus"></i>
													<span>Iniciar</span>
												</a>
											</div> -->
											
										</div>
									</div>
								</div>
								<div class="row align-items-start" v-else>
									<div class="col-lg-12">
										<div class="item">
											<label class=" text-left"><strong>{{cuestionarios.NOMBRE}}</strong>
												<a @click="ver_documento_pdf(cuestionarios.ID,cuestionarios.NOMBRE)" class="btn btn-info" style="margin-left:85%;">
													<i class="fa fa-plus"></i>
													<span style="border: none;display: contents;">Ver</span>													
												</a>
												<a @click="modal_organigrama()" class="btn btn-success">
													<i class="fa fa-plus"></i>
													<span style="border: none;display: contents;">Cargar</span>
												</a>												
											</label>
											<!-- barra de progreso -->
											<div class="progress">
												<div class="progress-bar" role="progressbar":style="'width: '+cuestionarios.AVANCE+'%;background: darkturquoise;'" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">{{cuestionarios.AVANCE}}%</div>
											</div>
											<!-- button para ir a formulario -->
											<!-- <div class="text-right" style="display: grid;">
												<a :href="'../crear-formato/'+cuestionarios.ID" class="btn btn-success">
													<i class="fa fa-plus"></i>
													<span>Iniciar</span>
												</a>
											</div> -->
											
										</div>
									</div>
								</div>
								<br>
								<!-- /row-->
							</div>
							
						</div>
					</div>
					<!-- /middle-wizard -->
					<!-- /bottom-wizard -->
				</form>
			</div>
			<!-- /Wizard container -->
			<!-- Modal-->
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-this modal-lg">
			<div class="modal-content modal-content-this">
				<div class="modal-header">
					<h5 class="modal-title " id="modal-reportes-diarios-label">
						{{nombre_cuestionario}}
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center " style="background-color: none;">
					<div id="documento" v-html="documento"></div>
				</div>
				<div class="modal-footer">
					<!-- <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button> -->
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary" v-if="pdfMake == false">
						Imprimir
					</button>
				</div>
			</div>
		</div>
	</div>	
	<div class="modal fade" id="myModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-carga-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-this" role="document">
			<div class="modal-content modal-content-this">
				<div class="modal-header">
					<h3 class="modal-title" id="modal-carga-label">Cargar Organigrama</h3>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<div class="col-12">
								<div id="dropzone-file" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
									<div class="dropzone-msg dz-message needsclick">
										<h3 class="dropzone-msg-title">
											Tu Archivo
										</h3>
										<span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
									</div>
								</div>
							</div>
							<div class="col-12 text-center py-5">
								<a @click="elimiar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
							</div>
						</div>

					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="uploadFile()">Guardar</button>
				</div>
			</div>
		</div>
	</div>
		</div>
		<!-- /Container -->
<?php
$usuario = $_SESSION['usuario']->ID_USUARIO;
$usuario = $_SESSION['usuario'];
$aerogenerador = $_REQUEST['id'];
$proyecto = $_REQUEST['proyecto'];
// $proyecto = 311;
require 'validar_sesion.php';
?>
<script>
	<?php echo 'var usuario = "' . $usuario . '";'; ?>
	<?php echo 'var correo = "' . $usuario . '";'; ?>
	var global_apiserver = `<?= $global_apiserver; ?>`;
	var proyecto = <?= $proyecto; ?>;
</script>
<style>
@media (min-width: 1100px)
{
	.modal-xl {
		width: 1100px;
	}

}
	.boton {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 50%;
		height: 30px;
		/* background: #141414;
		color: #fff; */
		font-family: 'Roboto', sans-serif;
		font-size: 10px;
		font-weight: 500;
		border: none;
		cursor: pointer;
		text-transform: uppercase;
		transition: .3s ease all;
		border-radius: 5px;
		position: relative;
		overflow: hidden;
		box-shadow: .5rem .5rem 1rem #999999, -.5rem -.5rem 1rem #fff;
	}
	.por_firmar {
		background: #141414;
		color: #fff;
	}
	.boton span {
		position: relative;
		z-index: 2;
		transition: .3s ease all;
	}

	.boton.dos::after {
		content: "";
		width: 100%;
		position: absolute;
		z-index: 1;
		top: 0;
		left: -100%;
		border-bottom: 30px solid #fcca03;
		border-right: 30px solid transparent;
		border-radius: 5px;
		transition: .4s ease-in-out all;
		
	}
	
	.boton.dos:hover::after {
		left: 0;
	}
	.boton.tres::after {
		content: "";
		width: 100%;
		position: absolute;
		z-index: 1;
		top: 0;
		left: -100%;
		border-bottom: 30px solid #fcca03;
		border-right: 30px solid transparent;
		border-radius: 5px;
		transition: .4s ease-in-out all;
		
	}
	
	.boton.tres:hover::after {
		left: 0;
	}
	.boton:hover  {
		color: #141414;
		box-shadow: .5rem .5rem 1rem #fff, -.5rem -.5rem 1rem #999999;
	}
	.boton:active {
		box-shadow: .5rem .5rem 1rem #999999, -.5rem -.5rem 1rem #fff;
	}
	/* hacer responsive */
	@media (max-width: 1200px) {
		.boton {
			height: 40px;
		}
		.boton.dos::after {
			border-bottom: 40px solid #fcca03;
			border-right: 40px solid #fcca03;
		}
		.boton.tres::after {
			border-bottom: 40px solid #fcca03;
			border-right: 40px solid #fcca03;
		}
	}
	@media (max-width: 768px) {
		.boton {
			width: 100%;
			height: 50px;
		}
		.boton.dos::after {
			border-bottom: 50px solid #fcca03;
			border-right: 50px solid #fcca03;
		}
		.boton.tres::after {
			border-bottom: 50px solid #fcca03;
			border-right: 50px solid #fcca03;
		}
	}
	.text-black {
		color: #000000 !important;
	}

	.row {
		display: flex;
		flex-wrap: wrap;
	}

	.col {
		box-sizing: border-box;
	}
	/* Media queries para pantallas más grandes */
	@media (min-width: 576px) {
		.col-sm-1 { width: 8.33%; }
		.col-sm-2 { width: 16.66%; }
		.col-sm-3 { width: 25%; }
		.col-sm-4 { width: 33.33%; }
		.col-sm-5 { width: 41.66%; }
		.col-sm-6 { width: 50%; }
		.col-sm-7 { width: 58.33%; }
		.col-sm-8 { width: 66.66%; }
		.col-sm-9 { width: 75%; }
		.col-sm-10 { width: 83.33%; }
		.col-sm-11 { width: 91.66%; }
		.col-sm-12 { width: 100%; }
	}

	/* Media queries para pantallas más grandes */
	@media (min-width: 768px) {
		.col-md-1 { width: 8.33%; }
		.col-md-2 { width: 16.66%; }
		.col-md-3 { width: 25%; }
		.col-md-4 { width: 33.33%; }
		.col-md-5 { width: 41.66%; }
		.col-md-6 { width: 50%; }
		.col-md-7 { width: 58.33%; }
		.col-md-8 { width: 66.66%; }
		.col-md-9 { width: 75%; }
		.col-md-10 { width: 83.33%; }
		.col-md-11 { width: 91.66%; }
		.col-md-12 { width: 100%; }
	}

	/* Media queries para pantallas extra grandes */
	@media (min-width: 992px) {
		.col-lg-1 { width: 8.33%; }
		.col-lg-2 { width: 16.66%; }
		.col-lg-3 { width: 25%; }
		.col-lg-4 { width: 33.33%; }
		.col-lg-5 { width: 41.66%; }
		.col-lg-6 { width: 50%; }
		.col-lg-7 { width: 58.33%; }
		.col-lg-8 { width: 66.66%; }
		.col-lg-9 { width: 75%; }
		.col-lg-10 { width: 83.33%; }
		.col-lg-11 { width: 91.66%; }
		.col-lg-12 { width: 100%; }
	}
	@media (min-width: 1200px) {
		.col-xl-1 { width: 8.33%; }
		.col-xl-2 { width: 16.66%; }
		.col-xl-3 { width: 25%; }
		.col-xl-4 { width: 33.33%; }
		.col-xl-5 { width: 41.66%; }
		.col-xl-6 { width: 50%; }
		.col-xl-7 { width: 58.33%; }
		.col-xl-8 { width: 66.66%; }
		.col-xl-9 { width: 75%; }
		.col-xl-10 { width: 83.33%; }
		.col-xl-11 { width: 91.66%; }
		.col-xl-12 { width: 100%; }
	}
</style>


<div class="container" v-cloak>
	<div id="search">
		<section id="breadcrumbs" class="page_breadcrumbs ls section_padding_25 bg_image">
			<div class="container">
				<div class="row">
					<div class="col-sm-12 text-center">
						<h3 class="">Reparaciones "{{nom_proyecto.NOMBRE}}"</h3>
					</div>
				</div>
				<ol class="breadcrumb text-center greylinks">
					<li>
						<a href="./inicio">
							Inicio
						</a>
					</li>
					<li class="active"> Reportes</li>
				</ol>
			</div>
		</section>
		<div class="row">
			<div class="col-sm-4">
				<!-- <div data-intro="Puedes buscar proyectos con el buscador"> -->
					<div id="buscador" class="widget_search">
						<form class="searchform form-inline">
							<div class="form-group">
								<label class="sr-only" for="headeer-widget-search">Search for:</label>
								<input id="headeer-widget-search" type="text" name="search" class="form-control" placeholder="Buscar" v-model="search" @keyup.enter="busqueda()" data-toggle="tooltip" data-placement="top" data-original-title="Escribe el nombre del aerogenerador que deseas buscar">
							</div>
							<a @click="busqueda()" class="theme_button">Buscar</a>
						</form>
					</div>
				<!-- </div> -->
			</div>	
		</div>
	</div>
	<section class="ls ms" id="vue-content" style="margin: 20px 0px 50px 0px;">
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div class="table-responsive">
						<table class="table table-striped" >
							<thead>
								<tr class="text-dark h6 text-center">
									<th>AEROGENERADOR</th>
									<th class="text-center">STATUS</th>
									<th colspan="3" class="text-center">PALAS</th>
									<!-- <th>ACCIONES</th> -->
								</tr>
							</thead>
							<tbody>
								<template v-if="aerogeneradores_componentes.length > 0">
									<tr v-for="aero in aerogeneradores_componentes" class="text-dark">
										<td>
											<p style="margin-bottom: 0px;"> 
												<h6 style="margin-bottom: 0px;">
													<a href="event-single-left.html" class="">
														{{aero.NOMBRE}}
													</a>
												</h6>
											</p>
										</td>
										<td class="text-center">
											<p class="" style="margin-bottom: 0px;" v-if="aero.NUM_X_FIRMAR > 0">
												Por firmar <span class="badge">{{aero.NUM_X_FIRMAR}}</span>
											</p>
											<p class="" style="margin-bottom: 0px;" v-else>
												Firmadas</span>
											</p>
										</td>
										<td class="text-center" v-if="aero.NO_PALAS > 0" v-for="(pala, index) in aero.PALAS">
											<button class="boton dos por_firmar" v-if="pala.STATUS == 1" @click="ver_pala(pala.ID, pala.NOMBRE, aero.NOMBRE)">
												<span>
													Ver pala: {{ pala.NOMBRE }}
												</span>
											</button>
											<button class="boton tres" v-else @click="ver_pala(pala.ID, pala.NOMBRE, aero.NOMBRE)">
												<span>
													Ver pala: {{ pala.NOMBRE }}
												</span>
											</button>

										</td>
										<td class="text-center" v-else colspan="4">
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Sin palas: contacte a su administrador</h5>
										</td>
										<!-- <td>
											Opciones
										</td> -->
										
									</tr>
								</template>
								<template v-else>
								<tr>
									<td colspan="7" class="text-center">
										<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
										<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
									</td>
								</tr>
							</template>

							</tbody>
						</table>
						<div v-if="aerogeneradores_componentes.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<div style=" margin-top: auto; margin-bottom: auto; margin-right: 20px;">
										Registros: {{cantidad_total_registros}}
									</div>
									<div style=" margin-top: auto; margin-bottom: auto; margin-right: 20px;">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" style="width: 130px; margin-top: auto; margin-bottom: auto; margin-left: 0px; margin-right: 0px;">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
									<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm color1 mr-2 my-1">
										<i class="fa fa-angle-double-left"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm color1 mr-2 my-1">
										<i class="fa fa-angle-left"></i> Anterior
									</a>

									<span class="text-muted ml-20 mr-20 mt-3" style="margin-top: auto; margin-bottom: auto;">Página {{pagina_actual}} de {{total_de_paginas}}</span>

									<a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm color1 mr-2 my-1">
										Siguiente  <i class="fa fa-angle-right "></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm color1 mr-2 my-1">
										<i class="fa fa-angle-double-right "></i>
									</a>
								</div>
							</div>
							<!--end:: Pagination-->
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<div class="modal fade bd-example-modal-lg" id="modal-ver-palas" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="height: auto !important; background-color: rgba(0, 0, 0, .98) !important;" v-cloak>
	<div class="modal-dialog modal-xl bg-white">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-imprimir-cotizacion-label" style="display: inline-flex;">
				 Aerogenerador: {{ nombre_aerogenerador }} (pala: {{ nombre_pala}})
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="rt-icon2-close"></i>
				</button>
			</div>
			<div class="modal-body" style="background-color: white;">
				<div class="container">
					<h4 class="my-5 font-weight-bold text-dark">Lista de reparaciones</h4>
					<hr class="divider_2_100 bottommargin_25">
					<div class="row" v-if="danios.length > 0" style="height: 58vh!important; display: flex; justify-content: center; overflow-y: auto;" id="scroll-1">
						<div class="col col-sm-12 col-md-6 col-lg-6 col-xl-4" v-for="(danio, index) in danios">
							<div class="bg_teaser light_teaser with_shadow with_corners text-center topmargin_25 hover_corners small_corners">
								<div class="bg_overlay"></div>
								<div class="teaser_content">
									<div class="teaser text-center">
										<div class="teaser_icon grey size_normal">
											<i class="flaticon-wind-turbine-for-ecological-energy"></i>
										</div>
										<h4 class="text-black margin_0">Reparación: {{ danio.ID }}</h4>
										<span class="label label-success" v-if="danio.ESTADO_FIRMA_CLIENTE == 'Firmado'">{{ danio.ESTADO_FIRMA_CLIENTE }}</span>
										<span class="label label-danger" v-else-if="danio.ESTADO_FIRMA_CLIENTE == 'Por firmar'">{{ danio.ESTADO_FIRMA_CLIENTE }}</span>
										<hr class="divider_2_40 bottommargin_25">
											<p class="darken-font-color margin_0">Tipo de reparación: {{ danio.TIPO_REPARACION }}</p>
											<p class="darken-font-color margin_0">Categoría: {{ danio.CATEGORIZACION_DANIOS }}</p>
											<a @click="ver_reporte_pdf(danio.ID, danio.ID_COMPONENTE_AEROGENERADOR, danio.ID_PROYECTO)" class="boton dos por_firmar topmargin_10 bottommargin_5"><span>Reporte</span></a>
											<a @click="firmar_reporte(danio.ID, danio.ID_COMPONENTE_AEROGENERADOR, danio.ID_PROYECTO)" class="boton dos por_firmar topmargin_5 bottommargin_10" v-if="danio.ESTADO_FIRMA_CLIENTE == 'Por firmar'"><span>Firmar</span></a>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<template v-else >
						<tr style="height: 52vh!important; max-height: 52vh!important; display: flex; justify-content: center; align-items: center;">
							<td colspan="14" class="text-center">
								<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
								<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Contacte a su cliente para obtener más información</h5>
							</td>
						</tr>
					</template>
					
				</div>
			</div>
			<div class="modal-footer">
				<button data-dismiss="modal" class="bton bton-outline-secondary bton-lg">
					Cerrar
				</button>				
			</div>
		</div>
	</div>
</div>

<div class="modal fade bd-example-modal-lg" id="modal-ver-pdf" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="height: auto !important; background-color: rgba(0, 0, 0, .98) !important;" v-cloak>
	<div class="modal-dialog modal-xl bg-white">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-imprimir-cotizacion-label" style="display: inline-flex;">
					ver pdf
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="rt-icon2-close"></i>
				</button>
			</div>
			<div class="modal-body" style="background-color: white;">
				<div class="container">

					<!-- IFRAME PDF PREVIEW -->
					<embed id="iframePreviewPdf" type="application/pdf" width="100%" height="650"></embed>
					
				</div>
			</div>
			<div class="modal-footer">
				<button data-dismiss="modal" class="bton bton-outline-secondary bton-lg">
					Cerrar
				</button>	
				<!-- <button class="bton bton-primary bton-lg" @click="print_comprobante()">
					Imprimir
				</button> -->
				<button type="button" class="bton bton-primary bton-lg" @click="downloadPdf()">Descargar</button>		
			</div>
		</div>
	</div>
</div>
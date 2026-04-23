<?php
$usuario=$_SESSION['usuario'];
require 'validar_sesion.php';
?>
 <script>
    <?php echo 'var correo = "'.$usuario.'";'; ?>
    var global_apiserver = `<?=$global_apiserver;?>`;
    var global_public_repo = `<?=$global_public_repo;?>`;
</script>
<style>
	.in{
		height: 420px ;
	}
	.in-tab{
		height:  100%;
	}
	textarea{
		resize: none;
	}
	.inactiveLink {
   pointer-events: none;
   cursor: default;
}
</style>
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
		background-color: white;
	}
	#reporte{
		background-color: white;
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
		height: 30px;
		width: 100px;
	}
	table {
			width: 100%; 
			background-color: white;
	}
	.restrictions{
		font-size: 9px;
	}
	/* .background{
		background-color: #b6b5b5; 
	} */
	.actividadesM{
			min-width: 350px;
			text-align: left;
	}
	.actividadesm{
			min-width: 150px;
			text-align: left;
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
	.total{
		border-top: 2px solid black !important;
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
	}
	.header-img>img{
		width: 110px;
		height: 100px;
	}
	.header-title{
		width: 60%;
		font-size: 20px;
		margin-left: 22px;
		text-align: center;
	}
	.tabla-estilo{
		margin-top: 5px;
		margin-bottom: 20px;
	}
	.name-subheader{
		font-size: 15px;
		font-weight: bold;
		background-color: yellow;
	}
	.name-subheader-text{
		font-size: 12px;
	}
	.lista-ul{
		list-style: none;
	}
	.column-subheader{
		width: 50%;
	}
	.empresa-info-left{
		width: 50%;
		font-size: 16px;
		text-align: center;
		padding: 5px;
	}
	.empresa-info-rigth{
		width: 50%;
		font-size: 11px !important;
		text-align: center;
		padding: 5px;
	}
	.contacto-cliente{
		padding-left: 10px;
		margin-top: 10px;
	}
	.labels-contacto{
		width: 15%;
		text-align: left;
		font-size: 12px;
		margin-right: 5px;
	}
	.labels-contacto-value{
		width: 80%;
		text-align: left;
		font-size: 12px;
	}
	.background-y{
		background-color: yellow;
	}
	.celda-est{
		min-width: 50px;
		text-align: left;
	}
	.celda-lg{
		min-width: 175px;
		text-align: left;
	}
	.info-agente{
		width: 60%;
	}
	.desglose-detalle{
		width: 40%;
	}
	#label-costo-desglose{
		width: 60%;
		font-size: 12px;
		text-align: right;
	}
	#value-costo-desglose{
		width: 40%;
		font-size: 12px;
		text-align: right;
	}
	#label-agente-info{
		width: 50%;
		font-size: 12px;
		text-align: left;
	}
	#firma-agente-info{
		width: 50%;
		font-size: 13px;
		text-align: center;
	}
	/**Estilos para nuevo reporte de cotización */
		/**Estilos para portada */
	#page-portada{
		position: inherit;
		width: 100%;
		height: 31cm;
		page-break-after: avoid;
	}
	.backgr-portada{
		width: 100%;
		height: 31cm;

	}
	.logo-portada{
		width: 250px;
		height: 200px;
		position: absolute;
		top: 600px;
		left: 135px;
		z-index: 99;
	}
	.title-portada{
		font-size: 30px;
		color: #f7c71c;
		position: absolute;
		top: 900px;
		left: 120px;
		font-weight: bold;
		letter-spacing: 3px;
		z-index: 99;
	}
	.data-persona-portada{
		display: flex;
		flex-flow: row;
		width: 100%;
		position: absolute;
		top: 1000px;
		left: 120px;
		z-index: 99;
	}
	.data-persona-portada:last-child{
		margin-top: 100px;
		page-break-after: avoid;
	}
	.title-portada-persona{
		color: black;
		font-size: 25px;
		font-weight: bold;
		margin-right: 10px;
	}
	small{
		font-size: 15px;
		color: #f7c71c;
		margin-top: 0px;
	}
	.data-portada-persona{
		color: gray;
		font-size: 20px;
		margin-top: 3px;
	}	
		/**Estilos para página de introducción*/
	#intro-page{
		position: inherit;
		width: 100%;		
		margin-top: 50px;
		page-break-after: always;
	}
	.content-intro-container{
		padding: 15px;
		display: flex;
		flex-flow: row;
		align-items: flex-start;
	}
	.container-text-intro{
		width: 100%;
		padding: 15px;
		line-height: 30px;
		padding-left: 50px;
		padding-right: 50px;
	}		
		/**Estilos para página de costos */
	#page-costos{
		position: inherit;
		width: 100%;				
		page-break-after: always;
	}
	.clearfix{
		clear: both;
		page-break-after: always;
	}
	.desglose{
		
	}
	
	.alcance-box{
		width: 100%;
		margin-left: 50px;
		margin-right: 30px;
		margin-top: 40px;
	}
	.titles{
		display: flex;
		flex-flow: row;
		width: 100%;
		margin: 0px auto;
	}
	.logo-box{
		width: 6%;
	}
	.logo-box>img{
		width: 100%;
	}
	.title-box{
		width: 94%;
	}
	.title-1{
		font-size: 15px;
		font-weight: bold;
		color: black;
		margin-left: 10px;
	}
	.title-2{
		font-size: 16px;
		font-weight: 600;
		color: #f7c71c;
		margin-top: -10px !important;
		margin-left: 10px;
	}
	.content-box{
		display: flex;
		flex-flow: row;
		flex-wrap: wrap;
		width: 100%;
	}
	.content-box-first{
		display: flex;
		flex-direction: column;
		flex-wrap: wrap;
		width: 100%;
	}
	.text-body-content{
		font-size: 14px;
		color: gray;
		margin-left: 70px;
		margin-top: 20px;
	}
	.list-items-content{
		font-size: 14px;
		color: gray;
		margin-left: 50px;
		text-indent: 20px;
	}
	.fecha-cronol{
		width: 32%;
		margin-left: 70px;
		margin-top: 10px;
		font-size: 15px;
		color: gray;
	}
	.costo-cronol{
		width: 100%;
		margin-left: 70px;
		margin-top: 10px;
		font-size: 15px;
		color: gray;
	}		
	h3{				
		font-size: 16px;
		font-weight: 600;
		color: #f7c71c;
		text-align: left;
	}
	p{
		color: gray;
    	font-size: 15px;
    	text-align: justify
	}
	.dz-remove{
		font-size: 15px !important;
	}
	.temas{
		margin-bottom: -17px;
	}
	.img-articulo {
	    margin-top: 15px;
	    margin-bottom: 15px;
	    width: 75%;
	}
	.scroll 
	{
		height: 290px;
		overflow: auto;
	}
	.scroll::-webkit-scrollbar 
	{
		width: 7px;
	}
	.scroll::-webkit-scrollbar-thumb 
	{
		background: #fcca03 !important;
		border-radius: 5px;
	}
	.textarea-container {
	position: relative;
	}

	#myTextarea {
	width: 85%;
	}

	#button-container {
	position: absolute;
	bottom: 0;
	right: 0;
	width: 15%;
	height: 100%;
	}
	#myButton {
	width: 100% ;
	height: 100%;
	background-color: #fcca03;
	color: #000;
	/* quitar el borde */
	border: none;
	display: flex;
    justify-content: center;
    align-items: center;
	}
	#myButton:hover {
	background-color: #333;
	color:  #fcca03;
	}
</style>

<div id="vue-content" v-cloak>
	<section class="ls section_padding_top_110 section_padding_bottom_100" >
		<div class="container">		
			<div class="container">
				<div id="msjBienvenido" class="col-md-offset-2 col-md-8 text-center">
					<!-- <div data-title="" data-intro="Vamos a dar un recorrido por el sitio"> -->
						<div class="cornered-heading center-heading bottommargin_40">
							<h3 class="text-uppercase">Que gusto verte de nuevo {{infoUsuario.NOMBRE}}</h3>
						</div>
					<!-- </div> -->
				</div>
				<div class="col-sm-8 text-right">
					<!-- <div data-intro="Puedes buscar proyectos con el buscador"> -->
						<div id="buscador" class="widget_search">
							<form class="searchform form-inline">
								<div class="form-group">
									<label class="sr-only" for="headeer-widget-search">Search for:</label>
									<input id="headeer-widget-search" type="text" name="search" class="form-control" placeholder="Buscar" v-model="barraBuscador">
								</div>
								<a @click="buscarProyectos()" class="theme_button">Buscar</a>
							</form>
						</div>
					<!-- </div> -->
				</div>		
				<div class="row justify-content-center">
					<div class="row">
						<div id="containerReportes" class="col-sm-12">
						<!-- Nav tabs -->
							<ul class="nav nav-tabs" role="tablist">
								<li id="tabProyectos" class="active" >
									<a href="#tab4" role="tab" data-toggle="tab"v-on:click="eleccionBusqueda(0)">Proyecto</a>
								</li>
								
								<li id="tabCotizaciones">
									<a href="#tab5" role="tab" data-toggle="tab" v-on:click="eleccionBusqueda(1)">Cotizaciones</a>
								</li>
								<li id="tabReportes">
									<a href="#reportes" role="tab" data-toggle="tab" v-on:click="eleccionBusqueda(2)">Reportes</a>
								</li>
								<!-- <li id="tabReportes2">
									<a href="#reportes2" role="tab" data-toggle="tab">Reportes2</a>
								</li> -->
							</ul>
							<div class="tab-content top-color-border">	
								<div class="tab-pane fade in-tab active" id="tab4" >	
									<div v-if="proyectos.length > 0" class="row">
										<ul class="nav nav-tabs" role="tablist">
											<li id="tabActivos" class="active" >
												<a href="#tab6" role="tab" data-toggle="tab">Activos</a>
											</li>
											
											<li id="tabCotizaciones">
												<a href="#tab7" role="tab" data-toggle="tab">Finalizados</a>
											</li>
										</ul>
									</div>
									<div v-else class="row">
										<div class="col-8 text-center">
											<span class="text-center cornered-heading center-heading bottommargin_40  ">No hay proyectos asignados para este usuario</span>
										</div>
									</div>
									<div class="tab-content">
										<div class="tab-pane fade in-tab active" id="tab6" >
											<div class="row justify-content-center" style="color:black;" v-if="proyectos.length > 0 ">
												<div class="panel-group" id="accordion1">
													<div class="col-8"  v-for="(proyecto, index) in proyectos" >
														<div class="panel panel-default">
															<div class="panel-heading">
																<h4 class="panel-title">
																	<a data-toggle="collapse" data-parent="#accordion1" :href="'#collapse1'+index" class="collapsed" @click="introJSProyecto()">
																		<span v-if="!proyecto.visto">Nuevo</span>
																		<i class="flaticon-windmill"></i>
																		{{proyecto.NOMBRE}}
																	</a>
																</h4>
															</div>
															<div :id="'collapse1'+index" class="panel-collapse collapse">
																<div class="col-sm-12 contenido">
																	<article class="vertical-item content-with-meta post format-video">
																		
																		<div class="item-content with_shadow with_bottom_border">
																			<header class="entry-header bottommargin_10">

																				<span class="categories-links">
																					<a rel="category" href="blog-right.html">
																						{{proyecto.CATEGORIA}}
																					</a>
																				</span>
																				<h3 :id="'tituloNombre'+index" class="entry-title topmargin_10">
																					<a :href="'reportes?proyecto='+proyecto.ID" rel="bookmark">{{proyecto.NOMBRE}}</a>
																				</h3>
																			</header>
																			<!-- .entry-header -->
																			<div class="row justify-content-center">
																				<div class="col-md-6">
																					Codigo: &nbsp; {{proyecto.CODIGO}}
																				</div>
																				<div class="col-md-6">
																					Encargado: &nbsp; {{proyecto.ENCARGADO_NOMBRE}}
																				</div>
																				<div class="col-md-6">
																					Parque Eolico: &nbsp; {{proyecto.PARQUE}}
																				</div>
																				<div class="col-md-6">
																					Puesto: &nbsp; {{proyecto.ENCARGADO_PUESTO}}
																				</div>
																				<div class="col-md-6">
																					Cliente: &nbsp; {{proyecto.CLIENTE}}
																				</div>
																				<div class="col-md-6">
																					Telefono: &nbsp; {{proyecto.ENCARGADO_TELEFONO}}
																				</div>
																				<div class="col-md-6">
																					WTGS: &nbsp; {{proyecto.WTGS}}
																				</div>
																				<div class="col-md-6">
																					Correo: &nbsp; {{proyecto.ENCARGADO_CORREO}}
																				</div>
																				<div class="col-md-6">
																					Etapa del proyecto &nbsp; {{proyecto.ETAPA}}
																				</div>
																				<div class="col-md-6">
																					Servicio: &nbsp; {{proyecto.SERVICIO}}
																				</div>
																			</div>

																			<hr class="light-divider full-content-divider bottommargin_10">

																			<p class="item-meta fullwidth-meta greylinks">
																				<a href="#" style="color:black;">{{proyecto.PARQUE}}</a>
																				<span class="date">
																					<i class="flaticon-clock-1 grey"></i>
																					<time datetime="2016-08-01T15:05:23+00:00" class="entry-date">
																						{{proyecto.FECHA_INICIO}} &nbsp; {{proyecto.FECHA_FIN}}
																					</time>
																				</span>
																			</p>
																		</div>
																		<!-- .item-content -->

																	</article>
																</div>
																<!--
																<div class="col-sm-4">
																	<div class="chart" :data-percent="proyecto.PROGRESO" style="margin-left:50px; margin-top:50px;">
																		<span class="percent"></span>
																		<h4>AVANCE</h4>
																	</div>
																</div>
																-->
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane fade in-tab" id="tab7">
												<div class="row justify-content-center" style="color:black;">
											<div class="panel-group" id="accordion3">
											<div class="col-8"  v-for="(proyecto, index) in proyectosf">
												<div class="panel panel-default">
													<div class="panel-heading">
														<h4 class="panel-title">
															<a data-toggle="collapse" data-parent="#accordion3" :href="'#collapse3'+index" class="collapsed" @click="introJSProyecto()">
																<i class="flaticon-windmill"></i>
																{{proyecto.NOMBRE}}
															</a>
														</h4>
													</div>
													<div :id="'collapse3'+index" class="panel-collapse collapse">
														<div class="col-sm-8 contenido">
															<article class="vertical-item content-with-meta post format-video">
																
																<div class="item-content with_shadow with_bottom_border">
																	<header class="entry-header bottommargin_10">

																		<span class="categories-links">
																			<a rel="category" href="blog-right.html">
																				{{proyecto.CATEGORIA}}
																			</a>
																		</span>
																		<h3 :id="'tituloNombre'+index" class="entry-title topmargin_10">
																			<a :href="'reportes?proyecto='+proyecto.ID" rel="bookmark">{{proyecto.NOMBRE}}</a>
																		</h3>
																	</header>
																	<!-- .entry-header -->
																	<div class="row justify-content-center">
																		<div class="col-md-6">
																			Codigo: &nbsp; {{proyecto.CODIGO}}
																		</div>
																		<div class="col-md-6">
																			Encargado: &nbsp; {{proyecto.ENCARGADO_NOMBRE}}
																		</div>
																		<div class="col-md-6">
																			Parque Eolico: &nbsp; {{proyecto.PARQUE}}
																		</div>
																		<div class="col-md-6">
																			Puesto: &nbsp; {{proyecto.ENCARGADO_PUESTO}}
																		</div>
																		<div class="col-md-6">
																			Cliente: &nbsp; {{proyecto.CLIENTE}}
																		</div>
																		<div class="col-md-6">
																			Telefono: &nbsp; {{proyecto.ENCARGADO_TELEFONO}}
																		</div>
																		<div class="col-md-6">
																			WTGS: &nbsp; {{proyecto.WTGS}}
																		</div>
																		<div class="col-md-6">
																			Correo: &nbsp; {{proyecto.ENCARGADO_CORREO}}
																		</div>
																		<div class="col-md-6">
																			Etapa del proyecto &nbsp; {{proyecto.ETAPA}}
																		</div>
																		<div class="col-md-6">
																			Servicio: &nbsp; {{proyecto.SERVICIO}}
																		</div>
																	</div>

																	<hr class="light-divider full-content-divider bottommargin_10">

																	<p class="item-meta fullwidth-meta greylinks">
																		<a href="#" style="color:black;">
																			{{proyecto.PARQUE}}</a>
																		<span class="date">
																			<i class="flaticon-clock-1 grey"></i>
																			<time datetime="2016-08-01T15:05:23+00:00" class="entry-date">
																				{{proyecto.FECHA_INICIO}} &nbsp; {{proyecto.FECHA_FIN}}
																			</time>
																		</span>
																	</p>

																</div>
																<!-- .item-content -->

															</article>
														</div>
														<!--
														<div class="col-sm-4">
															<div class="chart" :data-percent="proyecto.PROGRESO" style="margin-left:50px; margin-top:50px;">
																<span class="percent"></span>
																<h4>AVANCE</h4>
															</div>
														</div>
														-->
													</div>
												</div>
											</div>
											</div>
										<!--eof .col-sm-8 (main content)-->
										</div>
									</div>
								</div>
							</div>
						<div class="tab-pane in-tab fade" id="tab5">
							<div class="row justify-content-center" style="color:black;">
								<div class="panel-group" id="accordion2">
									<div class="col-8"  v-for="(cotizacion, index) in cotizaciones">
										<div class="panel panel-default">
											<div class="panel-heading">
												<h4 class="panel-title">
													<a data-toggle="collapse" data-parent="#accordion2" :href="'#collapse'+index" class="collapsed" @click="introJSProyecto(cotizacion.ID)">
														<i class="flaticon-windmill"></i>
														{{cotizacion.NOMBRE}}
													</a>
												</h4>
											</div>
											<div :id="'collapse'+index" class="panel-collapse collapse">
												<div class="col-sm-8 contenido">
													<article class="vertical-item content-with-meta post format-video">
														
														<div class="item-content with_shadow with_bottom_border">
															<header class="entry-header bottommargin_10">

																<span class="categories-links">
																	<a rel="category" href="blog-right.html">
																		
																	</a>
																</span>
																<h3 :id="'tituloNombre'+index" class="entry-title topmargin_10">
																	<p >{{cotizacion.NOMBRE}}</p>
																</h3>
															</header>
															<!-- .entry-header -->
															<div class="row justify-content-center">
																<div class="col-md-6">
																	Codigo : &nbsp; {{cotizacion.CODIGO}}
																</div>
																<div class="col-md-6">
																	Encargado: &nbsp; {{cotizacion.ENCARGADO_NOMBRE}}
																</div>
																<div class="col-md-6">
																	Parque Eolico: &nbsp; {{cotizacion.PARQUE}}
																</div>
																<div class="col-md-6">
																	Puesto: &nbsp; {{cotizacion.ENCARGADO_PUESTO}}
																</div>
																<div class="col-md-6">
																	Cliente: &nbsp; {{cotizacion.CLIENTE}}
																</div>
																<div class="col-md-6">
																	Telefono: &nbsp; {{cotizacion.ENCARGADO_TELEFONO}}
																</div>
																<div class="col-md-6">
																	WTGS: &nbsp; {{cotizacion.WTGS}}
																</div>
																<div class="col-md-6">
																	Correo: &nbsp; {{cotizacion.ENCARGADO_CORREO}}
																</div>
																<div class="col-md-6">
																	Etapa del proyecto &nbsp; {{cotizacion.STATUS}}
																</div>
																<div class="col-md-6">
																	Servicio: &nbsp; {{cotizacion.SERVICIO}}
																</div>
															</div>

															<hr class="light-divider full-content-divider bottommargin_10">

															<p class="item-meta fullwidth-meta greylinks">
																<a href="#" style="color:black;" class="inactiveLink">
																	{{cotizacion.STATUS}}</a>
																<span class="date">
																	
																	<button class="theme_button color1" style="margin-left: 0 40px 0 40px;" v-on:click="aprobarCotizacion(cotizacion.ID)" >Aprobar</button>
																	<button class="theme_button color1" style="margin: 0 40px 0 40px; "v-on:click="rechazarCotizacion(cotizacion.ID)">Rechazar</button>
																	<button class="theme_button color1" style="margin: 0 40px 0 40px; "v-on:click="modal_cotizacion_reporte(cotizacion.ID)">Ver reporte</button>
																	
																</span>
															</p>

														</div>
														<!-- .item-content -->

													</article>
												</div>
												<div class="col-sm-4">
													<!--begin::Forms Widget 11-->
													<div class="card card-custom gutter-b">
														<!--begin::Body-->
														<div class="card-body ">
															<!--begin::Top-->
															<div class="d-flex align-items-center">
																
																<!--begin::Info-->
																<div class="d-flex flex-column flex-grow-1">
																	<a href="#" class="text-dark-75 text-hover-primary mb-1 font-size-lg h3 font-weight-bolder">Comentarios</a>
																	<div class="d-flex">
																		<div class="d-flex align-items-center pr-5">
																			<span class="svg-icon svg-icon-md svg-icon-primary pr-1">
																				<!--begin::Svg Icon | path:assets/media/svg/icons/Home/Clock.svg-->
																				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																					<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																						<rect x="0" y="0" width="24" height="24" />
																						<path d="M12,22 C7.02943725,22 3,17.9705627 3,13 C3,8.02943725 7.02943725,4 12,4 C16.9705627,4 21,8.02943725 21,13 C21,17.9705627 16.9705627,22 12,22 Z" fill="#000000" opacity="0.3" />
																						<path d="M11.9630156,7.5 L12.0475062,7.5 C12.3043819,7.5 12.5194647,7.69464724 12.5450248,7.95024814 L13,12.5 L16.2480695,14.3560397 C16.403857,14.4450611 16.5,14.6107328 16.5,14.7901613 L16.5,15 C16.5,15.2109164 16.3290185,15.3818979 16.1181021,15.3818979 C16.0841582,15.3818979 16.0503659,15.3773725 16.0176181,15.3684413 L11.3986612,14.1087258 C11.1672824,14.0456225 11.0132986,13.8271186 11.0316926,13.5879956 L11.4644883,7.96165175 C11.4845267,7.70115317 11.7017474,7.5 11.9630156,7.5 Z" fill="#000000" />
																					</g>
																				</svg>
																				<!--end::Svg Icon-->
																			</span>
																			<span class="text-muted font-weight-bold">{{cotizacion.FECHA_CREACION.split(" ")[0]}}</span>
																		</div>
																		<div class="d-flex align-items-center">
																			<span class="svg-icon svg-icon-md svg-icon-primary pr-1">
																				<!--begin::Svg Icon | path:assets/media/svg/icons/Layout/Layout-arrange.svg-->
																				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																					<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																						<rect x="0" y="0" width="24" height="24" />
																						<path d="M5.5,4 L9.5,4 C10.3284271,4 11,4.67157288 11,5.5 L11,6.5 C11,7.32842712 10.3284271,8 9.5,8 L5.5,8 C4.67157288,8 4,7.32842712 4,6.5 L4,5.5 C4,4.67157288 4.67157288,4 5.5,4 Z M14.5,16 L18.5,16 C19.3284271,16 20,16.6715729 20,17.5 L20,18.5 C20,19.3284271 19.3284271,20 18.5,20 L14.5,20 C13.6715729,20 13,19.3284271 13,18.5 L13,17.5 C13,16.6715729 13.6715729,16 14.5,16 Z" fill="#000000" />
																						<path d="M5.5,10 L9.5,10 C10.3284271,10 11,10.6715729 11,11.5 L11,18.5 C11,19.3284271 10.3284271,20 9.5,20 L5.5,20 C4.67157288,20 4,19.3284271 4,18.5 L4,11.5 C4,10.6715729 4.67157288,10 5.5,10 Z M14.5,4 L18.5,4 C19.3284271,4 20,4.67157288 20,5.5 L20,12.5 C20,13.3284271 19.3284271,14 18.5,14 L14.5,14 C13.6715729,14 13,13.3284271 13,12.5 L13,5.5 C13,4.67157288 13.6715729,4 14.5,4 Z" fill="#000000" opacity="0.3" />
																					</g>
																				</svg>
																				<!--end::Svg Icon-->
																			</span>
																			<span class="text-muted font-weight-bold">{{cotizacion.CODIGO}}</span>
																		</div>
																	</div>
																</div>
																<!--end::Info-->
																
															</div>
															<!--end::Top-->
															<!--begin::Bottom-->
															<div class="pt-3 scroll" :id="cotizacion.ID">
																<!--begin::Text-->
																<p class="text-dark-75 font-size-lg font-weight-normal pt-5 mb-6">¡Hola! Estamos aquí para ayudarte con cualquier duda que tengas sobre la cotización que solicitaste. ¡No dudes en preguntarnos!</p>
																<!--end::Text-->
																<!--begin::Item-->
																<div class="d-flex pt-5" v-for="comentario in cotizacion.COMENTARIOS" v-if="cotizacion.COMENTARIOS.length > 0">
																	<!--begin::Symbol-->
																	<div class="symbol symbol-40 symbol-light-success mr-5 mt-1">
																		<span class="symbol-label">
																			<img src="assets/media/svg/avatars/009-boy-4.svg" class="h-75 align-self-end" alt="" />
																		</span>
																	</div>
																	<!--end::Symbol-->
																	<!--begin::Info-->
																	<div class="d-flex flex-column flex-row-fluid">
																		<!--begin::Info-->
																		<div class="d-flex align-items-center flex-wrap">
																			<a href="#" class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder pr-6">{{comentario.USUARIO}} -</a>
																			<span class="text-muted font-weight-normal flex-grow-1 font-size-sm"> - {{comentario.FECHA.split(" ")[1]}} -</span>
																			<span class="text-muted font-weight-normal font-size-sm"> - {{comentario.FECHA.split(" ")[0]}}</span>
																		</div>
																		<span class="text-dark-75 font-size-sm font-weight-normal pt-1">{{comentario.COMENTARIO}}</span>
																		<!--end::Info-->
																	</div>
																	<!--end::Info-->
																</div>
																<!--end::Item-->
																<!--begin::Item-->
																<!-- mostrar un mensaje de que no hay comentarios -->
																
																
															</div>
															<!--end::Bottom-->
															<!--begin::Separator-->
															<div class="separator separator-solid mt-9 mb-4"></div>
															<!--end::Separator-->
															<!--begin::Editor-->
															<form class="position-relative">
																<!-- agregar el boton a lado de un textarea -->
																<div class="textarea-container">
																	<textarea class="my-textarea form-control border-0 p-0 pr-10 resize-none " id="myTextarea" placeholder="Comentarios" v-model="comentario"rows="1" cols="50"></textarea>
																	<div id="button-container">
																		<a id="myButton" data-toggle="tooltip" title="Enviar" @click="enviarComentario(cotizacion.ID)">
																			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
																			<path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
																			</svg>
																		</a>
																	</div>
																</div>
																
															</form>
															<!--edit::Editor-->
														</div>
														<!--end::Body-->
													</div>
													<!--end::Forms Widget 11-->
												</div>
											</div>
										</div>
									</div>
								</div>
								<!--eof .col-sm-8 (main content)-->
							</div>
						</div>
						<div class="tab-pane in-tab fade" id="reportes">
							<div class="row">
								<div class="col-sm-12">
									<div class="table-responsive">
										<table class="table table-striped">
											<thead>
												<tr class="text-dark h6 text-center">
													<th>NOMBRE</th>
													<th>CLIENTE</th>
													<th>PARQUE</th>
													<th>SERVICIO</th>
													<!-- <th>ACCIONES</th> -->
												</tr>
											</thead>
											<tbody>
												<template v-if="proyectos_reparaciones.length > 0">
													<tr v-for="reporte in proyectos_reparaciones" class="text-dark">
														<td>
															<p style="margin-bottom: 0px;"> 
																<h6 style="margin-bottom: 0px;">
																	<a :href="'reparaciones_aerogenerador?proyecto='+reporte.ID" class="">
																		{{reporte.NOMBRE}}
																	</a>
																</h6>
															</p>
															<p class="text-dark " style="margin-bottom: 0px;"> 
																Enc:
																<span class="text-muted">
																	{{reporte.ENCARGADO_NOMBRE}}
																</span>
															</p>
														</td>
														<td>
															{{reporte.CLIENTE}}
														</td>
														<td>
															{{reporte.PARQUE}}
														</td>
														<td>
															<p class="text-dark" style="margin-bottom: 0px;"> 
																{{reporte.SERVICIO}}
															</p>
															<p class="text-dark " style="margin-bottom: 0px;"> 
																Fecha de inicio: 
																<span class="text-muted">
																	{{reporte.FECHA_INICIO}}
																</span>
															</p>
															<p class="text-dark" style="margin-bottom: 0px;">
																Fecha de fin: 
																<span class="text-muted">
																	{{reporte.FECHA_FIN}}
																</span>
															</p>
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
										<div v-if="proyectos_reparaciones.length > 0" class="col-12">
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
													<div class="mr-6 my-auto ml-3" style="width: 120px; margin-top: auto; margin-bottom: auto; margin-left: 0px; margin-right: 0px;">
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
						<div class="tab-pane in-tab fade" id="reportes2">
							<div class="row">
								<div class="col-md-4 col-sm-8 col-sm-offset-2 col-md-offset-0">
									<div class="bg_teaser light_teaser with_shadow with_corners text-center topmargin_25 hover_corners small_corners">
										<div class="bg_overlay"></div>
										<img src="images/teaser02.jpg" alt="">
										<div class="teaser_content">
											<div class="teaser text-center">
												<div class="teaser_icon grey size_big">
													<i class="flaticon-wind-turbine-for-ecological-energy"></i>
												</div>
												<h4 class="text-uppercase topmargin_25">Pala A-23</h4>
												<hr class="divider_2_40 bottommargin_25">
												<p class="darken-font-color">
													Mauris interdum mauris eget magna scelerisque pretium. Praesent sit amet ultricies tellus, vel tempor ante.
												</p>
												<a href="#" class="theme_button color1">Read More</a>
											</div>

										</div>
									</div>
								</div>
								<div class="col-md-4 col-sm-8 col-sm-offset-2 col-md-offset-0">
									<div class="bg_teaser light_teaser with_shadow with_corners text-center topmargin_25 hover_corners small_corners">
										<div class="bg_overlay"></div>
										<img src="images/teaser02.jpg" alt="">
										<div class="teaser_content">
											<div class="teaser text-center">
												<div class="teaser_icon grey size_big">
													<i class="flaticon-wind-turbine-for-ecological-energy"></i>
												</div>
												<h4 class="text-uppercase topmargin_25">Pala B-87</h4>
												<hr class="divider_2_40 bottommargin_25">
												<p class="darken-font-color">
													Mauris interdum mauris eget magna scelerisque pretium. Praesent sit amet ultricies tellus, vel tempor ante.
												</p>
												<a href="#" class="theme_button color1">Read More</a>
											</div>

										</div>
									</div>
								</div>
								<div class="col-md-4 col-sm-8 col-sm-offset-2 col-md-offset-0">
									<div class="bg_teaser light_teaser with_shadow with_corners text-center topmargin_25 hover_corners small_corners">
										<div class="bg_overlay"></div>
										<img src="images/teaser02.jpg" alt="">
										<div class="teaser_content">
											<div class="teaser text-center">
												<div class="teaser_icon grey size_big">
													<i class="flaticon-wind-turbine-for-ecological-energy"></i>
												</div>
												<h4 class="text-uppercase topmargin_25">Pala C-20</h4>
												<hr class="divider_2_40 bottommargin_25">
												<p class="darken-font-color">
													Mauris interdum mauris eget magna scelerisque pretium. Praesent sit amet ultricies tellus, vel tempor ante.
												</p>
												<a href="#" class="theme_button color1">Read More</a>
											</div>
											<hr class="light-divider full-content-divider bottommargin_10">

											<p class="item-meta fullwidth-meta greylinks">
												<a href="#">
													<i class="flaticon-social grey"></i>by Admin</a>
												<span class="date">
													<i class="flaticon-clock-1 grey"></i>
													<time datetime="2016-08-01T15:05:23+00:00" class="entry-date">
														18/08/2016
													</time>
												</span>
												<a href="#" class="pull-right item-comments">
													<i class="flaticon-communication grey"></i>
													<span class="comments-amount">12</span>
												</a>
											</p>

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>		
			</div>
		</div>					
	</section>
	<div class="modal fade bd-example-modal-lg" id="modal-imprimir-cotizacion" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="height: auto !important; background-color: rgba(0, 0, 0, .98) !important;">
		<div class="modal-dialog modal-lg bg-white">
			<div class="modal-content modal-lg">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-imprimir-cotizacion-label">
						Cotización pdf
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center" style="background-color: white;">
					<div id="reporte" v-html="reporte" style="background-color: white !important;"></div>
				</div>
				<div class="modal-footer">
					<button type="button" data-dismiss="modal" class="theme_button color1">
						Cerrar
					</button>	
					<button type="button" data-dismiss="modal" class="theme_button color1" @click="print_comprobante()">
						Imprimir
					</button>				
				</div>
			</div>
		</div>
	</div>
</div>
	
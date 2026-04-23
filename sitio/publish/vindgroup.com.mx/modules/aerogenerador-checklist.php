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
	/* .in{
		height: 420px ;
	}
	.in-tab{
		height:  100%;
	} */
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
	.embed-responsive-desing {
	position: relative;
	display: block;
	width: 100%;
	padding: 0;
	overflow: hidden;
	}

	.embed-responsive-desing::before {
	content: "";
	display: block;
	padding-top: 42.8571%; /* Relación de aspecto 21:9 (dividir la altura por el ancho y multiplicar por 100) */
	}

	.embed-responsive-desing > * {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	}

	.mb-1-desing {
	margin-bottom: 1rem;
	}

	.bg-table-gray{
		background-color: #ccc;
	}
</style>

<div id="vue-content" v-cloak>
	<section class="ls section_padding_top_110 section_padding_bottom_100">
		<div class="container">
			<div class="tab-content top-color-border" style="margin-bottom: 40px">
				<table class="table table-bordered black">
					<tr>
						<th style="font-weight: bold;" colspan="4" class="text-center">TABLA DE INFORMACIÓN</th>
					</tr>
					<tr>
						<th class="text-center bg-table-gray">Cliente:</th>
						<td class="text-center">{{ datos_proyecto.CLIENTE }}</td>
						<th class="text-center bg-table-gray">Empresa que realiza el servicio:</th>
						<td class="text-center">{{ datos_proyecto.CONTRATISTA }}</td>
					</tr>
					<tr>
						<th class="text-center bg-table-gray">Categoría del servicio:</th>
						<td class="text-center">{{ datos_proyecto.CATEGORIA}}</td>
						<th class="text-center bg-table-gray">Tipo de servicio:</th>
						<td class="text-center">{{ datos_proyecto.SERVICIO}}</td>
					</tr>
					<tr>
						<th class="text-center bg-table-gray">Descripción:</th>
						<td class="text-center"></td>
						<th class="text-center bg-table-gray">Fabricante/Método:</th>
						<td class="text-center">{{ datos_wtg.FABRICANTE }}</td>
					</tr>
					<tr>
						<th class="text-center bg-table-gray">Modelo:</th>
						<td class="text-center">{{ datos_wtg.NOMBRE }}</td>
						<th class="text-center bg-table-gray">Parque Eólico:</th>
						<td class="text-center">{{ datos_proyecto.PARQUE }}</td>
					</tr>
					<tr>
						<th class="text-center bg-table-gray">Identificación de aerogenerador:</th>
						<td class="text-center">{{ id_aerogenerador }}</td>
						<th class="text-center bg-table-gray">Modelo de Aerogenerador/Capacidad(MV)</th>
						<td class="text-center">{{ datos_wtg.NOMBRE }}</td>
					</tr>
					<tr>
						<th class="text-center bg-table-gray">Técnico acreditado:</th>
						<td class="text-center">{{ datos_proyecto.ENCARGADO_NOMBRE }}</td>
						<th class="text-center bg-table-gray">Altura de la torre:</th>
						<td class="text-center"></td>
					</tr>
				</table>
			</div>
			<div class="tab-content top-color-border">
				<div class="tab-pane fade in-tab active" id="tab4">
					<div class="row head-options" v-if='nO_OK === "No Ok"'>
						<ul class="nav nav-tabs" role="tablist">
							<li id="tabActivos" class="active">
								<a href="#tab6" role="tab" data-toggle="tab" @click="obtener_checklist( id_aerogenerador , 'todos' )">Todos</a>
							</li>
							<li id="tabCotizaciones">
								<a href="#tab6" role="tab" data-toggle="tab" @click="obtener_checklist( id_aerogenerador , 'contestadas' )">Contestados</a>
							</li>
                            <li id="tabCotizaciones">
								<a href="#tab6" role="tab" data-toggle="tab" @click="obtener_checklist( id_aerogenerador , 'faltantes' )">Faltantes</a>
							</li>
                            <li id="tabCotizaciones">
								<a href="#tab6" role="tab" data-toggle="tab" @click="obtener_checklist( id_aerogenerador , 'evidencia' )">Evidencia</a>
							</li>
						</ul>
						<button v-on:click="modal_reporte()">
							<i class="glyphicon glyphicon-download-alt"></i>
						</button>
						<!-- <a href="">
							<span aria-hidden="true">
								<i class="glyphicon glyphicon-download-alt"></i>
							</span>
						</a> -->
					</div>
					<div v-if="check_list_data.length == 0" class="row">
						<div class="col-8 text-center">
							<span class="text-center cornered-heading center-heading bottommargin_40  ">Sin actividades de Checklist</span>
						</div>
					</div>
					<div class="tab-content">
						<div class="tab-pane fade in-tab active" id="tab6">
							<div class="row justify-content-center" style="color:black;" v-if="check_list_data.length > 0 ">
								<div class="panel-group" id="accordion1">
									<div class="col-12" v-for="(proyecto, index) in check_list_data">
										<div class="panel panel-default">
											<div class="panel-heading">
												<h4 class="panel-title">
													<a data-toggle="collapse" data-parent="#accordion1" :href="'#collapse1'+index" class="collapsed ml-2">
														<i class="flaticon-windmill"></i>
														{{proyecto.NOMBRE}}
														<span >{{ index+1 }} - {{ proyecto.PREGUNTA }}</span>
														<span v-if="proyecto.APROBADA_VND !== null || proyecto.APROBADA_CLIENTE !== null" class="mr-9">
															<i v-show="proyecto.APROBADA_VND === 1" data-toggle="tooltip" title="Aprobada por equipo control de calida!" class="glyphicon glyphicon-check"></i>
															<i v-show="proyecto.APROBADA_CLIENTE === 1" data-toggle="tooltip" title="Aprobada por cliente!" class="glyphicon glyphicon-check"></i>
															<i v-show="proyecto.APROBADA_VND === 0" data-toggle="tooltip" data-theme="dark" title="Rechazada por equipo control de calida!" class="glyphicon glyphicon-check"></i>
															<i v-show="proyecto.APROBADA_CLIENTE === 0" data-toggle="tooltip" data-theme="dark" title="Rechazada por cliente!" class="glyphicon glyphicon-check"></i>
															<i v-show="proyecto.APROBADA_VND === 2" data-toggle="tooltip" data-theme="dark" title="Rechazada por equipo control de Coordinación!" class="glyphicon glyphicon-check"></i>
															<i v-show="proyecto.APROBADA_CLIENTE === 2" data-toggle="tooltip" data-theme="dark" title="Rechazada por cliente!" class="glyphicon glyphicon-check"></i>

														</span>
													</a>
                                            	</h4>
											</div>
											<div :id="'collapse1'+index" class="panel-collapse collapse">
												<div class="panel">
													<div class="panel-body">
														<article class="vertical-item content-with-meta post format-video">
															<!-- Inicio del Pintado de evidencias -->
															<div class="comentarios">
																<h5 class="text-dark font-weight-bold">Comentarios:</h5>
																<p>{{ proyecto.COMENTARIOS }}</p>
															</div>
															<div class="col-lg-12 my-2">
																<div class="gallery-content">
																	<div class="col-12 mb-8 d-flex justify-content-between">
																		<h5 class="text-dark font-weight-bold">Evidencias</h5>
																	</div>
																	<div class=""v-if="proyecto.FOTOS.length > 0">
																		<hr>
																		<h6>FOTOS:</h6>
																	</div>
																	<div class="fotos-gallery"style="margin: 0 auto">
																		<div v-for="foto in proyecto.FOTOS">
																			<a v-bind:href="repo + foto.EVIDENCIA"/ data-group="1" class="galleryItem" target="_blank">
																				<img v-bind:src="repo + foto.EVIDENCIA"/ class="img-gallery">
																			</a>
																		</div>
																	</div>
																	<div class="clear w-100"></div>
																	<div class="" v-if="proyecto.VIDEOS.length > 0">
																		<hr>
																		<h6>VIDEOS:</h6>
																	</div>
																	<div class="fotos-gallery">
																		<div style="margin: 0 auto" v-for="video in proyecto.VIDEOS">
																			<a v-bind:href="repo + video.EVIDENCIA"/ data-group="1" target="_blank">
																				<video width="300" controls>
																					<source :src="repo + video.EVIDENCIA" type="video/mp4">
																				</video>
																			</a>
																		</div>
																	</div>
																</div>
															</div>																		
															<!-- Fin del pintado de evidencias -->
														</article>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!--eof .col-sm-8 (main content)-->
							</div>
						</div>
					</div>
				</div>
			</div>
        </div>
	</section>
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
<style>
	.gallery-content {
		margin: 0;
	}
	.fotos-gallery{
		display: flex;
		width: 100%;
		height: auto;
		align-items: center;
		justify-content: space-around;
		flex-wrap: wrap;
	}
	.img-gallery{
		border: 1px solid #ccc;
		padding: 2px;
		width: 300px;
		border-radius: 3px;
	}
	.comentarios{
		padding: 10px;
		border-radius: 5px;
		box-shadow: rgba(0, 0, 0, 0.02) 0px 1px 3px 0px, rgba(27, 31, 35, 0.15) 0px 0px 0px 1px;
	}
	.head-options{
		display: flex;
		justify-content: flex-start;
		align-items: center; 
	}
	.head-options > ul{
		margin-left: 14px
	}
	.head-options > button{
		margin-left: 40px;
	}
	@font-face {
		font-family: 'ArialNarrow-nuevo';
		src: url('./assets/fonts/ArialNarrow-nuevo.ttf');
		}
.reporte-semanal{
    display: flex;
    flex-direction: column;
    margin: 0 auto;
    background-color: white;
    font-family: 'ArialNarrow-nuevo';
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

</style>
	
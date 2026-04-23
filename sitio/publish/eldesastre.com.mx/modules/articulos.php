<?php
$id_articulo = $_REQUEST["id"];
//echo $id_articulo; 
$opts_get_info = [
	"http" => [
		"method" => "GET",
		"header" => 
		"token: ".$token." \r\n",                         
	]
];    
$context_info = stream_context_create($opts_get_info);
$get_data = file_get_contents($global_apiserver.'/public/blog/articulo/?articulo='.$id_articulo, false, $context_info);
$articulo = json_decode($get_data,true)["data"];
	//var_dump($articulo); 	
   	//echo $get_data;  
$get_data = file_get_contents($global_apiserver.'/public/blog/articulo/secciones/?articulo='.$id_articulo, false, $context_info);
$SECCIONES_ARTICULO = json_decode($get_data)->data;	
?>
<style>
	body{
	background-color: <?php echo $SECCIONES["BLOG"]["fondo-color"][0]; ?>;
	background-size: 100%;
	margin:0;
	padding:0;
	}
	.txt-color *{
		color: <?php echo $SECCIONES["BLOG"]["color-txt"][0]; ?>!important;
	}
	::placeholder{
		color: <?php echo $SECCIONES["BLOG"]["color-txt"][0]; ?>;
	}
</style>

<!doctype html>
<!--<div class="slider-area brown__nav slider--15 slide__activation slide__arrow01 owl-carousel owl-theme">	
	Start Single Slide -->
	<!--<div class="slide animation__style10 bg-image--3 fullscreen align__center--left"  style="background-image: url(/assets/images/blog/blog-3/3.jpg);">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="slider__content">
						<div class="contentbox">
							<h2> <span>ARTÍCULO DE BLOG</span></h2>								
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	End Single Slide -->
	<!-- </div>-->
	<!-- End Slider area -->


		<!-- Start Bradcaump area -->
		<div class="ht__bradcaump__area bg-image" 
		style="background-image: url(<?php echo $global_public_repo.'/'.$articulo["IMAGEN"];?>)">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="bradcaump__inner text-center">
							<h2 class="bradcaump-title"></h2>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Bradcaump area -->
<div class="txt-color">
	<div class="page-blog-details section-padding--lg ">
				<div class="container">
					<div class="row">
						<div class="col-lg-9 col-12">
							<div class="blog-details content">
								<article class="blog-post-details">
									<!--<div class="post-thumbnail">
										<?php
										echo '<img img src="'.$global_public_repo.'/'.$articulo["IMAGEN"].'" alt="Imagen articulo" alt="blog images" style="max-width: 100%;">';?>
									</div>-->

									<div class="post_wrapper" id="body-articulo">
										<div class="post_header">
											<h2><?php echo $articulo["TITULO_ARTICULO"]; ?></h2><br>
											<span><?php echo $articulo["RESUMEN"]; ?></span>
											<div class="blog-date-categori">
												<ul>
													<li><?php echo $articulo["FECHA_PUBLICACION"]; ?></li>
													<li><a href="<?php echo $ref_rel.'resultados&b='.$articulo["AUTOR_ARTICULO"]?>" title="Posts by boighor" rel="author"><?php echo $articulo["AUTOR_ARTICULO"]; ?></a></li>
													<br>
													<!-- <li><a href="javascript:generar_pdf()">Descargar artículo</a></li> -->
												</ul>
											</div>
										</div>
									<div class="post_content">
										<p> 
											<?php
											if($SECCIONES_ARTICULO){
												for($i=0; $i < count($SECCIONES_ARTICULO); $i++){
													if($SECCIONES_ARTICULO[$i]->TIPO=="texto"){	
														if ($i==0) {
															echo'<div class="row"> ';
															echo'<div class="col-md-12"> ';
															echo''.$SECCIONES_ARTICULO[$i]->VALUE.' ';
															echo'</div> ';
															echo'</div>';	
														} else {
															echo'<div class="row"> ';
															echo'<div class="col-md-12" style="margin-top:25px;"> ';
															echo''.$SECCIONES_ARTICULO[$i]->VALUE.'';
															echo'</div> ';
															echo'</div>';
														}
													} 
													else if ($SECCIONES_ARTICULO[$i]->TIPO=="imagen") {
														echo'<div class="row" style="margin-top:25px; align-content: center;"> ';
														echo'	<div class="col-md-12 text-center"> ';
														if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link != ""){ 
															echo '<a href="'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link.'" target="_blank">'; 
														}
														echo '		<figure>';
														echo '  		<img  alt="'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->alt.'" srcset="'.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen.' 2000w';
														if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_medium) {
															echo ', '.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_medium.' 1000w';
														}
														if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_small) {
															echo ', '.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_small.' 300w';
														} 
														echo '"   class="img-articulo">';
														echo '  		<figcaption>'.json_decode($SECCIONES_ARTICULO[$i]->VALUE)->texto.'</figcaption>';
														echo '		</figure>';
														if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link != ""){ 
															echo '</a>'; 
														}
														echo '	</div> ';
														echo '</div>';
													}
													else if ($SECCIONES_ARTICULO[$i]->TIPO=="youtube") {
														echo'<div class="row" style="margin-top:25px;"> ';
														echo'<div class="col-md-12"> ';
														if (getClientType() == "DESKTOP") {
															echo' <iframe width="100%" height="400" src="' . str_replace("/watch?v=","/embed/", $SECCIONES_ARTICULO[$i]->VALUE) . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> ';
														}
														else {
															echo' <iframe width="100%" height="auto" src="' . str_replace("/watch?v=","/embed/", $SECCIONES_ARTICULO[$i]->VALUE) . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> ';
														}
														
														echo'</div> ';
														echo'</div>';
													}
													else if ($SECCIONES_ARTICULO[$i]->TIPO=="anuncio") {
														$get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad);
														$poster_articulo = json_decode($get_publicidad_poster)->data;
														$get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad);
														$poster_mobile_articulo = json_decode($get_publicidad_mobile)->data;

														if($poster_articulo != null){
															echo '<aside class="widget add-widget text-center dead-300" id="publicidad-banner">';
															echo '	<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">';
															echo '		<a href="" ng-click="redireccionar(\''. $poster_articulo->LINK .'\', \'' . $poster_articulo->ID . '\');">';
															echo '			<img src="'.$global_public_repo . '/' . $poster_articulo->IMAGEN .'" alt="" class="publicidad-movil" style="width: 104%;">';
															echo '		</a>';
															echo '	</div>';
															echo '</aside>';


															echo '<aside class="widget add-widget text-center publicidad-mobile">';
															echo '	<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">';
															echo '		<a href="" ng-click="redireccionar(\''. $poster_mobile_articulo->LINK .'\', \'' . $poster_mobile_articulo->ID . '\');">';
															echo '			<img src="'.$global_public_repo . '/' . $poster_mobile_articulo->IMAGEN .'" alt="">';
															echo '		</a>';
															echo '	</div>';
															echo '</aside>';

														} else {
															echo'<aside class="widget add-widget text-center" id="publicidad-banner">	
															<div class="add-image" style="margin-top: 3em;margin-bottom: 3em">
															<a href="#"><img src="assets/images/add-image.jpg" alt="" style="width: 100%;max-height: 14em;max-width: 250em;height: 130px;"></a>
															</div>
															</aside>';	
														}
													}
												}											
												
												$cadena = $articulo["ETIQUETAS"];
												$separador = ",";
												$cadseparada = explode($separador, $cadena);				
												echo'<div class="d-flex justify-content-center align-items-center" style="display:flex; margin-top:25px;">
														<div class="col-md-12" style="margin-right:auto; margin-left: auto; padding: 0px; text-align: center;">';
															foreach ($cadseparada as $valor) {
																echo'<button class="btn btn-gris btn-sm" ng-repeat="e in etiquetas" style="margin: 5px;">
																	<a style="color:#484747; font-size: 16px;" href="'.$ref_rel.'resultados&b='.$valor.'"><strong>'.$valor.'</strong></a>
																</button>';}
														echo'</div>
													</div>';											
												}
												?>
										</p>
									</div>
								</div>
							</article>
						</div>
					</div>
					<div class="col-lg-3 col-12 md-mt-40 sm-mt-40">
							<div class="wn__sidebar">
								<!-- Start Single Widget -->
								<aside class="widget search_widget">
										<h3 class="widget-title">BUSCAR</h3>	
										<form>
											<div class="form-input">
												<input type="text" placeholder="Buscando..." id="busqueda">
												<button type="button" onclick="redireccionar()">
														<i class="fa fa-search"></i>		
												</button>
											</div>
										</form>
										<script>
											const redireccionar = () => {
												let busqueda = document.getElementById('busqueda').value;
												window.location.assign("<?php echo $ref_rel.'resultados&b='?>"+busqueda); 
											}
											document.getElementById('busqueda').addEventListener("keyup", function(event) {
												if (event.key === "Enter") {
													redireccionar();
												}
												});
										</script>
									</aside>
								<!-- End Single Widget -->
								<!-- Start Single Widget -->
								<aside class="widget recent_widget">
									<h3 class="widget-title">Últimos artículos</h3>
									<div class="recent-posts">
										<ul>
										<?php
												foreach ($articulos_destacados as $key => $value) {
													?>
											<li>
												<div class="post-wrapper d-flex">
													<div class="thumb">
														<a href="<?php echo $ref_rel.'articulo/'.$value["PERMALINK"]; ?>"> <?php echo '<img src="'.$global_public_repo.'/'.$value["IMAGEN"].'" alt="Imagen articulo">'; ?> </a>
													</div>
													<div class="content">
														<h4><a href="<?php echo $ref_rel.'articulo/'.$value["PERMALINK"]; ?>"> <?php echo $value["TITULO_ARTICULO"] ?></a></h4>
														<p> <?php echo $value["FECHA_PUBLICACION"] ?> </p>
													</div>
												</div>
											</li>
										<?php }	?>
										</ul>
									</div>
								</aside>
								<!-- End Single Widget -->
								<!-- Start Single Widget -->
								<!--<aside class="widget comment_widget">
									<h3 class="widget-title">Comentarios</h3>
									<ul>
										<li>
											<div class="post-wrapper">
												<div class="thumb">
													<img src="images/blog/comment/1.jpeg" alt="Comment images">
												</div>
												<div class="content">
													<p>demo says:</p>
													<a href="#">Quisque semper nunc vitae...</a>
												</div>
											</div>
										</li>
										<li>
											<div class="post-wrapper">
												<div class="thumb">
													<img src="images/blog/comment/1.jpeg" alt="Comment images">
												</div>
												<div class="content">
													<p>Admin says:</p>
													<a href="#">Curabitur aliquet pulvinar...</a>
												</div>
											</div>
										</li>
										<li>
											<div class="post-wrapper">
												<div class="thumb">
													<img src="images/blog/comment/1.jpeg" alt="Comment images">
												</div>
												<div class="content">
													<p>Irin says:</p>
													<a href="#">Quisque semper nunc vitae...</a>
												</div>
											</div>
										</li>
										<li>
											<div class="post-wrapper">
												<div class="thumb">
													<img src="images/blog/comment/1.jpeg" alt="Comment images">
												</div>
												<div class="content">
													<p>Boighor says:</p>
													<a href="#">Quisque semper nunc vitae...</a>
												</div>
											</div>
										</li>
										<li>
											<div class="post-wrapper">
												<div class="thumb">
													<img src="images/blog/comment/1.jpeg" alt="Comment images">
												</div>
												<div class="content">
													<p>demo says:</p>
													<a href="#">Quisque semper nunc vitae...</a>
												</div>
											</div>
										</li>
									</ul>
								</aside>-->
								<!-- End Single Widget -->
								<!-- Start Single Widget -->	

								<aside class="widget category_widget">
									<h3 class="widget-title">Secciones</h3>
									<ul>
										<?php
												$opts_get_info = [
												"http" => [
													"method" => "GET",
													"header" => 
														"token: ".$token." \r\n"
												]
											];
											$context_info = stream_context_create($opts_get_info);
											$get_data = file_get_contents($global_apiserver.'/public/blog/articulos/categorias/', false, $context_info);
											$articulos = json_decode($get_data,true)["data"]; 	
																										
											foreach ($articulos as $keycat => $valuecat) {	
											echo '<li><a href="'.$ref_rel.'resultados&b='.$valuecat["CATEGORIA"].'">'.$valuecat["CATEGORIA"].'</a></li>';
											}
										?>
									</ul>
								</aside>
								<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.2.61/jspdf.min.js"></script>
								<script>
										function generar_pdf() {  
											var pdf = new jsPDF('p', 'pt', 'letter');

											source = $('#imprimirArticulo')[0];

											specialElementHandlers = {
												'#bypassme': function (element, renderer) {
													return true
												}
											};
											margins = {
												top: 30,
												bottom: 60,
												left: 40,
												width: 522
											};
											pdf.fromHTML(
												source, 
												margins.left, 
												margins.top, { 
													'width': margins.width,
													'elementHandlers': specialElementHandlers
												},

												function (dispose) {
													pdf.save('Articulo.pdf');
												}, margins);
										};
								</script>
								<!-- <script>
									function generar_pdf () {
										
										let personas = ['Hola', 'pipiolos']; 

										//Uso de la libreria jsPDF
										const doc = new jsPDF({
										orientation: "portrait",
										unit: "in",
										format: "letter"
									});

										//Información articulo
									let titulo ='<?php echo $articulo["TITULO_ARTICULO"]; ?>';
									let autor ='escrito por: <?php echo $articulo["AUTOR_ARTICULO"]; ?>';
									let resumen='<?php echo $articulo["RESUMEN"]; ?>';
									let secciones = <?php echo json_encode($secciones_pdf);?>;

									doc.setFontSize(16).setFontType('bold').text(titulo, 0.5, 0.5);
									doc.setFontSize(14).setFontType('italic').text(autor, 0.5, 0.8);
									doc.setLineWidth(0.01).line(0.5, 0.9, 8.0, 0.9);

									doc.setFontSize(12).setFontType('bold').text("Resumen:", 0.5, 1.2);

									doc
									.setFontSize(12)
									.setFontType('normal')
									.text(resumen, 0.5, 1.4, {align: 'justify',lineHeightFactor: 1.5, maxWidth:7.5, autoencode:false, noBOM:true, isInputVisual:true});
									
									doc.setFontSize(12).setFontType('bold').text("Secciones:", 0.5, 3.8);

									doc
									.setFontSize(12)
									.setFontType('normal')
									.text(secciones, 0.5, 4, {align: 'justify', lineHeightFactor: 1.5, maxWidth:7.5, autoencode:false, noBOM:true, 
										isInputVisual:true});

									doc.save("archivo.pdf");

									}
								
								</script>		 -->					
								<!-- End Single Widget -->
								<!-- Start Single Widget -->
								<!-- <aside class="widget archives_widget">
									<h3 class="widget-title">Archivos</h3>
									<ul>
										<li><a href="#">Marzo 2015</a></li>
										<li><a href="#">Diciembre 2014</a></li>
										<li><a href="#">Noviembre 2014</a></li>
										<li><a href="#">Septiembre 2014</a></li>
										<li><a href="#">Agosto 2014</a></li>
									</ul>
								</aside>-->

								<!-- End Single Widget -->
							</div>
					</div>
				</div>
			</div>
		</div>

			<!--Seccion para poder imprimir el pdf del articulo-->
			<section style="display: none;">
				<div id="imprimirArticulo">
						<h1><?php echo $articulo["TITULO_ARTICULO"]; ?></h1>
						<br>
						<div class="blog-date-categori">
							<ul>
								<li><?php echo $articulo["FECHA_PUBLICACION"]; ?></li>
								<li><a href="#"><?php echo $articulo["AUTOR_ARTICULO"]; ?></a></li>
							</ul>
						</div>
						<br>
						<p><?php echo $articulo["RESUMEN"]; ?></p>
						<br>

					<div class="post_content mt-3">
						<br>
							<p> 
								<?php
									if($SECCIONES_ARTICULO){
										for($i=0; $i < count($SECCIONES_ARTICULO); $i++){
											if($SECCIONES_ARTICULO[$i]->TIPO=="texto"){	
												if ($i==0) {
													echo''.$SECCIONES_ARTICULO[$i]->VALUE.' ';
												} else {
													echo''.$SECCIONES_ARTICULO[$i]->VALUE.'';
												}
											} 
										}											
										
									$cadena = $articulo["ETIQUETAS"];
									$separador = ",";
									$cadseparada = explode($separador, $cadena);				
									echo'<div class="d-flex justify-content-center align-items-center" style="display:flex; margin-top:25px;">
											<div class="col-md-12" style="margin-right:auto; margin-left: auto; padding: 0px; text-align: center;">';
												foreach ($cadseparada as $valor) {
													echo'<button class="btn btn-gris btn-sm" ng-repeat="e in etiquetas" style="margin: 5px;">
														<a style="color:#484747; font-size: 16px;" href="#"><strong>'.$valor.'</strong></a>
													</button>';}
											echo'</div>
										</div>';											
									}
								?>
							</p>
						</div>
				</div>
				<br>
				<p><?php echo $articulo["RESUMEN"]; ?></p>
				<br>
				<div class="post_content mt-3">
					<br>
					<p> 
					<?php
						if($SECCIONES_ARTICULO){
							for($i=0; $i < count($SECCIONES_ARTICULO); $i++){
								if($SECCIONES_ARTICULO[$i]->TIPO=="texto"){	
									if ($i==0) {
										echo''.$SECCIONES_ARTICULO[$i]->VALUE.' ';
									} else {
										echo''.$SECCIONES_ARTICULO[$i]->VALUE.'';
									}
								} 
							}											
							$cadena = $articulo["ETIQUETAS"];
							$separador = ",";
							$cadseparada = explode($separador, $cadena);				
							echo'<div class="d-flex justify-content-center align-items-center" style="display:flex; margin-top:25px;">
							<div class="col-md-12" style="margin-right:auto; margin-left: auto; padding: 0px; text-align: center;">';
							foreach ($cadseparada as $valor) {
								echo'<button class="btn btn-gris btn-sm" ng-repeat="e in etiquetas" style="margin: 5px;">
								<a style="color:#484747; font-size: 16px;" href="#"><strong>'.$valor.'</strong></a>
								</button>';}
								echo'</div>
								</div>';											
							}
					?>
					</p>
				</div>
			</div>
		</section>
	</div>
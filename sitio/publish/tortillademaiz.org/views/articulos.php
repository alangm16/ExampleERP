<script type="text/javascript">
	<?php
	$id_articulo = $_REQUEST["id"];

	echo "var id_articulo = '" . $id_articulo . "'; ";

	?>
</script>


<div class="container-fluid" id='articulo' ng-controller="ver_articulo" ng-init="init();" ng-cloak>
	<div class="row">
		<div class="col-sm-9 col-md-9 height_div">
			<article class="single-blog" id="HTMLtoPDF" style="margin-right: 0px">
				<?php if ($id_articulo != null) : ?>
					<div class="post-thumb" style=" margin-left: 0px;">
						<h1 class="text-uppercase titulo p-titulo" style="margin-top: 8px;margin-bottom: 15px;">
							<?php echo $ARTICULO->TITULO_ARTICULO; ?>
						</h1>
						<a style="color: #777; font-size: 15px;">Escrito por: <?php echo $ARTICULO->AUTOR_ARTICULO; ?></a>
						<br>
						<a style="color: #777; font-size: 13px;"><?php echo $fecha_con_formato = str_replace('/', '-', date("d/m/Y", strtotime($ARTICULO->FECHA_CREACION))); ?></a>
						<br><br>
						<h2 style="font-family: Calibri, sans-serif; font-size: 15pt;"><?php echo $ARTICULO->RESUMEN; ?></h2>
					</div>
					<div class="post-content" style="padding-left: 0px; padding-top: 10px;">
						<div class="entry-header text-center" style="margin-bottom: 30px;">
							<?php
							if ($ARTICULO->LINK_IMAGEN != "") {
								echo '<a href="' . $ARTICULO->LINK_IMAGEN . '" target="_blank">';
							}
							echo '		<figure>';
							echo '  		<img  srcset="' . $global_public_repo . '/' . $ARTICULO->IMAGEN . ' 2000w';

							if ($ARTICULO->IMAGEN_M) {
								echo ', ' . $global_public_repo . '/' . $ARTICULO->IMAGEN_M . ' 1000w';
							}
							if ($ARTICULO->IMAGEN_S) {
								echo ', ' . $global_public_repo . '/' . $ARTICULO->IMAGEN_S . ' 300w';
							}
							echo '"  			sizes="(max-width: 600px) 300px, (max-width: 1100px) 1000px, 2000px';
							echo '"				src="' . $global_public_repo . '/' . $ARTICULO->IMAGEN . '" loading="lazy';
							echo '"				class="img-articulo">';
							echo '  				<figcaption>' . $ARTICULO->CAPTION_IMAGEN . '</figcaption>';
							echo '		</figure>';

							if ($ARTICULO->LINK_IMAGEN != "") {
								echo '</a>';
							}
							?>
						</div>
						<div class="entry-content" style="text-align: justify;">
							<p>
								<?php
								if ($SECCIONES_ARTICULO) {
									for ($i = 0; $i < count($SECCIONES_ARTICULO); $i++) {
										if ($SECCIONES_ARTICULO[$i]->TIPO == "texto") {
											if ($i == 0) {
												echo '<div class="row"> ';
												echo '<div class="col-md-12"> ';
												echo '' . $SECCIONES_ARTICULO[$i]->VALUE . ' ';
												echo '</div> ';
												echo '</div>';
											} else {
												echo '<div class="row"> ';
												echo '<div class="col-md-12" style="margin-top:25px;"> ';
												echo '' . $SECCIONES_ARTICULO[$i]->VALUE . '';
												echo '</div> ';
												echo '</div>';
											}
										} else if ($SECCIONES_ARTICULO[$i]->TIPO == "imagen") {
											echo '<div class="row"> ';
											echo '	<div class="col-md-12 text-center"> ';
											if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link != "") {
												echo '<a href="' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link . '" target="_blank">';
											}
											echo '		<figure>';
											echo '  		<img  alt="' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->alt . '" srcset="' . $global_public_repo . '/' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen . ' 2000w';
											if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_medium) {
												echo ', ' . $global_public_repo . '/' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_medium . ' 1000w';
											}
											if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_small) {
												echo ', ' . $global_public_repo . '/' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen_small . ' 300w';
											}
											echo '"  sizes="(max-width: 400px) 300px, (max-width: 1200px) 1000px, 2000px';
											echo '"  src="' . $global_public_repo . '/' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->imagen . ' loading="lazy';
											echo '" class="img-articulo">';
											if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->texto == json_decode($SECCIONES_ARTICULO[$i]->VALUE)->alt) {
												echo '  		<figcaption>' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->texto . '</figcaption>';
											} else {
												echo '<figcaption>' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->texto . '</figcaption>';
												echo '<figcaption>' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->alt . '</figcaption>';
											}
											echo '  		<figcaption>' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link . '</figcaption>';
											echo '  		<figcaption>' . json_decode($SECCIONES_ARTICULO[$i]->VALUE)->autor . '</figcaption>';
											echo '		</figure>';
											if (json_decode($SECCIONES_ARTICULO[$i]->VALUE)->link != "") {
												echo '</a>';
											}
											echo '	</div> ';
											echo '</div>';
										} else if ($SECCIONES_ARTICULO[$i]->TIPO == "youtube") {
											echo '<div class="row"> ';
											echo '<div class="col-md-12"> ';
											echo ' <iframe width="100%" height="400" style="max-height: 50vw" src="' . str_replace("/watch?v=", "/embed/", $SECCIONES_ARTICULO[$i]->VALUE) . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> ';
											echo '</div> ';
											echo '</div>';
										} else if ($SECCIONES_ARTICULO[$i]->TIPO == "anuncio") {
											$get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad);
											$poster_articulo = json_decode($get_publicidad_poster)->data;
											$get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad);
											$poster_mobile_articulo = json_decode($get_publicidad_mobile)->data;

											if ($poster_articulo != null) {
												echo '<aside class="widget add-widget text-center dead-300" id="publicidad-banner">';
												echo '	<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">';
												echo '		<a href="" ng-click="redireccionar(\'' . $poster_articulo->LINK . '\', \'' . $poster_articulo->ID . '\');">';
												echo '			<img src="' . $global_public_repo . '/' . $poster_articulo->IMAGEN . '" loading="lazy" alt="" class="publicidad-movil" style="width: 104%;">';
												echo '		</a>';
												echo '	</div>';
												echo '</aside>';


												echo '<aside class="widget add-widget text-center publicidad-mobile">';
												echo '	<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">';
												echo '		<a href="" ng-click="redireccionar(\'' . $poster_mobile_articulo->LINK . '\', \'' . $poster_mobile_articulo->ID . '\');">';
												echo '			<img src="' . $global_public_repo . '/' . $poster_mobile_articulo->IMAGEN . '" loading="lazy" alt="">';
												echo '		</a>';
												echo '	</div>';
												echo '</aside>';
											} else {
												echo '<aside class="widget add-widget text-center" id="publicidad-banner">	
												<div class="add-image" style="margin-top: 3em;margin-bottom: 3em">
												<a href="#"><img src="assets/images/add-image.jpg" loading="lazy" alt="" style="width: 100%;max-height: 14em;max-width: 250em;height: 130px;"></a>
												</div>
												</aside>';
											}
										}
									}
									echo '<div class="post-meta" style="display:flex;">
											<div class="col-md-12" style="margin-right:auto; margin-left: auto; padding: 0px; text-align: center;">
													<button class="btn btn-gris btn-sm" ng-repeat="e in etiquetas" style="margin: 5px;">
														<a style="color:#484747; font-size: 16px;" href="' . $ref_rel . '?view=resultados&b={{e}}"><strong>{{e}}</strong></a>
													</button>
											</div>
										</div>';
								}
								?>
							</p>
						</div>
						<?php
						/*echo
								'<button class="btn btn-gris btn-lg"  style="margin: 5px; margin-left:46%">
									<a font-size: 16px;" href="../views/pdf.php?id='.$id_articulo.'" ><strong>PDF</strong></a>
								</button>';
								*/

						?>
						<div>

						</div>



						<div class="">
							<div style="display: flex; align-items: center; justify-content:center; ">
								<a href="../views/pdf.php?id=<?php echo $id_articulo; ?>" style="
									display:flex;
									flex-direction: column;
									align-items: center;
									justify-content: center;
									color: #535353;
									font-family: 'Calibri';
									font-style: normal;
									font-weight: 400;
									font-size: 20px;
									line-height: 39px;
									text-align: center; 
									">
									<img src="../assets/images/icon_download.png" alt="" width="35px">
									Descarga este articulo en PDF</a>
							</div>
						</div>
						<div class="post-meta col-md-12 col-sm-12" style="padding: 0px; border-top: solid 0px; display: flex; margin-bottom: 30px;">
							<div class="col-md-8 col-sm-12" style="padding: 0px;margin-left: auto; margin-right: auto;">
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<p style="margin-top: 20px;">Comparte</p>
								</div>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a class="btn" href="https://www.facebook.com/sharer.php?u=<?php echo urlencode('https://' . $_SERVER[HTTP_HOST] . $_SERVER[REQUEST_URI]); ?>" target="_blank"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/facebook-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a href='mailto:?subject=Artículo: <?php echo $ARTICULO->TITULO_ARTICULO; ?>&body=<?php echo $ARTICULO->RESUMEN . '<br><br>' . urlencode('https://' . $_SERVER[HTTP_HOST] . $_SERVER[REQUEST_URI]); ?>' class="btn"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/gmail-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a class="btn" href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://' . $_SERVER[HTTP_HOST] . $_SERVER[REQUEST_URI]); ?>" target="_blank"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/twitter-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
								<?php
								$actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
								$whatsapp_link = urlencode($actual_link);
								?>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a href="whatsapp://send?text=<?php echo $whatsapp_link; ?>" data-action='share/whatsapp/share' class="btn"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/whatsapp-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a href="fb-messenger://share?link=<?php echo $whatsapp_link; ?>" data-action='share/whatsapp/share' class="btn"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/messenger-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
							</div>

						</div>
						<br>
						<div class="col-md-12 tablet-dona" style="background: #dedede; padding: 1px 15px 15px 15px; margin: 15px; ">
							<p style="font-size: 16px; margin-top:15px">Somos una institución sin fines de lucro, apóyanos con un donativo que nos permita continuar investigando y generando contenidos especializados en maíz</p>
							<div style="text-align:center; ">
								<a href="../dona?ref=dona_aqui" class="btn-dona-rosa" id="lista_pag_titulo">DONA AQUÍ</a>
							</div>
						</div>
						<div class="col-md-12" style="background: #dedede; padding: 1px 15px 15px 15px; margin: 15px;">
							<form style="margin-bottom: 50px; margin-top: 25px;" class="ng-pristine ng-invalid ng-invalid-required ng-valid-email">
								<p style="font-size: 16px;">Si te interesa recibir actualizaciones sobre nuestro contenido o información sobre nuestro trabajo, déjanos tus datos y compártenos tus áreas de interés:</p>

								<!--<div class="col-md-12" style="margin-bottom: 15px; margin-bottom: 15px; padding: 5px 60px;">
									<input placeholder="Nombre" type="text" class="form-control ng-pristine ng-untouched ng-empty ng-invalid ng-invalid-required" id="name" name="name" ng-model="obj_suscriptor.NOMBRE" required="" style="border-radius: 18px;">
								</div>
								-->
								<div class="col-md-12" style="margin-bottom: 15px;">
									<input placeholder="Nombre" type="text" class="form-control ng-pristine ng-untouched ng-empty ng-invalid ng-invalid-required" id="name" name="name" ng-model="obj_suscriptor.NOMBRE" required="" style="border-radius: 18px;">
								</div>
								<div class="col-md-12" style="margin-bottom: 15px;">
									<input placeholder="Email" type="email" class="form-control ng-pristine ng-untouched ng-empty ng-valid-email ng-invalid ng-invalid-required" id="email" name="email" ng-model="obj_suscriptor.EMAIL" required="" style="border-radius: 18px; margin-bottom: 0px; padding-right: 5px;">
								</div>
								<p style="font-size: 16px;">Áreas de interés:</p>

								<div class="col-sm-3 checkbox-suscripcion">
									<input type="checkbox" name="areas[]" value="cocina"> Cocina
								</div>
								<div class="col-sm-3 checkbox-suscripcion">
									<input type="checkbox" name="areas[]" value="agricultura"> Agricultura
								</div>
								<div class="col-sm-3 checkbox-suscripcion">
									<input type="checkbox" name="areas[]" value="cultura"> Cultura
								</div>
								<div class="col-sm-3 checkbox-suscripcion">
									<input type="checkbox" name="areas[]" value="emprendimiento"> Emprendimiento
								</div>
								<p><br></p>
								<div class="col-md-12" style="padding: 0px;">
									<button type="button" class="btn-contacto-enviar rosa" ng-click="btn_suscribir();">Suscríbete</button>
								</div>
							</form>
						</div>
						<!-- <div style="margin-left: 12px">
							<button class="btn btn-danger" role="button" onclick="HTMLtoPDF()" style="width: 12em; height: 50px; border-radius: 20px; font-size: 22px; font-weight: bold; margin-bottom: 30px;">Descargar en PDF</button>
						</div> -->
						<div class="fb-comments" data-width="100%" data-href="<?php echo 'https://' . $_SERVER[HTTP_HOST] . $_SERVER[REQUEST_URI]; ?>" data-numposts="50" data-width=""></div>

					</div>
				<?php endif; ?>
			</article>
		</div>
	</div>
</div>


<script type="text/javascript">
	$(window).load(function() {
		$("#sidebar_special").css("margin-bottom", $("body").height() - $(".height_div").height() + 10);
		if ($(window).width() > 768) {
			$("#sidebar_special").show();
		}
	});
</script>
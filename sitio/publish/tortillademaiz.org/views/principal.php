<?php
$opts_get_publicidad = [
	"http" => [
		"method" => "GET",
		"header" =>
		"token: " . $token . " \r\n"
	]
];
$context_publicidad = stream_context_create($opts_get_publicidad);

$INICIO = $SECCIONES["INICIO"];
$articulos_principales = $INICIO["articulo-principal"];
//var_dump($PROYECTOS);
?>
<div ng-controller="principal_controller" ng-init="init();">
	<div class="magazine-content" id="articulos-principales">
		<div class="container-fluid">
			<?php
			$articulo1 = $ARTICULOS->{$articulos_principales[0]};
			$articulo2 = $ARTICULOS->{$articulos_principales[1]};
			$articulo3 = $ARTICULOS->{$articulos_principales[2]};
			$articulo4 = $ARTICULOS->{$articulos_principales[3]};
			$articulo5 = $ARTICULOS->{$articulos_principales[4]};
			// var_dump($articulo1->TITULO_ARTICULO_ARTICULO);
			echo '<div class="col-md-5 col-sm-5 col-xs-12 col-principal movil">';
			echo '<div class="post feature-post post-big" style="">';
			echo '<div class="entry-thumbnail">';
			//						echo'<a href="'.$ref_rel.'articulo/'.$articulo1->PERMALINK.'"><img class="img-responsive imagen-principal-1" src="'.$global_public_repo.'/'.$articulo1->IMAGEN.'" alt=""></a>';
			echo '<a href="' . $ref_rel . '' . $articulo1->CATEGORIA . '/' . $articulo1->PERMALINK . '"><img class="img-responsive imagen-principal-1" src="' . $global_public_repo . '/' . $articulo1->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo1->CATEGORIA . '/' . $articulo1->PERMALINK . '">' . $articulo1->TITULO_ARTICULO . ' </a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '<div class="post feature-post post-big" style="">';
			echo '<div class="entry-thumbnail">';
			echo '<a href="' . $ref_rel . '' . $articulo2->CATEGORIA . '/' . $articulo2->PERMALINK . '"><img class="img-responsive imagen-principal-1" src="' . $global_public_repo . '/' . $articulo2->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo2->CATEGORIA . '/' . $articulo2->PERMALINK . '">' . $articulo2->TITULO_ARTICULO . ' </a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '<div class="post feature-post post-big" style="">';
			echo '<div class="entry-thumbnail">';
			echo '<a href="' . $ref_rel . '' . $articulo3->CATEGORIA . '/' . $articulo3->PERMALINK . '"><img class="img-responsive imagen-principal-1" src="' . $global_public_repo . '/' . $articulo3->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo3->CATEGORIA . '/' . $articulo3->PERMALINK . '">' . $articulo3->TITULO_ARTICULO . ' </a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '<div class="post feature-post post-big" style="">';
			echo '<div class="entry-thumbnail">';
			echo '<a href="' . $ref_rel . '' . $articulo4->CATEGORIA . '/' . $articulo4->PERMALINK . '"><img class="img-responsive imagen-principal-1" src="' . $global_public_repo . '/' . $articulo4->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo4->CATEGORIA . '/' . $articulo4->PERMALINK . '">' . $articulo4->TITULO_ARTICULO . ' </a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '<div class="post feature-post post-big" style="">';
			echo '<div class="entry-thumbnail">';
			echo '<a href="' . $ref_rel . '' . $articulo5->CATEGORIA . '/' . $articulo5->PERMALINK . '"><img class="img-responsive imagen-principal-1" src="' . $global_public_repo . '/' . $articulo5->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo5->CATEGORIA . '/' . $articulo5->PERMALINK . '">' . $articulo5->TITULO_ARTICULO . ' </a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '</div>';


			echo '<div class="col-md-5 col-sm-5 col-xs-12 col-principal dead-300">';
			echo '<div class="post feature-post post-big" style="">';
			echo '<div class="entry-thumbnail">';
			echo '<a href="' . $ref_rel . '' . $articulo1->CATEGORIA . '/' . $articulo1->PERMALINK . '"><img class="img-responsive imagen-principal-1" src="' . $global_public_repo . '/' . $articulo1->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo1->CATEGORIA . '/' . $articulo1->PERMALINK . '">' . $articulo1->TITULO_ARTICULO . ' </a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '</div>';
			echo '<div class="col-sm-3 col-xs-12 col-principal dead-300">';
			echo '<div class="post feature-post div-2 dead-300" id="maj290">';
			echo '<div class="entry-thumbnail">';
			echo '<a href=""> <img class="img-responsive imagen-principal-2" src="' . $global_public_repo . '/' . $articulo2->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo2->CATEGORIA . '/' . $articulo2->PERMALINK . '">' . $articulo2->TITULO_ARTICULO . '</a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '<div class="post feature-post" style="margin-top: 10px;">';
			echo '<div class="entry-thumbnail">';
			echo '<a href=""> <img class="img-responsive imagen-principal-3" src="' . $global_public_repo . '/' . $articulo3->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo3->CATEGORIA . '/' . $articulo3->PERMALINK . '">' . $articulo3->TITULO_ARTICULO . '</a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '</div>';
			echo '<div class="col-sm-2 col-principal dead-300">';
			echo '<div class="post feature-post" id="maj290-2">';
			echo '<div class="entry-thumbnail">';
			echo '<a href=""> <img class="img-responsive imagen-principal-4" src="' . $global_public_repo . '/' . $articulo4->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo4->CATEGORIA . '/' . $articulo4->PERMALINK . '">' . $articulo4->TITULO_ARTICULO . '</a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';

			echo '<div class="post feature-post" style="margin-top: 10px;">';
			echo '<div class="entry-thumbnail">';
			echo '<a href=""> <img class="img-responsive imagen-principal-5" src="' . $global_public_repo . '/' . $articulo5->IMAGEN . '" alt=""></a>';
			echo '</div>';
			echo '<div class="post-content">';
			echo '<h2 class="entry-title">';
			echo '<a href="' . $ref_rel . '' . $articulo5->CATEGORIA . '/' . $articulo5->PERMALINK . '">' . $articulo5->TITULO_ARTICULO . '</a>';
			echo '</h2>';
			echo '</div>';
			echo '</div>';
			echo '</div>';
			?>
			<!--Publicidad Lateral Issai Mendoza -->
			<!-- Modificado por Issai 26-09-2019 -->
			<?php
			$get_publicidad_lateral = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=vertical', false, $context_publicidad);
			// var_dump($get_publicidad_lateral);
			?>
			<?php $lateral = json_decode($get_publicidad_lateral)->data; ?>
			<?php if ($lateral != null) : ?>
				<div class="col-md-2 col-sm-2 col-lg-2 col-principal dead-300">
					<div class="post feature-post" style=" height:104%;">
						<div class="entry-thumbnail">
							<a href="" ng-click="redireccionar('<?php echo $lateral->LINK; ?>', '<?php echo $lateral->ID; ?>');">
								<img src="<?php echo $global_public_repo . "/" . $lateral->IMAGEN; ?>" alt="" style="width:auto; height:460px;" alt="">
							</a>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php $get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad); ?>
	<?php $poster_1 = json_decode($get_publicidad_poster)->data; ?>
	<?php $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad); ?>
	<?php $poster_mobile_1 = json_decode($get_publicidad_mobile)->data; ?>
	<?php if ($poster_1 != null) : ?>
		<aside class="container-fluid widget add-widget text-center dead-300" id="publicidad-banner">
			<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">
				<a href="" ng-click="redireccionar('<?php echo $poster_1->LINK; ?>', '<?php echo $poster_1->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_1->IMAGEN; ?>" alt="" class="publicidad-movil"></a>
			</div>
		</aside>
		<aside class="widget add-widget text-center publicidad-mobile" style="padding: 10px; margin-left: 10px;">
			<div class="add-image" style="margin-top: 3em; margin-bottom: 1em">
				<a href="" ng-click="redireccionar('<?php echo $poster_mobile_1->LINK; ?>', '<?php echo $poster_mobile_1->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_mobile_1->IMAGEN; ?>" alt=""></a>
			</div>
		</aside>
	<?php else : ?>
		<aside class="widget add-widget text-center" id="publicidad-banner">
			<div class="add-image" style="margin-top: 3em;margin-bottom: 3em">
				<a href="#"><img src="assets/images/add-image.jpg" alt="" style="width: 80%;max-height: 14em;max-width: 200em;height: 130px;"></a>
			</div>
		</aside>
	<?php endif; ?>
	<div class="kotha-default-content">
		<div class="container-fluid" style="padding-left: 0px;">
			<div style="padding: 0px;">

				<div class="col-sm-9 col-xs-12 col-md-9" style="padding: 0px;">
					<div class="col-md-12 col-xs-12" style="padding: 0px;">
						<?php

						$articulos_bloque1 = $INICIO["articulo-bloque1"];
						// var_dump($articulos_bloque1);

						for ($i = 0; $i < 6; $i++) {
							if ($articulos_bloque1[$i] != null) {
								if ($i > 1) {
									echo '<div class="col-md-4 design tarjeta-principal">
											<article class="single-blog-mainpage post-grid" id="tarjeta_principal">
												<div class="post-thumb">
													<a href="' . $ref_rel . '' . $ARTICULOS->{$articulos_bloque1[$i]}->CATEGORIA . '/' . $ARTICULOS->{$articulos_bloque1[$i]}->PERMALINK . '"><img src="' . $global_public_repo . '/' . $ARTICULOS->{$articulos_bloque1[$i]}->IMAGEN . '" alt=""  id="img_single_post">
													</a>
												</div>
												<div class="post-content text-center" style="padding:25px;">
													<div class="entry-header text-uppercase" style="margin-bottom:0px;height:45px;">
														<a href="' . $ref_rel . '' . $ARTICULOS->{$articulos_bloque1[$i]}->CATEGORIA . '/' . $ARTICULOS->{$articulos_bloque1[$i]}->PERMALINK . '" class="post-cat titulo_ARTICULO" style="font-size: 15px;font-weight: 900; line-height:20px; text-align:center; display: block;">' . $ARTICULOS->{$articulos_bloque1[$i]}->TITULO_ARTICULO . '</a>
													</div>
													<div class="entry-content" style="margin-top:20px;">
														<p class="parrafo-black interlineado_ch" style="text-align: left; font-size:15px;">' . $ARTICULOS->{$articulos_bloque1[$i]}->RESUMEN . '
														</p>
													</div>
													<div class="post-meta text-center">
														<ul class="list-inline author-meta">
															<li class="author">Por <a href="#">' . $ARTICULOS->{$articulos_bloque1[$i]}->AUTOR_ARTICULO . ' </a></li>
															<li class="date"> el ' . str_replace('/', '-', date("d/m/Y", strtotime($ARTICULOS->{$articulos_bloque1[$i]}->FECHA_CREACION))) . '</li>
														</ul>
													</div>
												</div>
											</article>
										</div>';
								} else {
									echo '<div class="col-md-4 design tarjeta-principal">
											<article class="single-blog-mainpage post-grid" id="tarjeta_principal">
												<div class="post-thumb">
													<a href="' . $ref_rel . '' . $ARTICULOS->{$articulos_bloque1[$i]}->CATEGORIA . '/' . $ARTICULOS->{$articulos_bloque1[$i]}->PERMALINK . '"><img src="' . $global_public_repo . '/' . $ARTICULOS->{$articulos_bloque1[$i]}->IMAGEN . '" alt=""  id="img_single_post">
													</a>
												</div>
												<div class="post-content text-center" style="padding:25px;">
													<div class="entry-header text-uppercase" style="margin-bottom:0px;height:45px;">
														<a href="' . $ref_rel . '' . $ARTICULOS->{$articulos_bloque1[$i]}->CATEGORIA . '/' . $ARTICULOS->{$articulos_bloque1[$i]}->PERMALINK . '" class="post-cat titulo_ARTICULO" style="font-size: 15px;font-weight: 900; line-height:20px; text-align:center; display: block;">' . $ARTICULOS->{$articulos_bloque1[$i]}->TITULO_ARTICULO . '</a>
													</div>
													<div class="entry-content" style="margin-top: 20px;">
														<p class="parrafo-black interlineado_ch" style="text-align: left; font-size:15px;">' . $ARTICULOS->{$articulos_bloque1[$i]}->RESUMEN . '
														</p>
													</div>
													<div class="post-meta text-center">
														<ul class="list-inline author-meta">
															<li class="author">Por <a href="#">' . $ARTICULOS->{$articulos_bloque1[$i]}->AUTOR_ARTICULO . ' </a></li>
															<li class="date"> el ' . str_replace('/', '-', date("d/m/Y", strtotime($ARTICULOS->{$articulos_bloque1[$i]}->FECHA_CREACION))) . '</li>
														</ul>
													</div>
												</div>
											</article>
										</div>';
								}
							}
						}
						?>
					</div>
				</div>
				<!--Aside Donar Hecho por Issai-->
				<!--modificado por Antonio 04/09-->
				<div class="col-sm-3 col-xs-12">
					<div class="kotha-sidebar feminine-sidebar">
						<aside class="widget add-widget dead-300" id="principal_dona">
							<div class="add-image">
								<div>
									<a href=""><img src="assets/images/maiz/Manos-palomero.JPG" alt="" id="principal_dona_imagen" /></a>
								</div>
								<div style="margin-top: 25px;">
									<span id="principal_dona_texto">Con tu ayuda podemos seguir protegiendo el maíz mexicano</span>
								</div>
								<div style="margin-top: 55px; display: block;">
									<button class="rosa" onclick="location.href='<?php echo $ref_rel; ?>dona?ref=dona_aqui';" id="boton_dona">DONA</button>
								</div>
							</div>
						</aside>
						<!--Lista de Youtube-->


						<aside class="widget latest-post-widget" id="principal_videos">
							<div class="col-md-12" style="padding: 5px 0px; display: flex; height: 60px;">
								<div class="col-md-5 col-sm-3 col-xs-5">
									<img class="img-responsive img-youtube" src="assets/images/logo_youtube.png">
								</div>
								<div class="col-md-7 col-sm-9 col-xs-7" style="padding: 5px 0px; margin: auto 5px; width: 90%;">
									<span style="font-size: 12px; font-weight: 800; padding: 0px;">VIDEOS RECOMENDADOS</spaan>
								</div>
							</div>
							<?php
							for ($i = 0; $i < 5; $i++) {
								echo '<div class="col-md-12 video-row" onclick="window.open(\'' . $YOUTUBE[$i]->LINK_VIDEO . '\', \'_blank\')">';
								echo '	<div class="col-md-5 col-xs-6">';
								echo '		<img class="video-play-img" src="assets/images/video-play-negro.svg">';
								echo '	</div>';
								echo '	<div class="col-md-7 col-xs-10" style="padding: 5px 0px; margin: auto 5px;">';
								echo '		<p class="video-titulo">' . $YOUTUBE[$i]->TITULO . '</p>';
								echo '	</div>';
								echo '</div>';
							}
							?>
					</div>
					</aside>

				</div>
				<!--Publicidad poster 1 por Issai Mendoza-->
				<!-- Modificado por Issai 27-09-2019 -->
				<?php $get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad); ?>
				<?php $poster_2 = json_decode($get_publicidad_poster)->data; ?>
				<?php $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad); ?>
				<?php $poster_mobile_2 = json_decode($get_publicidad_mobile)->data; ?>
				<?php if ($poster_2 != null) : ?>
					<aside class="widget add-widget text-center dead-300" id="publicidad-banner">
						<div class="add-image" style="margin-top: 1em;margin-bottom: 1em">
							<a href="" ng-click="redireccionar('<?php echo $poster_2->LINK; ?>', '<?php echo $poster_2->ID; ?>');"><img src="<?php echo $global_public_repo . '/' . $poster_2->IMAGEN; ?>" alt="" class="publicidad-movil"></a>
						</div>
					</aside>
					<aside class="widget add-widget text-center publicidad-mobile" style="padding: 10px; margin-left: 10px;">
						<div class="add-image" style="margin-top: 3em; margin-bottom: 1em">
							<a href="" ng-click="redireccionar('<?php echo $poster_mobile_2->LINK; ?>', '<?php echo $poster_mobile_2->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_mobile_2->IMAGEN; ?>" alt=""></a>
						</div>
					</aside>
				<?php endif; ?>
				<div class="col-sm-9 col-xs-12 col-md-9" style="padding: 0px;">
					<div class="col-md-12 col-xs-12" style="padding: 0px;">
						<?php

						$articulos_bloque2 = $INICIO["articulo-bloque2"];
						// var_dump($articulos_bloque1);

						for ($i = 0; $i < 6; $i++) {
							if ($articulos_bloque2[$i] != null) {
								if ($i > 1) {
									echo '<div class="col-md-4 design tarjeta-principal">
												<article class="single-blog-mainpage post-grid" id="tarjeta_principal">
													<div class="post-thumb">
														<a href="' . $ref_rel . '' . $ARTICULOS->{$articulos_bloque2[$i]}->CATEGORIA . '/' . $ARTICULOS->{$articulos_bloque2[$i]}->PERMALINK . '"><img src="' . $global_public_repo . '/' . $ARTICULOS->{$articulos_bloque2[$i]}->IMAGEN . '" alt=""  id="img_single_post">
														</a>
													</div>
													<div class="post-content text-center" style="padding:25px;">
														<div class="entry-header text-uppercase" style="margin-bottom:0px;height:45px;">
															<a href="' . $ref_rel . '' . $ARTICULOS->{$articulos_bloque2[$i]}->CATEGORIA . '/' . $ARTICULOS->{$articulos_bloque2[$i]}->PERMALINK . '" class="post-cat titulo_ARTICULO" style="font-size: 15px;font-weight: 900; line-height:20px; text-align:center; display: block;">' . $ARTICULOS->{$articulos_bloque2[$i]}->TITULO_ARTICULO . '</a>
														</div>
														<div class="entry-content" style="margin-top: 20px;">
															<p class="parrafo-black interlineado_ch" style="text-align: left; font-size:15px;">' . $ARTICULOS->{$articulos_bloque2[$i]}->RESUMEN . '
															</p>
														</div>
														<div class="post-meta text-center">
															<ul class="list-inline author-meta">
																<li class="author">Por <a href="#">' . $ARTICULOS->{$articulos_bloque2[$i]}->AUTOR_ARTICULO . ' </a></li>
																<li class="date"> el ' . str_replace('/', '-', date("d/m/Y", strtotime($ARTICULOS->{$articulos_bloque2[$i]}->FECHA_CREACION))) . '</li>
															</ul>
														</div>
													</div>
												</article>
											</div>';
								} else {
									echo '<div class="col-md-4 design tarjeta-principal">
												<article class="single-blog-mainpage post-grid" id="tarjeta_principal">
													<div class="post-thumb">
														<a href="' . $ref_rel . '' . $ARTICULOS->{$articulos_bloque2[$i]}->CATEGORIA . '/' . $ARTICULOS->{$articulos_bloque2[$i]}->PERMALINK . '"><img src="' . $global_public_repo . '/' . $ARTICULOS->{$articulos_bloque2[$i]}->IMAGEN . '" alt=""  id="img_single_post">
														</a>
													</div>
													<div class="post-content text-center" style="padding:25px;">
														<div class="entry-header text-uppercase" style="margin-bottom:0px;height:45px;">
															<a href="' . $ref_rel . '' . $ARTICULOS->{$articulos_bloque2[$i]}->CATEGORIA . '/' . $ARTICULOS->{$articulos_bloque2[$i]}->PERMALINK . '" class="post-cat titulo_ARTICULO" style="font-size: 15px;font-weight: 900; line-height:20px; text-align:center; display: block;">' . $ARTICULOS->{$articulos_bloque2[$i]}->TITULO_ARTICULO . '</a>
														</div>
														<div class="entry-content" style="margin-top: 20px;">
															<p class="parrafo-black interlineado_ch" style="text-align: left; font-size:15px;">' . $ARTICULOS->{$articulos_bloque2[$i]}->RESUMEN . '
															</p>
														</div>
														<div class="post-meta text-center">
															<ul class="list-inline author-meta">
																<li class="author">Por <a href="#">' . $ARTICULOS->{$articulos_bloque2[$i]}->AUTOR_ARTICULO . ' </a></li>
																<li class="date"> el ' . str_replace('/', '-', date("d/m/Y", strtotime($ARTICULOS->{$articulos_bloque2[$i]}->FECHA_CREACION))) . '</li>
															</ul>
														</div>
													</div>
												</article>
											</div>';
								}
							}
						}
						?>
					</div>
				</div>
				<div class="col-sm-3 col-xs-12">
					<div class="kotha-sidebar feminine-sidebar">
						<!--Publicidad banner por Issai Mendoza-->
						<!-- Modificado por Issai 27-09-2019 -->
						<?php $get_publicidad_banner = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=box', false, $context_publicidad);  ?>
						<?php $banner = json_decode($get_publicidad_banner)->data; ?>
						<?php if ($banner != null) : ?>
							<aside class="widget add-widget dead-300" style="margin-bottom: 20px; padding: 0px; height: 460px;">
								<div class="add-image" style="max-height: 20em;">
									<a href="" ng-click="redireccionar('<?php echo $banner->LINK; ?>', '<?php echo $banner->ID; ?>');"><img src="<?php echo $global_public_repo . '/' . $banner->IMAGEN; ?>" alt="" style="height: 460px; width: 100%;"></a>

								</div>
							</aside>
						<?php endif; ?>
						<!--Contacto-->
						<aside class="widget news-letter-widget" id="tarjeta_contacto">
							<div>
								<h2 class="text-center titulo_ARTICULO" style="text-align: center; font-size: 25px;">CONTACTO</h2>
								<form style="margin-bottom: 25px; margin-top: 25px;">
									<div class="col-md-12" style="margin-bottom: 15px;">
										<label id="label_contacto" placeholder="Teléfono">Nombre</label>
										<input type="text" class="form-control" id="name" name="name" ng-model="contacto.NOMBRE" style="border-radius: 18px;" required />
									</div>
									<div class="col-md-12" style="margin-bottom: 15px;">
										<label id="label_contacto">Apellidos</label>
										<input type="text" class="form-control" id="lastname" name="lastname" ng-model="contacto.APELLIDO" style="border-radius: 18px;" required>
									</div>
									<!--<div class="col-md-12" style="margin-bottom: 15px;"> -->
									<div class="col-md-12" style="margin-bottom: 15px;">
										<label id="label_contacto">Correo</label>
										<input type="text" class="form-control" id="email" name="email" ng-model="contacto.CORREO" style="border-radius: 18px;" required>
									</div>
									<div class="col-md-12" style="margin-bottom: 15px;">
										<label id="label_contacto" placeholder="Teléfono">Teléfono (opcional)</label>
										<input type="text" class="form-control" id="telefono" name="telefono" ng-model="contacto.TELEFONO" style="border-radius: 18px;">
									</div>
									<!-- </div>							 -->
									<div class="col-md-12" style="margin-bottom: 15px;">
										<label id="label_contacto" placeholder="Mensaje">Mensaje</label>
										<textarea class="form-control" rows="4" id="message" name="message" ng-model="contacto.MENSAJE" style="border-radius: 18px;" required></textarea>
									</div>
									<input type="hidden" id="recaptcha">
									<div class="col-md-12" style="padding: 0px;">
										<button type="submit" class="btn-contacto-enviar" ng-click="btn_contacto();">Enviar</button>
									</div>
								</form>
								<script>
									grecaptcha.ready(function() {
										grecaptcha.execute('<?php echo SITE_KEY; ?>', {
											action: 'submit'
										}).then(function(token) {
											//El sitio sugiere que aquí se agregue lógica para enviar al backend, pero creo que en esta ocasion no es necesario.
											document.getElementById('recaptcha').value = token;
										});
									});
								</script>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
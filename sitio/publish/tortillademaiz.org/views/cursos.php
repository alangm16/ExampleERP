<div class="kotha-default-content" id="position_r" ng-controller="cursos_controller" ng-init="init();">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9 col-md-9 col-lg-9 height_div">
				<div class="row">
					<div class="single-blog col-md-12 col-lg-12 col-sm-12" id="cont">
						<p class="titulo p-titulo" style="padding-left: 25px;">CURSOS</p>
						<div class="widget add-widget col-md-12 col-sm-12" style=" background:#dbdbdb; margin-bottom: 15px; padding-left: 0px; padding-right: 0px;" ng-repeat="curso in cursos" ng-show="$first">
							<article class="single-blog post-grid" style="margin-bottom: 25px;">
								<div class="post-thumb col-md-3 col-sm-3" style="padding: 0px;">
									<a href="./?view=curso&id={{curso.ID}}"><img <?php echo "ng-src='".$global_apiserver."/img/cursos/principal/{{curso.IMAGEN}}'" ?> alt="" style="height: 210px;"></a>
								</div>
								<div class="post-content cursos-movil col-md-8 col-sm-8" style=" padding-bottom: 10px; padding-top: 10px;" id="cursos-movil" ng-cloak>
									<div class="entry-header text-uppercase" style="margin-bottom: 5px;">
										<p class="subtitulo" style="margin-bottom: 10px;">{{ curso.NOMBRE }}</p>
										<span class="parrafo" style="font-size: 13px;">{{ curso.FECHA_INICIO}}</span>
									</div>
									<div class="entry-content" style="height: 60px; margin-bottom: 10px;">
										<p class="parrafo">{{ curso.DESCRIPCION.substring(0,100) }}</p>
									</div>
									<div class="text-uppercase" id="div_botones">
										<div style="margin-right: auto; margin-left: auto; padding-top: 10px;">
											<button class="rosa button-movil-1 col-md-5 col-sm-3 col-lg-5" ng-click="ir(curso.ID)" ng-cloak>INFORMACIÓN</button> 
										</div>
									</div>
								</div>
								<div class="post-content dead-300 col-md-1 col-sm-1" style=" padding-bottom: 0px;">
									
								</div>
							</article>
						</div>
							<!-- Inicio Aside movil -->
						<div class="row life-300" id="barra_movil">
							<div ng-controller="aside_controller" ng-init="init();" ng-cloak>
								<div class="kotha-sidebar">		
								<!--Publicidad-->		
									<div style="margin-bottom: 15px;">
										<div class="add-image">
											<a href="#">
												<img class="lazyload" src="<?php echo $global_apiserver; ?>/img/publicidad/{{publicidad[0].IMAGEN}}" alt="{{publicidad[0].NOMBRE}}" style="height: 385px; width: 269px; display:block; margin:auto;">
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
							<!-- Fin Aside movil -->
						<div class="widget add-widget col-md-12 col-sm-12" style=" background:#dbdbdb; margin-bottom: 15px; padding-left: 0px; padding-right: 0px;" ng-repeat="curso in cursos" ng-show="!$first">
							<article class="single-blog post-grid" style="margin-bottom: 25px;">
								<div class="post-thumb col-md-3 col-sm-3" style="padding: 0px;">
									<a href="./?view=curso&id={{curso.ID}}"><img <?php echo "ng-src='".$global_apiserver."/img/cursos/principal/{{curso.IMAGEN}}'" ?> alt="" style="height: 210px;"></a>
								</div>
								<div class="post-content cursos-movil col-md-8 col-sm-8" style=" padding-bottom: 10px; padding-top: 10px;" id="cursos-movil" ng-cloak>
									<div class="entry-header text-uppercase" style="margin-bottom: 5px;">
										<p class="subtitulo" style="margin-bottom: 10px;">{{ curso.NOMBRE }}</p>
										<span class="parrafo" style="font-size: 13px;">{{ curso.FECHA_INICIO}}</span>
									</div>
									<div class="entry-content" style="height: 60px; margin-bottom: 10px;">
										<p class="parrafo">{{ curso.DESCRIPCION.substring(0,100) }}</p>
									</div>
									<div class="text-uppercase" id="div_botones">
										<div style="margin-right: auto; margin-left: auto; padding-top: 10px;">
											<button class="rosa button-movil-1 col-md-5 col-sm-3 col-lg-5" ng-click="ir(curso.ID)" ng-cloak>INFORMACIÓN</button> 
										</div>
									</div>
								</div>
								<div class="post-content dead-300 col-md-1 col-sm-1" style=" padding-bottom: 0px;">
									
								</div>
							</article>
						</div>
					</div>

					<!-- Inicio Aside movil -->
					<div class="row life-300" id="barra_movil">
						<div ng-controller="aside_controller" ng-init="init();">
							<div class="kotha-sidebar">		
								<!--Notas destacadas-->
								<div class="widget latest-post-widget" style="background: #ececec; margin-bottom: 15px;">
									<h2 class="widget-title text-uppercase text-center">NOTAS DESTACADAS</h2>
									<ul>
										<li class="media" ng-repeat="ad in articulos_destacados">
											<div class="media-left">
												<a href="./?view=articulos&id={{ad.ID}}" class="popular-img"><img ng-src="<?php echo $global_apiserver; ?>/img/articulos/{{ad.IMAGEN}}" alt="" style="height: 76px; width: 103px;">
													</a>
											</div>
											<div class="latest-post-content">
												<h2 class="text-uppercase"><a href="./?view=articulos&id={{ad.ID}}}">{{ad.TITULO}}</a></h2>
											</div>
										</li>
									</ul>
								</div>
								<!--Lista de Youtube-->
								<?php 
									$json = file_get_contents($global_apiserver.'/youtube/get_all'); 
								 	$youtube = json_decode($json); 
								?>
								<aside class="widget latest-post-widget" id="principal_videos">
									<div class="col-md-12" style="padding: 5px 0px; display: flex; height: 50px;">
										<div class="col-md-5 col-sm-3 col-xs-5">
											<img class="img-responsive img-youtube" src="assets/images/logo_youtube.png">
										</div>
										<div class="col-md-7 col-sm-9 col-xs-7" style="padding: 5px 0px; margin: auto 5px;">
											<span style="padding-left: 0px;font-size: 12px;font-weight: 800;">VIDEOS RECOMENDADOS</spaan>
											</div>
										</div>
										<?php
										for ($i=0; $i < 5 ; $i++) { 
											echo '<div class="col-md-12 video-row" onclick="window.open(\'' . $youtube[$i]->VIDEO_LINK . '\', \'_blank\')">';
											echo '	<div class="col-md-5 col-xs-6">';
											echo '		<img class="video-play-img" src="assets/images/video-play-negro.svg">';	
											echo '	</div>';
											echo '	<div class="col-md-7 col-xs-10" style="padding: 5px 0px; margin: auto 5px;">';
											echo '		<p class="video-titulo">' . $youtube[$i]->TITULO . '</p>';
											echo '	</div>';
											echo '</div>';
										}
										?>
									</div>
								</aside>
							</div>
						</div>
					</div>
					<!-- Fin Aside movil -->
					<!--Paginación
					<div class="col-md-12 col-sm-12">
						<div class="post-pagination  clearfix">
							<ul class="pagination text-left">
								<li><a href="#">1</a></li>
								<li class="active"><a href="#">2</a></li>
								<li><a href="#">3</a></li>
								<li><a href="#">4</a></li>
								<li><a href="#"><i class="fa fa-angle-double-right"></i></a></li>
							</ul>
						</div>
					</div>
					-->
				</div>
			</div>
		</div>
		
	</div>
	
</div>
<div class="scroll-up">
	<a href="#"><i class="fa fa-angle-up"></i></a>
</div>

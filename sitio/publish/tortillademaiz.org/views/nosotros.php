<style>
	@media (max-width: 575px) {
		aside {
			display: none;
		}
	}
</style>
<div class="container-fluid" id="articulo" ng-controller="controller_nosotros" ng-init="init();">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9 col-md-9 col-lg-9 height_div" style="padding-top: 0;">
				<article class="single-blog">
					<div class="about-me">
						<div class="post-content" style="padding: 0px 0px 20px 0px;">
							<div class="about-me-text" style="margin-bottom: 20px;">
								<p class="p-titulo" style="margin-bottom: 35px;"> NOSOTROS</p>
								<p class="parrafo-black">
									Fundación Tortilla es una organización sin fines de lucro, cuya intención es buscar solventar la problemática que existe y contribuir a la buena salud del sector del maíz en México.
								</p>
								<p class="parrafo-black">
									El 17 de noviembre de 2015, iniciamos operaciones, en la Ciudad de México ante la situación y los retos que ha enfrentado el sector del maíz en México, tales como: la caída en el consumo per cápita de tortilla en los últimos 30 años; la falta de conocimiento sobre la importancia natural, alimentaria, cultural e histórica del maíz en nuestro país; el deterioro de la calidad de los alimentos elaborados con maíz; los problemas de salud en México relacionados con la alimentación; el riesgo que enfrenta la producción tradicional del maíz; la pérdida de biodiversidad mexicana, en general, y de la del maíz, en particular; las insuficientes políticas públicas para garantizar la conservación y promoción de este grano mexicano; y la inseguridad alimentaria, ante la creciente importación de este grano.
								</p>
							</div>
							<div class="col-md-12 text-center" style=" margin-bottom: 30px;">
								<img class="img-articulo" style="height: unset;" src="./assets/images/nosotros/nosotros.jpg">
							</div>
							<div class="post-thumb">
								<div class="row text-center" style="margin-top: 40px;">
									<h3 class="p-saber-mas">¿QUIERES SABER MÁS?</h3>
									<h3 class="p-saber-mas">CONOCE NUESTROS INFORMES ANUALES</h3>
									<div class="row" style="text-align: center; padding-left: 0px; margin-top: 20px;">
										<a class="btn boton-semblanza boton-semblanza-nosotros" id="btn-informe" href="./Informe_Anual_2022_Fundacion_Tortilla.pdf" target="_blank">
											Informe Anual 2022
										</a>
										<br>
										<a class="btn boton-semblanza boton-semblanza-nosotros" id="btn-informe" href="./Informe_Anual_2021_Fundacion_Tortilla.pdf" target="_blank">
											Informe Anual 2021
										</a>
										<br>
										<a class="btn boton-semblanza boton-semblanza-nosotros" id="btn-informe" href="./Informe_Anual_2020_Fundacion_Tortilla.pdf" target="_blank">
											Informe Anual 2020
										</a>
										<br>
										<a class="btn boton-semblanza boton-semblanza-nosotros" id="btn-informe" href="./Informe_Anual_2019_Fundacion_Tortilla.pdf" target="_blank">
											Informe Anual 2019
										</a>
									</div>
								</div>
							</div>

							<?php $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad); ?>
							<?php $poster_mobile_1 = json_decode($get_publicidad_mobile)->data; ?>
							<?php if ($poster_mobile_1 != null) : ?>
								<aside class="widget add-widget text-center publicidad-mobile" style="padding: 5px; margin-left: 5px; padding-top: 85px;">
									<div class="add-image" style="margin-top: 3em; margin-bottom: 1em">
										<a href="" ng-click="redireccionar('<?php echo $poster_mobile_1->LINK; ?>', '<?php echo $poster_mobile_1->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_mobile_1->IMAGEN; ?>" alt=""></a>
									</div>
								</aside>
							<?php endif; ?>

							<div class="" style="margin-top: 5px; display: inline-block;">
								<div class="single-about">
									<div class="about-us-text">
										<p class="text-uppercase p-titulo">MISIÓN</p>
										<span class="parrafo-black" style=" display: block;">
											Promover al maíz y a la tortilla como elementos fundamentales de la cultura, la nutrición y el desarrollo económico de México.
										</span>
									</div>
								</div>
								<div class="single-about">
									<div class="about-us-text">
										<p class="text-uppercase p-titulo">VISIÓN</p>
										<p class="parrafo-black">
											Ser actores de cambio en el reconocimiento del maíz como un pilar esencial para la cultura y desarrollo nacional.
										</p>
									</div>
								</div>
								<div class="single-about">
									<div class="about-us-text">
										<p class="text-uppercase p-titulo" style="font-size: 25px; font-weight: 900; padding-bottom: 10px;">NUESTROS PROGRAMAS Y OBJETIVOS</p>
									</div>
									<div class="about-us-text" style="text-align: center;">
										<img class="img-articulo" style="height: unset;" src="./assets/images/nosotros/programas_maiz.png">
									</div>
								</div>
							</div>
						</div>

						<div class="post-content" style="padding: 10px 0px;">
							<p class="p-titulo" style="margin-bottom: 36px;">
								Incidencia Maíz
							</p>
							<div class="entry-content">
								<p class="parrafo-black">
									El programa tiene como objetivo contribuir en la construcción de políticas públicas a favor del maíz y la tortilla. En este sentido, la Fundación busca mantener contacto con distintos tomadores de decisiones y formuladores de políticas públicas, de los tres niveles de gobierno, para incidir en la Agenda del Maíz, en México. Igualmente, establecer alianzas y crear sinergias con actores y asociaciones relevantes de la sociedad civil, nacionales y extranjeros, para promover el consumo y la cultura del maíz.
								</p>
							</div>
							<div class="col-md-12 text-center">
								<img class="img-articulo" style="height: unset;" src="./assets/images/nosotros/incidencia_maiz.jpg">
							</div>
						</div>

						<div class="post-content" style="padding: 10px 0px;">
							<p class="p-titulo" style="margin-bottom: 36px;">
								Diversidad Maíz
							</p>
							<div class="entry-content">
								<p class="parrafo-black">
									Este programa busca promover la conservación de la biodiversidad del maíz y de otras especies asociadas a la milpa para lo cual llevamos a cabo acciones para conservación de ciertas razas de maíz y propiciamos la creación de una conciencia sobre la importancia de la biodiversidad en para el desarrollo, la cultura y el bienestar de las personas y los ecosistemas mexicanos.
								</p>
							</div>
							<div class="col-md-12 text-center">
								<img class="img-articulo" style="height: unset;" src="./assets/images/nosotros/diversidad_maiz.jpg">
							</div>
						</div>

						<div class="post-content" style="padding: 10px 0px; margin-top: 40px;">
							<p class="p-titulo" style="margin-bottom: 36px; font-size: 25px; font-weight: 900;">
								Saber Maíz
							</p>
							<div class="entry-content">
								<p class="parrafo-black">Este programa surgió como una de nuestras primeras iniciativas con el objetivo de generar y divulgar conocimiento en torno al maíz y la tortilla. Está enfocado en la investigación, la generación y, sobre todo, la divulgación sobre los saberes del maíz. La información que hemos generado ha tenido como resultado publicaciones, materiales audiovisuales y exposiciones culturales, que se han difundido ampliamente en nuestras redes sociales.
								</p>
							</div>
							<div class="col-md-12 text-center">
								<img class="img-articulo" style="height: unset;" src="./assets/images/nosotros/saber_maiz.jpg">
							</div>
						</div>

						<div class="post-content" style="padding: 10px 0px; margin-top: 40px;">
							<div class="entry-header">
								<p class="p-titulo" style="margin-top: 20px; font-size: 25px; font-weight: 900;">Educar Maíz</p>
							</div>
							<div class="entry-content">
								<p class="parrafo-black">
									El objetivo de este programa es desarrollar y promover educación focalizada en el maíz y la tortilla, mediante la colaboración y vinculación con diversas instituciones de enseñanza. La información se difunde a través de conferencias, talleres, cursos, diplomados, visitas de campo y experiencias culinarias y culturales dirigidas a diferentes niveles de educación y a oyentes provenientes de diversos campos del conocimiento y de diferentes sectores de la población, desde campesinos y productores, hasta, chefs y cocineras tradicionales, pasando por académicos y funcionarios públicos.

								</p>
							</div>
							<div class="col-md-12 text-center">
								<img class="img-articulo" style="height: unset;" src="./assets/images/nosotros/educar_maiz.jpg">
							</div>
						</div>

						<div class="post-content" style="padding: 10px 0px; margin-top: 40px;">
							<div class="entry-header">
								<p class="p-titulo" style="margin-top: 20px; font-size: 25px; font-weight: 900;">Impulso Maíz
								</p>
							</div>
							<div class="entry-content">
								<p class="parrafo-black">
									Conscientes del impacto que la cadena del maíz tiene en el desarrollo económico de México hemos desarrollado este programa, el cual tiene como objetivo propiciar el desarrollo económico derivado de actividades relacionadas con la producción, transformación, comercialización y promoción turística en torno al maíz. Para ello, realizamos la difusión y promoción de empresas y productos, fomentamos la organización comunitaria, la innovación tecnológica, el desarrollo de capacidades y el acceso a mercados.

								</p>
							</div>
							<div class="col-md-12 text-center">
								<img class="img-articulo" style="height: unset;" src="./assets/images/nosotros/impulso.jpg">
							</div>
						</div>

						<?php $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad); ?>
						<?php $poster_mobile_1 = json_decode($get_publicidad_mobile)->data; ?>
						<?php if ($poster_mobile_1 != null) : ?>
							<aside class="widget add-widget text-center publicidad-mobile" style="padding: 5px; margin-left: 5px;">
								<div class="add-image" style="margin-top: 3em; margin-bottom: 1em">
									<a href="" ng-click="redireccionar('<?php echo $poster_mobile_1->LINK; ?>', '<?php echo $poster_mobile_1->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_mobile_1->IMAGEN; ?>" alt=""></a>
								</div>
							</aside>
						<?php endif; ?>


						<div class="post-content" style="padding: 10px 0px; margin-top: 40px;">
							<div class="entry-header">
								<p class="p-titulo" style="margin-top: 20px; font-size: 25px; font-weight: 900;">Equipo
								</p>
							</div>
							<div class="entry-content">
								<div class="row">
									<!--<div class="col-md-4 col-lg-4 col-xs-12">
										<div class="single-member text-center about-us">-->
									<div class="col-md-offset-2 col-md-4 col-xs-12">
										<div class="single-member text-center">
											<!-- <img src="assets/images/maiz/anonimo.png" alt=""> -->
											<div>
												<h3>Rafael Mier</h3>
											</div>
											<div style="height: 24px;">
												<h5>Director General </br></h5>
											</div>
											<div>
												<span class="p-correo">rafa@tortillademaiz.org</span>
											</div>
										</div>
									</div>
									<!--<div class="col-md-4 col-lg-4 col-xs-12">
										<div class="single-member text-center"> -->
									<!-- <img src="assets/images/maiz/anonimo.png" alt=""> -->
									<!--<h3>Paola Rodríguez</h3>
											<h5>Coordinadora de Proyectos</h5>
											<div>
												<span class="p-correo">paola@tortillademaiz.org</span>
											</div>
										</div>
									</div>-->
									<div class="col-md-4 col-lg-4 col-xs-12">
										<div class="single-member text-center">
											<!-- <img src="assets/images/maiz/anonimo.png" alt=""> -->
											<h3>Sacnicté Ortega Leal</h3>
											<div>
												<h5>Coordinadora de Investigación</h5>
											</div>
											<div>
												<span class="p-correo">sac@tortillademaiz.org</span>
											</div>
										</div>
									</div>
									<div class="col-md-offset-2 col-md-4 col-xs-12">
										<div class="single-member text-center">
											<!-- <img src="assets/images/maiz/anonimo.png" alt=""> -->
											<h3>Daniela Calderón</h3>
											<h5>Coordinadora de Diseño</h5>
											<div>
												<span class="p-correo">daniela@tortillademaiz.org</span>
											</div>
										</div>
									</div>
									<div class="col-md-4 col-xs-12">
										<div class="single-member text-center">
											<!-- <img src="assets/images/maiz/anonimo.png" alt=""> -->
											<h3>Alma Cárdenas Marcelo</h3>
											<h5>Coordinadora de Proyectos Agricolas</h5>
											<div>
												<span class="p-correo">alma@tortillademaiz.org</span>
											</div>
										</div>
									</div>
								</div>

								<div class="container-fluid" style="margin-top: 50px;">
									Agradecemos el apoyo de Fundación Dondé, una institución comprometida con la educación en México y que desde el inicio ha sido pilar fundamental de nuestra organización para el fortalecimiento de la labor de generación y divulgación de conocimiento para la promoción de la cultura del maíz.
								</div>
								<div class="row text-center">
									<a href="http://www.frd.org.mx/" target="_blank">
										<img class="img-articulo" style="height: auto;margin-top: 15px;width: 290px;" src="./assets/images/nosotros/logo-donde.png">
									</a>
								</div>

							</div>
						</div>

					</div>
				</article>
			</div>
		</div>
	</div>

</div>
<div class="scroll-up">
	<a href="#"><i class="fa fa-angle-up"></i></a>
</div>

<script type="text/javascript">
	$(window).load(function() {
		$("#sidebar_special").css("margin-bottom", $("body").height() - $(".height_div").height() - 100);
		if ($(window).width() > 768) {
			$("#sidebar_special").show();
		}
	});
</script>
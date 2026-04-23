<div class="container-fluid" id="articulo" ng-controller="controller_unete" ng-init="init();">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9 col-md-9 col-lg-9 height_div">
				<article class="single-blog">
					<div class="row">
						<div class="post-content" style="padding: 0px 0px 20px 0px;">
							<div class="about-me-text" style="margin-bottom: 20px;">
								<p class="p-titulo" style="margin-bottom: 35px; font-weight: 900; font-size: 15pt;">ÚNETE</p>
								<div style="margin-bottom: 5px;">
									<p class="parrafo">Únete a nuestras labores de promoción y difusión del maíz y la tortilla integrándote a alguna de estas actividades: </p>
								</div>

							</div>
							<div class="col-md-12 text-center">
								<img class="img-articulo" style="height: unset;" src="assets/images/unete/unete.jpeg" />
							</div>
						</div>
					</div>
					<?php $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad); ?>
					<?php $poster_mobile_1 = json_decode($get_publicidad_mobile)->data; ?>
					<?php if ($poster_mobile_1 != null) : ?>
						<aside class="widget add-widget text-center publicidad-mobile" style="padding: 5px; margin-left: 5px;">
							<div class="add-image" style="margin-top: 0px; margin-bottom: 1em">
								<a href="" ng-click="redireccionar('<?php echo $poster_mobile_1->LINK; ?>', '<?php echo $poster_mobile_1->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_mobile_1->IMAGEN; ?>" alt=""></a>
							</div>
						</aside>
					<?php endif; ?>
					<div class="post-content" style="padding-left: 0px; padding-right: 5px;">
						<div class="col-md-12 b30">
							<p class="subtitulo">VOLUNTARIADO</p>
							<p class="parrafo">
								Red de investigadores del campo: apóyanos recopilando y compartiendo información agrícola sobre la producción de maíz en tu región
							</p>
							<p class="parrafo">
								Investigadores de la cocina del maíz y la tortilla: apóyanos documentando recetas y usos del maíz en la cocina de tu región, así como información acerca de negocios y emprendimientos relacionados con el maíz.
							</p>
							<p class="parrafo">
								Red de reporteros y fotógrafos: colabora generando material audiovisual y reportajes de lugares, platillos, eventos, oficios y personajes relacionados con el maíz y la tortilla.
							</p>
						</div>
						<div class="col-md-12 b30">
							<p class="subtitulo">SERVICIO SOCIAL Y PRÁCTICAS PROFESIONALES</p>
							<p class="parrafo">
								Si estudias una carrera profesional en los campos de las ciencias agrícolas, artes y humanidades, salud o gastronomía considera realizar tu servicio social o tus prácticas profesionales con nosotros. Consulta los requisitos en tu universidad y contáctanos.
							</p>
						</div>
						<div class="col-md-12 b30">
							<p class="subtitulo">PROYECTOS DE TESIS E INVESTIGACIÓN</p>
							<p class="parrafo">
								¿Estás llevando a cabo una investigación en torno al maíz y a la tortilla? Cuenta con nuestro apoyo si requieres de orientación o información. Asimismo, puedes compartir con nosotros tu investigación y te ayudaremos a divulgarla.
							</p>
							<p class="text-center">
								<a href="./?view=contacto" class="btn boton-semblanza" style="color: #fff; background-color: #ca115e; border: none; border-radius: 30px; padding: 0.3rem; width: 150px; font-size: 18px; font-weight: 600; text-transform: uppercase; margin: 0 auto;">
									¡Contáctanos!
								</a>
							</p>

						</div>
					</div>
					<?php $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad); ?>
					<?php $poster_mobile_1 = json_decode($get_publicidad_mobile)->data; ?>
					<?php if ($poster_mobile_1 != null) : ?>
						<aside class="widget add-widget text-center publicidad-mobile" style="padding: 5px; margin-left: 5px;">
							<div class="add-image" style="margin-top: 0px; margin-bottom: 1em">
								<a href="" ng-click="redireccionar('<?php echo $poster_mobile_1->LINK; ?>', '<?php echo $poster_mobile_1->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_mobile_1->IMAGEN; ?>" alt=""></a>
							</div>
						</aside>
					<?php endif; ?>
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
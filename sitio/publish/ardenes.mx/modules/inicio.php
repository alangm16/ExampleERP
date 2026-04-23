<?php
	// var_dump($SECCIONES);
?>
<style type="text/css">
	.slick-list.draggable {
    	height: 585px !important; 
	}
</style>
<main class="main">
	<!-- promo start-->
	<div class="promo">
		<div class="promo-slider">
			<div class="promo-slider__item">
				<div class="promo-slider__layout"></div>
				<picture>
					<source srcset="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["banner-imagen"][0]; ?>" media="(min-width: 992px)"/>
						<img class="img--bg" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["banner-imagen"][0]; ?>" alt="img"/>
				</picture>
				<div class="align-container">
					<div class="align-container__item">
						<div class="container">
							<div class="row">
								<div class="col-lg-9 col-xl-7">
									<div class="promo-slider__wrapper-1"><span class="promo-slider__overlay">Ardenés</span>
										<h2 class="promo-slider__title">
											<?php echo $SECCIONES["INICIO"]["banner-titulo"][0]; ?>
										</h2>
									</div>
									<div class="promo-slider__wrapper-2">
										<p class="promo-slider__subtitle">
											<?php echo $SECCIONES["INICIO"]["banner-resumen"][0]; ?>
										</p>
									</div>
									<div class="promo-slider__wrapper-3">
										<a class="button button--promo" href="#quienes-somos"><span>Leer más</span> 
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- promo end-->
	<!-- section start-->
	<section class="section" id="quienes-somos" style="padding-bottom: 50px;">
		<div class="container">
			<div class="row bottom-70">
				<div class="col-lg-4">
					<div class="heading bottom-40"><span class="heading__pre-title">¿qué hacemos?</span>
						<h3 class="heading__title"><?php echo $SECCIONES["INICIO"]["que-hacemos-titulo"][0]; ?></h3>
					</div><a class="button button--green d-none d-lg-inline-block" href="<?php echo $ref_rel; ?>servicios"><span>Todos los servicios</span> 
						</a>
				</div>
				<div class="col-lg-8">
					<?php echo $SECCIONES["INICIO"]["que-hacemos-resumen"][0]; ?>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
	<!-- section start-->
	<section class="section front-about">
		<div class="front-about__bg"></div>
		<div class="front-about__img"><img class="img--bg" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["quienes-somos-imagen"][0]; ?>" alt="img"/></div>
		<div class="container">
			<div class="row">
				<div class="col-xl-4 offset-xl-1 d-none d-xl-flex offset-50">
					<div class="counter counter--filled">
						<div class="counter__top"><span class="js-counter counter__count"><?php echo $SECCIONES["INICIO"]["anhios-experiencia"][0]; ?></span><span class="counter__subject">años</span></div>
						<div class="counter__lower"><span class="counter__details">de experiencia en transporte</span></div>
					</div>
				</div>
				<div class="col-xl-7">
					<div class="heading heading--white"><span class="heading__pre-title">¿Quiénes somos?</span>
						<h3 class="heading__title"><?php echo $SECCIONES["INICIO"]["quienes-somos-titulo"][0]; ?></h3>
					</div>
					<?php echo $SECCIONES["INICIO"]["quienes-somos-resumen"][0]; ?>
					<a class="button button--white" href="<?php echo $ref_rel; ?>nosotros"><span>Leer más</span> </a>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->

	<!-- section start-->
	<section class="section bg--lgray">
		<div class="container">
			<div class="row align-items-end bottom-70">
				<div class="col-lg-6">
					<div class="heading"><span class="heading__pre-title">¿qué ventajas ofrecemos?</span>
						<h3 class="heading__title"><?php echo $SECCIONES["INICIO"]["ventajas-inicial"][0]; ?></span></h3>
					</div>
				</div>
			</div>
			<div class="row offset-50">
				<div class="col-sm-6 col-lg-3">
					<div class="icon-item">
						<div class="icon-item__img">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["ventajas-imagen"][0]; ?>" alt="img"/>
						</div>
						<h6 class="icon-item__title"><?php echo $SECCIONES["INICIO"]["ventajas-titulo"][0]; ?></h6>
						<p class="icon-item__text"><?php echo $SECCIONES["INICIO"]["ventajas-desc"][0]; ?></p>
					</div>
				</div>
				<div class="col-sm-6 col-lg-3">
					<div class="icon-item">
						<div class="icon-item__img">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["ventajas-imagen"][1]; ?>" alt="img"/>
						</div>
						<h6 class="icon-item__title"><?php echo $SECCIONES["INICIO"]["ventajas-titulo"][1]; ?></h6>
						<p class="icon-item__text"><?php echo $SECCIONES["INICIO"]["ventajas-desc"][1]; ?></p>
					</div>
				</div>
				<div class="col-sm-6 col-lg-3">
					<div class="icon-item">
						<div class="icon-item__img">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["ventajas-imagen"][2]; ?>" alt="img"/>
						</div>
						<h6 class="icon-item__title"><?php echo $SECCIONES["INICIO"]["ventajas-titulo"][2]; ?></h6>
						<p class="icon-item__text"><?php echo $SECCIONES["INICIO"]["ventajas-desc"][2]; ?></p>
					</div>
				</div>
				<div class="col-sm-6 col-lg-3">
					<div class="icon-item">
						<div class="icon-item__img">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["ventajas-imagen"][3]; ?>" alt="img"/>
						</div>
						<h6 class="icon-item__title"><?php echo $SECCIONES["INICIO"]["ventajas-titulo"][3]; ?></h6>
						<p class="icon-item__text"><?php echo $SECCIONES["INICIO"]["ventajas-desc"][3]; ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->

	<!-- section start-->
	<section class="section">
		<div class="container">
			<div class="row offset-50">
				<div class="col-md-6 col-lg-4 text-center">
					<div class="counter counter--blue">
						<div class="counter__top">
							<span class="js-counter counter__count">
								<?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][0], 3)[0]; ?>	
							</span>
						<span class="counter__subject"><?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][0], 3)[1]; ?></span></div>
						<div class="counter__lower"><span class="counter__details"><?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][0], 3)[2]; ?>	</span></div>
					</div>
				</div>
				<div class="col-md-6 col-lg-4 text-center">
					<div class="counter counter--blue">
						<div class="counter__top">
							<span class="js-counter counter__count">
								<?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][1], 3)[0]; ?>	
							</span>
						<span class="counter__subject"><?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][1], 3)[1]; ?></span></div>
						<div class="counter__lower"><span class="counter__details"><?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][1], 3)[2]; ?>	</span></div>
					</div>
				</div>
				<div class="col-md-6 col-lg-4 text-center">
					<div class="counter counter--blue">
						<div class="counter__top">
							<span class="js-counter counter__count">
								<?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][2], 3)[0]; ?>	
							</span>
						<span class="counter__subject"><?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][2], 3)[1]; ?></span></div>
						<div class="counter__lower"><span class="counter__details"><?php echo explode(" ", $SECCIONES["INICIO"]["numeralia"][2], 3)[2]; ?>	</span></div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->

</main>
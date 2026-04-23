<main class="main">
	<!-- section start-->
	<section class="hero-block" style="height: 340px;">
		<picture>
				<img class="img--bg" src="<?php echo $global_public_repo . '/' . $SECCIONES["SEGURIDAD"]["banner-imagen"][0]; ?>" alt="img"/>
		</picture>
		<div class="hero-block__layout"></div>
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="align-container">
						<div class="align-container__item" style="position: relative; top: -115px;">
							<h1 class="hero-block__title"><?php echo $SECCIONES["SEGURIDAD"]["banner-titulo"][0]; ?></h1>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
	<!-- section start-->
	<section class="section position bg--lgray">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-xl-5"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["SEGURIDAD"]["resumen-imagen"][0]; ?>" alt="img"/></div>
				<div class="col-lg-6 col-xl-6 offset-xl-1 top-50 top-lg-0">
					<div class="heading bottom-20"><span class="heading__pre-title">Seguridad</span>
						<h3 class="heading__title"><?php echo $SECCIONES["SEGURIDAD"]["resumen-titulo"][0]; ?></h3>
						<br>
						<?php echo $SECCIONES["SEGURIDAD"]["resumen-desc"][0]; ?>
					</div>
			</div>
		</div>
	</section>
	<!-- section end-->
	<!-- section start-->
	<section class="section" style="padding-bottom: 20px;">
		<div class="container">
			<div class="row">
				<div class="col-lg-6" style="padding-right: 35px;">
					<?php echo $SECCIONES["SEGURIDAD"]["resumen-desc"][1]; ?>
				</div>
				<div class="col-lg-6" style="padding-left: 35px;">
					<?php echo $SECCIONES["SEGURIDAD"]["resumen-desc"][2]; ?>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->


	<section class="section" style="padding-top: 0px;">
		<div class="js-gallery gallery gallery--tile row no-gutters">
			<div class="js-gallery__item category_2 col-md-6 col-lg-6"><a class="gallery__item gallery__item--size-1" href="<?php echo $global_public_repo . '/' . $SECCIONES["SEGURIDAD"]["resumen-imagen"][1]; ?>" data-fancybox="gallery"><span class="overlay"></span><img class="img--bg" src="<?php echo $global_public_repo . '/' . $SECCIONES["SEGURIDAD"]["resumen-imagen"][1]; ?>" alt="img"><span class="gallery__description">Sea port</span></a></div>
			<div class="js-gallery__item category_2 col-md-6 col-lg-6"><a class="gallery__item gallery__item--size-1" href="<?php echo $global_public_repo . '/' . $SECCIONES["SEGURIDAD"]["resumen-imagen"][2]; ?>" data-fancybox="gallery"><span class="overlay"></span><img class="img--bg" src="<?php echo $global_public_repo . '/' . $SECCIONES["SEGURIDAD"]["resumen-imagen"][2]; ?>" alt="img"><span class="gallery__description">Sea port</span></a></div>
		</div>
	</section>


</main>
<style>
	body{
	background-color: <?php echo $SECCIONES["NOSOTROS"]["fondo-color"][0]; ?>;
	background-size: 100%;
	margin:0;
	padding:0;
	}
	.txt-color *{
		color: <?php echo $SECCIONES["NOSOTROS"]["color-txt"][0]; ?>!important;
	}
</style>
<div class="slider-area brown__nav slider--15 slide__activation slide__arrow01 owl-carousel owl-theme">
	<!-- Start Single Slide -->
	<!-- End Single Slide -->
	<!-- Start Single Slide -->
	<div class="slide animation__style10 bg-image--3 fullscreen align__center--left"  style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["principal-imagen"][0]; ?>);">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="slider__content">
						<div class="contentbox">
							<h2> <span><?php echo $SECCIONES["NOSOTROS"]["principal-titulo"][0]; ?></span></h2>									
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Single Slide -->
</div>
<!-- End Slider area -->
<!-- Start Bradcaump area -->
<!-- End Bradcaump area -->
<!-- Start About Area -->
<div class="page-about about_area section-padding--lg txt-color">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section__title--3 text-center">
					<h2><?php echo $SECCIONES["NOSOTROS"]["banner-encabezado"][0]; ?></h2>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="page-about about_area txt-color">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 col-sm-6 col-6">
				<div class="content">
						<?php echo $SECCIONES["NOSOTROS"]["banner-encabezado-izquierda"][0]; ?>
						<p class="mt--20 mb--20"><?php echo $SECCIONES["NOSOTROS"]["banner-parrafo-izquierda"][0]; ?>
					</p>
					<?php echo $SECCIONES["NOSOTROS"]["banner-direccion-izquierda"][0]; ?>
				</div>
			</div>
			<div class="col-lg-6 col-sm-6 col-6">
				<div class="content">
					<?php echo $SECCIONES["NOSOTROS"]["banner-encabezado-derecha"][0]; ?>
						<p class="mt--20 mb--20"><?php echo $SECCIONES["NOSOTROS"]["banner-parrafo-derecha"][0]; ?>
					</p>
					<?php echo $SECCIONES["NOSOTROS"]["banner-direccion-derecha"][0]; ?>
				</div>
			</div>
		</div>	
	</div>	
</div>
<!-- End About Area -->
<!-- SUBCRIBETE -->
<!-- Start NEwsletter Area -->
<!-- Start Portfolio Area -->
<section class="wn__portfolio__area gallery__masonry__activation mt--40 pb--100">
	<div class="container-fluid">
		<div class="section__title--3 text-center">
			<h2><?php echo $SECCIONES["NOSOTROS"]["banner-encabezado"][3]; ?></h2>

		</div>
		<div class="container-fluid">
			<div class="row">
						<div class="col-lg-12">
							<div class="gallery__menu">
								<button data-filter="*" class="is-checked">Todos</button>
								<button data-filter=".cat--1">Equipo</button>
								<button data-filter=".cat--2">Sucursal</button>
								<button data-filter=".cat--3">Libros</button>
								<button data-filter=".cat--4">Comida</button>
							</div>
						</div>
			</div>
		</div>	
		<div class="row masonry__wrap">
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--1">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][0]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][0]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
			
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--2">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][1]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][1]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
			
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--3">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][2]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][2]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
			
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--4">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][3]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][3]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
			
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--5">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][4]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][4]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
			
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--2">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][5]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][5]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
			
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--3">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][6]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][6]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
				
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--4">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][7]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][7]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
				
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--4">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][8]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][8]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
				
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--4">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][9]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][9]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
				
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--4">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][10]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][10]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
					
				</div>
			</div>
			<!-- End Single Portfolio -->
			<!-- Start Single Portfolio -->
			<div class="col-lg-4 col-xl-3 col-md-6 col-sm-6 col-12 gallery__item cat--4">
				<div class="portfolio">
					<div class="thumb">
						<a href="#">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][11]; ?>" alt="portfolio images">
						</a>
						<div class="search">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["banner-imagen"][11]; ?>" data-lightbox="grportimg" data-title="My caption"><i class="far fa-eye"></i></i></a>
						</div>

					</div>
					
				</div>
			</div>
			<!-- End Single Portfolio -->
		</div>
	</div>
</section>

<!-- Map start -->
<section class="wn_contact_area pb--80">
				<!-- <iframe src="https://www.google.com/maps/d/u/0/embed?mid=1TdZQoytPL3E9zzBqTx1h0GfaFqv1YWqX" width="100%" height="614"></iframe> -->
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1881.7423009147667!2d-99.17196422356757!3d19.3914569324304!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff40d077b1df%3A0x3e62dec2f4102225!2sEl%20Desastre%20%7C%20Caf%C3%A9%20%2B%20Libros!5e0!3m2!1ses!2smx!4v1643942217943!5m2!1ses!2smx" width="100%" height="614" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</section>
<!-- Map end -->
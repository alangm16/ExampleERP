<style>
	.maps iframe, h2 {
		margin:auto !important;
	}
</style>
<section class="intro-wrapper">
	<div class="swiper-container swiper-theme nav-inner pg-inner swiper-nav-lg animation-slider pg-xxl-hide pg-show nav-xxl-show nav-hide" data-swiper-options="{
		'slidesPerView': 1,
		'breakpoints': {
		'1500': {
		'nav': true,
		'dots': false
		}
		},
		'autoplay': {
		'delay': 9000,
		'disableOnInteraction': false
		}
		}">
		<div class="swiper-wrapper row gutter-no cols-1">
			<div class="swiper-slide banner banner-fixed intro-slide intro-slide1" style="background-image: linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.25)), url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-carrusel-1"][0]; ?>);">
				<div class="container">
					<div class="banner-content y-50 d-inline-block">
						<div class="slide-animate" data-animation-options="{
							'name': 'flipInY', 'duration': '1s'
							}">
							<h5 class="banner-subtitle text-uppercase font-weight-bold ls-10"> <?php echo $SECCIONES["INICIO"]["titulo-carrusel-1"][0]; ?>
							</h5>
							<h3 class="banner-title font-weight-normal ls-25 text-white text-shadow-black">
								<strong><?php echo $SECCIONES["INICIO"]["txt-llam-carrusel-1"][0]; ?></strong><br> <?php echo $SECCIONES["INICIO"]["txt-no-llam-carrusel-1"][0]; ?>

							</h3>
							<p class="ls-25 text-shadow-black" style="color: white; font-weight: 600;"><?php echo $SECCIONES["INICIO"]["desc-carrusel-1"][0]; ?> <strong class="text-secondary font-weight-bold" style="color: white !important;"><?php echo $SECCIONES["INICIO"]["precio-carrusel-1"][0]; ?></strong></p>
							<a href="<?php echo $ref_rel;?>tienda" class="btn btn-dark btn-outline btn-rounded btn-icon-right">
								<?php echo $SECCIONES["INICIO"]["txt-btn-carrusel-1"][0]; ?><i class="w-icon-long-arrow-right"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
			<div class="swiper-slide banner banner-fixed intro-slide intro-slide2" style="background-image: linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.25)), url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-carrusel-2-1"][0]; ?>);">
				<div class="container">
					<figure class="floating-item slide-animate" data-animation-options="{
						'name': 'fadeInDownShorter', 'duration': '1s'
						}" data-options="{'relativeInput':false,'clipRelativeInput':false,'invertX':true,'invertY':true}" data-child-depth="0.2">
						<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-carrusel-2-2"][0]; ?>" alt="Ski" width="460" height="439" />
					</figure>
					<div class="banner-content d-inline-block text-left y-50">
						<div class="slide-animate">
							<h5 class="banner-subtitle text-primary font-weight-bold" style="color: #002772 !important;"><?php echo $SECCIONES["INICIO"]["titulo-carrusel-2"][0]; ?>
							</h5>
							<h3 class="banner-title text-uppercase text-white mb-0 text-shadow-black"><?php echo $SECCIONES["INICIO"]["txt-llam-carrusel-2"][0]; ?></h3>
							<div class="banner-price-info text-white font-weight-normal text-uppercase ls-50 text-shadow-black">
								<?php echo $SECCIONES["INICIO"]["desc-carrusel-2"][0]; ?> <strong class="text-secondary"><?php echo $SECCIONES["INICIO"]["precio-carrusel-2"][0]; ?></strong>
							</div>
							<a href="<?php echo $ref_rel;?>tienda" class="btn btn-white btn-outline btn-rounded btn-icon-right text-shadow-black">
								<?php echo $SECCIONES["INICIO"]["txt-btn-carrusel-2"][0]; ?><i class="w-icon-long-arrow-right"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
			<div class="swiper-slide banner banner-fixed intro-slide intro-slide3" style="background-image: linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.25)), url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-carrusel-3"][0]; ?>);">
				<div class="container text-right">
					<div class="banner-content d-inline-block y-50">
						<div class="slide-animate" data-animation-options="{
							'name': 'fadeInLeftShorter', 'duration': '1s'
							}">
							<h5 class="banner-subtitle text-primary text-uppercase ls-10 font-weight-bold"><?php echo $SECCIONES["INICIO"]["titulo-carrusel-3"][0]; ?>
							</h5>
							<h3 style="color: white !important;" class="banner-title text-capitalize text-shadow-black"><?php echo $SECCIONES["INICIO"]["desc-carrusel-3"][0]; ?></h3>
							<a href="<?php echo $ref_rel;?>tienda" class="btn btn-dark btn-outline btn-rounded btn-icon-right">
								<?php echo $SECCIONES["INICIO"]["txt-btn-carrusel-3"][0]; ?><i class="w-icon-long-arrow-right"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="swiper-pagination"></div>
		<button class="swiper-button-next"></button>
		<button class="swiper-button-prev"></button>
	</div>
</section>
<div class="container">
	<div class="swiper-container swiper-theme icon-box-wrapper appear-animate br-sm mt-6 mb-10 appear-animate" data-swiper-options="{
		'loop': true,
		'slidesPerView': 1,
		'autoplay': {
		'delay': 6000,
		'disableOnInteraction': false
		},
		'breakpoints': {
		'576': {
		'slidesPerView': 2
		},
		'768': {
		'slidesPerView': 3
		},
		'992': {
		'slidesPerView': 3
		},
		'1200': {
		'slidesPerView': 3
		}
		}
		}">
		<div class="swiper-wrapper row cols-md-4 cols-sm-3 cols-1">
			<div class="swiper-slide icon-box icon-box-side text-dark">
				<span class="icon-box-icon icon-shipping">
					<i class="w-icon-truck"></i>
				</span>
				<div class="icon-box-content">
					<h4 class="icon-box-title ls-normal"><?php echo $SECCIONES["INICIO"]["titulo-inf-1"][0]; ?></h4>
					<p class="text-default"><?php echo $SECCIONES["INICIO"]["desc-inf-1"][0]; ?></p>
				</div>
			</div>
			<div class="swiper-slide icon-box icon-box-side text-dark">
				<span class="icon-box-icon icon-payment">
					<i class="w-icon-bag"></i>
				</span>
				<div class="icon-box-content">
					<h4 class="icon-box-title ls-normal"><?php echo $SECCIONES["INICIO"]["titulo-inf-2"][0]; ?></h4>
					<p class="text-default"><?php echo $SECCIONES["INICIO"]["desc-inf-2"][0]; ?></p>
				</div>
			</div>
			<!-- <div class="swiper-slide icon-box icon-box-side text-dark icon-box-money">
				<span class="icon-box-icon icon-money">
					<i class="w-icon-money"></i>
				</span>
				<div class="icon-box-content">
					<h4 class="icon-box-title ls-normal"><?php echo $SECCIONES["INICIO"]["titulo-inf-3"][0]; ?></h4>
					<p class="text-default"><?php echo $SECCIONES["INICIO"]["desc-inf-3"][0]; ?></p>
				</div>
			</div> -->
			<div class="swiper-slide icon-box icon-box-side text-dark icon-box-chat">
				<span class="icon-box-icon icon-chat">
					<i class="w-icon-chat"></i>
				</span>
				<div class="icon-box-content">
					<h4 class="icon-box-title ls-normal"><?php echo $SECCIONES["INICIO"]["titulo-inf-4"][0]; ?></h4>
					<p class="text-default"><?php echo $SECCIONES["INICIO"]["desc-inf-4"][0]; ?></p>
				</div>
			</div>
		</div>
	</div>
	<!-- End of Iocn Box Wrapper -->
	<div class="swiper-container swiper-theme category-banner-3cols pt-2 pb-2 mb-10 appear-animate" style="margin: auto;" data-swiper-options="{
		'spaceBetween': 20,
		'slidesPerView': 1,
		'breakpoints': {
		'576': {
		'slidesPerView': 2
		},
		'992': {
		'slidesPerView': 3
		}
		}
		}">
		<div class="swiper-wrapper row cols-lg-3 cols-sm-2 cols-1">
			<div class="swiper-slide banner banner-fixed category-banner">
				<figure class="br-sm banner-cat">
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Img-ten-1"][0]; ?>" alt="Category Banner" style="background-color: #4F4B48;" />
				</figure>
				<div class="banner-content text-shadow-black">
					<h3 class="banner-title text-white ">
						<?php echo $SECCIONES["INICIO"]["titulo-ten-1"][0]; ?><br><span class="text-normal"><?php echo $SECCIONES["INICIO"]["dep-ten-1"][0]; ?></span>
					</h3>
					<a href="./tienda-nuevos-productos?c=NUEVOS+PRODUCTOS" class="btn btn-white btn-link btn-underline btn-icon-right">
						<?php echo $SECCIONES["INICIO"]["btn-ten-1"][0]; ?><i class="w-icon-long-arrow-right"></i>
					</a>
				</div>
			</div>
			<!-- End of Category Banner -->
			<div class="swiper-slide banner banner-fixed category-banner">
				<figure class="br-sm banner-cat">
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Img-ten-2"][0]; ?>" alt="Category Banner" style="background-color: #A3A3A3;" />
				</figure>
				<div class="banner-content text-shadow-black">
					<h3 class="banner-title text-white ls-25">
						<?php echo $SECCIONES["INICIO"]["titulo-ten-2"][0]; ?><br><span class="ls-normal"><?php echo $SECCIONES["INICIO"]["dep-ten-2"][0]; ?></span>
					</h3>
					<a href="<?php echo $ref_rel;?>tienda" class="btn btn-white btn-link btn-underline btn-icon-right">
						<?php echo $SECCIONES["INICIO"]["btn-ten-2"][0]; ?><i class="w-icon-long-arrow-right"></i>
					</a>
				</div>
			</div>
			<!-- End of Category Banner -->
			<div class="swiper-slide banner banner-fixed category-banner">
				<figure class="br-sm banner-cat">
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Img-ten-3"][0]; ?>" alt="Category Banner" style="background-color: #151A1E;" />
				</figure>
				<div class="banner-content text-shadow-black">
					<h3 class="banner-title text-white">
						<?php echo $SECCIONES["INICIO"]["titulo-ten-3"][0]; ?><br><span><?php echo $SECCIONES["INICIO"]["dep-ten-3"][0]; ?></span>
					</h3>
					<a href="<?php echo $ref_rel;?>tienda" class="btn btn-white btn-link btn-underline btn-icon-right">
						<?php echo $SECCIONES["INICIO"]["btn-ten-3"][0]; ?><i class="w-icon-long-arrow-right"></i>
					</a>
				</div>
			</div>
			<!-- End of Category Banner -->
		</div>
		<div class="swiper-pagination"></div>
	</div>
	<!-- End of Category Banner 3Cols -->
	<h2 class="title mb-5 appear-animate"><?php echo $SECCIONES["INICIO"]["titulo-cat"][0]; ?></h2>


	<div class="swiper-container swiper-theme shadow-swiper category-wrapper appear-animate" data-swiper-options="{
		'spaceBetween': 20,
		'slidesPerView': 2,
		'breakpoints': {
		'576': {
		'slidesPerView': 3
		},
		'768': {
		'slidesPerView': 3
		},
		'992': {
		'slidesPerView': 4
		},
		'1200': {
		'slidesPerView': 4
		}
		}
		}">
		<div class="swiper-wrapper row cols-xl-6 cols-lg-5 cols-md-4 cols-sm-3 cols-2">
			<div class="swiper-slide category category-ellipse">
				<figure class="category-media">
					<a href="<?=$ref_rel?>tienda?c=1">
						<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-1"][0]; ?> alt="Categroy" style="background-color: #5C92C0;" />
					</a>
				</figure>
				<div class="category-content">
					<h4 class="category-name">
						<a href="<?=$ref_rel?>tienda?c=1"><?php echo $SECCIONES["INICIO"]["titulo-cat-1"][0]; ?></a>
					</h4>
				</div>
			</div>
			<div class="swiper-slide category category-ellipse">
				<figure class="category-media">
					<a href="<?=$ref_rel?>tienda?c=2">
						<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-2"][0]; ?> alt="Categroy" style="background-color: #B8BDC1;" />
					</a>
				</figure>
				<div class="category-content">
					<h4 class="category-name">
						<a href="<?=$ref_rel?>tienda?c=2"><?php echo $SECCIONES["INICIO"]["titulo-cat-2"][0]; ?></a>
					</h4>
				</div>
			</div>
			<div class="swiper-slide category category-ellipse">
				<figure class="category-media">
					<a href="<?=$ref_rel?>tienda?c=3">
						<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-3"][0]; ?> alt="Categroy" style="background-color: #99C4CA;" />
					</a>
				</figure>
				<div class="category-content">
					<h4 class="category-name">
						<a href="<?=$ref_rel?>tienda?c=3"><?php echo $SECCIONES["INICIO"]["titulo-cat-3"][0]; ?></a>
					</h4>
				</div>
			</div>
			<div class="swiper-slide category category-ellipse">
				<figure class="category-media">
					<a href="<?=$ref_rel?>tienda?c=4">
						<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-4"][0]; ?> alt="Categroy" style="background-color: #4E5B63;" />
					</a>
				</figure>
				<div class="category-content">
					<h4 class="category-name">
						<a href="<?=$ref_rel?>tienda?c=4"><?php echo $SECCIONES["INICIO"]["titulo-cat-4"][0]; ?></a>
					</h4>
				</div>
			</div>
			<!-- <div class="swiper-slide category category-ellipse">
				<figure class="category-media">
					<a href="<?=$ref_rel?>tienda?c=5">
						<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-5"][0]; ?> alt="Categroy" style="background-color: #D3E5EF;" />
					</a>
				</figure>
				<div class="category-content">
					<h4 class="category-name">
						<a href="<?=$ref_rel?>tienda?c=5"><?php echo $SECCIONES["INICIO"]["titulo-cat-5"][0]; ?></a>
					</h4>
				</div>
			</div> -->
		</div>
		<div class="swiper-pagination"></div>
	</div>
	<!-- End Of Shadow Swiper -->

</div>

<div class="page-wrapper">


	<main class="main">

		<div class="page-content become-a-vendor">

			<div class="bg-grey how-trade pt-10 pb-5 pb-lg-10">
				<div class="container mt-2 mt-lg-10 mb-0 mb-lg-10">
					<div class="row align-items-center">
						<div class="col-lg-6 mb-4 mb-lg-0">
							<figure class="br-sm">
								<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cont"][0]; ?>" alt="Banner" width="610" height="520" style="background-color: #C9C8CD;" />
							</figure>
						</div>
						<div class="col-lg-6 pl-lg-8">
							<h4 class="text-primary font-weight-bold ls-25"><?php echo $SECCIONES["INICIO"]["titulo-cont"][0]; ?></h4>
							<h2 class="title text-left"><?php echo $SECCIONES["INICIO"]["subt-cont"][0]; ?></h2>
							<p class="mb-6"><?php echo $SECCIONES["INICIO"]["desc-cont"][0]; ?></p>
							
						</div>
					</div>
					<!-- End of Row -->
				</div>
				<!-- End of Container -->
			</div>
			<!-- End of How Trade -->

			
			<div class="bg-grey pt-2 pt-lg-10 wolmart-sellers pb-10 d-flex maps flex-column">
				<h2 class=" bg-grey title mb-5 appear-animate m-auto">¡Visitanos!</h2>
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3720.4859565167744!2d-86.8208543!3d21.172845900000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f4c2c0900000001%3A0x9799e27f8756e5b2!2sNauticos!5e0!3m2!1sen!2smx!4v1707900564117!5m2!1sen!2smx" width="90%" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				<!-- <div class="container mt-0 mt-lg-10 mb-2 mb-lg-9">
					<h1 class="text-center"><?php echo $SECCIONES["INICIO"]["titulo-test"][0]; ?></h1>
					<div class="row justify-content-center">
						<div class="col-lg-12">
							<div class="swiper">
								<div class="swiper-container swiper-theme" data-swiper-options="{
                                        'spaceBetween': 20,
                                        'slidesPerView': 1,
                                        'loop': true,
                                        'breakpoints': {
                                            '576': {
                                                'slidesPerView': 3
                                            }
                                        }
                                    }">
									<div class="swiper-wrapper row cols-sm-2 carrusel-testimoniales">
										<div class="swiper-slide testimonial-wrap">
											<div class="testimonial testimonial-centered testimonial-boxed bg-white br-sm">
												<div class="testimonial-info">
													<figure class="testimonial-author-thumbnail">
														<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-test-1"][0]; ?>" alt="Testimonial" width="100" height="100" />
													</figure>
													<div class="ratings-container">
														<div class="ratings-full">
															<span class="ratings" style="width: 100%;"></span>
														</div>
													</div>
												</div>
												<blockquote>
													<?php echo $SECCIONES["INICIO"]["opin-test-1"][0]; ?>
												</blockquote>
												<cite class="ls-25">
													<?php echo $SECCIONES["INICIO"]["nom-test-1"][0]; ?><span><?php echo $SECCIONES["INICIO"]["tipo-test-1"][0]; ?></span>
												</cite>
											</div>
										</div>
										<div class="swiper-slide testimonial-wrap">
											<div class="testimonial testimonial-centered testimonial-boxed bg-white br-sm">
												<div class="testimonial-info">
													<figure class="testimonial-author-thumbnail">
														<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-test-2"][0]; ?>" alt="Testimonial" width="100" height="100" />
													</figure>
													<div class="ratings-container">
														<div class="ratings-full">
															<span class="ratings" style="width: 100%;"></span>
														</div>
													</div>
												</div>
												<blockquote>
													<?php echo $SECCIONES["INICIO"]["opin-test-2"][0]; ?>
												</blockquote>
												<cite class="ls-25">
													<?php echo $SECCIONES["INICIO"]["nom-test-2"][0]; ?><span><?php echo $SECCIONES["INICIO"]["tipo-test-2"][0]; ?></span>
												</cite>
											</div>
										</div>
										<div class="swiper-slide testimonial-wrap">
											<div class="testimonial testimonial-centered testimonial-boxed bg-white br-sm">
												<div class=" testimonial-info">
													<figure class="testimonial-author-thumbnail">
														<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-test-3"][0]; ?>" alt="Testimonial" width="100" height="100" />
													</figure>
													<div class="ratings-container">
														<div class="ratings-full">
															<span class="ratings" style="width: 100%;"></span>
														</div>
													</div>
												</div>
												<blockquote>
													<?php echo $SECCIONES["INICIO"]["opin-test-3"][0]; ?>
												</blockquote>
												<cite class="ls-25">
													<?php echo $SECCIONES["INICIO"]["nom-test-3"][0]; ?><span><?php echo $SECCIONES["INICIO"]["tipo-test-3"][0]; ?></span>
												</cite>
											</div>
										</div>
									</div>
									<div class="swiper-testimonials swiper-pagination "></div>
								</div>
							</div>
						</div>
					</div>
				</div> -->
				<!-- End of Container -->
			</div>
			<!-- End of Wolamrt Sellers -->

		</div>
		<!-- End of Page Content -->
	</main>
	<!-- End of Main -->


</div>
<!-- End of Page Wrapper -->

<!-- Plugin JS File -->
<script src="./assets/vendor/jquery/jquery.min.js"></script>
<script src="./assets/vendor/floating-parallax/parallax.min.js"></script>
<script src="./assets/vendor/jquery.plugin/jquery.plugin.min.js"></script>
<script src="./assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="./assets/vendor/isotope/isotope.pkgd.min.js"></script>
<script src="./assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="./assets/vendor/jquery.countdown/jquery.countdown.min.js"></script>
<script src="./assets/vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="./assets/vendor/zoom/jquery.zoom.js"></script>

<!-- Main JS -->
<script src="./assets/js/main.min.js"></script>
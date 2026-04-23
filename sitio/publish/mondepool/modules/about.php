<section class="page-title-section" id="nosotros-titulo">
		<div class="container">
			<div class="row">
				<div class="col-xl-12 text-center">
					<h2 class="text-uppercase text-white mrb-10">Nosotros</h2>
					<ul class="mb-0 justify-content-center">
						<li class="breadcrumb-item"><a href="./inicio" class="text-white">Inicio</a></li>
						<li class="breadcrumb-item text-primary-color">Nosotros</li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- Page Title End -->
	<!-- About Section Start -->
	<section class="about-section pdt-110 pdb-80 bg-center-bottom" data-background="images/bg/ac2.png">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1000ms">
					<div class="about-image">
						<img class="img-full image-link mrb-lg-50 mrt-5" src="<?php echo $global_public_repo . '/' . $SECCIONES["Nosotros"]["nosotros-mision-imagen"][0]; ?>" alt="">
					</div>
				</div>
				<div class="col-md-12 col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1000ms" style="margin-top:80px;">
					<h2 class="mrb-25">MISIÓN</h2>
					<p><?php echo $SECCIONES["Nosotros"]["nosotros-mision"][0]; ?></p>
					<!-- <a href="#" class="cs-btn-one btn-lg mrt-30">About Us</a> -->
				</div>
			</div>

			<div class="row">
				<div class="col-md-12 col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1000ms" style="margin-top:120px;">
					<h2 class="mrb-25">Visión</h2>
					<p><?php echo $SECCIONES["Nosotros"]["nosotros-vision"][0]; ?></p>
					<!-- <a href="#" class="cs-btn-one btn-lg mrt-30">About Us</a> -->
				</div>
				<div class="col-md-12 col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1000ms">
					<div class="about-image">
						<img class="img-full image-link mrb-lg-50 mrt-5" src="<?php echo $global_public_repo . '/' . $SECCIONES["Nosotros"]["nosotros-vision-imagen"][0]; ?>" alt="">
					</div>
				</div>
			</div>
				<!-- Sección pendiene Características sin información para reemplazar -->
			<!-- <div class="row mrt-70">
				<div class="col-md-6 col-lg-4 col-xl-4 wow fadeInUp" data-wow-delay="100ms" data-wow-duration="800ms">
					<div class="icon-box mrb-30">
						<div class="icon-box-icon">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Nosotros"]["caracteristica-1-imagen"][0]; ?>" alt="">
						</div>
						<div class="icon-box-content">
							<h4 class="title"><?php echo $SECCIONES["Nosotros"]["caracteristica-1"][0]; ?></h4>
							<p class="description mrb-0"><?php echo $SECCIONES["Nosotros"]["caracteristica-1-descripcion"][0]; ?></p>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-4 col-xl-4 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1200ms">
					<div class="icon-box mrb-30">
						<div class="icon-box-icon">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Nosotros"]["caracteristica-2-imagen"][0]; ?>" alt="">
						</div>
						<div class="icon-box-content">
							<h4 class="title"><?php echo $SECCIONES["Nosotros"]["caracteristica-2"][0]; ?></h4>
							<p class="description mrb-0"><?php echo $SECCIONES["Nosotros"]["caracteristica-2-descripcion"][0]; ?></p>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-4 col-xl-4 wow fadeInUp" data-wow-delay="500ms" data-wow-duration="1400ms">
					<div class="icon-box mrb-30">
						<div class="icon-box-icon">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Nosotros"]["caracteristica-3-imagen"][0]; ?>" alt="">
						</div>
						<div class="icon-box-content">
							<h4 class="title"><?php echo $SECCIONES["Nosotros"]["caracteristica-3"][0]; ?></h4>
							<p class="description mrb-0"><?php echo $SECCIONES["Nosotros"]["caracteristica-3-descripcion"][0]; ?></p>
						</div>
					</div>
				</div>
			</div> -->
				<!-- Sección pendiene Características sin información para reemplazar -->
		</div>
	</section>
	<!-- About Section End -->
	<!-- Testimonials Section Start -->
	 		<!-- Sección pendiene Testimonios sin información para reemplazar -->
	<!-- <section class="pdt-110 pdb-85 bg-secondary-color" data-background="images/bg/dot-map-testimonial.png">
		<div class="section-title text-center">
			<div class="container">
				<div class="row">
					<div class="col"></div>
					<div class="col-lg-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
						<h5 class="text-primary-color text-underline section-icon mrb-15">Opiniones</h5>
						<h2 class="mrb-30 text-white">Opiniones de nuestros clientes</h2>
					</div>
					<div class="col"></div>
				</div>
			</div>
		</div>
		<div class="section-content">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel testimonial-items-3col owl-dot-style-one">
							<?php for ($i = 1; $i <= 6; $i++) {
								echo '
									<div class="testimonial-item">
										<div class="testimonial-content">
											<p class="mrb-0">' . $SECCIONES["Inicio"]["opinion-".$i."-texto"][0] . '</p>
										</div>
										<div class="testimonial-thumb">
											<div class="client-img">
												<img class="img-fluid" src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["opinion-".$i."-foto"][0] . '" alt="testimonial-img">
											</div>
											<div class="client-info">
												<h5 class="name">' . $SECCIONES["Inicio"]["opinion-".$i."-nombre"][0] . '</h5>
												<span class="designation">' . $SECCIONES["Inicio"]["opinion-".$i."-rol"][0] . '</span>
											</div>
										</div>
									</div>
								';
							} ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> -->
			<!-- Sección pendiene Testimonios sin información para reemplazar -->
	<!-- Testimonials Section End -->
	<!-- Team Section Start -->
	<!-- <section class="section-team pdt-105 pdb-60" data-background="images/bg/pattern3.png">
		<div class="section-title text-center wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
			<div class="container">
				<div class="row">
					<div class="col"></div>
					<div class="col-xl-6">
						<div class="section-title-block">
							<h5 class="text-primary-color text-underline section-icon mrb-15">Meet Our Team</h5>
							<h2>We Have a Professional Consulting Team</h2>
						</div>
					</div>
					<div class="col"></div>
				</div>
			</div>
		</div>
		<div class="section-content">
			<div class="container">
				<div class="row">
					<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="500ms">
						<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
							<div class="team-upper-part">
								<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team1.jpg" alt="">
								<div class="overlay">
									<ul class="social-list vertical-style list-sm">
										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="team-bottom-part text-center">
								<h4 class="team-title mrb-5"><a href="page-single-team.html">Jack Mehoff</a></h4>
								<h6 class="designation">Engineer</h6>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="500ms">
						<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
							<div class="team-upper-part">
								<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team2.jpg" alt="">
								<div class="overlay">
									<ul class="social-list vertical-style list-sm">
										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="team-bottom-part text-center">
								<h4 class="team-title mrb-5"><a href="page-single-team.html">Sebastian Turner</a></h4>
								<h6 class="designation">Engineer</h6>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="500ms">
						<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
							<div class="team-upper-part">
								<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team3.jpg" alt="">
								<div class="overlay">
									<ul class="social-list vertical-style list-sm">
										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="team-bottom-part text-center">
								<h4 class="team-title mrb-5"><a href="page-single-team.html">George Wilson</a></h4>
								<h6 class="designation">Engineer</h6>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="500ms">
						<div class="team-block mrb-60 mrb-lg-70">
							<div class="team-upper-part">
								<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team4.jpg" alt="">
								<div class="overlay">
									<ul class="social-list vertical-style list-sm">
										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="team-bottom-part text-center">
								<h4 class="team-title mrb-5"><a href="page-single-team.html">Holden McGroin</a></h4>
								<h6 class="designation">Engineer</h6>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> -->
	<!-- Team Section End -->
	
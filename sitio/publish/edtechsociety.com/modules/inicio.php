<div ng-controller="inicio_controller" ng-init="init();">

	<!-- Slider Section -->
	<section id="inicio" class="slider-section" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-fondo"][0]; ?>)">
		<div class="main-slider-carousel owl-carousel owl-theme">
	        
	        <div class="slide">
				<div class="auto-container">
					<div class="row clearfix">
								
						<!-- Content Column -->
						<div class="content-column col-lg-6 col-md-12 col-sm-12">
							<div class="inner-column">
								<h1><?php echo $SECCIONES["PRINCIPAL"]["banner-titulo"][0]; ?></h1>
								<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["banner-resumen"][0]; ?></div>
								<div class="btns-box">
									<a href="#quienes-somos" class="theme-btn btn-style-four"><span class="txt">Leer más<i class="fa fa-angle-right"></i></span></a>
									<!-- <a href="course.html" class="theme-btn btn-style-five"><span class="txt">All Courses <i class="fa fa-angle-right"></i></span></a> -->
								</div>
							</div>
						</div>
						
						<!-- Image Column -->
						<div class="image-column col-lg-6 col-md-12 col-sm-12">
							<div class="inner-column">
								<div class="image">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][0]; ?>" alt="" />
								</div>
							</div>
						</div>
						
					</div>
				</div>
			</div>

		</div>
	</section>
	<!-- End Banner Section -->

	<!-- Education Section Two -->
	<section id="quienes-somos" class="education-section-two">
		<div class="auto-container">
			<div class="row clearfix">
				
				<!-- Image Column -->
				<div class="image-column col-lg-5 col-md-12 col-sm-12">
					<div class="inner-column">
						<div class="image titlt" data-tilt data-tilt-max="4">
							<a href="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["quienes-somos-imagen"][0]; ?>" data-caption="" class="">
								<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["quienes-somos-imagen"][0]; ?>" alt="" />
							</a>
						</div>
					</div>
				</div>
				
				<!-- Content Column -->
				<div class="content-column col-lg-7 col-md-12 col-sm-12">
					<div class="inner-column">
						<h2><?php echo $SECCIONES["PRINCIPAL"]["quienes-somos-titulo"][0]; ?></h2>
						<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["quienes-somos-resumen"][0]; ?></div>
						<!-- <a href="course.html" class="theme-btn btn-style-six"><span class="txt">Learn More</span></a> -->
					</div>
				</div>
				
			</div>
		</div>
	</section>
	<!-- End Education Section Two -->

	<section class="video-section" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["video-imagen"][0]; ?>)">
		<div class="auto-container">
			<a href="<?php echo $SECCIONES["PRINCIPAL"]["video-youtube"][0]; ?>" class="lightbox-image video-box"><span class="fa fa-play"><i class="ripple"></i></span></a>
			<h4><?php echo $SECCIONES["PRINCIPAL"]["video-titulo"][0]; ?></h4>
		</div>
	</section>

	<!-- Events Section -->
	<section id="servicios" class="events-section">
		<div class="auto-container">
			<div class="pattern-layer" style="background-image:url(assets/images/icons/dotted-layer-3.png)"></div>
			<div class="pattern-layer-two" style="background-image:url(assets/images/icons/icon-5.png)"></div>
			<!-- Sec Title -->
			<div class="sec-title style-two text-center">
				<h2><?php echo $SECCIONES["PRINCIPAL"]["servicios-titulo"][0]; ?></h2>
				<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["servicios-texto"][0]; ?></div>
			</div>
			<div class="row clearfix">
				
				<!-- Event Block Two -->
				<div class="event-block-two col-lg-6 col-md-12 col-sm-12">
					<div class="inner-box">
						<div class="servicios-image">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["servicio-imagen"][0]; ?>" alt="" />
						</div>
						<div class="clearfix"></div>
						<br>
						<h4><a><?php echo $SECCIONES["PRINCIPAL"]["servicio-titulo"][0]; ?></a></h4>
						<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["servicio-texto"][0]; ?></div>
					</div>
				</div>
				
				<!-- Event Block Two -->
				<div class="event-block-two col-lg-6 col-md-12 col-sm-12">
					<div class="inner-box">
						<div class="servicios-image">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["servicio-imagen"][1]; ?>" alt="" />
						</div>
						<div class="clearfix"></div>
						<br>
						<h4><a><?php echo $SECCIONES["PRINCIPAL"]["servicio-titulo"][1]; ?></a></h4>
						<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["servicio-texto"][1]; ?></div>
					</div>
				</div>
				
				<!-- Event Block Two -->
				<div class="event-block-two col-lg-6 col-md-12 col-sm-12">
					<div class="inner-box">
						<div class="servicios-image">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["servicio-imagen"][2]; ?>" alt="" />
						</div>
						<div class="clearfix"></div>
						<br>
						<h4><a><?php echo $SECCIONES["PRINCIPAL"]["servicio-titulo"][2]; ?></a></h4>
						<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["servicio-texto"][2]; ?></div>
					</div>>
				</div>
				
				<!-- Event Block Two -->
				<div class="event-block-two col-lg-6 col-md-12 col-sm-12">
					<div class="inner-box">
						<div class="servicios-image">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["servicio-imagen"][3]; ?>" alt="" />
						</div>
						<div class="clearfix"></div>
						<br>
						<h4><a><?php echo $SECCIONES["PRINCIPAL"]["servicio-titulo"][3]; ?></a></h4>
						<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["servicio-texto"][3]; ?></div>
					</div>
				</div>
				
			</div>
			
		</div>
	</section>
	<!-- End Events Section -->

	<section class="education-section-four">
		<div class="auto-container">
			<div class="row clearfix">
				
				<!-- Content Column -->
				<div class="content-column col-lg-6 col-md-12 col-sm-12">
					<div class="inner-column">
						<h2><?php echo $SECCIONES["PRINCIPAL"]["por-que-elegirnos-titulo"][0]; ?></h2>
						<div class="text">
							<?php echo $SECCIONES["PRINCIPAL"]["por-que-elegirnos-resumen"][0]; ?>
						</div>
						<!-- <a href="course.html" class="theme-btn btn-style-six"><span class="txt">Discover Now</span></a> -->
					</div>
				</div>
				
				<!-- Image Column -->
				<div class="image-column col-lg-5 col-md-12 col-sm-12">
					<div class="inner-column">
						<div class="image titlt" data-tilt="" data-tilt-max="2" style="will-change: transform; transform: perspective(300px) rotateX(0deg) rotateY(0deg);">
							<a data-fancybox="education-2" data-caption="" class=""><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["por-que-elegirnos-imagen"][0]; ?>" alt=""></a>
						</div>
					</div>
				</div>
				
			</div>
		</div>
	</section>


	<section id="membresias" class="pricing-section price-page-section">
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title style-two text-center">
				<h2><?php echo $SECCIONES["PRINCIPAL"]["membresias-titulo"][0]; ?></h2>
				<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["membresias-texto"][0]; ?></div>
			</div>
			
			<div class="pricing-tabs tabs-box">
	            
				<!-- Tab Btns -->
				<!-- <ul class="tab-buttons clearfix">
					<li data-tab="#prod-monthly" class="tab-btn active-btn">Mensual</li>
					<li data-tab="#prod-yearly" class="tab-btn">Anual</li>
				</ul> -->
				
				
				<!--Tabs Container-->
				<div class="tabs-content">
					
					<!--Tab-->
					<div class="tab active-tab" id="prod-monthly">
						<div class="content">
							<div class="row clearfix">
								
								<!-- Price Block -->
								<div class="price-block style-two col-lg-4 col-md-6 col-sm-12">
									<div class="inner-box">
										<div class="icon-box">
											<span class="icon">
												<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["membresia-imagen"][0]; ?>" alt="">
											</span>
										</div>
										<h3><?php echo $SECCIONES["PRINCIPAL"]["membresia-titulo"][0]; ?></h3>
										<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["membresia-texto"][0]; ?></div>
										<a href="./assets/images/edtech/membresias-edtech.jpg" data-fancybox="education" data-caption="" class="theme-btn btn-style-eight">
											<span class="txt">Ver detalle</span>
										</a>
										<!-- <div class="price">$300 <span>por mes</span></div> -->
									</div>
								</div>
								
								<!-- Price Block -->
								<div class="price-block style-two col-lg-4 col-md-6 col-sm-12">
									<div class="inner-box">
										<div class="icon-box">
											<span class="icon">
												<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["membresia-imagen"][1]; ?>" alt="">
											</span>
										</div>
										<h3><?php echo $SECCIONES["PRINCIPAL"]["membresia-titulo"][1]; ?></h3>
										<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["membresia-texto"][1]; ?></div>
										<a href="./assets/images/edtech/membresias-edtech.jpg" data-fancybox="education" data-caption="" class="theme-btn btn-style-eight">
											<span class="txt">Ver detalle</span>
										</a>
										<!-- <div class="price">$300 <span>por mes</span></div> -->
									</div>
								</div>
								
								<!-- Price Block -->
								<div class="price-block style-two col-lg-4 col-md-6 col-sm-12">
									<div class="inner-box">
										<div class="icon-box">
											<span class="icon">
												<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["membresia-imagen"][2]; ?>" alt="">
											</span>
										</div>
										<h3><?php echo $SECCIONES["PRINCIPAL"]["membresia-titulo"][2]; ?></h3>
										<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["membresia-texto"][2]; ?></div>
										<a href="./assets/images/edtech/membresias-edtech.jpg" data-fancybox="education" data-caption="" class="theme-btn btn-style-eight">
											<span class="txt">Ver detalle</span>
										</a>
										<!-- <div class="price">$300 <span>por mes</span></div> -->
									</div>
								</div>
								
							</div>
						</div>
					</div>
					
					
				</div>
				
			</div>
			
		</div>
	</section>


	<!-- Nuestra Red -->
	<section id="nuestrared" class="testimonial-section-two">
		<div class="pattern-layer" style="background-image:url(assets/images/icons/dotted-layer-3.png)"></div>
		<div class="pattern-layer-two" style="background-image:url(assets/images/icons/icon-5.png)"></div>
		<div class="auto-container">
			<div class="sec-title style-two centered">
				<h2><?php echo $SECCIONES["PRINCIPAL"]["nuestra-red-titulo"][0]; ?></h2>
				<div class="text"><?php echo $SECCIONES["PRINCIPAL"]["nuestra-red-texto"][0]; ?></div>
			</div>
			
			<div class="testimonial-carousel owl-carousel owl-theme">
				<div class="testimonial-block-two">
					<a href="<?php echo $SECCIONES["PRINCIPAL"]["nuestra-red-link"][0]; ?>" target="_blank">
						<img style="width: 90%; height: 50px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["nuestra-red-imagen"][0]; ?>" alt="" />
					</a>
				</div>
				<div class="testimonial-block-two">
					<a href="<?php echo $SECCIONES["PRINCIPAL"]["nuestra-red-link"][1]; ?>" target="_blank">
						<img style="width: 90%; height: 50px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["nuestra-red-imagen"][1]; ?>" alt="" />
					</a>
				</div>
				<div class="testimonial-block-two">
					<a href="<?php echo $SECCIONES["PRINCIPAL"]["nuestra-red-link"][2]; ?>" target="_blank">
						<img style="width: 90%; height: 50px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["nuestra-red-imagen"][2]; ?>" alt="" />
					</a>
				</div>
				<div class="testimonial-block-two">
					<a href="<?php echo $SECCIONES["PRINCIPAL"]["nuestra-red-link"][3]; ?>" target="_blank">
						<img style="width: 90%; height: 50px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["nuestra-red-imagen"][3]; ?>" alt="" />
					</a>
				</div>
				
			</div>
			
		</div>
	</section>
	<!-- End Nuestra Red -->

	<!-- Contacto -->
	<section id="contacto" class="contact-page-section">
		<div class="patern-layer-one paroller" data-paroller-factor="0.40" data-paroller-factor-lg="0.20" data-paroller-type="foreground" data-paroller-direction="vertical" style="background-image: url(&quot;assets&quot;images/icons/icon-1.png&quot;); transform: translateY(-117px); transition: transform 0s linear 0s; will-change: transform;"></div>
		<div class="patern-layer-two paroller" data-paroller-factor="0.40" data-paroller-factor-lg="-0.20" data-paroller-type="foreground" data-paroller-direction="vertical" style="background-image: url(&quot;assets&quot;images/icons/icon-2.png&quot;); transform: translateY(-53px); transition: transform 0s linear 0s; will-change: transform;"></div>
		<div class="auto-container">
			<div class="inner-container">
				<!-- Sec Title -->
				<div class="sec-title centered">
					<h2>Contáctanos</h2>
				</div>
				
				<!-- Contact Form -->
				<div class="contact-form">
				
					<!-- Profile Form -->
					<form method="post" action="-" id="contact-form" novalidate="novalidate">
						<div class="row clearfix">
							
							<div class="col-lg-6 col-md-6 col-sm-12 form-group">
								<input id="txt-nombre"  type="text" placeholder="Nombre*" required="">
							</div>
							
							<div class="col-lg-6 col-md-6 col-sm-12 form-group">
								<input id="txt-apellidos"  type="text" placeholder="Apellidos*" required="">
							</div>
							
							<div class="col-lg-6 col-md-6 col-sm-12 form-group">
								<input id="txt-email"  type="email" placeholder="Email*" required="">
							</div>
							
							<div class="col-lg-6 col-md-6 col-sm-12 form-group">
								<input id="txt-celular"  type="text" placeholder="Teléfono (opcional)">
							</div>
							
							<div class="col-lg-12 col-md-12 col-sm-12 form-group">
								<textarea id="txt-mensaje" class="" placeholder="Escríbenos tus comentarios, dudas u opiniones."></textarea>
							</div>
							
							<div class="col-lg-12 col-md-12 col-sm-12 form-group text-right">
								<button class="theme-btn btn-style-three" type="button" ng-click="btn_contacto();">
									<span class="txt">Enviar mensaje <i class="fa fa-angle-right"></i></span>
								</button>
							</div>
							
						</div>
					</form>
						
				</div>
				
			</div>
			
		</div>
	</section>
	<!-- End Contacto -->

</div>
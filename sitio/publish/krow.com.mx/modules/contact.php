<div id="vue-content">
	<section id="contacto">
		<!-- Page Title -->
		<section class="page-title"
			style="background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["Contacto"]["Contacto-1-foto"][0]; ?>); background-position: center center; background-size: cover; ">
			<!-- <section class="page-title"
		style="background-image:url(assets/images/background/46.jpg); background-position: center center; background-size: cover; "> -->
			<div class="auto-container">
				<div class="content">
					<h2><?php echo $SECCIONES["Contacto"]["Contacto-1-introduccion"][0]; ?></h2>
					<!-- <h2>Contacto</h2> -->
					<div class="text"><?php echo $SECCIONES["Contacto"]["Contacto-1-descripcion"][0]; ?></div>
					<!-- <div class="text">Estamos aquí para ayudarte. No dudes en ponerte en contacto con nosotros para
					cualquier
					duda o consulta.</div> -->
					<ul class="page-breadcrumb">
						<li><a href="#">Inicio</a></li>
						<li><?php echo $SECCIONES["Contacto"]["Contacto-1-ruta"][0]; ?></li>
						<!-- <li>Contacto</li> -->
					</ul>
				</div>
			</div>
		</section>
		<!-- End Page Title -->

		<!-- Map Section
	<section class="map-section">
		Map Outer
		<div class="map-outer">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3734.6874108529614!2d-100.39662039999999!3d20.600819299999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d35ad8265ce979%3A0x13d5839bd6d521d0!2sC.%20H%C3%A9roe%20de%20Nacozari%2025B%2C%20Centro%2C%2076165%20Santiago%20de%20Quer%C3%A9taro%2C%20Qro.!5e0!3m2!1ses-419!2smx!4v1725057692883!5m2!1ses-419!2smx" width="800" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
			</iframe>
		</div>
	</section>
	End Map Section -->

		<!-- Team Section -->
		<section class="contact-form-section style-two">
			<div class="auto-container">
				<!-- Title Box -->
				<div class="sec-title centered">
					<div class="inner-title">
						<div class="title"><?php echo $SECCIONES["Contacto"]["Formulario-1-titulo"][0]; ?></div>
						<!-- <div class="title">Contacto KROW</div> -->
						<h2><?php echo $SECCIONES["Contacto"]["Formulario-1-subtitulo"][0]; ?></h2>
						<!-- <h2>Hablemos sobre tus necesidades .</h2> -->
					</div>
					<div class="text">
						<?php echo $SECCIONES["Contacto"]["Formulario-1-descripcion"][0]; ?>
					</div>
					<!-- <div class="text">En <em>KROW</em>, estamos aquí para ayudarte. Contáctanos para conocer más sobre
					nuestros
					espacios, agendar una
					visita o resolver cualquier consulta. Estamos a solo un mensaje o llamada de distancia, listos para
					apoyarte en tu
					camino al éxito.</div> -->
				</div>


				<!-- Contact Form -->
				<div class="contact-form">

					<!--Contact Form-->
					<form @submit="enviar_mensaje">
						<div class="row clearfix">
							<div class="form-group col-lg-6 col-md-6 col-sm-12">
								<input id="contact-name" type="text" name="name" ref="contactName" placeholder="Nombre">
							</div>

							<div class="form-group col-lg-6 col-md-6 col-sm-12">
								<input id="contact-email" type="email" name="email" ref="contactEmail"
									placeholder="e.j. krow@gmail.com">
							</div>
							<!-- 
						<div class="form-group col-lg-6 col-md-6 col-sm-12">
							<input type="text" name="text" placeholder="Concepto de Interés" required="">
						</div> -->
							<div class="form-group col-lg-6 col-md-6 col-sm-12">
								<input id="contact-phone" type="text" name="phone" ref="contactPhone"
									placeholder="(555) 555-5555">
							</div>

							<div class="form-group col-lg-12 col-md-12 col-sm-12">
								<textarea id="contact-message" name="message" ref="contactMessage"
									placeholder="Tu mensaje"></textarea>
							</div>

							<div class="form-group text-center col-lg-12 col-md-12 col-sm-12">
								<button class="theme-btn btn-style-one" type="submit" name="submit-form">Enviar</button>
							</div>
						</div>
					</form>
				</div>

			</div>
		</section>
		<!-- End Contact Form Section -->

		<!-- Contact Info Section -->
		<section class="contact-info-section style-two">
			<div class="auto-container">
				<div class="row clearfix">

					<div class="column col-lg-6 col-md-12 col-sm-12">
						<!-- Sec Title -->
						<div class="sec-title style-three">
							<div class="inner-title">
								<h2><?php echo $SECCIONES["Contacto"]["Informacion-1-titulo"][0]; ?></h2>
								<!-- <h2>Tu próximo paso comienza aquí</h2> -->
								<div class="text"><?php echo $SECCIONES["Contacto"]["Informacion-1-subtitulo"][0]; ?>
								</div>
								<!-- <div class="text">Contáctanos y descubre cómo podemos ayudarte en KROW.</div> -->
							</div>
						</div>

					</div>

					<div class="column col-lg-6 col-md-12 col-sm-12">
						<ul class="list-style-two">
							<li><span class="icon icon-pin"></span> <i>Dirección:
								</i><?php echo $SECCIONES["Contacto"]["Direccion-1"][0]; ?></li>
							<!-- <li><span class="icon icon-pin"></span> <i>Dirección: </i>C. Héroe de Nacozari 25B, Centro,
							76000
							Santiago de Querétaro, Qro.</li> -->
							<li><span class="icon icon-call-in"></span> <i>Telefono: </i><a
									href="tel:4422243559"><?php echo $SECCIONES["Contacto"]["Telefono-1"][0]; ?></a> -
								WhatsApp: <a
									href="tel:4425868538"><?php echo $SECCIONES["Contacto"]["Whatsapp-1"][0]; ?></a>
							</li>
							<!-- <li><span class="icon icon-call-in"></span> <i>Telefono: </i><a href="tel:4422243559">(442) 224
								3559</a> - WhatsApp: <a href="tel:4425868538">(442) 586 8538</a></li> -->
							<li><span class="icon icon-envelope"></span> <i>Email: </i><a
									href="mailto:hi@krow-work.mx"><?php echo $SECCIONES["Contacto"]["Email-1"][0]; ?></a>
							</li>
							<!-- <li><span class="icon icon-envelope"></span> <i>Email: </i><a
								href="mailto:hi@krow-work.mx">hi@krow-work.mx</a></li> -->
						</ul>
					</div>

				</div>

				<div class="social-box">

					<a href="https://www.facebook.com/krowworkmx"><span class="fab fa-facebook-f"></span></a>
					<a href="https://www.instagram.com/krowworkmx"><span class="fab fa-instagram"></span></a>

				</div>
			</div>
		</section>
		<!-- End Contact Info Section -->


		<!-- Newsletter Section 

	<section class="newsletter-section">
		<div class="pattern-layer" style="background-image:url(<?php echo $ref_rel; ?>assets/images/background/pattern-7.png)"></div>
		<div class="auto-container">
			<div class="row clearfix">
				 Title Column 
				<div class="title-column col-lg-5 col-md-12 col-sm-12">
					<div class="inner-column">
						<h2>INTENAX</h2>
						<div class="text">Beyond more stoic this along goodness hey this news far flustered impressive manifest after all.</div>
					</div>
				</div>
				 Form Column 
				<div class="form-column col-lg-7 col-md-12 col-sm-12">
					<div class="inner-column">
						<h3>Subscribe to Our Weekly Newsleter</h3>
						 Subscribe Form 
						<div class="subscribe-form">
							<form method="post" action="contact.html">
								<div class="form-group">
									<input type="email" name="email" value="" placeholder="" required="">
									<button type="submit" class="theme-btn btn-style-one">subscribe</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	 End Newsletter Section  -->
	</section>
</div>
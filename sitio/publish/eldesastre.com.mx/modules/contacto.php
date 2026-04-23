<style>
	body{
	background-color: <?php echo $SECCIONES["CONTACTO"]["fondo-color"][0]; ?>;
	background-size: 100%;
	margin:0;
	padding:0;
	}

	.txt-color *{
		color: <?php echo $SECCIONES["CONTACTO"]["color-txt"][0]; ?>!important;
	}
	::placeholder{
		color: <?php echo $SECCIONES["CONTACTO"]["color-txt"][0]; ?>;
	}
</style>


<!-- Start Slider area -->
		<div class="slider-area brown__nav slider--15 slide__activation slide__arrow01 owl-carousel owl-theme">
			<!-- Start Single Slide -->
			<div class="slide animation__style10 bg-image--8 fullscreen align__center--left"  style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["principal-imagen"][0]; ?>);">
				<div class="container">
					<div class="row">
						<div class="col-lg-12">
							<div class="slider__content">
								<div class="contentbox">	
								<h2><span><?php echo $SECCIONES["CONTACTO"]["principal-titulo"][0]; ?></span></h2>				
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- End Single Slide -->
			<!-- Start Single Slide -->		
		</div>
		<!-- End Slider area -->
<div class="txt-color">
			<!-- Start Contact Area -->
			<section class="wn_contact_area pt--80 pb--80">	
				<div class="container">
					<div class="row">
						<div class="col-lg-8 col-12" id="vue-content">
							<div class="contact-form-wrap">
								<h2 class="contact__title">PONERSE EN CONTACTO</h2>
								<p>Escríbenos ... </p>
								<form id="contact-form">
									<div class="single-contact-form space-between">
										<input type="text" id="txtNombre" name="name" placeholder="Nombre(s)*">
										<input type="text" id="txtApellido" name="lastname" placeholder="Apellido*">
									</div>
									<div class="single-contact-form space-between">
										<input type="email" id="txtEmail" name="email" placeholder="Correo*">
										<input type="text" id="txtTelefono" name="telefono" placeholder="Teléfono*">
									</div>
									<div class="single-contact-form">
										<input type="text" id="txtSubject" name="subject" placeholder="Asunto*">
									</div>
									<div class="single-contact-form message">
										<textarea id="txtMessage" name="message" placeholder="Escribe tu mensaje...*"></textarea>
									</div>
									<div class="contact-btn">									
										<button type="button" v-on:click="enviar_mensaje($event)">Enviar Mensaje</button>
									</div>
									
								</form>					

							</div>
							<div class="form-output">
								<p class="form-messege">
							</p></div>
						</div>
						<div class="col-lg-4 col-12 md-mt-40 sm-mt-40">
							<div class="wn__address">
								<h2 class="contact__title">Información</h2>
								<p> </p>
								<div class="wn__addres__wreapper">

									<div class="single__address">
										<i class="icon-location-pin icons"></i>
										<div class="content">
											<span>Dirección</span>
											<p><?php echo $SECCIONES["CONTACTO"]["direccion"][0]; ?></p>
										</div>
									</div>

									<div class="single__address">
										<i class="icon-phone icons"></i>
										<div class="content">
											<span>Teléfono:</span>
											<p><?php echo $SECCIONES["CONTACTO"]["telefono"][0]; ?></p>
										</div>
									</div>

									<div class="single__address">
										<i class="icon-envelope icons"></i>
										<div class="content">
											<span>Correo:</span>
											<p><?php echo $SECCIONES["CONTACTO"]["correo"][0]; ?></p>
										</div>
									</div>

									<div class="single__address">
										<i class="fab fa-whatsapp"></i>
										<div class="content">
											<span>WhatsApp</span>
											<p><?php echo $SECCIONES["CONTACTO"]["whatsapp"][0]; ?></p>
										</div>
									</div>

								</div>
							</div>
						</div>	
					</div>
				</div>
			</section>
			<!-- End Contact Area -->
			<!-- Map start -->
	<section class="wn_contact_area pb--80">
					<!-- <iframe src="https://www.google.com/maps/d/u/0/embed?mid=1TdZQoytPL3E9zzBqTx1h0GfaFqv1YWqX" width="100%" height="614"></iframe> -->
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1881.7423009147667!2d-99.17196422356757!3d19.3914569324304!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff40d077b1df%3A0x3e62dec2f4102225!2sEl%20Desastre%20%7C%20Caf%C3%A9%20%2B%20Libros!5e0!3m2!1ses!2smx!4v1643942217943!5m2!1ses!2smx" width="100%" height="614" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
	</section>

	<!-- Map end -->


</div>
		

		
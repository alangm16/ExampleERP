<!-- Page Title Start -->
<section class="page-title-section" id="contacto-titulo">
		<div class="container">
			<div class="row">
				<div class="col-xl-12 text-center">
					<h2 class="text-uppercase text-white mrb-10">Contacto</h2>
					<ul class="mb-0 justify-content-center">
						<li class="breadcrumb-item"><a href="index.html" class="text-white">Inicio</a></li>
						<li class="breadcrumb-item text-primary-color">Contacto</li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- Page Title End -->
	<!-- Contact Section Start -->
	<section class="contact-section pdt-100 pdb-65">
		<div class="container">
			<div class="row">
				<div class="col-lg-7" id="vue-content">
					<div class="contact-form mrb-md-40">
						<h2 class="mrb-40 f-weight-400 solid-bottom-line">Enviar<span class="f-weight-700 text-primary-color"> Mensaje</span></h2>
						<form @submit="enviar_mensaje">
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group mrb-25">
										<input id="contact-name" type="text" name="name" ref="contactName" placeholder="Nombre" class="form-control">
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group mrb-25">
										<input id="contact-phone" type="text" name="phone" ref="contactPhone" placeholder="(555) 555-5555" class="form-control">
									</div>
								</div>
								<div class="col-lg-12">
									<div class="form-group mrb-25">
										<input id="contact-email" type="email" name="email" ref="contactEmail" placeholder="e.j. mondepool@gmail.com" class="form-control">
									</div>
								</div>
								<div class="col-lg-12">
									<div class="form-group mrb-25">
										<textarea rows="4" id="contact-message" name="message" ref="contactMessage" placeholder="Tu mensaje" class="form-control"></textarea>
									</div>
								</div>
								<div class="col-lg-8">
									<div class="form-group">
										<button type="submit" class="cs-btn-one btn-md btn-round btn-primary-color">Enviar</button>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
				<div class="col-lg-5">
					<h2 class="mrb-40 f-weight-400 solid-bottom-line">Nuestra<span class="f-weight-700 text-primary-color"> Dirección</span></h2>
					<div class="contact-block d-flex mrb-30">
						<div class="contact-icon">
							<i class="webex-icon-map1"></i>
						</div>
						<div class="contact-details mrl-30">
							<h5 class="icon-box-title mrb-10">Dirección</h5>
							<p class="mrb-0"><?php echo $SECCIONES["Contacto"]["Contacto-direccion"][0]; ?></p>
						</div>
					</div>
					<div class="contact-block d-flex mrb-30">
						<div class="contact-icon">
							<i class="webex-icon-Phone2"></i>
						</div>
						<div class="contact-details mrl-30">
							<h5 class="icon-box-title mrb-10">Teléfono</h5>
							<p class="mrb-0"><?php echo $SECCIONES["Contacto"]["Contacto-telefono"][0]; ?></p>
						</div>
					</div>
					<div class="contact-block d-flex">
						<div class="contact-icon">
							<i class="webex-icon-envelope"></i>
						</div>
						<div class="contact-details mrl-30">
							<h5 class="icon-box-title mrb-10">Email</h5>
							<p class="mrb-0"><?php echo $SECCIONES["Contacto"]["Contacto-email"][0]; ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div class="contact-section">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 p-0">
					<!-- Google Map Start -->
					<div class="mapouter fixed-height">
						<div class="gmap_canvas">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3761.651499334587!2d-99.05176802478466!3d19.4705867818169!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1fb0f047d661d%3A0x4e2f51af368cf46!2sBlvrd%20Bosque%20de%20Africa%2071%2C%20Bosques%20de%20Aragon%2C%2057170%20Cdad.%20Nezahualc%C3%B3yotl%2C%20M%C3%A9x.!5e0!3m2!1ses-419!2smx!4v1723567760145!5m2!1ses-419!2smx"></iframe>
							<a href="https://maps.app.goo.gl/nhs7cBNxXKHjKiqA9"></a>
						</div>
					</div>
					<!-- Google Map End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Contact Section End -->
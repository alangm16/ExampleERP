<div class="parallax titlebar" data-background="<?php echo $global_public_repo . '/' . $SECCIONES["CONSULTORÍA"]["banner-consul"][0]; ?>" data-color="#333333" data-color-opacity="0.7" data-img-width="800" data-img-height="505" style="background-image: url(&quot;images/listings-parallax.jpg&quot;); background-attachment: fixed; background-size: 1263.33px 797.477px; background-position: 50% -237.147px;"><div class="parallax-overlay" style="background-color: rgb(51, 51, 51); opacity: 0.7;"></div>

	<div id="titlebar" style="margin-bottom: 0px;">
		<div class="container">
			<div class="row">
				<div class="col-md-12">

					<h2><?php echo $SECCIONES["CONSULTORÍA"]["banner-consul"][1]; ?></h2>
					<span><?php echo $SECCIONES["CONSULTORÍA"]["banner-consul"][2]; ?></span>
					
					<!-- Breadcrumbs -->
					<nav id="breadcrumbs">
						<ul>
							<li><a href="#">Home</a></li>
							<li>Servicios</li>
							<li>Consultoría</li>
						</ul>
					</nav>

				</div>
			</div>
		</div>
	</div>
</div>

<section class="" style="margin-top: 50px; margin-bottom: 50px;">
	<div class="container" style="margin-top: 0px;">
		<div class="row">
			<div class="col-md-8">
				<img style="margin-bottom: 10px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["CONSULTORÍA"]["success"][0]; ?>">
			</div>
			<div class="col-md-4" style="padding-left: 30px;">
				<h2><?php echo $SECCIONES["CONSULTORÍA"]["success"][1]; ?></h2>
				<br>
				<p style="font-size: 26px; color: black;"><?php echo $SECCIONES["CONSULTORÍA"]["success"][2]; ?></p>
				<p><?php echo $SECCIONES["CONSULTORÍA"]["success"][3]; ?></p>
			</div>
		</div>
	</div>
</section>

<section class="" style="margin-top: 0px; margin-bottom: 30px; padding: 50px 0;">
	<div class="container" style="margin-top: 0px;">
		<div class="row">
			<h2 style="position: relative; top: -20px;"><?php echo $SECCIONES["CONSULTORÍA"]["services"][0]; ?></h2>
			<div class="col-md-4">
				<?php echo $SECCIONES["CONSULTORÍA"]["services"][1]; ?>
			</div>
			<div class="col-md-4">
				<?php echo $SECCIONES["CONSULTORÍA"]["services"][2]; ?>
			</div>
			<div class="col-md-4">
				<?php echo $SECCIONES["CONSULTORÍA"]["services"][3]; ?>
			</div>
		</div>		
	</div>
</section>

<section class="fullwidth margin-top-105 margin-bottom-0 padding-bottom-80 padding-top-95" data-background-color="#f7f7f7" style="background: rgb(247, 247, 247);">

	<!-- Box Headline -->
	<h3 class="headline-box"><?php echo $SECCIONES["CONSULTORÍA"]["clientes-opiniones"][0];?></h3>

	<div class="container">
		<div class="row">

			<div class="col-md-12">
				<div class="testimonials-subtitle"><?php echo $SECCIONES["CONSULTORÍA"]["clientes-opiniones"][1];?></div>
			</div>

			<div class="col-md-4">
				<div class="testimonial-box">
					<div class="testimonial"><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_uno"][3];?></div>
					<div class="testimonial-author">
						<img src="<?php echo $global_public_repo . '/' . $SECCIONES["CONSULTORÍA"]["coment_cliente_uno"][0]; ?>" alt="">
						<h4><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_uno"][1];?> <span><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_uno"][2];?></span></h4>
					</div>
				</div>
			</div>

			<div class="col-md-4">
				<div class="testimonial-box">
					<div class="testimonial"><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_dos"][3];?></div>
					<div class="testimonial-author">
						<img src="<?php echo $global_public_repo . '/' . $SECCIONES["CONSULTORÍA"]["coment_cliente_dos"][0]; ?>" alt="">
						<h4><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_dos"][1];?> <span><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_dos"][2];?></span></h4>
					</div>
				</div>
			</div>

			<div class="col-md-4">
				<div class="testimonial-box">
					<div class="testimonial"><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_tres"][3];?></div>
					<div class="testimonial-author">
						<img src="<?php echo $global_public_repo . '/' . $SECCIONES["CONSULTORÍA"]["coment_cliente_tres"][0]; ?>" alt="">
						<h4><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_tres"][1];?> <span><?php echo $SECCIONES["CONSULTORÍA"]["coment_cliente_tres"][2];?></span></h4>
					</div>
				</div>
			</div>

		</div>
	</div>

</section>

<section class="" style="margin-top: 0px; margin-bottom: 30px; padding: 50px 0;" ng-controller="form_wizard_controller">
		<div class="container" style="margin-top: 0px;">
			<div class="row">
				<div class="col-md-6">
					<h4 class="headline margin-top-10 margin-bottom-30">Contáctanos</h4>

					<div class="style-1">

						<ul class="tabs-nav">
							<li class="active" id="li-tab1"><a href="#tab1">1</a></li>
							<li id="li-tab2"><a href="#tab2">2</a></li>
						</ul>

						<div class="tabs-container">
							<div class="tab-content" id="tab1">
								<input name="name" type="text" id="txtNombre" placeholder="Nombre" required="required" class="error">
								<input name="name" type="text" id="txtEmail" placeholder="Email" required="required" class="error">
								<input name="name" type="text" id="txtCelular" placeholder="Celular" class="error">
								<input type="button" class="submit button btn-sm" ng-click="btn_siguiente();" value="Siguiente">
							</div>

							<div class="tab-content" id="tab2"  style="display: none;">
								<select id="cmbOpciones">
									<option value="" selected disabled>-- selecciona una opción --</option>
									<option value="1">Quiero visitar una propiedad que me interesó</option>
									<option value="2">Quiero vender/rentar mi propiedad</option>
									<option value="3">Quiero remodelar mi propiedad</option>
									<option value="4">Quiero que administren mi propiedad</option>
									<option value="5">Quiero agendar una sesión de consultoría</option>
								</select>
								<textarea id="txtMensaje" placeholder="Envíanos tus comentarios"></textarea>
								<input type="button" class="submit button btn-sm" ng-click="btn_enviar();" value="Enviar">
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1867.210668109025!2d-100.4095086827874!3d20.61167604836222!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x7722ac2274d3aec0!2sParque%20Tecnol%C3%B3gico!5e0!3m2!1ses!2smx!4v1603374444056!5m2!1ses!2smx" width="100%" height="425px" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
				</div>
			</div>		
		</div>
	</section>
<!--Global token-->
<script>
	<?php echo 'var global_token = "'.$token.'";'; ?>
</script>
<section class="contact-style-two">
	<div class="auto-container">
		<div class="sec-title">
			<h2 class="text-center mondepool-title">Contáctanos</h2>
		</div>
		<div class="row clearfix">
			<div class="col-lg-5 col-md-12 col-sm-12 info-column">
				<div class="info-inner">
					<div class="shape" style="background-image: url(assets/images/shape/shape-42.png);"></div>
					<h3 class="mondepool-title">Contáctanos</h3>
					<ul class="info-list clearfix">
						<li>
							<i class="fas fa-map-marker-alt"></i>
							<h5 class="mondepool-title">Dirección</h5>
							<p><?php echo $SECCIONES["CONTACTO"]["Direccion"][0]; ?></p>
						</li>
						<li>
							<i class="fas fa-envelope-open"></i>
							<h5 class="mondepool-title">Email</h5>
							<p><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["Email"][0], true)["link"]; ?> "> <?php echo json_decode($SECCIONES["CONTACTO"]["Email"][0], true)["texto"]; ?></a></p>
						</li>
						<li>
							<i class="fas fa-phone"></i>
							<h5 class="mondepool-title">Teléfonos</h5>
							<p><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["Telefono1"][0], true)["link"]; ?> "> <?php echo json_decode($SECCIONES["CONTACTO"]["Telefono1"][0], true)["texto"]; ?></a><br>
								<a href="<?php echo json_decode($SECCIONES["CONTACTO"]["Telefono2"][0], true)["link"]; ?> "> <?php echo json_decode($SECCIONES["CONTACTO"]["Telefono2"][0], true)["texto"]; ?></a></p>
						</li>
					</ul>
				</div>
			</div>
			<div class="col-lg-7 col-md-12 col-sm-12 form-column">
				<div id="vue-content" class="form-inner">
					<h3 class="mondepool-title">Deja un comentario</h3>
					<form id="contact-form" class="default-form">
						<div class="row clearfix">
							<div class="col-lg-6 col-md-6 col-sm-12 form-group">
								<input type="text" id="txtNombre" name="nombre" placeholder="Ingresa tu nombre" required="">
							</div>
							<div class="col-lg-6 col-md-6 col-sm-12 form-group">
								<input type="text" id="txtApellidos" name="apellidos" placeholder="Ingresa tus apellidos" required="">
							</div>
							<div class="col-lg-6 col-md-12 col-sm-12 form-group">
								<input type="text" id="txtNumero" name="telefono" required="" placeholder="Ingresa tu número de teléfono">
							</div>
							<div class="col-lg-6 col-md-12 col-sm-12 form-group">
								<input type="email" id="txtEmail" name="correo" required="" placeholder="Ingresa tu correo electrónico">
							</div>
							<div class="col-lg-12 col-md-12 col-sm-12 form-group">
								<textarea name="mensaje" id="txtMensaje" placeholder="Ingresa tu mensaje"></textarea>
							</div>
							<div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
								<button class="theme-btn btn-one" v-on:click="enviar_mensaje()" name="submit-form">Enviar</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
<script src="contacto.js"></script>
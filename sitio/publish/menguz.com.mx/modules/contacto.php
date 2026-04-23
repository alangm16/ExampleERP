
<!doctype html>
<html lang="zxx">

<!-- GLOBAL TOKEN-->
<script>
	<?php echo 'var global_token = "'.$token.'";'; ?>
</script>
<div class="page-title-area item-bg-6">
	<div class="container">
		<div class="page-title-content">
			<h2>Contáctanos</h2>
			<ul>
				<li>
					<a href="index-2.html">
						Inicio
						<i class="fa fa-chevron-right"></i>
					</a>
				</li>
				<li>Contacto</li>
			</ul>
		</div>
	</div>
</div>


<section class="contact-area ptb-100">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="section-title">
					<h2>Escríbenos</h2>
					<p>¡Estaremos felices de responder!</p>
				</div>
			</div>
		</div>
		<!-- Contact Form -->
		<div id="vue-content">	
			<form id="contactForm">
				<div class="row contacto">
					<div class="col-lg-6 col-sm-6">
						<div class="form-group">
							<label>Nombre</label>
							<input type="text" name="name" id="txtNombre" class="form-control" placeholder="Ingresa tu nombre" required data-error="Por favor ingresa tu nombre">
							<div class="help-block with-errors"></div>
						</div>
					</div>
					<div class="col-lg-6 col-sm-6">
						<div class="form-group">
							<label>Apellidos</label>
							<input type="text" name="apellidos" id="txtApellidos" class="form-control" placeholder="Ingresa tus apellidos" required data-error="Por favor ingresa tus apellidos">
							<div class="help-block with-errors"></div>
						</div>
					</div>
					<div class="col-lg-6 col-sm-6">
						<div class="form-group">
							<label>Número de teléfono</label>
							<input type="text" name="phone_number" id="txtNumero" placeholder="Ingresa tu número de teléfono"required data-error="Por favor ingresa tu número" class="form-control">
							<div class="help-block with-errors"></div>
						</div>
					</div>
					<div class="col-lg-6 col-sm-6">
						<div class="form-group">
							<label>Email</label>
							<input type="email" name="email" id="txtEmail" placeholder="Ingresa tu correo electrónico" class="form-control" required data-error="Por favor ingresa tu correo">
							<div class="help-block with-errors"></div>
						</div>
					</div>
					<div class="col-12">
						<div class="form-group">
							<label> Mensaje</label>
							<textarea name="message" class="form-control" id="txtMensaje" cols="30" rows="8" placeholder="Ingresa tu mensaje" required data-error="Por favor escribe tu mensaje"></textarea>
							<div class="help-block with-errors"></div>
						</div>
					</div>
					<div class="btn-enviar">
					<div class="col-lg-1 col-md-1">
						<button  v-on:click="enviar_mensaje()" class="default-btn">
							<span>Enviar</span>
						</button>
						<div id="msgSubmit" class="h3 text-center hidden"></div>
						<div class="clearfix"></div>
					</div>
					</div>
				</div>
			</form>
		</div> 
	</div>
</section>



<section class="contact-info-area pb-100">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="section-title">
					<h2>Contacto</h2>
					<p>También nos puedes contactar por los siguientes medios.</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="contacts-info">
					<div class="row align-items-center">
						<div class="col-lg-6">
							<ul class="contacts-text">
								<li>
									<i class="fa fa-phone"></i>
									<span>Teléfonos</span>
									<a>(55)7098-3876 · (55)7098-3913</a>
								</li>
								<li>
									<i class="fa fa-whatsapp"></i>
									<span>Whatsapp</span>
									<a href="https://wa.me/+525534836109">(55)3483-6109</a>
								</li>
								<li>
									<i class="fa fa-envelope"></i>
									<span>Email</span>
									<a href="https://templates.envytheme.com/cdn-cgi/l/email-protection#6e09070f00012e09030f0702400d0103">web@menguz.com.mx</a>
								</li>
								<li>
									<i class="fa fa-map-marker"></i>
									<span>Dirección</span>
									<a href="contact.html">Benito Juárez, Col Portales Sur</a>
								</li>
							</ul>
						</div>
						<div class="col-lg-6">
							<div class="contact-map">
							<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7528.339540889676!2d-99.1534278273649!3d19.361800319781427!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ffca782422c1%3A0x970eced16806ec30!2sPortales%20Sur%2C%2003300%20Ciudad%20de%20M%C3%A9xico%2C%20CDMX!5e0!3m2!1ses!2smx!4v1624940834030!5m2!1ses!2smx" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<div class="go-top">
	<i class="fa fa-angle-double-up"></i>
	<i class="fa fa-angle-double-up"></i>
</div>

<script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/jquery.min.js"></script>

<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/meanmenu.min.js"></script>

<script src="assets/js/nice-select.min.js"></script>

<script src="assets/js/wow.min.js"></script>

<script src="assets/js/owl.carousel.min.js"></script>

<script src="assets/js/magnific-popup.min.js"></script>

<script src="assets/js/form-validator.min.js"></script>

<script src="assets/js/contact-form-script.js"></script>

<script src="assets/js/ajaxchimp.min.js"></script>

<script src="assets/js/custom.js"></script>

<!-- Librerías -->
<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 

<script src="main.js"></script>

</body>


</html>
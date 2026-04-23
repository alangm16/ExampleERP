<div class="kotha-default-content" id="articulo" ng-controller="controller_contacto">
	<div class="container-fluid">
		<div class="row">
			<div class="row">
				<article class="single-blog contact-us">
					<div class="container-fluid" id="contacto-div">
						<div class="post-content col-md-12" style="padding: 0px;">
							<div class="entry-header text-uppercase" id="div_titulo">
								<span class="text-left titulo p-titulo" id="titulo">
									CONTACTO</span>
							</div>
							<div class="leave-comment col-md-7 col-lg-7 col-sm-12" style="background: transparent; padding: 5px 0px">
								<p id="parrafo">En Fundación Tortilla nos interesa conocer tu opinión y comentarios, escribenos.
								</p>
								<form class="form-horizontal contact-form">
									<div class="form-group col-md-12 col-lg-12 contact_div" style="margin-top: 30px;">
										<div class="col-md-6 col-sm-6 col-lg-6">
											<label style="font-size: 16px;margin-top: 0px; margin-left: 9px;">Nombre</label>
											<input type="text" class="form-control" id="name" name="name" ng-model="contacto.NOMBRE" style="border-radius: 18px; border: black solid 1.2px" required required>
										</div>
										<div class="col-md-6 col-sm-6 col-lg-6">
											<label style="font-size: 16px;margin-top: 0px; margin-left: 9px;">Apellidos</label>
											<input type="text" class="form-control" id="lastname" name="lastname" ng-model="contacto.APELLIDO" style="border-radius: 18px; border: black solid 1.2px" required>
										</div>
									</div>
									<div class="form-group col-md-12 col-lg-12 contact_div">
										<div class="col-md-6 col-sm-6 col-lg-6">
											<label style="font-size: 16px; margin-left: 9px;">Email</label>
											<input type="email" class="form-control" id="email" name="email" ng-model="contacto.CORREO" style="border-radius: 18px; border: black solid 1.2px" required>
										</div>
										<div class="col-md-6 col-sm-6 col-lg-6">
											<label style="font-size: 16px; margin-left: 9px;">Teléfono (opcional)</label>
											<input type="text" class="form-control" id="telefono" name="telefono" ng-model="contacto.TELEFONO" style="border-radius: 18px; border: black solid 1.2px">
										</div>
									</div>
									<div class="form-group col-md-12 col-lg-12 contact_div">
										<div class="col-md-12">
											<label style="font-size: 20px;margin-left: 9px;">Mensaje</label>
											<textarea class="form-control" rows="9" id="message" name="message" ng-model="contacto.MENSAJE" style="border-radius: 18px; border: black solid 1.2px" required></textarea>
										</div>
									</div>
									<input type="hidden" id="recaptcha">
									<button type="submit" ng-click="btn_contacto();" id="boton_anviar_contacto">Enviar</button>
								</form>
								<script>
									grecaptcha.ready(function() {
										grecaptcha.execute('<?php echo SITE_KEY; ?>', {
											action: 'submit'
										}).then(function(token) {
											//El sitio sugiere que aquí se agregue lógica para enviar al backend, pero creo que en esta ocasion no es necesario.
											document.getElementById('recaptcha').value = token;
										});
									});
								</script>

							</div>
							<div class="dead-300 leave-comment col-md-5 col-lg-5 col-sm-5">
								<img src="assets/images/maiz/maiz8.jpg" alt="" style="height: 570px; max-width: 750px;display: block; margin-left: auto; margin-right: auto; margin-bottom: auto; margin-top: auto;">
							</div>
						</div>
					</div>
				</article>
			</div>
		</div>
	</div>
</div>



<!-- <div class="scroll-up">
	<a href="#"><i class="fa fa-angle-up"></i></a>
</div>

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d51445.71203311534!2d-96.9229129067193!3d19.540473979330855!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85db321ca1f225d9%3A0x584837bc4340a47c!2sXalapa-Enr%C3%ADquez%2C%20Ver.!5e0!3m2!1ses!2smx!4v1614622064713!5m2!1ses!2smx" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
<!--
alternative js for google map
<script type="text/javascript"  src="https://maps.googleapis.com/maps/api/js?v=3.exp&sensor=false"></script>-->
<!-- <script type="text/javascript">
	/* ==== google map ====*/
	function initialize() {
		var mapOptions = {
			zoom: 14,
			center: new google.maps.LatLng(19.3794996, -99.1797487),
			mapTypeId: google.maps.MapTypeId.ROADMAP,
			scrollwheel: false
		};
		var map = new google.maps.Map(document.getElementById('googleMap'), mapOptions);
		var marker = new google.maps.Marker({
			position: new google.maps.LatLng(19.3794996, -99.1797487),
		});
		marker.setMap(map);
		var infowindow = new google.maps.InfoWindow({
			content: "ShapedTheme"
		});
		infowindow.open(map, marker);
	}

	google.maps.event.addDomListener(window, 'load', initialize);
</script>
<script src="assets/js/main.js"></script>
</body>

<!-- Mirrored from demo.shapedtheme.com/kotha-pro-html/contact-with-map.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 06 May 2019 09:59:28 GMT -->

</html>
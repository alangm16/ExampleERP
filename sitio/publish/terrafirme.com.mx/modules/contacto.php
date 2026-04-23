<?php 
	$opts = [
	"http" => [
		"method" => "GET",
		"header" => 
		"token: ".$token." \r\n"
	]
];
$context = stream_context_create($opts);

$reponse = file_get_contents($global_apiserver.'/public/website/instagram/', false, $context);
$instagram = json_decode($reponse, true)["data"];

//var_dump($instagram[0]["INSTAGRAM_LINK"]);
?>


<div class="contact-map margin-bottom-5">

	<!-- Google Maps -->
	<div class="google-map-container">
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1867.210668109025!2d-100.4095086827874!3d20.61167604836222!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x7722ac2274d3aec0!2sParque%20Tecnol%C3%B3gico!5e0!3m2!1ses!2smx!4v1603374444056!5m2!1ses!2smx" width="100%" height="300" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
	</div>
	<!-- Google Maps / End -->
</div>

<div class="container margin-bottom-55 margin-top-55">

	<div class="row">

		<!-- Contact Details -->
		<div class="col-md-4">

			<h4 class="headline margin-bottom-30">Encuéntranos en:</h4>

			<!-- Contact Details -->
			<div class="sidebar-textbox">
				<p>Prolongación Tecnológico Nte 801, San Pablo, Parque Tecnológico Piso 5, 76130 Santiago de Querétaro, Qro.</p>

				<ul class="contact-details">
					<li><img src="./assets/images/terrafirme/telefono.png" class="img-contacto"> <strong>Teléfono:</strong> <a href="tel:(442)4562510"><span>(442) 456 2510</span></a></li>
					<li><img src="./assets/images/terrafirme/pagina.png" class="img-contacto">  <strong>Web:</strong> <span><a href="www.terrafirme.com.mx" style="color: #666;">www.terrafirme.com.mx</a></span></li>
					<li><img src="./assets/images/terrafirme/mail.png" class="img-contacto">  <strong>E-Mail:</strong> <span><a href="mailto:info@terrafirme.com.mx"><span class="__cf_email__">info@terrafirme.com.mx</span></a></span></li>
				</ul>
			</div>

		</div>

		<!-- Contact Form -->
		<div class="col-md-8" ng-controller="form_wizard_controllers">

			<section id="contact">
				<h4 class="headline margin-top-10 margin-bottom-30">Contáctanos</h4>

				<div class="style-1">

					<ul class="tabs-nav">
						<li class="active" id="li-tab1"><a href="#tab1">1</a></li>
						<li id="li-tab2"><a href="#tab2">2</a></li>
					</ul>

					<div class="tabs-container">
						<div class="tab-content" id="tab1">
							<input name="name" type="text" id="txtNombre" placeholder="Nombre" required="required" class="error">
							<input name="name" type="text" id="txtEmail" placeholder="Email" required="required" class="error" onblur="pruebaemail();">
							<input name="name" type="text" id="txtCelular" placeholder="Celular" required="required" class="error" onblur="validaNumericos();">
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
							<input type="button" class="submit button btn-sm" ng-click="btn_envia();" value="Enviar">


						</div>
					</div>
				</div>
			</section>
		</div>
		<!-- Contact Form / End -->

	</div>

</div>

<div class="container-fluid">

	<div class="row">
		<div class="col-md-12">
			<h3 class="headline margin-top-20 margin-bottom-45 text-center">Síguenos en Instagram</h3>
		</div>
	</div>

	<div class="row" style="height: 10%;">
		<!-- Agents Container -->
		<div class="agents-grid-container" >
		<?php 
		foreach ($instagram as $key => $value) {
			echo '  <div class="grid-item col-lg-2 col-md-2 col-sm-6 col-xs-12">
						<div class="agent">

							<div class="agent-avatar">
								<a href="'.$value["INSTAGRAM_LINK"].'">
									<img src="data:image/jpg;base64,'.base64_encode(file_get_contents($value["INSTAGRAM_LINK"].'media/?size=l')).'" alt="">
									<span class="view-profile-btn">@terrafirmegpo</span>
								</a>
							</div>

						</div>
					</div>';
		}
		?>
		</div>
		<!-- Agents Container / End -->
	</div>

</div>

<div class="container-fluid" id='articulo' ng-controller="controller_directorio_unete" ng-init="init();" ng-cloak>
	<div class="row">
		<div class="col-sm-9 col-md-9 height_div">
			<article class="single-blog" id="HTMLtoPDF" style="margin-right: 0px">
				<div class="post-thumb" style=" margin-left: 0px;">

					<form id="directorio-unete">
						<h4>CONTÁCTANOS PARA ANUNCIARTE</h4>
						<input
							type="text"
							name="nombre-proyecto"
							id="txt-nombre-proyecto"
							placeholder="Nombre del proyecto:"
							ng-model="directorio_unete.NOMBRE_PROYECTO"
							required
						/>
						<textarea
							name="descripcion"
							id="txt-descripcion"
							cols="30"
							rows="4"
							placeholder="Describe brevemente tu proyecto:"
							ng-model="directorio_unete.DESCRIPCION"
							required
						></textarea>
						<input
							type="text"
							name="persona-contacto"
							id="txt-persona-contacto"
							placeholder="Persona de contacto:"
							ng-model="directorio_unete.PERSONA_CONTACTO"
							required
						/>
						<input
							type="text"
							name="telefono"
							id="txt-telefono"
							placeholder="Teléfono:"
							ng-model="directorio_unete.TELEFONO"
							required
						/>
						<input
							type="text"
							name="correo"
							id="txt-correo"
							placeholder="Correo electrónico:"
							ng-model="directorio_unete.CORREO"
							required
						/>
						<input type="hidden" id="txt-recaptcha">
						<section class="button-container">
							<button ng-click="btn_directorio_unete();">ENVIAR</button>
						</section>
					</form>

				</div>
			</article>
		</div>
	</div>
</div>

<script type="text/javascript">
	
	$( window ).load(function() {
		$("#sidebar_special").css("margin-bottom", $("body").height() - $(".height_div").height() + 10);
	  	if ($(window).width() > 768) {
	  		$("#sidebar_special").show();
	  	}
	});

    grecaptcha.ready(function() {
        grecaptcha.execute('<?php echo SITE_KEY; ?>', {action: 'submit'}).then(function(token) {
            document.getElementById('txt-recaptcha').value=token;
        });
    });
</script>
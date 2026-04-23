<main class="main" id ="vue-content">
	<!-- section start-->
	<section class="hero-block" style="height: 340px;">
		<picture>
			<source srcset="<?php echo $ref_rel; ?>assets/img/request-bg.jpg" media="(min-width: 992px)"/><img class="img--bg" src="<?php echo $ref_rel; ?>assets/img/request-bg.jpg" alt="img"/>
		</picture>
		<div class="hero-block__layout"></div>
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="align-container">
						<div class="align-container__item" style="position: relative; top: -115px;"> 
							<h1 class="hero-block__title">Cotiza ahora</h1>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
	<!-- section start-->
	<section class="section request-quote">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<form class="form quote-form" action="javascript:void(0);">
						<div class="row">
							<div class="col-12 top-20">
								<h6 class="quote-form__title">Detalles de envío</h6>
							</div>
							
							<div class="col-12 top-20">
								<h6 class="quote-form__title">Origen</h6>
							</div>

							<div class="col-sm-6 col-xl-5">
								<select id="select-ardenes" class="form-control" v-model="estado" @change="obtener_ciudad_origen">
									<option disabled value="">-- selecciona estado origen --</option>
									<option v-for="ori in origen_estado" v-bind:value="ori">{{ori}}</option>
								</select>
							</div>
							<div class="col-sm-6 col-xl-5">
								<select id="select-ardenes" class="form-control" v-model="ciudad" @change="obtener_estado_destino">
									<option disabled value="">-- selecciona ciudad origen --</option>
									<option v-for="ori in origen_ciudad" v-bind:value="ori">{{ori}}</option>
								</select>
							</div>
								
							<div class="col-12 top-20">
								<h6 class="quote-form__title">Destino</h6>
							</div>

							<div class="col-sm-6 col-xl-5">
								<select id="select-ardenes" class="form-control" v-model="destino_estados" @change="obtener_ciudad_destino">
									<option disabled value="">-- selecciona estado destino --</option>
									<option v-for="ori in estados_destino" v-bind:value="ori">{{ori}}</option>
								</select>
							</div>

							<div class="col-sm-6 col-xl-5">
								<select  id="select-ardenes" class="form-control" v-model ="destino_ciudad">
									<option disabled value="">-- selecciona ciudad destino --</option>	
									<option v-for="ori in ciudad_destino" v-bind:value="ori">{{ori}}</option>
								</select>
							</div>

							<div class="col-sm-6 col-xl-2">
								<input class="form__field" type="text" name="departure" id="txt-toneladas" v-model ="toneladas" placeholder="Toneladas" style="padding: 13px;"/>
							</div>
							<div class="col-12">
								<button class="quote-form__submit" v-on:click="obtener_cotizacion" style="margin-top: 0px;">Cotizar</button>
							</div>
							<div class="col-12">
								<div class="offset-md-7 offset-lg-6 col-md-5 col-lg-6 text-md-right">
									<div class="calculator-form__total">
									<span id="cotizacion">{{cotizacion}}</span><span>MXN</span>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
				<div class="col-lg-4 col-xl-3 offset-xl-1">
					<div class="contact-trigger contact-trigger--style-2"><img class="contact-trigger__img" src="<?php echo $ref_rel; ?>assets/img/contact_background.png" alt="img"/>
						<h4 class="contact-trigger__title">¿Cómo podemos ayudarte?</h4>
						<p class="contact-trigger__text">Si tienes alguna duda o comentario... <br> ¡Escríbenos!</p><a class="button button--white" href="./contacto"><span>Ir a contacto</span> 
							<svg class="icon">
								<use xlink:href="#arrow"></use>
							</svg></a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->


	<!--  Modal Obtener datos de envio-->
<!-- Modal -->
<div class="modal fade" id="modal_envio" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Datos personales</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  <div class="row">
		<div class="col-sm-12">
			<p class="font-weight-boldest text-center " >Si quieres conocer las condiciones del servicio y recibir esta cotizacion en tu buzón, por favor regálanos tus datos.</p>
		</div>
	  </div>
	  <div class="row">
		<div class="col-sm-12">
			<div class="row">
				<div class="col-6 col-sm-6">
            		<input class="form__field" type="text" name="name" v-model ="nombre" id="txt-nombre" placeholder="Nombre"/>
          		</div>
          		<div class="col-6 col-sm-6">
		  			<input class="form__field" type="text" name="name" v-model ="apellidos" id="txt-apellidos" placeholder="Apellidos"/>
          		</div>
			</div>
			<div class="row">
				<div class="col-6 col-sm-6">
					<input class="form__field" type="email" v-model ="correo" name="email" id="txt-email" placeholder="Email"/>
          		</div>
          		<div class="col-6 col-sm-6">
		  			<input class="form__field" type="tel"  v-model ="celular" name="phone-number" id="txt-celular" placeholder="Teléfono"/>
          		</div>
			</div>
			<div class="row">
			<div class="col-md-6">
					<div id="g-recaptcha-error"></div>
				</div>
			<div class="col-md-6 ml-auto">
				<div class="text-right ">
					<span id="cotizacion">Total: ${{cotizacion}}</span><span>MXN</span>
				</div>
			</div>
			</div>
		</div>
	  </div>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-primary" v-on:click="enviar_cotizacion">Enviar</button>
      </div>
    </div>
  </div>
</div>
</main>
<script src="https://www.google.com/recaptcha/api.js?render=6LdlAEohAAAAAGf5mbsYvejtpkINspCuYaE_EVfQ"></script>
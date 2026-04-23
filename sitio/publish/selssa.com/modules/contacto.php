<div id="vue-content">
	<!-- Get in touch-->
	<section class="section section-lg section-get-in-touch bg-light">
		<div class="container">
			<div class="row row-30 justify-content-between">
				<div class="col-xl-5 col-md-6">
					<h2>
						<?php echo $SECCIONES["CONTACTO"]["titulo"][0]; ?>
					</h2>
					<p>
						<?php echo $SECCIONES["CONTACTO"]["mensaje"][0]; ?>
					</p>
					<ul class="contacts-list fz-16 offset-md">
						<li class="contacts-item">
							<div class="unit unit-md">
								<div class="unit-left">
									<svg class="icon-svg" width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M17.9931 6.2697L11.2867 1.70188C9.91267 0.766006 8.08654 0.766041 6.71254 1.70198L0.0069105 6.2697H17.9931Z"></path>
										<path d="M17.9931 15.4284V7.12993C17.9931 7.03792 18.0087 6.35741 17.9931 6.2697L9.48084 12.0323C9.47493 12.0359 9.46875 12.0388 9.46258 12.0418C9.45789 12.044 9.4532 12.0463 9.44862 12.0488C9.43741 12.0548 9.426 12.0607 9.41459 12.0663C9.35435 12.0965 9.2928 12.1209 9.22976 12.1368C9.22618 12.1378 9.2226 12.1384 9.21902 12.139C9.2161 12.1396 9.21317 12.1401 9.21024 12.1408C9.14099 12.157 9.07084 12.1667 9.00079 12.1667H8.99929C8.92924 12.1667 8.85909 12.1567 8.78983 12.1408L8.78477 12.1398C8.77995 12.1389 8.77513 12.1381 8.77032 12.1368C8.70717 12.1209 8.64543 12.0965 8.58549 12.0663C8.57408 12.0607 8.56267 12.0548 8.55146 12.0488C8.54692 12.0463 8.54232 12.0441 8.53772 12.0419C8.53147 12.0389 8.52524 12.0359 8.51924 12.0323L0.0069105 6.2697C-0.00870073 6.35741 0.00701825 7.03811 0.00701825 7.12993V15.4284C0.00701825 16.2964 0.726944 17 1.61539 17H16.3838C17.2721 17 17.9931 16.2965 17.9931 15.4284Z"></path>
									</svg>
								</div>
								<div class="unit-body">
									<a class="link-inherit" href="mailto:<?php echo $SECCIONES["CONTACTO"]["correo"][0]; ?>">
										<?php echo $SECCIONES["CONTACTO"]["correo"][0]; ?>
									</a>
								</div>
							</div>
						</li>
						<li class="contacts-item">
							<div class="unit unit-md">
								<div class="unit-left">
									<svg class="icon-svg" width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M9 0C4.58881 0 1 3.44722 1 7.68442C1 9.47986 1.64439 11.1333 2.72263 12.4429L6.28085 16.7401C7.67183 18.42 10.3282 18.42 11.7191 16.7401L15.2774 12.4429C16.3556 11.1333 17 9.47986 17 7.68442C17 3.44722 13.4112 0 9 0ZM9 11.0409C7.0144 11.0409 5.39899 9.48922 5.39899 7.58194C5.39899 5.67466 7.0144 4.12296 9 4.12296C10.9856 4.12296 12.601 5.67466 12.601 7.58194C12.601 9.48922 10.9856 11.0409 9 11.0409Z"></path>
									</svg>
								</div>
								<div class="unit-body">
									<a class="link-inherit" href="#">
										<?php echo $SECCIONES["CONTACTO"]["direccion"][0]; ?>
									</a>
								</div>
							</div>
						</li>
						<li class="contacts-item">
							<div class="unit unit-md">
								<div class="unit-left">
									<svg class="icon-svg" width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M4.69223 13.4304C8.35635 16.9385 12.8158 17.794 15.5339 17.995C16.8023 18.0887 18.0001 16.8559 18 15.58L17.9998 13.7451C17.9998 12.8857 17.4541 12.1217 16.6428 11.8454L13.5751 10.8006C12.9871 10.6003 12.3397 10.6854 11.823 11.0308L11.3721 11.3323C10.7965 11.7171 10.0543 11.7905 9.46726 11.4237C8.90849 11.0746 8.38727 10.6613 7.91638 10.1968C7.4071 9.69431 6.94147 9.11658 6.55586 8.5C6.18834 7.91237 6.26097 7.16819 6.64459 6.591L6.94924 6.13264C7.29141 5.6178 7.37764 4.97337 7.18292 4.38623L6.18358 1.37298C5.91168 0.553143 5.14712 1.71111e-06 4.28583 1.17539e-06L2.39616 0C1.20426 -7.41365e-07 0.00517616 1.03485 0.000144684 2.23052C-0.01115 4.91456 0.630996 9.54209 4.69223 13.4304Z"></path>
									</svg>
								</div>
								<div class="unit-body">
									<a class="link-inherit" href="tel:<?php echo $SECCIONES["CONTACTO"]["telefono-1"][0]; ?>">
										<?php echo $SECCIONES["CONTACTO"]["telefono-1"][0]; ?>
									</a>
									<br>
									<a class="link-inherit" href="tel:<?php echo $SECCIONES["CONTACTO"]["telefono-2"][0]; ?>">
										<?php echo $SECCIONES["CONTACTO"]["telefono-2"][0]; ?>
									</a>
								</div>
							</div>
						</li>
						<li class="contacts-item">
							<div class="unit unit-md">
							</div>
						</li>
					</ul>
				</div>
				<div class="col-md-6 wow fadeInRight">
					<form class="form-box form-box-lg" @submit="enviar_mensaje">
						<div class="form-wrap">
							<label class="form-label form-label-outside" for="contact-name">Tu nombre</label>
							<input class="form-input" id="contact-name" type="text" name="name" ref="contactName" placeholder="Nombre">
						</div>
						<div class="form-wrap">
							<label class="form-label form-label-outside" for="contact-phone">Teléfono de contacto</label>
							<input class="form-input" id="contact-phone" type="text" name="phone" ref="contactPhone" placeholder="(555) 555-5555">
						</div>
						<div class="form-wrap">
							<label class="form-label form-label-outside" for="contact-email">Correo electrónico</label>
							<input class="form-input" id="contact-email" type="email" name="email" ref="contactEmail" placeholder="e.j. ventas@selssa.com">
						</div>
						<div class="form-wrap">
							<label class="form-label form-label-outside" for="contact-message">Comentarios</label>
							<textarea class="form-input" id="contact-message" name="message" ref="contactMessage" placeholder="Tu mensaje"></textarea>
						</div>
						<div class="form-wrap">
							<button class="btn btn-block btn-dark" type="submit">Enviar</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
	<!--Google Map-->
	<section class="section pt-0">
		<!--Please, add the data attribute data-key="YOUR_API_KEY" in order to insert your own API key for the Google map.-->
		<!--Please note that YOUR_API_KEY should replaced with your key.-->
		<!--Example: <div class="google-map-container" data-key="YOUR_API_KEY">-->
			<li>
			<div class="google-map-container" data-center="9870 St Vincent Place, Glasgow, DC 45 Fr 45." data-zoom="5" data-icon="images/gmap_marker.png" data-icon-active="images/gmap_marker_active.png" data-styles="[{&quot;featureType&quot;:&quot;landscape&quot;,&quot;stylers&quot;:[{&quot;saturation&quot;:-100},{&quot;lightness&quot;:60}]},{&quot;featureType&quot;:&quot;road.local&quot;,&quot;stylers&quot;:[{&quot;saturation&quot;:-100},{&quot;lightness&quot;:40},{&quot;visibility&quot;:&quot;on&quot;}]},{&quot;featureType&quot;:&quot;transit&quot;,&quot;stylers&quot;:[{&quot;saturation&quot;:-100},{&quot;visibility&quot;:&quot;simplified&quot;}]},{&quot;featureType&quot;:&quot;administrative.province&quot;,&quot;stylers&quot;:[{&quot;visibility&quot;:&quot;off&quot;}]},{&quot;featureType&quot;:&quot;water&quot;,&quot;stylers&quot;:[{&quot;visibility&quot;:&quot;on&quot;},{&quot;lightness&quot;:30}]},{&quot;featureType&quot;:&quot;road.highway&quot;,&quot;elementType&quot;:&quot;geometry.fill&quot;,&quot;stylers&quot;:[{&quot;color&quot;:&quot;#ef8c25&quot;},{&quot;lightness&quot;:40}]},{&quot;featureType&quot;:&quot;road.highway&quot;,&quot;elementType&quot;:&quot;geometry.stroke&quot;,&quot;stylers&quot;:[{&quot;visibility&quot;:&quot;off&quot;}]},{&quot;featureType&quot;:&quot;poi.park&quot;,&quot;elementType&quot;:&quot;geometry.fill&quot;,&quot;stylers&quot;:[{&quot;color&quot;:&quot;#b6c54c&quot;},{&quot;lightness&quot;:40},{&quot;saturation&quot;:-40}]},{}]">
			<iframe class="google-map-container" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3762.5013212504973!2d-99.19334708509327!3d19.433940886883562!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d202008cdcc49f%3A0x14ae41f00aaec4b2!2sCalle%20Arqu%C3%ADmedes%20130-Piso%205%20Of-B%2C%20Polanco%2C%20Polanco%20IV%20Secc%2C%20Miguel%20Hidalgo%2C%2011550%20Ciudad%20de%20M%C3%A9xico%2C%20CDMX!5e0!3m2!1ses-419!2smx!4v1645034483222!5m2!1ses-419!2smx" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
			</li>
			<ul class="google-map-markers">
				<li data-location="9870 St Vincent Place, Glasgow, DC 45 Fr 45." data-description="9870 St Vincent Place, Glasgow"></li>
			</ul>
		</div>
	</section>
</div>
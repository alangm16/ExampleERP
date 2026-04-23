<?php
$MODELO1 = get_ecommerce_producto($token, $SECCIONES["INICIO"]["modelo-1"][0]);
$MODELO2 = get_ecommerce_producto($token, $SECCIONES["INICIO"]["modelo-2"][0]);
$MODELO3 = get_ecommerce_producto($token, $SECCIONES["INICIO"]["modelo-3"][0]);

$MODELO1 = $MODELO1["DATOS_GENERALES_PRODUCTO"];
$MODELO2 = $MODELO2["DATOS_GENERALES_PRODUCTO"];
$MODELO3 = $MODELO3["DATOS_GENERALES_PRODUCTO"];
?>
<!-- Style animation and mobile view -->
<style>
	.banner-style-two .image-box .image {
		top: -230px;
		right: -250px;
	}
	.contact-style-two .info-inner .shape {
		right: 0;
	}
	
	.service-block-two .inner-box {
		position: relative;
		display: initial;
		box-shadow: 0px 10px 40px 0px rgb(255 255 255 / 10%);
	}

	.service-block-two .inner-box .icon-box:before{
	position: absolute; content: '';
	left: -110px; top: 168px;
	width: 190px; height: 108px;
	border-radius: 50%;
	box-shadow: 0 0 0 0 rgba(0, 209, 249, 0.15);
	animation: ripple 3s infinite;
	transition: all .4s ease;
	}
	.service-block-two .inner-box .icon-box .icon {
		position: inherit;
		width: 106px;
		height: 97px;
		text-align: center;
		border-radius: 50%;
	}

</style>
<!--Global token-->
<script>
	<?php echo 'var global_token = "'.$token.'";'; ?>
</script>
<!-- swiper-carousel-cube -->
<section class="swiper-carousel" style="background-image: url(assets/images/shape/shape-15.png);">
	<div class="swiper mySwiper swiper-carousel-fondo" >
		<div class="swiper-wrapper">
			<div class="swiper-slide swiper-slide-body" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-carrusel-1"][0]; ?>);">
				<div class="swiper-slide-text">
					<h2 class="swiper-slide-title"><?php echo $SECCIONES["INICIO"]["Titulo-carrusel-1"][0]; ?></h2>
					<p class="swiper-slide-p"><?php echo $SECCIONES["INICIO"]["Texto-carrusel-1"][0]; ?></p>
					<div class="swiper-slide-btns">
						<button class="swiper-slide-btn swiper-slide-btn-one"><a class="swiper-slide-a-one" href="albercas"><?php echo $SECCIONES["INICIO"]["Boton-carrusel-1"][0]; ?></a></button>
						<button class="swiper-slide-btn swiper-slide-btn-two"><a class="swiper-slide-a-two" href="contacto"><?php echo $SECCIONES["INICIO"]["Boton2-carrusel-1"][0]; ?></a></button>
					</div>
				</div>
			</div>
			<div class="swiper-slide swiper-slide-body" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-carrusel-2"][0]; ?>);">
				<div class="swiper-slide-text">
					<h2 class="swiper-slide-title"><?php echo $SECCIONES["INICIO"]["Titulo-carrusel-2"][0]; ?></h2>
					<p class="swiper-slide-p"><?php echo $SECCIONES["INICIO"]["Texto-carrusel-2"][0]; ?></p>
					<div class="swiper-slide-btns">
						<button class="swiper-slide-btn swiper-slide-btn-one"><a class="swiper-slide-a-one" href="albercas"><?php echo $SECCIONES["INICIO"]["Boton-carrusel-2"][0]; ?></a></button>
						<button class="swiper-slide-btn swiper-slide-btn-two"><a class="swiper-slide-a-two" href="contacto"><?php echo $SECCIONES["INICIO"]["Boton2-carrusel-2"][0]; ?></a></button>
					</div>
				</div>
			</div>
			<div class="swiper-slide swiper-slide-body" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-carrusel-3"][0]; ?>);">
				<div class="swiper-slide-text">
					<h2 class="swiper-slide-title"><?php echo $SECCIONES["INICIO"]["Titulo-carrusel-3"][0]; ?></h2>
					<p class="swiper-slide-p"><?php echo $SECCIONES["INICIO"]["Texto-carrusel-3"][0]; ?></p>
					<div class="swiper-slide-btns">
						<button class="swiper-slide-btn swiper-slide-btn-one"><a class="swiper-slide-a-one" href="albercas"><?php echo $SECCIONES["INICIO"]["Boton-carrusel-3"][0]; ?></a></button>
						<button class="swiper-slide-btn swiper-slide-btn-two"><a class="swiper-slide-a-two" href="contacto"><?php echo $SECCIONES["INICIO"]["Boton2-carrusel-3"][0]; ?></a></button>
					</div>
				</div>
			</div>
		</div>
		<div class="swiper-button-next"></div>
		<div class="swiper-button-prev"></div>
	</div>
</section>
<!-- swiper-carousel-cube -->

<!-- feature-section -->
<section class="feature-section alternat-2 centred">
	<div class="auto-container">
		<div class="inner-container wow fadeInLeft animated" data-wow-delay="00ms" data-wow-duration="1500ms">
			<div class="title-text mt-5 pt-5">
				<h2 class="mondepool-title"><?php echo $SECCIONES["INICIO"]["Titulo-proceso"][0]; ?></h2>
			</div>
			<div class="row clearfix">
				<div class="col-lg-3 col-md-6 col-sm-12 feature-block col-sm-6 service-block" >
                	<div class="feature-block-one fadeInUp feature-block service-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                	    <div class="inner-box">
                	        <div class="icon-box">
								<h4 class="mondepool-title"><?php echo $SECCIONES["INICIO"]["Numero-proceso-1"][0]; ?></h4>
								<p><?php echo $SECCIONES["INICIO"]["Texto-proceso-1"][0]; ?></p>
								<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-proceso-1"][0]; ?>" class="icon" width="100%">
                	        </div>
                	    </div>
                	</div>
                </div>

				<div class="col-lg-3 col-md-6 col-sm-12 feature-block col-sm-6 service-block" >
                    <div class="feature-block-one fadeInUp feature-block service-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box">
								<h4 class="mondepool-title"><?php echo $SECCIONES["INICIO"]["Numero-proceso-2"][0]; ?></h4>
								<p><?php echo $SECCIONES["INICIO"]["Texto-proceso-2"][0]; ?></p>
								<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-proceso-2"][0]; ?>" class="icon" width="100%">
                            </div>
                        </div>
                    </div>
                </div>

				<div class="col-lg-3 col-md-6 col-sm-12 feature-block col-sm-6 service-block">
					<div class="feature-block-one fadeInUp feature-block service-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
						<div class="inner-box">
							<div class="icon-box">
							<!-- <div class="shape" style="background-image: url(assets/images/shape/shape-3.png);"></div> -->
							<h4 class="mondepool-title"><?php echo $SECCIONES["INICIO"]["Numero-proceso-3"][0]; ?></h4>
							<p><?php echo $SECCIONES["INICIO"]["Texto-proceso-3"][0]; ?></p>
							<div><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-proceso-3"][0]; ?>" class="icon" width="100%"></div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-lg-3 col-md-6 col-sm-12 feature-block col-sm-6 service-block">
					<div class="feature-block-one fadeInUp feature-block service-block-two wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">
						<div class="inner-box">
							<div class="icon-box">
							<h4 class="mondepool-title"><?php echo $SECCIONES["INICIO"]["Numero-proceso-4"][0]; ?></h4>
							<p><?php echo $SECCIONES["INICIO"]["Texto-proceso-4"][0]; ?></p>
							<div><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-proceso-4"][0]; ?>" class="icon" width="100%"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- feature-section end -->
<!-- shop-section -->
<section class="shop-section centred pt-145">
	<div class="auto-container">
		<div class="sec-title">
			<h2 class="mondepool-title"><?php echo $SECCIONES["INICIO"]["Titulo-novedades"][0]; ?></h2>
		</div>
		<div class="auto-container">
			<div class="row align-items-center clearfix">
				<div class="col-lg-6 col-md-12 col-sm-12 image-column">
					<figure class="image-box clearfix wow fadeInLeft animated" data-wow-delay="00ms" data-wow-duration="1500ms">
						<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["Imagen-novedades"][0]; ?>">
					</figure>
				</div>
				<div class="col-lg-6 col-md-12 col-sm-12 content-column">
					<div class="content_block_1">
						<div class="content-box wow fadeInRight animated" data-wow-delay="00ms" data-wow-duration="1500ms">
							<div class="sec-title">
								<h2 class="mondepool-title"><?php echo $SECCIONES["INICIO"]["Titulo2-novedades"][0]; ?></h2>
							</div>
							<div class="text">
								<p><?php echo $SECCIONES["INICIO"]["Texto-novedades"][0]; ?></p>
							</div>
							<div class="btn-box">
								<a href="contacto" class="theme-btn btn-one"><?php echo $SECCIONES["INICIO"]["Boton-novedades"][0]; ?></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="sec-title mt-5 pt-3">
			<h3 class="mondepool-title"><?php echo $SECCIONES["INICIO"]["Titulo-modelos"][0]; ?></h3>
		</div>
		<div class="row clearfix">
			<div class="col-lg-4 col-md-6 col-sm-12 shop-block">
				<div class="shop-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500m">
					<div class="inner-box">
						<figure class="image-box"><img src="<?php echo $global_public_repo . '/' . $MODELO1['IMAGEN']; ?>" alt=""></figure>
						<div class="lower-content">
							<div class="shape" style="background-image: url(assets/images/shape/shape-7.png);"></div>
							<h4 class="mondepool-title"><a href="./accesorios/<?php echo $MODELO1['PERMALINK']; ?>"><?php echo $MODELO1['NOMBRE']; ?></a></h4>
							<p><?php echo $MODELO1['DESCRIPCION']; ?></p>
							<div class="btn-box">
								<a href="./accesorios/<?php echo $MODELO1['PERMALINK']; ?>" class="theme-btn btn-two">Ver más</a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 col-sm-12 shop-block">
				<div class="shop-block-one wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500m">
					<div class="inner-box">
						<figure class="image-box"><img src="<?php echo $global_public_repo . '/' . $MODELO2['IMAGEN']; ?>" alt=""></figure>
						<div class="lower-content">
							<div class="shape" style="background-image: url(assets/images/shape/shape-7.png);"></div>
							<h4 class="mondepool-title"><a href="./accesorios/<?php echo $MODELO1['PERMALINK']; ?>"><?php echo $MODELO2['NOMBRE']; ?></a></h4>
							<p><?php echo $MODELO2['DESCRIPCION']; ?></p>
							<div class="btn-box">
								<a href="./accesorios/<?php echo $MODELO2['PERMALINK']; ?>" class="theme-btn btn-two">Ver más</a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 col-sm-12 shop-block">
				<div class="shop-block-one wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500m">
					<div class="inner-box">
						<figure class="image-box"><img src="<?php echo $global_public_repo . '/' . $MODELO3['IMAGEN']; ?>" alt=""></figure>
						<div class="lower-content">
							<div class="shape" style="background-image: url(assets/images/shape/shape-7.png);"></div>
							<h4 class="mondepool-title"><a href="./accesorios/<?php echo $MODELO1['PERMALINK']; ?>"><?php echo $MODELO3['NOMBRE']; ?></a></h4>
							<p><?php echo $MODELO3['DESCRIPCION']; ?></p>
							<div class="btn-box">
								<a href="./accesorios/<?php echo $MODELO3['PERMALINK']; ?>" class="theme-btn btn-two">Ver más</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- shop-section end -->
<!-- team-section -->
<!-- Por qué hacer tu compra section end -->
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
	<div class="col-md-12 col-sm-12">
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15046.607659361714!2d-99.04903557101538!3d19.47056888063594!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1fb0f047d661d%3A0x4e2f51af368cf46!2sBlvrd%20Bosque%20de%20Africa%2071%2C%20Bosques%20de%20Aragon%2C%2057170%20Nezahualc%C3%B3yotl%2C%20M%C3%A9x.!5e0!3m2!1ses!2smx!4v1639519010419!5m2!1ses!2smx" width="100%" height="450" style="border:0;margin-left: 10px;" allowfullscreen="" loading="lazy"></iframe>
	</div>

<script src="inicio.js"></script>
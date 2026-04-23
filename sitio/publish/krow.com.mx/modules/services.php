<section id="services">
<!--Sticky Header-->
<div class="sticky-header">
	<div class="auto-container clearfix">
		<!--Logo-->
		<div class="logo pull-left">
			<a href="index.html" class="img-responsive"><img src="<?php echo $ref_rel; ?>assets/images/logo-small.png"
					alt="" title=""></a>
		</div>

		<!--Right Col-->
		<div class="right-col pull-right">
			<!-- Main Menu -->
			<nav class="main-menu navbar-expand-md">
				<div class="navbar-collapse collapse clearfix" id="navbarSupportedContent1">
					<ul class="navigation clearfix"><!--Keep This Empty / Menu will come through Javascript--></ul>
				</div>
			</nav><!-- Main Menu End-->
		</div>

	</div>
</div>
<!--End Sticky Header-->

<!-- Mobile Menu  -->
<div class="mobile-menu">
	<div class="menu-backdrop"></div>
	<div class="close-btn"><span class="icon flaticon-cancel-1"></span></div>

	<!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
	<nav class="menu-box">
		<div class="nav-logo"><a href="index.html"><img src="<?php echo $ref_rel; ?>assets/images/nav-logo.png" alt=""
					title=""></a></div>

		<ul class="navigation clearfix"><!--Keep This Empty / Menu will come through Javascript--></ul>
	</nav>
</div><!-- End Mobile Menu -->

</header>
<!-- End Main Header -->

<!-- Page Title -->
<section class="page-title" style="background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Servicios-1-foto"][0]; ?>); background-position: center center; background-size: cover; ">
	<div class="auto-container">
		<div class="content">
			<h2><?php echo $SECCIONES["Servicios"]["Introduccion-1-titulo"][0]; ?></h2>
			<!-- <h2>Servicios y Amenidades</h2> -->
			<div class="text">
				<p><?php echo $SECCIONES["Servicios"]["Descripcion-1"][0]; ?></p>
				<!-- <p>Explora nuestros servicios y amenidades diseñados para ti.</p> -->
			</div>
			<ul class="page-breadcrumb">
				<li><a href="<?php echo $ref_rel; ?>inicio">Inicio</a></li>
				<li><?php echo $SECCIONES["Servicios"]["Ruta-1"][0]; ?></li>
				<!-- <li>Servicios y Amenidades</li> -->
			</ul>
		</div>
	</div>
</section>
<!-- End Page Title -->

<!-- Inicio Seccion de Amenidades -->
<section id="amenidades" class="services-section-five">
	<div class="pattern-layer"
		style="background-image:url(<?php echo $ref_rel; ?>assets/images/background/pattern-17.png)"></div>
	<div class="auto-container">
		<!-- Sec Title -->
		<div class="sec-title style-two centered">
			<div class="inner-title">
				<div class="title"><?php echo $SECCIONES["Servicios"]["Amenidades-1-titulo"][0]; ?></div>
				<!-- <div class="title">Amenidades que Enriquecen tu Experiencia en KROW</div> -->
				<h2><?php echo $SECCIONES["Servicios"]["Amenidades-1-subtitulo"][0]; ?></h2>
				<!-- <h2>En KROW, sabemos que un entorno de trabajo excepcional va más allá del espacio que ocupas.</h2> -->
				<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidades-1-descripcion"][0]; ?></div>
				<!-- <div class="text">Es por eso que hemos creado un ecosistema completo de amenidades diseñado para hacer
					tu día a día más cómodo, productivo y agradable. Aquí, cada detalle cuenta, porque tu experiencia lo
					es todo.</div> -->
			</div>
		</div>

		<!-- Services Carousel -->
		<div class="services-carousel owl-carousel owl-theme">
			<!-- Amenidad 1 -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-couch"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-1-titulo"][0]; ?></a></h3>
						<!-- <h3><a href="service-architecture.html">Áreas Comunes: Espacios para Conectar y Colaborar</a> -->
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-1-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent.</div> -->
					</div>
				</div>
			</div>

			<!-- Amenidad 2 -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-mug-hot"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-2-titulo"][0]; ?></a></h3>
						<!-- <h3><a href="service-architecture.html">Coffee & Tea Break: Energía para Tu Día</a></h3> -->
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-2-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent.</div> -->
					</div>
				</div>
			</div>

			<!-- Amenidad 3 -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-person-biking"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-3-titulo"][0]; ?></a></h3>
						<!-- <h3><a href="service-architecture.html">Bicicletas: Muévete con Libertad</a></h3> -->
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-3-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent.</div> -->
					</div>
				</div>
			</div>

			<!-- Amenidad 4 -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-calendar-days"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-4-titulo"][0]; ?></a></h3>
						<!-- <h3><a href="service-architecture.html">Eventos: Aprende, Conecta y Crece</a></h3> -->
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-4-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent.</div> -->
					</div>
				</div>
			</div>

			<!-- Amenidad 5 -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-print"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-5-titulo"][0]; ?></a></h3>
						<!-- <h3><a href="service-architecture.html">Copias/Escáner: Simplificando tus Tareas Diarias</a> -->
						
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-5-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent.</div> -->
					</div>
				</div>
			</div>

			<!-- Amenidad 6 -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-boxes-packing"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-6-titulo"][0]; ?></a>
						<!-- <h3><a href="service-architecture.html">Gestión y Recepción de Paquetería: Todo Bajo Control</a> -->
						</h3>
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-6-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent.</div> -->
					</div>
				</div>
			</div>

			<!-- Fila 3 -->

			<!-- Services Block Three -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-wifi"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-7-titulo"][0]; ?></a>
						<!-- <h3><a href="service-architecture.html">Internet de Alta Velocidad: Conéctate sin Límites</a> -->
						</h3>
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-7-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent</div> -->
					</div>
				</div>
			</div>

			<!-- Services Block Three -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-spray-can-sparkles"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-8-titulo"][0]; ?></a></h3>
						<!-- <h3><a href="service-architecture.html">Limpieza: Un Espacio Siempre Impecable</a></h3> -->
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-8-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent</div> -->
					</div>
				</div>
			</div>

			<!-- Services Block Three -->
			<div class="slide-item">
				<div class="services-block-three style-two">
					<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="icon-box">
							<span><i class="fa-solid fa-paw"></i></span>
						</div>
						<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-9-titulo"][0]; ?></a>
						<!-- <h3><a href="service-architecture.html">Pet Friendly: Tu Compañero También es Bienvenido</a> -->
						</h3>
						<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-9-descripcion"][0]; ?></div>
						<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
							prompta facil isi interesset. An denique praesent</div> -->
					</div>
				</div>
			</div>

			<!-- Fila 4 -->

			<!-- Services Block Three -->
			<div class="services-block-three style-two">
				<div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
					<div class="icon-box">
						<span><i class="fa-solid fa-utensils"></i></span>
					</div>
					<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-10-titulo"][0]; ?></a></h3>
					<!-- <h3><a href="service-architecture.html">Cafetería: Un Bocado Siempre a Mano</a></h3> -->
					<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-10-descripcion"][0]; ?></div>
					<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
						prompta facil isi interesset. An denique praesent</div> -->
				</div>
			</div>

			<!-- Services Block Three -->
			<div class="services-block-three style-two">
				<div class="inner-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
					<div class="icon-box">
						<span><i class="fa-solid fa-phone"></i></span>
					</div>
					<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-11-titulo"][0]; ?></a></h3>
					<!-- <h3><a href="service-architecture.html">Telefonía: Siempre en Contacto</a></h3> -->
					<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-11-descripcion"][0]; ?></div>
					<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
						prompta facil isi interesset. An denique praesent</div> -->
				</div>
			</div>

			<!-- Services Block Three -->
			<div class="services-block-three style-two">
				<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
					<div class="icon-box">
						<span><i class="fa-solid fa-percent"></i></span>
					</div>
					<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-12-titulo"][0]; ?></a></h3>
					<!-- <h3><a href="service-architecture.html">Descuentos: Beneficios que Valen la Pena</a></h3> -->
					<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-12-descripcion"][0]; ?></div>
					<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
						prompta facil isi interesset. An denique praesent</div> -->
				</div>
			</div>

			<!-- Services Block Three -->
			<div class="services-block-three style-two">
				<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
					<div class="icon-box">
						<span><i class="fa-solid fa-bell-concierge"></i></span>
					</div>
					<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-13-titulo"][0]; ?></a></h3>
					<!-- <h3><a href="service-architecture.html">Recepción: Tu Primer Punto de Contacto</a></h3> -->
					<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-13-descripcion"][0]; ?></div>
					<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
						prompta facil isi interesset. An denique praesent</div> -->
				</div>
			</div>

			<!-- Services Block Three -->
			<div class="services-block-three style-two">
				<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
					<div class="icon-box">
						<span><i class="fa-solid fa-list-check"></i></span>
					</div>
					<h3><a href="#"><?php echo $SECCIONES["Servicios"]["Amenidad-14-titulo"][0]; ?></a></h3>
					<!-- <h3><a href="service-architecture.html">Gestión de Invitados: Bienvenidos con Estilo</a></h3> -->
					<div class="text"><?php echo $SECCIONES["Servicios"]["Amenidad-14-descripcion"][0]; ?></div>
					<!-- <div class="text">Convenire gubergren vix. Habeo facetpri put ent maluisset intellegam vixt vim
						prompta facil isi interesset. An denique praesent</div> -->
				</div>
			</div>



		</div>
	</div>
</section>
<!-- Final Seccion de Amenidades -->

<!-- Sec Title -->
<div id="service" class="sec-title-two">
	<div class="image-layer" style="background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Servicios-1-fondo"][0]; ?>)"></div>
	<!-- <div class="image-layer" style="background-image:url(assets/images/background/5.jpg)"></div> -->
	<div class="auto-container">
		<div class="title-inner">
			<div class="title"><?php echo $SECCIONES["Servicios"]["Servicios-1-titulo"][0]; ?></div>
			<!-- <div class="title">Nuestros Servicios</div> -->
			<h2><?php echo $SECCIONES["Servicios"]["Servicios-1-subtitulo"][0]; ?></h2>
			<!-- <h2>Calidad, Innovación y Eficiencia a tu Alcance</h2> -->
		</div>
	</div>
</div>

<!-- Services Section Three -->
<section class="services-section-three">
	<div class="pattern-layer"
		style="background-image:url(<?php echo $ref_rel; ?>assets/images/background/pattern-11.png)"></div>
	<div class="pattern-layer-two"
		style="background-image:url(<?php echo $ref_rel; ?>assets/images/background/pattern-11.png)"></div>
	<div class="auto-container">

		<!-- Services Block Four -->
		<div class="services-block-five">
			<div class="inner-box">
				<div class="row clearfix">

					<!-- Content Column -->
					<div class="content-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column">
							<h3><a href="service-architecture.html"><?php echo $SECCIONES["Servicios"]["Servicio-1-titulo"][0]; ?></a></h3>
							<!-- <h3><a href="service-architecture.html">Oficinas Privadas en KROW: Tu Espacio
									Personalizado</a></h3> -->
							<div class="text">
								<?php echo $SECCIONES["Servicios"]["Servicio-1-descripcion"][0]; ?>

								<!-- <p>En KROW ofrecemos oficinas privadas adaptadas a tus necesidades:</p>
								<ul>
									<li><strong>Oficina Pequeña</strong>: Para individuos o equipos reducidos, un
										espacio íntimo y funcional.</li>
									<li><strong>Oficina Mediana</strong>: Equilibrio perfecto entre privacidad y
										colaboración para grupos de tamaño medio.</li>
									<li><strong>Oficina Grande</strong>: Espacios amplios para equipos grandes o quienes
										buscan más libertad.</li>
								</ul>
								<br>
								<p>Únete a nosotros y transforma tu forma de trabajar en un entorno colaborativo lleno
									de oportunidades.</p> -->
							</div>
						</div>
					</div>

					<!-- Image Column -->
					<div class="image-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="image">
								<a href="service-architecture.html"><img
										src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Servicio-1-foto"][0]; ?>" alt="" /></a>
								<!-- <a href="service-architecture.html"><img
										src="assets/images/resource/krow-2.jpg" alt="" /></a> -->
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>

		<!-- Services Block Four -->
		<div class="services-block-five style-two">
			<div class="inner-box">
				<div class="row clearfix">

					<!-- Image Column -->
					<div class="image-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="image">
								<a href="service-architecture.html"><img
										src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Servicio-2-foto"][0]; ?>" alt="" /></a>
								<!-- <a href="service-architecture.html"><img
										src="assets/images/resource/krow-4.jpg" alt="" /></a> -->
							</div>
						</div>
					</div>
					<!-- comentarios -->
					<!-- Content Column -->
					<div class="content-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column">
							<h3><a href="service-architecture.html"><?php echo $SECCIONES["Servicios"]["Servicio-2-titulo"][0]; ?></a></h3>
							<!-- <h3><a href="service-architecture.html">Salas de Juntas en KROW: Donde Cada Reunión se
									Convierte en Oportunidad</a></h3> -->
							<div class="text">
								<?php echo $SECCIONES["Servicios"]["Servicio-2-descripcion"][0]; ?>
								<!-- <p>En <em>KROW</em>, nuestras <b>Salas de Juntas</b> brindan el entorno ideal para presentar ideas, colaborar y cerrar 
								acuerdos exitosos.</p>
							
								<p><strong><em>Espacios que Inspiran</em></strong></p>
								
								<p>Nuestras <b>Salas de Juntas</b>, con capacidad para 8 personas, ofrecen comodidad, tecnología avanzada y opciones 
								personalizables, como coffee breaks y comidas.</p> 

								<p>Reserva hoy en <em>KROW</em> y garantiza el entorno perfecto para tus 
								reuniones.</p> -->
							</div>

							<a href="<?php echo json_decode($SECCIONES["Servicios"]["Servicio-2-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Servicios"]["Servicio-2-boton"][0], true)["texto"]; ?></a>
							<!-- <a href="membership" class="btn btn-warning" style="margin-top: 15px; ">Reserva Ahora</a> -->

							
						</div>
					</div>

				</div>

			</div>
		</div>

		<!-- Services Block Four -->
		<div class="services-block-five">
			<div class="inner-box">
				<div class="row clearfix">

					<!-- Content Column -->
					<div class="content-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column">
							<h3><a href="service-architecture.html"><?php echo $SECCIONES["Servicios"]["Servicio-3-titulo"][0]; ?>
							</a></h3>
							<!-- <h3><a href="service-architecture.html">Playroom en KROW: Espacio Versátil para Capacitación
									y Eventos</a></h3> -->
							<div class="text">
								<?php echo $SECCIONES["Servicios"]["Servicio-3-descripcion"][0]; ?>

								<!-- <p>El <b>Playroom</b> de <em>KROW</em> es un espacio dinámico y cómodo para capacitaciones, cursos y charlas,
								 con capacidad para hasta 20 personas, ideal para eventos profesionales.</p>

								<p>Disfruta de aire acondicionado y acceso a la terraza en el <b>Playroom</b>. Añade un coffee break con 
								bocadillos para mejorar la experiencia.</p>

								<p>Reserva en <em>KROW</em> y asegura un evento cómodo y profesional.</p> -->
							</div>

							<a href="<?php echo json_decode($SECCIONES["Servicios"]["Servicio-3-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Servicios"]["Servicio-3-boton"][0], true)["texto"]; ?></a>
							<!-- <a href="membership" class="btn btn-warning" style="margin-top: 15px; ">Reserva Ahora</a> -->

						</div>
					</div>

					<!-- Image Column -->
					<div class="image-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="image">
								<a href="service-architecture.html"><img
										src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Servicio-3-foto"][0]; ?>" alt="" /></a>
								<!-- <a href="service-architecture.html"><img
										src="assets/images/resource/krow-3.jpg" alt="" /></a> -->
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>

		<!-- Services Block Four -->
		<div class="services-block-five style-two">
			<div class="inner-box">
				<div class="row clearfix">

					<!-- Image Column -->
					<div class="image-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="image">
								<a href="service-architecture.html"><img
										src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Servicio-4-foto"][0]; ?>" alt="" /></a>
								<!-- <a href="service-architecture.html"><img
										src="assets/images/resource/krow-5.jpg" alt="" /></a> -->
							</div>
						</div>
					</div>

					<!-- Content Column -->
					<div class="content-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column">
							<h3><a href="service-architecture.html"><?php echo $SECCIONES["Servicios"]["Servicio-4-titulo"][0]; ?></a></h3>
							<!-- <h3><a href="service-architecture.html">Terraza y Rooftop en KROW: Espacios Únicos con
									Vistas Privilegiadas</a></h3> -->
							<div class="text">
								<?php echo $SECCIONES["Servicios"]["Servicio-4-descripcion"][0]; ?>

								<!-- <p>En <em>KROW</em>, contamos con la <b>Terraza y el Rooftop</b>, dos espacios ideales con vistas impresionantes, 
								perfectos para hacer de tu evento una experiencia inolvidable.</p>

								<p><strong><em>Terraza</em></strong></p>

								<p>Ideal para eventos íntimos, nuestra terraza con capacidad para 60 personas ofrece una vista 
								panorámica sobre la antigua estación de trenes de Querétaro, perfecta para reuniones o celebraciones 
								al aire libre.</p>

								<p><strong><em>Rooftop</em></strong></p>

								<p>Nuestro <b>Rooftop</b>, con capacidad para 150 personas, es perfecto para grandes eventos. Ofrece una vista 
								espectacular de la ciudad, ideal para lanzamientos, pláticas o celebraciones. Cotiza tu evento con nosotros 
								y asegura el mejor espacio para tu ocasión especial.</p> -->

							</div>

							<a href="<?php echo json_decode($SECCIONES["Servicios"]["Servicio-4-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Servicios"]["Servicio-4-boton"][0], true)["texto"]; ?></a>
							<!-- <a href="contact" class="btn btn-warning" style="margin-top: 15px; ">Solicita una Cotización</a> -->

						</div>
					</div>

				</div>

			</div>
		</div>

		<div class="services-block-five">
			<div class="inner-box">
				<div class="row clearfix">

					<!-- Content Column -->
					<div class="content-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column">
							<h3><a href="service-architecture.html"><?php echo $SECCIONES["Servicios"]["Servicio-5-titulo"][0]; ?></a></h3>
							<!-- <h3><a href="service-architecture.html">Espacios Especiales en KROW</a></h3> -->
							<div class="text">
								<?php echo $SECCIONES["Servicios"]["Servicio-5-descripcion"][0]; ?>

								<!-- <p>Además de nuestras áreas principales, en <em>KROW</em> ofrecemos espacios especiales diseñados para 
								satisfacer necesidades únicas. ¿Buscas algo específico? Cuéntanos qué necesitas y con gusto 
								encontraremos el lugar perfecto para ti.</p>

								<p><strong><em>¡Descubre el espacio ideal para tu próximo proyecto!</em></strong></p> -->


							</div>

							<a href="<?php echo json_decode($SECCIONES["Servicios"]["Servicio-5-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Servicios"]["Servicio-5-boton"][0], true)["texto"]; ?></a>
							<!-- <a href="contact" class="btn btn-warning" style="margin-top: 15px; ">Contáctanos</a> -->

						</div>
					</div>

					<!-- Image Column -->
					<div class="image-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="image">
								<a href="service-architecture.html"><img
										src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Servicio-5-foto"][0]; ?>" alt="" /></a>
								<!-- <a href="service-architecture.html"><img
										src="assets/images/resource/krow-7.jpg" alt="" /></a> -->
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>

	</div>
</section>
<!-- End Services Section Three -->

<!-- Sec Title -->
<!-- <div class="sec-title-two">
	<div class="image-layer" style="background-image:url(images/background/5.jpg)"></div>
	<div class="auto-container">
		<div class="title-inner">
			<div class="title">Projects that matters</div>
			<h2>Featured Works .</h2>
		</div>
	</div>
</div> -->

<!-- Projects Section Two -->
<section class="project-section-two style-two">
		<div class="outer-container">
			<div class="four-item-carousel owl-carousel owl-theme">

				<!-- Project Block Two -->
				<div class="project-block-two">
					<div class="inner-box">
						<div class="image">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Carrusel-1-foto"][0]; ?>" alt="" />
							<!-- <img src="assets/images/gallery/38.jpg" alt="" /> -->
							<!-- Overlay Box -->
							<div class="overlay-box">
								<div class="overlay-inner">
									<div class="overlay-content">
										<a class="plus" href="<?php echo $ref_rel; ?>assets/images/gallery/41.jpg"
											data-fancybox="gallery-1" data-caption="">
											<img src="<?php echo $ref_rel; ?>assets/images/logos.png" alt="Icono"
												class="icon-image" />
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Project Block Two -->
				<div class="project-block-two">
					<div class="inner-box">
						<div class="image">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Carrusel-2-foto"][0]; ?>" alt="" />
							<!-- <img src="assets/images/gallery/39.jpg" alt="" /> -->
							<!-- Overlay Box -->
							<div class="overlay-box">
								<div class="overlay-inner">
									<div class="overlay-content">
										<a class="plus" href="<?php echo $ref_rel; ?>assets/images/gallery/41.jpg"
											data-fancybox="gallery-1" data-caption="">
											<img src="<?php echo $ref_rel; ?>assets/images/logos.png" alt="Icono"
												class="icon-image" />
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Project Block Two -->
				<div class="project-block-two">
					<div class="inner-box">
						<div class="image">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Carrusel-3-foto"][0]; ?>" alt="" />
							<!-- <img src="assets/images/gallery/40.jpg" alt="" /> -->
							<!-- Overlay Box -->
							<div class="overlay-box">
								<div class="overlay-inner">
									<div class="overlay-content">
										<a class="plus" href="<?php echo $ref_rel; ?>assets/images/gallery/41.jpg"
											data-fancybox="gallery-1" data-caption="">
											<img src="<?php echo $ref_rel; ?>assets/images/logos.png" alt="Icono"
												class="icon-image" />
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Project Block Two -->
				<div class="project-block-two">
					<div class="inner-box">
						<div class="image">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Servicios"]["Carrusel-4-foto"][0]; ?>" alt="" />
							<!-- <img src="assets/images/gallery/41.jpg" alt="" /> -->
							<!-- Overlay Box -->
							<div class="overlay-box">
								<div class="overlay-inner">
									<div class="overlay-content">
										<a class="plus" href="<?php echo $ref_rel; ?>assets/images/gallery/41.jpg"
											data-fancybox="gallery-1" data-caption="">
											<img src="<?php echo $ref_rel; ?>assets/images/logos.png" alt="Icono"
												class="icon-image" />
										</a>

										<!-- <h3><a href="team.html">Portion Interior</a></h3>
										<div class="category">Home Design</div> -->
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>

		</div>
	</section>
<!-- End Projects Section Two -->
</section>
<!-- Testimonial Section Two -->
<!-- <section class="testimonial-section-two style-two">
	<div class="auto-container">
		<div class="testimonial-outer">

			
			<div class="client-testimonial-carousel owl-carousel owl-theme">

				
				<div class="testimonial-block-three">
					<div class="inner-box">
						<div class="quote-icon flaticon-left-quote"></div>
						<h3>INTENAX</h3>
						<div class="text">Habeo facete pri ei. Putent maluisset intellegam vixte vim prompta facilisi
							interesset te. An denique pro torquatos adipiscing pro, pro no odio modus. Mea malis summo
							ut. Ex ipsum dolore assueverit nec, facer imperdiet postea laoreet vulputate has. Beyond
							more stoic this along goodness hey this this wow manatee mongoose one as since flustered
							impressive manifest far crud opened inside owing punitively around</div>
						<div class="author-name">thomas henry</div>
						<div class="designation">Interior Design Customer</div>
					</div>
				</div>

				
				<div class="testimonial-block-three">
					<div class="inner-box">
						<div class="quote-icon flaticon-left-quote"></div>
						<h3>INTENAX</h3>
						<div class="text">Habeo facete pri ei. Putent maluisset intellegam vixte vim prompta facilisi
							interesset te. An denique pro torquatos adipiscing pro, pro no odio modus. Mea malis summo
							ut. Ex ipsum dolore assueverit nec, facer imperdiet postea laoreet vulputate has. Beyond
							more stoic this along goodness hey this this wow manatee mongoose one as since flustered
							impressive manifest far crud opened inside owing punitively around</div>
						<div class="author-name">thomas henry</div>
						<div class="designation">Interior Design Customer</div>
					</div>
				</div>

				
				<div class="testimonial-block-three">
					<div class="inner-box">
						<div class="quote-icon flaticon-left-quote"></div>
						<h3>INTENAX</h3>
						<div class="text">Habeo facete pri ei. Putent maluisset intellegam vixte vim prompta facilisi
							interesset te. An denique pro torquatos adipiscing pro, pro no odio modus. Mea malis summo
							ut. Ex ipsum dolore assueverit nec, facer imperdiet postea laoreet vulputate has. Beyond
							more stoic this along goodness hey this this wow manatee mongoose one as since flustered
							impressive manifest far crud opened inside owing punitively around</div>
						<div class="author-name">thomas henry</div>
						<div class="designation">Interior Design Customer</div>
					</div>
				</div>

				
				<div class="testimonial-block-three">
					<div class="inner-box">
						<div class="quote-icon flaticon-left-quote"></div>
						<h3>INTENAX</h3>
						<div class="text">Habeo facete pri ei. Putent maluisset intellegam vixte vim prompta facilisi
							interesset te. An denique pro torquatos adipiscing pro, pro no odio modus. Mea malis summo
							ut. Ex ipsum dolore assueverit nec, facer imperdiet postea laoreet vulputate has. Beyond
							more stoic this along goodness hey this this wow manatee mongoose one as since flustered
							impressive manifest far crud opened inside owing punitively around</div>
						<div class="author-name">thomas henry</div>
						<div class="designation">Interior Design Customer</div>
					</div>
				</div>

				
				<div class="testimonial-block-three">
					<div class="inner-box">
						<div class="quote-icon flaticon-left-quote"></div>
						<h3>INTENAX</h3>
						<div class="text">Habeo facete pri ei. Putent maluisset intellegam vixte vim prompta facilisi
							interesset te. An denique pro torquatos adipiscing pro, pro no odio modus. Mea malis summo
							ut. Ex ipsum dolore assueverit nec, facer imperdiet postea laoreet vulputate has. Beyond
							more stoic this along goodness hey this this wow manatee mongoose one as since flustered
							impressive manifest far crud opened inside owing punitively around</div>
						<div class="author-name">thomas henry</div>
						<div class="designation">Interior Design Customer</div>
					</div>
				</div>

				
				<div class="testimonial-block-three">
					<div class="inner-box">
						<div class="quote-icon flaticon-left-quote"></div>
						<h3>INTENAX</h3>
						<div class="text">Habeo facete pri ei. Putent maluisset intellegam vixte vim prompta facilisi
							interesset te. An denique pro torquatos adipiscing pro, pro no odio modus. Mea malis summo
							ut. Ex ipsum dolore assueverit nec, facer imperdiet postea laoreet vulputate has. Beyond
							more stoic this along goodness hey this this wow manatee mongoose one as since flustered
							impressive manifest far crud opened inside owing punitively around</div>
						<div class="author-name">thomas henry</div>
						<div class="designation">Interior Design Customer</div>
					</div>
				</div>

			</div>

			
			<div class="client-thumb-outer">
				<div class="client-thumbs-carousel owl-carousel owl-theme">
					<div class="thumb-item">
						<figure class="thumb-box"><img src="assets/images/resource/author-3.jpg"
								alt=""></figure>
					</div>
					<div class="thumb-item">
						<figure class="thumb-box"><img src="assets/images/resource/author-4.jpg"
								alt=""></figure>
					</div>
					<div class="thumb-item">
						<figure class="thumb-box"><img src="assets/images/resource/author-5.jpg"
								alt=""></figure>
					</div>
					<div class="thumb-item">
						<figure class="thumb-box"><img src="assets/images/resource/author-3.jpg"
								alt=""></figure>
					</div>
					<div class="thumb-item">
						<figure class="thumb-box"><img src="assets/images/resource/author-4.jpg"
								alt=""></figure>
					</div>
					<div class="thumb-item">
						<figure class="thumb-box"><img src="assets/images/resource/author-5.jpg"
								alt=""></figure>
					</div>
				</div>
			</div>


		</div>
	</div>
</section> -->
<!-- End Testimonial Section Two -->

<!--Sponsors Section-->
<!-- <section class="sponsors-section-two">
	<div class="container">

		<div class="sponsors-outer">
			
			<ul class="sponsors-carousel owl-carousel owl-theme">
				<li class="slide-item">
					<figure class="image-box"><a href="#"><img src="/images/clients/6.png"
								alt=""></a></figure>
				</li>
				<li class="slide-item">
					<figure class="image-box"><a href="#"><img src="/images/clients/7.png"
								alt=""></a></figure>
				</li>
				<li class="slide-item">
					<figure class="image-box"><a href="#"><img src="/images/clients/8.png"
								alt=""></a></figure>
				</li>
				<li class="slide-item">
					<figure class="image-box"><a href="#"><img src="/images/clients/9.png"
								alt=""></a></figure>
				</li>
				<li class="slide-item">
					<figure class="image-box"><a href="#"><img src="/images/clients/10.png"
								alt=""></a></figure>
				</li>
				<li class="slide-item">
					<figure class="image-box"><a href="#"><img src="/images/clients/6.png"
								alt=""></a></figure>
				</li>
				<li class="slide-item">
					<figure class="image-box"><a href="#"><img src="/images/clients/7.png"
								alt=""></a></figure>
				</li>
				<li class="slide-item">
					<figure class="image-box"><a href="#"><img src="/images/clients/8.png"
								alt=""></a></figure>
				</li>
			</ul>
		</div>

	</div>
</section> -->
<!--End Sponsors Section-->

<script>
	$(document).ready(function () {
		$('.services-carousel').owlCarousel({
			loop: true,
			margin: 30,
			nav: true,
			dots: false,
			autoplay: true,
			autoplayTimeout: 5000,
			responsive: {
				0: {
					items: 1
				},
				600: {
					items: 2
				},
				1000: {
					items: 3
				}
			}
		});
	});
</script>


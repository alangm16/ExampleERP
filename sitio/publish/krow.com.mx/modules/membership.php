<section>
	<!-- Page Title -->
	<section class="page-title" style="background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["Membresias"]["Membresia-1-foto"][0]; ?>)">
	<!-- <section class="page-title" style="background-image:url(assets/images/background/45.jpg)"> -->
		<div class="auto-container">
			<div class="content">
				<h2><?php echo $SECCIONES["Membresias"]["Membresia-1-introduccion"][0]; ?></h2>
				<!-- <h2>Membresias</h2> -->
				<div class="text">
					<p><?php echo $SECCIONES["Membresias"]["Membresia-1-descripcion"][0]; ?></p>
					<!-- <p>Descubre nuestros planes diseñados para ofrecerte flexibilidad y comodidad en cada espacio.</p> -->
				</div>
				<ul class="page-breadcrumb">
					<li><a href="<?php echo $ref_rel; ?>inicio">Inicio</a></li>
					<li><?php echo $SECCIONES["Membresias"]["Membresia-1-ruta"][0]; ?></li>
					<!-- <li>Membresias</li> -->
				</ul>
			</div>
		</div>
	</section>
	<!-- End Page Title -->

	<!-- Branded Section -->
	<section class="branded-section" style="background-image:url(<?php echo $ref_rel; ?>assets/images/gallery/41.jpg)">
		<div class="auto-container">
			<!-- Title Box -->
			<div class="title-box">
				<div class="sec-title light">
					<div class="clearfix">
						<div class="pull-left">
							<div class="title"><?php echo $SECCIONES["Membresias"]["Espacios-1-titulo"][0]; ?></div>
							<!-- <div class="title">Espacios de Coworking:</div> -->
							<h2><?php echo $SECCIONES["Membresias"]["Espacios-1-subtitulo"][0]; ?></h2>
							<!-- <h2> Encuentra el Plan <br> que se Adapta a Ti .</h2> -->
						</div>
						<div class="pull-right">
							<div class="text"> 
								<?php echo $SECCIONES["Membresias"]["Espacios-1-descripcion"][0]; ?>
								<!-- En KROW, ofrecemos planes flexibles de coworking para adaptarnos a las
								necesidades <br> únicas de cada profesional o equipo, desde accesos ocasionales hasta
								pases
								mensuales <br> completos. -->
							</div>
							<div class="link-box" style="margin-top:15px">
                               <a href="<?php echo json_decode($SECCIONES["Membresias"]["Espacios-1-boton"][0], true)["link"]; ?>" class="theme-btn btn-style-one"><?php echo json_decode($SECCIONES["Membresias"]["Espacios-1-boton"][0], true)["texto"]; ?></a>
                               <!-- <a href="https://krowqro.optixapp.com/book/tour/" class="theme-btn btn-style-one">Agendar tour</a> -->
                            </div>
						</div>
					</div>
				</div>
			</div>

			<!-- Lower Section -->
			<div class="lower-section">
				<div class="row clearfix">

					<!-- Brand Block -->
					<div class="brand-block col-lg-6 col-md-12 col-sm-12">
						<div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="upper-box">
								<h3><?php echo $SECCIONES["Membresias"]["Plan-1-titulo"][0]; ?></h3>
								<!-- <h3>DAYPASS .</h3> -->
							</div>
							<div class="lower-box">
								<div class="box-inner">
									<div class="image">
										<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Membresias"]["Plan-1-foto"][0]; ?>" alt="" width="180px" height="180px">
										<!-- <img src="assets/images/resource/8.jpg" alt="" width="180px" height="180px"> -->
									</div>
									<div class="text">
										<?php echo $SECCIONES["Membresias"]["Plan-1-descripcion"][0]; ?>
										<!-- <ul>
											<p>Accede a todas nuestras áreas y disfruta de un entorno productivo y
												dinámico.
											</p>
											<li><strong>Descripción:</strong>: Ideal para quienes necesitan un espacio
												de
												trabajo por un solo día.</li>

											<li><strong>Costo:</strong> $250 MXN</li>
											<li><strong>Caducidad:</strong>15 días naturales desde la compra. </li>
										</ul> -->
										<a href="<?php echo json_decode($SECCIONES["Membresias"]["Plan-1-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Membresias"]["Plan-1-boton"][0], true)["texto"]; ?></a>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Brand Block -->
					<div class="brand-block col-lg-6 col-md-12 col-sm-12">
						<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="upper-box">
								<h3><?php echo $SECCIONES["Membresias"]["Plan-2-titulo"][0]; ?></h3>
								<!-- <h3>KROW 2 .</h3> -->
							</div>
							<div class="lower-box">
								<div class="box-inner">
									<div class="image">
										<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Membresias"]["Plan-2-foto"][0]; ?>" alt=""  width="180px" height="180px">
										<!-- <img src="assets/images/resource/10.jpg" alt=""  width="180px" height="180px"> -->
									</div>
									<div class="text">

										<?php echo $SECCIONES["Membresias"]["Plan-2-descripcion"][0]; ?>

										<!-- <ul>
											<li><strong>Descripción</strong>: Perfecto para acceder durante dos días o
												para
												dos personas en un solo día. Ofrece flexibilidad y es ideal para
												necesidades
												ocasionales.</li>
											<li><strong>Costo:</strong> $400 MXN</li>
											<li><strong>Caducidad:</strong>15 días naturales desde la compra. </li>
										</ul> -->
										
									</div>
									<div class="boton">
										<a href="<?php echo json_decode($SECCIONES["Membresias"]["Plan-2-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Membresias"]["Plan-2-boton"][0], true)["texto"]; ?></a>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Brand Block -->
					<div class="brand-block col-lg-6 col-md-12 col-sm-12">
						<div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="upper-box">
								<h3><?php echo $SECCIONES["Membresias"]["Plan-3-titulo"][0]; ?></h3>
								<!-- <h3>KROW 5 .</h3> -->
							</div>
							<div class="lower-box">
								<div class="box-inner">
									<div class="image">
										<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Membresias"]["Plan-3-foto"][0]; ?>" alt=""  width="180px" height="180px">
										<!-- <img src="assets/images/resource/11.jpg" alt=""  width="180px" height="180px"> -->
									</div>
									<div class="text">
										<?php echo $SECCIONES["Membresias"]["Plan-3-descripcion"][0]; ?>

										<!-- <ul>
											<li><strong>Descripción</strong>: Aprovecha cinco días de acceso, ya sea
												para uso individual
												o compartido con hasta cinco personas en un día. Ideal para equipos
												pequeños o freelancers que
												buscan flexibilidad.</li>
											<br>
											<li><strong>Costo:</strong> $900 MXN</li>
											<li><strong>Caducidad:</strong>15 días naturales desde la compra. </li>
										</ul> -->
										<a href="<?php echo json_decode($SECCIONES["Membresias"]["Plan-3-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Membresias"]["Plan-3-boton"][0], true)["texto"]; ?></a>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Brand Block -->
					<div class="brand-block col-lg-6 col-md-12 col-sm-12">
						<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="upper-box">
								<h3><?php echo $SECCIONES["Membresias"]["Plan-4-titulo"][0]; ?></h3>
								<!-- <h3>KROW 10 .</h3> -->
							</div>
							<div class="lower-box">
								<div class="box-inner">
									<div class="image">
										<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Membresias"]["Plan-4-foto"][0]; ?>" alt=""  width="180px" height="180px">
										<!-- <img src="assets/images/resource/12.jpg" alt=""  width="180px" height="180px"> -->
									</div>

									<div class="text">
										<?php echo $SECCIONES["Membresias"]["Plan-4-descripcion"][0]; ?>
										<!-- <ul>
											<li><strong>Descripción</strong>: Disfruta de diez días de acceso, ya sea
												para ti solo o para grupos de
												hasta diez personas en un solo día. Perfecto para quienes necesitan un
												espacio constante.</li>
											<br>
											<li><strong>Costo:</strong> $1500 MXN</li>
											<li><strong>Caducidad:</strong>15 días naturales desde la compra. </li>
										</ul> -->
										<a href="<?php echo json_decode($SECCIONES["Membresias"]["Plan-4-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Membresias"]["Plan-4-boton"][0], true)["texto"]; ?></a>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Brand Block -->
					<div class="brand-block col-lg-6 col-md-12 col-sm-12">
						<div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="upper-box">
								<h3><?php echo $SECCIONES["Membresias"]["Plan-5-titulo"][0]; ?></h3>
								<!-- <h3>KROW HALF .</h3> -->
							</div>
							<div class="lower-box">
								<div class="box-inner">
									<div class="image">
										<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Membresias"]["Plan-5-foto"][0]; ?>" alt=""  width="180px" height="180px">
										<!-- <img src="assets/images/resource/13.jpg" alt=""  width="180px" height="180px"> -->
									</div>

									<div class="text">
										<?php echo $SECCIONES["Membresias"]["Plan-5-descripcion"][0]; ?>

										<!-- <ul>
											<li><strong>Descripción</strong>: Un plan personal que te ofrece 15 días de
												acceso continuo a todas
												nuestras áreas. Exclusivo para un solo usuario y no transferible.</li>
											<br>
											<li><strong>Costo:</strong> $1750 MXN</li>
											<li><strong>Caducidad:</strong>30 días naturales desde la compra. </li>
										</ul> -->
										<a href="<?php echo json_decode($SECCIONES["Membresias"]["Plan-5-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Membresias"]["Plan-5-boton"][0], true)["texto"]; ?></a>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Brand Block -->
					<div class="brand-block col-lg-6 col-md-12 col-sm-12">
						<div class="inner-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
							<div class="upper-box">
								<h3><?php echo $SECCIONES["Membresias"]["Plan-6-titulo"][0]; ?></h3>
								<!-- <h3>KROW FULL .</h3> -->
							</div>
							<div class="lower-box">
								<div class="box-inner">
									<div class="image">
										<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Membresias"]["Plan-6-foto"][0]; ?>" alt=""  width="180px" height="180px">
										<!-- <img src="assets/images/resource/14.jpg" alt=""  width="180px" height="180px"> -->
									</div>

									<div class="text">
										<?php echo $SECCIONES["Membresias"]["Plan-6-descripcion"][0]; ?>

										<!-- <ul>
											<li><strong>Descripción</strong>: Disfruta de acceso ilimitado durante todo
												el mes con nuestro pase
												completo. Ideal para quienes buscan un espacio fijo y constante para sus
												proyectos.</li>
											<br>
											<li><strong>Costo:</strong> $3000 MXN</li>
											<li><strong>Caducidad:</strong>50 días naturales desde la compra. </li>
										</ul> -->
										<a href="<?php echo json_decode($SECCIONES["Membresias"]["Plan-6-boton"][0], true)["link"]; ?>" class="btn btn-warning" style="margin-top: 15px; "><?php echo json_decode($SECCIONES["Membresias"]["Plan-6-boton"][0], true)["texto"]; ?></a>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>

		</div>
	</section>
	<!-- End Branded Section -->
</section>
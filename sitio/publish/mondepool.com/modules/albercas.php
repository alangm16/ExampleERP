<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
<link rel="stylesheet" href="mondepool.css">
<link rel="stylesheet" href="font-awesome-all.css">
<!-- Page Title -->
<section class="page-title centred" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="shape" style="background-image: url(assets/images/shape/banner-shap.png);"></div>
    <div class="auto-container">
        <div class="content-box">
            <h1 class="mondepool-title">Modelos albercas</h1>
            <ul class="bread-crumb clearfix">
                <li><a href="./inicio">Inicio</a></li>
                <li>Modelos albercas</li>
            </ul>
        </div>
    </div>
</section>
<!-- End Page Title -->

		<!-- service-page-section -->
        <section class="service-page-section centred">
            <div class="auto-container">
                <div class="sec-title">
                    <h2 class="mondepool-title" style ="margin-top:5rem">Modelos de albercas <br>MondePool</h2>
                </div>
                <div class="row clearfix">
                    <div class="col-sm-6 service-block" >
                        <div class="service-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box" style="min-height: 500px;">
                                <div class="icon-box">
                                    <!--<div class="icon"><i class="flaticon-water-bottle-1"></i></div>-->
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-linea1"][0]; ?>" class="icon" width="100%">
                                </div>
                                <h4 class="mondepool-title"><a href="#"><?php echo $SECCIONES["MODELOS"]["Titulo-linea1"][0]; ?></a></h4>
                                <p><?php echo $SECCIONES["MODELOS"]["Texto-linea1"][0]; ?></p>
                                <div class="btn-box">
                                    <button type="button" class="theme-btn btn-one" data-toggle="modal" data-target="#exampleModal1"> <i class="fal fa-hand-point-up"   left: 50px;></i>Ver más</i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 service-block" >
                        <div class="service-block-two wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">
                            <div class="inner-box" style="min-height: 500px;">
                                <div class="icon-box">
                                    <!--<div class="icon"><i class="flaticon-water-bottle"></i></div>-->
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-linea2"][0]; ?>" class="icon" width="100%">
                                </div>
                                <h4 class="mondepool-title"><a href="#"><?php echo $SECCIONES["MODELOS"]["Titulo-linea2"][0]; ?></a></h4>
                                <p><?php echo $SECCIONES["MODELOS"]["Texto-linea2"][0]; ?></p>
                                <div class="btn-box">
                                    <button type="button" class="theme-btn btn-one" data-toggle="modal" data-target="#exampleModal2"> <i class="fal fa-hand-point-up"></i>Ver más</button>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="w-100"></div>
                    <div class="col-sm-6 service-block">
                        <div class="service-block-two wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box" style="min-height: 500px;">
                                <div class="icon-box">
                                    <!--<div class="icon"><i class="flaticon-water"></i></div>-->
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-linea3"][0]; ?>" class="icon" width="100%">
                                </div>
                                <h4 class="mondepool-title"><a href="#"><?php echo $SECCIONES["MODELOS"]["Titulo-linea3"][0]; ?></a></h4>
                                <p><?php echo $SECCIONES["MODELOS"]["Texto-linea3"][0]; ?></p>
                                <div class="btn-box">
                                    <button type="button" class="theme-btn btn-one" data-toggle="modal" data-target="#exampleModal3"> <i class="fal fa-hand-point-up"></i>Ver más</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 service-block" >
                        <div class="service-block-two wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box" style="min-height: 500px;">
                                <div class="icon-box">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-linea4"][0]; ?>" class="icon" width="100%">
                                </div>
                                <h4 class="mondepool-title"><a href="#"><?php echo $SECCIONES["MODELOS"]["Titulo-linea4"][0]; ?></a></h4>
                                <p><?php echo $SECCIONES["MODELOS"]["Texto-linea4"][0]; ?></p>
                                <div class="btn-box">
                                    <button type="button" class="theme-btn btn-one" data-toggle="modal" data-target="#exampleModal4" ><i class="fal fa-hand-point-up"></i>Ver más</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- service-page-section end -->

        <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="owl-carousel owl-theme carousel-modelos2">
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo1-linea1"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo1-linea1"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo2-linea1"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo2-linea1"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo3-linea1"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo3-linea1"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo4-linea1"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo4-linea1"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo5-linea1"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo5-linea1"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo6-linea1"][0]; ?>" alt="" class="custom-carousel-img" carousel-albercas img style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo6-linea1"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer btn-box">
                        <button type="button" class="theme-btn btn-one" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="owl-carousel owl-theme carousel-modelos2">
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo1-linea2"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo1-linea2"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo2-linea2"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo2-linea2"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo3-linea2"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo3-linea2"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo4-linea2"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo4-linea2"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo5-linea2"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo5-linea2"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer btn-box">
                        <button type="button" class="theme-btn btn-one" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="owl-carousel owl-theme carousel-modelos2">
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo1-linea3"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo1-linea3"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo2-linea3"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo2-linea3"][0]; ?></p>
                            </div>
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo3-linea3"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo3-linea3"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer btn-box">
                        <button type="button" class="theme-btn btn-one" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="exampleModal4" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="owl-carousel owl-theme carousel-modelos2">
                            <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-modelo1-linea4"][0]; ?>" alt="" class="custom-carousel-img" style="margin-bottom:20px;">
                            <p style="text-align: center;"><?php echo $SECCIONES["MODELOS"]["Texto-modelo1-linea4"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer btn-box">
                        <button type="button" class="theme-btn btn-one" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

<section class="cta-section bg-color-2">
	<div class="pattern-layer">
		<div class="pattern-1" style="background-image: url(assets/images/shape/shape-10.png);"></div>
		<div class="pattern-2" style="background-image: url(assets/images/shape/shape-2.png);"></div>
		<div class="pattern-3" style="background-image: url(assets/images/shape/shape-33.png);"></div>
		<div class="pattern-4" style="background-image: url(assets/images/shape/shape-34.png);"></div>
	</div>
	<div class="auto-container">
		<div class="row align-items-center clearfix">
			<div class="col-lg-3 col-md-2 col-sm-12"></div>
			<div class="col-lg-6 col-md-8 col-sm-12 content-column">
				<div class="content_block_3">
					<div class="content-box">
						<div class="sec-title light">
							<h2 class="mondepool-title"><?php echo $SECCIONES["MODELOS"]["Titulo-beneficios"][0]; ?></h2>
						</div>
						<div class="text">
						<p><?php echo $SECCIONES["MODELOS"]["Texto-beneficios1"][0]; ?></p>
					</div>
						<div class="text">
							<p>
								<?php echo $SECCIONES["MODELOS"]["Texto-beneficios2"][0]; ?>
							</p>
						</div>
						<ul class="list clearfix">
							<li><?php echo $SECCIONES["MODELOS"]["Item-beneficios1"][0]; ?></li>
							<li><?php echo $SECCIONES["MODELOS"]["Item-beneficios2"][0]; ?></li>
							<li><?php echo $SECCIONES["MODELOS"]["Item-beneficios3"][0]; ?></li>
							<li><?php echo $SECCIONES["MODELOS"]["Item-beneficios4"][0]; ?></li>
							<li><?php echo $SECCIONES["MODELOS"]["Item-beneficios5"][0]; ?></li>
						</ul>
						<div class="btn-box">
							<a target="_blank" href="https://api.whatsapp.com/send/?phone=5215571600348&text=%C2%A1Hola%21+Vi+tu+sitio+ADN%2C+%C2%BFme+podr%C3%ADas+brindar+m%C3%A1s+informaci%C3%B3n%3F&app_absent=0" class="theme-btn btn-one">Cotiza vía whatsapp</a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-3 col-md-2 col-sm-12"></div>
		</div>
	</div>
</section>

<section class="team-section">
	<div class="auto-container">
		<section class="feature-section alternat-2 centred">
		    <div class="auto-container">
		        <div class="inner-container wow fadeInLeft">
		            <div class="title-text">
		                <h2 class="mondepool-title"><?php echo $SECCIONES["MODELOS"]["Titulo-testimonial"][0]; ?></h2>
		            </div>
		        </div>
		    </div>
		</section>
		<div class="row clearfix">
			<div class="col-lg-4 col-md-6 col-sm-12 team-block">
				<div class="team-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500m">
					<div class="image-box">
						<figure class="image"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-testimonial1"][0]; ?>"></figure>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 col-sm-12 team-block">
				<div class="team-block-one wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500m">
					<div class="image-box">
						<figure class="image"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-testimonial2"][0]; ?>"></figure>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 col-sm-12 team-block">
				<div class="team-block-one wow fadeInUp animated" data-wow-delay="600ms" data-wow-duration="1500m">
					<div class="image-box">
						<figure class="image"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-testimonial3"][0]; ?>"></figure>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
 <!--<figure class="image"><img src="assets/images/shape/shape-25.png"></figure>-->
<section class="owl-carousel carousel-albercas">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel1"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel2"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel3"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel4"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel5"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel6"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel7"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel8"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel9"][0]; ?>" style="width:100%">
	<img src="<?php echo $global_public_repo . '/' . $SECCIONES["MODELOS"]["Imagen-carrusel10"][0]; ?>"style="width:100%">
</section>
<!-- about-style-two -->
<section class="about-style-two">
	<div class="pattern-layer" style="background-image: url(assets/images/shape/shape-16.png);"></div>
	<div class="auto-container">
		<!--<div class="content-box">
			<div class="row clearfix">
				<div class="col-lg-6 col-md-12 col-sm-12 title-column">
					<div class="sec-title">
						<h2>Albercas prefabricadas</h2>
					</div>
				</div>
				<div class="col-lg-6 col-md-12 col-sm-12 text-column">
					<div class="text">
						<p><b>MONDE POOL</b> te garantiza una alberca con acabado satinado, no rugoso y libre de poros, fabricando tu piscina con la mejor materia prima y los más altos estándares de calidad, dando el toque elegante que tu casa necesita.</p>
						<p>Para nosotros instalar una piscina significa un gran compromiso y responsabilidad para que tu familia goce increíbles momentos de diversión. Sabemos que tener una alberca en casa implica una importante inversión, por ello <b>MONDE POOL</b> se une a tu esfuerzo ofreciéndote 15 años de garantía.</p>
					</div>
				</div>
			</div>
		</div>-->
		<div class="video-inner">
			<div class="video-inner">
			    <div class="inner-box" style="background-image: url(assets/images/mondepool/10.png);">
			         <div class="video-btn">
			            <a href="<?php echo $SECCIONES["MODELOS"]["Link-video-youtube"][0]; ?>" class="lightbox-image" data-caption=""><i class="fas fa-play"></i></a>
			        </div>
			    </div>
			</div>
			<center class="pb-5">
			<!--	<iframe
				width="800"
				height="315"
				src="https://www.youtube.com/embed/5yQUATiFPtI"
				title="YouTube video player"
				frameborder="0"
				allow="accelerometer; autoplay; clipboard-write;
				encrypted-media; gyroscope; picture-in-picture"
				allowfullscreen>
			</iframe>-->
			</center>
		</div>
	</div>
</div>
</section>

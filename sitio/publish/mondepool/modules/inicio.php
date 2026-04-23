	<script>
		function adjustView(){
			let device = document.body.getAttribute('data-device-mode');
			let slide1 = document.querySelector('#slide-01-layer-1');
			let slide2 = document.querySelector('#slide-02-layer-1');
			let slide3 = document.querySelector('#slide-03-layer-1');
			let carouselMobile = document.querySelectorAll('.carousel-mobile');
			let contentDesk = document.querySelectorAll('.content-desktop');

			if (device === 'mobile') {
				if (slide1){ slide1.style.setProperty('font-size', '22px', 'important'); }
				if (slide2) {
					slide2.style.setProperty('font-size', '22px', 'important');
					//slide2.style.paddingLeft = '50px';
				}
				if (slide3){ slide3.style.setProperty('font-size', '22px', 'important'); }

				carouselMobile.forEach(carousel => {
					carousel.style.display = 'block';
				});
				contentDesk.forEach(content => {
					content.style.display = 'none';
				});
			} else {
				carouselMobile.forEach(carousel => {
					carousel.style.display = 'none';
				});
				contentDesk.forEach(content => {
					content.style.display = 'block';
				})	
			}
		}

		window.addEventListener('DOMContentLoaded', function(){
			adjustView();
			window.addEventListener('resize', adjustView);
		});
		
	</script>
	<style>
		.icon-box:hover {
		background-color: #cce5ff; /* Azul claro para el fondo */
		}

		.icon-box:hover .title {
		color: #004085; /* Azul fuerte para el título */
		}
	</style>

	<!-- START REVOLUTION SLIDER 5.4.2 -->
	<div id="banner-container" class="rev_slider_wrapper fullwidthbanner-container" data-alias="classic4export" data-source="gallery" style="margin:0px auto;background-color:transparent;padding:0px;margin-top:0px;margin-bottom:0px;">
		<!-- START REVOLUTION SLIDER 5.3.0.2 auto mode -->
		<div id="banner-slide" class="rev_slider fullwidthabanner" style="display:none;" data-version="5.3.0.2">
			<div class="slotholder"></div>
			<ul>
				<!-- SLIDE  -->
				<!-- SLIDE 1 -->
				<li data-index="rs-01" data-transition="slideremovedown" data-slotamount="7" data-hideafterloop="0" data-hideslideonmobile="off" data-easein="Power4.easeInOut" data-easeout="Power4.easeInOut" data-masterspeed="1000" data-rotate="0" data-saveperformance="off" data-title="Ken Burns" data-param1="" data-param2="" data-param3="" data-param4="" data-param5="" data-param6="" data-param7="" data-param8="" data-param9="" data-param10="" data-description="">
					<!-- MAIN IMAGE -->
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["slider-imagen-1"][0]; ?>" alt="" data-bgposition="center center" data-kenburns="off" data-duration="30000" data-ease="Linear.easeNone" data-scalestart="100" data-scaleend="120" data-rotatestart="0" data-rotateend="0" data-offsetstart="0 0" data-offsetend="0 0" class="rev-slidebg" data-no-retina>
					<!-- LAYERS -->
					<!-- LAYER NR. 1 -->
					<div class="tp-caption title-slide color-white" id="slide-01-layer-1" data-x="['left','left','left','left']" data-hoffset="['39','39','39','39']" data-y="['middle','middle','middle','middle']" data-voffset="['-105','-65','-77','-90']" data-fontsize="['55','52','45','35']" data-lineheight="['64','57','50','40']" data-fontweight="['800','800','800','800']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="text" data-responsive_offset="on" data-frames='[{"delay":200,"speed":2000,"frame":"0","from":"y:-50px;opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":600,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]' data-textAlign="['left','left','left','left']" data-paddingtop="[10,10,10,10]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0" data-paddingleft="[0,0,0,0]" style="z-index: 16; white-space: nowrap;"><?php echo $SECCIONES["Inicio"]["slider-titulo-1"][0]; ?> <span class="text-primary-color"><?php echo $SECCIONES["Inicio"]["slider-titulo-2"][0]; ?></span> <?php echo $SECCIONES["Inicio"]["slider-titulo-3"][0]; ?> <br> <?php echo $SECCIONES["Inicio"]["slider-titulo-4"][0]; ?>
					</div>
					<!-- LAYER NR. 2 -->
					<div class="tp-caption sub-title color-white" id="slide-01-layer-4" data-x="['left','left','left','left']" data-hoffset="['37','37','37','37']" data-y="['middle','middle','middle','middle']" data-voffset="['30','30','30','0']" data-fontsize="['20',18','18','18']" data-lineheight="['30','30','30','24']" data-fontweight="['400','400','400','400']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="text" data-responsive_offset="on" data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":300,"ease":"Power4.easeInOut"},{"delay":"wait","speed":700,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]' data-textAlign="['left','left','left','left']" data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 17; white-space: nowrap;"><?php echo $SECCIONES["Inicio"]["slider-texto-1"][0]; ?> <br><?php echo $SECCIONES["Inicio"]["slider-texto-2"][0]; ?>
					</div>
					<a href="<?php echo $ref_rel ?>about" target="_self" class="tp-caption cs-btn-one btn-primary-color" data-frames='[{"delay":1500,"speed":500,"frame":"0","from":"y:50px;opacity:0;","to":"o:1;","ease":"Power0.easeIn"},{"delay":"wait","speed":500,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]' data-textAlign="['inherit','inherit','inherit','inherit']" data-x="['left','left','left','left']" data-hoffset="['36','36','36','36']" data-y="['middle','middle','middle','middle']" data-voffset="['130','130','120','80']" data-fontsize="['14','14','14','14']" data-width="['auto']" data-height="['auto']">NOSOTROS
					</a>
					<!-- END LAYER LINK -->
					<a href="<?php echo $ref_rel ?>contactanos" target="_self" class="tp-caption cs-btn-one border btn-transparent" data-frames='[{"delay":1500,"speed":500,"frame":"0","from":"y:50px;opacity:0;","to":"o:1;","ease":"Power0.easeIn"},{"delay":"wait","speed":500,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]' data-textAlign="['inherit','inherit','inherit','inherit']" data-x="['left','left','left','left']" data-hoffset="['250','250','250','245']" data-y="['middle','middle','middle','middle']" data-voffset="['130','130','120','80']" data-fontsize="['14','14','14','14']" data-width="['auto']" data-height="['auto']">CONTACTO
					</a>
				</li>
				<!-- SLIDE 2 -->
				<li data-index="rs-02" data-transition="random-static" data-slotamount="default" data-hideafterloop="0" data-hideslideonmobile="off" data-easein="Power4.easeInOut" data-easeout="Power4.easeInOut" data-masterspeed="1000" data-rotate="0" data-saveperformance="off" data-title="HTML5 Video" data-param1="" data-param2="" data-param3="" data-param4="" data-param5="" data-param6="" data-param7="" data-param8="" data-param9="" data-param10="" data-description="">
					<!-- MAIN IMAGE -->
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["slider-imagen-2"][0]; ?>" alt="img3" data-bgposition="center center" data-bgfit="cover" class="rev-slidebg" data-no-retina>
					<div class="tp-caption title-slide color-white" id="slide-02-layer-1" data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" data-y="['middle','middle','middle','middle']" data-voffset="['-120','-33','-90','-90']" data-fontsize="['58','55','45','38']" data-lineheight="['65','57','55','45']" data-fontweight="['800','800','800','800']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="text" data-responsive_offset="on" data-frames='[{"delay":200,"speed":2000,"frame":"0","from":"y:-50px;opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]' data-textAlign="['center','center','center','center']" data-paddingtop="[10,10,10,10]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0" data-paddingleft="[0,0,0,0]" style="z-index: 16; white-space: nowrap;"><?php echo $SECCIONES["Inicio"]["slider-titulo-1"][0]; ?> <span class="text-primary-color"><?php echo $SECCIONES["Inicio"]["slider-titulo-2"][0]; ?></span> <?php echo $SECCIONES["Inicio"]["slider-titulo-3"][0]; ?> <br> <?php echo $SECCIONES["Inicio"]["slider-titulo-4"][0]; ?>
					</div>
					<!-- LAYER NR. 1 -->
					<div class="tp-caption sub-title color-white" id="slide-02-layer-4" data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" data-y="['middle','middle','middle','middle']" data-voffset="['15','0','10','10']" data-fontsize="['20',18','18','17']" data-lineheight="['30','28','28','28']" data-fontweight="['400','400','400','400']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="text" data-responsive_offset="on" data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":300,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]' data-textAlign="['center','center','center','center']" data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 17; white-space: nowrap;"><?php echo $SECCIONES["Inicio"]["slider-texto-1"][0]; ?> <br><?php echo $SECCIONES["Inicio"]["slider-texto-2"][0]; ?>
					</div>
					<a href="<?php echo $ref_rel?>about" target="_self" class="tp-caption cs-btn-one btn-primary-color" data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":400,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]' data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" data-y="['middle','middle','middle','middle']" data-voffset="['120','90','90','90']" data-fontsize="['14',14','14','14']" data-width="['auto']" data-height="['auto']">NOSOTROS
					</a><!-- END LAYER LINK -->
				</li>
				<!-- SLIDE 3 -->
				<li data-index="rs-03" data-transition="slideremovedown" data-slotamount="7" data-hideafterloop="0" data-hideslideonmobile="off" data-easein="Power4.easeInOut" data-easeout="Power4.easeInOut" data-masterspeed="1000" data-rotate="0" data-saveperformance="off" data-title="Ken Burns" data-param1="" data-param2="" data-param3="" data-param4="" data-param5="" data-param6="" data-param7="" data-param8="" data-param9="" data-param10="" data-description="">
					<!-- MAIN IMAGE -->
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["slider-imagen-3"][0]; ?>" alt="" data-bgposition="center center" data-kenburns="off" data-duration="30000" data-ease="Linear.easeNone" data-scalestart="100" data-scaleend="120" data-rotatestart="0" data-rotateend="0" data-offsetstart="0 0" data-offsetend="0 0" class="rev-slidebg" data-no-retina>
					<!-- LAYERS -->
					<!-- LAYER NR. 1 -->
					<div class="tp-caption title-slide color-white" id="slide-03-layer-1" data-x="['left','left','left','left']" data-hoffset="['39','39','39','39']" data-y="['middle','middle','middle','middle']" data-voffset="['-105','-65','-77','-90']" data-fontsize="['55','52','45','35']" data-lineheight="['64','57','50','40']" data-fontweight="['800','800','800','800']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="text" data-responsive_offset="on" data-frames='[{"delay":200,"speed":2000,"frame":"0","from":"y:-50px;opacity:0;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":600,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]' data-textAlign="['left','left','left','left']" data-paddingtop="[10,10,10,10]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0" data-paddingleft="[0,0,0,0]" style="z-index: 16; white-space: nowrap;"><?php echo $SECCIONES["Inicio"]["slider-titulo-1"][0]; ?> <span class="text-primary-color"><?php echo $SECCIONES["Inicio"]["slider-titulo-2"][0]; ?></span> <?php echo $SECCIONES["Inicio"]["slider-titulo-3"][0]; ?> <br><?php echo $SECCIONES["Inicio"]["slider-titulo-4"][0]; ?>
					</div>
					<!-- LAYER NR. 2 -->
					<div class="tp-caption sub-title color-white" id="slide-03-layer-4" data-x="['left','left','left','left']" data-hoffset="['37','37','37','37']" data-y="['middle','middle','middle','middle']" data-voffset="['30','30','30','0']" data-fontsize="['20',18','18','18']" data-lineheight="['30','30','30','24']" data-fontweight="['400','400','400','400']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="text" data-responsive_offset="on" data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","mask":"x:0px;y:[100%];s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":300,"ease":"Power4.easeInOut"},{"delay":"wait","speed":700,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]' data-textAlign="['left','left','left','left']" data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 17; white-space: nowrap;"><?php echo $SECCIONES["Inicio"]["slider-texto-1"][0]; ?> <br><?php echo $SECCIONES["Inicio"]["slider-texto-2"][0]; ?>
					</div>
					<a href="<?php echo $ref_rel ?>about" target="_self" class="tp-caption cs-btn-one btn-primary-color" data-frames='[{"delay":1500,"speed":500,"frame":"0","from":"y:50px;opacity:0;","to":"o:1;","ease":"Power0.easeIn"},{"delay":"wait","speed":500,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]' data-textAlign="['inherit','inherit','inherit','inherit']" data-x="['left','left','left','left']" data-hoffset="['36','36','36','36']" data-y="['middle','middle','middle','middle']" data-voffset="['130','130','120','80']" data-fontsize="['14','14','14','14']" data-width="['auto']" data-height="['auto']">NOSOTROS
					</a>
					<!-- END LAYER LINK -->
					<a href="<?php echo $ref_rel ?>contactanos" target="_self" class="tp-caption cs-btn-one border btn-transparent" data-frames='[{"delay":1500,"speed":500,"frame":"0","from":"y:50px;opacity:0;","to":"o:1;","ease":"Power0.easeIn"},{"delay":"wait","speed":500,"frame":"999","to":"opacity:0;","ease":"Power3.easeInOut"}]' data-textAlign="['inherit','inherit','inherit','inherit']" data-x="['left','left','left','left']" data-hoffset="['250','250','250','245']" data-y="['middle','middle','middle','middle']" data-voffset="['130','130','120','80']" data-fontsize="['14','14','14','14']" data-width="['auto']" data-height="['auto']">CONTACTO
					</a>
				</li>
			</ul>
		</div>
	</div>
	<!-- END REVOLUTION SLIDER -->
	<!-- Features Section Start -->
	<section class="features-section minus-margin-top pdt-0 pdb-30">
		<!-- <img class="img-full section-object" src="<?php echo $ref_rel ?>assets/images/object1.png" alt=""> -->
		<div class="section-content">
			<div class="container content-desktop">
				<div class="row">
					<?php for ($i = 1; $i <= 4; $i++) {
						echo '
							<div class="col-md-6 col-lg-3 col-xl-3 pdl-0 pdr-0 pdr-md-15 pdl-sm-15">
								<div class="features-item" style="height:45vh;">
									<img src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["industria-".$i."-imagen"][0] . '" style="height: 15vh; width: 15vh;">
									<h4 class="feature-title"  ><a href="#" >' . $SECCIONES["Inicio"]["industria-".$i][0] . '</a></h4>
								</div>
							</div>
						';
					} ?>
				</div>
			</div>
			<div class="container carousel-mobile" style="display: none;">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel feature-items">
							<?php for ($i = 1; $i <= 4; $i++) {
								echo '
									<div class="col-md-6 col-lg-3 col-xl-3 pdl-0 pdr-0 pdr-md-15 pdl-sm-15">
										<div class="features-item" style="height:70vh;">
											<img src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["industria-".$i."-imagen"][0] . '" alt="">
											<h4 class="feature-title"  ><a href="#" >' . $SECCIONES["Inicio"]["industria-".$i][0] . '</a></h4>
										</div>
									</div>
								';
							} ?>
						</div>
					</div>
				</div>
			</div>		
		</div>
	</section>
	<!-- Features Section End -->
	<!-- About Section Start -->
	<section class="about-section pdt-0 pdb-80 bg-center-bottom" data-background="images/bg/ac2.png">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1000ms">
					<div class="about-image">
						<img class="img-full image-link mrb-lg-50 mrt-5" src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["informacion-imagen"][0]; ?>" alt="">
					</div>
				</div>
				<div class="col-md-12 col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1000ms">
					<h2 class="mrb-25"><?php echo $SECCIONES["Inicio"]["informacion-titulo"][0]; ?></h2>
					<p><?php echo $SECCIONES["Inicio"]["informacion-texto-1"][0]; ?></p>
					<p><?php echo $SECCIONES["Inicio"]["informacion-texto-2"][0]; ?></p>
					<a href="<?=$ref_rel ?>about" class="cs-btn-one btn-lg mrt-30">Nosotros</a>
				</div>
			</div>
			<section class="service-section pdt-80">
				<div class="section-title text-center">
					<div class="container">
						<div class="row">
							<div class="col"></div>
							<div class="col-lg-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
								<!-- <h5 class="text-primary-color text-underline section-icon mrb-15">Nuestros Servicios</h5> -->
								<h3 class="text-black">INSTALACIONES Y SERVICIOS</h3>
							</div>
							<div class="col"></div>
						</div>
					</div>
				</div>
			</section>
			<div class="row mrt-70">
				<?php for ($i = 1; $i <= 9; $i++) {
					echo '
					<div class="col-md-6 col-lg-4 col-xl-4 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1200ms">
						<div class="icon-box mrb-30" style="height: 255px;">
						<div class="icon-box-icon text-center">
							<img src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["servicio-".$i."-imagen"][0] . '" alt="" style="height: 100px;">
						</div>
						<div class="icon-box-content">
							<h4 class="title text-center">' . $SECCIONES["Inicio"]["servicio-".$i][0] . '</h4>
						</div>
						</div>
					</div>
					';
				} ?>
			</div>
		</div>
	</section>
	<!-- About Section End -->
	<!-- Services Section Start -->
			<!-- Sección pendiente Nuestros Servicios con idea de Nuestros Proyectos -->
	<!-- <section class="service-section pdt-110 pdt-lg-105 pdb-80" data-background="images/bg/2.jpg" data-overlay-dark="5">
		<div class="section-title text-center">
			<div class="container">
				<div class="row">
					<div class="col"></div>
					<div class="col-lg-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
						<h5 class="text-primary-color text-underline section-icon mrb-15">Nuestros Servicios</h5>
						<h2 class="text-white">Otorgamos el mejor serivio para tu negocio</h2>
					</div>
					<div class="col"></div>
				</div>
			</div>
		</div>
		<div class="section-content">
			<div class="container content-desktop">
				<div class="row">
					<?php for ($i = 1; $i <= 6; $i++) {
						echo '
							<div class="col-md-6 col-lg-4 col-xl-4">
								<div class="service-item">
									<img src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["proyecto-".$i."-imagen"][0] . '" alt="">
									<h4 class="service-title"><a href="#">' . $SECCIONES["Inicio"]["proyecto-".$i][0] . '</a></h4>
									<p class="mrb-0">' . $SECCIONES["Inicio"]["proyecto-".$i."-descripcion"][0] . '</p>
									<a class="service-link" href="#">Leer más<span class="fa fa-long-arrow-right mrl-10"></span></a>
								</div>
							</div>
						';
					} ?>
				</div>
			</div>
			<div class="container carousel-mobile" style="display: none;">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel services-items">
							<?php for ($i = 1; $i <= 6; $i++) {
								echo '
									<div class="col-md-6 col-lg-4 col-xl-4">
										<div class="service-item">
											<img src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["proyecto-".$i."-imagen"][0] . '" alt="">
											<h4 class="service-title"><a href="#">' . $SECCIONES["Inicio"]["proyecto-".$i][0] . '</a></h4>
											<p class="mrb-0">' . $SECCIONES["Inicio"]["proyecto-".$i."-descripcion"][0] . '</p>
											<a class="service-link" href="#">Leer más<span class="fa fa-long-arrow-right mrl-10"></span></a>
										</div>
									</div>
								';
							} ?>
						</div>
					</div>
				</div>		
			</div>
		</div>
	</section> -->
			<!-- Sección pendiente Nuestros Servicios con idea de Nuestros Proyectos -->
	<!-- Services Section End -->			
	<!-- Team Section Start -->
	 		<!-- Sección pendiente Nuestro equipo sin idea de que se puede agregar -->
	<!-- <section class="section-team pdt-105 pdb-215" data-background="images/bg/pattern3.png">
		<div class="section-title text-center wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
			<div class="container">
				<div class="row">
					<div class="col"></div>
					<div class="col-xl-6">
						<div class="section-title-block">
							<h5 class="text-primary-color text-underline section-icon mrb-15">Nuestro equipo</h5>
							<h2>Tenemos un equipo de ingenieros profesionales</h2>
						</div>
					</div>
					<div class="col"></div>
				</div>
			</div>
		</div>
		<div class="section-content">
			<div class="container content-desktop">
				<div class="row">
					<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="500ms">
						<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
							<div class="team-upper-part">
								<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team1.jpg" alt="">
								<div class="overlay">
									<ul class="social-list vertical-style list-sm">
										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="team-bottom-part text-center">
								<h4 class="team-title mrb-5"><a href="page-single-team.html">Jack Mehoff</a></h4>
								<h6 class="designation">Engineer</h6>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="500ms">
						<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
							<div class="team-upper-part">
								<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team2.jpg" alt="">
								<div class="overlay">
									<ul class="social-list vertical-style list-sm">
										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="team-bottom-part text-center">
								<h4 class="team-title mrb-5"><a href="page-single-team.html">Sebastian Turner</a></h4>
								<h6 class="designation">Engineer</h6>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="500ms">
						<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
							<div class="team-upper-part">
								<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team3.jpg" alt="">
								<div class="overlay">
									<ul class="social-list vertical-style list-sm">
										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="team-bottom-part text-center">
								<h4 class="team-title mrb-5"><a href="page-single-team.html">George Wilson</a></h4>
								<h6 class="designation">Engineer</h6>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="500ms">
						<div class="team-block mrb-60 mrb-lg-70">
							<div class="team-upper-part">
								<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team4.jpg" alt="">
								<div class="overlay">
									<ul class="social-list vertical-style list-sm">
										<li><a href="#"><i class="fa fa-facebook"></i></a></li>
										<li><a href="#"><i class="fa fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="team-bottom-part text-center">
								<h4 class="team-title mrb-5"><a href="page-single-team.html">Holden McGroin</a></h4>
								<h6 class="designation">Engineer</h6>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container carousel-mobile">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel team-items">
							<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="500ms">
								<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
									<div class="team-upper-part">
										<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team1.jpg" alt="">
										<div class="overlay">
											<ul class="social-list vertical-style list-sm">
												<li><a href="#"><i class="fa fa-facebook"></i></a></li>
												<li><a href="#"><i class="fa fa-twitter"></i></a></li>
												<li><a href="#"><i class="fa fa-instagram"></i></a></li>
												<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
											</ul>
										</div>
									</div>
									<div class="team-bottom-part text-center">
										<h4 class="team-title mrb-5"><a href="page-single-team.html">Jack Mehoff</a></h4>
										<h6 class="designation">Engineer</h6>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="500ms">
								<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
									<div class="team-upper-part">
										<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team2.jpg" alt="">
										<div class="overlay">
											<ul class="social-list vertical-style list-sm">
												<li><a href="#"><i class="fa fa-facebook"></i></a></li>
												<li><a href="#"><i class="fa fa-twitter"></i></a></li>
												<li><a href="#"><i class="fa fa-instagram"></i></a></li>
												<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
											</ul>
										</div>
									</div>
									<div class="team-bottom-part text-center">
										<h4 class="team-title mrb-5"><a href="page-single-team.html">Sebastian Turner</a></h4>
										<h6 class="designation">Engineer</h6>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="500ms">
								<div class="team-block mrb-60 mrb-lg-70 mrb-sm-90">
									<div class="team-upper-part">
										<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team3.jpg" alt="">
										<div class="overlay">
											<ul class="social-list vertical-style list-sm">
												<li><a href="#"><i class="fa fa-facebook"></i></a></li>
												<li><a href="#"><i class="fa fa-twitter"></i></a></li>
												<li><a href="#"><i class="fa fa-instagram"></i></a></li>
												<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
											</ul>
										</div>
									</div>
									<div class="team-bottom-part text-center">
										<h4 class="team-title mrb-5"><a href="page-single-team.html">George Wilson</a></h4>
										<h6 class="designation">Engineer</h6>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="500ms">
								<div class="team-block mrb-60 mrb-lg-70">
									<div class="team-upper-part">
										<img class="img-full" src="<?php echo $ref_rel ?>assets/images/team/team4.jpg" alt="">
										<div class="overlay">
											<ul class="social-list vertical-style list-sm">
												<li><a href="#"><i class="fa fa-facebook"></i></a></li>
												<li><a href="#"><i class="fa fa-twitter"></i></a></li>
												<li><a href="#"><i class="fa fa-instagram"></i></a></li>
												<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
											</ul>
										</div>
									</div>
									<div class="team-bottom-part text-center">
										<h4 class="team-title mrb-5"><a href="page-single-team.html">Holden McGroin</a></h4>
										<h6 class="designation">Engineer</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> -->
			<!-- Sección pendiente Nuestro equipo sin idea de que se puede agregar -->
	<!-- Team Section End -->
	<!-- Divider Section Start -->
	 		<!-- Sección pendiente Por qué elegirnos sin información para reemplazar -->
	<!-- <section class="bg-primary-color section-team pdt-105 pdb-215" data-background="images/bg/pattern3.png">
		<div class="section-content">
			<div class="container">
				<div class="row">
					<div class="col-lg-7 mrb-md-60 mrb-sm-110">
						<div class="text-divider pdb-lg-105 pdb-md-45" style="z-index: 1; position: sticky">
							<h5 class="text-primary-color text-underline mrb-15">La Mejor Empresa</h5>
							<h2 class="mrt-0 large-text mrb-20">¿Por qué elegirnos?</h2>
							<p class="mrb-30"><?php echo $SECCIONES["Inicio"]["benchmark-descripcion"][0]; ?></p>
							<div class="skills">
								<div class="skill-item">
									<div class="skill-header">
										<h6 class="skill-title"><?php echo $SECCIONES["Inicio"]["benchmark-caracteristica-1"][0]; ?></h6>
										<div class="skill-percentage">
											<div class="count-box"><span class="count-text" data-speed="2100" data-stop="95">0</span>%</div>
										</div>
									</div>
									<div class="skill-bar">
										<div class="bar-inner">
											<div class="bar progress-line" data-width="95"></div>
										</div>
									</div>
								</div>
								<div class="skill-item">
									<div class="skill-header">
										<h6 class="skill-title"><?php echo $SECCIONES["Inicio"]["benchmark-caracteristica-2"][0]; ?></h6>
										<div class="skill-percentage">
											<div class="count-box"><span class="count-text" data-speed="1900" data-stop="96">0</span>%</div>
										</div>
									</div>
									<div class="skill-bar">
										<div class="bar-inner">
											<div class="bar progress-line" data-width="96"></div>
										</div>
									</div>
								</div>
								<div class="skill-item">
									<div class="skill-header">
										<h6 class="skill-title"><?php echo $SECCIONES["Inicio"]["benchmark-caracteristica-3"][0]; ?></h6>
										<div class="skill-percentage">
											<div class="count-box"><span class="count-text" data-speed="1800" data-stop="90">0</span>%</div>
										</div>
									</div>
									<div class="skill-bar">
										<div class="bar-inner">
											<div class="bar progress-line" data-width="90"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-5">
						<img class="img-full mrt-misus-145 mrt-lg-0 d-none d-lg-block" style="z-index: 1; position: sticky" src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["benchmark-imagen"][0]; ?>" alt="img">
					</div>
				</div>
			</div>
		</div>
	</section> -->
			<!-- Sección pendiente Por qué elegirnos sin información para reemplazar -->
	<!-- Divider Section End -->
	<!-- Project Section Start -->
	 		<!-- Sección pendiene NUestros recientes proyectos sin información para reemplazar -->
	<!-- <section class="project-section pdt-105 pdb-110" data-background="images/bg/abs-bg5.png">
		<div class="section-title text-center wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
			<div class="container">
				<div class="row">
					<div class="col"></div>
					<div class="col-xl-6">
						<div class="section-title-block">
							<h5 class="text-primary-color text-underline section-icon mrb-15">Nuestros recientes proyectos</h5>
							<h2 class="">Un vistazo a nuestros últimos proyectos.</h2>
						</div>
					</div>
					<div class="col"></div>
				</div>
			</div>
		</div>
		<div class="section-content">
			<div class="container-fluid content-desktop">
				<div class="row wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
					<?php for ($i = 1; $i <= 4; $i++) {
						echo '
							<div class="col-xl-3 col-lg-6 col-md-6">
								<div class="project-item mrb-30">
									<div class="project-thumb">
										<img class="img-full" src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["galeria-".$i."-imagen"][0] . '" alt="">
										<div class="link-single-page">
											<a href="#"><i class="webex-icon-attachment1"></i></a>
										</div>
									</div>
									<div class="project-content">
										<h4><a href="#">' . $SECCIONES["Inicio"]["galeria-".$i][0] . '</a></h4>
										<h6>' . $SECCIONES["Inicio"]["galeria-".$i."-descripcion"][0] . '</h6>
									</div>
								</div>
							</div>
						';
					} ?>
				</div>
				<div class="row mrt-30">
					<div class="col-lg-12 text-center">
						<h5>Si quieres conocer más de nuestros proyectos, <a href="#" class="text-primary-color text-underline">da click aquí.</a></h5>
					</div>
				</div>
			</div>
			<div class="container-fluid carousel-mobile">
				<div class="row wow fadeInUp" ata-wow-delay="0ms" data-wow-duration="1500ms">
					<div class="col-lg-12">
						<div class="owl-carousel project-items-5col">
							<?php for ($i = 1; $i <= 4; $i++) {
								echo '
									<div class="col-xl-3 col-lg-6 col-md-6">
										<div class="project-item mrb-30">
											<div class="project-thumb">
												<img class="img-full" src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["galeria-".$i."-imagen"][0] . '" alt="">
												<div class="link-single-page">
													<a href="#"><i class="webex-icon-attachment1"></i></a>
												</div>
											</div>
											<div class="project-content">
												<h4><a href="#">' . $SECCIONES["Inicio"]["galeria-".$i][0] . '</a></h4>
												<h6>' . $SECCIONES["Inicio"]["galeria-".$i."-descripcion"][0] . '</h6>
											</div>
										</div>
									</div>
								';
							} ?>
						</div>
					</div>
				</div>
				<div class="row mrt-30">
					<div class="col-lg-12 text-center">
					<h5>Si quieres conocer más de nuestros proyectos, <a href="#" class="text-primary-color text-underline">da click aquí.</a></h5>
					</div>
				</div>
			</div>
		</div>
	</section> -->
			<!-- Sección pendiene NUestros recientes proyectos sin información para reemplazar -->
	<!-- Project Section End -->
	<!-- Clients Section Start -->	
	<section class="pdt-70 pdb-70 bg-primary-color" data-background="images/bg/abs-bg4.png">
		<div style="text-align: center;" class="mb-5">
			<h3 class="text-black">EMPRESAS ALIADAS</h3>
		</div>
		<div class="section-content">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel client-items">
							<?php for ($i = 1; $i <= 17; $i++) {
								echo '
									<div class="client-item">							
										<img src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["empresa-".$i][0] . '" alt="Barmesa">
									</div>
								';
							} ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Clients Section End -->
	<!-- Testimonials Section Start -->
			<!-- Sección pendiene Testimonios sin información para reemplazar -->
	<!-- <section class="pdt-110 pdb-85 bg-secondary-color" data-background="images/bg/dot-map-testimonial.png">
		<div class="section-title text-center">
			<div class="container">
				<div class="row">
					<div class="col"></div>
					<div class="col-lg-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
						<h5 class="text-primary-color text-underline section-icon mrb-15">Opiniones</h5>
						<h2 class="mrb-30 text-white">Opiniones de nuestros clientes</h2>
					</div>
					<div class="col"></div>
				</div>
			</div>
		</div>
		<div class="section-content">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel testimonial-items-3col owl-dot-style-one">
							<?php for ($i = 1; $i <= 6; $i++) {
								echo '
									<div class="testimonial-item">
										<div class="testimonial-content">
											<p class="mrb-0">' . $SECCIONES["Inicio"]["opinion-".$i."-texto"][0] . '</p>
										</div>
										<div class="testimonial-thumb">
											<div class="client-img">
												<img class="img-fluid" src="' . $global_public_repo . '/' . $SECCIONES["Inicio"]["opinion-".$i."-foto"][0] . '" alt="testimonial-img">
											</div>
											<div class="client-info">
												<h5 class="name">' . $SECCIONES["Inicio"]["opinion-".$i."-nombre"][0] . '</h5>
												<span class="designation">' . $SECCIONES["Inicio"]["opinion-".$i."-rol"][0] . '</span>
											</div>
										</div>
									</div>
								';
							} ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> -->
			<!-- Sección pendiene Testimonios sin información para reemplazar -->
	<!-- Testimonials Section End -->
	<!-- News Section Start -->
	<section class="pdt-105 pdb-45 pdb-md-0" data-background="images/bg/ac3.png" data-overlay-dark="0">
		<div class="section-title">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="section-title-block dot-pattern-bg mrb-md-30">
							<h5 class="text-primary-color text-underline mrb-15">Noticias y actualizaciones</h5>
							<h2 class="">Las más recientes actualizaciones y noticias.</h2>
						</div>
					</div>
					<div class="col-lg-4 col-xl-6 align-self-center text-left text-lg-right">
						<a href="<?php echo $ref_rel ?>blog" class="cs-btn-one btn-primary-color btn-md">Noticias</a>
					</div>
				</div>
			</div>
		</div>
		<div class="section-content" id="vue-blog-section">
			<div class="container content-desktop">
				<div class="row">
					<div class="col-md-6 col-lg-4 col-xl-4" v-for="a in articulos">
						<div class="news-wrapper mrb-30">
							<div class="news-thumb">
								<img :src="'<?php echo $global_public_repo ?>/' + a.IMAGEN" class="img-full" style="height: 222px;" alt="blog">
								<div class="news-date">
									<div class="entry-date">{{ a.FECHA_PUBLICACION }}</div>
								</div>
							</div>
							<div class="news-description">
								<h4 class="the-title mrb-20" style="height: 80px; font-size: 23px;"><a :href="`articulos/${a.PERMALINK}`">{{ a.TITULO_ARTICULO }}</a></h4>
								<p class="the-content mrb-0" style="height: 212px;">{{ a.RESUMEN }}</p>
							</div>
							<div class="news-bottom-part">
								<div class="post-author">
									<!-- <div class="author-img">
										<a href="blog-single.html">	
											<img src="<?php echo $ref_rel ?>assets/images/testimonials/testimonial-img1.jpg" class="rounded-circle" alt="#">
										</a>
									</div> -->
									<span>By <a href="blog-single.html" class="text-primary-color">{{ a.AUTOR_ARTICULO }}</a></span>
								</div>
								<div class="post-link">
									<a :href="`articulos/${a.PERMALINK}`" class="link-btn text-primary-color">Leer más</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container carousel-mobile" style="display: none;">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel team-items-3col">
							<div class="news-item col-md-6 col-lg-4 col-xl-4" v-for="a in articulos">
								<div class="news-wrapper mrb-30">
									<div class="news-thumb">
										<img :src="'<?php echo $global_public_repo ?>/' + a.IMAGEN" class="img-full" style="height: 222px;" alt="blog">
										<div class="news-date">
											<div class="entry-date">{{ a.FECHA_PUBLICACION }}</div>
										</div>
									</div>
									<div class="news-description">
										<h4 class="the-title mrb-20" style="height: 80px; font-size: 23px;"><a :href="`articulos/${a.PERMALINK}`">{{ a.TITULO_ARTICULO}}</a></h4>
										<p class="the-content mrb-0" style="height: 212px;">{{ a.RESUMEN }}</p>
									</div>
									<div class="news-bottom-part">
										<div class="post-author">
											<!-- <div class="author-img">
												<a href="blog-single.html">
													<img src="<?php echo $ref_rel ?>assets/images/testimonials/testimonial-img1.jpg" class="rounded-circle" alt="#">
												</a>
											</div> -->
											<span>By <a href="blog-single.html" class="text-primary-color">{{ a.AUTOR_ARTICULO }}</a></span>
										</div>
										<div class="post-link">
											<a :href="`articulos/${a.PERMALINK}`" class="link-btn text-primary-color">Leer más</a>
										</div>
									</div>
								</div>
							</div>					
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- News Section End -->
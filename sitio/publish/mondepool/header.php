<style>
	/* Estilos para pantallas grandes (menú original) */
	.desktop-menu {
		display: block;
	}

	.mobile-menu {
		display: none;
		/* Puedes añadir aquí el estilo específico del menú móvil */
	}

	/* Estilos para pantallas pequeñas (ocultar el menú original y mostrar el menú móvil) */
	@media (max-width: 768px) {
		.desktop-menu {
			display: none;
		}
		
		.mobile-menu {
			display: block;
			/* Puedes añadir aquí el estilo específico del menú móvil */
		}
	}
</style>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="author" content="Loxicat">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="Mondepool">
	<meta name="keywords" content="" />
	<title>Mondepool</title>
	<link href="<?=$ref_rel;?>assets/images/favicon3.png" rel="shortcut icon" type="image/png">
	<!-- REVOLUTION LAYERS STYLES -->
	<link rel="stylesheet" type="text/css" href="<?=$ref_rel;?>assets/revolution/css/layers.css">
	<link rel="stylesheet" type="text/css" href="<?=$ref_rel;?>assets/revolution/css/settings.css">
	<link rel="stylesheet" type="text/css" href="<?=$ref_rel;?>assets/revolution/css/navigation.css">
	<!-- Main Stylesheet -->
	<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
	<link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css">
</head>

<body>
	<!-- Preloader Start -->
	<div class="preloader"></div>
	<!-- Preloader End -->
	<!-- header Start -->
	<header class="header-style-two">
		<div class="header-wrapper">
			<div class="header-top-area bg-secondary-color d-none d-lg-block">
				<div class="container">
					<div class="row">
						<div class="col-lg-6 header-top-left-part">
							<span class="address"><i class="webexflaticon webex-flaticon-placeholder-1"></i>Boulevard Bosques de Africa No 71 CP. 57170</span>
						<!--	<span class="phone"><i class="webexflaticon webex-flaticon-send"></i></span> -->
						</div>
						<div class="col-lg-6 header-top-right-part text-right">
							<ul class="social-links">
								<li><a href="https://www.facebook.com/profile.php?id=100094382130362"  target="blank"><i class="fa fa-facebook-f"></i></a></li>
								<li><a href="https://www.instagram.com/energy.water1/"><i class="fa fa-instagram"  target="blank"></i></a></li>
								<li><a href="https://www.youtube.com/@EnergyWater_"><i class="fa fa-youtube"  target="blank"></i></a></li>
								<li><a href="https://www.tiktok.com/@monde.pool.energy?is_from_webapp=1&sender_device=pc"  target="blank"><i class="fa fa-tiktok"></i></a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="header-middle">
				<div class="container">
					<div class="row">
						<div class="col-md-12 d-flex align-items-center justify-content-between">
							<a class="navbar-brand logo" href="index.html">
								<img id="logo-image" class="img-center" src="<?php echo $ref_rel ?>assets/images/logob2-nobg.png" alt="">
							</a>
							<div class="topbar-info-area d-none d-sm-flex align-items-center justify-content-between">
								<div class="d-none d-md-flex align-items-center mr-3">
									<i class="webexflaticon webex-flaticon-globe-1 text-primary-color"></i>
									<div>
										<h6>Dirección</h6>
										<a class="text-gray" href="mailto:equipodebombeo.mondepool@gmail.com">Boulevard Bosques de Africa No 71 CP. 57170</a>
									</div>
								</div>
								<div class="d-flex align-items-center mr-3">
									<i class="webexflaticon webex-flaticon-mail-1 text-primary-color"></i>
									<div>
										<h6>Email</h6>
										<a class="text-gray" href="mailto:equipodebombeo.mondepool@gmail.com">equipodebombeo.mondepool@gmail.com</a>
									</div>
								</div>
								<div class="d-none d-lg-flex align-items-center">
									<i class="webexflaticon webex-flaticon-phone-1 text-primary-color"></i>
									<div>
										<h6>Teléfono</h6>
										<a class="text-gray" href="tel:+525511969147"> +52 5511969147</a>
									</div>
								</div>
								<!-- <div class="d-none d-lg-flex align-items-center">
									<a href="https://www.mondepool.com/inicio" target="_blank">
										<img src="<?php echo $ref_rel ?>assets/images/logo-piscinas.png" alt="" style="max-width: 15vh; height: auto;">
									</a>
								</div> -->
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="header-navigation-area three-layers-header">
				<div class="container">
					<div class="row">
						<div class="col-xl-12 col-lg-12">
							<div class="header-searchbox-style-two">
								<div class="side-panel side-panel-trigger text-right d-none d-lg-block">
									<span class="bar1"></span>
									<span class="bar2"></span>
									<span class="bar3"></span>
								</div>
								<!-- <div class="show-searchbox">
									<a href="<?=$ref_rel;?>assets/#"><i class="webex-icon-Search"></i></a>
								</div> -->
								<div class="toggle-searchbox">
									<form action="#" id="searchform-all" method="get">
										<div>
											<input type="text" id="s" class="form-control" placeholder="Search...">
											<div class="input-box">
												<input type="submit" value="" id="searchsubmit"><i class="fa fa-search"></i>
											</div>
										</div>
									</form>
								</div>
							</div>
							<div class="w-50 h-auto d-flex position-relative" style="margin-left:18%; justify-content:right; align-items:center;">
								<div>
									<a class="navbar-brand logo" id="image-mobile" href="index.html">
										<img id="logo-image" class="img-center" src="<?php echo $ref_rel ?>assets/images/logob2-nobg.png" alt="">
									</a>
								</div>
							</div>
							<div class="main-menu">
								<nav class="desktop-menu">
									<ul>
										<li style="width: 3%;">
											<a href="<?=$ref_rel?>inicio">Inicio</a>
										</li>
										<li style="width: 5%;"><a href="<?=$ref_rel?>about">Nosotros</a></li>										
										<li class="has-sub" style="width: 10%;">
											<a href="#">Bombeo Agua</a>
											<ul class="sub-menu">
												<li><a href="<?=$ref_rel?>b2cbombeo">Público general</a></li>
												<li><a href="<?=$ref_rel?>b2bbombeo">Industrial</a></li>
											</ul>
										</li>
										<li class="has-sub" style="width: 12%;">
											<a href="#">Tratamiento Agua</a>
											<ul class="sub-menu">
												<li><a href="<?=$ref_rel?>b2ctratamiento">Público general</a></li>
												<li><a href="<?=$ref_rel?>b2btratamiento">Industrial</a></li>
											</ul>
										</li>
										<li style="width: 4%;"><a href="<?=$ref_rel?>plantas">PTAR</a></li>
										<li style="width: 6%;"><a href="<?=$ref_rel?>equipoincendios">Contra incendios</a></li>
										<li style="width: 2%;"><a href="<?=$ref_rel?>blog">Blog</a></li>
										<li style="width: 7%;"><a href="<?=$ref_rel?>contactanos">Contáctanos</a></li>
										<li style="width: 12%;"><a href="https://www.mondepool.com/inicio">Mondepool Piscinas</a></li>
									</ul>
								</nav>
							</div>
							<div class="mobile-menu">
								<nav id="mobile-menu">
									<ul>
										<li>
											<a href="<?=$ref_rel?>inicio">Inicio</a>
										</li>
										<li><a href="<?=$ref_rel?>about">Nosotros</a></li>										
										<li class="has-sub">
											<a href="#">Bombeo Agua</a>
											<ul class="sub-menu">
												<li><a href="<?=$ref_rel?>b2cbombeo">Público general</a></li>
												<li><a href="<?=$ref_rel?>b2bbombeo">Industrial</a></li>
											</ul>
										</li>
										<li class="has-sub">
											<a href="#">Tratamiento Agua</a>
											<ul class="sub-menu">
												<li><a href="<?=$ref_rel?>b2ctratamiento">Público general</a></li>
												<li><a href="<?=$ref_rel?>b2btratamiento">Industrial</a></li>
											</ul>
										</li>
										<li><a href="<?=$ref_rel?>plantas">PTAR</a></li>
										<li><a href="<?=$ref_rel?>equipoincendios">Contra incendios</a></li>
										<li><a href="<?=$ref_rel?>blog">Blog</a></li>
										<li><a href="<?=$ref_rel?>contactanos">Contáctanos</a></li>
										<li><a href="https://www.mondepool.com/inicio">Mondepool Piscinas</a></li>
									</ul>
								</nav>
							</div>
							<div class="side-panel-content">
								<div class="close-icon">
									<button><i class="webex-icon-cross"></i></button>
								</div>
								<div class="siindex.html">
										<img src="<?php echo $ref_rel ?>assets/images/logob2-nobg.png" alt="" />
									</a>
								</div>
								<div class="side-info mrb-30">
									<div class="side-panel-element mrb-25">
										<h4 class="mrb-10">Nuestra Dirección</h4>
										<ul class="list-items">
											<li><span class="fa fa-globe mrr-10 text-primary-color"></span>Boulevard Bosques de Africa No 71 CP. 57170</li>
											<li style="font-size: 13px;"><span class="fa fa-envelope-o mrr-10 text-primary-color"></span>equipodebombeo.mondepool@gmail.com</li>
											<li><span class="fa fa-phone mrr-10 text-primary-color"></span>+52 55 1196 9147</li>
										</ul>
									</div>
								</div>
								<h4 class="mrb-15">Social List</h4>
								<ul class="social-list">
								<li><a href="https://www.facebook.com/profile.php?id=100094382130362" target="blank"><i class="fa fa-facebook-f"></i></a></li>
								<li><a href="https://www.instagram.com/energy.water1/"  target="blank"><i class="fa fa-instagram"></i></a></li>
								<li><a href="https://www.youtube.com/@EnergyWater_"  target="blank"><i class="fa fa-youtube"></i></a></li>
								<li><a href="https://www.tiktok.com/@monde.pool.energy?is_from_webapp=1&sender_device=pc"  target="blank"><i class="fa fa-tiktok"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	<!-- header End -->
	<!-- Call to Action End -->
	<!-- BACK TO TOP SECTION -->
	<div class="back-to-top bg-gradient-color">
		<i class="fa fa-angle-up"></i>
	</div>
	<!-- Integrated important scripts here -->
	<script src="<?=$ref_rel;?>assets/js/jquery.v1.12.4.min.js"></script>
	<script src="<?=$ref_rel;?>assets/js/bootstrap.min.js"></script>
	<script src="<?=$ref_rel;?>assets/js/jquery-core-plugins.js"></script>
	<script src="<?=$ref_rel;?>assets/js/main.js"></script>
	<!-- Revolution Slider -->
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/jquery.themepunch.tools.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/jquery.themepunch.revolution.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/slider_v1.js"></script>
	<!-- SLIDER REVOLUTION 5.0 EXTENSIONS  (Load Extensions only on Local File Systems !  The following part can be removed on Server for On Demand Loading) -->
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.actions.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.migration.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
	<script type="text/javascript" src="<?=$ref_rel;?>assets/revolution/js/extensions/revolution.extension.video.min.js"></script>
	<script type="text/javascript">
		document.addEventListener("DOMContentLoaded", function() {
			let meanBars = document.querySelectorAll('.mean-bar');	
			let headerMiddle = document.querySelector('.header-middle');
			let imageMobile = document.querySelector('#image-mobile');
			let deviceMode = getDeviceMode();

			updateDeviceMode();

			if(deviceMode === 'mobile' || deviceMode === 'tablet'){
				if(meanBars.length > 1){
					for(let i = 1; i < meanBars.length; i++){
						meanBars[i].parentNode.removeChild(meanBars[i]);
					}
				}
			};

			if(deviceMode === 'mobile'){
				headerMiddle.style.display = 'none';
			}

			if(deviceMode === 'desktop'){
				imageMobile.style.display = 'none';
			}
		});

		window.addEventListener("resize", function(){
			updateDeviceMode();
		});

		function getDeviceMode(){
			if(window.innerWidth < 768){
				return 'mobile';
			}
			else if(window.innerWidth < 1024){
				return 'tablet';
			}
			else {
				return 'desktop';
			}
		};

		function updateDeviceMode(){
			let deviceMode = getDeviceMode();
			document.body.setAttribute('data-device-mode', deviceMode);
		}
	</script>
</body>

</html>
	
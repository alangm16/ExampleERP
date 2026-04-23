<?php
$opts = [
	"http" => [
		"method" => "GET",
		"header" =>
			"token: " . $token . " \r\n"
	]
];
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/webinars/congreso/fases/', false, $context);

$data = json_decode($response, true)["data"];
$fases = $data["FASES"];
$permalink = $data["PERMALINK"];

echo "<script>var permalink = '$permalink'</script>";

?>
<style>
	* {
		font-family: 'Montserrat', sans-serif;
	}

	.congreso-agenda li {
		display: inline-block;
		margin: 0 2em;
	}

	.congreso-agenda button {
		padding: 0.25em 0.75em;
		color: #5C7761;
		border-radius: 0;
		background-color: transparent;
		border-bottom: 3px solid transparent;
	}

	.congreso-agenda button.active {
		border-bottom: 3px solid #87816c;
	}

	html {
		scroll-behavior: smooth;
	}


	@media only screen and (min-width:800px) {
		.timer-div {
			background-size: 100% auto;
		}
	}

	@media only screen and (max-width:800px) {
		.timer-div {
			background-size: auto 100%;
		}
	}

	.timer-div {
		height: 90vh;
		background-image: linear-gradient(rgba(90, 102, 91, .36), rgba(90, 102, 91, .36)), url(./assets/images/congress/portada3.jpg);
		background-repeat: no-repeat;
	}

	.logo-carousel .owl-stage-outer {
		height: 100%;
	}

	.logo-carousel .owl-stage {
		height: 100%;
	}

	.logo-carousel .owl-item {
		height: 100%;
	}

	.img-carousel {
		height: 100%;
		width: auto;
	}


	@media only screen and (min-width:800px) {
		.registro-container {
			background-size: 100% auto;
		}
	}

	@media only screen and (max-width:800px) {
		.registro-container {
			background-size: auto 100%;
		}
	}

	.registro-container {
		height: 100%;
		background-image: linear-gradient(rgba(135, 129, 108, 0.67), rgba(135, 129, 108, 0.47)), url(./assets/images/congress/portada2.JPG);
		text-align: center;
		backdrop-filter: blur(5px);
		background-repeat: no-repeat;
	}

	.registro-title {
		padding: 6vh 0px;
		font-size: 3rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		font-weight: 600;
		line-height: normal;
		color: #ffffff;
		margin-bottom: 0px;
	}

	.registro-text {
		font-family: 'Montserrat', sans-serif !important;
		font-size: 24px !important;
		line-height: 1.5;
		font-weight: 600;
		color: #ffffff;
		padding: 0 10%;
	}

	.info-text {
		font-family: 'Montserrat', sans-serif !important;
		font-size: 12px !important;
		line-height: 1.5;
		font-weight: 600;
		color: #ffffff;
	}

	.registro-single {
		padding-top: 20px !important;
		padding: 0px 40px;
	}

	.botón-registro {
		background-color: #5A665B;
		border: 1px solid;
		border-color: white !important;
	}

	.titulo-fase {
		background-color: #5a665b;
		font-size: 26px;
		font-family: 'Montserrat', sans-serif !important;
		color: white;
		padding: 5px 0px;
		font-weight: 600;
	}

	.texto-fase {
		color: #87816c;
		font-family: 'Montserrat', sans-serif !important;
	}

	.texto-fase-container {
		width: 90%;
		margin-left: auto;
		margin-right: auto;
		padding-bottom: 20px;

	}

	.mision-title {
		padding: 6vh 0px;
		font-size: 3rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		font-weight: 600;
		line-height: normal;
		color: #5a665b;
		margin-bottom: 0px;
	}

	.main-text {
		font-family: 'Montserrat', sans-serif !important;
		font-size: 24px !important;
		line-height: 1.5;
		color: #87816c;
		font-weight: 600;
	}

	.column-text {
		font-family: 'Montserrat', sans-serif !important;
		font-size: 20px !important;
		padding: 0 6px;
		color: #a4968a;
		font-weight: 600;
	}

	.column-icons {
		font-size: 25px !important;
		color: #5a665b;
	}

	.fa-solid {
		padding-bottom: 15px;
	}

	.mision-container {
		text-align: center;
		background-color: #F3F2EA;
	}

	.secondary-container {
		margin-left: auto;
		margin-right: auto;
		width: 100%;
	}

	.image-ponentes {
		height: 250px;
		width: auto;
		object-fit: cover;
		border-radius: 20px;
		border: 1px solid;
		border-color: #5A665B;
		margin-bottom: 2vh;
	}

	.text-ponentes {
		text-align: center;
	}

	.ponentes {
		display: block;
		margin-left: auto;
		margin-right: auto;
		width: 100%;
		font-family: 'Montserrat', sans-serif !important;
	}

	.ponentes-title {
		padding: 10vh 0px;
		font-size: 3rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		font-weight: 600;
		line-height: normal;
		color: #5a665b;
	}

	.ponentes-background {
		background: linear-gradient(to bottom, #d2d6cc 50%, white 50%);
	}

	.calendar-title {
		padding-top: 6vh;
		padding-bottom: 3vh;
		font-size: 3rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		font-weight: 600;
		line-height: normal;
		color: #5a665b;
		margin-bottom: 0px;
		background-color: #d2d6cc;
	}

	@media only screen and (min-width:800px) {
		.selector-title {
			text-align: center;
			font-family: 'Montserrat', sans-serif;
			font-size: 2.5rem;
			font-weight: 300;
			color: #87816c !important;
		}

		.selector-text {
			font-family: 'Montserrat', sans-serif;
			font-weight: 300;
			color: #87816c !important;
		}

		.text-calendar {
			text-align: center !important;
			font-family: 'Montserrat', sans-serif;
			font-size: 1.4rem;
			color: #5a665b;
			height: 6em;
			line-height: normal;
			display: flex;
			justify-content: center;
			align-items: center;
			margin-bottom: 0 !important;
			font-weight: 580;
		}
	}

	@media only screen and (max-width:800px) {
		.selector-title {
			text-align: center;
			font-family: 'Montserrat', sans-serif;
			font-size: 1.3rem;
			color: #87816c !important;
		}

		.selector-text {
			font-family: 'Montserrat', sans-serif;
			color: #87816c !important;
		}

		.text-calendar {
			text-align: center !important;
			font-family: 'Montserrat', sans-serif;
			font-size: 1rem;
			color: #5a665b;
			height: 6em;
			line-height: 1.1;
			display: flex;
			justify-content: center;
			align-items: center;
			margin-bottom: 0 !important;
			font-weight: 540;
		}
	}

	.titles-calendar {
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		font-size: 1.70rem;
		color: #5a665b;
		font-weight: 600;
		border-color: #87816c !important;
		border-bottom: 3px solid;

	}

	.secondary-calendar-title {
		padding-top: 1.4vh;
		padding-bottom: 4vh;
		font-size: 2.6rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		font-weight: 600;
		line-height: normal;
		color: #5a665b;
		margin-bottom: 0px;
	}

	.alternate-color {
		color: #87816c !important;
	}

	.single-frase {
		margin-left: auto;
		margin-right: auto;
		width: 100%;
	}

	.main-frase {
		font-family: 'Montserrat', sans-serif;
		color: #87816C;
		font-weight: 600;
		font-size: 18px;
		text-justify: inter-character;
		text-align: justify;
	}

	.secondary-frase {
		font-family: 'Montserrat', sans-serif;
		color: #A4968A;
		font-size: 18px;
	}

	.icons-reel {
		text-align: center;
		margin-left: auto;
		margin-right: auto;
		width: 100%;
	}

	@media only screen and (min-width:800px) {
		.count-title {
			font-family: Montserrat;
			font-size: 10vh !important;
			text-align: center !important;
		}

		.count-container {
			width: 60% !important;
		}

		.count-text {
			font-family: Montserrat;
			font-size: 30px !important;
			text-align: center !important;
		}
	}

	@media only screen and (max-width:800px) {
		.count-title {
			font-family: Montserrat;
			font-size: 8vh !important;
			padding-bottom: 0px !important;
			margin-bottom: 0px !important;
			text-align: center !important;
		}

		.count-text {
			font-family: Montserrat;
			font-size: 2.6vh !important;
			text-align: center !important;
		}
	}

	.count-container {
		text-align: center !important;
		margin-left: auto;
		margin-right: auto;
		width: 100%;
	}
</style>


<link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendors/owl/assets/owl.carousel.min.css">
<link rel="stylesheet" href="<?= $ref_rel; ?>assets/vendors/owl/assets/owl.theme.default.min.css">
<script src="jquery.min.js"></script>
<script src="<?= $ref_rel; ?>assets/vendors/owl/owl.carousel.min.js"></script>
<script src="https://kit.fontawesome.com/af6f81d8c7.js" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

<div id="vue-content" class="congress-font">

	<!-- Contador Principal -->
	<section>
		<div class="banner d-flex align-items-center timer-div">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-md-12">
						<div class="banner-content text-center">
							<h1 class="pb-4"><strong class="font-weight-normal" style="color:#F3F2EA;">¡Únete en esta
									gran aventura!</strong></h1>
							<h2 class="pb-4"><span class="font-weight-normal mt-3" style="color:#D2D6CC;">Nutrición
									Desde la Tierra Hasta el Espíritu</h2>
							<h1><span class="font-weight-normal" style="color:#F3F2EA;"
									id="timer"></span><!--timer--><br></span></h1>
							<a href="#vistaregistro">
								<button id="botonRegistro"
									style="background-color:#5A665B; font-size: 20px; border:1px solid; border-color: white !important;"
									class="btn-main">¡Registro disponible!</button>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- END-->

	<!-- Sección de Compra DONE-->
	<section>
		<div class="registro-container" id="vistaregistro">
			<p class="registro-title">¡Regístrate!</p>
			<p class="registro-text pb-5">Valle de Bravo, Hotel Club de Golf Avándaro | Domingo 13 de noviembre al
				Miércoles 16 de noviembre </p>
			<div class="col-md-11 container pt-3 pb-3">
				<div class="row pb-5">
					<div class="registro-single col-sm">
						<div style="background-color: #f3f2ea;">
							<div>
								<p class="titulo-fase">Primera Fase</p>
							</div>
							<div class="texto-fase-container">
								<p class="texto-fase" style="font-size: 26px; font-weight: 600;">¡ACCESO TOTAL!</p>
								<p class="texto-fase" style="font-size: 20px;">Disponible hasta el 27 de <br>Septiembre
								</p>
								<p class="texto-fase"
									style="font-size: 24px; font-weight: 650; text-decoration: line-through;">$10,000.00
								</p>
								<p class="texto-fase" style="font-size: 34px; font-weight: 650;">¡$9,000.00!</p>
								<p class="texto-fase" style="font-size: 18px;;">¡10% de descuento!</p>
								<button id="botonRegistro" @click="inscribirse(<?= $fases[0]["ID"] ?>)"
									class="btn-main botón-registro" disabled>Agotado</button>
							</div>
						</div>
					</div>
					<div class="registro-single col-sm">
						<div style="background-color: #f3f2ea;">
							<div>
								<p class="titulo-fase">Segunda Fase</p>
							</div>
							<div class="texto-fase-container">
								<p class="texto-fase" style="font-size: 26px; font-weight: 600;">¡ACCESO TOTAL!</p>
								<p class="texto-fase" style="font-size: 20px;">Disponible hasta el 27 de <br>Octubre</p>
								<p class="texto-fase"
									style="font-size: 24px; font-weight: 650; text-decoration: line-through;">$10,000.00
								</p>
								<p class="texto-fase" style="font-size: 34px; font-weight: 650;">¡$9,500.00!</p>
								<p class="texto-fase" style="font-size: 18px;;">¡5% de descuento!</p>
								<button id="botonRegistro" @click="inscribirse(<?= $fases[1]["ID"] ?>)"
									class="btn-main botón-registro" disabled>Agotado</button>
							</div>
						</div>
					</div>
					<div class="registro-single col-sm">
						<div style="background-color: #f3f2ea;">
							<div>
								<p class="titulo-fase">Tercera Fase</p>
							</div>
							<div class="texto-fase-container">
								<p class="texto-fase" style="font-size: 26px; font-weight: 600;">¡ACCESO TOTAL!</p>
								<p class="texto-fase" style="font-size: 20px;">Disponible hasta el 13 de <br>Noviembre
								</p>
								<p class="texto-fase"
									style="font-size: 24px; font-weight: 650; text-decoration: line-through;">----------
								</p>
								<p class="texto-fase" style="font-size: 34px; font-weight: 650;">¡$10,000.00!</p>
								<p class="texto-fase" style="font-size: 18px;;">Precio original</p>
								<button id="botonRegistro" @click="inscribirse(<?= $fases[2]["ID"] ?>)"
									class="btn-main botón-registro">¡Regístrate!</button>

							</div>
						</div>
					</div>
				</div>
				<p class="info-text pb-4">*Incluye 4 días de pláticas de ponencia, platicas simultaneas, kit de
					bienvenida, coffee break en dos horarios (mañana y tarde), lunch break, mercado de productos
					naturales y orgánicos, clases de yoga, de meditación y talleres. </p>
			</div>
		</div>
	</section>
	<!-- END-->

	<!-- Mision Vision Etc DONE-->
	<section>
		<div class="mision-container">
			<p class="mision-title">Nuestra Misión</p>
			<p class="main-text col-md-9 secondary-container pb-4">Difundir la trayectoria de la nutrición desde sus
				orígenes, contemplando la tierra como el punto de partida de una nutrición integral, donde el cuerpo, la
				mente y el espíritu en equilibrio forman un eslabón hacia un camino de consciencia, salud y bienestar.
			</p>
			<div class="col-md-10 secondary-container pb-5">
				<div class="row">
					<div class="col-sm column-icons">
						<i class="fa-solid fa-heart"></i>
						<p class="column-text">Resaltar el talento mexicano, e informar los nuevos avances en los temas
							que se abordarán en el congreso.</p>
					</div>
					<div class="col-sm column-icons">
						<i class="fa-solid fa-leaf"></i>
						<p class="column-text">Realizar en México un congreso de alto nivel académico, para facilitar la
							asistencia del público con una inversión económica al alcance de todos, permitiéndoles vivir
							la experiencia presencial.</p>
					</div>
					<div class="col-sm column-icons">
						<i class="fa-solid fa-people-group"></i>
						<p class="column-text">Generar una comunidad consciente y responsable acerca del medio ambiente
							así como de la nutrición, para lograr un impacto a nivel individual, social.</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- END-->

	<!-- Carrusel de Ponentes  DONE-->
	<section>
		<div class="ponentes-background">

			<p class="ponentes-title">Conoce a nuestros ponentes</p>

			<div class="col-md-10 ponentes">
				<div class="ponentes-carousel owl-theme owl-carousel text-ponentes">
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/monica.jpg">
						<h5><span class="" style="color:#5A665B">Monica Strauss</span></h5>
						<h6><span class="" style="color:#A4968A">Lic. en Psicología</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/natasha.jpg">
						<h5><span class="" style="color:#5A665B">Natasha Campbell</span></h5>
						<h6><span class="" style="color:#A4968A">Dra. en Medicina</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/jose.jpg">
						<h5><span class="" style="color:#5A665B">José Calderón</span></h5>
						<h6><span class="" style="color:#A4968A">Dr. en Medicina</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/enrique.jpg">
						<h5><span class="" style="color:#5A665B">Enrique Álvarez</span></h5>
						<h6><span class="" style="color:#A4968A">Ing. en Electrónica</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/armando.jpg">
						<h5><span class="" style="color:#5A665B">Armando García</span></h5>
						<h6><span class="" style="color:#A4968A">Ing. Agrónomo Zootecnista</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/sandro.jpg">
						<h5><span class="" style="color:#5A665B">Sandro Cusi</span></h5>
						<h6><span class="" style="color:#A4968A"></span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/eduardo.jpg">
						<h5><span class="" style="color:#5A665B">Eduardo Rincón</span></h5>
						<h6><span class="" style="color:#A4968A">Ing. Biólogo</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/quique.jpg">
						<h5><span class="" style="color:#5A665B">Quique Cervantes</span></h5>
						<h6><span class="" style="color:#A4968A"></span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/waldemar.jpg">
						<h5><span class="" style="color:#5A665B">Waldermar Franco</span></h5>
						<h6><span class="" style="color:#A4968A">Lic. en Arquitectura</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/juan.jpg">
						<h5><span class="" style="color:#5A665B">Juan Pablo Ruiz</span></h5>
						<h6><span class="" style="color:#A4968A">Lic. en Arte</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/jaime.jpg">
						<h5><span class="" style="color:#5A665B">Jaime Carral</span></h5>
						<h6><span class="" style="color:#A4968A"></span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/ricardo.jpg">
						<h5><span class="" style="color:#5A665B">Ricardo Viso</span></h5>
						<h6><span class="" style="color:#A4968A"></span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/nirdosh.jpg">
						<h5><span class="" style="color:#5A665B">Dr. Nirdosh Kohra</span></h5>
						<h6><span class="" style="color:#A4968A"></span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/marcela.jpg">
						<h5><span class="" style="color:#5A665B">Marcela Talavera</span></h5>
						<h6><span class="" style="color:#A4968A">Lic. en Filosofía</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/werner.jpg">
						<h5><span class="" style="color:#5A665B">Werner Stein</span></h5>
						<h6><span class="" style="color:#A4968A">Ing. en Ciencias Ambientales</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/charlotte.jpg">
						<h5><span class="" style="color:#5A665B">Charlotte Tamés</span></h5>
						<h6><span class="" style="color:#A4968A"></span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/tesy.jpg">
						<h5><span class="" style="color:#5A665B">Tesy Ades</span></h5>
						<h6><span class="" style="color:#A4968A">Lic. en Ciencias de la Comunicación</span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/kathie.jpg">
						<h5><span class="" style="color:#5A665B">Kathie Swift</span></h5>
						<h6><span class="" style="color:#A4968A"></span></h6>
						<a href=""><i class="fab fa-twitter"></i></a>
						<a href=""><i class="fab fa-linkedin"></i></a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- END-->

	<!-- Calendario de Actividades DONE-->
	<section>
		<p class="calendar-title">Calendario de Actividades</p>
		<div style="background-color: #d2d6cc;">
			<div class="text-center container pt-3">
				<div class="congreso-agenda row">
					<div class="col">
						<a href="#day-1">
							<p class="selector-title"><button class="day-1 active selector-text">Día 1</button></p>
						</a>
					</div>
					<div class="col">
						<a href="#day-2">
							<p class="selector-title"><button class="day-2 selector-text">Día 2</button></p>
						</a>
					</div>
					<div class="col">
						<a href="#day-3">
							<p class="selector-title"><button class="day-3 selector-text">Día 3</button></pp>
						</a>
					</div>
					<div class="col">
						<a href="#day-4">
							<p class="selector-title"><button class="day-4 selector-text">Día 4</button></p>
						</a>
					</div>
				</div>
			</div>

			<div class="carrusel-congreso owl-carousel owl-theme" style="background-color: #d2d6cc;">
				<div class="pitem" data-hash="day-1">
					<div class="container">
						<!-- <p class="secondary-calendar-title">Ponencias</p> -->
						<div class="row">
							<div class="col" style="margin: auto;">
								<!-- <p class="titles-calendar">HORA</p> -->
								<p class="text-calendar alternate-color">7:00 - 9:00</p>
								<p class="text-calendar">9:00 - 9:35</p>
								<p class="text-calendar alternate-color">9:35 - 9:50</p>
								<p class="text-calendar">9:50 - 10:00</p>
								<p class="text-calendar alternate-color">10:00 -10:45</p>
								<p class="text-calendar">10:45 - 11:00</p>
								<p class="text-calendar alternate-color">11:00 - 12:15</p>
								<p class="text-calendar">12:15 - 12:30</p>
								<p class="text-calendar alternate-color">12:30 - 13:45</p>
								<p class="text-calendar">13:45 - 13:50</p>
								<p class="text-calendar alternate-color">13:50 - 15:20</p>
								<p class="text-calendar">15:20 - 15:50</p>
								<p class="text-calendar alternate-color">15:50 - 16:00</p>
								<p class="text-calendar">16:00 - 17:15</p>
								<p class="text-calendar alternate-color">17:15 - 17:30</p>
								<p class="text-calendar">17:30 - 18:45</p>
								<p class="text-calendar alternate-color">18:45 - 19:00</p>

							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PONENTE/ACTIVIDAD</p> -->
								<p class="text-calendar alternate-color">Registro</p>
								<p class="text-calendar">Bienvenida</p>
								<p class="text-calendar alternate-color">Ricardo Viso</p>
								<p class="text-calendar">Traslado</p>
								<p class="text-calendar alternate-color">Werner Stein</p>
								<p class="text-calendar">Traslado</p>
								<p class="text-calendar alternate-color">Enrique Álvarez</p>
								<p class="text-calendar">Coffee break</p>
								<p class="text-calendar alternate-color">Armando García</p>
								<p class="text-calendar">Cierre de la mañana</p>
								<p class="text-calendar alternate-color">Lunch</p>
								<p class="text-calendar">Charlotte Tames</p>
								<p class="text-calendar alternate-color">Traslado</p>
								<p class="text-calendar">Sandro Cusi</p>
								<p class="text-calendar alternate-color">Coffee break</p>
								<p class="text-calendar">Juan Pablo Ruiz</p>
								<p class="text-calendar alternate-color">Cierre del día</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PLÁTICA</p> -->
								<p class="text-calendar alternate-color">Registro en el Hotel Club de Golf Avándaro</p>
								<p class="text-calendar">Bienvenida con la maestra de ceremonias & Monica Strauss</p>
								<p class="text-calendar alternate-color">"Buenpedismo"</p>
								<p class="text-calendar">Traslado del salón "Centro Avándaro" al jardín</p>
								<p class="text-calendar alternate-color">“Dinámica de conexión con la Tierra” (todos los
									asistentes)</p>
								<p class="text-calendar">Traslado del jardín al salón "Centro Avándaro"</p>
								<p class="text-calendar alternate-color">“Suelo vivo: la más bella manifestación de
									nuestro planeta” *</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Farming"</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Meditacion + relajación + música" (Será en el jardín)</p>
								<p class="text-calendar alternate-color">Traslado del jardín al salón "Centro Avándaro"
								</p>
								<p class="text-calendar">"Vida sostenible y consumo consciente" *</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Contacto profundo con las plantas nutriendo cuerpo, mente y
									espíritu" *</p>
								<p class="text-calendar alternate-color">Preguntas y respuestas</p>
							</div>
						</div>
						<!-- <p class="secondary-calendar-title">Talleres</p>
						<div class="row">
							<div class="col" style="margin: auto;">
								<p class="titles-calendar">HORA</p>
								<p class="text-calendar alternate-color">10:00 - 11:00</p>
								<p class="text-calendar">14:40- 15:10</p>
								<p class="text-calendar alternate-color">15:20 - 15:50</p>
							</div>
							<div class="col">
								<p class="titles-calendar">PONENTE</p>
								<p class="text-calendar alternate-color">Werner Stein</p>
								<p class="text-calendar">María Ortega de Ere Pérez</p>
								<p class="text-calendar alternate-color">Paola Arena</p>
							</div>
							<div class="col">
								<p class="titles-calendar">TALLER</p>
								<p class="text-calendar alternate-color">“Dinámica de conexión con la tierra”</p>
								<p class="text-calendar">"La importancia de usar pinturas orgánicas en nuestra piel"</p>
								<p class="text-calendar alternate-color">"Meditación"</p>
							</div>
						</div> -->
					</div>
				</div>

				<div class="pitem" data-hash="day-2">
					<div class="container">
						<!-- <p class="secondary-calendar-title">Ponencias</p> -->
						<div class="row">
							<div class="col" style="margin: auto;">
								<!-- <p class="titles-calendar">HORA</p> -->
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">8:00 - 10:00</p>
								<p class="text-calendar">10:00 - 10:15</p>
								<p class="text-calendar alternate-color">10:15 - 10:30</p>
								<p class="text-calendar">10:30 - 11:45</p>
								<p class="text-calendar alternate-color">11:45 - 12:00</p>
								<p class="text-calendar">12:00 - 13:15</p>
								<p class="text-calendar alternate-color">13:15 - 13:20</p>
								<p class="text-calendar">13:20 - 15:00</p>
								<p class="text-calendar alternate-color">15:00 - 15:45</p>
								<p class="text-calendar">15:45 - 16:00</p>
								<p class="text-calendar alternate-color">16:00 - 17:15</p>
								<p class="text-calendar">17:15 - 17:30</p>
								<p class="text-calendar alternate-color">17:30 - 19:00</p>
								<p class="text-calendar">19:00 - 19:15</p>

							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PONENTE/ACTIVIDAD</p> -->
								<p class="text-calendar alternate-color">Tesy Ades</p>
								<p class="text-calendar">Verónica Navarro</p>
								<p class="text-calendar alternate-color">Werner Stein</p>
								<p class="text-calendar">Waldemar Franco</p>
								<p class="text-calendar alternate-color">Tiempo libre</p>
								<p class="text-calendar">Bienvenida</p>
								<p class="text-calendar alternate-color">Ricardo Viso</p>
								<p class="text-calendar">Monica Strauss</p>
								<p class="text-calendar alternate-color">Coffee Break</p>
								<p class="text-calendar">José Calderón</p>
								<p class="text-calendar alternate-color">Cierre de la mañana</p>
								<p class="text-calendar">Lunch</p>
								<p class="text-calendar alternate-color">Marcela Talavera</p>
								<p class="text-calendar">Traslado</p>
								<p class="text-calendar alternate-color">Enrique Cervantes</p>
								<p class="text-calendar">Coffee Break</p>
								<p class="text-calendar alternate-color">Kathie Swift (live streaming)</p>
								<p class="text-calendar">Cierre del día</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PLÁTICA</p> -->
								<p class="text-calendar alternate-color">"Clase de Yoga" (opcional)</p>
								<p class="text-calendar">"Taller para conectar contigo mismo" (opcional)</p>
								<p class="text-calendar alternate-color">"Dinámica de conexión con el aire" (opcional)
								</p>
								<p class="text-calendar">"Sesión de Wild Flow Movement" (opcional)</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">Bienvenida con la maestra de ceremonias & Monica strauss</p>
								<p class="text-calendar alternate-color">"Buenpedismo"</p>
								<p class="text-calendar">"La nutrición desde la concepción" *</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Nutrición y respiración celular" *</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Dinámica para reconectar" (Será en el jardín)
								</p>
								<p class="text-calendar">Traslado del jardín al salón "Centro Avándaro"</p>
								<p class="text-calendar alternate-color">"¿Cómo cambiar a México comiendo" *</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Integrative and Functional Nutrition:
									Principles in Practice" * (Interpretación simultánea por zoom)</p>
								<p class="text-calendar">Preguntas y respuestas</p>
							</div>
						</div>
						<!--<p class="secondary-calendar-title">Talleres</p>
						<div class="row">
							<div class="col" style="margin: auto;">
								<p class="titles-calendar">HORA</p>
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">15:30 - 16:00</p>
								<p class="text-calendar">16:20 - 16:50</p>
							</div>
							<div class="col">
								<p class="titles-calendar">PONENTE</p>
								<p class="text-calendar alternate-color">Tesy Ades</p>
								<p class="text-calendar">Werner Stein</p>
								<p class="text-calendar alternate-color">Gisela Suárez de Mico corazón</p>
								<p class="text-calendar">Marcela Talavera</p>
							</div>
							<div class="col">
								<p class="titles-calendar">TALLER</p>
								<p class="text-calendar alternate-color">"Clase de yoga"</p>
								<p class="text-calendar">“Dinámica de conexión con el agua”</p>
								<p class="text-calendar alternate-color">“El uso de los hongos adaptógenos en la alimentación</p>
								<p class="text-calendar">“Dinámica para reconectar”</p>
							</div>
						</div> -->
					</div>
				</div>
				<div class="pitem" data-hash="day-3">
					<div class="container">
						<!-- <p class="secondary-calendar-title">Ponencias</p> -->
						<div class="row">
							<div class="col" style="margin: auto;">
								<!-- <p class="titles-calendar">HORA</p> -->
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">8:00 - 10:00</p>
								<p class="text-calendar">10:00 - 10:15</p>
								<p class="text-calendar alternate-color">10:15 - 10:30</p>
								<p class="text-calendar">10:30 - 11:45</p>
								<p class="text-calendar alternate-color">11:45 - 12:00</p>
								<p class="text-calendar">12:00 - 13:30</p>
								<p class="text-calendar alternate-color">13:30 - 13:35</p>
								<p class="text-calendar">13:35 - 15:00</p>
								<p class="text-calendar alternate-color">15:00 - 15:45</p>
								<p class="text-calendar">15:45 - 16:00</p>
								<p class="text-calendar alternate-color">16:00 - 17:30</p>
								<p class="text-calendar">17:30 - 17:45</p>
								<p class="text-calendar alternate-color">17:45 - 19:00</p>
								<p class="text-calendar">19:00 - 19:15</p>

							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PONENTE/ACTIVIDAD</p> -->
								<p class="text-calendar alternate-color">Tesy Ades</p>
								<p class="text-calendar">Verónica Navarro</p>
								<p class="text-calendar alternate-color">Werner Stein</p>
								<p class="text-calendar">Waldemar Franco</p>
								<p class="text-calendar alternate-color">Tiempo libre</p>
								<p class="text-calendar">Bienvenida</p>
								<p class="text-calendar alternate-color">Ricardo Viso</p>
								<p class="text-calendar">Monica Strauss</p>
								<p class="text-calendar alternate-color">Coffee Break</p>
								<p class="text-calendar">Natasha Campbell (live streaming)</p>
								<p class="text-calendar alternate-color">Cierre de la mañana</p>
								<p class="text-calendar">Lunch</p>
								<p class="text-calendar alternate-color">José Calderón</p>
								<p class="text-calendar">Traslado</p>
								<p class="text-calendar alternate-color">Kathie Swift (live streaming)</p>
								<p class="text-calendar">Coffee Break</p>
								<p class="text-calendar alternate-color">José Cálderón</p>
								<p class="text-calendar">Cierre del día</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PLÁTICA</p> -->
								<p class="text-calendar alternate-color">"Clase de Yoga" (opcional)</p>
								<p class="text-calendar">"Taller para conectar contigo mismo" (opcional)</p>
								<p class="text-calendar alternate-color">"Dinámica de conexión con el agua" (opcional)
								</p>
								<p class="text-calendar">"Sesión de Wild Flow Movement" (opcional)</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">Bienvenida con la maestra de ceremonias & Monica strauss</p>
								<p class="text-calendar alternate-color">"Buenpedismo"</p>
								<p class="text-calendar">"Epigenética" *</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Gut Health & GAPS Diet" * (Interpretación simultánea por zoom)
								</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Dancing + Shaking" (Será en el jardín)</p>
								<p class="text-calendar">Traslado del jardín al salón "Centro Avándaro"</p>
								<p class="text-calendar alternate-color">"Nutritional Modulation to Tame the Flame of
									Inflammation: Focus on AGEs (Advanced Glycation End Products)" *</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Psicoinmunología / Arco galáctico: de lo
									molecular a lo espiritual" *</p>
								<p class="text-calendar">Preguntas y respuestas</p>
							</div>
						</div>
						<!-- <p class="secondary-calendar-title">Talleres</p>
						<div class="row">
							<div class="col" style="margin: auto;">
								<p class="titles-calendar">HORA</p>
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">15:20 - 15:50</p>
							</div>
							<div class="col">
								<p class="titles-calendar">PONENTE</p>
								<p class="text-calendar alternate-color">Tesy Ades</p>
								<p class="text-calendar">Werner Stein</p>
								<p class="text-calendar alternate-color">Paola Arena</p>
							</div>
							<div class="col">
								<p class="titles-calendar">TALLER</p>
								<p class="text-calendar alternate-color">"Clase de yoga"</p>
								<p class="text-calendar">“Dinámica de conexión con el aire”</p>
								<p class="text-calendar alternate-color">"Meditación"</p>
							</div>
						</div> -->
					</div>
				</div>
				<div class="pitem" data-hash="day-4">
					<div class="container">
						<!-- <p class="secondary-calendar-title">Ponencias</p> -->
						<div class="row">
							<div class="col" style="margin: auto;">
								<!-- <p class="titles-calendar">HORA</p> -->
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">8:00 - 9:10</p>
								<p class="text-calendar">9:10 - 9:15</p>
								<p class="text-calendar alternate-color">9:15 - 10:15</p>
								<p class="text-calendar">10:15 - 10:30</p>
								<p class="text-calendar alternate-color">10:30 - 12:00</p>
								<p class="text-calendar">12:00 - 12:15</p>
								<p class="text-calendar alternate-color">12:15 - 13:30</p>
								<p class="text-calendar">13:30 - 13:35</p>
								<p class="text-calendar alternate-color">13:35 - 15:15</p>
								<p class="text-calendar">15:15 - 16:30</p>
								<p class="text-calendar alternate-color">16:30 - 16:45</p>
								<p class="text-calendar">16:45 - 18:00</p>
								<p class="text-calendar alternate-color">18:00 - 18:10</p>
								<p class="text-calendar">18:10 - 19:10</p>

							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PONENTE/ACTIVIDAD</p> -->
								<p class="text-calendar alternate-color">Tesy Ades</p>
								<p class="text-calendar">Verónica Navarro</p>
								<p class="text-calendar alternate-color">Werner Stein</p>
								<p class="text-calendar">Waldemar Franco</p>
								<p class="text-calendar alternate-color">Tiempo libre</p>
								<p class="text-calendar">Bienvenida</p>
								<p class="text-calendar alternate-color">Nirdosh Kohra</p>
								<p class="text-calendar">Coffee Break</p>
								<p class="text-calendar alternate-color">Natasha Campbell (live streaming)</p>
								<p class="text-calendar">Coffee Break</p>
								<p class="text-calendar alternate-color">Waldemar Franco</p>
								<p class="text-calendar">Cierre de la mañana</p>
								<p class="text-calendar alternate-color">Lunch</p>
								<p class="text-calendar">Eduardo Rincón Gallardo</p>
								<p class="text-calendar alternate-color">Coffee Break</p>
								<p class="text-calendar">Jaime Carral</p>
								<p class="text-calendar alternate-color">Cierre</p>
								<p class="text-calendar">Ricardo Viso (clausura)</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PLÁTICA</p> -->
								<p class="text-calendar alternate-color">"Clase de Yoga" (opcional)</p>
								<p class="text-calendar">"Taller para conectar contigo mismo" (opcional)</p>
								<p class="text-calendar alternate-color">"Dinámica de conexión con el fuego" (opcional)
								</p>
								<p class="text-calendar">"Sesión de Wild Flow Movement" (opcional)</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">Bienvenida con la maestra de ceremonias & Monica strauss</p>
								<p class="text-calendar alternate-color">"El rol de la nutrición en nuestro equilibrio
									Neuro-emocional"</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Fertility" * (Interpretación simultánea por
									zoom)</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"La teoría del tren ajeno"</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Biodinámica: la renovación del ser humano y su actividad
									agrícola" *</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Fermentación: piedra angular de la vida y de la salud" *</p>
								<p class="text-calendar alternate-color">Preguntas y respuestas</p>
								<p class="text-calendar">"Buenpedismo"</p>
							</div>
						</div>
						<!-- <p class="text-calendar">Cierre del Congreso</p>
						<p class="secondary-calendar-title">Talleres</p>
						<div class="row">
							<div class="col" style="margin: auto;">
								<p class="titles-calendar">HORA</p>
								<p class="text-calendar alternate-color">7:00 - 8:00</p>
								<p class="text-calendar">7:00 - 8:00</p>
								<p class="text-calendar alternate-color">16:20 - 16:50</p>
							</div>
							<div class="col">
								<p class="titles-calendar">PONENTE</p>
								<p class="text-calendar alternate-color">Tesy Ades</p>
								<p class="text-calendar">Werner Stein</p>
								<p class="text-calendar alternate-color">Marcela Talavera</p>
							</div>
							<div class="col">
								<p class="titles-calendar">TALLER</p>
								<p class="text-calendar alternate-color">"Clase de yoga"</p>
								<p class="text-calendar">“Dinámica de conexión con el fuego”</p>
								<p class="text-calendar alternate-color">"Dinámica para reconectar"</p>
							</div>
						</div> -->
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- END-->

	<!--Carrusel de Frases DONE-->
	<section>

		<div class="col-md-12 pb-5 pt-5" style="background-color: #ffffff">
			<div class="frases-carousel owl-theme owl-carousel">
				<div class="single-frase col-md-8">
					<p class="main-frase"> “Lo que más quiero y anhelo es poder sembrar una pequeña semilla en cada uno
						de ustedes, con el propósito de generar una mejor calidad de vida mediante la consciencia de una
						auto nutrición a nivel integral. <br><br>
						Espero que con el ejemplo podamos tener un impacto en el futuro."</p>
					<p class="secondary-frase">- Monica Strauss</h5>
				</div>
				<div class="single-frase col-md-8">
					<p class="main-frase"> “La información y la educación son el medio para alcanzar la transformación
						personal. El autoconocimiento y la autoescucha son las herramientas con ayuda de las cuales la
						vida nos invita a andar por el camino de la salud y el bienestar."</p>
					<p class="secondary-frase">- Monica Strauss</h5>
				</div>
				<div class="single-frase col-md-8">
					<p class="main-frase"> “Empoderar a las personas a transformar sus vidas y las de otros compartiendo
						conocimiento y herramientas que les permitan tener salud y bienestar mediante una nutrición
						integral y consciente"</p>
					<p class="secondary-frase">- Food for Life Institute</h5>
				</div>
			</div>
		</div>
	</section>
	<!-- END-->

	<!-- Carrusel de Logos DONE -->
	<section>
		<div class="col-md-10 pb-5 icons-reel" style="background-color: #ffffff;">
			<div class="logo-carousel owl-theme owl-carousel" style="height:50px">
				<img class="img-carousel" src="assets/images/congress/vallesana.png">
				<img class="img-carousel" src="assets/images/foodforlife/logo.png">
				<img class="img-carousel" src="assets/images/congress/ifna.jpg">
			</div>
		</div>
	</section>
	<!-- END-->

</div>

<script>
	//timer con countdown. cambiar fecha a la deseada
	var countDownDate = new Date("Nov 13, 2022 7:00:00").getTime();
	var x = setInterval(function ()
	{
		var now = new Date().getTime();
		var distance = countDownDate - now;
		var days = Math.floor(distance / (1000 * 60 * 60 * 24));
		var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
		var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
		var seconds = Math.floor((distance % (1000 * 60)) / 1000);
		document.getElementById("timer").innerHTML = /* html */`
	  <div class="container col-12">
		<div class="row count-container">
				<div class="col-3 ">
					<p class="count-title">${days}</p>
					<p class="count-text">días</p>
				</div>
				<div class="col-3 ">
					<p class="count-title">${hours}</p>
					<p class="count-text">horas</p>
				</div>
				<div class="col-3 ">
					<p class="count-title">${minutes}</p>
					<p class="count-text">min</p>
				</div>
				<div class="col-3 ">
					<p class="count-title">${seconds}</p>
					<p class="count-text">seg</p>
				</div>
			</div>
	  </div>
		
	  `;
		/* document.getElementById("timer").innerHTML = "<p style= 'font-family: Montserrat; font-size: 10vh;'>" + days + "&nbsp &nbsp" + hours + "&nbsp &nbsp"
		+ minutes + "&nbsp &nbsp" + seconds + "</p><p style='font-family: Montserrat; font-size: 30px;'> &nbsp &nbsp días &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp horas &nbsp &nbsp &nbsp &nbsp  minutos &nbsp &nbsp &nbsp &nbsp segundos </p>"; */

		if (distance < 0)
		{ //poner texto si se termina el countdown
			clearInterval(x);
			document.getElementById("timer").innerHTML = "Ocurriendo Ahora";
		}
	}, 1000);

</script>

<script>
	$(document).ready(function ()
	{
		$('.carrusel-congreso').owlCarousel({
			loop: true,
			margin: 10,
			nav: true,
			navText: [" ", " "],
			responsive: {
				0: {
					items: 1
				},
			},
			URLhashListener: true,
			//startPosition: 'URLHash'
		});

		$('.carrusel-congreso').on('changed.owl.carousel', function (event)
		{
			var current = event.item.index;
			var hash = $(event.target).find(".owl-item").eq(current).find(".pitem").attr('data-hash');
			$('.' + hash).addClass('active');
		});

		$('.carrusel-congreso').on('change.owl.carousel', function (event)
		{
			var current = event.item.index;
			var hash = $(event.target).find(".owl-item").eq(current).find(".pitem").attr('data-hash');
			$('.' + hash).removeClass('active');
		});
		$('.ponentes-carousel').owlCarousel({
			loop: true,
			margin: 50,
			nav: true,
			autoplay: true,
			slideTransition: 'linear',
			autoplayTimeout: 3000,
			autoplaySpeed: 3000,
			autoplayHoverPause: true,
			navText: [" ", " "],
			responsive: {
				0: {
					items: 2
				},
				600: {
					items: 4
				},
				1000: {
					items: 6
				}
			},
		});
		$('.logo-carousel').owlCarousel({
			loop: true,
			margin: 50,
			navText: [" ", " "],
			dots: false,
			nav: false,
			autoplay: true,
			slideTransition: 'linear',
			autoplayTimeout: 3000,
			autoplaySpeed: 3000,
			autoplayHoverPause: true,
			autoWidth: true,
			responsive: {
				0: {
					items: 3
				},
				600: {
					items: 4
				},
				1000: {
					items: 7
				}
			},
		});
		$('.frases-carousel').owlCarousel({
			loop: true,
			margin: 50,
			navText: [" ", " "],
			dots: false,
			nav: false,
			autoplay: true,
			autoplayTimeout: 10000,
			autoplaySpeed: 4000,
			autoplayHoverPause: true,
			responsive: {
				0: {
					items: 1
				},
			},
		});
	});


</script>
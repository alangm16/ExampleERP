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

	.montserrat {
		font-family: 'Montserrat', sans-serif !important;
	}

	.congress-container {
		overflow-x: hidden;
	}

	/* Banner Principal -----------------------------------------------------*/
	.timer-div {
		height: 90vh;
		background-image: url(./assets/images/congress/portada_2.jpg);
		background-repeat: no-repeat;
		background-position-y: 20%;
		background-size: cover !important;
		background-position-x: center;
	}

	.first-title-banner {
		color: black !important;
		font-weight: normal;
		text-shadow: 0px 0px black;
		font-size: 34px !important;
	}

	.title-container {
		padding: 50px 0 0 50px;
	}

	.edition-title-banner {
		letter-spacing: 8px !important;
		font-weight: bold;
		font-size: 30px !important;
	}

	.second-title-banner {
		font-weight: bold;
		color: black !important;
		padding-bottom: 2%;
		padding-top: 18%;
	}

	.date-title-banner {
		font-weight: normal;
		color: black !important;
		font-size: 32px;
		text-align: right !important;
		position: absolute;
		margin-top: -30vh;
		margin-left: 79vw;
	}

	.boton-registro {
		background-color: #87816c;
		font-size: 3.5vh;
		border-radius: 40px;
		font-weight: normal;
	}

	@media only screen and (max-width:1600px) {
		.date-title-banner {
			margin-left: 74vw;
		}
	}

	@media only screen and (min-width:800px) and (max-width: 1000px) {
		.first-title-banner {
			font-size: 34px !important;
		}
	}

	@media only screen and (min-width:800px) {
		.first-title-banner {
			text-shadow: 0.6px 0.6px #ecdfd3;
		}

		.date-title-banner {
			text-shadow: #e6c2a6 1px 0 4px;
		}

		.second-title-banner {
			text-shadow: #c69f8d 1px 0 4px;
		}
	}


	@media only screen and (max-width:800px) {
		.first-title-banner {
			font-size: 30px !important;
			color: white !important;
			font-weight: bold !important;
			text-shadow: 0px 2px black;
		}

		.second-title-banner {
			color: white !important;
			text-shadow: 0px 1px black;
			padding-top: 40px;
			font-size: 28px !important;
			padding-bottom: 10%;
		}

		.date-title-banner {
			text-shadow: 0px 1px black;
		}

		.timer-div {
			background-image: linear-gradient(rgba(90, 102, 91, .36), rgba(90, 102, 91, .36)), url(./assets/images/congress/portada_2.jpg) !important;
		}

		.title-container {
			text-align: center !important;
			padding: 0 0 !important;
		}

		.date-title-banner {
			font-weight: normal;
			color: white !important;
			font-size: 32px;
			position: relative;
			margin-top: 0;
			margin-left: 0;
			padding-top: 40px;
			text-align: center !important;
		}

		.brrr {
			display: none !important;
		}
	}

	/* mision container estilos ---------------------------------------------*/

	.mision-container {
		text-align: center;
		background-color: #f3f2ea;
	}

	.mision-sm-cont {
		background-color: #8a9ca2;
		width: 50%;
		border-radius: 55px;
		margin-left: 25%;
	}

	.column-text {
		font-family: 'Montserrat', sans-serif !important;
		font-size: 20px !important;
		/* padding: 0 6px; */
		color: white;
		font-weight: none;
		height: 320px;
	}

	.column-icons {
		font-size: 25px !important;
		color: white;
	}

	.mission-title {
		font-family: 'Montserrat', sans-serif !important;
		text-align: center;
		font-size: 8vh;
		color: #8fa290 !important;
	}

	.mission-text {
		text-align: center;
		font-size: 3vh;
		font-family: 'Montserrat', sans-serif !important;
		color: black !important;
		line-height: 1.4;
	}

	.mision-img {
		border-radius: 20%;
		padding-top: 12px;
		padding-bottom: 20px;
	}

	.fa-solid {
		padding-bottom: 15px;
	}

	@media only screen and (max-width:1800px) {
		.mision-sm-cont {
			width: 60%;
			margin-left: 20%;
		}
	}

	@media only screen and (max-width:1500px) {
		.mision-sm-cont {
			width: 70%;
			margin-left: 15%;
		}
	}

	@media only screen and (max-width:1500px) {
		.mision-sm-cont {
			width: 80%;
			margin-left: 10%;
		}

		.mission-title {
			font-size: 5vh;
		}
	}


	/* registro y costo estilos ---------------------------------------------*/

	.registro-container {
		height: 100%;
		background-image: url(./assets/images/congress/portada_registro.JPG);
		text-align: center;
		backdrop-filter: blur(5px);
		background-repeat: no-repeat;
		background-size: cover !important;
		background-position-x: center;
		background-position-y: center;
	}

	.registro-text {
		font-family: 'Montserrat', sans-serif !important;
		font-size: 38px !important;
		line-height: 1.5;
		color: #ffffff;
		padding: 30px 10%;
	}

	.titulo-fase {
		background-color: #8fa290;
		font-size: 26px;
		font-family: 'Montserrat', sans-serif !important;
		color: white;
		padding: 25px 0px;
	}

	.texto-fase {
		color: #8fa290;
		font-family: 'Montserrat', sans-serif !important;
		padding: 15px 0;
	}

	.texto-fase-container {
		width: 90%;
		margin-left: auto;
		margin-right: auto;
		padding-bottom: 20px;
	}

	.boton-registro-2 {
		background-color: #8fa290;
		font-size: 26px;
		border-radius: 30px;
		font-weight: normal;
		margin-bottom: 10px;
	}

	.info-text {
		font-family: 'Montserrat', sans-serif !important;
		font-size: 16px !important;
		line-height: 1.5;
		color: #ffffff;
	}

	/* contenedor de ponentes -----------------------------------------------*/

	.image-ponentes {
		height: 400px;
		width: auto;
		object-fit: cover;
		border-radius: 20px;
		border: 5px solid #f2f1ea;
		margin-bottom: 2vh;
	}

	.text-ponentes {
		text-align: center;
		color: #789da2;
	}

	.nombre-ponentes {
		color: #789da2;
		font-size: 26px;
	}

	.ponentes {
		display: block;
		margin-left: auto;
		margin-right: auto;
		width: 100%;
		font-family: 'Montserrat', sans-serif !important;
		padding-bottom: 45px;
	}

	.ponentes-title {
		padding-bottom: 8vh;
		font-size: 2.4rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		line-height: normal;
		color: white;
	}

	.ponentes-title-first {
		padding-top: 8vh;
		font-size: 3.2rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		line-height: normal;
		color: white;
	}

	.ponentes-background {
		background: linear-gradient(to bottom, #ada39e 50%, white 50%);
	}

	.icons-ponentes {
		color: #a2bcbf !important;
		font-size: 1.8rem;
	}

	/* imagen pan -----------------------------------------------------------*/

	.pan-container {
		height: 80vh;
		background-image: url(./assets/images/congress/portada_pan.JPG);
		text-align: center;
		backdrop-filter: blur(5px);
		background-repeat: no-repeat;
		background-position-y: 38%;
		background-size: cover;
	}

	.boton-registro-pan {
		background-color: #f3f2ea;
		font-size: 2.1rem;
		border-radius: 30px;
		font-weight: normal;
		margin-bottom: 10px;
		color: #ada39e;
		margin-top: 58vh;
	}

	.pan-title {
		padding-bottom: 8vh;
		font-size: 3rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		line-height: normal;
		color: white;
	}

	@media only screen and (max-width:800px) {
		.boton-registro-pan {
			margin-top: 45vh;
		}
	}

	/* calendario seccion--------------------------------------------------- */

	.calendar-section {
		background-color: #f3f2ea !important;
	}

	.calendar-title {
		padding-top: 6vh;
		padding-bottom: 3vh;
		font-size: 3rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		font-weight: 600;
		line-height: normal;
		color: #8a9ca2;
		margin-bottom: 0px;
		background-color: #f3f2ea;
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

	.alternate-color {
		color: #87816c !important;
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
		padding-bottom: 1.4vh;
		font-size: 2rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		font-weight: 600;
		line-height: normal;
		color: #87816c !important;
		margin-bottom: 0px;
		font-weight: normal;
	}

	@media only screen and (max-width:800px) {
		.secondary-calendar-title {
			font-size: 1.4rem;
		}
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

	/* sección imagenes de personas -----------------------------------------*/

	.personas-container-1 {
		height: 80vh;
		background-image: url(./assets/images/congress/personas_1.JPG);
		text-align: center;
		backdrop-filter: blur(5px);
		background-repeat: no-repeat;
		background-size: cover;
		background-position-x: center;
	}

	.personas-container-2 {
		height: 80vh;
		background-image: url(./assets/images/congress/personas_2.JPG);
		text-align: center;
		backdrop-filter: blur(5px);
		background-repeat: no-repeat;
		background-position-y: 30%;
		background-size: cover;
		background-position-x: center;
	}

	.boton-registro-personas {
		background-color: #87816c;
		font-size: 2.1rem;
		border-radius: 30px;
		font-weight: normal;
		margin-bottom: 10px;
		color: white;
		margin-top: 66vh;
	}

	.personas-title {
		font-size: 3rem;
		text-align: center;
		font-family: 'Montserrat', sans-serif;
		line-height: normal;
		color: white;
		margin-bottom: 0 !important;
	}

	.text-personas-container {
		background-color: #8a9ca2;
	}

	/* seccion foto y frase monica-------------------------------------------*/

	.seccion-monica {
		background-color: #d2d6cc;
	}

	.text-monica {
		color: #918c78;
		padding: 11vh 20vh;
		line-height: 1.6;
		font-size: 2.5rem;
	}

	.foto-monica {
		border-radius: 15%;
		height: 40vh;
	}

	.text-monica-2 {
		color: #918c78;
		font-size: 2rem;
		letter-spacing: 2px;
		padding-left: 30px;
		font-weight: bold;
	}

	@media only screen and (max-width:1000px) {
		.text-monica {
			padding: 6vh 7vh;
		}
	}

	@media only screen and (max-width:600px) {
		.text-monica {
			font-size: 2rem;
		}

		.imagen-texto-monica {
			display: grid !important;
		}
	}

	/* carrusel de imagenes ------------------------------------------------*/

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
		height: 130px;
		width: auto;
	}

	.icons-reel {
		text-align: center;
		margin-left: auto;
		margin-right: auto;
		width: 100%;
	}

	/* Estilos viejos ---------------------------------------------------*/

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

	.registro-single {
		padding-top: 20px !important;
		padding: 0px 40px;
	}

	.secondary-container {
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

<div id="vue-content" class="congress-container">
	<section>
		<div class="timer-div">
			<div class="title-container">
				<img style="height: 150px;" src="./assets/images/congress/logo_1.png" alt="">
				<h1 class="first-title-banner montserrat">
					Congreso Internacional
				</h1>
				<h1 class="first-title-banner montserrat">
					by Food For Life Institute
				</h1>
				<h1 class="first-title-banner montserrat edition-title-banner">
					2° EDICION
				</h1>
			</div>
			<p class="date-title-banner montserrat">12 - 15 de noviembre</p>
			<div class="justify-content-center">
				<div class="col-md-12">
					<div class="text-center">
						<div class="container">
							<h2 class="second-title-banner montserrat">"El agua, elemento vital para <span
									class="brrr"><br></span> la tierra, el cuerpo y el espíritu"</h2>
							<a href="https://qiv9uvu6l5p.typeform.com/FFLICI" target=”_blank”>
								<button id="botonRegistro" class="montserrat mb-3 boton-registro">
									¡Regístrate!
								</button>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- END-->
	<section>
		<div class="mision-container">
			<div class="col-md-10 secondary-container pb-5 pt-5">
				<!-- Carrusel de Logos DONE -->
				<!-- <div class="col-md-10 pb-5 icons-reel"> -->
				<div class="textos-carrusel owl-theme owl-carousel" style="height: auto;">
					<div class="col column-icons mision-sm-cont">
						<img class="mision-img" src="./assets/images/congress/m1.JPG" alt="">
						<p class="column-text">Resaltar el talento mexicano y expertos internacionales, así como
							informar los nuevos avances en los temas que se abordarán en el congreso.</p>
						<i class="fa-solid fa-heart"></i>
					</div>
					<div class="col column-icons mision-sm-cont">
						<img class="mision-img" src="./assets/images/congress/m2.JPG" alt="">
						<p class="column-text">Realizar en México un congreso de alto nivel académico, para facilitar la
							asistencia del público con una inversión económica al alcance de todos, permitiéndoles vivir
							la experiencia presencial.</p>
						<i class="fa-solid fa-leaf"></i>
					</div>
					<div class="col column-icons mision-sm-cont">
						<img class="mision-img" src="./assets/images/congress/m3.png" alt="">
						<p class="column-text">Generar una comunidad consciente y responsable acerca del medio ambiente
							así como de la nutrición, para lograr un impacto a nivel individual, social.</p>
						<i class="fa-solid fa-people-group"></i>
					</div>
				</div>
			</div>
			<!-- </div> -->

			<div class="montserrat container pb-5 pt-5">
				<h1 class="mission-title pb-4">Nuestra misión</h1>
				<p class="mission-text ">Difundir la trayectoria de la nutrición desde sus orígenes, contemplando la
					Tierra y sus elementos como el punto de partida de una nutrición integral, donde el cuerpo, la mente
					y el espíritu en equilibrio forman un eslabón hacia un camino de consciencia, salud y bienestar.</p>
			</div>
		</div>
	</section>

	<section>
		<div class="registro-container" id="vistaregistro">
			<p class="registro-text pb-5">Hotel Club de Golf Avándaro - Valle de Bravo</p>
			<div class="row">
				<div class="col-md-7">
				</div>
				<div class="col-md-3 container pt-3 pb-5">
					<div class="row pb-5">
						<div class="registro-single col-sm">
							<div style="background-color: #f3f2ea;">
								<div>
									<p class="titulo-fase">12-15 de noviembre</p>
								</div>
								<div class="texto-fase-container">
									<p class="texto-fase"
										style="font-size: 44px; font-weight: 600;border-bottom: 4px solid #ada39e; padding-bottom: 20px; line-height: 1.2;">
										¡Acceso total!</p>
									<p class="texto-fase" style="font-size: 26px;">Empieza a pagar hoy en 5 pagos</p>
									<p class="texto-fase" style="font-size: 34px; font-weight: 650;">$15,000.00</p>
									<!-- <button id="botonRegistro" @click="inscribirse(<?= $fases[0]["ID"] ?>)" class="btn-main botón-registro" disabled>Agotado</button> -->
									<a href="https://qiv9uvu6l5p.typeform.com/FFLICI" target=”_blank”>
										<button class="montserrat boton-registro-2">
											¡Inscribete aquí!
										</button>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div style="text-align: left; padding-left: 3vh; padding-bottom: 10px">
				<p class="info-text">
					*Cupo limitado. <br>
					*Incluye 3 días y medio de conferencias, talleres y dinámicas de conexión, kit de bienvenida, coffee
					break, lunch, comida y espacio de mercado consciente con productos naturales y orgánicos.</p>
			</div>
		</div>
	</section>
	<section>
		<div class="ponentes-background">
			<p class="ponentes-title-first">"No es lo que te imaginas"</p>
			<p class="ponentes-title">Conoce a nuestros ponentes</p>

			<div class="col-md-10 ponentes">
				<div class="ponentes-carousel owl-theme owl-carousel text-ponentes">
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/monica.png">
						<h5><span class="nombre-ponentes">Monica Strauss</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/jose.jpg"><!-- falta -->
						<h5><span class="nombre-ponentes">Jose Calderon</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/travis.png"><!-- falta -->
						<h5><span class="nombre-ponentes">Travis Krick</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/maya.png"><!-- falta -->
						<h5><span class="nombre-ponentes">Maya Shetreat</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/flor.jpeg">
						<h5><span class="nombre-ponentes">Flor de María Curiel</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/charlotte.jpg">
						<h5><span class="nombre-ponentes">Charlotte Tames</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/werner.jpg">
						<h5><span class="nombre-ponentes">Werner Stein</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/gabriel.jpg">
						<h5><span class="nombre-ponentes">Gabriel Arroyo</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/juan.png">
						<h5><span class="nombre-ponentes">Juan Pablo Ruiz</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/vero.JPG">
						<h5><span class="nombre-ponentes">Verónica Navarro</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/waldemar.jpg">
						<h5><span class="nombre-ponentes">Waldemar Franco</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/janet.webp"><!-- falta -->
						<h5><span class="nombre-ponentes">Janet Díaz janet</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/jeampierre.png">
						<h5><span class="nombre-ponentes">Jeampierre González</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/marce.jpg">
						<h5><span class="nombre-ponentes">Marcela Talavera</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/quique.jpg"><!-- falta -->
						<h5><span class="nombre-ponentes">Enrique Cervantes</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/antonio.jpg">
						<h5><span class="nombre-ponentes">Antonio Argüelles</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/alex.JPG">
						<h5><span class="nombre-ponentes">Alejandro Himmelbauer</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
					<div>
						<img class="image-ponentes" src="./assets/images/speakers/nirdosh.jpg">
						<h5><span class="nombre-ponentes">Nirdosh Kohra</span></h5>
						<a href=""><i class="icons-ponentes fab fa-twitter"></i></a>
						<a href=""><i class="icons-ponentes fab fa-linkedin"></i></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section>
		<div class="pan-container">
			<div class="row">
				<div class="col-md-7">
				</div>
				<div class="col-md-3">
					<button href="https://qiv9uvu6l5p.typeform.com/FFLICI" target=”_blank”
						class="montserrat boton-registro-pan">
						¡Regístrate!
					</button>
				</div>
			</div>
			<p class="pan-title pt-2">"Con lo que te nutres, Sí importa"</p>
		</div>
	</section>

	<section class="calendar-section">
		<p class="calendar-title">Calendario de Actividades</p>
		<div>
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

			<div class="carrusel-congreso owl-carousel owl-theme">
				<div class="pitem" data-hash="day-1">
					<div class="container">
						<p class="secondary-calendar-title">Domingo 12 de noviembre "El agua como mensajera de la vida:
							misterios, flujo y salud"</p>
						<div class="row">
							<div class="col" style="margin: auto;">
								<!-- <p class="titles-calendar">HORA</p> -->
								<p class="text-calendar alternate-color">7:00 - 9:00</p>
								<p class="text-calendar">9:00 - 9:30</p>
								<p class="text-calendar alternate-color">9:30 - 9:45</p>
								<p class="text-calendar">9:45 -10:00</p>
								<p class="text-calendar alternate-color">10:00 - 10:45</p>
								<p class="text-calendar">10:45 - 11:00</p>
								<p class="text-calendar alternate-color">11:00 - 12:00</p>
								<p class="text-calendar">12:00 - 1:00</p>
								<p class="text-calendar alternate-color">1:00 - 3:00</p>
								<p class="text-calendar">3:00 - 3:45</p>
								<p class="text-calendar alternate-color">3:45 - 4:00</p>
								<p class="text-calendar">4:00 - 5:00</p>
								<p class="text-calendar alternate-color">5:00 - 5:20</p>
								<p class="text-calendar">5:20 - 6:20</p>
								<p class="text-calendar alternate-color">6:20 - 6:30</p>
								<p class="text-calendar">6:30 - 7:30</p>
								<p class="text-calendar alternate-color">7:30 - 8:00</p>

							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PONENTE/ACTIVIDAD</p> -->
								<p class="text-calendar alternate-color">Registro</p>
								<p class="text-calendar">Bienvenida</p>
								<p class="text-calendar alternate-color">Bienvenida</p>
								<p class="text-calendar">Monica Strauss</p>
								<p class="text-calendar alternate-color">Monica Strauss</p>
								<p class="text-calendar">Coffee break</p>
								<p class="text-calendar alternate-color">Flor María Curiel</p>
								<p class="text-calendar">Flor María Curiel</p>
								<p class="text-calendar alternate-color">Hora de comida</p>
								<p class="text-calendar">Charlotte Tames</p>
								<p class="text-calendar alternate-color">Water break</p>
								<p class="text-calendar">Werner Stein</p>
								<p class="text-calendar alternate-color">Coffee break</p>
								<p class="text-calendar">Jorge Font</p>
								<p class="text-calendar alternate-color">Water break</p>
								<p class="text-calendar">Juan Pablo Ruiz</p>
								<p class="text-calendar alternate-color">Cierre del día</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PLÁTICA</p> -->
								<p class="text-calendar alternate-color">Registro en el Hotel Club de Golf Avándaro</p>
								<p class="text-calendar">Tiempo dedicado a que lleguen todos los participantes</p>
								<p class="text-calendar alternate-color">"Bienvenida con la maestra de ceremonias &
									Monica Strauss"</p>
								<p class="text-calendar">"2° edución del Congreso Internacional"</p>
								<p class="text-calendar alternate-color">“Generalidades del agua y de la hidratación"
								</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">“What is water, anyway?"</p>
								<p class="text-calendar">"Follow the water: la historia del agua"</p>
								<p class="text-calendar alternate-color">*La comida viene incluida en el boleto (Hotel
									Avándaro)</p>
								<p class="text-calendar">"Dinámica de relajación con música"</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Misterios del agua, dentro y fuera del cuerpo"</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Testimonio de Jorge Font"</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"El fluir de las plantas: el arquetipo del agua y sus
									aplicaciones en la medicina herbolaria" *</p>
								<p class="text-calendar alternate-color">Preguntas y respuestas</p>
							</div>
						</div>
					</div>
				</div>

				<div class="pitem" data-hash="day-2">
					<div class="container">
						<p class="secondary-calendar-title">Lunes 13 de noviembre "Fluir y conectar la tierra, el cuerpo
							y el espíritu por medio del agua"</p>
						<div class="row">
							<div class="col" style="margin: auto;">
								<!-- <p class="titles-calendar">HORA</p> -->
								<p class="text-calendar alternate-color">7:00 - 8:30</p>
								<p class="text-calendar">7:00 - 8:30</p>
								<p class="text-calendar alternate-color">7:00 - 8:30</p>
								<p class="text-calendar">8:30 - 10:30</p>
								<p class="text-calendar alternate-color">10:30 - 11:00</p>
								<p class="text-calendar">11:00 -12:00</p>
								<p class="text-calendar alternate-color">12:00 - 12:20</p>
								<p class="text-calendar">12:20 - 1:20</p>
								<p class="text-calendar alternate-color">1:20 - 1:30</p>
								<p class="text-calendar">1:30 - 3:00</p>
								<p class="text-calendar alternate-color">3:00 - 4:30</p>
								<p class="text-calendar">3:00 - 4:30</p>
								<p class="text-calendar alternate-color">3:00 - 4:30</p>
								<p class="text-calendar">4:30 - 5:00</p>
								<p class="text-calendar alternate-color">5:00 - 6:00</p>
								<p class="text-calendar">6:00 - 7:00</p>
								<p class="text-calendar alternate-color">7:00 - 7:10</p>
								<p class="text-calendar">7:10 - 8:00</p>
								<p class="text-calendar alternate-color">8:00 - 8:30</p>
								<p class="text-calendar">8:30 - 10:30</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PONENTE/ACTIVIDAD</p> -->
								<p class="text-calendar alternate-color">Verónica Navarro</p>
								<p class="text-calendar">Waldemar Franco</p>
								<p class="text-calendar alternate-color">Werner Stein</p>
								<p class="text-calendar">Tiempo libre</p>
								<p class="text-calendar alternate-color">Bienvenida</p>
								<p class="text-calendar">Janet Díaz</p>
								<p class="text-calendar alternate-color">Coffee break</p>
								<p class="text-calendar">Monica Strauss</p>
								<p class="text-calendar alternate-color">Cierre de la mañana</p>
								<p class="text-calendar">Hora de la comida</p>
								<p class="text-calendar alternate-color">Monica Strauss</p>
								<p class="text-calendar">Gabriela Cuellar</p>
								<p class="text-calendar alternate-color">María Flipo</p>
								<p class="text-calendar">Water break</p>
								<p class="text-calendar alternate-color">Jeampierre González</p>
								<p class="text-calendar">Travis Krick</p>
								<p class="text-calendar alternate-color">Water break</p>
								<p class="text-calendar">José Calderón</p>
								<p class="text-calendar alternate-color">Tiempo libre</p>
								<p class="text-calendar">Lázaro Guadarrama</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PLÁTICA</p> -->
								<p class="text-calendar alternate-color">"Taller: El arte de fluir y contectar"
									(opcional)</p>
								<p class="text-calendar">"Sesión de Wild Flow Movement" (opcional)</p>
								<p class="text-calendar alternate-color">"Terapia sumergida en hielo" (opcional)</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">Bienvenida con la maestra de ceremonias</p>
								<p class="text-calendar">"Riñones Sanos for Life. CUÍDALOS"</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"El agua como macronutriente"</p>
								<p class="text-calendar alternate-color"></p>
								<p class="text-calendar">*La comida viene incluida en el boleto (Hotel Avándaro)</p>
								<p class="text-calendar alternate-color">"Taller práctico de cocina: lechadas"</p>
								<p class="text-calendar">"Taller práctico de cocina: ensaladas"</p>
								<p class="text-calendar alternate-color">"Taller práctico de cocina: mocktails"</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"El agua en nosotros, una visión Holística de
									la Salud"</p>
								<p class="text-calendar">"The Fundamentals Of Water On The Environment" (traducción
									simultánea)</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Dinámica de Chi Kung" + Cierre del día</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Temazcal" (opcional)</p>
							</div>
						</div>
					</div>
				</div>
				<div class="pitem" data-hash="day-3">
					<div class="container">
						<p class="secondary-calendar-title">Martes 14 de noviembre "La función del agua en los órganos
							del cuerpo humano"</p>
						<div class="row">
							<div class="col" style="margin: auto;">
								<p class="text-calendar alternate-color">7:00 - 8:30</p>
								<p class="text-calendar">7:00 - 8:30</p>
								<p class="text-calendar alternate-color">7:00 - 8:30</p>
								<p class="text-calendar">8:30 - 10:30</p>
								<p class="text-calendar alternate-color">10:30 - 11:00</p>
								<p class="text-calendar">11:00 -12:00</p>
								<p class="text-calendar alternate-color">12:00 - 1:00</p>
								<p class="text-calendar">1:00 - 1:10</p>
								<p class="text-calendar alternate-color">1:10 - 3:00</p>
								<p class="text-calendar">3:00 - 3:45</p>
								<p class="text-calendar alternate-color">3:45 - 4:00</p>
								<p class="text-calendar">4:00 - 5:00</p>
								<p class="text-calendar alternate-color">5:00 - 6:00</p>
								<p class="text-calendar">6:00 - 6:15</p>
								<p class="text-calendar alternate-color">6:15 - 7:15</p>
								<p class="text-calendar">7:15 - 7:30</p>
								<p class="text-calendar alternate-color">7:30 - 8:00</p>
								<p class="text-calendar">8:00 - 8:30</p>
								<p class="text-calendar alternate-color">8:30 - 10:30</p>
							</div>
							<div class="col">
								<p class="text-calendar alternate-color">Verónica Navarro</p>
								<p class="text-calendar">Waldemar Franco</p>
								<p class="text-calendar alternate-color">Werner Stein</p>
								<p class="text-calendar">Tiempo libre</p>
								<p class="text-calendar alternate-color">Bienvenida</p>
								<p class="text-calendar">Travis Krick</p>
								<p class="text-calendar alternate-color">Maya Shetreat</p>
								<p class="text-calendar">Cierre de la mañana</p>
								<p class="text-calendar alternate-color">Hora de la comida</p>
								<p class="text-calendar">Marcela Talavera</p>
								<p class="text-calendar alternate-color">Water break</p>
								<p class="text-calendar">José Calderón</p>
								<p class="text-calendar alternate-color">Quique Quelite</p>
								<p class="text-calendar">Coffee break</p>
								<p class="text-calendar alternate-color">Miguel Ángel</p>
								<p class="text-calendar">Cierre del día</p>
								<p class="text-calendar alternate-color">José Calderón</p>
								<p class="text-calendar">Tiempo libre</p>
								<p class="text-calendar alternate-color">Lázaro Guadarrama</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PLÁTICA</p> -->
								<p class="text-calendar alternate-color">"Taller: El arte de fluir y contectar"
									(opcional)</p>
								<p class="text-calendar">"Sesión de Wild Flow Movement" (opcional)</p>
								<p class="text-calendar alternate-color">"Terapia sumergida en hielo" (opcional)</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">Bienvenida con la maestra de ceremonias</p>
								<p class="text-calendar">"Water: A Key Element For Blood And The Microbiota" (traducción
									simultánea)</p>
								<p class="text-calendar alternate-color">"Integrative Nutrition and Adaptogenic
									Mushrooms: A Partnership to Strengthen Health and Wellness" (traducción simultánea)
								</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">*La comida viene incluida en el boleto (Hotel
									Avándaro)</p>
								<p class="text-calendar">"Dinámica para reconectar con tu ser interior" (será en el
									jardín)</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"La clave para una salud y vitalidad óptima; cómo el agua
									afecta la salud de las células"</p>
								<p class="text-calendar alternate-color">"Hacia una gestión sustentable del Agua: Retos
									y Oportunidades"</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Testimonio de Miguel Ángel"</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Dinámica de shaking and dancing"</p>
								<p class="text-calendar"> </p>
								<p class="text-calendar alternate-color">"Temazcal" (opcional)</p>
							</div>
						</div>
					</div>
				</div>
				<div class="pitem" data-hash="day-4">
					<div class="container">
						<p class="secondary-calendar-title">Miércoles 15 de noviembre "Agua y salud holística: un
							enfoque integral para el bienestar del ser humano"</p>
						<div class="row">
							<div class="col" style="margin: auto;">
								<!-- <p class="titles-calendar">HORA</p> -->
								<p class="text-calendar alternate-color">7:00 - 9:00</p>
								<p class="text-calendar">9:00 - 9:30</p>
								<p class="text-calendar alternate-color">9:30 - 10:15</p>
								<p class="text-calendar">10:15 - 11:30</p>
								<p class="text-calendar alternate-color">11:30 - 11:50</p>
								<p class="text-calendar">11:50 - 12:50</p>
								<p class="text-calendar alternate-color">12:50 - 2:00</p>
								<p class="text-calendar">2:00 - 3:00</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PONENTE/ACTIVIDAD</p> -->
								<p class="text-calendar alternate-color">Tiempo libre</p>
								<p class="text-calendar">Bienvenida</p>
								<p class="text-calendar alternate-color">Alejandro Himmelbauer</p>
								<p class="text-calendar">Nirdosh Kohra</p>
								<p class="text-calendar alternate-color">Coffee break</p>
								<p class="text-calendar">Irene Correa</p>
								<p class="text-calendar alternate-color">Eduardo Rincón Gallardo</p>
								<p class="text-calendar">Monica Strauss</p>
							</div>
							<div class="col">
								<!-- <p class="titles-calendar">PLÁTICA</p> -->
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"Bienvenida con la maestra de ceremonias"</p>
								<p class="text-calendar alternate-color">"La belleza de la simbiosis que suceden en la
									kombucha y en nuestro alrededor"</p>
								<p class="text-calendar">"El aspecto emocional en relación a la hidratación"</p>
								<p class="text-calendar alternate-color"> </p>
								<p class="text-calendar">"El agua como elemento trascendental en la odontología
									biológica"</p>
								<p class="text-calendar alternate-color">“Biodinámica y Agua: armonizando el flujo de la
									vida"</p>
								<p class="text-calendar">"Cierre del Congreso"</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- END-->

	<section>
		<div>
			<div>
				<div class="personas-container-1">

				</div>
				<div class="text-personas-container">
					<p class="personas-title pt-5 pb-5">"Sal de tu zona de confort y vive esta <br> experiencia
						presencial con nosotros"</p>
				</div>
				<div class="personas-container-2">
					<button href="https://qiv9uvu6l5p.typeform.com/FFLICI" target=”_blank”
						class="montserrat boton-registro-personas">
						¡Inscríbete aquí!
					</button>
				</div>
			</div>
		</div>
	</section>

	<section>
		<div class="seccion-monica align-items-center">
			<div>
				<p class="text-monica montserrat">
					"Lo que más quiero y anhelo es poder sembrar una pequeña semilla en cada uno de ustedes, con el
					propósito de generar una mejor calidad de vida mediante la consciencia de una auto nutrición a nivel
					integral.
					<br>
					<br>
					Espero que con el ejemplo podamos tener un impacto en el futuro"
				</p>
			</div>
			<div class="imagen-texto-monica d-flex justify-content-center align-items-center pb-5">
				<img class="foto-monica" src="./assets/images/congress/monica.png">
				<p class="text-monica-2 montserrat">
					-MONICA STRAUSS
				</p>
			</div>
		</div>
	</section>


	<!-- Carrusel de Logos DONE -->
	<section>
		<div class="col-md-8 pb-5 pt-5 icons-reel" style="background-color: #ffffff;">
			<div class="logo-carousel owl-theme owl-carousel" style="height:150px;">
				<img class="img-carousel" src="assets/images/empresas/first.jpg">
				<img class="img-carousel" src="assets/images/empresas/second.png">
				<img class="img-carousel" src="assets/images/empresas/third.webp">
				<img class="img-carousel" src="assets/images/empresas/1.png">
				<img class="img-carousel" src="assets/images/empresas/2.png">
				<img class="img-carousel" src="assets/images/empresas/3.png">
				<img class="img-carousel" src="assets/images/empresas/4.png">
				<img class="img-carousel" src="assets/images/empresas/5.png">
				<img class="img-carousel" src="assets/images/empresas/6.jpg">
				<img class="img-carousel" src="assets/images/empresas/7.png">
				<img class="img-carousel" src="assets/images/empresas/8.png">
				<img class="img-carousel" src="assets/images/empresas/9.png">
				<img class="img-carousel" src="assets/images/empresas/10.png">
				<img class="img-carousel" src="assets/images/empresas/11.png">
				<img class="img-carousel" src="assets/images/empresas/12.jpeg">
				<img class="img-carousel" src="assets/images/empresas/13.png">
				<img class="img-carousel" src="assets/images/empresas/14.jpg">
				<img class="img-carousel" src="assets/images/empresas/15.png">
				<img class="img-carousel" src="assets/images/empresas/16.PNG">
				<img class="img-carousel" src="assets/images/empresas/17.jpeg">
				<img class="img-carousel" src="assets/images/empresas/18.jpg">
				<img class="img-carousel" src="assets/images/empresas/19.jpeg">
				<img class="img-carousel" src="assets/images/empresas/20.jpeg">
				<img class="img-carousel" src="assets/images/empresas/21.png">
				<img class="img-carousel" src="assets/images/empresas/22.png">
				<img class="img-carousel" src="assets/images/empresas/23.png">
				<img class="img-carousel" src="assets/images/empresas/24.JPG">
				<img class="img-carousel" src="assets/images/empresas/25.png">
			</div>
		</div>
	</section>
	<!-- END-->

</div>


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
			/* autoplay:true, */
			slideTransition: 'linear',
			/* autoplayTimeout: 3000,
			autoplaySpeed: 3000, */
			/* autoplayHoverPause:true, */
			navText: [" ", " "],
			responsive: {
				0: {
					items: 1
				},
				500: {
					items: 2
				},
				600: {
					items: 3
				},
				1000: {
					items: 3
				},
				1500: {
					items: 4
				}
			},
		});
		$('.logo-carousel').owlCarousel({
			loop: true,
			margin: 150,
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
					items: 2
				},
				600: {
					items: 2
				},
				1000: {
					items: 3
				},
				1900: {
					items: 3
				}
			},
		});
		$('.textos-carrusel').owlCarousel({
			loop: true,
			autoplay: true,
			slideTransition: 'linear',
			autoplayHoverPause: true,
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
			},
		});

	});


</script>
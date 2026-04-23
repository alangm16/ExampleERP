<?php
// error_reporting(E_ALL);
// ini_set("display_errors",1);
$permalink = @$_REQUEST["permalink"];
$opts = [
	"http" => [
		"method" => "GET",
		"header" =>
			"token: " . $token . " \r\n"
	]
];


$curso = get_webinars_webinar($token, $permalink);

// var_dump($global_public_repo);
//var_dump($curso['COSTO']);


?>
<style>
	.modalidad {
		text-transform: none !important;
		color: #000;
		text-align: center;
	}

	.font-montserrat {
		font-family: Montserrat !important;
	}

	.font-montserrat p {
		font-family: Montserrat !important;
	}
</style>

<script type="text/javascript">
	<?php
	if ($curso == null) {
		echo "window.location.replace('../inicio.php');";
	}
	echo "var permalink = '" . $permalink . "'; ";
	echo "var categoria = '" . $curso['ID_CATEGORIA'] . "'; ";
	echo "var pdf = '" . $curso['BROCHURE_PDF'] . "'; ";
	echo "var global_public_repo ='" . $global_public_repo . "'; ";
	?>
</script>

<div class="modal fade in" id="modal-diplomado" tabindex="-1" role="dialog"
	style="background-color: rgb(186 204 165 / 57%)">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-body" style="padding: 0px;">
				<div class="container-fluid">
					<div class="row equal">
						<div class="col-md-12" style="padding: 0px 15px; ">
							<button type="button" class="close" data-dismiss="modal"
								style="font-size: 30px; opacity: .7; top: 1%; left: 93%;color: #28340a;">&times;</button>
							<br>
							<br>
							<?php
							echo $curso["FORMULARIO_CUSTOM"];
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="vue-content">
	<!--HEADER -->
	<section class="section-landing pt-5 pb-5" style="background: #F3F2EA !important;">
		<div>
			<div class="row d-flex align-items-center">
				<div class="col-xl-2">
				</div>
				<div class="col-xl-3">
					<div class="title-info mb-5">
						<div class="mb-1">
							<span class="subheading-landing font-montserrat">
								<?= $curso['DESCRIPCION_CORTA'] ?>
							</span>
						</div>
						<h1 class="font-montserrat"><?= $curso['NOMBRE']; ?></h1>
						<div class="seccion-editable pt-1">
							<span class="landing-desc font-montserrat" style="font-size: 1.2em !important;">
								<?= $curso['DESCRIPCION_LARGA'] ?>
							</span>
						</div>
						<div class="container mt-4 text-center">
							<a class="btn btn-admisiones font-montserrat" target=”_blank”
								href="https://wa.me/5538999297" style="color: white; font-size: 1.5em;">Inscribirme al
								Programa</a>
						</div>
					</div>
				</div>
				<div class="col-xl-6 d-flex align-items-center justify-content-center" style="padding-bottom: 3%;">
					<div style="text-align:center;" class="course-widget course-info">
						<video width="90%" controls>
							<source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/mp4">
							<source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/mp4">
							<source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/ogg">
							Your browser does not support the video tag.
						</video>
					</div>
				</div>
				<div class="col-xl-1">
				</div>
			</div>
		</div>
	</section>
	<div class="banner-landing">

	</div>
	<section class="banner1 pt-5 pb-5 text-center">
		<div class="container">
			<div class="row justify-content-center align-items-center">
				<div class="col-md-6">
					<div class="d-flex flex-column justify-content-center font-montserrat">
						<span style="color: white; font-size: 1.5em; font-weight: bold;">¡Transforma ya el resto de tu
							vida!</span>
						<span style="color: white; font-size: 1.5em;"><?= $curso['NOMBRE']; ?></span>
					</div>
				</div>
				<div class="col-md-4">
					<div class="text-md-left mt-3 mt-md-0">
						<a class="btn btn-banner font-montserrat" @click="descargar_pdf()"
							:class="{ 'btn btn-main': true, 'disabled': pdf == '' }" target="_blank"
							style="font-size: 1.5em; font-weight: normal; color: #495E4D; border-radius: 10px;">Descargar
							brochure</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section-landing pt-5 pb-3" style="background: #F3F2EA !important;">
		<div class="container my-5">
			<div class="pb-5">
				<span class="subheading font-montserrat">Metodología 100% personalizada</span>
				<h2 class="font-montserrat">En este programa vas a recibir...</h2>
			</div>
			<div class="row justify-content-center">
				<?php foreach ($curso["BENEFICIOS"] as $beneficios) { ?>
					<div class="col-sm-12 col-md-6 col-xl-3 mb-2">
						<div class="card-landing">
							<img src="<?= $global_public_repo . '/' . $beneficios["IMAGEN"] ?>" alt=""
								class="card-img-top card-img-square rounded">
							<div class="card-body-landing">
								<p class="card-text-landing font-montserrat"><?= $beneficios["DESCRIPCION"] ?></p>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>

	<section class="section-landing pt-3 pb-5" style="background: #F3F2EA !important;">
		<div class="container my-5">
			<div class="pb-5">
				<h2 class="font-montserrat">Transforma tu nutrición con nuestros maestros:</h2>
			</div>
			<div class="row">
				<?php foreach ($curso['INSTRUCTORES'] as $instructor): ?>
					<div class="courses-instructor">
						<div class="single-instructor-box">
							<div class="row align-items-center">
								<div class="col-lg-6 col-md-6">
									<div class="instructor-image text-center">
										<img style="padding: 10px;display: inline-block; width: 400px; height: 400px; object-fit: cover; border-radius: 50%; overflow: hidden;"
											src="<?= $global_public_repo . '/' . $instructor['FOTO'] ?>" alt=""
											class="img-fluid">
									</div>
								</div>
								<div class="col-lg-6 col-md-6">
									<div class="instructor-content pl-2 pr-5">
										<h4 style="text-decoration: underline; color:#17212A !important; font-size:2em; "><a
												class="font-montserrat" style="color:#17212A !important;"
												href="#"><?= $instructor["NOMBRE"] ?></a></h4>
										<span class="sub-title">
											<p style="color:#171F27 !important; font-weight: bold; font-size:1.5em"
												class="font-montserrat"><?= $instructor['TITULO_PROFESIONAL'] ?></p>
										</span>
										<div class="descripcion-landing font-montserrat"><?= $instructor['DESCRIPCION'] ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="justify-content-center">
				<p class="font-weight-bold text-center pt-5 mt-4 font-montserrat"
					style="color:#171F27; font-size:1.3em;">¡Te mereces sentirte INCREÍBLE!</p>
			</div>
		</div>
	</section>

	<!-- TESTIMONIALES -->
	<section class="testimoniales">
		<div class="container my-5">
			<div class="pb-5">
				<span class="subheading font-montserrat">TESTIMONIALES DE NUESTROS ALUMN@S</span>
				<h2 class="pt-2 font-montserrat" style="font-size:2.3em; max-width:15em;">¿Qué dice la gente sobre el
					diplomado?</h2>
			</div>
			<div class="row justify-content-center">
				<?php foreach ($curso["TESTIMONIOS"] as $testimonios) { ?>
					<div class="col-sm-6 col-lg-3 mb-5 justify-content-center">
						<div class="card-testimoniales">
							<img class="card-img-top p-4 img-fluid rounded"
								src="<?= $global_public_repo . '/' . $testimonios["IMAGEN"] ?>"
								style="max-width: auto; max-height: 23em;">
							<div class="card-body-testimoniales">
								<p class="card-text-testimoniales pl-4 pr-4 font-montserrat">
									"<?= $testimonios["DESCRIPCION"] ?>"</p>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
			<div class="container mt-4 text-center">
				<a class="font-montserrat" v-if="categoria == 1 || categoria == 2" @click="descargar_pdf()"
					:class="{ 'btn btn-main': true, 'disabled': pdf == '' }" target="_blank"
					style="color: white;">Descargar brochure</a>
				<p class="font-montserrat" v-if="pdf==''" style="opacity: 0.5; font-size: 14px;">
					No hay brochures disponibles
				</p>
			</div>
			<div class="container mt-2 text-center">
				<a class="btn btn-main font-montserrat" target=”_blank” href='https://wa.me/5538999297'
					style="color: white;">Contacta admisiones</a>
			</div>
		</div>
	</section>

	<section class="section-landing pt-5 pb-3" style="background: #F3F2EA !important;">
		<div class="container my-5">
			<div class="pb-5">
				<h2 class="font-montserrat">Para tomar el primer paso...</h2>
			</div>
			<div class="row justify-content-center px-5">
				<div class="col d-flex flex-column justify-content-center">
					<div class="d-flex align-items-center">
						<div><i class="las la-chalkboard-teacher" style="color: #7DA07E; font-size: 80px;"></i></div>
						<div>
							<p style="color: #7DA07E; font-size: 24px;"><b>Bienvenida:</b>
								<?= date('d/m/Y', strtotime($curso['FECHA_BIENVENIDA'])); ?></p>
						</div>
					</div>
					<div class="d-flex align-items-center">
						<div><i class="las la-laptop" style="color: #7DA07E; font-size: 80px;"></i></div>
						<div>
							<p style="color: #7DA07E; font-size: 24px;"><b>Fecha de inicio:</b>
								<?= date('d/m/Y', strtotime($curso['FECHA_INICIO'])); ?></p>
							<p style="color: #7DA07E; font-size: 24px;"><b>Fecha de fin:</b>
								<?= date('d/m/Y', strtotime($curso['FECHA_FIN'])); ?></p>
						</div>
					</div>
					<div class="d-flex align-items-center">
						<div><i class="las la-calendar" style="color: #7DA07E; font-size: 80px;"></i></div>
						<div>
							<p style="color: #7DA07E; font-size: 24px;"><b>Días de clase:</b></p>
							<p style="color: #7DA07E; font-size: 24px;"><?= $curso['DIAS_DE_CLASE']; ?></p>
						</div>
					</div>
				</div>
				<div class="col d-flex flex-column justify-content-center">
					<div class="d-flex align-items-center">
						<div><i class="las la-clock" style="color: #7DA07E; font-size: 80px;"></i></div>
						<div>
							<p style="color: #7DA07E; font-size: 24px;"><b>Horario:</b></p>
							<p style="color: #7DA07E; font-size: 24px;"><?= $curso['HORARIO']; ?></p>
						</div>
					</div>
					<div class="d-flex align-items-center">
						<div><i class="las la-hourglass-half" style="color: #7DA07E; font-size: 80px;"></i></div>
						<div>
							<p style="color: #7DA07E; font-size: 24px;"><b>Duración:</b></p>
							<p style="color: #7DA07E; font-size: 24px;"><?= $curso['DURACION']; ?></p>
						</div>
					</div>
					<!-- <i id="icon-cart" class="la la-code"></i> -->
				</div>
			</div>
		</div>
	</section>
	<!-- SECCIÓN PRECIOS -->
	<section class="landing-precios pt-5 pb-5 px-5">
		<div class="my-5 mx-5">
			<div class="row d-flex justify-content-center">
				<div class="col-sm-6 col-md-4 mb-5 text-center">
					<div class="card-precios rounded">
						<div class="card-title-precios">
							<span class="font-montserrat"><?= $curso['NOMBRE']; ?></span>
						</div>
						<div class="card-body-precios">
							<p class="font-montserrat" style="margin-bottom: 5px; font-size: 1.4em;">Inscripción de
								$2000 MXN</p>
							<p class="font-montserrat" style="margin-bottom: 5px; font-size: 1.4em;">+</p>
							<p class="card-text-pago font-montserrat p-0" style="margin-bottom: 5px">Único pago
								$<?php echo $curso['PAGO_MXN'] ?> MXN</p>
							<p class="plan-pagos font-montserrat"><br></p>
							<p class="card-text-precios font-montserrat">Precio aprox en USD: Único pago de
								$<?php echo $curso['PAGO_USD'] ?></p>
							<a class="btn btn-precios mb-4 font-montserrat" target=”_blank”
								href="https://wa.me/5538999297" style="color: white;">Inscríbete aquí</a>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-4 mb-5 text-center">
					<div class="card-precios rounded">
						<div class="card-title-precios">
							<span class="font-montserrat"><?= $curso['NOMBRE']; ?></span>
						</div>
						<div class="card-body-precios">
							<p class="font-montserrat" style="margin-bottom: 5px; font-size: 1.4em;">Inscripción de
								$2000 MXN</p>
							<p class="font-montserrat" style="margin-bottom: 5px; font-size: 1.4em;">+</p>
							<p class="card-text-pago font-montserrat p-0" style="margin-bottom: 5px">2 pagos de
								$<?php echo $curso['PLAZO_MXN_UNO'] ?> MXN</p>
							<p class="plan-pagos font-montserrat">Plan de pagos</p>
							<p class="card-text-precios font-montserrat">Precio aprox en USD: Dos pagos de
								$<?php echo $curso['PLAZO_USD_UNO'] ?></p>
							<a class="btn btn-precios mb-4 font-montserrat" target=”_blank”
								href="https://wa.me/5538999297" style="color: white;">Inscríbete aquí</a>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-4 mb-5 text-center">
					<div class="card-precios rounded">
						<div class="card-title-precios">
							<span class="font-montserrat"><?= $curso['NOMBRE']; ?></span>
						</div>
						<div class="card-body-precios">
							<p class="font-montserrat" style="margin-bottom: 5px; font-size: 1.4em;">Inscripción de
								$2000 MXN</p>
							<p class="font-montserrat" style="margin-bottom: 5px; font-size: 1.4em;">+</p>
							<p class="card-text-pago font-montserrat p-0" style="margin-bottom: 5px">3 pagos de
								$<?php echo $curso['PLAZO_MXN_DOS'] ?> MXN</p>
							<p class="plan-pagos font-montserrat">Plan de pagos</p>
							<p class="card-text-precios font-montserrat">Precio aprox en USD: Tres Pagos de
								$<?php echo $curso['PLAZO_USD_DOS'] ?></p>
							<a class="btn btn-precios mb-4 font-montserrat" target=”_blank”
								href="https://wa.me/5538999297" style="color: white;">Inscríbete aquí</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- SECCIÓN PREGUNTAS FRECUENTES -->
	<section class="section-landing pt-4 pb-5">
		<div class="container my-5">
			<div class="pb-3">
				<h2 style="color: #7EA07F !important;" class="font-montserrat">Preguntas Frecuentes</h2>
				<p class="landing-preguntas font-montserrat" style="color: #59775F !important; font-weight: bold;">Aquí
					vas a encontrar las respuestas a todas tus dudas. Si te queda alguna pregunta escríbenos a <a
						class="font-montserrat correo-landing" style="color:#8B2C37;"
						href="mailto: contacto@monicastrauss.com">contacto@monicastrauss.com</a></p>
			</div>
			<div id="accordion">
				<div class="card mb-3">
					<div class="card-header-preguntas" id="headingOne">
						<h5 class="mb-0">
							<button class="font-montserrat btn btn-preguntas w-100 text-left d-flex align-items-center"
								data-toggle="collapse" data-target="#collapseOne" aria-expanded="false"
								aria-controls="collapseOne">
								¿Cuánto dura el programa?
								<i class="fa fa-chevron-down float-right ml-auto mr-4"></i>
							</button>
						</h5>
					</div>
					<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
						<div class="font-montserrat card-body-preguntas border-top">
							<?= $curso['DURACION']; ?>
						</div>
					</div>
				</div>
				<div class="card mb-3">
					<div class="card-header-preguntas" id="headingTwo">
						<h5 class="mb-0">
							<button class="font-montserrat btn btn-preguntas w-100 text-left d-flex align-items-center"
								data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
								aria-controls="collapseTwo">
								¿Cuál es el temario del curso?
								<i class="fa fa-chevron-down float-right ml-auto mr-4"></i>
							</button>
						</h5>
					</div>
					<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
						<div class="card-body-preguntas border-top">
							<ul class="curriculum-sections">
								<?php foreach ($curso['TEMARIO'] as $key => $seccion): ?>
									<li class="section">
										<div class="section-header">
											<div class="section-left font-montserrat">
												<h5 class="font-montserrat section-title"><?= $key + 1; ?> -
													<?= $seccion['NOMBRE'] ?></h5>
												<p class="section-desc"><?= $seccion['DESCRIPCION'] ?></p>
											</div>
										</div>
									<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
				<?php foreach ($curso["PREGUNTAS"] as $pregunta) { ?>
					<div class="card mb-3">
						<div class="card-header-preguntas" id="heading<?php echo $pregunta["ID"] ?>">
							<h5 class="mb-0">
								<button class="font-montserrat btn btn-preguntas w-100 text-left d-flex align-items-center"
									data-toggle="collapse" data-target="#collapse<?php echo $pregunta["ID"] ?>"
									aria-expanded="false" aria-controls="collapse<?php echo $pregunta["ID"] ?>">
									<?php echo $pregunta["PREGUNTA"] ?>
									<i class="fa fa-chevron-down float-right ml-auto mr-4"></i>
								</button>
							</h5>
						</div>
						<div id="collapse<?php echo $pregunta["ID"] ?>" class="collapse"
							aria-labelledby="heading<?php echo $pregunta["ID"] ?>" data-parent="#accordion">
							<div class="font-montserrat card-body-preguntas border-top">
								<?php echo $pregunta["RESPUESTA"] ?>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>

	<script>
		<?php echo "var costos = '" . $precio_total . "'; "; ?>
	</script>
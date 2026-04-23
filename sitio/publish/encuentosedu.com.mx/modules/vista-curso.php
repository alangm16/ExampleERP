<style>
	[v-cloak] {
		display: none !important;
	}

	/* Tamaño máximo y scroll para los modales de recompensa/puntos/insignia */
	.recompensa-modal,
	.puntos-modal,
	.insignia-modal {
		align-items: center;
		justify-content: center;
		padding: 16px;
		/* margen interno para que el contenido no pegue a los bordes */
	}

	.recompensa-modal .tienda-modal-content,
	.puntos-modal .tienda-modal-content,
	.insignia-modal .tienda-modal-content {
		width: 100%;
		max-width: 560px;
		/* más delgado que antes (620px) */
		max-height: 85vh;
		/* tope de alto */
		display: flex;
		flex-direction: column;
		overflow: hidden;
		/* nada de scroll aquí */
		overflow-x: hidden;
		/* bloquea scroll horizontal */
		box-sizing: border-box;
		border-radius: 12px;
	}

	/* El encabezado (naranja) no scrollea */
	.certificado-top {
		flex: 0 0 auto;
	}

	/* El cuerpo scrollea solo vertical */
	.recompensa-body {
		flex: 1 1 auto;
		overflow-y: auto;
		/* solo vertical */
		overflow-x: hidden;
		/* elimina desplazamiento lateral */
		-webkit-overflow-scrolling: touch;
		overflow-wrap: anywhere;
		/* evita desbordes por textos largos */
		position: relative;
	}

	.btn-cerrar-recompensa {
		position: absolute;
		top: 15px;
		right: 15px;
		background: rgba(255, 255, 255, 0.2);
		border: 2px solid rgba(255, 255, 255, 0.5);
		border-radius: 50%;
		width: 35px;
		height: 35px;
		color: white;
		font-size: 20px;
		cursor: pointer;
		z-index: 10;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s ease;
		line-height: 1;
		padding: 0;
	}

	.btn-cerrar-recompensa:hover {
		background: rgba(255, 255, 255, 0.3);
		border-color: rgba(255, 255, 255, 0.8);
		transform: scale(1.1);
	}

	.scroll-indicator {
		position: absolute;
		bottom: 0;
		left: 0;
		right: 0;
		height: 40px;
		background: linear-gradient(to bottom, transparent, rgba(255, 255, 255, 0.9));
		pointer-events: none;
		z-index: 5;
		display: flex;
		align-items: flex-end;
		justify-content: center;
		padding-bottom: 8px;
		opacity: 0;
		transition: opacity 0.3s ease;
	}

	.scroll-indicator::after {
		content: '↓';
		font-size: 24px;
		color: #F89D35;
		animation: bounce 2s infinite;
	}

	.scroll-indicator:not(.hidden) {
		opacity: 1;
	}

	.scroll-indicator.hidden {
		opacity: 0;
		pointer-events: none;
	}

	@keyframes bounce {
		0%, 20%, 50%, 80%, 100% {
			transform: translateY(0);
		}
		40% {
			transform: translateY(-8px);
		}
		60% {
			transform: translateY(-4px);
		}
	}

	@media (max-width: 576px) {

		.recompensa-modal .tienda-modal-content,
		.puntos-modal .tienda-modal-content,
		.insignia-modal .tienda-modal-content {
			max-width: 90vw;
			/* un poco más ajustado en móvil */
			max-height: 88vh;
		}

		.insignia-modal .certificado-top {
			padding: 25px 15px 20px !important;
		}

		.insignia-modal .estrella-outer {
			width: 90px !important;
			height: 90px !important;
		}

		.insignia-modal .estrella-inner {
			width: 70px !important;
			height: 70px !important;
		}

		.insignia-modal .estrella-inner img {
			margin-top: 0 !important;
		}

		.insignia-modal .certificado-top h3 {
			font-size: 1.2rem !important;
			margin-top: 10px !important;
		}

		.insignia-modal .recompensa-body {
			padding: 28px 22px !important;
		}

		.insignia-modal .info-block {
			margin-bottom: 14px !important;
			padding: 16px !important;
		}

		.insignia-modal .bonus-section {
			margin: 15px 0 !important;
			padding: 16px !important;
			font-size: 15px !important;
		}
	}

	.insignia-modal .certificado-top {
		padding: 30px 20px 20px;
	}

	.insignia-modal .estrella-container {
		margin-bottom: 12px;
	}

	.insignia-modal .certificado-top h3 {
		margin-top: 8px;
		margin-bottom: 0;
		font-size: 1.4rem;
	}

	.insignia-modal .recompensa-body {
		padding: 32px 28px;
	}

	.insignia-modal .info-icon {
		display: none;
	}

	.insignia-modal .info-block {
		margin-bottom: 14px;
		padding: 16px;
	}

	.insignia-modal .info-text {
		text-align: center;
	}

	.insignia-modal .info-label {
		display: block;
		font-size: 15px;
		margin-bottom: 4px;
		color: #666;
		font-family: 'Euclid Circular', sans-serif;
	}

	.insignia-modal .info-value {
		display: block;
		font-size: 17px;
		font-weight: 600;
		font-family: 'Euclid Circular', sans-serif;
	}

	.insignia-modal .estrella-inner img {
		margin-top: 0;
		padding: 5px;
	}

	.btn-info-potenciadores {
		position: absolute;
		top: 15px;
		right: 55px;
		background: rgba(255, 255, 255, 0.2);
		border: 2px solid rgba(255, 255, 255, 0.5);
		border-radius: 50%;
		width: 35px;
		height: 35px;
		color: white;
		font-size: 18px;
		cursor: pointer;
		z-index: 10;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s ease;
		line-height: 1;
		padding: 0;
	}

	.btn-info-potenciadores:hover {
		background: rgba(255, 255, 255, 0.3);
		border-color: rgba(255, 255, 255, 0.8);
		transform: scale(1.1);
	}

	.info-potenciadores-box {
		background-color: #FEF9EF;
		border-left: 4px solid #F89D35;
		border-radius: 8px;
		padding: 20px;
		margin-bottom: 20px;
	}

	.info-potenciadores-header {
		display: flex;
		align-items: center;
		gap: 10px;
		margin-bottom: 15px;
	}

	.info-potenciadores-header i {
		color: #F89D35;
		font-size: 1.5rem;
	}

	.info-potenciadores-header h4 {
		color: #726659;
		font-size: 1.3rem;
		font-weight: bold;
		margin: 0;
	}

	.info-potenciadores-text {
		color: #726659;
		font-size: 1rem;
		line-height: 1.6;
		margin-bottom: 15px;
		text-align: justify;
	}

	.btn-cerrar-info {
		background-color: #F89D35;
		color: white;
		border: none;
		border-radius: 6px;
		padding: 8px 16px;
		font-size: 0.9rem;
		cursor: pointer;
		transition: all 0.3s ease;
		display: flex;
		align-items: center;
		gap: 5px;
		margin: 0 auto;
	}

	.btn-cerrar-info:hover {
		background-color: #e88d25;
		transform: scale(1.05);
	}

	.btn-cerrar-info i {
		font-size: 0.9rem;
	}

	.btn-info-bonificaciones {
		position: absolute;
		top: 15px;
		right: 55px;
		background: rgba(255, 255, 255, 0.2);
		border: 2px solid rgba(255, 255, 255, 0.5);
		border-radius: 50%;
		width: 35px;
		height: 35px;
		color: white;
		font-size: 18px;
		cursor: pointer;
		z-index: 10;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s ease;
		line-height: 1;
		padding: 0;
	}

	.btn-info-bonificaciones:hover {
		background: rgba(255, 255, 255, 0.3);
		border-color: rgba(255, 255, 255, 0.8);
		transform: scale(1.1);
	}

	.info-bonificaciones-box {
		background-color: #FEF9EF;
		border-left: 4px solid #77BD43;
		border-radius: 8px;
		padding: 20px;
		margin-bottom: 20px;
	}

	.info-bonificaciones-header {
		display: flex;
		align-items: center;
		gap: 10px;
		margin-bottom: 15px;
	}

	.info-bonificaciones-header i {
		color: #77BD43;
		font-size: 1.5rem;
	}

	.info-bonificaciones-header h4 {
		color: #726659;
		font-size: 1.3rem;
		font-weight: bold;
		margin: 0;
	}

	.info-bonificaciones-text {
		color: #726659;
		font-size: 1rem;
		line-height: 1.6;
		margin-bottom: 15px;
		text-align: justify;
	}

	.info-bonificaciones-details {
		margin-bottom: 15px;
		text-align: left;
	}

	.info-bonificaciones-item {
		color: #726659;
		font-size: 1rem;
		line-height: 1.6;
		margin-bottom: 15px;
		display: flex;
		align-items: flex-start;
		gap: 12px;
		text-align: left;
	}

	.info-bonificaciones-item:last-child {
		margin-bottom: 0;
	}

	.info-bonificaciones-item i {
		color: #77BD43;
		font-size: 1.6rem;
		margin-top: 2px;
		flex-shrink: 0;
		width: 20px;
		text-align: center;
	}

	.info-bonificaciones-content {
		flex: 1;
		display: flex;
		flex-direction: column;
		gap: 4px;
		text-align: left;
	}

	.info-bonificaciones-content strong {
		color: #726659;
		font-size: 1.6rem;
		font-weight: bold;
		display: block;
		margin-bottom: 2px;
	}

	.info-bonificaciones-content span {
		color: #726659;
		font-size: 1.5rem;
		line-height: 1.5;
		display: block;
	}

	@media (max-width: 576px) {
		.btn-info-potenciadores,
		.btn-info-bonificaciones {
			right: 50px;
			width: 35px;
			height: 35px;
			font-size: 16px;
			margin-right: 15px;
		}

		.info-potenciadores-box,
		.info-bonificaciones-box {
			padding: 15px;
			margin-bottom: 15px;
		}

		.info-potenciadores-header h4,
		.info-bonificaciones-header h4 {
			font-size: 1.5rem;
		}

		.info-potenciadores-text,
		.info-bonificaciones-text {
			font-size: 0.95rem;
		}

		.info-bonificaciones-item {
			font-size: 0.95rem;
			margin-bottom: 12px;
			gap: 10px;
		}

		.info-bonificaciones-item i {
			font-size: 1.2rem;
			width: 18px;
		}

		.info-bonificaciones-content {
			gap: 3px;
		}

		.info-bonificaciones-content strong {
			font-size: 1.3rem;
		}

		.info-bonificaciones-content span {
			font-size: 1.3rem;
			line-height: 1.4;
		}
	}
	.tabcontent2
	{
		display: none;
		flex: 1;
		flex-direction: column;
		min-height: 0;
	}

	.btn-tipo-curso
	{
		width: 280px;
		height: 70px;
		border: 2px solid #333;
		border-radius: 35px;
		color: white;
		text-transform: uppercase;
		font-weight: 500;
		font-size: 1.6rem;
		cursor: pointer;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s ease;
		margin-bottom: 15px;
	}

	.btn-tipo-curso .logo-wrapper
	{
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 30px;
		height: 30px;
		flex-shrink: 0;
		position: relative;
		box-sizing: border-box;
		vertical-align: middle;
		background: white;
		border-radius: 50%;
		padding: 1px;
		overflow: hidden;
	}

	.btn-tipo-curso .logo-wrapper img
	{
		width: 100%;
		height: 100%;
		object-fit: contain;
		object-position: center;
		display: block;
		margin: 0;
		padding: 0;
		box-sizing: border-box;
	}

	.btn-tipo-curso.btn-ser
	{
		background-color: rgb(160, 85, 145);
		border-color: rgb(160, 85, 145);
	}

	.btn-tipo-curso.btn-ser:hover
	{
		background-color: rgb(140, 65, 125);
		border-color: rgb(140, 65, 125);
	}

	.btn-tipo-curso.btn-ensenar-liderar
	{
		background: linear-gradient(to right, rgb(151, 182, 78) 0%, rgb(151, 182, 78) 45%, rgb(101, 178, 186) 55%, rgb(101, 178, 186) 100%);
		border-color: transparent;
	}

	.btn-tipo-curso.btn-ensenar-liderar:hover
	{
		background: linear-gradient(to right, rgb(131, 162, 58) 0%, rgb(131, 162, 58) 45%, rgb(81, 158, 166) 55%, rgb(81, 158, 166) 100%);
	}

	.btn-tipo-curso:active
	{
		transform: scale(0.98);
	}

	#headingModulo34 button.accordion-button::after,
	#headingModulo34Movil button.accordion-button::after
	{
		content: none !important;
	}

</style>

<script>

	$(document).ready(function ()
	{
		var sessionData = <?php echo json_encode($_SESSION); ?>;
		window.sessionData = sessionData;
	});
</script>
<?php

$articulo = $_GET["ARTICULO"];
$quizz = $_GET["QUIZZ"];
$id_clase = $_GET["ID_CLASE"];

$opts = [
	"http" => [
		"method" => "GET",
		"header" =>
			"token: " . $token . " \r\n"
	]
];

$context = stream_context_create($opts);
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true") {
	$response = file_get_contents($global_apiserver . '/public/webinars/usuario_validar/?email=' . $_SESSION["usuario"], false, $context);
	$validarMail = json_decode($response);
	$es_completo = file_get_contents($global_apiserver . '/public/elearning/validar_tipo_curso/?ID_CURSO=' . $_REQUEST['ID_CURSO'] . '&ID_ALUMNO=' . $_SESSION["id_usuario"], false, $context);
	$es_completo = json_decode($es_completo);

	$quizzes_completo = ['1-8', '1-11', '2-9', '2-10', '3-10', '3-11', '4-7', '4-9', '5-8', '5-11', '6-7', '6-9', '7-8', '7-10'];

	if ($quizz && in_array($quizz, $quizzes_completo)) {
		if ($es_completo->data === false) {
			echo '<script>
                Swal.fire({
                    icon: "warning",
                    title: "El contenido al que intentas acceder es parte del curso completo, si quieres acceder a este contenido, por favor actualiza tu curso.",
                    html: `
                        <div class="text-center">
                            <h5><span class="badge badge-warning">UPGRADE REQUERIDO</span></h5>
                            <p><strong>Este contenido está disponible solo con el curso completo</strong></p>
                            <div class="alert alert-info">
                                <p>
                                    <i class="fas fa-info-circle"></i> 
                                    Actualmente tienes acceso a la versión teórica.<br>
                                    
                                </p>
                            </div>
                        </div>
                    `,
                    confirmButtonText: "Entendido",
                    confirmButtonColor: "#007bff",
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = "./start";
                    }
                });
            </script>';
			exit();
		}
	}

	if ($validarMail->validacion == 1) {
		$response = file_get_contents($global_apiserver . '/public/cursos/compra_repetida/?usuario=' . $validarMail->data[0]->ID . '&curso=' . $_REQUEST['ID_CURSO'], false, $context);
		$validarCompra = json_decode($response);
		if ($validarCompra->response != "success") {
			echo '<script> window.location = "./payment";</script>';
			exit();
		}
	}
}

?>
<script type="text/javascript">
	<?php
	echo "var articulo = '" . $articulo . "'; ";
	echo "var quizz = '" . $quizz . "'; ";
	echo "var id_clase = '" . $id_clase . "'; ";
	?>
</script>

<div id="vue-curso">

	<div class="rbt-lesson-area bg-color-white">
		<div class="rbt-lesson-content-wrapper">
			<button class="star-button" style="position: absolute; top: 100px; right: 20px;"
				@click="abrirModalProgreso">
				<svg viewBox="0 0 24 24" class="star-icon">
					<path d="M12 2l2.9 6.9L22 9.2l-5 4.9 1.2 7.1L12 18.3l-6.2 3.9L7 14.1 2 9.2l7.1-0.3L12 2z" />
				</svg>
			</button>
			<div id="lefttview" class="rbt-lesson-leftsidebar"
				style="overflow-y: auto;  max-height: 100vh; height: 100%;">
				<div class="rbt-course-feature-inner rbt-search-activation">
					<div style="background-color: #F89D35; color:white;">
						<a href="start" class="tittlecourse2"><i class="fa-solid fa-arrow-left"></i> Regresa a la página
							del curso</a>
					</div>
					<div class="lesson-search-wrapper" style="background-color: #F89D35;">
						<p class="tittlecourse1">{{info_curso.NOMBRE}}</p>
						<div class="progress1">
							<div class="progress-bar2" :style="{ width: progreso + '%' }">
								<span class="progress-bar-text" :class="{ 'progress-text-right': progreso > 90 }">{{ progreso }}%</span>
							</div>
						</div>
						<!-- <form action="#" class="rbt-search-style-1">
							<input class="rbt-search-active" type="text" placeholder="Search Lesson">
							<button class="search-btn disabled"><i class="feather-search"></i></button>
						</form> -->
					</div>
					<div class="tab d-none d-lg-block">
						<button class="tablinks" @click="openTab($event, 'Modulos')">Módulos</button>
						<!-- <button class="tablinks" @click="openTab($event, 'Estudiantes')">Estudiantes</button>
						<button class="tablinks" @click="openTab($event, 'Discusion')">Discusión</button> -->
					</div>
					<hr class="mt-5">
					<!-- Pantalla normal -->
					<div id="Modulos" class="tabcontent d-none d-lg-block">
						<div v-if="get_modulo_34()" class="mb-3">
							<div v-if="mostrar_modulo_34">
								<div v-if="get_modulo_34() && (get_modulo_34().NOMBRE !== 'Graduación' || progreso > 98 || progreso > '98')">
									<div class="rbt-accordion-style rbt-accordion-02 for-right-content accordion" style="overflow-y: auto; cursor: pointer;">
										<div class="accordion" id="accordionExampleb2">
											<div class="accordion-item card">
												<h2 class="accordion-header card-header" id="headingModulo34">
													<button class="accordion-button collapsed" type="button" style="cursor: default; pointer-events: none;">
														{{get_modulo_34().NOMBRE}}
													</button>
												</h2>
												<div id="collapseModulo34" class="accordion-collapse show" aria-labelledby="headingModulo34">
													<div class="accordion-body card-body">
														<ul class="rbt-course-main-content liststyle">
															<div class="d-flex align-items-center px-4 mb-3">
																<div class="insignia-wrapper flex-shrink-0">
																	<img :src="global_repo + '/public/' + get_modulo_34().INSIGNIAS[0].IMAGEN" alt="insignia" class="insignia-img">
																	<div v-if="!tiene_insignia(get_modulo_34().ID, 'teorico')" class="insignia-overlay">
																		<i class="fas fa-lock" aria-hidden="true"></i>
																	</div>
																</div>
																<div class="ms-2 me-auto display-7">{{get_modulo_34().INSIGNIAS[0].NOMBRE}}</div>
															</div>
															<hr class="mb-2">
															<li v-for="(clase, index) in clases_modulo_34_teoricas()" :key="'clase-modulo34-' + clase.ID" :class="{ 'curso-active-class': clase.ID === activeClassId }">
																<a v-if="clase.ID_BLOG != null && clase.TAREA == null" style="cursor: pointer;" class="tablinks2" @click="claseVista(clase)">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/lectura_web.png" alt=""><span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check ps-2" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
																<a v-if="clase.ID_QUIZZ != null" style="cursor: pointer;" class="tablinks2" @click="importQuizz(clase.ID_QUIZZ, clase.ID)">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png" alt="" v-if="clase.NOMBRE == 'Enseñar'">
																		<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png" alt="" v-if="clase.NOMBRE == 'Ser'">
																		<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png" alt="" v-if="clase.NOMBRE == 'Las caras de la tristeza'">
																		<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png" alt="" v-if="clase.NOMBRE == 'Liderar'">
																		<span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK"><i class="feather-check"></i></span>
																		<span class="rbt-cross" v-else-if="clase.RECHAZADA"><i class="feather-x"></i></span>
																		<span class="rbt-check unread ps-2" v-else><i class="feather-circle"></i></span>
																	</div>
																</a>
																<a v-if="clase.LINK != null" style="cursor: pointer;" class="tablinks2" @click="openTab2('Videosite'); cargarVideo(clase); claseVista(clase)">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_encuentos.png" alt=""> <span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
																<a v-if="clase.YOUTUBE != null" style="cursor: pointer;" class="tablinks2" @click="openTab2('Youtubesite'); cargarYoutube(clase); claseVista(clase);">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_youtube.png" alt=""><span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
																<a v-if="clase.DOCUMENTO != null && clase.LINK == null" style="cursor: pointer;" class="tablinks2" @click="openTab2('Filesite'); cargarDocumento(clase); claseVista(clase)">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/lecturas_pdf.png" alt=""><span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
																<a v-if="clase.ID_BLOG != null && clase.TAREA != null" style="cursor: pointer;" class="tablinks2" @click="openTab2('Homeworksite')">
																	<div class="course-content-left">
																		<i style="font-size: 1.9rem; width: 25px; height: 25px; justify-content: center; margin-right: 10px;" class="fa-solid fa-file-arrow-up  mr-5"></i><span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
															</li>
														</ul>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="mb-3">
							<button class="btn-tipo-curso btn-ser" @click="toggle_teorico()">
								<span class="logo-wrapper" style="margin-right: 10px;">
									<img src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png" alt="Ser">
								</span>
								Ser
							</button>
						</div>
						<div v-if="mostrar_teorico">
							<div v-for="(modulo, index) in modulos" :key="'teorico-d-' + modulo.ID"
								v-if="(modulo.NOMBRE !== 'Graduación' || progreso > 98 || progreso > '98') && modulo.ID != 215">
							<div class="rbt-accordion-style rbt-accordion-02 for-right-content accordion"
								style="overflow-y: auto; cursor: pointer;">
								<div class="accordion" id="accordionExampleb2">
									<div class="accordion-item card">
										<h2 class="accordion-header card-header" id="headingTwo4">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
												aria-expanded="false" :data-bs-target="'#collapseTwo4-' + index"
												:aria-controls="'collapseTwo4-' + index">
												{{index}}.{{modulo.NOMBRE}}
											</button>
										</h2>
										<div :id="'collapseTwo4-' + index" class="accordion-collapse collapse"
											aria-labelledby="headingTwo4">
											<div class="accordion-body card-body">
												<ul class="rbt-course-main-content liststyle">
													<div class="d-flex align-items-center px-4 mb-3">
														<div class="insignia-wrapper flex-shrink-0">
															<img :src="global_repo + '/public/' + modulo.INSIGNIAS[0].IMAGEN"
																alt="insignia" class="insignia-img">
															<div v-if="!tiene_insignia(modulo.ID, 'teorico')"
																class="insignia-overlay">
																<i class="fas fa-lock" aria-hidden="true"></i>
															</div>
														</div>
														<div class="ms-2 me-auto display-7">{{
															modulo.INSIGNIAS[0].NOMBRE }}</div>
													</div>
													<hr class="mb-2">
													<li v-for="(clase, index) in modulo.CLASES.filter(clase => !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico')"
														:key="'clase-teorico-m-' + clase.ID"
														:class="{ 'curso-active-class': clase.ID === activeClassId }">
														<a v-if="clase.ID_BLOG != null && clase.TAREA == null"
															style="cursor: pointer;" class="tablinks2"
															@click="claseVista(clase)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/lectura_web.png"
																	alt=""><span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check ps-2" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="clase.ID_QUIZZ != null" style="cursor: pointer;"
															class="tablinks2"
															@click="importQuizz(clase.ID_QUIZZ, clase.ID)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png"
																	alt="" v-if="clase.NOMBRE == 'Enseñar'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png"
																	alt="" v-if="clase.NOMBRE == 'Ser'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png"
																	alt=""
																	v-if="clase.NOMBRE == 'Las caras de la tristeza'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png"
																	alt="" v-if="clase.NOMBRE == 'Liderar'">
																<span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-check" v-if="clase.CHECK"><i
																		class="feather-check"></i></span>
																<span class="rbt-cross" v-else-if="clase.RECHAZADA"><i
																		class="feather-x"></i></span>
																<span class="rbt-check unread ps-2" v-else><i
																		class="feather-circle"></i></span>
															</div>
														</a>
														<a v-if="clase.LINK != null" style="cursor: pointer;"
															class="tablinks2"
															@click="openTab2('Videosite'); cargarVideo(clase); claseVista(clase)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_encuentos.png"
																	alt=""> <span class="text">{{clase.NOMBRE}}
																</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="clase.YOUTUBE != null" style="cursor: pointer;"
															class="tablinks2"
															@click="openTab2('Youtubesite'); cargarYoutube(clase); claseVista(clase);">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_youtube.png"
																	alt=""><span class="text">{{clase.NOMBRE}}
																</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="clase.DOCUMENTO != null && clase.LINK == null"
															style="cursor: pointer;" class="tablinks2"
															@click="openTab2('Filesite'); cargarDocumento(clase); claseVista(clase)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/lecturas_pdf.png"
																	alt=""><span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="clase.ID_BLOG != null && clase.TAREA != null"
															style="cursor: pointer;" class="tablinks2"
															@click="openTab2('Homeworksite')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px; height: 25px; justify-content: center; margin-right: 10px;"
																	class="fa-solid fa-file-arrow-up  mr-5"></i><span
																	class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
													</li>

													<!-- Graduación -->
													<li
														v-if="modulo.NOMBRE === 'Graduación' && modulo.CLASES.some(clase => clase.CHECK)">
														<a style="cursor: pointer;" class="tablinks2"
															@click="importArticle('8-1')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px"
																	class="fa-solid fa-medal"></i>
																<span class="text">¡Obtén tu certificado PROED!</span>
															</div>
															<div class="course-content-right">
																<span class="rbt-check"><i
																		class="feather-check"></i></span>
															</div>
														</a>
													</li>
													<li
														v-if="modulo.NOMBRE === 'Graduación' && modulo.CLASES.some(clase => clase.CHECK)">
														<a style="cursor: pointer;" class="tablinks2"
															@click="importArticle('8-2')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px"
																	class="fa-solid fa-medal"></i>
																<span class="text">¡Obtén tu certificado!</span>
															</div>
															<div class="course-content-right">
																<span class="rbt-check"><i
																		class="feather-check"></i></span>
															</div>
														</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						</div>
						<div class="mb-3">
							<button class="btn-tipo-curso btn-ensenar-liderar" @click="toggle_completo()">
								<span class="logo-wrapper" style="margin-right: 5px;">
									<img src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png" alt="Enseñar">
								</span>
								Enseñar/
								<span class="logo-wrapper" style="margin-left: 5px; margin-right: 5px;">
									<img src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png" alt="Liderar">
								</span>
								Liderar
							</button>
						</div>
						<div v-if="mostrar_completo">
							<div v-if="ready">
								<div v-if="!pago_completo" v-cloak class="text-center mt-3 mb-3">
									<button class="btn-video curso-btn-video" @click="mostrarModal = true">
										Desbloquear todo el material por MXN ${{precio_mejora}}
									</button>
								</div>
							</div>
							<div v-for="(modulo, index) in modulos" :key="'completo-d-' + modulo.ID"
								v-if="modulo.NOMBRE !== 'Graduación' || progreso > 98 || progreso > '98'">
							<div class="rbt-accordion-style rbt-accordion-02 for-right-content accordion"
								style="overflow-y: auto; cursor: pointer;">
								<div class="accordion" id="accordionExampleb2">
									<div class="accordion-item card">
										<h2 class="accordion-header card-header" id="headingTwo4">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
												aria-expanded="false" :data-bs-target="'#collapseTwo4-' + index"
												:aria-controls="'collapseTwo4-' + index">
												{{index}}.{{modulo.NOMBRE}}
											</button>
										</h2>
										<div :id="'collapseTwo4-' + index" class="accordion-collapse collapse"
											aria-labelledby="headingTwo4">
											<div class="accordion-body card-body">
												<ul class="rbt-course-main-content liststyle">
													<div class="d-flex align-items-center px-4 mb-3">
														<div class="insignia-wrapper flex-shrink-0">
															<img :src="global_repo + '/public/' + modulo.INSIGNIAS[modulo.INSIGNIAS.length - 1].IMAGEN"
																alt="insignia" class="insignia-img">
															<div v-if="!tiene_insignia(modulo.ID, 'completo')"
																class="insignia-overlay">
																<i class="fas fa-lock" aria-hidden="true"></i>
															</div>
														</div>
														<div class="ms-2 me-auto display-7">{{
															modulo.INSIGNIAS[modulo.INSIGNIAS.length - 1].NOMBRE }}</div>
													</div>
													<li v-for="(clase, index) in modulo.CLASES.filter(clase => clase.TIPO_CURSO === 'completo')"
														:key="'clase-completo-d-' + clase.ID"
														:class="{ 'curso-active-class': clase.ID === activeClassId }">


														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'lectura' : clase.ID_BLOG != null && clase.TAREA == null"
															style="cursor: pointer;" class="tablinks2"
															@click="() => !pago_completo ? abrir_modal() : claseVista(clase)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/lectura_web.png"
																	alt=""><span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>

																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'quiz' : clase.ID_QUIZZ != null"
															style="cursor: pointer;" class="tablinks2"
															@click="() => !pago_completo ? abrir_modal() : importQuizz(clase.ID_QUIZZ, clase.ID)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png"
																	alt="" v-if="clase.NOMBRE == 'Enseñar'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png"
																	alt="" v-if="clase.NOMBRE == 'Ser'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png"
																	alt=""
																	v-if="clase.NOMBRE == 'Las caras de la tristeza'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png"
																	alt="" v-if="clase.NOMBRE == 'Liderar'">
																<span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>
																<span class="rbt-check" v-else-if="clase.CHECK"><i
																		class="feather-check"></i></span>
																<span class="rbt-cross" v-else-if="clase.RECHAZADA"><i
																		class="feather-x"></i></span>
																<span class="rbt-check unread ps-2" v-else><i
																		class="feather-circle"></i></span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'video_encuentos' : clase.LINK != null"
															style="cursor: pointer;" class="tablinks2" @click="() => {if (!pago_completo) { abrir_modal() }
															else { openTab2('Videosite'); cargarVideo(clase); claseVista(clase)}}">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_encuentos.png"
																	alt=""> <span class="text">{{clase.NOMBRE}}
																</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>

																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'video_youtube' : clase.YOUTUBE != null"
															style="cursor: pointer;" class="tablinks2" @click="() => {if (!pago_completo) { abrir_modal() }
															else { openTab2('Youtubesite'); cargarYoutube(clase); claseVista(clase);}}">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_youtube.png"
																	alt=""><span class="text">{{clase.NOMBRE}}
																</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>

																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'documento' : clase.DOCUMENTO != null && clase.LINK == null"
															style="cursor: pointer;" class="tablinks2" @click="() => {if (!pago_completo) { abrir_modal() }
															else { openTab2('Filesite'); cargarDocumento(clase); claseVista(clase)}}">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/lecturas_pdf.png"
																	alt=""><span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>

																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'tarea' : clase.ID_BLOG != null && clase.TAREA != null"
															style="cursor: pointer;" class="tablinks2" @click="() => {if (!pago_completo) { abrir_modal() }
															else { openTab2('Homeworksite')}}">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px; height: 25px; justify-content: center; margin-right: 10px;"
																	class="fa-solid fa-file-arrow-up  mr-5"></i><span
																	class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>

																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
													</li>

													<!-- Graduación -->
													<li
														v-if="modulo.NOMBRE === 'Graduación' && modulo.CLASES.some(clase => clase.CHECK)">
														<a style="cursor: pointer;" class="tablinks2"
															@click="importArticle('8-1')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px"
																	class="fa-solid fa-medal"></i>
																<span class="text">¡Obtén tu certificado PROED!</span>
															</div>
															<div class="course-content-right">
																<span class="rbt-check"><i
																		class="feather-check"></i></span>
															</div>
														</a>
													</li>
													<li
														v-if="modulo.NOMBRE === 'Graduación' && modulo.CLASES.some(clase => clase.CHECK)">
														<a style="cursor: pointer;" class="tablinks2"
															@click="importArticle('8-2')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px"
																	class="fa-solid fa-medal"></i>
																<span class="text">¡Obtén tu certificado!</span>
															</div>
															<div class="course-content-right">
																<span class="rbt-check"><i
																		class="feather-check"></i></span>
															</div>
														</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						</div>
					</div>
					<!-- pantalla pequeña -->
					<div class="btn-container curso-btn-container d-block d-lg-none">
						<button class="btn-toggle curso-btn-toggle" @click="toggleDiv">Ver Módulos y Clases</button>
					</div>
					<!-- Inicia vista movil contenido de los módulos --> <!-- DE AQUI EMPIEZA LA VERSION MOVIL -->
					<div id="vmovil" class="container-fluid curso-vmovil" style="display: none;">
						<div v-if="get_modulo_34()" class="mb-3">
							<div v-if="mostrar_modulo_34">
								<div v-if="get_modulo_34() && (get_modulo_34().NOMBRE !== 'Graduación' || progreso > 98 || progreso > '98')">
									<div class="rbt-accordion-style rbt-accordion-02 for-right-content accordion" style="overflow-y: auto; cursor: pointer;">
										<div class="accordion" id="accordionExampleb2">
											<div class="accordion-item card">
												<h2 class="accordion-header card-header" id="headingModulo34Movil">
													<button class="accordion-button collapsed" type="button" style="cursor: default; pointer-events: none;">
														{{get_modulo_34().NOMBRE}}
													</button>
												</h2>
												<div id="collapseModulo34Movil" class="accordion-collapse show" aria-labelledby="headingModulo34Movil">
													<div class="accordion-body card-body">
														<ul class="rbt-course-main-content liststyle">
															<div class="d-flex align-items-center px-4 mb-3">
																<div class="insignia-wrapper flex-shrink-0">
																	<img :src="global_repo + '/public/' + get_modulo_34().INSIGNIAS[0].IMAGEN" alt="insignia" class="insignia-img">
																	<div v-if="!tiene_insignia(get_modulo_34().ID, 'teorico')" class="insignia-overlay">
																		<i class="fas fa-lock" aria-hidden="true"></i>
																	</div>
																</div>
																<div class="ms-2 me-auto display-7">{{get_modulo_34().INSIGNIAS[0].NOMBRE}}</div>
															</div>
															<hr class="mb-2">
															<li v-for="(clase, index) in clases_modulo_34_teoricas()" :key="'clase-modulo34-movil-' + clase.ID" :class="{ 'curso-active-class': clase.ID === activeClassId }">
																<a v-if="clase.ID_BLOG != null && clase.TAREA == null" style="cursor: pointer;" class="tablinks2" @click="claseVista(clase)">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/lectura_web.png" alt=""><span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check ps-2" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
																<a v-if="clase.ID_QUIZZ != null" style="cursor: pointer;" class="tablinks2" @click="importQuizz(clase.ID_QUIZZ, clase.ID)">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png" alt="" v-if="clase.NOMBRE == 'Enseñar'">
																		<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png" alt="" v-if="clase.NOMBRE == 'Ser'">
																		<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png" alt="" v-if="clase.NOMBRE == 'Las caras de la tristeza'">
																		<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png" alt="" v-if="clase.NOMBRE == 'Liderar'">
																		<span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK"><i class="feather-check"></i></span>
																		<span class="rbt-cross" v-else-if="clase.RECHAZADA"><i class="feather-x"></i></span>
																		<span class="rbt-check unread ps-2" v-else><i class="feather-circle"></i></span>
																	</div>
																</a>
																<a v-if="clase.LINK != null" style="cursor: pointer;" class="tablinks2" @click="openTab2('Videosite'); cargarVideo(clase); claseVista(clase)">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_encuentos.png" alt=""> <span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
																<a v-if="clase.YOUTUBE != null" style="cursor: pointer;" class="tablinks2" @click="openTab2('Youtubesite'); cargarYoutube(clase); claseVista(clase);">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_youtube.png" alt=""><span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
																<a v-if="clase.DOCUMENTO != null && clase.LINK == null" style="cursor: pointer;" class="tablinks2" @click="openTab2('Filesite'); cargarDocumento(clase); claseVista(clase)">
																	<div class="course-content-left">
																		<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;" src="<?= $ref_rel; ?>assets/images/iconos_clases/lecturas_pdf.png" alt=""><span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
																<a v-if="clase.ID_BLOG != null && clase.TAREA != null" style="cursor: pointer;" class="tablinks2" @click="openTab2('Homeworksite')">
																	<div class="course-content-left">
																		<i style="font-size: 1.9rem; width: 25px; height: 25px; justify-content: center; margin-right: 10px;" class="fa-solid fa-file-arrow-up  mr-5"></i><span class="text">{{clase.NOMBRE}}</span>
																	</div>
																	<div class="ms-auto" v-if="!clase.CHECK" style="color: green;">+{{clase.PUNTOS}} </div>
																	<div class="course-content-right">
																		<span class="rbt-check" v-if="clase.CHECK">
																			<i class="feather-check"></i>
																		</span>
																		<span class="rbt-check unread ps-2" v-else>
																			<i class="feather-circle"></i>
																		</span>
																	</div>
																</a>
															</li>
														</ul>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="mb-3">
							<button class="btn-tipo-curso btn-ser" @click="toggle_teorico()">
								<span class="logo-wrapper" style="margin-right: 10px;">
									<img src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png" alt="Ser">
								</span>
								Ser
							</button>
						</div>
						<div v-if="mostrar_teorico">
							<div v-for="(modulo, index) in modulos" :key="'teorico-m-' + modulo.ID"
								v-if="(modulo.NOMBRE !== 'Graduación' || progreso > 98 || progreso > '98') && modulo.ID != 215">
							<div class="rbt-accordion-style rbt-accordion-02 for-right-content accordion"
								style="overflow-y: auto; cursor: pointer;">
								<div class="accordion" id="accordionExampleb2">
									<div class="accordion-item card">
										<h2 class="accordion-header card-header" id="headingTwo4">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
												aria-expanded="false" :data-bs-target="'#collapseTwo4-' + index"
												:aria-controls="'collapseTwo4-' + index">
												{{index}}.{{modulo.NOMBRE}}
											</button>
										</h2>
										<div :id="'collapseTwo4-' + index" class="accordion-collapse collapse"
											aria-labelledby="headingTwo4">
											<div class="accordion-body card-body">
												<ul class="rbt-course-main-content liststyle">
													<div class="d-flex align-items-center px-4 mb-3">
														<div class="insignia-wrapper flex-shrink-0">
															<img :src="global_repo + '/public/' + modulo.INSIGNIAS[0].IMAGEN"
																alt="insignia" class="insignia-img">
															<div v-if="!tiene_insignia(modulo.ID, 'teorico')"
																class="insignia-overlay">
																<i class="fas fa-lock" aria-hidden="true"></i>
															</div>
														</div>
														<div class="ms-2 me-auto display-7">
															{{modulo.INSIGNIAS[0].NOMBRE}}</div>
													</div>
													<hr class="mb-2">
													<li v-for="(clase, index) in modulo.CLASES.filter(clase => !clase.TIPO_CURSO || clase.TIPO_CURSO === 'teorico')"
														:class="{ 'curso-active-class': clase.ID === activeClassId }"
														:key="'clase-teorico-m-' + clase.ID"
														:class="{ 'curso-active-class': clase.ID === activeClassId }">

														<a v-if="clase.ID_BLOG != null && clase.TAREA == null"
															style="cursor: pointer;" class="tablinks2"
															@click="claseVista(clase);">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/lectura_web.png"
																	alt=""><span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="clase.ID_QUIZZ != null" style="cursor: pointer;"
															class="tablinks2"
															@click="importQuizz(clase.ID_QUIZZ, clase.ID)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png"
																	alt="" v-if="clase.NOMBRE == 'Enseñar'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png"
																	alt="" v-if="clase.NOMBRE == 'Ser'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png"
																	alt=""
																	v-if="clase.NOMBRE == 'Las caras de la tristeza'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png"
																	alt="" v-if="clase.NOMBRE == 'Liderar'">
																<span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-check" v-if="clase.CHECK"><i
																		class="feather-check"></i></span>
																<span class="rbt-cross" v-else-if="clase.RECHAZADA"><i
																		class="feather-x"></i></span>
																<span class="rbt-check unread ps-2" v-else><i
																		class="feather-circle"></i></span>
															</div>
														</a>
														<a v-if="clase.LINK != null" style="cursor: pointer;"
															class="tablinks2"
															@click="openTab2('Videosite'); cargarVideo(clase); claseVista(clase)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_encuentos.png"
																	alt=""> <span class="text">{{clase.NOMBRE}}
																</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="clase.YOUTUBE != null" style="cursor: pointer;"
															class="tablinks2"
															@click="openTab2('Youtubesite'); cargarYoutube(clase); claseVista(clase);">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_youtube.png"
																	alt=""><span class="text">{{clase.NOMBRE}}
																</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="clase.DOCUMENTO != null && clase.LINK == null"
															style="cursor: pointer;" class="tablinks2"
															@click="openTab2('Filesite'); cargarDocumento(clase); claseVista(clase)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/lecturas_pdf.png"
																	alt=""><span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="clase.ID_BLOG != null && clase.TAREA != null"
															style="cursor: pointer;" class="tablinks2"
															@click="openTab2('Homeworksite');">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px; height: 25px; justify-content: center; margin-right: 10px;"
																	class="fa-solid fa-file-arrow-up  mr-5"></i><span
																	class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<!-- Si la clase ya fue vista -->
																<span class="rbt-check" v-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>

																<!-- Si no ha sido vista -->
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
													</li>

													<!-- Graduación -->
													<li
														v-if="modulo.NOMBRE === 'Graduación' && modulo.CLASES.some(clase => clase.CHECK)">
														<a style="cursor: pointer;" class="tablinks2"
															@click="importArticle('8-1')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px"
																	class="fa-solid fa-medal"></i>
																<span class="text">¡Obtén tu certificado PROED!</span>
															</div>
															<div class="course-content-right">
																<span class="rbt-check"><i
																		class="feather-check"></i></span>
															</div>
														</a>
													</li>
													<li
														v-if="modulo.NOMBRE === 'Graduación' && modulo.CLASES.some(clase => clase.CHECK)">
														<a style="cursor: pointer;" class="tablinks2"
															@click="importArticle('8-2')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px"
																	class="fa-solid fa-medal"></i>
																<span class="text">¡Obtén tu certificado!</span>
															</div>
															<div class="course-content-right">
																<span class="rbt-check"><i
																		class="feather-check"></i></span>
															</div>
														</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						</div>
						<div class="mb-3">
							<button class="btn-tipo-curso btn-ensenar-liderar" @click="toggle_completo()">
								<span class="logo-wrapper" style="margin-right: 5px;">
									<img src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png" alt="Enseñar">
								</span>
								Enseñar/
								<span class="logo-wrapper" style="margin-left: 5px; margin-right: 5px;">
									<img src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png" alt="Liderar">
								</span>
								Liderar
							</button>
						</div>
						<div v-if="mostrar_completo">
							<div v-if="ready">
								<div v-if="!pago_completo" v-cloak class="text-center mt-3 mb-3 px-3">
									<button class="btn-video curso-btn-video" @click="mostrarModal = true">
										Desbloquear todo el material por MXN ${{precio_mejora}}
									</button>
								</div>
							</div>
							<div v-for="(modulo, index) in modulos" :key="'completo-m-' + modulo.ID"
								v-if="modulo.NOMBRE !== 'Graduación' || progreso > 98 || progreso > '98'">
							<div class="rbt-accordion-style rbt-accordion-02 for-right-content accordion"
								style="overflow-y: auto; cursor: pointer;">
								<div class="accordion" id="accordionExampleb2">
									<div class="accordion-item card">
										<h2 class="accordion-header card-header" id="headingTwo4">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
												aria-expanded="false" :data-bs-target="'#collapseTwo4-completo-m-' + index"
												:aria-controls="'collapseTwo4-completo-m-' + index">
												{{index}}.{{modulo.NOMBRE}}
											</button>
										</h2>
										<div :id="'collapseTwo4-completo-m-' + index" class="accordion-collapse collapse"
											aria-labelledby="headingTwo4">
											<div class="accordion-body card-body">
												<ul class="rbt-course-main-content liststyle">
													<div class="d-flex align-items-center px-4 mb-3">
														<div class="insignia-wrapper flex-shrink-0">
															<img :src="global_repo + '/public/' + modulo.INSIGNIAS[modulo.INSIGNIAS.length - 1].IMAGEN"
																alt="insignia" class="insignia-img">
															<div v-if="!tiene_insignia(modulo.ID, 'completo')"
																class="insignia-overlay">
																<i class="fas fa-lock" aria-hidden="true"></i>
															</div>
														</div>
														<div class="ms-2 me-auto display-7">{{modulo.INSIGNIAS[modulo.INSIGNIAS.length - 1].NOMBRE}}</div>
													</div>
													<li v-for="(clase, index) in modulo.CLASES.filter(clase => clase.TIPO_CURSO === 'completo')"
														:key="'clase-completo-m-' + clase.ID"
														:class="{ 'curso-active-class': clase.ID === activeClassId }">

														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'lectura' : clase.ID_BLOG != null && clase.TAREA == null"
															style="cursor: pointer;" class="tablinks2"
															@click="() => !pago_completo ? abrir_modal() : claseVista(clase)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/lectura_web.png"
																	alt=""><span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'quiz' : clase.ID_QUIZZ != null"
															style="cursor: pointer;" class="tablinks2"
															@click="() => !pago_completo ? abrir_modal() : importQuizz(clase.ID_QUIZZ, clase.ID)">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png"
																	alt="" v-if="clase.NOMBRE == 'Enseñar'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png"
																	alt="" v-if="clase.NOMBRE == 'Ser'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png"
																	alt=""
																	v-if="clase.NOMBRE == 'Las caras de la tristeza'">
																<img style="font-size: 1.9rem; width: 20px;  margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png"
																	alt="" v-if="clase.NOMBRE == 'Liderar'">
																<span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>
																<span class="rbt-check" v-else-if="clase.CHECK"><i
																		class="feather-check"></i></span>
																<span class="rbt-cross" v-else-if="clase.RECHAZADA"><i
																		class="feather-x"></i></span>
																<span class="rbt-check unread ps-2" v-else><i
																		class="feather-circle"></i></span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'video_encuentos' : clase.LINK != null"
															style="cursor: pointer;" class="tablinks2" @click="() => {if (!pago_completo) { abrir_modal() }
															else { openTab2('Videosite'); cargarVideo(clase); claseVista(clase)}}">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_encuentos.png"
																	alt=""> <span class="text">{{clase.NOMBRE}}
																</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'video_youtube' : clase.YOUTUBE != null"
															style="cursor: pointer;" class="tablinks2" @click="() => {if (!pago_completo) { abrir_modal() }
															else { openTab2('Youtubesite'); cargarYoutube(clase); claseVista(clase);}}">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/videos_youtube.png"
																	alt=""><span class="text">{{clase.NOMBRE}}
																</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'documento' : clase.DOCUMENTO != null && clase.LINK == null"
															style="cursor: pointer;" class="tablinks2" @click="() => {if (!pago_completo) { abrir_modal() }
															else { openTab2('Filesite'); cargarDocumento(clase); claseVista(clase)}}">
															<div class="course-content-left">
																<img style="font-size: 1.9rem; width: 20px; margin-right: 10px;"
																	src="<?= $ref_rel; ?>assets/images/iconos_clases/lecturas_pdf.png"
																	alt=""><span class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
														<a v-if="!pago_completo ? clase.TIPO_ICONO == 'tarea' : clase.ID_BLOG != null && clase.TAREA != null"
															style="cursor: pointer;" class="tablinks2" @click="() => {if (!pago_completo) { abrir_modal() }
															else { openTab2('Homeworksite')}}">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px; height: 25px; justify-content: center; margin-right: 10px;"
																	class="fa-solid fa-file-arrow-up  mr-5"></i><span
																	class="text">{{clase.NOMBRE}}</span>
															</div>
															<div class="ms-auto" v-if="!clase.CHECK"
																style="color: green;">+{{clase.PUNTOS}} </div>
															<div class="course-content-right">
																<span class="rbt-lock ps-2" v-if="!pago_completo">
																	<i class="fa-solid fa-lock"></i>
																</span>
																<span class="rbt-check" v-else-if="clase.CHECK">
																	<i class="feather-check"></i>
																</span>
																<span class="rbt-check unread ps-2" v-else>
																	<i class="feather-circle"></i>
																</span>
															</div>
														</a>
													</li>

													<!-- Graduación -->
													<li
														v-if="modulo.NOMBRE === 'Graduación' && modulo.CLASES.some(clase => clase.CHECK)">
														<a style="cursor: pointer;" class="tablinks2"
															@click="importArticle('8-1')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px"
																	class="fa-solid fa-medal"></i>
																<span class="text">¡Obtén tu certificado PROED!</span>
															</div>
															<div class="course-content-right">
																<span class="rbt-check"><i
																		class="feather-check"></i></span>
															</div>
														</a>
													</li>
													<li
														v-if="modulo.NOMBRE === 'Graduación' && modulo.CLASES.some(clase => clase.CHECK)">
														<a style="cursor: pointer;" class="tablinks2"
															@click="importArticle('8-2')">
															<div class="course-content-left">
																<i style="font-size: 1.9rem; width: 25px"
																	class="fa-solid fa-medal"></i>
																<span class="text">¡Obtén tu certificado!</span>
															</div>
															<div class="course-content-right">
																<span class="rbt-check"><i
																		class="feather-check"></i></span>
															</div>
														</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						</div>
					</div>
					<div id="Estudiantes" class="tabcontent">
						<p>En proceso...</p>
					</div>
					<div id="Discusion" class="tabcontent">
						<p>En proceso...</p>
					</div>
				</div>
			</div>
			<div id="Readsite" class="tabcontent2">
				<div id="rightview" class="rbt-lesson-rightsidebar" style="overflow: hidden;">
                    <div v-cloak v-if="mostrar_checkbox_visto" class="contador-puntos-container" v-cloak>
                        <label class="d-flex align-items-center mb-0 contador-puntos-label">
                            <input type="checkbox" class="form-check-input me-2 contador-puntos-checkbox" :checked="clase_vista_checkbox" :disabled="clase_vista_checkbox || marcando_visto" @change="confirmar_clase_vista">
                            <div class="contador-puntos-label-content">
                                <span class="contador-puntos-label-text">Marcar como leído</span>
                                <small class="contador-puntos-label-small">Haz clic para registrar la lectura y recibir puntos/insignias</small>
                            </div>
                        </label>
                        <button class="contador-puntos-btn-premium" @click="confirmar_clase_vista" :disabled="clase_vista_checkbox || marcando_visto">
                            <span class="contador-puntos-btn-content">
                                <i class="fas fa-check-circle contador-puntos-btn-icon"></i>
                                <span class="contador-puntos-btn-text">Marcar como leído</span>
                            </span>
                            <span class="contador-puntos-btn-shimmer"></span>
                        </button>
                    </div>
                    <div v-else-if="tiempo_restante && tiempo_restante > 0" class="contador-puntos-container compacto" v-cloak>
                        <div class="contador-tiempo-badge">
                            <span class="contador-tiempo-text">{{formatear_tiempo(tiempo_restante)}}</span>
                        </div>
                        <div class="contador-tiempo-info">
                            <i class="fas fa-clock contador-tiempo-icon"></i>
                            <span class="contador-tiempo-label">Tiempo restante para obtener puntos</span>
                        </div>
                    </div>
					<?php
					if ($articulo) {
						require_once("articles/" . $articulo . ".php");
					}
					?>
					<div class="bg-color-extra2 ptb--15 overflow-hidden" style="max-height: 45px;">
						<div class="rbt-button-group">
							<div class="col-6 d-flex justify-content-end">
								<a class="rbt-btn icon-hover-left btn-md text-end" @click="navigateClass('prev')">
									<span class="btn-icon"><i class="feather-arrow-left"></i></span>
									<span class="btn-text">Anterior</span>
								</a>
							</div>
							<div class="col-6 d-flex justify-content-start">
								<a class="rbt-btn btn-md" @click="navigateClass('next')"
									v-if="!esUltimaClaseTeorica || pago_completo">
									<span class="btn-text">Siguiente</span>
									<span class="btn-icon"><i class="feather-arrow-right"></i></span>
								</a>
								<span v-else class="btn-text text-left">Actualiza tu curso para continuar.</span>
							</div>

						</div>
					</div>
				</div>
			</div>
			<div id="Quizzsite" class="tabcontent2 w-100">
				<div class="rbt-lesson-rightsidebar h-100" style="overflow-y: auto;">
					<?php
					if ($quizz) {
						require_once("quizzes/" . $quizz . ".php");
						?>
						<div class="bg-color-extra2 ptb--15 overflow-hidden" style="margin-top: 20px; max-height: 45px;">
							<div class="rbt-button-group">
								<!-- Botón de "Anterior" -->
								<div class="col-6 d-flex justify-content-end">
									<a class="rbt-btn icon-hover-left btn-md text-end" @click="navigateClass('prev')">
										<span class="btn-icon"><i class="feather-arrow-left"></i></span>
										<span class="btn-text">Anterior</span>
									</a>
								</div>
								<div class="col-6 d-flex justify-content-start">
									<button class="rbt-btn btn-md" @click="navigateClass('next')"
										v-if="progreso >= 98 && '<?php echo $quizz; ?>' === '7-10' || '<?php echo $quizz; ?>' != '7-10' ">
										<span class="btn-text">Siguiente</span>
										<span class="btn-icon"><i class="feather-arrow-right"></i></span>
									</button>
									<span v-else-if="'<?php echo $quizz; ?>' === '7-10' && progreso < 98"
										class="btn-text text-left">Finaliza los módulos restantes.</span>
								</div>
							</div>
						</div>
						<?php
					}
					?>
				</div>
			</div>
			<div id="Videosite" class="tabcontent2">
				<div id="rightview" class="rbt-lesson-rightsidebar lesson-video" style="overflow-y: auto;">
                    <div v-cloak v-if="mostrar_checkbox_visto" class="contador-puntos-container" v-cloak>
                        <label class="d-flex align-items-center mb-0 contador-puntos-label">
                            <input type="checkbox" class="form-check-input me-2 contador-puntos-checkbox" :checked="clase_vista_checkbox" :disabled="clase_vista_checkbox || marcando_visto" @change="confirmar_clase_vista">
                            <div class="contador-puntos-label-content">
                                <span class="contador-puntos-label-text">Marcar como leído</span>
                                <small class="contador-puntos-label-small">Haz clic para registrar la lectura y recibir puntos/insignias</small>
                            </div>
                        </label>
                        <button class="contador-puntos-btn-premium" @click="confirmar_clase_vista" :disabled="clase_vista_checkbox || marcando_visto">
                            <span class="contador-puntos-btn-content">
                                <i class="fas fa-check-circle contador-puntos-btn-icon"></i>
                                <span class="contador-puntos-btn-text">Marcar como leído</span>
                            </span>
                            <span class="contador-puntos-btn-shimmer"></span>
                        </button>
                    </div>
                    <div v-else-if="tiempo_restante && tiempo_restante > 0" class="contador-puntos-container compacto" v-cloak>
                        <div class="contador-tiempo-badge">
                            <span class="contador-tiempo-text">{{formatear_tiempo(tiempo_restante)}}</span>
                        </div>
                        <div class="contador-tiempo-info">
                            <i class="fas fa-clock contador-tiempo-icon"></i>
                            <span class="contador-tiempo-label">Tiempo restante para obtener puntos</span>
                        </div>
                    </div>
					<div class="inner2">
						<div id="videosite1">
							<video id="videosite1" :src="videoClase" controls autoplay loop playsinline
								controlsList="nodownload noremoteplayback" oncontextmenu="return false;"
								disablePictureInPicture style="width: 100%; height: 100%;">
								Tu navegador no soporta la reproducción de video.
							</video>
							<a v-if="documentoPDF" :href="documentoPDF" target="_blank" class="curso-clip-button">
								<i class="fas fa-file-download" style="color: #808080;"></i>
							</a>
						</div>
					</div>
					<div class="bg-color-extra2 ptb--15 overflow-hidden" style="margin-top: 20px; max-height: 45px;">
						<div class="rbt-button-group">
							<!-- Botón de "Anterior" -->
							<div class="col-6 d-flex justify-content-end">
								<a class="rbt-btn icon-hover-left btn-md text-end" @click="navigateClass('prev')">
									<span class="btn-icon"><i class="feather-arrow-left"></i></span>
									<span class="btn-text">Anterior</span>
								</a>

							</div>
							<div class="col-6 d-flex justify-content-start">
								<a class="rbt-btn btn-md" @click="navigateClass('next')"
									v-if="!esUltimaClaseTeorica || pago_completo">
									<span class="btn-text">Siguiente</span>
									<span class="btn-icon"><i class="feather-arrow-right"></i></span>
								</a>
								<span v-else class="btn-text text-left">Actualiza tu curso para continuar.</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="Youtubesite" class="tabcontent2">
				<div id="rightview" class="rbt-lesson-rightsidebar overflow-hidden lesson-video">
                    <div v-cloak v-if="mostrar_checkbox_visto" class="contador-puntos-container" v-cloak>
                        <label class="d-flex align-items-center mb-0 contador-puntos-label">
                            <input type="checkbox" class="form-check-input me-2 contador-puntos-checkbox" :checked="clase_vista_checkbox" :disabled="clase_vista_checkbox || marcando_visto" @change="confirmar_clase_vista">
                            <div class="contador-puntos-label-content">
                                <span class="contador-puntos-label-text">Marcar como leído</span>
                                <small class="contador-puntos-label-small">Haz clic para registrar la lectura y recibir puntos/insignias</small>
                            </div>
                        </label>
                        <button class="contador-puntos-btn-premium" @click="confirmar_clase_vista" :disabled="clase_vista_checkbox || marcando_visto">
                            <span class="contador-puntos-btn-content">
                                <i class="fas fa-check-circle contador-puntos-btn-icon"></i>
                                <span class="contador-puntos-btn-text">Marcar como leído</span>
                            </span>
                            <span class="contador-puntos-btn-shimmer"></span>
                        </button>
                    </div>
                    <div v-else-if="tiempo_restante && tiempo_restante > 0" class="contador-puntos-container compacto" v-cloak>
                        <div class="contador-tiempo-badge">
                            <span class="contador-tiempo-text">{{formatear_tiempo(tiempo_restante)}}</span>
                        </div>
                        <div class="contador-tiempo-info">
                            <i class="fas fa-clock contador-tiempo-icon"></i>
                            <span class="contador-tiempo-label">Tiempo restante para obtener puntos</span>
                        </div>
                    </div>
					<div class="inner">
						<div class="plyr__video-embed rbtplayer" id="videosite1">
							<iframe id="videosite1" style="max-height: 93vh; overflow-y: scroll;" :src="videoYoutube"
								allowfullscreen allow="autoplay"></iframe>
						</div>
					</div>
					<div class="bg-color-extra2 ptb--15 overflow-hidden" style="margin-top: 20px; max-height: 45px;">
						<div class="rbt-button-group">
							<!-- Botón de "Anterior" -->
							<div class="col-6 d-flex justify-content-end">
								<a class="rbt-btn icon-hover-left btn-md text-end" @click="navigateClass('prev')">
									<span class="btn-icon"><i class="feather-arrow-left"></i></span>
									<span class="btn-text">Anterior</span>
								</a>

							</div>
							<div class="col-6 d-flex justify-content-start">
								<a class="rbt-btn btn-md" @click="navigateClass('next')"
									v-if="!esUltimaClaseTeorica || pago_completo">
									<span class="btn-text">Siguiente</span>
									<span class="btn-icon"><i class="feather-arrow-right"></i></span>
								</a>
								<span v-else class="btn-text text-left">Actualiza tu curso para continuar.</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="Filesite" class="tabcontent2">
				<div id="rightview" class="rbt-lesson-rightsidebar overflow-hidden">
                    <div v-cloak v-if="mostrar_checkbox_visto" class="contador-puntos-container" v-cloak>
                        <label class="d-flex align-items-center mb-0 contador-puntos-label">
                            <input type="checkbox" class="form-check-input me-2 contador-puntos-checkbox" :checked="clase_vista_checkbox" :disabled="clase_vista_checkbox || marcando_visto" @change="confirmar_clase_vista">
                            <div class="contador-puntos-label-content">
                                <span class="contador-puntos-label-text">Marcar como leído</span>
                                <small class="contador-puntos-label-small">Haz clic para registrar la lectura y recibir puntos/insignias</small>
                            </div>
                        </label>
                        <button class="contador-puntos-btn-premium" @click="confirmar_clase_vista" :disabled="clase_vista_checkbox || marcando_visto">
                            <span class="contador-puntos-btn-content">
                                <i class="fas fa-check-circle contador-puntos-btn-icon"></i>
                                <span class="contador-puntos-btn-text">Marcar como leído</span>
                            </span>
                            <span class="contador-puntos-btn-shimmer"></span>
                        </button>
                    </div>
                    <div v-else-if="tiempo_restante && tiempo_restante > 0" class="contador-puntos-container compacto" v-cloak>
                        <div class="contador-tiempo-badge">
                            <span class="contador-tiempo-text">{{formatear_tiempo(tiempo_restante)}}</span>
                        </div>
                        <div class="contador-tiempo-info">
                            <i class="fas fa-clock contador-tiempo-icon"></i>
                            <span class="contador-tiempo-label">Tiempo restante para obtener puntos</span>
                        </div>
                    </div>
					<div class="inner" style="max-height: 93vh; overflow-y: scroll; position: relative;">
						<!-- Se carga el archivo PDF usando la URL proporcionada -->
						<iframe id="docupdf" :src="documentoPDF" frameborder="0"></iframe>
					</div>
                    <button v-if="documentoPDF" @click.prevent="descargarPDF" class="descarga-pdf-flotante" v-cloak>
                        <span class="descarga-pdf-flotante-content">
                            <i class="fas fa-file-pdf descarga-pdf-flotante-icon"></i>
                        </span>
                        <span class="descarga-pdf-flotante-tooltip">Descargar PDF</span>
                        <span class="descarga-pdf-flotante-shimmer"></span>
                    </button>
					<div class="bg-color-extra2 ptb--15 overflow-hidden" style="margin-top: 20px; max-height: 45px;">
						<div class="rbt-button-group">
							<!-- Botón de "Anterior" -->
							<div class="col-6 d-flex justify-content-end">
								<a class="rbt-btn icon-hover-left btn-md text-end" @click="navigateClass('prev')">
									<span class="btn-icon"><i class="feather-arrow-left"></i></span>
									<span class="btn-text">Anterior</span>
								</a>

							</div>
							<div class="col-6 d-flex justify-content-start">
								<a class="rbt-btn btn-md" @click="navigateClass('next')"
									v-if="!esUltimaClaseTeorica || pago_completo">
									<span class="btn-text">Siguiente</span>
									<span class="btn-icon"><i class="feather-arrow-right"></i></span>
								</a>
								<span v-else class="btn-text text-left">Actualiza tu curso para continuar.</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!--------- Modal de progrso ----------------->
	<div class="rbt-progress-parent">
		<svg class="rbt-back-circle svg-inner" width="100%" height="100%" viewBox="-1 -1 102 102">
			<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
		</svg>
	</div>
	<div class="rbt-progress-parent">
		<svg class="rbt-back-circle svg-inner" width="100%" height="100%" viewBox="-1 -1 102 102">
			<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
		</svg>
	</div>

	<div v-if="mostrarModalProgreso" class="modal-estrella" @click.self="cerrarModalProgreso" v-cloak>
		<div class="modal-contenido" ref="modalProgresoContent">
			<!-- Encabezado naranja -->
			<div class="modal-header">
				<button class="btn-cerrar-recompensa" @click="cerrarModalProgreso" type="button">✕</button>
				<div class="titulo-header">
					<div class="special-container">
						<svg viewBox="0 0 24 24" class="star-icon">
							<path d="M12 2l2.9 6.9L22 9.2l-5 4.9 1.2 7.1L12 18.3l-6.2 3.9L7 14.1 2 9.2l7.1-0.3L12 2z">
							</path>
						</svg>
					</div>
					<h2>Tu Progreso</h2>
					<p class="subtitulo">Puntos e Insignias</p>
				</div>
			</div>
			<!-- Puntos -->
			<div class="puntos" v-cloak>
				<h1>{{puntos_usuario}}</h1>
				<p>Puntos disponibles</p>
			</div>

			<!-- Insignias -->
			<div class="insignias" v-cloak>
				<div class="modal-body">
					<p style="text-align: justify; font-weight: bold; color: #0b0b0a;"> Insignias desbloqueadas:
						({{ total_insignias }}) </p>
					<div class="insignias-grid">
						<div class="insignia" v-for="(insignia, index) in insignias_usuario" :key="index">
							<img :src="global_repo + '/public/' + insignia.IMAGEN" 
								v-if="insignia.IMAGEN"
								:alt="insignia.NOMBRE"
								:title="insignia.NOMBRE">
						</div>
					</div>
				</div>
			</div>

			<!-- Botón perfil -->
			<button class="btn-perfil" @click="ir_a_perfil" v-cloak>
				<svg class="icono-perfil" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
					<path fill="white" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
				</svg>
				Ir a mi perfil
			</button>

			<!-- Botón tienda -->
			<button class="btn-tienda" @click="ir_a_tienda" v-cloak>
				<svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
					<path fill="white" d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 
			0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.8 14l.9-2h7.5c.8 0 
			1.6-.5 1.9-1.3l3.4-7.7H5.2l-.9-2H0v2h2l3.6 7.6-1.4 2.4C3.5 15.4 4.5 
			17 6 17h12v-2H6.4c-.1 0-.2-.1-.2-.2l.01-.1z" />
				</svg>
				Ir a la Tienda
			</button>

			<p class="mensaje-final" style="margin-bottom: 1rem;" v-cloak>¡Sigue aprendiendo para desbloquear más
				insignias!</p>
			<div class="scroll-indicator" ref="scrollIndicatorProgreso"></div>
		</div>
	</div>

	<!-- Modal para insignias -->
	<div id="modal-insignia" class="insignia-modal" :style="{ display: mostrarModalInsignia ? 'flex' : 'none' }"
		@click="cerrarModalInsignia">

		<div class="tienda-modal-content tienda-modal-certificado certificado-nuevo" @click.stop>

			<div class="certificado-top">
				<div class="particulas-container" ref="particulasContainerInsignia"></div>

				<div class="estrella-container">
					<div class="estrella-outer">
						<div class="estrella-inner" v-if="insigniaInfo && insigniaInfo.IMAGEN">
							<img :src="global_repo + '/public/' + insigniaInfo.IMAGEN" alt="Insignia"
								style="width: 100%; height: 100%; object-fit: contain; padding: 0; margin-bottom: 0;">
						</div>
						<div class="estrella-inner" v-else>
							<i class="fas fa-medal"></i>
						</div>
						<div class="onda onda-1"></div>
						<div class="onda onda-2"></div>
					</div>
				</div>

				<h3>¡Insignia desbloqueada!</h3>
			</div>

			<div class="recompensa-body">
				<div class="info-grid">
					<div class="info-block info-full-width">
						<div class="info-text">
							<span class="info-label">Insignia obtenida:</span>
							<span class="info-value" style="color: #77bd43;">{{ insigniaInfo ? insigniaInfo.NOMBRE :
								'Nueva insignia' }}</span>
						</div>
					</div>

					<div class="info-block info-full-width">
						<div class="info-text">
							<span class="info-label">Logro:</span>
							<span class="info-value">{{ insigniaInfo && insigniaInfo.DESCRIPCION ?
								insigniaInfo.DESCRIPCION : 'Completaste el módulo exitosamente' }}</span>
						</div>
					</div>
				</div>

				<div class="bonus-section">
					<i class="fas fa-info-circle"></i>
					<span class="texto-negro">Puedes ver todas tus insignias en tu perfil</span>
				</div>

				<button @click="cerrarModalInsignia" class="btn-aceptar">
					¡Increíble!
				</button>
			</div>
		</div>
	</div>

	<!-- Modal para puntos ganados -->
	<div id="modal-puntos" class="puntos-modal"
		:style="{ display: mostrarModalPuntos ? 'flex' : 'none' }" @click="cerrarModalPuntos">

		<div class="tienda-modal-content tienda-modal-certificado certificado-nuevo" @click.stop>
			<!-- Encabezado naranja con estrella -->
			<div class="certificado-top">
				<div class="particulas-container" ref="particulasContainerPuntos"></div>
				<div class="estrella-container">
					<div class="estrella-outer">
						<div class="estrella-inner">
							<i class="fas fa-star"></i>
						</div>
						<div class="onda onda-1"></div>
						<div class="onda onda-2"></div>
					</div>
				</div>
				<h3>¡Puntos ganados!</h3>
			</div>
			<!-- Cuerpo dinámico -->
			<div class="recompensa-body">
				<div class="modal-gamification-grid">
					<div class="mb-2 mb-md-0 h-100 d-flex">
						<div class="info-block flex-fill d-flex flex-column justify-content-center">
							<div class="info-icon"></div>
							<div class="info-text">
								<span class="info-label">Puntos obtenidos:</span>
								<span class="info-value">+{{ puntosGanados }} puntos</span>
							</div>
						</div>
					</div>
					<div class="h-100 d-flex">
						<div class="info-block flex-fill d-flex flex-column justify-content-center">
							<div class="info-icon"></div>
							<div class="info-text">
								<span class="info-label">Total acumulado:</span>
								<span class="info-value">{{ puntosTotales }} puntos</span>
							</div>
						</div>
					</div>
				</div>
				<div v-if="claseNombre || moduloNombre" class="info-grid mb-3">
					<div class="info-block info-full-width">
						<div class="info-text">
							<span class="info-label">Módulo:</span>
							<span class="info-value" style="color: #77bd43;">{{ moduloNombre
								}}</span>
						</div>
					</div>
					<div class="info-block info-full-width">
						<div class="info-text">
							<span class="info-label">Clase:</span>
							<span class="info-value">{{ claseNombre }}</span>
						</div>
					</div>
				</div>
				<div v-if="bonificacionAplicada" class="bonificacion-alerta bonus-section"
					style="margin-bottom: 1rem;">
					<i class="fas fa-gift"></i>
					<strong class="texto-negro">¡Bonificación aplicada!</strong><br>
					<br>
					<span class="puntos-animados">+{{ bonificacionAplicada.PUNTOS || bonusAplicado
						}} puntos</span>
				</div>
				<button @click="cerrarModalPuntos" class="btn-aceptar">
					¡Genial!
				</button>
			</div>
		</div>
	</div>

	<div id="modal-recompensa" class="recompensa-modal" :style="{ display: mostrarModalRecompensa ? 'flex' : 'none' }"
		@click="cerrarModalRecompensa">

		<div class="tienda-modal-content tienda-modal-certificado certificado-nuevo" @click.stop>
			<div class="certificado-top">
				<button class="btn-cerrar-recompensa" @click="cerrarModalRecompensa" type="button">✕</button>
				<button class="btn-info-bonificaciones" @click="toggleInfoBonificaciones" type="button" title="¿Qué son las bonificaciones?">
					<i class="fas fa-info-circle"></i>
				</button>
				<div class="particulas-container" ref="particulasContainerRecompensa"></div>
				<div class="estrella-container">
					<div class="estrella-outer">
						<div class="estrella-inner">
							<i class="fas fa-star"></i>
						</div>
						<div class="onda onda-1"></div>
						<div class="onda onda-2"></div>
					</div>
				</div>
				<h3>¡Bonificación{{ bonificaciones_activas.length > 1 ? 'es' : '' }} disponible{{
					bonificaciones_activas.length > 1 ? 's' : '' }}!</h3>
			</div>

			<div class="recompensa-body" ref="recompensaBody">
				<div class="scroll-indicator" ref="scrollIndicator"></div>
				<div v-if="mostrarInfoBonificaciones" class="info-bonificaciones-box">
					<div class="info-bonificaciones-header">
						<i class="fas fa-gift"></i>
						<h4>¿Qué son las bonificaciones?</h4>
					</div>
					<p class="info-bonificaciones-text">
						Las bonificaciones son oportunidades especiales para ganar puntos extra durante un tiempo limitado. Cuando una bonificación está activa, las actividades de cierta clase o módulo te dan puntos adicionales si las realizas dentro del período indicado.
					</p>
					<div class="info-bonificaciones-details">
						<div class="info-bonificaciones-item">
							<i class="fas fa-calendar-days"></i>
							<div class="info-bonificaciones-content">
								<strong>Período limitado:</strong>
								<span>Las bonificaciones tienen fechas de inicio y fin específicas.</span>
							</div>
						</div>
						<div class="info-bonificaciones-item">
							<i class="fas fa-star"></i>
							<div class="info-bonificaciones-content">
								<strong>Puntos extra:</strong>
								<span>Gana puntos adicionales por completar actividades durante el período activo.</span>
							</div>
						</div>
						<div class="info-bonificaciones-item">
							<i class="fas fa-tag"></i>
							<div class="info-bonificaciones-content">
								<strong>Por clase:</strong>
								<span>Cada bonificación está asociada a una clase específica de actividad.</span>
							</div>
						</div>
					</div>
					<button class="btn-cerrar-info" @click="toggleInfoBonificaciones">
						<i class="fas fa-times"></i> Cerrar
					</button>
				</div>
				<div v-if="bonificaciones_activas.length === 0">
					<p>No hay bonificaciones activas en este momento.</p>
				</div>
				<div v-else>
					<div v-for="(bono, idx) in bonificaciones_activas" :key="bono.ID" class="mb-4">
						<div class="info-grid">
							<div class="info-block info-full-width">
								<div class="info-icon"></div>
								<div class="info-text">
									<span class="info-label">Vigencia:</span>
									<span class="info-value">
										<span v-if="!bono.FECHA_INICIO && !bono.FECHA_FIN" class="texto-negro">
											Por tiempo indefinido
										</span>
										<template v-else>
											{{
											bono.FECHA_INICIO && !isNaN(Date.parse(bono.FECHA_INICIO))
											? new Date(bono.FECHA_INICIO).toLocaleString('es-MX', {
											weekday: 'long',
											year: 'numeric',
											month: 'long',
											day: 'numeric',
											hour: '2-digit',
											minute: '2-digit',
											second: '2-digit',
											hour12: false
											})
											: bono.FECHA_INICIO
											}}
											<span v-if="bono.FECHA_INICIO || bono.FECHA_FIN" class="texto-negro"> a
											</span>
											{{
											bono.FECHA_FIN && !isNaN(Date.parse(bono.FECHA_FIN))
											? new Date(bono.FECHA_FIN).toLocaleString('es-MX', {
											weekday: 'long',
											year: 'numeric',
											month: 'long',
											day: 'numeric',
											hour: '2-digit',
											minute: '2-digit',
											second: '2-digit',
											hour12: false
											})
											: bono.FECHA_FIN
											}}
										</template>
									</span>
								</div>
							</div>
							<div class="info-block info-full-width">
								<div class="info-icon"></div>
								<div class="info-text">
									<span class="info-label">Al completar el apartado:</span>
									<span class="info-value">{{ bono.CLASE_NOMBRE }}, <span class="texto-negro">En el
											módulo:</span> {{ bono.MODULO_NOMBRE }}</span>
								</div>
							</div>
						</div>
						<div class="bonus-section">
							<i class="fas fa-gift"></i>
							<span>
								<span class="texto-negro">Obtendrás un bonus de </span>
								<span class="puntos-animados">{{ bono.PUNTOS }} puntos</span>
							</span>
						</div>
					</div>
				</div>
				<button class="btn-aceptar" @click="cerrarModalRecompensa">Aceptar</button>
			</div>
		</div>
	</div>

	<div id="modal-potenciadores" class="recompensa-modal modal-potenciadores-ser" :style="{ display: mostrarModalPotenciadores ? 'flex' : 'none' }"
		@click="cerrarModalPotenciadores">

		<div class="tienda-modal-content tienda-modal-certificado certificado-nuevo" @click.stop>
			<div class="certificado-top certificado-top-ser">
				<button class="btn-cerrar-recompensa" @click="cerrarModalPotenciadores" type="button">✕</button>
				<button class="btn-info-potenciadores" @click="toggleInfoPotenciadores" type="button" title="¿Cómo funciona el potenciador?">
					<i class="fas fa-info-circle"></i>
				</button>
				<div class="estrella-container">
					<div class="estrella-outer estrella-outer-ser">
						<div class="estrella-inner estrella-inner-ser">
							<img src="<?= $ref_rel; ?>assets/images/iconos_clases/SER.png" alt="Ser" style="width: 100%; height: 100%; object-fit: contain; padding: 3px; margin-bottom: 0; background: white; border-radius: 50%;">
						</div>
						<div class="onda onda-1 onda-ser"></div>
						<div class="onda onda-2 onda-ser"></div>
					</div>
				</div>
				<h3>¡Bonificación de Ser extra disponible!</h3>
			</div>

			<div class="recompensa-body" ref="potenciadoresBody">
				<div class="scroll-indicator" ref="scrollIndicatorPotenciadores"></div>
				<div v-if="mostrarInfoPotenciadores" class="info-potenciadores-box">
					<div class="info-potenciadores-header">
						<i class="fas fa-rocket"></i>
						<h4>¿Cómo funciona la bonificación de Ser?</h4>
					</div>
					<p class="info-potenciadores-text">
						¡Es súper fácil! Si entregas varias evidencias de "Ser" en el mismo día, te damos puntos extra. Por ejemplo: si completas 3 actividades de "Ser" hoy, te damos un bonus de puntos adicionales. Mientras más entregues en un solo día, más puntos extras ganas. ¡Es como un reto diario que te premia por ser constante!
					</p>
					<button class="btn-cerrar-info" @click="toggleInfoPotenciadores">
						<i class="fas fa-times"></i> Cerrar
					</button>
				</div>
				<div v-if="potenciadores_ser.length === 0">
					<p>No hay potenciadores activos para la clase Ser en este momento.</p>
				</div>
				<div v-else>
					<div v-for="(potenciador, idx) in potenciadores_ser" :key="potenciador.ID" class="mb-4">
						<div class="info-grid">
							<div class="info-block info-full-width">
								<div class="info-icon"></div>
								<div class="info-text">
									<span class="info-label">Para la clase:</span>
									<span class="info-value" style="color: #a05591;">{{ potenciador.CLASE }}</span>
								</div>
							</div>
							<div class="info-block info-full-width">
								<div class="info-icon"></div>
								<div class="info-text">
									<span class="info-label">¿Qué necesitas?</span>
									<span class="info-value">Entregar {{ potenciador.EVIDENCIAS_REQUERIDAS }} evidencia{{ potenciador.EVIDENCIAS_REQUERIDAS > 1 ? 's' : '' }} de "Ser" el mismo día</span>
								</div>
							</div>
						</div>
						<div class="bonus-section">
							<span>
								<span class="texto-negro">¡Ganarás un bonus de </span>
								<span class="puntos-animados">{{ potenciador.PUNTOS }} puntos extra</span>
								<span class="texto-negro"> por completar este reto!</span>
							</span>
						</div>
					</div>
				</div>
				<button class="btn-aceptar" @click="cerrarModalPotenciadores">¡Entendido!</button>
			</div>
		</div>
	</div>

	<div id="modal-potenciadores-ensenar" class="recompensa-modal modal-potenciadores-ensenar" :style="{ display: mostrarModalPotenciadoresEnsenar ? 'flex' : 'none' }"
		@click="cerrarModalPotenciadoresEnsenar">

		<div class="tienda-modal-content tienda-modal-certificado certificado-nuevo" @click.stop>
			<div class="certificado-top certificado-top-ensenar">
				<button class="btn-cerrar-recompensa" @click="cerrarModalPotenciadoresEnsenar" type="button">✕</button>
				<button class="btn-info-potenciadores" @click="toggleInfoPotenciadoresEnsenar" type="button" title="¿Cómo funciona el potenciador?">
					<i class="fas fa-info-circle"></i>
				</button>
				<div class="estrella-container">
					<div class="estrella-outer estrella-outer-ensenar">
						<div class="estrella-inner estrella-inner-ensenar">
							<img src="<?= $ref_rel; ?>assets/images/iconos_clases/ENSEÑAR.png" alt="Enseñar" style="width: 100%; height: 100%; object-fit: contain; padding: 3px; margin-bottom: 0; background: white; border-radius: 50%;">
						</div>
						<div class="onda onda-1 onda-ensenar"></div>
						<div class="onda onda-2 onda-ensenar"></div>
					</div>
				</div>
				<h3>¡Bonificación de Enseñar extra disponible!</h3>
			</div>

			<div class="recompensa-body" ref="potenciadoresEnsenarBody">
				<div class="scroll-indicator" ref="scrollIndicatorPotenciadoresEnsenar"></div>
				<div v-if="mostrarInfoPotenciadoresEnsenar" class="info-potenciadores-box">
					<div class="info-potenciadores-header">
						<i class="fas fa-rocket"></i>
						<h4>¿Cómo funciona la bonificación de Enseñar?</h4>
					</div>
					<p class="info-potenciadores-text">
						¡Es súper fácil! Si entregas varias evidencias de "Enseñar" en el mismo día, te damos puntos extra. Por ejemplo: si completas 3 actividades de "Enseñar" hoy, te damos un bonus de puntos adicionales. Mientras más entregues en un solo día, más puntos extras ganas. ¡Es como un reto diario que te premia por ser constante!
					</p>
					<button class="btn-cerrar-info" @click="toggleInfoPotenciadoresEnsenar">
						<i class="fas fa-times"></i> Cerrar
					</button>
				</div>
				<div v-if="potenciadores_ensenar.length === 0">
					<p>No hay potenciadores activos para la clase Enseñar en este momento.</p>
				</div>
				<div v-else>
					<div v-for="(potenciador, idx) in potenciadores_ensenar" :key="potenciador.ID" class="mb-4">
						<div class="info-grid">
							<div class="info-block info-full-width">
								<div class="info-icon"></div>
								<div class="info-text">
									<span class="info-label">Para la clase:</span>
									<span class="info-value" style="color: #97b64e;">{{ potenciador.CLASE }}</span>
								</div>
							</div>
							<div class="info-block info-full-width">
								<div class="info-icon"></div>
								<div class="info-text">
									<span class="info-label">¿Qué necesitas?</span>
									<span class="info-value">Entregar {{ potenciador.EVIDENCIAS_REQUERIDAS }} evidencia{{ potenciador.EVIDENCIAS_REQUERIDAS > 1 ? 's' : '' }} de "Enseñar" el mismo día</span>
								</div>
							</div>
						</div>
						<div class="bonus-section">
							<span>
								<span class="texto-negro">¡Ganarás un bonus de </span>
								<span class="puntos-animados">{{ potenciador.PUNTOS }} puntos extra</span>
								<span class="texto-negro"> por completar este reto!</span>
							</span>
						</div>
					</div>
				</div>
				<button class="btn-aceptar" @click="cerrarModalPotenciadoresEnsenar">¡Entendido!</button>
			</div>
		</div>
	</div>

	<div id="modal-potenciadores-liderar" class="recompensa-modal modal-potenciadores-liderar" :style="{ display: mostrarModalPotenciadoresLiderar ? 'flex' : 'none' }"
		@click="cerrarModalPotenciadoresLiderar">

		<div class="tienda-modal-content tienda-modal-certificado certificado-nuevo" @click.stop>
			<div class="certificado-top certificado-top-liderar">
				<button class="btn-cerrar-recompensa" @click="cerrarModalPotenciadoresLiderar" type="button">✕</button>
				<button class="btn-info-potenciadores" @click="toggleInfoPotenciadoresLiderar" type="button" title="¿Cómo funciona el potenciador?">
					<i class="fas fa-info-circle"></i>
				</button>
				<div class="estrella-container">
					<div class="estrella-outer estrella-outer-liderar">
						<div class="estrella-inner estrella-inner-liderar">
							<img src="<?= $ref_rel; ?>assets/images/iconos_clases/LIDERAR.png" alt="Liderar" style="width: 100%; height: 100%; object-fit: contain; padding: 3px; margin-bottom: 0; background: white; border-radius: 50%;">
						</div>
						<div class="onda onda-1 onda-liderar"></div>
						<div class="onda onda-2 onda-liderar"></div>
					</div>
				</div>
				<h3>¡Bonificación de Liderar extra disponible!</h3>
			</div>

			<div class="recompensa-body" ref="potenciadoresLiderarBody">
				<div class="scroll-indicator" ref="scrollIndicatorPotenciadoresLiderar"></div>
				<div v-if="mostrarInfoPotenciadoresLiderar" class="info-potenciadores-box">
					<div class="info-potenciadores-header">
						<i class="fas fa-rocket"></i>
						<h4>¿Cómo funciona la bonificación de Liderar?</h4>
					</div>
					<p class="info-potenciadores-text">
						¡Es súper fácil! Si entregas varias evidencias de "Liderar" en el mismo día, te damos puntos extra. Por ejemplo: si completas 3 actividades de "Liderar" hoy, te damos un bonus de puntos adicionales. Mientras más entregues en un solo día, más puntos extras ganas. ¡Es como un reto diario que te premia por ser constante!
					</p>
					<button class="btn-cerrar-info" @click="toggleInfoPotenciadoresLiderar">
						<i class="fas fa-times"></i> Cerrar
					</button>
				</div>
				<div v-if="potenciadores_liderar.length === 0">
					<p>No hay potenciadores activos para la clase Liderar en este momento.</p>
				</div>
				<div v-else>
					<div v-for="(potenciador, idx) in potenciadores_liderar" :key="potenciador.ID" class="mb-4">
						<div class="info-grid">
							<div class="info-block info-full-width">
								<div class="info-icon"></div>
								<div class="info-text">
									<span class="info-label">Para la clase:</span>
									<span class="info-value" style="color: #65b2ba;">{{ potenciador.CLASE }}</span>
								</div>
							</div>
							<div class="info-block info-full-width">
								<div class="info-icon"></div>
								<div class="info-text">
									<span class="info-label">¿Qué necesitas?</span>
									<span class="info-value">Entregar {{ potenciador.EVIDENCIAS_REQUERIDAS }} evidencia{{ potenciador.EVIDENCIAS_REQUERIDAS > 1 ? 's' : '' }} de "Liderar" el mismo día</span>
								</div>
							</div>
						</div>
						<div class="bonus-section">
							<span>
								<span class="texto-negro">¡Ganarás un bonus de </span>
								<span class="puntos-animados">{{ potenciador.PUNTOS }} puntos extra</span>
								<span class="texto-negro"> por completar este reto!</span>
							</span>
						</div>
					</div>
				</div>
				<button class="btn-aceptar" @click="cerrarModalPotenciadoresLiderar">¡Entendido!</button>
			</div>
		</div>
	</div>

	<!-- MODAL flotante con fondo oscuro -->
	<div v-if="mostrarModal" class="modal-overlay curso-video-modal-overlay" @click.self="cerrarModal" v-cloak>
		<div class="modal-content curso-video-modal-content">
			<button class="btn-cerrar curso-video-btn-cerrar" @click="cerrarModal">✕</button>
			<div class="video-container curso-video-container">
				<div style="position: relative; padding-bottom: 56.25%; height: 0;">
					<iframe v-if="mostrarModal"
						src="https://www.loom.com/embed/1e9b86e9901740c987b8b3c398f33d3f?sid=e954f9a1-8575-4e60-b69b-2cbd7c799455"
						frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen
						style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></iframe>
				</div>
			</div>
		</div>
	</div>

	<!-- Modal comprar-curso-completo -->
	<div class="modal fade" id="comprar_curso_modal" ref="comprar_curso_completo">
		<div class="modal-dialog" style="max-width: 1000px; width: 95%; ">
			<div class="modal-content" style="background: #00adbb; border-radius: 10px; padding: 2rem; position: relative;">

				<!-- Botón cerrar -->

				<button type="button"
					class="position-absolute top-0 end-0 mt-3 me-3 btn p-0 border-0 bg-transparent cerrar-modal-completo"
					data-bs-dismiss="modal" aria-label="Cerrar">
					<i class="fa-sharp fa-solid fa-square-xmark"></i>
				</button>

				<div class="modal-body text-center">
					<!-- Imagen -->
					<img src="<?= $ref_rel; ?>assets/images/logo/logo_wide.png" class="img-banner-fundacion img-fluid"
						alt="Logo Fundación MATEA">

					<div style="text-align: center;">
						<p class="fw-bold mb-4 color-white mt-2" style="font-size:2.5rem;">🔒 Este contenido está bloqueado
						</p>
						<p class="display-one fw-bold mb-4 color-white" style="font-size: 1rem;">
						<p class="description color-white mb-0 fw-normal" style="font-size: 1rem;"></p>
						<p class="description mb-0 color-white w-100 fw-light" style="font-size:2rem;">Para acceder a esta
							sección necesitas tener el curso completo de Educación Emocional MATEA.</p>
						<p class="display-one fw-bold mb-4 color-white" style="font-size: 1rem;">
						<p class="description color-white mb-0 fw-normal" style="font-size: 2rem;"></p>
						<p class="description mb-0 color-white w-100 fw-light" style="font-size:2rem;"><b>¿Qué incluye el
								curso completo?</b></p>
						<p class="display-one fw-bold mb-4 color-white" style="font-size: 1rem;">
						<p class="description color-white mb-0 fw-normal" style="font-size: 2rem;"></p>
					</div>

					<div class="row text-start mt-4">
						<div class="col-md-6">
							<h6 class=" row justify-content-center text-center mt-3 description mb-0 color-white w-100 fw-light"
								style="font-size:2rem;"> Características</h6>
							<ul style="list-style: none; padding: 5;">
								<li style="font-size: 1.8rem; color: white;">• Acceso a los 7 módulos teóricos</li>
								<li style="font-size: 1.8rem; color: white;">• Actividades prácticas: "Ser"</li>
								<li style="font-size: 1.8rem; color: white;">• Actividades "Enseñar" y "Liderar"</li>
								<li style="font-size: 1.8rem; color: white;">• Acceso de por vida</li>
							</ul>
						</div>

						<div class="col-md-6">
							<h6 class="row justify-content-center text-center mt-3 description mb-0 color-white w-100 fw-light"
								style="font-size:2rem;"> Beneficio</h6>
							<ul style="list-style: none; padding: 0;">
								<li style="font-size: 1.8rem; color: white;">• Conocimiento sólido sobre emociones</li>
								<li style="font-size: 1.8rem; color: white;">• Desarrollo personal y autoconocimiento</li>
								<li style="font-size: 1.8rem; color: white;">• Para aplicar en tu aula con estudiantes</li>
								<li style="font-size: 1.8rem; color: white;">• Sin límites de tiempo ni renovaciones</li>

							</ul>
						</div>
					</div>

					<div class="d-flex flex-column align-items-center text-center gap-3">
						<p class="fw-bold mb-4 color-white" style="font-size: 2.4rem;">Método de Pago:</p>
						<div class="d-flex justify-content-around mb--20 mb_sm--10">
							<button class="btnPayment">
								<img src="<?= $ref_rel; ?>assets/images/payment/mercado-pago.png" class="logo-mercado"
									alt="Mercado Pago Logo">
						</div>
					</div>

					<div style="text-align: center; margin-top: 0px;">
						<h6 class=" row justify-content-center text-center mt-3 description mb-0 color-white w-100 fw-light"
							style="font-size:2.5rem;">Total: MXN ${{precio_mejora}}</h6>
						<form method="POST" id="formLogged" class="d-none" action="payment">
							<input type="text" style="font-size:1.8rem;" v-model="compra.tipo_curso" name="precioPagar">
							<input type="text" style="font-size:1.8rem;" v-model="id_cupon" name="cuponID">
							<input type="text" style="font-size:1.8rem;" v-model="email" name="email">
							<input type="text" style="font-size:1.8rem; display: none;" name="idCUPON">
							<input type="hidden" name="paymentWOForm" value="true">
						</form>

						<button form="formLogged" class="btnComprar" type="submit" name="paymentWOForm"
							style="height: 40px; padding: 0 100px; background-color: #f89d35; color: white; border: none; border-radius: 4px; font-weight: bold; font-size: 2.5rem">
							Comprar </button>
					</div>

				</div>
			</div>
		</div>
	</div>

</div>
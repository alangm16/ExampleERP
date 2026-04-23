<?php
$permalink = htmlspecialchars($_GET['permalink'] ?? '', ENT_QUOTES, 'UTF-8');
$ref_rel = $ref_rel ?? ''; // Asegúrate de que estas variables estén definidas
$global_public_repo = $global_public_repo ?? '';
session_start();
?>
<div id="curso-app" data-permalink="<?= $permalink ?>" class="curso-contenedor">
	<div class="curso-grid">
		<!-- Columna izquierda - información -->
		<div>
			<div class="curso-info">
				<div class="curso-card">
					<!-- Categoría -->
					<div class="categ-curso">
						<p class="curso-categoria" v-if="curso">
							<span v-if="curso.ID_CATEGORIA == 2 || curso.ID_CATEGORIA == 3">Talleres</span>
							<span v-else-if="curso.ID_CATEGORIA == 1">Diplomados</span>
							<span v-else-if="curso.ID_CATEGORIA == 4">Exposición</span>
							<span v-else-if="curso.ID_CATEGORIA == 5">Congreso</span>
						</p>
					</div>

					<!--Video-->
        			<div class="media-container" v-if="curso">
                        <video v-if="curso.VIDEO" class="responsive-video-player" controls muted autoplay loop playsinline>
                            <source :src="'<?= $global_public_repo ?>/' + curso.VIDEO" type="video/mp4" />
                            Tu navegador no soporta el elemento de video.
                        </video>
                        <div v-else>
                            <img v-if="curso.IMAGEN" :src="'<?= $global_public_repo ?>/' + curso.IMAGEN" alt="Imagen del curso" />
                            <img v-else src="<?= $ref_rel ?>assets/images/No-image.png" alt="Imagen no disponible" />
                        </div>
                    </div>

					<!-- Título -->
					<h1 class="curso-titulo" v-if="curso">{{ curso.NOMBRE }}</h1>

					<!-- Descripciones -->
					<div class="curso-descripcion" v-if="curso && curso.DESCRIPCION_LARGA" v-html="curso.DESCRIPCION_LARGA"></div>

					<!-- Modalidad -->
					<div class="curso-detalles">
						<i class="fas fa-video"></i>
						<span v-if="curso && curso.MODALIDAD_ASISTENCIA == 'zoom'">Formato: En línea (Zoom) en vivo</span>
						<span v-else-if="curso && curso.MODALIDAD_ASISTENCIA == 'presencial'">Formato: Presencial. Imparte
							{{ curso.DOCENTE || 'No especificado' }}</span>
						<span v-else>Formato: Presencial y en línea</span>
					</div>

					<a href="<?php echo $ref_rel; ?>compra-taller?permalink=<?= $permalink; ?>" class="btn-llamada btn-llamada-movil">
                        Inscribirme
                    </a>
					<!-- Botón Inscribirme con lógica de redirección
					<a href="<?php
								if (!empty($_SESSION["logged_in"]) && $_SESSION["logged_in"] === "true") {
									echo $ref_rel . "compra-taller?permalink=" . $permalink;
								} else {
									echo $ref_rel . "login?" . http_build_query(['redirect' => 'compra-taller', 'permalink' => $permalink]);
								}
								?>" class="btn-inscribirme">
						Inscribirme ahora
					</a> -->
				</div>
			</div>

			<!-- Temario -->
            <div class="temario-container">
                <h3 class="temario-titulo">TEMARIO</h3>
                <ul v-if="curso && curso.TEMARIO && curso.TEMARIO.length > 0" class="temario-lista">
                    <li v-for="(temario, index) in curso.TEMARIO" class="temario-item">
                        <div class="temario-bloque">
                            <span class="temario-numero">{{ index + 1 }}</span>
                                                         <div class="temario-contenido">
                                 <strong class="temario-texto" style="font-size: 16px; color: #333; display: block; margin-bottom: 8px; font-weight: 600;">{{ temario.NOMBRE }}</strong>
                                 <div v-if="temario.DESCRIPCION" class="temario-descripcion" v-html="temario.DESCRIPCION"></div>
                             </div>
                        </div>
                    </li>
                </ul>
                <div v-else class="fecha-item">
                    <div class="icono-cuadrado">
                        <i class="fa-regular fa-file-lines"></i>
                    </div>
                    <div>
                        <strong>No hay temario disponible</strong>
                    </div>
                </div>
            </div>
		</div>

		<!-- Columna derecha - imagen/video -->
		<div class="curso-media" v-if="curso">
			<div class="media-container">
				<div v-if="!curso.LINK_VIDEO">
					<img v-if="curso.IMAGEN" :src="'<?= $global_public_repo ?>/' + curso.IMAGEN" alt="Imagen del curso" />
					<img v-else src="<?= $ref_rel ?>assets/images/No-image.png" alt="Imagen no disponible" />
				</div>
				<video v-else controls>
					<source :src="'<?= $global_public_repo ?>/' + curso.LINK_VIDEO" type="video/mp4" />
				</video>
			</div>

			<div class="precio-curso-card" v-if="curso">
				<p class="precio-card-titulo">
					<span v-if="mostrar_descuento">Precio con descuento</span>
					<span v-else>Precio</span>
				</p>
				<p class="precio-card-valor">{{ precio_actual_texto }} MXN</p>
				<div class="precio-card-detalle" v-if="mostrar_descuento">
					<div class="precio-card-item">
						<span class="precio-card-label">Precio original</span>
						<span class="precio-card-text precio-card-text-original">{{ precio_original_texto }} MXN</span>
					</div>
					<div class="precio-card-item">
						<span class="precio-card-label">Descuento</span>
						<span class="precio-card-text">{{ porcentaje_descuento_texto }}</span>
					</div>
				</div>
			</div>

			<div class="botones-contacto mt-0">
					<a href="<?= $ref_rel . 'compra-taller?permalink=' . urlencode($permalink) ?>" class="btn-llamada  btn-llamada-desktop">
					Inscribirme ahora
					</a>
				<!-- <a href="#" class="btn-llamada">Agendar una llamada</a> -->
				<a href="https://wa.me/5538999297" class="btn-whatsapp">Solicitar información</a>
			</div>

			<!-- Detalles del curso -->
			<div class="curso-detalles-grid">
				<div class="detalle-item">
					<div class="icono-circulo">
						<i class="fas fa-clock"></i>
					</div>
					<div>
						<p>Duración</p>
						<strong>{{ curso.DURACION || 'No especificada' }}</strong>
					</div>
				</div>
				<div class="detalle-item">
					<div class="icono-circulo">
						<i class="fas fa-user"></i>
					</div>
					<div>
						<p>Imparte</p>
						<strong>{{ curso.DOCENTE || 'Mónica Strauss' }}</strong>
					</div>
				</div>
				<div class="detalle-item">
					<div class="icono-circulo">
						<i class="fas fa-video"></i>
					</div>
					<div>
						<p>Formato</p>
						<strong>
							<span v-if="curso && curso.MODALIDAD_ASISTENCIA == 'zoom'">En línea (Zoom) en vivo</span>
							<span v-else-if="curso && curso.MODALIDAD_ASISTENCIA == 'presencial'">Formato: Presencial. Imparte
								{{ nombre_instructor }}</span>
							<span v-else>Formato: Presencial y en línea</span></strong>
					</div>
				</div>
			</div>

			<!-- Fechas disponibles -->
			<div class="curso-fechas">
				<div class="fecha-titulo">
					<i class="fa-regular fa-calendar"></i>
					<h4>Fechas disponibles</h4>
				</div>
				<div class="fecha-item">
					<div class="icono-cuadrado">
						<i class="fa-regular fa-calendar"></i>
					</div>
					<div>
						<strong><span>{{ fechas }}</span></strong><br />
						<small><span>Horario: {{ horario }}</span></small>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

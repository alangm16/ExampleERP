<style>
	.cursor-pointer{
		cursor: pointer;
		transition: transform 0.2s;
	}
	.cursor-pointer:hover{
		transform: scale(1.05);
	}
</style>
<script type="text/javascript">
    <?php
    echo "const email = '" . $_SESSION["usuario"]->EMAIL . "'; ";
    ?>
</script>
	<div id="vue-content">
<span>
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" v-cloak>
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
				<button type="button" class="btn btn-light-primary btn-sm font-weight-bold mr-3" onclick="window.location.href = '.?view=entregas-buzon-evidencias&menu=entregas-buzon-evidencias'">
					<i class="fas fa-arrow-left"></i> Regresar
				</button>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Entregas: {{info_alumno[0].NOMBRE}}</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Módulo: {{info_clase.MODULO}}</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Clase: {{info_clase.CLASE}}</h5>
                <div class="d-flex align-items-center">
				</div>
            </div>
			<div class="d-flex align-items-center" v-if="info_clase.STATUS == 'PENDIENTE' && !supervisor">
				<div class="dropdown dropdown-inline ml-2 align-items-center">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip"
						data-placement="top" data-original-title="Agregar comentario" @click="modalComentario()"> 
						<i class="far fa-comment"></i>
					</button>
				</div>
				<div class="dropdown dropdown-inline ml-2 align-items-center">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip"
						data-placement="top" data-original-title="Validar entrega" @click="alertEntrega()"> 
						<i class="fas fa-check"></i>
					</button>
				</div>
				<div class="dropdown dropdown-inline ml-2 align-items-center">
					<button type="button" class="btn btn-danger font-weight-bold btn-sm" data-toggle="tooltip"
						data-placement="top" data-original-title="Rechazar entrega" @click="alertRechazar()"> 
						<i class="fas fa-times"></i>
					</button>
				</div>
			</div>
			<div class="d-flex align-items-center" v-if="info_clase.STATUS != 'PENDIENTE' && !supervisor">
				<div class="dropdown dropdown-inline ml-2 align-items-center">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip"
						data-placement="top" data-original-title="Ver comentarios" @click="modalComentario()"> 
						<i class="far fa-comment"></i>
					</button>
				</div>
			</div>
            <!--end::Toolbar-->
        </div>
    </div>
</span>

<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="form-group row mr-5 ml-5 mt-8" style="max-height: 70vh; overflow-y: auto;">
					<div class="col-lg-12 mb-3">
						<h3>Evidencia de Alumno:</h3>
					</div>

					<div v-for="(respuesta, index) in respuestas" :key="index" class="col-lg-12 mb-3 align-items-start" v-if="respuesta.TIPO == 'text' || respuesta.TIPO == 'sortable' || respuesta.TIPO == 'doc'">						
						<label class="mb-5">{{ index + 1 }}.- {{ respuesta.PREGUNTA }}</label>

						<div v-if="respuesta.TIPO == 'text'">
							<p class="text-muted">{{respuesta.RESPUESTA.RESPUESTA}}</p>
						</div>

						<div v-if="respuesta.TIPO == 'sortable'">
							<div class="sortable-list">
								<ul id="sortable" v-for="(opcion, index) in respuesta.OPCIONES">
									<li class="sort-list-items text-muted" :data-value="opcion.ORDEN"><i class="fa-solid fa-grip"></i>{{ opcion.OPCION }}</li>
								</ul>
							</div>
						</div>

						<div v-if="respuesta.TIPO == 'doc'">
							<div class="d-flex flex-row flex-wrap align-items-start mb-5">
								<div class="d-flex flex-column align-items-center mr-3 mb-3" v-for="(doc, index_doc) in respuesta.RESPUESTA" :key="index_doc">
									<template v-if="get_file_type(doc.ARCHIVO) == 'image'">
										<div class="cursor-pointer" @click="preview_file(doc.ARCHIVO, 'image')">
											<img :src="global_repo + '/' + doc.ARCHIVO" class="max-h-150px rounded border border-secondary" style="object-fit: cover;">
											<div class="text-center mt-2">
												<span class="text-primary font-weight-bold">Ver imagen</span>
											</div>
										</div>
									</template>
									<template v-else-if="get_file_type(doc.ARCHIVO) == 'pdf'">
										<div class="cursor-pointer" @click="preview_file(doc.ARCHIVO, 'pdf')">
											<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
											<div class="text-center mt-2">
												<span class="text-primary font-weight-bold">Ver PDF</span>
											</div>
										</div>
									</template>
									<template v-else-if="get_file_type(doc.ARCHIVO) == 'video'">
										<div class="cursor-pointer" @click="preview_file(doc.ARCHIVO, 'video')">
											<div class="bg-dark rounded d-flex align-items-center justify-content-center" style="width: 150px; height: 100px;">
												<i class="fas fa-play-circle text-white" style="font-size: 3rem;"></i>
											</div>
											<div class="text-center mt-2">
												<span class="text-primary font-weight-bold">Ver video</span>
											</div>
										</div>
									</template>
									<template v-else-if="get_file_type(doc.ARCHIVO) == 'audio'">
										<div class="cursor-pointer" @click="preview_file(doc.ARCHIVO, 'audio')">
											<div class="bg-light-primary rounded d-flex align-items-center justify-content-center p-4" style="width: 150px; height: 100px;">
												<i class="fas fa-music text-primary" style="font-size: 2.5rem;"></i>
											</div>
											<div class="text-center mt-2">
												<span class="text-primary font-weight-bold">Reproducir audio</span>
											</div>
										</div>
									</template>
									<template v-else-if="get_file_type(doc.ARCHIVO) == 'excel' || get_file_type(doc.ARCHIVO) == 'word' || get_file_type(doc.ARCHIVO) == 'powerpoint'">
										<div class="cursor-pointer" @click="preview_file(doc.ARCHIVO, get_file_type(doc.ARCHIVO))">
											<img alt="" class="max-h-65px" :src="'assets/media/svg/files/' + get_file_icon(doc.ARCHIVO)">
											<div class="text-center mt-2">
												<span class="text-primary font-weight-bold">{{ get_file_label(doc.ARCHIVO) }}</span>
											</div>
										</div>
									</template>
									<template v-else>
										<img alt="" class="max-h-65px" :src="'assets/media/svg/files/' + get_file_icon(doc.ARCHIVO)">
										<div class="text-center mt-2">
											<a :href="global_repo + '/' + doc.ARCHIVO" target="_blank" download class="text-dark-75 font-weight-bold">Descargar archivo</a>
										</div>
									</template>
								</div>
							</div>
						</div>

						<div v-if="respuesta.TIPO == 'drag'">
							<div class="d-flex flex-row flex-wrap align-items-start mb-5">
								<div class="d-flex flex-column align-items-center mr-3 mb-3">
									<img alt="" class="max-h-150px" :src="global_repo +'/'+respuesta.IMAGEN">
									<div>
										<label class="mb-5">{{respuesta.RESPUESTA.RESPUESTA}}</label>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 mb-3 align-items-start" :key="index" v-else>
						<div class="d-flex flex-row flex-wrap align-items-start mb-5">
							<div class="d-flex flex-column align-items-center mr-3 mb-3">
								<img alt="" class="max-h-150px rounded" :src="global_repo +'/'+respuesta.IMAGEN">
								<div>
									<label class="mb-5">{{respuesta.RESPUESTA.RESPUESTA}}</label>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="modal-preview-archivo" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Previsualización de archivo</h5>
				<button type="button" class="close" @click="cerrar_preview()" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body p-0" style="min-height: 400px;">
				<div v-if="tipo_preview == 'image'" class="text-center p-5">
					<img :src="global_repo + '/' + archivo_preview" class="img-fluid" style="max-height: 70vh;">
				</div>
				<div v-else-if="tipo_preview == 'pdf'" class="w-100" style="height: 75vh;">
					<iframe :src="global_repo + '/' + archivo_preview" class="w-100 h-100" frameborder="0"></iframe>
				</div>
				<div v-else-if="tipo_preview == 'video'" class="text-center p-5">
					<video controls class="w-100" style="max-height: 70vh;">
						<source :src="global_repo + '/' + archivo_preview" type="video/mp4">
						<source :src="global_repo + '/' + archivo_preview" type="video/webm">
						<source :src="global_repo + '/' + archivo_preview" type="video/ogg">
						Tu navegador no soporta la reproducción de video.
					</video>
				</div>
				<div v-else-if="tipo_preview == 'audio'" class="text-center p-5">
					<div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px;">
						<i class="fas fa-music text-primary mb-5" style="font-size: 5rem;"></i>
						<audio controls class="w-75">
							<source :src="global_repo + '/' + archivo_preview" type="audio/mpeg">
							<source :src="global_repo + '/' + archivo_preview" type="audio/wav">
							<source :src="global_repo + '/' + archivo_preview" type="audio/ogg">
							Tu navegador no soporta la reproducción de audio.
						</audio>
					</div>
				</div>
				<div v-else-if="tipo_preview == 'excel' || tipo_preview == 'word' || tipo_preview == 'powerpoint'" class="w-100" style="height: 75vh;">
					<iframe :src="'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(global_repo + '/' + archivo_preview)" class="w-100 h-100" frameborder="0"></iframe>
				</div>
			</div>
			<div class="modal-footer">
				<a :href="global_repo + '/' + archivo_preview" target="_blank" download class="btn btn-light-primary font-weight-bold">Descargar archivo</a>
				<button type="button" class="btn btn-primary font-weight-bold" @click="cerrar_preview()">Cerrar</button>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="modal-agregar-comentario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-agregar-comentario-label" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header border-0 pb-0">
				<div class="w-100">
					<div class="d-flex align-items-center justify-content-between">
						<div class="d-flex align-items-center">
							<div class="symbol symbol-50 symbol-light-primary mr-4">
								<span class="symbol-label">
									<i class="far fa-comments text-primary" style="font-size: 1.8rem;"></i>
								</span>
							</div>
							<div>
								<h3 class="font-weight-bolder mb-1" v-if="info_clase.STATUS == 'PENDIENTE'">Comentarios de entrega</h3>
								<h3 class="font-weight-bolder mb-1" v-if="info_clase.STATUS != 'PENDIENTE'">Historial de comentarios</h3>
								<p class="text-muted mb-0">Retroalimentación sobre la evidencia del alumno</p>
							</div>
						</div>
						<button type="button" class="btn btn-icon btn-sm btn-light-primary" data-dismiss="modal" aria-label="Close">
							<i class="ki ki-close icon-nm"></i>
						</button>
					</div>
					<div class="separator separator-solid mt-5"></div>
				</div>
			</div>
			<div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
				<div class="timeline timeline-3">
					<div class="timeline-items">
						<div v-if="comentarios.length > 0">
							<div class="timeline-item" v-for="(coment, index) in comentarios" :key="index">
								<div class="timeline-media bg-light-primary">
									<i class="far fa-comment-alt text-primary"></i>
								</div>
								<div class="timeline-content">
									<div class="d-flex align-items-center justify-content-between mb-2">
										<div class="mr-2">
											<span class="text-dark-75 text-hover-primary font-weight-bold">{{ coment.USUARIO || 'Instructor' }}</span>
											<span class="text-muted ml-2 font-size-sm">{{ format_date_time(coment.FECHA_CREACION) }}</span>
										</div>
									</div>
									<p class="p-3 bg-light-secondary rounded">{{ coment.COMENTARIO }}</p>
								</div>
							</div>
						</div>
						<div v-else class="text-center py-10">
							<i class="far fa-comment-slash text-muted" style="font-size: 3rem;"></i>
							<p class="text-muted mt-3">Aún no hay comentarios en esta entrega</p>
						</div>
					</div>
				</div>
				<div class="separator separator-dashed my-5" v-if="info_clase.STATUS == 'PENDIENTE'"></div>
				<div v-if="info_clase.STATUS == 'PENDIENTE'">
					<div class="d-flex align-items-center mb-3">
						<i class="fas fa-pen text-primary mr-2"></i>
						<h6 class="mb-0">Nuevo comentario</h6>
					</div>
					<div class="form-group">
						<textarea id="comentario" v-model="comentario" class="form-control" rows="4" placeholder="Escribe tu retroalimentación aquí..." maxlength="500"></textarea>
						<div class="d-flex justify-content-between mt-2">
							<span class="form-text text-muted">Proporciona comentarios constructivos al alumno</span>
							<span class="text-muted font-size-sm">{{ comentario.length }}/500</span>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					<i class="fas fa-times mr-2"></i>Cerrar
				</button>
				<button type="button" class="btn btn-primary font-weight-bold" @click="agregarComentario()" v-if="info_clase.STATUS == 'PENDIENTE'">
					<i class="fas fa-paper-plane mr-2"></i>Enviar comentario
				</button>
			</div>
		</div>
	</div>
</div>


<?= 
	$_REQUEST['id_alumno'] ? '
	<script>var id_alumno = "'.$_REQUEST['id_alumno'].'"</script>' : '
	<script>var id_alumno = null; </script>'
?>
<?= 
	$_REQUEST['id_clase'] ? '
	<script>var id_clase = "'.$_REQUEST['id_clase'].'"</script>' : '
	<script>var id_clase = null; </script>'
?>
<?= 
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>
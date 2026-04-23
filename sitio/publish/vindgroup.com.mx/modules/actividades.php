<?php
require 'validar_sesion.php';
$usuario=$_SESSION['usuario']->ID_USUARIO;
$aerogenerador=$_REQUEST['id'];
$proyecto= $_REQUEST['proyecto'];
?>
 <script>
    <?php echo 'var usuario = "'.$usuario.'";'; ?>
    var global_apiserver = `<?=$global_apiserver;?>`;
    var aerogenerador = <?=$aerogenerador;?>;
    var proyecto = <?=$proyecto;?>;
</script>

	<section class="ls section_padding_top_110 section_padding_bottom_100" id="vue-content">
					<div class="container">
                    <ul class="nav nav-tabs">
						
						<li ><a :href="url">CheckList</a></li>
						<li class="active"> <a href="#">Actividades</a></li>
					</ul>
						<div class="row justify-content-center">

							<div class="col-8"  v-for="(actividad, index) in actividades">
								<article class="vertical-item content-with-meta post format-video">

									<div class="item-content with_shadow with_bottom_border">
										<header class="entry-header bottommargin_10">

											<span class="categories-links">
												<a rel="category" href="blog-right.html">
													Actividad:
												</a>
											</span>

											<h3 class="entry-title topmargin_10">
												<a href="#" rel="bookmark">{{actividad.ACTIVIDAD}}</a>
											</h3>

										</header>
										<!-- .entry-header -->
										<div class="row justify-content-center">
											<div class="col-md-12">
												Fecha: {{actividad.FECHA}} - Hora inicio: {{actividad.HORA_INICIO}} - Hora fin: {{actividad.HORA_FIN}}
											</div>
                                            <div class="col-md-12">
												Comentarios:
                                                <br> <br> <p v-if="actividad.COMENTARIOS != null">{{actividad.COMENTARIOS}}</p>
                                                <p v-else>No hay comentarios</p>
											</div>
											<div class="col-md-12">
												<label for="" class="font-weight-bolder text-dark">
													<strong>Verificación</strong>
												</label>
												<div class="custom-radio radio-inline radio-column">
													<label class="radio">
														<input v-model="actividad.APROBADA_CLIENTE" :value="null" type="radio" :name="'radio'+index"/>
														<span></span>
														Sin evaluar
													</label>
													<label class="radio">
														<input v-model="actividad.APROBADA_CLIENTE" :value="0" type="radio" :name="'radio'+index"/>
														<span></span>
														Rechazar
													</label>
													<label class="radio">
														<input v-model="actividad.APROBADA_CLIENTE" :value="1" type="radio" :name="'radio'+index"/>
														<span></span>
														Aprobar
													</label>
												</div>
											</div>
											<div class="col-md-12 d-flex flex-column">
												<label :for="'textarea'+index" class="font-weight-bolder text-dark">
													<strong>Comentarios</strong>
												</label>
												<textarea v-model="actividad.COMENTARIOS_DE_CLIENTE" placeholder="Máximo 500 caracteres" max="500" :id="'textarea'+index" cols="30" rows="3"></textarea>
											</div>
											<div class="col-md-12">
												<button 
													v-on:click="guardar_cambios_check_actividades(actividad.ID, actividad.APROBADA_CLIENTE, actividad.COMENTARIOS_DE_CLIENTE)" 
													class="btn btn-warning btn-sm" 
													type="button">
													Guardar
												</button>
											</div>			
										</div>

										<hr class="light-divider full-content-divider bottommargin_10">


									</div>
									<!-- .item-content -->

								</article>
							</div>
							<!--eof .col-sm-8 (main content)-->


						</div>
					</div>
	</section>

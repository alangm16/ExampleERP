<script>
	var id=<?=$_REQUEST["id"];?>;
</script>
		<div class="container" id="vue-content" v-cloak>
			<div id="wizard_container">
				<form name="example-1" id="wrapped" method="POST">
					<input id="website" name="website" type="text" value="">
					<!-- Leave input above for security protection, read docs for details -->
					<div id="middle-wizard">
							<div  v-for="(seccion,index) in vista_secciones">
								<div class="row" :id="'vista'+index" v-bind:style="seccion.STYLE">
									<div class="col-lg-12">
										<div class="card">
											<div class="card-header">
												<div class="text-center">
													<h4>{{seccion.NOMBRE}}</h4>
												</div>
											</div>
											<ul class="list-group list-group-flush">
												<li class="list-group-item" v-for="(categorias,i) in seccion.CATEGORIAS">
													<div class="container">
														<div class="row">
															<div class="col-12">
																<p class="h6"> <strong>{{categorias}}</strong> </p>											
															</div>
														</div>
														<div class="form-group">
																<div class="row text-right" >
																	<div class="col-4" v-for="preguntas in seccion.PREGUNTAS[i]">
																	<label class="col-form-label" style="text-align: left; display: flex;">{{preguntas.PREGUNTA}}</label>
																		<!-- <select  class="required form-control">
																			<option value="" selected="">Seleccione</option>
																			<option>PZA</option>
																			<option>LOTE</option>
																		</select> -->
																			<div v-if="preguntas.TIPO == 'checkbox'">
                                                                                <input type="checkbox" class="required form-control" v-model="preguntas.RESPUESTA">
                                                                            </div>
                                                                            <div v-else-if = "preguntas.TIPO == 'Disabled'">
                                                                            </div>
                                                                            <div v-else-if = "preguntas.TIPO == 'Textarea'">
                                                                                <textarea class="required form-control" v-model="preguntas.RESPUESTA" placeholder="Ingresa el texto" style="resize: vertical; width: 500px;min-height: 80px; max-height: 150px;"></textarea>
                                                                            </div>
                                                                            <div v-else-if = "preguntas.TIPO == 'Date'">
                                                                                <input type="date" value="2023-01-01" class="required form-control" v-model="preguntas.RESPUESTA">
                                                                            </div>
                                                                            <div v-else-if = "preguntas.TIPO == 'Imagen'" class="image-container mb-12" :style="{ display: 'flex', justifyContent: 'center', alignItems: 'center' }">
                                                                                <!-- <img v-if="preguntas.RESPUESTA" :src="base + preguntas.RESPUESTA" alt="" class="mw-100" style="height: 200px; object-fit: contain;"> -->
                                                                                <div class="overlay" v-if="preguntas.RESPUESTA">
                                                                                    <div class="overlay-wrapper rounded bg-light text-center">
                                                                                        <img :src="base + preguntas.RESPUESTA" alt="" class="mw-100" style="height: 200px;  object-fit: contain;">
                                                                                    </div>
                                                                                    <div class="overlay-layer">
                                                                                        <a v-on:click="borrar_foto(seccion.PREGUNTAS[i], j)" href="#" class="btn font-weight-bolder btn-sm btn-light-danger" style="margin: 10px;"><i class="fas fa-trash"></i></a>
                                                                                    </div>
                                                                                </div>
                                                                                <img v-else src="assets/media/clever/no-image.png" alt="" class="mw-100" style="height: 200px; object-fit: contain;">
                                                                            </div>        
                                                                            <div v-else>
                                                                                <input type="text" class="required form-control" v-model="preguntas.RESPUESTA">
                                                                            </div>
																		<!-- <input v-if="preguntas.TIPO == 'Input'" type="text" class="required form-control" v-model="preguntas.RESPUESTA"> -->
																	</div>
																</div>
																
														</div>
														<div v-if="seccion.TIPO =='multiple' && index == seccion.PREGUNTAS[i].length-1">
															<!-- BUTTON PARA AGREGAR  -->
															<div class="row">
																<div class="col-12">
																	<button type="button" class="btn btn-primary" @click="agregarPregunta()">Agregar</button>
																</div>
															</div>
														</div>
													</div>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
							<!-- /Last step ============================== -->
						</div>
					</div>
					<!-- /middle-wizard -->
					<div id="bottom-wizard">
						<button type="button" name="backward" class="backward" @click="restar_index()" v-if="index!=0">Regresar </button>
						<button type="button" name="forward" class="forward" @click="sumar_index()" v-if="index!=vista_secciones.length-1">Siguiente</button>
						<button type="submit" name="process" class="submit" @click="guardar_respuestas()">Guardar</button>
					</div>
					<!-- /bottom-wizard -->
				</form>
			</div>
			<!-- /Wizard container -->
		</div>
		<!-- /Container -->
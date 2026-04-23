<?php
$usuario=$_SESSION['usuario']->ID_USUARIO;
$aerogenerador = $_REQUEST['id'];
require 'validar_sesion.php';
?>
 <script>
    <?php echo 'var usuario = "'.$usuario.'";'; ?>
	console.log(usuario);
    var global_apiserver = `<?=$global_apiserver;?>`;
    var proyecto = <?=$aerogenerador;?>;
</script>

	<section class="ls section_padding_top_110 section_padding_bottom_100" id="vue-content">
					<div class="container">
						<div class="row justify-content-center">
							<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
								<!--begin::Item-->
								<li class="nav-item mr-5">
									<a class="nav-link active" href="">
										<span class="nav-text font-size-lg">Todos los aerogeneradores</span>
									</a>
								</li>
								<li class="nav-item ms-5 mr-3">
									<a class="nav-link" :href="'../reportes?proyecto='+id_proyecto">
										<span class="nav-text font-size-lg">Reportes</span>
									</a>
								</li>
								<!--end::Item-->
							</ul>
						</div>
						<div class="row justify-content-center">
							<div class="row">
								<select v-model="select_dia" class="form-control select2" id="select_dia" style="width: 24% !important; margin-top: 20px !important; float: left !important;">
									<option value="" selected disabled hidden>
										Selecciona un día
									</option>
									<option v-for="dia in dias" :value="dia.FECHA">
										{{dia.FORMATO}}
									</option>
								</select>
								<select v-model="select_semana" class="form-control select2" id="select_semana" style="width: 30% !important; margin-top: 20px !important; margin-left: 20px !important; margin-rigth: 20px !important; float: left !important;">
									<option value="" selected disabled hidden>
										Selecciona una semana
									</option>
									<option v-for="semana in semanas" :value="semana.FECHA">
										{{semana.FORMATO}}
									</option>
								</select>
								<div style="margin-top: 20px !important; margin-left: 20px !important; float: left !important;" @click="getAeroFiltro()"><i class="fa fa-search fa-2x"></i></div>
								<div style="margin-top: 20px !important; margin-left: 20px !important; float: left !important;" @click="borrarFiltro()"><i class="fa fa-remove fa-2x"></i><span clas="fs-3">Ver todos</span></div>
							</div>
							<div class="col-md-4"  v-for="aerogenerador in aerogeneradores">
								<article class="vertical-item content-with-meta post format-video">

									<div class="item-content with_shadow with_bottom_border">
										<header class="entry-header bottommargin_10">

											<span class="categories-links">
												<a rel="category" href="#">
													Aerogenerador:
												</a>
											</span>

											<h3 class="entry-title topmargin_10">
												<a href="#" rel="bookmark">{{aerogenerador.NOMBRE}}</a>
											</h3>

										</header>
										<!-- .entry-header -->
										<div class="row justify-content-center">
											<div class="col-md-12">
												Fabricante: &nbsp;&nbsp;&nbsp;&nbsp; {{aerogenerador.FABRICANTE}}
											</div>
                                            <div class="col-md-12">
												Contratista: &nbsp;&nbsp;&nbsp;&nbsp; {{aerogenerador.CONTRATISTA}}
											</div>
                                            <div class="col-md-12">
												Ubicacion: &nbsp;&nbsp;&nbsp;&nbsp; {{aerogenerador.UBICACION}}
											</div>
                                            <div class="col-md-12">
                                               Usuarios por elevador : &nbsp;&nbsp;&nbsp;&nbsp; {{aerogenerador.USUARIOS_ELEVADOR}}
                                            </div>
                                            <div class="col-md-12">
                                               Numero de serie : &nbsp;&nbsp;&nbsp;&nbsp; {{aerogenerador.NUMERO_SERIE}}
                                            </div>
                                            <div class="col-md-12">
                                                Ultima inspeccion:  &nbsp;&nbsp;&nbsp;&nbsp; {{aerogenerador.ULTIMA_INSPECCION}} 
                                            </div>
                                            <div class="col-md-12">
                                                Próxima inspeccion: &nbsp;&nbsp;&nbsp;&nbsp; {{aerogenerador.PROXIMA_INSPECCION}}
                                            </div>	
										</div>

										<hr class="light-divider full-content-divider bottommargin_10">

										<p class="item-meta fullwidth-meta greylinks">
                                        <i class="flaticon-clock-1 grey"></i>
											<a :href="'../actividades/'+aerogenerador.ID+'&proyecto='+id_proyecto">
												Actividades</a>
											<span class="date">
												<i class="flaticon-clock-1 grey"></i>
												 <a :href="'../checklist/'+aerogenerador.ID+'&proyecto='+id_proyecto">CheckList</a>
											</span>
										</p>

									</div>
									<!-- .item-content -->

								</article>
							</div>
							<!--eof .col-sm-8 (main content)-->


						</div>
					</div>
	</section>
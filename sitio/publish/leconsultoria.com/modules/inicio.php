<?php
//sesion
session_start(); 
$email = $_SESSION["email"];
//js var
echo '<script type="text/javascript">var EMAIL = "'.$email.'";</script>';
?>
<div  id="vue-content">
	<div class="container margin_60_35">
			<div class="row">
				<div class="col-lg-12">
					<h2>Bienvenido(a) {{cliente.NOMBRE}}</h2>
					<p class="lead">Selecciona un proyecto para continuar</p>

					<div class="row" v-if="proyectos.length > 0">
						<div class="col-4" v-for="proyecto in proyectos">
							<div class="box_feat">
								<h3>{{proyecto.NOMBRE}}</h3>
								<p class="text-left">Población fija: {{proyecto.POBLACION_FIJA}}
								<br>
								Población flotante {{proyecto.POBLACION_FLOTANTE}}
								<br>
								Num. de edificios: {{proyecto.NUM_EDIFICIOS}}
								<br>
								Num de edificios niveles: {{proyecto.NUM_EDIFICIOS_NIVELES}}
								<br>
								Consultor:
								{{proyecto.CONSULTOR_NOMBRE}}
								</p>
								<!-- barra de progreso -->

								<div class="progress" v-if="proyecto.ACTA">
									<div class="progress-bar" role="progressbar" :style="'width: '+proyecto.AVANCE+'%'" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
								</div>
								<!-- SIN EMPEZAR -->
								<div class="progress" v-else>
									<div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">0%</div>
								</div>
								<br>
								<span><label for="">{{proyecto.AVANCE}}%</label></span>
								<br>
								<p><a :href="'./proyecto/' + proyecto.ID" class="btn_1">Ver proyecto</a></p>
							</div>
						</div>
					</div>
					<div class="row" style="margin-left: 35%;" v-else>
						<p class="lead">No se han asignado proyectos a tu usuario.</p>
					</div>
					<!-- /row -->
					<hr>
					<div class="about_info">
						<!-- <i class="pe-7s-news-paper"></i>
						<h4>A brief about Steps<span>Suas summo id sed, erat erant oporteat cu pri.</span></h4>
						<p>Cum iusto nonumes dignissim ad, movet vocent ceteros nec ut. Eu putent utroque ius, ei usu purto doctus, ludus nostrud consectetuer ex pri. Maiorum petentium similique duo id. Sea ex nostro offendit, ius sumo electram theophrastus et. Nam eu dolore aliquid laoreet, ei eos tacimates assueverit inciderint. His deserunt recteque consequat in. Vis mucius virtute consequat ad, suavitate interesset an mei, oporteat temporibus at sea.</p> -->
					</div>
					<div class="about_info">
						<!-- <i class="pe-7s-light"></i>
						<h4>Mission<span>Suas summo id sed, erat erant oporteat cu pri.</span></h4>
						<p>Cum iusto nonumes dignissim ad, movet vocent ceteros nec ut. Eu putent utroque ius, ei usu purto doctus, ludus nostrud consectetuer ex pri. Maiorum petentium similique duo id. Sea ex nostro offendit, ius sumo electram theophrastus et. Nam eu dolore aliquid laoreet, ei eos tacimates assueverit inciderint. His deserunt recteque consequat in. Vis mucius virtute consequat ad, suavitate interesset an mei, oporteat temporibus at sea.</p> -->
					</div>
				</div>
				<!-- /col -->

			</div>
			<!-- /row -->
		</div>
	</div>

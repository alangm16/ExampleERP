
<script>
	var id=<?=$_REQUEST["id"];?>;
</script>
		<div class="container" id="vue-content">
			<div id="wizard_container">
				<form name="example-1" id="wrapped" method="POST">
					<input id="website" name="website" type="text" value="">
					<!-- Leave input above for security protection, read docs for details -->
					<div id="middle-wizard">
						
						<!-- First branch What Type of Project ============================== -->
						<div class="step" data-state="branchtype">
							<div class="question_title">
								<h3>{{proyecto.NOMBRE}}</h3>
								<p>Selection with Branch (First Branch). Web Development have a <strong>Second Branch</strong>.</p>
							</div>
							<div class="row align-items-start">
								<div class="col-lg-12" v-if="acta.length == 0">
									<div class="item">
										<label class=" text-left"><strong>1.1 ACTA CONSTITUTIVA</strong>Postea democritum mnesarchum ne nam, ad vim aperiri tractatos.</label>
										<!-- button para ir a formulario -->
										<div class="text-right" style="display: grid;">
											<a :href="'../crear-acta/'+proyecto.ID" class="btn btn-success">
												<i class="fa fa-plus"></i>
												<span>Iniciar</span>
											</a>
										</div>
										
									</div>
								</div>
								<div class="col-lg-12" v-else>
									<div class="item">
										<label class=" text-left"><strong>1.1 ACTA CONSTITUTIVA</strong>Postea democritum mnesarchum ne nam, ad vim aperiri tractatos.
										<a :href="'../acta/'+proyecto.ID" class="btn btn-success" style="background: darkturquoise; margin-left: 489px;">
												<i class="fa fa-plus"></i>
												<span style="border: none;display: contents;">Revisar</span>
											</a>
									</label>
										<div class="progress">
											<div class="progress-bar" role="progressbar" style="width: 100%;background: darkturquoise;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">100%</div>
										</div>
										
										
									</div>
								</div>
								
							</div>
							<!-- /row-->
							<div class="row align-items-start">
								<div class="col-lg-12">
									<div class="item">
										<label class=" text-left"><strong>3.2 EQUIPO DE BRIGADISTAS (PROTECCIÓN PERSONAL)</strong>Postea democritum mnesarchum ne nam, ad vim aperiri tractatos.</label>
										<!-- button para ir a formulario -->
										<div class="text-right" style="display: grid;">
											<a :href="'../formato/'+proyecto.ID" class="btn btn-success">
												<i class="fa fa-plus"></i>
												<span>Iniciar</span>
											</a>
										</div>
										
									</div>
								</div>
							</div>
							<!-- /row-->
							
						</div>
					</div>
					<!-- /middle-wizard -->
					<!-- /bottom-wizard -->
				</form>
			</div>
			<!-- /Wizard container -->
		</div>
		<!-- /Container -->
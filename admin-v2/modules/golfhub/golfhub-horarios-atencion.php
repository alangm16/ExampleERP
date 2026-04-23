<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" v-clock>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!-- Horarios Generales -->
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#horariosGenerales" data-toggle="tab">
									<span class="nav-icon">
										<i class="far fa-clock"></i>
									</span>
									<span class="nav-text font-size-lg">Horarios Generales</span>
								</a>
							</li>
							<!-- Horarios Especiales -->
							<li class="nav-item mr-3">
								<a class="nav-link" href="#horariosEspeciales" data-toggle="tab">
									<span class="nav-icon">
										<i class="far fa-calendar-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Horarios Especiales</span>
								</a>
							</li>
							<!-- Nueva Vista: Vista de Horarios Especiales -->
							<li class="nav-item mr-3">
								<a class="nav-link" href="#vistaHorariosEspeciales" data-toggle="tab">
									<span class="nav-icon">
										<i class="far fa-eye"></i>
									</span>
									<span class="nav-text font-size-lg">Vista de Horarios Especiales</span>
								</a>
							</li>
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<div class="card-body tab-content" style="padding-top: 0; padding-bottom: 50px">
					<!-- Horarios Generales -->
					<div class="tab-pane show active" id="horariosGenerales">
						<?php require_once("./modules/golfhub/golfhub-registrar-horario.php")?>
					</div>
					<!-- Horarios Especiales -->
					<div class="tab-pane fade" id="horariosEspeciales">
						<?php require_once("./modules/golfhub/golfhub-horario-especiales.php")?>
					</div>
					<!-- Nueva Vista: Vista de Horarios Especiales -->
					<div class="tab-pane fade" id="vistaHorariosEspeciales">
						<?php require_once("./modules/golfhub/golfhub-horarios-especiales-vista.php")?>
					</div>
				</div>
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
</div>
<script src="./modules/golfhub/golfhub-horarios-atencion.js"></script>

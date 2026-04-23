<?php

$permalink = @$_REQUEST["permalink"];
$opts = [
  "http" => [
    "method" => "GET",
    "header" =>
    "token: " . $token . " \r\n"
  ]
];

$curso = get_webinars_webinar($token, $permalink);
//var_dump($curso);
?>
	<!-- Main wrapper -->
	<div class="wrapper" id="wrapper">
		<!-- Start Search Popup -->
		<div class="box-search-content search_active block-bg close__top">
			<form id="search_mini_form" class="minisearch" action="#">
				<div class="field__search">
					<input type="text" placeholder="Search entire store here...">
					<div class="action">
						<a href="#"><i class="zmdi zmdi-search"></i></a>
					</div>
				</div>
			</form>
			<div class="close__wrap">
				<span>close</span>
			</div>
		</div>
		<!-- End Search Popup -->
        <!-- Start Bradcaump area -->
        <div class="ht__bradcaump__area bg-image--5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="bradcaump__inner text-center">
                        	<h2 class="bradcaump-title">Talleres y cursos</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Bradcaump area -->
		<div class="page-blog-details pt--80 pb--45 bg--white">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-12">
						<div class="blog-details content">
							<article class="blog-post-details">
								<div class="post_wrapper">
									<div class="post_header">
										<h1 class="text-center"><?php echo('"'.$curso['NOMBRE'].'"'); ?></h1>
										<div class="post_header">
											<ul class="text-center">
												<li><a><?php echo $curso["DESCRIPCION_CORTA"]; ?></a></li>
											</ul>
										</div>
										<div align="center" class="post-thumbnail">
											<img src="<?php echo $global_public_repo . '/' . $curso["IMAGEN"]; ?>" alt="portfolio images" style="max-width: 500px;">
										</div>
									</div>
								</div>
							</article>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Begin tab content -->
		<div class="container">
			<div class="product__info__detailed">
				<div class="pro_details_nav nav justify-content-start" role="tablist">
				<a class="nav-item nav-link active" data-toggle="tab" href="#nav-details" role="tab">Detalles</a>
				<a class="nav-item nav-link" data-toggle="tab" href="#nav-temario" role="tab">Temario</a>
				<a class="nav-item nav-link" data-toggle="tab" href="#nav-instructores" role="tab">Instructores</a>
				</div>
			<div class="tab__container">
			<!-- Start Single Tab Content -->
				<div class="pro__tab_label tab-pane fade show active" id="nav-details" role="tabpanel">
					<div class="row">
						<div class="col-lg-6 col-12">
							<ul>
								<li><a class="tag-etiquetas"><b>DESCRIPCIÓN</b></a><p> <?php echo $curso["DESCRIPCION_LARGA"]; ?></p></li>
								</br>
								<li><a class="tag-etiquetas"><b>¿QUÉ APRENDERÁS?</b></a><p> <?php echo $curso["QUE_APRENDERAS"]; ?></p></li>
								</br>
								<li><a class="tag-etiquetas"><b>¿POR QUÉ TOMARLO?</b></a><p> <?php echo $curso["PORQUE_TOMARLO"]; ?></p></li>
								</br>
							</ul>
						</div>
						<div class="col-lg-6 col-12">
							<ul>
								<li><a class="tag-etiquetas"><b>DURACIÓN</b></a><p> <?php echo $curso["DURACION"]; ?></p></li>
								</br>
								<li><a class="tag-etiquetas"><b>REQUISITOS</b></a><p> <?php echo $curso["REQUISITOS"]; ?></p></li>
								</br>
								<?php 
								if (sizeof($curso["INSTRUCTORES"])>0) {
									echo '<li><a class="tag-etiquetas"><b>INSTRUCTORES</b></a></li>';
									foreach ($curso['INSTRUCTORES'] as $key => $value) {
									echo '
										<li>◆'. $value["NOMBRE"].'</li>
										';
									}
									echo '</br>';
								}
								?>
									<?php
									if ($curso["COSTOS"]) {
										echo '<li><a class="tag-etiquetas"><b>COSTO</b></a><p> ';
									 	foreach ($curso["COSTOS"] as $key => $value) {
									 		echo '$'.$value["COSTO"];
									 	}
									 	echo '</p></li>
									 	</br>';
									 } 
									?>
								<li><a class="tag-etiquetas"><b>TEMAS</b></a><p> <?php echo sizeof($curso['TEMARIO']);?></p></li>
								</br>
								<li><a class="tag-etiquetas"><b>PRÓXIMA FECHA</b></a><p>
								<?php
								if ($curso['PROXIMA_FECHA']['FECHA_INICIO'] == NULL){
                    			echo "Sin fechas próximas"; }else{
                    			echo $curso['PROXIMA_FECHA']['FECHA_INICIO'];
                    			}
                    			?>
                    			</p></li>
                    			</br>
							</ul>
						</div>
					</div>
					<div class="container">
						<div class="row">
								<div  style="text-align:center;" class="course-widget course-info tag-margin" >
				                  <video width="90%" height="400" controls>
				                    <source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/mp4">
				                    <source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/mp4">
				                    <source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/ogg">
				                    Your browser does not support the video tag.
				                  </video>
				                </div>
							</div>
						</div>
					<div class="box-tocart d-flex">
						<?php
						echo '
						<div class="addtocart__actions tag-margin" align="center">
						<a class="btn btn-success btn-icon" target="_blank" href="https://wa.me/+5215623871644?text=Hola... me interesa inscribirme al curso: '.$curso["NOMBRE"].' con precio: $'.$curso['COSTO']["COSTO"].'">
						<i class="fab fa-whatsapp"></i>	
						Inscribirme
						</a>
						</div>'
						?>
										
					</div>	
				</div>
				<!-- End Single Tab Content -->
				<!-- Start Single Tab Content -->
				<div class="pro__tab_label tab-pane fade" id="nav-temario" role="tabpanel">
					<div class="review__attribute">
						<?php
						if (sizeof($curso["TEMARIO"])>0) {
						echo '<div class="tag-margin">';
							foreach ($curso["TEMARIO"] as $key => $tema) {
							echo '
							<h3><a class="tag-etiquetas" >'.$tema["NOMBRE"].'</a></h3>
							<div class="review__ratings__type d-flex">
								<div class="review-ratings">
									<div class="rating-summary d-flex">
										<span>'.$tema["DESCRIPCION"].'</span>
									</div>
								</div>
							</div>	
							';
						}
						echo '</div>';
						} else {
							echo '
							<div class="tag-margin">
							<h3><a>No hay temas por el momento</a></h3>
							</div>';
						}
						?>	
					</div>
				</div>
				<!-- End Single Tab Content -->
				<!-- Start instructores -->
				<div class="pro__tab_label tab-pane fade" id="nav-instructores" role="tabpanel">
					<div class="review__attribute">
						<?php
						if (sizeof($curso["INSTRUCTORES"])>0) {
						foreach ($curso["INSTRUCTORES"] as $key => $instructores) {
							echo '
							<div class="row">
								<div class="col-lg-4 col-md-4">
                      					<img style="min-width: 70%; max-width: 70%; height: auto; padding: 10px;" src="'.$global_public_repo.'/'.$instructores['FOTO'].'" alt="" class="img-fluid">
                  				</div>
								<div class="col-lg-8 col-12">
								<h3><a class="tag-etiquetas">'.$instructores["NOMBRE"].'</a></h3>
								</br>
								<span><a class="tag-etiquetas">TÍTULO PROFESIONAL: </a>'.$instructores["TITULO_PROFESIONAL"].'</span>
								<span>'.$instructores["DESCRIPCION"].'</span>
								</div>
							</div>	
							';
						}
					} else {
						echo '
						<div class="tag-margin">
						<h3><a>No hay instructores asignados por el momento</a></h3>
						</div>';
					}

						?>	
					</div>
				</div>
				<!-- End instructores -->
			</div>
		</div>
	</div>
</div>
<!-- //Main wrapper -->
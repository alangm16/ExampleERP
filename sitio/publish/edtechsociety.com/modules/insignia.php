<?php


// var_dump($full_badge);

?>

<section class="intro-section">
	<div class="patern-layer-one paroller" data-paroller-factor="0.40" data-paroller-factor-lg="0.20" data-paroller-type="foreground" data-paroller-direction="vertical" style="background-image: url(images/icons/icon-1.png)"></div>
	<div class="patern-layer-two paroller" data-paroller-factor="0.40" data-paroller-factor-lg="-0.20" data-paroller-type="foreground" data-paroller-direction="vertical" style="background-image: url(images/icons/icon-2.png)"></div>
	<div class="circle-one"></div>
	<div class="auto-container">
		
		<div class="inner-container">
			<div class="row clearfix">

				<!-- Video Column -->
				<div class="video-column col-lg-4 col-md-12 col-sm-12">
					<div class="inner-column sticky-top">
						
						<img src="<?php echo $img_insignia; ?>" style="width: 170px; margin: 25px;">
						<br>
						<h3 style="line-height: 1em;"><?php echo $full_badge->NOMBRE; ?></h3>
						<br><br>
						<h5>Emisor: <?php echo $full_badge->EMISOR; ?></h5>
						
						<!-- <a href="#" class="theme-btn btn-style-three"><span class="txt">Add To Cart <i class="fa fa-angle-right"></i></span></a>
						<a href="#" class="theme-btn btn-style-two"><span class="txt">Buy Now <i class="fa fa-angle-right"></i></span></a> -->
					</div>
				</div>
				
				<!-- Content Column -->
				<div class="content-column col-lg-8 col-md-12 col-sm-12">
					<div class="inner-column">
						
						<!-- Intro Info Tabs-->
						<div class="intro-info-tabs">
							<!-- Intro Tabs-->
							<div class="intro-tabs tabs-box">
							
								<!--Tabs Container-->
								<div class="tabs-content">
									
									<!--Tab / Active Tab-->
									<div class="tab active-tab" id="prod-overview">
										<div class="content">
											
											<!-- Cource Overview -->
											<div class="course-overview">
												<div class="inner-box">
													<h4><?php echo $full_badge->NOMBRE; ?></h4>
													<?php echo $full_badge->DESCRIPCION; ?>
													<br>
													<strong>Objetivos </strong>
													<br>
													<?php echo $full_badge->OBJETIVOS; ?>

													<h3>MISIONES</h3>
													<ul class="review-list">
													<?php
														for ($i=0; $i < count($full_badge->MISIONES) ; $i++) {
															echo '<li>'.$full_badge->MISIONES[$i]->NOMBRE.'</li>';
														}
													?>
													</ul>
												</div>
											</div>
											
										</div>
									</div>
									
								</div>
							</div>
						</div>
						
					</div>
				</div>
				
			</div>
		</div>
	
	</div>
</section>
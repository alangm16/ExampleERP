<footer class="page_footer theme_footer ds ms parallax section_padding_top_90 section_padding_bottom_50">
				<div class="container">
					<div class="row">
						<div class="col-md-3 col-sm-6 to_animate" data-animation="scaleAppear">
							<div class="widget widget_text topmargin_20">
								<p class="bottommargin_30">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["FOOTER"]["imagen-principal"][0]; ?>" alt="">
								</p>
								<p class="bottommargin_25">
								<?php echo $SECCIONES["FOOTER"]["descripcion"][0]; ?>
								</p>
								<div class="page_social_icons inline-block darklinks">
								<?php if( json_decode($SECCIONES["FOOTER"]["facebook"][0],true)["link"]): ?>
								<a class="social-icon soc-facebook" href="<?php echo json_decode($SECCIONES["FOOTER"]["facebook"][0],true)["link"]; ?>" title="Facebook"></a>
									<?php else: ?>
									<?php endif; ?>
									<?php if( json_decode($SECCIONES["FOOTER"]["twitter"][0],true)["link"]): ?>
										<a class="social-icon soc-twitter" href="<?php echo json_decode($SECCIONES["FOOTER"]["twitter"][0], true)["link"]; ?>" title="Twitter"></a>
									<?php else: ?>
									<?php endif; ?>
									<?php if( json_decode($SECCIONES["FOOTER"]["google"][0],true)["link"]): ?>
										<a class="social-icon soc-google" href="<?php echo json_decode($SECCIONES["FOOTER"]["google"][0], true)["link"]; ?>" title="Google"></a>
									<?php else: ?>
									<?php endif; ?>		
									<?php if( json_decode($SECCIONES["FOOTER"]["linkedin"][0],true)["link"]): ?>
										<a class="social-icon soc-linkedin" href="<?php echo json_decode($SECCIONES["FOOTER"]["linkedin"][0], true)["link"]; ?>" title="LinkedIn"></a>
									<?php else: ?>
									<?php endif; ?>				
						
								</div>
							</div>
						</div>
						<div class="col-md-3 col-sm-6 to_animate" data-animation="scaleAppear">
							<div class="widget widget_text topmargin_25">
								<h4 class="text-uppercase bottommargin_20"><?php echo $SECCIONES["FOOTER"]["encabezado-1"][0]; ?></h4>
								<div class="media">
									<div class="media-left">
										<i class="fa fa-map-marker highlight fontsize_18"></i>
									</div>
									<div class="media-body">
									<?php echo $SECCIONES["FOOTER"]["encabezado-1-location"][0]; ?>
									</div>
								</div>
								<div class="media">
									<div class="media-left">
										<i class="fa fa-phone highlight fontsize_18"></i>
									</div>
									<div class="media-body">
									<?php echo $SECCIONES["FOOTER"]["encabezado-1-contact1"][0]; ?>
										<br> <?php echo $SECCIONES["FOOTER"]["encabezado-1-contact2"][0]; ?>
									</div>
								</div>
								<div class="media">
									<div class="media-left">
										<i class="fa fa-envelope highlight fontsize_18"></i>
									</div>
									<div class="media-body greylinks">
										<a href="#"><span class="__cf_email__" data-cfemail="1e7b707b6c79675e6d6b6e6e716c6a307d7173"><?php echo $SECCIONES["FOOTER"]["encabezado-1-email1"][0]; ?></span></a>
										<br>
										<a href="#"><span class="__cf_email__" data-cfemail="f0959e95829789b0999e969fde939f9d"><?php echo $SECCIONES["FOOTER"]["encabezado-1-email2"][0]; ?></span></a>
									</div>
								</div>
							</div>

						</div>
						<div class="col-md-3 col-sm-6 to_animate" data-animation="scaleAppear">
							<div class="widget widget_twitter topmargin_25">
								<h4 class="text-uppercase bottommargin_20"><?php echo $SECCIONES["FOOTER"]["encabezado-2"][0]; ?></h4>
									<?php if($SECCIONES["FOOTER"]["encabezado-2"][0]): ?>
										<h4 class="text-uppercase bottommargin_20"><?php echo $SECCIONES["FOOTER"]["encabezado-2"][0]; ?></h4>
										<div ><?php echo $SECCIONES["FOOTER"]["encabezado-2-feed"][0]; ?></div>
									<?php else: ?>
									<?php endif; ?>		
							</div>
						</div>
						<!-- <?php var_dump($SECCIONES) ?> -->
						<div class="col-md-3 col-sm-6 to_animate" data-animation="scaleAppear">
							<div class="widget widget_slider topmargin_25">						
							<?php if($SECCIONES["FOOTER"]["encabezado-3"][0]): ?>
                                <h4 class="widget-title text-uppercase"><?php echo $SECCIONES["FOOTER"]["encabezado-3"][0]; ?></h4>
								<div class="owl-carousel topmargin_30" data-nav="false" data-dots="true" data-loop="true" data-autoplay="true" data-items="1" data-responsive-lg="1" data-responsive-md="1" data-responsive-sm="1" data-responsive-xs="1">
									<div class="vertical-item">
										<div class="item-media">
											<img src="<?php echo $global_public_repo . '/' . $SECCIONES["FOOTER"]["encabezado-3-img1"][0]; ?>" alt="">
											<div class="media-links middle-links type2">
												<div class="links-wrap">
													<a class="p-view prettyPhoto" title="" data-gal="prettyPhoto[gal]" href="assets/images/gallery/07.jpg"></a>
													<a href="#" class="p-like"></a>
													<a class="p-link" href="gallery-single.html"></a>
												</div>
											</div>
										</div>
									</div>
									<div class="vertical-item">
										<div class="item-media">
											<img src="<?php echo $global_public_repo . '/' . $SECCIONES["FOOTER"]["encabezado-3-img2"][0]; ?>" alt="">
											<div class="media-links middle-links type2">
												<div class="links-wrap">
													<a class="p-view prettyPhoto" title="" data-gal="prettyPhoto[gal]" href="assets/images/gallery/08.jpg"></a>
													<a href="#" class="p-like"></a>
													<a class="p-link" href="gallery-single.html"></a>
												</div>
											</div>
										</div>
									</div>
									<div class="vertical-item">
										<div class="item-media">
											<img src="<?php echo $global_public_repo . '/' . $SECCIONES["FOOTER"]["encabezado-3-img3"][0]; ?>" alt="">
											<div class="media-links middle-links type2">
												<div class="links-wrap">
													<a class="p-view prettyPhoto" title="" data-gal="prettyPhoto[gal]" href="assets/images/gallery/09.jpg"></a>
													<a href="#" class="p-like"></a>
													<a class="p-link" href="gallery-single.html"></a>
												</div>
											</div>
										</div>
									</div>


								</div>
                                    <?php else: ?>
                                    <?php endif; ?> 	
							</div>
						</div>
					</div>
				</div>
			</footer>

			<section class="page_copyright ds ms parallax table_section section_padding_25">
				<div class="container copyright">
					<div class="row">
						<div class="col-sm-12 text-center">
							<p class="darklinks fontsize_12">
								<a href="../index.htm">Vindgroup 2022</a>
							</p>
						</div>
					</div>
				</div>
			</section>
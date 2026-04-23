        <!-- subheader start -->
		<div class="cg__subHeader">
			<div class="cg__subHeader-overlay cg__bg-overlay"></div>
			<div class="cg__subHeader-img" style="background-image: url('assets/images/subheader_01.jpg')"></div>
			<div class="cg__subHeader-contentWrapp">
				<div class="container cg__container">
					<div class="row">
						<div class="col-sm-6">
							<ul class="cg__breadcrumbs">
								<li><a href="index.html">HOME</a></li>
								<li>REQUEST A QUOTE</li>
							</ul><!--/.-->
						</div><!--/.-->
						<div class="col-sm-6">
							<div class="cg__subheader-title cg__text--right">
								<h2 class="cg__elem--white">Request a Quote</h2>
							</div>
						</div><!--/.col-sm-6-->
					</div><!--/.row-->
				</div><!--/.container-->
			</div><!--/.cg__subHeader-contentWrapp-->
			<div class="cg__bottom-mask">
				<svg class="cg__svgmask" width="2700px" height="57px" viewbox="0 0 2700 57" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
					<polygon fill="#fff" style="fill:#fff" class="bmask-bgfill" points="0 57 0 0 1350 55.5 2700 0 2700 57"></polygon>
				</svg>
			</div><!--/.cg__bottom-mask-->
		</div><!--/.cg__subHeader-->
		<!-- subheader end -->
        
        <!-- contact section start -->
        <div class="cg__pageSection">
			<div class="container cg__container">
				<div class="row">
					<div class="col-md-6 col-sm-12 col-xs-12">
						<div class="cg__contactBlock cg__text--left">
							<h2><?php echo $SECCIONES["REQUEST-QUOTE"]["cita-titulo"][0]; ?></h2>
							<span class="cg__symbol"><span></span></span>
							<p><?php echo $SECCIONES["REQUEST-QUOTE"]["cita-desc"][0]; ?></p>
						</div>
						<div class="cg__iconsContainer">
							<div class="row">
								<?php
								for ($i=0; $i < 4; $i++) { 
									echo '<div class="col-md-6 col-sm-6">
												<div class="cg__iconBox cg__iconBox--style3">
													<div class="cg__iconBox-inner cg__text--left">
														<div class="cg__iconbox-iconWrapper">
															<img style="width: 60px;height: 60px" src="'.$global_public_repo . '/' . $SECCIONES["REQUEST-QUOTE"]["cita-ventaja-icon"][$i].'">
														</div>
														<div class="cg__iconbox-contentWrapper">
															<div class="cg__iconbox-titleWrapper">
																<h3 class="cg__iconbox-title">'.$SECCIONES["REQUEST-QUOTE"]["cita-ventaja-titulo"][$i].'</h3>
															</div>
															<div class="cg__iconbox-descWrapper">
																<p class="cg__iconbox-desc">
																	'.$SECCIONES["REQUEST-QUOTE"]["cita-ventaja-desc"][$i].'
																</p>
															</div>
														</div>
													</div>
												</div>
											</div>';
									if ($i == 1) {
										echo '<div class="col-md-12 col-sm-12"></div>';
									}
								}
								?>
							</div><!--/.row-->
						</div><!--/.cg__iconsContainer-->
					</div><!--/.col-md-6 col-sm-12 col-xs-12-->
					<div class="col-md-6 col-sm-12 col-xs-12">
						<div class="cg__contactForm-container">
							<div class="cg__contact-titleBlock cg__text--center">
								<h4>REQUEST A QUICK QUOTE</h4>
							</div>
							<!-- contact form start -->
							<form action="PATH_TO_YOUR_FORM/contactForm.php" class="cg__contactForm row" method="post">
								<div class="col-sm-6">
									<div class="cg__form-component">
										<input type="text" id="your_name" name="your_name" placeholder="Your Name">
										<label for="your_name">Your Name</label>
									</div><!--/.cg__form-component-->
								</div><!--/.col-sm-6-->
								<div class="col-sm-6">
									<div class="cg__form-component">
										<input type="text" id="subject" name="subject" placeholder="Subject">
										<label for="subject">Subject</label>
									</div><!--/.cg__form-component-->
								</div><!--/.col-sm-6-->
								<div class="col-sm-6">
									<div class="cg__form-component">
										<input type="email" id="email" name="email" placeholder="E-Mail Address">
										<label for="email">E-Mail Address</label>
									</div><!--/.cg__form-component-->
								</div><!--/.col-sm-6-->
								<div class="col-sm-6">
									<div class="cg__form-component">
										<input type="text" id="phone" name="phone" placeholder="Phone">
										<label for="phone">Phone</label>
									</div><!--/.cg__form-component-->
								</div><!--/.col-sm-6-->
								<div class="col-sm-12">
									<div class="cg__form-component">
										<select name="service" id="select_element">
											<option value="1">Service 1</option>
											<option value="2">Service 2</option>
											<option value="3">Service 3</option>
											<option value="3">Service 4</option>
											<option value="3">Service 5</option>
										</select>
										<label for="select_element">Service:</label>
									</div><!--/.cg__form-component-->
								</div><!--/.col-sm-12-->
								<div class="col-sm-12">
									<div class="cg__form-component">
										<textarea id="message" name="message" cols="40" rows="6" placeholder="Message"></textarea>
										<label for="message">Message:</label>
									</div><!--/.cg__form-component-->
								</div><!--/.col-sm-12-->
								<div class="col-sm-12">
									<div class="js-cf-message"></div>
									<input type="hidden" name="cf_type" value="cf_1">
									<input type="hidden" value="YOUR_REDIRECT_LINK" class="cg__redirect-to">
								</div><!--/.col-sm-12-->
								<div class="col-sm-12">
									<button class="cg__submitBtn" type="submit">Send message</button>
								</div><!--/.col-sm-12-->
							</form>
							<!-- contact form end -->
						</div><!--/.cg__contactForm-container-->
					</div><!--/.col-md-6 col-sm-12 col-xs-12-->
				</div><!--/.row-->
			</div><!--/.container-->
		</div><!--/.cg__contactSection-->
		<!-- contact section end -->
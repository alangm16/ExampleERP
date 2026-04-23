<style>
	.custom-button {
		width: auto;
		padding: 0px 20px;
		font-size: 16px;
	}
</style>
<script>
	$("#requestForm").validate({
		rules: {
			name: {
				maxlength: 40  // Establece el límite a 40 caracteres para el campo "name"
			}
		},
		messages: {
			name: {
				maxlength: "Por favor, ingresa no más de 40 caracteres."
			}
		}
	});
	document.addEventListener("DOMContentLoaded", function() {
		const video = document.getElementById("myVideo");
		video.addEventListener("click", function() {
		if (video.paused) {
			video.play();
		} else {
			video.pause();
		}
		});
	});
</script>
<div id="vue-content">			<!-- HERO-24
			============================================= -->	
			<section id="hero-24" class="bg--fixed hero-section">
				<div class="container">	
					<div class="row d-flex align-items-center">

						<!-- HERO TEXT -->
						<div id="inicio1" class="col-md-6 col-lg-7" >
							<div class="hero-24-txt color--white wow animate__animated animate__fadeInRight">
							<img width="320px" style="margin-bottom:15px;" src="<?php echo $ref_rel;?>assets/images/logo-white.png">

                            <div class="bottoms-top">
                                <p class="bottom-top">Online</p>
                                <p class="bottom-top">4 de Marzo</p>
                                <p class="bottom-top">5:00pm</p>
                             </div>
								<!-- Title -->
								<h3 class="titu1">Estrategias Digitales</h3>
								<h5 class="subt1">Para Gerentes, Directores y Dueños</h5>

								<!-- Text -->
								<p class="p-lg">
									Webinar gratuito diseñado para personas que buscan entender cómo la transformación digital puede impulsar el crecimiento y aumentar la rentabilidad de sus empresas.
									<ul style="margin-top: 20px;">
										<li><strong>Fecha:</strong> Martes 4 de Marzo de 2025</li>
										<li><strong>Hora:</strong> 5pm hora de la CDMX</li>
										<li><strong>Duración:</strong> 60 minutos</li>
										<li><strong>Modalidad:</strong> Online</li>
									</ul>  
								</p> 

								<!-- Users -->
								<div class="users">
									<img src="<?php echo $ref_rel;?>assets/images/customer-avatar.svg" alt="user-avatars">	
									<p>Con la confianza de más de 120 </br>clientes y marcas en todo LATAM</p>
								</div>

							</div>
						</div>	<!-- END HERO TEXT -->	


						<!-- HERO REQUEST FORM -->
                       
						<div id="inicio2" class="col-md-6 col-lg-5" >
							<div id="hero-24-form" class="r-08 block--shadow wow animate__animated animate__fadeInLeft">

								<!-- Title -->
								<h5 style="font-size:font-size: 1.425rem;" class="h5-lg" >Registrate al Webinar Gratis</h5>

								<div id="formdes">
                                <p style="max-width:20%; font-size: .8rem;"><strong >Webinar</strong></p>
								<p style="max-width:80%; margin-left: 65px; font-size: .8rem;"> Quedan {{limite}} lugares</p>
                                </div>

								<!-- Form -->
								<form @submit.prevent="enviar_mensaje" id="requestForm" name="requestForm" class="row request-form">

                                    <!-- Form Input -->
									<div class="col-md-12">
										<input id="contact-name" type="text" ref="contactName" class="form-control" placeholder="Nombre completo*" autocomplete="off" required maxlength="40"> 
									</div>
					                     
					                <!-- Form Input -->       
					                <div class="col-md-12">
					                	<input id="contact-email" type="email" name="email" class="form-control email" ref="contactEmail" placeholder="mail@example.com*" autocomplete="off" required=""> 
					                </div>
                                    <div class="col-md-12">
					                	<input class="form-control tel"  id="contact-phone" name="phone"  ref="contactPhone" type="tel" placeholder="(999) 999-999" required=""> 
					                </div>
									<div class="col-md-12" style="margin-bottom:20px; text-align: justify;">
										<label>
											<input type="checkbox" class="input-check" style="display:inline;" id="terminos-condiciones" name="tyc"  ref="tyc" required>
											Confirmo que he leído, acepto y entiendo los 
											<a href="https://clevercloud.mx/terminos" target="_blank">términos y condiciones,</a> 
											así como el 
											<a href="https://clevercloud.mx/politicas" target="_blank">aviso de privacidad</a> 
										</label>
									</div>


					                <!-- Form Button -->
					                <div class="col-md-12 form-btn">  
					                	<button style="background: linear-gradient(to right, #0047bb, #ff9e1b);" type="submit" name="submit-form" class="btn r-06 btn--theme hover--theme submit">Regístrate ahora</button>
					                </div>
					                                                              
					                                              
					            </form>
                                <div class="gift">
                                    <img style="width:50px;" src="<?php echo $ref_rel;?>assets/images/gift.png">
                                    <p>Únete al webinar ahora y recibe el e-book "innovación Empresarial Digital", de forma gratuita en tu correo.</p>
                                </div>
						    </div>	<!-- END FORM -->
						</div>	<!-- END HERO REQUEST FORM -->



					</div>    <!-- End row --> 	
				</div>	   <!-- End container --> 


				<!-- WAVE SHAPE BOTTOM -->	
				<div class="wave-shape-bottom">
					<svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 1440 165"><path fill-opacity="1" d="M0,160L120,154.7C240,149,480,139,720,128C960,117,1200,107,1320,101.3L1440,96L1440,320L1320,320C1200,320,960,320,720,320C480,320,240,320,120,320L0,320Z"></path></svg>
				</div>


			</section>	<!-- END HERO-24 -->	


			<!-- FAQs-2
			============================================= -->
			<section id="faqs-3" class="pt-100 faqs-section division">				
				<div class="container">


					<!-- SECTION TITLE -->	
					<div class="row justify-content-center">	
						<div class="col-md-9">
							<div class="section-title mb-70">		

								<!-- Title -->	
								<h3 class="h2-xl">Estrategias Digitales para tu Negocio</h3>	
									
							</div>	
						</div>
					</div>
				</div>	   <!-- End container -->		
			</section>	<!-- END FAQs-2 -->

      <!-- IMAGE CONTENT
			============================================= -->
			<section class="pt-100 ct-05 ct-05-img content-section division" style="margin-top:-50px;" >
				<div class="container">					
					<div class="row">	
						<div class="col" style="align-items:center;">
                            <div class="bc-2-img video-preview  wow animate__animated animate__fadeInLeft" style="align-items:center;">		
								
							  <div class="videoframe">
							  	<video class="video-popup4"  id="myVideo" controls style="width:100%; align-items:center;" :src="global_repo+'/public/2024111111503603ba5779f10eb3cb014eaf88a6f138a5.mp4'"></video>	
							  </div>
              
                            </div>	
						</div>
					</div>					
				</div>	  
			</section>	<!-- END IMAGE CONTENT -->

			<!-- DIVIDER LINE -->
			<hr style="margin-top:80px;"class="divider">

            <!-- ABOUT-2
			============================================= -->
			<section id="about-2" class="inner-page-hero about-section division">
				<div class="container">
					<div class="row">	


						<!-- ABOUT TITLE -->
						<div class="col-md-6">
							<div class="about-2-title wow animate__animated animate__fadeInRight">


					 			<!-- Title -->	
								<h2>¿A quién puede interesar?</h2>

							</div>
						</div>


						<!-- ABOUT TEXT -->
						<div class="col-md-6">
							<div class="about-2-txt wow animate__animated animate__fadeInLeft">

								<!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Líderes de grandes empresas
								</p>
                                <!--class="fa-solid fa-check" style="color:#7bcd47;"></i> Dueños de pequeños y medianos negocios
								</p>
                                <!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Directores y/o gerentes de cualquier área
								</p>
                                <!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Consultores de negocio
								</p>
                                <!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Emprendedores
								</p>

								

							</div>
						</div>	<!-- END ABOUT TEXT -->	


					</div>    <!-- End row -->	
				</div>	   <!-- End container -->	
			</section>	<!-- END ABOUT-2 -->

            <!-- DIVIDER LINE -->
			<hr style="margin-top:60px;"class="divider">


            <!-- ABOUT-2
			============================================= -->
			<section id="about-2" class="inner-page-hero about-section division">
				<div class="container">
					<div class="row">	


						<!-- ABOUT TITLE -->
						<div class="col-md-6">
							<div class="about-2-title wow animate__animated animate__fadeInRight">
					 			<!-- Title -->	
								<h2>¿Qué aprenderás?</h2>

							</div>
						</div>


						<!-- ABOUT TEXT -->
						<div class="col-md-6">
							<div class="about-2-txt wow animate__animated animate__fadeInLeft">

								<!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Qué es la transformación digital y por qué es clave para el crecimiento empresarial. Las fases del proceso de transformación digital y cómo aplicarlas en tu empresa.
								</p>
                                <!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Cómo alinear la tecnología con la estrategia de tu negocio para maximizar resultados.
								</p>
                                <!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> El papel del liderazgo y la estrategia en la transformación digital, más allá de la tecnología.
								</p>
                                <!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Casos prácticos y ejemplos reales de empresas que han implementado exitosamente la
                                transformación digital.
								</p>
                                <!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Cómo identificar las áreas de tu empresa que más se beneficiarán de la digitalización.
								</p>
                                <!-- Text -->	
								<p><i class="fa-solid fa-check" style="color:#7bcd47;"></i> Cómo planificar una inversión tecnológica que se ajuste al crecimiento y necesidades de tu empresa.
								</p>
								<p style="margin-top:50px;">¡Prepárate para una experiencia en vivo e interactiva! En este evento, te ofrecemos una oportunidad única para despejar todas tus dudas.
								</p>

							</div>
						</div>	<!-- END ABOUT TEXT -->	
					</div>    <!-- End row -->	
				</div>	   <!-- End container -->	
			</section>	<!-- END ABOUT-2 -->

            
			<!-- INTEGRATIONS-4
			============================================= -->
			<section id="integrations-4" style="margin-top:-100px;" class="pt-100 integrations-section division">
				<div class="container">

					<!-- MORE BUTTON -->
					<div class="row">
						<div class="col">
							<div class="more-btn text-center mt-30 wow animate__animated animate__fadeInUp">	
								<a href="integrations-1.html"  style="background: linear-gradient(to right, #0047bb, #ff9e1b);" class="btn r-06 btn--tra-black hover--theme">Regístrate ahora</a>
							</div>	
						</div>
					</div>


				</div>     <!-- End container -->
			</section>	<!-- END INTEGRATIONS-4 -->


            
			<!-- BOX CONTENT
			============================================= -->
			<section class="pt-100 bc-01 ws-wrapper content-section">
				<div class="container">
					<div class="bc-01-wrapper bg--01 bg--fixed r-16">
						<div class="section-overlay bg--fixed">
							<div class="row d-flex align-items-center">
                                
								<!-- IMAGE BLOCK -->
								<div class="col-md-6 order-first order-md-2">
									<div class="img-block right-column wow animate__animated animate__fadeInLeft">
										<img class="img-fluid lt-img" src="<?php echo $ref_rel;?>assets/images/polo.png" alt="content-image">
										<img class="img-fluid dt-img" src="<?php echo $ref_rel;?>assets/images/polo.png" alt="content-image">
									</div>
								</div>
								<!-- TEXT BLOCK -->	
								<div class="col-md-6 order-last order-md-2">
									<div class="txt-block left-column wow animate__animated animate__fadeInRight">

										<!-- Section ID -->	
						 				<span class="section-id">NUESTRO PONENTE Y FUNDADOR</span>

										<!-- Title -->	
										<h2>Hipólito Ruiz</h2>

										<!-- Text -->	
										<p>Hipólito Ruiz (Polo) es un Ingeniero de Software con más de 14 años de experiencia en el desarrollo de soluciones tecnológicas en la nube y la ingeniería de datos. Ha liderado proyectos globales para empresas como Clever Cloud y Nielsen, donde ha diseñado e implementado plataformas SaaS y soluciones de procesamiento de datos a gran escala. Su pasión por la tecnología lo ha llevado a fomentar la adopción de metodologías ágiles y compartir su conocimiento sobre cómo la tecnología puede mejorar el valor empresarial.
										</p>
										<!-- Text -->	
										<p class="mb-0">Con una sólida formación en Ingeniería en Computación por el ITAM, Polo ha sido reconocido en varias ocasiones por su excelencia técnica y liderazgo. Su enfoque está orientado en construir soluciones escalables y eficientes que transformen los procesos empresariales, siempre buscando aprender y compartir nuevas formas de innovar.
										</p>

									</div>
								</div>	<!-- END TEXT BLOCK -->	


							</div>   <!-- End row -->	
						</div>    <!-- End section overlay -->	
					</div>    <!-- End content wrapper -->
				</div>     <!-- End container -->	
			</section>	<!-- END BOX CONTENT -->




			<!-- FAQs-2
			============================================= -->
			<section id="faqs-2" class="pt-100 faqs-section division">				
				<div class="container">


					<!-- SECTION TITLE -->	
					<div class="row justify-content-center">	
						<div class="col-md-9">
							<div class="section-title mb-70">		

								<!-- Title -->	
								<h2 class="h2-xl">Preguntas Frecuentes</h2>	

								<!-- Text -->	
								<p class="p-xl">Preguntas frecuentes acerca del webinar</p>
									
							</div>	
						</div>
					</div>


					<!-- FAQs-2 QUESTIONS -->	
					<div class="faqs-2-questions">
						<div class="row row-cols-1 row-cols-lg-2">
						

							<!-- QUESTIONS HOLDER -->
							<div class="col">
								<div class="questions-holder left-column">


									<!-- QUESTION #1 -->
									<div  class="question wow animate__animated animate__fadeInUp" >

										<!-- Question -->
										<h6 style="min-height:72px;" class="h6-xl">¿Cuánto tiempo durará el webinar?</br> </h6>

										<!-- Answer -->
										<p>Aproximadamente 60 minutos.
										</p>

									</div>	<!-- END QUESTION #1 -->


									<!-- QUESTION #2 -->					
									<div class="question wow animate__animated animate__fadeInUp">

										<!-- Question -->
										<h6 class="h6-xl">¿Se proporcionarán recursos adicionales
                                        o materiales descargables?</h6>

										<!-- Answer -->
										<p>
											Si, un eBook de Estrategias Digitales completamente gratis.
										</p>

									</div>	<!-- END QUESTION #2 -->

								</div>
							</div>	<!-- END QUESTIONS HOLDER -->


							<!-- QUESTIONS HOLDER -->
							<div class="col">
								<div class="questions-holder right-column">


									<!-- QUESTION #3 -->					
									<div class="question wow animate__animated animate__fadeInUp">

										<!-- Question -->
										<h6 class="h6-xl">¿Es necesario tener experiencia previa en el tema?</h6>

										<!-- Answer -->
										<p>
											No, la sesión se enfocará en un introducción al tema con un lenguaje claro para Líderes de Negocio.
										</p>

										</ul>

									</div>	<!-- END QUESTION #3 -->

								
									<!-- QUESTION #4 -->					
									<div class="question wow animate__animated animate__fadeInUp">

										<!-- Question -->
										<h6 class="h6-xl">¿Habrá una sesión de preguntas y respuestas al final?</h6>

										<!-- Answer -->
										<p>¡Por supuesto! Al final dejaremos un espacio para que resuelvas todas tus dudas.
										</p>

									</div>	<!-- END QUESTION #4 -->


								</div>
							</div>	<!-- END QUESTIONS HOLDER -->


						</div>	<!-- End row -->
					</div>	<!-- END FAQs-2 QUESTIONS -->	
				</div>	   <!-- End container -->		
			</section>	<!-- END FAQs-2 -->




			<!-- BANNER-2
			============================================= -->
			<section id="banner-2" class="pt-100 banner-section">
				<div class="container">


					<!-- BANNER-2 WRAPPER -->
					<div class="banner-2-wrapper r-16">
						<div class="banner-overlay ba--03 bg--fixed">
							<div class="row justify-content-center">


								<!-- BANNER-2 TEXT -->
								<div class="col-md-9 col-lg-8">
									<div class="banner-2-txt color--white">

										<!-- Title -->	
										<h2 class="h2-xl">¡Únete al Webinar </br>
                                        Hoy Mismo!</h2>

										<!-- Text -->
										<p class="p-xl">¡Regístrate gratis! Cupo limitado.</p>

										<!-- Button -->
										<a href="#hero-24"  style="background: linear-gradient(to right, #0047bb, #ff9e1b);" class="btn btn-md r-06 btn--theme hover--tra-white">Regístrate ahora</a>

										<!-- Button Text -->
										<p class="p-sm btn-txt ico-15">
											<span class="flaticon-check-1"></span> Evento gratuito. Marca tu calendario
										</p>

									</div>
								</div>	<!-- END BANNER-2 TEXT -->


							</div>   <!-- End row -->	
						</div>   <!-- End banner overlay -->	
					</div>    <!-- END BANNER-2 WRAPPER -->


				</div>     <!-- End container -->	
			</section>	<!-- END BANNER-2 -->


        </div>
</div>  



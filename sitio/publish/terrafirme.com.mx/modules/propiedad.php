<script type="text/javascript">
	<?php
		if(!$ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ACTIVO"]){
			echo 'window.location.replace("../home");';
		}
	?>		
</script>
<?php 	
echo "<script>localStorage.setItem('tempItem', JSON.stringify(".json_encode($ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"])."))</script>";
echo "<script>localStorage.setItem('tempItems', JSON.stringify(".json_encode($ECOMMERCE_PRODUCTO["PRODUCTOS_SIMILARES"])."))</script>";
 ?>
<script type="text/javascript">
	<?php echo "var id_propiedad = '" . $id . "';"; ?>
	const nombre_propiedad = `<?=$nombre_propiedad?>`;
</script>

<div ng-controller="propiedad_controller" ng-init="init();">
	<!-- Titlebar
		================================================== -->

		<div id="titlebar" class="property-titlebar margin-bottom-0">	
		
			<div class="container">
				<div class="row"> 
					<div class="col-md-12">
					<div class="precio-insignia">
		              <div id="propiedad-precio-tipo">
			          <div class="precio-etiqueta">
		               <div class="propiedad-precio" style="font-weight: 500; margin-top: -20px;">$<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO"] . " " .$ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["MONEDA"]; ?></div>
					  </div>

					  <div class="insignias">
						<span class="propiedad-insignia" style="font-weight: 500; margin-top: -20px;"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?></span>
						<span class="propiedad-insignia-gris" style="font-weight: 500; margin-top: -20px;"><?php echo $ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["tipo-propiedad"]["VALOR"]; ?></span>

					  </div>
					</div>  
		             </div>

						<div class="container2">
							<h2 class="propiedad-nombrepc">
								<div style="width: 100%; font-weight: 500;" >
									<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?> 
								</div>							
							</h2>

							<h2 class="propiedad-nombrecel">
								<div style="width: 100%; font-weight: 500; margin-top:-8px" >
									<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?> 
								</div>							
							</h2>
						<span>
							<a href="#location" class="listing-address" style=" font-weight: 300;">
								<i class="fa fa-map-marker" ></i>
								<?php echo $ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["direccion"]["VALOR"]; ?>
							</a>
						</span>
					</div>

					<div class="property-pricing">
						<span class="property-badge"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?></span>
						<span class="property-badge property-badge-gray"><?php echo $ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["tipo-propiedad"]["VALOR"]; ?></span>
						<div class="widget margin-bottom-2" ng-controller="rigth_bar_controller" ng-init="init();" style="margin: 0; padding: 4px 11px; margin-left: 30px; top: -12px; width: 20px; position: relative;">
                        <!--<button class="widget-button with-tip vista-propiedad" style="background: transparent;" data-tip-content="Favoritos" ng-click="btn_add_favoritos_2(<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);" id="liked_<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" >
                            <i class="fa fa-star-o" ></i>
                        </button>-->
                        <div class="clearfix"></div>
                    	</div>
						<div class="property-price">$<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></div>
						<!-- <div class="sub-price">$770 / sq ft</div> -->
					</div>


				</div>
			</div>
		</div>
	</div>


	<!-- Content
		================================================== -->
		<div class="container">

			<div class="row margin-bottom-50">
				<div class="col-md-12">

					<!-- Slider -->
					<div class="property-slider default">
						<?php
						echo '<a href="'.$global_public_repo .'/'. $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] . '" data-background-image="'.$global_public_repo .'/'. $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] . '" class="item mfp-gallery"></a>';;
						for ($i=0; $i < count($ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"]) ; $i++) { 
							echo '<a href="'.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" data-background-image="'.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" class="item mfp-gallery"></a>';
						}
						?>
					</div>

					<!-- Slider Thumbs -->
					<div class="property-slider-nav">
						<?php
						echo '<div class="item"><img src="'. $global_public_repo .'/'. $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] . '" alt=""></div>';
						for ($i=0; $i < count($ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"]) ; $i++) { 
							echo '<div class="item"><img src="'.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" alt=""></div>';
						}
						?>
					</div>

					<!-- Carousel JavaScript -->
					<script type="text/javascript">
                      <script type="text/javascript">
                      $(document).ready(function() {
                          var numDots = 3; 
                          $('.property-slider').slick({
                              slidesToShow: 1,
                              slidesToScroll: 1,
                              arrows: false,
                              fade: true,
                              asNavFor: '.property-slider-nav',
                              dots: true,
                              customPaging: function(slider, i) {
                                  var step = Math.floor(slider.slideCount / numDots);
                                  return $('<button type="button" />').text(Math.floor(i / step) + 1);
                              }
                          });

                          $('.property-slider-nav').slick({
                              slidesToShow: 3,
                              slidesToScroll: 1,
                              asNavFor: '.property-slider',
                              dots: false,
                              centerMode: true,
                              focusOnSelect: true
                          });

                          var updateDotsVisibility = function() {
                              $('.slick-dots li').hide(); 
                              for (var i = 0; i < numDots; i++) {
                                  $('.slick-dots li').eq(i).show(); 
                              }
                          };

                          updateDotsVisibility(); 
                          $('.property-slider').on('afterChange', function(event, slick, currentSlide) {
                              updateDotsVisibility();
                          });
                      });
                      </script> </script>


				</div>
			</div>
		</div>


		<div class="container" style="margin-bottom: 50px;">
			<div class="row">

				<!-- Property Description -->
				<div class="col-lg-8 col-md-7 sp-content" style="margin-top:-1vh;">
					<div class="property-description">

						<!-- Main Features -->
						<div class="caracteristicas-pc">
						<ul class="property-main-features">
							<?php 
							if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]) 
								{ echo '<li>m<sup>2</sup> construcción <span>'.$ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"].'</span></li>'; } ; 
							if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["m2-terreno"]) 
								{ echo '<li>m<sup>2</sup> terreno <span>'.$ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["m2-terreno"]["VALOR"].'</span></li>'; } ; 
							if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]) 
								{ echo '<li>no. dormitorios <span>'.$ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"].'</span></li>'; } ; 
							if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]) 
								{ echo '<li>no. baños <span>'.$ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"].'</span></li>'; } ; 
							?>
						</ul>
						</div>

						<div class="caracteristicas-celular">
						<ul class="caracteristicas-principales" style=" font-weight: 500;">
							<?php  
							if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["m2-terreno"]) 
								{ echo '<li>M<sup>2</sup> Terreno <span>'.$ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["m2-terreno"]["VALOR"].'</span></li>'; } ; 
							if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]) 
								{ echo '<li>M<sup>2</sup> Construcción <span>'.$ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"].'</span></li>'; } ;
							if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]) 
								{ echo '<li>Recámaras<span>'.$ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"].'</span></li>'; } ; 
							if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]) 
								{ echo '<li>Baños <span>'.$ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"].'</span></li>'; } ; 
							?>
						</ul>
						<script>
                          document.addEventListener("DOMContentLoaded", function() {
                            var container = document.querySelector('.caracteristicas-celular');
                            var items = document.querySelectorAll('.caracteristicas-principales li');
    
                            if (items.length <= 2) {
                                container.style.marginTop = '-5vh';
                            } else {
                                container.style.marginTop = '-3vh'; 
                            }
                          });
                        </script>
						</div>


						<!-- Description -->
						<div class = "descripcion-prop">
						<h3 class="desc-headline" style=" font-weight: 500; margin-top:30px; margin-bottom: -15px;" >Descripción</h3>
						<div style="text-align: justrofy;" class="show-more visible">
                        <div id="descriptionContainer" style="max-height: 100px; font-weight: 400; overflow: hidden;">
                                <p id="productDescription">
                                    <?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["DESCRIPCION"]; ?>
                                </p>
                            </div>
                            <a href="#" id="toggleButton" onclick="toggleDescription(); return false;" style=" font-weight: 500;">Ver más...</a>

							<script>
                               function toggleDescription() {
                                   var container = document.getElementById('descriptionContainer');
                                   var button = document.getElementById('toggleButton');

                                   if (container.style.maxHeight !== '100%' && container.style.maxHeight !== 'none') {
                                       container.style.maxHeight = '100%';  
                                       button.innerText = 'Leer menos';
                                   } else {
                                       container.style.maxHeight = '100px';  
                                       button.innerText = 'Leer más';
                                   }
                               }
                            </script>
                         </div>   
						 </div>             					 

					<!-- Video -->
					<!-- <h3 class="desc-headline">Video</h3> -->
					<?php
					if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["iframe"]["VALOR"]) {
						echo '<h3 class="desc-headline" style=" font-weight: 500; margin-top:25px; margin-bottom: -35px;">Recorrido virtual</h3>';
						echo '<div class="responsive-iframe" style="margin-top: 50px;">';
						echo $ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["iframe"]["VALOR"];
						echo '</div>';
					}
					if ($ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["iframe-2"]["VALOR"]) {
						echo '<h3 class="desc-headline" style=" font-weight: 500; margin-top:25px; margin-bottom: -35px;">Video</h3>';
						echo '<div class="responsive-iframe" style="margin-top: 50px;">';
						echo $ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["iframe-2"]["VALOR"];
						echo '</div>';
					}
					?> 
					
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script>
                     $(document).ready(function() {
                          var maxItems = 3;
                       var totalItems = $('#featureList li').length;
                        $('#featureList li:gt(' + (maxItems - 1) + ')').hide();
            
                       $('#toggleFeatures').click(function() {
                             if ($(this).hasClass('less')) {
                                  $('#featureList li:gt(' + (maxItems - 1) + ')').slideUp();
                                $(this).text('Ver más').removeClass('less');
                              } else {
                               $('#featureList li:gt(' + (maxItems - 1) + ')').slideDown();
                               $(this).text('Ver menos').addClass('less');
                            }
                           return false;
                       });
            
                       if (totalItems <= maxItems) {
                            $('#toggleFeatures').hide(); 
                       }
                   });
                </script>

					<!-- Etiquetas -->
					<h3 class="desc-headline" style=" font-weight: 500; margin-top:30px; margin-bottom: 10px;">Características</h3>
					<?php 
					$servicios = explode(",", $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ETIQUETAS"]);
					?>
					<ul id="featureList" class="property-features checkboxes margin-top-0" style=" font-weight: 400;">
						<?php
						for ($i=0; $i < count($servicios) ; $i++) { 
							echo '<li>'.trim($servicios[$i]).'</li>';
						}
						?>
					</ul>
					<a href="#" id="toggleFeatures" style=" font-weight: 500;">Ver más</a>



					<!-- Location -->
					<h3 class="desc-headline" id="location" style=" font-weight: 500; margin-top:25px; margin-bottom: 10px;">Ubicación</h3>
					<div id="propertyMap-container">
						<?php echo str_replace('width="600"', 'width="100%"', $ECOMMERCE_PRODUCTO["DATOS_ADICIONALES_PRODUCTO"]["google-map"]["VALOR"]); ?>
					</div>



				</div>
			</div>
			<!-- Property Description / End -->


			<!-- Sidebar -->
			<div class="col-lg-4 col-md-5 sp-sidebar">
				<div class="sidebar sticky right">

					<!-- Widget -->
					<div class="widget margin-bottom-30" ng-controller="rigth_bar_controller" ng-init="init();" style="margin: 0; padding: 0; margin-left: -14%; margin-top: 0%; width: 15px; ">
                        <button class="widget-button with-tip" data-tip-content="agregar a favoritos" ng-click="btn_add_favoritos(<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);" id="liked<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" >
                            <i class="fa fa-star-o" ></i>
                        </button>
                        <div class="clearfix"></div>
                    </div>
					<!-- Widget / End -->


					<!-- Widget -->
					<div class="widget">

						<!-- Agent Widget -->
						<div class="agent-widget" style="margin-top: -95px; margin-left: 6px;">
							<div class="agent-title">
								<div class="agent-photo"><img src="../assets/images/terrafirme/logo-llave.png" alt="" /></div>
								<div class="agent-details">
									<h4 style=" font-weight: 500;"><n>Agenda tu cita</n></h4>
									<!-- <span><i class="sl sl-icon-call-in"></i>(123) 123-456</span> -->
								</div>
								<div class="clearfix"></div>
							</div>

							<input type="text" style=" font-weight: 400;" id="txt-nombre"placeholder="Nombre">
							<input type="text" style=" font-weight: 400;" id="txt-apellidos"placeholder="Apellidos">
							<input type="text" style=" font-weight: 400;" id="txt-email"placeholder="Email" pattern="^[A-Za-z0-9](([_\.\-]?[a-zA-Z0-9]+)*)@([A-Za-z0-9]+)(([\.\-]?[a-zA-Z0-9]+)*)\.([A-Za-z]{2,})$">
							<input type="text" style=" font-weight: 400;" id="txt-celular"placeholder="Teléfono">
							<textarea id="txt-mensaje">Estoy interesado en esta propiedad y me gustaría agendar una cita</textarea>
							<button class="button fullwidth margin-top-5" ng-click="btn_agenda_cita();">Enviar mensaje</button>
						</div>
						<!-- Agent Widget / End -->

					</div>
					<!-- Widget / End -->


					<!-- Widget -->
					<div class="widget" ng-controller="rigth_bar_controller" ng-init="init();">
						<h3 class="margin-bottom-35" style="margin-top:-15px;">Propiedades similares</h3>
						<h3 class="desc-headline"></h3>


						<div class="listing outer" style="margin-top:-20px;">

							
							<?php foreach ($ECOMMERCE_PRODUCTO["PRODUCTOS_SIMILARES"] as $PRODUCTO_SIMILAR):?>
								
								<!-- Item -->
								<div class="listing-item">

									<a target="_blank" href="<?php echo $ref_rel . 'propiedad/' . $PRODUCTO_SIMILAR["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="listing-img-container">

										<div class="listing-badges">
											<!-- <span class="featured">Featured</span> -->
										    <span class="categoria">
												<?php echo $PRODUCTO_SIMILAR["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
											</span>
											<span class="categoria2">
											<?php echo $PRODUCTO_SIMILAR["DATOS_ADICIONALES_PRODUCTO"]["tipo-propiedad"]["VALOR"]; ?>
											</span>
										</div>

										<div class="listing-img-content">
											<span class="listing-price" style=" font-weight: 400;">$<?php echo $PRODUCTO_SIMILAR["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
											<br><br>
											<span class="listing-price property-name" style=" font-weight: 400;">
												<?php echo $PRODUCTO_SIMILAR["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?>
											</span>
										</div>

										<div class="listing-img-content-2 row text-center">
											<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_SIMILAR["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"]; ?> m<sup>2</sup> </div>
											<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_SIMILAR["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"]; ?> dorm. </div>
											<div class="col-md-4"><?php echo $PRODUCTO_SIMILAR["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"]; ?> baño(s) </div>
										</div>

										<div class="listing-carousel">
											<div>
												<img src="<?php echo $global_public_repo.'/'.$PRODUCTO_SIMILAR["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="">
											</div>
											<?php 
												$max_files = 4;
												if (count($PRODUCTO_SIMILAR["FOTOS_PRODUCTO"]) < $max_files) {
													$max_files = count($PRODUCTO_SIMILAR["FOTOS_PRODUCTO"]);
												}
												for ($i=0; $i < $max_files; $i++) { 
													echo '<div>';
													echo '	<img src="'.$global_public_repo .'/foto_producto/'. $PRODUCTO_SIMILAR["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" alt="">';
													echo '</div>';
												}
											?>
										</div>

									</a>

								</div>
								<!-- Item / End -->

							<?php endforeach; ?>

						</div>

					</div>
					<!-- Widget / End -->

				</div>
			</div>
			<!-- Sidebar / End -->
		</div>

		<div class="container" style="margin-top: -10px; margin-bottom: -60px">
			<div class="col-md-12">
				<div class="contact text-center section-contact">
					<!-- <img src="../assets/images/terrafirme/logo-llave.png" width="25px"> -->
					<h2 style=" font-weight: 500; margin-top:1vh;">¿Nada te hizo clic?</h2>
					<p style=" font-weight: 300;">Déjanos tu correo y te avisaremos tan pronto tengamos una propiedad que te haga decir “esta es”.</p>
					<div class="main-search-input larger-input">
						<input type="email" name="email" id="email_user" placeholder="Ingresa tu correo electronico" required="required" class="error">
						<button class="button" style=" font-weight: 300;" id="btnEmail" ng-click="btn_enviar_email();">Crear alerta</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
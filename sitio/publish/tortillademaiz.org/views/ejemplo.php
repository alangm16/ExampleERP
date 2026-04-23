$mpdf->WriteHTML('
						<a style="color: #777; font-size: 15px;">Escrito por: '.$ARTICULO["AUTOR_ARTICULO"].'</a>
						<br>
						<a style="color: #777; font-size: 13px;">'.$fecha_con_formato.'</a>
						<br><br>
						<h2 style="font-family: Calibri, sans-serif; font-size: 15pt;">'.$ARTICULO["RESUMEN"].'</h2>
					</div>
					<div class="post-content" style="padding-left: 0px; padding-top: 10px;">
						<div class="entry-header text-center" style="margin-bottom: 30px;">');
								if ($ARTICULO["LINK_IMAGEN"] != "") {
									$mpdf->WriteHTML('<a href="'.$ARTICULO["LINK_IMAGEN"].'" target="_blank">');  
								}
                                $mpdf->WriteHTML('		<figure>
                                  		<img  srcset="'.$global_public_repo.'/'.$ARTICULO["IMAGEN"].' 2000w');

								if ($ARTICULO["IMAGEN_M"]) {
                                    $mpdf->WriteHTML(', '.$global_public_repo.'/'.$ARTICULO["IMAGEN_M"].' 1000w');
								}
								if ($ARTICULO["IMAGEN_S"]) {
                                    $mpdf->WriteHTML(', '.$global_public_repo.'/'.$ARTICULO["IMAGEN_S"].' 300w');
								}

								$mpdf->WriteHTML('"  			sizes="(max-width: 600px) 300px, (max-width: 1100px) 1000px, 2000px
                                "				src="'.$global_public_repo.'/'.$ARTICULO["IMAGEN"].'" loading="lazy
                                "				class="img-articulo">
                                  				<figcaption>'.$ARTICULO["CAPTION_IMAGEN"].'</figcaption>
                                                		</figure>');
  	
								if ($ARTICULO["LINK_IMAGEN"] != "") {
									$mpdf->WriteHTML('</a>');  
								}
                        $mpdf->WriteHTML('</div>
						<div class="entry-content" style="text-align: justify;">
							<p>');
								if($SECCIONES_ARTICULO){
									for($i=0; $i < count($SECCIONES_ARTICULO); $i++){
										if($SECCIONES_ARTICULO[$i]["TIPO"]=="texto"){	
											if ($i==0) {
												$mpdf->WriteHTML('<div class="row"> ');
												$mpdf->WriteHTML('<div class="col-md-12"> ');
												$mpdf->WriteHTML(''.$SECCIONES_ARTICULO[$i]["VALUE"].' ');
												$mpdf->WriteHTML('</div> ');
												$mpdf->WriteHTML('</div>');	
											} else {
												$mpdf->WriteHTML('<div class="row"> ');
												$mpdf->WriteHTML('<div class="col-md-12" style="margin-top:25px;"> ');
												$mpdf->WriteHTML(''.$SECCIONES_ARTICULO[$i]["VALUE"].'');
												$mpdf->WriteHTML('</div> ');
												$mpdf->WriteHTML('</div>');
											}
										} 
										else if ($SECCIONES_ARTICULO[$i]["TIPO"]=="imagen") {
											$mpdf->WriteHTML('<div class="row"> 
                                            	<div class="col-md-12 text-center"> ');
											if (json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["link"] != ""){ 
												$mpdf->WriteHTML('<a href="'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["link"].'" target="_blank">'); 
											}
											$mpdf->WriteHTML('		<figure>
                                             		<img  alt="'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["alt"].'" srcset="'.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["imagen"].' 2000w');
											if (json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["imagen_medium"]) {
                                                $mpdf->WriteHTML(', '.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["imagen_medium"].' 1000w');
											 }
											if (json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["imagen_small"]) {
                                                $mpdf->WriteHTML(', '.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["imagen_small"].' 300w');
											  } 
											  $mpdf->WriteHTML('"  sizes="(max-width: 400px) 300px, (max-width: 1200px) 1000px, 2000px
                                              "  src="'.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["imagen"].' loading="lazy
                                              " class="img-articulo">
                                                		<figcaption>'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["texto"].'</figcaption>
                                                        		</figure>');
											if (json_decode($SECCIONES_ARTICULO[$i]["VALUE"])["link"] != ""){ 
												$mpdf->WriteHTML('</a>'); 
											}
											$mpdf->WriteHTML('	</div> ');
											$mpdf->WriteHTML('</div>');
										}
										else if ($SECCIONES_ARTICULO[$i]["TIPO"]=="youtube") {
											$mpdf->WriteHTML('<div class="row"> 
                                            <div class="col-md-12"> 
                                             <iframe width="100%" height="400" style="max-height: 50vw" src="' . str_replace("/watch?v=","/embed/", $SECCIONES_ARTICULO[$i]["VALUE"]) . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> 
                                             </div> 
                                             </div>');
										}
										else if ($SECCIONES_ARTICULO[$i]["TIPO"]=="anuncio") {
											 $get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad);
											 $poster_articulo = json_decode($get_publicidad_poster)["data"];
											 $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad);
											 $poster_mobile_articulo = json_decode($get_publicidad_mobile)["data"];

											if($poster_articulo != null){
												$mpdf->WriteHTML('<aside class="widget add-widget text-center dead-300" id="publicidad-banner">
                                                	<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">
                                                    <a href="" ng-click="redireccionar(\''. $poster_articulo["LINK"] .'\', \'' . $poster_articulo["ID"] . '\');">
                                                    <img src="'.$global_public_repo . '/' . $poster_articulo["IMAGEN"] .'" loading="lazy" alt="" class="publicidad-movil" style="width: 104%;">
                                                    </a>
                                                    </div>
                                                    </aside>');


                                                $mpdf->WriteHTML('<aside class="widget add-widget text-center publicidad-mobile">
                                                <div class="add-image" style="margin-top: 3em;margin-bottom: 1em">
                                                <a href="" ng-click="redireccionar(\''. $poster_mobile_articulo["LINK"] .'\', \'' . $poster_mobile_articulo->ID . '\');">
                                                <img src="'.$global_public_repo . '/' . $poster_mobile_articulo["IMAGEN"] .'" loading="lazy" alt="">
                                                </a>
                                                </div>
                                                </aside>');

											} else {
												$mpdf->WriteHTML('<aside class="widget add-widget text-center" id="publicidad-banner">	
												<div class="add-image" style="margin-top: 3em;margin-bottom: 3em">
												<a href="#"><img src="assets/images/add-image.jpg" loading="lazy" alt="" style="width: 100%;max-height: 14em;max-width: 250em;height: 130px;"></a>
												</div>
												</aside>');	
											}
										}
									}
									$mpdf->WriteHTML('<div class="post-meta" style="display:flex;">
											<div class="col-md-12" style="margin-right:auto; margin-left: auto; padding: 0px; text-align: center;">
													<button class="btn btn-gris btn-sm" ng-repeat="e in etiquetas" style="margin: 5px;">
														<a style="color:#484747; font-size: 16px;" href="'.$ref_rel.'?view=resultados&b={{e}}"><strong>{{e}}</strong></a>
													</button>
											</div>
										</div>');
								}
                            $mpdf->WriteHTML('</p>
						</div>');
                        $mpdf->WriteHTML('<button class="btn btn-gris btn-sm"  style="margin: 5px;">
									<a font-size: 16px;" href="../views/mpdf.php?b='.$id_articulo.'"><strong>PDF</strong></a>
								</button>
						<div>

						</div>



						<div class="post-meta col-md-12 col-sm-12" style="padding: 0px; border-top: solid 0px; display: flex; margin-bottom: 30px;">
							<div class="col-md-8 col-sm-12" style="padding: 0px;margin-left: auto; margin-right: auto;">
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<p style="margin-top: 20px;">Comparte</p>
								</div>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a class="btn"  href="https://www.facebook.com/sharer.php?u='.urlencode('https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]).'" target="_blank" ><img src="'.$ref_rel.'assets/images/redes_sociales/facebook-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a  class="btn" ><img src="'.$ref_rel.'assets/images/redes_sociales/gmail-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a class="btn"  href="https://twitter.com/intent/tweet?url='.urlencode('https://'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]).'" target="_blank"><img src="'.$ref_rel.'assets/images/redes_sociales/twitter-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>');
									$actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
									$whatsapp_link = urlencode($actual_link);
                                $mpdf->WriteHTML('<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a href="whatsapp://send?text='.$whatsapp_link.'" data-action="share/whatsapp/share"class="btn" ><img src="'.$ref_rel.'assets/images/redes_sociales/whatsapp-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
								<div class="col-md-2 col-xs-4" style="padding-left: 0px;">
									<a href="fb-messenger://share?link='.$whatsapp_link.'" data-action="share/whatsapp/share" class="btn" ><img src="'.$ref_rel.'assets/images/redes_sociales/messenger-gris.png" class="gmail-i" style="margin-top: 10px; width: 35px;"></a>
								</div>
							</div>
						</div>
						<br>
						<div class="col-md-12 tablet-dona" style="background: #dedede; padding: 1px 15px 15px 15px; margin: 15px; ">
							<p style="font-size: 16px; margin-top:15px">Somos una institución sin fines de lucro, apóyanos con un donativo que nos permita continuar investigando y generando contenidos especializados en maíz</p>
							<div  style="text-align:center; ">
								<a href="../dona?ref=dona_aqui"class="col-sm-12 col-md-12 " id="lista_pag_titulo" style="color:#fff; padding: 0.7rem 2rem;">DONA AQUÍ</a>
							</div>
							</div>
						<div class="col-md-12" style="background: #dedede; padding: 1px 15px 15px 15px; margin: 15px;">
							<form style="margin-bottom: 50px; margin-top: 25px;" class="ng-pristine ng-invalid ng-invalid-required ng-valid-email">
								<p style="font-size: 16px;">Si te interesa recibir actualizaciones sobre nuestro contenido o información sobre nuestro trabajo, déjanos tus datos y compártenos tus áreas de interés:</p>

								<!--<div class="col-md-12" style="margin-bottom: 15px; margin-bottom: 15px; padding: 5px 60px;">
									<input placeholder="Nombre" type="text" class="form-control ng-pristine ng-untouched ng-empty ng-invalid ng-invalid-required" id="name" name="name" ng-model="obj_suscriptor.NOMBRE" required="" style="border-radius: 18px;">
								</div>
								-->
								<div class="col-md-12" style="margin-bottom: 15px;">
									<input placeholder="Nombre" type="text" class="form-control ng-pristine ng-untouched ng-empty ng-invalid ng-invalid-required" id="name" name="name" ng-model="obj_suscriptor.NOMBRE" required="" style="border-radius: 18px;">
								</div>
								<div class="col-md-12" style="margin-bottom: 15px;">
									<input placeholder="Email" type="email" class="form-control ng-pristine ng-untouched ng-empty ng-valid-email ng-invalid ng-invalid-required" id="email" name="email" ng-model="obj_suscriptor.EMAIL" required="" style="border-radius: 18px; margin-bottom: 0px; padding-right: 5px;">
								</div>
								<p style="font-size: 16px;">Áreas de interés:</p>
								
								<div class="col-sm-3 checkbox-suscripcion">
									<input type="checkbox" name="areas[]" value="cocina"> Cocina
								</div>
								<div class="col-sm-3 checkbox-suscripcion">
									<input type="checkbox" name="areas[]" value="agricultura"> Agricultura
								</div>
								<div class="col-sm-3 checkbox-suscripcion">
									<input type="checkbox" name="areas[]" value="cultura"> Cultura
								</div>
								<div class="col-sm-3 checkbox-suscripcion">
									<input type="checkbox" name="areas[]" value="emprendimiento"> Emprendimiento
								</div>
								<p><br></p>
								<div class="col-md-12" style="padding: 0px;">
									<button type="button" class="col-sm-12 col-md-12 btn-contacto-enviar rosa" ng-click="btn_suscribir();">Suscríbete</button>
								</div>
							</form>
						</div>
						<!-- <div style="margin-left: 12px">
							<button class="btn btn-danger" role="button" onclick="HTMLtoPDF()" style="width: 12em; height: 50px; border-radius: 20px; font-size: 22px; font-weight: bold; margin-bottom: 30px;">Descargar en PDF</button>
						</div> -->
						<div class="fb-comments" data-width="100%" data-href="'.$_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI].'" data-numposts="50" data-width=""></div>

					</div>');
				endif;
            $mpdf->WriteHTML('</article>
		</div>
	</div>
</div>' );
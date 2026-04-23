	<!-- Footer
		============================================= -->
	<footer id="footer" class="border-0 bg-white">
		<div class="container">
			<!-- Footer Widgets
				============================================= -->
			<div class="footer-widgets-wrap pb-5 clearfix">

				<div class="row col-mb-50">
					<div class="col-md-8">

						<div class="widget clearfix">

							<img src="<?= $ref_rel ?>//images/logo.png" alt="Footer Logo" class="alignleft" style="margin-top: 8px; padding-right: 18px; border-right: 1px solid #DDD;">

							<p>
								<?php echo $SECCIONES["INICIO"]["contenido-footer-inicio"][0]; ?>
							</p>

							<div class="line line-sm"></div>

							<div class="row">
								<?php
								$menu_footer_items = [];
								
								if(isset($SECCIONES) && (is_array($SECCIONES) || is_object($SECCIONES)))
								{
									$secciones_count = is_array($SECCIONES) ? count($SECCIONES) : count((array)$SECCIONES);
									
									if($secciones_count > 0)
									{
										foreach($SECCIONES as $pagina => $secciones_pagina)
										{
											if(isset($secciones_pagina) && (is_array($secciones_pagina) || is_object($secciones_pagina)))
											{
												foreach($secciones_pagina as $key => $valor)
												{
													if(strpos($key, 'menu-footer-') === 0)
													{
														$key_sin_prefijo = str_replace('menu-footer-', '', $key);
														$key_sin_prefijo = strtolower(trim($key_sin_prefijo));
														
														if(!empty($key_sin_prefijo) && strpos($key_sin_prefijo, '-enlace') === false)
														{
															$nombre_menu = '';
															$enlace_menu = '';
															
															if(isset($valor) && is_array($valor) && count($valor) > 0)
															{
																$nombre_temp = trim($valor[0]);
																if(!empty($nombre_temp))
																{
																	$nombre_menu = $nombre_temp;
																}
															}
															elseif(isset($valor) && is_string($valor))
															{
																$nombre_temp = trim($valor);
																if(!empty($nombre_temp))
																{
																	$nombre_menu = $nombre_temp;
																}
															}
															
															$key_enlace = 'menu-footer-'.$key_sin_prefijo.'-enlace';
															
															$keys_posibles = [$key_enlace];
															
															if($key_sin_prefijo == 'cobertura')
															{
																$keys_posibles[] = 'menu-footer-covertura-enlace';
															}
															
															foreach($keys_posibles as $key_buscar_enlace)
															{
																if(isset($secciones_pagina[$key_buscar_enlace]))
																{
																	$valor_enlace = $secciones_pagina[$key_buscar_enlace];
																	
																	if(isset($valor_enlace))
																	{
																		if(is_array($valor_enlace) && count($valor_enlace) > 0)
																		{
																			$enlace_temp = trim($valor_enlace[0]);
																			if(!empty($enlace_temp) && strtolower($enlace_temp) != 'texto' && (strpos($enlace_temp, 'http') === 0 || strpos($enlace_temp, './') === 0 || strpos($enlace_temp, '/') === 0 || preg_match('/[a-z]/', $enlace_temp)))
																			{
																				$enlace_menu = $enlace_temp;
																				break;
																			}
																		}
																		elseif(is_string($valor_enlace))
																		{
																			$enlace_temp = trim($valor_enlace);
																			if(!empty($enlace_temp) && strtolower($enlace_temp) != 'texto' && (strpos($enlace_temp, 'http') === 0 || strpos($enlace_temp, './') === 0 || strpos($enlace_temp, '/') === 0 || preg_match('/[a-z]/', $enlace_temp)))
																			{
																				$enlace_menu = $enlace_temp;
																				break;
																			}
																		}
																	}
																}
															}
															
															if(!empty($nombre_menu) && !empty($enlace_menu))
															{
																if(!isset($menu_footer_items[$key_sin_prefijo]))
																{
																	$menu_footer_items[$key_sin_prefijo] = [
																		'nombre' => $nombre_menu,
																		'enlace' => $enlace_menu
																	];
																}
															}
														}
													}
												}
											}
										}
									}
								}
								
								if(count($menu_footer_items) > 0)
								{
									$items_por_columna = ceil(count($menu_footer_items) / 3);
									$columna_actual = 0;
									$contador_columna = 0;
									
									foreach($menu_footer_items as $item_key => $item_info)
									{
										if($contador_columna == 0)
										{
											if($columna_actual > 0)
											{
												echo '</ul></div>';
											}
											echo '<div class="col-lg-4 col-6 bottommargin-sm widget_links"><ul>';
											$columna_actual++;
										}
										
										$enlace_final = $item_info['enlace'];
										if(strpos($enlace_final, 'http') !== 0 && strpos($enlace_final, './') !== 0 && strpos($enlace_final, '/') !== 0)
										{
											$enlace_final = $ref_rel.$enlace_final;
										}
										
										echo '<li><a href="'.htmlspecialchars($enlace_final, ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($item_info['nombre'], ENT_QUOTES, 'UTF-8').'</a></li>';
										
										$contador_columna++;
										if($contador_columna >= $items_por_columna)
										{
											$contador_columna = 0;
										}
									}
									
									if($columna_actual > 0)
									{
										echo '</ul></div>';
									}
								}
								else
								{
									$menu_fallback = [
										['nombre' => 'Inicio', 'enlace' => $ref_rel.'inicio'],
										['nombre' => 'Tecnología', 'enlace' => $ref_rel.'tecnologia'],
										['nombre' => 'Contacto', 'enlace' => $ref_rel.'contacto'],
										['nombre' => 'Nosotros', 'enlace' => $ref_rel.'nosotros'],
										['nombre' => 'Blog', 'enlace' => $ref_rel.'blog'],
										['nombre' => 'Servicios', 'enlace' => $ref_rel.'servicios'],
										['nombre' => 'Cobertura', 'enlace' => $ref_rel.'cobertura']
									];
									
									$items_por_columna = ceil(count($menu_fallback) / 3);
									$columna_actual = 0;
									$contador_columna = 0;
									
									foreach($menu_fallback as $item)
									{
										if($contador_columna == 0)
										{
											if($columna_actual > 0)
											{
												echo '</ul></div>';
											}
											echo '<div class="col-lg-4 col-6 bottommargin-sm widget_links"><ul>';
											$columna_actual++;
										}
										
										echo '<li><a href="'.htmlspecialchars($item['enlace'], ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8').'</a></li>';
										
										$contador_columna++;
										if($contador_columna >= $items_por_columna)
										{
											$contador_columna = 0;
										}
									}
									
									if($columna_actual > 0)
									{
										echo '</ul></div>';
									}
								}
								?>

								<div class="col-12">
									<img src="<?= $ref_rel ?>/images/mndquality/quality.png" alt="Quality Symbol" class="alignleft img-certificados-footer">
									<img src="<?= $ref_rel ?>/images/mndquality/ESR2.png" alt="ESR Logo" class="alignleft img-certificados-footer">
									<img src="<?= $ref_rel ?>/images/mndquality/duns.png" alt="Quality Logo" class="alignleft img-certificados-footer">
								</div>
							</div>

						</div>

					</div>

					<div class="col-md-4">
						<div class="widget clearfix">

							<div class="row clearfix">
								<div class="col-12">
									<div class="feature-box fbox-plain fbox-sm align-items-center">
										<div class="fbox-icon">
											<i class="icon-phone3 text-dark"></i>
										</div>
										<div class="fbox-content">
											<span class="text-muted">Llámanos:</span><br>
											<h3 class="nott ls0 fw-semibold">
												<?php echo $SECCIONES["INICIO"]["numero-1-telefono-footer"][0]; ?>
												<br>
												<?php echo $SECCIONES["INICIO"]["numero-2-telefono-footer"][0]; ?>
											</h3>
										</div>
									</div>
								</div>

								<div class="col-12 mt-4">
									<div class="feature-box fbox-plain fbox-sm align-items-center">
										<div class="fbox-icon">
											<i class="icon-envelope text-dark"></i>
										</div>
										<div class="fbox-content">
											<span class="text-muted">Escríbenos:</span><br>
											<h3 class="nott ls0 fw-semibold">
												<?php echo $SECCIONES["INICIO"]["direccion-1-correo-footer"][0]; ?>
											</h3>
										</div>
									</div>
								</div>
							</div>

						</div>

					</div>
				</div>

			</div><!-- .footer-widgets-wrap end -->
		</div>

		<?php
		$direcciones_validas = [];
		for($i = 1; $i <= 5; $i++)
		{
			$key_titulo = "titulo-".$i."-direccion-footer";
			$key_contenido = "contenido-".$i."-direccion-footer";
			
			if(isset($SECCIONES["INICIO"][$key_titulo]) && isset($SECCIONES["INICIO"][$key_titulo][0]) && !empty(trim($SECCIONES["INICIO"][$key_titulo][0])))
			{
				$titulo = trim($SECCIONES["INICIO"][$key_titulo][0]);
				$contenido = isset($SECCIONES["INICIO"][$key_contenido]) && isset($SECCIONES["INICIO"][$key_contenido][0]) ? trim($SECCIONES["INICIO"][$key_contenido][0]) : '';
				
				if(!empty($titulo))
				{
					$direcciones_validas[] = [
						'titulo' => $titulo,
						'contenido' => $contenido
					];
				}
			}
		}
		
		if(count($direcciones_validas) > 0):
		?>
		<div class="container py-4">
			<div class="row">
				<?php foreach($direcciones_validas as $index => $direccion): ?>
				<div class="col-lg-3 col-md-4 col-sm-6 mb-4">
					<div class="feature-box fbox-plain fbox-sm align-items-start">
						<div class="fbox-icon" style="margin-top: 0.25rem;">
							<i class="icon-location text-dark"></i>
						</div>
						<div class="fbox-content">
							<h3 class="nott ls0 fw-normal mb-1" style="line-height: 1.5;">
								<strong><?php echo htmlspecialchars($direccion['titulo'], ENT_QUOTES, 'UTF-8'); ?></strong>
								<?php if(!empty($direccion['contenido'])): ?>
								<span style="display: block; margin-top: 0.25rem;"><?php echo htmlspecialchars($direccion['contenido'], ENT_QUOTES, 'UTF-8'); ?></span>
								<?php endif; ?>
							</h3>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>

		<!-- Copyrights
			============================================= -->
		<div id="copyrights" style="background: url('<?= $ref_rel ?>demos/seo/images/hero/footer.svg') no-repeat top center; background-size: cover; padding-top: 70px;">
			<div class="container clearfix">

				<div class="row justify-content-between col-mb-30">
					<div class="col-12 col-lg-auto text-center text-lg-start">
						<?php
						if(isset($SECCIONES["INICIO"]["footer_descripcion"]) && isset($SECCIONES["INICIO"]["footer_descripcion"][0]) && !empty(trim($SECCIONES["INICIO"]["footer_descripcion"][0])))
						{
							echo $SECCIONES["INICIO"]["footer_descripcion"][0];
						}
						?><br>
						
						<!--Redes sociales start-->
						<div class="row justify-content-center justify-content-md-end mt-2 mb-2" style="max-width: 100vw; margin: auto">
							<div class="col-12 dark d-flex justify-content-center justify-content-md-center">
								<!-- Top Social -->
								<ul id="top-social">
									<li><a href="https://www.facebook.com/MND-Quality-Services-100114569166031" class="si-facebook" target="_blank"><span class="ts-icon"><i class="icon-facebook"></i></span><span class="ts-text">Facebook</span></a></li>
									<li><a href="https://twitter.com/MNDQuality" class="si-twitter" target="_blank"><span class="ts-icon"><i class="icon-twitter"></i></span><span class="ts-text">Twitter</span></a></li>
									<!--li><a href="../../semicolonweb-1.html" class="si-youtube" target="_blank"><span class="ts-icon"><i class="icon-youtube"></i></span><span class="ts-text">Youtube</span></a></!li-->
									<!--li><a href="../../semicolonweb/index.htm" class="si-instagram" target="_blank"><span class="ts-icon"><i class="icon-instagram2"></i></span><span class="ts-text">Instagram</span></a></!--li-->
									<li><a href="tel:<?php echo $SECCIONES["CONTACTO"]["contenido-1-icono-3-datos-contacto"][0]; ?>" class="si-call"><span class="ts-icon"><i class="icon-call"></i></span><span class="ts-text"><?php echo $SECCIONES["CONTACTO"]["contenido-1-icono-3-datos-contacto"][0]; ?></span></a></li>
									<li><a href="mailto:<?php echo $SECCIONES["CONTACTO"]["contenido-icono-2-datos-contacto"][0]; ?>" class="si-email3"><span class="ts-icon"><i class="icon-envelope-alt"></i></span><span class="ts-text"><?php echo $SECCIONES["CONTACTO"]["contenido-icono-2-datos-contacto"][0]; ?></span></a></li>
								</ul>
								<!-- #top-social end -->
							</div>
						</div>
						<!--Redes sociales end-->
					</div>
				</div>

			</div>
		</div><!-- #copyrights end -->
	</footer><!-- #footer end -->
	</div>
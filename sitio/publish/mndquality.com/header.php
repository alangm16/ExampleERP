<div id="wrapper" class="clearfix">
	<header id="header" class="transparent-header floating-header header-size-md">
		<div id="header-wrap">
			<div class="container">
				<div class="header-row">
					<div id="logo">
						<a href="<?php echo $ref_rel; ?>index.html" class="standard-logo" data-dark-logo="images/logo-dark.png"><img src="<?php echo $ref_rel; ?>/images/logo.png" alt="MND Logo"></a>
						<a href="index.html" class="retina-logo" data-dark-logo="images/logo-dark@2x.png"><img src="<?php echo $ref_rel; ?>/images/logo.png" alt="MND Logo"></a>
					</div>
					<div class="header-misc">
						<?php
						$sign_in_texto = '';
						$sign_in_enlace = '';
						
						if(isset($SECCIONES) && (is_array($SECCIONES) || is_object($SECCIONES)))
						{
							$secciones_count = is_array($SECCIONES) ? count($SECCIONES) : count((array)$SECCIONES);
							
							if($secciones_count > 0)
							{
								foreach($SECCIONES as $pagina => $secciones_pagina)
								{
									if(isset($secciones_pagina) && (is_array($secciones_pagina) || is_object($secciones_pagina)))
									{
										if(isset($secciones_pagina['header_sign_in_enlace']))
										{
											$valor_enlace = $secciones_pagina['header_sign_in_enlace'];
											
											if(isset($valor_enlace))
											{
												if(is_array($valor_enlace) && count($valor_enlace) > 0)
												{
													$enlace_temp = trim($valor_enlace[0]);
													if(!empty($enlace_temp))
													{
														$sign_in_enlace = $enlace_temp;
													}
												}
												elseif(is_string($valor_enlace))
												{
													$enlace_temp = trim($valor_enlace);
													if(!empty($enlace_temp))
													{
														$sign_in_enlace = $enlace_temp;
													}
												}
											}
										}
										
										if(isset($secciones_pagina['header_sign_in']))
										{
											$valor_sign_in = $secciones_pagina['header_sign_in'];
											
											if(isset($valor_sign_in))
											{
												if(is_array($valor_sign_in) && count($valor_sign_in) > 0)
												{
													$valor_temp = trim($valor_sign_in[0]);
													if(!empty($valor_temp) && !filter_var($valor_temp, FILTER_VALIDATE_URL))
													{
														$sign_in_texto = $valor_temp;
													}
												}
												elseif(is_string($valor_sign_in))
												{
													$valor_temp = trim($valor_sign_in);
													if(!empty($valor_temp) && !filter_var($valor_temp, FILTER_VALIDATE_URL))
													{
														$sign_in_texto = $valor_temp;
													}
												}
											}
										}
									}
								}
							}
						}
						
						if(!empty($sign_in_texto) && !empty($sign_in_enlace))
						{
							?>
							<a href="<?= htmlspecialchars($sign_in_enlace, ENT_QUOTES, 'UTF-8') ?>" class="button button-rounded ms-3 d-none d-sm-block"><?= htmlspecialchars($sign_in_texto, ENT_QUOTES, 'UTF-8') ?></a>
							<?php
						}
						?>
					</div>
					<div id="primary-menu-trigger">
						<svg class="svg-trigger" viewbox="0 0 100 100">
							<path d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20"></path>
							<path d="m 30,50 h 40"></path>
							<path d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20"></path>
						</svg>
					</div>

					<nav class="primary-menu with-arrows">
						<ul class="menu-container">
							<?php
							$paginas_menu = [];
							$view_actual = isset($_REQUEST["view"]) ? $_REQUEST["view"] : 'inicio';
							
							$mapeo_nombres = [
								'inicio' => 'Inicio',
								'servicios' => 'Servicios',
								'nosotros' => 'Nosotros',
								'tecnologia' => 'Tecnología',
								'contacto' => 'Contacto',
								'blog' => 'Blog',
								'cobertura' => 'Cobertura',
								'clientes' => 'Clientes'
							];
							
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
												if(strpos($key, 'header_') === 0)
												{
													$pagina_key = str_replace('header_', '', $key);
													$pagina_key = strtolower(trim($pagina_key));
													
													if(!empty($pagina_key))
													{
														$existe_vista = file_exists("modules/".$pagina_key.".php");
														
														if($existe_vista)
														{
															$nombre_menu = '';
															if(isset($valor) && is_array($valor) && count($valor) > 0)
															{
																$nombre_menu = trim($valor[0]);
															}
															elseif(isset($valor) && is_string($valor))
															{
																$nombre_menu = trim($valor);
															}
															
															if(empty($nombre_menu))
															{
																$nombre_menu = isset($mapeo_nombres[$pagina_key]) ? $mapeo_nombres[$pagina_key] : ucfirst($pagina_key);
															}
															
															if(!isset($paginas_menu[$pagina_key]))
															{
																$paginas_menu[$pagina_key] = [
																	'nombre' => $nombre_menu,
																	'view' => $pagina_key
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
							
							if(count($paginas_menu) > 0)
							{
								foreach($paginas_menu as $pagina_key => $pagina_info)
								{
									$es_actual = ($view_actual == $pagina_key) ? 'current' : '';
									?>
									<li class="menu-item <?= $es_actual ?>"><a class="menu-link" href="<?php echo $ref_rel; ?><?= $pagina_key ?>">
										<div><?= $pagina_info['nombre'] ?></div>
									</a></li>
									<?php
								}
							}
							else
							{
								foreach($mapeo_nombres as $pagina_key => $pagina_nombre)
								{
									$existe_vista = file_exists("modules/".$pagina_key.".php");
									if($existe_vista)
									{
										$es_actual = ($view_actual == $pagina_key) ? 'current' : '';
										?>
										<li class="menu-item <?= $es_actual ?>"><a class="menu-link" href="<?php echo $ref_rel; ?><?= $pagina_key ?>">
											<div><?= $pagina_nombre ?></div>
										</a></li>
										<?php
									}
								}
							}
							?>
						</ul>
					</nav>
				</div>
			</div>
		</div>
		<div class="header-wrap-clone"></div>
	</header>
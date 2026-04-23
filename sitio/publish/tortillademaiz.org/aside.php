<?php
	$opts_get_publicidad = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$token." \r\n"
        ]
    ];
    $context_publicidad = stream_context_create($opts_get_publicidad);
?>

<div class="sidebar-sticky" style=" padding-top: 8px; display: none;" id="sidebar_special" <?php if($_REQUEST["view"]=='categorias'){echo'style="padding-top:75px;"';}?> ng-controller="aside_controller" ng-init="init();" ng-cloak>
	<div class="kotha-sidebar">		
		<!--Publicidad-->		
		<?php $get_publicidad_banner = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=box', false, $context_publicidad);  ?>
		<?php $box1 = json_decode($get_publicidad_banner)->data; ?>
		<?php if($box1 != null): ?>
			<aside class="widget add-widget dead-300 aside_publicidad_1" style="margin-bottom: 20px; padding: 0px; height: 460px;">
				<div class="add-image" style="max-height: 20em;">
					<a href="" ng-click="redireccionar('<?php echo $box1->LINK; ?>', '<?php echo $box1->ID; ?>');"><img src="<?php echo $global_public_repo .'/'. $box1->IMAGEN; ?>" alt="" style="height: 460px; width: 100%;"></a>

				</div>
			</aside>
		<?php endif; ?>
		<!--Notas destacadas-->
		<?php
			$INICIO=$SECCIONES["INICIO"];
			$articulos_principales = $INICIO["articulo-principal"];

			$articulo1 = $ARTICULOS->{$articulos_principales[0]};
			$articulo2 = $ARTICULOS->{$articulos_principales[2]};
			$articulo3 = $ARTICULOS->{$articulos_principales[3]};
			$articulo4 = $ARTICULOS->{$articulos_principales[1]};
			$articulo5 = $ARTICULOS->{$articulos_principales[4]};
		?>
		<aside class="widget latest-post-widget aside_notas_destacadas" style="background: #ffffff; margin-bottom: 15px;">
			<p class="widget-title text-uppercase text-center">NOTAS DESTACADAS</p>
			<ul>
				<li class="media">
					<div class="media-left">
						<a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo1->PERMALINK?>" class="popular-img"><img src="<?php echo $global_public_repo.'/'.$articulo1->IMAGEN; ?>" alt="" style="height: 76px; width: 103px;">
						</a>
					</div>
					<div class="latest-post-content">
						<p class="text-uppercase"><a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo1->PERMALINK?>"><?php echo $articulo1->TITULO_ARTICULO  ?></a></p>
					</div>
				</li>
				<li class="media">
					<div class="media-left">
						<a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo2->PERMALINK?>" class="popular-img"><img src="<?php echo $global_public_repo.'/'.$articulo2->IMAGEN; ?>" alt="" style="height: 76px; width: 103px;">
						</a>
					</div>
					<div class="latest-post-content">
						<p class="text-uppercase"><a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo2->PERMALINK?>"><?php echo $articulo2->TITULO_ARTICULO  ?></a></p>
					</div>
				</li>
				<li class="media">
					<div class="media-left">
						<a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo3->PERMALINK?>" class="popular-img"><img src="<?php echo $global_public_repo.'/'.$articulo3->IMAGEN; ?>" alt="" style="height: 76px; width: 103px;">
						</a>
					</div>
					<div class="latest-post-content">
						<p class="text-uppercase"><a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo3->PERMALINK?>"><?php echo $articulo3->TITULO_ARTICULO  ?></a></p>
					</div>
				</li>
				<li class="media">
					<div class="media-left">
						<a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo4->PERMALINK?>" class="popular-img"><img src="<?php echo $global_public_repo.'/'.$articulo4->IMAGEN; ?>" alt="" style="height: 76px; width: 103px;">
						</a>
					</div>
					<div class="latest-post-content">
						<p class="text-uppercase"><a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo4->PERMALINK?>"><?php echo $articulo4->TITULO_ARTICULO  ?></a></p>
					</div>
				</li>
				<li class="media" id="aside_articulo_5">
					<div class="media-left">
						<a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo5->PERMALINK?>" class="popular-img"><img src="<?php echo $global_public_repo.'/'.$articulo5->IMAGEN; ?>" alt="" style="height: 76px; width: 103px;">
						</a>
					</div>
					<div class="latest-post-content">
						<p class="text-uppercase"><a href="<?php echo $ref_rel;?>articulo/<?php echo $articulo5->PERMALINK?>"><?php echo $articulo5->TITULO_ARTICULO  ?></a></p>
					</div>
				</li>
			</ul>
		</aside>
		<!--Dona-->
		<aside class="widget add-widget aside_dona" id="principal_dona">
			<div class="add-image">
				<div>
					<a href=""><img src="<?php echo $ref_rel; ?>assets/images/maiz/Manos-palomero.JPG" alt="" id="principal_dona_imagen"/></a>
				</div>
				<div style="margin-top: 25px;">
					<span id="principal_dona_texto">Con tu ayuda podemos seguir protegiendo el maíz mexicano</span>
				</div>
				<div style="margin-top: 55px; display: block;">
					<button class="rosa" onclick="location.href='<?php echo $ref_rel;?>dona?ref=dona_aqui';" id="boton_dona">DONA</button>
				</div>
			</div>
		</aside>
		<!--Lista de Youtube-->

		<aside class="widget latest-post-widget aside_videos" id="principal_videos">
			<div class="col-md-12" style="padding: 5px 0px; display: flex; height: 60px;">
				<div class="col-md-5 col-sm-3 col-xs-5">
					<img class="img-responsive img-youtube" src="<?php echo $ref_rel;?>assets/images/logo_youtube.png">
				</div>
				<div class="col-md-7 col-sm-9 col-xs-7" style="padding: 5px 0px; margin: auto 5px; width: 90%;">
					<span style="font-size: 12px; font-weight: 800; padding: 0px;">VIDEOS RECOMENDADOS</spaan>
					</div>
				</div>
				<?php
				for ($i=0; $i < 5 ; $i++) { 
					echo '<div class="col-md-12 video-row" onclick="window.open(\'' . $YOUTUBE[$i]->LINK_VIDEO . '\', \'_blank\')">';
					echo '	<div class="col-md-5 col-xs-6">';
					echo '		<img class="video-play-img" src="'.$ref_rel.'assets/images/video-play-negro.svg">';	
					echo '	</div>';
					echo '	<div class="col-md-7 col-xs-10" style="padding: 5px 0px; margin: auto 5px;">';
					echo '		<p class="video-titulo">' . $YOUTUBE[$i]->TITULO . '</p>';
					echo '	</div>';
					echo '</div>';
				}
				?>
			</div>
		</aside>

		<!--Publicidad-->		
		<?php $get_publicidad_banner = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=box', false, $context_publicidad);  ?>
		<?php $box2 = json_decode($get_publicidad_banner)->data; ?>
		<?php if($box2 != null): ?>
			<aside class="widget add-widget dead-300 aside_publicidad_2" style="margin-bottom: 20px; padding: 0px; height: 460px;">
				<div class="add-image" style="max-height: 20em;">
					<a href="" ng-click="redireccionar('<?php echo $box2->LINK; ?>', '<?php echo $box2->ID; ?>');"><img src="<?php echo $global_public_repo .'/'. $box2->IMAGEN; ?>" alt="" style="height: 460px; width: 100%;"></a>

				</div>
			</aside>
		<?php endif; ?>



		<!--Contacto-->
		<aside class="widget news-letter-widget aside_contacto" id="tarjeta_contacto">
			<div>
				<p class="text-center titulo_ARTICULO" style="text-align: center; font-size: 25px;">CONTACTO</p>
				<form style="margin-bottom: 25px; margin-top: 25px;">			
					<div class="col-md-12" style="margin-bottom: 15px;">
						<!-- <label id="label_contacto">Nombre</label> -->
						<input placeholder="Nombre" type="text" class="form-control" id="name" name="name" ng-model="contacto.NOMBRE" required style="border-radius: 18px;"/>
					</div>
					<div class="col-md-12" style="margin-bottom: 15px;">
						<!-- <label id="label_contacto">Apellidos</label> -->
						<input placeholder="Apellidos" type="text" class="form-control" id="lastname" name="lastname" ng-model="contacto.APELLIDO" required style="border-radius: 18px;"> 
					</div>
					<!-- <div class="col-md-12" style="margin-bottom: 15px;"> -->
					<div class="col-md-12" style="margin-bottom: 15px;">
						<!-- <label id="label_contacto">Email</label> -->
						<input placeholder="Email" type="email" class="form-control" id="email" name="email"  ng-model="contacto.CORREO" required style="border-radius: 18px; margin-bottom: 0px; padding-right: 5px;">
					</div>
					<div class="col-md-12" style="margin-bottom: 15px;">
						<!-- <label id="label_contacto">Teléfono (opcional)</label> -->
						<input placeholder="Teléfono (opcional)" type="text" class="form-control" id="telefono" name="telefono" ng-model="contacto.TELEFONO" style="border-radius: 18px;">
					</div>
					<!-- </div>							 -->
					<div class="col-md-12" style="margin-bottom: 15px;">
						<!-- <label id="label_contacto">Mensaje</label> -->
						<textarea placeholder="Mensaje" class="form-control" rows="4" id="message" name="message" ng-model="contacto.MENSAJE" required style="border-radius: 18px;"></textarea>
					</div>
					<input type="hidden" id="recaptcha">
					<div class="col-md-12" style="padding: 0px;">
						<button type="submit" class="col-sm-12 col-md-12 btn-contacto-enviar rosa" ng-click="btn_contacto();" style="width: 35%; font-size: 15px; margin-top: 10px; background: #888484; color: #fff5f5; border: 0px solid; position: relative; left: 33%;">Enviar</button>
					</div>
				</form>
				<script>
	              grecaptcha.ready(function() {
	                grecaptcha.execute('<?php echo SITE_KEY; ?>', {action: 'submit'}).then(function(token) {
	                  //El sitio sugiere que aquí se agregue lógica para enviar al backend, pero creo que en esta ocasion no es necesario.
	                  document.getElementById('recaptcha').value=token;
	                });
	              });
	            </script>
			</div>
		</aside>


	</div>
</div>

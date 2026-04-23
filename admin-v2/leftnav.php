<?php 
	$vista_modulo = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/modulo_vista_actual/?view='.$_REQUEST["view"],false, $context);
	$VISTA = json_decode($vista_modulo)->data[0];

	$img = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/get_imagen/icono/instancia/?instancia='.$_SESSION["usuario"]->ID_INSTANCIA, false, $context);
	$imagenes = json_decode($img)->data[0];
	//var_dump($imagenes);
?>	
<!--begin::Aside-->
<div class="aside aside-left aside-fixed d-flex flex-column flex-row-auto" id="kt_aside">
	<!--begin::Brand-->
	<div class="brand flex-column-auto" id="kt_brand" style="overflow:hidden">
	<!--begin::Logo-->
		<?php if($imagenes->IMAGEN != NULL): ?>
		<div id="imagen" style="height: 50%;" >	
			<a id='imagen-logo' href="." class="brand-logo position-relative">
				<img alt="" src="<?=GLOBAL_PUBLIC_REPO.'/'.$imagenes->ICONO?>" style="width: 60px; display: block !important;"/>
			</a>  
		</div>	
		<?php else: ?>
			<a href="." class="brand-logo">
            	<img alt="Logo" src="assets/media/clever/clever-cloud-color.svg" style="width: 90%; height: -webkit-fill-available; margin-left: 10px;" />
        	</a>
		<?php endif; ?>
    </div>
	<!--begin::Logo-->
	<!--end::Brand-->
	<!--begin::Aside Menu-->
	<div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">
		<!--begin::Menu Container-->
		<div id="kt_aside_menu" class="aside-menu my-10" data-menu-vertical="1" data-menu-scroll="1" data-menu-dropdown-timeout="500">
			<!--begin::Menu Nav-->
			<ul class="menu-nav">
		        <?php for ($i=0; $i < count($MODULOS_VISTAS) ; $i++): ?>
		  			<?php  
		  				$VISTAS = $MODULOS_VISTAS[$i]->MODULO_VISTAS;
						$active = "";
						if ($VISTA->ID_MODULO == $MODULOS_VISTAS[$i]->MODULO_ID){
                    		$active = "menu-item-open";
                		}
                	?>
					<?php if($VISTA->ID_MODULO == $MODULOS_VISTAS[$i]->MODULO_ID): ?>
						<li class="menu-item menu-item-submenu menu-item-open <?php echo $active; ?>" aria-haspopup="true" data-menu-toggle="hover">
					<?php else: ?>
						<li class="menu-item menu-item-submenu <?php echo $active; ?>" aria-haspopup="true" data-menu-toggle="hover">
					<?php endif; ?>
						<a href="javascript:;" class="menu-link menu-toggle">
						
							<!-- <img src="assets/media/app-icons/" style="width: 40px; margin: 0px 15px 5px 5px;"> -->
							<?php echo $MODULOS_VISTAS[$i]->MODULO_ICONO_V2; ?>
							<?php if($VISTA->ID_MODULO == $MODULOS_VISTAS[$i]->MODULO_ID): ?>
								<script>
									let icono = document.querySelector("#icono-"+<?= $MODULOS_VISTAS[$i]->MODULO_ID; ?>);
									icono.style.color = "#3699ff";
								</script>
							<?php else: ?>
							<?php endif; ?>
							<?php if($_SESSION["usuario"]->TITULO_INSTANCIA == "Super Soya Cloud" && ($MODULOS_VISTAS[$i]->MODULO_NOMBRE == "Productos" || $MODULOS_VISTAS[$i]->MODULO_NOMBRE == "Proveedores" || $MODULOS_VISTAS[$i]->MODULO_NOMBRE == "Compras" || $MODULOS_VISTAS[$i]->MODULO_NOMBRE == "Ventas" || $MODULOS_VISTAS[$i]->MODULO_NOMBRE == "Presupuestos" || $MODULOS_VISTAS[$i]->MODULO_NOMBRE == "Cuentas por pagar" )): ?>
								
								<span class="menu-text" onclick="window.open(`./?view=<?= $VISTAS[0]->VISTA_SCRIPT;?>&menu=<?= $VISTAS[0]->VISTA_SCRIPT;?>`, `_self`);">
									<?php echo $MODULOS_VISTAS[$i]->MODULO_NOMBRE; ?>
								</span>
							<?php elseif($_SESSION["usuario"]->TITULO_INSTANCIA == "Super Soya Cloud" && $MODULOS_VISTAS[$i]->MODULO_NOMBRE == "Tiendas" ): ?>
								<span class="menu-text" onclick="window.open(`./?view=<?php echo $VISTAS[0]->VISTA_SCRIPT;?>&menu=<?= $VISTAS[0]->VISTA_SCRIPT;?>`, `_self`);">
									<?php echo $MODULOS_VISTAS[$i]->MODULO_NOMBRE; ?>
								</span>
							<?php else: ?>
								<span class="menu-text">
									<?php echo $MODULOS_VISTAS[$i]->MODULO_NOMBRE; ?>
								</span>
							<?php endif ?>
							<i class="menu-arrow"></i>
						</a>
						
						<div class="menu-submenu">
							<i class="menu-arrow"></i>
							<ul class="menu-subnav">
								<li class="menu-item menu-item-parent" aria-haspopup="true">
									<span class="menu-link" >
										<span class="menu-text"><?php echo $MODULOS_VISTAS[$i]->MODULO_NOMBRE; ?></span>
									</span>
								</li>
								<?php for ($j=0; $j < count($VISTAS); $j++): ?>
									<?php 
										$view_active = "";
										if ($_REQUEST["menu"] == $VISTAS[$j]->VISTA_SCRIPT){
		                            		$view_active = "menu-item-active";
		                        		}
										// Verificar si la vista debe mostrarse en el leftnav
										$mostrar_en_leftnav = true;
										if (isset($VISTAS[$j]->VISTA_LEFTNAV_ON)) {
											// Si es "0", no mostrar en leftnav
											if ($VISTAS[$j]->VISTA_LEFTNAV_ON === "0") {
												$mostrar_en_leftnav = false;
											}
										}
		                        	?>
									<?php if($mostrar_en_leftnav): ?>
									<li class="menu-item <?php echo $view_active; ?>" aria-haspopup="true">
										<a class="menu-link"  href="./?view=<?php echo $VISTAS[$j]->VISTA_SCRIPT;?>&menu=<?php echo $VISTAS[$j]->VISTA_SCRIPT;?>">
											<i class="menu-bullet menu-bullet-dot">
												<span></span>
											</i>
											<span class="menu-text"><?php echo $VISTAS[$j]->VISTA_NOMBRE;?></span>
										</a>
									</li>
									<?php endif; ?>
								<?php endfor; ?>
							</ul>
						</div>
					</li>
				<?php endfor; ?>

				<!--begin::Toggle-->
				<button class="brand-toggle btn btn-sm px-0" id="kt_aside_toggle" style="background-color: white;">
					<i class="icon-xl text-primary fas fa-bars" style="margin-left: .4rem;"></i>
				</button>
				<!--end::Toolbar-->
				
			</ul>
			<!--end::Menu Nav-->
		</div>
		<!--end::Menu Container-->
	</div>
	<!--end::Aside Menu-->
</div>
<!--end::Aside-->
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script>
	function listenSideBar(event){
		let imagen = document.querySelector('#imagen-logo');
		let width = $("#kt_aside").width();
		if(width != 70){
			imagen.innerHTML = `<img alt="" src="<?=GLOBAL_PUBLIC_REPO.'/'.$imagenes->ICONO?>" style="width: 60px; display: block;"/>`;
		}else {
			imagen.innerHTML = `<img alt="" src="<?=GLOBAL_PUBLIC_REPO.'/'.$imagenes->IMAGEN?>" style="width: 92%; display: block !important;"/>`;
		}
	}
	function listenSideBar2(){
		let imagen = document.querySelector('#imagen-logo');
		let width = $("#kt_aside").width();
		if(width != 70){
			imagen.innerHTML = `<img alt="" src="<?=GLOBAL_PUBLIC_REPO.'/'.$imagenes->IMAGEN?>" style="width: 92%; display: block !important;"/>`;						
			$("#kt_aside_toggle").addClass("active");
		}else{
			imagen.innerHTML = `<img alt="" src="<?=GLOBAL_PUBLIC_REPO.'/'.$imagenes->ICONO?>" style="width: 60px; display: block;"/>`;
			$("#kt_aside_toggle").removeClass("active");
		}
		return width;
	}
	//listenSideBar()
	$("#kt_body").ready(function(e){
		let imagen = document.querySelector('#imagen-logo');

		$("#kt_aside").hover(
			function () { //hover over
				if (!$("#kt_aside_toggle").hasClass("active")){
					imagen.innerHTML = `<img alt="" src="<?=GLOBAL_PUBLIC_REPO.'/'.$imagenes->IMAGEN?>" style="width: 92%; display: block !important;"/>`;
				}
			}, 		
			function () { //hover out
				if (!$("#kt_aside_toggle").hasClass("active")){
					imagen.innerHTML = `<img alt="" src="<?=GLOBAL_PUBLIC_REPO.'/'.$imagenes->ICONO?>" style="width: 60px; display: block;"/>`;
				}
			}
		);
	});

	
	$("#kt_aside_toggle").click(function(){
		listenSideBar2();
	});
</script>
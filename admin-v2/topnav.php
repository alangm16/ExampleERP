<?php $reponse = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/usuario_profile/', false, $context); 
$IMAGEN = json_decode($reponse)->data;
$imagen = GLOBAL_PUBLIC_REPO."/".$IMAGEN -> IMAGEN;

$vista_modulo = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/modulo_vista_actual/?view='.$_REQUEST["view"],false, $context);
$VISTA = json_decode($vista_modulo)->data[0];

$tutoriales = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/get_all_tutoriales_from_vista/?vista='.$_REQUEST["view"],false, $context);
$TUTORIALES = json_decode($tutoriales)->data;

?>
<!--begin::Header-->
<div id="kt_header" class="header header-fixed" style="height: 40px;">
	<!--begin::Container-->
	<div class="container-fluid d-flex align-items-stretch justify-content-between topnav-color">
		<!--begin::Header Menu Wrapper-->
		<div class="header-menu-wrapper header-menu-wrapper-left" id="kt_header_menu_wrapper">
			<!--begin::Header Menu-->
			<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">


				<!-- <ul class="menu-nav">
					<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false">
						<a href="." class="menu-link">
							<span class="menu-text">Inicio</span>
							<i class="menu-arrow"></i>
						</a>
					</li>
				</ul> -->				
			<?php if (!isset($_REQUEST["view"]) || $_REQUEST["view"] == ""): ?>

				<div class="d-flex align-items-center flex-wrap mr-1">
					<!--begin::Page Heading-->
					<div class="d-flex align-items-baseline flex-wrap mr-0">
						<!--begin::Page Title-->
						<!-- <img alt="Logo" src="assets/media/clever/clever-cloud-color.svg" style="width: 45%; height: -webkit-fill-available;" />  -->
						<h5 class="text-white font-weight-bold my-1 mr-5">
							<?php echo $_SESSION["usuario"]->TITULO_INSTANCIA;?>
						</h5>
						<!--end::Page Title-->					
					</div>
					<!--end::Page Heading-->
				</div>

				<!--begin::Header Nav-->
				<ul class="menu-nav">					
					<?php if ($WEBSITE->LINK_HOME != ""): ?>
						<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false">
							<a href="<?php echo $WEBSITE->LINK_HOME; ?>" target="_blank" class="menu-link">
								<span class="menu-text">Ir a mi sitio web</span>
								<i class="menu-arrow"></i>
							</a>
						</li>
					<?php endif; ?>
					<?php if (count($INSTANCIAS) > 1): ?>
						<li class="menu-item menu-item-submenu menu-item-rel" data-menu-toggle="click" aria-haspopup="true">
							<a href="javascript:;" class="menu-link menu-toggle">
								<span class="menu-text">Cambiar negocio <i class="icon-sm  text-primary-topnav fas fa-angle-down ml-2" style="margin-top: 1px;"></i>  </span>
								<i class="menu-arrow"></i>
							</a>
							<div class="menu-submenu menu-submenu-classic menu-submenu-left">
								<ul class="menu-subnav clever-instancias">
									<?php
                    					for ($i=0; $i < count($INSTANCIAS) ; $i++) {
											echo '<li class="menu-item" aria-haspopup="true">';
											echo '	<a href="./?new_token='.$INSTANCIAS[$i]->HASH.'" class="menu-link" style="padding: 5px 15px;">';
											echo '		<span class="menu-text">'.$INSTANCIAS[$i]->TITULO.'</span>';
											echo '	</a>';
											echo '</li>';
										}
									?>
								</ul>
							</div>
						</li>
					<?php endif; ?>
				</ul>	
			<?php else: ?>					
					<!--TopNav-->
					<div class="d-flex align-items-center flex-wrap mr-1">
						<!--begin::Page Heading-->
						<div class="d-flex align-items-baseline flex-wrap mr-0">
							<!--begin::Page Title-->
							<!-- <img alt="Logo" src="assets/media/clever/clever-cloud-color.svg" style="width: 45%; height: -webkit-fill-available;" />  -->
							<div class="d-flex align-items-center">								
								<h4 id="moduloName" class="text-white font-weight-bold my-1 mr-5">
									<?php 
									// Mostrar el nombre del módulo siempre que estemos en una vista
									if (isset($_REQUEST["view"]) && !empty($_REQUEST["view"])) {
										if (isset($VISTA->MODULO) && !empty($VISTA->MODULO)) {
											echo $VISTA->MODULO;
										} else {
											// Fallback: usar el nombre del módulo desde la variable $module
											echo ucfirst($module);
										}
									}
									?>
								</h4>
								<div class="separator separator-ver bg-white opacity-20 mr-5" style="height: 25px;"></div>
							</div>
							<!--end::Page Title-->					
						</div>
						<!--end::Page Heading-->
					</div>


						<ul class="menu-nav">
						<?php 							
							//var_dump($VISTA);
						?>
						<?php for ($i=0; $i < count($topnav) ; $i++): ?>
							<?php if ($topnav[$i]->NIVEL==1): ?>
                				<?php if ($topnav[$i]->TIPO=="S"): ?>
                					<?php if ($topnav[$i]->ID_TOP_GROUP==null || $topnav[$i]->ID_TOP_GROUP=="0"): ?>
										<?php if($topnav[$i]->ID == $VISTA->ID): ?>
											<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false">
												<a href="./?view=<?php echo $topnav[$i]->SCRIPT;?>&menu=<?php echo $topnav[$i]->SCRIPT;?>"  class="menu-link bg-secondary bg-gradient" style="height: 25px;">
													<span class="menu-text"><?php echo $topnav[$i]->NOMBRE; ?></span>
													<i class="menu-arrow"></i>
												</a>
											</li>
										<?php else: ?>
											<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false">
												<a href="./?view=<?php echo $topnav[$i]->SCRIPT;?>&menu=<?php echo $topnav[$i]->SCRIPT;?>"  class="menu-link">
													<span class="menu-text"><?php echo $topnav[$i]->NOMBRE; ?></span>
													<i class="menu-arrow"></i>
												</a>
										</li>
										<?php endif; ?>
                					<?php endif; ?>                					
                				<?php else: ?>
                					<li class="menu-item menu-item-submenu menu-item-rel" data-menu-toggle="click" aria-haspopup="true">
									<?php if($topnav[$i]->ID == $VISTA->ID_TOP_GROUP): ?>
										<a href="javascript:;" class="menu-link menu-toggle bg-secondary bg-gradient" style="height: 25px;">
											<span class="menu-text"><?php echo $topnav[$i]->NOMBRE; ?><i class="icon-sm  text-secondary fas fa-angle-down ml-2" style="margin-top: 1px;"></i> </span>
											<i class="menu-arrow"></i>
										</a>
									<?php else: ?>
										<a href="javascript:;" class="menu-link menu-toggle">
											<span class="menu-text"><?php echo $topnav[$i]->NOMBRE; ?> <i class="icon-sm  text-primary-topnav fas fa-angle-down ml-2" style="margin-top: 1px;"></i> </span>
											<i class="menu-arrow"></i>
										</a>
									<?php endif; ?>
										<div class="menu-submenu menu-submenu-classic menu-submenu-left">
											<ul class="menu-subnav">
												<?php
													$topnavModules=$topnav;
			                    					for ($j=0; $j < count($topnavModules) ; $j++) {
			                    						if ($topnavModules[$j]->NIVEL==1 && $topnavModules[$j]->TIPO=="S" && $topnavModules[$j]->ID_TOP_GROUP == $topnav[$i]->ID) {
															if($topnavModules[$j]->NOMBRE == $VISTA->VISTA){
																echo '<li class="menu-item" aria-haspopup="true">';
																echo '	<a href="./?view='.$topnavModules[$j]->SCRIPT.'&menu='.$topnavModules[$j]->SCRIPT.'" class="menu-link bg-secondary bg-gradient" style="padding: 5px 15px;">';
																echo '		<span class="menu-text">'.$topnavModules[$j]->NOMBRE.'</span>';
																echo '	</a>';
																echo '</li>';
															}else{
																echo '<li class="menu-item" aria-haspopup="true">';
																echo '	<a href="./?view='.$topnavModules[$j]->SCRIPT.'&menu='.$topnavModules[$j]->SCRIPT.'" class="menu-link" style="padding: 5px 15px;">';
																echo '		<span class="menu-text">'.$topnavModules[$j]->NOMBRE.'</span>';
																echo '	</a>';
																echo '</li>';
															}
			                    						}													
													}
												?>
											</ul>
										</div>
									</li>
                				<?php endif; ?>
                			<?php endif; ?>
						<?php endfor; ?>
					
						</ul>
				<!--end::Header Nav-->
			<?php endif; ?>
			</div>
			<!--end::Header Menu-->
		</div>
		<!--end::Header Menu Wrapper-->
		<!--begin::Topbar-->
		<div class="topbar">
			<!--begin::Notifications-->
			<div class="dropdown">
				<!--begin::Toggle-->
				<div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px" id="div-not">
					<div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1">
						<span class="svg-icon svg-icon-xl svg-icon-primary">
							<i class="flaticon2-notification"></i>
							<?php 
							if($NOTIFICACIONES->campana->response === "success") {
								$n = count(array_filter($NOTIFICACIONES->campana->data, function($obj) {
									if ($obj->VISTO == 0) {
										return true;
									}
								}));
								if($n > 0 && $_SESSION["notificaciones"]["campana"][$_SESSION["token"]]) {
									echo '
									<span class="label label-rounded label-sm label-danger" id="span-not" style="position: absolute;top: 18px;right: 9px;">'. $n . '</span>';
								}
							}
							?>
						</span>
						<span class="pulse-ring"></span>
					</div>
				</div>
				<!--end::Toggle-->
				<!--begin::Dropdown-->
				<div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg">
					<form>
						<!--begin::Header-->
						<div class="d-flex flex-column pt-4 bgi-size-cover bgi-no-repeat rounded-top" style="border-bottom: 1px solid #eaeaea;">
							<!--begin::Title-->
							<h4 class="d-flex flex-center rounded-top">
								<span>Notificaciones</span>
								<span class="btn btn-text btn-primary btn-sm font-weight-bold btn-font-md ml-2">
								<?php 
									if($NOTIFICACIONES->campana->response === "success") {
										echo $n;
									}
									else{
										echo 0;
									}
								?>
								</span>
							</h4>
							<!--end::Title-->
							<!--begin::Tabs-->
							<!--<ul class="nav nav-bold nav-tabs nav-tabs-line nav-tabs-line-3x nav-tabs-line-transparent-white nav-tabs-line-active-border-success mt-3 px-8" role="tablist">
								<li class="nav-item active show">
									<a class="nav-link" data-toggle="tab" href="#topbar_notifications_events">Bandeja</a>
								</li>
							</ul>-->
							<!--end::Tabs-->
						</div>
						<!--end::Header-->
						<!--begin::Content-->
						<div class="tab-content">
							<!--begin::Tabpane-->
							<div class="tab-pane active show" id="topbar_notifications_events" role="tabpanel">
								<!--begin::Nav-->
								<div class="navi navi-hover scroll my-4" data-scroll="true" data-height="300" data-mobile-height="200">
									<!--begin::Item-->
									<?php
									if($NOTIFICACIONES->campana->response === "success") {
										foreach ($NOTIFICACIONES->campana->data as $key => $d) {
											?>
											<a href="#" class="navi-item <?= $d->VISTO == 0 ? 'bg-light border-bottom' : ''?>">
												<div class="navi-link">
													<div class="navi-text">
														<div class="font-weight-bold"><?=$d->TITULO?></div>
														<div class="text-muted"><?=$d->DESCRIPCION?></div>
													</div>
												</div>
											</a>
											<?php
										}
									}
									else{
										?>
										<a href="#" class="navi-item">
											<div class="navi-link">
												<div class="navi-text">
													<div class="font-weight-bold">No hay notificaciones disponibles</div>
													<div class="text-muted">Por el momento no hay notificaciones disponibles</div>
												</div>
											</div>
										</a>
										<?php
									}
									?>
									<!--end::Item-->
								</div>
								<!--end::Nav-->
							</div>
							<!--end::Tabpane-->
						</div>
						<!--end::Content-->
					</form>
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Notifications-->
			<?php if (count($TUTORIALES) >= 1): ?>
			<!--begin::Tutoriales-->
			<div class="dropdown">
				<!--begin::Toggle-->
				<div class="topbar-item" data-toggle="dropdown" data-offset="0px,0px" aria-expanded="false">
					<div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1">
						<i class="icon-xl fas fa-question-circle"></i>
					</div>
				</div>
				<!--end::Toggle-->
				<!--begin::Dropdown-->
				<div class="dropdown-menu p-0 m-0 dropdown-menu-anim-up dropdown-menu-md dropdown-menu-right" style="">
					<div class="d-flex flex-column pt-5 bgi-size-cover bgi-no-repeat rounded-top" style="border-bottom: 1px solid #eaeaea;">
						<!--begin::Title-->
						<h4 class="d-flex flex-center rounded-top">
							<span>Ayuda <i class="icon fas fa-question-circle"></i></span>							
						</h4>
						<!--end::Title-->
					</div>
					<!--begin::Nav-->
					<ul class="navi navi-hover py-3">
						<?php for ($i = 0; $i < count($TUTORIALES); $i++): ?>
							<li class="navi-item">
								<a class="navi-link" href="<?php echo $TUTORIALES[$i]->VALUE; ?>" target="_blank" rel="noopener noreferrer" style="cursor: pointer;">
									<span class="navi-text">
										<?php echo $TUTORIALES[$i]->TITULO; ?>
									</span>
								</a>
							</li>
						<?php endfor; ?>
					</ul>
					<!--end::Nav-->
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Tutoriales-->
			<?php endif; ?>
			<!--begin::User-->
			<div class="topbar-item">
				<div class="btn btn-icon btn-icon-mobile w-auto" id="kt_quick_user_toggle">
					<span class="text-muted font-weight-bold font-size-base d-none d-md-inline mr-1">Bienvenido, </span>
					<span class="text-white font-weight-bolder font-size-base d-none d-md-inline mr-3"><?php echo explode(" ", $_SESSION["usuario"]->NOMBRE_USUARIO)[0];?></span>
					<?php if($IMAGEN -> IMAGEN == null) { ?>
					<span class="symbol symbol-lg-35 symbol-25 symbol-light-primary">
						<span class="symbol-label font-size-h5 font-weight-bold"><?php echo ucfirst($_SESSION["usuario"]->NOMBRE_USUARIO[0]);?></span>
					</span>
					<?php } else{?>
						
						<div class="symbol symbol-1 symbol-xxl-1 mr-1 align-self-start align-self-xxl-center">
															
														<div class="symbol-label" style="width: 35px;height: 35px;background-image: url(<?php echo $imagen; ?>)"></div>
															
											
						</div>
					<?php } ?>
				</div>
			</div>
			<!--end::User-->
		</div>
		<!--end::Topbar-->
	</div>
	<!--end::Container-->
</div>
<!--end::Header-->
<?php
	if($NOTIFICACIONES->alert_fijo->response === "success") {
?>
<!--begin::Footer-->
<div class="bg-danger py-4 d-flex flex-lg-column" style="position: relative; top: -5px;">
	<!--begin::Container-->
	<div class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-center">
		<!--begin::Copyright-->
		<div class="text-white">
			<span class="font-weight-bolder mr-2"><?=$NOTIFICACIONES->alert_fijo->data->TITULO?></span>
		</div>
		<div class="text-white">
			<span class=""><?=$NOTIFICACIONES->alert_fijo->data->DESCRIPCION?></span>
		</div>
		<!--end::Copyright-->
	</div>
	<!--end::Container-->
</div>
<!--end::Footer-->

<?php
    }
?>

<div class="modal fade" id="modal-video-tutorial" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-video-tutorial-titulo"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">				
					<iframe width="100%" height="560" id="modal-video-tutorial-iframe" src="" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>
<div id="kt_header" class="header header-fixed" style="height: 40px;">
	<!--begin::Container-->
	<div class="container-fluid d-flex align-items-stretch justify-content-between topnav-color">
		<!--begin::Header Menu Wrapper-->
		<div class="header-menu-wrapper header-menu-wrapper-left" id="kt_header_menu_wrapper">
			<!--begin::Header Menu-->
			<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
				<!--TopNav-->
				<div class="d-flex align-items-center flex-wrap mr-1">
					<!--begin::Page Heading-->
					<div class="d-flex align-items-baseline flex-wrap mr-0">
						<!--begin::Page Title-->
						<!-- <img alt="Logo" src="assets/media/clever/clever-cloud-color.svg" style="width: 45%; height: -webkit-fill-available;" />  -->
						<h5 id="moduloName" class="text-white font-weight-bold my-1 mr-5"> Lineamientos UX </h5>
						<!--end::Page Title-->
					</div>
					<!--end::Page Heading-->
				</div>
				<ul class="menu-nav">
					<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false">
						<a href="./?view=componentes-todos" class="menu-link" style="height: 25px; cursor: pointer;" contenteditable="false">
							<span class="menu-text">Componentes</span>
							<i class="menu-arrow"></i>
						</a>
					</li>
					<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false">
						<a href="./?view=tablas-tabla-completa" class="menu-link" contenteditable="false" style="cursor: pointer;">
							<span class="menu-text">Tabla simple</span>
							<i class="menu-arrow"></i>
						</a>
					</li>
					<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="true" data-menu-toggle="hover">
						<a href="javascript:;" class="menu-link menu-toggle" contenteditable="false" style="cursor: pointer;">
							<span class="menu-text">Perfil</span>
							<i class="fas fa-chevron-down text-white" style="font-size: 10px !important;margin-left: 5px;margin-top: 5px;"></i>
						</a>
						<div class="menu-submenu menu-submenu-classic menu-submenu-left">
							<ul class="menu-subnav">
								<li class="menu-item" aria-haspopup="true">
									<a href="./?view=perfil-simple" class="menu-link">
										<i class="menu-bullet menu-bullet-dot">
											<span></span>
										</i>
										<span class="menu-text">Perfil simple</span>
									</a>
								</li>
								<li class="menu-item" aria-haspopup="true">
									<a href="./?view=perfil-instancia" class="menu-link">
										<i class="menu-bullet menu-bullet-dot">
											<span></span>
										</i>
										<span class="menu-text">Perfil instancia</span>
									</a>
								</li>
							</ul>
						</div>
					</li>
					<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false">
						<a href="." class="menu-link" contenteditable="false" style="cursor: pointer;">
							<span class="menu-text">Wizard</span>
							<i class="menu-arrow"></i>
						</a>
					</li>
					<li class="menu-item menu-item-submenu menu-item-rel" aria-haspopup="false">
						<a href="." class="menu-link" contenteditable="false" style="cursor: pointer;">
							<span class="menu-text">Dashboard</span>
							<i class="menu-arrow"></i>
						</a>
					</li>
				</ul>
				<!--end::Header Nav-->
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
						</span>
						<span class="pulse-ring"></span>
					</div>
				</div>
				<!--end::Toggle-->
				<!--begin::Dropdown-->
				<div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg">
					<form class="ng-pristine ng-valid">
						<!--begin::Header-->
						<div class="d-flex flex-column pt-4 bgi-size-cover bgi-no-repeat rounded-top" style="border-bottom: 1px solid #eaeaea;">
							<!--begin::Title-->
							<h4 class="d-flex flex-center rounded-top">
								<span>Notificaciones</span>
								<span class="btn btn-text btn-primary btn-sm font-weight-bold btn-font-md ml-2">0</span>
							</h4>
							<!--end::Title-->
						</div>
						<!--end::Header-->
						<!--begin::Content-->
						<div class="tab-content">
							<!--begin::Tabpane-->
							<div class="tab-pane active show" id="topbar_notifications_events" role="tabpanel">
								<!--begin::Nav-->
								<div class="navi navi-hover scroll my-4 ps" data-scroll="true" data-height="300" data-mobile-height="200" style="height: 300px; overflow: hidden;">
									<!--begin::Item-->
									<a href="#" class="navi-item">
										<div class="navi-link">
											<div class="navi-text">
												<div class="font-weight-bold">No hay notificaciones disponibles</div>
												<div class="text-muted">Por el momento no hay notificaciones disponibles</div>
											</div>
										</div>
									</a>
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
			<div class="dropdown">
				<!--begin::Toggle-->
				<div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px" aria-expanded="false">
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
					<ul class="navi navi-hover py-4">
						<li class="navi-item">
							<a href="#" class="navi-link" contenteditable="false" style="cursor: pointer;">
								<span class="navi-text">¿Cómo dar de alta un nuevo producto en el inventario?</span>
							</a>
						</li>
						<li class="navi-item">
							<a href="#" class="navi-link" contenteditable="false" style="cursor: pointer;">
								<span class="navi-text">¿Cómo agregar existencias al inventario?</span>
							</a>
						</li>
						<li class="navi-item">
							<a href="#" class="navi-link" contenteditable="false" style="cursor: pointer;">
								<span class="navi-text">¿Cómo mover existencias entre almacenes?</span>
							</a>
						</li>
					</ul>
					<!--end::Nav-->
				</div>
				<!--end::Dropdown-->
			</div>
			<!--begin::User-->
			<div class="topbar-item">
				<div class="btn btn-icon btn-icon-mobile w-auto" id="kt_quick_user_toggle">
					<span class="text-muted font-weight-bold font-size-base d-none d-md-inline mr-1">Bienvenido, </span>
					<span class="text-white font-weight-bolder font-size-base d-none d-md-inline mr-3">Hipolito</span>
					<span class="symbol symbol-lg-35 symbol-25 symbol-light-primary">
						<span class="symbol-label font-size-h5 font-weight-bold">H</span>
					</span>
				</div>
			</div>
			<!--end::User-->
		</div>
		<!--end::Topbar-->
	</div>
	<!--end::Container-->
</div>
<div class="side-navigation-menu">
	<!-- Categories menu -->
	<div class="category-menu-wrapper">
		<!-- Menu -->
		<ul class="categories">
			<li class="square-logo">
                <img src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/20220504100347b3d9f72a3e94a8efc6081a6351333e57.svg" alt="">
			</li>
			<li class="category-link is-active" data-navigation-menu="onepagers">
				<i class="sl sl-icon-list"></i>
			</li>
            <li class="category-link" data-navigation-menu="menuservicios">
				<i class="sl sl-icon-rocket"></i>
			</li>
		</ul>
		<!-- Menu -->
	</div>
	<!-- /Categories menu -->
	<!-- Navigation menu -->
	<div id="onepagers" class="navigation-menu-wrapper animated preFadeInRight fadeInRight">
		<!-- Navigation Header -->
		<div class="navigation-menu-header">
			<span>Menú principal</span>
			<a class="ml-auto hamburger-btn navigation-close" href="javascript:void(0);">
				<span class="menu-toggle">
					<span class="icon-box-toggle active">
						<span class="rotate">
							<i class="icon-line-top"></i>
							<i class="icon-line-center"></i>
							<i class="icon-line-bottom"></i>
						</span>
					</span>
				</span>
			</a>
		</div>
		<!-- Navigation body -->
		<ul class="navigation-menu">
			<li class="">
				<a class="link" href="<?=$ref_rel;?>">
					<span class="material-icons">home</span>Inicio </a>
			</li>
			<li class="">
				<a class="link" href="<?=$ref_rel;?>/blog">
					<span class="material-icons">library_books</span>Blog </a>
			</li>
            <li class="">
				<a class="link" target="_blank" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustar%C3%ADa+hablar+con+un+asesor">
					<span class="material-icons">perm_phone_msg</span>Contáctanos </a>
			</li>
            <li class="has-children only-mobile">
                <a class="button button-signup btn-outlined is-bold btn-align light-btn rounded raised" href="<?php echo json_decode($SECCIONES["MENU"]["button"][0], true)["link"]; ?>" target="_blank" style="width: 80%; margin-top: 10px;">
                    <?php echo translate(json_decode($SECCIONES["MENU"]["button"][0], true)["texto"]); ?>
                </a>
            </li>
		</ul>
	</div>
    <!-- Navigation menu -->
	<div id="menuservicios" class="navigation-menu-wrapper animated preFadeInRight fadeInRight is-hidden">
		<!-- Navigation Header -->
		<div class="navigation-menu-header">
			<span>Servicios</span>
			<a class="ml-auto hamburger-btn navigation-close" href="javascript:void(0);">
				<span class="menu-toggle">
					<span class="icon-box-toggle active">
						<span class="rotate">
							<i class="icon-line-top"></i>
							<i class="icon-line-center"></i>
							<i class="icon-line-bottom"></i>
						</span>
					</span>
				</span>
			</a>
		</div>
		<!-- Navigation body -->
		<ul class="navigation-menu">
			<li class="has-children">
				<a class="parent-link has-new" href="#">
					<span class="material-icons">school</span>Cursos </a>
				<ul>
                    <li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
                            Transformación digital: Tecnología para empresas
                        </a>
					</li>
                    <li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
                            Startup Tech: Construye una empresa digital desde cero
                        </a>
					</li>
                    <li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
                            Estrategias de ciberseguridad para todos
                        </a>
					</li>
				</ul>
			</li>
            <li class="has-children">
				<a class="parent-link has-new" href="#">
					<span class="material-icons">assessment</span>Consultoría </a>
				<ul>
                    <li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
                            Consultoría de Transformación digital
                        </a>
					</li>
                    <li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
                            Consutoría para Startups Tech
                        </a>
					</li>
                    <li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
                            Auditoría de ciberseguridad
                        </a>
					</li>
				</ul>
			</li>
            <li class="has-children">
				<a class="parent-link has-new" href="#">
					<span class="material-icons">developer_mode</span>Desarrollo </a>
				<ul>
					<li>
						<a class="is-submenu" href="<?php echo $ref_rel;?>creamos-tu-presencia-en-linea">
                            Presencia en internet
                        </a>
					</li>
					<li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
                            Sistemas ERP/CRM
                        </a>
					</li>
					<li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
                            Desarrollo a la medida
                        </a>
					</li>
					<li>
						<a class="is-submenu" href="https://api.whatsapp.com/send?phone=5215591887370&text=Hola,+me+gustaría+hablar+con+un+asesor" target="_blank">
							Sistemas de Inteligencia Artificial
                        </a>
					</li>
				</ul>
			</li>
		</ul>
	</div>
</div>
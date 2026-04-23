<?php
// Redirección si está en el dominio alumnas.foodforlifeinstitute.com
if(isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] === 'alumnas.foodforlifeinstitute.com')
{
    $redirect_url = 'https://foodforlifeinstitute.com' . $_SERVER['REQUEST_URI'];
    header('Location: ' . $redirect_url, true, 301);
    exit();
}

if( $_SESSION["logged_in"]){ 
    $email=$_SESSION["usuario"]->EMAIL; 
    ?>
<style>
.header-login  .inicio
{
  display:none;
}
#link-shopping
{
    display:none;
}
</style>
<?php }else{ ?>
<style>
.cerrar {
  display:none;
}
</style>
<?php } ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Ibarra+Real+Nova:wght@400;700&family=Inter:wght@400&display=swap"
    rel="stylesheet">



    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const mobileMenu = document.getElementById("mobileMenu");
        const toggleBtn  = document.getElementById("menuToggle");
        const closeBtn   = document.getElementById("menuClose");
        const overlay    = document.getElementById("mobileOverlay");

        const openMenu = () => {
            mobileMenu?.classList.add("open");
            overlay?.classList.add("show");

            if (typeof updateMenuShift === "function") {
            const currentScroll = window.scrollY || document.documentElement.scrollTop || 0;
            updateMenuShift(currentScroll);
            }
        };

        const closeMenu = () => {
            mobileMenu?.classList.remove("open", "header-shifted");
            overlay?.classList.remove("show");
        };

        toggleBtn?.addEventListener("click", (e) => {
            e.stopPropagation();
            if (mobileMenu?.classList.contains("open")) closeMenu();
            else openMenu();
        });

        closeBtn?.addEventListener("click", closeMenu);
        overlay?.addEventListener("click", closeMenu);


        mobileMenu?.addEventListener("click", (e) => e.stopPropagation());

        document.addEventListener("click", (e) => {
            const clickedOutsideMenu   = mobileMenu ? !mobileMenu.contains(e.target) : true;
            const clickedOutsideToggle = toggleBtn  ? !toggleBtn.contains(e.target)  : true;
            if (clickedOutsideMenu && clickedOutsideToggle) {
            closeMenu();
            }
        });

        //  SUBMENUS (landing)
        const menuList = document.querySelector(".header-landing-mobile-menu");
        if (!menuList) return;

        // Inicializar cada <li>
        menuList.querySelectorAll(":scope > li").forEach((li) => {
            const subMenu = li.querySelector(":scope > ul");
            const link    = li.querySelector(":scope > a");
            if (!subMenu || !link) return;

            link.querySelectorAll(".submenu-toggle-icon").forEach((n) => n.remove());

            const icon = document.createElement("span");
            icon.className = "submenu-toggle-icon";
            const isOpen = li.classList.contains("open");
            icon.textContent = isOpen ? "−" : "+";
            icon.setAttribute("role", "button");
            icon.setAttribute("aria-expanded", isOpen ? "true" : "false");
            icon.style.cursor = "pointer";
            link.appendChild(icon);

            const toggleSubmenu = (e) => {
            e.preventDefault();
            e.stopPropagation();
            const nowOpen = li.classList.toggle("open");
            icon.textContent = nowOpen ? "−" : "+";
            icon.setAttribute("aria-expanded", nowOpen ? "true" : "false");
            };

            // Clic en el icono SIEMPRE abre/cierra
            icon.addEventListener("click", toggleSubmenu);

            const href = (link.getAttribute("href") || "").trim();
            if (href === "" || href === "#") {
            link.addEventListener("click", toggleSubmenu);
            }
        });
        });
    </script>



<header>
    <!--  mobile -->
    <div class="header-landing-main header-landing-mobile-only d-lg-none">
        <!-- toggle btn -->
        <button id="menuToggle" class="header-landing-toggle d-lg-none">
            <i class="icon-align-justify"></i>
        </button>

        <!-- logo -->
        <div class="header-landing-logo">
            <a href="<?= $ref_rel ?>inicio">
                <img src="<?= $ref_rel ?>assets/images/logoffl.png" alt="Logo">
            </a>
        </div>

        <div class="header-landing-mobile-icons">
            <!-- Carrito -->
            <!-- <div class="header-landing-cart">
                <a href="<?= $ref_rel ?>tienda" class="header-landing-cart__link">
                    <i class="icon-shopping-cart header-landing-cart__icon"></i>
                </a>
            </div> -->

            <!-- Login / Perfil -->
            <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === "true") { ?>
            <div class="header-landing-login" style="position: relative;">
                <button class="header-landing-login__toggle" id="profileBtnMobile">
                    <span class="header-landing-login__avatar"><i class="icon-user"></i></span>
                </button>

                <div class="header-landing-login__menu" id="dropdownUserMenuMobile">
                    <div class="header-landing-login__heading">Mi cuenta</div>
                    <hr>
                    <ul class="header-landing-login__list">
                        <li><a href="#" id="cursosMobile"><i class="icon-book-open"></i><span>Mis cursos</span></a></li>
                        <li><a href="#" id="calendarioMobile"><i class="icon-calendar"></i><span>Calendario</span></a></li>
                        <li><a href="<?= $ref_rel ?>aula/entregas-cursos-linea"><i class="icon-book-open"></i><span>Entregas</span></a></li>
                        <li><a href="<?= $ref_rel ?>aula/editar-usuario"><i class="icon-square-pen"></i><span>Editar usuario</span></a></li>
                    </ul>
                    <hr>
                    <ul class="header-landing-login__list">
                        <li><a href="<?= $ref_rel; ?>aula/login&logout=true" class="cerrar-sesion"><i class="icon-log-out" style="color:#C0392B;"></i><span>Cerrar sesión</span></a></li>
                        <li><a href="<?= $href="inicio"; ?>"><i class="icon-house"></i><span>Regresar al sitio</span></a></li>
                    </ul>
                </div>

                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        const sessionData = <?php echo json_encode($_SESSION); ?>;
                        const nombre = sessionData.usuario?.NOMBRE || '';
                        const apellidos = sessionData.usuario?.APELLIDOS || '';
                        const email = sessionData.usuario?.EMAIL || '';
                        const nombreCompleto = `${nombre} ${apellidos}`;

                        // Asignar enlaces dinámicos para móvil
                        document.getElementById("cursosMobile").href = "<?= $ref_rel; ?>aula/bienvenida-inicio&email=" + email;
                        document.getElementById("calendarioMobile").href = "<?= $ref_rel; ?>aula/calendario";

                        const btn = document.getElementById("profileBtnMobile");
                        const menu = document.getElementById("dropdownUserMenuMobile");

                        btn.addEventListener("click", function (e) {
                            e.stopPropagation();
                            menu.classList.toggle("open");
                        });

                        document.addEventListener("click", function () {
                            menu.classList.remove("open");
                        });
                    });
                </script>
            </div>
            <?php } else { ?>
                <!-- Mismo contenedor y clases para heredar el MISMO CSS -->
                <div class="header-landing-login" style="position: relative;">
                    <a href="<?= $ref_rel ?>aula/login" class="header-landing-login__toggle" id="profileBtnMobileGuest">
                        <span class="header-landing-login__avatar"><i class="icon-user"></i></span>
                    </a>
                    <!-- No se renderiza menú al no estar logeado -->
                </div>
            <?php } ?>
        </div>
    </div>

    <div id="mobileOverlay" class="header-landing-mobile-overlay d-lg-none"></div>

    <div id="mobileMenu" class="header-landing-mobile-nav d-lg-none">
        <div class="header-landing-mobile-header">
            <button id="menuClose" class="header-landing-toggle">
                <i class="icon-align-justify"></i>
            </button>
            <a href="<?= $ref_rel ?>inicio" class="header-landing-mobile-logo">
                <img src="<?= $ref_rel ?>assets/images/logoffl.png" alt="Logo">
            </a>
            <div class="placeholder-icon"></div>
        </div>

        <ul class="header-landing-mobile-menu">

            <li>
                <a class="<?= ($_GET["view"] === "nosotros") ? "active" : ""; ?>" href="<?= $ref_rel ?>nosotros">Nosotros</a>
            </li>

            <li class="has-submenu <?= ($_GET["view"] === "courses" || $_GET["view"] === "comida-sana" || $_GET["view"] === "food-for-life") ? "open" : ""; ?>">
                <a href="#">Nuestros productos <span class="submenu-toggle-icon">▼</span></a>
                <ul>
                    <li><a href="<?= $ref_rel ?>tienda">Cursos</a></li>
                    <li><a href="<?= $ref_rel ?>programa-integral">Programa Integral</a></li>
                    <li><a href="<?=$ref_rel?>vida-sana">Comida Sana Vida Sana</a></li>
                    <li><a href="<?=$ref_rel?>food-for-life">Food For Life</a></li>
                </ul>
            </li>

            <li class="has-submenu <?= ($_GET["view"] === "congreso") ? "open" : ""; ?>">
                <a href="#">Eventos <span class="submenu-toggle-icon">▼</span></a>
                <ul>
                    <li><a href="<?= $ref_rel ?>congreso">Congreso</a></li>
                </ul>
            </li>

            <li>
                <a class="<?= ($_GET["view"] === "para-empresas") ? "active" : ""; ?>" href="<?= $ref_rel ?>para-empresas">Empresas</a>
            </li>

            <li class="has-submenu <?= ($_GET["view"] === "blog" || $_GET["view"] === "prensa") ? "open" : ""; ?>">
                <a href="#">Blog y Prensa<span class="submenu-toggle-icon">▼</span></a>
                <ul>
                    <li><a href="<?= $ref_rel ?>blog">Blog</a></li>
                    <li><a href="<?= $ref_rel ?>prensa">Prensa</a></li>
                </ul>
            </li>

            <li>
                <a class="<?= ($_GET["view"] === "contacto") ? "active" : ""; ?>" href="<?= $ref_rel ?>contacto">Contacto</a>
            </li>

            <li>
                <a class="<?= ($_GET["view"] === "tienda") ? "active" : ""; ?>" href="<?= $ref_rel ?>tienda">Cursos en linea</a>
            </li>

        </ul>
    </div>


    <!-- Header Section Start -->
    <div class="header section d-none d-lg-block">
        <!-- Header Main Start -->
        <div class="header-landing-main">
            <div class="header-landing-content-wrapper">

                <!-- Nueva fila para el carrito y login -->
                <div class="header-landing-top">
                    <!-- Carrito -->
                    <!-- <div class="header-landing-cart">
                        <a href="<?= $ref_rel ?>tienda" class="header-landing-cart__link">
                            <i class="icon-shopping-cart header-landing-cart__icon"></i>
                            <span class="header-landing-cart__text">Tienda</span>
                        </a>
                    </div> -->

                    <!-- Login -->
                    <?php
                    session_start();
                    if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === "true") {
                    ?>
                        <div class="header-landing-login" style="position: relative;">
                            <button class="header-landing-login__toggle" id="profileBtn">
                                <span class="header-landing-login__avatar"><i class="icon-user"></i></span>
                                <span class="header-landing-login__name" id="userName">Mi perfil</span>
                            </button>

                            <div class="header-landing-login__menu" id="dropdownUserMenu">
                                <div class="header-landing-login__heading">Mi cuenta</div>
                                <hr>
                                <ul class="header-landing-login__list">
                                    <li><a href="#" id="cursos"><i class="icon-book-open"></i><span>Mis cursos</span></a></li>
                                    <li><a href="<?= $ref_rel ?>aula/calendario" id="calendario"><i class="icon-calendar"></i><span>Calendario</span></a></li>
                                    <li><a href="<?= $ref_rel ?>aula/entregas-cursos-linea"><i class="icon-book-open"></i><span>Entregas</span></a></li>
                                    <li><a href="aula/editar-usuario"><i class="icon-square-pen"></i><span>Editar usuario</span></a></li>
                                </ul>
                                <hr>
                                <ul class="header-landing-login__list">
                                    <li><a href="<?= $ref_rel; ?>aula/login&logout=true" class="cerrar-sesion"><i class="icon-log-out" style="color:#C0392B;"></i><span>Cerrar sesión</span></a></li>
                                    <li><a href="<?= $ref_rel; ?>inicio"><i class="icon-house"></i><span>Regresar al sitio</span></a></li>
                                </ul>
                            </div>

                            <script>
                                document.addEventListener("DOMContentLoaded", function () {
                                    const sessionData = <?php echo json_encode($_SESSION); ?>;
                                    const nombre = sessionData.usuario?.NOMBRE || '';
                                    const apellidos = sessionData.usuario?.APELLIDOS || '';
                                    const email = sessionData.usuario?.EMAIL || '';
                                    const nombreCompleto = `${nombre} ${apellidos}`;

                                    document.getElementById("userName").textContent = nombreCompleto;
                                    document.getElementById("cursos").href = "<?= $ref_rel; ?>aula/bienvenida-inicio&email=" + email;
                                    document.getElementById("calendario").href = "<?= $ref_rel; ?>aula/calendario";

                                    const btn = document.getElementById("profileBtn");
                                    const menu = document.getElementById("dropdownUserMenu");

                                    btn.addEventListener("click", function (e) {
                                        e.stopPropagation();
                                        menu.classList.toggle("open");
                                    });

                                    document.addEventListener("click", function () {
                                        menu.classList.remove("open");
                                    });
                                });
                            </script>
                        </div>
                    <?php
                    } else {
                    ?>
                        <!-- Mismo contenedor y mismas clases para heredar el MISMO CSS -->
                        <div class="header-landing-login" style="position: relative;">
                            <a href="<?= $ref_rel ?>aula/login" class="header-landing-login__toggle" id="profileBtnGuest">
                                <span class="header-landing-login__avatar"><i class="icon-user"></i></span>
                                <span class="header-landing-login__name">Login</span>
                            </a>
                            <!-- No se renderiza menú al no estar logeado -->
                        </div>
                    <?php
                    }
                    ?>
                </div>
                <!-- Header Main Start -->
                <div class="header-landing-container pt-0">
                    <!-- Header Wrapper Start -->
                    <div class="header-landing-wrapper">

                        <!-- Header Logo Start -->
                        <div class="header-landing-logo">
                            <a href="<?= $ref_rel ?>inicio">
                                <img src="<?=$ref_rel?>assets/images/logoffl.png" alt="Logo">
                            </a>
                        </div>
                        <!-- Header Logo End -->

                        <!-- Header Menu Start -->
                        <div class="header-landing-menu d-none d-lg-flex">
                            <ul class="header-landing-nav-menu">
                                <li><a class="<?php echo ($_GET["view"] === "nosotros") ? "active" : ""; ?>" href="<?=$ref_rel?>nosotros">Nosotros</a></li>
                                <li><a class="<?php echo ($_GET["view"] === "courses" || $_GET["view"] === "comida-sana" || $_GET["view"] === "food-for-life") ? "active" : ""; ?>" href="#">Nuestros productos</a>
                                    <ul class="sub-menu">
                                        <li><a target="_blank" href="<?=$ref_rel?>tienda">Cursos</a></li>
                                        <li><a href="<?=$ref_rel?>programa-integral">Programa Integral</a></li>
                                        <li><a href="<?=$ref_rel?>vida-sana">Comida Sana Vida Sana</a></li>
                                        <li><a href="<?=$ref_rel?>food-for-life">Food For Life</a></li>
                                    </ul>
                                </li>
                                <li><a class="<?php echo ($_GET["view"] === "congreso") ? "active" : ""; ?>" href="#">Eventos</a>
                                    <ul class="sub-menu">
                                        <li><a href="<?=$ref_rel?>congreso">Congreso</a></li>
                                    </ul>
                                </li>
                                <li><a class="<?php echo ($_GET["view"] === "para-empresas") ? "active" : ""; ?>" href="<?=$ref_rel?>para-empresas">Empresas</a></li>
                                <li><a class="<?php echo ($_GET["view"] === "blog" || $_GET["view"] === "prensa" ) ? "active" : ""; ?>" href="#">Blog y Prensa</a>
                                    <ul class="sub-menu">
                                        <li><a href="<?=$ref_rel?>blog">Blog</a></li>
                                        <li><a href="<?=$ref_rel?>prensa">Prensa</a></li>
                                    </ul>
                                </li>
                                <li><a class="<?php echo ($_GET["view"] === "contacto") ? "active" : ""; ?>" href="<?=$ref_rel?>contacto">Contacto</a></li>
                                <li><a class="accesoffl text-white <?php echo ($_GET["view"] === "tienda") ? "active" : ""; ?>" href="<?=$ref_rel?>tienda">Cursos en linea</a></li>
                            </ul>
                        </div>
                        <!-- Header Menu End -->

                    </div>
                    <!-- Header Wrapper End -->
                </div>
            </div>
        <!-- Header Main End -->
        </div> 
    </div>

</header>
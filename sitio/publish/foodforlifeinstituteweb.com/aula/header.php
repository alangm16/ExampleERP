<?php
if ($_SESSION["logged_in"]) {
    $email = $_SESSION["usuario"]->EMAIL;
    ?>
    <style>
        .header-login .inicio {
            display: none;
        }

        #link-shopping {
            display: none;
        }
    </style>
<?php } else { ?>
    <style>
        .cerrar {
            display: none;
        }
    </style>
<?php } ?>



<!--Este es el script para que el div se oculte con el-->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const scrollContainer = document.querySelector("#top-header");
    const header = document.querySelector(".header-main-cursos");
    const mobileMenu = document.getElementById("mobileMenu");

    let lastScroll = 0;

    if (scrollContainer && header && mobileMenu) {
      scrollContainer.addEventListener("scroll", function () {
        const currentScroll = scrollContainer.scrollTop;
        const scrollingDown = currentScroll > lastScroll && currentScroll > 50;

        if (scrollingDown) {
          // Oculta el header
          header.classList.add("header-hidden");

          // Si el menú está abierto, desplazarlo hacia abajo
          if (mobileMenu.classList.contains("open")) {
            mobileMenu.classList.add("header-shifted");
          }
        } else {
          // Mostrar el header
          header.classList.remove("header-hidden");

          // Quitar desplazamiento del menú móvil
          mobileMenu.classList.remove("header-shifted");
        }

        lastScroll = currentScroll;
      });
    }
  });
</script>
<!--Este es el script para mostrar y ocultar el menu para navegar-->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const toggleBtn = document.getElementById("menuToggle");
  const mobileMenu = document.getElementById("mobileMenu");
  const menuCloseBtn = document.getElementById("menuClose");
  const overlay = document.getElementById("mobileOverlay");

  const scrollContainer = document.querySelector("#top-header");
  const header = document.querySelector(".header-main-cursos");

  let lastScroll = 0;

  // Función para aplicar desplazamiento si el header está oculto
  function updateMenuShift(currentScroll) {
    const headerIsHidden = currentScroll > lastScroll && currentScroll > 50;

    if (mobileMenu.classList.contains("open")) {
      mobileMenu.classList.toggle("header-shifted", headerIsHidden);
    }

    if (header) {
      header.classList.toggle("header-hidden", headerIsHidden);
    }

    lastScroll = currentScroll;
  }

  // Evento de scroll
  (scrollContainer || window).addEventListener("scroll", function () {
    const currentScroll = (scrollContainer || document).scrollTop || window.scrollY;
    updateMenuShift(currentScroll);
  });

  // Abrir menu
  toggleBtn?.addEventListener("click", function (e) {
    e.stopPropagation();
    mobileMenu?.classList.toggle("open");
    overlay?.classList.toggle("show");

    const currentScroll = (scrollContainer || document).scrollTop || window.scrollY;
    updateMenuShift(currentScroll);
  });

  // Cerrar con boton
  menuCloseBtn?.addEventListener("click", function () {
    mobileMenu?.classList.remove("open");
    mobileMenu?.classList.remove("header-shifted");
    overlay?.classList.remove("show");
  });

  // Cerrar al hacer clic fuera del menu o toggle
  document.addEventListener("click", function (e) {
    if (!mobileMenu.contains(e.target) && !toggleBtn.contains(e.target)) {
      mobileMenu?.classList.remove("open");
      mobileMenu?.classList.remove("header-shifted");
      overlay?.classList.remove("show");
    }
  });

  // Submenús
  mobileMenu?.querySelectorAll(".header-curso-mobile-menu > li").forEach(li => {
    const subMenu = li.querySelector("ul");
    const link = li.querySelector("a");

    if (subMenu && link) {
      const toggleIcon = document.createElement("span");
      toggleIcon.classList.add("submenu-toggle-icon");
      toggleIcon.textContent = "+";
      link.appendChild(toggleIcon);

      link.addEventListener("click", function (e) {
        e.preventDefault();
        li.classList.toggle("open");
        toggleIcon.textContent = li.classList.contains("open") ? "−" : "+";
      });
    }
  });
});
</script>



<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Ibarra+Real+Nova:wght@400;700&family=Inter:wght@400&display=swap"
    rel="stylesheet">

<header>

    <div id="header-cursos">
        <div class="header-main-cursos">
            <div class= "top-row-header-course">
                <!-- <div class="header-curso-store">
                    <a class="header-curso-store__link <?php echo ($_GET["view"] === "tienda") ? "active" : ""; ?>" href="<?= $ref_ext ?>tienda">
                        <i class="icon-shopping-cart header-curso-store__icon"></i>
                        <span class="header-curso-store__text">Tienda</span>
                    </a>
                </div> -->
                <!-- Login -->
                <div style="position: relative;">
                    <?php
                        // session_start();
                        require_once "session_init.php";
                        if ($_SESSION["logged_in"] == "true") {
                            ?>
                            <button class="header-curso-user__toggle" id="profileBtn">
                            <span class="header-curso-user__avatar"><i class="icon-user"></i></span>
                            <span class="header-curso-user__name" id="userName">Usuario</span>
                            </button>

                            <div class="header-curso-user__menu" id="dropdownUserMenu">
                                <div class="header-curso-user__heading">Mi cuenta</div>
                                <hr>
                                <ul class="header-curso-user__list">
                                    <li><a href="#" id="cursos"><i class="icon-book-open"></i><span>Mis cursos</span></a></li>
                                    <li><a href="<?= $ref_rel ?>calendario"><i class="icon-calendar"></i><span>Calendario</span></a></li>
                                    <li><a href="<?= $ref_rel ?>entregas-cursos-linea"><i class="icon-book-open"></i><span>Entregas</span></a></li>
                                    <li><a href="editar-usuario"><i class="icon-square-pen"></i><span>Editar usuario</span></a></li>
                                </ul>
                                <hr>
                                <ul class="header-curso-user__list">
                                    <li><a href="<?= $ref_rel; ?>login&logout=true" class="cerrar-sesion"><i style="color: #C0392B;" class="icon-log-out"></i><span>Cerrar sesión</span></a></li>
                                    <li><a href="<?= $ref_ext; ?>foodforlifeinstituteweb.com"><i  class="icon-house"></i><span>Regresar al sitio</span></a></li>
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

                                document.getElementById("cursos").href = "<?= $ref_rel; ?>bienvenida-inicio&email=" + email;
                                //document.getElementById("calendario").href = "<?= $ref_rel; ?>bienvenida-inicio&email=" + email + "&seccion=calendario";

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
                            <?php
                        } else {
                            ?>
                                <a href="login" class="header-curso-user__toggle" aria-label="Iniciar sesión">
                                    <span class="header-curso-user__avatar" aria-hidden="true"><i class="icon-user"></i></span>
                                    <span class="header-curso-user__name">Login</span>
                                </a>
                            <?php
                        }
                    ?>
                </div>
            </div>

            
             <div class= "bottom-row-header-course">
                   <!-- Logo a la izquierda -->
                <div class="header-curso-logo">
                    <a href="<?= $ref_ext; ?>inicio">
                        <img src="<?= $ref_rel ?>assets/images/logoffl.png" alt="Logo">
                    </a>
                </div>

                <!-- Menú principal + iconos a la derecha -->
                <div class="header-curso-nav-contenedor">
                    <ul class="header-curso-nav-menu">
                        <li><a class="<?php echo ($_GET["view"] === "nosotros") ? "active" : ""; ?>" href="<?= $ref_ext ?>nosotros">Nosotros</a></li>
                        <li><a class="<?php echo ($_GET["view"] === "courses" || $_GET["view"] === "comida-sana") ? "active" : ""; ?>" href="#">Oferta académica</a>
                        <ul class="sub-menu">
                            <li><a target="_blank" href="<?=$ref_ext?>tienda">Cursos</a></li>
                            <li><a href="<?= $ref_ext ?>programa-integral">Programa Integral</a></li>
                            <li><a href="<?=$ref_ext?>vida-sana">Comida Sana Vida Sana</a></li>
                        </ul>

                        <li><a class="<?php echo ($_GET["view"] === "eventos") ? "active" : ""; ?>" href="<?= $ref_ext ?>congreso">Eventos</a>
                            <ul class="sub-menu">
                                <li><a href="<?= $ref_ext ?>congreso">Congreso</a></li>
                            </ul>
                        </li>
                        <li><a class="<?php echo ($_GET["view"] === "para-empresas") ? "active" : ""; ?>" href="<?= $ref_ext ?>para-empresas">Empresas</a></li>
                        <li><a class="<?php echo ($_GET["view"] === "blog" || $_GET["view"] === "prensa") ? "active" : ""; ?>" href="#">Artículos y Novedades</a>
                            <ul class="sub-menu">
                                <li><a href="<?= $ref_ext ?>blog">Blog</a></li>
                                <li><a href="<?= $ref_ext ?>prensa">Prensa</a></li>
                            </ul>
                        </li>
                        <li><a class="<?php echo ($_GET["view"] === "contacto") ? "active" : ""; ?>" href="<?= $ref_ext ?>contacto">Contacto</a></li>
                    </ul>

                        <a class="header-curso-contacto-btn <?php echo ($_GET["view"] === "tienda") ? "active" : ""; ?>" href="<?= $ref_ext ?>tienda">
                            Cursos en linea
                        </a>

                </div>
            </div>

            <!--  movil -->
            <div class="header-mobile-only d-lg-none">
                <!-- Toggle menu -->
                <button id="menuToggle" class="header-toggle d-lg-none">
                    <i class="icon-align-justify"></i>
                </button>
                <!-- Logo -->
                <div class="header-curso-logo">
                    <a href="<?= $ref_ext; ?>inicio">
                        <img src="<?= $ref_rel ?>assets/images/logoffl.png" alt="Logo">
                    </a>
                </div>

                <div class="header-mobile-icons">
                    <!-- Store -->
                    <!-- <div class="header-curso-store">
                        <a class="<?php echo ($_GET["view"] === "tienda") ? "active" : ""; ?>" href="<?= $ref_ext ?>tienda">
                            <i class="icon-shopping-cart header-curso-store__icon"></i>
                        </a>
                    </div> -->
                    <!-- Login -->
                    <?php
                    // Asegúrate de haber hecho session_start() antes en tu script principal.
                    $estaLogueado = isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === "true";
                    ?>

                    <?php if ($estaLogueado) { ?>
                    <div style="position: relative;">
                        <button class="header-curso-user__toggle" id="profileBtnMobile" type="button" aria-haspopup="true" aria-expanded="false">
                        <span class="header-curso-user__avatar"><i class="icon-user"></i></span>
                        </button>

                        <div class="header-curso-user__menu" id="dropdownUserMenuMobile" aria-hidden="true">
                        <div class="header-curso-user__heading">Mi cuenta</div>
                        <hr>
                        <ul class="header-curso-user__list">
                            <li><a href="#" id="cursosMobile"><i class="icon-book-open"></i><span>Mis cursos</span></a></li>
                            <li><a href="<?= $ref_rel ?>calendario"><i class="icon-calendar"></i><span>Calendario</span></a></li>
                            <li><a href="#" id="calendarioMobile"><i class="icon-calendar"></i><span>Calendario</span></a></li>
                            <li><a href="<?= $ref_rel ?>entregas-cursos-linea"><i class="icon-book-open"></i><span>Entregas</span></a></li>
                            <li><a href="editar-usuario"><i class="icon-square-pen"></i><span>Editar usuario</span></a></li>
                        </ul>
                        <hr>
                        <ul class="header-curso-user__list">
                            <li><a href="<?= $ref_rel; ?>login&logout=true" class="cerrar-sesion"><i style="color: #C0392B;" class="icon-log-out"></i><span>Cerrar sesión</span></a></li>
                            <li><a href="<?= $ref_ext; ?>foodforlifeinstituteweb.com"><i class="icon-house"></i><span>Regresar al sitio</span></a></li>
                        </ul>
                        </div>

                        <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            const sessionData = <?php echo json_encode($_SESSION); ?>;
                            const email = sessionData.usuario?.EMAIL || '';

                            document.getElementById("cursosMobile").href = "<?= $ref_rel; ?>bienvenida-inicio&email=" + encodeURIComponent(email);
                            document.getElementById("calendarioMobile").href = "<?= $ref_rel; ?>calendario";

                            const btn = document.getElementById("profileBtnMobile");
                            const menu = document.getElementById("dropdownUserMenuMobile");

                            btn.addEventListener("click", function (e) {
                            e.stopPropagation();
                            menu.classList.toggle("open");
                            const isOpen = menu.classList.contains("open");
                            btn.setAttribute("aria-expanded", isOpen ? "true" : "false");
                            menu.setAttribute("aria-hidden", isOpen ? "false" : "true");
                            });

                            document.addEventListener("click", function () {
                            menu.classList.remove("open");
                            btn.setAttribute("aria-expanded", "false");
                            menu.setAttribute("aria-hidden", "true");
                            });
                        });
                        </script>
                    </div>
                    <?php } else { ?>
                    <!-- No logueado: mostrar el mismo icono pero como enlace a la página de login -->
                    <div>
                        <a class="header-curso-user__toggle" href="<?= $ref_rel ?>login" aria-label="Ir a iniciar sesión">
                        <span class="header-curso-user__avatar"><i class="icon-user"></i></span>
                        </a>
                    </div>
                    <?php } ?>
                </div>
            </div>

            <div id="mobileOverlay" class="mobile-menu-overlay d-lg-none"></div>

            <div id="mobileMenu" class="header-curso-mobile-nav d-lg-none">
                <div class="mobile-menu-header">
                    <button id="menuClose" class="header-toggle">
                    <i class="icon-align-justify"></i>
                    </button>
                    <a href="<?= $ref_ext ?>inicio" class="mobile-menu-logo">
                    <img src="<?= $ref_rel ?>assets/images/logoffl.png" alt="Logo">
                    </a>
                    <div class="placeholder-icon"></div>
                </div>

                <ul class="header-curso-mobile-menu">
                    <li><a href="<?= $ref_ext ?>nosotros">Nosotros</a></li>
                    <li>
                    <a href="#">Oferta académica</a>
                    <ul>
                        <li><a href="<?= $ref_ext ?>tienda" target="_blank">Cursos</a></li>
                        <li><a href="<?= $ref_ext ?>programa-integral">Programa Integral</a></li>
                        <li><a href="<?=$ref_ext?>vida-sana">Comida Sana Vida Sana</a></li>
                    </ul>
                    </li>
                    <li><a href="#">Eventos</a>
                        <ul>
                            <li><a href="<?= $ref_ext ?>congreso">Congreso</a></li>
                        </ul>
                    </li>
                    <li><a href="<?= $ref_ext ?>para-empresas">Empresas</a></li>
                    <li>
                    <a href="#">Artículos y Novedades</a>
                    <ul>
                        <li><a href="<?= $ref_ext ?>blog">Blog</a></li>
                        <li><a href="<?= $ref_ext ?>prensa">Prensa</a></li>
                    </ul>
                    </li>
                    <li><a href="<?= $ref_ext ?>contacto">Contacto</a></li>
                    <li><a href="<?= $ref_ext ?>tienda">Cursos en linea</a></li>
                </ul>
                </div>
            </div>

    </div>

    <div class="off-canvas-wrapper">
        <div class="off-canvas-absolute position-top" id="offCanvasLeftSplit1" data-off-canvas data-transition="animate"
            style="overflow-y: auto; height: auto;">
        </div>
        <div class="off-canvas-absolute position-top" id="offCanvasMobil" data-off-canvas data-transition="animate"
            style="background-color: #ffffff; overflow-y: auto; height: auto;">
            <script>
                $(document).ready(function ()
                {
                    $('[data-toggle-accordion]').on('click', function ()
                    {
                        var target = $(this).data('toggle-accordion');
                        $('#' + target + '-content').toggle();
                    });
                });
            </script>
            <div class="d-flex flex-column" style="margin-left: 3%;">
                <a href="inicio" class="font-mobiltop">Lo que nos mueve</a>
                <a href="community" class="font-mobiltop">Por dónde empezar</a>
                <a href="community" class="font-mobiltop">Comunidad</a>
                <a href="recursos" class="font-mobiltop">Recursos</a>
                <a href="contacto" class="font-mobiltop">Contacto</a>
            </div>
            <div class="d-flex flex-column">
                <?php
                // session_start();
                require_once "session_init.php";
                if ($_SESSION["logged_in"] == "true") {
                    ?>
                    <script>
                        $(document).ready(function ()
                        {
                            $('#profile-btn').mouseenter(function ()
                            {
                                $('#example-dropdown').slideDown();
                            });
                            $('#profile-btn, #example-dropdown').mouseleave(function ()
                            {
                                $('#example-dropdown').slideUp();
                            });
                            var sessionData = <?php echo json_encode($_SESSION); ?>;
                            var nombreUsuario = sessionData.usuario.NOMBRE;
                            var apellidosUsuario = sessionData.usuario.APELLIDOS ? sessionData.usuario.APELLIDOS : '';
                            var nombreCompleto = nombreUsuario + " " + apellidosUsuario;
                            var emailUsuario = sessionData.usuario.EMAIL;
                            //console.log(nombreCompleto); 
                            $('#profile-btn2').attr('href', '<?= $ref_rel; ?>bienvenida-inicio&email=' + emailUsuario);
                            $('#profile-btn2').html(nombreUsuario + ' <i class="far fa-user"></i>');
                        });
                    </script>
                    <?php
                } else {
                    ?>
                    <a href="login" class="hollow round button b-header"
                        style="color: #A690A4 !important; border-color: #A690A4 !important;
                            margin-left: 5%; margin-top: 15px !important; margin-bottom: 15px !important; width: 150px">
                        <i class="far fa-user" style="color: #A690A4;"></i></a>
                    <?php
                }
                ?>
            </div>
        </div>

        <script>
            $(document).ready(function ()
            {
                $('[data-toggle="header-dropdown-1"]').click(function ()
                {
                    $('#header-dropdown-1').slideToggle();
                });
            });

        </script>
        <div class="off-canvas-content" data-off-canvas-content>
            <?php
            if ($_REQUEST["view"] == "") {
                ?>
                <script type="text/javascript">window.location.replace("<?= $ref_rel; ?>login");</script>
                <?php
            } else if (file_exists("modules/" . $_REQUEST["view"] . ".php")) {
                require "modules/" . $_REQUEST["view"] . ".php";
            } else {
                ?>
                    <script type="text/javascript">window.location.replace("<?= $ref_rel; ?>login");</script>
                <?php
            }
            ?>
        </div>
    </div>

</header>



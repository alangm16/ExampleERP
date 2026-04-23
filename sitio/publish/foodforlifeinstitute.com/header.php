<?php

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

<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/animate.css" media="all">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/foundation.min.css" media="all">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/font-awesome.min.css" media="all">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/owl.carousel.css" media="all">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/style.css">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/lightbox.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Ibarra+Real+Nova:wght@400;700&family=Inter:wght@400&display=swap"
    rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css/ffl.css">

<style>
    .off-canvas {
        position: absolute;
        top: 0;
        left: 0;
        background-color: #ffffff;
        width: 100%;
        height: 300px;
        z-index: 9999;
        transition: top 0.3s;
        /* Agrega una transición suave */
    }

    .accordion-title {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        color: #90A692 !important;
        padding-left: 0px !important;
        background-color: #ffffff !important;
        border-color: transparent !important;
        text-transform: uppercase !important;
    }
</style>
<div style="padding-left: 2%; padding-right: 2%;">
    <!-- Versión desktop -->
    <div class="fullheader normal-header">
        <div class="container-fluid">
            <div class="logo-container d-flex justify-content-center align-items-center">
                <a class="social-link mr-4" href="https://www.instagram.com/foodforlifeinstitute/" target="_blank">
                    <i class="fab fa-instagram" style="color: #A690A4;"></i>
                </a>
                <a class="social-link" href="https://www.facebook.com/FoodForLifeIns" target="_blank">
                    <i class="fab fa-facebook-f" style="color: #A690A4;"></i>
                </a>
                <div class="flex-grow-1 text-center">
                    <a class="logo" href="<?= $ref_ext; ?>foodforlifeinstituteweb.com">
                        <img src="<?= $ref_rel; ?>assets/images/logo.png" alt="Logo" style=" height: 120px;">
                    </a>
                </div>
                <div class="flex-grow-2 text-end">
                    <?php
                    session_start(); // Asegúrate de iniciar la sesión al principio del archivo si aún no lo has hecho
                    
                    if ($_SESSION["logged_in"] == "true") {
                        // Usuario no ha iniciado sesión
                        ?>
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                        <button class="hollow button b-header" id="profile-btn3" data-toggle="example-dropdown">Mi
                            perfil <i class="far fa-user"></i></button>
                        <div class="dropdown-pane" id="example-dropdown" data-dropdown data-auto-focus="true"
                            data-position="bottom" data-alignment="right"
                            style="border-color: #98A393 !important; background-color: #FFFFFF;">
                            <li><a href="#" id="cursos">Mis cursos</a>
                            </li>
                            <li><a href="#" id="calendario">Calendario</a>
                            </li>
                            <li><a href="<?= $ref_rel ?>entregas-cursos-linea">Entregas cursos en linea</a></li>
                            <li><a href="editar-usuario">Editar usuario</a></li>
                            <li><a href="<?= $ref_rel; ?>login&logout=true">Cerrar  sesión</a></li>
                            <li><a href="<?= $ref_ext; ?>foodforlifeinstituteweb.com">Regresar al sitio</a></li>
                        </div>
                        <script>
                            $(document).ready(function () {


                                var sessionData = <?php echo json_encode($_SESSION); ?>;
                                var nombreUsuario = sessionData.usuario.NOMBRE;
                                var apellidosUsuario = sessionData.usuario.APELLIDOS ? sessionData.usuario.APELLIDOS : '';
                                var nombreCompleto = nombreUsuario + " " + apellidosUsuario;
                                var emailUsuario = sessionData.usuario.EMAIL;

                                console.log("data", sessionData);

                                $('#profile-btn3').html(nombreCompleto + ' <i class="far fa-user"> ');

                                $('#cursos').attr('href', '<?= $ref_rel; ?>bienvenida-inicio&email=' + emailUsuario);

                                // Establecer el enlace de "Calendario" con el email del usuario
                                $('#calendario').attr('href', '<?= $ref_rel; ?>bienvenida-inicio&email=' + emailUsuario + '&seccion=calendario');

                            });

                        </script>

                        <?php
                    } else {
                        // Usuario ha iniciado sesión, mostrar opciones desplegables
                        ?>
                        <a href="login" class="hollow round button b-header"
                            style="color: #A690A4 !important; border-color: #A690A4 !important">
                            ALUMNOS <i class="far fa-user" style="color: #A690A4;"></i>
                        </a>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="top-bar2 m-auto"
            style="border-top: 1px solid #5C7761; border-bottom: 1px solid #90A692; !important;">
            <?php
            $sitioWebViews = ["inicio", "community", "recursos", "contacto", "diplomados", "talleres"];//Agregar según se vayan agregando vistas al sitio web
            $showHeader = false;
            foreach($sitioWebViews as $view){
                if($_REQUEST["view"] == $view){
                    $showHeader = true;
                }
            }
                if( !$_SESSION["logged_in"] == "true" || $showHeader){ 
            ?>
            <div class="top-bar2 m-auto">
                <nav id="responsive-menu">
                    <ul class="dropdown menu text-uppercase " data-dropdown-menu
                        data-responsive-menu="accordion medium-dropdown">
                        <li class="single-sub parent-nav font-intertop2">
                            <a id="toggleOffCanvas" data-toggle="offCanvasLeftSplit1" aria-expanded="false"
                                class="font-intertop2">Diplomados y cursos</a>
                        </li>

                        <li class="single-sub parent-nav">
                            <a href="https://www.foodforlifeinstitute.com/congreso" target="_blank" class="font-intertop2">Congreso</a>
                        </li>
                        <li class="single-sub parent-nav">
                            <a href="community" class="font-intertop2">Por dónde empezar</a>
                        </li>

                        <li class="single-sub parent-nav">
                            <a href="community" class="font-intertop2">Comunidad</a>
                        </li>

                        <li class="single-sub parent-nav">
                            <a href="recursos" class="font-intertop2">Recursos</a>
                        </li>

                        <li class="single-sub parent-nav">
                            <a href="contacto" class="font-intertop2">Contacto</a>
                        </li>
                    </ul>
                </nav>
            </div>
            <?php } ?>
        </div>
            
    </div>
    <!-- Versión mobile -->
    <div class="fullheader2 mobile-header">
        <div style="padding-top: 1%;">
            <div class="container-fluid">
                <div class="logo-container d-flex justify-content-center align-items-center">
                    <div class="flex-grow-1 text-center">
                        <a class="logo" href="<?= $ref_rel; ?>inicio">
                            <img src="<?= $ref_rel; ?>assets/images/foodforlife/logo.png" alt="Logo"
                                style="height: 60px;">
                        </a>
                    </div>
                    <div class="flex-grow-2 d-flex justify-content-center align-items-center">
                        <button class="clear button h-120" style="color: #A690A4; font-size: 24px;" id="OffCanvas"
                            data-toggle="offCanvasMobil" aria-expanded="false">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="off-canvas-wrapper">
        <div class="off-canvas-absolute position-top" id="offCanvasLeftSplit1" data-off-canvas data-transition="animate"
            style="overflow-y: auto; height: auto;">
            <div class="d-flex" style="width: 100%;">
                <div class="flex-grow-1 off-back">
                    <h4 class="font-off-canvas-w" style="padding-top: 5%;">Eventos</h4>
                    <h4 class="font-off-canvas-w">"El agua, elemento vital para la tierra, el cuerpo y el
                        espíritu"
                    </h4>
                    <p class="font-off-canvas-w font-off-p" style="font-size: 12px;">Difundir la importancia
                        vital
                        del agua para la salud y la vida en nuestro planeta mediante una
                        travesía desde nuestros orígenes hasta la totalidad del ser humano considerando al
                        cuerpo,
                        mente
                        y espíritu, piezas fundamentales para aprovecharla y brindarnos salud y bienestar.</p>
                </div>
                <div class="flex-grow-1 off-back2" style="padding-top: 1.5%;">                    
                    <a class="font-off-canvas" href="diplomados"><h4>Diplomados</h4></a>
                    <hr style="align-self: top;">
                    <ul style="margin-top: 3%;">
                        <li class="font-off-canvas font-off-p">Comida sana + Vida sana</li>
                        <li class="font-off-canvas font-off-p">Salud & Bienestar</li>
                        <li class="font-off-canvas font-off-p">F4L 1</li>
                        <li class="font-off-canvas font-off-p">F4L 2</li>
                    </ul>
                </div>
                <div class="flex-grow-1 off-back2" style="padding-top: 1.5%;">
                    <h4 class="font-off-canvas"><a href="<?php echo $ref_rel; ?>talleres" class="font-off-canvas">Talleres</h4>
                    <hr>
                    <ul style="margin-top: 3%; color: #5C7761">
                        <li class="font-off-canvas font-off-p">El poder transformativo de la menopausia</li>
                        <li class="font-off-canvas font-off-p"><a href="<?php echo $ref_rel; ?>curso/mindfuel" class="font-off-canvas font-off-p">Mindfuel</a></li>
                        <li class="font-off-canvas font-off-p">Sabiduría y Medicina oriental</li>
                        <li class="font-off-canvas font-off-p"><a href="<?php echo $ref_rel; ?>curso/tiroides-en-equilibrio" class="font-off-canvas font-off-p">Tiroides en equilibrio</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="off-canvas-absolute position-top" id="offCanvasMobil" data-off-canvas data-transition="animate"
            style="background-color: #ffffff; overflow-y: auto; height: auto;">
            <div class="d-flex flex-column" style="width: 100%;">

                <ul class="accordion" id="accordion" data-accordion data-allow-all-closed="true" style="margin-bottom: 0px; 
                border-bottom: 1px solid #90A692 !important; margin-left: 5%;">
                    <li class="accordion-item" data-accordion-item
                        style="padding-left: 0px;">
                        <!-- Accordion tab title -->
                        <a class="accordion-title" href="#" style="color: #90A692 !important; font-size: 12px;">
                            Diplomados y cursos
                        </a>
                        <div class="accordion-content" data-tab-content
                            style="border-color: transparent; background-color: transparent; padding-left: 0px;">
                            <ul class="accordion" id="accordion2" data-accordion data-allow-all-closed="true" data-multi-expand="false"
                                style="width: 100%; height: 100%; padding-bottom: 0px;">
                                <li class="accordion-item" data-accordion-item>
                                    <a class="accordion-title"
                                        style="color: #90A692 !important; font-size: 12px; padding-left: 5px !important; padding-top: 0px;">
                                        Eventos</a>
                                    <div class="accordion-content" data-tab-content
                                        style="border-color: transparent; background-color: transparent; content-align: left; padding-left: 5px !important;">
                                        <h4 class="font-off-canvastitle">"El agua, elemento vital para
                                            la
                                            tierra, el cuerpo y el espíritu"</h4>
                                        <p class="font-off-canvas2" style="text-transform: none;">
                                            Difundir la
                                            importancia vital del agua para la salud y la vida en
                                            nuestro
                                            planeta mediante una travesía desde nuestros orígenes hasta
                                            la
                                            totalidad del ser humano considerando al cuerpo, mente y
                                            espíritu,
                                            piezas fundamentales para aprovecharla y brindarnos salud y
                                            bienestar.</p>
                                    </div>
                                </li>
                                <li class="accordion-item" data-accordion-item>
                                    <a class="accordion-title"
                                        style="color: #90A692 !important; font-size: 12px; padding-left: 0px;">
                                        Diplomados</a>
                                    <div class="accordion-content" data-tab-content
                                        style="border-color: transparent; background-color: transparent; padding-left: 5px !important;">
                                        <ul>
                                            <li class="font-off-canvas font-off-p">Comida sana + Vida
                                                sana</li>
                                            <li class="font-off-canvas font-off-p">Salud & Bienestar
                                            </li>
                                            <li class="font-off-canvas font-off-p">F4L 1</li>
                                            <li class="font-off-canvas font-off-p">F4L 2</li>
                                            <li class="font-off-canvas font-off-p">Food coaching method
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="accordion-item" data-accordion-item>
                                    <a class="accordion-title"
                                        style="color: #90A692 !important; font-size: 12px; padding-left: 0px;">
                                        Talleres</a>
                                    <div class="accordion-content" data-tab-content
                                        style="border-color: transparent; background-color: transparent; padding-left: 5px !important;">
                                        <ul>
                                            <li class="font-off-canvas font-off-p">El poder
                                                transformativo de la
                                                menopausia</li>
                                            <li class="font-off-canvas font-off-p"><a href="<?php echo $ref_rel; ?>curso/mindfuel" class="font-off-canvas font-off-p">Mindfuel</a></li>
                                            <li class="font-off-canvas font-off-p">Sabiduría y Medicina
                                                oriental</li>
                                            <li class="font-off-canvas font-off-p"><a href="<?php echo $ref_rel; ?>curso/tiroides-en-equilibrio" class="font-off-p">Tiroides en
                                                equilibrio</li>
                                            <li class="font-off-canvas font-off-p"><a href="<?php echo $ref_rel; ?>talleres" class="font-off-canvas font-off-p">Ver todos los talleres</li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>

            </div>
            <script>
                $(document).ready(function () {
                    $('[data-toggle-accordion]').on('click', function () {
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
                session_start();
                if ($_SESSION["logged_in"] == "true") {
                    ?>
                    <a class="hollow round button b-header" id="profile-btn2"
                    style="color: #A690A4 !important; border-color: #A690A4 !important;
                            margin-left: 5%; margin-top: 15px !important; margin-bottom: 15px !important; width: 150px">
                        Mi perfil <i class="far fa-user" style="color: #A690A4;"></i></a>
                    </a>
                    <script>
                        $(document).ready(function () {
                            $('#profile-btn').mouseenter(function () {
                                $('#example-dropdown').slideDown();
                            });
                            $('#profile-btn, #example-dropdown').mouseleave(function () {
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
                        ALUMNOS <i class="far fa-user" style="color: #A690A4;"></i></a>
                    <?php
                }
                ?>
            </div>
        </div>

        <script>
            $(document).ready(function () {
                $('[data-toggle="header-dropdown-1"]').click(function () {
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
</div>

<script>
    function updateOffCanvasPosition() {
        var fullHeaderHeight = document.querySelector('.fullheader').offsetHeight;
        var fullHeaderMobileHeight = document.querySelector('.fullheader2').offsetHeight;
        var offCanvas = document.getElementById('offCanvasLeftSplit1');
        var offCanvasMobil = document.getElementById('offCanvasMobil');
        console.log("fullheader", fullHeaderHeight);
        //var scrollTop = window.scrollY || window.pageYOffset;
        //offCanvas.style.top = (fullHeaderHeight + scrollTop) + 'px';
        offCanvasMobil.style.top = (fullHeaderMobileHeight + scrollTop - 1) + 'px';
    }

    // Llama a la función para configurar la posición inicial
    updateOffCanvasPosition();

    // Vuelve a calcular la posición al hacer scroll
    window.addEventListener('scroll', updateOffCanvasPosition);
</script>
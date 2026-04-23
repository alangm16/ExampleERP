<?php
require "../../../functions/apiserver.php";
$token = '98c29c20f90a9cf47f6717b31de9f05e';
?>

<script>
    var global_token = `<?= $token ?>`;
</script>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>hola.buzz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tu tarjeta de presentación y sitio web para mostrarte al mundo.">
    <meta name="framer-search-index" content="https://framerusercontent.com/sites/7d9UNJpZdoP4yk66PZN91w/searchIndex-uwJXK1aGf6EU.json">
    <link rel="icon" href="./tarjeta/assets/img/conecta/bluebuzzicon.png">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="hola.buzz">
    <meta property="og:description" content="Tu tarjeta de presentación y sitio web para mostrarte al mundo.">
    <meta property="og:image" content="https://framerusercontent.com/images/UVv2Ioan5Jvrq6YeQmF1dBVno.png">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="hola.buzz">
    <meta name="twitter:description" content="Tu tarjeta de presentación y sitio web para mostrarte al mundo.">
    <meta name="twitter:image" content="https://framerusercontent.com/images/UVv2Ioan5Jvrq6YeQmF1dBVno.png">


    <!-- App css -->
    <link href="./tarjeta/assets-panel/css/config/default/bootstrap.min.css" rel="stylesheet" type="text/css" id="bs-default-stylesheet">
    <!-- <link href="./tarjeta/assets-panel/css/config/default/app.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet"> -->
    <link href="./tarjeta/assets-panel/css/config/default/bootstrap-dark.min.css" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled="disabled">
    <link href="./tarjeta/assets-panel/css/config/default/app-dark.min.css" rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled="disabled">
    <link href="./tarjeta/assets-panel/libs/fontawesome/css/all.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- icons -->
    <!-- <link href="./tarjeta/assets-panel/css/icons.min.css" rel="stylesheet" type="text/css"> -->
    <!-- animate.css -->
    <link rel="stylesheet" href="./tarjeta/assets/vendors/owl/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="./tarjeta/assets/vendors/owl/assets/owl.theme.default.min.css">

</head>

<style>
    @font-face {
        font-family: Inter;
        src: url(./tarjeta//assets-panel/fonts/InterVariableFont.ttf);
    }

    body {
        background-color: #FFFFFF;
    }

    @media only screen and (min-width: 600px) {
        .logo-main {
            width: 150px;
        }

        .title-1 {
            font-size: 35px;
            font-family: Inter;
            color: black;
            margin-bottom: 0px !important;
            line-height: 27.6px;
        }

        .title-2 {
            color: #545454;
            font-size: 23px;
            margin-bottom: 0px !important;
            font-family: Inter;
        }

        .title-3 {
            color: #545454;
            font-size: 25px;
            margin-bottom: 0px !important;
            font-family: Inter;
        }

        .container-main {
            padding: 60px;
        }

        .carrusel {
            width: 60% !important;
        }

        .text-medium-small {
            font-size: 19px !important;
        }

        .last-page {
            padding-top: 26%;
        }
    }

    @media only screen and (max-width: 600px) {
        .logo-main {
            width: 104px;
        }

        .title-1 {
            font-size: 24px;
            font-family: Inter;
            color: black;
            margin-bottom: 0px !important;
            line-height: 27.6px;
        }

        .title-2 {
            color: #545454;
            font-size: 20px;
            margin-bottom: 0px !important;
            font-family: Inter;
        }

        .title-3 {
            color: #545454;
            font-size: 20px;
            margin-bottom: 0px !important;
            font-family: Inter;
        }

        .large-display {
            display: none !important;
        }

        .text-medium-mobile {
            font-size: 18px;
        }

        .text-medium-small {
            font-size: 12px !important;
        }

        .last-page {
            padding-top: 60%;
        }

        .owl-prev {
            left: -10px !important;
            top: 45%;
        }

        .owl-next {
            right: -35px !important;
            top: 45%;
        }

        .container-main {
            padding-top: 30px;
            height: 130vh !important;
        }
    }

    @media only screen and (max-width: 992px) and (min-width: 600px) {
        .carrusel {
            width: 100%;
        }
    }

    @media (max-width: 992px) {
        .gif {
            height: 280px !important;
            width: auto !important;
            border-radius: 5px !important;
        }

        .container-paso-2 {
            display: block !important;
        }

        .carrusel {
            width: 100% !important;
            height: 60vh !important;
        }

        .container-main {
            height: 90vh !important;
            padding-top: 30px !important;
            gap: 10px !important;
        }
    }

    /*@media (min-height: 800px) {
        .carrusel {
            width: 100% !important;
            height: 80vh !important;
        }
    }*/

    @media (max-width: 500px) and (max-height: 700px) {
        .carrusel {
            height: 70vh !important;
        }

        .container-main {
            height: 110vh !important;
            padding-top: 30px !important;
            gap: 10px !important;
        }
    }

    @media (min-width: 1500px) and (min-height: 1000px) {

        .container-paso-2 {
            display: block !important;
        }

        .gif {
            height: 300px !important;
            width: auto !important;
            border-radius: 5px !important;
        }

        .carrusel {
            width: 40% !important;
            height: 50vh !important;
        }
    }

    .logo-footer {
        width: 200px;
    }

    .titles {
        text-align: center;
    }

    .boldtitle {
        font-weight: 700;
        color: black;
        pointer-events: none;
    }

    .carrusel {
        height: 50vh;
        width: 75%;
        margin: auto;
    }

    .carousel-container {
        padding: 32px;
    }

    .container-main {
        /*height: 100vh;*/
        display: flex;
        flex: none;
        flex-direction: column;
        flex-wrap: nowrap;
        gap: 16px;
        margin: 0;
    }

    footer {
        background-color: #15284D;
    }

    .footer-links a {
        color: white !important;
        font-family: Inter;
        font-size: 15px;
    }

    .footer-links a:hover {
        color: white;
        text-decoration: underline;
    }

    .footer-links {
        border-left-color: #3675F5;
        border-left-style: solid;
        border-left-width: 3px;
    }

    .pagina {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* Centra horizontalmente */
        justify-content: center;
        /* Centra verticalmente */
        gap: 5px;
        text-align: center;
        background-color: #3675F5;
        border-radius: 25px;
        height: 100%;
        width: 90%;
        margin: auto;
    }

    .titulo-step {
        font-family: Inter;
        font-size: 30px;
        color: white;
        font-weight: 700;
    }

    .text-medium {
        font-family: Inter;
        font-size: 25px;
        color: white;
    }

    .text-small {
        font-family: Inter;
        font-size: 17px;
        color: white;
    }

    .non-a {
        color: inherit !important;
        pointer-events: none;
    }

    .a-bold {
        color: white !important;
        pointer-events: none;
        font-weight: 700;
    }

    .a-underline {
        color: white !important;
        text-decoration: underline;
    }

    .a-italic {
        color: white !important;
        pointer-events: none;
        font-style: oblique 10deg;
    }

    .button-text {
        color: #3675F5;
        font-family: Inter;
        font-size: 16px;
        font-weight: 700;
        border-radius: 35px;
    }

    .copy-text {
        color: #FFFFFF;
        background-color: #545454;
        border-radius: 5px;
        font-family: Inter;
        font-size: 25px;
        font-weight: 700;
        width: 160px;
        height: 1.5em;
    }

    .owl-dots {
        margin-top: -50px !important;
        z-index: 1;
        position: absolute;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 15px;
    }

    .owl-dot.active span {
        background: white !important;
    }

    .owl-prev {
        position: absolute;
        left: 0;
        top: 45%;
        background-color: #545454 !important;
        transform: translate(-50%, -50%);
        width: 25px;
        height: 25px;
        border-radius: 15px !important;
        color: white !important;
        font-size: 15px !important;
    }

    .owl-next {
        position: absolute;
        right: -20px;
        top: 45%;
        background-color: #545454 !important;
        transform: translate(-50%, -50%);
        width: 25px;
        height: 25px;
        border-radius: 15px !important;
        color: white !important;
        font-size: 15px !important;
    }

    .gif {
        height: 250px;
        width: auto !important;
        border-radius: 5px;
    }

    .container-paso-2 {
        display: flex;
    }

    .container-paso-2-text {
        flex: 2;
    }

    .container-paso-2-gif {
        flex: 1;
    }

    .copy-button-white {
        font-size: 16px;
        border-radius: 20px;
        font-family: Inter;
        color: #3675F5;
        font-weight: 700;
        margin-left: 10px;
        height: 2.5em;
    }

    .links-footer {
        line-height: 1 !important;
        font-size: 15px;
    }

    .img-footer {
        width: 30px !important;
        height: 52px;
        padding: 12px 0;
    }

    .img-footer-container {
        padding-left: 20px;
        display: flex;
        flex-direction: column;
    }

    .conoce-text {
        font-family: Inter;
        color: white;
    }
</style>

<body>
    <div class="container-main" id="vue-content">
        <div class="mx-auto col-12 titles">
            <img class="logo-main" src="./tarjeta/assets/img/conecta/buzzlogotransparentblue.png" alt="">
        </div>
        <div class="mx-auto col-12 titles">
            <p class="title-1">¡Bienvenido a tu <a class="boldtitle">BUZZ Card!</a></p>
            <p class="title-2">La nueva forma de conectar.</p>
        </div>
        <div class="mx-auto col-12 titles">
            <p class="title-3">Instrucciones:</p>
        </div>
        <div class="carousel-container">
            <div class="carrusel owl-carousel owl-theme carousel">
                <div class="pagina">
                    <p class="titulo-step">Paso 1</p>
                    <p class="text-medium">Asegurarte de tener una <br class="large-display">cuenta en <a class="a-bold">hola.buzz.</a></p>
                    <a :href="'https://hola.buzz/'+ permalink + '/register' " target="_blank">
                        <button class="btn btn-light button-text">
                            Regístrate gratis <i class="fa fa-chevron-right" style="font-size: .8em"></i>
                        </button>
                    </a>
                </div>
                <div class="pagina">
                    <div class="container-paso-2">
                        <div class="container-paso-2-text" style="display:grid; place-items:center;">
                            <p class="titulo-step">Paso 2</p>
                            <p class="text-small"><a class="a-underline" :href="'https://hola.buzz/'+ permalink + '/access' " target="_blank">Inicia sesión</a> y dirígete dentro de tu panel a la sección
                                <a class="a-bold a-italic">'Conecta tu <br>BUZZ Card'</a> <a class="large-display non-a">dentro de</a>
                                <a class="a-italic large-display">'Tarjeta de Presentación'</a>
                            </p>
                        </div>
                        <div class="container-paso-2-gif d-flex justify-content-center align-items-center">
                            <img class="gif" src="./tarjeta/assets/img/conecta/Demostrationgif.gif">
                        </div>
                    </div>
                </div>
                <div class="pagina">
                    <p class="titulo-step">Paso 3</p>
                    <p class="text-medium text-medium-mobile">Ingresa el siguiente código <br class="large-display"> y guarda los cambios*.</p>
                    <div class="d-flex col-12">
                        <div class="d-flex m-auto">
                            <p class="copy-text">{{r}}</p>
                            <button class="btn btn-light copy-button-white" @click="copiarportapapeles()" id="showToastButton">
                                Copiar <i class="fa fa-clone" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-medium text-medium-small">*Una vez completado este paso no se podrá reasignar la tarjeta a otro perfil.</p>
                </div>
                <div class="pagina">
                    <p class="titulo-step">¡Listo!</p>
                    <p class="text-medium">Disfruta tu nueva <a class="a-bold">BUZZ Card.</a></p>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <div class="row" style="width: 98%">
            <div class="col-md-8 p-4">
                <div class="col-12">
                    <img class="logo-footer" src="./tarjeta/assets/img/conecta/buzzlogotransparent.png">
                </div>
                <div>
                    <a href="https://hola.buzz/c/buzz" target="_blank">
                        <button class="btn btn-light button-text mt-4" style="color:black !important">
                            Contáctanos <i class="fa fa-chevron-right" style="font-size: .8em"></i>
                        </button>
                    </a>
                    <p class="conoce-text p-1 pt-3">Y conoce nuestra Tarjeta de Presentación Digital</p>
                </div>



            </div>
            <div class="col-md-4 p-4 d-flex" style="--bs-gutter-x: 0rem !important;">
                <div class="col-8">
                    <div class="footer-links" style="font-family: Inter">
                        <div style="padding-left: 20px;">
                            <p class="links-footer"><a target="_blank" href="https://my.hola.buzz/">Inicio</a></p>
                            <p class="links-footer"><a target="_blank" href="https://shop.hola.buzz/">Tienda</a></p>
                            <p class="links-footer"><a target="_blank" href="https://my.hola.buzz/aprende">Aprende</a></p>
                            <p class="links-footer"><a target="_blank" href="https://my.hola.buzz/aviso-de-privacidad">Aviso de Privacidad</a></p>
                            <p class="links-footer"><a target="_blank" href="https://my.hola.buzz/terminos-y-condiciones">Términos y Condiciones</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="footer-links" style="font-family: Inter">
                        <div class="img-footer-container">
                            <img class="img-footer" src="./tarjeta/assets/img/conecta/transparenticon.png" target="_blank" href="https://hola.buzz/info" alt="">
                            <a class="img-footer" href="https://www.facebook.com/hola.buzz.tech" target="_blank">
                                <svg width="100%" height="1.5em" stroke-width="1.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" color="var(--token-44d4e6dc-da2e-46ba-bc04-525a095a78cb, rgb(255, 255, 255)) /* {&quot;name&quot;:&quot;White&quot;} */" style="width: 100%; height: 100%;">
                                    <path d="M17 2h-3a5 5 0 00-5 5v3H6v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3V2z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </a>
                            <a class="img-footer" href="https://www.instagram.com/hola.buzz/" target="_blank">
                                <svg width="100%" height="1.5em" stroke-width="1.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" color="var(--token-44d4e6dc-da2e-46ba-bc04-525a095a78cb, rgb(255, 255, 255)) /* {&quot;name&quot;:&quot;White&quot;} */" style="width: 100%; height: 100%;">
                                    <path d="M12 16a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M3 16V8a5 5 0 015-5h8a5 5 0 015 5v8a5 5 0 01-5 5H8a5 5 0 01-5-5z" stroke="currentColor"></path>
                                    <path d="M17.5 6.51l.01-.011" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>

<script src="./tarjeta/assets/vendors/jquery/jquery.js"></script>
<script src="./tarjeta/assets/vendors/owl/owl.carousel.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
<script src="./tarjeta/conecta.js"></script>

<script>
    $(document).ready(function() {
        $('.carrusel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"],
            responsive: {
                0: {
                    items: 1
                },
            },
        });
    });
    document.getElementById('showToastButton').addEventListener('click', function() {
        Toastify({
            text: "Se ha copiado correctamente",
            duration: 3000,
            close: true,
            gravity: "top", // `top` or `bottom`
            position: "right", // `left`, `center` or `right`
            stopOnFocus: true, // Prevents dismissing of toast on hover
            style: {
                background: "linear-gradient(to right, #3675F5, #3675F5)",
            },
            onClick: function() {} // Callback after click
        }).showToast();
    });
</script>
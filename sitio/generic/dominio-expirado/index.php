
<?php

function isMobile () {
  return is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "mobile"));
}

$url = $_SERVER['REQUEST_URI'];
$desktop_mobile = isMobile() ? "mobile" : "desktop" ;
$data = array(
    'URL' => $url,
    'DESKTOP_MOBILE' => $desktop_mobile
);
 
$payload = json_encode($data);
 
// Prepare new cURL resource
$ch = curl_init('http://clevertechnology.com.mx/dev/polo/cleverpanel/api/visitas/insert/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLINFO_HEADER_OUT, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
 
// Set HTTP Header for POST request 
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($payload))
);
 
// Submit the POST request
$result = curl_exec($ch);
 
// Close cURL session handle
curl_close($ch);

?>

<!doctype html>
<html lang="en">
    
<head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap Min CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <!-- Animate Min CSS -->
        <link rel="stylesheet" href="assets/css/animate.min.css">
        <!-- FontAwesome Min CSS -->
        <link rel="stylesheet" href="assets/css/fontawesome.min.css">
        <!-- Style Min CSS -->
        <link rel="stylesheet" href="assets/css/style.css">
        <!-- Responsive CSS -->
        <link rel="stylesheet" href="assets/css/responsive.css">

        <title>Clever Technology - Sitio expiró</title>

        <link rel="icon" type="image/png" href="assets/img/ico-clever.png">


    </head>

    <body>

        <!-- Preloader -->
        <div class="preloader">
            <div class="loader">
                <div class="loader-outter"></div>
                <div class="loader-inner"></div>
            </div>
        </div>
        <!-- End Preloader -->

        <!-- Navbar Area -->
        <div class="navbar-area">
            <div class="container">
                <div class="navbar-menu">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <div class="logo">
                                <a href=".">
                                    <img src="assets/img/clever-logo.png" alt="image" id="logo-img"> 
                                    <span id="logo-letters">     
                                     CLEVER TECHNOLOGY
                                    </span>
                                </a>
                            </div>
                        </div>

                        <div class="col-3">
                            <div class="burger-menu">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Navbar Area -->
        
        <!-- Start Main Banner -->
        <div class="main-banner">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-lg-7 col-md-12" style="margin-top: 20px;">
                                <div class="main-banner-content">
                                    <!-- <div id="timer">
                                        <div id="days"></div>
                                        <div id="hours"></div>
                                        <div id="minutes"></div>
                                        <div id="seconds"></div>
                                    </div> -->

                                    <h1>Este dominio ha expirado</h1>
                                    <h4>Si tienes alguna duda ponte en contacto con nosotros</h4>

                                    <form class="newsletter-form" data-toggle="validator">
                                        <!-- <input type="email" class="input-newsletter" placeholder="Déjanos tu mail" name="EMAIL" required autocomplete="off"> -->
                                        <button type="button" class="burger-menu" style="position: relative;">Contáctanos</button>
                                        <div id="validator-newsletter" class="form-result"></div>
                                    </form>
                                </div>
                            </div>

                            <div class="col-lg-5 col-md-12">
                                <div class="main-banner-image">
                                    <img src="assets/img/1.png" alt="image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="footer-area">
               <!--  <div class="container">
                    <ul>
                        <li><span>Stay Connected:</span></li>
                        <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fab fa-youtube"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></i></li>
                        <li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div> -->
            </footer>
        </div>
        <!-- End Main Banner -->

        <!-- Sidebar Modal -->
        <div class="sidebar-modal">
            <div class="sidebar-modal-inner">
                <div class="about-area">
                    <div class="title">
                        <h2>¿Quiénes somos?</h2>
                        <p>
                            En Clever Technology diseñamos y ejecutamos estrategias de transformación digital para llevar tu negocio al siguiente nivel.
                        </p>
                        <p>    
                            Además, hemos desarrollado una "nube empresarial" llamada Clever Cloud. Ahí puedes administrar todas las operaciones de tu empresa desde cualquier lugar con cualquier dispositivo.
                        </p>
                        <p>
                            <a href="https://clevertechology.com.mx">www.clevertechnology.com.mx</a>
                        </p>
                    </div>
                </div>

                <div class="contact-area">
                    <div class="title">
                        <h2>Contáctanos</h2>
                    </div>

                    <!-- <div class="contact-form">
                        <form id="contactForm">
                            <div class="form-group">
                                <input type="text" name="name" id="name" class="form-control" required data-error="Escribe tu nombre" placeholder="Nombre">
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group">
                                <input type="email" name="email" id="email" class="form-control" required data-error="Escribe tu email" placeholder="Email">
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group">
                                <textarea name="message" class="form-control" id="message" cols="30" rows="5" required data-error="Escribe tu mensaje" placeholder="Déjanos tu mensaje"></textarea>
                                <div class="help-block with-errors"></div>
                            </div>

                            <button type="submit">Enviar mensaje</button>
                            <div id="msgSubmit" class="h3 text-center hidden"></div>
                            <div class="clearfix"></div>
                        </form>
                    </div>
 -->
                    <div class="contact-info">
                        <div class="contact-info-content">
                            <h3>Contáctanos por mail o vía telefónica</h3>
                            <h2>
                                <a href="tel:+5539973069">+52 55 39 97 30 69</a>
                                <!-- <span>OR</span> -->
                                <a href="mailto:contacto@clevertechnology.com.mx">contacto@clevertechnology.com.mx</a>
                            </h2>
    
                            <!-- <ul class="social">
                                <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#" target="_blank"><i class="fab fa-youtube"></i></a></li>
                                <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            </ul> -->
                        </div>
                    </div>
                </div>

                <span class="close-btn sidebar-modal-close-btn"><i class="fas fa-times"></i></span>
            </div>
        </div>
        <!-- End Sidebar Modal -->
        
        <!-- jQuery Min JS -->
        <script src="assets/js/jquery.min.js"></script>
        <!-- Popper Min JS -->
        <script src="assets/js/popper.min.js"></script>
        <!-- Bootstrap Min JS -->
        <script src="assets/js/bootstrap.min.js"></script>
        <!-- WOW Min JS -->
        <script src="assets/js/wow.min.js"></script>
        <!-- AjaxChimp Min JS -->
        <script src="assets/js/jquery.ajaxchimp.min.js"></script>
        <!-- Form Validator Min JS -->
        <script src="assets/js/form-validator.min.js"></script>
        <!-- Contact Form Min JS -->
        <script src="assets/js/contact-form-script.js"></script>
        <!-- Main JS -->
        <script src="assets/js/main.js"></script>
    </body>

</html>

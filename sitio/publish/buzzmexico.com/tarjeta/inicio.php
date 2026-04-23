<?php
require "../../../functions/apiserver.php";

$token = '98c29c20f90a9cf47f6717b31de9f05e';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="facebook-domain-verification" content="296k1fttgoy3zxdqphqkjikapp7xra" />
  <title>BUZZ México</title>
  <link rel="stylesheet" href="tarjeta/assets/css/style.css" />
  <link rel="stylesheet" href="tarjeta/assets/css/buzz.css?version=<?= VERSION ?>" type="text/css">
  <link rel="stylesheet" href="tarjeta/assets/css/landing.css" />
  <link rel="stylesheet" href="tarjeta/assets/css/fonts.css" />
  <link rel="shortcut icon" href="favicon.ico">
  <link rel="icon" href="tarjeta/assets/img/LogoNegro.png">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">
  <!-- Facebook Pixel Code -->
  <script>
    ! function(f, b, e, v, n, t, s) {
      if (f.fbq) return;
      n = f.fbq = function() {
        n.callMethod ?
          n.callMethod.apply(n, arguments) : n.queue.push(arguments)
      };
      if (!f._fbq) f._fbq = n;
      n.push = n;
      n.loaded = !0;
      n.version = '2.0';
      n.queue = [];
      t = b.createElement(e);
      t.async = !0;
      t.src = v;
      s = b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
      'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1240924813088103');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=1240924813088103&ev=PageView&noscript=1" /></noscript>
  <!-- End Facebook Pixel Code -->
  <!-- Google tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-VWQJ5JWDDF">
  </script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-VWQJ5JWDDF');
  </script>
  <script>
    <?php echo 'var global_token = "' . $token . '";'; ?>
  </script>
  <?php include "../../functions/clever-analytics-tags.php"; ?>
</head>

<body>

  <div class="menus_resp light">
    <header>
      <div class="container">
        <div class="row">
          <div class="col-3 mobile">
            <div class="logo">
              <img src="tarjeta/assets/img/WHITE.PNG" alt="Logo" style="width: 110px;" />
            </div>
            <div class="menu">
              <div class="men"></div>
            </div>
          </div>
          <div class="col-9">
            <div class="links">
              <ul style="width: 100%;flex-basis: max-content;justify-content: flex-end;">
                <li><a href="https://my.hola.buzz/">¿Cómo funciona?</a></li>
                <span id="diagonal">/</span>
                <li><a href="https://shop.hola.buzz/">Precios </a></li>
                <span id="diagonal">/</span>
               <!--  <li><a href="">Productos</a></li> -->
                <li><a href="./login/access" class="btn" style="color:#A1A1A1;border-radius: 0px;height: 40%;margin-top: 5%;width: 120%;justify-content: center;align-items: center; ">Iniciar sesion</a></li>
              </ul>

            </div>
          </div>

          <div class="overlay"></div>
        </div>
      </div>
    </header>
    <div id="vue-content">
      <div class="showcase-area">
        <div class="container mt-3">
          <div class="row">
            <div class="col-7">
              <div class="big-title">
                <h1>Tú perfil digital.
                </h1>
                <h1>Cuando quieras. Como quieras.
                </h1>
              </div>
            </div>
            <div class="col-6">
              <p class="text">
                Comparte tú contacto, redes sociales, música , enlaces y más en un solo lugar.
              </p>
              <form class="landing">
                <div class="form-group mb-9">
                  <input type="text" v-model="nombre" class="form-control" placeholder="Nombre de usuario">
                  <span class="text-danger" v-cloak>{{messages_error.nombre}}</span>
                </div>
                <div class="form-group mb-9">
                  <input type="email" v-model="correo" class="form-control" placeholder="Correo electrónico">
                  <span class="text-danger" v-cloak> {{messages_error.email}}</span>

                </div>
                <div class="form-row mb-2">
                  <div class="form-group col-md-6">
                    <input type="password" v-model="password" class="form-control contraseña" placeholder="Contraseña" id="password">
                    <span class="text-danger" v-cloak> {{messages_error.password}}</span>
                  </div>

                  <div class="form-group col-md-6">
                    <input type="password" v-model="password_confirm" class="form-control contraseña" placeholder="Confirme contraseña" id="password1">
                    <span class="text-danger" v-cloak> {{messages_error.password_confirm}}</span>
                  </div>
                </div>

                <div class="cta">
                  <a href="#" @click="registerUser" class="btn unete">Únete gratis</a>
                </div>
              </form>

            </div>

            <div class="col-3">
              <img src="tarjeta/assets/img/profiles.png" alt="Person Image" class="person1" />
            </div>
          </div>
        </div>
        <!--row-->
        <div class="container">
          <div class="row">
            <div class="col-12">
              <div class="bottom-area">
                <div class="container">
                  <a href="https://api.whatsapp.com/send/?phone=17868657900&text=%C2%A1Hola+BUZZ%21&app_absent=0"> <img src="tarjeta/assets/img/whatsapp-white.png" class="iconos-landing" alt="Logo"></a>
                  <a href="https://twitter.com/hola_buzz?s=21"> <img src="tarjeta/assets/img/twitter-white.png" class="iconos-landing" alt="Logo"></a>
                  <a href="https://instagram.com/hola.buzz?utm_medium=copy_link"> <img src="tarjeta/assets/img/instagram-white.png" class="iconos-landing" alt="Logo"></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row">
      <footer id="footer" class="col-11" style="display: flex;">
        <div class="col-4 col-lg-3">
          <img id="footer-logo" src="tarjeta/assets/img/Logo_Buzz.png" alt="Logo" style="width: 130px;margin-bottom:-33px">
          <p>© 2021 BUZZ mx BUZZ Technology</p>
        </div>
        <div class="col-10 col-lg-10 Footer_columns_holder">
          <div class="Footer_columns">
            <h1>Servicio</h1>
            <a href="https://my.hola.buzz/">Cómo funciona</a>
            <a href="https://shop.hola.buzz/">Precios</a>
            <a href="##">Portales NFC</a>
            <a href="##">vs. Linktree</a>
            <a href="./login/access">Inicia sesión</a>
          </div>
          <div class="Footer_columns">
            <h1>Compañía</h1>
            <!-- <a href="">Programa de representantes</a> -->
            <a href="##">Recursos de marca</a>
            <a href="https://my.hola.buzz/terminos-y-condiciones">Términos de servicio </a>
            <a href="https://my.hola.buzz/aviso-de-privacidad">Política de Privacidad</a>
          </div>
          <div class="Footer_columns">
            <h1>Apoyo</h1>
            <a href="##">Documentos de ayuda</a>
            <a href="##">Contacto</a>
            <a href="#">Documentos de musica</a>
          </div>
          <div class="Footer_columns">
            <h1>Social</h1>
            <a href="https://www.instagram.com/hola.buzz/?utm_medium=copy_link">Instagram</a>
            <a href="##">Blog</a>
            <a href="##">Facebook</a>
            <a href="https://twitter.com/hola_buzz?s=21">Twitter</a>
          </div>
        </div>
      </footer>
    </div>
  </div>
  <!-- Vendor js -->
  <script src="../tarjeta/assets-panel/js/vendor.min.js"></script>
  <!-- App js -->
  <script src="../tarjeta/assets-panel/js/app.min.js"></script>

  <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
  <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
  <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
  <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
  <script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
  <!-- JavaScript -->
  <script src="tarjeta/assets/js/funcion.js"></script>
  <script src="tarjeta/inicio.js"></script>
  
</body>

</html>
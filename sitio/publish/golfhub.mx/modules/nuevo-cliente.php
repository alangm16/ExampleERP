<style>
  [v-cloak] {
  display: none;
}
  body {
    color: #0C2F43
  }

  .swal2-confirm .swal2-styled {
    color: #C55751;
  }

  .error-message {
    color: #C55751;
    font-size: 12px;
    margin-top: 4px;
    font-weight: bold;
  }
</style>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $data = json_encode([
    "name" => $_POST['nombre'],
    "email" => $_POST['correo'],
    "whatsapp" => $_POST['whatsapp'],
    "fechaNacimiento" => $_POST['fechaNacimiento'],
    "password" => $_POST['password'],
    "estasInscrito" => NULL,
    "comoNosConociste" => '',
    "terminosCondiciones" => $_POST['terminos'],
    "politicaPrivacidad" => $_POST['privacidad']
  ]);

  $context = stream_context_create([
    'http' => [
      'method' => 'POST',
      'header' =>
      "Content-Type: application/json\r\n" .
        "Content-Length: " . strlen($data) . "\r\n" .
        "token: " . $token . "\r\n",
      'content' => $data,
    ]
  ]);

  $full_url = $global_apiserver . "/public/golfhub/clientes/";

  $resUser = file_get_contents($full_url, false, $context);

  $user = json_decode($resUser);

  echo '<script type="text/javascript">
      console.log("Si pasa");
      console.log(' . json_encode($user) . ');
      </script>';

  if ($user->response == "success") {
    echo '<script type="text/javascript">
        window.golfhub_register = "success";
        </script>';

    $opts_login = [
      "http" => [
        "method" => "GET",
        "header" =>
        "token: " . $token . " \r\n"
      ]
    ];

    $context_login = stream_context_create($opts_login);

    $url = "/public/golfhub/login/?";
    $params = array('email' => $_POST['correo'], 'pass' => $_POST['password']);

    // Realizar la solicitud POST para iniciar sesión
    $resLogin = file_get_contents($global_apiserver . $url . http_build_query($params), false, $context_login);
    $login = json_decode($resLogin);

    echo '<script type="text/javascript">
        console.log("Si pasa");
        console.log(' . json_encode($login) . ');
        </script>';


    if ($login->response === 'success') {
      if ($login->authorization) {

        $_SESSION['login_golfhub'] = true;
        $_SESSION['email_golfhub'] = $login->data->email;
        $_SESSION['id_golfhub'] = $login->data->id;
        $_SESSION['user_golfhub'] = $login->data->nombre;
        echo '<script type="text/javascript">
                      console.log(' . json_encode($_SESSION) . ');
                      </script>';
        echo '<script type="text/javascript"> 
                          window.login_golfhub = "with session";
                          window.email_golfhub = ' . json_encode($_SESSION['email_golfhub']) . ';
                          window.id_golfhub = ' . json_encode($_SESSION['id_golfhub']) . ';
                          window.user_golfhub = ' . json_encode($_SESSION['user_golfhub']) . ';
                      </script>';

        $queryString = $_SERVER['QUERY_STRING'];

        $pagoId = $_GET['pago'];

        $urlRedireccion = "pagar=" . urlencode($pagoId);

        echo '<script> window.location.href = "' . $urlRedireccion . '"; </script>';

        die();
      } else {
        echo '<script type="text/javascript">
                      console.log(' . json_encode($login) . '); 
                      window.login_golfhub = "wrong credentials"; 
                      </script>';
      }
    } else if ($login->response === 'not password') {
      echo '<script type="text/javascript"> 
              window.login_golfhub = "not password"; 
              window.id_golfhub = ' . json_encode($login->data->id) . ';
              </script>';
    } else if ($login->response === 'not account') {
      echo '<script type="text/javascript"> 
              window.login_golfhub = "not account"; 
              </script>';
    } else {
      echo '<script type="text/javascript"> 
              window.login_golfhub = "not session"; 
              </script>';
    }
  } else if ($user->response == "error") {
    echo '<script type="text/javascript">
        window.golfhub_register = "error";
        </script>';
  } else if ($user->response == "registered") {
    echo '<script type="text/javascript">
        window.golfhub_register = "registered";
        </script>';
  } else if ($user->response == "not data") {
    echo '<script type="text/javascript">
        window.golfhub_register = "not data";
        </script>';
  }
}


?>

<body class="archive woocommerce woocommerce-page  body_filled article_style_stretch scheme_original top_panel_show top_panel_above sidebar_show sidebar_right">
  <!-- Body Wrap -->
  <div class="body_wrap">

    <!-- Header -->
    <?php require "./header.php"; ?>
    <!-- /Header -->

    <!-- Page Wrap -->
    <div class="page_wrap" id="vue-content"  v-cloak>

      <!-- Breadcrumbs -->
      <div class="top_panel_title top_panel_style_8 title_present breadcrumbs_present scheme_original">
        <div class="top_panel_title_inner top_panel_inner_style_8">
          <div class="content_wrap">
            <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Registro clientes</h1>
          </div>
        </div>
      </div>

      <div class="page_content_wrap page_paddings_yes">
        <div class="content_wrap">
          <form style="max-width:700px; margin: 1rem auto 0 auto;" id='form' method="POST">
            <div class="mb-3">
              <label class="form-label">Nombre completo</label>
              <input type="text" class="form-control" placeholder="Tu nombre" id="txtName" v-model="name" name="nombre">
              <p v-if="errors.name" class="error-message">{{ errors.name }}</p>
            </div>

            <div class="mb-3">
              <label class="form-label">Correo electrónico</label>
              <input type="email" class="form-control" placeholder="tu@email.com" id="txtEmail" @keyup="Compro_email()" v-model="email" name="correo">
              <p v-if="errors.email" class="error-message">{{ errors.email }}</p>
            </div>

            <div class="mb-3" style="position: relative;">
              <label class="form-label">Contraseña</label>
              <input :type="type_eye_input ? 'text' : 'password'" class="form-control" placeholder="Tu contraseña" v-model="password" id="txtPassword" @focus="handleFocus" @blur="handleBlur" name="password">
              <span @click="mostrarContraseña()">
                <i :class="type_eye_input ? 'fas fa-eye' : 'fas fa-eye-slash'" style="position: absolute; right: 0.75em; top: 2.75em"></i>
              </span>
              <p v-if="errors.password" class="error-message">{{ errors.password }}</p>
              <ul v-if="showRulesPassword">
                <li>La contraseña debe tener al menos <strong>8 caracteres</strong>.</li>
                <li>Debe incluir al menos una <strong>letra mayúscula</strong> (A-Z).</li>
                <li>Debe incluir al menos una <strong>letra minúscula</strong> (a-z).</li>
                <li>Debe incluir al menos un <strong>número</strong> (0-9).</li>
                <li>Debe incluir al menos un <strong>carácter especial</strong>, como:
                  <code>?, !, @, #, $, %, ^, &, *, -, _, +, =</code>.
                </li>
              </ul>
            </div>

            <div class="mb-3">
              <label class="form-label">Whatsapp</label>
              <div style="display: grid; grid-template-columns: 100px calc(100% - 100px);">
                <input type="tel" class="phone-field form-control" placeholder="Tu telefono" id="txtWhatsapp" v-model="whatsapp">
                <input type="tel" class="phone-field form-control" placeholder="Tu telefono" id="txtWhatsappCode" name="whatsapp" v-model="whatsappCode" name="whatsapp" hidden>
              </div>
              <small v-if="errors.whatsapp" class="error-message">{{ errors.whatsapp }}</small>
            </div>

            <div class="mb-3">
              <label class="form-label">Fecha de nacimiento</label>
              <input type="date" class="form-control" id="txtFechaNacimiento" style="background-color: #f7f5f1;" :max="maxDate" name="fechaNacimiento" v-model="fechaNacimiento">
              <small v-if="errors.fechaNacimiento" class="error-message">{{ errors.fechaNacimiento }}</small>
            </div>

            <div class="mb-2">
              <input class="form-check-input" type="checkbox" id="chkTerminos" style="background-color: #FAF5E4" name="terminos" v-model="terminosCondiciones">
              <label class="form-check-label">Acepto <a href="./terminos_condiciones" style="color: #0C2F43; font-weight: bold;"> Términos y Condiciones</a></label>
              <div>
                <small v-if="errors.terminosCondiciones" class="error-message">{{ errors.terminosCondiciones }}</small>
              </div>
            </div>

            <div class="mb-3">
              <input class="form-check-input" type="checkbox" id="chkPrivacidad" style="background-color: #FAF5E4" name="privacidad" v-model="politicaPrivacidad">
              <label class="form-check-label">Acepto <a href="./politicas_privacidad" style="color: #0C2F43; font-weight: bold;"> Políticas de Privacidad</a></label>
              <div>
                <small v-if="errors.politicaPrivacidad" class="error-message">{{ errors.politicaPrivacidad }}</small>
              </div>
            </div>
            <button class="btn btn-primary" style="background-color: #C55751; color: #D8BE88; border:none" type="submit" :disabled="isDissabledForData || isDissabledForEmail">Registrar</button>
          </form>

        </div>
      </div>
      <!-- /Page Content Wrap -->
      <!-- Footer -->
      <?php require "./footer.php"; ?>
      <!-- /Footer -->
    </div>
    <!-- /Page Wrap -->
  </div>
  <!-- /Body Wrap -->

  <a href="#" class="scroll_to_top icon-up" title="Scroll to top" id="scroll_button"></a>


  <script src="//code.jquery.com/jquery-1.11.0.min.js"></script>

  <script type="text/javascript" src="assets/js/_packed.js"></script>
  <script type="text/javascript" src="assets/js/main.min.js"></script>

  <script type="text/javascript" src="assets/js/core.utils.min.js"></script>
  <script type="text/javascript" src="assets/js/core.init.min.js"></script>
  <script type="text/javascript" src="assets/js/template.init.min.js"></script>

  <script type="text/javascript" src="assets/js/shortcodes.min.js"></script>
  <script type="text/javascript" src="assets/js/core.messages.min.js"></script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <script type="text/javascript" src="assets/js/jquery/jquery.ccpicker.min.js"></script>
  <link rel="stylesheet" type="text/css" href="assets/css/jquery.ccpicker.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
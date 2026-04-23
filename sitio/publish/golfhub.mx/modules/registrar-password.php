<?php 

     $opts_pass = [
         "http" => [
         "method" => "PUT",
         "header" => 
         "token: ".$token." \r\n"
         ]
     ];

     $context_pass = stream_context_create($opts_pass);

     $opts = [
        "http" => [
        "method" => "GET",
        "header" => 
        "token: ".$token." \r\n"
        ]
    ];

    $context = stream_context_create($opts);

        // Manejar el inicio de sesión
        if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['password']) && !empty($_POST['confirmPassword']) ) {

            $queryString = $_SERVER['QUERY_STRING'];

            $id = $_GET['id'];

            $email = $_GET['email'];

            // Inicio de la consulta 
            $data = json_encode([
                "PASSWORD" => $_POST['password']
            ]);

            $context_pass = stream_context_create([
                'http' => [
                    'method' => 'PUT',
                    'header' => 
                        "Content-Type: application/json\r\n" . 
                        "Content-Length: " . strlen($data) . "\r\n" .
                        "token: " . $token . "\r\n",  
                    'content' => $data,  
                ]
            ]);

            $full_url = $global_apiserver . "/public/golfhub/usuario/contrasenia/?id=" . urlencode($id);

            $resPass = file_get_contents($full_url, false, $context_pass);

            $password = json_decode($resPass);

            echo '<script type="text/javascript">
            console.log("Si pasa");
            console.log(' . json_encode($password) . ');
            console.log(' . json_encode($_POST['password']) . ');
            </script>';


            if($password->response === "ok") {

                echo '<script type="text/javascript">
                console.log("Si pasa 2");
                </script>';

                $url = "/public/golfhub/login/?";
                $params = array('email' => $email, 'pass' => $_POST['password']);
   
                // Realizar la solicitud POST para iniciar sesión
                $resUser = file_get_contents($global_apiserver . $url . http_build_query($params), false, $context);
                $user = json_decode($resUser);

                echo '<script type="text/javascript">
                console.log("Si pasa");
                console.log(' . json_encode($password) . ');
                console.log(' . json_encode($email) . ');
                console.log(' . json_encode($user) . ');
                </script>';
   
   
                if ($user->response === 'success') {
                    echo '<script type="text/javascript">
                    console.log("Si pasa 3");
                    </script>';

                        if($user->authorization){

                            echo '<script type="text/javascript">
                            console.log("Si pasa 4");
                            </script>';
                       
                            $_SESSION['login_golfhub'] = true;
                            $_SESSION['email_golfhub'] = $user->data->email;
                            $_SESSION['id_golfhub'] = $user->data->id;
                            $_SESSION['user_golfhub'] = $user->data->nombre;
                            echo '<script type="text/javascript">
                            console.log(' . json_encode($_SESSION) . ');
                            </script>';
                            echo '<script type="text/javascript"> 
                                window.login_golfhub = "with session";
                                window.email_golfhub = ' . json_encode($_SESSION['email_golfhub']) . ';
                                window.id_golfhub = ' . json_encode($_SESSION['id_golfhub']) . ';
                                window.user_golfhub = ' . json_encode($_SESSION['user_golfhub']) . ';
                            </script>';

                             $pagoId = $_GET['pago'];
   
                             $urlRedireccion = "pagar=" . urlencode($pagoId);
   
                             echo '<script> window.location.href = "' . $urlRedireccion . '"; </script>';
                       
                             die();
   
                        } else {
                            echo '<script type="text/javascript">
                            console.log(' . json_encode($user) . '); 
                            window.login_golfhub = "wrong credentials"; 
                            </script>';
                        }
                } else if ($user->response === 'not password') {
                    echo '<script type="text/javascript"> 
                    window.login_golfhub = "not password"; 
                    window.id_golfhub = ' . json_encode($user->data->id) . ';
                    </script>';
                } else if ($user->response === 'not account') {
                    echo '<script type="text/javascript"> 
                    window.login_golfhub = "not account"; 
                    </script>';
                } else {
                    echo '<script type="text/javascript"> 
                    window.login_golfhub = "not session"; 
                    </script>';
                }

            } else {

                echo '<script type="text/javascript"> 
                window.save_password = "error in save password"; 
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
        <div class="page_wrap" id="vue-content">

            <!-- Breadcrumbs -->
            <div class="top_panel_title top_panel_style_8 title_present breadcrumbs_present scheme_original">
                <div class="top_panel_title_inner top_panel_inner_style_8">
                <div class="content_wrap">
                    <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Registrar contraseña</h1>
                </div>
                </div>
            </div>

            <div class="page_content_wrap page_paddings_yes" style=" padding: 4rem 0;">
                <div class="content_wrap">           
                <form style="max-width:700px; margin: 1rem auto 0 auto;" id='form' method="POST">

                    <div class="mb-3" style="position: relative;">
                        <label class="form-label">Contraseña</label>
                        <input :type="viewPassword ? 'text' : 'password'"  class="form-control" placeholder="Tu contraseña" v-model="password" id="txtPassword" @focus="handleFocus" @blur="handleBlur" name="password">
                        <span @click="showPassword()">
                        <i :class="viewPassword ? 'fas fa-eye' : 'fas fa-eye-slash'" style="position: absolute; right: 0.75em; top: 2.75em"></i>
                        </span>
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

                    <div class="mb-3" style="position: relative;">
                        <label class="form-label">Confirmar contraseña</label>
                        <input :type="viewConfirmPassword ? 'text' : 'password'" class="form-control" placeholder="Confirmar contrasela" id="txtName" v-model="confirmPassword" name="confirmPassword">
                        <span @click="showConfirmPassword()">
                        <i :class="viewConfirmPassword ? 'fas fa-eye' : 'fas fa-eye-slash'" style="position: absolute; right: 0.75em; top: 2.75em"></i>
                        </span>
                    </div>

                    <button class="btn btn-primary" style="background-color: #C55751; color: #D8BE88; border:none; margin: 2rem 0;" type="submit" :disabled="isDisabledPassword" >Registrar</button>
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
</body>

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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
<?php
require "../../functions/apiserver.php";

session_start(); // Inicia la sesión al comienzo del script
$token = "36ccb15e53dab717908508d5a727371805e";

// Cerrar sesión si se solicita
if (isset($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
    echo '<script> window.location = "./inicio";</script>';
    exit();
}

// Redirigir si ya está logueado
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true") {
    echo '<script> window.location = "./inicio";</script>';
    exit();
}

// Procesar el inicio de sesión
if (isset($_REQUEST["login"])) {
    // Manejar la opción "Recordar usuario"
    if (isset($_POST['recordar_usuario'])) {
        $tiempo_expiracion = time() + (30 * 24 * 60 * 60); // 30 días
        setcookie('nombre_usuario', $_POST['email'], $tiempo_expiracion, "/");
        setcookie('contraseña_usuario', $_POST['password'], $tiempo_expiracion, "/");
    } else {
        setcookie('nombre_usuario', '', time() - 3600, "/");
        setcookie('contraseña_usuario', '', time() - 3600, "/");
    }

    $email = $_REQUEST["email"];
    $password = $_REQUEST["pass"];
    $mensaje_error = "";
    $_SESSION["token"] = $token;

    // Configurar el contexto para la solicitud a la API de inicio de sesión
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "token: " . $_SESSION["token"] . " \r\n"
        ]
    ];
    $context = stream_context_create($opts);

// Llamar a la API de inicio de sesión
$response = file_get_contents($global_apiserver . '/public/usuarios/login/usuarios/publicos/?email=' . urlencode($email) . '&pass=' . urlencode($password), false, $context);
$usuario = json_decode($response);

// Procesar la respuesta de la API de inicio de sesión
if ($usuario != null) {
    if ($usuario->response == "success") {
        // Almacenar datos del usuario en la sesión
        $_SESSION["logged_in"] = "true";
        $_SESSION["usuario"] = $usuario->data->EMAIL;
        $_SESSION["sesion"] = $usuario->data->HASH;
        $_SESSION["id_usuario"] = $usuario->data->ID_USUARIO;

        // Obtener el ID del usuario
        $id_user = $usuario->data->ID_USUARIO;

        // Llamar a la API para obtener información específica del usuario
        $url = "/public/nodum/usuario/informacion-especifica/?id=" . $id_user;
        $response_info = file_get_contents($global_apiserver . $url, false, $context);
        $info_usuario = json_decode($response_info, true);

        // Verificar si la respuesta de la API es exitosa
        if ($info_usuario["response"] == "success") {
            // Extraer el campo "CONTRASENIA_CAMBIADA"
            $contrasenia_cambiada = $info_usuario["message"]["CONTRASENIA_CAMBIADA"];

            // Guardar el valor en una variable de sesión
            $_SESSION["contrasenia_cambiada"] = $contrasenia_cambiada;

            // Redirigir a ./perfil_cliente después de 10 segundos
            echo "<script>
                    setTimeout(function() {
                        window.location = './perfil_cliente';
                    }); 
                  </script>";
            exit();
        } else {
            // Manejar errores de la API de información específica
            $mensaje_error = "Error al obtener la información específica del usuario.";
            // echo "<script>alert('Error: " . $mensaje_error . "');</script>";
        }
    } else {
        // Manejar errores de la API de inicio de sesión
        $mensaje_error = $usuario->message;
        // echo "<script>alert('Error: " . $mensaje_error . "');</script>";
    }
} else {
    // Manejar errores no controlados
    $mensaje_error = "Acceso incorrecto, error no controlado";
    // echo "<script>alert('Error: " . $mensaje_error . "');</script>";
}
}
?>

<main>
    <!-- breadcrumb-area-start -->
    <div class="breadcrumb-area pt-60 pb-70" style="background-image:url(assets/img/bg/banner_login.png)">
        <div class="container">
            <div class="js-slick-carousel u-slick">
                <div class="js-slide">
                    <div class="col-xl-12">
                        <div class="breadcrumb-wrapper pt-5" data-scs-animation-in="fadeInUp"
                            data-scs-animation-delay="200" style="height: 180px; width:450px;">
                            <div class="breadcrumb-text">
                                <h2 style="font-size: 3rem;">Login</h2>
                            </div>
                            <ul class="breadcrumb-menu mb-2" data-scs-animation-in="fadeInUp"
                                data-scs-animation-delay="500">
                                <li><a href="index.html">Inicio</a></li>
                                <li><span>Login</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->
    <?php
    if ($mensaje_error != ""): ?>
        <script type="text/javascript">
            Swal.fire({
                title: "Atención!",
                text: "<?php echo $mensaje_error; ?>",
                icon: "error",
                comfirmButtonText: "Ok"
            }).then(result => {
                if (result.isConfirmed) {
                    window.location = "./login";
                }
            })
        </script>
    <?php endif; ?>

    <section class="login-section pt-120 pb-120">
        <!-- <div class="container"> -->
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <div class="bg-white" style="padding: 40px;">
                    <form>
                        <div style="margin-bottom: 20px;">
                            <h4>Login</h4>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label for="username">Correo electrónico <span class="text-danger"> *</span></label>
                            <?php
                            if (isset($_COOKIE['email'])) {
                                $nombre_usuario = $_COOKIE['email'];
                                ?>
                                <input type="text" id="input-email" name="email" class="form-control"
                                    value="<?php echo $nombre_usuario; ?>">
                                <?php
                            } else {
                                ?>
                                <input type="text" id="input-email" name="email" class="form-control" autocomplete="off" />
                            <?php
                            }
                            ?>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label for="password">Contraseña <span class="text-danger"> *</span></label>
                            <input type="password" id="pass" name="pass" class="form-control" placeholder="">
                        </div>
                        <div class="d-flex align-items-center justify-content-between" style="margin-bottom: 20px;">
                            <div class="d-flex align-items-center">
                                <input type="checkbox" class="mr-2" id="remember" name="remember">
                                <label for="remember" class="mt-2 text-muted">Recordar usuario</label>
                            </div>
                            <a href="#" class="lost-password">¿Olvidaste tu contraseña?</a>
                        </div>
                        <button type="submit" style="cursor: pointer;" class="c-btn border-0 w-20 rounded-pill"
                            name="login" value="login">CONTINUAR</button>
                    </form>
                    <div class="d-flex flex-column align-items-center">
                        <!--p class="mt-3 text-center">¿Aún no tienes una cuenta?</p-->
                        <!--button type="submit" class="btn custom-btn w-20 rounded-pill mt-2 text-center">REGISTRATE</button-->
                    </div>
                </div>
            </div>
        </div>
        <!-- </div> -->
    </section>

</main>

<style>
    .login-section {
        background-color: #f4f4f4;
        padding: 30px 0;
    }

    .form-control {
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 3px;
    }

    .lost-password {
        color: #007bff;
        text-decoration: none;
    }

    .btn {
        padding: 10px 20px;
        border-radius: 3px;
        border: none;
    }

    .btn-primary {
        background-color: #007bff;
        color: #fff;
    }

    .btn-secondary {
        background-color: #6c757d;
        color: #fff;
    }

    .hero-area {
        height: 50vh;
        /* Altura de la sección al 50% de la altura de la ventana */
        overflow: hidden;
        /* Oculta el desbordamiento */
    }

    .single-slider {
        position: relative;
        width: 100%;
        height: 100%;
        /* Ocupa todo el espacio del contenedor padre */
        background-size: cover;
        /* La imagen de fondo cubre todo el contenedor */
        background-position: center;
        /* Centra la imagen de fondo */
    }

    .hero-text {
        z-index: 2;
        /* Asegura que el texto esté por encima de la imagen de fondo */
    }

    .slider-img-wrapper {
        z-index: 2;
        /* Asegura que la imagen esté por encima de la imagen de fondo */
        height: auto;
        /* Mantén la altura automática */
        width: 100%;
        overflow: hidden;
        /* Oculta el desbordamiento */
    }

    .slider-img-wrapper img {
        width: 100%;
        height: auto;
        display: block;
    }

    .custom-btn {
        background-color: #ffffff;
        /* Blanco */
        border: 1px solid #007bff;
        /* Azul */
        color: #007bff;
        /* Azul */
        padding: 10px 20px;
        border-radius: 25px;
    }

    .custom-btn:hover {
        background-color: #f2f2f2;
        /* Gris claro */
        border-color: #007bff;
        /* Azul */
        color: #007bff;
        /* Azul */
    }
</style>
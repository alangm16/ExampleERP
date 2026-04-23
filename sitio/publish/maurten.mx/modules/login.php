<?php 
require "../../functions/apiserver.php";
session_start();
$token="28d4041e633d904b28492257b3feb9c03e9";

if (isset($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
    echo '<script> window.location = "./login";</script>';
    exit();
}

if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true")
{
    echo '<script> window.location = "./perfil";</script>';
    exit();
}

if (isset($_REQUEST["login"])) 
{
    if (isset($_POST['recordar_usuario'])) 
    {
        $tiempo_expiracion = time() + (30 * 24 * 60 * 60);
        setcookie('nombre_usuario', $_POST['email'], $tiempo_expiracion, "/");
        setcookie('contraseña_usuario', $_POST['password'], $tiempo_expiracion, "/");
    }
    else 
    {
        setcookie('nombre_usuario', '', time() - 3600,"/");
        setcookie('contraseña_usuario', '', time() - 3600,"/");
    }

    $email = $_REQUEST["email"];
    $password = $_REQUEST["pass"];
    $mensaje_error = "";
    $_SESSION["token"] = $token;

    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "token: ". $_SESSION["token"]." \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver.'/public/usuarios/login/usuarios/publicos/?email='.urlencode($email).'&pass='.urlencode($password), false, $context);
    $usuario = json_decode($response);

    if ($usuario != null) 
    {
        if ($usuario->response == "success") 
        {   
            $_SESSION["logged_in"] = "true";
            $_SESSION["usuario"] = $usuario->data->EMAIL;
            $_SESSION["sesion"] = $usuario->data->HASH;
            $_SESSION["id_usuario"] = $usuario->data->ID_USUARIO;
            $email = $usuario->data->EMAIL;
            echo '<script> window.location = "./perfil";</script>';
            exit();
        } 
        else 
        {
            $mensaje_error = $usuario->message;
        }
    } 
    else 
    {
        $mensaje_error = "Acceso incorrecto, error no controlado";
    }
}
?>

<main class="main-login-maurten" id="vue-login" v-cloak>
    <?php 
    if($mensaje_error != ""): ?>
        <script type="text/javascript">                    
            Swal.fire({
                title: "Atención",
                text: "<?php echo $mensaje_error; ?>",
                icon: "error",
                confirmButtonText: "Ok"
            }).then(result => {
                if (result.isConfirmed) {
                    window.location = "./login";
                } 
            })
        </script>
    <?php endif; ?>

    <section class="login-section-maurten">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7 col-sm-9">
                    <div class="login-container-maurten">
                        <div class="login-header-maurten">
                            <h1 v-show="!mostrar_reset_password">Iniciar sesión</h1>
                            <h1 v-show="mostrar_reset_password">Recuperar contraseña</h1>
                        </div>

                        <div v-show="!mostrar_reset_password">
                            <form method="POST" action="" class="login-form-maurten">
                                <div class="form-group-maurten">
                                    <label for="input-email">Correo electrónico</label>
                                    <?php
                                        if (isset($_COOKIE['nombre_usuario'])) 
                                        {
                                            $nombre_usuario = $_COOKIE['nombre_usuario'];					
                                    ?>										
                                    <input type="email" id="input-email" name="email" class="form-control-maurten" value="<?php echo $nombre_usuario; ?>" required>
                                    <?php
                                        }
                                        else
                                        {
                                    ?>
                                        <input type="email" id="input-email" name="email" class="form-control-maurten" autocomplete="off" required>
                                    <?php					
                                        }
                                    ?>
                                </div>
                                <div class="form-group-maurten">
                                    <label for="pass">Contraseña</label>
                                    <div class="password-input-container">
                                        <input :type="mostrar_password ? 'text' : 'password'" id="pass" name="pass" class="form-control-maurten" required>
                                        <button type="button" @click="mostrar_password = !mostrar_password" class="btn-toggle-password">
                                            <i :class="mostrar_password ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-check-maurten">
                                    <input type="checkbox" id="remember" name="recordar_usuario">
                                    <label for="remember">Recordar usuario</label>
                                </div>
                                <button type="submit" class="btn-login-maurten" name="login" value="login">Continuar</button>
                            </form>
                            <div class="login-footer-maurten login-footer-reset">
                                <a @click="mostrar_reset_password = true" class="btn-reset-password-maurten">¿Olvidaste tu contraseña?</a>
                            </div>
                            <div class="login-footer-maurten login-footer-register">
                                <p>¿Aún no tienes una cuenta?</p>
                                <a href="./register" class="btn-registro-maurten">Regístrate</a>
                            </div>
                        </div>

                        <div v-show="mostrar_reset_password">
                            <form @submit.prevent="recuperar_password" class="login-form-maurten">
                                <div class="form-group-maurten">
                                    <label for="reset-email">Correo electrónico</label>
                                    <input type="email" id="reset-email" v-model="email_reset" class="form-control-maurten" placeholder="Ingresa tu correo electrónico" required>
                                    <span v-if="mensaje_reset" class="form-text-maurten" :class="mensaje_reset_tipo === 'success' ? 'text-success' : 'text-danger'">{{ mensaje_reset }}</span>
                                </div>
                                <button type="submit" class="btn-login-maurten" :disabled="enviando_reset">
                                    <span v-if="!enviando_reset">Enviar correo de recuperación</span>
                                    <span v-else>Enviando...</span>
                                </button>
                            </form>
                            <div class="login-footer-maurten login-footer-reset">
                                <a @click="volver_login" class="btn-reset-password-maurten">Volver a iniciar sesión</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

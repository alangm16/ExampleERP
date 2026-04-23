<script src="../../functions/sweetalert2.all.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<?php
require "../../functions/apiserver.php";
session_start();
$token="28d4041e633d904b28492257b3feb9c03e9";

if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true")
{
    echo '<script> window.location = "./perfil";</script>';
    exit();
}

$validart = $_REQUEST["t"];
$mensaje_error = "";

if ($validart) {
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "token: " . $token . " \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver . '/public/usuarios/getbytoken/usuario/publico/?t=' . $validart, false, $context);
    $usuario = json_decode($response);
    
    if($usuario != null)
    {
        if($usuario->response == "success")
        {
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
else
{
    ?>
    <script type="text/javascript">
        Swal.fire("Atención", "Tú código ya no es válido", "error");
    </script>
<?php } ?>

<?php
if ($mensaje_error != ""): ?>
    <script type="text/javascript">
        Swal.fire("Atención", "<?php echo $mensaje_error; ?>", "error");
    </script>
<?php endif; ?>

<main class="main-login-maurten" id="vue-reset-password" v-cloak>
    <section class="login-section-maurten">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7 col-sm-9">
                    <div class="login-container-maurten">
                        <div class="login-header-maurten">
                            <h1>Restablecer contraseña</h1>
                        </div>

                        <form class="login-form-maurten" @submit.prevent="reestablecer">
                            <div class="form-group-maurten">
                                <label for="user-password">Nueva contraseña</label>
                                <div class="password-input-container">
                                    <input :type="mostrar_password ? 'text' : 'password'" v-model="pass" class="form-control-maurten" id="user-password" placeholder="Ingresa tu nueva contraseña" autocomplete="off">
                                    <button type="button" @click="mostrar_password = !mostrar_password" class="btn-toggle-password">
                                        <i :class="mostrar_password ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                    </button>
                                </div>
                                <small class="form-text-maurten">Mínimo 8 caracteres, incluir mayúscula y número</small>
                                <div class="invalid-feedback" id="valida-mayuscula">Al menos una letra mayúscula</div>
                                <div class="invalid-feedback" id="valida-numero">Al menos un número</div>
                                <div class="invalid-feedback" id="valida-longitud">Al menos 8 caracteres de longitud</div>
                            </div>

                            <div class="form-group-maurten">
                                <label for="confirma-password">Confirmar contraseña</label>
                                <div class="password-input-container">
                                    <input :type="mostrar_password2 ? 'text' : 'password'" v-model="pass2" class="form-control-maurten" id="confirma-password" placeholder="Repite tu contraseña" autocomplete="off">
                                    <button type="button" @click="mostrar_password2 = !mostrar_password2" class="btn-toggle-password">
                                        <i :class="mostrar_password2 ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback" id="valida-pass">Las contraseñas deben coincidir</div>
                            </div>

                            <button type="submit" class="btn-login-maurten">Restablecer contraseña</button>
                        </form>

                        <div class="login-footer-maurten login-footer-reset">
                            <a href="./login" class="btn-reset-password-maurten">Volver a iniciar sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script type="text/javascript">
    <?php
        echo "var token_email = '" . ($validart ? $validart : '') . "'; ";
        echo "var global_apiserver = '" . $global_apiserver . "'; ";
        echo "var token = '" . $token . "'; ";
    ?>
</script>

<script src="../../functions/sweetalert2.all.js"></script>
<script src="https://demo.clevercloudapp.com/sitio/functions/angular.min.js"></script>
<script src="https://demo.clevercloudapp.com/sitio/functions/angular-app.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<div ng-controller="recuperar_contrasenia_controller" ng-init="init();">
    <?php
    require "../../../functions/apiserver.php";
    $validart = $_REQUEST["t"];
    $token = "8878cbce19174eec416685e1fbb147cb";
    if ($validart) {
        $opts = [
            "http" => [
                "method" => "GET",
                "header" =>
                    "token: " . $token . " \r\n"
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
        } else {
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

    <div class="recuperar-pass-container">
        <div class="recuperar-pass-floating-shapes">
            <div class="recuperar-pass-shape"></div>
            <div class="recuperar-pass-shape"></div>
            <div class="recuperar-pass-shape"></div>
        </div>
        
        <div class="recuperar-pass-card">
            <div class="recuperar-pass-header">
                <div class="recuperar-pass-logo">
                    <?php if ($_REQUEST["tipo"] == "asigna") { ?>
                        <i class="fas fa-user-check"></i>
                    <?php } else { ?>
                        <i class="fas fa-key"></i>
                    <?php } ?>
                </div>
                <?php if ($_REQUEST["tipo"] == "asigna") { ?>
                    <h1 class="recuperar-pass-title">¡Asigna tu contraseña!</h1>
                    <p class="recuperar-pass-subtitle">Crea una nueva contraseña segura</p>
                <?php } else { ?>
                    <h1 class="recuperar-pass-title">¡Reestablece tu acceso!</h1>
                    <p class="recuperar-pass-subtitle">Crea una nueva contraseña segura</p>
                <?php } ?>
            </div>
            
            <div style="padding: 0 40px 40px 40px;">
                <form id="contactForm">
                    <!-- Campo: Contraseña -->
                    <div class="recuperar-pass-form-group">
                        <div class="recuperar-pass-password-field">
                            <input type="password" ng-model="pass" class="recuperar-pass-form-control" id="user-password" placeholder="Tu nueva contraseña" autocomplete="off">
                            <button type="button" class="recuperar-pass-toggle-password" data-target="user-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="recuperar-pass-validation-messages">
                            <div class="recuperar-pass-validation-error" id="valida-mayuscula">Al menos una letra mayúscula</div>
                            <div class="recuperar-pass-validation-error" id="valida-numero">Al menos un número</div>
                            <div class="recuperar-pass-validation-error" id="valida-longitud">Al menos 8 caracteres de longitud</div>
                        </div>
                    </div>

                    <!-- Campo: Repite contraseña -->
                    <div class="recuperar-pass-form-group">
                        <div class="recuperar-pass-password-field">
                            <input type="password" ng-model="pass2" class="recuperar-pass-form-control" id="confirma-password" placeholder="Confirma tu contraseña" autocomplete="off">
                            <button type="button" class="recuperar-pass-toggle-password" data-target="confirma-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="recuperar-pass-validation-messages">
                            <div class="recuperar-pass-validation-error" id="valida-pass">Las contraseñas deben coincidir</div>
                        </div>
                    </div>

                    <!-- Botón -->
                    <button ng-click="reestablecer()" name="login" value="login" class="recuperar-pass-btn" type="submit">
                        <?php if ($_REQUEST["tipo"] == "asigna") { ?>
                            <i class="fas fa-user-check"></i> Asignar contraseña
                        <?php } else { ?>
                            <i class="fas fa-key"></i> Reestablecer contraseña
                        <?php } ?>
                    </button>
                    
                    <div class="recuperar-pass-links">
                        <a href="./login">
                            <i class="fas fa-arrow-left"></i> Volver a iniciar sesión
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll(".recuperar-pass-toggle-password").forEach(item =>
    {
        item.addEventListener("click", function ()
        {
            let input = document.getElementById(this.getAttribute("data-target"));
            let icon = this.querySelector("i");

            input.type = input.type === "password" ? "text" : "password";

            if(input.type === "password") {
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        });
    });
</script>

<script type="text/javascript">
    <?php
        echo "var token_email = '" . $validart . "'; ";
        echo "var global_apiserver = '" . $global_apiserver . "'; ";
        echo "var token = '" . $token . "'; ";
    ?>
</script>
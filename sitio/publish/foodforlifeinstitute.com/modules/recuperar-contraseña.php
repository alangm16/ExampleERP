<script src="../../functions/sweetalert2.all.js"></script>
<script src="https://demo.clevercloudapp.com/sitio/functions/angular.min.js"></script>
<script src="https://demo.clevercloudapp.com/sitio/functions/angular-app.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<div ng-controller="recuperar_contrasenia_controller" ng-init="init();">
    <?php
    require "../../functions/apiserver.php";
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

    <section class="contact section-padding">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-7 col-xl-7">
                    <div class="section-heading center-heading">
                        <?php if ($_REQUEST["tipo"] == "asigna") { ?>
                            <h2 class="section-title">Asignar contraseña</h2>
                        <?php } else { ?>
                            <h3>Reestablecer contraseña</h3>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <form class="contact__form form-row " id="contactForm">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="password" ng-model="pass" class="form-control is-invalid" id="user-password" placeholder="Contraseña" autocomplete="off" style="background-color: #f8f9fa; border: 1px solid #ccc; color: #6b7a68;">
                                        <span class="input-group-text toggle-password d-flex align-items-center justify-content-center" data-target="user-password" style="background-color: #f8f9fa; border: 1px solid #ccc; color: #6b7a68;">
                                            <i class="fa-solid fa-eye"></i>
                                        </span>
                                        <div class="invalid-feedback" id="valida-mayuscula">Al menos una letra mayúscula </div>
                                        <div class="invalid-feedback" id="valida-numero">Al menos un número</div>
                                        <div class="invalid-feedback" id="valida-longitud">Al menos 8 caracteres de longitud</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="password" ng-model="pass2" class="form-control is-invalid" id="confirma-password" placeholder="Repite tu contraseña" autocomplete="off" style="background-color: #f8f9fa; border: 1px solid #ccc; color: #6b7a68;">
                                        <span class="input-group-text toggle-password d-flex align-items-center justify-content-center" data-target="confirma-password" style="background-color: #f8f9fa; border: 1px solid #ccc; color: #6b7a68;"> <i class="fa-solid fa-eye"></i></span>
                                        <div class="invalid-feedback" id="valida-pass">Las contraseñas deben coincidir</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 d-flex justify-content-center">
                            <div class="mt-4 ">
                                <?php if ($_REQUEST["tipo"] == "asigna") { ?>
                                    <button ng-click="reestablecer()" name="login" value="login" class="btn btn-main"
                                        type="submit">Asignar contraseña</button>
                                <?php } else { ?>
                                    <button ng-click="reestablecer()" name="login" value="login" class="btn btn-main"
                                        type="submit">Reestablecer contraseña</button>
                                <?php } ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    document.querySelectorAll(".toggle-password").forEach(item =>
    {
        item.addEventListener("click", function ()
        {
            let input = document.getElementById(this.getAttribute("data-target"));
            let icon = this.querySelector("i");

            input.type = input.type === "password" ? "text" : "password";

            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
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
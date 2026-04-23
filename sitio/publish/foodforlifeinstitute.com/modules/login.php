<?php
require "../../functions/apiserver.php";

session_start();
$token = "8878cbce19174eec416685e1fbb147cb";
$redirect = "";

if(isset($_REQUEST["compra-curso"]) && $_REQUEST["compra-curso"] != "")
{
    $redirect = "?compra-curso=".$_REQUEST["compra-curso"];
}
else if(isset($_REQUEST["compra-taller"]) && $_REQUEST["compra-taller"] != "")
{
    $redirect = "?compra-taller=".$_REQUEST["compra-taller"];
}
else if(isset($_REQUEST["congreso"]))
{
    $redirect = "?congreso";
}

if($_REQUEST["logout"] == "true")
{
    session_unset();
    session_destroy();
    echo '<script> window.location = "./login";</script>';
}

if($_SESSION["logged_in"] == "true")
{
    echo '<script> window.location = "./bienvenida-inicio&email='.$email.
    '";</script>';
    die();
}

if(isset($_REQUEST["login"]))
{
    $email = $_REQUEST["email"];
    $password = $_REQUEST["pass"];
    $mensaje_error = "";
    $_SESSION["token"] = $token;
    $opts = [
        "http" => [
            "method" => "GET",
            "header" =>
            "token: ".$_SESSION["token"].
            " \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver.'/public/usuarios/login/usuarios/publicos/?email='.$email.'&pass='.$password, false, $context);
    $usuario = json_decode($response);
    if($usuario != null)
    {
        if($usuario -> response == "success")
        {
            $_SESSION["logged_in"] = "true";
            $_SESSION["usuario"] = $usuario -> data;
            $_SESSION["sesion"] = $usuario -> data -> HASH;
            $email = $usuario -> data -> EMAIL;
            if(isset($_REQUEST['compra-taller']))
            {
                echo '<script> window.location = "./compra-taller/'.$_REQUEST['compra-taller'].
                '";</script>';
            }
            else if(isset($_REQUEST['compra-curso']))
            {
                echo '<script> window.location = "./compra-curso/'.$_REQUEST['compra-curso'].
                '";</script>';
            }
            else if(isset($_REQUEST['congreso']))
            {
                echo '<script> window.location = "./congreso";</script>';
            }
            else
            {
                echo '<script> window.location = "./bienvenida-inicio&email='.$email.
                '";</script>';
            }
        }
        else
        {
            $mensaje_error = $usuario -> message;
        }
    }
    else
    {
        $mensaje_error = "Acceso incorrecto, error no controlado";
    }
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<script src="../../functions/sweetalert2.all.js"></script>

<section class="page-header" style="background-image: url('<?= $ref_rel; ?>assets/images/banner/banner-landing2.jpg');">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-8">
                <div class="title-block">
                    <h1 class="poppins-bold" style="margin-top: 20px;">¡Bienvenido!</h1>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact section start -->
<section class="contact section-padding">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-7 col-xl-7">
                <div class="section-heading center-heading">
                    <h3 class="poppins-bold">Iniciar sesión en Food for Life</h3>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4">
                <form class="contact__form form-row " id="contactForm" method="POST"
                    action="./login<?php echo $redirect ?>">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <input type="text" id="email" name="email" class="form-control" placeholder="Email">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group position-relative">
                                <input type="password" id="pass" name="pass" class="form-control" placeholder="Contraseña">
                                <span id="togglePass" class="position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                    <i class="fa-solid fa-eye"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 d-flex flex-column justify-content-center">
                        <div class="mb-4 d-flex justify-content-center">
                            <button name="login" value="login" class="btn btn-main" type="submit">Iniciar sesión</button>
                        </div>
                        <span class="text-center"><b><a href="./correo-contraseña">Recuperar contraseña</a></b></span>
                        <span class="text-center">¿No tienes una cuenta? <b><a href="./registro<?php echo $redirect ?>">Regístrate</a></b></span>
                    </div>
                </form>
                <?php
                if ($mensaje_error != ""): ?>
                    <script type="text/javascript">
                        Swal.fire(
                        {
                            title: "Atención!",
                            text: "<?php echo $mensaje_error; ?>",
                            icon: "error",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            /* if (result.isConfirmed) {
                                 window.location = "./login";
                            } */
                        });
                    </script>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script>
        document.getElementById("togglePass").addEventListener("click", function ()
        {
            let input = document.getElementById("pass");
            let icon = this.querySelector("i");

            input.type = input.type === "password" ? "text" : "password";

            if(input.type === "password")
            {
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
            else
            {
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        });
    </script>
</section>
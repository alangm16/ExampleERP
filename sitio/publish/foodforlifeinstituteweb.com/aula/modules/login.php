<?php
require "../../../functions/apiserver.php";

// session_start();
require_once "session_init.php";
$token = "8878cbce19174eec416685e1fbb147cb";
$redirect = "";

if(isset($_REQUEST["redirect"]) && $_REQUEST["redirect"] != "")
{
    $redirect = "?redirect=".$_REQUEST["redirect"];
    if(isset($_REQUEST["permalink"]) && $_REQUEST["permalink"] != "")
    {
        $redirect .= "&permalink=".$_REQUEST["permalink"];
    }
}
else
{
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
}

if($_REQUEST["logout"] == "true")
{
    session_unset();
    session_destroy();
    echo '<script> window.location = "./login";</script>';
}

if($_SESSION["logged_in"] == "true")
{
    echo '<script> window.location = "./bienvenida-inicio&email='.$email.'";</script>';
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
            $_SESSION["id_usuario"] = $usuario -> data -> ID_USUARIO;
            $email = $usuario -> data -> EMAIL;

            if(isset($_REQUEST['redirect']) && $_REQUEST['redirect'] != '')
            {
                $destino = $_REQUEST['redirect'];
                if(in_array($destino, ['compra-taller','compra-curso']))
                {
                    $url = '../'.$destino;
                    if(isset($_REQUEST['permalink']) && $_REQUEST['permalink'] != '')
                    {
                        $url .= '?permalink='.$_REQUEST['permalink'];
                    }
                    echo '<script> window.location = "'.$url.'";</script>';
                }
                else
                {
                    echo '<script> window.location = "./bienvenida-inicio&email='.$email.'";</script>';
                }
            }
            else if(isset($_REQUEST['compra-taller']))
            {
                echo '<script> window.location = "../compra-taller/'.$_REQUEST['compra-taller'].'";</script>';
            }
            else if(isset($_REQUEST['compra-curso']))
            {
                echo '<script> window.location = "../compra-curso/'.$_REQUEST['compra-curso'].'";</script>';
            }
            else if(isset($_REQUEST['congreso']))
            {
                echo '<script> window.location = "./congreso";</script>';
            }
            else
            {
                echo '<script> window.location = "./bienvenida-inicio&email='.$email.'";</script>';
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

<div class="login-aula-container">
    <div class="login-aula-floating-shapes">
        <div class="login-aula-shape"></div>
        <div class="login-aula-shape"></div>
        <div class="login-aula-shape"></div>
    </div>
    
    <div class="login-aula-card">
        <div class="login-aula-header">
            <div class="login-aula-logo">
                <i class="fas fa-leaf"></i>
            </div>
            <h1 class="login-aula-title">¡Bienvenido!</h1>
            <p class="login-aula-subtitle">Inicia sesión en Food for Life</p>
        </div>
        
        <div style="padding: 0 40px 40px 40px;">
            <form id="contactForm" method="POST" action="./login<?php echo $redirect ?>">
                <div class="login-aula-form-group">
                    <input type="email" id="email" name="email" class="login-aula-form-control" placeholder="Tu correo electrónico" required>
                </div>
                
                <div class="login-aula-form-group">
                    <div class="login-aula-password-field">
                        <input type="password" id="pass" name="pass" class="login-aula-form-control" placeholder="Tu contraseña" required>
                        <button type="button" class="login-aula-toggle-password" id="togglePass">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <button name="login" value="login" class="login-aula-btn" type="submit">
                    <i class="fas fa-sign-in-alt"></i> Iniciar sesión
                </button>
                
                <div class="login-aula-links">
                    <a href="./correo-contraseña">
                        <i class="fas fa-key"></i> ¿Olvidaste tu contraseña?
                    </a>
                    <a href="./registro<?php echo $redirect ?>">
                        <i class="fas fa-user-plus"></i> Crear nueva cuenta
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($mensaje_error != ""): ?>
    <script type="text/javascript">
        Swal.fire({
            title: "¡Atención!",
            text: "<?php echo $mensaje_error; ?>",
            icon: "error",
            confirmButtonText: "Entendido",
            confirmButtonColor: "#6a7867",
            background: "rgba(255, 255, 255, 0.95)",
            backdrop: "rgba(0, 0, 0, 0.4)",
            customClass: {
                popup: "animated fadeIn"
            }
        });
    </script>
<?php endif; ?>

<script>
document.getElementById("togglePass").addEventListener("click", function() {
    let input = document.getElementById("pass");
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

document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.login-aula-form-control');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
    
    const form = document.getElementById('contactForm');
    form.addEventListener('submit', function(e) {
        const email = document.getElementById('email').value;
        const password = document.getElementById('pass').value;
        
        if (!email || !password) {
            e.preventDefault();
            Swal.fire({
                title: "Campos requeridos",
                text: "Por favor completa todos los campos",
                icon: "warning",
                confirmButtonColor: "#6a7867"
            });
        }
    });
});
</script>

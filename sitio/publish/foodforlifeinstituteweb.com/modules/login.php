<?php
require "../../functions/apiserver.php";

session_start();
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
     echo '<script> window.location = "./index";</script>';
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
                    $url = './'.$destino;
                    if(isset($_REQUEST['permalink']) && $_REQUEST['permalink'] != '')
                    {
                        $url .= '?permalink='.$_REQUEST['permalink'];
                    }
                    echo '<script> window.location = "'.$url.'";</script>';
                }
                else
                {
                    echo '<script> window.location = "./inicio";</script>';
                }
            }
            else if(isset($_REQUEST['compra-taller']))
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
                echo '<script> window.location = "./inicio";</script>';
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

<style>
.login-container {
    min-height: 100vh;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
    padding-top: 80px;
}

.login-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(106,120,103,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(106,120,103,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(106,120,103,0.1)"/><circle cx="10" cy="60" r="0.5" fill="rgba(106,120,103,0.1)"/><circle cx="90" cy="40" r="0.5" fill="rgba(106,120,103,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
    animation: float 20s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(1deg); }
}

.login-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(106, 120, 103, 0.15);
    padding: 40px 0 0 0;
    width: 100%;
    max-width: 450px;
    position: relative;
    z-index: 1;
    animation: slideUp 0.8s ease-out;
    border: 1px solid rgba(106, 120, 103, 0.1);
    overflow: hidden;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-header {
    text-align: center;
    margin: 0 20px 40px 20px;
    background: linear-gradient(135deg, #6a7867 0%, #8a9a87 100%);
    border-radius: 15px;
    padding: 30px 20px;
    box-shadow: 0 10px 25px rgba(106, 120, 103, 0.2);
    position: relative;
    overflow: hidden;
}

.login-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: shimmer 3s ease-in-out infinite;
}

@keyframes shimmer {
    0%, 100% { transform: rotate(0deg); }
    50% { transform: rotate(180deg); }
}

.login-logo {
    width: 90px;
    height: 90px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    animation: pulse 2s infinite;
    position: relative;
    z-index: 1;
    border: 4px solid rgba(255, 255, 255, 0.3);
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.login-logo i {
    font-size: 40px;
    color: #6a7867;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
}

.login-title {
    font-size: 32px;
    font-weight: 800;
    color: white;
    margin-bottom: 12px;
    font-family: 'Poppins', sans-serif;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    position: relative;
    z-index: 1;
    letter-spacing: -0.5px;
}

.login-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 18px;
    font-weight: 500;
    position: relative;
    z-index: 1;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.form-group {
    margin-bottom: 25px;
    position: relative;
}

.form-control {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
}

.form-control:focus {
    outline: none;
    border-color: #6a7867;
    box-shadow: 0 0 0 3px rgba(106, 120, 103, 0.1);
    transform: translateY(-2px);
}

.form-control::placeholder {
    color: #a0aec0;
    font-weight: 400;
}

.password-field {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #a0aec0;
    cursor: pointer;
    padding: 5px;
    border-radius: 50%;
    transition: all 0.3s ease;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.toggle-password:hover {
    background: rgba(106, 120, 103, 0.1);
    color: #6a7867;
}

.login-btn {
    width: 100%;
    padding: 15px;
    background: #6a7867;
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 25px;
    position: relative;
    overflow: hidden;
}

.login-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.login-btn:hover::before {
    left: 100%;
}

.login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(106, 120, 103, 0.3);
}

.login-links {
    text-align: center;
    margin-top: 20px;
}

.login-links a {
    color: #6a7867;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: block;
    margin-bottom: 10px;
    padding: 8px;
    border-radius: 8px;
}

.login-links a:hover {
    background: rgba(106, 120, 103, 0.1);
    transform: translateX(5px);
}

.divider {
    display: flex;
    align-items: center;
    margin: 25px 0;
    color: #a0aec0;
    font-size: 14px;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}

.divider span {
    padding: 0 15px;
}

.social-login {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.social-btn {
    flex: 1;
    padding: 12px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    background: white;
    color: #4a5568;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.social-btn:hover {
    border-color: #6a7867;
    color: #6a7867;
    transform: translateY(-2px);
}

.floating-shapes {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 0;
}

.shape {
    position: absolute;
    background: rgba(106, 120, 103, 0.1);
    border-radius: 50%;
    animation: float-shape 6s ease-in-out infinite;
}

.shape:nth-child(1) {
    width: 80px;
    height: 80px;
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.shape:nth-child(2) {
    width: 120px;
    height: 120px;
    top: 60%;
    right: 10%;
    animation-delay: 2s;
}

.shape:nth-child(3) {
    width: 60px;
    height: 60px;
    bottom: 20%;
    left: 20%;
    animation-delay: 4s;
}

@keyframes float-shape {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-30px) rotate(180deg); }
}

@media (max-width: 768px) {
    .login-card {
        padding: 30px 20px;
        margin: 20px;
    }
    
    .login-title {
        font-size: 24px;
    }
    
    .social-login {
        flex-direction: column;
    }
}
</style>

<div class="login-container">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <i class="fas fa-leaf"></i>
            </div>
            <h1 class="login-title">¡Bienvenido!</h1>
            <p class="login-subtitle">Inicia sesión en Food for Life</p>
        </div>
        
                 <div style="padding: 0 40px 40px 40px;">
             <form id="contactForm" method="POST" action="./login<?php echo $redirect ?>">
                 <div class="form-group">
                     <input type="email" id="email" name="email" class="form-control" placeholder="Tu correo electrónico" required>
                 </div>
                 
                 <div class="form-group">
                     <div class="password-field">
                         <input type="password" id="pass" name="pass" class="form-control" placeholder="Tu contraseña" required>
                         <button type="button" class="toggle-password" id="togglePass">
                             <i class="fa-solid fa-eye"></i>
                         </button>
                     </div>
                 </div>
                 
                 <button name="login" value="login" class="login-btn" type="submit">
                     <i class="fas fa-sign-in-alt"></i> Iniciar sesión
                 </button>
                 
                 <div class="login-links">
                     <a href="https://alumnas.foodforlifeinstitute.com/correo-contrase%C3%B1a">
                         <i class="fas fa-key"></i> ¿Olvidaste tu contraseña?
                     </a>
                     <a href="./editar-usuario?op=registro<?php echo $redirect ?>">
                         <i class="fas fa-user-plus"></i> Crear nueva cuenta
                     </a>
                 </div>
             </form>
         </div>
    </div>
</div>



<script>
    (function () {
    // Guardamos la ref original (si existe)
    const hasjQuery = !!window.jQuery;
    const originalNiceSelect = hasjQuery && $.fn && $.fn.niceSelect ? $.fn.niceSelect : null;
    // Helper: alerta sin select
    window.swalNoSelect = function (opts) {
        return Swal.fire({
        ...opts,
        didOpen: () => {
            //Desactiva temporalmente el plugin para que NO toque el DOM de Swal
            if (hasjQuery && originalNiceSelect) {
            $.fn.niceSelect = function(){ return this; }; // noop temporal
            }
            //Remover estilo que no debe de ir
            document.querySelectorAll('.swal2-container .nice-select').forEach(n => n.remove());
            //Quita cualquier select
            document.querySelectorAll('.swal2-container select').forEach(s => {
            s.style.display = 'none';
            });
            if (typeof opts?.didOpen === 'function') opts.didOpen();
        },
        willClose: () => {
            if (hasjQuery && originalNiceSelect) {
            $.fn.niceSelect = originalNiceSelect;
            }
            if (typeof opts?.willClose === 'function') opts.willClose();
        }
        });
    };
    })();
</script>
<style>
    /* Por si algún estilo residual aparece dentro del modal */
    .swal2-container .nice-select { display: none !important; }
    .swal2-container select { display: none !important; }
</style>
<?php if ($mensaje_error != ""): ?>
    <script>
      swalNoSelect({
        title: "¡Atención!",
        text: "<?= $mensaje_error ?>",
        icon: "error",
        confirmButtonText: "Entendido",
        confirmButtonColor: "#6a7867",
        background: "rgba(255, 255, 255, 0.95)"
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
    const inputs = document.querySelectorAll('.form-control');
    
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
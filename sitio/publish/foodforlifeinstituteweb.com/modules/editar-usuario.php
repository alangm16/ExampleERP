<?php 
require "../../functions/apiserver.php";

session_start();
$token="8878cbce19174eec416685e1fbb147cb";
$permalink = "";
if(isset($_REQUEST["compra-curso"]) && $_REQUEST["compra-curso"] != ""){
  $permalink = "?compra-curso=".$_REQUEST["compra-curso"];
}
else if(isset($_REQUEST["compra-taller"]) && $_REQUEST["compra-taller"] != ""){
  $permalink = "?compra-taller=".$_REQUEST["compra-taller"];
}

$_SESSION["token"] = $token;

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$_SESSION["token"]." \r\n"
    ]
];

$es_registro = (isset($_REQUEST["op"]) && $_REQUEST["op"] === "registro") || isset($_REQUEST["registro"]);

if($es_registro) {
    if($_SESSION["logged_in"] == "true") {
         echo '<script> window.location = "./inicio";</script>';
        die();
    }
    echo "<script>var es_registro = true;</script>";
    $nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : "";
    $apellido = isset($_REQUEST["apellido"]) ? $_REQUEST["apellido"] : "";
    $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : "";
    $fecha_nac = isset($_REQUEST["fecha_nac"]) ? $_REQUEST["fecha_nac"] : "";
    $usuario = isset($_REQUEST["usuario"]) ? $_REQUEST["usuario"] : $_SESSION["usuario"]->USUARIO . " " . $_SESSION["usuario"]->APELLIDO;
    $correo = isset($_REQUEST["email"]) ? $_REQUEST["email"] : "";
}
else {
    if($_SESSION["logged_in"] != "true") {
        echo '<script> window.location = "./inicio";</script>';
        die();
    }
    echo "<script>var es_registro = false;</script>";

    // recupera datos del usuario
    $opts["http"]["method"] = "GET";
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver.'/public/webinars/usuario_by_email_data/?usuario='.$email, false, $context);

    $datos_usu = json_decode($response,false);
    $usuario_id = $datos_usu->ID;

    //var_dump($datos_usu);

    $nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : $datos_usu->NOMBRE;
    $apellido = isset($_REQUEST["apellido"]) ? $_REQUEST["apellido"] : $datos_usu->APELLIDO;
    $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : $datos_usu->TELEFONO;
    $fecha_nac = isset($_REQUEST["fecha_nac"]) ? $_REQUEST["fecha_nac"] : $datos_usu->FECHA_NACIMIENTO;
    /*$usuario = isset($_REQUEST["usuario"]) ? $_REQUEST["usuario"] : $datos_usu->USUARIO;*/
    /*$correo = isset($_REQUEST["email"]) ? $_REQUEST["email"] : $datos_usu->EMAIL;*/
}

$mensaje_error = "";
//--------------------------
//Si se trata de un registro
//--------------------------
if (isset($_REQUEST["registro"])) {
    
    $password = $_REQUEST["pass"];
    $registro_completo = false;
    
    //valida que todos los campos no estén vacíos
    if( trim($nombre) != "" && trim($correo) != "" && trim($telefono) != "" && trim($apellido) != "") {
        
        // valida el email
        $opts["http"]["method"] = "GET";
        $context = stream_context_create($opts);
        $response = file_get_contents($global_apiserver.'/public/webinars/usuario_validar/?email='.$correo, false, $context);

        $resp_email = json_decode($response,false);

        // si email disponible, guarda usuario
        if($resp_email->validacion == false) {
            $post_data = array(
                "NOMBRE" => $nombre,
                "EMAIL" => $correo,
                "TELEFONO" => $telefono,
                "APELLIDOS" => $apellido,
                "FECHA_NACIMIENTO" => $fecha_nac,
                "PASSWORD" => $password
            );

            $opts["http"]["method"] = "POST";
            $opts["http"]["content"] = json_encode($post_data);
            $context = stream_context_create($opts);
            $response = file_get_contents($global_apiserver.'/public/webinars/cliente/', false, $context);

            $resp_webinar_usuario = json_decode($response,false);

            // si guardar usuario ok, guarda usuario publico
            if($resp_webinar_usuario->response == "success") {
                $registro_completo = true;
                // === AUTO-LOGIN TRAS REGISTRO ===
                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_regenerate_id(true);
                }

                $_SESSION["token"] = $token;

                // Se replica lo de login de php para mantener lo que ya se tenia
                $opts_login = [
                    "http" => [
                        "method" => "GET",
                        "header" => "token: ".$_SESSION["token"]." \r\n"
                    ]
                ];
                $ctx_login = stream_context_create($opts_login);
                $resp_login_raw = file_get_contents(
                    $global_apiserver.'/public/usuarios/login/usuarios/publicos/?email=' . urlencode($correo) . '&pass=' . urlencode($password),
                    false,
                    $ctx_login
                );
                $usuario_login = json_decode($resp_login_raw);

                if ($usuario_login && isset($usuario_login->response) && $usuario_login->response === "success") {
                    $_SESSION["logged_in"]  = "true";
                    $_SESSION["usuario"]    = $usuario_login->data;
                    $_SESSION["sesion"]     = $usuario_login->data->HASH ?? null;
                    $_SESSION["id_usuario"] = $usuario_login->data->ID_USUARIO ?? null;
                    $email                  = $usuario_login->data->EMAIL ?? $correo;
                } else {
                    // fallback
                    $_SESSION["logged_in"] = "true";
                    $email = $correo;
                }

                //Construir la URL de redirección post-registro (igual que login.php)
                $post_redirect_url = "./inicio";
                if (isset($_REQUEST['redirect']) && $_REQUEST['redirect'] !== '') {
                    $destino = $_REQUEST['redirect'];
                    if (in_array($destino, ['compra-taller','compra-curso'])) {
                        $post_redirect_url = './' . $destino;
                        if (isset($_REQUEST['permalink']) && $_REQUEST['permalink'] !== '') {
                            $post_redirect_url .= '?permalink=' . $_REQUEST['permalink'];
                        }
                    } else {
                        $post_redirect_url = "./inicio";
                    }
                } else if (isset($_REQUEST['compra-taller'])) {
                    $post_redirect_url = "./compra-taller/" . $_REQUEST['compra-taller'];
                } else if (isset($_REQUEST['compra-curso'])) {
                    $post_redirect_url = "./compra-curso/" . $_REQUEST['compra-curso'];
                } else if (isset($_REQUEST['congreso'])) {
                    $post_redirect_url = "./congreso";
                }

                // Guarda la url en una variable para que la tome el snippet de la vista:
                $redirect_despues_registro = $post_redirect_url;

                /*$post_data = array(
                    "NOMBRE" => $nombre,
                    "APELLIDOS" => $apellido,
                    "TELEFONO" => $telefono,
                    "FECHA_NACIMIENTO" => $fecha_nac,
                    //"USUARIO" => $usuario,
                    "EMAIL" => $correo,
                    "PASSWORD" => $password
                );
    
                $opts["http"]["content"] = json_encode($post_data);
                $context = stream_context_create($opts);
                $response = file_get_contents($global_apiserver.'/public/webinars/post/usuario_publico_webinar/', false, $context);
    
                $resp_usuario_publico = json_decode($response,false);

                //guardar usuario publico ok
                if($resp_usuario_publico->response == "success") {
                    $registro_completo = true;
                }
                else {
                    $mensaje_error = $resp_usuario_publico->message." (error 1)";  
                }*/
            }
            else {
                $mensaje_error = $resp_webinar_usuario->message." (error 0)";  
            }
        }
        else {
            $mensaje_error = "Este email ya fue usado. Por favor, intenta con otro";  
        }
    }
    else {
        $mensaje_error = "Por favor, llena todos los campos";
    }
  
}
//-------------------------
//Si se trata de la edición
//-------------------------
else if (isset($_REQUEST["editar-usuario"])) {
    $edicion_completa = false;
    //valida que todos los campos no estén vacíos
    if(trim($nombre) != "") {
        $put_data = array(
            "ID" => $usuario_id,
            "NOMBRE" => $nombre,
            "USUARIO" => $nombre . " " . $apellido,
            "EMAIL" => $correo,
            "APELLIDO" => $apellido,
            "TELEFONO" => $telefono,
            "FECHA_NACIMIENTO" => $fecha_nac,
            "ACTUALIZADO" => 1
        );

        $opts["http"]["method"] = "PUT";
        $opts["http"]["content"] = json_encode($put_data);
        $context = stream_context_create($opts);
        $response = file_get_contents($global_apiserver.'/public/webinars/modificar/', false, $context);

        $resp_modificacion = json_decode($response,false);

        //modificación ok
        if($resp_modificacion->response == "success") {
            //var_dump($resp_modificacion);
            $edicion_completa = true;
            /*$_SESSION["usuario"]->EMAIL = $_REQUEST["email"];
            $email = $_SESSION["usuario"]->EMAIL;*/
        }
        else {
            $mensaje_error = $resp_modificacion->message;  
        }
    }
    else {
        $mensaje_error = "Por favor, llena todos los campos";
    }
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<script src="../../functions/sweetalert2.all.js"></script>

<style>
.register-container {
    min-height: 100vh;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
}

.register-container::before {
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

.register-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(106, 120, 103, 0.15);
    padding: 40px 0 0 0;
    width: 100%;
    max-width: 500px;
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

.register-header {
    text-align: center;
    margin: 0 20px 40px 20px;
    background: linear-gradient(135deg, #6a7867 0%, #8a9a87 100%);
    border-radius: 15px;
    padding: 30px 20px;
    box-shadow: 0 10px 25px rgba(106, 120, 103, 0.2);
    position: relative;
    overflow: hidden;
}

.register-header::before {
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

.register-logo {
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

.register-logo i {
    font-size: 40px;
    color: #6a7867;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
}

.register-title {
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

.register-subtitle {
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

.register-btn {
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

.register-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.register-btn:hover::before {
    left: 100%;
}

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(106, 120, 103, 0.3);
}

.register-btn:disabled {
    background: #a0aec0;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.register-btn:disabled:hover {
    transform: none;
    box-shadow: none;
}

.register-links {
    text-align: center;
    margin-top: 20px;
}

.register-links a {
    color: #6a7867;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: block;
    margin-bottom: 10px;
    padding: 8px;
    border-radius: 8px;
}

.register-links a:hover {
    background: rgba(106, 120, 103, 0.1);
    transform: translateX(5px);
}

.info-text {
    font-size: 14px;
    color: #6a7867;
    text-align: center;
    margin: 15px 0;
    font-weight: 500;
    font-style: italic;
}

.password-strength {
    font-size: 12px;
    margin-top: 5px;
    padding: 5px 10px;
    border-radius: 6px;
    display: none;
}

.password-strength.weak {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border: 1px solid rgba(220, 53, 69, 0.2);
    display: block;
}

.password-strength.medium {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
    border: 1px solid rgba(255, 193, 7, 0.2);
    display: block;
}

.password-strength.strong {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border: 1px solid rgba(40, 167, 69, 0.2);
    display: block;
}

.password-match {
    font-size: 12px;
    margin-top: 5px;
    padding: 5px 10px;
    border-radius: 6px;
    display: none;
}

.password-match.match {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border: 1px solid rgba(40, 167, 69, 0.2);
    display: block;
}

.password-match.no-match {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border: 1px solid rgba(220, 53, 69, 0.2);
    display: block;
}

.form-control.error {
    border-color: #dc3545;
    box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
}

.form-control.success {
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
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
    .register-card {
        padding: 30px 20px;
        margin: 20px;
    }
    
    .register-title {
        font-size: 24px;
    }
}
</style>

<div class="register-container">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    
    <div class="register-card">
        <div class="register-header">
            <div class="register-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1 class="register-title">
                <?php if ($es_registro): ?>
                    ¡Únete a Food for Life!
                <?php else: ?>
                    Editar Perfil
                <?php endif ?>
            </h1>
            <p class="register-subtitle">
                <?php if ($es_registro): ?>
                    Crea tu cuenta y comienza tu viaje
                <?php else: ?>
                    Actualiza tu información personal
                <?php endif ?>
            </p>
        </div>
        
        <div style="padding: 0 40px 40px 40px;">
            <form class="contact__form form-row" id="contactForm" method="POST"
                <?php if(!$es_registro) echo 'action="./editar-usuario'.$permalink.'"'; ?>>
                
                <div class="form-group">
                    <input type="text" id="nombre" name="nombre" class="form-control" value="<?=$nombre?>" placeholder="Nombre" required>
                </div>
                
                <div class="form-group">
                    <input type="text" id="apellido" name="apellido" class="form-control" value="<?=$apellido?>" placeholder="Apellido" required>
                </div>
                
                <div class="info-text">
                    <i class="fas fa-info-circle"></i> Este nombre aparecerá en tus diplomas
                </div>
                
                <div class="form-group">
                    <input type="tel" id="telefono" name="telefono" class="form-control" value="<?=$telefono?>" placeholder="Teléfono" required>
                </div>
                
                <div class="form-group">
                    <input type="date" id="fecha_nac" name="fecha_nac" class="form-control" value="<?=$fecha_nac?>" placeholder="Fecha de nacimiento">
                </div>
                
                <?php if ($es_registro): ?>
                    <div class="form-group">
                        <input type="email" id="email" name="email" class="form-control" value="<?=$correo?>" placeholder="Email" required>
                    </div>
                    
                                         <div class="form-group">
                         <div class="password-field">
                             <input type="password" id="pass" name="pass" class="form-control" placeholder="Contraseña" required>
                             <button type="button" class="toggle-password" id="togglePass">
                                 <i class="fa-solid fa-eye"></i>
                             </button>
                         </div>
                         <div class="password-strength" id="passwordStrength"></div>
                     </div>
                     
                     <div class="form-group">
                         <div class="password-field">
                             <input type="password" id="repeat-pass" name="repeat-pass" class="form-control" placeholder="Confirmar contraseña" required>
                             <button type="button" class="toggle-password" id="toggleRepeatPass">
                                 <i class="fa-solid fa-eye"></i>
                             </button>
                         </div>
                         <div class="password-match" id="passwordMatch"></div>
                     </div>
                <?php endif ?>
                
                                 <button name="<?php echo $es_registro ? 'registro' : 'editar-usuario'; ?>" value="<?php echo $es_registro ? 'registro' : 'editar-usuario'; ?>" class="register-btn" type="submit" id="submitBtn">
                     <i class="fas <?php echo $es_registro ? 'fa-user-plus' : 'fa-save'; ?>"></i>
                     <?php echo $es_registro ? 'Crear cuenta' : 'Guardar cambios'; ?>
                 </button>
                
                <div class="register-links">
                    <?php if ($es_registro): ?>
                        <a href="./login<?php echo $permalink ?>">
                            <i class="fas fa-sign-in-alt"></i> ¿Ya tienes una cuenta? Inicia sesión
                        </a>
                    <?php else: ?>
                        <a href="./inicio">
                            <i class="fas fa-home"></i> Volver al inicio
                        </a>
                    <?php endif ?>
                </div>
            </form>
        </div>
    </div>
</div>


<!--Este escript es para tapar el problema de un select en los mensajes a lo hora de crear un usuario-->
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

<?php if ($es_registro): ?>
  <?php if($registro_completo): ?>
    <script>
      swalNoSelect({
        title: "¡Excelente!",
        text: "Se ha registrado tu usuario.",
        icon: "success",
        confirmButtonText: "Continuar",
        confirmButtonColor: "#6a7867",
        background: "rgba(255, 255, 255, 0.95)",
        backdrop: "rgba(0, 0, 0, 0.4)"
      }).then(() => {
        window.location = "<?= isset($redirect_despues_registro) ? $redirect_despues_registro : './inicio' ?>";
      });
    </script>
  <?php elseif($mensaje_error != ""): ?>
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
<?php else: ?>
  <?php if($edicion_completa): ?>
    <script>
      swalNoSelect({
        title: "¡Excelente!",
        text: "Los cambios han sido guardados",
        icon: "success",
        confirmButtonText: "Continuar",
        confirmButtonColor: "#6a7867",
        background: "rgba(255, 255, 255, 0.95)",
        backdrop: "rgba(0, 0, 0, 0.4)"
      }).then(() => { window.location = "./inicio"; });
    </script>
  <?php elseif($mensaje_error != ""): ?>
    <script>
      swalNoSelect({
        title: "¡Atención!",
        text: "<?= $mensaje_error ?>",
        icon: "error",
        confirmButtonText: "Entendido",
        confirmButtonColor: "#6a7867",
        background: "rgba(255, 255, 255, 0.95)",
        backdrop: "rgba(0, 0, 0, 0.4)"
      });
    </script>
  <?php endif; ?>
<?php endif; ?>

<script>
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
    
    // Toggle password visibility
    const togglePass = document.getElementById('togglePass');
    const toggleRepeatPass = document.getElementById('toggleRepeatPass');
    
    if (togglePass) {
        togglePass.addEventListener('click', function() {
            let input = document.getElementById('pass');
            let icon = this.querySelector('i');
            
            input.type = input.type === 'password' ? 'text' : 'password';
            
            if(input.type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }
    
    if (toggleRepeatPass) {
        toggleRepeatPass.addEventListener('click', function() {
            let input = document.getElementById('repeat-pass');
            let icon = this.querySelector('i');
            
            input.type = input.type === 'password' ? 'text' : 'password';
            
            if(input.type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }
    
    // Password validation functions
    function checkPasswordStrength(password) {
        let strength = 0;
        let feedback = [];
        
        if (password.length >= 8) strength++;
        else feedback.push('Mínimo 8 caracteres');
        
        if (/[a-z]/.test(password)) strength++;
        else feedback.push('Al menos una minúscula');
        
        if (/[A-Z]/.test(password)) strength++;
        else feedback.push('Al menos una mayúscula');
        
        if (/[0-9]/.test(password)) strength++;
        else feedback.push('Al menos un número');
        
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        else feedback.push('Al menos un carácter especial');
        
        return { strength, feedback };
    }
    
    function updatePasswordStrength(password) {
        const strengthDiv = document.getElementById('passwordStrength');
        if (!strengthDiv) return;
        
        if (password.length === 0) {
            strengthDiv.className = 'password-strength';
            strengthDiv.textContent = '';
            return;
        }
        
        const { strength, feedback } = checkPasswordStrength(password);
        let strengthText = '';
        let strengthClass = '';
        
        if (strength <= 2) {
            strengthClass = 'weak';
            strengthText = 'Contraseña débil: ' + feedback.slice(0, 2).join(', ');
        } else if (strength <= 3) {
            strengthClass = 'medium';
            strengthText = 'Contraseña media: ' + feedback.slice(0, 1).join(', ');
        } else {
            strengthClass = 'strong';
            strengthText = '¡Contraseña fuerte!';
        }
        
        strengthDiv.className = `password-strength ${strengthClass}`;
        strengthDiv.textContent = strengthText;
    }
    
    function checkPasswordMatch() {
        const password = document.getElementById('pass');
        const repeatPassword = document.getElementById('repeat-pass');
        const matchDiv = document.getElementById('passwordMatch');
        
        if (!password || !repeatPassword || !matchDiv) return;
        
        if (repeatPassword.value.length === 0) {
            matchDiv.className = 'password-match';
            matchDiv.textContent = '';
            repeatPassword.classList.remove('error', 'success');
            return;
        }
        
        if (password.value === repeatPassword.value) {
            matchDiv.className = 'password-match match';
            matchDiv.textContent = '✓ Las contraseñas coinciden';
            repeatPassword.classList.remove('error');
            repeatPassword.classList.add('success');
        } else {
            matchDiv.className = 'password-match no-match';
            matchDiv.textContent = '✗ Las contraseñas no coinciden';
            repeatPassword.classList.remove('success');
            repeatPassword.classList.add('error');
        }
    }
    
    // Add event listeners for password validation
    const passwordInput = document.getElementById('pass');
    const repeatPasswordInput = document.getElementById('repeat-pass');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            updatePasswordStrength(this.value);
            checkPasswordMatch();
        });
    }
    
    if (repeatPasswordInput) {
        repeatPasswordInput.addEventListener('input', function() {
            checkPasswordMatch();
        });
    }
    
    // Form validation
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        // Check required fields
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('error');
            } else {
                field.classList.remove('error');
            }
        });
        
        // Check password match if in registration mode
        if (passwordInput && repeatPasswordInput) {
            if (passwordInput.value !== repeatPasswordInput.value) {
                isValid = false;
                Swal.fire({
                    title: "Error de contraseñas",
                    text: "Las contraseñas no coinciden",
                    icon: "error",
                    confirmButtonColor: "#6a7867"
                });
                e.preventDefault();
                return;
            }
            
            // Check password strength
            const { strength } = checkPasswordStrength(passwordInput.value);
            if (strength < 3) {
                isValid = false;
                Swal.fire({
                    title: "Contraseña débil",
                    text: "Por favor, crea una contraseña más segura",
                    icon: "warning",
                    confirmButtonColor: "#6a7867"
                });
                e.preventDefault();
                return;
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                title: "Campos requeridos",
                text: "Por favor completa todos los campos obligatorios",
                icon: "warning",
                confirmButtonColor: "#6a7867"
            });
        }
    });
    
    // Real-time button state update
    function updateButtonState() {
        if (!submitBtn || !passwordInput || !repeatPasswordInput) return;
        
        const password = passwordInput.value;
        const repeatPassword = repeatPasswordInput.value;
        const { strength } = checkPasswordStrength(password);
        
        if (password && repeatPassword && password === repeatPassword && strength >= 3) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
        } else {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.6';
        }
    }
    
    // Add event listeners for real-time validation
    if (passwordInput) {
        passwordInput.addEventListener('input', updateButtonState);
    }
    if (repeatPasswordInput) {
        repeatPasswordInput.addEventListener('input', updateButtonState);
    }
});
</script>
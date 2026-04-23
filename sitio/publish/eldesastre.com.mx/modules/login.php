<?php 
require "../../functions/apiserver.php";
session_start(); // Inicia la sesión al comienzo del script
$token="8356ef18e071d8d1ab1eee83bfbb8f321d1";


if (isset($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
    echo '<script> window.location = "./login";</script>';
    exit();
}

if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true")
{
    echo '<script> window.location = "./inicio";</script>';
    exit();
}

if (isset($_REQUEST["login"])) 
{
    if (isset($_POST['recordar_usuario'])) 
    {
		// Configura el tiempo de expiración de la cookie (por ejemplo, 30 días)
		$tiempo_expiracion = time() + (30 * 24 * 60 * 60);
		// Crea una cookie para recordar el nombre de usuario
		setcookie('nombre_usuario', $_POST['email'], $tiempo_expiracion, "/");
		setcookie('contraseña_usuario', $_POST['password'], $tiempo_expiracion, "/");
	}
	else 
    {
		// Elimina las cookies estableciendo un tiempo de expiración pasado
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
    $response = file_get_contents($global_apiserver.'/public/usuarios/login/usuarios/publicos/?email='.$email.'&pass='.$password, false, $context);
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
            // Redirigir utilizando header()
           echo '<script> window.location = "./perfil_cliente";</script>';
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

    <main>

        <?php 
        if($mensaje_error != ""): ?>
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
  
        <section class="slide animation__style10 bg-image--8 fullscreen align__center--left" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][0]; ?>); background-position-y: -50px;" >
        <!-- <div class="container"> -->
            <div class="row">
                <div class="col-lg-6 offset-lg-3" style="display: flex; flex-direction: row; width:100%;">
                    <div class="bg" style="padding: 40px;">
                        <form>
                            <div style="margin-bottom: 20px;">
                                <h4>Login</h4>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <label for="username">Correo electrónico <span class="text-danger"> *</span></label>
                                <?php
                                    if (isset($_COOKIE['email'])) 
                                    {
                                        $nombre_usuario = $_COOKIE['email'];					
                                ?>										
                                <input type="text" id="input-email" name="email" class="form-control" value="<?php echo $nombre_usuario; ?>">
                                <?php
                                    }
                                    else
                                    {
                                ?>
                                    <input type="text" id="input-email" name="email" class="form-control" autocomplete="off" />
                                <?php					
                                    }
                                ?>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <label for="password">Contraseña  <span class="text-danger"> *</span></label>
                                <input type="password" id="pass" name="pass" class="form-control" placeholder="">
                            </div>
                            <div class="d-flex align-items-center justify-content-between" style="margin-bottom: 20px;">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="mr-2" id="remember" name="remember">
                                    <label for="remember" class="mt-2 text-muted">Recordar usuario</label>
                                </div>
                                <!-- <a href="#" class="lost-password">¿Olvidaste tu contraseña?</a> -->
                            </div>
                            <button type="submit" style="cursor: pointer;" class="c-btn rounded-pill mt-2 text-center" name="login" value="login">CONTINUAR</button>
                        </form>
                        <div class="d-flex flex-column align-items-center">
                            <p class="mt-3 text-center">¿Aún no tienes una cuenta?</p>
                            <a class="btn custom-btn w-20 rounded-pill mt-2 text-center" href="<?php echo $ref_rel; ?>registro">REGÍSTRATE</a>
                            
                        </div>
                    </div>
                </div>
            </div>
        <!-- </div> -->
        </section>

    </main>

<style>

.login-section {
    margin-top: 10vh;
    padding: 30px 0;
}

.bg{
    display:flex;
    width: 100%;
    flex-direction: column;
    background-color: #fff;
    border-radius: 5px;
}
.row{
    display: flex;
    width: 100%;
    padding: 5px;
    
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

.c-btn{
    background-color: #007bff;
    width: 30%;
    color: #fff;
}
.c-btn:hover{
    background-color: #083abf;
    color: #fff;
}
.btn ,
.c-btn{
    padding: 10px 20px;
    border-radius: 5px;
    text-align: center;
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
    height: 50vh; /* Altura de la sección al 50% de la altura de la ventana */
    overflow: hidden; /* Oculta el desbordamiento */
}

.single-slider {
    position: relative;
    width: 100%;
    height: 100%; /* Ocupa todo el espacio del contenedor padre */
    background-size: cover; /* La imagen de fondo cubre todo el contenedor */
    background-position: center; /* Centra la imagen de fondo */
}

.hero-text {
    z-index: 2; /* Asegura que el texto esté por encima de la imagen de fondo */
}

.slider-img-wrapper {
    z-index: 2; /* Asegura que la imagen esté por encima de la imagen de fondo */
    height: auto; /* Mantén la altura automática */
    width: 100%;
    overflow: hidden; /* Oculta el desbordamiento */
}

.slider-img-wrapper img {
    width: 100%;
    height: auto;
    display: block;
}

.custom-btn {
    background-color: #ffffff; /* Blanco */
    border: 1px solid #007bff; /* Azul */
    color: #007bff; /* Azul */
    padding: 10px 20px;
    border-radius: 25px;
}

.custom-btn:hover {
    background-color: #f2f2f2; /* Gris claro */
    border-color: #007bff; /* Azul */
    color: #007bff; /* Azul */
}

@media screen and (max-width:700px){
    
.c-btn{
    width: 50%;
}
}
</style>
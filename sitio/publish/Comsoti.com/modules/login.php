<?php
require "../../functions/apiserver.php";
session_start(); // Inicia la sesión al comienzo del script
$token="5a04e4a8893ad0d82834a3561074f6f3959";


if (isset($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
    echo '<script> window.location = "./inicio";</script>';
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
        <!-- breadcrumb-area-start -->
        <div class="breadcrumb-area pt-60 pb-70" style="background-image:url(assets/img/bg/04.jpg)">
            <div class="container">
                <div class="js-slick-carousel u-slick">
                    <div class="js-slide">
                        <div class="col-xl-12">
                            <div class="breadcrumb-wrapper pt-5" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200" style="height: 180px; width:450px;">
                                <div class="breadcrumb-text">
                                    <h2 style="font-size: 3rem;">Login</h2>
                                </div>
                                <ul class="breadcrumb-menu mb-2" data-scs-animation-in="fadeInUp" data-scs-animation-delay="500">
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

        <section class="login-section pt-120 pb-120">
        <!-- <div class="container"> -->
            <div class="row" id="vue-content">
                <div class="col-lg-6 offset-lg-3">
                    <div class="bg-white" style="padding: 40px;">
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
                                <a href="#" class="lost-password">¿Olvidaste tu contraseña?</a>
                                <a href="#" class="sol-usuario" data-toggle="modal" data-target="#modal-solicitar-usuario">Solicitar usuario</a>
                            </div>
                            <button type="submit" style="cursor: pointer;" class="c-btn border-0 w-20 rounded-pill" name="login" value="login">CONTINUAR</button>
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

        <!-- MODAL SOLICITUD USUARIO  -->
        <div class="modal fade" id="modal-solicitar-usuario" tabindex="-1" role="dialog" data-backdrop="static" aria-labelledby="ModalSolicitarUsuario" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content" id="app-solicitar-user">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white" id="modal-titulo">
                            <i class="fa-solid fa-user-plus mr-2 text-white"></i> Solicitud de usuario
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="modal-body md-body-form p-4">
                        <!-- Formulario de solicitud -->
                        <div class="container-fluid" v-cloak>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body table-responsive">

                                <form action="#" class="dropzone" id="dropzoneUser">
                                    <div class="form-group">
                                        <label for="nombre" class="font-weight-bold">Nombre completo</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-user"></i>
                                            </span>
                                            </div>
                                            <input type="text" class="form-control" id="nombre" v-model="user.NOMBRE" required placeholder="Ingrese su nombre completo" >
                                        </div>
                                    </div>

                                    <!-- Razón social -->
                                    <div class="form-group">
                                        <label for="razon-s" class="font-weight-bold">Razón social</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-building"></i>
                                            </span>
                                            </div>
                                            <input type="text" class="form-control" id="razon-s" v-model="user.RAZON_SOCIAL" required placeholder="Ingrese la razón social">
                                        </div>
                                    </div>

                                    <!-- Dirección -->
                                    <div class="form-group">
                                        <label for="direccion" class="font-weight-bold">Dirección</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-location-dot"></i>
                                            </span>
                                            </div>
                                            <input type="text" class="form-control" id="direccion" v-model="user.DIRECCION" required placeholder="Ingrese la dirección">
                                        </div>
                                    </div>

                                    <!-- Correo electrónico -->
                                    <div class="form-group">
                                        <label for="email" class="font-weight-bold">Correo electrónico</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-envelope"></i>
                                            </span>
                                            </div>
                                            <input type="email" class="form-control" id="email" v-model="user.EMAIL" required placeholder="Ingrese su correo electrónico">
                                        </div>
                                    </div>

                                    <!-- Teléfono -->
                                    <div class="form-group">
                                        <label for="telefono" class="font-weight-bold">Teléfono</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-phone"></i>
                                            </span>
                                            </div>
                                            <input type="number" class="form-control" id="telefono" v-model="user.TELEFONO_1" required placeholder="Ingrese su número telefónico">
                                        </div>
                                    </div>

                                    <!-- RFC -->
                                    <div class="form-group">
                                        <label for="rfc" class="font-weight-bold">RFC</label>
                                        <input type="text" class="form-control" id="rfc" v-model="user.RFC" required placeholder="Ingrese su RFC">
                                    </div>

                                    <!-- Permiso de COFEPRIS -->
                                    <div class="form-group mb-0">
                                        <label for="dropzoneUser" class="font-weight-bold pt-2">Permiso de COFEPRIS</label>
                                        <p class="small text-muted mb-2">
                                            Arrastre el archivo aquí o haga clic para seleccionarlo.
                                        </p>
                                    </div>
                                </form>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light font-weight-bold" data-dismiss="modal" >
                            <i class="fa-solid fa-xmark mr-2"></i> Cerrar
                        </button>
                        <button type="button" v-on:click="solicitar_acceso_usuario()" class="btn btn-primary font-weight-bold" >
                            <i class="fa-solid fa-paper-plane mr-2"></i> Solicitar acceso
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- FIN MODAL SOLICITUD USUARIO  -->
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

.lost-password, .sol-usuario {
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

</style>
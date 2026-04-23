<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Montserrat', sans-serif;
        background-color: #363636;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Contenedor principal */
    .wrapp {
        width: 100%;
        max-width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
        min-height: 100vh;
        gap: 0;
    }

    .wrapp-login {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 25px !important;
    }

    .wrapp-login .form {
        width: 100% !important;
        max-width: 600px !important;
        height: auto !important;
    }

    /* Contenedor del formulario */
    form {
        width: 100%;
        max-width: 600px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 0;
    }

    .form-login {
        background: #404040;
        border-radius: 20px;
        padding: 40px 50px;
        width: 100%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        border: 2px solid rgba(241, 146, 141, 0.3);
        margin-top: 0;
        min-height: 580px;
    }

    /* Logo de texto Blogui */
    .logo-blogui-text {
        text-align: center;
        margin-bottom: 20px;
    }
    .logo-blogui-text a {
        text-decoration: none; 
        color: inherit;       
        display: inline-block; 
    }

    .logo-blogui-text h1 {
        font-size: 38px;
        font-weight: 700;
        color: #ffffff;
        font-family: 'Roboto', sans-serif;
        margin: 0;
        line-height: 1;
    }

    .logo-blogui-text h1 .dot {
        color: #f1928d;
        font-size: 42px;
    }

    /* Ocultar elementos antiguos */
    .banner {
        display: none !important;
    }

    .form-registro .banner-blogui,
    .form-login .banner-blogui {
        display: none !important;
    }

    /* Header del formulario */
    .header-form {
        text-align: center;
        margin-bottom: 30px;
        padding: 0 !important;
    }

    .header-form h2 {
        color: #ffffff;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 8px;
        font-family: 'Roboto', sans-serif;
    }

    .header-form p {
        color: #b8b8b8;
        font-size: 16px;
        font-family: 'Montserrat', sans-serif;
    }

    /* Estilos SweetAlert2 */
    .swal2-custom-popup {
        background-color: #F1928D !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        color: white !important;
    }

    .swal2-custom-title {
        font-size: 16px !important;
        color: #ffffff !important;
        text-align: left;
        font-weight: bold;
    }

    .swal2-custom-text {
        font-size: 14px;
        color: #ffffff !important;
    }

    [v-cloak] {
        display: none !important;
    }

    /* Inputs generales */
    .input-form {
        margin-bottom: 8px;
        width: 100%;
    }

    .input-txt {
        width: 100%;
        padding: 14px 18px;
        background-color: #5a5a5a;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-size: 15px;
        font-family: 'Montserrat', sans-serif;
        transition: all 0.3s ease;
    }

    .form-login .input-txt {
        height: auto !important;
    }

    .input-txt:focus {
        outline: none;
        background-color: #656565;
        box-shadow: 0 0 0 2px rgba(241, 146, 141, 0.5);
    }

    .input-txt::placeholder {
        color: #b8b8b8;
    }

    /* Override errores */
    .form-login .error-msg {
        position: static !important;
        display: block !important;
        width: 100% !important;
        font-size: 12px;
        color: #f1928d;
        margin-top: 4px;
        margin-left: 4px;
    }

    /* Password form con toggle */
    .form-login .password-form {
        position: relative;
        margin-bottom: 15px;
        width: 100%;
        display: flex;
        flex-direction: column;
    }

    .form-login .password-form .input-txt {
        padding-right: 45px;
    }

    .form-login .password-form .toggle-password {
        position: absolute;
        right: 15px;
        top: 14px;
        cursor: pointer;
        z-index: 10;
    }

    .form-login .password-form .toggle-password svg {
        width: 20px;
        height: 20px;
        fill: #b8b8b8 !important;
    }

    .form-login .password-form .toggle-password svg path {
        fill: #b8b8b8 !important;
    }

    .form-login .password-form .toggle-password:hover svg,
    .form-login .password-form .toggle-password:hover svg path {
        fill: #ffffff !important;
    }

    /* Checkbox recordar sesión */
    .checkbox-login {
        margin-bottom: 15px;
    }

    .checkbox-login label {
        display: flex;
        align-items: center;
        color: #ffffff;
        font-size: 14px;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
    }

    .checkbox-login input[type="checkbox"] {
        margin-right: 10px;
        width: 18px;
        height: 18px;
        accent-color: #f1928d;
    }

    /* Botones */
    .login-button {
        width: 100%;
        padding: 14px;
        background-color: #f1928d;
        color: #ffffff !important;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Montserrat', sans-serif;
        margin-bottom: 15px;
        margin-top: 5px;
        display: flex;
        justify-content: center;
        align-items: center;
        -webkit-text-fill-color: #ffffff !important;
    }

    .login-button:hover {
        background-color: #e67b76;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(241, 146, 141, 0.4);
    }

    .google-button {
        width: 100%;
        padding: 12px;
        background-color: transparent;
        color: white !important;
        border: 2px solid #5a5a5a;
        border-radius: 8px;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-family: 'Montserrat', sans-serif;
        margin-bottom: 15px;
        -webkit-text-fill-color: #ffffff !important;
    }

    .google-button:hover {
        border-color: #f1928d;
        background-color: rgba(241, 146, 141, 0.1);
    }

    /* Links */
    .form_link {
        text-align: center;
        color: white !important;
        font-size: 14px;
        margin-top: 10px;
        font-family: 'Montserrat', sans-serif;
    }

    .form_link a {
        color: #f1928d;
        text-decoration: none;
        font-weight: 600;
        font-size: inherit;
    }

    .form_link a:hover {
        text-decoration: underline;
    }

    .highlight_anchor {
        font-weight: bold !important;
    }

    input:-webkit-autofill {
        -webkit-box-shadow: 0 0 0 30px #5a5a5a inset !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    /* Remover estilos antiguos */
    .border-bottom {
        border-bottom: none !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-login {
            padding: 30px 25px;
        }

        .header-form h2 {
            font-size: 28px;
        }
    }

    @media (max-width: 576px) {
        .form-login {
            padding: 25px 20px;
        }

        .logo-blogui-text h1 {
            font-size: 32px;
        }
    }

    /* Modal del cdigo */
    .modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #404040;
        border-radius: 16px;
        padding: 30px 40px;
        z-index: 1000;
        border: 2px solid rgba(241, 146, 141, 0.3);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        min-width: 350px;
        max-width: 400px;
    }

    .modal .header-form {
        margin-bottom: 20px;
    }

    .modal .header-form h3 {
        color: #ffffff;
        font-size: 22px;
        font-weight: 700;
        font-family: 'Roboto', sans-serif;
        margin-bottom: 8px;
    }

    .modal .header-form p {
        color: #b8b8b8;
        font-size: 14px;
    }

    .modal .close-modal {
        position: absolute;
        right: 15px;
        top: 15px;
        cursor: pointer;
    }

    .modal .close-modal svg path {
        stroke: #b8b8b8;
    }

    .modal .close-modal:hover svg path {
        stroke: #ffffff;
    }

    /* Overlay detrás del modal */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 999;
    }
</style>


<?php
// Usar la configuración de rutas
$project_root = dirname(__DIR__);
require_once $project_root . "/includes/config.php";
require_once BLOGUI_INCLUDES . "/session-manager.php";

if (!empty($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
    echo BloguiSessionManager::logout();
    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
    exit();
}

$to = $ref_rel . 'inicio';

if (empty($_SESSION['referer_page']) && (!empty($_SERVER["HTTP_REFERER"]) && strpos($_SERVER["HTTP_REFERER"], $_SERVER['HTTP_HOST']) !== false)) {
    $urlComponents = parse_url($_SERVER["HTTP_REFERER"]);
    $pathArray = explode('/', $urlComponents['path']);
    if (!in_array('login', $pathArray)) {
        $_SESSION['referer_page'] = $_SERVER["HTTP_REFERER"];
    }
}
if (empty($_SESSION['referer_page'])) {
    // $to = $ref_rel.'inicio';
} else {
    $to = $_SESSION['referer_page'];
}

// poder ir a la pantalla anterior desde js
echo '<script type="text/javascript"> globalThis.page_to = "' . $to . '"</script>';

if (BloguiSessionManager::isAuthenticated()) {
    echo '<script type="text/javascript">window.location.replace("' . $to . '");</script>';
    unset($_SESSION['referer_page']);
}

$context = stream_context_create($opts_post);
if (@$_POST and sizeof($_POST) > 0 and $_POST['email'] !== '') {
    // Verificar si es login de Google
    if (!empty($_POST["googleLogin"]) && $_POST["googleLogin"] == "1") {
        // Login de Google - usar datos ya validados
        $googleUserData = json_decode($_POST['googleUserData'], true);

        if ($googleUserData) {
            $to = empty($_SESSION['referer_page']) ? './inicio' : $_SESSION['referer_page'];

            // Usar el gestor de sesiones para establecer datos
            echo BloguiSessionManager::setUserSession((object) $googleUserData);
            echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><script>
                    // Usar replaceToCategories para verificar categorías
                    if (typeof replaceToCategories === 'function') {
                        replaceToCategories({user: " . json_encode($googleUserData) . ", to: " . json_encode($to) . "});
                    } else {
                        window.location.href = " . json_encode($to) . ";
                    }
                  </script></head><body></body></html>";
            exit;
        }
    }

    // Login normal existente
    if (!empty($_POST["passwordToken"])) {
        $url = "/public/blogui/login_password_token";
        $data = [
            'email' => $_POST['email'],
            'token' => $_POST["passwordToken"],
        ];
        $headers = isset($opts_post['http']['header']) ? $opts_post['http']['header'] : '';
        if (stripos($headers, 'Content-Type') === false) {
            $headers .= "Content-type: application/x-www-form-urlencoded\r\n";
        }

        $options = [
            'http' => [
                'header' => $headers,
                'method' => 'POST',
                'content' => http_build_query($data),
            ],
        ];
        $context = stream_context_create($options);

        // Realizar la petición y obtener la respuesta
        $resUser = file_get_contents($global_apiserver . $url, false, $context);
        if ($resUser === false) {
            $resUser = json_encode(["response" => "error"]);
        }
    } else {
        $url = "/public/blogui/login/usuarios/blogui/?";
        $params = array(
            'email' => $_POST['email'],
            'pass' => $_POST['password']
        );
        $resUser = file_get_contents($global_apiserver . $url . http_build_query($params), false, $context);
        if ($resUser === false) {
            $resUser = json_encode(["response" => "error", "message" => "Error al conectar con el servidor"]);
        }
    }

    $user = json_decode($resUser);

    // Validar que la respuesta sea válida
    if (!$user || !isset($user->response)) {
        echo '<script>
        Swal.fire({
            title: "<strong>Error de acceso</strong>",
            html: "<p>Error al procesar la respuesta del servidor. Por favor, intenta nuevamente.</p>",
            icon: "error",
            showConfirmButton: false,
            toast: true,
            position: "top-right",
            timer: 4000,
            customClass: {
                popup: "swal2-custom-popup",
                title: "swal2-custom-title",
                htmlContainer: "swal2-custom-text",
                confirmButton: "swal2-custom-button",
            },
            background: "#F1928D",
            color: "#ffffff"
        });
        </script>';
    }
    // Manejar errores de login
    else if ($user->response === 'error') {
        $errorMessage = isset($user->message) ? $user->message : 'Error al iniciar sesión';
        echo '<script>
        Swal.fire({
            title: "<strong>Error de acceso</strong>",
            html: "<p>' . addslashes($errorMessage) . '</p>",
            icon: "error",
            showConfirmButton: false,
            toast: true,
            position: "top-right",
            timer: 4000,
            customClass: {
                popup: "swal2-custom-popup",
                title: "swal2-custom-title",
                htmlContainer: "swal2-custom-text",
                confirmButton: "swal2-custom-button",
            },
            background: "#F1928D",
            color: "#ffffff"
        });
        </script>';
        // No hacer exit aquí, continuar para mostrar el formulario de login
    }

    if ($user && isset($user->response) && $user->response === 'success') {
        $to = empty($_SESSION['referer_page']) ? './inicio' : $_SESSION['referer_page'];

        // Obtener datos completos del usuario desde el API
        $userCompleteData = $user->data;

        // Si solo tenemos datos básicos, obtener datos completos
        if (empty($user->data->BIOGRAFIA) && empty($user->data->INSIGNIA) && empty($user->data->LINK_EXTERNO)) {
            $url = "/public/blogui/usuario/?EMAIL=" . urlencode($user->data->EMAIL);

            // CREAR contexto específico para petición GET
            $getContext = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => "token: " . $token . "\r\n"
                ]
            ]);

            $resUserComplete = file_get_contents($global_apiserver . $url, false, $getContext);

            // VALIDAR que la llamada fue exitosa
            if ($resUserComplete === false) {
                // Si falla la API, usar solo los datos básicos
                error_log("BlogUI: Error obteniendo datos completos del usuario: " . $user->data->EMAIL);
                $userCompleteData = $user->data;
            } else {
                $userComplete = json_decode($resUserComplete);

                if ($userComplete && $userComplete->response === 'success' && $userComplete->data) {
                    // Combinar datos básicos con datos completos
                    $userCompleteData = (object) array_merge((array) $user->data, (array) $userComplete->data);
                } else {
                    // Si falla el JSON o la respuesta, usar solo los datos básicos
                    error_log("BlogUI: Error decodificando respuesta de usuario: " . $resUserComplete);
                    $userCompleteData = $user->data;
                }
            }
        }

        if (!empty($_POST['sessionPersist'])) {
            // Usar el gestor de sesiones para establecer datos
            echo BloguiSessionManager::setUserSession($userCompleteData);
            echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><script>
                    // Usar replaceToCategories para verificar categorías
                    if (typeof replaceToCategories === 'function') {
                        replaceToCategories({user: " . json_encode($userCompleteData) . ", to: " . json_encode($to) . "});
                    } else {
                        window.location.href = " . json_encode($to) . ";
                    }
                  </script></head><body></body></html>";
        } else {
            // Usar el gestor de sesiones para establecer datos
            echo BloguiSessionManager::setUserSession($userCompleteData);
            echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><script>
                    // Usar replaceToCategories para verificar categorías
                    if (typeof replaceToCategories === 'function') {
                        replaceToCategories({user: " . json_encode($userCompleteData) . ", to: " . json_encode($to) . "});
                    } else {
                        window.location.href = " . json_encode($to) . ";
                    }
                  </script></head><body></html>";
        }

        exit;
    }

    // Si llegamos aquí es porque hubo un error, continuar para mostrar el formulario
}
?>
<style>
    * {
        --bg-primary: #FEFFFA !important;
    }

    .no-scroll {
        overflow: hidden;
        height: 100vh;
    }
</style>
<div id="contenido-loader" class="cargando-message">
    <div class="loader-content">
        <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
        <span>Cargando... <div class="loader"></div></span>
    </div>
</div>
<section id="todo" class="wrapp wrapp-login">
    <!-- Logo de texto Blogui -->
    <div class="logo-blogui-text">
        <a href="<?php echo $ref_rel ?>inicio">
            <h1>Blogui<span class="dot">.</span></h1>
        </a>
    </div>
    <!-- <aside class="banner">
        <a href='<?php echo $ref_rel; ?>'><img class="banner-blogui" src="<?php echo $ref_rel ?>assets/images/logo_blogui_login.png" /></a>
    </aside> -->
    <aside class="form" id="vue-app-login" v-cloak>
        <form id="form" @submit="login" method="POST">
            <div class="form-login">
                <img class="banner-blogui" src="<?php echo $ref_rel ?>assets/images/logo_blogui_large.png" />
                <div class="header-form" v-if='this.currentState==0'>
                    <h2 class="font-roboto">Iniciar Sesión</h2>
                    <p>Escribe lo que no te atreves a decir</p>
                    <p class="form_link" style="margin-top: 10px;">¿No tienes cuenta? <a
                            href="<?php echo $ref_rel ?>registro">Regístrate</a></p>
                </div>
                <div class="header-form" v-if='this.currentState==2'>
                    <h2 class="font-roboto">Recuperar <br> contraseña</h2>
                    <p class="font-montserrat">Ingresa tu email para recuperar contraseña.</p>
                </div>
                <div class="header-form" v-if='this.currentState==3'>
                    <h2 class="font-roboto">Solicitar código <br> de verificación</h2>
                    <p class="font-montserrat">Ingresa tu email para enviar el código</p>
                </div>
                <div class="input-form">
                    <input class="input-txt" type="email" name="email" id="email" v-model="auth.email"
                        placeholder="Email" maxlength="100">
                    <p v-if="input_errors.email" class="error-msg">&#9679; &nbsp;{{input_errors.email}}</p>
                </div>
                <a class="form_link" href="#" @click='showModal(true)' v-if='this.currentState===state.passwordToken'
                    style="margin-top: 20px;">Ya cuento con un código</a>
                <div class="password-form" v-if='this.currentState===0'>
                    <input class="input-txt" :type="visible_password? 'text':'password'" name="password" id="password"
                        v-model="auth.password" placeholder="Contraseña" minlength="8" maxlength="100">
                    <div class="toggle-password" @click="toggleVisiblePassword">
                        <div v-if="visible_password">
                            <?php echo file_get_contents($ref_rel . 'assets/images/visualizar.svg'); ?>
                        </div>
                        <div v-else>
                            <?php echo file_get_contents($ref_rel . 'assets/images/no-visualizar.svg'); ?>
                        </div>
                    </div>
                    <p v-if="input_errors.password" class="error-msg">&#9679; &nbsp;{{input_errors.password}}</p>
                </div>
                <div class="checkbox-login" v-if='this.currentState===state.login'>
                    <label for="sessionPersist">
                        <input type="checkbox" v-model="sessionCheck" id="sessionPersist" name="sessionPersist">
                        Recordar mi sesión
                    </label>
                </div>
                <?php if (isset($error)): ?>
                    <div class="error-msg" style="position: relative; text-align: center; font-weight:bold;">
                        <p>Login invalido: Verifique su email y password</p>
                    </div>
                <?php endif; ?>
                <div id="error-container" style="position: relative; text-align: center; font-weight:bold;"></div>
                <button class="login-button" type="submit" value="Registrar" @click='login'>Iniciar Sesión</button>
                <p style="  display: flex; flex-direction: column; justify-content: center; align-items: center;">
                    <button id="google-signin-button" class="google-button" @click='handleGoogleButton' type="button">
                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" height="20px"
                            width="20px">
                            <g>
                                <path fill="#f1928d"
                                    d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z">
                                </path>
                                <path fill="#f1928d"
                                    d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z">
                                </path>
                                <path fill="#f1928d"
                                    d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z">
                                </path>
                                <path fill="#f1928d"
                                    d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z">
                                </path>
                                <path fill="none" d="M0 0h48v48H0z"></path>
                            </g>
                        </svg>
                        <span>Continuar con Google</span>
                    </button>
                    <a style=" margin-bottom: 1rem;" v-if='this.currentState!==state.passwordToken' href="#"
                        class="form_link highlight_anchor" @click="changeStatus(state.passwordToken)" v-cloak>Iniciar
                        sesión con código</a>
                    <a class="form_link" href="#" @click="changeStatus(state.forgot)"
                        v-if='this.currentState!==state.forgot' v-cloak>¿No puedes acceder a tu cuenta?</a>
                    <a class="form_link" href="#" @click.prevent="changeStatus(state.login)"
                        v-if='this.currentState!==state.login' v-cloak>Iniciar Sesión</a>
                </p>
                <p class="form_link" v-if='this.currentState===state.login'>¿No tienes cuenta? <a
                        href="<?php echo $ref_rel ?>registro">Regístrate</a></p>

            </div>
            <div class="modal-overlay" v-if="this.visible_modal"></div>
            <div class="modal" v-if="this.visible_modal">
                <a class="close-modal" href="#" @click='showModal(false)'>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" fill="none">
                        <path d="M18 6L6 18M6 6l12 12" stroke="#b8b8b8" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </a>
                <div class="header-form">
                    <h3>Iniciar sesión con código</h3>
                    <p>Ingresa tu código de verificación que se envió por correo</p>
                </div>
                <div style="display: flex; justify-content: center; align-items: center; flex-direction:column;">
                    <div class="input-form" style="width: 100%;">
                        <input class="input-txt" type="text" name="passwordToken" id="passwordToken" 
                            v-model="auth.passwordToken" placeholder="Código">
                        <p v-if="input_errors.passwordToken" class="error-msg">&#9679; &nbsp;{{input_errors.passwordToken}}</p>
                    </div>
                    <button class="login-button" type="submit" @click='login'>Confirmar</button>
                </div>
            </div>
        </form>
    </aside>
</section>
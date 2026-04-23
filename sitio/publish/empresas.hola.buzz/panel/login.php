<?php
// Iniciar sesión y cargar dependencias
session_start();
require "../../../functions/apiserver.php"; // Asegúrate de que esta ruta esté correcta
require "../../../../version.php"; // Asegúrate de que esta ruta esté correcta

// Manejar la solicitud de cierre de sesión
if (isset($_REQUEST["logout"]) && $_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
    echo '<script type="text/javascript">window.location.replace("./login");</script>';
}

// Configurar el token de autenticación y el contexto HTTP
$token = '98c29c20f90a9cf47f6717b31de9f05e';

$opts = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $token . " \r\n"
    ]
];
$context = stream_context_create($opts);

// Obtener información del usuario mediante el token
$response = null;
if (isset($_REQUEST['t'])) {
    $response = file_get_contents($global_apiserver . '/public/usuarios/getbytoken/usuario/publico/?t=' . $_REQUEST['t'], false, $context);
}

// Manejar el inicio de sesión
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['email']) && !empty($_POST['password'])) {
    $url = "/public/usuarios/login/usuarios/publicos/?";
    $params = array('email' => $_POST['email'], 'pass' => $_POST['password']);

    // Realizar la solicitud POST para iniciar sesión
    $resUser = file_get_contents($global_apiserver . $url . http_build_query($params), false, $context);
    $user = json_decode($resUser);

    if ($user->response === 'success') {
        $_SESSION['login_buzz'] = true;
        $_SESSION['usuario'] = $user->data;

        // Verifica que el usuario autenticado este en la empresa.
        $responsePermalink = file_get_contents($global_apiserver . '/public/buzzmexico/login/empresa/permalink/?empresa_permalink=' . $_REQUEST['permalink'] . '&email=' . $user->data->EMAIL, false, $context);
        $responsePermalink = json_decode($responsePermalink);
        if ($responsePermalink->response === 'success') {
            $permalink = $responsePermalink->data->PERMALINK;
            //header('Location: ../buzz-empresa-private/' . $permalink);
            header('Location: ../inicio/' . $permalink);
            // header('Location: ../index/' . $permalink);
            exit();
        }
    } else {
        // Mostrar mensaje de error o manejar el flujo de no autenticado
        unset($_SESSION['login_buzz']);
        unset($_SESSION['usuario']);
        unset($_SESSION['sesion']);
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Core Css -->
    <link rel="stylesheet" href="../assets/css/styles.css">

    <title>Empresas Buzz</title>
</head>

<body>
    <div id="main-wrapper" class="auth-customizer-none">
    <div id="login-empresa" class="position-relative overflow-hidden min-vh-100 w-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-8 col-lg-6 col-xxl-3 auth-card">
                        <div class="card mb-0">
                            <div class="card-body">
                                <a href="index.html" class="text-nowrap logo-img text-center d-block mb-5 w-100">
                                    <img id="logo-empresa" :src="logoFormulario" :style="{ 'max-width': tamanoLogo + 'px', 'max-height': tamanoLogo + 'px', objectFit: 'cover' }" alt="" class="mx-auto">
                                </a>
                                <div class="text-center mb-4">
                                    <p v-if="status === 'forget-password'" class="text-muted mb-0 font-13">
                                        Ingresa tu dirección de correo electrónico y te enviaremos un email con un enlace para recuperar tu contraseña.
                                    </p>
                                </div>
                                <form method="POST" @submit.prevent="login">
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Usuario</label>
                                        <input type="email" class="form-control" id="exampleInputEmail1" name="email" aria-describedby="emailHelp" v-model="email" required>
                                    </div>
                                    <div v-if="status !== 'forget-password'" class="mb-4">
                                        <label for="exampleInputPassword1" class="form-label">Contraseña</label>
                                        <input type="password" class="form-control" id="exampleInputPassword1" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 py-2 mb-4 rounded-2" style="background-color: #3674f5; border-color: #3674f5;">
                                        {{ status === 'forget-password' ? 'Generar Contraseña' : 'Iniciar Sesión' }}
                                    </button>
                                </form>
                            </div>
                            <div class="row">
                                <div class="col-12 text-center">
                                    <p>
                                        <a @click="toggleStatus" class="cursor-pointer" :style="{color: dataEmpresa.COLOR_SECUNDARIO, cursor: 'pointer'}">
                                            <strong v-cloak>{{ status === 'access' ? '¿Olvidaste tu contraseña?' : 'Iniciar Sesión' }}</strong>
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Import Js Files -->
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.min.js"></script>
    <script src="../assets/js/theme/app.init.js"></script>
    <script src="../assets/js/theme/theme.js"></script>
    <script src="../assets/js/theme/app.min.js"></script>
    <script src="../assets/js/theme/sidebarmenu.js"></script>
    <script src="../../../npm/iconify-icon%401.0.8/dist/iconify-icon.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script>
        var global_token = '<?php echo $token; ?>';
    </script>
    <script>
        let permalink = `<?= $_REQUEST['permalink'] ?>`;
    </script>
    <script src="../panel/login.js"></script>
</body>

</html>
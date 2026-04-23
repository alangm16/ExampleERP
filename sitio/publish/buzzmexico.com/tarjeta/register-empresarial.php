<?php
session_start();
require "../../../functions/apiserver.php";
require "../../../../version.php";

if ($_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
}
$token = '98c29c20f90a9cf47f6717b31de9f05e';

$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
        "token: " . $token . " \r\n"
    ]
];
$context = stream_context_create($opts);

$response = null;
if (@$_REQUEST['t']) {
    $response = file_get_contents($global_apiserver . '/public/usuarios/getbytoken/usuario/publico/?t=' . $_REQUEST['t'], false, $context);
}

$user = null;
$resUser = null;

if (!is_null($_SESSION['login_buzz']) and $_SESSION['login_buzz']) {
    $responsePermalink = file_get_contents($global_apiserver . '/public/buzzmexico/usuario/byemail/?email='.$_SESSION['usuario']->EMAIL, false, $context);
    $responsePermalink = json_decode($responsePermalink);
    if($responsePermalink->response === 'success') {
        $permalink = $responsePermalink->data->PERMALINK;
        header('Location:'."../buzz-private/".$permalink);
    }

}

if(@$_POST and sizeof($_POST) > 0 and $_POST['email'] !== '') {
    $url = "/public/usuarios/login/usuarios/publicos/?";
    $params = array('email'=>$_POST['email'],
              'pass'=>$_POST['password']);
    $resUser = file_get_contents($global_apiserver .$url.http_build_query($params), false, $context);
    $user = json_decode($resUser);
    
    if($user->response === 'success') {
        $_SESSION['login_buzz'] = true;
        $_SESSION['usuario'] = $user->data;
        // $_SESSION['sesion'] = $user->data->HASH;
    } else {
        unset($_SESSION['login_buzz']);
        unset($_SESSION['usuario']);
        unset($_SESSION['sesion']);
    }
}
?>
<!DOCTYPE html>
<html lang="es" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="hola.buzz">
    <meta name="keywords" content="Tarjetas de presentación">
    <meta name="author" content="hola.buzz">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="facebook-domain-verification" content="296k1fttgoy3zxdqphqkjikapp7xra" />
    <title>BUZZ | Registro Empresa</title>
    <link rel="stylesheet" href="../tarjeta/assets/css/buzz.css?version=<?= VERSION ?>" type="text/css">
    <link href="../tarjeta/assets-panel/css/config/default/bootstrap.min.css" rel="stylesheet" type="text/css" id="bs-default-stylesheet" />
    <link href="../tarjeta/assets-panel/css/config/default/app.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <link href="../tarjeta/assets-panel/css/config/default/bootstrap-dark.min.css" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled="disabled" />
    <link href="../tarjeta/assets-panel/css/config/default/app-dark.min.css" rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled="disabled" />
    <!-- icons -->
    <link href="../tarjeta/assets-panel/css/icons.min.css" rel="stylesheet" type="text/css" />
    <script>
        <?php echo 'var global_token = "' . $token . '";'; ?>
        var token_reset_request = `<?= $_REQUEST['t'] ?>`;
        var userByToken = 'invalid-token';
        var login_response = 'no_login';
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chroma-js/2.1.0/chroma.min.js"></script>
    <?php if(@$_REQUEST['t']):?>
        <script>
            userByToken = JSON.parse(`<?= $response ?>`).data || 'invalid-token';
        </script>
    <?php endif;?>
    <?php if(!is_null($resUser)):?>
        <script>
            login_response = JSON.parse(`<?=$resUser?>`).response || 'invalid_login';
            if(login_response === 'success') {
                var login_user_access = `<?=$_SESSION['usuario']->EMAIL?>`;
                console.log(login_user_access);
            }
        </script>
    <?php endif;?>
    <!-- Facebook Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1240924813088103');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=1240924813088103&ev=PageView&noscript=1" />
    </noscript>
    <!-- End Facebook Pixel Code -->
    <!-- Google tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-VWQJ5JWDDF">
    </script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-VWQJ5JWDDF');
    </script>
    <style>
        .form__logo {
            max-height: 90px;
            object-fit: contain;
        }
    </style>
</head>

<body class="loading custom-background-enterprise authentication-bgs-pattern">
    <div class="account-pages my-5" id="vue-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-4">
                    <div class="text-center mb-4">
                        <img id="hola-buzz" :src="logoFormulario" :style="{ 'max-width': tamanoLogo + 'px', 'max-heigth': tamanoLogo + 'px', objectFit: 'cover' }" alt="" class="mx-auto">
                    </div>
                    <div class="card">
                        <div class="card-body p-4">
                        <form id="form" method="POST" @submit="login">
                                    
                                    <div v-if="status === 'register'" class="mb-3">
                                        <label for="name" class="form-label mt-0">{{text.TextCompleteName}}</label>
                                        <input id="name" type="text" required class="form-control" v-model.trim="auth.name" name="name">
                                        <span class="text-danger" v-cloak>{{messages_error.nombre}}</span>
                                    </div>

                                    <div v-if="status !== 'reset-password'" class="mb-3">
                                        <label for="emailaddress" class="form-label mt-0">{{text.TextEmail}}</label>
                                        <input id="email_user" type="email" required class="form-control" data-error="El correo es obligatorio" v-model="auth.email" name="email">
                                        <span class="text-danger" v-cloak :style="{ 'display': messages_error.email ? 'block' : 'none' }">{{messages_error.email}}</span>
                                    </div>

                                    <div v-if="status !== 'forget-password'" class="mb-3">
                                        <label for="password" class="form-label mt-0">{{status === 'access' || status === 'register' ? text.TextPassword : text.TextNewPassword}}</label>
                                        <input type="password" class="form-control" id="password_user" data-error="La contraseña es obligatoria" v-model="auth.password" name="password">
                                        <p class="text-info pt-2">{{text.TextIndication}}</p>
                                        <span class="text-danger" v-cloak :style="{ 'display': messages_error.password ? 'block' : 'none' }">{{messages_error.password}}</span>
                                    </div>

                                    <div v-if="status === 'reset-password'" class="mb-3">
                                        <label for="password" class="form-label mt-0">{{text.RepeatPassword}}</label>
                                        <input type="password" class="form-control" data-error="La contraseña es obligatoria" v-model="auth.password_confirm">
                                        <p class="text-info">{{text.TextIndication}}</p>
                                        <span class="text-danger" v-cloak :style="{ 'display': messages_error.password_confirm ? 'block' : 'none' }">{{messages_error.password_confirm}}</span>
                                    </div>

                                    <div class="mb-3 d-grid text-center">
                                        <input type="submit" :style="{ 'background-color': dataEmpresa.COLOR, 'border-color': dataEmpresa.COLOR }" class="btn btn-primary c-pointer" :value="data_status.button" @click="login">
                                    </div>
                                </form>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <p>
                                <a @click="status = (status === 'access') ? 'forget-password': 'access'" class="ms-1 c-pointer font-weight-bolder" :style="{ 'color': obtenerColor() }"><strong v-cloak>{{data_status.aux}}</strong></a>
                            </p>
                            <p v-if="status !== 'register'" class="font-weight-bolder" :style="{ 'color': obtenerColor() }"> {{text.TextQuestionTwo}}<a @click="status = 'register'" class="ms-1 c-pointer" :style="{ 'color': obtenerColor() }"><b>{{text.TextRegister}}</b></a></p>
                        </div> <!-- end col -->
                    </div>
                    <div class="text-center mb-4">
                        <a>
                            <img src="../tarjeta/assets/img/WHITE.PNG" alt="" height="px" width="60px" class="mx-auto">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vendor js -->
    <script src="../tarjeta/assets-panel/js/vendor.min.js"></script>
    <!-- App js -->
    <script src="../tarjeta/assets-panel/js/app.min.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>

    <script>
        let permalink = `<?= $_REQUEST['permalink'] ?>`;
        const status = `<?= $_REQUEST['status'] ?>`;
    </script>
    <script src="../tarjeta/register-empresarial.js?version=<?= VERSION ?>"></script>
</body>

</html>
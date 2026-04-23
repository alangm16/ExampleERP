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
    <!-- <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />-->
    <!--<meta content="Coderthemes" name="author" />-->
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="facebook-domain-verification" content="296k1fttgoy3zxdqphqkjikapp7xra" />
    <title>BUZZ | Login</title>
    <link rel="stylesheet" href="../tarjeta/assets/css/buzz.css?version=<?= VERSION ?>" type="text/css">
    <!-- App favicon -->
    <!-- <link rel="shortcut icon" href="../tarjeta/assets-panel/images/favicon.ico"> -->
    <!-- App css -->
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
      !function(f,b,e,v,n,t,s)
      {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};
      if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
      n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t,s)}(window, document,'script',
      'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '1240924813088103');
      fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=1240924813088103&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Facebook Pixel Code -->
    <!-- Google tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-VWQJ5JWDDF">
    </script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-VWQJ5JWDDF');
    </script>
    
</head>

<body class="loading authentication-bgs authentication-bgs-pattern">
    <div class="account-pages my-5"id="vue-content">
        <div class="container">
                <div class="row mx-1 my-5" style="width:77px !important">
                    <select class="form-select" v-model="language" @change="ChangeTrans">
                        <option value="es" class="text-center fw-bold text-dark">ES</option>
                        <option value="en" class="text-center fw-bold text-dark">EN</option>
                        <option value="de" class="text-center fw-bold text-dark">DE</option>
                    </select>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-4">
                        <div class="text-center mb-4">   
                            <a href="#">
                                <img id="hola-buzz" src="../tarjeta/assets/img/Holabuzz.svg" alt="" height="350px" width="350px" class="mx-auto" style="margin-bottom: -106px;margin-top: -108px;">
                                <!-- :src="`../tarjeta/assets/img/${data_status.icon}`"  -->
                            </a>
                        </div>
                        <div class="card">
                            <div class="card-body p-4">
                                
                                <div class="text-center mb-4">
                                    <h4 class="text-uppercase mt-0 mb-3" v-cloak :style="{ 'display': status !== 'reset-password' ? 'none' : '' }">{{data_status.text}}</h4>
                                    <p v-if="status === 'forget-password' " class="text-muted mb-0 font-13">
                                        {{text.RetrievePassword}}  
                                    </p>
                                </div>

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
                                        <input type="submit" class="btn btn-primary c-pointer" style="background-color: #3674f5;" onmouseout="this.style.backgroundColor='#3674f5'; this.style.color='#ffffff'; this.style.borderColor='#3674f5';" onfocus="this.style.borderColor='#2952a3';" onblur="this.style.borderColor='#3674f5';" :value="data_status.button" @click="login">
                                    </div>
                                </form>

                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->
                        <div class="row mt-3">
                            <div class="col-12 text-center" >
                                <p> 
                                    <a @click="status = (status === 'access') ? 'forget-password': 'access'" class="ms-1 c-pointer font-weight-bolder text-white"><strong v-cloak>{{data_status.aux}}</strong></a>
                                </p>
                                <p v-if="status !== 'register'" class="font-weight-bolder text-white">{{text.TextQuestionTwo}} <a @click="status = 'register'" class="text-white ms-1 c-pointer"><b>{{text.TextRegister}}</b></a></p>
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->
                        <div class="text-center mb-4">   
                            <a >
                                <img src="../tarjeta/assets/img/WHITE.PNG" alt="" height="px" width="60px" class="mx-auto">
                                <!-- :src="`../tarjeta/assets/img/${data_status.icon}`"  -->
                            </a>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->
        </div>
        <!-- end container -->
    </div>
        <!-- end page -->
    <!-- <div class="page page-login-primary" style="background-color: var(--color-Azul);">

        <div class="page-content page-login">

            <div class="row" style="margin: 2.5rem 0px;">
                <div class="col d-flex justify-content-center">
                    <img width="150px" :src="`../tarjeta/assets/img/${data_status.icon}`" style="margin:20px;">
                </div>
            </div>

            <div class="row" style="margin: 1.5rem 0px; position:relative; top: -25px;">
                <div class="col">
                    <h2 class="c-primary" style="text-align:center;">{{data_status.text}}</h2>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-xs-12 col-sm-8 d-flex justify-content-center">
                    <form style="width:70%;" id="form" method="POST" @submit="login">
                        <div class="messages"></div>
                        <div class="controls">

                            <div class="fields clearfix">

                                <div v-if="status !== 'reset-password'" class="form-group form-group-with-icon" style="margin-bottom:40px;">
                                    <input id="email_user" type="email" required class="form-control" data-error="El correo es obligatorio" v-model="auth.email" name="email">
                                    <label style="z-index: 0;">Correo electrónico</label>
                                    <div class="form-control-border"></div>
                                    <div class="help-block with-errors">{{messages_error.email}}</div>
                                </div>

                                <div v-if="status !== 'forget-password'" class="form-group form-group-with-icon" style="margin-bottom:32px;">
                                    <input type="password" class="form-control" id="password_user" data-error="La contraseña es obligatoria" v-model="auth.password" name="password">
                                    <label style="z-index: 0;">
                                        {{status === 'access' ? 'Contraseña': 'Nueva contraseña'}}
                                    </label>
                                    <div class="form-control-border"></div>
                                    <div class="help-block with-errors">{{messages_error.password}}</div>
                                </div>

                                <div v-if="status === 'reset-password'" class="form-group form-group-with-icon" style="margin-bottom:32px;">
                                    <input type="password" class="form-control" data-error="La contraseña es obligatoria" v-model="auth.password_confirm">
                                    <label style="z-index: 0;">Repetir contraseña</label>
                                    <div class="form-control-border"></div>
                                    <div class="help-block with-errors">{{messages_error.password_confirm}}</div>
                                </div>

                                <div class="row">
                                    <div class="col d-flex justify-content-center">
                                        <input type="submit" class="btn btn-primary c-pointer" :value="data_status.button" style="border: 0px solid transparent;" @click="login">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col d-flex justify-content-center">
                                        <a @click="status = (status === 'access') ? 'forget-password': 'access'" class="c-pointer">{{data_status.aux}}</a>
                                    </div>
                                </div>

                            </div>
                        </div>



                    </form>
                </div>
            </div>

        </div>

    </div> -->

    <!-- Vendor js -->
    <script src="../tarjeta/assets-panel/js/vendor.min.js"></script>
    <!-- App js -->
    <script src="../tarjeta/assets-panel/js/app.min.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>

    <script>
        const status = `<?= $_REQUEST['status'] ?>`;
    </script>
    <script src="../tarjeta/login.js?version=<?= VERSION ?>"></script>
</body>

</html>
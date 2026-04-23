<?php

$permalink_user = $_REQUEST['permalink'];

if(is_null($permalink_user)) {
    $permalink_user = $_REQUEST['id'];
}

if (!is_null($_SESSION['login_buzz']) and $_SESSION['login_buzz']) {
    $responsePermalink = file_get_contents($global_apiserver . '/public/buzzmexico/usuario/byemail/?email='.$_SESSION['usuario']->EMAIL, false, $context);
    $responsePermalink = json_decode($responsePermalink);
    if($responsePermalink->response === 'success') {
        $permalink = $responsePermalink->data->PERMALINK;
        if($permalink !== $permalink_user) {
            header('Location:'."../configuracion-perfil/".$permalink);
        }
    }

} else {
    header('Location:'."../login/access");
}

$opts_post = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$token." \r\n",
        'content' => json_encode($data) 
    ]
];
$context_post = stream_context_create($opts_post);
$response = file_get_contents($global_apiserver.'/public/buzzmexico/usuario/?usuario='.$permalink_user, false, $context_post);
$usuario = json_decode($response)->data;
if($usuario->AVISO_PRIVACIDAD != 1 && $view != "buzz-private") {
    header('Location:'."../buzz-private/".$permalink);
}
if($usuario->PERMALINK_PROFILE) {
    $_SESSION["usuario"]->PERMALINK_PROFILE = $usuario->PERMALINK_PROFILE;
}
$img_user_panel = $usuario->FOTO ? $global_public_repo . '/' . $usuario->FOTO : '../tarjeta/assets/img/user_buzz.png';
if($usuario->NOMBRE) {
    $_SESSION["usuario"]->NOMBRE = $usuario->NOMBRE;
}
?>
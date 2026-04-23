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

$es_registro = $_REQUEST["op"] == "registro";

if($es_registro) {
    if($_SESSION["logged_in"] == "true") {
        echo '<script> window.location = "./bienvenida-inicio&email='.$email.'";</script>';
        die();
    }
    echo "<script>var es_registro = true;</script>";
    $nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : "";
    $apellido = isset($_REQUEST["apellido"]) ? $_REQUEST["apellido"] : "";
    $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : "";
    $fecha_nac = isset($_REQUEST["fecha_nac"]) ? $_REQUEST["fecha_nac"] : "";
    /*$usuario = isset($_REQUEST["usuario"]) ? $_REQUEST["usuario"] : "";*/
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
            //"USUARIO" => $usuario,
            "EMAIL" => $correo,
            "APELLIDOS" => $apellido,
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

<script src="../../functions/sweetalert2.all.js"></script>

<!-- Contact section start -->
<section class="contact section-padding" id="vue-content">
    <div class="overlay-registro" id="overlay-registro">
        <div class="registro-popup" id="registro-popup">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-7 col-xl-7">
                <div class="section-heading center-heading">
                    <!--<span class="subheading">contact</span>-->
                    <?php if ($es_registro):?>
                        <h3>Registrarse en Food for Life Institute</h3>
                    <?php else:?>
                        <h3>Editar Usuario</h3>
                    <?php endif?>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4">
                <form class="contact__form form-row " id="contactForm" method="POST" <?php if($es_registro) echo 'action="./registro'.$permalink.'"';?> >
                   <div class="row">
                        <div class="col-lg-12">
                           <div class="form-group">
                               <input type="text" id="nombre" name="nombre" class="form-control" value="<?=$nombre?>" placeholder="Nombre">
                           </div>
                       </div>
                       <div class="col-lg-12">
                           <div class="form-group">
                               <input type="text" id="apellido" name="apellido" class="form-control" value="<?=$apellido?>" placeholder="Apellido">
                           </div>
                       </div>
                        <span class="text-center" style="font-size: 15px; color: #5C7761 !important;">Este nombre es el que aparecerá en tus diplomas</span>
                       <div class="col-lg-12">
                           <div class="form-group">
                               <input type="text" id="telefono" name="telefono" class="form-control" value="<?=$telefono?>" placeholder="Teléfono">
                           </div>
                       </div>
                       <div class="col-lg-12">
                           <div class="form-group">
                               <input type="date" id="fecha_nac" name="fecha_nac" class="form-control" value="<?=$fecha_nac?>" placeholder="Fecha de nacimiento">
                           </div>
                       </div>
                       <!-- <div class="col-lg-12">
                           <div class="form-group">
                               <input type="text" id="usuario" name="usuario" class="form-control" value="<?=$usuario?>" placeholder="Nombre de usuario">
                           </div>
                       </div> -->
                       <?php if ($es_registro):?>
                       <div class="col-lg-12">
                           <div class="form-group">
                               <input type="text" id="email" name="email" class="form-control" value="<?=$correo?>" placeholder="Email">
                           </div>
                       </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="password" v-model="pass" id="pass" name="pass" class="form-control" :class="{'is-invalid': validaciones.length > 0}" placeholder="Contraseña">
                                    <div class="invalid-feedback" v-for="validacion in validaciones">{{validacion}}</div>
                                </div>
                            </div>      
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="password" v-model="repeatPass" id="repeat-pass" name="repeat-pass" class="form-control" :class="{'is-invalid': pass !== repeatPass}" placeholder="Validar contraseña">
                                    <div class="invalid-feedback" v-if="pass !== repeatPass" >Las contraseñas deben coincidir</div>
                                </div>
                            </div>
                        <?php endif?>                    
                   </div>
                   <div class="col-lg-12 d-flex flex-column justify-content-center">
                        <?php if ($es_registro):?>
                            <div class="mb-4 d-flex justify-content-center">
                                <button name="registro" value="registro" class="btn btn-main" type="submit" :disabled="pass === '' || pass !== repeatPass || validaciones.length > 0">Registrarse</button>
                            </div>
                            <span class="text-center">¿Ya tienes una cuenta? <b><a href="./login<?php echo $permalink?>">Iniciar sesión</a></b></span>
                        <?php else:?>
                            <div class="mb-4 d-flex justify-content-center">
                                <button name="editar-usuario" value="editar-usuario" class="btn btn-main" type="submit">Guardar</button>
                                <!--<a href="javascript:history.back();">volver a la compra</a>-->
                            </div>
                        <?php endif?>
                   </div>
                </form>
            </div>
            </div>
                <script type="text/javascript">
                    <?php if ($es_registro):?>
                        <?php if($registro_completo): ?>
                            var alerta = {
                                titulo: "¡Excelente!",
                                texto: "Se ha registrado tu usuario.",
                                icono: "success",
                                completar: function(result) {
                                    window.location = "./login<?php echo $permalink?>"
                                }
                            };
                        <?php elseif($mensaje_error != ""): ?>       
                            var alerta = {
                                titulo: "¡Atención!",
                                texto: "<?php echo $mensaje_error; ?>",
                                icono: "error",
                                completar: function(result) {}
                            };
                        <?php endif; ?>
                    <?php else: ?>
                        <?php if($edicion_completa): ?>   
                            var alerta = {
                                titulo: "¡Excelente!",
                                texto: "Los cambios han sido guardados",
                                icono: "success",
                                completar: function(result) {
                                    window.location = "./bienvenida-inicio&email=<?=$email?>";
                                }
                            };              
                        <?php elseif($mensaje_error != ""): ?>                   
                            var alerta = {
                                titulo: "¡Atención!",
                                texto: "<?php echo $mensaje_error; ?>",
                                icono: "error",
                                completar: function(result) {}
                            };
                        <?php endif; ?>
                    <?php endif; ?>
                    Swal.fire({
                        title: alerta.titulo,
                        text: alerta.texto,
                        icon: alerta.tcono,
                        comfirmButtonText: "Ok"
                    }).then(alerta.completar);
                </script>
            </div>
        </div>
    </div>
</section>
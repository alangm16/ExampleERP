<?php

$_SESSION["token"] = $token;
   // var_dump($_SESSION["token"]);
    $opts = [
        "http" => [
            "method" => "POST",
            "header" => 
                "token: ".$_SESSION["token"]." \r\n"
        ]
    ];




$correo = $_REQUEST["email"];
$password = $_REQUEST["password"];
$nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : $datos_usu->NOMBRE;
$apellido = isset($_REQUEST["apellido"]) ? $_REQUEST["apellido"] : $datos_usu->APELLIDO;
$telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : $datos_usu->TELEFONO;
   
$mensaje_error ='';  
 $regPrueba = isset($_REQUEST["registro"]);
 $registro_completo = false;
    if ($regPrueba) {
        //valida que todos los campos no estén vacíos
        if( trim($nombre) != "" && trim($correo) != "" && trim($telefono) != "" && trim($apellido) != "") {
            
           
            $post_data = array(
                "nombre" => $nombre,
                "email" => $correo,
                "telefono" => $telefono,
                "apellido" => $apellido,
                "PASSWORD" => $password
            );

            $opts["http"]["method"] = "POST";
            $opts["http"]["content"] = json_encode($post_data);
            $context = stream_context_create($opts);
            $response = file_get_contents($global_apiserver.'/public/ecommerce/usuario/', false, $context);

            $resp_usuario = json_decode($response,false);
        
            // si guardar usuario ok, guarda usuario publico
            if($resp_usuario->response == "success") {
                $registro_completo = true;
                
            }
            else {
                $mensaje_error = $resp_usuario->message."";  
            }
           
            // si email disponible, guarda usuario
           
        }
        else {
            $mensaje_error = "Por favor, llena todos los campos";
        }
      
    }






?>




<section class="sign-up-area" id="vue-content">
<div class="container-fluid">
<div class="row">
<div class="col-lg-6 col-md-6 p-0">
<div class="sign-up-bg"></div>
</div>
<div class="col-lg-6 col-md-6 p-0">
<div class="sign-up-form">
<h3>Crea tu Cuenta</h3>
<form method="POST" action="">
<div class="row">
<div class="col-lg-6 col-sm-6">
<div class="form-group">
<label>Nombre(s)</label>
<input type="text" v-model="nombre" name="nombre" class="form-control" placeholder="Nombre(s)" style="text-align:left">
</div>
</div>
<div class="col-lg-6 col-sm-6">
<div class="form-group">
<label>Apellidos</label>
<input type="text" v-model="apellido" name="apellido" class="form-control" placeholder="Apellidos" style="text-align:left">
</div>
</div>
<div class="col-lg-6">
<div class="form-group">
<label>Teléfono</label>
<input type="text"  v-model="telefono" name="telefono" class="form-control"  placeholder="Teléfono" style="text-align:left">
</div>
</div>

<div class="col-lg-12">
<div class="form-group">
<label>Correo</label>
<input type="email" v-model="email" name="email" class="form-control" placeholder="Correo" style="text-align:left" data-error="El correo es obligatorio">

</div>
</div>

<div class="col-lg-12">
<div class="form-group">
<label>Contraseña</label>
<input type="password" v-model="pass" id="pass" name="password" class="form-control" :class="{'is-invalid': validaciones.length > 0}" placeholder="Contraseña">
<div class="invalid-feedback" v-for="validacion in validaciones">{{validacion}}</div>
</div>
</div>

<div class="col-lg-12">
<div class="form-group">
<label>Validar Contraseña</label>
<input type="password" v-model="repeatPass" id="repeat-pass" name="password2" class="form-control" :class="{'is-invalid': pass !== repeatPass}" placeholder="Validar contraseña">
<div class="invalid-feedback" v-if="pass !== repeatPass" >Las contraseñas deben coincidir</div>
</div>
</div>

<div style="padding-left: 16%;">                          
</div>
<div class="col-md-6 offset-md-3">
<input type="submit" class="btn default-btn" value="Crear cuenta"  name="registro" :disabled="pass === '' || pass !== repeatPass || validaciones.length > 0"/>
</div>
<div class="col-lg-12">
<p>
¿Ya tienes una cuenta?
<a href="<?=$ref_rel?>login">Acceder</a>
</p>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
</section>
 
<script type="text/javascript"> 
axios.defaults.headers.common['token'] = global_token;


    <?php if (isset($_REQUEST["registro"])):?> 
        <?php 
            
            if($registro_completo){?>
            
          axios
            .post(`${global_apiserver}/public/ecommerce/email_usuario_publico/?correo=<?php echo $correo;?> &nombre=<?php echo $nombre;?>`).then(response => {console.log(response)})
            var alerta = {
                titulo: "¡Excelente!",
                texto: "Se ha registrado tu usuario.",
                icono: "success",
                completar: function(result) {
                    window.location = "./login"
                }
            };
        <?php }elseif($mensaje_error != ""){?>       
            var alerta = {
                titulo: "¡Atención!",
                texto: "<?php echo $mensaje_error; ?>",
                icono: "error",
                completar: function(result) {}
            };
        <?php }?>
    <?php endif;?>
    window.onload = function () { 

        Swal.fire({
            title: alerta.titulo,
            text: alerta.texto,
            icon: alerta.icono,
            // comfirmButtonText: "Ok"
        }).then(alerta.completar);
    }
    
</script>
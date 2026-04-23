<?php 

if($_SESSION["logged_in"] !== "true"){
    echo '<script> window.location = "./login";</script>';
    die();
}

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$_SESSION["token"]." \r\n"
    ]
];

//EDITAR USUARIO
$edit_usu_error = "";
$edicion_ok = false;
if(isset($_REQUEST["editar_usu"])){
    $nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : "";
    $apellido = isset($_REQUEST["apellidos"]) ? $_REQUEST["apellidos"] : "";
    $email = isset($_REQUEST["email"]) ? $_REQUEST["email"] : "";
    $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : "";
    $fecha_nac = isset($_REQUEST["fecha_nac"]) ? $_REQUEST["fecha_nac"] : "";
    

    if(empty(trim($nombre)) || empty(trim($apellido)) || empty(trim($email)) || empty(trim($telefono)) ){
        $edit_usu_error = "Por favor, llena todos los campos requeridos";
    } else {
        $put_data = array(
            "nombre" => $nombre,
            "apellido" => $apellido,
            "email" => $email,
            "telefono" => $telefono,            
            "fecha_nac" => $fecha_nac
        );
    
        $opts["http"]["method"] = "PUT";
        $opts["http"]["content"] = json_encode($put_data);
        $context = stream_context_create($opts);
        $response = file_get_contents($global_apiserver.'/public/ecommerce/usuario/', false, $context);
        $response_edit = json_decode($response);
        if($response_edit->response == "success") $edicion_ok = true;
        else {
            $edit_usu_error = $response_edit->message;
        }
    }

    
}

$opts["http"]["method"] = "GET";
if(isset($opts["http"]["content"])) unset($opts["http"]["content"]); //quita el contenido si se editó el usuario en esta misma carga
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver.'/public/ecommerce/usuario/?email='.$_SESSION["email"], false, $context);
$usuario = json_decode($response)->data;
//actualiza nombre guardado en la sesión en caso de que se actualice
$_SESSION["nombre"] = $usuario->NOMBRE;
    
//ordenes
$response = file_get_contents($global_apiserver.'/public/ecommerce/ordenes_by_email/?email='.$_SESSION["email"], false, $context);
$ordenes = json_decode($response)->data;

foreach($ordenes as $key1 => $orden){
    if(count($orden->PRODUCTOS) > 3){
        $remainder = count($orden->PRODUCTOS) - 3;
        $ellipsis = $remainder == 1 ? "... y $remainder elemento más" : "... y $remainder elementos más";
        $ordenes[$key1]->PRODUCTOS = [$orden->PRODUCTOS[0], $orden->PRODUCTOS[1], $orden->PRODUCTOS[2], (object) ["NOMBRE" => $ellipsis]];
    }
}

?>

<div class="sidebar-modal">
<div class="modal right fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
<span aria-hidden="true">
<i class="fa fa-times"></i>
</span>
</button>
<h2 class="modal-title" id="myModalLabel2">
<a href="index-2.html">
<img src="assets/img/giano-logo.png" alt="Logo">
</a>
</h2>
</div>
</div>
</div>
</div>
</div>


<div class="page-title-area item-bg-6">
<div class="container">
<div class="page-title-content">
<h2>Mi Cuenta</h2>
</div>
</div>
</div>


<section class="contact-area ptb-100">
<div class="container">
<div class="row">
<div class="col-12">
<div class="section-title">
<h2>Mi Cuenta</h2>
</div>
</div>
</div>
<form method="POST" action="">
<div class="row">
<div class="col-lg-6 col-sm-6">
<div class="form-group">
<label>Nombre</label>
<input type="text" name="nombre" value="<?=$usuario->NOMBRE?>" id="nombre" class="form-control" placeholder="Jose" required>
</div>
</div>
<div class="col-lg-6 col-sm-6">
<div class="form-group">
<label>Apellidos</label>
<input type="text" name="apellidos" value="<?=$usuario->APELLIDOS?>" id="apellidos" class="form-control" placeholder="Martinez" required>
</div>
</div>
<div class="col-lg-6 col-sm-6">
<div class="form-group">
<label>Correo electrónico </label>
<input type="email" name="email" value="<?=$usuario->EMAIL?>" id="email" class="form-control" placeholder="josem@gmail.com" readonly >
</div>
</div>
<div class="col-lg-6 col-sm-6">
<div class="form-group">
<label>Teléfono</label>
<input type="text" name="telefono" value="<?=$usuario->TELEFONO?>" id="telefono" class="form-control" placeholder="77112835212" required >
</div>
</div>
<div class="col-lg-6 col-sm-6">
<div class="form-group">
<label>Fecha de Nacimiento</label>
<input type="date" name="fecha_nac" value="<?=$usuario->FECHA_NACIMIENTO?>" id="fecha_nac" class="form-control" placeholder="12/03/1982">
</div>
</div>
</div>

<div class="btn-enviar">
    <div class="col-lg-6 col-md-2">
        <input type="submit" name="editar_usu" value="Guardar los Datos" class="default-btn"/>
        <div class="clearfix"></div>
    </div>
</div>

</form>
</div>



</section>


<section class="contact-info-area pb-100">
<div class="container">
<div class="row">
<div class="col-12">
<div class="section-title">
<h2>Compras Anteriores</h2>
</div>
</div>
</div>
<div class="container">
                <?php if(count($ordenes) > 0):?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No. Orden</th>
                            <th>Productos</th>
                            <th>Cantidad</th>
                            <th>Total Pagado</th>
                            <th>Fecha de compra</th>
                            <th>Orden</th>
                           <!--  <th>Ordenar</th> -->


                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ordenes as $orden):?>
                        <tr>
                            <td><?=$orden->ID?></td>
                            <td>
                                <?php foreach($orden->PRODUCTOS as $producto):?>
                                    <p><?=$producto->NOMBRE?></p>
                                <?php endforeach; ?>
                            </td>
                            <td>
                                <?php foreach($orden->PRODUCTOS as $producto):?>
                                    <p><?=$producto->CANTIDAD?></p>
                                <?php endforeach; ?>
                            </td>
                            <td>
                                <p>$<?=$orden->TOTAL?></p>
                            </td>
                            <td><?=$orden->FECHA?></td>
                            <td>
                                <a href='./orden?orden=<?=$orden->ID?>' class="default-btn"> Ver orden </a>
                            </td>
                            <!-- <td>
                                <button  class="default-btn">
                                Volver a Ordenar
                                </button>
                            </td> -->
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else:?>

                    <h5 class="text-center">Aún no tienes pedidos registrados...</h5>

                <?php endif;?>
        </div>
        
</section>

<script>
  <?php if($edicion_ok): ?>     
    var alerta = {
        titulo: "Excelente!",
        texto: "Datos actualizados",
        icono: "success",
        completar: function(result) {}
    };
  <?php elseif(!empty($edit_usu_error)): ?>  
    var alerta = {
        titulo: "¡Atención!",
        texto: "<?= $edit_usu_error ?>",
        icono: "error",
        completar: function(result) {}
    };
  <?php endif; ?>
  window.onload = function () { 
  Swal.fire({
      title: alerta.titulo,
      html: alerta.texto,
      icon: alerta.icono,
      // comfirmButtonText: "Ok"
  }).then(alerta.completar);
  }
</script>
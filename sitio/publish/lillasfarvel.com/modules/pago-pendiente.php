<?php
$id = str_replace("orden-", "", $_REQUEST["external_reference"]);
$data = json_encode(array(
    'ID'=> $id,
    'STATUS'=>"pago pendiente",
    'NOTAS_STATUS'=>'El pago quedó pendiente en mercadopago [actualizado por el sistema]'
));
$opts = [
    "http" => [
      "method" => "PUT",
      "header" => 
      "token: ".$token." \r\n",
      'content'   =>  $data
    ]
];
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver.'/public/ecommerce/orden/status/', false, $context);

?>

<div class="main-container text-center error-404 not-found" style="margin-top: 50px;">
    <div class="container" style="border: 2px solid #d6c792; padding: 105px; border-radius: 10px;">
        <h1 class="title">Pago pendiente</h1>
        <p class="subtitle">Tu pago está siendo procesado, en cuando tengamos confirmación de la institución financiera nos pondremos en contacto contigo</p>
        <!-- .page-content -->
        <a href="." class="btn btn-primary" style="background-color: #d6c792; border-color: #d6c792;">Ir al inicio</a>
    </div>
</div>
<?php

if (!isset($_REQUEST["orden"])) {
  echo  "<script>window.location.replace('./inicio');</script>";
}
$opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
];

function decryptData($data) {
  $decryptedData = base64_decode($data);
  return $decryptedData;
}
$datosDesencriptados = decryptData($_REQUEST["orden"]);
echo '<script> var id = "'.$datosDesencriptados.'"</script>' ;

$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
$config = json_decode($response, true);

$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/nutrifit/reservacion/by_id/?id=' . $datosDesencriptados, false, $context); //Orden 
$orden = $response;
$reservaciones = json_decode($orden, true)['data'];
// echo $datosDesencriptados;
// print_r($reservaciones);
$isPaquete = false;
// if($reservaciones)
if($reservaciones[0]["CUPON"] != null){
  $isPaquete = true;
}

$newArray = [];
foreach ($reservaciones as $item) {
  // echo $item['CUPON'];
    $idEntrenador = $item['ID_ENTRENADOR'];
    // Verificar si el entrenador ya existe en el nuevo arreglo
    $entrenadorExistente = false;
    foreach ($newArray as &$newItem) {
        if ($newItem['ID_ENTRENADOR'] === $idEntrenador) {
            $entrenadorExistente = true;
            $newItem['CANTIDAD']++;
            break;
        }
    }
    // Si no existe, agregarlo al nuevo arreglo
    if (!$entrenadorExistente) {
        $newArray[] = [
            'ID' => $item['ID'],
            'ID_ENTRENADOR' => $idEntrenador,
            'NOMBRE_ENTRENADOR' => $item['NOMBRE_ENTRENADOR'],
            'FECHA' => $item['FECHA'],
            'STATUS' => $item['STATUS'],
            'COSTO' => $item['COSTO'],
            'HORARIO' => $item['HORARIO'],
            'CANTIDAD' => 1
        ];
    }
}

// SDK de Mercado Pago
require '../../functions/vendor/autoload.php';

// Agrega credenciales
MercadoPago\SDK::setAccessToken($config[AccessToken][VALUE]);

// Crea un objeto de preferencia
$preference = new MercadoPago\Preference();

$array_reservaciones_mercadopago = array();
for ($i = 0; $i < count($newArray); $i++) {
    // Crea un ítem en la preferencia
    $item = new MercadoPago\Item();
    $title = "Consulta con ".$newArray[$i]["NOMBRE_ENTRENADOR"];
    $item->title = $title;
    $item->quantity = $newArray[$i]["CANTIDAD"];
    $costo = ($newArray[$i]["COSTO"] <= 0) ? 200.00 : $newArray[$i]["COSTO"];
    $item->unit_price = $costo;
    array_push($array_reservaciones_mercadopago, $item);
}

$preference->payment_methods = array(
    "excluded_payment_types" => array(
        array("id" => "ticket"),
        array("id" => "atm")
    ),
    "excluded_payment_methods" => array(
        array("id" => "oxxo"),
        array("id" => "mercadopagocard")
    ),
);

$preference->external_reference = "orden-" . $_REQUEST["orden"];
$preference->items = $array_reservaciones_mercadopago;
$preference->back_urls = array(
    "success" => $config[PaymentSuccessLink][VALUE] . "?orden=" . $_REQUEST["orden"],
    "failure" => $config[PaymentFailureLink][VALUE] . "?orden=" . $_REQUEST["orden"],
    "pending" => $config[PaymentPendingLink][VALUE] . "?orden=" . $_REQUEST["orden"]
    // "success" => "https://dev.clevertechnology.com.mx/dev/juanca/clevercloud/sitio/publish/nutrifit.com/pago-exitoso" . "?orden=" . $_REQUEST["orden"],
    // "failure" => "https://dev.clevertechnology.com.mx/dev/juanca/clevercloud/sitio/publish/nutrifit.com/pago-fallido" . "?orden=" . $_REQUEST["orden"],
    // "pending" => "https://dev.clevertechnology.com.mx/dev/ajuancalan/clevercloud/sitio/publish/nutrifit.com/pago-pendiente" . "?orden=" . $_REQUEST["orden"]
);
$preference->auto_return = "approved";
// $preference->notification_url = $global_apiserver . "/webhook/mp_ecommerce/notificaciones/" . $orden_de_compra["NOTIFICACION"] . "/";
$preference->save();
?>

<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg1" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CURSOS"]["curs-bannPrin-imagen"][0]; ?>);">
  <div class="container">
    <div class="page-banner-content-two">
      <h2>Consultas</h2>
      <ul>
        <li><a href="<?=$ref_rel;?>inicio">Inicio</a></li>
        <li>Consultas</li>
      </ul>
    </div>
  </div>
</div>
<!-- End Page Banner Area -->

<!-- Start Consultas Area -->
<section class="courses-details-area mb-5">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12" >
        <div class="courses-details-desc">
          <ul class="nav nav-tabs tabs-consultas" id="myTab" role="tablist">
            <li class="nav-item">
              <a class="nav-link" id="agendar-consulta-tab" data-bs-toggle="tab" href="#agendar-consulta" role="tab" aria-controls="agendar-consulta">1. Agenda tu Consulta</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="mis-datos-tab" data-bs-toggle="tab" href="#mis-datos" role="tab" aria-controls="mis-datos">2. Mis Datos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" id="pago-tab" data-bs-toggle="tab" href="#pago" role="tab" aria-controls="pago" aria-selected="true">3. Pago</a>
            </li>
          </ul>
          <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active consultas-online-form" id="pago" role="tabpanel">
              <h5>Tu reservación</h5>
              <div class="">
                <table class="styled-table table-custom">
                  <thead>
                    <tr>
                      <th>Entrenador</th>
                      <th>Fecha</th>
                      <th>Horario</th>
                      <?php if(!$isPaquete) echo '<th>Costo</th>';  ?>
                      <!-- <?php //if($isPaquete) echo '<th></th>';  ?> -->
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $tablaHTML = '';
                      $total_reservacion = 0;
                      foreach ($reservaciones as $reservacion) {
                        $NOMBRE_ENTRENADOR = (!$reservacion['NOMBRE_ENTRENADOR']) ? "Sin seleccionar" : $reservacion['NOMBRE_ENTRENADOR'];
                        $FECHA = $reservacion['FECHA'];
                        if($FECHA === "0000-00-00"){
                          $FECHA = "Sin especificar";
                        }else{
                          $FECHA = "<script>document.write(new Date('$FECHA').toLocaleDateString('es-ES', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }));</script>";
                        }
                        $HORARIO = ($reservacion['HORARIO'] !== "00:00 - 00:00") ? $reservacion['HORARIO'] : "Sin especificar";

                        $tablaHTML .= '
                          <tr>
                            <td>' . $NOMBRE_ENTRENADOR . '</td>
                            <td>' . $FECHA . '</td>
                            <td>' . $HORARIO . '</td>
                          ';
                        if(!$isPaquete) $tablaHTML .= '<td>$ ' . $reservacion['COSTO'] . '</td>';
                        $tablaHTML .= '</tr>';
                        $total_reservacion += floatval($reservacion['COSTO']);
                      }
                      $total_reservacion = number_format($total_reservacion, 2);
                      if($isPaquete) $total_reservacion = 600.00;
                      echo $tablaHTML;
                      $colspan = 2;
                      if($isPaquete) $colspan = 1;
                    ?>
                    <!-- and so on... -->
                  </tbody>
                  <tfoot>
                    <tr class="order-total">
                      <td colspan="<?= $colspan; ?>"></td>
                      <td class="text-end" style="font-weight: bold;">Total</td>
                      <td class="">$ <?php echo $total_reservacion; ?></td>
                    </tr>
                    <!-- <tr>
                      <td style="font-weight: bold;">Envío</td>
                      <td colspan="2"></td>
                      <td class="">$ -</td>
                    </tr> -->
                    <tr>
                      <td colspan="<?= $colspan; ?>"></td>
                      <td class="text-end" style="font-weight: bold;">Método de pago</td>
                      <td class="">MercadoPago</td>
                    </tr>
                    <!-- <tr style="border-bottom: 2px solid #198754 !important;">
                      <td colspan="2"></td>
                      <td style="font-weight: bold;">Estatus</td>
                      <td class="text-success fw-bold">Pagado</span></td>
                    </tr> -->
                  </tfoot>
                </table>
              </div>
              <div class="d-flex justify-content-end acciones-consulta mt-3" style="margin-top: 80px !important;">
                <a href="#" class="default-btn btn-previous" @click="cancelar_reserva">Cancelar</a>
                <a href="<?php echo $preference->init_point; ?>" class="default-btn btn-next">Proceder al pago</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Consultas Area -->

<style>
.disabled{
  background: #fff;
  border: 1px solid #fe5642;
  color: #fe5642 !important;
  cursor: default;
}
.disabled{
  background: #fff !important;
  border: 1px solid #fe5642 !important;
  color: #fe5642 !important;
}
</style>
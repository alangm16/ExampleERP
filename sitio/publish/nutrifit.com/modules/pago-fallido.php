<?php 

if(!isset($_REQUEST["orden"])) {
    echo    "<script>window.location.replace('./inicio');</script>";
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
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/nutrifit/reservacion/by_id/?id=' . $datosDesencriptados, false, $context);
$orden = $response;
$reservaciones = json_decode($orden, true)['data'];

$isPaquete = false;
// if($reservaciones)
if($reservaciones[0]["CUPON"] != null){
  $isPaquete = true;
}

// $context = stream_context_create($opts);
$STATUS = "rechazado";
$response = file_get_contents($global_apiserver . '/public/nutrifit/update_status_consulta/?status=' . $STATUS."&id=".$datosDesencriptados, false, $context);
// print_r($response);

echo "<script>localStorage.removeItem('NUTRIFIT_IDS');</script>";
?>

<style>
    .tbl-detalle-pedido h2{
        margin-top: 30px;
        margin-bottom: 20px;
        font-size: 25px;             
    }

    .tbl-detalle-pedido .tbl-detalle-pedido-cab{
        font-size: 23px;        
    }
</style>

<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg1" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CURSOS"]["curs-bannPrin-imagen"][0]; ?>);">
  <div class="container">
    <div class="page-banner-content-two">
      <h2>Pago Rechazado</h2>
      <ul>
        <li><a href="<?=$ref_rel;?>inicio">Inicio</a></li>
        <li>Pago rechazado</li>
      </ul>
    </div>
  </div>
</div>
<!-- End Page Banner Area -->
<!-- checkout area start -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="bill-payment-wrap">
        <h5 class="w-100 text-center">Datos generales </h5>
        <div class="style-2">
          <div class="row">
            <div class="col-md-12">
              <span class="label">Nombre: <Strong><?= $reservaciones[0]["NOMBRE_CLIENTE"] ?></Strong></span>
            </div>                            
            <div class="col-md-12">
              <span>Contacto: <strong>
                <span class="woocommerce-Price-amount amount">
                  <bdi>
                    <span class="woocommerce-Price-currencySymbol"></span><?= $reservaciones[0]["TELEFONO_CLIENTE"] . " / " . $reservaciones[0]["EMAIL_CLIENTE"] ?>
                  </bdi>
                </span></strong>
              </span>                                 
            </div>
            <div class="col-md-12 tbl-detalle-pedido">
            <h2 class="text-center">Detalles de las reservas</h2>
            <table class="styled-table table-custom">
              <thead>
                <tr>
                  <th>Consulta</th>
                  <th>Entrenador</th>
                  <th>Fecha</th>
                  <th>Horario</th>
                  <?php if(!$isPaquete) echo '<th>Costo</th>';  ?>
                </tr>
              </thead>
              <tbody>
                <?php
                  $tablaHTML = '';
                  $total_reservacion = 0;
                  $contador = 1;
                  $colspan = (!$isPaquete) ? '3' : '2';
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
                        <td>' . $contador . '</td>
                        <td>' . $NOMBRE_ENTRENADOR . '</td>
                        <td>' . $FECHA . '</td>
                        <td>' . $HORARIO . '</td>
                    ';
                    if(!$isPaquete) $tablaHTML .= '<td>$ ' . $reservacion['COSTO'] . '</td>';
                    $tablaHTML .= "</tr>";
                    $total_reservacion += floatval($reservacion['COSTO']);
                    $contador++;
                  }
                  $total_reservacion = number_format($total_reservacion, 2);
                  if($total_reservacion <= 0) $total_reservacion = 600.00;
                  echo $tablaHTML;
                ?>
                <!-- and so on... -->
              </tbody>
              <tfoot>
                <tr>
                  <td style="font-weight: bold;">Total</td>
                  <td colspan="<?= $colspan; ?>"></td>
                  <td class="">$ <?php echo $total_reservacion; ?></td>
                </tr>
                <!-- <tr>
                  <td style="font-weight: bold;">Envío</td>
                  <td colspan="2"></td>
                  <td class="">$ -</td>
                </tr> -->
                <tr>
                  <td style="font-weight: bold;">Método de pago</td>
                  <td colspan="<?= $colspan; ?>"></td>
                  <td class="">MercadoPago</td>
                </tr>
                <tr style="border-bottom: 2px solid #DC3545 !important;">
                  <td style="font-weight: bold;">Estatus</td>
                  <td colspan="<?= $colspan; ?>"></td>
                  <td class="text-danger fw-bold">Rechazado</span></td>
                </tr>
              </tfoot>
            </table>
            <br>
            <div>
              <div class="text-end">
                <a class="default-btn btn-next" href="./inicio"> Regresar a inicio</a>
              </div>
            </div>
            <br>
          </div>                             
        </div>
      </div>
    </div>
  </div>             
</div>

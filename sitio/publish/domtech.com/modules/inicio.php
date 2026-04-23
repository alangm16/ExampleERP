<?php
$folio_RQ = @$_REQUEST["hash"];
?>
<?php
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/domtech/visitas_hash/?folio=' . $folio_RQ, false, $context);
$VISITAS = json_decode($response, true)["data"];
$STATUS = $VISITAS['STATUS'];
?>
<?php
/* $response = file_get_contents($global_apiserver.'/public/domtech/casa_id/?id='.$VISITAS['ID_CASA'], false, $context);
$CASA = json_decode($response, true)["data"];
$NUM_CASA=$CASA['NUMERO_DE_PREDIO'];
$PASEO=$CASA['PASEO']; */
?>


<div class="container py-5">
  <div class="row">
    <div class="col-lg-4">
      <div class="card mb-4">
        <div class="card-body text-center">
          <?php
          if ($STATUS == 'finalizada') {
            echo '<img src="https://cdn-icons-png.flaticon.com/512/458/458594.png" alt="cross"
                  class="rounded-circle img-fluid" style="width: 150px;">';
            echo '<h5 class="my-3">La visita esta finalizada</h5>';
          } else if ($STATUS == 'agotada') {
            echo '<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/bc/Exclamation_yellow_flat_icon.svg/1024px-Exclamation_yellow_flat_icon.svg.png" alt="exclamation"
                class="rounded-circle img-fluid" style="width: 150px;">';
            echo '<h5 class="my-3">La visita esta agotada</h5>';
          } else if ($STATUS == 'activa') {
            echo '<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c6/Sign-check-icon.png/800px-Sign-check-icon.png" alt="check"
                class="rounded-circle img-fluid" style="width: 150px;">';
            echo '<h5 class="my-3">La visita esta activa</h5>';
          }
          ?>
          <p class="text-muted mb-2">No. de Casa: <?= $VISITAS['NUMERO_CASA'] ?></p>
          <p class="text-muted mb-2">Hora de entrada: <?= substr($VISITAS['FECHA_ENTRADA'], 10) ?></p>
          <p class="text-muted mb-2">Paseo: <span style="text-transform: capitalize;"><?= $VISITAS['PASEO'] ?></span></p>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card mb-4">
        <div class="card-body">
          <div class="row">
            <div class="col-sm-3">
              <p class="mb-0">Numero de Casa:</p>
            </div>
            <div class="col-sm-9">
              <p class="text-muted mb-0"><?= $VISITAS['NUMERO_CASA'] ?></p>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <p class="mb-0">Dirección:</p>
            </div>
            <div class="col-sm-9">
              <p class="text-muted mb-0"><?= $VISITAS['PASEO'] ?>, No.<?= $VISITAS['NUMERO_CASA'] ?> </p>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <p class="mb-0">Fecha de entrada:</p>
            </div>
            <div class="col-sm-9">
              <p class="text-muted mb-0"><?= $VISITAS['FECHA_ENTRADA'] ?></p>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-sm-3">
              <p class="mb-0">Status:</p>
            </div>
            <div class="col-sm-9">
              <p class="text-muted mb-0"><span style="text-transform: capitalize;"><?= $VISITAS['STATUS'] ?></span></p>
            </div>
          </div>
        </div>
      </div>
      <!-- ARCHIVES JS -->
      <script src="inicio.js"></script>
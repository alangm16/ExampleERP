<?php
   //Obtener el id de pago
  require_once("../../functions/vendor/paypallib/vendor/autoload.php");
  $id = str_replace("inscripcion-", "", $_REQUEST['external_reference']);
  $order_id = $_GET['token'] ?? null;

  $data = array(
    'inscripcion' => $id
  );
  $opts = [
    "http" => [
      "method" => "GET",
      "header" => "token: " . $token . " \r\n"
    ]
  ];

  $context = stream_context_create($opts);
  $reponse = file_get_contents($global_apiserver . '/public/cursos/inscripcion/usuario/?' . http_build_query($data), false, $context);
  $orden_de_compra = json_decode($reponse);

  if($orden_de_compra->response != "success" || empty($orden_de_compra->data) || $orden_de_compra->data->TOTAL === null) 
  {
    $reponse = file_get_contents($global_apiserver . '/public/webinars/inscripcion/usuario/?' . http_build_query($data), false, $context);
    $orden_de_compra = json_decode($reponse);
  }

  $reponse = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
  $config = json_decode($reponse, true);
  $pagina_exitosa = $config["PaymentSuccessLinkPaypal"]["VALUE"]."?external_reference=inscripcion-".$id;
  $pagina_pendiente = $config["PaymentPendingLinkPaypal"]["VALUE"]."?external_reference=inscripcion-".$id;
  $pagina_error = $config["PaymentFailureLinkPaypal"]["VALUE"]."?external_reference=inscripcion-".$id;

  if($orden_de_compra->response == "success")
  {
    $precio_total = $orden_de_compra->data->TOTAL;
  }
  else
  {
    $precio_total = 0;
  }


  $client_id = $config["PaypalClientID"]["VALUE"];
  $cliente_secret = $config["PaypalClientSecret"]["VALUE"];
  if($_SERVER['HTTP_HOST'] === 'foodforlifeinstitute.com')
  {
    $env_class = '\\PayPalCheckoutSdk\\Core\\ProductionEnvironment';
  }
  else
  {
    $env_class = '\\PayPalCheckoutSdk\\Core\\SandboxEnvironment';
  }
  $environment = new $env_class($client_id, $cliente_secret);
  $client_class = '\\PayPalCheckoutSdk\\Core\\PayPalHttpClient';
  $client = new $client_class($environment);

  if($order_id)
  {
    try
    {
      $request_class = '\\PayPalCheckoutSdk\\Orders\\OrdersCaptureRequest';
      $capture_request = new $request_class($order_id);
      $capture_request->prefer('return=representation');
      $capture_response = $client->execute($capture_request);

      if(isset($capture_response->result->status) && $capture_response->result->status === 'COMPLETED')
      {
        $capture_id = null;
        if(isset($capture_response->result->purchase_units[0]->payments->captures[0]->id))
        {
          $capture_id = $capture_response->result->purchase_units[0]->payments->captures[0]->id;
        }
      }
    }
    catch(Exception $e)
    {
      $data = [
                "codigo" => "PAY-0000026",
                "descripcion" => "Error al capturar el pago",
                "ruta_servicio" => "pago-confirmacion.php",
                "ubicacion_archivo" => "pago-confirmacion.php",
                "usuario_incidencia" => $USUARIO
              ];

      $context = stream_context_create($opts);
      $reponse = file_get_contents($global_apiserver . '/public/nodum/soporte_log_errores/', false, $context);
      $orden_de_compra = json_decode($reponse);
    }
  }
?>

<section class="pago-confirmacion-hero-pp">
    <div class="pp-hero-content">
        <div class="pp-brand-top">
            <img src="https://www.paypalobjects.com/webstatic/icon/pp258.png" alt="PayPal" height="64">
        </div>
        <div class="pp-hero-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="pp-hero-title">Validando tu pago con PayPal</h1>
        <div class="pp-hero-subtitle">Tú pagaste <b>$<?= number_format($precio_total, 2) ?> MXN</b> para Food for Life Institute</div>
        <div class="pp-hero-info">Estamos validando tu pago con PayPal. Este proceso puede tardar unos segundos.</div>
        <div class="pago-confirmacion-redireccion-pp">
            Te redirigiremos automáticamente cuando la validación termine en <span id="contador">30</span> segundos. <a href="#" id="link_ir_ahora" class="pago-confirmacion-link-pp is-disabled" aria-disabled="true">Ir ahora</a>
        </div>
        <div class="pago-confirmacion-progress-pp">
            <div class="pago-confirmacion-progress-bar-pp" id="pp_bar"></div>
        </div>
        <div class="pp-hero-actions">
            <a href="#" id="btn_continuar" class="pp-cta-btn is-disabled" aria-disabled="true">Continuar</a>
        </div>
    </div>
</section>

<script>
    let contador = 30;
    const span_contador = document.getElementById('contador');
    const pagina_exito = <?= json_encode($pagina_exitosa) ?>;
    const pagina_pendiente = <?= json_encode($pagina_pendiente) ?>;
    const pagina_error = <?= json_encode($pagina_error) ?>;
    const link_ir_ahora = document.getElementById('link_ir_ahora');
    const btn_continuar = document.getElementById('btn_continuar');
    const api_server = <?= json_encode($global_apiserver) ?>;
    const api_token = <?= json_encode($token) ?>;
    const external_reference = <?= json_encode($_REQUEST['external_reference'] ?? '') ?>;
    let pagina_destino = pagina_exito;
    
    function habilitarAcciones(){
        link_ir_ahora.classList.remove('is-disabled');
        link_ir_ahora.setAttribute('href', pagina_destino);
        link_ir_ahora.removeAttribute('aria-disabled');
        btn_continuar.classList.remove('is-disabled');
        btn_continuar.setAttribute('href', pagina_destino);
        btn_continuar.removeAttribute('aria-disabled');
    }

    function verificarEstatus(){
        if(!external_reference){
            return;
        }
        const xhr = new XMLHttpRequest();
        const url = api_server + '/public/cursos/inscripcion/status_actual/?external_reference=' + encodeURIComponent(external_reference);
        xhr.open('GET', url, true);
        xhr.setRequestHeader('token', api_token);
        xhr.onreadystatechange = function(){
            if(xhr.readyState === 4){
                try {
                    const resp = JSON.parse(xhr.responseText || '{}');
                    if(resp && resp.response === 'success'){
                        if(resp.status === 'pagada'){
                            pagina_destino = pagina_exito;
                        } else if(resp.status === 'pendiente'){
                            pagina_destino = pagina_pendiente;
                        } else {
                            pagina_destino = pagina_error;
                        }
                        link_ir_ahora.setAttribute('href', pagina_destino);
                        btn_continuar.setAttribute('href', pagina_destino);
                    }
                } catch(e){}
            }
        };
        xhr.send();
    }
    const interval = setInterval(() => {
        contador--;
        span_contador.textContent = contador;
        if(contador <= 5){
            verificarEstatus();
        }
        if(contador <= 0){
            clearInterval(interval);
            habilitarAcciones();
            window.location.href = pagina_destino;
        }
    }, 1000);
</script>
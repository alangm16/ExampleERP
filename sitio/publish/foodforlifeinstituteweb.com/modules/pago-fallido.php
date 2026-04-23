<?php
$id = str_replace("inscripcion-", "", $_REQUEST['external_reference']);
$status = "pago rechazado";
$id_pago = isset($_REQUEST['token']) ? $_REQUEST['token'] : null;
$data = json_encode(array(
    'ID' => $id,
    'STATUS' => $status,
    'ID_PAGO' => $id_pago,
));
$opts = [
    "http" => [
        "method" => "PUT",
        "header" =>
        "token: " . $token . " \r\n",
        'content' => $data
    ]
];
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver . '/public/webinars/inscripcion/pago_rechazado/', false, $context);
?>

<script>
    let params = new URLSearchParams(location.search);
    var contract = params.get('external_reference');
</script>

<!-- Feature section start -->
<section class="feature section-padding pb-0" style="padding-top: 180px; padding-bottom: 150px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-7">
                <div class="section-heading center-heading" style="display: inline-grid;">
                    <div style="text-align: center; margin-bottom: 25px;">
                        <div style="background-color: #FEF2F2; width: 80px; height: 80px; border-radius: 50%; margin: auto; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 16 16">
                                <path fill="#F87171" fill-rule="evenodd" d="M8.6 1c1.6.1 3.1.9 4.2 2c1.3 1.4 2 3.1 2 5.1c0 1.6-.6 3.1-1.6 4.4c-1 1.2-2.4 2.1-4 2.4s-3.2.1-4.6-.7s-2.5-2-3.1-3.5S.8 7.5 1.3 6c.5-1.6 1.4-2.9 2.8-3.8C5.4 1.3 7 .9 8.6 1m.5 12.9c1.3-.3 2.5-1 3.4-2.1c.8-1.1 1.3-2.4 1.2-3.8c0-1.6-.6-3.2-1.7-4.3c-1-1-2.2-1.6-3.6-1.7c-1.3-.1-2.7.2-3.8 1S2.7 4.9 2.3 6.3c-.4 1.3-.4 2.7.2 4q.9 1.95 2.7 3c1.2.7 2.6.9 3.9.6M7.9 7.5L10.3 5l.7.7l-2.4 2.5l2.4 2.5l-.7.7l-2.4-2.5l-2.4 2.5l-.7-.7l2.4-2.5l-2.4-2.5l.7-.7z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <h3 style="text-align: center; color:#748274">Tuvimos un problema al procesar tu pago</h3>
                    <span class="subheading p-2" style="text-align: center; display: block; color: #4C5664;">No pudimos procesar correctamente tus datos para hacer el cargo de la
                        compra. Por favor revisa tus datos y vuelve a intentarlo</span>
                    <!--<div class="d-flex justify-content-center my-3 linea-decorativa fallido">
                        <span class="barra clara"></span>
                        <span class="barra central"></span>
                        <span class="barra clara"></span>
                    </div> -->
                    <div class="col-lg-12 d-flex justify-content-center p-4">
                        <div class="mb-4 ">
                            <a type="button" class="btn btn-main" href="./inicio"
                                style="background-color: #748274; color: white; padding: 10px 60px; border-radius: 30px;height: 40px; align-items: center; display: flex;" value=" Ir al inicio"> Ir al inicio </a>
                        </div>
                    </div>
                    <span class="subheading p-2" style="text-align: center; margin-bottom: 40px; display: block; color: #4C5664;">Si el problema persiste, puedes contactarnos para obtener ayuda</span>
                </div>
            </div>
        </div>
</section>
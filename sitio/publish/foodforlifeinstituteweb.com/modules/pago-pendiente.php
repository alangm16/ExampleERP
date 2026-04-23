<?php
$id = str_replace("inscripcion-", "", $_REQUEST['external_reference']);
$data = json_encode(array(
    'ID' => $id,
    'STATUS' => "pendiente"
));
$opts = [
    "http" => [
        "method" => "PUT",
        "header" =>
            "token: " . $token . " \r\n",
        'content' => $data
    ]
];
//var_dump($data);
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver . '/public/webinars/inscripcion/status/', false, $context);
//var_dump($reponse);
?>
<!-- Feature section start -->
<section class="feature section-padding pb-0" style="padding-top: 180px; padding-bottom: 350px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-7">
                <div class="section-heading center-heading" style="display: inline-grid;">
                    <div style="text-align: center; margin-bottom: 25px;">
                        <div style="background-color: #FEF9C3; width: 80px; height: 80px; border-radius: 50%; margin: auto; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"><g fill="none" stroke="#CA8A04" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m15 16l-2.414-2.414A2 2 0 0 1 12 12.172V6"/></g></svg>
                        </div>
                    </div>
                    <h3 style="text-align: center; color:#748274">Pago pendiente</h3>
                    <span class="subheading p-2" style="text-align: center; display: block; color: #4C5664;">Tu pago está siendo procesado, en cuando tengamos confirmación de la institución financiera nos pondremos en contacto contigo</span>
                    <!--<div class="d-flex justify-content-center my-3 linea-decorativa pendiente">
                        <span class="barra clara"></span>
                        <span class="barra central"></span>
                        <span class="barra clara"></span>
                    </div>-->
                    <div class="col-lg-12 d-flex justify-content-center p-4">
                        <div class="mb-4 ">
                            <a type="button" class="btn btn-main" href="./inicio"
                                style="background-color: #748274; color: white; padding: 10px 60px; border-radius: 30px; height: 40px; align-items: center; display: flex;" value=" Ir al inicio"> Ir al inicio </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
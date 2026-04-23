<?php
$id = str_replace("inscripcion-", "", $_REQUEST['external_reference']);
$data = json_encode(array(
    'ID' => $id,
    'STATUS' => "pago pendiente"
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
<section class="feature section-padding pb-0">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-7">
                <div class="section-heading center-heading" style="display: inline-grid;">
                    <h3>Pago pendiente</h3>
                    <span class="subheading p-2 ">Tu pago está siendo procesado, en cuando tengamos confirmación de la
                        institución financiera nos pondremos en contacto contigo</span>
                    <div class="col-lg-12 d-flex justify-content-center p-4">
                        <div class="mb-4 ">
                            <a type="button" class="btn btn-main" href="./inicio"
                                style="color: white;    width: max-content;" value=" Ir al inicio"> Ir al inicio </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
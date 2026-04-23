<?php
$id = $_REQUEST["id"];
$data = json_encode(array(
    'ID' => $id,
    'STATUS' => "pagada"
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
//$reponse = file_get_contents($global_apiserver.'/public/webinars/inscripcion/status/', false, $context);
// var_dump($reponse);
?>
<script>
    var id_pago = `<?= $id; ?>`;
</script>
<script>
    var global_apiserver = `<?= $global_apiserver; ?>`;
    var repo = `<?= $global_public_repo; ?>`;
</script>
<!-- Feature section start -->
<section class="feature section-padding pb-0" id="vue-content">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-7">
                <div class="section-heading center-heading" style="display: inline-grid;">
                    <h3>Inscripción Exitosa</h3>
                    <span class="subheading">Tu cupón fue aplicado con éxito, recibirás tu acceso al curso</span>
                    <span class="subheading mt-5 font-size-2">Es necesario que ingreses al grupo de WhatsApp para
                        continuar</span>
                    <div class="col-lg-12 d-flex justify-content-center">
                        <div class="my-4 ">
                            <a type="button" class="btn btn-main" :href="pago.LINK_WHATSAPP"
                                @click="whatsappWeb = true, actualizarWhatsapp()"
                                style="color: white; width: max-content;" target="_blank"><i
                                    class="fab fa-whatsapp"></i> WhatsApp Web</a>
                            <a type="button" class="btn btn-main" data-toggle="modal" data-target="#qr-modal"
                                @click="whatsappQR = true, actualizarWhatsapp()"
                                style="color: white; width: max-content;"><i class="fab fa-whatsapp"></i> Escanear
                                QR</a>
                        </div>
                    </div>
                    <div v-if="whatsappWeb || whatsappQR" class="col-lg-12 d-flex justify-content-center">
                        <div class="my-2">
                            <input type="checkbox" id="confirm-checkbox" v-model="validarWhatsApp">
                            <label for="confirm-checkbox">Confirmo que ya estoy en el grupo de WhatsApp</label>
                        </div>
                    </div>
                    <div class="col-lg-12 d-flex justify-content-center">
                        <div class="my-2">
                            <?php if (!isset($_SESSION['CREATED'])): ?>
                                <a type="button" class="btn btn-main" href="./login"
                                    style="color: white; width: max-content;"> Iniciar sesión </a>
                            <?php else: ?>
                                <a type="button" :class="{ 'btn btn-main': true, 'disabled': !validarWhatsApp }"
                                    href="./bienvenida-inicio&email=<?php echo $email; ?>#documentos"
                                    style="color: white; width: max-content;">Ver curso</a>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="qr-modal" tabindex="-1" role="dialog" aria-labelledby="qr-modal-titulo"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qr-modal-titulo">Escanea el QR con tu celular</h5>
                </div>
                <div class="modal-body text-center">
                    <img v-bind:src="repo + '/' + pago.QR_WHATSAPP" alt="Qr WhatsApp">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-main" data-dismiss="modal">Listo</button>
                </div>
            </div>
        </div>
    </div>
</section>
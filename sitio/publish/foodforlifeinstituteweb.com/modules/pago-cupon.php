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
<section class="feature section-padding pb-0" id="vue-content" style="padding-top: 180px; padding-bottom: 50px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-7">
                <div class="section-heading center-heading d-flex flex-column" style="display: inline-grid;">
                    <div style="text-align: center; margin-bottom: 25px;">
                        <div style="background-color: #DCFCE7; width: 80px; height: 80px; border-radius: 50%; margin: auto; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"><g fill="none" stroke="#16A34A" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"><path d="m9 8.806l3.562 3.94a.788.788 0 0 0 1.206-.055L21 3"/><path d="M21 12a9 9 0 1 1-9-9"/></g></svg>
                        </div>
                    </div>
                    <h3 class="titulo-pago">Inscripción Exitosa</h3>
                    <span class="subheading subtitulo-pago">Tu cupón fue aplicado con éxito, recibirás tu acceso al curso</span>
                    <span class="subheading mt-4 font-size-2" style="text-align: center; display: block; color: #4C5664;">Es necesario que ingreses al grupo de WhatsApp para
                        continuar</span>
                    <div class="col-lg-12 d-flex justify-content-center botones-pago">
                        <div>
                            <a type="button" class="btn btn-main btn-pago" :href="pago.LINK_WHATSAPP"
                                @click="whatsappWeb = true, actualizarWhatsapp()"
                                style="background-color: #748274; color: white;" target="_blank"><i
                                    class="fab fa-whatsapp"></i> WhatsApp Web</a>
                        </div>
                        <div>
                           <a type="button" class="btn btn-main btn-pago"
                            @click="showModal = true; whatsappQR = true; actualizarWhatsapp()" 
                            style="border: 2px solid #748274; color: #748274;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><g fill="none" stroke="#748274" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3m5 0v.01M12 7v3a2 2 0 0 1-2 2H7m-4 0h.01M12 3h.01M12 16v.01M16 12h1m4 0v.01M12 21v-1"/></g></svg> Escanear QR
                            </a>
                        </div>
                    </div>
                    <div v-if="whatsappWeb || whatsappQR" class="col-lg-12 d-flex justify-content-center">
                        <div class="my-3 d-flex align-items-center gap-2">
                            <input type="checkbox" id="confirm-checkbox" v-model="validarWhatsApp">
                            <label for="confirm-checkbox" class="mb-0">Confirmo que ya estoy en el grupo de WhatsApp</label>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center my-3 linea-decorativa exitoso">
                        <span class="barra clara"></span>
                        <span class="barra central"></span>
                        <span class="barra clara"></span>
                    </div>
                    <div class="col-lg-12 d-flex justify-content-center p-4">
                        <div class="my-2">
                            <?php if (!isset($_SESSION['CREATED'])): ?>
                                <a type="button" class="btn-main btn-iniciar" href="./login"
                                    > Iniciar sesión </a>
                            <?php else: ?>
                                <a type="button" :class="{ 'btn-main btn-iniciar': true, 'disabled': !validarWhatsApp }"
                                    href="./aula/bienvenida-inicio&email=<?php echo $email; ?>#documentos"
                                    style="background-color: #748274; color: white;">Ver curso</a>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="qr-modal" v-if="showModal" role="dialog" aria-labelledby="qr-modal-titulo" aria-hidden="false" style="position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center;">
        <div style="background: white; padding: 20px; max-width: 400px; width: 90%; border-radius: 5px;">
            <div>
            <h5 id="qr-modal-titulo">Escanea el QR con tu celular</h5>
            <hr style="margin: 15 0 15px;">
            </div>
            <div style="text-align: center; margin: 55px 0;">
            <img :src="repo + '/' + pago.QR_WHATSAPP" alt="Qr WhatsApp" style="max-width: 100%; height: auto;">
            </div>
            <hr style="margin: 15 0 15px;">
            <div style="text-align: right;">
            <button type="button" class="btn btn-main" @click="showModal = false" style="background-color: #748274; color: white; padding: 10px 40px; border-radius: 20px; height: 30px; align-items: center; display: inline-flex;">Listo</button>
            </div>
        </div>
    </div>
</section>
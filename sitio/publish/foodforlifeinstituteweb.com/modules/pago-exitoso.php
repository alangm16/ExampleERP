<?php
// Obtener datos de orden
$id = str_replace("inscripcion-", "", $_REQUEST['external_reference']);
$order_id = $_GET['token'] ?? null;
?>
<script>
    var id_pago = `<?= $id; ?>`;
    var global_public_repo = `<?= $global_public_repo; ?>`;
</script>
<script>
    var global_apiserver = `<?= $global_apiserver; ?>`;
</script>
<!-- Feature section start -->
<section class="feature section-padding pb-0" id="vue-content" style="padding-top: 180px; padding-bottom: 150px;">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-7">
                <div class="section-heading center-heading d-flex flex-column" style="display: inline-grid;">
                    <div style="text-align: center; margin-bottom: 25px;">
                        <div class="icono-estado estado-exitoso icono-exitoso">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"><g fill="none" stroke="#16A34A" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"><path d="m9 8.806l3.562 3.94a.788.788 0 0 0 1.206-.055L21 3"/><path d="M21 12a9 9 0 1 1-9-9"/></g></svg>
                        </div>
                    </div>
                    <h3 class="titulo-pago">Pago realizado con éxito</h3>
                    <span class="subheading subtitulo-pago">Tu pago fue aprobado con éxito, recibiras tu acceso al curso
                        adquirido</span>
                    <div class="col-lg-12 d-flex justify-content-center botones-pago">
                        <div>
                            <a type="button" class="btn btn-main btn-pago" :href="pago2.LINK_WHATSAPP"
                                @click="whatsappWeb = true, actualizarWhatsapp()"
                                style="background-color: #748274; color: white;"
                                target="_blank"><i
                                    class="fab fa-whatsapp"></i> WhatsApp Web</a>
                        </div>
                        <div>
                            <a type="button" class="btn btn-main btn-pago" data-toggle="modal" data-target="#qr-modal"
                                @click="showModal = true; whatsappQR = true; actualizarWhatsapp()"
                                style="border: 2px solid #748274; color: #748274;"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><g fill="none" stroke="#748274" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3m5 0v.01M12 7v3a2 2 0 0 1-2 2H7m-4 0h.01M12 3h.01M12 16v.01M16 12h1m4 0v.01M12 21v-1"/></g></svg> Escanear
                                QR</a>
                        </div>
                    </div>
                    <div v-if="whatsappWeb || whatsappQR" class="col-lg-12 d-flex justify-content-center">
                        <div class="my-3 d-flex align-items-center gap-2">
                            <input type="checkbox" id="confirm-checkbox" v-model="validarWhatsApp">
                            <label for="confirm-checkbox" class="mb-0">Confirmo que ya estoy en el grupo de WhatsApp</label>
                        </div>
                    </div>
                    <!--<div class="d-flex justify-content-center my-3 linea-decorativa exitoso">
                        <span class="barra clara"></span>
                        <span class="barra central"></span>
                        <span class="barra clara"></span>
                    </div>-->
                    <div class="col-lg-12 d-flex justify-content-center p-4">
                        <div class="my-4">
                            <?php if (!isset($_SESSION['CREATED'])): ?>
                                <a type="button" class="btn-main btn-iniciar" href="./login"
                                     > Iniciar sesión </a>
                            <?php else: ?>
                                <a type="button" :class="{ 'btn-iniciar btn-main': true, 'disabled': !validarWhatsApp }"
                                    href="./tienda"
                                    style="background-color: #748274; color: white; padding: 10px 30px; border-radius: 20px;">Ver mas cursos</a>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="qr-modal" v-if="showModal" role="dialog" aria-labelledby="qr-modal-titulo" aria-hidden="false">
        <div class="modal-qr-content">
            <div>
                <h5 id="qr-modal-titulo">Escanea el QR con tu celular</h5>
                <hr>
            </div>
            <div style="text-align: center; margin: 55px 0;">
                <img v-bind:src="global_public_repo + '/' + pago2.QR_WHATSAPP" alt="Qr WhatsApp" style="max-width: 100%; height: auto;">
            </div>
             <hr>
            <div style="text-align: right;">
                <button type="button" class="btn btn-main" @click="showModal = false" style="background-color: #748274; color: white; padding: 10px 40px; border-radius: 20px; height: 30px; align-items: center; display: inline-flex;">Listo</button>
            </div>
        </div>
    </div>
</section>
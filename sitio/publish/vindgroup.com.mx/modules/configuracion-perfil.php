<?php
$usuario=$_SESSION['usuario'];
require 'validar_sesion.php';
?>
 <script>
    <?php echo 'var correo = "'.$usuario.'";'; ?>
    var global_apiserver = `<?=$global_apiserver;?>`;
</script>
<style>
    #backInicio{
        color: black;
    }
    #backInicio:hover{
        color: #fcca03;
    }
</style>
<section class="ls section_padding_top_50 section_padding_bottom_50" id="vue-content">
    <div class="container">
        <div class="row">
            <div class="row justify-content-center" style="color:black;">
                <div class="teaser_icon size_small">
                    <a href="<?php echo $ref_rel; ?>inicio" id="backInicio"><i class="rt-icon2-arrow-left-thick"></i>Regresar a inicio</a>
                </div>
                <h2>Configura tu perfil</h2>
                <div class="row">
                    <div class="col-sm-12 to_animate">
                        <div class="row fullwidth-form columns_padding_5">
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="contact-form-name">
                                        <label for="name">
                                            <span>Nombre</span>
                                        </label>
                                        <input type="text" aria-required="true" size="30" name="name" id="name" class="form-control" placeholder="Nombre" v-model="infoUsuario.NOMBRE">
                                    </p>
                                    <p class="contact-form-usuario">
                                        <label for="usuario">
                                            <span>Usuario</span>
                                        </label>
                                        <input type="text" aria-required="true" size="30" value="" name="usuario" id="usuario" class="form-control" placeholder="Usuario" v-model="infoUsuario.USUARIO">
                                    </p>
                                    <p class="contact-form-subject">
                                        <label for="subject">
                                            <span>Email</span>
                                        </label>
                                        <input type="email" aria-required="true" size="30" value="" name="subject" id="subject" class="form-control" placeholder="Email" v-model="infoUsuario.EMAIL" disabled>
                                    </p>
                                    <p class="contact-form-subject">
                                        <label for="subject">
                                            <span>Telefono</span>
                                        </label>
                                        <input type="text" aria-required="true" size="30" value="" name="subject" id="subject" class="form-control" placeholder="Telefono" v-model="infoUsuario.TELEFONO">
                                    </p>
                                </div>
                                <div class="col-sm-6">
                                    <label for="imgfilePhoto" class="col-md-4 col-xl-3 col-form-label text-md-end">Foto de perfil</label>
                                    <div class="col-md-10 col-xl-12">
                                        <input id="filePhoto" accept="image/*" type="file" name="file" @change="subirImagen()" class="dropify" :data-default-file="infoUsuario.IMAGEN ? `<?= $global_public_repo ?>/${infoUsuario.IMAGEN}` : `assets/images/user.png`">
                                        <img class="d-none" id="imgfilePhoto" :src="`<?= $global_public_repo ?>/${infoUsuario.IMAGEN}`" v-if="infoUsuario.IMAGEN" style="display: none !important;">
                                        <img class="d-none" id="imgfilePhoto" :src="`assets/images/user.png`" v-if="!infoUsuario.IMAGEN" style="display: none !important;">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <p class="contact-form-submit text-center topmargin_30">
                                        <button id="contact_form_submit" name="contact_submit" class="theme_button color1" @click="actualizarUsuario()">Guardar</button>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

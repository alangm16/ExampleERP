<?php

if ($_REQUEST["view"] == "curso")
    $login_redir = "&compra-taller=" . $_REQUEST["permalink"];
else if ($_REQUEST["view"] == "curso-linea")
    $login_redir = "&compra-curso=" . $_REQUEST["permalink"];
else if ($_REQUEST["view"] == "congreso")
    $login_redir = "&congreso";
?>
<script>
    var logged_in = <?= $_SESSION["logged_in"] ? "true" : "false" ?>;
    var popup = "login";
</script>
<div id="vue-login" class="overlay-container">
    <div class="overlay" id="overlay">
        <div class="popup" id="popup">
            <a href="#" id="btn-cerrar-popup" @click="cerrarPopup()" class="btn-cerrar-popup"><i
                    class="fas fa-times"></i></a>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <form action="<?= $ref_rel ?>login?login<?= $login_redir ?>" method="POST" @submit.prevent="login()"
                            class="login" id="login">
                            <h3>¡Bienvenido!</h3>
                            <p>Accede a tu cuenta para terminar tu compra.</p>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" v-model="email" name="email" class="form-control login-input"
                                            placeholder="Email">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" v-model="pass" name="pass"
                                            class="form-control login-input" placeholder="Contraseña">
                                    </div>
                                </div>
                                <label class="text-danger" v-show="loginInfo != ''">{{loginInfo}}</label>
                            </div>
                            <div class="col-lg-12 d-flex flex-column justify-content-center">
                                <div class="mb-4 d-flex justify-content-center">
                                    <button name="login" value="login" class="btn btn-main" type="submit">Iniciar
                                        sesión</button>
                                </div>
                                <span class="text-center">¿No tienes una cuenta? <b>
                                        <br>
                                        <a href="#" id="btnRegistrar" @click="togglePopup()"
                                            class="btn-registrar">Regístrate</a></b></span>
                                <span class="text-center">¿Olvidaste tu contraseña?<b>
                                        <br>
                                        <a href="<?= $ref_rel ?>correo-contraseña">Recupérala</a></b></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="overlay overlay-register" id="overlay-registro">
        <div class="popup popuplogin" id="popup-registro">
            <a href="#" id="btn-cerrar-popupre" @click="cerrarPopup()" class="btn-cerrar-popup"><i
                    class="fas fa-times"></i></a>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <form method="POST" @submit.prevent="register()" class="registro" id="registro">
                            <h3>Registrarse en Food for Life</h3>
                            <p>¡Te esperan una variedad de cursos y talleres!.</p>
                            <div class="row">
                                <div class="col-lg-12 col-login-smallscreen">
                                    <div class="form-group">
                                        <input type="text" v-model="nombre" name="nombre"
                                            class="form-control login-input" value="<?= $nombre ?>" placeholder="Nombre">
                                    </div>
                                </div>
                                <div class="col-lg-12 col-login-smallscreen">
                                    <div class="form-group">
                                        <input type="text" v-model="apellido" name="apellido"
                                            class="form-control login-input" value="<?= $apellido ?>"
                                            placeholder="Apellido">
                                    </div>
                                </div>
                                <span class="text-center" style="font-size: 15px; color: #5C7761 !important;">Este
                                    nombre es el que se mostrará en tus diplomas</span>
                                <div class="col-lg-12 col-login-smallscreen">
                                    <div class="form-group">
                                        <input type="text" v-model="telefono" name="telefono"
                                            class="form-control login-input" value="<?= $telefono ?>"
                                            placeholder="Teléfono">
                                    </div>
                                </div>
                                <div class="col-lg-12 col-login-smallscreen">
                                    <div class="form-group dateinput">
                                        <input type="date" v-model="fecha_nac" name="fecha_nac"
                                            class="form-control login-input" value="<?= $fecha_nac ?>"
                                            placeholder="Fecha de nacimiento">
                                    </div>
                                </div>
                                <!-- <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" id="usuario" name="usuario" class="form-control" value="<?= $usuario ?>" placeholder="Nombre de usuario">
                                    </div>
                                </div> -->
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" v-model="email" name="email" class="form-control login-input"
                                            value="<?= $correo ?>" placeholder="Email">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" v-model="passRegistro" name="pass"
                                            class="form-control login-input" placeholder="Contraseña">
                                    </div>
                                </div>
                                <label class="text-danger" v-for="validacion in validaciones">{{validacion}}</label>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" v-model="repeatPassRegistro" name="repeat-pass"
                                            class="form-control login-input" placeholder="Validar contraseña">
                                    </div>
                                </div>
                                <div style="padding-left: 16%;">
                                    <label class="text-danger" v-if="passRegistro !== repeatPassRegistro">Las
                                        contraseñas deben coincidir</label>
                                    <label class="text-danger"
                                        v-if="passRegistro !== repeatPassregistro && repeatPassregistro !== ''">{{registerInfo}}</label>
                                </div>

                                <div class="col-lg-12 mb-2">
                                    <button name="registro" value="registro" class="btn btn-main" type="submit"
                                        :disabled="passRegistro === '' || passRegistro !== repeatPassRegistro || validaciones.length > 0">Registrarme</button>
                                </div>
                                <div class="col-lg-12">
                                    <span class="text-center">¿Ya tienes una cuenta? <b>
                                            <br>
                                            <a href="#" id="btn-abrir-popuplo" @click="togglePopup()"
                                                class="btn-abrir-popup">Iniciar sesión</a></b></span>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?= $ref_rel ?>modules/popuplogin.js"></script>
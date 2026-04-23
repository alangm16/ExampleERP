<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Montserrat', sans-serif;
        background-color: #363636;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Contenedor principal */
    .wrapp {
        width: 100%;
        max-width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
        min-height: 100vh;
        gap: 0;
    }

    .wrapp-reset {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 25px !important;
    }

    .wrapp-reset .form {
        width: 100% !important;
        max-width: 500px !important;
        height: auto !important;
    }

    /* Oculte el banner viejo */
    .banner {
        display: none !important;
    }

    /* Contenedor del formulario */
    form {
        width: 100%;
        max-width: 600px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 0;
    }

    /* Contenedor del formulario */
    .form-reset {
        background: #404040;
        border-radius: 20px;
        padding: 40px 50px;
        width: 100%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        border: 2px solid rgba(241, 146, 141, 0.3);
    }

    /* Logo de texto Blogui */
    .logo-blogui-text {
        text-align: center;
        margin-bottom: 20px;
    }

    .logo-blogui-text h1 {
        font-size: 38px;
        font-weight: 700;
        color: #ffffff;
        font-family: 'Roboto', sans-serif;
        margin: 0;
        line-height: 1;
    }

    .logo-blogui-text h1 .dot {
        color: #f1928d;
        font-size: 42px;
    }

    /* Header del formulario */
    .header-form {
        text-align: center;
        margin-bottom: 30px;
        padding: 0 !important;
    }

    .header-form h2 {
        color: #ffffff;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .header-form p {
        color: #b8b8b8;
        font-size: 16px;
        font-family: 'Montserrat', sans-serif;
    }

    /* Inputs */
    .input-form {
        margin-bottom: 15px;
        width: 100%;
    }

    .input-txt {
        width: 100%;
        padding: 14px 18px;
        background-color: #5a5a5a;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-size: 15px;
        font-family: 'Montserrat', sans-serif;
        transition: all 0.3s ease;
    }

    .input-txt:focus {
        outline: none;
        background-color: #656565;
        box-shadow: 0 0 0 2px rgba(241, 146, 141, 0.5);
    }

    .input-txt::placeholder {
        color: #b8b8b8;
    }

    /* Password form con toggle */
    .password-form {
        position: relative;
        margin-bottom: 15px;
        width: 100%;
        display: flex;
        flex-direction: column;
    }

    .password-form .input-txt {
        padding-right: 45px;
    }

    .toggle-password {
        position: absolute;
        right: 15px;
        top: 14px;
        cursor: pointer;
        z-index: 10;
    }

    .toggle-password svg {
        width: 20px;
        height: 20px;
        fill: #b8b8b8 !important;
    }

    .toggle-password svg path {
        fill: #b8b8b8 !important;
    }

    .toggle-password:hover svg,
    .toggle-password:hover svg path {
        fill: #ffffff !important;
    }

    /* Errores */
    .error-msg {
        font-size: 12px;
        color: #f1928d;
        margin-top: 4px;
        margin-left: 4px;
    }

    /* Tooltip requisitos contraseña */
    .password-tooltip {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: #5a5a5a;
        border: 1px solid #666;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 13px;
        z-index: 10;
        margin-top: 5px;
    }

    .password-tooltip ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .password-tooltip li {
        color: #b8b8b8;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .password-tooltip .valid {
        color: #f1928d;
        font-weight: bold;
    }

    /* Botón */
    .login-button {
        width: 100%;
        padding: 14px;
        background-color: #f1928d;
        color: #ffffff !important;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Montserrat', sans-serif;
        margin-top: 10px;
        margin-bottom: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        -webkit-text-fill-color: #ffffff !important;
    }

    .login-button:hover {
        background-color: #e67b76;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(241, 146, 141, 0.4);
    }

    /* Links */
    .form_link {
        text-align: center;
        color: #f1928d !important;
        font-size: 14px;
        text-decoration: none;
        font-weight: 600;
    }

    .form_link:hover {
        text-decoration: underline;
    }

    /* Autofill */
    input:-webkit-autofill {
        -webkit-box-shadow: 0 0 0 30px #5a5a5a inset !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    .border-bottom {
        border-bottom: none !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-reset {
            padding: 30px 25px;
        }

        .header-form h2 {
            font-size: 28px;
        }
    }

    @media (max-width: 576px) {
        .form-reset {
            padding: 25px 20px;
        }

        .logo-blogui-text h1 {
            font-size: 32px;
        }
    }

    .toggle-password img {
        width: 20px;
        height: 20px;
        filter: invert(80%) sepia(5%) saturate(100%) brightness(90%);
        transition: filter 0.3s ease;
    }

    .toggle-password:hover img {
        filter: invert(100%);
    }

    /* Botón secundario iniciar sesion */
    .secondary-button {
        width: 100%;
        padding: 12px 20px;
        background: transparent;
        border: 2px solid rgba(241, 146, 141, 0.5);
        border-radius: 8px;
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Montserrat', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
    }

    .secondary-button:hover {
        background: rgba(241, 146, 141, 0.1);
        border-color: #f1928d;
    }
</style>

<?php
if (!isset($_REQUEST['action']) || $_REQUEST['action'] != 'reset') {
    header('Location: ' . $ref_rel . 'login');
}
?>

<section class="wrapp wrapp-reset">
    <!-- Logo de texto Blogui -->
    <div class="logo-blogui-text">
        <h1>Blogui<span class="dot">.</span></h1>
    </div>

    <aside class="form" id="vue-app-reset">
        <form id="form" @submit="recuperaPassword" method="POST" autocomplete="off">
            <div class="form-reset">
                <div class="header-form">
                    <h2 class="font-roboto">Recuperar Contraseña</h2>
                    <p>Ingresa tu nueva contraseña</p>
                </div>

                <!-- Contraseña -->
                <div class="password-form">
                    <input class="input-txt" :type="visible_password? 'text' : 'password'" name="password" id="password"
                        v-model="auth.password" placeholder="Nueva contraseña" @focus="mostrarPasswordRequisitos"
                        @blur="ocultarPasswordRequisitos" minlength="8" maxlength="100">
                    <div class="toggle-password" @click="toggleVisiblePassword">
                        <img v-if="visible_password" src="<?php echo $ref_rel ?>assets/images/visualizar.svg"
                            alt="mostrar">
                        <img v-else src="<?php echo $ref_rel ?>assets/images/no-visualizar.svg" alt="ocultar">
                    </div>
                    <p v-if="input_errors.password" class="error-msg">&#9679; &nbsp;{{input_errors.password}}</p>
                    <!-- Tooltip requisitos de contraseña -->
                    <div v-if="isPasswordTyping" class="password-tooltip">
                        <ul>
                            <li :class="{'valid': password_requirements.length}">- Mínimo 8 caracteres</li>
                            <li :class="{'valid': password_requirements.uppercase}">- Al menos 1 mayúscula</li>
                            <li :class="{'valid': password_requirements.lowercase}">- Al menos 1 minúscula</li>
                            <li :class="{'valid': password_requirements.number}">- Al menos 1 número</li>
                        </ul>
                    </div>
                </div>

                <!-- Confirmar Contraseña -->
                <div class="password-form">
                    <input class="input-txt" :type="visible_confirm_password? 'text' : 'password'"
                        name="confirm_password" id="confirm_password" v-model="auth.confirm_password"
                        placeholder="Confirmar contraseña" minlength="8" maxlength="100">
                    <div class="toggle-password" @click="toggleVisibleConfirmPassword">
                        <img v-if="visible_confirm_password" src="<?php echo $ref_rel ?>assets/images/visualizar.svg"
                            alt="mostrar">
                        <img v-else src="<?php echo $ref_rel ?>assets/images/no-visualizar.svg" alt="ocultar">
                    </div>
                    <p v-if="input_errors.confirm_password" class="error-msg">&#9679;
                        &nbsp;{{input_errors.confirm_password}}</p>
                    <!-- Tooltip contraseñas no coinciden -->
                    <div v-if="isPasswordConfirm" class="password-tooltip">
                        <ul>
                            <li>Las contraseñas no coinciden</li>
                        </ul>
                    </div>
                </div>

                <button class="login-button" type="submit" @click='recuperaPassword'>Cambiar contraseña</button>

                <a href="<?php echo $ref_rel ?>login" class="secondary-button">Iniciar Sesión</a>
            </div>
        </form>
    </aside>
</section>
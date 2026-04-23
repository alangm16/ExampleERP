<style>
    [v-cloak] {
        display: none !important;
    }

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

    .wrapp-registro {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 25px !important;
    }

    .wrapp-registro .logo-blogui-text {
        margin-bottom: 20px !important;
    }

    .wrapp-registro .form {
        width: 100% !important;
        max-width: 700px !important;
        height: auto !important;
    }

    /* Contenedor del formulario */
    .form {
        width: 100%;
        max-width: 700px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 0;
    }

    .form-registro {
        background: #404040;
        border-radius: 20px;
        padding: 40px 50px;
        width: 100%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        border: 2px solid rgba(241, 146, 141, 0.3);
        margin-top: 0;
    }

    /* Logo de texto Blogui */
    .logo-blogui-text {
        text-align: center;
        margin-bottom: 25px;
    }
    .logo-blogui-text a {
        text-decoration: none; 
        color: inherit;        
        display: inline-block; 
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
        font-family: 'Roboto', sans-serif;
    }

    .header-form p {
        color: #b8b8b8;
        font-size: 16px;
        font-family: 'Montserrat', sans-serif;
    }

    .header-form p strong {
        color: #ffffff;
    }

    .header-form p strong:last-child {
        color: #f1928d;
    }

    .header-form .form_link {
        font-size: 16px !important;
        margin-top: 10px;
    }

    .header-form .form_link a {
        font-size: 16px !important;
        color: #f1928d;
        text-decoration: none;
        font-weight: 600;
    }

    /* Contenedor de checkboxes */
    .checkboxes-container {
        margin-top: 32px;
        width: 100%;
    }

    /* Inputs generales */
    .input-form {
        margin-bottom: 15px;
        width: 100%;
    }

    .password-form {
        margin-bottom: 0px !important;
        width: 100%;
    }

    .checkbox-form {
        margin-bottom: 8px;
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

    .form-registro .input-txt {
        height: auto !important;
        min-height: auto !important;
    }

    .form-registro select.input-txt {
        height: auto !important;
    }

    .input-txt:focus {
        outline: none;
        background-color: #656565;
        box-shadow: 0 0 0 2px rgba(241, 146, 141, 0.5);
    }

    .input-txt::placeholder {
        color: #b8b8b8;
    }

    /* Fila de inputs */
    .input-form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        width: 100%;
        margin-bottom: 0;
    }

    .input-form-half {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        margin-bottom: 15px;
    }

    .input-form-half .error-msg {
        margin-top: 4px;
        margin-bottom: 0;
    }

    /* Override de style.css global con mayor especificidad ya que en el style.css usa position: absolute, eso hacia que los errores se posicionaran de forma incorrecta, solucion fue sobreescribirlos con mayor especificidad en este archivo */
    .form-registro .error-msg,
    .form-registro .input-form .error-msg,
    .form-registro .input-form-half .error-msg,
    .form-registro .password-form .error-msg,
    .form-registro .checkbox-form .error-msg {
        position: static !important;
        display: block !important;
        width: 100% !important;
        font-size: 12px !important;
        color: #f1928d !important;
        margin-top: 4px !important;
        margin-bottom: 0 !important;
        margin-left: 4px !important;
        padding: 0 !important;
        font-family: 'Montserrat', sans-serif !important;
        line-height: 1.4 !important;
        top: auto !important;
        left: auto !important;
        z-index: auto !important;
    }

    .input-form-half .input-txt {
        width: 100%;
    }

    /* Mensajes de error */
    .error-msg {
        font-size: 12px;
        color: #f1928d;
        margin-top: 4px;
        margin-bottom: 0;
        margin-left: 4px;
        font-family: 'Montserrat', sans-serif;
        position: relative !important;
        display: block !important;
        width: 100% !important;
        line-height: 1.3;
    }

    /* SELECT (SEXO) */
    select.input-txt {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23b8b8b8' d='M10.293 3.293L6 7.586 1.707 3.293A1 1 0 00.293 4.707l5 5a1 1 0 001.414 0l5-5a1 1 0 10-1.414-1.414z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 12px;
        padding-right: 40px;
        cursor: pointer;
    }

    .form-registro .input-form-half select.input-txt {
        flex-shrink: 0;
    }

    select.input-txt.empty-value {
        color: #b8b8b8;
    }

    select.input-txt.has-value {
        color: #ffffff;
    }

    select.input-txt option {
        background-color: #5a5a5a;
        color: #ffffff;
    }

    select.input-txt option[value=""] {
        color: #b8b8b8;
    }

    /* INPUT DATE */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(80%) sepia(10%) saturate(200%) brightness(100%);
        cursor: pointer;
    }

    input[type="date"].empty-value {
        color: #b8b8b8;
    }

    input[type="date"].has-value {
        color: #ffffff;
    }

    .form-registro .password-form {
        position: relative;
        margin-bottom: 15px;
        width: 100%;
        display: flex;
        flex-direction: column;
    }

    .form-registro .password-form .input-txt {
        padding-right: 45px;
        width: 100%;
    }

    .form-registro .password-form .toggle-password {
        position: absolute;
        right: 15px;
        top: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
    }

    .form-registro .password-form .toggle-password svg {
        width: 20px;
        height: 20px;
        fill: #b8b8b8 !important;
        transition: fill 0.3s ease;
    }

    .form-registro .password-form .toggle-password:hover svg {
        fill: #ffffff !important;
    }

    .form-registro .password-form .toggle-password svg path {
        fill: #b8b8b8 !important;
    }

    .form-registro .password-form .toggle-password:hover svg path {
        fill: #ffffff !important;
    }

    /* Checkboxes centrados */
    .checkbox-form label {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 14px;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
    }

    .checkbox-form input[type="checkbox"] {
        margin-right: 10px;
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #f1928d;
        flex-shrink: 0;
    }

    .checkbox-form label a {
        color: #f1928d;
        text-decoration: underline;
        font-size: 14px;
        margin-left: 3px;
        font-weight: bold;
    }

    .checkbox-form label a:hover {
        color: #ff9d98;
    }

    /* Botones */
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
        margin-bottom: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .login-button:hover {
        background-color: #e67b76;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(241, 146, 141, 0.4);
    }

    .google-button {
        width: 100%;
        padding: 12px;
        background-color: transparent;
        color: white !important;
        border: 2px solid #5a5a5a;
        border-radius: 8px;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-family: 'Montserrat', sans-serif;
        margin-bottom: 15px;
    }

    .google-button:hover {
        border-color: #f1928d;
        background-color: rgba(241, 146, 141, 0.1);
    }

    .google-button svg {
        width: 20px;
        height: 20px;
    }

    /* Link de inicio de sesión */
    .form_link {
        text-align: center;
        color: white !important;
        font-size: 14px;
        margin-top: 10px;
        font-family: 'Montserrat', sans-serif;
    }

    .form_link a {
        color: #f1928d;
        font-size: 14px;
        margin-top: 10px;
        text-decoration: none;
        font-weight: 600;
    }

    .form_link a:hover {
        text-decoration: underline;
    }

    /* Modal de Términos y Condiciones */
    .modal-terminos {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 1000;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .modal-terminos-content {
        background: #4a4a4a;
        border-radius: 12px;
        width: 90%;
        max-width: 800px;
        max-height: 80vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        border: 2px solid rgba(241, 146, 141, 0.3);
    }

    .modal-terminos-header {
        background: #f1928d;
        color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-terminos-header h2 {
        margin: 0;
        font-size: 18px;
        font-family: 'Roboto', sans-serif;
    }

    .modal-terminos-close {
        background: none;
        border: none;
        color: white;
        font-size: 30px;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-terminos-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        background-color: #3a3a3a;
    }

    .terminos-tabs {
        display: flex;
        margin-bottom: 20px;
        border-bottom: 1px solid #5a5a5a;
    }

    .terminos-tab {
        background: none;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        transition: all 0.3s;
        font-size: 14px;
        color: #b8b8b8;
        font-family: 'Montserrat', sans-serif;
    }

    .terminos-tab.active {
        border-bottom-color: #f1928d;
        color: #f1928d;
        font-weight: bold;
    }

    .terminos-content {
        line-height: 1.6;
    }

    .terminos-content h2 {
        color: #ffffff;
        margin-top: 20px;
        margin-bottom: 10px;
        font-size: 16px;
        font-weight: bold;
        font-family: 'Roboto', sans-serif;
    }

    .terminos-content p {
        margin-bottom: 15px;
        color: #b8b8b8;
        font-size: 14px;
        font-family: 'Montserrat', sans-serif;
    }

    .terminos-content ul {
        margin-bottom: 15px;
        padding-left: 20px;
    }

    .terminos-content li {
        margin-bottom: 5px;
        color: #b8b8b8;
        font-size: 14px;
        font-family: 'Montserrat', sans-serif;
    }

    .terminos-content a {
        color: #f1928d;
        text-decoration: underline;
    }

    .modal-terminos-footer {
        padding: 20px;
        border-top: 1px solid #5a5a5a;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        background-color: #3a3a3a;
    }

    .btn-aceptar-terminos {
        background: #f1928d;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        font-size: 14px;
        font-family: 'Montserrat', sans-serif;
        transition: all 0.3s ease;
    }

    .btn-cancelar-terminos {
        background: #5a5a5a;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-family: 'Montserrat', sans-serif;
        transition: all 0.3s ease;
    }

    .btn-aceptar-terminos:hover {
        background: #e67b76;
        transform: translateY(-2px);
    }

    .btn-cancelar-terminos:hover {
        background: #656565;
    }

    /* Autofill styles */
    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus,
    input:-webkit-autofill:active,
    select:-webkit-autofill,
    select:-webkit-autofill:hover,
    select:-webkit-autofill:focus,
    select:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 30px #5a5a5a inset !important;
        box-shadow: 0 0 0 30px #5a5a5a inset !important;
        -webkit-text-fill-color: #ffffff !important;
        transition: background-color 5000s ease-in-out 0s;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-registro {
            padding: 30px 25px;
        }

        .input-form-row {
            flex-direction: column;
            gap: 0;
        }

        .input-form-half {
            width: 100%;
        }

        .header-form h2 {
            font-size: 28px;
        }

        .header-form p {
            font-size: 14px;
        }

        .logo-blogui-text h1 {
            font-size: 40px;
        }
    }

    @media (max-width: 576px) {
        .form-registro {
            padding: 25px 20px;
        }

        .logo-blogui-text h1 {
            font-size: 36px;
        }
    }

    /* Remover estilos antiguos que ya no se usan */
    .border-bottom {
        border-bottom: none !important;
    }

    .login-button,
    .google-button,
    .google-button span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }
</style>

<?php
if (isset($_SESSION['login_blogui']) and $_SESSION['login_blogui'] === true) {
    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
}   ?>
<?php
$to = $ref_rel . 'inicio';
if (empty($_SESSION['referer_page']) && (!empty($_SERVER["HTTP_REFERER"]) && strpos($_SERVER["HTTP_REFERER"], $_SERVER['HTTP_HOST']) !== false)) {
    $urlComponents = parse_url($_SERVER["HTTP_REFERER"]);
    $pathArray = explode('/', $urlComponents['path']);
    if (!in_array('login', $pathArray)) {
        $_SESSION['referer_page'] = $_SERVER["HTTP_REFERER"];
    }
}
if (empty($_SESSION['referer_page'])) {
    // $to = $ref_rel.'inicio';
} else {
    $to = $_SESSION['referer_page'];
}
echo '<script type="text/javascript"> globalThis.page_to = "' . $to . '"</script>';
?>

<section class="wrapp wrapp-registro">
    <!-- Logo de texto Blogui -->
    <div class="logo-blogui-text">
        <a href="<?php echo $ref_rel ?>inicio">
            <h1>Blogui<span class="dot">.</span></h1>
        </a>
    </div>
    <aside class="form">
        <form class="form-registro" @submit="registrar" id="vue-app-registro" v-cloak>
            <div class="header-form" style="padding:0">
                <h2 class="font-roboto">Registro</h2>
                <p>Escribe lo que no te atreves a decir</p>
                <p class="form_link" style="margin-top: 10px;">¿Ya tienes cuenta? <a
                        href="<?php echo $ref_rel ?>login">Inicia Sesión</a></p>
            </div>

            <!-- Nombre -->
            <div class="input-form">
                <input class="input-txt" v-model="nombre" type="text" name="nombre" id="nombre" placeholder="Nombre"
                    minlength="2" maxlength="100">
                <p v-if="input_errors.nombre" class="error-msg">&#9679; &nbsp;{{input_errors.nombre}}</p>
            </div>

            <!-- @Usuario y Teléfono -->
            <div class="input-form-row">
                <div class="input-form-half">
                    <input class="input-txt" v-model="usuario" type="text" name="usuario" id="usuario"
                        v-on:focusout="checkUser" placeholder="@Usuario" maxlength="50"
                        @input="usuario = usuario.replace(/[^a-zA-Z0-9_@]/g, '')">
                    <p v-if="input_errors.usuario" class="error-msg">&#9679; &nbsp;{{input_errors.usuario}}</p>
                </div>
                <div class="input-form-half">
                    <input class="input-txt" v-model="telefono" type="tel" name="telefono" id="telefono"
                        placeholder="Teléfono" pattern="[0-9]{10,15}" maxlength="15" inputmode="numeric"
                        @input="telefono = telefono.replace(/[^0-9]/g, '')">
                    <p v-if="input_errors.telefono" class="error-msg">&#9679; &nbsp;{{input_errors.telefono}}</p>
                </div>
            </div>

            <!-- Email -->
            <div class="input-form-row">
                <div class="input-form-half">
                    <input class="input-txt" v-model="email" type="email" name="email" id="email" placeholder="Email"
                        maxlength="100">
                    <p v-if="input_errors.email" class="error-msg">&#9679; &nbsp;{{input_errors.email}}</p>
                </div>
            </div>

            <!-- Sexo y Fecha de nacimiento -->
            <div class="input-form-row">
                <div class="input-form-half">
                    <select class="input-txt" :class="{'empty-value': !sexo, 'has-value': sexo}" v-model="sexo"
                        name="sexo" id="sexo">
                        <option value="">Sexo</option>
                        <option value="H">Hombre</option>
                        <option value="M">Mujer</option>
                        <option value="NB">No binario</option>
                    </select>
                    <p v-if="input_errors.sexo" class="error-msg">&#9679; &nbsp;{{input_errors.sexo}}</p>
                </div>
                <div class="input-form-half">
                    <input class="input-txt" :class="{'empty-value': !fecha_nacimiento, 'has-value': fecha_nacimiento}"
                        v-model="fecha_nacimiento" type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                        :max="fechaMaxima" placeholder="Fecha de Nacimiento">
                    <p v-if="input_errors.fecha_nacimiento" class="error-msg">&#9679;
                        &nbsp;{{input_errors.fecha_nacimiento}}</p>
                </div>
            </div>

            <!-- Contraseña -->
            <div class="password-form">
                <input class="input-txt" v-model="password" :type="is_visible.password? 'text':'password'"
                    name="password" id="password" placeholder="Contraseña" minlength="8" maxlength="50">
                <div class="toggle-password" @click="toggleVisiblePassword('password')">
                    <div v-if="is_visible.password">
                        <?php echo file_get_contents($ref_rel . 'assets/images/visualizar.svg'); ?>
                    </div>
                    <div v-else>
                        <?php echo file_get_contents($ref_rel . 'assets/images/no-visualizar.svg'); ?>
                    </div>
                </div>
                <p v-if="input_errors.password" class="error-msg">
                    &#9679; &nbsp;{{input_errors.password}}</p>
            </div>

            <!-- Confirmar Contraseña -->
            <div class="password-form">
                <input class="input-txt" v-model="password_confirm"
                    :type="is_visible.password_confirm? 'text':'password'" name="password_confirm" id="password_confirm"
                    placeholder="Confirmar Contraseña" minlength="8" maxlength="50">
                <div class="toggle-password" @click="toggleVisiblePassword('password_confirm')">
                    <div v-if="is_visible.password_confirm">
                        <?php echo file_get_contents($ref_rel . 'assets/images/visualizar.svg'); ?>
                    </div>
                    <div v-else>
                        <?php echo file_get_contents($ref_rel . 'assets/images/no-visualizar.svg'); ?>
                    </div>
                </div>
                <p v-if="input_errors.password_confirm" class="error-msg">
                    &#9679; &nbsp;{{input_errors.password_confirm}}</p>
            </div>

            <!-- Checkboxes -->
            <div class="checkboxes-container">
                <div class="checkbox-form">
                    <label for="edadConfirm">
                        <input type="checkbox" v-model="edadCheck" id="edadConfirm" name="edadConfirm">
                        Soy mayor de edad
                    </label>
                    <p v-if="input_errors.edadCheck" class="error-msg" style="text-align: center;">&#9679;
                        &nbsp;{{input_errors.edadCheck}}</p>
                </div>

                <div class="checkbox-form">
                    <label for="terminosCheck">
                        <input type="checkbox" v-model="terminosCheck" id="terminosCheck" name="terminosCheck">
                        Acepto los<a href="#" @click="mostrarTerminos">Términos y Condiciones</a>
                    </label>
                    <p v-if="input_errors.terminosCheck" class="error-msg" style="text-align: center;">&#9679;
                        &nbsp;{{input_errors.terminosCheck}}</p>
                </div>
            </div>

            <!-- Botones -->
            <div
                style="width:100%; margin-top:20px; display: flex; justify-content: center; flex-direction:column; align-items:center; color: white;">
                <button class="login-button" type="submit" value="Registrar">Registrar</button>

                <button id="google-register-button" class="google-button" @click='handleGoogleButton' type="button">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" height="20px"
                        width="20px">
                        <g>
                            <path fill="#f1928d"
                                d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z">
                            </path>
                            <path fill="#f1928d"
                                d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z">
                            </path>
                            <path fill="#f1928d"
                                d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z">
                            </path>
                            <path fill="#f1928d"
                                d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z">
                            </path>
                            <path fill="none" d="M0 0h48v48H0z"></path>
                        </g>
                    </svg>
                    <span>Continuar con Google</span>
                </button>

                <p class="form_link">¿Ya tienes cuenta? <a class="" href="<?php echo $ref_rel ?>login">Inicia Sesión</a>
                </p>
            </div>

            <!-- Modal de Términos y Condiciones -->
            <div id="modal-terminos" class="modal-terminos" v-if="mostrarModalTerminos" @click="cerrarModalTerminos">
                <div class="modal-terminos-content" @click.stop>
                    <div class="modal-terminos-header">
                        <h2>Términos y Condiciones</h2>
                        <button type="button" @click="cerrarModalTerminos" class="modal-terminos-close">&times;</button>
                    </div>
                    <div class="modal-terminos-body">
                        <div class="terminos-tabs">
                            <button type="button" @click="seccionActiva = 'TyC'"
                                :class="['terminos-tab', { 'active': seccionActiva === 'TyC' }]">Términos y
                                Condiciones</button>
                            <button type="button" @click="seccionActiva = 'EdC'"
                                :class="['terminos-tab', { 'active': seccionActiva === 'EdC' }]">Estándares de
                                Contenido</button>
                        </div>

                        <!-- Términos y Condiciones -->
                        <div v-if="seccionActiva === 'TyC'" class="terminos-content">
                            <h2>Términos y Condiciones para el uso del sitio Blogui.com</h2>
                            <h2>Aceptación de los Términos de Uso</h2>
                            <p>
                                Estos Términos de Uso constituyen un acuerdo entre usted y Parafarmacia SA de CV (en lo
                                sucesivo, "nosotros", "nos" o "el titular"). Los presentes términos y condiciones, junto
                                con los documentos que se incorporan expresamente por referencia (en conjunto, los
                                "Términos de Uso"), rigen el acceso y uso que usted haga de Blogui.com, incluyendo
                                cualquier contenido, funcionalidad y servicios ofrecidos en o a través de dicho sitio
                                web (en adelante, el "Sitio Web"), ya sea como visitante o como usuario registrado.
                            </p>
                            <p> Lea los Términos de Uso detenidamente antes de comenzar a usar el Sitio Web. Al
                                hacer clic para aceptar o acordar los Términos de Uso, cuando esta opción esté
                                disponible, usted acepta cumplir y regirse por estos Términos de Uso y nuestra
                                Política de Privacidad, disponible en [URL DE LA POLÍTICA DE PRIVACIDAD],
                                que se incorpora aquí por referencia. Si no está de acuerdo con estos Términos
                                de Uso o la Política de Privacidad, no debe acceder ni utilizar el Sitio Web.
                            </p>
                            <p>Este Sitio Web se ofrece y está disponible para usuarios que tengan dieciocho
                                (18) años de edad o más. Aunque el Sitio está destinado principalmente a usuarios
                                residentes en México, también puede ser accesible desde otros países. Al utilizar
                                este Sitio Web, usted declara y garantiza que cumple con la mayoría de edad legal
                                en su país de residencia para celebrar un contrato vinculante y que acepta
                                sujetarse a los presentes Términos y Condiciones, los cuales se rigen conforme a
                                las leyes de los Estados Unidos Mexicanos. Si no cumple con estos requisitos, no
                                debe acceder ni utilizar el Sitio Web.</p>
                            <p><strong>Para ver el contenido completo, visite nuestra <a href="./politicas"
                                        target="_blank">página de políticas</a>.</strong></p>
                        </div>

                        <!-- Estándares de Contenido -->
                        <div v-if="seccionActiva === 'EdC'" class="terminos-content">
                            <h2>Estándares de Contenido de Blogui.com</h2>
                            <p>
                                En Blogui creemos en la expresión auténtica, diversa y transformadora. Esta plataforma
                                existe para que voces de todos los rincones puedan compartir ideas, experiencias y
                                visiones del mundo. Pero para que ese intercambio florezca de forma sana, todos debemos
                                comprometernos con algunas reglas básicas de respeto y convivencia.
                            </p>
                            <p>
                                A continuación, te presentamos las pautas que orientan lo que se puede y no se puede
                                publicar en Blogui:
                            </p>
                            <h2>1. Violencia, odio y amenazas</h2>
                            <ul>
                                <li>Publicar contenidos que amenacen o inciten, directa o indirectamente, a la
                                    violencia.</li>
                                <li>Promover el odio, acoso o violencia hacia personas o grupos por su raza, etnia,
                                    nacionalidad, religión, discapacidad, enfermedad, edad, género, identidad o
                                    expresión de género, orientación sexual u otras condiciones personales.</li>
                                <li>Glorificar o trivializar el sufrimiento, la violencia o la muerte.</li>
                                <li>Usar lenguaje o imágenes que deshumanicen, degraden o refuercen estereotipos
                                    dañinos.</li>
                            </ul>
                            <p><strong>Para ver el contenido completo, visite nuestra <a href="./politicas"
                                        target="_blank">página de políticas</a>.</strong></p>
                        </div>
                    </div>
                    <div class="modal-terminos-footer">
                        <button type="button" @click="aceptarTerminos" class="btn-aceptar-terminos">Aceptar Términos y
                            Condiciones</button>
                        <button type="button" @click="cerrarModalTerminos"
                            class="btn-cancelar-terminos">Cancelar</button>
                    </div>
                </div>
            </div>
        </form>
    </aside>
</section>
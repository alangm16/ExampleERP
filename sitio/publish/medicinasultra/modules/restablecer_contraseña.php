<?php
$usuario = $_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';" ?>
</script>
<style>
    .password-requirements {
        margin-top: 20px;
        font-size: 12px;
        text-align: left;
    }

    .password-requirements ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .password-requirements li {
        color: #f00;
        margin: 5px 0;
    }

    .password-requirements li.fulfilled {
        color: #0f0;
        text-decoration: line-through;
    }

    .confirm-button:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }

    .horizontal-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 2%;
        gap: 5vw;
    }

    .left-column,
    .right-column {
        display: flex;
        justify-content: center;
    }

    .boton {
        border-radius: 5px;
        cursor: pointer;
        background: blue;
        color: white;
        padding: 5px;
        font-size: 0.8rem;
        border: none;
    }

    .boton:hover {
        background: red;
    }

    .container-button {
        display: flex;
        width: 100%;
        justify-content: right;
        margin: auto;
        padding: 5px;
    }

    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .modal-container {
        background: white;
        border-radius: 10px;
        padding: 20px;
        width: 90%;
        max-width: 400px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        text-align: center;
    }

    .logo-container {
        margin-bottom: 20px;
    }

    .logo {
        background-color: #f0f0f0;
        padding: 10px;
        border-radius: 10px;
        font-weight: bold;
    }

    .modal-body {
        margin-bottom: 20px;
    }

    .input-password {
        width: calc(100% - 30px);
        /* Ajustar el ancho para dejar espacio para el ícono */
        padding: 10px;
        margin-top: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        display: inline-block;
    }

    .confirm-button {
        background-color: #33c3f0;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
    }

    .modal-footer {
        display: flex;
        justify-content: center;
    }

    .confirm-button:not(:disabled):hover {
        background-color: #1fa9d6;
    }

    @media (max-width: 768px) {

        .left-column,
        .right-column {
            max-width: 100%;
        }

        .symbol-label img {
            width: 30%;
            border-radius: 50%;
        }

        .container-button {
            justify-content: center;
        }
    }
</style>
<main id="vue-content" v-cloak>
    <section>
        <div class="slider-active single-slider">
            <div class="">
                <div class="d-flex pt-50 pb-0 rounded-top" data-background="assets/img/bg/04.jpg">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div data-animation="fadeInUp" data-delay=".3s" class="bg-light rounded-pill shadow py-2 px-5 d-inline-block align-items-center">
                                    <h4 class="mb-0">Bienvenido {{nombre_usuario}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border border-top-0 d-flex rounded-bottom  pb-30 ">
                </div>
            </div>
        </div>
    </section>

    <div>
        <div class="container">
            <div class="row">
                <div class="col-xl-3">
                </div>
                <div class="col-xl-9">
                    <div class="slider-active single-slider">
                        <div class="col-xl-12">
                            <div class="breadcrumb-wrapper py-0 my-3 rounded border border-left-0 shadow" data-animation="fadeInLeft" data-delay=".3s">
                                <!-- <div class="breadcrumb-text py-2 d-flex align-items-center">
                                    <h4>Mi cuenta</h4>
                                </div> -->
                                <ul class="breadcrumb-menu">
                                    <li><a :href="'<?php echo $ref_rel; ?>perfil_cliente'">RESTABLECER CONTRASEÑA</a></li>
                                    <!-- <li><span>Mi cuenta</span></li> -->
                                    <!-- <li><span>{{seccion_actual}}</span></li> -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="horizontal-container">
                <div class="left-column">
                    <!-- Primer div -->
                    <div class="modal-container">
                        <div class="modal-header">
                        </div>
                        <div class="modal-body">
                            <h3>Ingresa la Nueva Contraseña</h3>
                            <div class="password-container">
                                <input :type="showPassword ? 'text' : 'password'" placeholder="Escribe tu contraseña" id="password" v-model="password" @input="checkPassword" class="input-password">
                                <i :class="showPassword ? 'fa fa-eye-slash' : 'fa fa-eye'" @click="togglePasswordVisibility"></i>
                            </div>
                            <div v-if="password.length > 0" class="password-requirements">
                                <ul>
                                    <li :class="{ 'fulfilled': hasUppercase }">Debe contener una letra mayúscula</li>
                                    <li :class="{ 'fulfilled': hasLowercase }">Debe contener una letra minúscula</li>
                                    <li :class="{ 'fulfilled': hasNumber }">Debe contener un número</li>
                                    <li :class="{ 'fulfilled': hasSpecialChar }">Debe contener un carácter especial</li>
                                    <li :class="{ 'fulfilled': isLongEnough }">Debe tener al menos 8 caracteres</li>
                                </ul>
                            </div>
                            <div class="password-container">
                                <input :type="showPassword2 ? 'text' : 'password'" placeholder="Confirma tu contraseña" id="password2" v-model="password2" class="input-password">
                                <i :class="showPassword2 ? 'fa fa-eye-slash' : 'fa fa-eye'" @click="togglePasswordVisibility2"></i>
                            </div>

                            <div class="modal-footer">
                                <button class="confirm-button" @click="confirmarCambio" :disabled="!isPasswordValid">CONFIRMAR</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</main>
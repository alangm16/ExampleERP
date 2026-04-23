<?php
$usuario = $_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>
<style>
    /* Estilos generales */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #fff;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* Contenedor principal */
    .main-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex: 1;
        padding: 20px;
        padding-top: 0px;
    }

    /* Contenedor de restablecimiento de contraseña */
    .reset-password-container {
        background-color: #ffffff;
        padding: 40px 25px;
        border-radius: 15px;
        width: 100%;
        max-width: 360px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        margin: 20px;
        text-align: center;
    }

    .reset-password-container h4 {
        margin-bottom: 20px;
        color: #333333;
        font-size: 22px;
        font-weight: 500;
    }

    .password-requirements {
        text-align: left;
        font-size: 12px;
        margin-top: 10px;
        padding-left: 20px;
        color: #666;
        list-style-type: disc;
    }

    /* Campos de entrada con botón de mostrar/ocultar */
    .password-container {
        position: relative;
        width: 100%;
        margin-bottom: 15px;
    }

    .input-password {
        width: 100%;
        padding: 12px 15px;
        padding-right: 40px;
        border: 1px solid #dddddd;
        border-radius: 10px;
        font-size: 16px;
        background-color: #fafafa;
    }

    .input-password:focus {
        border-color: #DA533A;
        outline: none;
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #e4573d;
    }

    /* Botón de confirmación */
    .confirm-button {
        width: 100%;
        background-color: #e4573d;
        color: #ffffff;
        border: none;
        padding: 12px;
        border-radius: 10px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .confirm-button:disabled {
        background-color: #ddd;
        cursor: not-allowed;
    }

    .confirm-button:hover:enabled {
        background-color: #CF4F37;
    }

    /* Menú de breadcrumb */
    .breadcrumb-container {
        margin: 15px auto;
        background-color: transparent;
        padding: 0px;
        padding-left: 3%;
        text-align: center;
    }

    .breadcrumb-menu {
        display: inline-block;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .breadcrumb-menu li {
        display: inline-block;
        margin: 0 8px;
    }

    .breadcrumb-menu li a {
        color: #e4573d;
        transition: color 0.3s ease-in-out;
        text-decoration: none;
        font-weight: 500;
    }

    .breadcrumb-menu li a:hover {
        color: #e4573d;
    }

    /* Responsivo */
    @media (max-width: 768px) {
        .reset-password-container {
            padding: 30px 20px;
        }

        .breadcrumb-container {
            padding: 0 10px;
            margin: 10px auto;
        }
    }
</style>

<main id="vue-content" v-cloak>
    <!-- Navbar -->
    <section id="vue-navbar" v-cloak>
        <div class="slider-active single-slider">
            <div class="background-container">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div data-animation="fadeInUp" data-delay=".3s" class="bg-light rounded-pill shadow py-2 px-5 d-inline-block align-items-center">
                                <h5 class="mb-0">
                                    Bienvenido {{nombre_usuario}}
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Breadcrumb -->
    <div id="vue-content">
        <nav class="breadcrumb-container" aria-label="Breadcrumb">
            <ol class="breadcrumb-menu">
                <li class="breadcrumb-item">
                    <a href="<?php echo htmlspecialchars($ref_rel . 'perfil_cliente', ENT_QUOTES, 'UTF-8'); ?>" class="breadcrumb-link">
                        <i class="fas fa-key breadcrumb-icon"></i> Restablecer contraseña
                    </a>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Contenido principal -->
    <div class="main-container">
        <div class="reset-password-container">
            <h4>Actualiza tu contraseña</h4>
            <div class="password-container">
                <input type="password" placeholder="Nueva contraseña" id="password" v-model="password" class="input-password">
                <i :class="password_visible1 ? 'fas fa-eye-slash' : 'fas fa-eye'" class="toggle-password" @click="toggle_password('password', 'password_visible1')"></i>
            </div>
            <div class="password-container">
                <input type="password" placeholder="Confirma tu contraseña" id="password2" v-model="password2" class="input-password">
                <i :class="password_visible2 ? 'fas fa-eye-slash' : 'fas fa-eye'" class="toggle-password" @click="toggle_password('password2', 'password_visible2')"></i>
            </div>
            <ul class="password-requirements">
                <li>Debe contener al menos una letra mayúscula.</li>
                <li>Debe incluir al menos un número.</li>
                <li>Debe tener una longitud mínima de 8 caracteres.</li>
            </ul>
            <button class="confirm-button" :disabled="!password || !password2" @click="confirmar_cambio">Confirmar</button>
        </div>
    </div>
</main>
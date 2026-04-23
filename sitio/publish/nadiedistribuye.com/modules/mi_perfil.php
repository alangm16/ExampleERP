<?php
$usuario = $_SESSION['usuario'];
?>

<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>

<style>
    /* Estilos Generales */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #fff;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .breadcrumb-menu li a {
        color: #e4573d;
        transition: color 0.3s ease-in-out;
        text-decoration: none;
        font-weight: 500;
    }

    /* Contenedor Principal */
    .main-container {
        display: flex;
        flex-direction: column;
        padding: 20px;
    }

    /* Contenedor Horizontal */
    .horizontal-container {
        display: flex;
        justify-content: space-between;
        align-items: stretch;
        flex-wrap: wrap;
        gap: 20px;
    }

    /* Columnas */
    .left-column,
    .right-column {
        flex: 1;
        background-color: #fff6f7;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        padding: 20px;
        max-width: 48%;
        display: flex;
        flex-direction: column;
        min-height: 100%;
    }

    /* Columna Izquierda */
    .left-column .card-body {
        text-align: center;
        flex-grow: 1;
        background-color: #fff;
        border-radius: 12px;
    }

    .left-column .symbol-label img {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e4573d;
    }

    .left-column h4 {
        font-size: 22px;
        margin-top: 15px;
    }

    .left-column .text-muted {
        font-size: 15px;
        color: #666;
        margin-bottom: 10px;
    }

    .left-column .boton {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 30px;
        font-size: 16px;
        background-color: #e4573d;
        color: #fff;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s;
    }

    .left-column .boton:hover {
        background-color: #d13c24;
        transform: translateY(-2px);
    }

    /* Columna Derecha */
    .right-column {
        padding: 0px;
    }

    .right-column .card-header {
        background-color: #e4573d;
        color: #ffffff;
        padding: 15px 20px;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .right-column .card-header h3 {
        font-size: 20px;
    }

    .right-column .card-body {
        border-radius: 15px;
        padding-top: 20px;
        background-color: #fff;
    }

    /* Modal */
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
        z-index: 999;
    }

    .modal-container {
        background: #ffffff;
        border-radius: 15px;
        padding: 30px;
        width: 90%;
        max-width: 400px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        position: relative;
        text-align: center;
    }

    .modal-body h3 {
        font-size: 20px;
        margin-bottom: 15px;
        padding: 10px;
    }

    .input-password {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #cccccc;
        border-radius: 8px;
        font-size: 16px;
    }

    .confirm-button {
        width: 100%;
        padding: 12px;
        background-color: #000;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .close-button {
        margin: 0;
    }

    .confirm-button:hover {
        background-color: #333;
    }

    .modal-close {
        position: absolute;
        top: 35px;
        right: 30px;
    }

    /* Responsivo */
    @media (max-width: 992px) {
        .left-column,
        .right-column {
            max-width: 100%;
        }
    }

    @media (max-width: 768px) {
        .left-column .symbol-label img {
            width: 100px;
            height: 100px;
        }

        .left-column h4 {
            font-size: 18px;
        }

        .right-column .card-header h3 {
            font-size: 18px;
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

    <!-- Contenedor principal -->
    <div class="container">
        <div class="main-container">
            <!-- Breadcrumb -->
            <nav class="breadcrumb-container">
                <ol class="breadcrumb-menu">
                    <li class="breadcrumb-item">
                        <a href="<?php echo $ref_rel; ?>perfil_cliente" class="breadcrumb-link">
                            <i class="fas fa-user-circle breadcrumb-icon" style="font-size: x-large;"></i> Detalles de mi cuenta
                        </a>
                    </li>
                </ol>
            </nav>

            <!-- Contenido de la página -->
            <div class="horizontal-container">
                <!-- Columna Izquierda -->
                <div class="left-column">
                    <div class="card-body">
                        <div class="symbol-label">
                            <img src="assets/images/no-image.png" alt="Sin imagen">
                        </div>
                        <h4>{{cliente.NOMBRE}}</h4>
                        <div class="text-muted">
                            <i class="la la-map-marker"></i> {{direccion}}
                        </div>
                        <div class="text-muted">
                            <i class="flaticon2-new-email"></i> {{cliente.EMAIL}}
                        </div>
                        <div class="text-muted">
                            <i class="flaticon2-phone"></i> {{telefono}}
                        </div>
                        <button class="boton" @click="mostrar_modal">Cambiar contraseña</button>
                    </div>
                </div>

                <!-- Columna Derecha -->
                <div class="right-column">
                    <div class="card-header">
                        <h3>Datos generales</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <span>RFC:</span>
                            <a href="#">{{informacion.RFC}}</a>
                        </div>
                        <div class="form-group">
                            <span>Razón social:</span>
                            <a href="#">{{informacion.RAZON_SOCIAL}}</a>
                        </div>
                        <div class="form-group">
                            <span>Banco:</span>
                            <a href="#">{{informacion.BANCO}}</a>
                        </div>
                        <div class="form-group">
                            <span>Número de cuenta:</span>
                            <a href="#">{{informacion.NO_CUENTA}}</a>
                        </div>
                        <div class="form-group">
                            <span>Clabe interbancaria:</span>
                            <a href="#">{{informacion.CLAVE_INTERBANCARIA}}</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de cambio de contraseña -->
            <div v-if="showModal" class="modal-overlay">
                <div class="modal-container">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <div class="logo-container">
                            <div class="logo1">
                                <img src="assets/images/nadielogo2.png" alt="Logo">
                            </div>
                            <div class="modal-close">
                                <button class="close-button" style="font-size: xx-large;" @click="cerrar_modal">&times;</button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body">
                        <h3>Introduce tu contraseña actual para confirmar.</h3>
                        <input type="password" placeholder="Ingresa tu contraseña actual" id="password" v-model="password" class="input-password" autocomplete="current-password">
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="confirm-button" @click="confirmar_cambio">Confirmar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
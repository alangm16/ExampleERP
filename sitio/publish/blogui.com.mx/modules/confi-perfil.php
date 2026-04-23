<style>
    .swal2-confirm-button-coral {
        background-color: #F1928D !important;
        color: #ffffff !important;
        font-size: 14px;
        padding: 10px 24px;
        border-radius: 5px;
        border: none;
        box-shadow: none !important;
        cursor: pointer;
    }

    .swal2-confirm-button-coral:hover {
        background-color: #e6787a !important;
    }

    .swal2-cancel-button-default {
        background-color: #e0e0e0 !important;
        color: #000 !important;
        border-radius: 5px;
        font-size: 14px;
    }

/* Estilos completamente revisados para el modal de recorte - Responsivo hasta 280px */
.modal-2 {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100% !important;
    height: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    z-index: 1050 !important;
    overflow: auto !important;
    /* Cambiado a auto para permitir desplazamiento */
    margin: 0 !important;
    padding: 0 !important;
}

.modal-content {
    position: absolute !important;
    /* Cambiado a absolute para mejor posicionamiento */
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    /* Centrado perfecto */
    width: 90% !important;
    max-width: 380px !important;
    max-height: 90vh !important;
    /* Altura máxima para evitar desbordamientos */
    background-color: var(--secondary-bg) !important;
    border-radius: 8px !important;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.7) !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    padding: 12px !important;
    overflow-y: auto !important;
    /* Permite desplazamiento vertical si es necesario */
    z-index: 1051 !important;
    border: 1px solid var(--muted-text);
}

.form-text {
    font-size: 11px;
    color: #6c757d;
    margin-top: 4px;
    display: block;
}

.cropper-container {
    width: 100%;
    height: auto;
    max-height: 300px;
    /* Reducido para evitar desbordamientos */
    overflow: hidden;
    margin: 5px 0;
}

#imagecrop {
    display: block;
    max-width: 100%;
    max-height: 35vh;
}

.cropper-controls {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin: 6px 0;
    width: 100%;
    flex-wrap: wrap;
    /* Permite que los controles se ajusten en pantallas pequeñas */
}

.cropper-controls button {
    background-color: rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.2s;
    margin: 2px;
}

.cropper-controls button:hover {
    background-color: rgba(241, 146, 141, 0.7);
}

/* Estilos para tema light */
.dark .cropper-controls button {
    background-color: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(0, 0, 0, 0.3);
}

.dark .cropper-controls button:hover {
    background-color: rgba(232, 121, 121, 0.7);
}

#closeCrop {
    position: absolute;
    top: 8px;
    right: 8px;
    left: 3px;
    background-color: rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 1100;
    transition: background-color 0.2s;
}

#closeCrop:hover {
    background-color: rgba(241, 146, 141, 0.7);
}

/* Estilos para tema light */
.dark #closeCrop {
    background-color: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(0, 0, 0, 0.3);
    color: var(--text-color);
}

.dark #closeCrop:hover {
    background-color: rgba(232, 121, 121, 0.7);
}

.cropper-actions {
    width: 100%;
    margin-top: 6px;
    margin-bottom: 6px;
    display: flex;
    justify-content: center;
}

.recortarFoto {
    background-color: var(--accent-color);
    border: none;
    border-radius: 5px;
    padding: 5px 8px;
    color: white;
    cursor: pointer;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 5px;
    width: auto;
    height: fit-content;
    position: static;
    font-size: 14px;
    transition: background-color 0.2s;
}

.recortarFoto:hover {
    background-color: #e97b75;
}

.dark .recortarFoto:hover {
    background-color: #d66b65;
}

.cropper-view-box,
.cropper-face {
    border-radius: 50%;
}

@media only screen and (481px <=width <=884px) {
    #modal2 {
        height: 460px !important;
        top: 25% !important;
    }

    .modal-2 {
        left: 200px !important;
    }
}

@media (max-width: 540px) {
    .modal-2 {
        left: 100px !important;
    }
}

/* Media queries para diferentes tamaños de pantalla */
@media (max-width: 480px) {
    .modal-content {
        padding: 10px !important;
        width: 95% !important;
        max-height: 85vh !important;
    }

    .cropper-container {
        max-height: 270px;
    }

    .cropper-controls {
        gap: 4px;
    }

    .cropper-controls button {
        width: 26px;
        height: 26px;
    }

    #closeCrop {
        width: 26px;
        height: 26px;
    }

    #modal2 {
        height: 460px !important;
        top: 25% !important;
    }

    .modal-2 {
        left: 40px !important;
    }
}

@media (max-width: 420px) {
    .modal-2 {
        left: 32px !important;
    }
}

@media (max-width: 390px) {
    .modal-2 {
        left: 19px !important;
    }
}

@media (max-width: 375px) {
    .modal-2 {
        left: 12px !important;
    }
}

@media (max-width: 370px) {
    .modal-2 {
        left: 40px !important;
    }
}

@media (max-width: 360px) {
    .modal-2 {
        left: 5px !important;
    }
}

@media (max-width: 344px) {
    .modal-2 {
        left: -2px !important;
    }
}

/* Ajustes específicos para pantallas muy pequeñas (280px) */
@media (max-width: 290px) {
    .modal-content {
        padding: 6px !important;
        border-radius: 5px !important;
        max-height: 95vh !important;
    }

    .cropper-container {
        max-height: 180px;
        margin: 3px 0;
    }

    #imagecrop {
        max-height: 25vh;
    }

    .cropper-controls {
        gap: 2px;
        margin: 3px 0;
    }

    .cropper-controls button {
        width: 22px;
        height: 22px;
        margin: 1px;
    }

    #closeCrop {
        width: 22px;
        height: 22px;
    }

    .recortarFoto {
        padding: 3px 5px;
        font-size: 11px;
        gap: 2px;
    }

    #modal2 {
        height: 460px !important;
        top: 25% !important;
    }

    .modal-2 {
        left: 200px !important;
    }
}

.swal2-icon.swal2-info {
    border-color: #ffffff !important;
    color: #ffffff !important;
}

.configPerfil-notificaciones {
    /* margin: 0; */
}

.configPerfil-notificaciones .form-text {
    margin-left: 0;
    margin-top: 22px;
}

.switch-container {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 8px;
}

.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 24px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: 0.3s ease;
    border-radius: 24px;
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.3);
}

.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 2px;
    bottom: 2px;
    background-color: white;
    transition: 0.3s ease;
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

input:checked+.slider {
    background-color: #F1928D;
}

input:checked+.slider:before {
    transform: translateX(26px);
}

.switch-label {
    font-size: 14px;
    color: var(--text-color);
    font-weight: 500;
}

.dark .slider {
    background-color: #555;
}

.dark .switch-label {
    color: var(--text-color);
}

.dark input:checked+.slider {
    background-color: #F1928D;
}

.switch:hover .slider {
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.4), 0 0 0 3px rgba(241, 146, 141, 0.1);
}

input:checked+.slider:hover {
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.4), 0 0 0 3px rgba(241, 146, 141, 0.2);
}

.email-verification-section {
    margin-top: 8px;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #F1928D;
}

.email-verification-section .form-text {
    margin-bottom: 8px;
    color: #6c757d;
    font-size: 12px;
}

.email-verification-section .btn {
    background-color: #F1928D;
    color: white;
    font-size: 12px;
    padding: 6px 12px;
    border-radius: 4px;
    border: none;
    transition: all 0.2s ease;
}

.email-verification-section .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
}

.perfil-loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 300px;
  gap: 15px;
}

.spinner {
  width: 48px;
  height: 48px;
  border: 5px solid #ddd;
  border-top-color: #e87979; /* Color rosa blogui xd*/
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.perfil-loading p {
  font-size: 14px;
  color: #777;
}


@media (max-width: 480px) {
    .switch-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .switch-label {
        font-size: 13px;
    }

    .configPerfil-notificaciones .form-text {
        margin-top: 4px;
    }
}

@media (max-width: 460px) {
    .configPerfil-perfil-form {
        font-size: 10px!important;
    }

    .switch-label {
        font-size: 13px;
    }

    .configPerfil-notificaciones .form-text {
        margin-top: 4px;
    }
}
[v-cloak] {display: none !important;}

.titulo-inicio {
  display: flex;
  align-items: center;
  gap: 6px;
  padding-left: 20px;
  margin-top: 20px;
}

.titulo-inicio svg {
  width: 28px;
  height: 28px;
  margin: 0;
  padding: 0;
  display: block;
  transform: translateY(10px); 
}

.titulo-inicio svg * {
  stroke: #363636;
  fill: #363636;
}

.dark .titulo-inicio svg * {
  stroke: #f2efe6;
  fill: #f2efe6;
}

.titulo-inicio h1 {
  margin: 0;
  padding: 0;
}

.rs-link-wrapper {
    display: flex;
    align-items: center;
}

.rs-link-prefix {
    padding-right: 10px;
    border-right: none;
    white-space: nowrap;
}

/* ========== ESTILOS PARA INPUTS DEMOGRAFICOS ========== */

/* Aplica la misma familia tipográfica en todos los inputs */
.configPerfil-form-input,
.configPerfil-form-input[type="date"],
.configPerfil-form-input[type="text"],
.configPerfil-form-input[type="email"],
.configPerfil-form-input[type="tel"],
.configPerfil-form-input select {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
    font-size: 18px !important;
    letter-spacing: 0.01em !important;
}

.configPerfil-form-input,
.rs-link-input,
.rs-name {
    width: 100%;
    max-width: 100%!important;
}

@media (max-width: 600px) {
    * {
        min-width: 0;
    }
    /* Labels arriba, inputs abajo */
    .configPerfil-form-grupo {
        flex-direction: column;
    }

    .configPerfil-form-etiqueta {
        margin-bottom: 6px;
    }

    /* Redes sociales */
    .rs-card-content {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }

    .rs-fields {
        width: 100%;
    }
        /* Wrapper del link */
    .rs-link-wrapper {
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
    }

    .rs-link-prefix {
        width: 100%;
        padding: 6px 10px;
        border-radius: 6px;
        text-align: left;
    }

    .rs-link-input {
        width: 100%;
    }

    /* Botones no se aplastan */
    .rs-actions {
        align-self: flex-end;
    }

}
@media (max-width: 460px) {
    .rs-link-prefix {
        font-size: 16px;
    }
}
@media (max-width: 400px) {
    .rs-link-prefix {
        font-size: 16px;
        padding-right: 20px;
    }
}
@media (max-width: 370px) {

    h1, h2, h3 {
        font-size: 1rem;
    }

    .configPerfil-form-input,
    .rs-link-input,
    .rs-name {
        font-size: 12px;
        padding: 8px;
    }

    .rs-card {
        padding: 8px;
    }

    .rs-delete-btn {
        transform: scale(0.85);
    }
}

/* Cambiar color del icono del calendario (Chrome, Edge, Safari) */
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(62%) sepia(39%) saturate(774%) hue-rotate(313deg) brightness(180%) contrast(60%);
    /* Este filtro convierte el icono a #F1928D */
    cursor: pointer;
    font-size: 18px;
    padding: 2px;
}

input[type="date"]::-webkit-calendar-picker-indicator:hover {
    filter: invert(52%) sepia(29%) saturate(1074%) hue-rotate(313deg) brightness(95%) contrast(90%);
}

/* Estilo para tema oscuro */
.dark input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(62%) sepia(39%) saturate(774%) hue-rotate(313deg) brightness(99%) contrast(93%);
}

.dark input[type="date"]::-webkit-calendar-picker-indicator:hover {
    filter: invert(52%) sepia(29%) saturate(1074%) hue-rotate(313deg) brightness(95%) contrast(90%);
}

/* Para Firefox */
input[type="date"]::-moz-calendar-picker-indicator {
    filter: invert(62%) sepia(39%) saturate(774%) hue-rotate(313deg) brightness(99%) contrast(93%);
    cursor: pointer;
}

input[type="date"]::-moz-calendar-picker-indicator:hover {
    filter: invert(52%) sepia(29%) saturate(1074%) hue-rotate(313deg) brightness(95%) contrast(90%);
}

/* Asegurar que el texto dentro del input de fecha use la misma fuente */
input[type="date"]::-webkit-datetime-edit {
    font-family: inherit !important;
}

input[type="date"]::-webkit-datetime-edit-fields-wrapper {
    font-family: inherit !important;
}

input[type="date"]::-webkit-datetime-edit-text,
input[type="date"]::-webkit-datetime-edit-month-field,
input[type="date"]::-webkit-datetime-edit-day-field,
input[type="date"]::-webkit-datetime-edit-year-field {
    font-family: inherit !important;

}
.field-highlight {
    border: 2px solid #F1928D !important;
    background-color: rgba(241, 146, 141, 0.05) !important;
    box-shadow: 0 0 15px rgba(241, 146, 141, 0.4) !important;
    animation: highlightPulse 2s infinite ease-in-out;
}

@keyframes highlightPulse {
    0% { box-shadow: 0 0 8px rgba(241, 146, 141, 0.3); }
    50% { box-shadow: 0 0 20px rgba(241, 146, 141, 0.7); }
    100% { box-shadow: 0 0 8px rgba(241, 146, 141, 0.3); }
}
.field-highlight option {
    background-color: #171717 !important;
    color: #ffffff !important;           
}

.field-highlight {
    color-scheme: dark; 
}

</style>

<?php
// Incluir el gestor de sesiones
require_once $ref_rel . "includes/session-manager.php";

// Manejar actualización de sesión desde JavaScript
if (isset($_POST['actualizarSesion']) && $_POST['actualizarSesion'] === '1') {
    $userData = [
        'ID' => $_POST['ID'] ?? null,
        'EMAIL' => $_POST['EMAIL'] ?? null,
        'ID_INSTANCIA' => $_POST['ID_INSTANCIA'] ?? null,
        'NOMBRE' => $_POST['NOMBRE'] ?? null,
        'USUARIO' => $_POST['USUARIO'] ?? null,
        'FOTO_PERFIL' => $_POST['FOTO_PERFIL'] ?? null,
        'BIOGRAFIA' => $_POST['BIOGRAFIA'] ?? null,
        'INSIGNIA' => $_POST['INSIGNIA'] ?? null,
        'LINK_EXTERNO' => $_POST['LINK_EXTERNO'] ?? null,
        'NOTIFICACIONES_EMAIL' => $_POST['NOTIFICACIONES_EMAIL'] ?? null
    ];
    
    // Actualizar la sesión usando BloguiSessionManager
    echo BloguiSessionManager::setUserSession((object)$userData);
    
    // Redirigir de vuelta a la página de configuración
    echo "<script>window.location.href = './confi-perfil';</script>";
    exit;
}
?>

<main>
    <!-- Cropper js -->
    <script src="./assets/js/cropper/cropper.js"></script>
    <div class="todo">
        <div class="perfil-titulo" style="z-index: 2;">
            <div class="titulo-inicio">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-profile">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>
                </svg>
                <h1>Mi Perfil<span>.</span></h1>
            </div>
            <div class="perfil-separador"></div>
        </div>
        <?php include_once $ref_rel . "menu-lateral.php"; ?>
        <?php require_once $ref_rel . "menu-header.php" ?>

        <section class="main-articulos" id="appPerfil" v-cloak>
            <div class="configPerfil-contenedor">
                <div class="configPerfil-header-padre">
                    <button v-if="esUsuarioActivo" @click="volverMenu" class="configPerfil-btn-volver">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg>
                    </button>
                    <h2>Mi Perfil</h2>
                </div>
                <template v-if="!cargado">
                    <div class="perfil-loading">
                    <div class="spinner"></div>
                    <p>Cargando perfil...</p>
                    </div>
                </template>
                <div v-if="cargado">
                    <!-- Datos de perfil -->
                    <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div v-if="esUsuarioActivo && usuario?.ID" class="configPerfil-seccion-vista">
                                    <div class="configPerfil-contenido-seccion">
                                        <div class="configPerfil-perfil-form">
                                            <!-- Contenedor de Avatar -->
                                            <div class="configPerfil-avatar-container row">
                                            <!-- Fila del Avatar -->
                                            <div class="col-12 col-md-4">
                                                    <div class="image-input image-input-outline"
                                                        :style="{ backgroundImage: 'url(' + (usuario.FOTO_PERFIL && typeof global_reposerver !== 'undefined' ? 
                                                            `${global_reposerver}/public/${usuario.FOTO_PERFIL}` : './assets/images/perfil.svg') + ')' }">
                                                        <div class="image-input-wrapper"></div>
                                                    </div>
                                                </div>
                                            <div class="col-12 col-md-8">
                                                <div class="configPerfil-cambiar-avatar" @click="seleccionarFoto">
                                                    Cambiar foto</div>
                                                <input type="file" name="foto_perfil" ref="fileInput"
                                                        style="display: none" @change="procesarFoto" accept="image/*">
                                                <span @click="eliminarFotoPerfil" class="borrar-foto"
                                                    title="Eliminar foto de perfil">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                        viewBox="0 0 24 24">
                                                        <path fill="none" stroke="#F5F5DC" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                                d="M18 6L6 18M6 6l12 12" />
                                                    </svg>
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Formulario de datos -->
                                        <div class="configPerfil-form-grupo row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Nombre</label>
                                            <div class="col-12 col-md-10">
                                                <input type="text" class="configPerfil-form-input" :class="{ 'field-highlight': isHighlighted('nombre') }" v-model="usuario.NOMBRE">                                            </div>
                                        </div>

                                        <div class="configPerfil-form-grupo row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Email</label>
                                            <div class="col-12 col-md-10">
                                                <input type="email" class="configPerfil-form-input"
                                                    v-model="usuario.EMAIL" readonly @click="mostrarMensajeEmail"
                                                    @focus="mostrarMensajeEmail" style="cursor: not-allowed;">
                                                <div v-if="usuario.VERIFICADO == '0'"
                                                    class="email-verification-section">
                                                    <span class="form-text text-muted">Tu cuenta no está verificada.</span>
                                                    <button @click="reenviarCorreoVerificacion" type="button"
                                                        class="btn btn-sm btn-light-primary mt-2">
                                                        <i class="fas fa-envelope text-primary mr-2"></i>
                                                        Reenviar correo de verificación
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="configPerfil-form-grupo row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Usuario</label>
                                            <div class="col-12 col-md-10">
                                                <input type="text" class="configPerfil-form-input"
                                                    v-model="usuario.USUARIO">
                                            </div>
                                        </div>

                                        <!-- Campo de Fecha de Nacimiento -->
                                        <div class="configPerfil-form-grupo row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Fecha de nacimiento</label>
                                            <div class="col-12 col-md-10">
                                                <input type="date" class="configPerfil-form-input" :class="{ 'field-highlight': isHighlighted('fecha de nacimiento') }" v-model="usuario.FECHA_NACIMIENTO">
                                            <span class="form-text text-muted">Este dato es obligatorio.</span>
                                            </div>
                                        </div>
                                        <!-- Campo de Sexo -->
                                        <div class="configPerfil-form-grupo row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Sexo</label>
                                            <div class="col-12 col-md-10">
                                                <select class="configPerfil-form-input" :class="{ 'field-highlight': isHighlighted('sexo') }" v-model="usuario.SEXO">
                                                    <option value="">Selecciona una opción</option>
                                                    <option value="H">Hombre</option>
                                                    <option value="M">Mujer</option>
                                                    <option value="NB">No binario</option>
                                                    <option value="PREFIERO_NO_DECIR">Prefiero no decir</option>
                                                </select>
                                                <span class="form-text text-muted">Este dato es obligatorio.</span>
                                            </div>
                                        </div>
                                        <!-- Campo de Telefono -->
                                        <div class="configPerfil-form-grupo row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Teléfono</label>
                                            <div class="col-12 col-md-10">
                                                <input type="tel" class="configPerfil-form-input" :class="{ 'field-highlight': isHighlighted('telefono') }" v-model="usuario.TELEFONO" maxlength="15" @input="limitarTelefono">
                                                <span class="form-text text-muted">Este dato es obligatorio.</span>
                                            </div>
                                        </div>

                                        <div class="configPerfil-form-grupo configPerfil-biografia row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Biografía</label>
                                            <div class="col-12 col-md-10">
                                                <div class="grow-wrap">
                                                    <textarea class="configPerfil-form-input" id="bio"
                                                        placeholder="Biografía" v-model="usuario.BIOGRAFIA" ref="bio"
                                                        @input="ajustarAltura" :maxlength="maxLength"></textarea>
                                                    <div v-if="usuario.BIOGRAFIA?.length > 0" class="char-count">
                                                    {{ wordCount }}/35</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="configPerfil-form-grupo configPerfil-biografia row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Redes
                                                sociales</label>
                                            <div class="col-12 col-md-10">
                                                <div class="row">
                                                    <div v-for="(red, index) in redes" :key="index"
                                                        class="col-md-6 mb-3">
                                                        <div :class="['rs-card', { active: red.activo }]">
                                                            <div class="rs-card-content">
                                                                <div class="rs-icon-wrapper">
                                                                    <div :class="['rs-icon', { active: red.activo }]">
                                                                        <template v-if="isSvgIcon(red.icono)">
                                                                            <span :class="['svg-icon', getSvgClass(red.icono)]" aria-hidden="true"></span>
                                                                        </template>
                                                                        <i v-else :class="red.icono"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="rs-fields">
                                                                    <div class="rs-field">
                                                                        <select v-model="red.selectedRed"
                                                                            @change="onRedSelectChange(index, $event.target.value)"
                                                                            class="rs-name">
                                                                            <option
                                                                                v-for="(redOption, optionIndex) in opcionesRedes"
                                                                                :key="optionIndex"
                                                                                :value="redOption.NOMBRE">
                                                                                {{ redOption.NOMBRE }}
                                                                            </option>
                                                                        </select>
                                                                        <span class="rs-helper-text">Medios</span>
                                                                    </div>
                                                                    <div class="rs-field">
                                                                        <div class="rs-link-wrapper">
                                                                            <span v-show="red.selectedRed !== 'Sitio web'" class="rs-link-prefix">
                                                                                {{ red.prefijoVisual }}
                                                                            </span>

                                                                            <input type="text"
                                                                                class="rs-link-input"
                                                                                :placeholder="red.placeholder"
                                                                                v-model="red.enlaceTemporal"
                                                                                @input="onEnlaceInput($event.target.value, index)" />
                                                                        </div>
                                                                        <span class="rs-helper-text rs-link-helper">Enlace a tu perfil</span>
                                                                    </div>
                                                                </div>
                                                                <div class="rs-actions">
                                                                    <button v-if="redes[index].activo || redes.length > 1"
                                                                        class="rs-delete-btn" type="button"
                                                                        title="Eliminar red social"
                                                                        @click="eliminarRed(index)">
                                                                        <i class="fas fa-trash-alt"></i>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <div class="rs-link-actions" v-if="red.dirty || red.error">
                                                                <span v-if="red.error"
                                                                    class="rs-error-message text-danger"
                                                                    style="margin-right: auto;">
                                                                    {{ red.error }}
                                                                </span>
                                                                <button v-if="red.dirty"
                                                                    class="rs-btn-guardar"
                                                                    :disabled="red.saving"
                                                                    @click="guardarEnlace(index)">
                                                                    {{ red.saving ? 'Guardando...' : 'Guardar' }}
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div v-if="redes.length < 5">
                                                    <button @click="agregarRed" class="guardarRed-btn">Agregar</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                        </div>


                                        <div class="configPerfil-form-grupo configPerfil-notificaciones row">
                                            <label class="configPerfil-form-etiqueta col-12 col-md-2">Notificaciones por email</label>
                                            <div class="col-12 col-md-10">
                                                <div class="switch-container">
                                                    <label class="switch">
                                                        <input type="checkbox" v-model="usuario.NOTIFICACIONES_EMAIL">
                                                        <span class="slider"></span>
                                                    </label>
                                                    <span class="switch-label">
                                                        {{ usuario.NOTIFICACIONES_EMAIL ? 'Activado' : 'Desactivado' }}
                                                    </span>
                                                </div>
                                                <span class="form-text text-muted">Recibe notificaciones sobre actividad en tu perfil y artículos.</span>
                                            </div>
                                        </div>

                                            <div style="display: flex; flex-direction: column; align-items: flex-end; grid-column: 1 / -1; width: 100%; gap: 8px;">
                                                <span v-if="hasDirtyRedesSociales" class="form-text text-muted" style="color: #F1928D; font-weight: 600; text-align: right;">
                                                    Parece que hiciste cambios en tus redes sociales. Se guardarán automáticamente al actualizar tu perfil.
                                                </span>
                                                <button class="configPerfil-guardar-btn"
                                                    :disabled="cargando"
                                                    @click="guardarCambios(false)">
                                                    {{ cargando ? 'Guardando...' : 'Guardar cambios' }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Cambio de contraseña y dar de baja/alta -->
                    <template v-if="esUsuarioActivo">
                        <div class="configPerfil-seccion-password">
                            <h3 class="configPerfil-password-titulo">
                                {{ esUsuarioNormal ? 'Cambiar contraseña o dar de baja' : 'Eliminar cuenta' }}
                            </h3>
                            <div v-if="esUsuarioNormal" class="configPerfil-password-form">
                                <div class="configPerfil-form-grupo">
                                    <label class="configPerfil-form-etiqueta">
                                    {{
                                        mensajeLabel
                                    }}
                                    </label>
                                <div v-if="!passwordValidada && opcionSeleccionada!=''">
                                    <div class="password-container" style="position: relative; display: flex; width: 100%;">
                                        <input :type="password === '' ? 'text' : (mostrarPassword ? 'text' : 'password')" class="configPerfil-form-input"
                                            style="width: 100%;" v-model="password" placeholder="Ingresa tu contraseña actual">
                                        <div @click="togglePassword"
                                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                            <div v-if="mostrarPassword">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" class="password-icon">
                                                    <path
                                                        d="M12 6C8.76722 6 5.83509 7.80147 4 10.5C5.83509 13.1985 8.76722 15 12 15C15.2328 15 18.1649 13.1985 20 10.5C18.1649 7.80147 15.2328 6 12 6Z"
                                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M12 13C13.3807 13 14.5 11.8807 14.5 10.5C14.5 9.11929 13.3807 8 12 8C10.6193 8 9.5 9.11929 9.5 10.5C9.5 11.8807 10.6193 13 12 13Z"
                                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div v-else>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" class="password-icon">
                                                    <path d="M2 10.5C2 10.5 5.5 15 12 15C18.5 15 22 10.5 22 10.5" stroke="currentColor"
                                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M12 15V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path d="M20 14L21 17" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M4 14L3 17" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M18 17L19 20" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M6 17L5 20" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M12 15V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <p v-if="passwordError" class="configPerfil-error-mensaje">{{ passwordError }}</p>
                                    <a v-if="intentosPassword > 0" href="#" class="configPerfil-olvido-password"
                                        @click.prevent="enviarEmailRecuperacion">
                                        ¿Olvidaste tu contraseña?
                                    </a>
                                </div>
                            </div>
                            <div v-if="passwordValidada && opcionSeleccionada==='password'" class="configPerfil-form-grupo configPerfil-nueva-pass">
                                <label class="configPerfil-form-etiqueta">Nueva contraseña</label>

                                <div class="password-container" style="position: relative; display: flex; width: 100%;">
                                    <input :type="mostrarPasswordNueva ? 'text' : 'password'"
                                        class="configPerfil-form-input" style="width: 100%;" v-model="password_nueva"
                                        :disabled="!passwordValidada" @focus="mostrarPasswordRequisitos"
                                        @blur="ocultarPasswordRequisitos">
                                    <div @click="togglePasswordNueva"
                                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                        <div v-if="mostrarPasswordNueva">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" class="password-icon">
                                                <path
                                                    d="M12 6C8.76722 6 5.83509 7.80147 4 10.5C5.83509 13.1985 8.76722 15 12 15C15.2328 15 18.1649 13.1985 20 10.5C18.1649 7.80147 15.2328 6 12 6Z"
                                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M12 13C13.3807 13 14.5 11.8807 14.5 10.5C14.5 9.11929 13.3807 8 12 8C10.6193 8 9.5 9.11929 9.5 10.5C9.5 11.8807 10.6193 13 12 13Z"
                                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div v-else>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" class="password-icon">
                                                <path d="M2 10.5C2 10.5 5.5 15 12 15C18.5 15 22 10.5 22 10.5" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M12 15V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M20 14L21 17" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M4 14L3 17" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M18 17L19 20" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M6 17L5 20" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M12 15V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <p v-if="input_errors.password_nueva" class="configPerfil-error-mensaje">{{
                                    input_errors.password_nueva }}</p>
                                <!-- TOAST REQUISITOS DE CONTRASEÑA -->
                                <div v-if="isPasswordTyping && passwordValidada" class="password-tooltip" style="margin-top: 4px;">
                                    <ul>
                                        <li :class="{'valid': password_requirements.length}" style="font-size: 11px !important;">- Mínimo 8 caracteres</li>
                                        <li :class="{'valid': password_requirements.uppercase}" style="font-size: 11px !important;">- Al menos 1 mayúscula</li>
                                        <li :class="{'valid': password_requirements.lowercase}" style="font-size: 11px !important;">- Al menos 1 minúscula</li>
                                        <li :class="{'valid': password_requirements.number}" style="font-size: 11px !important;">- Al menos 1 número</li>
                                    </ul>
                                </div>
                            </div>
                            <div v-if="passwordValidada && opcionSeleccionada==='password'" class="configPerfil-form-grupo configPerfil-confirmar-pass">
                                <label class="configPerfil-form-etiqueta">Confirmar contraseña</label>
                                
                                <div class="password-container" style="position: relative; display: flex; width: 100%;">
                                    <input :type="mostrarPasswordConfirm ? 'text' : 'password'"
                                        class="configPerfil-form-input" style="width: 100%;" v-model="password_confirm"
                                        :disabled="!passwordValidada">
                                    <div @click="togglePasswordConfirm"
                                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                        <div v-if="mostrarPasswordConfirm">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" class="password-icon">
                                                <path
                                                    d="M12 6C8.76722 6 5.83509 7.80147 4 10.5C5.83509 13.1985 8.76722 15 12 15C15.2328 15 18.1649 13.1985 20 10.5C18.1649 7.80147 15.2328 6 12 6Z"
                                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M12 13C13.3807 13 14.5 11.8807 14.5 10.5C14.5 9.11929 13.3807 8 12 8C10.6193 8 9.5 9.11929 9.5 10.5C9.5 11.8807 10.6193 13 12 13Z"
                                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div v-else>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" class="password-icon">
                                                <path d="M2 10.5C2 10.5 5.5 15 12 15C18.5 15 22 10.5 22 10.5" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M12 15V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M20 14L21 17" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M4 14L3 17" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M18 17L19 20" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M6 17L5 20" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M12 15V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                
                                <p v-if="input_errors.password_confirm" class="configPerfil-error-mensaje">{{
                                    input_errors.password_confirm }}</p>
                                <!-- TOAST CONTRASEÑAS NO COINCIDEN -->
                                <div v-if="isPasswordConfirm && passwordValidada" class="password-tooltip" style="margin-top: 4px;">
                                    <ul>
                                        <li style="font-size: 10px !important;">Las contraseñas no coinciden</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div v-else style="margin-bottom: 15px;">
                            <span class="form-text text-muted">Tu cuenta está vinculada a Google. Para eliminar tu cuenta en Blogui, haz click en los botones de abajo.</span>
                        </div>
                        <button v-if="esUsuarioNormal && opcionSeleccionada!='' && !inCheckout" class="configPerfil-guardar-btn" 
                                @click="verificarPassword" 
                                :disabled="password === ''">
                            {{ passwordValidada ? 'Guardar cambios' : 'Verificar contraseña' }}
                        </button>
                        <div v-if="opcionSeleccionada===''">
                            <button class="configPerfil-guardar-btn" 
                                    @click="opcionSeleccionada='password'">
                                Cambiar contraseña
                            </button>
                            <button class="configPerfil-guardar-btn" 
                                    @click="opcionSeleccionada='checkout'">
                                Eliminar cuenta
                            </button>
                        </div>
                        <!-- Mostrar solo si la contraseña fue validada -->
                        <div v-show="opcionSeleccionada==='checkout'" v-if="passwordValidada || !esUsuarioNormal" style="margin-top: 15px; display: flex; flex-direction: column; gap: 10px;">
                            <!-- Baja temporal -->
                            <button class="configPerfil-guardar-btn" @click="darBajaTemporal">
                                Dar de baja
                            </button>
                            <!-- Eliminar cuenta -->
                            <button class="configPerfil-guardar-btn" @click="eliminarCuentaPermanente">
                                Eliminar cuenta permanentemente
                            </button>
                        </div>
                        </div>

                        <div class="configPerfil-seccion-password">
                            <h3 class="configPerfil-password-titulo">
                                <span v-if="mostrarBadgeInsignia">Insignia activa</span>
                                <span v-else>Insignia</span>
                            </h3>
                            <div class="configPerfil-password-form" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 15px; flex-wrap: wrap;">
                                <div class="configPerfil-form-grupo" style="flex: 1; min-width: 200px;">
                                    <label class="configPerfil-form-etiqueta" style="margin-bottom: 8px; display: block;">
                                        {{ descripcionInsignia }}
                                    </label>
                                    <span v-if="!mostrarBadgeInsignia" class="form-text text-muted" style="display: block; font-size: 0.85rem; color: var(--muted-text); margin-top: 4px;">
                                        {{ textoEstadoInsignia }}
                                    </span>
                                    <div v-if="mostrarBadgeInsignia" style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
                                        <img src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia verificada" style="width: 20px; height: 20px;">
                                        <span style="color: var(--accent-color); font-size: 0.9rem; font-weight: 500;">Tu cuenta está verificada</span>
                                    </div>
                                    <span v-if="insigniaError" class="configPerfil-error-mensaje" style="display: block; margin-top: 8px;">
                                        {{ insigniaError }}
                                    </span>
                                </div>
                                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-start; margin-top: 0;">
                                    <button v-if="mostrarBotonSolicitar" class="configPerfil-guardar-btn" 
                                            @click="solicitarInsignia"
                                            :disabled="insigniaSolicitando || insigniaCargando"
                                            style="margin-top: 0; margin-left: auto;">
                                        <span v-if="insigniaSolicitando">Solicitando...</span>
                                        <span v-else>Solicitar insignia</span>
                                    </button>
                                    <button v-if="mostrarBotonCancelar" class="configPerfil-guardar-btn" 
                                            @click="cancelarInsignia"
                                            :disabled="insigniaSolicitando || insigniaCargando"
                                            style="margin-top: 0; margin-left: auto;">
                                        <span v-if="insigniaSolicitando">Cancelando...</span>
                                        <span v-else>Cancelar solicitud</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div v-else class="configPerfil-seccion-password">
                        <!-- Sección para dar de alta nuevamente la cuenta -->
                        <h3 class="configPerfil-password-titulo">
                            Reactivar cuenta
                        </h3>
                        <div class="configPerfil-password-form">
                            <div class="configPerfil-form-grupo">
                                <label class="configPerfil-form-etiqueta">
                                    Vuelve a dar de alta tu cuenta para seguir interactuando en Blogui.
                                </label>
                            </div>
                        </div>
                        <button class="configPerfil-guardar-btn" 
                                @click="reactivarCuenta">
                            Reactivar cuenta
                        </button>
                    </div>
                </div>
                <!-- Modal para recorte de imagen -->
                <div v-if="modalVisible2 && (fotoPreview || usuario.FOTO_PERFIL)" class="modal-2" id="modal2" @click.self="confirmarCerrarModal">
                    <div class="modal-content">
                        <div class="cropper-container">
                            <img id="imagecrop" :src="fotoPreview || usuario.FOTO_PERFIL" alt="Imagen a recortar">
                        </div>

                        <div class="cropper-controls">
                            <button id="rotateLeft" title="Rotar izquierda">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                    <path fill="#F5F5DC"
                                        d="M13 22q-1.275 0-2.5-.35T8.2 20.6l1.45-1.45q.775.425 1.625.638T13 20q2.925 0 4.962-2.038T20 13t-2.037-4.962T13 6h-.15l1.55 1.55L13 9L9 5l4-4l1.4 1.45L12.85 4H13q3.75 0 6.375 2.625T22 13q0 1.875-.712 3.513t-1.925 2.85t-2.85 1.925T13 22m-6-3l-6-6l6-6l6 6zm0-2.85L10.15 13L7 9.85L3.85 13zM7 13" />
                                </svg>
                            </button>
                            <button id="rotateRight" title="Rotar derecha">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                    <path fill="#F5F5DC"
                                        d="M11 22q-1.875 0-3.512-.712t-2.85-1.925t-1.926-2.85T2 13q0-3.75 2.625-6.375T11 4h.15L9.6 2.45L11 1l4 4l-4 4l-1.4-1.45L11.15 6H11Q8.075 6 6.038 8.038T4 13t2.038 4.963T11 20q.875 0 1.725-.213t1.625-.637l1.45 1.45q-1.075.7-2.3 1.05T11 22m6-3l-6-6l6-6l6 6zm0-2.85L20.15 13L17 9.85L13.85 13zM17 13" />
                                </svg>
                            </button>
                            <button id="zoomIn" title="Acercar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                    <path fill="#F5F5DC" d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6z" />
                                </svg>
                            </button>
                            <button id="zoomOut" title="Alejar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                    <path fill="#F5F5DC" d="M19 11H5v2h14z" />
                                </svg>
                            </button>
                        </div>

                        <div class="cropper-actions">
                            <button type="button" @click="guardarRecorte" class="recortarFoto">
                                Guardar recorte
                            </button>
                        </div>

                        <button id="closeCrop" title="Cerrar" @click="confirmarCerrarModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                                <path fill="#F5F5DC"
                                    d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
                            </svg>
                        </button>
                    </div>
                </div>
        </section>
    </div>
</main>
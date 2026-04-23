<style>
    .main-articulos { 
        padding: 20px; 
        position: relative; 
        height: calc(100dvh - 25dvh);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .titulo-inicio { display: flex; align-items: center; gap: 6px; padding-left: 20px; margin-top: 20px; }
    .titulo-inicio h1 { margin: 0; padding: 0; }
    .perfil-separador { width: 100%; height: 1px; background: #D6D5D5; margin-top: 10px; }
    .apelar-container { 
        display: flex; 
        width: 100%; 
        height: 100%;
        flex: 1;
    }
    .apelar-card { 
        width: 100%; 
        background: var(--primary-bg); 
        border-radius: 15px; 
        padding: 24px; 
        border: 1px solid rgba(0,0,0,.1);
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .apelar-header { 
        display: flex; 
        align-items: center; 
        flex-shrink: 0;
    }
    .apelar-header h3 { margin: 0; font-size: 20px; font-weight: 600; }
    .apelar-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    .apelar-icon {
        width: 80px;
        height: 80px;
        margin-bottom: 20px;
        opacity: 0.7;
    }
    .apelar-title {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 12px;
        color: var(--text-primary);
    }
    .apelar-subtitle {
        font-size: 16px;
        color: var(--text-secondary);
        margin-bottom: 24px;
        max-width: 500px;
        line-height: 1.5;
    }
    .apelar-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .btn-apelar { 
        background: #F1928D; 
        color: #fff; 
        padding: 12px 24px; 
        border-radius: 8px; 
        border: none; 
        cursor: pointer; 
        font-weight: 600; 
        font-size: 14px;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-block;
    }
    .btn-apelar:hover {
        background: #e67e7a;
        transform: translateY(-1px);
    }
    .btn-volver { 
        background: transparent; 
        color: #000; 
        padding: 8px 12px; 
        border-radius: 8px; 
        border: none; 
        cursor: pointer; 
        font-weight: 600; 
        font-size: 20px;
        transition: all 0.2s ease;
    }
    .dark .btn-volver { 
        color: #fff; 
    }
    .btn-volver:hover {
        color: #F1928D;
    }
    
    .modal-apelacion {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    
    .modal-apelacion.show {
        opacity: 1;
        visibility: visible;
    }
    
    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 30px;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }
    
    .modal-header {
        text-align: center;
        margin-bottom: 25px;
    }
    
    .modal-title {
        font-size: 24px;
        font-weight: bold;
        color: #333;
        margin: 0;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
    }
    
    .form-control {
        width: 100%;
        padding: 12px;
        border: 2px solid #e1e5e9;
        border-radius: 8px;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #E2988F;
    }
    
    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin: 5px;
    }
    
    .btn-primary {
        background: #E2988F;
        color: white;
    }
    
    .btn-primary:hover {
        background: #d48a7d;
    }
    
    .btn-secondary {
        background: #6c757d;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #5a6268;
    }
    
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .alert-info {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }
    
    .text-center {
        text-align: center;
    }
    
    .character-count {
        font-size: 12px;
        color: #666;
        text-align: right;
        margin-top: 5px;
    }
    
    .character-count.warning {
        color: #E2988F;
    }
    
    .character-count.error {
        color: #dc3545;
    }
    
    @media (max-width: 768px) {
        .main-articulos {
            height: calc(100dvh - 30dvh);
            padding: 10px;
        }
        .apelar-card {
            padding: 12px;
        }
        .apelar-title {
            font-size: 20px;
        }
        .apelar-subtitle {
            font-size: 14px;
        }
        .apelar-actions {
            flex-direction: column;
            width: 100%;
        }
        .btn-apelar {
            width: 100%;
            padding: 14px;
        }
    }
    
    @media only screen and (min-width: 360px) and (max-width: 884px) {
        .main-articulos { 
            margin-top: 150px; 
            margin-bottom: 100px; 
            padding: 20px; 
        }
        
        .apelar-card { 
            padding: 12px; 
        }
    }
</style>

<main>
    <div class="todo">
        <div class="perfil-titulo" style="z-index: 2;">
            <div class="titulo-inicio">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" width="20" height="20" viewBox="0 0 24 24">
                    <path d="M13.984 2.542c.087.169.109.386.152.82c.082.82.123 1.23.295 1.456a1 1 0 0 0 .929.384c.28-.037.6-.298 1.238-.82c.337-.277.506-.415.687-.473a1 1 0 0 1 .702.035c.175.076.33.23.637.538l.894.894c.308.308.462.462.538.637a1 1 0 0 1 .035.702c-.058.181-.196.35-.472.687c-.523.639-.784.958-.822 1.239a1 1 0 0 0 .385.928c.225.172.636.213 1.457.295c.433.043.65.065.82.152a1 1 0 0 1 .47.521c.071.177.071.395.071.831v1.264c0 .436 0 .654-.07.83a1 1 0 0 1-.472.522c-.169.087-.386.109-.82.152c-.82.082-1.23.123-1.456.295a1 1 0 0 0-.384.929c.038.28.299.6.821 1.238c.276.337.414.505.472.687a1 1 0 0 1-.035.702c-.076.175-.23.329-.538.637l-.894.893c-.308.309-.462.463-.637.538a1 1 0 0 1-.702.035c-.181-.058-.35-.196-.687-.472c-.639-.522-.958-.783-1.238-.82a1 1 0 0 0-.929.384c-.172.225-.213.635-.295 1.456c-.043.434-.065.651-.152.82a1 1 0 0 1-.521.472c-.177.07-.395.07-.831.07h-1.264c-.436 0-.654 0-.83-.07a1 1 0 0 1-.522-.472c-.087-.169-.109-.386-.152-.82c-.082-.82-.123-1.23-.295-1.456a1 1 0 0 0-.928-.384c-.281.037-.6.298-1.239.82c-.337.277-.506.415-.687.473a1 1 0 0 1-.702-.035c-.175-.076-.33-.23-.637-.538l-.894-.894c-.308-.308-.462-.462-.538-.637a1 1 0 0 1-.035-.702c.058-.181.196-.35.472-.687c.523-.639.784-.958.821-1.239a1 1 0 0 0-.384-.928c-.225-.172-.636-.213-1.457-.295c-.433-.043-.65-.065-.82-.152a1 1 0 0 1-.47-.521C2 13.286 2 13.068 2 12.632v-1.264c0-.436 0-.654.07-.83a1 1 0 0 1 .472-.522c.169-.087.386-.109.82-.152c.82-.082 1.231-.123 1.456-.295a1 1 0 0 0 .385-.928c-.038-.281-.3-.6-.822-1.24c-.276-.337-.414-.505-.472-.687a1 1 0 0 1 .035-.702c.076-.174.23-.329.538-.637l.894-.893c.308-.308.462-.463.637-.538a1 1 0 0 1 .702-.035c.181.058.35.196.687.472c.639.522.958.783 1.238.821a1 1 0 0 0 .93-.385c.17-.225.212-.635.294-1.456c.043-.433.065-.65.152-.82a1 1 0 0 1 .521-.471c.177-.07.395-.07.831-.07h1.264c.436 0 .654 0 .83.07a1 1 0 0 1 .522.472M12 16a4 4 0 1 0 0-8a4 4 0 0 0 0 8" />
                </svg>
                <h1>Apelación<span>.</span></h1>
            </div>
            <div class="perfil-separador"></div>
        </div>
        <?php if (($_SESSION['login_blogui'] ?? false) == true) { ?>
            <?php include_once $ref_rel . "menu-lateral.php"; ?>
            <?php require_once $ref_rel . "menu-header.php" ?>
        <?php } ?>

        <section class="main-articulos" id="apelar-app">
            <div class="apelar-container">
                <div class="apelar-card" style="width:100%">
                    <div class="apelar-header">
                        <button @click="volverMenu" class="btn-volver">←</button>
                        <h3>Apelación</h3>
                    </div>
                    
                    <div class="apelar-content">
                        <h2 class="apelar-title">Solicitar Apelación</h2>
                        <p class="apelar-subtitle">
                            Si consideras que tu contenido fue eliminado incorrectamente, puedes solicitar una apelación. 
                            Nuestro equipo revisará tu caso y te notificará el resultado.
                        </p>
                        
                        <div class="apelar-actions">
                            <button class="btn-apelar" @click="abrirModalApelacion">Solicitar Apelación</button>
                            <a href="<?php echo $ref_rel ?>inicio" class="btn-apelar">Volver al Inicio</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Apelación -->
            <div class="modal-apelacion" :class="{ show: mostrarModalApelacion }" @click.self="cerrarModalApelacion">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-gavel"></i> Apelar Eliminación
            </h3>
        </div>

        <!-- Estado de éxito -->
        <div v-if="estadoApelacion === 'exito'" class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <strong>¡Apelación enviada!</strong><br>
            Tu apelación ha sido enviada correctamente. Revisaremos tu caso y te notificaremos el resultado por correo electrónico.
        </div>

        <!-- Estado de ya enviada -->
        <div v-if="estadoApelacion === 'ya_enviada'" class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>Apelación ya enviada</strong><br>
            Ya has enviado una apelación para este contenido. Revisaremos tu caso y te notificaremos el resultado por correo electrónico.
        </div>

        <!-- Estado de error -->
        <div v-if="estadoApelacion === 'error'" class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Error</strong><br>
            {{ mensajeErrorApelacion }}
        </div>

        <!-- Formulario de apelación -->
        <div v-if="estadoApelacion === 'inicial' || estadoApelacion === 'error'">
            <div class="form-group">
                <label class="form-label">
                    Explica por qué crees que tu contenido debería ser restaurado:
                </label>
                <textarea 
                    v-model="textoApelacion"
                    class="form-control"
                    rows="6"
                    placeholder="Proporciona detalles sobre por qué tu contenido no viola nuestras políticas. Mínimo 20 caracteres."
                    :disabled="estadoApelacion === 'cargando'"
                ></textarea>
                <div class="character-count" :class="{ 
                    warning: textoApelacion.length >= 15 && textoApelacion.length < 20,
                    error: textoApelacion.length > 0 && textoApelacion.length < 15
                }">
                    {{ textoApelacion.length }} caracteres (mínimo 20)
                </div>
            </div>

            <div class="text-center">
                <button 
                    @click="enviarApelacion"
                    :disabled="!puedeEnviarApelacion"
                    class="btn btn-primary"
                >
                    <span v-if="estadoApelacion === 'cargando'" class="loading"></span>
                    <span v-else>
                        <i class="fas fa-paper-plane"></i> Enviar Apelación
                    </span>
                </button>
                <button 
                    @click="cerrarModalApelacion"
                    class="btn btn-secondary"
                    :disabled="estadoApelacion === 'cargando'"
                >
                    <i class="fas fa-times"></i> Cerrar
                </button>
            </div>
        </div>

        <!-- Botón de cerrar para otros estados -->
        <div v-if="estadoApelacion === 'exito' || estadoApelacion === 'ya_enviada'" class="text-center">
            <button 
                @click="cerrarModalApelacion"
                class="btn btn-primary"
            >
                <i class="fas fa-check"></i> Entendido
            </button>
        </div>
    </div>
            </div>
        </section>
    </div>
</main>
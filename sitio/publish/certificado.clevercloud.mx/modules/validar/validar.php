<!-- Módulo de Validación de Certificados -->
<div id="vue-validar" v-cloak>
    <div class="search-section">
        <div class="text-center mb-4">
            <img src="https://clevercloud.mx/lovable-uploads/0fa70ed1-59f0-4ec9-9b07-aacb51e12d4b.png" alt="Clever Cloud Logo" class="mb-3" style="max-width: 300px; height: auto;">
        </div>
        <h1 class="search-title">Validar Certificado</h1>
        <p class="search-description">
            Ingresa el código QR o ID del certificado para validar su autenticidad y obtener información detallada del mismo.
        </p>
        
        <div class="search-form">
            <div class="input-group mb-3">
                <input type="text" v-model="hash_certificado" class="form-control" placeholder="Ingresa el HASH del certificado" @keyup.enter="validar_certificado">
                <button class="btn btn-validate text-white" type="button" @click="validar_certificado">
                    <i class="fas fa-search me-2"></i>Validar
                </button>
            </div>
        </div>
        
    </div>


    <!-- Estado de Carga -->
    <div v-if="estado_carga" class="loading-state">
        <div class="spinner"></div>
        <h4>Validando certificado...</h4>
        <p>Por favor espera mientras verificamos la autenticidad del certificado.</p>
    </div>

    <!-- Resultado de la Validación -->
    <div class="validation-result" :style="{ display: mostrar_resultado ? 'block' : 'none' }">
        <div v-show="certificado_valido" class="certificate-header">
            <img src="https://clevercloud.mx/lovable-uploads/0fa70ed1-59f0-4ec9-9b07-aacb51e12d4b.png" alt="Clever Cloud Logo" class="certificate-logo">
            <h2 class="certificate-title">Certificado de Prácticas Profesionales</h2>
            <p class="certificate-subtitle">Clever Cloud México</p>
        </div>
        
        <div v-show="certificado_valido" class="certificate-content">
            <div class="certificate-info">
                <div class="info-row">
                    <span class="info-label">Nombre del Estudiante:</span>
                    <span class="info-value">{{certificado.nombre}}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Período:</span>
                    <span class="info-value">{{certificado.periodo}}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Duración:</span>
                    <span class="info-value">{{certificado.duracion}}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Fecha de Emisión:</span>
                    <span class="info-value">{{certificado.fecha}}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Estado:</span>
                    <span class="info-value">{{certificado.estado}}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">HASH de Validación:</span>
                    <span class="info-value">{{certificado.hash}}</span>
                </div>
            </div>
            
            <div class="certificate-message">
                <h3 class="message-title">¡Felicitaciones!</h3>
                <p class="message-text">
                    {{certificado.mensaje}}
                </p>
            </div>
        </div>
        
        <div v-show="certificado_valido" class="certificate-footer">
            <p class="footer-text">
                Este certificado es válido y ha sido verificado por nuestro sistema de validación.
            </p>
            <p class="footer-text">
                Para cualquier consulta, contacta a: <strong>certificados@clevercloud.mx</strong>
            </p>
        </div>

        <!-- Mensaje de Certificado No Encontrado -->
        <div v-show="!certificado_valido" class="certificate-not-found">
            <div class="not-found-header text-center mb-4">
                <div class="not-found-icon mb-3">
                    <i class="fas fa-search" style="font-size: 3rem; color: #6b7280;"></i>
                </div>
                <h3 style="color: #374151; font-weight: 600; margin-bottom: 0.5rem;">Certificado No Encontrado</h3>
                <p style="color: #6b7280; margin-bottom: 0;">No pudimos localizar un certificado con este código</p>
            </div>
            
            <div class="not-found-content" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 2rem; margin-bottom: 2rem;">
                <div class="search-info text-center">
                    <h5 style="color: #374151; font-weight: 500; margin-bottom: 1rem;">Código buscado:</h5>
                    <div style="background: #ffffff; border: 2px solid #e2e8f0; border-radius: 8px; padding: 1rem; font-family: 'Courier New', monospace; font-size: 1.1rem; color: #374151; font-weight: 600; letter-spacing: 1px;">
                        {{hash_certificado}}
                    </div>
                </div>
            </div>
            
            <div class="not-found-suggestions" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 2rem;">
                <h5 style="color: #1e40af; font-weight: 500; margin-bottom: 1rem;">
                    <i class="fas fa-lightbulb mr-2"></i>Sugerencias:
                </h5>
                <ul style="color: #374151; margin-bottom: 0; padding-left: 1.5rem;">
                    <li style="margin-bottom: 0.5rem;">Verifica que el código esté completo y sin espacios</li>
                    <li style="margin-bottom: 0.5rem;">Asegúrate de copiar el HASH exactamente como aparece</li>
                    <li style="margin-bottom: 0.5rem;">Revisa que no haya confusión entre letras y números similares (0/O, 1/l)</li>
                    <li>Si el problema persiste, contacta a <strong>certificados@clevercloud.mx</strong></li>
                </ul>
            </div>
        </div>
    </div>
</div>

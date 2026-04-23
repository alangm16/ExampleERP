<!-- Pago pendiente -->
<div class="suscripcion-denegada-container">
    <div id="pago_pendiente" class="suscripcion-denegada-content" style="background-color: #f3f4f6;">
        
        <!-- Icono y mensaje -->
        <div class="flex flex-col items-center text-center mb-6">
            <div class="contenedor-reloj fondo-verde">
                <svg class="reloj-giratorio-grande" xmlns="http://www.w3.org/2000/svg" 
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
            
            <h2 class="titulo-pago">
                Pago pendiente
            </h2>
            <p class="mensaje-pago">
                <i class="fas fa-exclamation-circle" style="color: #e64a34;"></i>
                Tu pago está en proceso de confirmación. Esto puede tardar unos minutos. 
                Te notificaremos en cuanto tengamos una respuesta.
            </p>
        </div>

        <!-- Botones -->
        <div class="suscripcion-denegada-button-group">
            <button class="suscripcion-denegada-btn suscripcion-denegada-btn-secondary" @click="goToHome()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9,22 9,12 15,12 15,22"/>
                </svg>
                Volver al inicio
            </button>
        </div>
    </div>
</div>
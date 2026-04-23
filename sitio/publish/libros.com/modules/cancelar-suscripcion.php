<div id="suscripcion_cancelada">
    <div class="container">
        <div class="cancelacion-wrapper">

            <!-- Icono de cancelación -->
            <div class="cancelacion-icon-container">
                <div class="cancelacion-icon">
                    <svg viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </div>
            </div>

            <!-- Header -->
            <div class="cancelacion-header">
                <h1 class="cancelacion-title">Tu suscripción ha sido cancelada</h1>
                <p class="cancelacion-subtitle">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                        </path>
                    </svg>
                    <span>Lamentamos verte partir</span>
                </p>
            </div>

            <!-- Info general -->
            <div class="info-box animate-fade-in-up">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 7.89a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                    </path>
                </svg>
                <p>
                    La suscripción vinculada al usuario
                    <span class="highlight-email">{{ subscriptionData.email }}</span>
                    ha sido cancelada.
                    ¡Esperamos que haya disfrutado su experiencia con nosotros!
                </p>
            </div>

            <!-- Detalles de suscripción centrados sin CSS -->
            <div class="details-card animate-fade-in-up" align="center">
                <div class="details-card__header">
                    <h3>Detalles de la suscripción cancelada</h3>
                </div>
                <div class="details-card__body" align="center">
                    <p><strong>Usuario:</strong> {{ subscriptionData.usuario }}</p>
                    <p><strong>Plan:</strong> {{ subscriptionData.plan }}</p>
                    <p><strong>Precio:</strong> <span
                            class="details-value--strikethrough">{{ subscriptionData.precio }}</span></p>
                    <p><strong>Fecha de cancelación:</strong> {{ subscriptionData.fechaCancelacion }}</p>
                    <p><strong>Acceso válido hasta:</strong> <span
                            class="details-value--bold">{{ subscriptionData.finPeriodo }}</span></p>
                </div>
            </div>

            <div class="info-box animate-fade-in-up" v-if="subscriptionData.updatedSubscriptions.length > 0">
                <p><strong>Suscripción(s) cancelada(s):</strong> {{ subscriptionData.updatedSubscriptions.join(', ') }}
                </p>
            </div>

            <!-- Nota especial -->
            <div class="special-notice animate-fade-in-up">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                    </path>
                </svg>
                <p>¡Esperamos verte de vuelta! Puedes reactivar tu plan cuando quieras.</p>
            </div>

            <!-- Botón de inicio -->
            <div class="cancelacion-actions animate-fade-in-up">
                <a href="./inicio.html" class="btn btn-primary" style="text-decoration: none;">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    Ir a inicio
                </a>
            </div>

        </div>
    </div>
</div>
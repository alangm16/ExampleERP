<!-- Suscripción -->
<section id="subscription-app" v-cloak class="min-h-screen bg-gray-50">
    <!-- Title Section -->
    <section class="subscription-header">
        <h2 class="pricing-title">Tu plan de suscripción</h2>
        <p class="pricing-subtitle">
            Selecciona el plan que mejor se adapte a tu ritmo de lectura.
        </p>
    </section>

    <!-- Main Grid -->
    <section class="subscription-content">
        <div class="subscription-grid">
            <!-- Planes & Extras -->
            <div class="subscription-main">
                <!-- Planes -->
                <h2>Planes de suscripción</h2>
                <div class="pricing-cards">
                    <div v-for="plan in plans" :key="plan.ID"
                        class="pricing-card"
                        :class="{ selected: selectedPlan === plan.ID }"
                        @click="selectedPlan = plan.ID">
                        <div class="plan-header">
                            <h3 class="plan-name">{{ plan.NOMBRE_PLAN }}</h3>
                            <p class="plan-description">{{ plan.LEYENDA }}</p>
                        </div>

                        <div class="plan-price">
                            <span class="price-suscription">${{ parseFloat(plan.PRECIO_PLAN).toFixed(2) }}</span>
                            <span class="price-period">/ {{ plan.DURACION_MESES }} mes{{ plan.DURACION_MESES > 1 ? 'es' : '' }}</span>
                        </div>

                        <div v-if="hasSavings(plan)" class="discount">
                            <span class="original-price">${{ parseFloat(plan.PRECIO_BASE).toFixed(2) }}</span>
                            <span class="savings">Ahorra ${{ (plan.PRECIO_BASE - plan.PRECIO_PLAN).toFixed(2) }}</span>
                        </div>

                        <ul class="plan-features">
                            <li v-for="benefit in getPlanBenefits(plan.DESCRIPCION_PLAN)" :key="benefit">
                                {{ benefit }}
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Extras 
                <div class="extras-section">
                    <h2>Extras (solo en el primer envío)</h2>
                    <div class="extras-grid">
                        <div v-for="extra in extras" :key="extra.ID"
                            class="extra-card"
                            :class="{ selected: selectedExtras.includes(extra.ID) }"
                            @click="toggleExtra(extra.ID)">
                            <div class="extra-content">
                                <input type="checkbox" :checked="selectedExtras.includes(extra.ID)" class="extra-checkbox">
                                <div>
                                    <h3>{{ extra.NOMBRE_EXTRA }}</h3>
                                    <p class="extra-description">{{ extra.DESCRIPCION_EXTRA }}</p>
                                    <p class="extra-price">+${{ parseFloat(extra.PRECIO_EXTRA).toFixed(2) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                -->
                
                <!-- Formulario -->
                <div class="form-section">
                    <h2>Información personal</h2>
                    <form @submit.prevent="handleSubmit" class="subscription-form">
                        <div class="form-grid">
                            <div class="form-group" :class="{ 'error': errors.fullName }">
                                <label>Nombre completo <span class="required-asterisk">*</span></label>
                                <input v-model="formData.fullName" @input="clearError('fullName')" type="text" placeholder="Tu nombre completo">
                                <small v-if="errors.fullName" class="error-text">{{ errors.fullName }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.email }">
                                <label>Correo electrónico <span class="required-asterisk">*</span></label>
                                <input v-model="formData.email" @input="clearError('email')" type="email" placeholder="tu@email.com">
                                <small v-if="errors.email" class="error-text">{{ errors.email }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.phone }">
                                <label>Teléfono <span class="required-asterisk">*</span></label>
                                <input v-model="formData.phone" @input="onPhoneInput"  @keypress="onPhoneKeypress" type="tel" placeholder="56 5123 4567" maxlength="12">
                                <small v-if="errors.phone" class="error-text">{{ errors.phone }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.calle }">
                                <label>Calle <span class="required-asterisk">*</span></label>
                                <input v-model="formData.calle" @input="clearError('calle')" type="text" placeholder="Calle">
                                <small v-if="errors.calle" class="error-text">{{ errors.calle }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.numero_exterior }">
                                <label>Número exterior <span class="required-asterisk">*</span></label>
                                <input v-model="formData.numero_exterior" @input="clearError('numero_exterior')" type="text" placeholder="123">
                                <small v-if="errors.numero_exterior" class="error-text">{{ errors.numero_exterior }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.numero_interior }">
                                <label>Número interior</label>
                                <input v-model="formData.numero_interior" @input="clearError('numero_interior')" type="text" placeholder="Depto, interior, etc.">
                                <small v-if="errors.numero_interior" class="error-text">{{ errors.numero_interior }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.colonia }">
                                <label>Colonia/Alcaldía <span class="required-asterisk">*</span></label>
                                <input v-model="formData.colonia" @input="clearError('colonia')" type="text" placeholder="Colonia">
                                <small v-if="errors.colonia" class="error-text">{{ errors.colonia }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.municipio }">
                                <label>Municipio/Delegación <span class="required-asterisk">*</span></label>
                                <input v-model="formData.municipio" @input="clearError('municipio')" type="text" placeholder="Municipio">
                                <small v-if="errors.municipio" class="error-text">{{ errors.municipio }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.city }">
                                <label>Ciudad <span class="required-asterisk">*</span></label>
                                <input v-model="formData.city" @input="clearError('city')" type="text" placeholder="Tu ciudad">
                                <small v-if="errors.city" class="error-text">{{ errors.city }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.state }">
                                <label>Estado <span class="required-asterisk">*</span></label>
                                <input v-model="formData.state" @input="clearError('state')" type="text" placeholder="Tu estado">
                                <small v-if="errors.state" class="error-text">{{ errors.state }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.codigo_postal }">
                                <label>Código postal <span class="required-asterisk">*</span></label>
                                <input v-model="formData.codigo_postal" @input="clearError('codigo_postal')" type="text" placeholder="C.P." maxlength="5">
                                <small v-if="errors.codigo_postal" class="error-text">{{ errors.codigo_postal }}</small>
                            </div>

                            <div class="form-group" :class="{ 'error': errors.pais }">
                                <label>País <span class="required-asterisk">*</span></label>
                                <input v-model="formData.pais" @input="clearError('pais')" type="text" placeholder="País">
                                <small v-if="errors.pais" class="error-text">{{ errors.pais }}</small>
                            </div>

                            <div class="form-group full-width" :class="{ 'error': errors.references }">
                                <label>Referencias <span class="required-asterisk">*</span></label>
                                <input v-model="formData.references" @input="clearError('references')" type="text" placeholder="Casa, colonia, departamento, etc.">
                                <small v-if="errors.references" class="error-text">{{ errors.references }}</small>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Modal para suscripción existente -->
                <div v-if="showCancelModal" class="modal-overlay" @click="showCancelModal = false">
                    <div class="modal-content" @click.stop>
                        <div class="modal-header">
                            <h3 v-if="existingSubscription.STATUS === 'Activa'">
                                Ya tienes una suscripción activa
                            </h3>
                            <h3 v-else-if="existingSubscription.STATUS === 'Pendiente'">
                                Tienes una suscripción pendiente
                            </h3>
                        </div>
                        
                        <div class="modal-body">
                            <p v-if="existingSubscription.STATUS === 'Activa'">
                                Si deseas crear una nueva suscripción, primero debes cancelar la actual.
                            </p>
                            <p v-else-if="existingSubscription.STATUS === 'Pendiente'">
                                Tienes una suscripción creada pero no pagada. Si deseas crear una nueva suscripción, 
                                puedes cancelar la anterior.
                            </p>
                            
                            <div class="subscription-info__modal   ">
                                <p><strong>Plan:</strong> {{ existingSubscription.NOMBRE_PLAN || 'No disponible' }}</p>
                                <p><strong>Estado:</strong> {{ existingSubscription.STATUS }}</p>
                                <p><strong>Fecha de inicio:</strong> {{ formatDate(existingSubscription.INICIO_SUSCRIPCION) }}</p>
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" @click="showCancelModal = false" class="btn-secondary__modal">
                                Cancelar
                            </button>
                            <button type="button" @click="cancelExistingSubscription" 
                                    :disabled="cancelingSubscription" class="btn-primary__modal">
                                {{ cancelingSubscription ? 'Cancelando...' : 'Cancelar y crear nueva suscripción' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumen -->
            <div class="subscription-summary">
                <h2>Resumen del pedido</h2>
                <div class="summary-card">
                    <div v-if="currentPlan">
                        <!-- Plan seleccionado -->
                        <p class="plan-name-summary">{{ currentPlan.NOMBRE_PLAN }}</p>
                        <p class="plan-benefit-summary">{{ currentPlan.LEYENDA }}</p>
                        <ul class="plan-features" style="margin-top: 8px;">
                            <li v-for="benefit in getPlanBenefits(currentPlan.DESCRIPCION_PLAN)" :key="benefit">
                                {{ benefit }}
                            </li>
                        </ul>
                        <!--
                        <p class="plan-price-summary">
                            ${{ parseFloat(currentPlan.PRECIO_PLAN).toFixed(2) }}
                        </p>
                        -->
                        <!-- Extras -->
                        <div v-if="selectedExtrasData.length > 0" class="extras-summary">
                            <p class="extras-title">Extras seleccionados:</p>
                            <div v-for="extra in selectedExtrasData" :key="extra.ID" class="extra-item">
                                <span>{{ extra.NOMBRE_EXTRA }}</span>
                                <span>${{ parseFloat(extra.PRECIO_EXTRA).toFixed(2) }}</span>
                            </div>
                        </div>

                        <!-- Totales -->
                        <div class="total-section">
                            <div class="total-final">
                                <span>Total:</span>
                                <span>${{ finalTotal.toFixed(2) }}</span>
                            </div>
                        </div>

                        <!-- Botón de pago -->
                        <button type="button" @click="handleSubmit" class="pay-button">
                            Proceder al pago
                        </button>
                        <p class="terms-notice">
                            Al continuar, aceptas nuestros términos de servicio y política de privacidad.
                        </p>
                    </div>

                    <!-- Si no hay plan -->
                    <div v-else class="no-plan-selected">
                        <p>Selecciona un plan para ver el resumen</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</section>
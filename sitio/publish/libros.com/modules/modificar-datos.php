<div id="modificar_datos">
    <div class="container" v-if="!isLoading">
        <div class="form-wrapper">

            <div class="form-icon-container">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"></path>
                    <path fill-rule="evenodd"
                        d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>

            <div class="form-header">
                <h1 class="form-title">Modificar mis Datos</h1>
                <p class="form-subtitle">Actualiza tu información personal y de envío cuando lo necesites.</p>
            </div>

            <form @submit.prevent="guardarCambios">
                <div class="form-grid">

                    <!-- Nombre de usuario -->
                    <div class="form-group">
                        <label for="username">Nombre de Usuario</label>
                        <input type="text" id="username" v-model="userData.nombre_usuario"
                            @input="validateField('nombre_usuario')" placeholder="Sebastian">
                        <span class="error-message" v-if="errors.nombre_usuario">{{ errors.nombre_usuario }}</span>
                    </div>

                    <!-- Teléfono -->
                    <div class="form-group">
                        <label for="phone">Teléfono</label>
                        <input type="tel" id="phone" v-model="userData.telefono" @input="validateField('telefono')"
                            placeholder="52 2344 5434">
                        <span class="error-message" v-if="errors.telefono">{{ errors.telefono }}</span>
                    </div>

                    <!-- Calle -->
                    <div class="form-group full-width">
                        <label for="street">Calle</label>
                        <input type="text" id="street" v-model="userData.calle" @input="validateField('calle')"
                            placeholder="Av. Siempre Viva">
                        <span class="error-message" v-if="errors.calle">{{ errors.calle }}</span>
                    </div>

                    <!-- Número exterior -->
                    <div class="form-group">
                        <label for="exterior-num">Número Exterior</label>
                        <input type="text" id="exterior-num" v-model="userData.numero_exterior"
                            @input="validateField('numero_exterior')" placeholder="742">
                        <span class="error-message" v-if="errors.numero_exterior">{{ errors.numero_exterior }}</span>
                    </div>

                    <!-- Número interior -->
                    <div class="form-group">
                        <label for="interior-num">Número Interior (Opcional)</label>
                        <input type="text" id="interior-num" v-model="userData.numero_interior"
                            @input="validateField('numero_interior')" placeholder="3B">
                        <span class="error-message" v-if="errors.numero_interior">{{ errors.numero_interior }}</span>
                    </div>

                    <!-- Código postal -->
                    <div class="form-group">
                        <label for="postal-code">Código Postal</label>
                        <input type="text" id="postal-code" v-model="userData.codigo_postal"
                            @input="validateField('codigo_postal')" placeholder="06700">
                        <span class="error-message" v-if="errors.codigo_postal">{{ errors.codigo_postal }}</span>
                    </div>

                    <!-- Colonia -->
                    <div class="form-group">
                        <label for="neighborhood">Colonia</label>
                        <input type="text" id="neighborhood" v-model="userData.colonia"
                            @input="validateField('colonia')" placeholder="Roma">
                        <span class="error-message" v-if="errors.colonia">{{ errors.colonia }}</span>
                    </div>

                    <!-- Municipio -->
                    <div class="form-group">
                        <label for="municipality">Municipio / Alcaldía</label>
                        <input type="text" id="municipality" v-model="userData.municipio"
                            @input="validateField('municipio')" placeholder="Cuauhtémoc">
                        <span class="error-message" v-if="errors.municipio">{{ errors.municipio }}</span>
                    </div>

                    <!-- Ciudad -->
                    <div class="form-group">
                        <label for="city">Ciudad</label>
                        <input type="text" id="city" v-model="userData.ciudad" @input="validateField('ciudad')"
                            placeholder="Ciudad de México">
                        <span class="error-message" v-if="errors.ciudad">{{ errors.ciudad }}</span>
                    </div>

                    <!-- Estado -->
                    <div class="form-group">
                        <label for="state">Estado</label>
                        <input type="text" id="state" v-model="userData.estado" @input="validateField('estado')"
                            placeholder="CDMX">
                        <span class="error-message" v-if="errors.estado">{{ errors.estado }}</span>
                    </div>

                    <!-- País -->
                    <div class="form-group">
                        <label for="country">País</label>
                        <input type="text" id="country" v-model="userData.pais" @input="validateField('pais')"
                            placeholder="México">
                        <span class="error-message" v-if="errors.pais">{{ errors.pais }}</span>
                    </div>

                    <!-- Referencias -->
                    <div class="form-group full-width">
                        <label for="references">Referencias</label>
                        <textarea id="references" v-model="userData.referencias" @input="validateField('referencias')"
                            placeholder="Fachada color verde, entre la tienda y la farmacia."></textarea>
                        <span class="error-message" v-if="errors.referencias">{{ errors.referencias }}</span>
                    </div>

                </div>

                <div class="form-actions">
                    <button id="guardar-cambios-btn" type="button" class="btn btn-primary"
                        @click="guardarCambios">Guardar Cambios</button>
                    <a href="./inicio.html" class="btn-cancel">Cancelar y volver a Inicio</a>
                </div>
            </form>
        </div>
    </div>
</div>
<main class="main-register-maurten">
    <section class="register-section-maurten">
        <div class="container-fluid" id="vue-content" v-cloak>
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-sm-10">
                    <div class="register-container-maurten">
                        <div class="register-header-maurten">
                            <h1>Crear cuenta</h1>
                        </div>
                        <div class="register-form-maurten">
                            <div class="row">
                                <div class="col-md-6 form-group-maurten">
                                    <label for="nombre">Nombres <span class="text-danger">*</span></label>
                                    <input type="text" id="nombre" v-model="nombre" :class="['form-control-maurten', { 'campo-error': errores_campos.NOMBRE }]" @input="nombre && nombre.trim().length >= 2 && (errores_campos.NOMBRE = false)" @blur="validar_campo_nombre" maxlength="100">
                                    <small class="form-text-maurten">Mínimo 2 caracteres</small>
                                </div>
                                <div class="col-md-6 form-group-maurten">
                                    <label for="apellidos">Apellidos <span class="text-danger">*</span></label>
                                    <input type="text" id="apellidos" v-model="apellidos" :class="['form-control-maurten', { 'campo-error': errores_campos.APELLIDOS }]" @input="(() => { const palabras = apellidos.trim().split(/\s+/).filter(p => p.length > 0); palabras.length >= 2 && (errores_campos.APELLIDOS = false); })()" @blur="validar_campo_apellidos" maxlength="100">
                                    <small class="form-text-maurten">Debe tener al menos 2 palabras</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group-maurten">
                                    <label for="email">Correo electrónico <span class="text-danger">*</span></label>
                                    <input type="email" id="email" v-model="email" :class="['form-control-maurten', { 'campo-error': errores_campos.EMAIL }]" @input="email && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) && (errores_campos.EMAIL = false)" @blur="validar_campo_email" maxlength="100">
                                </div>
                                <div class="col-md-6 form-group-maurten">
                                    <label for="telefono">Teléfono <span class="text-danger">*</span></label>
                                    <input type="text" id="telefono" v-model="telefono" :class="['form-control-maurten', { 'campo-error': errores_campos.TELEFONO }]" @input="(() => { telefono = telefono.replace(/\D/g,''); const telefono_limpio = telefono.replace(/\D/g,''); telefono_limpio.length >= 10 && telefono_limpio.length <= 15 && (errores_campos.TELEFONO = false); })()" @blur="validar_campo_telefono" maxlength="15" placeholder="10 dígitos mínimo">
                                    <small class="form-text-maurten">Entre 10 y 15 dígitos</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 form-group-maurten">
                                    <label for="password">Contraseña <span class="text-danger">*</span></label>
                                    <div class="password-input-container">
                                        <input :type="mostrar_password ? 'text' : 'password'" id="password" v-model="password" :class="['form-control-maurten', { 'campo-error': errores_campos.PASSWORD }]" @input="password && password.length >= 8 && /[A-Z]/.test(password) && /[0-9]/.test(password) && (errores_campos.PASSWORD = false)" @blur="validar_campo_password" required>
                                        <button type="button" @click="mostrar_password = !mostrar_password" class="btn-toggle-password">
                                            <i :class="mostrar_password ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                        </button>
                                    </div>
                                    <small class="form-text-maurten">Mínimo 8 caracteres, incluir mayúscula y número</small>
                                </div>
                                <div class="col-12 form-group-maurten">
                                    <label for="confirmar_password">Confirmar contraseña <span class="text-danger">*</span></label>
                                    <div class="password-input-container">
                                        <input :type="mostrar_confirmar_password ? 'text' : 'password'" id="confirmar_password" v-model="confirmar_password" :class="['form-control-maurten', { 'campo-error': errores_campos.CONFIRMAR_PASSWORD }]" @input="confirmar_password && password === confirmar_password && (errores_campos.CONFIRMAR_PASSWORD = false)" @blur="validar_campo_confirmar_password" required>
                                        <button type="button" @click="mostrar_confirmar_password = !mostrar_confirmar_password" class="btn-toggle-password">
                                            <i :class="mostrar_confirmar_password ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <button @click="guardar_usuario()" class="btn-register-maurten">Crear cuenta</button>
                        </div>
                        <div class="register-footer-maurten">
                            <p>¿Ya tienes una cuenta?</p>
                            <a href="./login" class="btn-login-link-maurten">Inicia sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


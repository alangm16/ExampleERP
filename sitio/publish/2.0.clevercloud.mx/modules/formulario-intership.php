<style>
.styled-select {
    font-size: 16px;
    width: 100%;
    padding: 12px 16px;
    border-radius: 8px;
    border: 2px solid #e1e5e9;
    color: #444;
    appearance: none;
    background: white;
    transition: all 0.3s ease;
}

.styled-select:focus {
    border-color: #0047BB;
    box-shadow: 0 0 0 3px rgba(0, 71, 187, 0.1);
    outline: none;
}

.form-input {
    font-size: 16px;
    width: 100%;
    padding: 12px 16px;
    border-radius: 8px;
    border: 2px solid #e1e5e9;
    color: #444;
    background: white;
    transition: all 0.3s ease;
}

.form-input:focus {
    border-color: #0047BB;
    box-shadow: 0 0 0 3px rgba(0, 71, 187, 0.1);
    outline: none;
}

textarea.form-input {
    resize: vertical;
    min-height: 100px;
    font-family: inherit;
}

.form-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
    display: block;
}

.form-section {
    background: white;
    border-radius: 12px;
    padding: 32px;
    margin-bottom: 24px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    border: 1px solid #e1e5e9;
}

.form-section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 24px;
    padding-bottom: 12px;
    border-bottom: 2px solid #0047BB;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 24px;
}

.form-field {
    margin-bottom: 20px;
}

.error-message {
    color: #e53e3e;
    font-size: 14px;
    margin-top: 6px;
    font-style: italic;
}

.checkbox-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
    margin-top: 12px;
}

.checkbox-item {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    border: 1px solid #e1e5e9;
    border-radius: 6px;
    background: #f7fafc;
    transition: all 0.3s ease;
}

.checkbox-item:hover {
    background: #edf2f7;
    border-color: #0047BB;
}

.checkbox-item input[type="checkbox"] {
    margin-right: 8px;
    transform: scale(1.2);
}

.radio-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 12px;
}

.radio-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    background: #f7fafc;
    transition: all 0.3s ease;
    cursor: pointer;
}

.radio-item:hover {
    background: #edf2f7;
    border-color: #0047BB;
}

.radio-item input[type="radio"] {
    margin-right: 12px;
    transform: scale(1.2);
}

.btn-primary {
    background: linear-gradient(135deg, #0047BB 0%, #FF9E1B 100%);
    color: white;
    border: none;
    padding: 14px 32px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 71, 187, 0.3);
}

.btn-secondary {
    background: white;
    color: #0047BB;
    border: 2px solid #0047BB;
    padding: 12px 28px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-secondary:hover {
    background: #0047BB;
    color: white;
    transform: translateY(-2px);
}

.hero-section {
    background: linear-gradient(135deg, #0047BB 0%, #FF9E1B 100%);
    color: white;
    padding: 80px 0;
    text-align: center;
}

.hero-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 16px;
}

.hero-subtitle {
    font-size: 1.25rem;
    opacity: 0.9;
    margin-bottom: 16px;
}

.hero-challenge {
    margin: 32px 0;
    text-align: center;
}

.challenge-text {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 12px;
    opacity: 0.95;
}

.challenge-question {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0;
    color: #ffa527;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.period-badge {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 25px;
    padding: 8px 20px;
    font-size: 1rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 32px;
    backdrop-filter: blur(10px);
}

.form-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 40px 20px;
}

.notice-box {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.notice-box h4 {
    color: #856404;
    margin-bottom: 12px;
    font-weight: 600;
}

.notice-box p {
    color: #856404;
    margin-bottom: 0;
    line-height: 1.6;
}

.form-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    margin-top: 40px;
}

.country-selector {
    display: flex;
    gap: 12px;
    align-items: center;
}

.country-code-select {
    width: 200px;
    font-size: 16px;
    padding: 12px 16px;
    border-radius: 8px;
    border: 2px solid #e1e5e9;
    color: #444;
    appearance: none;
    background: white;
    transition: all 0.3s ease;
}

.country-code-select:focus {
    border-color: #0047BB;
    box-shadow: 0 0 0 3px rgba(0, 71, 187, 0.1);
    outline: none;
}

.phone-input {
    flex: 1;
}

.location-fields {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .checkbox-grid {
        grid-template-columns: 1fr;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .challenge-text {
        font-size: 1.25rem;
    }
    
    .challenge-question {
        font-size: 1.5rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .location-fields {
        grid-template-columns: 1fr;
    }
    
    .country-selector {
        flex-direction: column;
        align-items: stretch;
    }
    
    .country-code-select {
        width: 100%;
    }
}
</style>

<script>
    window.onbeforeunload = function () 
    {
        window.scrollTo(0, 0);
    }
    function showOtherInput() 
    {
        var source = document.querySelector('input[name="source"]:checked').value;
        if (source === 'Otro') {
            document.getElementById('otherInput').style.display = 'block';
        } else {
            document.getElementById('otherInput').style.display = 'none';
        }
    }
</script>



<div class="hero-section">
    <div class="container">
        <h1 class="hero-title">Clever Cloud Internship Program</h1>
        <div class="hero-challenge">
            <p class="challenge-text">Nuestro programa tiene como objetivo formar a los futuros Líderes de Tecnología</p>
            <p class="challenge-question">¿Estás listo para tomar el desafío?</p>
        </div>
        <div class="period-badge">
            <?php
            $current_year = date('Y');
            $current_month = date('n');
            
            // Definir los periodos
            // S1: Enero a Junio (meses 1-6)
            // S2: Julio a Diciembre (meses 7-12)
            
            if ($current_month >= 1 && $current_month <= 6) {
                $period = $current_year . '-S1';
                $period_text = 'Enero - Junio ' . $current_year;
            } else {
                $period = $current_year . '-S2';
                $period_text = 'Julio - Diciembre ' . $current_year;
            }
            
            echo 'Periodo: ' . $period;
            ?>
        </div>
    </div>
</div>

<div class="form-container" id="vue-insertar">
    <div class="form-section">
        <h2 class="form-section-title">Información Personal</h2>
        <div class="form-grid">
            <div class="form-field">
                <label class="form-label">Nombre completo</label>
                <input class="form-input" type="text" name="nombre" placeholder="Tu nombre completo" v-model="nombre" maxlength="50" required>
                <div v-if="mostrar_errores_validacion && (!solo_letras || nombre === '')" class="error-message">
                    <span v-if="nombre === ''">El nombre completo es obligatorio</span>
                    <span v-else-if="!solo_letras">El nombre solo debe contener letras</span>
                </div>
            </div>
            <div class="form-field">
                <label class="form-label">Fecha de nacimiento</label>
                <input class="form-input" type="date" name="fecha_nacimiento" placeholder="Fecha de nacimiento" required v-model="fecha_nacimiento" @change="calcular_edad">
                <div v-if="mostrar_errores_validacion && !fecha_nacimiento_valida" class="error-message">La fecha de nacimiento es obligatoria</div>
            </div>
        </div>
        <div class="form-grid">
            <div class="form-field">
                <label class="form-label">Edad</label>
                <input class="form-input" type="text" name="edad" placeholder="Se calcula automáticamente" v-model="edad" disabled style="background-color: #f8f9fa; color: #6c757d;">
                <div v-if="mostrar_errores_validacion && (!solo_numeros || edad === '')" class="error-message">
                    <span v-if="edad === ''">La edad es obligatoria</span>
                    <span v-else-if="!solo_numeros">La edad solo debe contener números</span>
                </div>
            </div>
            <div class="form-field">
                <label class="form-label">Correo electrónico</label>
                <input class="form-input" type="email" name="correo" placeholder="tu@email.com" required v-model="correo_electronico">
                <div v-if="mostrar_errores_validacion && (!correo_valido || correo_electronico === '')" class="error-message">
                    <span v-if="correo_electronico === ''">El correo electrónico es obligatorio</span>
                    <span v-else-if="!correo_valido">El formato del correo electrónico es inválido</span>
                </div>
            </div>
        </div>
        <div class="form-field">
            <label class="form-label">¿Eres de México o de otro país?</label>
            <select class="styled-select" v-model="pais_origen" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona tu país de origen">
                <option :value="null">Elige tu país de origen</option>
                <option value="mexico">México</option>
                <option value="otro">Otro país</option>
            </select>
            <div v-if="mostrar_errores_validacion && !pais_origen_seleccionado" class="error-message">Debes seleccionar tu país de origen</div>
        </div>

        <div v-if="pais_origen === 'mexico'" class="form-grid">
            <div class="form-field">
                <label class="form-label">Estado de residencia</label>
                <select class="styled-select" v-model="estado_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona tu estado de residencia">
                    <option :value="null">Elige tu estado de residencia</option>
                    <option v-for="estado in lista_estados" :value="estado.ID">{{ estado.NOMBRE }}</option>
                </select>
                <div v-if="mostrar_errores_validacion && pais_origen === 'mexico' && !estado_seleccionado" class="error-message">Debes seleccionar tu estado de residencia</div>
            </div>
        </div>

        <div v-if="pais_origen === 'otro'" class="location-fields">
            <div class="form-field">
                <label class="form-label">País</label>
                <input class="form-input" type="text" placeholder="Tu país de residencia" v-model="pais_otro" maxlength="50">
                <div v-if="mostrar_errores_validacion && pais_origen === 'otro' && (!pais_otro_valido || pais_otro === '')" class="error-message">
                    <span v-if="pais_otro === ''">Debes escribir tu país de residencia</span>
                    <span v-else-if="!pais_otro_valido">El país solo debe contener letras</span>
                </div>
            </div>
            <div class="form-field">
                <label class="form-label">Ciudad</label>
                <input class="form-input" type="text" placeholder="Tu ciudad de residencia" v-model="ciudad_otro" maxlength="50">
                <div v-if="mostrar_errores_validacion && pais_origen === 'otro' && (!ciudad_otro_valida || ciudad_otro === '')" class="error-message">
                    <span v-if="ciudad_otro === ''">Debes escribir tu ciudad de residencia</span>
                    <span v-else-if="!ciudad_otro_valida">La ciudad solo debe contener letras</span>
                </div>
            </div>
        </div>

        <div class="form-field">
            <label class="form-label">Teléfono (preferentemente WhatsApp)</label>
            <div class="country-selector">
                <select class="country-code-select" v-model="codigo_pais" @change="handleCodigoPaisChange">
                    <option value="+52">🇲🇽 +52 (México)</option>
                    <option value="+1">🇺🇸 +1 (Estados Unidos)</option>
                    <option value="+33">🇫🇷 +33 (Francia)</option>
                    <option value="+34">🇪🇸 +34 (España)</option>
                    <option value="+44">🇬🇧 +44 (Reino Unido)</option>
                    <option value="+49">🇩🇪 +49 (Alemania)</option>
                    <option value="+54">🇦🇷 +54 (Argentina)</option>
                    <option value="+55">🇧🇷 +55 (Brasil)</option>
                    <option value="+56">🇨🇱 +56 (Chile)</option>
                    <option value="+57">🇨🇴 +57 (Colombia)</option>
                    <option value="+58">🇻🇪 +58 (Venezuela)</option>
                    <option value="+593">🇪🇨 +593 (Ecuador)</option>
                    <option value="+51">🇵🇪 +51 (Perú)</option>
                    <option value="+595">🇵🇾 +595 (Paraguay)</option>
                    <option value="+598">🇺🇾 +598 (Uruguay)</option>
                    <option value="+591">🇧🇴 +591 (Bolivia)</option>
                    <option value="otro">🌍 Otro</option>
                </select>
                <input v-if="codigo_pais === 'otro'" class="form-input" type="text" placeholder="+XX" v-model="codigo_pais_otro" maxlength="5" style="width: 80px;">
                <input class="form-input phone-input" type="tel" name="telefono" placeholder="Tu número de teléfono" required maxlength="15" v-model="telefono">
            </div>
            <div v-if="mostrar_errores_validacion && (!solo_numeros_telefono || telefono === '')" class="error-message">
                <span v-if="telefono === ''">El teléfono es obligatorio</span>
                <span v-else-if="!solo_numeros_telefono">El teléfono solo debe contener números</span>
            </div>
            <div v-if="mostrar_errores_validacion && codigo_pais === 'otro' && !codigo_pais_valido" class="error-message">El código de país debe comenzar con + y contener solo números</div>
        </div>
    </div>

    <div class="form-section">
        <h2 class="form-section-title">Información Académica</h2>
        <div class="form-grid">
            <div class="form-field">
                <label class="form-label">Universidad</label>
                <input type="text" class="form-input" v-model="universidad_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Escribe tu universidad" placeholder="Nombre de tu universidad">
                <div v-if="mostrar_errores_validacion && (!universidad_elegida || universidad_elegida == null || universidad_elegida == '' || universidad_elegida.trim() == '')" class="error-message">Debes escribir el nombre de tu universidad</div>
            </div>
            <div class="form-field">
                <label class="form-label">Carrera / Diploma / Título</label>
                <input class="form-input" type="text" name="carrera" placeholder="Tu carrera o título" required maxlength="50" v-model="carrera">
                <div v-if="mostrar_errores_validacion && (!solo_letras_carrera || carrera === '')" class="error-message">
                    <span v-if="carrera === ''">La carrera es obligatoria</span>
                    <span v-else-if="!solo_letras_carrera">La carrera solo debe contener letras</span>
                </div>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h2 class="form-section-title">Perfil Profesional</h2>
        <div class="form-field">
            <label class="form-label">¿Qué rol te gustaría desempeñar?</label>
            <select class="styled-select" v-model="rol_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un rol">
                <option :value="null">Elige un rol</option>
                <option v-for="rol in lista_roles" :value="rol.ID">{{ rol.NOMBRE }}</option>
            </select>
            <div v-if="mostrar_errores_validacion && !rol_seleccionado" class="error-message">Debes seleccionar un rol</div>
        </div>
        
        <div class="form-field">
            <label class="form-label">¿Qué tecnologías has utilizado?</label>
            <p style="color: #666; margin-bottom: 12px;">Selecciona todas aquellas en las que tengas experiencia demostrable (pueden ser proyectos académicos o personales)</p>
            <div class="checkbox-grid">
                <div v-for="tecnologia in lista_tecnologias" class="checkbox-item">
                    <input type="checkbox" :value="tecnologia.ID" v-model="tecnologias_elegidas" :id="'tech-' + tecnologia.ID">
                    <label :for="'tech-' + tecnologia.ID">{{ tecnologia.TECNOLOGIA }}</label>
                </div>
            </div>
            <div v-if="mostrar_errores_validacion && !tecnologia_seleccionada" class="error-message">Debes seleccionar al menos una tecnología</div>
        </div>
    </div>

    <div class="form-section">
        <h2 class="form-section-title">Información Adicional</h2>
        <div class="form-field">
            <label class="form-label">¿Liberarías con nosotros tu servicio social, prácticas profesionales o residencia profesional?</label>
            <select id="release" name="release" class="styled-select" v-model="motivo">
                <option value="">Elige una opción</option>
                <option value="Si">Sí</option>
                <option value="No">No</option>
            </select>
            <div v-if="mostrar_errores_validacion && !opcion_liberacion_seleccionada" class="error-message">Debes seleccionar si liberarías tu servicio social con nosotros</div>
        </div>

        <div class="form-field">
            <label class="form-label">¿Cuáles son tus motivos para querer participar en el programa de Internship de Clever Cloud?</label>
            <textarea class="form-input" v-model="motivos_participacion" placeholder="Cuéntanos por qué quieres participar en nuestro programa, qué esperas aprender, tus metas profesionales, etc." rows="4" maxlength="500"></textarea>
            <div v-if="mostrar_errores_validacion && (!motivos_participacion_valido || motivos_participacion === '')" class="error-message">
                <span v-if="motivos_participacion === ''">Debes escribir tus motivos para participar en el programa</span>
                <span v-else-if="!motivos_participacion_valido">Los motivos solo deben contener letras, números y signos de puntuación</span>
            </div>
            <div style="text-align: right; margin-top: 5px; font-size: 12px; color: #666;">
                {{motivos_participacion.length}}/500 caracteres
            </div>
        </div>

        <div class="form-field">
            <label class="form-label">¿Cómo te enteraste de nosotros?</label>
            <div class="radio-group" onChange="showOtherInput()">
                <div class="radio-item">
                    <input type="radio" name="source" value="Por un profesor" v-model="fuente_referencia" id="profesor">
                    <label for="profesor">Por un profesor</label>
                </div>
                <div class="radio-item">
                    <input type="radio" name="source" value="Por un compañero" v-model="fuente_referencia" id="companero">
                    <label for="companero">Por un compañero</label>
                </div>
                <div class="radio-item">
                    <input type="radio" name="source" value="Por un anuncio en mi escuela" v-model="fuente_referencia" id="anuncio">
                    <label for="anuncio">Por un anuncio en mi escuela</label>
                </div>
                <div class="radio-item">
                    <input type="radio" name="source" value="Por linkedin" v-model="fuente_referencia" id="linkedin">
                    <label for="linkedin">Por linkedin</label>
                </div>
                <div class="radio-item">
                    <input type="radio" name="source" value="Otro" v-model="fuente_referencia" id="otro">
                    <label for="otro">Otro</label>
                </div>
            </div>
            <input type="text" id="otherInput" name="otherInput" style="display: none;" placeholder="Describe cómo nos conociste" class="form-input" v-model="fuente_referencia_otra">
            <div v-if="mostrar_errores_validacion && fuente_referencia === 'Otro' && (!fuente_referencia_otra_valida || fuente_referencia_otra === '')" class="error-message">
                <span v-if="fuente_referencia_otra === ''">Debes describir cómo nos conociste</span>
                <span v-else-if="!fuente_referencia_otra_valida">La descripción solo debe contener letras</span>
            </div>
            <div v-else-if="mostrar_errores_validacion && !fuente_referencia_valida" class="error-message">Debes seleccionar cómo te enteraste de nosotros</div>
        </div>
    </div>

    <div class="form-section">
        <h2 class="form-section-title">Términos y Condiciones</h2>
        <div class="notice-box">
            <h4>Información Importante</h4>
            <p>Clever Cloud no ofrece ningún tipo de apoyo económico ni remuneración durante las prácticas profesionales. Al finalizar el periodo de prácticas (6 meses) seleccionaremos a los desarrolladores qué cumplieron con todas nuestras expectativas y les haremos una oferta para formar parte del equipo de Clever.</p>
        </div>
        <div class="form-field">
            <div style="display: flex; align-items: flex-start; gap: 12px;">
                <input type="checkbox" id="notice" name="notice" value="agree" v-model="aviso" style="margin-top: 4px;">
                <label for="notice" style="margin: 0; line-height: 1.6;">Estoy de acuerdo con los términos y condiciones del programa de internship</label>
            </div>
            <div v-if="mostrar_errores_validacion && aviso !== true" class="error-message">Debes estar de acuerdo con los términos y condiciones del programa</div>
        </div>
    </div>

    <div class="form-actions">
        <button class="btn-secondary" @click="cancelar_formulario">Cancelar</button>
        <button class="btn-primary" @click="enviar_formulario">Enviar Formulario</button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script>
    <?php echo 'const global_token = "' . $token . '";'; ?>
    <?php echo 'const global_public_repo = "' . $global_public_repo . '";'; ?>
    <?php echo 'var global_apiserver = "' . $global_apiserver . '";'; ?>
</script>
<script src="<?php echo $ref_rel;?>modules/formulario-intership.js"></script>
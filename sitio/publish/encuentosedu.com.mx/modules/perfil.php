<body>
    <div class="profile-container" id="vue-perfil">
        <!-- Sección 1: Información Personal -->
        <div class="profile-section personal-info">
            <h5 class="font-weight-light">INFORMACIÓN PERSONAL</h5>
            <hr class="divider">
            <div class="profile-header">
                <div class="profile-info">
                    <h3 id="user-name">NOMBRE DEL USUARIO</h3>
                </div>
                <div class="profile-image-container">
                    <div class="image-wrapper">
                        <button class="upload-btn" @click="$refs.fileInput.click()">
                            Cambiar imagen
                        </button>
                        <img id="profile-image" :src="imagenPerfilUrl" alt="Foto de perfil" class="profile-img"
                            @error="imagenPerfilUrl = './assets/images/fundacion/defaultPerfil.png'">
                    </div>
                    <input type="file" ref="fileInput" accept="image/*" style="display: none;"
                        @change="subir_imagen_perfil($event.target.files[0])">
                </div>
            </div>
            <!-- Seccion 1.2 Informacion punto e insignias -->
            <div class="score-container" >
                <a href="./tienda" class="contem1 score-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                    <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                    </svg>
                    <div class="score">{{ puntos_usuario }}</div>
                    <div class="title">Canjea tus puntos</div>
                </a>

                <a href="./ranking" class="contem2 score-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-award" viewBox="0 0 16 16">
                    <path d="M9.669.864 8 0 6.331.864l-1.858.282-.842 1.68-1.337 1.32L2.6 6l-.306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-.684 1.365-1.51.229L8 10.874l-1.355-.702-1.51-.229-.684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702z"/>
                    <path d="M4 11.794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1z"/>
                    </svg>
                    <div class="score">{{ total_insignias_usuario }}</div>
                    <div class="title">Insignias Desbloqueadas</div>
                </a>
            </div>
            <!-- Sección 1.3 Información columnas de insignias -->
            <div class="insignias-container">
                <div class="insignia-item" v-for="insignia in insignias" :key="insignia.ID" :class="{ unlocked: esDesbloqueada(insignia.ID), locked: !esDesbloqueada(insignia.ID) }">
                    <div class="insignia-icon">
                        <img v-if="insignia.IMAGEN" :src="global_reposerver + '/' + insignia.IMAGEN" alt="Icono insignia" class="insignia-img" />
                    </div>
                    <div class="insignia-info">
                        <h3 class="insignia-title">{{ insignia.NOMBRE }}</h3>
                        <p class="insignia-desc">{{ insignia.DESCRIPCION }}</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sección 1.4: Mapa de nivel -->
        <div class="profile-section mapanivel-section">
        <h5 class="font-weight-light">TU PROGRESO EN MATEA</h5>
        <hr class="divider">

        <div class="mapa-niveles">
            <!-- Líneas de conexión -->
            <svg class="conexiones">
            <path
                v-for="(insignia, index) in insignias.slice(0, -1)"
                :key="'linea-' + insignia.ID"
                :d="curvaConexion(index)"
                stroke="#e6a861"
                stroke-width="2"
                stroke-dasharray="4,4"
                fill="none"
                stroke-linecap="round"
            />
            </svg>

            <!-- Bloques de insignia -->
            <div
                v-for="(insignia, index) in insignias"
                :key="insignia.ID"
                class="modulo-bloque"
                :class="[estadoModulo(insignia.ID), { 'final-insignia': index === insignias.length - 1 }]"
                :style="posicionModulo(index, insignias.length).style"
                >
                <!--  Si es la última insignia, ícono de graduación -->
                <svg
                    v-if="index === insignias.length - 1"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 16 16"
                    class="icono-graduacion"
                >
                    <path
                    d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917zM8 8.46 1.758 5.965 8 3.052l6.242 2.913z"
                    />
                    <path
                    d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466zm-.068 1.873.22-.748 3.496 1.311a.5.5 0 0 0 .352 0l3.496-1.311.22.748L8 12.46z"
                    />
                </svg>

                <!--  Si está bloqueado, mostrar candado -->
                <svg
                    v-else-if="estadoModulo(insignia.ID) === 'bloqueado'"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 16 16"
                    class="icono-candado"
                >
                    <path
                    fill-rule="evenodd"
                    d="M8 0a4 4 0 0 1 4 4v2.05a2.5 2.5 0 0 1 2 2.45v5a2.5 2.5 0 0 1-2.5 2.5h-7A2.5 2.5 0 0 1 2 13.5v-5a2.5 2.5 0 0 1 2-2.45V4a4 4 0 0 1 4-4M4.5 7A1.5 1.5 0 0 0 3 8.5v5A1.5 1.5 0 0 0 4.5 15h7a1.5 1.5 0 0 0 1.5-1.5v-5A1.5 1.5 0 0 0 11.5 7zM8 1a3 3 0 0 0-3 3v2h6V4a3 3 0 0 0-3-3"
                    />
                </svg>

                <!--  Si está completado o actual, mostrar el número -->
                <div v-else class="modulo-numero">{{ index + 1 }}</div>

                <!--  Si el módulo tiene estrella -->
                <svg
                    v-if="estadoModulo(insignia.ID).includes('estrella')"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 16 16"
                    class="icono-estrella"
                >
                    <path
                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"
                    fill="currentColor"
                    />
                </svg>
            </div>
        </div>
        <div class="frase-motivacional-container">
            <transition name="frase-fade" mode="out-in">
                <p :key="frase_motivacional_actual" class="frase-motivacional" v-cloak>{{ frase_motivacional_actual }}</p>
            </transition>
        </div>
        </div>
        <!-- Sección 2: Mis Recompensas -->
        <div class="profile-section recompensas-section">
            <h5 class="font-weight-light">MIS RECOMPENSAS</h5>
            <hr class="divider">

            <div v-if="recompensas_usuario.length === 0" class="alert alert-info">
                <i class="fas fa-info-circle"></i> Aún no has canjeado ninguna recompensa. ¡Visita la tienda y comienza a canjear!
            </div>

            <div v-else class="recompensas-grid">
                <div v-for="recompensa in recompensas_usuario" :key="recompensa.ID" class="recompensa-card">
                    <div class="recompensa-image-container">
                        <img :src="recompensa.IMAGEN ? ruta_a_imagen(recompensa.IMAGEN) : 'assets/images/fundacion/defaultPerfil.png'" :alt="recompensa.NOMBRE" class="recompensa-img">
                        <span class="badge-canjeada">
                            <i class="fas fa-check-circle"></i> Canjeada
                        </span>
                    </div>
                    <div class="recompensa-content">
                        <h6 class="recompensa-title">{{recompensa.NOMBRE}}</h6>
                        <p class="recompensa-description">{{recompensa.DESCRIPCION}}</p>
                        <div class="recompensa-info">
                            <div class="info-item" v-if="recompensa.NOMBRE_OPCION">
                                <i class="fas fa-tag"></i>
                                <span>Opción: <strong>{{recompensa.NOMBRE_OPCION}}</strong></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-ticket-alt"></i>
                                <span>Cupón: <strong>{{recompensa.CODIGO}}</strong></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Vence: <strong>{{formatear_fecha(recompensa.FECHA_EXPIRACION)}}</strong></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-star"></i>
                                <span>Costo: <strong>{{recompensa.COSTO}} puntos</strong></span>
                            </div>
                        </div>
                        <button @click="descargar_certificado(recompensa)" class="btn-descargar-certificado">
                            <i class="fas fa-download"></i> Descargar certificado
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección 3: Historial de Puntos -->
        <div class="profile-section historial-puntos-section">
            <h5 class="font-weight-light">HISTORIAL DE PUNTOS</h5>
            <hr class="divider">

            <div v-if="historial_puntos.length === 0" class="alert alert-primary">
                <i class="fas fa-info-circle"></i> Aún no has obtenido puntos. ¡Comienza a completar clases para ganar puntos!
            </div>

            <div v-else>
                <div class="historial-puntos-list">
                    <div v-for="punto in historial_puntos_mostrados" :key="punto.ID" class="historial-punto-item" :class="{ 'punto-gastado': punto.TIPO === 'gastado' }">
                        <div class="punto-icon" :class="{ 'punto-icon-gastado': punto.TIPO === 'gastado' }">
                            <svg v-if="punto.TIPO === 'ganado'" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                            </svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-cart-x-fill" viewBox="0 0 16 16">
                                <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zM7.354 5.646 8.5 6.793l1.146-1.147a.5.5 0 0 1 .708.708L9.207 7.5l1.147 1.146a.5.5 0 0 1-.708.708L8.5 8.207 7.354 9.354a.5.5 0 1 1-.708-.708L7.793 7.5 6.646 6.354a.5.5 0 1 1 .708-.708z"/>
                            </svg>
                        </div>
                        <div class="punto-info">
                            <div class="punto-header">
                                <span class="punto-cantidad" :class="{ 'punto-cantidad-gastado': punto.TIPO === 'gastado' }">
                                    {{ punto.PUNTOS > 0 ? '+' : '' }}{{ punto.PUNTOS }} puntos
                                </span>
                                <span class="punto-fecha">{{ formatear_fecha_historial(punto.FECHA_CREACION) }}</span>
                            </div>
                            <div class="punto-descripcion">
                                <span v-if="punto.NOMBRE_RECOMPENSA" class="punto-recompensa">
                                    <i class="fas fa-gift"></i> {{ punto.NOMBRE_RECOMPENSA }}
                                </span>
                                <span v-if="punto.NOMBRE_CLASE" class="punto-clase">
                                    <i class="fas fa-book"></i> {{ punto.NOMBRE_CLASE }}
                                </span>
                                <span v-if="punto.NOMBRE_MODULO" class="punto-modulo">
                                    <i class="fas fa-folder"></i> {{ punto.NOMBRE_MODULO }}
                                </span>
                                <span v-if="punto.DESCRIPCION" class="punto-desc-text">{{ punto.DESCRIPCION }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="hay_mas_puntos" class="historial-puntos-actions">
                    <button @click="ver_mas_puntos" class="btn-ver-mas-puntos">
                        <i class="fas fa-chevron-down"></i> Ver más puntos
                    </button>
                </div>
            </div>
        </div>

        <!-- Sección 4: Datos Personales -->
        <div class="profile-section datos-personales-section">
            <h5 class="font-weight-light">DATOS PERSONALES</h5>
            <hr class="divider">
            <div class="form-grid">
                <div class="input-with-label">
                    <input type="email" id="user-email" placeholder=" " readonly>
                    <label for="email">Correo electrónico</label>
                </div>
                <div class="input-with-label">
                    <input type="tel" id="user-telefono" placeholder=" " readonly>
                    <label for="phone">Teléfono</label>
                </div>
                <div class="input-with-label">
                    <input type="text" id="user-grado" placeholder=" " readonly>
                    <label for="grade">Grado que imparte</label>
                </div>
                <div class="input-with-label">
                    <input type="text" id="user-instituto" placeholder=" " readonly>
                    <label for="school">Colegio</label>
                </div>
                <div class="input-with-label">
                    <input type="text" id="user-estado" placeholder=" " readonly>
                    <label for="state">Estado</label>
                </div>
                <div class="input-with-label">
                    <input type="text" id="user-nacimiento" placeholder=" " readonly>
                    <label for="birthdate">Fecha de nacimiento</label>
                </div>
                <div class="input-with-label">
                    <input type="text" id="user-sexo" placeholder=" " readonly>
                    <label for="sexo">Sexo</label>
                </div>
                <div class="input-with-label">
                    <input type="text" id="user-num-alumnos" placeholder=" " readonly>
                    <label for="num-alumnos">Número de Alumnos</label>
                </div>
            </div>
        </div>

        <!-- Sección 5: Cambio de Contraseña -->
        <div class="profile-section password-section">
            <h5>CAMBIAR CONTRASEÑA</h5>
            <hr class="divider">
            <form @submit.prevent="verificar_actualizar_password">
                <div class="form-grid">
                    <!-- Campos existentes con tu toggle actual -->
                    <div class="input-with-label password-field">
                        <input type="password" id="current-password" placeholder=" " required autocomplete="current-password">
                        <label for="current-password">Contraseña actual</label>
                        <span class="toggle-password" onclick="togglePassword('current-password', this)">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>

                    <div class="input-with-label password-field">
                        <input type="password" id="new-password" placeholder=" " required autocomplete="new-password">
                        <label for="new-password">Nueva contraseña</label>
                        <span class="toggle-password" onclick="togglePassword('new-password', this)">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>

                    <div class="input-with-label password-field">
                        <input type="password" id="confirm-password" placeholder=" " required autocomplete="new-password">
                        <label for="confirm-password">Confirmar contraseña</label>
                        <span class="toggle-password" onclick="togglePassword('confirm-password', this)">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                </div>

                <!-- Bloque de validaciones agregado -->
                <div class="password-requirements">
                    <p>La nueva contraseña debe contener:</p>
                    <ul>
                        <li id="req-length" class="invalid">Mínimo 8 caracteres</li>
                        <li id="req-uppercase" class="invalid">Al menos 1 mayúscula</li>
                        <li id="req-lowercase" class="invalid">Al menos 1 minúscula</li>
                        <li id="req-number" class="invalid">Al menos 1 número</li>
                    </ul>
                </div>

                <div class="form-actions">
                    <button type="submit" id="btn-update-password" class="btn-update">
                        Actualizar contraseña
                    </button>
                    <button type="button" class="btn-cancel" @click="limpiar_campos_contrasena">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

<script>
    // Función para mostrar/ocultar contraseña
    function togglePassword(fieldId, toggleElement)
    {
        const passwordField = document.getElementById(fieldId);
        const eyeIcon = toggleElement.querySelector('i');

        if (passwordField.type === "password")
        {
            passwordField.type = "text";
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        } else
        {
            passwordField.type = "password";
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        }
    }

    // Función para mostrar el explorador de archivos.

    document.addEventListener('DOMContentLoaded', function ()
    {
        const uploadBtn = document.querySelector('.upload-btn');
        const fileInput = document.getElementById('profile-upload');
        const profileImg = document.getElementById('profile-image'); // Cambiado a getElementById para coincidir con tu HTML

        if (uploadBtn && fileInput && profileImg)
        {
            // Click en el botón abre el input file
            uploadBtn.addEventListener('click', function ()
            {
                fileInput.click();
            });

            fileInput.addEventListener('change', async function (e)
            {
                if (e.target.files && e.target.files.length > 0)
                {
                    const file = e.target.files[0];
                    console.log('Archivo seleccionado:', file);

                    // Mostrar vista previa
                    const reader = new FileReader();
                    reader.onload = function (event)
                    {
                        profileImg.src = event.target.result;
                    };
                    reader.readAsDataURL(file);

                    try
                    {
                        // Obtener la instancia de Vue de forma correcta
                        const app = document.querySelector('#app').__vue__; // Esto obtiene la instancia raíz de Vue
                        await app.subirImagenPerfil(file);
                    } catch (error)
                    {
                        console.error('Error al subir:', error);
                        profileImg.src = 'https://via.placeholder.com/120';

                        await Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo subir la imagen: ' + error.message,
                            confirmButtonText: 'Entendido'
                        });
                    }
                }
            });
        }
    });
</script>
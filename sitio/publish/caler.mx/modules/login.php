<style>
    /* Establece un fondo blanco para toda la página */
    body {
        background: #f7f7f7; /* Fondo blanco */
        margin: 0;
        font-family: Arial, sans-serif;
    }

    /* Contenedor principal del formulario */
    .form-container {
        min-height: 100vh;
        display: flex;
        align-items: flex-start; /* Alinea el contenido al inicio */
        justify-content: center;
        padding-top: 3rem; /* Reduce el espacio superior */
        padding-bottom: 2rem; /* Mantén algo de padding en la parte inferior */
        background: #f7f7f7; /* Fondo blanco */
        margin-top: 3rem; /* Agregamos margen superior para mover todo el contenedor hacia abajo */
    }

    /* Tarjeta del formulario */
    .form-card {
        width: 100%;
        max-width: 32rem; /* Reducción del ancho máximo de la tarjeta */
        display: flex;
        flex-direction: column;
        gap: 1rem; /* Reducimos el espacio entre los elementos */
        background: #f7f7f7; /* Blanco */
        padding: 0.8rem;
        margin-top: 2rem; /* Ajustamos el margen superior de la tarjeta */
    }

    /* Logo container */
    .logo-container {
        margin-top: 50px;
        text-align: center;
        width: 100%; /* Ajustar el ancho al 100% */
        height: 100px; /* Altura reducida */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .logo {
        width: 60px;
        height: 60px;
    }

    /* Encabezado */
    .form-header {
        text-align: center;
    }

    .form-title {
        font-size: 1.875rem; /* text-3xl */
        font-weight: 700; /* font-bold */
        color: #0066AC; /* azul */
        margin: 0;
    }

    .form-subtitle {
        margin-top: 0.5rem;
        color: #6b7280; /* gris claro */
        margin-bottom: 1rem;
    }

    /* Formulario */
    .form {
        display: flex;
        flex-direction: column;
        gap: 0.5rem; /* Reducimos el espacio entre los campos */
    }

     /* Campos del formulario */
    .form-fields {
        display: flex;
        flex-direction: column;
        gap: 0.2rem; /* Reducimos el espacio entre los campos */
        width: 80%; /* Reducimos el ancho de los campos */
        max-width: 300px; /* Añadimos un max-width para restringir el ancho */
        margin: 0 auto; /* Centra los campos */
    }

    /* Labels */
    .field-label {
        font-size: 0.875rem; /* text-sm */
        font-weight:600; /* font-medium */
        color: #0066AC; /* azul */
        margin-bottom: 0.1rem; /* Reducimos el espacio debajo de las etiquetas */
    }

    /* Inputs */
    .field-input {
        display: flex;
        height: 3rem; /* h-12 */
        width: 100%; /* Ajustamos el ancho al 100% del contenedor */
        border-radius: 0.60rem; /* Redondeo más pronunciado */
        border: 1px solid #d1d5db; /* gris claro */
        background-color: #f9fafb; /* gris muy claro */
        padding: 0.5rem 0.75rem; /* px-3 py-2 */
        font-size: 1rem; /* text-base */
        transition: all 0.2s ease-in-out;
    }

    .field-input::placeholder {
        color: #9ca3af; /* gris muy claro */
    }

    .field-input:focus {
        outline: none;
        border-color: #0066AC; /* azul */
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2); /* sombra azul */
    }

    /* Contenedor de contraseña con icono */
    .password-container {
        position: relative;
        margin-top: 0.2rem;
    }

    .password-input {
        padding-right: 2.5rem; /* pr-10 */
    }



    /* Botón principal */
    .submit-button {
        width: 100%;
        height: 3rem; /* h-12 */
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.375rem;
        font-size: 1.125rem; /* text-lg */
        font-weight: 600; /* font-semibold */
        background-color: #0066AC; /* azul */
        color: #ffffff; /* blanco */
        border: none;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
    }

    .submit-button:hover {
        background-color: #0066AC; /* azul más oscuro */
    }

    .submit-button:disabled {
        pointer-events: none;
        opacity: 0.5;
    }

    /* Enlaces y footer */
    .form-footer {
        text-align: center;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .form-link {
        color: #0066AC; /* azul */
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease-in-out;
    }

    .form-link:hover {
        color: #2563eb; /* azul más oscuro */
    }

    .form-text {
        color: #9ca3af; /* gris claro */
    }

    /* Mensajes de error */
    .error-msg {
        color: red;
        font-size: 0.875rem; /* text-sm */
        margin-top: 0.5rem;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .form-container {
            padding: 1rem;
        }

        .form-card {
            gap: 1.5rem;
            max-width: 100%; /* Hacer que el formulario sea más ancho en dispositivos pequeños */
        }

        .form-title {
            font-size: 1.5rem; /* text-2xl */
        }

        .form-fields {
            gap: 1rem;
        }
    }
</style>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión | Caler</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body >
<div id="login-vue-app" class="w-full flex items-center justify-center px-2">
    <div class="form-card">
        <!-- Sección ilustración/logo -->
       <div class="logo-container">
            <div class="text-center">
                <a href="?view=inicio"> <!-- Redirige a la página de inicio -->
                    <img src="assets/img/logo.png" alt="Logo Caler" class="mx-auto mb-6 w-28 h-26">
                </a>
            </div>
        </div>
        <!-- Sección formulario -->
        <form @submit.prevent="login" autocomplete="off" class="form">
            <h2 class="form-title text-center text-blue-700">Iniciar sesión</h2>
            <h3 class="form-subtitle text-center text-gray-500">Accede a tu cuenta para continuar.</h3>
            <label class="field-label text-base font-bold text-blue-700 mb-2" for="email">Correo electrónico</label>
            <input type="email" id="email" v-model="auth.email" placeholder="Email" class="field-input" />
            <p class="error-msg text-sm min-h-[0.75em]">
                {{ input_errors.email ? input_errors.email : '\u00A0' }}
            </p>
            
            <label class="field-label text-base font-bold text-blue-700 mb-2" for="password">Contraseña</label>
            <div class="relative mb-2">
                <input 
                    :type="visible_password ? 'text' : 'password'" 
                    id="password" 
                    v-model="auth.password" 
                    placeholder="Contraseña"
                    class="field-input pr-12"
                />
                <button 
                    type="button" 
                    class="absolute top-1/2 right-2 -translate-y-1/2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 transition-all p-1.5 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-300"
                    @click="toggleVisiblePassword"
                    :aria-label="visible_password ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                    tabindex="-1"
                >
                    <!-- Icono para MOSTRAR contraseña (ojo abierto) -->
                    <svg v-if="!visible_password" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <!-- Icono para OCULTAR contraseña (ojo tachado) -->
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                    </svg>
                </button>
            </div>
            <p v-if="input_errors.password" class="error-msg text-sm">{{ input_errors.password }}</p>

            <button class="submit-button w-full mt-2" type="submit" :disabled="loading">
                <span v-if="loading" class="animate-spin mr-2 inline-block w-6 h-6 border-2 border-white border-t-blue-600 rounded-full"></span>
                {{ loading ? 'Cargando...' : 'Iniciar sesión' }}
            </button>

            <!-- Links -->
            <div class="form-footer flex flex-col sm:flex-row justify-between items-center mt-4 gap-2">
                <a href="?view=recuperar" class="form-link">¿Olvidaste tu contraseña?</a>
                <div class="form-text">
                    ¿No tienes cuenta? 
                    <a href="?view=registro" class="form-link">Regístrate</a>
                </div>
            </div>

            <!-- Error del servidor -->
            <p v-if="server_error" class="error-msg mt-4 text-center text-base">{{ server_error }}</p>
        </form>
    </div>
</div>
<script src="modules/login.js"></script>
</body>
</html>

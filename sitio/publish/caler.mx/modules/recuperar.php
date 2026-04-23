<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña | CALER Consultoría</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.6.7/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="min-h-screen flex flex-col justify-between" style="background-color: #9CD4F0;">
<div id="recuperar-vue-app" class="flex flex-1 items-center justify-center">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 border">
        <div class="flex flex-col items-center mb-6">
            <img src="assets/img/logo.png" alt="Logo CALER" class="mb-2" style="border-radius: 0px; width: auto; height: 80px; max-width: 200px;">
            <h1 class="text-2xl font-bold" style="color: #0066AC;">¿Olvidaste tu contraseña?</h1>
        </div>
        <div v-if="step === 1">
            <p class="text-gray-600 text-center mb-4">
                Por favor, ingresa tu correo electrónico asociado a tu cuenta. Te enviaremos un código de 6 dígitos para restablecer tu contraseña.
            </p>
            <form @submit.prevent="enviarCodigo" class="space-y-4">
                <div class="flex items-center border rounded-lg px-3 py-2" style="border-color: #9CD4F0; background-color: #E5E8E4;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: #0066AC;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2h2m4 0v6m0 0l-2-2m2 2l2-2" />
                    </svg>
                    <input type="email" v-model="email" placeholder="Correo electrónico" required autocomplete="email"
                        class="bg-transparent flex-1 outline-none text-base" style="color: #0066AC;" placeholder-style="color: #9CD4F0;"/>
                </div>
                <p class="text-xs text-red-600" v-if="error">{{ error }}</p>
                <button type="submit"
                    class="w-full transition text-white font-bold py-2 rounded-lg text-base flex items-center justify-center"
                    style="background-color: #0066AC;"
                    :disabled="cargando">
                    <span v-if="cargando" class="animate-spin mr-2 inline-block w-4 h-4 border-2 border-white border-t-blue-600 rounded-full"></span>
                    {{ cargando ? 'Enviando...' : 'Enviar código' }}
                </button>
            </form>
        </div>
        <div v-else-if="step === 2">
            <p class="text-gray-600 text-center mb-4">
                Ingresa el código de 6 dígitos que recibiste en tu correo y define tu nueva contraseña.
            </p>
            <form @submit.prevent="cambiarPassword" class="space-y-4">
                <div>
                    <label class="block font-semibold mb-1" style="color: #0066AC;">Código de verificación</label>
                    <input type="text" v-model="codigo" maxlength="6" autocomplete="one-time-code"
                        class="w-full border rounded-lg py-2 px-4 text-lg text-center tracking-widest"
                        style="border-color: #9CD4F0; color: #0066AC;"
                        placeholder="______" />
                </div>
               <div>
                    <label class="block font-semibold mb-1" style="color: #0066AC;">Nueva contraseña</label>
                    <div class="relative">
                        <input 
                            :type="showNewPassword ? 'text' : 'password'" 
                            v-model="newPassword"
                            class="w-full border rounded-lg py-2 px-4 pr-12 text-lg transition-colors"
                            style="border-color: #9CD4F0; color: #0066AC;"
                            placeholder="Nueva contraseña"
                            autocomplete="new-password"
                        />
                        <button 
                            type="button" 
                            class="absolute top-1/2 right-3 -translate-y-1/2 transition-all p-1.5 rounded-full focus:outline-none"
                            style="color: #0066AC;"
                            @click="showNewPassword = !showNewPassword"
                            :aria-label="showNewPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                            tabindex="-1"
                        >
                            <svg v-if="!showNewPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold mb-1" style="color: #0066AC;">Repetir contraseña</label>
                    <div class="relative">
                        <input 
                            :type="showRepeatPassword ? 'text' : 'password'" 
                            v-model="repeatPassword"
                            class="w-full border rounded-lg py-2 px-4 pr-12 text-lg transition-colors"
                            style="border-color: #9CD4F0; color: #0066AC;"
                            placeholder="Repite la nueva contraseña"
                            autocomplete="new-password"
                        />
                        <button 
                            type="button" 
                            class="absolute top-1/2 right-3 -translate-y-1/2 transition-all p-1.5 rounded-full focus:outline-none"
                            style="color: #0066AC;"
                            @click="showRepeatPassword = !showRepeatPassword"
                            :aria-label="showRepeatPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                            tabindex="-1"
                        >
                            <svg v-if="!showRepeatPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <p class="text-xs text-red-600" v-if="error">{{ error }}</p>
                <button type="submit"
                    class="w-full transition text-white font-bold py-2 rounded-lg text-base flex items-center justify-center"
                    style="background-color: #0066AC;"
                    :disabled="cargando">
                    <span v-if="cargando" class="animate-spin mr-2 inline-block w-4 h-4 border-2 border-white border-t-blue-600 rounded-full"></span>
                    {{ cargando ? 'Cambiando...' : 'Cambiar contraseña' }}
                </button>
            </form>
        </div>
        <div v-else-if="step === 3">
            <div class="text-center">
                <svg class="mx-auto h-12 w-12 text-green-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4 -4m6 2a9 9 0 11-18 0a9 9 0 0118 0z"/>
                </svg>
                <h2 class="text-xl font-bold mb-2" style="color: #AB471A;">¡Contraseña cambiada exitosamente!</h2>
                <p class="mb-4">Ahora puedes iniciar sesión con tu nueva contraseña.</p>
                <a href="./login" class="text-white py-2 px-6 rounded-lg font-bold" style="background-color: #0066AC;">Iniciar sesión</a>
            </div>
        </div>
        <div class="text-center mt-4" v-if="step !== 3">
            <a href="./login" class="hover:underline text-base" style="color: #0066AC;">¿Ya recordaste tu contraseña? Iniciar sesión</a>
        </div>
    </div>
</div>
<footer class="text-center py-4 text-xs" style="color: #0066AC;">
  © 2025 CALER Consultoría. Todos los derechos reservados.
</footer>
<script src="modules/recuperar.js"></script>
</body>
</html>
<?php
require_once "includes/config.php";
require_once CALER_INCLUDES . "/session-manager.php";
$isLogged = CalerSessionManager::isAuthenticated();
$userData = $isLogged ? CalerSessionManager::getUserSession() : null;
if (!$isLogged) {
    header("Location: ./login");
    exit;
}
$userJson = json_encode($userData);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
<!-- Perfil de usuario -->
<div id="appPerfil">
    <section class="flex items-center text-white relative footer-back py-20">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 text-white">Mi perfil</h1>
                <p class="text-lg md:text-xl mb-8 leading-relaxed text-white">
                    Consulta y edita tus datos personales.
                </p>
            </div>
        </div>
    </section>
    
    <!-- Formulario de perfil -->
    <section class="py-10 md:py-12 lg:py-14 bg-gray-50 relative z-10">
        <div class="container mx-auto px-6">
            <div class="max-w-2xl mx-auto bg-white rounded shadow p-8">
                <h2 class="text-4xl font-bold mb-8 subs-caler">Datos de usuario</h2>
                
                <!-- Indicador de carga -->
                <div v-if="cargando" class="text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <p class="mt-2 text-gray-600">Cargando datos del perfil...</p>
                </div>
                
                <form v-else @submit.prevent="actualizarPerfil">
                    <div class="flex flex-col md:flex-row md:justify-between w-full gap-4 py-2">
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Nombre <span class="text-red-500">*</span></span>
                            <input 
                                type="text" 
                                v-model="perfil.NOMBRE" 
                                class="border border-gray-300 rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                :class="{ 'border-red-500': errores.NOMBRE }"
                            />
                            <p v-if="errores.NOMBRE" class="text-sm mt-1 text-red-500">{{ errores.NOMBRE }}</p>
                        </div>
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Apellidos</span>
                            <input 
                                type="text" 
                                v-model="perfil.APELLIDOS" 
                                class="border border-gray-300 rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" 
                            />
                        </div>
                    </div>
                    
                    <div class="flex flex-col md:flex-row md:justify-between w-full gap-4 py-2">
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Usuario <span class="text-red-500">*</span></span>
                            <input 
                                type="text" 
                                v-model="perfil.USUARIO" 
                                class="border border-gray-300 rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': errores.USUARIO }"
                            />
                            <p v-if="errores.USUARIO" class="text-sm mt-1 text-red-500">{{ errores.USUARIO }}</p>
                        </div>
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Correo electrónico</span>
                            <input 
                                type="email" 
                                v-model="perfil.EMAIL" 
                                class="border border-gray-300 rounded px-3 py-2 w-full bg-gray-100 cursor-not-allowed" 
                                disabled 
                            />
                            <p class="text-xs text-gray-500 mt-1">El correo no se puede cambiar</p>
                        </div>
                    </div>
                    
                    <div class="flex flex-col md:flex-row md:justify-between w-full gap-4 py-2">
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Teléfono</span>
                            <input 
                                type="tel" 
                                maxlength="10" 
                                v-model="perfil.TELEFONO" 
                                @input="soloNumeros" 
                                @blur="validarTelefono"
                                placeholder="10 dígitos" 
                                class="border border-gray-300 rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                :class="{ 'border-red-500': errores.TELEFONO }"
                            />
                            <p v-if="errores.TELEFONO" class="text-sm mt-1 text-red-500">{{ errores.TELEFONO }}</p>
                        </div>
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Empresa</span>
                            <input 
                                type="text" 
                                v-model="perfil.EMPRESA" 
                                class="border border-gray-300 rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                placeholder="Nombre de tu empresa"
                            />
                        </div>
                    </div>
                    
                    <div class="py-4 mt-4">
                        <button
                            type="submit"
                            :disabled="!formularioValido"
                            :class="{ 
                                'opacity-50 cursor-not-allowed': !formularioValido,
                                'hover:bg-blue-700': formularioValido 
                            }"
                            class="w-full bg-blue-600 text-white py-3 px-4 rounded font-semibold transition duration-200"
                        >
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
const userData = <?php echo $userJson; ?>;
</script>
<script src="perfil.js"></script>
</body>
</html>
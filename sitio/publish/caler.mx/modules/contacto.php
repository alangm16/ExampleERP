<?php
require_once "includes/config.php";
require_once CALER_INCLUDES . "/session-manager.php";

// Solo usuarios autenticados pueden acceder
$isLogged = CalerSessionManager::isAuthenticated();
$userData = $isLogged ? CalerSessionManager::getUserSession() : null;

$userJson = json_encode($userData);
?>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    if (navigator.userAgent.indexOf("Firefox") !== -1) {
   // Detectar cambios en el tamaño de la ventana (por ejemplo, cuando se abre la consola)
    window.addEventListener('resize', function () {
        if (window.innerHeight < 600) {  // Si la altura de la ventana es baja (por ejemplo, al abrir la consola)
            document.querySelector('.sc_section_inner').style.marginTop = '245vh'; // Elimina el margin-top
        } else {
            document.querySelector('.sc_section_inner').style.marginTop = '100vh'; // Restablece el margin-top
        }
    }); 
}
</script>


<div>
    <!-- Secion de mensaje al inicio -->
    <section class="contacto-section flex items-center text-white relative bg-blue-800 py-20">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 text-white">Contacto</h1>
                <p class="text-lg md:text-xl mb-8 leading-relaxed text-white text-justify">
                    Estamos listos para ayudarle con sus necesidades de consultoría en sistemas de gestión. Pónganse en contacto con nosotros para una evaluación inicial sin costo.
                </p>
            </div>
        </div>
    </section>
    <!-- Información de Contacto -->
    <section class="py-10 md:py-12 lg:py-14 bg-gray-50 relative z-10">
        <div class="container mx-auto px-6 md:px-12 lg:px-16">
            <div class="grid lg:grid-cols-2 gap-16 items-start min-h-fit">
                <!-- Formulario Vue -->
                <div id="appcontacto" class="appcontacto pb-2">
                    <h2 class="text-4xl font-bold mb-8 subs-caler">Enviar un mensaje</h2>
                    <p class="text-gray-600 leading-relaxed text-lg mb-6 text-justify">
                        Complete el siguiente formulario y uno de nuestros consultores se pondrá en contacto con usted a la brevedad para discutir cómo podemos ayudarle.
                    </p>
                    <!-- Nombre y Correo -->
                    <div class="flex flex-col md:flex-row md:justify-between w-full gap-4 py-2">
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Nombre completo <span class="text-orange-500">*</span></span>
                            <input type="text" v-model="nombre" @input="validarNombre" @blur="validarNombre" class="border border-gray-300 rounded px-3 py-2 w-full"/>
                            <p class="text-sm mt-1 text-orange-500">{{ errores.nombre }}</p>
                        </div>
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Correo electrónico <span class="text-orange-500">*</span></span>
                            <input type="email" v-model="correo" @input="validarCorreo" @blur="validarCorreo" class="border border-gray-300 rounded px-3 py-2 w-full"/>
                            <p class="text-sm mt-1 text-orange-500">{{ errores.correo }}</p>
                        </div>
                    </div>
                    <!-- Teléfono y Organización -->
                    <div class="flex flex-col md:flex-row md:justify-between w-full gap-4 py-2">
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Teléfono <span class="text-orange-500">*</span></span>
                            <input type="tel" maxlength="10" v-model="telefono" @input="validarTelefono(); soloNumeros()" @blur="validarTelefono" class="border border-gray-300 rounded px-3 py-2 w-full"/>
                            <p class="text-sm mt-1 text-orange-500">{{ errores.telefono }}</p>
                        </div>
                        <div class="w-full md:w-1/2 flex flex-col">
                            <span class="mb-1">Organización</span>
                            <input type="text" v-model="organizacion" class="border border-gray-300 rounded px-3 py-2 w-full"/>
                        </div>
                    </div>
                    <!-- Servicio -->
                    <div class="py-2">
                        <span>Servicios de interés <span class="text-orange-500">*</span></span>
                        <select v-model="servicio" @change="validarServicio" @input="validarServicio" @blur="validarServicio" class="border border-gray-300 rounded px-3 py-2 w-full">
                        <option value="">Selecciona una opción</option>
                        <option value="cursos">Cursos</option>
                        <option value="asesoria">Asesoría</option>
                        <option value="auditorias">Auditorías</option>
                        </select>
                        <p class="text-sm mt-1 text-orange-500">{{ errores.servicio }}</p>
                    </div>
                    <!-- Mensaje -->
                    <div class="py-2">
                        <span>Mensaje <span class="text-orange-500">*</span></span>
                        <textarea v-model="mensaje" @input="validarMensaje" @blur="validarMensaje" placeholder="Escribe tu mensaje (máx. 250 palabras)" class="border border-gray-300 rounded px-3 py-2 w-full h-40 resize-y" maxlength="1800"></textarea>
                        <p class="text-sm mt-1 text-orange-500">{{ errores.mensaje }}</p>
                        <button
                            type="button"
                            @click="validarformulario"
                            :disabled="!formularioValido"
                            :class="{ 'opacity-50 cursor-not-allowed': !formularioValido }"
                            class="btn-CTA w-full bg-orange-500 text-white mt-4 py-2 px-4 rounded hover:bg-orange-600"
                            >
                            Enviar mensaje
                        </button>
                    </div>
                </div>
                <!-- Contactos -->
                <div class="bg-soft-gray space-y-8 p-4 rounded shadow">
                    <h3 class="text-3xl font-bold pt-10 ml-4 mb-8 subs-caler">Información de contacto</h3>
                    <div class="ml-6">
                        <div class="flex items-center"><i class="fas fa-phone caler-elements mr-2"></i><span class="font-bold ml-2">Teléfono</span></div>
                            <ul class="space-y-2 mb-8 ml-8 text-gray-700">
                                <li class="flex">555537 0958</li>
                            </ul>
                        <div class="flex items-center"><i class="fas fa-envelope caler-elements mr-2"></i><span class="font-bold ml-2">Correo Electrónico</span></div>
                            <ul class="space-y-2 mb-8 ml-8 text-gray-700">
                                <li class="flex">contacto@caler.com.mx</li>
                            </ul>
                        <div class="flex items-center"><i class="fas fa-map-marker-alt caler-elements mr-2"></i><span class="font-bold ml-2">Dirección</span></div>
                            <ul class="space-y-2 mb-8 ml-8 text-gray-700">
                                <li class="flex">Oficina 6, Calle Casma 690 Col. Lindavista Sur 07300</li>
                                <li class="flex">Ciudad de México, CDMX</li>
                                <li class="flex">México</li>
                            </ul>
                    </div>
                    <div>
                        <span class="font-bold mb-4">Horarios de atención</span>
                        <div class="bg-white p-4 mx-auto rounded">
                            <div class="flex justify-between text-gray-700 mb-2 w-full">
                                <span>Lunes a Viernes:</span><span>9:00 a 16:30 h</span>
                            </div>
                            <div class="flex justify-between text-gray-700 w-full">
                                <span>Sábado y Domingo:</span><span>Cerrado</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Google Map section -->
    <div class="sc_section">
        <div class="sc_section_inner">
            <h2 style="text-align: center;"class="text-4xl font-bold mb-8 subs-caler">Nuestra ubicación</h2>
            <div class="sc_section_content_wrap">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3761.154739832302!2d-99.1361658!3d19.4919773!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1f9afdedc4cb5%3A0x25618dec3411d0!2sCasma%20690%2C%20Lindavista%2C%20Gustavo%20A.%20Madero%2C%2007300%20Ciudad%20de%20M%C3%A9xico%2C%20CDMX!5e0!3m2!1ses-419!2smx!4v1752181014458!5m2!1ses-419!2smx"
                    style="width: 100vw; height:500px; border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>

<script>
const userData = <?php echo $userJson ?: 'null'; ?>;
</script>
<script src="contacto.js"></script>

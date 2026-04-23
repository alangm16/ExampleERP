<script src="https://cdn.tailwindcss.com"></script>

<div id="appauditorias">
    <!-- Hero Section -->
    <section id="contacto" class="eva-section flex items-center text-white relative">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-4xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-6 fade-in text-white" :class="{ visible: heroVisible }">
                    Servicios de auditoría
                </h1>
                <p class="text-md md:text-xl mb-8 leading-relaxed fade-in text-white text-justify" :class="{ visible: heroVisible }" style="transition-delay: 0.3s;">
                    Nuestros servicios de auditoría le ayudan a evaluar el cumplimiento de su mejora de gestión con los requisitos normativos y a identificar oportunidades de mejora.
                </p>
            </div>
        </div>
    </section>
    <!-- Servicios de Auditoría -->
    <section id="servCard" class="py-20 caler-servicios-auditorias md:mb-[25rem] lg:mb-[25rem] bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12" :class="{ 'opacity-100': servAudVisible, 'opacity-0': !servAudVisible }" style="transition: opacity 0.6s;">
                <h2 class="text-4xl font-bold subs-caler mb-4">Nuestros servicios de auditoría</h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Las auditorías son herramientas esenciales para evaluar la eficacia de su sistema de gestión y prepararse para procesos de acreditación.
                </p>
            </div>
            <div class="grid md:grid-cols-2 gap-8 ">
                <div v-for="(serv, index) in serviciosAud" :key="index" class="rounded-lg shadow-lg bg-white fade-in-card" :class="{ invisible: !servAudVisible }" :style="{ transitionDelay: (index * 0.15) + 's' }">
                    <div class="course-header p-4 text-white rounded-t-lg">
                        <h3 class="text-lg font-bold text-white text-4xl">{{ serv.title }}</h3>
                    </div>
                    <div class="course-content p-6 text-gray-700">
                        <p class="mb-4 text-lg text-gray-500 text-justify">{{ serv.description}}</p>
                    </div>
                    <ul class="space-y-4 mb-8 ml-4">
                        <li v-for="item in serv.items" class="flex items-start">
                            <svg class="w-6 h-6 caler-elements mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3 3 7-7"></path>
                            </svg>
                            <span class="text-black break-words overflow-hidden w-full md:w-auto mr-2" >{{ item }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Tabla de Diferencias -->
    <section id="tablaDif" class="py-20 caler-table-auditorias sm:mb-[30rem] md:mb-[25rem] lg:mb-[25rem] bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12" :class="{ 'opacity-100': servAudVisible, 'opacity-0': !servAudVisible }" style="transition: opacity 0.6s;">
                <h2 class="text-4xl font-bold subs-caler mb-4">Diferencias entre auditorías de diagnóstico y auditorías internas</h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Entender las diferencias entre estos tipos de auditoría le ayudará a elegir el servicio más adecuado para sus necesidades.
                </p>
            </div>
            <div class="grid md:grid-cols-1 gap-8 tabla-auditoria">
                <div class="rounded-lg shadow-lg bg-white fade-in-card" :style="{ transitionDelay: (index * 0.15) + 's' }">
                    <!-- Encabezado -->
                    <div class="course-header p-4 text-white rounded-t-lg">
                        <table class="w-full table-fixed text-white">
                            <thead>
                                <tr class="text-left">
                                    <th class="w-1/3 pr-4 font-bold">Característica</th>
                                    <th class="w-1/3 font-bold">Auditoría de diagnóstico</th>
                                    <th class="w-1/3 font-bold">Auditoría interna</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!-- Contenido -->
                    <div class="course-content p-6 text-gray-700">
                        <table class="w-full table-fixed text-left text-black">
                            <tbody>
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-2 pr-4 w-1/3">Objetivo principal</td>
                                    <td class="py-2 pr-4 w-1/3">Identificar el punto de partida y las brechas a cubrir</td>
                                    <td class="py-2 w-1/3">Verificar la conformidad y eficacia del sistema implementado</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-2 pr-4">Momento ideal</td>
                                    <td class="py-2 pr-4">Al inicio del proyecto de implementación</td>
                                    <td class="py-2">Una vez implementado el sistema, al menos una vez al año</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-2 pr-4">Enfoque</td>
                                    <td class="py-2 pr-4">Evaluación general de todos los requisitos</td>
                                    <td class="py-2">Muestreo de procesos y requisitos específicos</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-2 pr-4">Resultado</td>
                                    <td class="py-2 pr-4">Plan de implementación y recursos necesarios</td>
                                    <td class="py-2">Informe de no conformidades y oportunidades de mejora</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-2 pr-4">Requisito normativo</td>
                                    <td class="py-2 pr-4">No es requisito formal</td>
                                    <td class="py-2">Requisito obligatorio en las normas ISO</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Enfoques de Auditoría -->
    <section id="enfoques" class="caler-enfoque-auditorias md:mb-[100rem] lg:mb-[55rem] bg-white">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="container fade-in" :class="{ visible: enfoquesVisible }">
                    <h2 class="text-4xl font-bold subs-caler mb-8">Nuestro enfoque en las auditorías</h2>
                    <p class="text-gray-600 text-lg mb-8 leading-relaxed text-justify">
                        En CALER Consultoría, nuestro enfoque de auditoría se centra en evaluar no solo el cumplimiento documental, 
                        sino tambien la competencia técnica y la eficacia operativa del sistema de gestión.
                    </p>
                    <h4 class="text-2xl font-bold caler-elements mb-6">Principios de nuestras auditorías</h2>
                    <div class="mb-8">
                        <h5 class="font-bold">Enfoque basado en evidencias</h5>
                        <span class="text-gray-500">Toda observación se basa en evidencias objetivas y verificables.</span>
                    </div>
                    <div class="mb-8">
                        <h5 class="font-bold">Enfoque en la mejora</h5>
                        <span class="text-gray-500">Identificamos oportunidades de mejora, no solo no conformidades.</span>
                    </div>
                    <div class="mb-8">
                        <h5 class="font-bold">Competencia técnica</h5>
                        <span class="text-gray-500">Nuestros auditores tienen experiencia específica en su sector.</span>
                    </div>
                    <div class="mb-8">
                        <h5 class="font-bold">Enfoque en riesgos</h5>
                        <span class="text-gray-500">Evaluamos los procesos considerando sus riesgos potenciales y controles asociados.</span>
                    </div>
                    <div class="mb-8">
                        <h5 class="font-bold">Confidencialidad</h5>
                        <span class="text-gray-500">Garantizamos la confidencialidad de toda la información accedida.</span>
                    </div>
                    <button onclick="window.location.href='./contacto'" class="btn-CTA text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                        Solicitar una auditoría
                    </button>
                </div>
                <div class="fade-in" :class="{ visible: enfoquesVisible }" style="transition-delay: 0.3s;">
                    <div class="space-y-8">
                        <img src="./assets/img/certificados.jpeg" class="h-auto max-h-[500px] w-full object-contain rounded-lg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="contacto" class="call degradado-caler flex items-center justify-center py-20 text-white px-4 relative">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-4 text-white text-center w-full block">¿Listo para mejorar su sistema de gestión?</h1>
            <p class="text-3xl text-lg mb-6 text-white">
                Contáctenos hoy para una evaluación inicial sin costo y descubra cómo 
                podemos ayudarle a alcanzar sus objetivos de calidad.
            </p>
            <button onclick="window.location.href='./contacto'" class="max-w-xl btn-contact px-6 py-3 rounded text-white font-semibold">
                Contáctanos ahora
            </button>
        </div>
    </section>
</div>
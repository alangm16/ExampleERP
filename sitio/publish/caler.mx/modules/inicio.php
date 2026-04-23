<script src="https://cdn.tailwindcss.com"></script>

<div id="caler-homepage">
    <!-- Hero Section -->
    <section id="inicio" class="hero-section min-h-screen flex items-center text-white">
        <div class="container mx-auto px-6">
            <div class="max-w-3xl">
                <h1 class="text-4xl sm:text-4xl md:text-6xl lg:text-6xl font-bold mb-8 fade-in text-white break-words" :class="{ visible: heroVisible }">
                    ¡Su solución en sistemas de gestión!
                </h1>
                <p class="text-md md:text-xl mb-6 leading-relaxed fade-in text-white text-justify" :class="{ visible: heroVisible }" style="transition-delay: 0.3s;">
                    ¡CALER consultoría, 14 años presentes, generando valor para nuestros clientes! Somos su mejor aliado en servicios de consultoría, capacitación y auditorías para la implementación de sistemas de gestión.
                </p>
                <p class="text-md mb-8 fade-in text-white text-justify" :class="{ visible: heroVisible }" style="transition-delay: 0.4s;">
                    Especialistas en laboratorios de ensayo, calibración, clínicos, forenses y bancos de sangre.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 fade-in" :class="{ visible: heroVisible }" style="transition-delay: 0.6s;">
                    <button onclick="window.location.href='./contacto'" class="btn-CTA px-8 py-3 rounded-lg text-lg font-semibold transition duration-300">
                        Contáctanos
                    </button>
                    <button @click="scrollToServices" class="border-2 border-white hover:bg-white hover:text-blue-500 px-8 py-3 rounded-lg text-lg font-semibold transition duration-300">
                        Ver servicios
                    </button>
                </div>
            </div>
        </div>
    </section>
    <!-- Nuestros Servicios -->
    <section id="servicios" class="pt-20 mb-[10rem] md:mb-[10rem] lg:mb-[5rem] bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in" :class="{ visible: servicesVisible }">
                <h2 class="text-4xl font-bold subs-caler mb-6">Nuestros servicios</h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Soluciones especializadas para las necesidades específicas de su organización en materia de sistemas de gestión.
                </p>
            </div>
            <div class="grid md:grid-cols-3 gap-8 mb-[54rem] md:mb-[40rem] lg:mb-[20rem]">
                <div v-for="(service, index) in services" :key="index"
                        class="service-card bg-white p-8 rounded-lg shadow-lg fade-in"
                        :class="{ visible: servicesVisible }"
                        :style="{ 'transition-delay': (index * 0.2) + 's' }">
                    <h3 class="text-xl font-bold subs-caler mb-4">{{ service.title }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ service.description }}</p>
                    <!--<a href="#" class="caler-elements font-medium inline-flex items-center">
                        Conocer más
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>-->
                </div>
            </div>
            <div class="text-center fade-in" :class="{ visible: servicesVisible }" style="transition-delay: 0.8s;">
                <!--<button class="btn-CTA text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                    Ver todos los servicios
                </button>-->
            </div>
        </div>
    </section>
    <!-- Por qué elegirnos -->
    <section class="mb-[40rem] sm:mb-[50rem] md:mb-[60rem] lg:mb-[30rem] bg-white">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="fade-in" :class="{ visible: whyUsVisible }">
                    <h2 class="text-4xl font-bold subs-caler mb-8 mt-8">¿Por qué elegirnos?</h2>
                    <p class="text-gray-700 mb-8 leading-relaxed text-justify">
                        En CALER consultoría nos distinguimos por ofrecer servicios de la más alta calidad, ajustados a las necesidades específicas de cada cliente, con un enfoque práctico y orientado a resultados.
                    </p>
                    <ul class="space-y-4 mb-8">
                        <li v-for="(benefit, index) in benefits" :key="index" class="flex items-start">
                            <svg class="w-6 h-6 caler-elements mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">{{ benefit }}</span>
                        </li>
                    </ul>
                    <button onclick="window.location.href='./nosotros'" class="btn-CTA text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                        Conoce más sobre nosotros
                    </button>
                </div>
                <div class="fade-in" :class="{ visible: whyUsVisible }" style="transition-delay: 0.3s;">
                    <div class="relative degradado-caler text-white p-8 rounded-lg min-h-[350px] overflow-hidden flex items-center justify-center">
                        <div class="absolute inset-0 bg-center bg-cover opacity-10" style="background-image: url('./assets/img/todos.jpeg');"></div>
                            <!-- Contenido encima de la imagen -->
                            <div class="relative z-10">
                            <h3 class="text-2xl font-bold mb-4 text-white">Compromiso con la excelencia</h3>
                            <p class="footer-text leading-relaxed">
                                Nuestro equipo de expertos está comprometido con la mejora continua y la excelencia en todos nuestros servicios.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Clientes que confían en nosotros pendiente de información para reemplazar -->
    <section class="caler-homepage sm:pt-[40rem] md:pt-[6rem] lg:pt-36 pb-20 bg-gray-50">
        <!-- <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in" :class="{ visible: clientsVisible }">
                <h2 class="text-4xl font-bold subs-caler mb-6">Clientes que confían en nosotros</h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Hemos ayudado a numerosas organizaciones a implementar sistemas de gestión de calidad y conseguir acreditaciones.
                </p>
            </div>
            <div class="grid md:grid-cols-4 gap-8 mb-[20rem] md:mb-[16rem] lg:mb-[16rem]">
                <div v-for="(client, index) in clients" :key="index"
                        class="text-center fade-in"
                        :class="{ visible: clientsVisible }"
                        :style="{ 'transition-delay': (index * 0.1) + 's' }">
                    <div class="client-logo">
                        {{ client.initial }}
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">{{ client.name }}</h3>
                    <p class="text-gray-600 text-sm">{{ client.type }}</p>
                </div>
            </div>
            Testimonios
            <div class="bg-white p-8 rounded-lg shadow-lg mb-8 fade-in" :class="{ visible: clientsVisible }" style="transition-delay: 0.6s;">
                <h3 class="text-2xl font-bold subs-caler text-center mb-8">Testimonios de clientes</h3>
                <blockquote class="text-center">
                    <p class="text-gray-600 text-lg italic mb-6 leading-relaxed">
                        "Gracias a la asesoría de CALER Consultoría, nuestro laboratorio obtuvo la acreditación ISO/IEC 17025 en tiempo récord. El equipo de CALER mostró profesionalismo y conocimiento excepcional durante todo el proceso."
                    </p>
                    <footer class="text-gray-500">
                        — Director de Calidad, LabCal
                    </footer>
                </blockquote>
            </div>
            <div class="text-center fade-in" :class="{ visible: clientsVisible }" style="transition-delay: 0.8s;">
                <button class="btn-CTA text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                    Ver todos nuestros clientes
                </button>
            </div>-->
        </div>
    </section>
    <section class="call degradado-caler flex items-center justify-center py-20 text-white px-4 relative">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-4 text-white text-center w-full block">¿Listo para mejorar su sistema de gestión?</h1>
            <p class="text-3xl text-lg mb-6 text-white">
                Contáctenos hoy para una evaluación inicial sin costo y descubra cómo podemos ayudarle a alcanzar sus objetivos de calidad.
            </p>
            <button onclick="window.location.href='./contacto'" class="max-w-xl btn-contact px-6 py-3 rounded text-white font-semibold">
                Contáctanos ahora
            </button>
        </div>
    </section>
</div>

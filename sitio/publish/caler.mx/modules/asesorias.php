<script src="https://cdn.tailwindcss.com"></script>

<div id="appasesorias">
     <!-- Hero Section -->
    <section id="cursospage" class="asesoria-section flex items-center text-white relative">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-4xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-6 fade-in text-white" :class="{ visible: heroVisible }">
                    Asesorías en sistemas de gestión
                </h1>
                <p class="text-md md:text-xl mb-8 leading-relaxed fade-in text-white text-justify" :class="{ visible: heroVisible }" style="transition-delay: 0.3s;">
                    Ofrecemos asesoría especializada para la implementación, mantenimiento y mejora de sistemas de gestión en laboratorios y organizaciones.
                </p>
            </div>
        </div>
    </section>
    <!-- Servicios de Asesoría -->
    <section id="cursosCard" class="pt-20 caler-servicios-asesoria md:mb-[124rem] lg:mb-[5rem] bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 fade-in" :class="{ visible: cardsVisible }">
                <h2 class="text-4xl font-bold subs-caler mb-6">Nuestros servicios de asesoría</h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Ofrecemos acompañamiento especializado para ayudarle a implementar y mantener su sistema de gestión de calidad.
                </p>
            </div>
            <div class="grid md:grid-cols-3 gap-8 mb-[50rem] md:mb-[25rem] lg:mb-[50rem]">
                <div v-for="(asesoria, index) in asesoriastype" :key="index"
                        class="service-card  bg-white p-8 rounded-lg shadow-lg fade-in text-left"
                        :class="{ visible: cardsVisible }"
                        :style="{ 'transition-delay': (index * 0.2) + 's' }">
                        <div class="icon-rect mb-4">
                            <i :class="asesoria.icono"></i>
                    </div>
                        <h3 class="text-xl font-bold subs-caler mb-4">{{ asesoria.title }}</h3>
                    <p class="text-gray-600 leading-relaxed mb-6 text-justify">{{ asesoria.description }}</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Acreditaciones y Certificaciones -->
    <section id="cursosCard" class="caler-especializacion-acreditacion-certificacion md:mb-[70rem] lg:mb-[35rem] bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12" :class="{ 'opacity-100': acreditacionesVisible, 'opacity-0': !acreditacionesVisible }" style="transition: opacity 0.6s;">
                <h2 class="text-4xl font-bold subs-caler mb-4">Especialización en acreditación y certificación</h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Somos expertos en las principales normas internacionales de sistemas de gestión para laboratorios.
                </p>
            </div>
            <div class="grid md:grid-cols-3 gap-8 ">
                <div v-for="(acredit, index) in acreditaciones" :key="index" class="rounded-lg shadow-lg bg-white fade-in-card" :class="{ invisible: !acreditacionesVisible }" :style="{ transitionDelay: (index * 0.15) + 's' }">
                    <div class="course-header p-4 text-white rounded-t-lg">
                        <h3 class="text-lg font-bold text-white text-4xl">{{ acredit.title }}</h3>
                    </div>
                    <div class="course-content p-6 text-gray-700">
                        <p class="mb-4 text-lg text-black">{{ acredit.description }}</p>
                    </div>
                    <ul class="space-y-4 mb-8 ml-4">
                        <li v-for="item in acredit.items" class="flex items-start">
                            <svg class="w-6 h-6 caler-elements mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-black break-words overflow-hidden w-full md:w-auto mr-2" >{{ item }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section id="contacto" class="call degradado-caler flex items-center justify-center py-20 text-white px-4 relative">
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
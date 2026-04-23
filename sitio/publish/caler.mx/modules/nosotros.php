<script src="https://cdn.tailwindcss.com"></script>

<div id="appnosotros">
     <!-- Hero Section -->
    <section id="nosotros" class="hero-section flex items-center text-white relative">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 fade-in text-white" :class="{ visible: heroVisible }">
                    Nosotros
                </h1>
                <p class="text-md md:text-xl mb-8 leading-relaxed fade-in text-white text-justify" :class="{ visible: heroVisible }" style="transition-delay: 0.3s;">
                    Somos CALER Consultoría, expertos en sistemas de gestión con más de 25 años de Experiencia acompañando a laboratorios y organizaciones a alcanzar sus metas de acreditación y certificación.
                </p>
                <button onclick="window.location.href='./contacto'" class="btn-CTA fade-in" :class="{ visible: heroVisible }" style="transition-delay: 0.6s;">
                    Contáctanos
                </button>
            </div>
        </div>
    </section>
    <!-- Nuestra Historia Section -->
    <section class="py-10 md:py-16 lg:py-20 mb-[60rem] md:mb-[60rem] lg:mb-[25rem] bg-gray-50">
        <div class="container mx-auto px-6 text-justify">
            <div class="grid lg:grid-cols-2 gap-16 items-start">
                <div class="fade-in" :class="{ visible: section1Visible }">
                    <h2 class="text-4xl font-bold mb-8 subs-caler">Nuestra historia</h2>
                    <p class="text-gray-600 leading-relaxed text-lg mb-6">
                        CALER Consultoria fue fundada en 2011 por la Ing. Eva Rosas, profesional con una amplia experiencia en sistemas de gestión y acreditación de laboratorios.
                    </p>
                    <p class="text-gray-600 leading-relaxed text-lg mb-6">
                        La visión que dio origen a CALER fue la de crear una consultoría especializada que aportara soluciones prácticas y efectivas para que los laboratorios pudieran implementar sistemas de gestión y obtener acreditaciones conforme a estándares internacionales.
                    </p>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        A lo largo de estos años, CALER ha crecido hasta convertirse en una empresa de referencia en el sector, ayudando a más de 200 laboratorios a obtener acreditaciones nacionales e internacionales.
                    </p>
                </div>
                <div class="fade-in" :class="{ visible: section1Visible }" style="transition-delay: 0.3s;">
                    <div class="space-y-8">
                        <img src='./assets/img/todos.jpeg' class="h-auto max-h-[500px] w-full object-contain rounded-lg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Trayectoria Eva Section -->
    <section class="py-10 md:py-16 lg:py-20 mb-[64rem] md:mb-[60rem] lg:mb-[30rem] bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div class="fade-in" :class="{ visible: section1Visible }">
                    <div class="rounded-lg overflow-hidden max-w-md mx-auto">
                        <img src="./assets/img/eva.jpeg" class="w-full h-auto max-w-md object-cover rounded-lg" alt="">
                    </div>
                </div>
                <div class="fade-in" :class="{ visible: section1Visible }" style="transition-delay: 0.3s;">
                    <div class="space-y-8">
                        <div v-for="(milestone, index) in milestones" :key="index" class="timeline-item">
                            <div class="bg-white p-6 rounded-lg shadow-md">
                                <h3 class="font-bold text-gray-800 mb-2">{{ milestone.title }}</h3>
                                <p class="text-gray-600 text-sm">{{ milestone.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Misión y Visión Section -->
    <section class="py-24 mt-32 mb-[34rem] md:mb-[20rem] lg:mb-[10rem] bg-white">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16">
                <div class="fade-in" :class="{ visible: section2Visible }">
                    <h2 class="text-3xl font-bold mb-6 subs-caler">Misión</h2>
                    <p class="text-gray-600 leading-relaxed text-lg text-justify">
                        Apoyar a laboratorios y organizaciones en la implementación de sistemas de gestión de calidad efectivos y la 
                        obtención de acreditaciones y certificaciones, a través de servicios de consultoría y capacitación altamente 
                        especializados que generen un impacto positivo en su competitividad y en la satisfacción de sus clientes.
                    </p>
                </div>
                <div class="fade-in" :class="{ visible: section2Visible }" style="transition-delay: 0.3s;">
                    <h2 class="text-3xl font-bold mb-6 subs-caler">Visión</h2>
                    <p class="text-gray-600 leading-relaxed text-lg text-justify">
                        Ser la consultoría líder en Latinoamérica en sistemas de gestión de calidad para laboratorios, reconocida por la 
                        excelencia de sus servicios, la satisfacción de sus clientes y el desarrollo de soluciones innovadoras que 
                        contribuyan a la mejora continua de las organizaciones.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- Valores Section -->
    <section class="py-20 mt-32 caler-Valores mb-[105rem] md:mb-[80rem] lg:mb-[30rem] bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center mb-16 fade-in subs-caler" :class="{ visible: section3Visible }">
                Valores
            </h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div v-for="(value, index) in values" :key="index" 
                        class="bg-white p-8 rounded-lg shadow-lg text-center fade-in" 
                        :class="{ visible: section3Visible }" 
                        :style="{ 'transition-delay': (index * 0.2) + 's' }">
                    <div class="text-4xl mb-4">{{ value.icon }}</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">{{ value.title }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ value.description }}</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Logros y Experiencia Section -->
    <section class="py-24 mt-32 caler-logros-experiencia md:mb-[15rem] lg:mb-[10rem] bg-white">
        <h2 class="text-4xl font-bold text-center mb-10 fade-in subs-caler" :class="{ visible: achievementsVisible }">Logros y experiencia</h2>
        <div class="max-w-5xl mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-x-2 gap-y-8 ">
                <div class="fade-in" :class="{ visible: section2Visible }">
                    <div class="rounded-lg overflow-hidden">
                        <img src="./assets/img/curso-presencial.jpeg" class="h-auto max-h-[283px] w-full object-cover" alt="">
                    </div>
                </div>
                <div class="fade-in" :class="{ visible: section2Visible }" style="transition-delay: 0.3s;">
                    <img src="./assets/img/curso-virtual.jpeg" class="h-auto max-h-[300px] w-full object-contain rounded-lg" alt="">
                </div>
            </div>
        </div>
    </section>
    <section class="py-20 caler-principales-acreditaciones md:mb-[30rem] lg:mb-[15rem] bg-white">
        <div class="container mx-auto px-6">
            <p class="text-center text-gray-600 mb-12 max-w-3xl mx-auto fade-in" :class="{ visible: achievementsVisible }" style="transition-delay: 0.2s;">
                A lo largo de nuestra trayectoria, hemos ayudado a numerosas organizaciones a alcanzar sus objetivos en materia de sistemas de gestión de calidad y acreditaciones.
            </p>
            <!-- Statistics -->
            <div class="grid md:grid-cols-3 gap-8 mb-[25rem] md:mb-[20rem] lg:mb-[15rem]">
                <div v-for="(stat, index) in statistics" :key="index"
                        class="text-center fade-in"
                        :class="{ visible: achievementsVisible }"
                        :style="{ 'transition-delay': (index * 0.3 + 0.4) + 's' }">
                    <div class="stat-number mb-2">
                        {{ animatedCounters[index] }}{{ stat.suffix }}
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ stat.title }}</h3>
                    <p class="text-gray-600">{{ stat.description }}</p>
                </div>
            </div>
            <h2 class="text-3xl font-bold caler-elements mb-6">Principales acreditaciones logradas</h2>
            <!-- Acreditaciones Adicionales -->
            <div class="grid md:grid-cols-2 gap-8 mb-[15rem]">
                <div v-for="(accreditation, index) in accreditations" :key="index" class="bg-gray-50 p-8 rounded-lg fade-in" :class="{ visible: achievementsVisible }" :style="{ 'transition-delay': (index * 0.2 + 1) + 's' }">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">{{ accreditation.title }}</h3>
                    <ul class="space-y-3">
                        <li v-for="item in accreditation.items" class="flex items-start">
                            <span class="subs-caler mr-2 mt-1">•</span>
                            <span class="text-gray-600">{{ item }}</span>
                        </li>
                    </ul>
                </div>
            </div>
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
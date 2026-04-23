<?php
require_once "includes/config.php";
require_once CALER_INCLUDES . "/session-manager.php";
$isLogged = CalerSessionManager::isAuthenticated();
$userData = $isLogged ? CalerSessionManager::getUserSession() : null;
$userJson = json_encode($userData ?? new stdClass());
?>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div id="appcursos">
    <div v-show="!modal_visible">
        <!-- Hero Section -->
        <section id="cursospage" class="curso-section flex items-center text-white relative">
            <div class="container mx-auto px-6 relative z-10">
                <div class="max-w-2xl">
                    <h1 class="text-4xl sm:text-4xl md:text-6xl font-bold mb-6 fade-in text-white"
                        :class="{ visible: heroVisible }">
                        Cursos de capacitación
                    </h1>
                    <p class="text-md text-base md:text-2xl lg:text-xl mb-8 leading-relaxed fade-in text-white text-justify"
                        :class="{ visible: heroVisible }" style="transition-delay: 0.3s;">
                        Nuestros cursos están diseñados para profesionales del laboratorio que buscan mejorar sus
                        competencias y conocimientos en sistemas de gestión, normatividad y mejora continua.
                    </p>
                </div>
            </div>
        </section>
        <!-- Nuestros Cursos -->
        <section id="cursosCard" v-if="coursesVisible" v-cloak :key="keyCursosCard"
            class="relative bg-gray-50 pt-20 min-h-[600px]"
            :class="[courses.length ? 'pb-8' : 'pb-8', curso_seleccionado ? 'mb-8' : '']">
            <div class="container mx-auto px-6">
                <!-- Título -->
                <div class="text-center mb-12" :class="{ 'opacity-100': coursesVisible, 'opacity-0': !coursesVisible }"
                    style="transition: opacity 0.6s;">
                    <h2 class="text-4xl font-bold subs-caler mb-4">Nuestros cursos</h2>
                    <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                        Ofrecemos diferentes modalidades para adaptarnos a sus necesidades y horarios.
                    </p>
                </div>
                <!-- Buscador -->
                <div class="mb-10 flex justify-center gap-4 flex-wrap"
                    :class="{ 'opacity-100': coursesVisible, 'opacity-0': !coursesVisible }">
                    <!-- Input de búsqueda -->
                    <div class="relative w-full max-w-md">
                        <input v-model="busqueda" @input="buscar_cursos_delay" type="text" placeholder="Buscar curso..."
                            class="w-full px-6 py-4 pl-14 pr-24 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-400 transition bg-white" />
                        <svg class="absolute left-5 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <!-- Filtro por año -->
                    <div class="relative">
                        <select v-model="anioSeleccionado" @change="onAnioChange"
                            class="w-full px-6 py-4 pr-10 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-400 transition bg-white appearance-none cursor-pointer">
                            <option value="">Todos los años</option>
                            <option v-for="anio in aniosDisponibles" :value="anio" :key="anio">
                                {{ anio }}
                            </option>
                        </select>
                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>

                    <!-- Filtro por mes -->
                    <div class="relative">
                        <select v-model="mesSeleccionado" @change="buscar_cursos_delay" :disabled="!anioSeleccionado"
                            class="w-full px-6 py-4 pr-10 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-400 transition bg-white appearance-none cursor-pointer"
                            :class="{'opacity-60 cursor-not-allowed': !anioSeleccionado, 'cursor-pointer': anioSeleccionado}">
                            <option value="">
                                {{ anioSeleccionado ? 'Todos los meses' : 'Selecciona año primero' }}
                            </option>
                            <option v-for="mes in mesesDisponiblesFiltrados" :value="mes.valor" :key="mes.valor">
                                {{ mes.nombre }}
                            </option>
                        </select>
                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>

                    <!-- Botón Limpiar Filtros - Solo visible cuando hay filtros activos -->
                    <div v-if="anioSeleccionado || mesSeleccionado" class="flex items-center">
                        <button @click="limpiarFiltrosFechas"
                            class="flex items-center gap-2 px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-800 transition-all duration-300 hover:bg-gray-50 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Limpiar fechas
                        </button>
                    </div>
                </div>
                <!-- Mostrar loading -->
                <div v-if="cargando" class="text-center py-12 text-gray-500">
                    Cargando cursos...
                </div>

                <!-- Tarjetas -->
                <div v-else-if="coursesVisible && cursosPaginados.length">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-12">
                        <!--
                            <pre>{{ cursosPaginados.map(c => c.ID) }}</pre>
                        -->
                        <div v-for="(curso, index) in cursosPaginados" :key="curso.ID"
                            class="bg-white min-w-0 rounded-lg shadow-md p-6 flex flex-col justify-between min-h-[360px] transition-all duration-300"
                            :class="{'scale-105 ring-4 ring-blue-600 z-10 shadow-[0_10px_30px_rgba(0,0,0,0.3)]': curso_seleccionado === curso.ID,'hover:shadow-[0_8px_20px_rgba(0,0,0,0.15)]': true}">
                        <h3 class="text-xl font-bold text-blue-700 mb-4 break-words text-justify" style="color: #0066ac;">
                            {{ curso.NOMBRE }}
                        </h3>
                        <p class="text-gray-600 text-sm mb-6 flex-grow overflow-hidden text-justify">
                            {{ curso.DESCRIPCION }}
                        </p>
                            <div class="flex justify-between items-center pt-4 mt-auto">
                                <span class="text-sm font-semibold">{{ curso.DURACION_HORAS }} Horas</span>
                                <a href="#" @click.prevent="mostrar_modal(curso.ID)"
                                class="caler-elements font-medium transition duration-300">
                                Ver detalles
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Sin cursos -->
                <div v-else-if="coursesVisible && !cargando && cursosPaginados.length === 0" class="min-h-[140px] text-center text-gray-500 text-lg mt-4">
                    No hay cursos disponibles para los filtros seleccionados
                </div>
                <!-- Paginación -->
                <div id="paginacion" class="flex justify-center flex-wrap gap-2 container mx-auto px-6 mt-6 mb-16"
                    v-if="coursesVisible && courses.length">
                    <button @click="anterior_pagina" :disabled="pagina_actual === 1"
                        class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded hover:bg-blue-100 disabled:opacity-50 transition">
                        ←
                    </button>
                    <button v-for="n in paginas_acortadas" :key="n" @click="mover_pagina(n)"
                        class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded hover:bg-blue-100 transition"
                        :class="[n === pagina_actual ? 'bg-blue-600 text-white' : '']">
                        {{ n }}
                    </button>
                    <button @click="siguiente_pagina" :disabled="pagina_actual === paginasTotalesFiltradas"
                        class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded hover:bg-blue-100 disabled:opacity-50 transition">
                        →
                    </button>
                </div>
            </div>

            <!-- Cursos Personalizados -->
            <div id="personalizado" class="pt-10 pb-32 md:pb-80 bg-white w-full">
                <div class="container mx-auto px-6">
                    <div class="grid lg:grid-cols-2 gap-16 items-center">
                        <div class="fade-in visible w-full">
                            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold subs-caler mb-8">
                                Cursos personalizados para su organización
                            </h2>
                            <p class="text-base text-gray-700 mb-8 leading-relaxed">
                                Diseñamos programas de capacitación a medida que se adaptan a las necesidades
                                específicas de su laboratorio u organización.
                            </p>

                            <ul class="space-y-4 mb-8 break-words pr-2">
                                <li class="flex items-start">
                                    <svg class="w-6 h-6 caler-elements mr-3 mt-1 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700">Contenido adaptado a sus procesos y necesidades
                                        específicas</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-6 h-6 caler-elements mr-3 mt-1 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700">Flexibilidad de horarios y ubicación</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-6 h-6 caler-elements mr-3 mt-1 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700">Casos prácticos basados en su realidad operativa</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-6 h-6 caler-elements mr-3 mt-1 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700">Descuentos por capacitación a grupos</span>
                                </li>
                            </ul>

                            <button onclick="window.location.href='./contacto'"
                                class="btn-CTA text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                                Solicitar curso personalizado
                            </button>
                        </div>

                        <div class="fade-in visible" style="transition-delay: 0.3s;">
                            <div
                                class="relative text-white p-4 sm:p-8 h-[320px] sm:h-[400px] overflow-hidden flex items-center justify-center rounded-xl">
                                <div class="absolute inset-0 bg-center bg-cover w-full h-full rounded-xl"
                                    style="background-image: url('./assets/img/labs1.jpeg');"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contacto -->
        <section id="contacto"
            class="call degradado-caler mt-[760px] caler-img-perzonalizado md:mt-[40rem] lg:mt-[10rem] py-20 text-white z-10 relative px-4 text-center break-words overflow-hidden">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4 text-white text-center w-full block">¿Listo para mejorar su sistema
                    de gestión?</h1>
                <p class="text-3xl text-lg mb-6 text-white">
                    Contáctenos hoy para una evaluación inicial sin costo y descubra cómo
                    podemos ayudarle a alcanzar sus objetivos de calidad.
                </p>
                <button onclick="window.location.href='./contacto'"
                    class="max-w-xl btn-contact px-6 py-3 rounded text-white font-semibold">
                    Contáctanos ahora
                </button>
            </div>
        </section>
    </div>

    <!-- Modal Detalle del Curso -->
    <div v-if="modal_visible" v-cloak
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 relative max-h-[90vh] overflow-y-auto">
            <!-- Botón cerrar-->
            <div class="sticky top-0 z-10 flex justify-end mb-2 -mt-2 -mr-2">
                <button @click="cerrar_modal"
                    class="text-gray-600 hover:text-gray-800 text-2xl bg-white rounded-full w-8 h-8 flex items-center justify-center shadow-md">&times;</button>
            </div>
            <!-- Nombre del curso -->
            <h2 class="text-xl font-bold text-center mb-4">{{ curso_detalles?.NOMBRE_CURSO }}</h2>
            <!-- Costo, Duración, Modalidad -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center mb-5">
                <!-- Costo -->
                <div class="bg-blue-100 rounded-xl p-6 relative">
                    <div
                        class="absolute -top-4 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-sm font-bold px-5 py-1.5 rounded-full shadow-md text-center text-base">
                        Costo
                    </div>
                    <p class="text-lg font-bold text-blue-700 mt-1.5">${{
                        Number(curso_detalles?.COSTO).toLocaleString("es-MX", { minimumFractionDigits: 2 }) }} + IVA</p>
                </div>
                <!-- Duración -->
                <div class="bg-blue-100 rounded-xl p-6 relative">
                    <div
                        class="absolute -top-4 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-sm font-bold px-5 py-1.5 rounded-full shadow-md text-center text-base">
                        Duración
                    </div>
                    <p class="text-lg font-bold text-blue-700 mt-1.5">{{ curso_detalles?.DURACION_HORAS }} horas</p>
                </div>
                <!-- Modalidad -->
                <div class="bg-blue-100 rounded-xl p-6 relative">
                    <div
                        class="absolute -top-4 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-sm font-bold px-5 py-1.5 rounded-full shadow-md text-center text-base">
                        Modalidad
                    </div>
                    <p class="text-lg font-bold text-blue-700 mt-1">
                        Presencial/Virtual
                    </p>
                </div>
            </div>
            <!-- Descripción -->
            <div class="bg-blue-50 rounded-xl p-5 text-base text-black text-center mb-6 shadow-inner">
                {{ curso_detalles?.DESCRIPCION_CURSO }}
            </div>
            <!-- Tabs para tipo de horario -->
            <div class="flex justify-center gap-2 mb-5 flex-wrap">
                <button v-for="tipo in ['Regular', 'Sabatino', 'Corto']" :key="tipo" v-if="tipos_disponibles[tipo]"
                    @click="seleccionarTipoHorario(tipo)"
                    class="px-3 py-1.5 rounded-full text-sm font-semibold transition"
                    :class="{'bg-blue-600 text-white': horario_tipo === tipo, 'bg-gray-100 text-gray-700': horario_tipo !== tipo}">
                    {{ tipo }}
                </button>
                <!-- Botón personalizado -->
                <!--<button @click="seleccionarTipoHorario('Personalizado')" class="px-3 py-1.5 rounded-full text-sm font-semibold transition"
                        :class="{'bg-blue-600 text-white': horario_tipo === 'Personalizado','bg-gray-100 text-gray-700': horario_tipo !== 'Personalizado'}"
                    >
                        Personalizado
                    </button>-->
            </div>
            <!-- Contenido de horario dinámico -->
            <div v-if="horario_tipo !== 'Personalizado'" class="space-y-4 mb-5">
                <!-- Verificamos si hay fechas disponibles para el curso -->
                <div v-if="horarios_filtrados_fecha.length === 0" class="text-center text-xl text-gray-700"
                    style="font-size: 17px">
                    No hay fechas disponibles para este curso.
                </div>

                <!-- Si hay fechas disponibles, se muestra el listado -->
                <div v-else>
                    <div v-for="(horario, index) in horarios_filtrados_fecha" :key="index"
                        class="p-4 rounded-xl text-sm relative mb-4" style="background-color: #A3DAF2;">
                        <!-- Encabezado con icono y tipo -->
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white text-xl">
                                    📅
                                </div>
                                <div>
                                    <h3 class="font-bold text-[18px] text-blue-900 leading-none">
                                        Horario {{ horario.MODALIDAD }}
                                    </h3>
                                    <p class="text-sm text-blue-800 leading-tight">
                                        {{ obtenerDescripcionTipo(horario.MODALIDAD, horario.FECHA_INICIO, horario.FECHA_FIN) }}
                                    </p>
                                </div>
                            </div>
                            <div class="bg-white text-gray-800 text-sm font-bold px-4 py-1.5 rounded-full shadow-md">
                                {{ curso_detalles?.DURACION_HORAS }} horas totales
                            </div>
                        </div>
                        <!-- Card interna con horario y distribución -->
                        <div
                            class="bg-blue-50 rounded-lg px-4 py-3 mb-3 text-[17px] text-black font-medium leading-tight">
                            <p class="mb-2">
                                <span class="text-blue-700 font-bold text-[18px]">Horario:</span>
                                <span class="font-semibold">{{ horario.H_CURSO }} h</span>
                            </p>
                        </div>
                        <!-- Fechas visuales -->
                        <div class="flex flex-wrap gap-2 justify-center pt-1">
                            <div
                                :key="fecha"
                                class="bg-blue-600 text-white px-4 py-1.5 rounded-full text-sm font-semibold flex items-center gap-1 shadow">
                                📅 {{ formatearFechaCurso(horario.FECHA_INICIO, horario.FECHA_FIN, horario_tipo) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Personalizado -->
            <!--<div v-if="horario_tipo === 'Personalizado'" class="bg-blue-50 p-4 rounded-xl mb-5 shadow-inner text-sm text-center">
                    <h3 class="text-lg font-bold mb-2">Horario Personalizado</h3>
                    <p class="mb-3 text-gray-600">Adaptamos los horarios a sus necesidades específicas</p>
                    <div class="bg-yellow-100 text-yellow-800 rounded-lg px-3 py-2 mb-3 text-xs">
                        El curso mantiene sus {{ curso_detalles?.DURACION_HORAS }} horas de duración independientemente del horario personalizado
                    </div>
                    <ul class="text-left space-y-1 text-gray-700 mb-4 list-disc list-inside text-sm">
                        <li>🟠 Contenido adaptado a sus procesos y necesidades específicas</li>
                        <li>🟠 Flexibilidad de horarios y ubicación</li>
                        <li>🟠 Casos prácticos basados en su realidad operativa</li>
                        <li>🟠 Descuentos por capacitación a grupos</li>
                    </ul>
                    <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded font-semibold text-sm transition">
                        Solicitar cotización personalizada
                    </button>
                </div>-->
            <!-- Botones finales -->
            <div class="flex mt-4 gap-4">
                <button @click="cerrar_modal"
                    class="w-1/2 py-2 border border-gray-300 rounded text-gray-700 font-medium hover:bg-gray-100 text-sm">
                    Cancelar
                </button>
                <!-- <button @click="abrir_formulario(curso_detalles.NOMBRE_CURSO)"
                    class="w-1/2 py-2 bg-orange-600 text-white font-semibold rounded hover:bg-orange-700 text-sm"
                    :disabled="horarios_filtrados_fecha.length === 0">
                    Solicitar curso
                </button> -->
                <button @click="solicitar_curso" class="w-1/2 py-2 bg-orange-600 text-white font-semibold rounded hover:bg-orange-700 text-sm">
                    Solicitar curso
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Formulario Solicitud -->
    <div v-if="modal_formulario" v-cloak
        class="fixed inset-0 z-[10000] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 relative max-h-[90vh] overflow-y-auto">
            <!-- Botón cerrar -->
            <div class="sticky top-0 z-10 flex justify-end mb-2 -mt-2 -mr-2">
                <button @click="cerrar_modal_formulario"
                    class="text-gray-600 hover:text-gray-800 text-2xl bg-white rounded-full w-8 h-8 flex items-center justify-center shadow-md">&times;</button>
            </div>
            <h2 class="text-xl font-bold text-center mb-6">Solicitud de curso</h2>
            <h2 class="text-xl font-bold text-center mb-6"> {{ form.nombre_curso }} </h2>
            <form class="space-y-4" @submit.prevent="enviar_formulario">
                <!-- Nombre -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-user"></i> Nombre completo
                    </label>
                    <input type="text" v-model="form.nombre" placeholder="Ingresa tu nombre completo"
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"
                        required>
                </div>

                <!-- Email -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-envelope"></i> Correo electrónico
                    </label>
                    <input type="email" v-model="form.email" placeholder="tu@email.com"
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"
                        required>
                </div>

                <!-- Teléfono -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-phone"></i> Teléfono
                    </label>
                    <input type="tel" v-model="form.telefono" placeholder="+52 123 456 7890"
                        @input="validarTelefono(); soloNumeros()" @blur="validarTelefono"
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"
                        required>
                </div>

                <!-- Empresa -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-building"></i> Empresa
                    </label>
                    <input type="text" v-model="form.empresa" placeholder="Si aplica"
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
                </div>

                <!-- Modalidad y Participantes -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fa-solid fa-computer"></i> Modalidad
                        </label>
                        <select v-model="form.modalidad"
                            class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"
                            required>
                            <option value="">Selecciona una modalidad</option>
                            <option value="Presencial">Presencial</option>
                            <option value="Virtual">Virtual</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fa-solid fa-users"></i> Participantes
                        </label>
                        <input type="number" v-model="form.participantes" min="1" value="1"
                            class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none" required>
                    </div>
                    <!-- Fecha del curso -->
                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fa-solid fa-calendar-days"></i> Fecha del curso
                        </label>
                        <select v-model="form.id_fecha" 
                            class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none" required>
                            <template v-if="fechas_disponibles.length > 0">
                                <option value="">Seleccione fecha</option>
                                <option 
                                    v-for="(f, index) in fechas_disponibles" 
                                    :key="index" 
                                    :value="f.id">
                                    {{ formatFechaRango(f.inicio, f.fin) }}
                                </option>
                            </template>
                            <template v-else>
                                <option disabled selected value=""> —Fechas no disponibles—</option>
                            </template>
                        </select>
                    </div>
                </div>

                <!-- Pago anticipado -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-clock"></i> Pago anticipado
                    </label>
                    <select v-model="form.pago_anticipado"
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"
                        required>
                        <option value="">Selecciona una opción</option>
                        <option value="sin anticipacion">Sin anticipación</option>
                        <option value="1 semana antes">1 semana antes</option>
                        <option value="2 semanas antes">2 semanas antes</option>
                    </select>
                </div>

                <!-- Tipo cliente -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-id-card"></i> Tipo de cliente
                    </label>
                    <select v-model="form.tipo_cliente"
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none" required>
                        <option value="Persona Física">Persona física</option>
                        <option value="Persona Moral">Persona moral</option>
                        <option value="Ambos">Ambos (aplica para ambos tipos de clientes)</option>
                    </select>
                </div>

                <!-- id_curso oculto -->
                <input type="hidden" v-model="form.id_curso">

                <!-- Botones -->
                <div class="flex mt-6 gap-4">
                    <button type="button" @click="cerrar_modal_formulario"
                        class="w-1/2 py-2 border border-gray-300 rounded text-gray-700 font-medium hover:bg-gray-100 text-sm">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="w-1/2 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 text-sm flex items-center justify-center gap-2">
                        <span>Enviar solicitud</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const userData = <?php echo $userJson; ?>;
</script>
<script src="cursos.js"></script>
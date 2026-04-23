<?php
require_once "includes/config.php";
require_once CALER_INCLUDES . "/session-manager.php";
$isLogged = CalerSessionManager::isAuthenticated();
$userData = $isLogged ? CalerSessionManager::getUserSession() : null;
$userJson = json_encode($userData ?? new stdClass());
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>

<div id="appinscripciones">
    <div v-show="!modal_visible">
        <!-- Sección de detalles del curso -->
        <section class="w-full min-h-screen bg-gray-50 flex flex-col">
            <!-- Contenedor principal -->
            <div class="w-full max-w-7xl mx-auto flex-1 flex flex-col">
                <!-- Encabezado -->
                <div class="p-6 border-b border-gray-200 bg-white sticky top-0 z-20 shadow mb-2 mt-4 rounded-xl">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-4">
                            <button @click="regresar_cursos"
                                class="text-gray-600 hover:text-gray-800 bg-white rounded-full w-10 h-10 flex items-center justify-center shadow-md transition-colors"
                                title="Regresar a cursos">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <h2 class="text-3xl font-bold text-blue-900">
                                {{ curso_detalles?.NOMBRE_CURSO || 'Nombre del curso' }}
                            </h2>
                        </div>
                    </div>
                    <p class="text-gray-700 text-base mt-2">
                        {{ curso_detalles?.DESCRIPCION_CURSO || 'Descripción del curso no disponible' }}
                    </p>
                </div>
                <!-- Contenido principal -->
                <div class="flex-1 overflow-visible p-6 space-y-6 mb-40">
                    <!-- Info general -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-36">
                        <div class="bg-blue-50 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-600 mb-1">Duración</p>
                            <p class="font-bold text-blue-800 text-lg">
                                {{ horas_actuales }} horas
                            </p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-600 mb-1">Costo</p>
                            <p class="font-bold text-blue-800 text-lg">
                                ${{ Number(curso_detalles?.COSTO || '---').toLocaleString("es-MX", {
                                minimumFractionDigits: 2
                                }) }}
                            </p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-4 text-center">
                            <p class="text-sm text-gray-600 mb-1">Modalidad</p>
                            <p class="font-bold text-blue-800 text-lg">
                                {{ modalidad_actual }}
                            </p>
                        </div>
                    </div>
                    <!-- Tabs -->
                    <div class="flex justify-center gap-2 flex-wrap mt-6">
                        <button v-for="tipo in ['Regular', 'Sabatino', 'Corto']" :key="tipo"
                            v-if="tipos_disponibles[tipo]" @click="seleccionarTipoHorario(tipo)"
                            class="px-3 py-1.5 rounded-full text-sm font-semibold transition" :class="{
                        'bg-blue-600 text-white': horario_tipo === tipo, 
                        'bg-gray-100 text-gray-700': horario_tipo !== tipo
                    }">
                            {{ tipo }}
                        </button>
                    </div>
                    <!-- Tabla de horarios -->
                    <div class="relative z-0">
                        <div class="overflow-x-auto shadow rounded-xl">
                            <table class="w-full border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                                <thead class="bg-blue-600 text-white text-sm">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Fechas</th>
                                        <th class="px-4 py-3 text-left">Duración</th>
                                        <th class="px-4 py-3 text-left">Modalidad</th>
                                        <th class="px-4 py-3 text-left">Horario</th>
                                        <th class="px-4 py-3 text-center">Acción</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 text-sm">
                                    <!-- Loading state -->
                                    <tr v-if="cargando_horarios">
                                        <td colspan="5" class="px-4 py-12 text-center bg-gray-50">
                                            <div
                                                class="flex flex-col items-center justify-center space-y-3 animate-pulse">
                                                <!-- Spinner con Tailwind -->
                                                <div
                                                    class="w-10 h-10 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin">
                                                </div>
                                                <div class="text-center">
                                                    <p class="text-gray-600 font-medium">Cargando horarios {{
                                                        horario_tipo }}</p>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Data -->
                                    <template v-if="!cargando_horarios">
                                        <tr v-for="(horario, index) in horarios_filtrados" :key="'horario-'+horario.ID"
                                            class="hover:bg-blue-50 transition-all duration-500 animate-in fade-in-0 slide-in-from-bottom-5">
                                            <td class="px-4 py-3 text-gray-800">
                                                <ul class="list-disc list-inside">
                                                    <li v-for="fecha in generar_fechas_etiqueta(horario.FECHA_INICIO, horario.FECHA_FIN, horario_tipo)"
                                                        :key="fecha">
                                                        {{ fecha }}
                                                    </li>
                                                </ul>
                                            </td>
                                            <td class="px-4 py-3 text-gray-800">{{ curso_detalles?.DURACION_HORAS ||
                                                '---' }} horas total</td>
                                            <td class="px-4 py-3 text-gray-800">{{ horario.MODALIDAD }}</td>
                                            <td class="px-4 py-3 text-gray-800">{{ horario.H_CURSO }}</td>
                                            <td class="px-4 py-3 text-center">
                                                <button @click.prevent="mostrar_modal(horario)"
                                                    class="px-4 py-1.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 shadow transition-all duration-200">
                                                    Apartar lugar
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <div v-if="!cargando_horarios && (!horarios_filtrados || !horarios_filtrados.length)"
                            class="text-center text-gray-500 text-sm py-8 fade-in">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-gray-500">No hay horarios {{ horario_tipo }} disponibles</p>
                            </div>
                        </div>
                    </div>
                    <!-- Modalidades adicionales -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 rounded-xl mt-8 mb-8">
                        <div class="relative z-10 bg-white rounded-2xl shadow-md p-6">
                            <h4 class="text-blue-900 font-bold mb-3">Modalidad empresarial</h4>
                            <ul class="text-gray-700 text-sm space-y-1 list-disc list-inside">
                                <li class="block">Registro grupal para múltiples participantes</li>
                                <li class="block">Facturación empresarial</li>
                                <li class="block">Descuentos por volumen</li>
                                <li class="block">Certificados individuales</li>
                            </ul>
                        </div>
                        <div class="relative z-10 bg-white rounded-2xl shadow-md p-6">
                            <h4 class="text-blue-900 font-bold mb-3">Modalidad individual</h4>
                            <ul class="text-gray-700 text-sm space-y-1 list-disc list-inside">
                                <li class="block">Registro personal directo</li>
                                <li class="block">Proceso simplificado</li>
                                <li class="block">Horarios flexibles</li>
                                <li class="block">Certificación personal</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Informativo: ¿Cómo deseas apartar tu lugar? -->
    <div v-if="modal_info_visible" v-cloak
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative overflow-hidden">
            <!-- Header con gradiente azul -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 relative">
                <button @click="cerrar_modal_info"
                    class="absolute top-4 right-4 text-white hover:text-gray-200 text-2xl w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/20 transition">
                    ×
                </button>
                <h2 class="text-white text-xl font-bold mb-1">¿Cómo deseas apartar tu lugar?</h2>
                <p class="text-blue-100 text-sm">{{ curso_detalles?.NOMBRE_CURSO || '' }}</p>
                <p class="text-blue-100 text-xs mt-1">
                    Fecha: {{ horario_seleccionado ? formatearFechasSimple(horario_seleccionado.FECHA_INICIO,
                    horario_seleccionado.FECHA_FIN, horario_tipo) : '' }}
                </p>
            </div>

            <!-- Contenido -->
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-6">Selecciona la opción que mejor se adapte a tus necesidades:</p>

                <!-- Opción 1: Realizando el pago -->
                <div @click="seleccionar_opcion_pago"
                    class="bg-gradient-to-br from-orange-50 to-orange-100 border-2 border-orange-200 rounded-xl p-5 mb-4 cursor-pointer hover:shadow-lg hover:border-orange-300 transition-all duration-200 group">
                    <div class="flex items-start gap-4">
                        <div class="bg-orange-500 rounded-lg p-3 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-gray-900 font-bold text-base mb-2">Realizando el pago</h3>
                            <p class="text-gray-700 text-sm mb-2">Solicitar cotización formal</p>
                            <ul class="space-y-1">
                                <li class="text-gray-600 text-xs flex items-start gap-2">
                                    <span class="text-orange-500 mt-0.5">•</span>
                                    <span>Recibe una cotización detallada</span>
                                </li>
                                <li class="text-gray-600 text-xs flex items-start gap-2">
                                    <span class="text-orange-500 mt-0.5">•</span>
                                    <span>Ideal para empresas y grupos</span>
                                </li>
                                <li class="text-gray-600 text-xs flex items-start gap-2">
                                    <span class="text-orange-500 mt-0.5">•</span>
                                    <span>Opciones de pago anticipado</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Opción 2: Solicitando inscripción -->
                <div @click="seleccionar_opcion_inscripcion"
                    class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-xl p-5 cursor-pointer hover:shadow-lg hover:border-blue-300 transition-all duration-200 group">
                    <div class="flex items-start gap-4">
                        <div class="bg-blue-600 rounded-lg p-3 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-gray-900 font-bold text-base mb-2">Solicitando inscripción</h3>
                            <p class="text-gray-700 text-sm mb-2">Llenando mis datos</p>
                            <ul class="space-y-1">
                                <li class="text-gray-600 text-xs flex items-start gap-2">
                                    <span class="text-blue-500 mt-0.5">•</span>
                                    <span>Registro rápido y directo</span>
                                </li>
                                <li class="text-gray-600 text-xs flex items-start gap-2">
                                    <span class="text-blue-500 mt-0.5">•</span>
                                    <span>Individual o empresarial</span>
                                </li>
                                <li class="text-gray-600 text-xs flex items-start gap-2">
                                    <span class="text-blue-500 mt-0.5">•</span>
                                    <span>Confirmación inmediata</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Botón cancelar -->
                <button @click="cerrar_modal_info"
                    class="w-full mt-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 text-sm transition">
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Formulario de Cotización -->
    <div v-if="modal_formulario" v-cloak
        class="fixed inset-0 z-[10000] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 relative max-h-[90vh] overflow-y-auto">
            <!-- Botón cerrar -->
            <div class="sticky top-0 z-10 flex justify-end mb-2 -mt-2 -mr-2">
                <button @click="cerrar_modal_formulario"
                    class="text-gray-600 hover:text-gray-800 text-2xl bg-white rounded-full w-8 h-8 flex items-center justify-center shadow-md">&times;</button>
            </div>


            <!-- Solicitar Cotización -->
            <div>
                <h2 class="text-xl font-bold text-center mb-6">Solicitud de cotización: {{ form.nombre_curso }}</h2>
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
                    <input 
                        type="tel" 
                        v-model="form.telefono" 
                        @input="soloNumeros"
                        maxlength="10"
                        placeholder="Teléfono (10 dígitos)"
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"
                        required
                    >
                </div>

                <!-- Empresa -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-building"></i> Empresa
                    </label>
                    <input type="text" v-model="form.empresa" placeholder="Ingresa nombre de la empresa (opcional)"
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
                            class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"
                            required>
                    </div>
                    <!-- Fecha del curso -->
                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fa-solid fa-calendar-days"></i> Fecha del curso
                        </label>
                        <select v-model="form.id_fecha"
                            class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"
                            required>
                            <template v-if="fechas_disponibles.length > 0">
                                <option value="">Seleccione fecha</option>
                                <option v-for="(f, index) in fechas_disponibles" :key="index" :value="f.id">
                                    {{ formatFechaRango(f.inicio, f.fin) }}
                                </option>
                            </template>
                            <template v-else>
                                <option disabled selected value="">⚠️ —Fechas no disponibles—</option>
                            </template>
                        </select>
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

    <!-- Modal de Registro al Curso -->
    <div v-if="modal_visible" v-cloak
        class="fixed inset-0 z-[9999] flex items-start justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm overflow-y-auto pt-8">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl p-6 relative min-h-[80vh] my-auto">
            <!-- Botón cerrar -->
            <div class="sticky top-0 z-10 flex justify-end mb-2 -mt-2 -mr-2">
                <button @click="modal_cancelar"
                    class="text-gray-600 hover:text-gray-800 text-2xl bg-white rounded-full w-8 h-8 flex items-center justify-center shadow-md">&times;</button>
            </div>
            <!-- Header -->
            <div class="mb-4">
                <h2 class="text-2xl font-bold text-gray-900">Registro al curso</h2>
                <p class="text-gray-600 text-sm mt-1">{{ curso_detalles ? curso_detalles.NOMBRE_CURSO : ''
                    }}</p>
            </div>
            <!-- Info del curso en fila -->
            <div class="bg-blue-50 rounded-xl p-4 mb-4">
                <div class="grid grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-gray-600 mb-1 font-semibold">Horario</p>
                        <p class="text-gray-900">{{ horario_seleccionado ? horario_seleccionado.MODALIDAD : '---' }} de
                            {{ horario_seleccionado ? horario_seleccionado.H_CURSO : '---' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 mb-1 font-semibold">Fechas</p>
                        <p class="text-gray-900">
                            {{ horario_seleccionado ? formatearFechasSimple(horario_seleccionado.FECHA_INICIO,
                            horario_seleccionado.FECHA_FIN, horario_tipo) : '---' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-600 mb-1 font-semibold">Duración</p>
                        <p class="text-gray-900">{{ curso_detalles ? curso_detalles.DURACION_HORAS : '---' }} horas
                            total</p>
                    </div>
                </div>
            </div>
            <!-- Info destacada: Costo, Horas, Modalidad -->
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <p class="text-3xl font-bold text-blue-600">
                        ${{ curso_detalles ? Number(curso_detalles.COSTO).toLocaleString("es-MX") : '---'
                        }}
                    </p>
                    <p class="text-gray-600 text-sm mt-2">Costo</p>
                </div>
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <p class="text-3xl font-bold text-blue-600">{{ curso_detalles ?
                        curso_detalles.DURACION_HORAS : '---'
                        }}</p>
                    <p class="text-gray-600 text-sm mt-2">Horas</p>
                </div>
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <p class="text-3xl font-bold text-blue-600">{{ horario_seleccionado ?
                        horario_seleccionado.MODALIDAD :
                        '---' }}</p>
                    <p class="text-gray-600 text-sm mt-2">Modalidad</p>
                </div>
            </div>
            <!-- Pestañas -->
            <div class="flex gap-2 mb-6">
                <button @click="tipo_registro = 'empresa'"
                    class="flex-1 py-3 text-sm font-semibold rounded-lg transition"
                    v-bind:class="{ 'bg-blue-600 text-white': tipo_registro === 'empresa', 'bg-gray-100 text-gray-700': tipo_registro !== 'empresa' }">
                    Empresa
                </button>
                <button @click="tipo_registro = 'individual'"
                    class="flex-1 py-3 text-sm font-semibold rounded-lg transition"
                    v-bind:class="{ 'bg-blue-600 text-white': tipo_registro === 'individual', 'bg-gray-100 text-gray-700': tipo_registro !== 'individual' }">
                    Individual
                </button>
            </div>
            <!-- Formulario Individual -->
            <div v-if="tipo_registro === 'individual'" class="space-y-6">
                <!-- Información Personal -->
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Información personal</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre completo <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_individual.nombre_completo" type="text"
                                placeholder="Ingresa tu nombre completo"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Correo electrónico <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_individual.correo" type="email" placeholder="tu@correo.com"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Teléfono <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_individual.telefono" @input="onTelefonoInput($event, 'individual')"
                                type="tel" placeholder="(555) 123-45-67"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            <p class="text-xs text-gray-500 mt-1">Formato: 10 dígitos (ej: 5512345678)</p>
                        </div>
                        <!-- <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Curso seleccionado <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form_individual.curso_id"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                                <option value="">Selecciona un curso</option>
                                <option v-bind:value="curso_detalles ? curso_detalles.ID_CURSO : ''" selected>
                                    {{ curso_detalles ? curso_detalles.NOMBRE_CURSO : '' }}
                                </option>
                            </select>
                        </div> -->
                    </div>
                </div>
                <!-- Información Profesional -->
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Información profesional</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Organización/empresa <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_individual.organizacion" type="text"
                                placeholder="Nombre de tu empresa u organización"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                    </div>
                </div>
                <!-- Información de Pago y Requisitos
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Información de pago y requisitos</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Comprobante de pago
                            </label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center bg-gray-50">
                                <input type="file" ref="archivo_pago_individual"
                                    @change="seleccionar_archivo_individual" accept=".pdf,.jpg,.jpeg,.png"
                                    class="hidden">
                                <button type="button" @click="$refs.archivo_pago_individual.click()"
                                    class="px-5 py-2.5 bg-blue-100 text-blue-600 rounded-lg text-sm font-semibold hover:bg-blue-200 transition">
                                    Seleccionar archivo
                                </button>
                                <p class="text-xs text-gray-500 mt-3">
                                    {{ archivo_individual_nombre || 'Sin archivos seleccionados' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">Formatos permitidos: PDF, JPG, PNG
                                    (máx. 5MB)</p>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
            <!-- Formulario Empresa -->
            <div v-else class="space-y-6">
                <!-- Información de la Empresa -->
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Información de la empresa</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre de la empresa <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_empresa.nombre_empresa" type="text"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                        <!-- <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Número de participantes <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_empresa.num_participantes" type="number"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                RFC <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_empresa.rfc" type="text"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Dirección de facturación <span class="text-red-500">*</span>
                            </label>
                            <textarea v-model="form_empresa.direccion_facturacion" rows="3"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"></textarea>
                        </div> -->
                    </div>
                </div>
                <!-- Contacto Principal (Lead) -->
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                    <div class="mb-3">
                        <h4 class="text-sm font-bold text-blue-800 mb-1">Contacto principal (Lead)</h4>
                        <p class="text-xs text-blue-600">Persona encargada para la cotización y seguimiento del grupo
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre completo <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_empresa.contacto_principal.nombre" type="text"
                                placeholder="Nombre del contacto principal"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Correo electrónico <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_empresa.contacto_principal.correo" type="email"
                                placeholder="lead@empresa.com"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Teléfono <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_empresa.contacto_principal.telefono"
                                @input="onTelefonoInputContacto($event)" type="tel" placeholder="(555) 123-45-67"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            <p class="text-xs text-gray-500 mt-1">Formato: 10 dígitos (ej: 5512345678)</p>
                        </div>
                        <div class="flex items-center pt-2">
                            <input type="checkbox" v-model="form_empresa.contacto_principal.participara"
                                id="contacto_participa"
                                :disabled="!form_empresa.participantes || form_empresa.participantes.length === 0"
                                class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <label for="contacto_participa" class="ml-2 text-sm text-gray-700"
                                :class="{ 'text-gray-400': !form_empresa.participantes || form_empresa.participantes.length === 0 }">
                                <span v-if="!form_empresa.participantes || form_empresa.participantes.length === 0">
                                    El contacto principal participará en el curso (obligatorio cuando no hay otros
                                    participantes)
                                </span>
                                <span v-else>
                                    El contacto principal también participará en el curso
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
                <!-- Datos de Contacto 
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Datos de contacto</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Correo electrónico <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_empresa.correo" type="email"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Teléfono <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form_empresa.telefono" type="tel"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                    </div>
                </div> -->
                <!-- Lista de Participantes-->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-gray-900">
                                Participantes
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                <template v-if="!form_empresa.participantes || form_empresa.participantes.length === 0">
                                    <span class="text-blue-600 font-medium">
                                        El contacto principal participará en el curso.
                                    </span>
                                    <span class="text-gray-500"> Agrega participantes adicionales si es
                                        necesario.</span>
                                </template>
                                <template v-else>
                                    <span v-if="form_empresa.contacto_principal.participara">
                                        El contacto principal está marcado como participante.
                                    </span>
                                    <span v-else class="text-amber-600 font-medium">
                                        El contacto principal no participará. Asegúrate de que haya suficientes
                                        participantes adicionales.
                                    </span>
                                </template>
                            </p>
                        </div>
                    </div>
                    <div v-if="!form_empresa.contacto_principal.participara && (!form_empresa.participantes || form_empresa.participantes.length === 0)"
                        class="bg-amber-50 border border-amber-200 rounded-lg p-4 text-center">
                        <svg class="w-6 h-6 text-amber-500 mx-auto mb-2" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        <p class="text-sm text-amber-700">
                            El contacto principal debe participar cuando no hay otros participantes
                        </p>
                    </div>
                    <div class="space-y-3">
                        <div v-for="(participante, index) in form_empresa.participantes" v-bind:key="index"
                            class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded">
                                    Participante adicional {{ index + 1 }}
                                </span>
                                <button type="button" @click="eliminar_participante(index)"
                                    class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    Eliminar
                                </button>
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">
                                        Nombre completo <span class="text-red-500">*</span>
                                    </label>
                                    <input v-model="participante.nombre" type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">
                                        Correo electrónico <span class="text-red-500">*</span>
                                    </label>
                                    <input v-model="participante.correo" type="email" placeholder="tu@correo.com"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">
                                        Teléfono <span class="text-red-500">*</span>
                                    </label>
                                    <input v-model="participante.telefono"
                                        @input="onTelefonoInput($event, 'empresa', index)" type="tel"
                                        placeholder="(555) 123-45-67"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                </div>
                            </div>
                        </div>
                        <button type="button" @click="agregar_participante"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition shadow">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Agregar participante
                        </button>
                    </div>
                </div>
            </div>
            <!-- Botones finales -->
            <div class="flex gap-4 mt-8">
                <button type="button" @click="modal_cancelar"
                    class="w-1/2 py-3 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 text-sm transition">
                    Cancelar
                </button>
                <button type="button" @click="guardarInscripcion" :disabled="loading_submit"
                    class="w-1/2 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 text-sm transition shadow disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <svg v-if="loading_submit" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 2v4m0 12v4m8-10h-4M6 12H2m15.364-7.364l-2.828 2.828M7.464 17.536l-2.828 2.828m12.728 0l-2.828-2.828M7.464 6.464L4.636 3.636" />
                    </svg>
                    <span v-if="loading_submit">Procesando...</span>
                    <span v-else>
                        <span v-if="tipo_registro === 'empresa'">
                            {{
                            (!form_empresa.participantes || form_empresa.participantes.length === 0) ?
                            'Registrar contacto principal' :
                            'Registrar empresa y participantes'
                            }}
                        </span>
                        <span v-else>Registrarme al curso</span>
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const userData = <?php echo $userJson; ?>;
</script>
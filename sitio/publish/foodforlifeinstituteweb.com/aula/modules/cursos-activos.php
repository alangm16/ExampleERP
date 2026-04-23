<?php
require "../../../functions/apiserver.php";
require "validar_sesion.php";

$token = "8878cbce19174eec416685e1fbb147cb";

if (!isset($global_token)) {
    $global_token = $token;
}
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
$(document).ready(function() {
    var sessionData = <?php echo json_encode($_SESSION); ?>;
    window.sessionData = sessionData;
    console.log('SessionData cargado:', sessionData);
});
</script>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;1,700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<div id="vue-cursosactivos" class="activo-container" v-cloak>
  <div class="activo-course-header">
    <div class="btn-back-clase">
      <button @click="go_back()" class="btn-back-icon" title="Regresar">
        <i class="icon-circle-arrow-left"></i>
      </button>
    </div>
    <div class="activo-course-tag">
      {{ info_curso.CATEGORIA || 'Taller' }}
    </div>

    <h1 class="activo-course-title">
      {{ info_curso.NOMBRE }}
    </h1>

    <p class="activo-course-description">
      {{ info_curso.DESCRIPCION }}
    </p>

    <div class="activo-course-meta">
      <span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M8 2v4"></path>
          <path d="M16 2v4"></path>
          <rect width="18" height="18" x="3" y="4" rx="2"></rect>
          <path d="M3 10h18"></path>
        </svg>
        {{ info_curso.FECHA_RANGO_FORMAT }}
      </span>
    </div>

    <!-- Botón de certificado -->
    <button
      v-if="certificado_disponible"
      class="activo-certificate-btn"
      @click="renderDiploma"
      :disabled="!certificado_disponible"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="20"
        height="20"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        class="lucide lucide-award-icon lucide-award"
      >
        <path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/>
        <circle cx="12" cy="8" r="6"/>
      </svg>
      {{ esMobile ? 'Certificado' : 'Descargar certificado' }}
    </button>
  </div>

  <!-- Navegación de pestañas -->
  <div class="activo-tabs-container">
    <div class="activo-tabs-nav">
      <!-- Tab: Listado de clases -->
      <button
        class="activo-tab-btn"
        :class="{ active: activeCard === 0 }"
        @click="activeCard = 0"
      >
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5"></path>
          <rect x="2" y="6" width="14" height="12" rx="2"></rect>
        </svg>
        {{ esMobile ? 'Clases' : 'Listado de clases' }}
      </button>

      <!-- Tab: Documentos -->
      <button
        class="activo-tab-btn"
        :class="{ active: activeCard === 1 }"
        @click="activeCard = 1"
      >
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Documentos
      </button>

      <!-- Tab: Fechas importantes -->
      <button
        class="activo-tab-btn"
        :class="{ active: activeCard === 2 }"
        @click="activeCard = 2"
      >
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M8 2v4"></path>
          <path d="M16 2v4"></path>
          <rect width="18" height="18" x="3" y="4" rx="2"></rect>
          <path d="M3 10h18"></path>
        </svg>
        {{ esMobile ? 'Fechas' : 'Fechas importantes' }}
      </button>

      <!-- Tab: Quizzes -->
      <button
        class="activo-tab-btn"
        :class="{ active: activeCard === 3 }"
        @click="activeCard = 3"
      >
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-question-mark-icon lucide-circle-question-mark"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
        Quizzes
      </button>
    </div>
  </div>

  <!-- Contenido principal -->
  <div class="activo-main-content">
    <!-- Sección de clases -->
    <div class="activo-classes-section">

      <!-- TAB 0: Listado de clases -->
      <div v-show="activeCard === 0">
        <div class="activo-section-header">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5" />
            <rect x="2" y="6" width="14" height="12" rx="2" />
          </svg>
          <h2 class="activo-section-title">Clases del contenido</h2>
        </div>

        <p class="activo-section-subtitle">Progreso y contenido de cada sesión</p>

        <!-- Lista de clases -->
        <div v-if="clases.length > 0" class="activo-classes-list">
          <a
            v-for="(clase, idx) in clases"
            :key="clase.ID || clase.ID_CLASE"
            :href="'clases-activas?id_clase=' + (clase.ID || clase.ID_CLASE) + '&id_fecha=' + id_fecha + '&titulo_clase=' + encodeURIComponent(clase.TITULO) + '&curso=' + encodeURIComponent(info_curso.NOMBRE)"
            class="activo-class-card"
            @click.stop
          >
            <!-- Estado de la clase -->
            <div
              class="activo-class-status"
              :class="(clase.CANT_ENTREGAS || 0) === (clase.CANT_TAREAS || 0) && clase.CANT_TAREAS > 0 ? 'completado' : 'disponible'"
            >
              {{ (clase.CANT_ENTREGAS || 0) === (clase.CANT_TAREAS || 0) && clase.CANT_TAREAS > 0 ? 'Completado' : 'Disponible' }}
            </div>

            <div class="activo-class-header">
              <!-- Imagen de la clase -->
              <div class="activo-class-thumbnail">
                <img
                  v-if="info_curso.IMAGEN"
                  :src="'<?php echo $global_public_repo ?>' + '/' + info_curso.IMAGEN"
                  alt="Imagen de clase"
                >

                <div class="activo-play-btn">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="30"
                    height="30"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="white"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <polygon points="6 3 20 12 6 21 6 3" />
                  </svg>
                </div>

                <div
                  class="activo-class-status-inside"
                  :class="clase.ESTADO ? clase.ESTADO.toLowerCase() : 'available'"
                >
                  {{ clase.ESTADO || 'Disponible' }}
                </div>
              </div>

              <!-- Información de la clase -->
              <div class="activo-class-info">
                <h3>{{ clase.TITULO }}</h3>

                <div v-if="clase.ENLACE" class="activo-class-link" @click.stop="abrir_enlace_clase(clase.ENLACE)">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="activo-platform-icon">
                    <path d="M15 3h6v6"></path>
                    <path d="M10 14 21 3"></path>
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                  </svg>
                  <span class="activo-link-text">Enlace de la clase</span>
                </div>

                <div class="activo-class-date">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="14"
                    height="14"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M12 6v6l4 2" />
                    <circle cx="12" cy="12" r="10" />
                  </svg>
                  Fecha: {{ clase.FECHA_FORMAT }}
                </div>

                <!-- Progreso de entregas -->
                <div class="activo-class-progress" v-if="clase.CANT_TAREAS > 0">
                  <div class="activo-progress-label-row">
                    <span>Entregas</span>
                    <span class="activo-entregas-count">
                      {{ clase.CANT_ENTREGAS || 0 }}/{{ clase.CANT_TAREAS || 0 }}
                    </span>
                  </div>
                  <div class="activo-progress-bar">
                    <div
                      class="activo-progress-fill"
                      :style="{ width: ((clase.CANT_ENTREGAS || 0) / (clase.CANT_TAREAS || 1) * 100) + '%' }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </a>
        </div>

        <!-- Mensaje cuando no hay clases -->
        <div v-else class="activo-no-content">
          <p>No hay clases disponibles para este curso.</p>
        </div>
      </div>

      <!-- TAB 1: Documentos -->
      <div v-show="activeCard === 1">
        <div class="activo-section-header">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="25"
            height="25"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            class="lucide lucide-file-text-icon"
          >
            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
            <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
            <path d="M10 9H8"/>
            <path d="M16 13H8"/>
            <path d="M16 17H8"/>
          </svg>
          <h2 class="activo-section-title">Documentos</h2>
        </div>

        <p class="activo-section-subtitle">Material de apoyo y recursos</p>

        <!-- Lista de documentos -->
        <div v-if="documentos_curso.length > 0">
          <div
            v-for="doc in documentos_curso"
            :key="doc.ID_DOCUMENTO || doc.id"
            class="activo-document-item"
          >
            <div class="activo-document-icon">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="lucide lucide-file-text-icon"
              >
                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                <path d="M10 9H8"/>
                <path d="M16 13H8"/>
                <path d="M16 17H8"/>
              </svg>
            </div>

            <div class="activo-document-info">
              <div class="activo-document-title">
                {{ doc.NOMBRE || doc.TITULO }}
              </div>

              <div class="activo-document-desc">
                {{ doc.DESCRIPCION || 'Sin descripción disponible' }}
              </div>

              <div class="activo-document-meta">
                PDF · {{ doc.PESO ? (doc.PESO / 1024 / 1024).toFixed(1) : '2.5' }} MB
              </div>
            </div>

            <div class="activo-document-buttons">
              <button
                @click="visualizar_documento(doc)"
                class="activo-doc-btn ver"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  class="lucide lucide-external-link-icon"
                >
                  <path d="M15 3h6v6"/>
                  <path d="M10 14 21 3"/>
                  <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                </svg>
                Ver
              </button>

              <a
                class="activo-doc-btn descargar"
                :href="global_reposerver + '/public/' + doc.DOCUMENTO_ADJUNTO"
                download
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  class="lucide lucide-download-icon"
                >
                  <path d="M12 15V3"/>
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                  <path d="m7 10 5 5 5-5"/>
                </svg>
                Descargar
              </a>
            </div>
          </div>
        </div>

        <!-- Mensaje cuando no hay documentos -->
        <div v-else class="activo-no-content">
          <p>No hay documentos disponibles para este curso.</p>
        </div>
      </div>

      <!-- TAB 2: Fechas importantes -->
      <div v-show="activeCard === 2">
        <div class="activo-section-header">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M8 2v4"></path>
            <path d="M16 2v4"></path>
            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
            <path d="M3 10h18"></path>
          </svg>
          <h2 class="activo-section-title">Fechas importantes</h2>
        </div>
        <p class="activo-section-subtitle">Eventos y fechas clave del curso</p>

        <!-- Lista de fechas importantes -->
        <div v-if="fechas_importantes.length > 0">

        <!-- Botón agregar al calendario (Fechas importantes) -->
           <button
            class="activo-quick-btn"  style="margin-bottom:.8rem"
            @click="descargar_calendario_fechas_importantes()"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="16" height="16" viewBox="0 0 24 24"
              fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-calendar-arrow-down-icon lucide-calendar-arrow-down"
            >
              <path d="m14 18 4 4 4-4"/>
              <path d="M16 2v4"/>
              <path d="M18 14v8"/>
              <path d="M21 11.354V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7.343"/>
              <path d="M3 10h18"/>
              <path d="M8 2v4"/>
            </svg>
            Agregar al calendario
          </button>

          <div
            v-for="fecha in fechas_importantes"
            :key="fecha.ID_FECHA || fecha.id"
            class="activo-date-item"
            :class="{ 'urgente': fecha.RELEVANCIA === 'Urgente' }"
          >
            <div class="activo-date-icon">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M8 2v4"/>
                <path d="M16 2v4"/>
                <rect width="16" height="16" x="3" y="4" rx="2"/>
                <path d="M3 10h18"/>
              </svg>
            </div>

            <div class="activo-date-content">
              <div class="activo-date-title" style="color:#758374">
                {{ fecha.FECHA_FORMATEADA || fecha.FECHA }}
              </div>

              <div class="activo-date-description">
                {{ fecha.DESCRIPCION || fecha.TITULO }}
              </div>
            </div>
          </div>
        </div>

        <!-- Mensaje cuando no hay fechas -->
        <div v-else class="activo-no-content">
          <p>No hay fechas importantes para este curso.</p>
        </div>
      </div>

      <!-- TAB 3: Quizzes -->
      <div v-show="activeCard === 3">
        <div class="activo-section-header">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-question-mark-icon lucide-circle-question-mark"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
          <h2 class="activo-section-title">Quizzes</h2>
        </div>

        <p class="activo-section-subtitle">Evaluaciones y quizzes relacionados con el contenido</p>

        <!-- Lista de quizzes -->
        <div v-if="quizzes_curso.length > 0">
          <div
            v-for="quiz in quizzes_curso"
            :key="quiz.ID_QUIZZ"
            class="quiz-card"
            @click="redirigir_quiz(quiz)"
          >
            <div class="quiz-card-content" :class="quiz.ENTREGADO ? 'quiz-card-completed' : 'quiz-card-pending'">
              <div class="quiz-status-icon" :class="quiz.ENTREGADO ? 'quiz-icon-completed' : 'quiz-icon-pending'">
                <i :class="quiz.ENTREGADO ? 'icon-circle-check-big' : 'icon-circle-question-mark'"></i>
              </div>
              
              <div class="quiz-info">
                <h3 class="quiz-title">{{ quiz.NOMBRE_QUIZ }}</h3>
                <p class="quiz-description">{{ quiz.DESCRIPCION || 'Sin descripción' }}</p>
                
                <div class="quiz-linked-content" v-if="quiz.CLASES && quiz.CLASES.length > 0">
                  <div class="quiz-linked-header">
                    <i class="icon-book-open"></i>
                    <span class="quiz-linked-label">Vinculado a:</span>
                  </div>
                  <div class="quiz-linked-tags">
                    <span 
                      v-for="clase in quiz.CLASES" 
                      :key="clase.ID_CLASE"
                      class="quiz-linked-tag"
                    >
                      {{ clase.CLASE_TITULO }}
                    </span>
                  </div>
                </div>
              </div>

              <div class="quiz-actions-detalles">
                <div v-if="quiz.ENTREGADO" class="quiz-status quiz-status-completed">
                  Completado
                </div>
                <div v-else class="quiz-status quiz-status-pending">
                  Pendiente
                </div>
                
                <button class="quiz-button" :class="quiz.ENTREGADO ? 'quiz-button-view' : 'quiz-button-start'">
                  <i :class="quiz.ENTREGADO ? 'icon-external-link' : 'icon-play'"></i>
                  {{ quiz.ENTREGADO ? 'Ver resultados' : 'Iniciar quiz' }}
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Mensaje cuando no hay quizzes -->
        <div v-else class="no-quizzes-message">
          <p>¡No hay quizzes disponibles para este curso!</p>
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="activo-sidebar">
      <!-- Imagen flotante del curso -->
      <div class="activo-sidebar-image-floating" v-if="info_curso.IMAGEN" v-show="!esMobile">
            <img
              v-if="info_curso.IMAGEN"
              :src="'<?php echo $global_public_repo ?>' + '/' + info_curso.IMAGEN"
              alt="Imagen de clase"
              >
      </div>

      <!-- Card de acceso rápido -->
      <div class="activo-sidebar-card">
        <h3 class="activo-sidebar-title">Acceso rápido</h3>

        <div class="activo-quick-access">
          <!-- Botón Zoom -->
          <button
            class="activo-quick-btn"
            @click="abrir_pestaña(0)"
            :disabled="!link_zoom"
          >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5"></path>
              <rect x="2" y="6" width="14" height="12" rx="2"></rect>
            </svg>
            Zoom
          </button>

          <!-- Botón Manual -->
          <button
            class="activo-quick-btn"
            @click="abrir_pestaña(1)"
            :disabled="!manual_pdf"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="16"
              height="16"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              class="lucide lucide-book-open-icon lucide-book-open"
            >
              <path d="M12 7v14"/>
              <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
            </svg>
            Manual
          </button>

          <!-- Botón Presentación -->
          <button
            class="activo-quick-btn"
            @click="abrir_pestaña(3)"
            :disabled="!presentacion_pdf"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="16"
              height="16"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              class="lucide lucide-file-text-icon lucide-file-text"
            >
              <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
              <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
              <path d="M10 9H8"/>
              <path d="M16 13H8"/>
              <path d="M16 17H8"/>
            </svg>
            Presentación
          </button>

          <!-- Botón WhatsApp -->
          <button
            class="activo-quick-btn"
            @click="abrir_pestaña(2)"
            :disabled="!link_whatsapp"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="16"
              height="16"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              class="lucide lucide-message-circle-icon lucide-message-circle"
            >
              <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
            </svg>
            WhatsApp
          </button>

          <!-- Botón agregar al calendario -->
           <button
            class="activo-quick-btn"
            @click="descargar_calendario()"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="16" height="16" viewBox="0 0 24 24"
              fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-calendar-arrow-down-icon lucide-calendar-arrow-down"
            >
              <path d="m14 18 4 4 4-4"/>
              <path d="M16 2v4"/>
              <path d="M18 14v8"/>
              <path d="M21 11.354V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7.343"/>
              <path d="M3 10h18"/>
              <path d="M8 2v4"/>
            </svg>
            Descargar calendario
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- APLICACIÓN VUE.JS -->
<script src="cursos-activos.js"></script>
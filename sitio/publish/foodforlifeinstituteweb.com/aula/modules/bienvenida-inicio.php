<?php
require "../../../functions/apiserver.php";
require "validar_sesion.php";

//var_dump($_SESSION);
$token = "8878cbce19174eec416685e1fbb147cb";
if (isset($_REQUEST["email"])) {
  $email = $_REQUEST["email"];
  $mensaje_error = "";

  $_SESSION["token"] = $token;
  $opts = [
    "http" => [
      "method" => "GET",
      "header" =>
        "token: " . $_SESSION["token"] . " \r\n"
    ]
  ];
  //var_dump($opts);
  $context = stream_context_create($opts);
  $response = file_get_contents($global_apiserver . '/public/usuarios/get/usuario/?email=' . $email, false, $context);
  // var_dump($response);
  $usuario = json_decode($response);
  //var_dump($usuario);
  if ($usuario != null) {
    if ($usuario->response == "success") {
      $nombre = $usuario->data->NOMBRE;
      $apellidos = isset($usuario->data->APELLIDOS) ? $usuario->data->APELLIDOS : '';
      $nombreCompleto = $nombre . " " . $apellidos;
      $id = $usuario->data->ID;
      $email = $usuario->data->EMAIL;
    } else {
      $mensaje_error = $usuario->message;
      //  var_dump($mensaje_error);
    }
  } else {
    $mensaje_error = "Acceso incorrecto, error no controlado";
  }

  //pestaña inicial, en caso de no recibir parámetro "seccion"
  $tabs = ["talleres" => true, "calendario" => false]; //"nueva_seccion" => false
  //selecciona otra pestaña al cargar la vista
  if (isset($_REQUEST["seccion"]) && !empty($_REQUEST["seccion"])) {

    $tabs["talleres"] = false;
    $tab_selec = $_REQUEST["seccion"];
    if ($tab_selec == "calendario")
      $tabs["calendario"] = true;
    //else if ($tab_selec == "nueva_seccion") $tabs["nueva_seccion"] => true;
  }
}
?>
<script src="../../functions/sweetalert2.all.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
<link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-bold-rounded/css/uicons-bold-rounded.css'>
<link rel="stylesheet" type="text/css" href="./assets/fullCalendar/main.min.css">
<link rel="stylesheet" type="text/css" href="../assets/css/ffl3.css">
<script src="./assets/fullCalendar/main.min.js"></script>
<script src="./assets/fullCalendar/locales-all.min.js"></script>
<script type="text/javascript">
  <?php
  echo "var global_apiserver = '" . $global_apiserver . "'; ";
  echo "var global_public_repo = '" . $global_public_repo . "'; ";
  echo "var id_usuario = '" . $id . "'; ";
  echo "var email = '" . $email . "'; ";
  ?>
</script>


<div id="vue-content">
  <section class="edutim-course-single edutim-course-content">
    <div class="container-fluid p-0">
      <div class="row g-0 tab-content justify-content-center">

        <!-- Sección Talleres -->
        <div class="tab-pane fade p-0 <?= $tabs["talleres"] ? "show active" : "" ?>" id="talleres" role="tabpanel" aria-labelledby="nav-home-tab">
          <div class="row div_ct">
            <div class="container-fluid position-relative d-flex flex-column flex-md-row">

              <div class="tareas col-lg-3 flex-column d-none d-lg-flex" id="tareas" role="tabpanel" aria-labelledby="nav-home-tab">

                <!-- Tarjeta de créditos -->
                <div class="card-creditos" v-if="creditos != null">
                  <div v-if="creditos < 30">
                    <div class="food-coach-container-precise">
                      <i class="fi fi-rs-badge icon-aligned"></i>
                      <div class="text-content-aligned">
                        <h6 class="food-coach-title-aligned">Food Coach</h6>
                        <h6 class="credit-counter-aligned">{{creditos}}/30</h6>
                      </div>
                    </div>
                    <div class="progress" id="progress_bar_certificacion" role="progressbar" aria-valuenow="30" aria-valuemin="0" :aria-valuetext="(creditos / 30 * 100).toFixed(0) + ' percent'" aria-valuemax="30">
                      <span class="progress-meter" :style="{ width: (creditos / 30 * 100) + '%' }"></span>
                    </div>
                    <p>{{30-creditos}} Créditos Restantes</p>
                  </div>
                  <div v-else>
                    <div class="certificacion-container">
                      <div class="certificacion-icon">
                        <i class="fi fi-rs-badge"></i>
                      </div>
                      <h4 class="certificacion-titulo">¡Listo para certificación!</h4>
                      <p class="certificacion-subtitulo">Food Coach</p>
                    </div>
                  </div>
                </div>

                <!-- Lista de tareas -->
                <div class="card-tarea">
                  <div class="tareas-header-desktop">
                    <span>
                      <i class="icon-clipboard-list"></i>
                      <h4>Tareas</h4>
                    </span>
                    <div class="tareas-navegacion">
                      <button class="btn-nav-tareas" @click="navegarTareas('arriba')" :disabled="!puedeNavegarArriba">
                        <i class="icon-chevron-up"></i>
                      </button>
                      <button class="btn-nav-tareas" @click="navegarTareas('abajo')" :disabled="!puedeNavegarAbajo">
                        <i class="icon-chevron-down"></i>
                      </button>
                    </div>
                  </div>

                  <div v-if="tareas_todas.length" class="slider-container-vertical">
                    <section class="tab-content edutim-course-content" id="nav-tareas" style="overflow: hidden;">
                      <div class="slider-vertical" ref="contenedorTareas">
                        <div class="tab-pane fade show active" id="tareas-todas" role="tabpanel" aria-labelledby="nav-home-tab">
                          <template v-if="tareasVisibles.length">
                            <div v-for="tarea in tareasVisibles" :key="tarea.ID" class="card-sin-sombra card-custom mb-2" @click="redirigir_tarea(tarea)" :class="tarea.ESTADO === 'Atrasado' ? 'tarea-atrasada' : 'tarea-pendiente'">
                              <div class="tarea-estado">
                                <div :class="tarea.ESTADO === 'Pendiente' ? 'tarea-estado-icon-pendiente' : 'tarea-estado-icon-atrasada'">
                                  <i class="icon-circle-alert"></i>
                                </div>
                                <div class="tarea-estado-detalle">
                                  <h4>{{ tarea.NOMBRE_TAREA }}</h4>
                                  <p>{{ tarea.NOMBRE_CURSO }}</p>
                                  <p v-if="tarea.TIPO_CURSO === 'Webinar' && tarea.FECHA_ENTREGA">
                                    {{ convertir_fecha_hora_texto(tarea.FECHA_ENTREGA) }}
                                  </p>
                                  <p v-else-if="tarea.TIPO_CURSO === 'Curso' && tarea.CLASE">
                                    {{ tarea.CLASE }}
                                  </p>
                                  <p v-else>
                                    Sin fecha de entrega
                                  </p>
                                </div>
                              </div>
                            </div>
                          </template>
                        </div>
                      </div>
                    </section>
                  </div>
                  <div v-else class="no-tareas-desktop">
                    <p>No tienes ninguna tarea pendiente</p>
                  </div>
                </div>
              </div>

              <!-- Contenido principal (dinámico)-->
              <div class="col-12 col-lg-9 main-content main-content-wrapper">
                <!-- Course Sidebar start -->
                <div class="course-container">
                  <div class="welcome-desktop">
                    <h4 class="widget-title">¡Bienvenida, <?php echo $nombreCompleto;?>!</h4>
                    <p>Tu centro de aprendizaje</p>
                  </div>

                  <!-- Filtro para todos los dispositivos -->
                  <div v-if="mostrarFiltro" class="filter-desktop">
                    <div class="d-flex justify-content-center align-items-center w-100 gap-4 encabezado-filtro">
                      <div class="mis-cursos-search">
                        <div class="courses-search">
                          <input v-model="busquedaCursos" type="text" placeholder="Buscar en mis cursos">
                          <button type="button" aria-label="Buscar">
                            <i class="icon-search"></i>
                          </button>
                        </div>
                      </div>
                      <div class="d-flex align-items-center flex-row gap-3 filtro-progreso">
                        <select v-model="filtroSeleccionado" class="select-filter-bootstrap">
                          <option value="todos">Todos los cursos</option>
                          <option v-for="categoria in categoriasDisponibles" :key="categoria.valor" :value="categoria.valor">{{ categoria.etiqueta }}</option>
                        </select>
                        
                        <!-- Botón de progreso para móvil - EN LA MISMA LÍNEA -->
                        <div class="d-lg-none">
                          <button class="btn btn-progreso-movil" data-toggle="modal" data-target="#modalProgreso">
                            <i class="icon-clipboard-list"></i>
                            Progreso
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row g-4" style="padding-top: 5px;">
                    <template v-if="cursosFiltrados && cursosFiltrados.length > 0">
                      <div v-for="(curso, index) in cursosFiltrados" class="col-12 col-md-6 col-lg-4 d-flex">
                        <a v-bind:href="getCursoUrl(curso)" class="text-decoration-none w-100">
                          <div class="course-card h-100 mis-cursos-card">
                            <!-- Imagen con relación de aspecto 16:9 -->
                            <div class="course-image-container">
                              <img v-bind:src="repo + '/' + curso.IMAGEN" class="course-image">
                              <div class="texto-encima curso-talleres" v-if="curso.CATEGORIA == 'Talleres'">
                                <div class="d-flex align-items-center gap-1">
                                  <i class="icon-calendar"></i>
                                  Drop In
                                </div>
                              </div>
                              <div class="texto-encima curso-diplomados" v-else-if="curso.CATEGORIA == 'Diplomados'">
                                <div class="d-flex align-items-center gap-1">
                                  <i class="icon-award"></i>
                                  Diplomado
                                </div>
                              </div>
                              <div class="texto-encima curso-congreso" v-else-if="curso.CATEGORIA == 'Congreso'">
                                <div class="d-flex align-items-center gap-1">
                                  <i class="icon-users"></i>
                                  Congreso
                                </div>
                              </div>
                              <div class="texto-encima curso-otros" v-else>
                                <div class="d-flex align-items-center gap-1">
                                  <i class="icon-book-open"></i>
                                  Curso
                                </div>
                              </div>
                            </div>

                            <!-- Contenido de la tarjeta -->
                            <div class="card-body d-flex flex-column">
                              <h5 class="card-title">{{curso.NOMBRE}}</h5>
                              <p class="card-text">{{curso.DESCRIPCION}}</p>
                              <div v-if="curso.FECHA_INICIO" class="mb-3 card-webinar-fecha">
                                <i class="icon-calendar"></i>
                                <p>{{ convertir_fecha_texto(curso.FECHA_INICIO) }}</p>
                              </div>
                              <div class="mt-auto">
                                <div v-if="curso.PROGRESO !== null && curso.PROGRESO !== undefined && curso.CATEGORIA === 'Curso'">
                                  <div class="d-flex justify-content-between mb-2 progress-info">
                                    <span>Progreso</span>
                                    <span>{{curso.PROGRESO}}%</span>
                                  </div>
                                  <div class="progress mb-3">
                                    <div class="progress-bar" role="progressbar" :style="{width: curso.PROGRESO+'%'}"></div>
                                  </div>
                                  <div class="d-flex justify-content-between align-items-center">
                                    <button class="continuar-btn btn-block text-white continuar-btn">
                                      <i class="icon-play"></i>
                                      Continuar
                                    </button>
                                    <i class="icon-chevron-right" style="color: #748274;"></i>
                                  </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" v-else>
                                  <button class="btn-detalles d-flex align-items-center justify-content-center detalles-btn">Ver detalles</button>
                                  <i class="icon-chevron-right" style="color: #748274;"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                        </a>
                      </div>
                    </template>
                    <!-- Mostrar mensaje cuando no hay cursos -->
                    <div v-else class="col-12">
                      <div class="no-cursos-message text-center py-5">
                        <i class="icon-book-open" style="font-size: 3rem; color: #748274; margin-bottom: 1rem;"></i>
                        <h4 style="color: #748274; margin-bottom: 1rem;">Aún no te encuentras inscrito a ningún curso</h4>
                        <p style="color: #9aa69a;">Explora nuestros cursos y comienza tu aprendizaje</p>
                         <a href="../tienda" class="btn-explorar">Explorar cursos</a>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

    <!-- Modal de progreso para móvil - DENTRO de off-canvas-content -->
    <div class="modal fade" id="modalProgreso" tabindex="-1" role="dialog" aria-labelledby="modalProgresoLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalProgresoLabel">Mi progreso</h5>
            <button type="button" class="modal-close-btn" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">

            <!-- Tarjeta de créditos -->
            <div class="card-creditos mb-3" v-if="creditos !== null && creditos !== undefined">
              <div v-if="creditos < 30">
                <div class="food-coach-container-precise">
                      <i class="fi fi-rs-badge icon-aligned"></i>
                      <div class="text-content-aligned">
                        <h6 class="food-coach-title-aligned">Food Coach</h6>
                        <h6 class="credit-counter-aligned">{{creditos}}/30</h6>
                      </div>
                    </div>
                <div class="progress" id="progress_bar_certificacion" role="progressbar" aria-valuenow="30" aria-valuemin="0" :aria-valuetext="(creditos / 30 * 100).toFixed(0) + ' percent'" aria-valuemax="30">
                  <span class="progress-meter" :style="{ width: (creditos / 30 * 100) + '%' }"></span>
                </div>
                <p>{{30-creditos}} Créditos Restantes</p>
              </div>
              <div v-else>
                <div class="certificacion-container">
                  <div class="certificacion-icon">
                    <i class="fi fi-rs-badge"></i>
                  </div>
                  <h4 class="certificacion-titulo">¡Listo para certificación!</h4>
                  <p class="certificacion-subtitulo">Food Coach</p>
                </div>
              </div>
            </div>

           <!-- Lista de tareas -->
          <div class="card-tarea">
            <div class="tareas-header-desktop">
              <span>
                <i class="icon-clipboard-list"></i>
                <h4>Tareas</h4>
              </span>
              <div class="tareas-navegacion">
                <button class="btn-nav-tareas" @click="navegarTareas('arriba')" :disabled="!puedeNavegarArriba">
                  <i class="icon-chevron-up"></i>
                </button>
                <button class="btn-nav-tareas" @click="navegarTareas('abajo')" :disabled="!puedeNavegarAbajo">
                  <i class="icon-chevron-down"></i>
                </button>
              </div>
            </div>
            
            <!-- Contenedor de tareas o mensaje vacío -->
            <div v-if="tareas_todas && tareas_todas.length > 0">
              <div class="slider-container-vertical">
                <section class="tab-content edutim-course-content" id="nav-tareas-movil" style="overflow: hidden;">
                  <div class="slider-vertical" ref="contenedorTareasMovil">
                    <div class="tab-pane fade show active" id="tareas-todas-movil" role="tabpanel" aria-labelledby="nav-home-tab">
                      <template v-if="tareasVisibles && tareasVisibles.length > 0">
                        <div v-for="tarea in tareasVisibles" :key="tarea.ID" class="card-sin-sombra mb-2" @click="redirigir_tarea(tarea)" :class="tarea.ESTADO === 'Atrasado' ? 'tarea-atrasada' : 'tarea-pendiente'">
                          <div :class="tarea.ESTADO === 'Pendiente' ? 'tarea-estado-icon-pendiente' : 'tarea-estado-icon-atrasada'">
                            <i class="icon-circle-alert"></i>
                          </div>
                            <div class="tarea-estado-detalle">
                              <h4>{{ tarea.NOMBRE_TAREA }}</h4>
                              <p>{{ tarea.NOMBRE_CURSO }}</p>
                              <p v-if="tarea.TIPO_CURSO === 'Webinar' && tarea.FECHA_ENTREGA">
                                {{ convertir_fecha_hora_texto(tarea.FECHA_ENTREGA) }}
                              </p>
                              <p v-else-if="tarea.TIPO_CURSO === 'Curso' && tarea.CLASE">
                                {{ tarea.CLASE }}
                              </p>
                              <p v-else>
                                Sin fecha de entrega
                              </p>
                            </div>
                          </div>
                        </div>
                      </template>
                    </div>
                  </div>
                </section>
              </div>
            </div>

            <div v-else class="no-tareas-desktop">
              <p>No tienes ninguna tarea pendiente</p>
            </div>
          </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

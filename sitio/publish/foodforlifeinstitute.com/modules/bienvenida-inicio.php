<?php
require "../../functions/apiserver.php";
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
      $nombreCompleto = $nombre . " ". $apellidos;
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

<link rel="stylesheet" type="text/css" href="./assets/fullCalendar/main.min.css">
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

<style>
  .navbar-nav>li {
    visibility: hidden;
  }

  .regresar-sitio {
    display: block !important;
    visibility: visible !important;
  }

  .q {
    display: none;
  }

  #icon-cart {
    display: none;
  }

  .btn-primary,
  .btn-primary:disabled,
  .btn-primary:focus {
    background: var(--green-primary);
    border-color: var(--green-primary);
  }

  .btn-primary:hover:not(:disabled),
  .btn-primary:not(:disabled):not(.disabled):active,
  .btn-primary:not(:disabled):not(.disabled).active {
    border-color: var(--green-hover-primary);
    background: var(--green-hover-primary);
  }

  .fc-daygrid-event-dot {
    border: 4px solid var(--green-primary);

  }

  .fc-h-event,
  .fc-v-event {
    border: 1px solid var(--green-primary);
    background-color: var(--green-primary);
  }

  #btn-resources:hover {
    background: #295828;
  }

  #btn-resources>h4:hover {
    color: white !important;
  }

  @media (max-width: 1570px) {
    .fc .fc-toolbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-direction: column;
    }

    @media (min-width: 767px) {
    .off-canvas-content, .off-canvas-wrapper{
      magin-bottom: -10px
    }
     }
  }
</style>
<div id="vue-content" style="background-color: #EDF0ED;">
  <!-- Vista desktop -->
  <div class="d-none d-md-block">
    <section class="edutim-course-single edutim-course-content">
      <div class="container" style="max-width: 75%; padding-top: 35px;">
        <div class="row align-items-strecth">
          <div class="col-lg-12 col-xl-12">
            <!-- Course Sidebar start -->
            <div class="blog-sidebar mt-5 mt-lg-0">
              <div class="course-sidebar">
                <div class="widget widget_categories">
                  <div class="d-flex justify-content-between">
                    <h4 class="widget-title"><?php echo $nombreCompleto; ?></h4>
                    <div v-if="creditos != null">
                      <div v-if="creditos < 30">
                        <h4>Créditos para certificación de Food Coach: {{creditos}}/30</h4>
                        <div class="progress" id="progress_bar_certificacion" role="progressbar" aria-valuenow="30"
                          aria-valuemin="0" aria-valuetext="25 percent" aria-valuemax="100" style="height: 10px;">
                          <span class="progress-meter" :style="{ width: porcentaje_barra, backgroundColor: '#98A393'}">
                          </span>
                        </div>
                      </div>
                      <div v-else>
                        <h4>Listo para certificación <img class="pr-1" src="<?= $ref_rel; ?>assets/images/badge.png"
                            alt="Icono"></img></h4>
                      </div>
                    </div>
                  </div>
                  <nav class="course-single-tabs learn-press-nav-tabs">
                    <div class="nav nav-tabs course-nav justify-content-start" id="nav-tab" role="tablist">
                      <!-- <a @click="mostrar_recomendaciones('webinars')" v-if="cursos_activos.length"
                        class="cat-item nav-item nav-link <?= $tabs["cursos_activos"] ? "active" : "" ?>"
                        data-toggle="tab" aria-controls="nav-profile"
                        aria-selected="<?= $tabs["cursos_activos"] ? "true" : "false" ?>" href="#activos" role="tab"><i
                          class="fa fa-angle-right mr-1"></i>Cursos activos</a> -->
                      <a v-if="talleres.length"
                        class="cat-item nav-item nav-link <?= $tabs["talleres"] ? "active" : "" ?>"
                        data-toggle="tab" aria-controls="nav-profile"
                        aria-selected="<?= $tabs["talleres"] ? "true" : "false" ?>" href="#talleres" role="tab"><i
                          class="fa fa-angle-right mr-1"></i>Drop Ins</a>
                      <a v-if="diplomados.length"
                        class="cat-item nav-item nav-link <?= $tabs["diplomados"] ? "active" : "" ?>"
                        data-toggle="tab" aria-controls="nav-profile"
                        aria-selected="<?= $tabs["diplomados"] ? "true" : "false" ?>" href="#diplomados" role="tab"><i
                          class="fa fa-angle-right mr-1"></i>Diplomados</a>
                      <a v-if="congresos.length"
                        class="cat-item nav-item nav-link <?= $tabs["congresos"] ? "active" : "" ?>"
                        data-toggle="tab" aria-controls="nav-profile"
                        aria-selected="<?= $tabs["congresos"] ? "true" : "false" ?>" href="#congresos" role="tab"><i
                          class="fa fa-angle-right mr-1"></i>Congresos</a>
                      <a @click="mostrar_recomendaciones('cursos')" v-if="cursos_linea.length"
                        class="cat-item nav-item nav-link" id="cursos_en_linea" data-toggle="tab" href="#cursos_linea"
                        role="tab" aria-controls="nav-contact" aria-selected="false"> <i
                          class="fa fa-angle-right mr-1"></i>Cursos en línea</a>
                      <a v-if="tareas_entregadas.length || tareas_pendientes.length || tareas_atrasadas.length" 
                        class="cat-item nav-item nav-link" data-toggle="tab" href="#tareas"
                        role="tab" aria-controls="nav-contact" aria-selected="false"> <i
                          class="fa fa-angle-right mr-1"></i>Tareas</a>
                      <!-- <a @click="mostrar_recomendaciones('otros')" v-if="cursos_pasados.length"
                        class="cat-item nav-item nav-link" id="cursos-pasados" data-toggle="tab" href="#pasados"
                        role="tab" aria-controls="nav-profile" aria-selected="false"> <i
                          class="fa fa-angle-right mr-1"></i>Cursos pasados</a>
                      <a @click="mostrar_recomendaciones('otros')" v-if="cursos.length"
                        class="cat-item nav-item nav-link" id="documentos-adjuntos" data-toggle="tab" href="#documentos"
                        role="tab" aria-controls="nav-contact" aria-selected="false"> <i
                          class="fa fa-angle-right mr-1"></i>Documentos
                        adjuntos</a> -->
                    </div>
                  </nav>
                </div>
              </div>
            </div>
            <!-- Course Sidebar end -->
          </div>
          <div class="col-lg-12 col-xl-12">
            <div class="tab-content edutim-course-content" id="nav-tabContent">
              <!-- <div class="tab-pane fade <?= $tabs["cursos_activos"] ? "show active" : "" ?>" id="activos"
                role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Drop Ins en curso</h2>
                  </div>
                  <div class="row">
                    <div v-for="(curso, index) in cursos_activos" class="col-lg-4 col-md-6 col-sm-12">
                      <a v-bind:href="'cursos-activos&curso=' + curso.PERMALINK + '&fecha=' + curso.ID_FECHA">
                        <div class="card carddesktop" style="width: 100%;">
                          <div class="video"
                            style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                            <div
                              style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                              <img v-bind:src="repo + '/' + curso.IMAGEN"
                                style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                          </div>
                          <div class="card-body">
                            <div class="card-body-up" style="display: flex; flex-direction: column;">
                              <h5 class="card-title">{{curso.NOMBRE}}</h5>
                              <p class="card-text">{{curso.DESCRIPCION}}</p>
                            </div>
                            <hr>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                            </div>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div> -->
              <div class="tab-pane fade <?= $tabs["talleres"] ? "show active" : "" ?>" id="talleres"
                role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Drop Ins</h2>
                  </div>
                  <div class="row">
                    <div v-for="(curso, index) in talleres" class="col-lg-4 col-md-6 col-sm-12">
                      <a v-bind:href="'cursos-activos&curso=' + curso.PERMALINK + '&fecha=' + curso.ID_FECHA">
                        <div class="card carddesktop" style="width: 100%;">
                          <div class="video"
                            style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                            <div
                              style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                              <!--<a v-bind:href="'curso/' + curso.PERMALINK">
                                                <img v-bind:src="repo + '/' + curso.IMAGEN" style="width: 100%; height: 100%; object-fit: cover;">
                                            </a>-->
                              <img v-bind:src="repo + '/' + curso.IMAGEN"
                                style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                          </div>
                          <div class="card-body">
                            <div class="card-body-up" style="display: flex; flex-direction: column;">
                              <h5 class="card-title">{{curso.NOMBRE}}</h5>
                              <p class="card-text">{{curso.DESCRIPCION}}</p>
                            </div>
                            <hr>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                            </div>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade <?= $tabs["diplomados"] ? "show active" : "" ?>" id="diplomados"
                role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Diplomados</h2>
                  </div>
                  <div class="row">
                    <div v-for="(curso, index) in diplomados" class="col-lg-4 col-md-6 col-sm-12">
                      <a v-bind:href="'cursos-activos&curso=' + curso.PERMALINK + '&fecha=' + curso.ID_FECHA">
                        <div class="card carddesktop" style="width: 100%;">
                          <div class="video"
                            style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                            <div
                              style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                              <!--<a v-bind:href="'curso/' + curso.PERMALINK">
                                                <img v-bind:src="repo + '/' + curso.IMAGEN" style="width: 100%; height: 100%; object-fit: cover;">
                                            </a>-->
                              <img v-bind:src="repo + '/' + curso.IMAGEN"
                                style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                          </div>
                          <div class="card-body">
                            <div class="card-body-up" style="display: flex; flex-direction: column;">
                              <h5 class="card-title">{{curso.NOMBRE}}</h5>
                              <p class="card-text">{{curso.DESCRIPCION}}</p>
                            </div>
                            <hr>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                            </div>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade <?= $tabs["congresos"] ? "show active" : "" ?>" id="congresos"
                role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Congresos</h2>
                  </div>
                  <div class="row">
                    <div v-for="(curso, index) in congresos" class="col-lg-4 col-md-6 col-sm-12">
                      <a v-bind:href="'cursos-activos&curso=' + curso.PERMALINK + '&fecha=' + curso.ID_FECHA">
                        <div class="card carddesktop" style="width: 100%;">
                          <div class="video"
                            style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                            <div
                              style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                              <!--<a v-bind:href="'curso/' + curso.PERMALINK">
                                                <img v-bind:src="repo + '/' + curso.IMAGEN" style="width: 100%; height: 100%; object-fit: cover;">
                                            </a>-->
                              <img v-bind:src="repo + '/' + curso.IMAGEN"
                                style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                          </div>
                          <div class="card-body">
                            <div class="card-body-up" style="display: flex; flex-direction: column;">
                              <h5 class="card-title">{{curso.NOMBRE}}</h5>
                              <p class="card-text">{{curso.DESCRIPCION}}</p>
                            </div>
                            <hr>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                            </div>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="cursos_linea" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Cursos en línea</h2>
                  </div>
                  <div v-if="!mostrar_cursos">
                    <h2 style="text-align: center;margin-top: 50px;">Aún no se ha inscrito a ningún curso</h2>
                  </div>
                  <div class="row">
                    <div v-for="(linea, index) in cursos_linea" class="col-lg-4 col-md-6 col-sm-12">
                      <div class="card carddesktop pe-auto" style="width: 100%; cursor:pointer;" @click="redirigir_curso_linea(linea.PERMALINK)">
                        <div class="video"
                          style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                          <div
                            style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                            <img v-bind:src="repo + '/' + linea.IMAGEN"
                              style="width: 100%; height: 100%; object-fit: cover;">
                          </div>
                        </div>
                        <div class="card-body">
                          <div class="card-body-up" style="display: flex; flex-direction: column;">
                            <h5 class="card-title">{{linea.NOMBRE}}</h5>
                            <p class="card-text">{{linea.RESUMEN}}</p>
                          </div>
                          <div class="row mt-2" style="display: flex; justify-content: space-between;">
                            <a v-bind:href="'online/' + linea.PERMALINK" class="button b-vide1 w-auto" style="font-size:12px; text-transform: capitalize;">Continuar</a>
                          </div>
                          <hr>
                          <div style="display: flex; align-items: center;">
                            <img src="<?= $ref_rel ?>assets/images/reloj.png" width="6%" height="6%"
                              style="margin-right: 10px;">
                            <p style="margin: 0;">Duración: {{linea.DURACION}}</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade mb-2" id="tareas" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details">
                  <!-- Tabs para las tareas -->
                  <nav class="course-single-tabs learn-press-nav-tabs">
                    <div class="nav nav-tabs course-nav justify-content-start" style="margin-bottom: 20px;" id="nav-tareas" role="tablist">
                      <a
                        class="cat-item nav-item nav-link active"
                        data-toggle="tab" aria-controls="nav-profile"
                        href="#tareas-pendientes" role="tab">
                        <i class="fa fa-angle-right mr-1"></i>Pendientes {{ tareas_pendientes.length && `(${tareas_pendientes.length})` }}
                      </a>
                      <a
                        class="cat-item nav-item nav-link" data-toggle="tab" aria-controls="nav-profile"
                        href="#tareas-atrasadas" role="tab">
                        <i class="fa fa-angle-right mr-1"></i>Atrasadas {{ tareas_atrasadas.length && `(${tareas_atrasadas.length})` }}
                      </a>
                      <a
                        class="cat-item nav-item nav-link" data-toggle="tab" aria-controls="nav-profile"
                        href="#tareas-entregadas" role="tab">
                        <i class="fa fa-angle-right mr-1"></i>Entregadas {{ tareas_entregadas.length && `(${tareas_entregadas.length})` }}
                      </a>
                    </div>
                  </nav>
                  <!-- Contenido de los tabs (Tareas) -->
                  <section class="tab-content edutim-course-content" style="height: 410px;overflow-y: auto;margin-bottom: 48px;" id="nav-tareas">
                    <div class="tab-pane fade show active" id="tareas-pendientes" role="tabpanel" aria-labelledby="nav-home-tab" >
                      <template v-if="tareas_pendientes.length">
                        <div v-for="tarea in tareas_pendientes" class="card card-custom" @click="redirigir_tarea(tarea)" style="cursor:pointer">
                          <div class="row align-middle">
                            <div class="cell small-10 textodet2">
                            <div class="row">
                                <div class="col">
                                  <p><b>Curso:</b> {{tarea.NOMBRE_WEBINAR}}</p>
                                  <p><b>Clase:</b> {{tarea.TITULO_CLASE}}</p>
                                </div>
                                <div class="col">
                                  <p><b>{{tarea.TITULO_TAREA}}:</b> {{tarea.DESCRIPCION}}</p>
                                  <p><b>Fecha Entrega:</b> {{tarea.FECHA_ENTREGA}} - {{tarea.HORA_ENTREGA}}</p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </template>
                      <div v-else>
                        <h2 style="text-align: center;margin-top: 50px;font-size: 24px;">No tienes ninguna tarea pendiente</h2>
                      </div>
                    </div> 
                    <div class="tab-pane fade" id="tareas-atrasadas" role="tabpanel" aria-labelledby="nav-home-tab">
                      <template v-if="tareas_atrasadas.length">                        
                        <div v-for="tarea in tareas_atrasadas" class="card card-custom" @click="redirigir_tarea(tarea)" style="cursor:pointer">
                          <div class="row align-middle">
                            <div class="cell small-10 textodet2">
                              <div class="row">
                                <div class="col">
                                  <p><b>Curso:</b> {{tarea.NOMBRE_WEBINAR}}</p>
                                  <p><b>Clase:</b> {{tarea.TITULO_CLASE}}</p>
                                </div>
                                <div class="col">
                                  <p><b>{{tarea.TITULO_TAREA}}:</b> {{tarea.DESCRIPCION}}</p>
                                  <p><b>Fecha Entrega:</b> {{tarea.FECHA_ENTREGA}} - {{tarea.HORA_ENTREGA}}</p>
                                </div>
                              </div>
                              
                            </div>
                          </div>
                        </div>
                      </template>
                      <div v-else>
                        <h2 style="text-align: center;margin-top: 50px;font-size: 24px;">No tienes ninguna tarea atrasada</h2>
                      </div>
                    </div>  
                    <div class="tab-pane fade" id="tareas-entregadas" role="tabpanel" aria-labelledby="nav-home-tab">
                      <template v-if="tareas_entregadas.length">
                        <article style="cursor:pointer" class="card card-custom" v-for="tarea in tareas_entregadas" @click="redirigir_tarea(tarea)" >
                          <div class="row align-middle">
                            <div class="cell small-10 textodet2">
                            <div class="row">
                                <div class="col">
                                  <p><b>Curso:</b> {{tarea.NOMBRE_WEBINAR}}</p>
                                  <p><b>Clase:</b> {{tarea.TITULO_CLASE}}</p>
                                </div>
                                <div class="col">
                                  <p><b>{{tarea.TITULO_TAREA}}:</b> {{tarea.DESCRIPCION}}</p>
                                  <p><b>Fecha Entrega:</b> {{tarea.FECHA_ENTREGA}} - {{tarea.HORA_ENTREGA}}</p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </article>
                      </template>
                      <div v-else>
                        <h2 style="text-align: center;margin-top: 50px;font-size: 24px;">No tienes ninguna tarea entregada</h2>
                      </div>
                    </div>   
                  </section>
                </div>
              </div>
              <!-- <div class="tab-pane fade" id="pasados" role="tabpanel" aria-labelledby="nav-topics-tab">
                <div class="edutim-course-curriculum ">
                  <div class="curriculum-scrollable">
                    <div class="col-12">
                      <h2>Drop Ins finalizados</h2>
                    </div>
                    <div class="row">
                      <div v-for="(curso, index) in cursos_pasados" class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card carddesktop" style="width: 100%;">
                          <div class="video"
                            style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                            <div
                              style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                              <a v-bind:href="'curso/' + curso.PERMALINK">
                                <img v-bind:src="repo + '/' + curso.IMAGEN"
                                  style="width: 100%; height: 100%; object-fit: cover;">
                              </a>
                            </div>
                          </div>
                          <div class="card-body">
                            <div class="card-body-up" style="display: flex; flex-direction: column;">
                              <h5 class="card-title">{{curso.NOMBRE}}</h5>
                              <p class="card-text">{{curso.DESCRIPCION}}</p>
                            </div>
                            <hr>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                            </div>
                            <div style="display: flex; align-items: center;">
                              <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->
              <!-- <div class="tab-pane fade" id="documentos" role="tabpanel" aria-labelledby="documentos-adjuntos">                
                <div class="courses-instructor">
                  <div class="single-instructor-box">
                    <h2>Recursos para tus cursos</h2>
                    <div class="row align-items-center">
                      <div id="accordion" class="col-lg-12 col-md-12">
                        <div class="instructor-content card">
                          <div v-for="(curso, index) in cursos">
                            <div class="card-header">
                              <button id="btn-resources" class="btn btn-link text-decoration-none"
                                data-toggle="collapse" v-bind:data-target="'#collapseOne'+index" aria-expanded="true"
                                aria-controls="collapseOne">
                                <h4>{{curso.NOMBRE}}</h4>
                              </button>
                            </div>
                            <div v-bind:id="'collapseOne'+index" class="collapse" aria-labelledby="headingOne"
                              data-parent="#accordion">
                              <div class="card-body">
                                <div v-for="recurso in curso.RECURSOS"
                                  class="media-right text-center d-flex align-items-center">
                                  <div v-if="!recurso.LINK==''">
                                    <i class="fa fa-check"></i>
                                    <span><strong>{{recurso.NOMBRE}}</strong></span>
                                    <a id="link" :href="recurso.LINK" class="btn btn-main"
                                      style="padding: 5px 10px; margin: 5px;" target="_blank"><i
                                        class="fas fa-link"></i></a>
                                  </div>
                                  <div v-else class="prueba">
                                    <i class="fa fa-check"></i>
                                    <span><strong>{{recurso.NOMBRE}}</strong></span>
                                    <a id="archivo" :href="repo+'/'+recurso.ARCHIVO" target="_blank"
                                      class="btn btn-main" style="padding: 5px 10px; margin: 5px;"><i
                                        class="fas fa-download"></i></a>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div v-if="curso.RECURSOS==''">
                              <p>Aún no hay recursos disponibles</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->

              <div class="tab-pane fade <?= $tabs["calendario"] ? "active show" : "" ?>" id="calendario" role="tabpanel"
                aria-labelledby="nav-calendar-tab">
                <div class="edutim-course-curriculum ">
                  <div class="curriculum-scrollable">
                    <div class="col-12">
                      <h2>Calendario</h2>
                    </div>
                    <div id="calendarioEl"></div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="notificaciones" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details ">
                  <div class="col-12">
                    <h2>Notificaciones</h2>
                  </div>
                  <div v-for="(notificacion, index) in notificaciones" class="col-lg-12">
                    <div class="course-block course-list-item" style="height: auto;">
                      <div class="row align-items-center">
                        <div class="col-lg-12 col-md-12">
                          <div class="course-content">
                            <div class="course-meta" style="font-size: 15px">
                              <span>{{notificacion.TEXTO}}</span><br>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Conurse  instructor end -->
            </div>
          </div>
          <!--Cursos y webinars recomendados
            <div class="row" v-if="mostrar_cursos_recomendados && recomenCursos.length">
              <h3>Cursos recomendados para ti</h3>
              <div v-for="(linea, index) in recomenCursos" class="col-lg-12">
                <div class="course-block course-list-item" style="height: 320px;">
                  <div class="row align-items-center">
                    <div class="col-lg-4 col-sm-4 ">
                      <div class="course-img mb-4 mb-md-0">
                        <img v-bind:src="repo + '/' + linea.IMAGEN" alt="" class="img-fluid" style="border-radius: initial;">
                      </div>
                    </div>
                    <div class="col-lg-8  col-sm-8">
                      <h4><a v-bind:href="'curso-linea/' + linea.PERMALINK" target="_blank">{{linea.NOMBRE}}</a></h4>
                      <span>{{linea.RESUMEN}}</span><br>
                      <p style="text-align: right;">
                        <a v-bind:href="'curso-linea/' + linea.PERMALINK" class="btn btn-main">
                          Continuar <i class="fas fa-arrow-right"></i>
                        </a>
                      </p>
                    </div>
                  </div>
                </div>
              </div>
          </div>
          <div class="row" v-if="mostrar_webinars_recomendados && recomenWebinars.length">
            <h3>Webinars recomendados para ti</h3>
            <div v-for="(curso, index) in recomenWebinars" class="col-lg-12">
                <div class="course-block course-list-item" style="height: auto;">
                  <div class="row align-items-center">
                    <div class="col-lg-4 col-sm-4 ">
                      <div class="course-img mb-4 mb-md-0">
                        <img v-bind:src="repo + '/' + curso.IMAGEN" alt="" class="img-fluid" style="border-radius: initial;">
                      </div>
                    </div>
                    <div class="col-lg-8  col-sm-8">
                      <div class="course-content">
                        <h4><a v-bind:href="'curso/' + curso.PERMALINK" target="_blank">{{curso.NOMBRE}}</a></h4>    
                        <div class="course-meta" style="font-size: 15px">
                          <span>{{curso.DESCRIPCION_CORTA}}</span><br>
                          <a style="margin-left: 55%;" v-bind:href="'curso/' + curso.PERMALINK" class="btn btn-main">Continuar <i class="fas fa-arrow-right"></i></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>-->
        </div>
    </section>
  </div>
  <!-- Vista movil -->
  <div class="orbit d-md-none">
    <section class="edutim-course-single edutim-course-content">
      <div class="container" style="padding-top: 35px;">
        <div class="row align-items-strecth">
          <div class="col-lg-12 col-xl-12" >
            <!-- Course Sidebar start -->
            <div class="blog-sidebar mt-5 mt-lg-0" >
              <div class="course-sidebar">
                <div class="widget widget_categories">
                  <h4 class="widget-title"><?php echo $nombre; ?></h4>
                  <div v-if="creditos != null">
                    <div v-if="creditos < 30">
                      <h4>Créditos para certificación de Food Coach: {{creditos}}/30</h4>
                      <div class="progress" id="progress_bar_certificacion" role="progressbar" aria-valuenow="30"
                        aria-valuemin="0" aria-valuetext="25 percent" aria-valuemax="100" style="height: 10px;">
                        <span class="progress-meter" :style="{ width: porcentaje_barra, backgroundColor: '#98A393'}">
                        </span>
                      </div>
                    </div>
                    <div v-else>
                      <p>Listo para certificación <img class="pr-1" src="<?= $ref_rel; ?>assets/images/badge.png"
                          alt="Icono"></img></p>
                    </div>
                  </div>
                </div>
                <div class="nav nav-tabs course-nav d-flex" id="nav-tab" role="tablist"
                  style="margin-bottom: 20px;">
                  <!-- <a @click="mostrar_recomendaciones('webinars')" v-if="cursos_activos.length"
                    class="cat-item nav-item nav-link <?= $tabs["cursos_activos"] ? "active" : "" ?>" data-toggle="tab"
                    aria-controls="nav-profile" aria-selected="<?= $tabs["cursos_activos"] ? "true" : "false" ?>"
                    href="#activosm" role="tab">
                    Activos</a> -->
                    <a @click="mostrar_recomendaciones('webinars')" v-if="talleres.length" style="width: 90px; padding: 0, 0, 0, 0; background: transparent;"
                    class="cat-item nav-item nav-link <?= $tabs["talleres"] ? "active" : "" ?>" data-toggle="tab"
                    aria-controls="nav-profile" aria-selected="<?= $tabs["talleres"] ? "true" : "false" ?>"
                    href="#talleresm" role="tab">
                    Drop Ins</a>
                    <a @click="mostrar_recomendaciones('webinars')" v-if="diplomados.length" style="width: 90px; padding: 0, 0, 0, 0; background: transparent;"
                    class="cat-item nav-item nav-link <?= $tabs["diplomados"] ? "active" : "" ?>" data-toggle="tab"
                    aria-controls="nav-profile" aria-selected="<?= $tabs["diplomados"] ? "true" : "false" ?>"
                    href="#diplomadosm" role="tab">
                    Diplomados</a>
                    <a @click="mostrar_recomendaciones('webinars')" v-if="congresos.length" style="width: 90px; padding: 0, 0, 0, 0; background: transparent;"
                    class="cat-item nav-item nav-link <?= $tabs["congresos"] ? "active" : "" ?>" data-toggle="tab"
                    aria-controls="nav-profile" aria-selected="<?= $tabs["congresos"] ? "true" : "false" ?>"
                    href="#congresosm" role="tab">
                    Congresos</a>
                    <a @click="mostrar_recomendaciones('cursos')" v-if="cursos_linea.length" style="width: 135px; padding: 0, 0, 0, 0; background: transparent;"
                        class="cat-item nav-item nav-link" id="cursos_en_linea" data-toggle="tab" href="#cursos_lineam"
                        role="tab" aria-controls="nav-contact" aria-selected="false"></i>Cursos en línea</a>
                    <a v-if="tareas_entregadas.length || tareas_pendientes.length || tareas_atrasadas.length" 
                      class="cat-item nav-item nav-link" data-toggle="tab" href="#tareasm"
                      role="tab" aria-controls="nav-contact" aria-selected="false" style="background: transparent;"> 
                      Tareas
                    </a>
                  <!-- <a @click="mostrar_recomendaciones('otros')" v-if="cursos_pasados.length"
                    class="cat-item nav-item nav-link" id="cursos-pasados" data-toggle="tab" href="#pasadosm" role="tab"
                    aria-controls="nav-profile" aria-selected="false">
                    Pasados</a>
                  <a @click="mostrar_recomendaciones('otros')" v-if="cursos.length" class="cat-item nav-item nav-link"
                    id="documentos-adjuntos" data-toggle="tab" href="#documentosm" role="tab"
                    aria-controls="nav-contact" aria-selected="false">
                    Documentos</a> -->
                </div>
              </div>
            </div>
            <!-- Course Sidebar end -->
          </div>
          <style>
            @media (max-width: 992px){
              .col-lg-12 .col-xl-12{
                
              }
            }
          </style>
          <div class="col-lg-12 col-xl-12" style=" margin-top: 1px;">
            <div class="tab-content edutim-course-content" id="nav-tabContent">
              <!-- <div class="tab-pane fade <?= $tabs["cursos_activos"] ? "show active" : "" ?>" id="activosm"
                role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Drop Ins en curso</h2>
                  </div>
                  <div class="orbit" role="cursos_bienvenida" data-orbit>
                    <div class="orbit-wrapper">
                      <div class="orbit-controls">
                        <button class="orbit-previous"><i class=""
                            style="color: #A690A4;"></i></button>
                        <button class="orbit-next" style="background-color: transparent;"><i
                            class="" style="color: #A690A4;"></i></button>
                      </div>
                      <ul class="orbit-container" style="min-height: 700px; padding-bottom: 50px;">
                        <li v-for="(curso, index) in cursos_activos" :key="index"
                          :class="{ 'orbit-slide': true, 'is-active': index === currentSlide }">
                          <div class="card carddesktop2m">
                            <div class="video"
                              style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                              <div
                                style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <img v-bind:src="repo + '/' + curso.IMAGEN"
                                  style="width: 100%; height: 100%; object-fit: cover;">
                              </div>
                            </div>
                            <div class="card-body">
                              <div class="card-body-up" style="display: flex; flex-direction: column;">
                                <h5 class="card-title">{{curso.NOMBRE}}</h5>
                                <p class="card-text">{{curso.DESCRIPCION}}</p>
                              </div>
                              <hr>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                              </div>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                              </div>
                            </div>
                          </div>
                        </li>
                      </ul>

                    </div>
                  </div>
                </div>
              </div> -->
              <div class="tab-pane fade <?= $tabs["talleres"] ? "show active" : "" ?>" id="talleresm"
                role="tabpanel" aria-labelledby="nav-home-tab" style="margin-bottom:-10vh;">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Drop Ins</h2>
                  </div>
                  <div class="orbit" role="cursos_bienvenida" data-orbit>
                    <div class="orbit-wrapper">
                      <div class="orbit-controls">
                        <button class="orbit-previous"><i class=""
                            style="color: #A690A4;"></i></button>
                        <button class="orbit-next" style="background-color: transparent;"><i
                            class="" style="color: #A690A4;"></i></button>
                      </div>
                      <ul class="orbit-container" style="min-height: 700px; padding-bottom: 50px;">
                        <li v-for="(curso, index) in talleres" :key="index"
                          :class="{ 'orbit-slide': true, 'is-active': index === currentSlide }">
                          <a v-bind:href="'cursos-activos&curso=' + curso.PERMALINK + '&fecha=' + curso.ID_FECHA">
                          <div class="card carddesktop2m">
                            <div class="video"
                              style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                              <div
                                style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <!-- <a v-bind:href="'curso/' + curso.PERMALINK">
                                                <img v-bind:src="repo + '/' + curso.IMAGEN" style="width: 100%; height: 100%; object-fit: cover;">
                                            </a> -->
                           <img v-bind:src="repo + '/' + curso.IMAGEN"
                                  style="width: 100%; height: 100%; object-fit: cover;">
                              </div>
                            </div>
                            <div class="card-body" >
                              <div class="card-body-up" style="display: flex; flex-direction: column;">
                                <h5 class="card-title">{{curso.NOMBRE}}</h5>
                                <p class="card-text">{{curso.DESCRIPCION}}</p>
                              </div>
                              <hr>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                              </div>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                              </div>
                            </div>
                            </div>
                          </a>
                        </li>
                      </ul>

                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade <?= $tabs["diplomados"] ? "show active" : "" ?>" id="diplomadosm"
                role="tabpanel" aria-labelledby="nav-home-tab" style="margin-bottom:-10vh;">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Diplomados</h2>
                  </div>
                  <div class="orbit" role="cursos_bienvenida" data-orbit>
                    <div class="orbit-wrapper">
                      <div class="orbit-controls">
                        <button class="orbit-previous"><i class=""
                            style="color: #A690A4;"></i></button>
                        <button class="orbit-next" style="background-color: transparent;"><i
                            class="" style="color: #A690A4;"></i></button>
                      </div>
                      <ul class="orbit-container" style="min-height: 700px; padding-bottom: 50px;">
                        <li v-for="(curso, index) in diplomados" :key="index"
                          :class="{ 'orbit-slide': true, 'is-active': index === currentSlide }">
                          <a v-bind:href="'cursos-activos&curso=' + curso.PERMALINK + '&fecha=' + curso.ID_FECHA">
                          <div class="card carddesktop2m">
                            <div class="video"
                              style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                              <div
                                style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <!--<a v-bind:href="'curso/' + curso.PERMALINK">
                                                <img v-bind:src="repo + '/' + curso.IMAGEN" style="width: 100%; height: 100%; object-fit: cover;">
                                            </a>-->
                                <img v-bind:src="repo + '/' + curso.IMAGEN"
                                  style="width: 100%; height: 100%; object-fit: cover;">
                              </div>
                            </div>
                            <div class="card-body">
                              <div class="card-body-up" style="display: flex; flex-direction: column;">
                                <h5 class="card-title">{{curso.NOMBRE}}</h5>
                                <p class="card-text" style="height: 22vh;">{{curso.DESCRIPCION}}</p>
                              </div>
                              <hr>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                              </div>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                              </div>
                            </div>
                          </div>
                        </a>
                        </li>
                      </ul>

                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade <?= $tabs["congresos"] ? "show active" : "" ?>" id="congresosm"
                role="tabpanel" aria-labelledby="nav-home-tab" style="margin-bottom:-20vh;">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Congresos</h2>
                  </div>
                  <div class="orbit" role="cursos_bienvenida" data-orbit>
                    <div class="orbit-wrapper">
                      <div class="orbit-controls">
                        <button class="orbit-previous"><i class=""
                            style="color: #A690A4;"></i></button>
                        <button class="orbit-next" style="background-color: transparent;"><i
                            class="" style="color: #A690A4;"></i></button>
                      </div>
                      <ul class="orbit-container" style="min-height: 800px; padding-bottom: 50px;">
                        <li v-for="(curso, index) in congresos" :key="index"
                          :class="{ 'orbit-slide': true, 'is-active': index === currentSlide }">
                          <a v-bind:href="'cursos-activos&curso=' + curso.PERMALINK + '&fecha=' + curso.ID_FECHA">
                          <div class="card carddesktop2m">
                            <div class="video"
                              style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                              <div
                                style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <!--<a v-bind:href="'curso/' + curso.PERMALINK">
                                                <img v-bind:src="repo + '/' + curso.IMAGEN" style="width: 100%; height: 100%; object-fit: cover;">
                                            </a>-->
                                <img v-bind:src="repo + '/' + curso.IMAGEN"
                                  style="width: 100%; height: 100%; object-fit: cover;">
                              </div>
                            </div>
                            <div class="card-body">
                              <div class="card-body-up" style="display: flex; flex-direction: column;">
                                <h5 class="card-title">{{curso.NOMBRE}}</h5>
                                <p class="card-text" style="height: 22vh;">{{curso.DESCRIPCION}}</p>
                              </div>
                              <hr>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                              </div>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                              </div>
                            </div>
                          </div>
                        </a>
                        </li>
                      </ul>

                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade " id="cursos_lineam" role="tabpanel" aria-labelledby="nav-home-tab" style="margin-bottom:-20vh;">
                <div class="single-course-details">
                  <div class="col-12">
                    <h2>Cursos en línea</h2>
                  </div>
                  <div v-if="!mostrar_cursos">
                    <h2 style="text-align: center;margin-top: 50px;">Aún no se ha inscrito a ningún curso</h2>
                  </div>
                  <div class="orbit" role="cursos_bienvenida" data-orbit>
                    <div class="orbit-wrapper">
                      <div class="orbit-controls">
                        <button class="orbit-previous"><i class=""
                            style="color: #A690A4;"></i></button>
                        <button class="orbit-next" style="background-color: transparent;"><i
                            class="" style="color: #A690A4;"></i></button>
                      </div>
                      <ul class="orbit-container" style="min-height: 800px; padding-bottom: 50px;">
                        <li v-for="(linea, index) in cursos_linea" :key="index"
                          :class="{ 'orbit-slide': true, 'is-active': index === currentSlide }">
                          <a v-bind:href="'online/' + linea.PERMALINK">
                          <div class="card carddesktop2m">
                            <div class="video"
                              style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                              <div
                                style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <img v-bind:src="repo + '/' + linea.IMAGEN"
                                  style="width: 100%; height: 100%; object-fit: cover;">
                              </div>
                            </div>
                            <div class="card-body">
                              <div class="card-body-up" style="display: flex; flex-direction: column;">
                                <h5 class="card-title">{{linea.NOMBRE}}</h5>
                                <p class="card-text" style="height: 22vh;">{{linea.RESUMEN}}</p>
                              </div>
                              <div class="row mt-auto" style="display: flex; justify-content: space-between;">
                                <a v-bind:href="'online/' + linea.PERMALINK" class="btn4"
                                  style="color: #000000 !important;">Continuar</a>
                              </div>
                              <hr>
                              <div style="display: flex; align-items: center;">
                                <img src="<?= $ref_rel ?>assets/images/reloj.png" width="6%" height="6%"
                                  style="margin-right: 10px;">
                                <p style="margin: 0;">Duración: {{linea.DURACION}}</p>
                              </div>
                            </div>
                          </div> 
                        </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="tareasm" role="tabpanel" aria-labelledby="nav-home-tab" >
                <div class="single-course-details">
                  <!-- Tabs para las tareas -->
                  <nav class="nav nav-tabs course-nav" >
                    <div class="nav nav-tabs course-nav justify-content-start" style="margin-bottom: 20px;" id="nav-tareasm" role="tablist" >
                      <a
                        class="cat-item nav-item nav-link active"
                        data-toggle="tab" aria-controls="nav-profile"
                        href="#tareas-pendientesm" role="tab" style="background-color: transparent;">
                        Pendientes
                      </a>
                      <a
                        class="cat-item nav-item nav-link" data-toggle="tab" aria-controls="nav-profile"
                        href="#tareas-atrasadasm" role="tab" style="background-color: transparent;">
                        Atrasadas
                      </a>
                      <a
                        class="cat-item nav-item nav-link" data-toggle="tab" aria-controls="nav-profile"
                        href="#tareas-entregadasm" role="tab" style="background-color: transparent;">
                        Entregadas
                      </a>
                    </div>
                  </nav>
                  <!-- Contenido de los tabs (Tareas) -->
                  <section class="tab-content edutim-course-content" id="nav-tareasm" style="margin-bottom: 48px;">
                    <div class="tab-pane fade show active" id="tareas-pendientesm" role="tabpanel" aria-labelledby="nav-home-tab">
                      <template v-if="tareas_pendientes.length">
                        <h3 class="font-weight-normal mt-2" style="font-size: 14px;">Total de pendientes: {{ tareas_pendientes.length && `${tareas_pendientes.length}` }}</h3>
                        <div v-for="tarea in tareas_pendientes" class="card card-custom" @click="redirigir_tarea(tarea)" style="cursor:pointer">
                          <div class="row align-middle">
                            <div class="cell small-10 textodet2">
                            <div class="row">
                                <div class="col">
                                  <p><b>Curso:</b> {{tarea.NOMBRE_WEBINAR}}</p>
                                  <p><b>Clase:</b> {{tarea.TITULO_CLASE}}</p>
                                </div>
                                <div class="col">
                                  <p><b>{{tarea.TITULO_TAREA}}:</b> {{tarea.DESCRIPCION}}</p>
                                  <p><b>Fecha Entrega:</b> {{tarea.FECHA_ENTREGA}} - {{tarea.HORA_ENTREGA}}</p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </template>
                      <div v-else>
                        <h2 style="text-align: center;margin-top: 50px;font-size: 24px;">No tienes ninguna tarea pendiente</h2>
                      </div>
                    </div> 
                    <div class="tab-pane fade" id="tareas-atrasadasm" role="tabpanel" aria-labelledby="nav-home-tab">
                      <template v-if="tareas_atrasadas.length">   
                        <h3 class="font-weight-normal mt-2" style="font-size: 14px;">Total de atrasos: {{ tareas_atrasadas.length && `${tareas_atrasadas.length}` }}</h3>                     
                        <div v-for="tarea in tareas_atrasadas" class="card card-custom" @click="redirigir_tarea(tarea)" style="cursor:pointer">
                          <div class="row align-middle">
                            <div class="cell small-10 textodet2">
                            <div class="row">
                                <div class="col">
                                  <p><b>Curso:</b> {{tarea.NOMBRE_WEBINAR}}</p>
                                  <p><b>Clase:</b> {{tarea.TITULO_CLASE}}</p>
                                </div>
                                <div class="col">
                                  <p><b>{{tarea.TITULO_TAREA}}:</b> {{tarea.DESCRIPCION}}</p>
                                  <p><b>Fecha Entrega:</b> {{tarea.FECHA_ENTREGA}} - {{tarea.HORA_ENTREGA}}</p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </template>
                      <div v-else>
                        <h2 style="text-align: center;margin-top: 50px;font-size: 24px;">No tienes ninguna tarea atrasada</h2>
                      </div>
                    </div>  
                    <div class="tab-pane fade" id="tareas-entregadasm" role="tabpanel" aria-labelledby="nav-home-tab">
                      <template v-if="tareas_entregadas.length">
                        <h3 class="font-weight-normal mt-2" style="font-size: 14px;">Total de entregas: {{ tareas_entregadas.length && `${tareas_entregadas.length}` }}</h3>                     
                        <article  v-for="tarea in tareas_entregadas" class="card card-custom" @click="redirigir_tarea(tarea)" style="cursor:pointer">
                          <div class="row align-middle">
                            <div class="cell small-10 textodet2">
                            <div class="row">
                                <div class="col">
                                  <p><b>Curso:</b> {{tarea.NOMBRE_WEBINAR}}</p>
                                  <p><b>Clase:</b> {{tarea.TITULO_CLASE}}</p>
                                </div>
                                <div class="col">
                                  <p><b>{{tarea.TITULO_TAREA}}:</b> {{tarea.DESCRIPCION}}</p>
                                  <p><b>Fecha Entrega:</b> {{tarea.FECHA_ENTREGA}} - {{tarea.HORA_ENTREGA}}</p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </article>
                      </template>
                      <div v-else>
                        <h2 style="text-align: center;margin-top: 50px;font-size: 24px;">No tienes ninguna tarea entregada</h2>
                      </div>
                    </div>   
                  </section>
                </div>
              </div>
              <!-- <div class="tab-pane fade" id="pasadosm" role="tabpanel" aria-labelledby="nav-topics-tab">
                <div class="edutim-course-curriculum ">
                  <div class="curriculum-scrollable">
                    <div class="col-12">
                      <h2>Drop Ins finalizados</h2>
                    </div>
                    <div class="orbit" role="cursos_bienvenida" data-orbit>
                      <div class="orbit-wrapper">
                        <div class="orbit-controls">
                          <button class="orbit-previous"><i class=""
                              style="color: #A690A4;"></i></button>
                          <button class="orbit-next" style="background-color: transparent;"><i
                              class="" style="color: #A690A4;"></i></button>
                        </div>
                        <ul class="orbit-container" style="min-height: 700px; padding-bottom: 50px;">
                          <li v-for="(curso, index) in cursos_pasados" :key="index"
                            :class="{ 'orbit-slide': true, 'is-active': index === currentSlide }">
                            <div class="card carddesktop2m">
                              <div class="video"
                                style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                                <div
                                  style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                  <a v-bind:href="'curso/' + curso.PERMALINK">
                                    <img v-bind:src="repo + '/' + curso.IMAGEN"
                                      style="width: 100%; height: 100%; object-fit: cover;">
                                  </a>
                                </div>
                              </div>
                              <div class="card-body">
                                <div class="card-body-up" style="display: flex; flex-direction: column;">
                                  <h5 class="card-title">{{curso.NOMBRE}}</h5>
                                  <p class="card-text">{{curso.DESCRIPCION}}</p>
                                </div>
                                <hr>
                                <div style="display: flex; align-items: center;">
                                  <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                    style="margin-right: 10px;">
                                  <p style="margin: 0;">Fecha de inicio: {{formatear_fecha(curso.FECHA_INICIO)}}</p>
                                </div>
                                <div style="display: flex; align-items: center;">
                                  <img src="<?= $ref_rel ?>assets/images/calendario.png" width="6%" height="6%"
                                    style="margin-right: 10px;">
                                  <p style="margin: 0;">Fecha de termino: {{formatear_fecha(curso.FECHA_FINAL)}}</p>
                                </div>
                              </div>
                            </div>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="documentosm" role="tabpanel" aria-labelledby="documentos-adjuntos">                
                <div class="courses-instructor">
                  <div class="single-instructor-box">
                    <h2>Recursos para tus cursos</h2>
                    <div class="row align-items-center">
                      <div id="accordion" class="col-lg-12 col-md-12">
                        <div class="instructor-content card">
                          <div v-for="(curso, index) in cursos">
                            <div class="card-header">
                              <button id="btn-resources" class="btn btn-link text-decoration-none"
                                data-toggle="collapse" v-bind:data-target="'#collapseOne'+index" aria-expanded="true"
                                aria-controls="collapseOne">
                                <h4>{{curso.NOMBRE}}</h4>
                              </button>
                            </div>
                            <div v-bind:id="'collapseOne'+index" class="collapse" aria-labelledby="headingOne"
                              data-parent="#accordion">
                              <div class="card-body">
                                <div v-for="recurso in curso.RECURSOS"
                                  class="media-right text-center d-flex align-items-center">
                                  <div v-if="!recurso.LINK==''">
                                    <i class="fa fa-check"></i>
                                    <span><strong>{{recurso.NOMBRE}}</strong></span>
                                    <a id="link" :href="recurso.LINK" class="btn btn-main"
                                      style="padding: 5px 10px; margin: 5px;" target="_blank"><i
                                        class="fas fa-link"></i></a>
                                  </div>
                                  <div v-else class="prueba">
                                    <i class="fa fa-check"></i>
                                    <span><strong>{{recurso.NOMBRE}}</strong></span>
                                    <a id="archivo" :href="repo+'/'+recurso.ARCHIVO" target="_blank"
                                      class="btn btn-main" style="padding: 5px 10px; margin: 5px;"><i
                                        class="fas fa-download"></i></a>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div v-if="curso.RECURSOS==''">
                              <p>Aún no hay recursos disponibles</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->

              <div class="tab-pane fade <?= $tabs["calendario"] ? "active show" : "" ?>" id="calendariom"
                role="tabpanel" aria-labelledby="nav-calendar-tab">
                <div class="edutim-course-curriculum ">
                  <div class="curriculum-scrollable">
                    <div class="col-12">
                      <h2>Calendario</h2>
                    </div>
                    <div id="calendarioEl"></div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="notificaciones" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="single-course-details ">
                  <div class="col-12">
                    <h2>Notificaciones</h2>
                  </div>
                  <div v-for="(notificacion, index) in notificaciones" class="col-lg-12">
                    <div class="course-block course-list-item" style="height: auto;">
                      <div class="row align-items-center">
                        <div class="col-lg-12 col-md-12">
                          <div class="course-content">
                            <div class="course-meta" style="font-size: 15px">
                              <span>{{notificacion.TEXTO}}</span><br>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Conurse  instructor end -->
            </div>
          </div>
        </div>
    </section>
  </div>
  <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="Label" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header ">
          <h5 class="modal-title">Registro de eventos en Google calendar</h5>
        </div>
        <form id="formulario" autocomplete="off">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-floating mb-3">
                  <label for="title">Evento:</label>
                  <p for="title" id="evento"></p>
                </div>

              </div>
              <div class="col-md-12">
                <div class="form-floating mb-3">
                  <label for="" class="form-label">Fecha:</label>
                  <p for="title" id="fecha"></p>
                </div>

              </div>
              <div class="col-md-12">
                <div class="form-floating mb-3">
                  <label for="" class="form-label">Horario:</label>
                  <p for="title" id="hora"></p>
                </div>

              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
            <a href="www.facebook.com" target="_blank" id="google">
              <button type="button" class="btn btn-primary" id="btnAccion">Gurdar en Google calendar</button></a>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>
<script>
  export default {
    data() {
      return {
        currentSlide: 0,
        cursos_linea: [] // tus datos de diapositivas
      };
    },
    methods: {
      prevSlide() {
        this.currentSlide = (this.currentSlide - 1 + this.cursos_linea.length) % this.cursos_linea.length;
      },
      nextSlide() {
        this.currentSlide = (this.currentSlide + 1) % this.cursos_linea.length;
      }
    },
    mounted() {
      // Inicializa Foundation Orbit después de que Vue.js haya montado el componente
      $(this.$el).foundation();
    }
  };
</script>
<?php
require ("encuestaPop.php");
?>
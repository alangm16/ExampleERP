<?php

$opts = [
  "http" => [
    "method" => "GET",
    "header" =>
      "token: " . $_SESSION["token"] . " \r\n"
  ]
];
$context = stream_context_create($opts);
if ($_SESSION["usuario"] == null || $_SESSION["logged_in"] != "true") {
  echo '<script> window.location = "./login";</script>';
  die();
}
$user = $_SESSION["usuario"];
$response = file_get_contents($global_apiserver . '/public/webinars/usuario_by_email/?email=' . $email, false, $context);
$usuario = json_decode($response);
// var_dump($usuario);
if ($usuario != null) {
  if ($usuario->response == "success") {
    $id = $usuario->data->ID;
  } else {
    echo '<script> window.location = "./login";</script>';
    die();
  }
} else {
  echo '<script> window.location = "./login";</script>';
  die();
}

?>
<script type="text/javascript">
  <?php
    echo "var global_apiserver = '" . $global_apiserver . "'; ";
    echo "var global_public_repo = '" . $global_public_repo . "'; ";
    echo "var id_usuario = '" . $id . "'; ";
    echo "var email = '" . $email . "'; ";
  ?>
</script>
<script>
$(document).ready(function() {
    var sessionData = <?php echo json_encode($_SESSION); ?>;
    window.sessionData = sessionData;
    console.log('SessionData cargado:', sessionData);
});
</script>

<div id="app" style="padding-top:80px;">
  <section class="edutim-course-single edutim-course-content pb-5" style="background-color: #fefefe;  margin-bottom: 11vh;">
    <div class="container" style="max-width: 75%;  padding-top: 70px; ">
      <div>
        <div class="container-titulo">
          <h1 class="titulo">Mis entregables</h1>
          <p style="margin: 0px 10px; color:black; text-align: center;">Revisa el estado de tus entregas por curso</p>
        </div>
        <ul class="p-0 m-0" v-if="cursos.length">
         <li v-for="curso in cursos" :key="curso.ID_FECHA ? curso.ID + '_' + curso.ID_FECHA : curso.ID" class="card-custom-cursos">
            <a class="accordion-titlee" @click="toggleCurso(curso.ID,curso.ID_FECHA)">
              <div class="d-flex align-items-center">
                <div class="card_content">
                <img v-bind:src="getImage(curso.IMAGEN)" class="image">
                <div style="width: 100%; display: flex; gap: 5px !important; flex-direction: column;">
                  <h4 class="subtitulo mb-0">{{ curso.NOMBRE }}</h4>
                  <p class="parrafo mb-0">{{ 'Fecha: ' + (curso.FECHA_INICIO || mostrarFecha_sin_hrs(curso.FECHA_ACTUALIZACION))}}</p>
                  <p v-if="curso.CLASES.length" class="parrafo d-flex mb-0">
                    <span class="espaciado"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open-icon lucide-book-open icono-curso"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>Progreso: {{ calcularTotalesTareas(curso).porcentaje }}%</span>
                    <span class="tareas-espaciado"><span><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text-icon lucide-file-text icono-curso"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>{{ calcularTotalesTareas(curso).entregados }} de {{ calcularTotalesTareas(curso).total }} entregas</span>
                      <span class="despliege">
                        <span class="contador-cursos" >{{ calcularTotalesTareas(curso).entregados }}/{{ calcularTotalesTareas(curso).total }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" :style="{ transform: curso_abierto === (curso.ID_FECHA ? curso.ID + '_' + curso.ID_FECHA : curso.ID) ? 'rotate(90deg)' : 'rotate(0deg)', color: curso_abierto === (curso.ID_FECHA ? curso.ID + '_' + curso.ID_FECHA : curso.ID) ? '#5C7761' : '#748274', transition: 'transform 0.3s ease, color 0.3s ease'}" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                      </span>
                    </span>
                  </p>
                  <p class="parrafo" v-else>No hay entregas para el curso</p>
                </div>
                </div>
              </div>
            </a>
             <transition name="accordion">
            <div v-if="curso_abierto === (curso.ID_FECHA ? curso.ID + '_' + curso.ID_FECHA : curso.ID) && curso.CLASES.length" class="despliege-cursos">
              <div class="d-flex flex-column">
                <div v-for="clase in curso.CLASES" :key="clase.ID">
                  <div v-for="tarea in clase.TAREAS" :key="tarea.ID" class="card-entrega"
                    :class="tarea.ESTADO === 'Entregado' ? 'entregado' : tarea.ESTADO === 'Pendiente' ? 'pendiente' : 'atrasado'" @click="goToClase(tarea)"
                    style="cursor: pointer;">
                    <div class="d-flex justify-content-between align-items-center">
                      <span class="icono"></span>
                    </div>
                    <div class="estado-label" :class="tarea.ESTADO === 'Entregado' ? 'entregado' : tarea.ESTADO === 'Pendiente' ? 'pendiente' : 'atrasado'">
                      {{ tarea.ESTADO === 'Entregado' ? 'Entregado' : tarea.ESTADO === 'Pendiente'? 'Pendiente': 'Atrasado'}}
                    </div>
                    <div>
                      <p class="mb-0 titulo-tareas">
                          <svg  v-if="tarea.ESTADO === 'Entregado'" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check-big-icon lucide-circle-check-big"><path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/></svg>
                          <svg  v-else-if="tarea.ESTADO === 'Pendiente'" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#b66d00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock-icon lucide-clock"><path d="M12 6v6l4 2"/><circle cx="12" cy="12" r="10"/></svg>
                          <svg  v-else xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="red" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alert-triangle-icon lucide-alert-triangle"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                          <span style="color:#748274">{{ tarea.NOMBRE }}</span>
                      </p class="parrafo mb-0">
                      <p class="parrafo mb-0"><strong>Módulo: </strong>&nbsp;{{ clase.NOMBRE }}</p>
                      <p v-if="tarea.ESTADO === 'Entregado'" class="verde parrafo mb-0"><strong >Entregado:&nbsp;</strong>{{ formatFecha(tarea.FECHA_ENTREGA) }}</p>
                      <p v-else-if="tarea.ESTADO === 'Pendiente'" class="parrafo amarillo mb-0"><strong>Estado:&nbsp;</strong> Pendiente</p>
                      <p v-else class="parrafo rojo mb-0"><strong>Estado:&nbsp;</strong> Atrasado</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            </transition>
          </li>
        </ul>
        <p v-else class="card-custom-cursos" style="gap:1rem; display: flex; justify-content: center; align-items: center; flex-direction: column;">
          <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#748274" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-alert-icon lucide-book-alert libro"><path d="M12 13h.01"/><path d="M12 6v3"/><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20"/></svg></span>
          <span class="titulo">No hay cursos disponibles</span>
        </p>
      </div>
    </div>
  </section>
</div>
<?php
require "../../functions/apiserver.php";
require "validar_sesion.php";

$token = "8878cbce19174eec416685e1fbb147cb";
?>

<script>
  $(document).ready(function() {
    var sessionData = <?php echo json_encode($_SESSION); ?>;
    window.sessionData = sessionData;
  });
</script>

<style>
  .titulo-curso-activo-tab {
    font-size: 30px;
    font-family: 'PT', serif;
    cursor: pointer;
    padding-top: 10px;
    display: inline-block;
    margin-right: 10px;
    color: #A690A4;
    font-weight: 600;
    line-height: 1;
  }

  .titulo-curso-activo {
    font-family: 'PT', serif;
    color: #A690A4;
    font-size: 30px;
    font-weight: 600;
    line-height: 1;
    padding-top: 10px;
    display: inline-block;
  }

  .titulo-curso-activo-tab:hover {
    text-decoration: underline;
  }

  .muted {
    color: #cccccc;
  }

  @media (max-width: 767px) {
    .pcvista {
      display: none;
    }
  }

  @media (min-width: 767px) {
    .mvvista {
      display: none;
    }
  }
</style>

<style>
  .contenedor-grabaciones {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    width: 100%;
  }

  .video-card {
    width: 90%;
    max-width: 400px;
    margin: 10px auto;
  }

  .video-container {
    display: flex;
    justify-content: center;
    margin-top: 20px;
    width: 100%;
  }

  .video-frame {
    width: 90%;
    max-width: 800px;
    height: 250px;
    /* Ajuste para móviles */
    border: none;
  }

  @media (min-width: 768px) {
    .video-frame {
      height: 450px;
      /* Tamaño más grande en pantallas más amplias */
    }
  }

  .contenedor-video {
    width: 100%;
    display: flex;
    justify-content: center;
  }

  .contenedor-video iframe {
    width: 100%;
    height: 400px;
    max-width: 100%;
  }
</style>

<div id=vue-clasesactivas style="background-color: #EDF0ED;">
  <div class="row justify-content-center align-items-center" style="height: auto; max-width: 80%; padding-left: 1%">
    <div class="text-center" style="height: auto;">
      <p class="titulo-curso-activo" style="font-size: 26px !important; font-weight: 400 !important">{{ titulo_curso }}: {{ titulo_clase }}</p>
    </div>
  </div>
  <div class="row custom-row align-spaced">
    <div class="boton-regreso">
      <button class="back-button" onclick="goBack()"><i class="fa fa-arrow-left" aria-hidden="true"></i></button>
      <script>
        function goBack() {
          window.history.back();
        }
      </script>
    </div>

    <div class="pcvista columns large-5">
      <div class="align-self-middle text-center">
        <p :class="{'titulo-curso-activo-tab': true, 'muted': activeTab !== 'documentos'}" @click="activeTab = 'documentos', tareaSeleccionada = '', vaciarInput()">Documentos</p>
        <p :class="{'titulo-curso-activo-tab': true, 'muted': activeTab !== 'tareas'}" @click="activeTab = 'tareas', documentoSeleccionado = '', vaciarInput()" id="tarea_tab">Tareas</p>
        <!--Etiqueta añadida de grabacion-->
        <p :class="{'titulo-curso-activo-tab': true, 'muted': activeTab !== 'grabacion'}" @click="activeTab = 'grabacion', documentoSeleccionado = '', vaciarInput()" id="tarea_tab">Grabación</p>
        <hr style="background-color: #A690A4">
      </div>

      <div v-show="activeTab === 'documentos'">
        <div v-if="documentos.length > 0" class="contenedor-tarjetas">
          <a>
            <div v-for="(documento, index) in documentos" :key="index" class="card card-custom" @click="visualizar_documento(index, documento.DOCUMENTO_ADJUNTO)">
              <div class="row align-middle">
                <div class="textodet2">
                  <p><b>{{documento.TITULO}}:</b> {{documento.DESCRIPCION}}</p>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div v-else class="contenedor-tarjetas">
          <p class="monica-text">¡No hay documentos adjuntos para esta clase!</p>
        </div>
      </div>

      <div v-show="activeTab === 'tareas'">
        <div v-if="tareas.length > 0" class="contenedor-tarjetas">
          <a>
            <div v-for="(tarea, index) in tareas" :key="index" class="card card-custom" @click="visualizar_tarea(index, tarea), vaciarInput" :id="'tarea-' + tarea.ID">
              <div class="row align-middle">
                <div class="cell small-10 textodet2">
                  <p><b>{{tarea.TITULO}}:</b> {{tarea.DESCRIPCION}}</p>
                  <p><b>Fecha Entrega:</b> {{tarea.FECHA_ENTREGA}} - {{tarea.HORA_ENTREGA}}</p>
                </div>
                <div class="cell small-2 textodet2" v-if="tarea.ENTREGADA">
                  <i>✓</i>
                </div>
                <div class="cell small-2 textodet2" v-else-if="tarea.URGENCIA">
                  <i>!</i>
                </div>
              </div>
          </a>
        </div>
      </div>
      <div v-else class="contenedor-tarjetas">
        <p class="monica-text">¡No hay tareas para esta clase!</p>
      </div>
    </div>

    <!--Empieza espacio grabacion-->
    <div v-show="activeTab === 'grabacion'">

      <div v-if="videos.length > 0" class="contenedor-tarjetas">
        <a>

          <div v-for="(video, index) in videos" :key="index" class="card card-custom" @click="visualizar_grabaciones(index, video)">
            <div class="row align-middle">
              <div class="textodet2">

                <p><b>{{video.TITULO}}:</b> {{video.DESCRIPCION}}</p>
              </div>
            </div>
          </div>
        </a>
      </div>

      <div v-else class="contenedor-tarjetas">
        <p class="monica-text">¡No hay grabaciones para esta clase!</p>
      </div>
    </div>
    <!--Fin espacio grabacion-->



  </div>

  <div class="pcvista columns large-5" v-show="activeTab === 'documentos'">

    <div class="align-self-middle text-center">
      <p class="titulo-curso-activo">Documento</p>
      <a class="btn-descargar" v-if="documentoSeleccionadoUrl" :href="documentoSeleccionadoUrl" data-toggle="tooltip" data-placement="top" data-original-title="Descargar archivo" download><i class="fas fa-file-download" style="font-size: 30px; text-decoration-color: blue; color: #A690A4; padding-left: 10px;" aria-hidden="true"></i></a>
      <hr style="background-color: #A690A4">
    </div>

    <div v-if="documentoSeleccionado">
      <iframe :src="documentoSeleccionado" style="width:100%; height:600px;" frameborder="0"></iframe>
    </div>

    <div v-else-if="documentoSeleccionadoOffice">
      <iframe :src="documentoSeleccionadoOffice" style="width:100%; height:600px;" frameborder="0"></iframe>
    </div>

    <div v-else>
      <p class="monica-text text-center">Selecciona un documento para previsualizar.</p>
    </div>

  </div>

  <div class="pcvista columns large-5" v-show="activeTab === 'tareas'">

    <div class="align-self-middle text-center">
      <p class="titulo-curso-activo">Tarea</p>
      <hr style="background-color: #A690A4">
    </div>

    <div v-if="tareaSeleccionada != ''">
      <div class="align-self-start d-flex justify-content-between mb-3">
        <div class="cell small-7 mr-3">
          <h3 style="margin-bottom: 0;"><b>{{tareaSeleccionada.TITULO}}</b></h3>
          <p style="margin-top: 0;">Vence: {{tareaSeleccionada.FECHA_ENTREGA}} {{tareaSeleccionada.HORA_ENTREGA}}</p>
        </div>
        <button class="cell small-5 botonenlaces4" @click="entregar_tarea(tareaSeleccionada)" v-if="!tareaSeleccionada.ENTREGADA">Entregar</button>
        <div v-if="tareaSeleccionada.ENTREGADA && tareaSeleccionada.EDICION">
          <button class="cell botonenlaces4 mb-3" @click="tareaSeleccionada.ENTREGADA = false">Rehacer Entrega</button>
          <p>{{tareaSeleccionada.FECHA_DE_ENTREGA}}</p>
        </div>
        <p class="cell small-4" v-if="tareaSeleccionada.ENTREGADA && !tareaSeleccionada.EDICION">{{tareaSeleccionada.FECHA_DE_ENTREGA}}</p>
      </div>

      <div class="align-self-start mb-3">
        <h5><b>Instrucciones</b></h5>
        <p>{{tareaSeleccionada.DESCRIPCION}}</p>
      </div>
      <div class="align-self-start mb-3" v-if="tareaSeleccionada.DOCUMENTO_ADJUNTO">
        <h5><b>Material de Referencia</b></h5>
        <a @click="abrir_documento(tareaSeleccionada.DOCUMENTO_ADJUNTO)">{{tareaSeleccionada.NOMBRE_DOCUMENTO}}</a>
      </div>
      <div class="align-self-start mb-3" v-if="tareaSeleccionada.CALIFICACION_ASIGNADA">
        <h5><b>Calificación</b></h5>
        <p>{{tareaSeleccionada.CALIFICACION_ASIGNADA}}</p>
      </div>
      <div class="align-self-start mb-3" v-if="tareaSeleccionada.COMENTARIOS">
        <h5><b>Comentarios</b></h5>
        <p>{{tareaSeleccionada.COMENTARIOS}}</p>
      </div>


      <div class="align-self-start" v-if="!tareaSeleccionada.ENTREGADA">
        <h5><b>Agregar Archivo</b></h5>
        <input type="file" @change="cargarDocumento" accept=".pdf" ref="fileInput">
      </div>

      <div class="align-self-start" v-else-if="tareaSeleccionada.ENTREGADA & tareaSeleccionada.DOCUMENTO_TAREA != null">
        <h5><b>Mi Trabajo</b></h5>
        <a @click="abrir_documento(tareaSeleccionada.DOCUMENTO_TAREA)">{{tareaSeleccionada.NOMBRE_DOCUMENTO_TAREA}}</a>
      </div>

    </div>

    <div v-else>
      <p class="monica-text text-center">Selecciona una tarea para visualizar.</p>
    </div>

  </div>

  <!--Empieza espacio de grabacion-->
  <div class="pcvista columns large-5" v-show="activeTab === 'grabacion'">

    <div class="align-self-middle text-center">
      <p class="titulo-curso-activo">Grabacion</p>
      <!--<a class="btn-descargar" v-if="documentoSeleccionadoUrl" :href="documentoSeleccionadoUrl" data-toggle="tooltip" data-placement="top" data-original-title="Descargar archivo" download><i class="fas fa-file-download" style="font-size: 30px; text-decoration-color: blue; color: #A690A4; padding-left: 10px;" aria-hidden="true"></i></a>-->
      <hr style="background-color: #A690A4">
    </div>
    <!-- v-if="videoSeleccionadoUrl"-->
    <div v-if="videoSeleccionadoUrl">
      <!--<iframe :src="documentoSeleccionado" style="width:100%; height:600px;" frameborder="0"></iframe>-->
      <iframe :src="videoSeleccionadoUrl" width="800" height="450" allowfullscreen></iframe>
    </div>

    <div v-else>
      <p class="monica-text text-center">Selecciona una grabacion para previsualizar.</p>
    </div>

  </div>
  <!--Termina espacio graacion-->


  <!-----------------------VISTA MOVIL -------------------------------->



  <div class="mvvista columns large-5">
    <!-- <div class="align-self-middle text-center">
        <p class="titulo-curso-activo">{{ titulo_curso }}: {{ titulo_clase }}</p>
        <hr style="background-color: #A690A4">
      </div> -->
    <div class="align-self-middle text-center">
      <p :class="{'titulo-curso-activo-tab': true, 'muted': activeTab !== 'documentos'}" @click="activeTab = 'documentos', tareaSeleccionada = '', vaciarInput()">Documentos</p>
      <p :class="{'titulo-curso-activo-tab': true, 'muted': activeTab !== 'tareas'}" @click="activeTab = 'tareas', documentoSeleccionado = '', vaciarInput()">Tareas</p>
      <p :class="{'titulo-curso-activo-tab': true, 'muted': activeTab !== 'grabacion'}" @click="activeTab = 'grabacion', documentoSeleccionado = '', vaciarInput()" id="tarea_tab">Grabación</p>
      <hr style="background-color: #A690A4">
    </div>



    <div v-show="activeTab === 'documentos'">
      <div v-if="documentos.length > 0" class="contenedor-tarjetas">
        <div v-for="(documento, index) in documentos" :key="index" class="card card-custom">
          <div @click="visualizar_documento(index, documento.DOCUMENTO_ADJUNTO)" class="row align-middle">
            <div class="textodet2">
              <p><b>{{documento.TITULO}}:</b> {{documento.DESCRIPCION}}</p>
            </div>
          </div>

          <div v-if="index === tarjetaSeleccionada" class="mvvista columns large-5">
            <div class="align-self-middle text-center">
              <p class="titulo-curso-activo">Documento</p>
              <a :href="documentoSeleccionadoUrl" download><i class="fas fa-file-download" style="font-size: 30px; text-decoration-color: blue; color: #A690A4; padding-left: 10px;" aria-hidden="true"></i></a>
              <hr style="background-color: #A690A4">
            </div>

            <div v-if="documentoSeleccionado">
              <iframe :src="documentoSeleccionado" style="width:100%; height:600px;" frameborder="0"></iframe>
            </div>

            <div v-else-if="documentoSeleccionadoOffice">
              <iframe :src="documentoSeleccionadoOffice" style="width:100%; height:600px;" frameborder="0"></iframe>
            </div>

            <div v-else>
              <p class="monica-text text-center">Selecciona un documento para previsualizar.</p>
            </div>
          </div>
        </div>
      </div>
      <div v-else class="contenedor-tarjetas">
        <p class="monica-text">¡No hay documentos adjuntos para esta clase!</p>
      </div>
      <div id="documentosCargados" style="display: none;">
        <iframe v-for="(documento, index) in pdfs_cargados" :key="index" :id="documento.ID" :src="documento.SRC" style="width:100%; height:600px;" frameborder="0"></iframe>
      </div>
    </div>

    <div class="mvvista" v-show="activeTab === 'tareas'">
      <div v-if="tareas.length > 0" class="contenedor-tarjetas">
        <div v-for="(tarea, index) in tareas" :key="index" class="card card-custom">
          <div @click="visualizar_tarea(index, tarea)" class="row align-middle">
            <div class="cell small-10 textodet2">
              <p><b>{{tarea.TITULO}}:</b> {{tarea.DESCRIPCION}}</p>
              <p><b>Fecha Entrega:</b> {{tarea.FECHA_ENTREGA}} - {{tarea.HORA_ENTREGA}}</p>
            </div>
            <div class="cell small-2 textodet2" v-if="tarea.ENTREGADA">
              <i>✓</i>
            </div>
            <div class="cell small-2 textodet2" v-else-if="tarea.URGENCIA">
              <i>!</i>
            </div>
          </div>

          <div v-if="index === tarjetaTareaSeleccionada" class="mvvista columns large-5">
            <div class="align-self-middle text-center">
              <p class="titulo-curso-activo">Tarea</p>
              <hr style="background-color: #A690A4">
            </div>

            <div class="align-self-start d-flex justify-content-between mb-3">
              <div class="cell small-7 mr-3">
                <h3 style="margin-bottom: 0;"><b>{{tareaSeleccionada.TITULO}}</b></h3>
                <p style="margin-top: 0;">Vence: {{tareaSeleccionada.FECHA_ENTREGA}} {{tareaSeleccionada.HORA_ENTREGA}}</p>
              </div>
              <button class="cell small-5 botonenlaces4" @click="entregar_tarea(tareaSeleccionada)" v-if="!tareaSeleccionada.ENTREGADA">Entregar</button>
              <div v-if="tareaSeleccionada.ENTREGADA && tareaSeleccionada.EDICION">
                <button class="cell botonenlaces4 mb-3" @click="tareaSeleccionada.ENTREGADA = false">Rehacer Entrega</button>
                <p>{{tareaSeleccionada.FECHA_DE_ENTREGA}}</p>
              </div>
              <p class="cell small-4" v-if="tareaSeleccionada.ENTREGADA && !tareaSeleccionada.EDICION">{{tareaSeleccionada.FECHA_DE_ENTREGA}}</p>
            </div>

            <div class="align-self-start mb-3">
              <h5><b>Instrucciones</b></h5>
              <p>{{tareaSeleccionada.DESCRIPCION}}</p>
            </div>

            <div class="align-self-start mb-3" v-if="tareaSeleccionada.DOCUMENTO_ADJUNTO">
              <h5><b>Material de Referencia</b></h5>
              <a @click="abrir_documento(tareaSeleccionada.DOCUMENTO_ADJUNTO)">{{tareaSeleccionada.NOMBRE_DOCUMENTO}}</a>
            </div>

            <div class="align-self-start mb-3" v-if="tareaSeleccionada.CALIFICACION_ASIGNADA">
              <h5><b>Calificación</b></h5>
              <p>{{tareaSeleccionada.CALIFICACION_ASIGNADA}}</p>
            </div>

            <div class="align-self-start mb-3" v-if="tareaSeleccionada.COMENTARIOS">
              <h5><b>Comentarios</b></h5>
              <p>{{tareaSeleccionada.COMENTARIOS}}</p>
            </div>

            <div class="align-self-start" v-if="!tareaSeleccionada.ENTREGADA">
              <h5><b>Agregar Archivo</b></h5>
              <input type="file" @change="cargarDocumento" accept=".pdf" ref="fileInput">
            </div>

            <div class="align-self-start" v-else-if="tareaSeleccionada.ENTREGADA && tareaSeleccionada.DOCUMENTO_TAREA != null">
              <h5><b>Mi Trabajo</b></h5>
              <a @click="abrir_documento(tareaSeleccionada.DOCUMENTO_TAREA)">{{tareaSeleccionada.NOMBRE_DOCUMENTO_TAREA}}</a>
            </div>
          </div>
        </div>
      </div>

      <div v-else class="contenedor-tarjetas">
        <p class="monica-text">¡No hay tareas para esta clase!</p>
      </div>
    </div>

    <div v-show="activeTab === 'grabacion'" class="mvvista contenedor-grabaciones">
      <div v-if="videos.length > 0" class="contenedor-tarjetas">
        <div v-for="(video, index) in videos" :key="index" class="card card-custom video-card">
          <div @click="visualizar_grabaciones(index, video)" class="row align-middle">
            <div class="textodet2">
              <p><b>{{ video.TITULO }}:</b> {{ video.DESCRIPCION }}</p>
            </div>
          </div>

          <div v-if="index === tarjetaVideoSeleccionado" class="mvvista columns large-5">
            <div class="align-self-middle text-center">
              <p class="titulo-curso-activo">Grabación</p>
              <hr style="background-color: #A690A4">
            </div>

            <div v-if="videoSeleccionadoUrl">
              <iframe :src="videoSeleccionadoUrl" style="width: 100%; height: 400px;" frameborder="0" allowfullscreen></iframe>
            </div>

            <div v-else>
              <p class="monica-text text-center">Selecciona una grabación para reproducir.</p>
            </div>
          </div>
        </div>
      </div>

      <div v-else class="contenedor-tarjetas">
        <p class="monica-text">¡No hay grabaciones para esta clase!</p>
      </div>
    </div>



  </div>


  <!--
  <div v-show="activeTab === 'grabacion'" class="mvvista contenedor-grabaciones">
      <div v-if="videos.length > 0" class="contenedor-tarjetas">
        <a>
          <div v-for="(video, index) in videos" :key="index" class="card card-custom video-card" @click="visualizar_grabaciones(index, video)">
            <div class="row align-middle">
              <div class="textodet2">
                <p><b>{{video.TITULO}}:</b> {{video.DESCRIPCION}}</p>
              </div>
            </div>
            <div v-if="videoSeleccionadoUrl" class="contenedor-video">
              <iframe :src="videoSeleccionadoUrl" class="video-frame" style="width: 100%; height: 400px; max-width: 100%;" allowfullscreen></iframe>
            </div>
          </div>
        </a>
      </div>
      <div v-else class="contenedor-tarjetas">
        <p class="monica-text">¡No hay grabaciones para esta clase!</p>
      </div>
    </div>
  -->


</div>


</div>
<?php
require "../../functions/apiserver.php";
require "validar_sesion.php";

$token = "8878cbce19174eec416685e1fbb147cb";
?>

<script>

    $(document).ready(function () {
        var sessionData = <?php echo json_encode($_SESSION); ?>;
        window.sessionData = sessionData;                
    });

</script>
<style>
  @media (max-width: 767px){
    .pcvista{
        display: none;
    }
}
@media (min-width: 767px){
    .mvvista{
        display: none;
    }
}

.lazo {
		font-size: 28px;
		font-weight: bold;
		color: #fff;
		}
	.lazo {
		position: absolute;
		top: 0;
		right: 0;
		line-height: 1.8;
		padding-inline: 1lh;
		clip-path: polygon(100% 100%,0 100%,999px calc(100% - 999px),calc(100% - 999px) calc(100% - 999px));
		transform: translate(calc((1 - cos(45deg))*100%), -100%) rotate(45deg);
		transform-origin: 0% 100%;
	  background-color: #a690a4;
		}

</style>

<div id=vue-cursosactivos style="background-color: #EDF0ED;">
  <!-- Vista escritorio -->
  <div class="pcvista row custom-row align-spaced" >
    <div class="boton-regreso">
    <button class="back-button" onclick="goBack()"><i class="fa fa-arrow-left" aria-hidden="true"></i></button>
    <script>
        function goBack() {
            window.history.back();
       }
    </script>
    </div>
    <div class="columns large-5">
      <div class="align-self-middle text-center">
        <p class="titulo-curso-activo">Clases</p>
        <hr style="background-color: #A690A4">
      </div>
      <div v-if="clases.length > 0" class="contenedor-tarjetas">
        <div v-for="clase in clases" class="card card-custom" v-cloak>
          <a v-bind:href="'clases-activas?id_clase=' + clase.ID + '&id_fecha=' + id_fecha + '&titulo_clase=' + encodeURIComponent(clase.TITULO) + '&curso=' + info_curso.NOMBRE">
            <div class="row align-middle">
            <div class="lazo" v-if="clase.ETIQUETA != null && clase.ETIQUETA != ''">{{clase.ETIQUETA}}</div>
              <div class="cell small-6 textodet2">
                <p><b>Clase:</b> {{clase.TITULO}}</p>
                <p><b>Fecha:</b> {{clase.FECHA_CLASE}} </p>
                <p><b>Entregas:</b> {{clase.CANT_ENTREGAS}}/{{clase.CANT_TAREAS}}</p>
              </div>
              <div class="cell small-5">
                <img v-if="info_curso.IMAGEN" class="imgcurso" :src="'<?php echo $global_public_repo ?>' + '/' + info_curso.IMAGEN">
                <img v-else class="imgcurso" :src="'<?php echo $ref_rel ?>' + 'assets/images/No-image.png'" alt="Sin imágen">
              </div>
            </div>
          </a>
        </div>
      </div>
      <div v-else class="contenedor-tarjetas">
        <p class="monica-text">¡No hay clases para este curso!</p>
      </div>
    </div>
    <div class="columns large-5 text-center">
      <div class="align-self-middle text-center">
        <p class="titulo-curso-activo">Curso: {{info_curso.NOMBRE}}</p>
        <hr>
      </div>
      <div class="carousel-container">
        <div :class="['carousel-card', { active: activeCard === 0 }]">
          <div class="card contenedorPrincipal2">
            <button @click="abrir_pestaña(0)" class="botonenlaces3" :disabled="!link_zoom">
              ZOOM
            </button>
            <button @click="abrir_pestaña(1)" class="botonenlaces3" :disabled="!manual_pdf">
              Manual
            </button>
            <button @click="abrir_pestaña(2)" class="botonenlaces3" :disabled="!link_whatsapp">
              WhatsApp
            </button>
            <button @click="abrir_pestaña(3)" class="botonenlaces3" :disabled="!presentacion_pdf">
              Presentación
            </button>
          </div>
        </div>
        
        <div :class="['carousel-card', { active: activeCard === 1 }]">
          <div class="card contenedorPrincipal3" style="max-height: 400px; overflow-y: auto;">
            <div v-if="documentos_curso.length > 0">
              <div v-for="doc in documentos_curso" :key="doc.id">
                <div class="row align-left">
                  <div class="textodet2" style="display: flex; align-items: center; justify-content: space-between; text-align: left;">
                    <p style="flex-grow: 1; margin: 0;"><b>{{doc.TITULO}}</b></p>
                    <a @click="visualizarDocumento(doc)" style="text-decoration: none;">
                      <i class="fas fa-file-download" style="font-size: 20px; color: #A690A4; padding-left: 10px;" aria-hidden="true"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div v-else>
              <p class="monica-text">¡No hay documentos para este curso!</p>
            </div>
          </div>
        </div>

        <!-- Botones de navegación -->
        <button class="nav-btn prev-btn" @click="prevCard">&#9664;</button>
        <button class="nav-btn next-btn" @click="nextCard">&#9654;</button>
      </div>


      <div class="align-self-middle text-center">
        <p class="titulo-curso-activo">Fechas Importantes</p>
        <hr>
      </div>
      <div v-if="fechas_importantes.length > 0" class="contenedor-fechas">
        <div v-for="fecha in fechas_importantes">
          <div class="row align-middle">
            <div class="textodet2" v-if="fecha.RELEVANCIA == 'Urgente'" style="text-align: left;">
              <p><b>{{fecha.FECHA}}:</b> {{fecha.DESCRIPCION}}           <i class="fas fa-exclamation"></i> </p>  
            </div>
            <div class="textodet2" v-else style="text-align: left;">
              <p><b>{{fecha.FECHA}}:</b> {{fecha.DESCRIPCION}}</p>              
            </div>
          </div>
        </div>
      </div>
      <div v-else class="contenedor-fechas">
        <p class="monica-text">¡No hay anuncios para este curso!</p>
      </div>
    </div>
    <div class="boton-certificado" v-if="certificado_disponible != 0">
      <a class="certificado-button" style="color: white;" id="diploma-pdf" v-on:click="renderDiploma()">
        <i class="fas fa-user-graduate" aria-hidden="true" aria-label="Ver diploma"></i>
      </a>
    </div>
  </div>
  </section>


 <!-- Vista móvil -->
 <div class="mvvista" style="background-color: #EDF0ED;">
  <div class="row custom-row align-spaced">
    <div class="boton-regreso">
    <button class="back-button" onclick="goBack()"><i class="fa fa-arrow-left" aria-hidden="true"></i></button>
    <script>
        function goBack() {
            window.history.back();
       }
    </script>
    </div>
    
    <div class="columns large-5 text-center">
      <div class="align-self-middle text-center">
        <p class="titulo-curso-activo">Curso: {{info_curso.NOMBRE}}</p>
        <hr>
      </div>
      <div class="carousel-container">
        <div :class="['carousel-card', { active: activeCard === 0 }]">
          <div class="card contenedorPrincipal2">
            <button @click="abrir_pestaña(0)" class="botonenlaces3" :disabled="!link_zoom">
              ZOOM
            </button>
            <button @click="abrir_pestaña(1)" class="botonenlaces3" :disabled="!manual_pdf">
              Manual
            </button>
            <button @click="abrir_pestaña(2)" class="botonenlaces3" :disabled="!link_whatsapp">
              WhatsApp
            </button>
            <button @click="abrir_pestaña(3)" class="botonenlaces3" :disabled="!presentacion_pdf">
              Presentación
            </button>
          </div>
        </div>
        
        <div :class="['carousel-card', { active: activeCard === 1 }]">
          <div class="card contenedorPrincipal3" style="max-height: 400px; overflow-y: auto;">
            <div v-if="documentos_curso.length > 0">
              <div v-for="doc in documentos_curso" :key="doc.id">
                <div class="row align-left">
                  <div class="textodet2" style="display: flex; align-items: center; justify-content: space-between; text-align: left;">
                    <p style="flex-grow: 1; margin: 0;"><b>{{doc.TITULO}}</b></p>
                    <a @click="visualizarDocumento(doc)" style="text-decoration: none;">
                      <i class="fas fa-file-download" style="font-size: 20px; color: #A690A4; padding-left: 10px;" aria-hidden="true"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div v-else>
              <p class="monica-text">¡No hay documentos para este curso!</p>
            </div>
          </div>
        </div>

        <!-- Botones de navegación -->
        <button class="nav-btn prev-btn" @click="prevCard">&#9664;</button>
        <button class="nav-btn next-btn" @click="nextCard">&#9654;</button>
      </div>
      <div class="align-self-middle text-center">
        <p class="titulo-curso-activo">Fechas Importantes</p>
        <hr>
      </div>
      <div v-if="fechas_importantes.length > 0" class="contenedor-fechas">
        <div v-for="fecha in fechas_importantes">
          <div class="row align-middle">
            <div class="textodet2" v-if="fecha.RELEVANCIA == 'Urgente'" style="text-align: left;">
              <p><b>{{fecha.FECHA}}:</b> {{fecha.DESCRIPCION}}           <i class="fas fa-exclamation"></i> </p>  
            </div>
            <div class="textodet2" v-else style="text-align: left;">
              <p><b>{{fecha.FECHA}}:</b> {{fecha.DESCRIPCION}}</p>              
            </div>
          </div>
        </div>
      </div>
      <div v-else class="contenedor-fechas">
        <p class="monica-text">¡No hay anuncios para este curso!</p>
      </div>
    </div>
    
    <div class="columns large-5"style="height: 670px;">
      <div class="align-self-middle text-center">
        <p class="titulo-curso-activo">Clases</p>
        <hr style="background-color: #A690A4">
      </div>
      <div v-if="clases.length > 0" class="contenedor-tarjetas">
    <div v-for="clase in clases" :key="clase.ID" class="card card-custom">
    <div class="lazo" v-if="clase.ETIQUETA != null && clase.ETIQUETA != ''">{{clase.ETIQUETA}}</div>      
      <a :href="'clases-activas?id_clase=' + clase.ID + '&id_fecha=' + id_fecha + '&titulo_clase=' + encodeURIComponent(clase.TITULO) + '&curso=' + info_curso.NOMBRE">
        <div class="row align-middle">
          <div class="cell small-6 textodet2" style="width: 326px;">
            <p><b>Clase:</b> 
              <template v-if="clase.TITULO.length > 20">
                <span v-if="!clase.showFullTitle">
                  {{ clase.TITULO.substring(0, 20) }}...
                  <a href="#" @click.prevent="toggleTitle(clase)">Ver más</a>
                </span>
                <span v-else>
                  {{ clase.TITULO }}
                  <a href="#" @click.prevent="toggleTitle(clase)">Ver menos</a>
                </span>
              </template>
              <template v-else>
                {{ clase.TITULO }}
              </template>
            </p>
            <p><b>Fecha:</b> {{ clase.FECHA_CLASE }} </p>
            <p><b>Entregas:</b> {{ clase.CANT_ENTREGAS }}/{{ clase.CANT_TAREAS }}</p>
          </div>
        </div>
      </a>
    </div>
  </div>
      <div v-else class="contenedor-tarjetas">
        <p class="monica-text">¡No hay clases para este curso!</p>
      </div>
    </div>
    <div class="boton-certificado" v-if="certificado_disponible != 0">
      <a class="certificado-button" style="color: white;" id="diploma-pdf" v-on:click="renderDiploma()">
        <i class="fas fa-user-graduate" aria-hidden="true" aria-label="Ver diploma"></i>
      </a>
    </div>
  </div>
  </section>
 </div>
  <!-- <div id="modal-diploma" tabindex="-1" data-backdrop="static" aria-labelledby="exampleModalLabel" class="modal fade" aria-modal="true" style="display: block; padding-left: 17px;">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h1 id="exampleModalLabel" class="modal-title fs-5">Diploma del curso: {{info_curso.NOMBRE}}</h1>
          <button type="button" data-dismiss="modal" aria-label="Close" class="close">
            <i aria-hidden="true" class="ki ki-close"></i>
          </button>
        </div>
        <div class="modal-body">
          <iframe id="iframePreviewPdf" width="100%" height="650"></iframe>
        </div> 
        <div class="modal-footer">
          <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
        </div>
      </div>
    </div>
  </div> -->
</div>
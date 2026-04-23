<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
   <div class="accordion" id="quiz-one-eleven">
      <div class="content">
         <div class="inner" style="padding: 50px 0">
            <div id="one-eleven-one" class="collapse show quiz-question"
               data-bs-parent="#quiz-one-eleven">
               <div class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                  <div class="row">
                     <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 1:
                        LIDERAR
                     </p>
                  </div>
                  <div class="row">
                     <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                        data-bs-target="#one-eleven-two" aria-expanded="false" aria-controls="one-eleven-two">
                        Comienza
                     </button>
                  </div>
               </div>
            </div>
            <div id="one-eleven-two" class="collapse quiz-question" data-bs-parent="#quiz-one-eleven">
               <div class="card-body d-flex flex-column align-items-center justify-content-center">
                  <p class="title h1 display-one text-center mb--10 letras-quizz"><span
                        class="fst-italic">Liderar</span> :
                     ¿Conoces MATEA?</p>
                  <p class="description text-center mb-0">Cuando compartimos lo que sabemos lo aprendemos mejor y
                     podemos
                     inspirar a otras personas a conocerse más y profundizar sobre MATEA y las
                     emociones,
                     así que es hora de compartir con tu comunidad tus conocimientos.</p>
                  <div class="hom1">
                     <!-- img style="max-width:310px" src="assets/images/images2/laptop-white-realistic-3.png" -->
                     <img src="<?= $ref_rel; ?>assets/images/images2/laptop-white-draw-3.png"
                                    style=" max-width:380px; background-image: url('<?= $ref_rel; ?>assets/images/quizzes/m1-liderar.jpg');
                                     background-size: 80%;
                                     background-position: center;"
                                    class="mb--20 image-start" alt="">
                  </div>
                  <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                     data-bs-target="#one-eleven-three" aria-expanded="false" aria-controls="one-eleven-three"
                     style="width:180px">
                     Continuar
                  </button>
               </div>
            </div>
            <div id="one-eleven-three" class="collapse quiz-question" data-bs-parent="#quiz-one-eleven">
               <div class="card-body">
                  <p class="title h1 display-one text-center mb--10 letras-quizz"><span
                        class="fst-italic">Actividad</span></p>
                  <div class="hom1 mb--10">
                     <img style="max-width:260px" src="assets/images/homw/1hm.jpg">
                  </div>
                  <p class="description mb--20 text-justify w-100">Realiza un cartel para explicar el concepto MATEA a tu comunidad, puede ser físico o digital, asegúrate de incluir cuál es el propósito de MATEA, el significado del acrónimo y los colores asociados con cada emoción, cuando esté listo, pégalo en un lugar transitado por mucha gente para que puedan tener acceso a este conocimiento. Si lo hiciste digital compártelo con al menos 5 personas a través de tus redes y mándanos una captura de pantalla que lo demuestre como evidencia.</p>
               </div>
               <div class="d-flex justify-content-center m-3 mt--30">
                  <button type="button" class="btn-green" data-bs-toggle="collapse" data-bs-target="#one-eleven-four"
                     aria-expanded="false" style="width: 180px; height:60px"
                     aria-controls="one-eleven-four">Continuar</button>
               </div>
               <div class="d-flex justify-content-center m-3">
                  <button type="button" class="btn-green" data-bs-toggle="collapse" data-bs-target="#one-eleven-two"
                     aria-expanded="false" style="width: 180px; height:60px; background-color:white; color:#77bd43"
                     aria-controls="one-eleven-two">Regresar</button>
               </div>
            </div>
            <div id="one-eleven-four" class="collapse quiz-question" data-bs-parent="#quiz-one-eleven">
               <div class="card-body d-flex flex-column align-items-center justify-content-center">
                  <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                     *Evidencias</p>
                  <p class="description mb--20 text-start mt-0 w-100"> <strong>¡Compártenos tu progreso! </strong>Sube una foto de tu cartel y otra del lugar en donde lo pegaste. El cartel debe incluir:
                     <ul>
                        <li>Cuál es el propósito de MATEA.</li>
                        <li>El significado del acrónimo.</li>
                        <li>Los colores asociados en cada emoción.</li>
                     </ul>
                     <p>Cuando esté listo, pégalo en lugar transitado por mucha gente para que puedan tener acceso a este conocimiento. Si lo hiciste digital compártelo con al menos 5 personas a través de tus redes y mándanos una captura de pantalla que lo demuestre como evidencia.</p>
                  </p>
                     <div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_entregas">
                        <div class="dropzone-msg dz-message needsclick">
                           <h3 class="dropzone-msg-title">Arrastra tu video aquí o da clic para cargarlo.</h3>
                           <span class="dropzone-msg-desc">Todo tipo de documento</span>
                        </div>
                     </div>                  
               </div><br><br>
               <div class="progress-section ">
                  <div class="progress">
                     <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                        style="width: 100%" aria-valuenow="6" aria-valuemin="0" aria-valuemax="6"></div>
                  </div>
                  <div class="d-flex justify-content-center align-content-center m-4">
                     <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse"
                        data-bs-target="#one-eleven-three" aria-expanded="false" style="width: 40px; height:40px"
                        aria-controls="one-eleven-three">
                        <i class="feather-arrow-left fw-bold"></i>
                     </button>
                     <button class="text-center collapsed btn-quizz m-4" @click="enviarTarea()" type="button"
                        style="width: 140px; height:40px">
                        Enviar
                     </button>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-else>
    <div class="container">
        <div class="mission-container">            
            <div class="mission-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h1>¡Excelente! Haz completado esta misión</h1>
            
            <div class="mission-details">            
                <p><strong>Fecha:</strong> {{fecha_entrega}}</p>
            </div>
            
            <div class="d-flex flex-column align-items-center justify-content-center m-3 mt--30" v-if="!aprobada">         
                <!-- <p v-if="comentarios.length != 0 && comentarios != false" class="text-center"><strong>Comentarios:</strong> {{comentarios.COMENTARIO}}</p> -->
                <div class="comentarios-container" v-if="comentarios.length != 0 && comentarios != false">
                    <p class="text-center">
                        <strong>Comentarios:</strong> {{comentarios.COMENTARIO}}
                    </p>
                </div>
                <button type="button" class="text-center collapsed btn-quizz" style="width: 360px; height:60px" @click="export_respuestas()">Volver a realizar esta misión</button>
            </div>  

        </div>
    </div>
</div>
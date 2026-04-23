<style>
    .equal {
      display: flex;
      display: -webkit-flex;
      flex-wrap: wrap;
      align-items: stretch;
    }
    .close:hover
    {
        background-color: rgb(186 204 165 / 57%);
    }
</style>
<!-- <div class="modal fade" id="modal-popup-encuesta" tabindex="-1" role="dialog" style="background-color: rgb(186 204 165 / 57%)">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body" style="padding: 0px;">
        <div class="container-fluid">
            <div class="row equal">
                <div class="col-md-12" style="padding: 0px 15px; background-image: linear-gradient(195deg, rgba(125,160,126,0.577468487394958) 35%, rgba(186,204,160,0.7315301120448179) 72%)">
                    <button type="button" class="close" data-dismiss="modal" style="font-size: 30px; opacity: .7; top: 1%; left: 93%;color: #28340a;">&times;</button>
                    <h2 style="text-align: center; font-size: 35px; color: #232323; line-height: 50px; font-weight: 600; margin-top: 50px;">Hola, nos gustaría conocer tu opinión</h2>
                    <h5 class="subheading" style="text-align: center; font-size: 20px; color: #232323; line-height: 45px; margin-top: 15px;"><?php echo $SECCIONES["ENCUESTA_SATISFACCION"]["Titulo-Pregunta-1"][0]; ?></h5>
                    <input type="text" id="answer-1" class="form-control col-md-9 mx-auto">
                    <h5 class="subheading"style="text-align: center; font-size: 20px; color: #232323; line-height: 45px; margin-top: 15px;"><?php echo $SECCIONES["ENCUESTA_SATISFACCION"]["Titulo-Pregunta-2"][0]; ?></h5>
                    <input type="text" id="answer-2" class="form-control col-md-9 mx-auto">
                    <h5 class="subheading"style="text-align: center; font-size: 20px; color: #232323; line-height: 45px; margin-top: 15px;"><?php echo $SECCIONES["ENCUESTA_SATISFACCION"]["Titulo-Pregunta-3"][0]; ?></h5>
                    <input type="text" id="answer-3" class="form-control col-md-9 mx-auto">
                    <h5 class="subheading"style="text-align: center; font-size: 20px; color: #232323; line-height: 45px; margin-top: 15px;"><?php echo $SECCIONES["ENCUESTA_SATISFACCION"]["Titulo-Pregunta-4"][0]; ?></h5>
                    <input type="text" id="answer-4" class="form-control col-md-9 mx-auto">
                    <h5 class="subheading"style="text-align: center; font-size: 20px; color: #232323; line-height: 45px; margin-top: 15px;"><?php echo $SECCIONES["ENCUESTA_SATISFACCION"]["Titulo-Pregunta-5"][0]; ?></h5>
                    <input type="text" id="answer-5" class="form-control col-md-9 mx-auto">
                    <p class="feature-text" style="text-align: center; margin-top: 30px;">Tus respuestas son muy importantes para nosotros, gracias a ellas podemos seguir mejorando la plataforma para que tengas el servicio que mereces, ¡Muchas gracias por tus respuestas!</p>
                    <div class="col-4 mx-auto mb-4">
                        <button type="button" class="btn btn-outline-success" id="sendAnswers" onClick="guardarRespuestas()" data-dismiss="modal">Enviar respuestas</button>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div> -->
<script src="<?= $ref_rel; ?>assets/vendors/jquery/jquery.js"></script>
<script type="text/javascript">
    document.body.onload = function(){
      if(app.mostrarEncuesta()){
          $("#modal-popup-encuesta").modal("show");
        }else{
          $("#modal-popup-encuesta").modal("hide");
        }
    }
    function guardarRespuestas(){
      app.guardarRespuestas();
    }
</script>

<style>
    #tbl-datos-aspirante{
    display: none;
  }
  @media print{
    #tbl-datos-aspirante{
      display: block;
    }
  }
</style>
<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content" v-cloak>
        <div class="card dashboard-area-tabs p-relative o-hidden mb-0">
            <div class="container-fluid">
                <h1 class="mt-4">Background Check</h1>
                <div class="card-body tab-content">
                    <div class="tab-pane active text-70" id="tab1" role="tabpanel">
                        <div class="table-auto table-responsive" data-toggle="lists">
                            <div v-if="hasBackground">
                                <h3>Este empleado ya tiene un proceso de Background Check</h3>
                                <div>
                                    <h4>El empleado tiene un proceso de Background Check con estatus: {{infoBack.STATUS}} para el puesto: {{infoBack.PUESTO_VACANTE}}</h4>
                                    <button class="btn btn-primary" @click="print_table">Descargar background check en PDF</button>
                                    <div class="mt-5">
                                        <h5>A continuación puedes ver las fases completadas y las pendientes por llenar</h5>
                                        <div v-for="fase in fasesCompletadas" class="md:w-1/3">
                                            <div v-if="fase.STATUS" class="p-2" style="background-color: #68d391;">
                                                <input class="mr-2 leading-rigth" type="checkbox" v-model="fase.STATUS" disabled>
                                                <label>{{fase.FASE}}</label>
                                            </div>
                                            <div v-else class="p-2" style="background-color: #fbd38d;">
                                                <input class="mr-2 leading-rigth" type="checkbox" v-model="fase.STATUS" disabled>
                                                <label>{{fase.FASE}}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else>
                                <h3>Este empleado no tiene proceso de Backgrond Check en curso, puedes solicitarlo al equipo de Pearo</h3>
                                <button @click="enviarEmail" class="btn btn-primary">Solicitar Background Check</button>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
        <!--Tabla de preguntas y respuestas de todo el background check::begin-->
        <div id="tbl-datos-aspirante">
          <!--Titulos-->
          <h1 style="font-family: Arial;">Background Check de: {{background.NOMBRE_EMPLEADO}}, puesto: {{background.PUESTO_VACANTE}}</h1>
          <h3 style="font-family: Arial;">Fecha de generación: {{fechaAct}}</h3>
          <!--Sección datos generales del aspirante::begin-->
          <h2 style="font-family: Arial; text-align: center;">Datos generales del aspirante</h2>
          <div id="datos-generales-aspirante">
            <table style="font-family: Arial;">
              <thead>
                <tr style="text-align: left; font-size: 20px;">
                  <th>Pregunta</th>
                  <th>Respuesta</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="aplicante in preguntasRespuestas.DATOS_GENERALES_APLICANTE" style="font-size: 19px;">
                  <td v-if="aplicante.PREGUNTA != 'Nombre'">{{aplicante.PREGUNTA}}</td>
                  <td v-if="aplicante.PREGUNTA != 'Nombre'">{{aplicante.RESPUESTA}}</td>
                  <td v-else colspan="2">
                    <p style="color: gray">{{aplicante.SECCION}}</p>
                    <table style="margin-bottom: 5px; width: 100%;">
                      <thead>
                        <tr style="text-align: left; font-size: 19px;">
                          <th v-for="header in aplicante.HEADERS">{{header}}</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="data in aplicante.DATA" style="font-size: 19px;">
                          <td v-for="info in data">{{info}}</td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!--Sección datos generales del aspirante::end-->
          <!--Sección estructura familiar::start-->
          <h2 style="font-family: Arial; text-align: center;">Estructura familiar</h2>
          <div id="estructura-familiar">
            <table style="font-family: Arial;">
              <thead>
                <tr style="text-align: left; font-size: 20px;">
                  <th>Pregunta</th>
                  <th>Respuesta</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="familiar in preguntasRespuestas.ESTRUCTURA_FAMILIAR" style="font-size: 19px;">
                  <td v-if="familiar.HEADERS == null">{{familiar.PREGUNTA}}</td>
                  <td v-if="familiar.HEADERS == null">{{familiar.RESPUESTA}}</td>
                  <td v-else colspan="2">
                    <p style="color: gray;">{{familiar.SECCION}}</p>
                    <table style="margin-bottom: 5px; width: 100%;">
                      <thead>
                        <tr style="text-align: left; font-size: 19px;">
                          <th v-for="header in familiar.HEADERS">{{header}}</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="data in familiar.DATA" style="font-size: 19px;">
                          <td v-for="info in data">{{info}}</td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!--Sección estructura familiar::end-->
          <!--Sección aspectos culturales::start-->
          <h2 style="font-family: Arial; text-align: center;">Aspectos culturales</h2>
          <div id="aspectos-culturales">
            <table style="font-family: Arial;">
              <thead>
                <tr style="text-align:left; font-size: 20px;">
                  <th>Pregunta</th>
                  <th>Respuesta</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="culturales in preguntasRespuestas.ASPECTOS_CULTURALES" style="font-size: 19px;">
                  <td>{{culturales.PREGUNTA}}</td>
                  <td>{{culturales.RESPUESTA}}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <!--Sección aspectos culturales::end-->
          <!--Sección aspectos generales::start-->
          <h2 style="font-family: Arial; text-align: center;">Aspectos generales</h2>
          <div id="aspectos-culturales">
            <table style="font-family: Arial;">
              <thead>
                <tr style="text-align:left; font-size: 20px;">
                  <th>Pregunta</th>
                  <th>Respuesta</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="generales in preguntasRespuestas.ASPECTOS_GENERALES" style="font-size: 19px;">
                  <td>{{generales.PREGUNTA}}</td>
                  <td>{{generales.RESPUESTA}}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <!--Sección aspectos generales::end-->
          <!--Sección imagenes::start-->
          <h2 style="font-family: Arial; text-align: center;">Imagenes</h2>
          <div style="width: 100%;">
            <div class="mb-2 mt-2" v-for="imagen in preguntasRespuestas.IMAGENES" style="float: left; width: 45%;">
              <h6 style="font-family: Arial; text-align: center;">{{imagen.TITULO}}</h6>
              <img :src="'<?=$global_public_repo.'/'?>'+imagen.ARCHIVO" :alt="imagen.TITULO" style="width: 100%; margin: 0 auto !important;">
            </div>
          </div>
          <!--Sección imagenes::end-->
        </div>
      <!--Tabla de preguntas y respuestas de todo el background check::end-->
    </div>
</div>
<?= $_REQUEST['idBack'] ? '<script>var idBack = '.$_REQUEST['idBack'].'</script>' : '<script>var idBack = null </script>'?>
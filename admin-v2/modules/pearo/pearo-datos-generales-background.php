<style>
  @font-face {
    font-family: 'ArialNarrow';
    src: url('./assets/fonts/ArialNarrow.ttf');
  }

  .title {
    font-size: 11px;
  }

  .reporte {
    align-items: center;
    display: flex;
    flex-direction: column;
    background-color: none;
    margin-top: 40px;
  }

  .red {
    background-color: #ff0000;
  }

  #reporte {
    background-color: none;
  }

  .reporte table,
  .reporte th,
  .reporte td {
    border: 1px solid black;
    border-collapse: collapse;
    text-align: center;
    font-family: 'Arial_Narrow';
  }

  .espacio {
    height: 26px;


  }

  .campo {
    width: 120px;
  }

  .left {
    text-align: left !important;
    height: 30px;
    background-color: #b6b5b5;
    width: 100px;
  }

  table {
    width: 90%;
    background-color: none;
  }

  .restrictions {
    font-size: 9px;
  }

  .background {
    background-color: #b6b5b5;
  }

  .actividades {
    min-width: 250px;
    text-align: left;
  }

  .horas {
    min-width: 50px;
  }

  .wtg {
    min-width: 70px;
  }

  table {

    overflow-x: auto;
  }

  table td {
    word-wrap: break-word;
    max-width: 500px;
  }

  #datatable-actividades td {
    white-space: inherit;
  }

  .btn-añadir {
    margin-top: -52px;
    margin-left: 4px;
  }
  #tbl-datos-aspirante{
    display: none;
  }
  @media print{
    #tbl-datos-aspirante{
      display: block;
    }
  }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
  <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <!--begin::Details-->
      <div class="d-flex align-items-center flex-wrap mr-2">
        <!--begin::Title-->
        <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
          <i class="far fa-caret-square-left"></i>
        </a>
        <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
        </h5>
        <!--end::Title-->
        <!--end::Search Form-->
      </div>
      <!--end::Details-->
      <!--begin::Toolbar-->
      <div class="d-flex align-items-center">
        <a type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="print_table">
              <i class="far fa-file-pdf text-dark-50"></i> Generar PDF
        </a>
        <a @click="guardar_background_respuestas()" type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" data-toggle="tooltip" data-placement="top"><i class="fas fa-save text-dark-50"></i> Guardar</a>
      </div>

      <!--end::Toolbar-->

    </div>
  </div>

  <div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid" v-cloak>
      <!--begin::Profile Personal Information-->
      <div class="row" data-sticky-container>
        <div class="col-md-5 col-xl-3" id="">

          <div class="card card-customsticky" data-sticky="true" data-margin-top="134" data-sticky-class="stickyjs">
            <div class="card-body" id="card_body">

              <div class="d-flex align-items-center">
                <div>
                  <span class="font-weight-bolder font-size-h5 text-dark-75">{{background.NOMBRE_EMPLEADO}}</span>

                  <div class="mt-2">
                  </div>
                </div>
              </div>

              <!--begin::Contact-->
              <div class="py-9">
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Fecha de solicitud:</span>
                  <a class="text-muted text-hover-primary">{{background.FECHA_SOLICITUD}}</a>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Fecha de conclución:</span>
                  <a class="text-muted text-hover-primary">{{background.FECHA_TERMINACION}}</a>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Puesto / Vacante:</span>
                  <a class="text-muted text-hover-primary">{{background.PUESTO_VACANTE}}</a>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Empresa:</span>
                  <a class="text-muted text-hover-primary">{{background.NOMBRE_EMPRESA}}</a>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Estado:</span>
                  <a class="text-muted text-hover-primary">{{background.STATUS}}</a>
                </div>
              </div>

              <ul class="nav flex-column nav-light-primary nav-bold nav-pills">
                <li class="nav-item mb-2">
                  <a class="nav-link py-4" href="?view=pearo-imagenes-background&menu=pearo-imagenes-background&id=<?php echo $_REQUEST['id']; ?>" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-image-file"></i>
                    </span>
                    <span class="nav-text font-size-lg">Imagenes</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-datos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4 active" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-list-2"></i>
                    </span>
                    <span class="nav-text font-size-lg">Datos generales del aspirante</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-estructura-familiar-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-group"></i>
                    </span>
                    <span class="nav-text font-size-lg">Estructura familiar</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-aspectos-culturales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-open-text-book"></i>
                    </span>
                    <span class="nav-text font-size-lg">Aspectos culturales</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-aspectos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-copy"></i>
                    </span>
                    <span class="nav-text font-size-lg">Aspectos generales</span>
                  </a>
                </li>
                <!-- <li class="nav-item mb-2">
                  <a href="?view=pearo-documentacion-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-document"></i>
                    </span>
                    <span class="nav-text font-size-lg">Documentacion</span>
                  </a>
                </li> -->

                <li class="nav-item mb-2">
                  <a class="nav-link py-4" data-toggle="tooltip" href="?view=pearo-archivos-background&id=<?php echo $_REQUEST['id']; ?>">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-sheet"></i>
                    </span>
                    <span class="nav-text font-size-lg">Documentos</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-notas-background&menu=pearo-notas-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">

                    <span class="navi-icon mr-2">
                      <i class="fas fa-clipboard-list"></i>
                    </span>
                    <span class="nav-text font-size-lg">Notas</span>

                  </a>
                </li>
              </ul>
            </div>
          </div>

        </div>
        <div class="col-md-7 col-xl-9" id="">

          <div class="tab-content">

            <!--begin:: TabPane Datos generales aspirante--->
            <div class="tab-pane fade show active" id="datos_generales_aspirante" role="tabpanel" aria-labelledby="datos_generales_aspirante">

              <div class="card card-custom" id="datos_generales_aspirante">
                <!--begin::Header-->
                <div class="card-header py-3">
                  <h3 class="card-title d-flex align-items-start justify-content-center flex-column">
                    <span class="card-label font-weight-bolder text-dark">Datos generales del aspirante</span>
                  </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                  <div class="row justify-content-center">
                    <div class="col-10">

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <label>Apellido paterno</label>
                          <input v-model="apPaterno" type="text" class="form-control" />
                        </div>
                        <div class="col-4">
                          <label>Apellido materno</label>
                          <input v-model="apMaterno" type="text" class="form-control" />
                        </div>
                        <div class="col-4">
                          <label>Nombres</label>
                          <input v-model="nombres" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-6">
                          <label>Empresa</label>
                          <input v-model="empresa" type="text" class="form-control" />
                        </div>
                        <div class="col-6">
                          <label>Puesto</label>
                          <input v-model="puesto" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <label>Lugar y fecha de nacimiento</label>
                          <input v-model="lugarFechaNacim" type="text" class="form-control" />
                        </div>
                        <div class="col-4">
                          <label>Estado civil</label>
                          <input v-model="estadoCivil" type="text" class="form-control" />
                        </div>
                        <div class="col-4">
                          <label>Edad</label>
                          <input v-model="edad" type="number" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-12">
                          <label>Domicilio (Calle, Numero, Colonia)</label>
                          <input v-model="domicilio" type="text" class="form-control" />
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-4">
                          <label>Delegación / Municipio</label>
                          <input v-model="delegacionMunicipio" type="text" class="form-control" />
                        </div>
                        <div class="col-4">
                          <label>CP</label>
                          <input v-model="cp" type="number" class="form-control" />
                        </div>
                        <div class="col-4">
                          <label>Estado</label>
                          <input v-model="estado" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-12">
                          <label>Número telefónico</label>
                          <input v-model="numTelefono" type="number" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-3">
                          <label>Último nivel de estudios</label>
                          <input v-model="nivelEstudios" type="text" class="form-control" />
                        </div>
                        <div class="col-3">
                          <label>Carrera</label>
                          <input v-model="carrera" type="text" class="form-control" />
                        </div>
                        <div class="col-3">
                          <label>Nombre de la escuela</label>
                          <input v-model="escuela" type="text" class="form-control" />
                        </div>
                        <div class="col-3">
                          <label>Periodo en que estudio</label>
                          <input v-model="periodoEstudio" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">

                        <div>
                          <div>
                            <label class="col-form-label text-right">Contactos de emergencia:</label>
                            <div class="col-lg-12">
                              <div v-for="(row, index) in rows">
                                <div :id="'estructura-emerg'+index" class="form-group row align-items-center" >
                                  <div class="col-md-3">
                                    <label>Nombre:</label>
                                    <input v-model="row.Nombre" type="text" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                  <div class="col-md-3">
                                    <label>Parentezco:</label>
                                    <input v-model="row.Parentezco" type="text" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                  <div class="col-md-3">
                                    <label>Número telefónico:</label>
                                    <input v-model="row.Telefono" type="number" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                </div>
                                
                                <div class="col-lg-12 mt-5">
                                  <a @click="deleteRow(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <a @click="addRow" class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>

                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-12">
                          <label class="col-form-label text-right">Conclusiones de los aspectos:</label>  
                        </div>                        
                        <div class="col-6">
                          <label>Personal</label>
                          <input v-model="personal" type="text" class="form-control" />
                        </div>
                        <div class="col-6">
                          <label>Familiar</label>
                          <input v-model="familiar" type="text" class="form-control" />
                        </div>
                        <div class="col-6">
                          <label>Profesional</label>
                          <input v-model="profesional" type="text" class="form-control" />
                        </div>
                        <div class="col-6">
                          <label>Económico</label>
                          <input v-model="economico" type="text" class="form-control" />
                        </div>
                        <div class="col-6">
                          <label>Laboral</label>
                          <input v-model="laboral" class="form-control" />
                        </div>
                        <div class="col-6">
                          <label>Social</label>
                          <input v-model="social" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-12">
                          <label>Observaciones</label>
                          <input v-model="observaciones" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                    </div>

                  </div>
                </div>
                <!--end::Body-->
              </div>
              <!--end::Card Datos de contacto-->
            </div>
            <!--end::Tab Pane Datos generales aspirante-->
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
        <div class="col-12 row">
          <div class="col-5 mb-2 mt-2" v-for="imagen in preguntasRespuestas.IMAGENES">
            <h6 style="font-family: Arial; text-align: center;" class="col-12">{{imagen.TITULO}}</h6>
            <img :src="'<?=GLOBAL_PUBLIC_REPO.'/'?>'+imagen.ARCHIVO" :alt="imagen.TITULO" class="col-12 w-50 mb-2">
          </div>
        </div>
        <!--Sección imagenes::end-->
      </div>
      <!--Tabla de preguntas y respuestas de todo el background check::end-->
      <!-- Aqui arriba -->
    </div>
  </div>

</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>
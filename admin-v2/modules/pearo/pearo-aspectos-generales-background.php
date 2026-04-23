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
        <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" data-toggle="tooltip" data-placement="top" @click="guardar_background_respuestas()"><i class="fas fa-save text-dark-50"></i>Guardar</button>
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
            <div class="card-body">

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
                  <span class="font-weight-bold mr-2">Fecha de conclusión:</span>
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
                  <a href="?view=pearo-datos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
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
                  <a href="?view=pearo-aspectos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4 active" data-toggle="tooltip" data-placement="right">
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


            <!--begin:: TabPane Aspectos generales--->
            <div class="tab-pane fade show active" id="aspectos_generales" role="tabpanel" aria-labelledby="aspectos_generales">

              <div class="card card-custom" id="aspectos_generales">
                <!--begin::Header-->
                <div class="card-header py-3">
                  <h3 class="card-title d-flex align-items-start justify-content-center flex-column">
                    <span class="card-label font-weight-bolder text-dark">Aspectos Generales</span>
                  </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                  <div class="row justify-content-center">
                    <div class="col-10">

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Cómo se enteró de la vacante?</label>
                          <input v-model="txtVac" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Algún familiar se encuentra laborando en la empresa y cuál es su parentesco?</label>
                          <input v-model="txtPar" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>Especifica el nombre y puesto del familiar (N/A)</label>
                          <input v-model="txtFam" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Ha laborado anteriormente con la empresa? Mencione periodo y puesto</label>
                          <input v-model="txtPue" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->


                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Qué es lo que más le gusta del empleo?</label>
                          <input  v-model="txtEmp" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Cómo considera el trabajo en base a lo que te han ofrecido? </label>
                          <input v-model="txtOfr" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Por qué consideras que te deberían contratar?</label>
                          <input v-model="txtCon" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Tendrías problemas con el traslado/transporte?</label>
                          <input v-model="txtTra" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Cuáles son tus proyectos a futuro?</label>
                          <input v-model="txtFut" type="text" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col">
                          <label>¿Cómo te auto describes en 5 palabras? </label>
                          <input v-model="txtPal" type="text" class="form-control" />
                        </div>
                      </div>
                      <!---------------------------------end::Group--------------------------------->

                      <div class="form-group row">
                        <h1>Estado de ánimo del investigado durante la entrevista:</h1>
                      </div>
                      <div class="form-group" v-model="Animo">
                      <div class="radio-inline">
                          <label class="radio" for="Nervioso">
                            <input type="radio" id="Nervioso" value="Nervioso" v-model="Animo" />
                            <span></span>
                            Nervioso
                          </label>
                          <label class="radio" for="Renuente">
                            <input type="radio" id="Renuente" value="Renuente" v-model="Animo" />
                            <span></span>
                            Renuente
                          </label>
                  
                          <label class="radio" for="Molesto">
                            <input type="radio" id="Molesto" value="Molesto" v-model="Animo"/>
                            <span></span>
                            Molesto
                          </label>
                          <label class="radio" for="Tranquilo">
                            <input type="radio" id="Tranquilo" value="Tranquilo" v-model="Animo"/>
                            <span></span>
                            Tranquilo
                          </label>
                      </div>
                      <br>
                      <div class="radio-inline">
                           <label class="radio" for="Impaciente">
                            <input type="radio" id="Impaciente" value="Impaciente" v-model="Animo"/>
                            <span></span>
                            Impaciente
                          </label>
                          <label class="radio" for="Indiferente">
                            <input type="radio" id="Indiferente" value="Indiferente" v-model="Animo" />
                            <span></span>
                            Indiferente
                          </label>
                          <br>
                          <label class="radio" for="Amable">
                            <input type="radio" id="Amable" value="Amable" v-model="Animo" />
                            <span></span>
                            Amable
                          </label>
                      </div>  

                      </div>
                      
                      <div class="form-group row">
                        <h1>Observaciones generales del interior donde habita el candidato:</h1>
                      </div>
                      <div class="form-group" v-model="Orden">
                        <label>Orden</label>
                        <div class="radio-inline">
                          <label class="radio" for="OrdBien">
                            <input type="radio" id="OrdBien" value="OrdBien" v-model="Orden"/>
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="OrdRegular">
                            <input type="radio" id="OrdRegular" value="OrdRegular" v-model="Orden"/>
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="OrdDeficiente">
                            <input type="radio" id="OrdDeficiente" value="OrdDeficiente" v-model="Orden"/>
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>


                      <div class="form-group" v-model="Limpieza">
                        <label>Limpieza</label>
                        <div class="radio-inline">
                          <label class="radio" for="LimBien">
                            <input type="radio" id="LimBien" value="LimBien" v-model="Limpieza" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="LimRegular">
                            <input type="radio" id="LimRegular" value="LimRegular" v-model="Limpieza" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="LimDeficiente">
                            <input type="radio" id="LimDeficiente" value="LimDeficiente" v-model="Limpieza" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                      <div class="form-group" v-model="Inmueble">
                        <label>Inmueble</label>
                        <div class="radio-inline">
                          <label class="radio" for="InmBien">
                            <input type="radio" id="InmBien" value="InmBien" v-model="Inmueble" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="InmRegular">
                            <input type="radio" id="InmRegular" value="InmRegular" v-model="Inmueble" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="InmDeficiente">
                            <input type="radio" id="InmDeficiente" value="InmDeficiente" v-model="Inmueble" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                      <div class="form-group" v-model="Mobiliario">
                        <label>Mobiliario</label>
                        <div class="radio-inline">
                          <label class="radio" for="MobBien">
                            <input type="radio" id="MobBien" value="MobBien" v-model="Mobiliario" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="MobRegular">
                            <input type="radio" id="MobRegular" value="MobRegular" v-model="Mobiliario" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="MobDeficiente">
                            <input type="radio" id="MobDeficiente" value="MobDeficiente" v-model="Mobiliario" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                      <div class="form-group row">
                        <h1>Valores a analizar durante la entrevista:</h1>
                      </div>

                      <div class="form-group">
                        <label>Disponibilidad</label>
                        <div class="radio-inline" v-model="Disponibilidad">
                          <label class="radio" for="DisBien">
                            <input type="radio" id="DisBien" value="DisBien" v-model="Disponibilidad" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="DisRegular">
                            <input type="radio" id="DisRegular" value="DisRegular" v-model="Disponibilidad" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="DisDeficiente">
                            <input type="radio" id="DisDeficiente" value="DisDeficiente" v-model="Disponibilidad" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>


                      <div class="form-group" v-model="Puntualidad">
                        <label>Puntualidad</label>
                        <div class="radio-inline">
                          <label class="radio" for="PunBien">
                            <input type="radio" id="PunBien" value="PunBien" v-model="Puntualidad" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="PunRegular">
                            <input type="radio" id="PunRegular" value="PunRegular" v-model="Puntualidad" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="PunDeficiente">
                            <input type="radio" id="PunDeficiente" value="PunDeficiente" v-model="Puntualidad" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                      <div class="form-group" v-model="Actitud">
                        <label>Actitud</label>
                        <div class="radio-inline">
                          <label class="radio" for="ActBien">
                            <input type="radio" id="ActBien" value="ActBien" v-model="Actitud" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="ActRegular">
                            <input type="radio" id="ActRegular" value="ActRegular" v-model="Actitud" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="ActDeficiente">
                            <input type="radio" id="ActDeficiente" value="ActDeficiente" v-model="Actitud" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                      <div class="form-group" v-model="Interes">
                        <label>Interés</label>
                        <div class="radio-inline">
                          <label class="radio" for="IntBien">
                            <input type="radio" id="IntBien" value="IntBien" v-model="Interes" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="IntRegular">
                            <input type="radio" id="IntRegular" value="IntRegular" v-model="Interes" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="IntDeficiente">
                            <input type="radio" id="IntDeficiente" value="IntDeficiente" v-model="Interes" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                      <div class="form-group" v-model="Estabilidad">
                        <label>Estabilidad económica</label>
                        <div class="radio-inline">
                        <label class="radio" for="EstBien">
                            <input type="radio" id="EstBien" value="EstBien" v-model="Estabilidad" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="EstRegular">
                            <input type="radio" id="EstRegular" value="EstRegular" v-model="Estabilidad" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="EstDeficiente">
                            <input type="radio" id="EstDeficiente" value="EstDeficiente" v-model="Estabilidad" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                      <div class="form-group" v-model="Experiencia">
                        <label>Experiencia en el puesto</label>
                        <div class="radio-inline">
                          <label class="radio" for="ExpBien">
                            <input type="radio" id="ExpBien" value="ExpBien" v-model="Experiencia" />
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="ExpRegular">
                            <input type="radio" id="ExpRegular" value="ExpRegular" v-model="Experiencia" />
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="ExpDeficiente">
                            <input type="radio" id="ExpDeficiente" value="ExpDeficiente" v-model="Experiencia" />
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                      <div class="form-group">
                        <label>Credibilidad</label>
                        <div class="radio-inline" v-model="Credibilidad">
                          <label class="radio" for="CreBien">
                            <input type="radio" id="CreBien" value="CreBien" v-model="Credibilidad"/>
                            <span></span>
                            Bien
                          </label>
                          <label class="radio" for="CreRegular">
                            <input type="radio" id="CreRegular" value="CreRegular" v-model="Credibilidad"/>
                            <span></span>
                            Regular
                          </label>
                          <label class="radio" for="CreDeficiente">
                            <input type="radio" id="CreDeficiente" value="CreDeficiente" v-model="Credibilidad"/>
                            <span></span>
                            Deficiente
                          </label>
                        </div>

                      </div>

                    </div>
                  </div>
                </div>
                <!--end::Body-->
              </div>
              <!--end::Card Datos de contacto-->
            </div>
            <!--end::Tab Pane Aspectos generales-->

          </div>

        </div>
      </div>

      <!-- Aqui arriba -->
    </div>
  </div>

</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>